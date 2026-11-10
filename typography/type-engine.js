/**
 * Glowply type engine, DRAFT. The one implementation of the rules in
 * glowply-type.json: the values Store Setup writes when fonts change, the size
 * each token comes to, the template file's format rules, and the lint for the
 * HTML/CSS a template sends to html-to-page.
 *
 * Plain script on purpose, so the same file runs in node (check-type.mjs, the
 * seed) and in the browser (Store Setup's preview and save):
 *   node:    const GlowplyType = require('./type-engine.js')
 *   browser: <script src="type-engine.js"></script> → window.GlowplyType
 *
 *   const engine = GlowplyType.create(core)           // core = glowply-type.json
 *   engine.validate(templateFile)        // format problems, before trusting a template's type file
 *   engine.values(templateFile, choice)  // { 'store-font-heading': 'gfont-cairo', ... } plain values
 *   engine.fromValues(captured)          // on a store: the captured template values → what values() takes
 *   engine.validateValues(values)        // the bounds Store Setup's save checks (PHP mirrors them)
 *   engine.variables(values, { all })    // Breakdance's stored shapes, for saveVariables
 *   engine.sizes(templateFile, values, 'phone')   // px each size token comes to at a breakpoint
 *   engine.check(templateFile)           // minimum-size and line-height results, the switch table
 *   engine.css(templateFile, values)     // the :root block Store Setup's preview injects
 *   engine.lint(text, { css })           // the template rules an html-to-page source or stylesheet breaks
 *   engine.fontsFor('body') / engine.pairs()      // what the Text & fonts step offers
 */
(function (root, factory) {
    if (typeof module === 'object' && module.exports) module.exports = factory();
    else root.GlowplyType = factory();
})(typeof self !== 'undefined' ? self : this, function () {
    'use strict';

    function round(v, d) {
        var p = Math.pow(10, d);
        return Math.round(v * p) / p;
    }
    function isNum(v) {
        return typeof v === 'number' && isFinite(v);
    }

    /* ---- A small CSS reader for the lint: comments, strings, nested @media ---- */

    /** Splits on `sep` outside strings, brackets and parentheses; a backslash escapes the next character. */
    function splitTop(s, sep) {
        var out = [], depth = 0, quote = null, cur = '';
        for (var i = 0; i < s.length; i++) {
            var ch = s[i];
            if (ch === '\\') { cur += ch + (s[i + 1] || ''); i++; continue; }
            if (quote) { cur += ch; if (ch === quote) quote = null; continue; }
            if (ch === '"' || ch === "'") { quote = ch; cur += ch; continue; }
            if (ch === '(' || ch === '[') depth++;
            else if (ch === ')' || ch === ']') depth--;
            if (ch === sep && depth === 0) { out.push(cur); cur = ''; } else cur += ch;
        }
        if (cur.trim()) out.push(cur);
        return out;
    }
    /** Index of the next `ch` at or after `from` that sits outside strings and brackets, or -1. */
    function findTop(text, ch, from) {
        var quote = null, depth = 0;
        for (var i = from; i < text.length; i++) {
            var c = text[i];
            if (c === '\\') { i++; continue; }
            if (quote) { if (c === quote) quote = null; continue; }
            if (c === '"' || c === "'") quote = c;
            else if (c === '[' || c === '(') depth++;
            else if (c === ']' || c === ')') depth--;
            else if (c === ch && depth <= 0) return i;
        }
        return -1;
    }
    function declarations(body) {
        return splitTop(body, ';').map(function (d) {
            var k = d.indexOf(':');
            if (k < 0) return null;
            var value = d.slice(k + 1).trim();
            var important = /!important\s*$/i.test(value);
            return { prop: d.slice(0, k).trim().toLowerCase(), value: value.replace(/!important\s*$/i, '').trim(), important: important };
        }).filter(Boolean);
    }
    /** → { rules: [{ selector, at: ['@media …'], decls }], atRules: ['@import …', '@font-face'] } */
    function parseCss(css) {
        css = String(css).replace(/\/\*[\s\S]*?\*\//g, '');
        var rules = [], atRules = [];
        (function walk(text, at) {
            var i = 0;
            while (i < text.length) {
                var open = findTop(text, '{', i);
                if (open < 0) break;
                var depth = 1, j = open + 1, quote = null;
                for (; j < text.length && depth; j++) {
                    var ch = text[j];
                    if (ch === '\\') { j++; continue; }
                    if (quote) { if (ch === quote) quote = null; continue; }
                    if (ch === '"' || ch === "'") quote = ch;
                    else if (ch === '{') depth++;
                    else if (ch === '}') depth--;
                }
                var stmts = splitTop(text.slice(i, open), ';');
                var head = (stmts.pop() || '').trim();
                stmts.forEach(function (st) { if (st.trim().charAt(0) === '@') atRules.push(st.trim()); });
                var body = text.slice(open + 1, j - 1);
                if (/^@(media|supports|layer|container)\b/i.test(head)) walk(body, at.concat(head));
                else if (head.charAt(0) === '@') atRules.push(head);
                else rules.push({ selector: head, at: at, decls: declarations(body) });
                i = j;
            }
            splitTop(text.slice(i), ';').forEach(function (st) { if (st.trim().charAt(0) === '@') atRules.push(st.trim()); });
        })(css, []);
        return { rules: rules, atRules: atRules };
    }
    /**
     * The <style> blocks of an html-to-page source. A text that doesn't start with a tag is a
     * stylesheet (insert-stylesheet input), even if a comment or data URI inside it holds a tag.
     */
    function styleOf(text, isCss) {
        if (isCss) return text;
        var re = /<style[^>]*>([\s\S]*?)<\/style>/gi, m, out = [];
        while ((m = re.exec(text))) out.push(m[1]);
        if (out.length) return out.join('\n');
        return /^\s*</.test(text) ? '' : text;
    }
    /** class → the tag names it is used on, from the markup of an html-to-page source. */
    function classTags(html) {
        var re = /<([a-z][a-z0-9]*)\b[^>]*?\sclass\s*=\s*(["'])(.*?)\2/gi, m, map = {};
        while ((m = re.exec(html))) {
            m[3].split(/\s+/).filter(Boolean).forEach(function (c) { (map[c] = map[c] || {})[m[1].toLowerCase()] = true; });
        }
        return map;
    }
    /** The classes of a selector's last compound (what the rule styles). */
    function targetClasses(sel) {
        var last = splitTop(sel, ',').map(function (part) {
            var flat = part.replace(/\([^)]*\)/g, '').replace(/\[[^\]]*\]/g, '').trim().split(/[\s>+~]+/);
            return flat[flat.length - 1];
        });
        var out = [];
        last.forEach(function (c) { (c.match(/\.[\w-]+/g) || []).forEach(function (x) { out.push(x.slice(1)); }); });
        return out;
    }

    function create(core) {
        var fonts = core.fonts, rules = core.templateRules, tokens = core.tokens;
        var sizeIds = Object.keys(tokens).filter(function (id) { return tokens[id].kind === 'size'; });
        var leadingIds = Object.keys(tokens).filter(function (id) { return tokens[id].kind === 'leading'; });
        var BREAKPOINTS = ['desktop', 'tablet', 'phone'];

        function font(slug) {
            return Object.prototype.hasOwnProperty.call(fonts, slug) ? fonts[slug] : null;
        }
        function allows(slug, role) {
            var f = font(slug);
            return !!f && f.roles.indexOf(role) >= 0;
        }
        /** Catalog fonts a role may use, in catalog order. */
        function fontsFor(role) {
            return Object.keys(fonts).filter(function (s) { return allows(s, role); });
        }
        /** Shared pairs whose fonts allow their roles (a pair is never shown half-broken). */
        function pairs() {
            return core.pairs.filter(function (p) { return allows(p.heading, 'heading') && allows(p.body, 'body'); });
        }
        /** The CSS value a font Variable prints: the family, then the generic family. */
        function stack(slug) {
            var f = font(slug);
            return f ? '"' + f.family + '", ' + f.generic : '';
        }

        /**
         * The weight closest to `want` among `list`; a tie goes heavier.
         * `above` drops weights at or below it (body-strong must stay bolder than 400).
         */
        function nearestWeight(list, want, above) {
            var pool = list.filter(function (w) { return !(above && w <= above); });
            if (!pool.length) pool = list.slice();
            return pool.reduce(function (best, w) {
                var d = Math.abs(w - want), bd = Math.abs(best - want);
                return d < bd || (d === bd && w > best) ? w : best;
            });
        }

        /**
         * The values Store Setup owns, keyed by Variable id. With no choice they are the template's
         * own; `choice` is { pair: id } or { heading: slug, body: slug } (either may be left out).
         * Always derived from the template file, never from the previous choice, so switching back
         * and forth never drifts and picking the template's fonts restores its values exactly.
         *   size factor: the new font's catalog factor (absolute: every font is sized to look like
         *                Tajawal at the same token size, so the design keeps its visual size)
         *   line-height: the new font's minimum + the room the template left above its own font's minimum,
         *                capped at leadingMax (every catalog minimum is below it)
         *   weight:      the nearest weight the new font ships; body-strong never falls to 400
         * `tpl` is the template's type file, or engine.fromValues() of the values captured at import.
         */
        function values(tpl, choice) {
            var gaps = sourceProblems(tpl);
            if (gaps.length) throw new Error('Not a usable template: ' + gaps.join('; '));
            choice = choice || {};
            if (choice.pair) {
                var p = core.pairs.filter(function (x) { return x.id === choice.pair; })[0];
                if (!p) throw new Error('Unknown pair: ' + choice.pair);
                choice = { heading: p.heading, body: p.body };
            }
            var h = choice.heading || tpl.fonts.heading, b = choice.body || tpl.fonts.body;
            if (!allows(h, 'heading')) throw new Error('Not a catalog heading font: ' + h);
            if (!allows(b, 'body')) throw new Error('Not a catalog body font: ' + b);
            var H = font(h), B = font(b), tH = font(tpl.fonts.heading), tB = font(tpl.fonts.body);
            var cap = function (x) { return Math.min(rules.leadingMax, round(x, 2)); };
            var v = {};
            v['store-font-heading'] = h;
            v['store-font-body'] = b;
            v['store-font-heading-scale'] = H.sizeFactor;
            v['store-font-body-scale'] = B.sizeFactor;
            v['store-font-heading-weight'] = nearestWeight(H.weights, tpl.weights.heading);
            v['store-font-body-strong'] = nearestWeight(B.weights, tpl.weights.bodyStrong, 400);
            v['store-leading-body'] = cap(B.leading.body + (tpl.leading.body - tB.leading.body));
            v['store-leading-ui'] = cap(B.leading.tight + (tpl.leading.ui - tB.leading.tight));
            v['store-leading-heading'] = cap(H.leading.tight + (tpl.leading.heading - tH.leading.tight));
            return v;
        }

        /** What values() needs from its source: catalog fonts in their roles, numeric weights and line-heights. */
        function sourceProblems(tpl) {
            var p = [];
            if (!tpl || typeof tpl !== 'object') return ['no template'];
            var f = tpl.fonts || {}, w = tpl.weights || {}, l = tpl.leading || {};
            if (!allows(f.heading, 'heading')) p.push('fonts.heading is not a catalog heading font');
            if (!allows(f.body, 'body')) p.push('fonts.body is not a catalog body font');
            if (!isNum(w.heading) || !isNum(w.bodyStrong)) p.push('weights.heading and weights.bodyStrong must be numbers');
            if (!isNum(l.body) || !isNum(l.ui) || !isNum(l.heading)) p.push('leading.body, .ui and .heading must be numbers');
            return p;
        }

        /** A number from a stored Variable value: a JSON number, a numeric string, or a unit object's style. */
        function num(x) {
            var n = x && typeof x === 'object' ? parseFloat(x.style) : Number(x);
            return isFinite(n) ? n : NaN;
        }

        /**
         * On a store there is no type file: the import captured the template's own values of the 9
         * Store Setup Variables (glowply_template_type). This turns them back into what values()
         * takes, so Store Setup computes every switch from the template's values.
         */
        function fromValues(vals) {
            vals = vals || {};
            return {
                fonts: { heading: vals['store-font-heading'], body: vals['store-font-body'] },
                weights: { heading: num(vals['store-font-heading-weight']), bodyStrong: num(vals['store-font-body-strong']) },
                leading: { body: num(vals['store-leading-body']), ui: num(vals['store-leading-ui']), heading: num(vals['store-leading-heading']) },
            };
        }

        /**
         * The bounds Store Setup's save checks before writing (PHP mirrors these): every value present,
         * catalog fonts in their roles, factors equal to the catalog's, weights the fonts load (strong
         * above 400), line-heights from the font's minimum to leadingMax. → problem list, empty when fine.
         */
        function validateValues(vals) {
            var p = [], src = fromValues(vals);
            sourceProblems(src).forEach(function (x) { p.push(x); });
            if (p.length) return p;
            var H = font(src.fonts.heading), B = font(src.fonts.body);
            if (num(vals['store-font-heading-scale']) !== H.sizeFactor) p.push('store-font-heading-scale must be ' + H.sizeFactor);
            if (num(vals['store-font-body-scale']) !== B.sizeFactor) p.push('store-font-body-scale must be ' + B.sizeFactor);
            if (H.weights.indexOf(src.weights.heading) < 0) p.push('store-font-heading-weight must be one of ' + H.weights.join(', '));
            if (B.weights.indexOf(src.weights.bodyStrong) < 0 || src.weights.bodyStrong <= 400) p.push('store-font-body-strong must be one of ' + B.weights.filter(function (x) { return x > 400; }).join(', '));
            [['body', B.leading.body], ['ui', B.leading.tight], ['heading', H.leading.tight]].forEach(function (pair) {
                var x = src.leading[pair[0]];
                if (x < pair[1] || x > rules.leadingMax) p.push('store-leading-' + pair[0] + ' must be ' + pair[1] + '–' + rules.leadingMax);
            });
            return p;
        }

        /** The CSS expression a size token is seeded with (a Breakdance unit Variable, unit "custom"). */
        function expr(id) {
            var t = tokens[id];
            if (t.kind !== 'size') throw new Error('Not a size token: ' + id);
            if (t.floorPx) return 'max(' + t.floorPx + 'px, var(--' + t.of + '))';
            var base = 'var(--bde-base-font-size)', scale = 'var(--store-font-' + t.role + '-scale)';
            var parts = [base];
            for (var i = 0; i < (t.ratioPower || 0); i++) parts.push('var(--bde-font-size-ratio)');
            if (t.times && t.times !== 1) parts.push(String(t.times));
            parts.push(scale);
            return 'calc(' + parts.join(' * ') + ')';
        }

        /**
         * Values in the shape Breakdance stores in variables_json_string, keyed by Variable id:
         *   font_family: the catalog slug ("gfont-tajawal"); a family name would print as written and load nothing
         *   number:      a JSON number (factors, weights)
         *   unit:        { number, unit: 'custom', style }; Breakdance prints `style` as written. Sizes hold their
         *                expression, line-heights their unitless value (the line-height picker lists unit Variables only)
         * With opts.all, the fixed size tokens too (the seed); without it, only the ids in `vals` (a Store Setup save).
         */
        function variables(vals, opts) {
            var out = {};
            Object.keys(tokens).forEach(function (id) {
                var t = tokens[id];
                if (t.kind === 'size') {
                    if (opts && opts.all) out[id] = { number: expr(id), unit: 'custom', style: expr(id) };
                    return;
                }
                if (!(id in vals)) return;
                if (t.type === 'unit') out[id] = { number: String(vals[id]), unit: 'custom', style: String(vals[id]) };
                else out[id] = vals[id];
            });
            return out;
        }

        /**
         * What each size token comes to at a breakpoint: `css` is the px the browser uses, `looks`
         * the Tajawal-equivalent px a shopper sees (the size the rules are written in).
         */
        function sizes(tpl, vals, bp) {
            var B = tpl.scale.base, R = tpl.scale.ratio[bp], out = {};
            sizeIds.forEach(function (id) {
                var t = tokens[id];
                if (t.floorPx) return;
                var f = vals['store-font-' + t.role + '-scale'];
                var looks = B * Math.pow(R, t.ratioPower || 0) * (t.times || 1);
                out[id] = { css: round(looks * f, 2), looks: round(looks, 2), role: t.role };
            });
            sizeIds.forEach(function (id) {
                var t = tokens[id];
                if (!t.floorPx) return;
                var of = out[t.of];
                out[id] = { css: round(Math.max(t.floorPx, of.css), 2), looks: round(Math.max(t.floorPx, of.css) / vals['store-font-' + of.role + '-scale'], 2), role: of.role };
            });
            return out;
        }

        /* ---- Format rules: the checker and the seed run these before trusting a type file ---- */

        function validate(tpl) {
            var p = [];
            if (!tpl || typeof tpl !== 'object') return ['Not a JSON object'];
            if (tpl.format !== rules.format) p.push('"format" must be "' + rules.format + '"');
            if (typeof tpl.template !== 'string' || !new RegExp(rules.templateIdPattern).test(tpl.template))
                p.push('"template" must match ' + rules.templateIdPattern + ' (the same id as the colour file)');
            var f = tpl.fonts || {};
            ['heading', 'body'].forEach(function (role) {
                if (!font(f[role])) p.push('fonts.' + role + ': "' + f[role] + '" is not in the catalog');
                else if (!allows(f[role], role)) p.push('fonts.' + role + ': ' + font(f[role]).family + ' may not be the ' + role + ' font');
            });
            var w = tpl.weights || {};
            if (font(f.heading) && font(f.heading).weights.indexOf(w.heading) < 0)
                p.push('weights.heading: ' + w.heading + ' is not a weight ' + font(f.heading).family + ' ships (' + font(f.heading).weights.join(', ') + ')');
            if (font(f.body) && (font(f.body).weights.indexOf(w.bodyStrong) < 0 || !(w.bodyStrong > 400)))
                p.push('weights.bodyStrong: ' + w.bodyStrong + ' must be a weight above 400 that ' + font(f.body).family + ' ships (' + font(f.body).weights.join(', ') + ')');
            var l = tpl.leading || {};
            leadingIds.forEach(function (id) {
                var key = tokens[id].key;
                if (!isNum(l[key]) || l[key] < 1 || l[key] > rules.leadingMax) p.push('leading.' + key + ' must be a number from 1 to ' + rules.leadingMax);
            });
            var s = tpl.scale || {};
            if (!isNum(s.base) || s.base < rules.base.min || s.base > rules.base.max)
                p.push('scale.base must be ' + rules.base.min + '–' + rules.base.max + ' (px)');
            var r = s.ratio || {};
            BREAKPOINTS.forEach(function (bp) {
                var lim = rules.ratio[bp];
                if (!isNum(r[bp]) || r[bp] < lim.min || r[bp] > lim.max) p.push('scale.ratio.' + bp + ' must be ' + lim.min + '–' + lim.max);
            });
            if (isNum(r.desktop) && isNum(r.tablet) && isNum(r.phone) && !(r.desktop >= r.tablet && r.tablet >= r.phone))
                p.push('scale.ratio must not grow as the screen narrows (desktop ≥ tablet ≥ phone)');
            return p;
        }

        /* ---- Checks: what the checker prints ---- */

        /**
         * → { results: [{ level: 'fail'|'warn'|'pass', text }], switches: [{ label, values, notes }] }
         * Line-heights must clear the measured minimum of the font they sit on; sizes must meet the
         * minimums in Tajawal-equivalent px; title-sm must stay above text-lg at every width.
         */
        function check(tpl) {
            var res = [], v = values(tpl), m = rules.minimums;
            var H = font(tpl.fonts.heading), B = font(tpl.fonts.body);
            function need(ok, level, text) { res.push({ level: ok ? 'pass' : level, text: text }); }
            need(tpl.leading.body >= B.leading.body, 'fail', 'leading.body ' + tpl.leading.body + ' ≥ ' + B.family + "'s minimum " + B.leading.body);
            need(tpl.leading.ui >= B.leading.tight, 'fail', 'leading.ui ' + tpl.leading.ui + ' ≥ ' + B.family + "'s minimum " + B.leading.tight);
            need(tpl.leading.heading >= H.leading.tight, 'fail', 'leading.heading ' + tpl.leading.heading + ' ≥ ' + H.family + "'s minimum " + H.leading.tight);
            BREAKPOINTS.forEach(function (bp) {
                var z = sizes(tpl, v, bp);
                var small = Math.min.apply(null, sizeIds.filter(function (id) { return !tokens[id].floorPx; }).map(function (id) { return z[id].looks; }));
                need(z['store-text-base'].looks >= m.bodyLooksPx, 'fail', bp + ': text-base looks ' + z['store-text-base'].looks + 'px ≥ ' + m.bodyLooksPx);
                need(small >= m.smallestLooksPx, 'fail', bp + ': smallest size looks ' + small + 'px ≥ ' + m.smallestLooksPx);
                need(z['store-title-sm'].looks > z['store-text-lg'].looks, 'fail', bp + ': title-sm (' + z['store-title-sm'].looks + ') above text-lg (' + z['store-text-lg'].looks + ')');
                need(z['store-text-field'].css >= m.fieldCssPx, 'fail', bp + ': form fields ' + z['store-text-field'].css + 'px ≥ ' + m.fieldCssPx + ' (phones zoom below it)');
            });
            [H, B].forEach(function (f, i) {
                if (f.harakat !== 'ok') res.push({ level: 'warn', text: f.family + ' draws shadda with a haraka as a separate mark: keep vowelled words out of the ' + (i ? 'body' : 'heading') });
            });
            var switches = [{ label: 'template', values: v }];
            pairs().forEach(function (p) {
                switches.push({ label: 'pair ' + p.id, values: values(tpl, { pair: p.id }) });
            });
            // Every catalog font in each role: a line-height the switch rule had to cap loses the template's room.
            var capped = [];
            ['heading', 'body'].forEach(function (role) {
                fontsFor(role).forEach(function (s) {
                    var c = {}; c[role] = s;
                    var x = values(tpl, c);
                    leadingIds.forEach(function (id) {
                        if (x[id] === rules.leadingMax && tpl.leading[tokens[id].key] < rules.leadingMax) capped.push(font(s).family + ' as ' + role + ' (' + id + ')');
                    });
                });
            });
            if (capped.length) res.push({ level: 'warn', text: 'line-height capped at ' + rules.leadingMax + ' for: ' + capped.join(', ') });
            return { results: res, switches: switches };
        }

        /** The :root block Store Setup's preview injects (font stacks resolved; Breakdance does that on the store). */
        function css(tpl, vals, opts) {
            opts = opts || {};
            var lines = Object.keys(vals).map(function (id) {
                var val = tokens[id].type === 'font_family' ? stack(vals[id]) : vals[id];
                return '  --' + id + ': ' + val + ';';
            });
            if (opts.sizes) {
                sizeIds.forEach(function (id) { lines.push('  --' + id + ': ' + expr(id) + ';'); });
                lines.unshift('  --bde-base-font-size: ' + tpl.scale.base + 'px;', '  --bde-font-size-ratio: ' + tpl.scale.ratio.desktop + ';');
            }
            var out = 'html:root {\n' + lines.join('\n') + '\n}\n';
            if (opts.sizes) {
                out += '@media (max-width: ' + core.breakdance.breakpoints.tablet + 'px) { html:root { --bde-font-size-ratio: ' + tpl.scale.ratio.tablet + '; } }\n';
                out += '@media (max-width: ' + core.breakdance.breakpoints.phone + 'px) { html:root { --bde-font-size-ratio: ' + tpl.scale.ratio.phone + '; } }\n';
            }
            return out;
        }

        /* ---- Lint: the template rules a stylesheet breaks ---- */

        var L = core.lint;
        function lintValue(prop, value) {
            var allowed = L.allowed[prop];
            if (!allowed) return true;
            var v = value.replace(/\s+/g, ' ').trim().toLowerCase();
            return allowed.indexOf(v) >= 0;
        }
        // Family names the lint knows: the catalog and the fonts measured but not offered.
        var KNOWN = {};
        Object.keys(fonts).forEach(function (s) { KNOWN[fonts[s].family.toLowerCase()] = true; });
        (core.measuredNotOffered || []).concat(core.consideredNotMeasured || []).forEach(function (f) { KNOWN[f.toLowerCase()] = true; });
        var GENERIC = /^(serif|sans-serif|system-ui|monospace|cursive|fantasy|ui-serif|ui-sans-serif|ui-monospace|ui-rounded)$/i;
        var TEXT_TAGS = /^(h[1-6]|p|span|a|s|del|ins|li|label|button|strong|em|small|bdi|b|i|dd|dt|td|th|figcaption|blockquote)$/;

        /**
         * Would html-to-page make this :root custom property a font Variable? It types a value as a
         * font when its first family is a registered font (about 1,900 Google families), so:
         * 'fail' for a quoted family, a known family or a stack ending in a generic family,
         * 'warn' for any other bare word, null for colours, lengths, numbers and functions.
         */
        function rootFontLevel(value) {
            var v = value.trim();
            if (/^(#|(rgba?|hsla?|hwb|lab|lch|oklab|oklch|color)\()/i.test(v) || /^(transparent|currentcolor|inherit|initial|unset|none|auto)$/i.test(v)) return null;
            if (/^-?\d*\.?\d+([a-z%]+)?$/i.test(v) || /^[a-z-]+\(/i.test(v)) return null;
            var items = splitTop(v, ',').map(function (x) { return x.trim(); });
            var first = items[0] || '';
            if (/^["']/.test(first) || KNOWN[first.toLowerCase()] || (items.length > 1 && GENERIC.test(items[items.length - 1]))) return 'fail';
            return /^[a-z][\w -]*$/i.test(first) ? 'warn' : null;
        }
        /** The breakpoint html-to-page files an @media under: a built-in max-width, or the raw text (skipped there). */
        function breakpointKey(at) {
            return at.map(function (a) {
                var s = a.replace(/^@media/i, '').toLowerCase().replace(/\s+/g, '').replace(/^only/, '').replace(/^(screen|all)and/, '');
                var m = s.match(/^\(max-width:(\d+(?:\.\d+)?)px\)$/);
                var px = m && Math.round(parseFloat(m[1]));
                return px && core.breakdance.breakpoints.builtIn.indexOf(px) >= 0 ? 'max' + px : a;
            }).join(' | ');
        }

        /**
         * The template rules a stylesheet breaks. `text` is an html-to-page source (its <style> blocks are
         * checked, and its markup tells which tags each class sits on) or, with opts.css, a stylesheet.
         */
        function lint(text, opts) {
            text = String(text);
            var isCss = !!(opts && opts.css);
            var parsed = parseCss(styleOf(text, isCss)), out = [];
            var tagsOf = isCss ? {} : classTags(text);
            function add(level, rule, sel, d, msg) {
                out.push({ level: level, rule: rule, selector: sel, prop: d ? d.prop : '', value: d ? d.value : '', message: msg || L.messages[rule] });
            }
            /** Tags the rule's classes sit on in the markup, and whether every one of them is h1-h6. */
            function usage(sel) {
                var tags = {};
                targetClasses(sel).forEach(function (c) { Object.keys(tagsOf[c] || {}).forEach(function (t) { tags[t] = true; }); });
                var list = Object.keys(tags);
                return { tags: list, heading: list.length > 0 && list.every(function (t) { return /^h[1-6]$/.test(t); }) };
            }
            parsed.atRules.forEach(function (a) {
                if (/^@(import|font-face)\b/i.test(a)) add('fail', 'font-files', a.split(/\s/)[0], null);
            });
            var seen = {}, TYPE = /^(font|line-height|letter-spacing|word-spacing|text-transform|text-align)/;
            parsed.rules.forEach(function (r) {
                var sel = r.selector, has = {}, isRoot = /^:root$/i.test(sel.trim());
                r.decls.forEach(function (d) { has[d.prop] = d.value.toLowerCase().replace(/\s+/g, ' '); });
                var use = usage(sel);
                // html-to-page keeps one rule per selector per breakpoint: a second one replaces the first.
                // Every top-level :root block is read as Variables instead, so those may repeat.
                var key = breakpointKey(r.at) + ' :: ' + sel.replace(/\s+/g, ' ');
                if (!isRoot && seen[key]) add('fail', 'duplicate', sel, null);
                seen[key] = true;
                var typed = r.decls.some(function (d) { return TYPE.test(d.prop); });
                if (typed && splitTop(sel, ',').length > 1) add('warn', 'comma-list', sel, null);
                var langByDir = /\[dir\b/i.test(sel);
                var mediaSize = r.at.some(function (a) { return /^@media/i.test(a); });
                r.decls.forEach(function (d) {
                    var p = d.prop, v = has[p];
                    if (d.important && TYPE.test(p)) add('fail', 'important', sel, d);
                    if (/^--/.test(p)) {
                        if (Object.prototype.hasOwnProperty.call(tokens, p.slice(2))) add('fail', 'owned', sel, d);
                        else if (/^--store-/.test(p)) add('fail', 'owned-store', sel, d);
                        else if (isRoot) { var lv = rootFontLevel(d.value); if (lv) add(lv, 'root-font', sel, d); }
                        return;
                    }
                    if (p === 'font') return add('fail', 'shorthand', sel, d);
                    if (L.forbidden.indexOf(p) >= 0) return add('fail', 'owned-prop', sel, d);
                    if (p === 'letter-spacing' || p === 'word-spacing') { if (!lintValue(p, v)) add('fail', 'spacing', sel, d); return; }
                    if (p === 'text-transform') { if (!lintValue(p, v)) add('fail', 'transform', sel, d); return; }
                    if (p === 'font-style') { if (!lintValue(p, v)) add('fail', 'italic', sel, d); return; }
                    if (p === 'text-align' || p === 'text-align-last') {
                        if (/justify/.test(v)) add('fail', 'justify', sel, d);
                        else if (/^(left|right)$/.test(v)) add('fail', 'physical-align', sel, d);
                        return;
                    }
                    if (p === 'font-family' || p === 'font-size' || p === 'line-height' || p === 'font-weight') {
                        if (!lintValue(p, v)) add('fail', p, sel, d);
                        else if (mediaSize && p === 'font-size') add('warn', 'media-size', sel, d);
                        if (langByDir) add('warn', 'lang', sel, d);
                    }
                    if (p === 'opacity' && parseFloat(v) < 1 && (typed || has.color || has['text-decoration'] || use.tags.some(function (t) { return TEXT_TAGS.test(t); })))
                        add('warn', 'opacity', sel, d);
                });
                // A class used only on h1-h6 inherits the heading font and line-height from global settings.
                var fam = has['font-family'] || (use.heading ? 'var(--store-font-heading)' : ''), size = has['font-size'] || '';
                if (/--store-font-heading/.test(fam) && /--store-text-/.test(size)) add('warn', 'role-mismatch', sel, { prop: 'font-size', value: size });
                if (/--store-font-body/.test(fam) && /--store-title-/.test(size)) add('warn', 'role-mismatch', sel, { prop: 'font-size', value: size });
                var clamp = has['-webkit-line-clamp'] || has['line-clamp'];
                var clips = clamp || /hidden|clip/.test((has.overflow || '') + ' ' + (has['overflow-y'] || '') + ' ' + (has['overflow-block'] || ''));
                var lh = has['line-height'];
                if (clips && lh && lh !== 'var(--store-leading-body)') add('fail', 'clip', sel, { prop: 'line-height', value: lh });
                else if (clamp && !lh) add(use.heading ? 'fail' : 'warn', 'clip-inherit', sel, null);
            });
            if (!isCss && /\sstyle\s*=\s*["'][^"']*(font|line-height|letter-spacing|text-transform)/i.test(text))
                add('warn', 'inline-style', '(inline style attribute)', null);
            return out;
        }

        return {
            font: font, fontsFor: fontsFor, pairs: pairs, stack: stack, nearestWeight: nearestWeight,
            values: values, variables: variables, fromValues: fromValues, validateValues: validateValues,
            expr: expr, sizes: sizes, validate: validate, check: check, css: css, lint: lint,
        };
    }

    return { create: create, parseCss: parseCss };
});
