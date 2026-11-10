/**
 * Glowply colour engine, DRAFT. The one implementation of the rules in
 * glowply-colors.json: it turns a palette's inputs into every token for every
 * section scheme, checks them, and turns them into CSS and Variable values.
 *
 * Plain script on purpose, so the same file runs in node (check-colors.mjs, the
 * seeding tool) and in the browser (Store Setup's preview and save, the import):
 *   node:    const GlowplyColors = require('./colors-engine.js')
 *   browser: <script src="colors-engine.js"></script> → window.GlowplyColors
 *
 *   const engine = GlowplyColors.create(core)              // core = glowply-colors.json
 *   const { schemes, notes } = engine.derive(inputs, extras, pins, { dropFailingPins: true })
 *   engine.validate(templateFile, { fixture })  // format problems, before trusting a colour file
 *   engine.check(schemes, extras, { tone })  // contrast results, for the checker and Store Setup
 *   engine.variables(schemes, extras)  // { 'store-bg': '#FBF8F2', ... } for saveVariables
 *   engine.css(schemes, extras, { variables: false })   // what Glowply prints
 *   engine.dependents(inputs, extras, pins)              // input → scheme → tokens it moves
 *   engine.backgroundSwatches(template, brand)           // the Colours step's background row
 *   engine.resolveBackground(choice, template, brand)    // a saved background choice → its colour
 */
(function (root, factory) {
    if (typeof module === 'object' && module.exports) module.exports = factory();
    else root.GlowplyColors = factory();
})(typeof self !== 'undefined' ? self : this, function () {
    'use strict';

    /* ---- Colour maths: sRGB hex, WCAG 2.x contrast ---------------------- */

    function norm(h) {
        var s = String(h).trim().replace(/^#/, '');
        if (s.length === 3) s = s.split('').map(function (c) { return c + c; }).join('');
        if (!/^[0-9a-f]{6}$/i.test(s)) throw new Error('Not a #RRGGBB colour: ' + h);
        return '#' + s.toUpperCase();
    }
    function isHex(h) {
        try { norm(h); return true; } catch (e) { return false; }
    }
    function rgb(h) {
        var s = norm(h);
        return [1, 3, 5].map(function (i) { return parseInt(s.slice(i, i + 2), 16); });
    }
    function hex(c) {
        return '#' + c.map(function (v) {
            return Math.round(Math.min(255, Math.max(0, v))).toString(16).padStart(2, '0');
        }).join('').toUpperCase();
    }
    /** `amount` of b mixed into a. (glowply_store_setup_brand_mix weights its FIRST argument instead.) */
    function mix(a, b, amount) {
        var A = rgb(a), B = rgb(b);
        return hex(A.map(function (v, i) { return v + (B[i] - v) * amount; }));
    }
    function lum(h) {
        var c = rgb(h).map(function (v) {
            v /= 255;
            return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
        });
        return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
    }
    function contrast(a, b) {
        var x = lum(a), y = lum(b);
        return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05);
    }
    function oklab(h) {
        var c = rgb(h).map(function (v) {
            v /= 255;
            return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
        });
        var l = Math.cbrt(0.4122214708 * c[0] + 0.5363325363 * c[1] + 0.0514459929 * c[2]);
        var m = Math.cbrt(0.2119034982 * c[0] + 0.6806995451 * c[1] + 0.1073969566 * c[2]);
        var s = Math.cbrt(0.0883024619 * c[0] + 0.2817188376 * c[1] + 0.6299787005 * c[2]);
        return [
            0.2104542553 * l + 0.7936177850 * m - 0.0040720468 * s,
            1.9779984951 * l - 2.4285922050 * m + 0.4505937099 * s,
            0.0259040371 * l + 0.7827717662 * m - 0.8086757660 * s,
        ];
    }
    /** Perceptual colour difference (OKLab distance x 100). Unlike contrast it sees hue: a pink badge on white is clearly visible. */
    function deltaE(a, b) {
        var x = oklab(a), y = oklab(b);
        return 100 * Math.sqrt(Math.pow(x[0] - y[0], 2) + Math.pow(x[1] - y[1], 2) + Math.pow(x[2] - y[2], 2));
    }
    /** Black or white, whichever contrasts more with `on`. */
    function pole(on) {
        return contrast(on, '#000000') >= contrast(on, '#FFFFFF') ? '#000000' : '#FFFFFF';
    }
    /** The pole on the other side of `c`. */
    function opposite(c) {
        return lum(c) > 0.5 ? '#000000' : '#FFFFFF';
    }
    function passes(c, ons, min) {
        return ons.every(function (o) { return contrast(c, o) >= min; });
    }
    /** Move c toward the pole of ons[0] in 1% steps until it passes against every `ons`. Returns [colour, how far it moved]. */
    function ensureStep(c, ons, min) {
        var p = pole(ons[0]);
        for (var i = 0; i <= 100; i++) {
            var x = mix(c, p, i / 100);
            if (passes(x, ons, min)) return [x, i / 100];
        }
        return [p, 1];
    }

    function create(core) {
        var bd = core.breakdance || {};

        /* ---- Rules ------------------------------------------------------ */

        function ref(r, ctx) {
            if (typeof r === 'object') return evalRule(r, ctx);
            if (r.charAt(0) === '#') return norm(r);
            if (r === 'base') return ctx.base;
            var parts = r.split(':');
            var pool = { input: ctx.inputs, token: ctx.tokens, 'default': ctx.defaults, fixed: core.fixed }[parts[0]];
            if (!pool) throw new Error('Unknown reference "' + r + '"');
            if (!(parts[1] in pool)) throw new Error('"' + r + '" is not available yet in scheme ' + ctx.scheme);
            return pool[parts[1]];
        }
        function refs(list, ctx) {
            return list.map(function (r) { return ref(r, ctx); });
        }
        function note(ctx, text) {
            ctx.notes.push({ scheme: ctx.scheme, token: ctx.current, text: text });
        }

        function evalRule(rule, ctx) {
            var on, v, step;
            switch (rule.rule) {
                case 'base':
                    return ctx.base;
                case 'input':
                    return ref(rule.from, ctx);
                case 'ink':
                    on = refs(rule.on, ctx);
                    return ensureStep(mix(pole(on[0]), ref(rule.from, ctx), rule.tint), on, rule.min)[0];
                case 'mix': {
                    var a = ref(rule.a, ctx);
                    v = mix(a, ref(rule.b, ctx), rule.amount);
                    if (rule.guard) {
                        var fg = ref(rule.guard.fg, ctx);
                        if (contrast(fg, v) < rule.guard.min) {
                            v = mix(a, opposite(fg), rule.amount);
                            note(ctx, 'mixed away from ' + rule.guard.fg + ' so it stays readable');
                        }
                    }
                    if (!rule.ensure) return v;
                    step = ensureStep(v, refs(rule.ensure.on, ctx), rule.ensure.min);
                    if (step[1]) note(ctx, 'moved ' + Math.round(step[1] * 100) + '% to stay readable');
                    return step[0];
                }
                case 'ensure':
                    step = ensureStep(ref(rule.from, ctx), refs(rule.on, ctx), rule.min);
                    if (step[1]) note(ctx, rule.from + ' moved ' + Math.round(step[1] * 100) + '% to stay readable');
                    return step[0];
                case 'onColor': {
                    var fill = ref(rule.of, ctx), ink = ctx.defaults.text;
                    var light = lum(ink) > 0.5 ? ink : core.fixed.light;
                    var dark = lum(ink) <= 0.5 ? ink : core.fixed.dark;
                    var best = contrast(light, fill) >= contrast(dark, fill) ? light : dark;
                    if (contrast(best, fill) >= 4.5) return best;
                    note(ctx, 'label switched to pure ' + (pole(fill) === '#000000' ? 'black' : 'white'));
                    return pole(fill);
                }
                case 'firstVisible': {
                    on = refs(rule.on, ctx);
                    var candidates = refs(rule.candidates, ctx);
                    var visible = function (c) {
                        return rule.metric === 'deltaE'
                            ? on.every(function (o) { return deltaE(c, o) >= rule.min; })
                            : passes(c, on, rule.min);
                    };
                    var i = candidates.findIndex(visible), used = i < 0 ? candidates.length - 1 : i;
                    if (used !== 0) {
                        // swap lets Store Setup say which colour the store uses instead.
                        ctx.notes.push({
                            scheme: ctx.scheme, token: ctx.current,
                            text: rule.candidates[0] + ' is not visible here; used ' + rule.candidates[used],
                            swap: { from: rule.candidates[0], to: rule.candidates[used] },
                        });
                    }
                    return candidates[used];
                }
                case 'hover': {
                    // Darker on hover, the usual convention. Lighter only when darker can't keep
                    // the label readable or differ visibly (near-black buttons, saturated mid tones).
                    var c = ref(rule.of, ctx), label = ref(rule.label, ctx);
                    var ok = function (h) { return contrast(h, c) >= 1.15 && contrast(h, label) >= 4.5; };
                    var steps = [0.14, 0.17, 0.2, 0.23, 0.26, 0.29, 0.32, 0.35];
                    var poles = ['#000000', '#FFFFFF'];
                    for (var p = 0; p < poles.length; p++) {
                        for (var s = 0; s < steps.length; s++) {
                            if (ok(mix(c, poles[p], steps[s]))) return mix(c, poles[p], steps[s]);
                        }
                    }
                    note(ctx, 'hover barely differs from the button');
                    return mix(c, lum(c) < 0.05 ? '#FFFFFF' : '#000000', 0.14);
                }
                default:
                    throw new Error('Unknown rule "' + rule.rule + '"');
            }
        }

        /** One scheme's tokens. `defaults` is null while deriving the default scheme itself. */
        function deriveScheme(name, inputs, extras, defaults, pins, notes) {
            var scheme = core.schemes[name];
            var ctx = { scheme: name, inputs: inputs, tokens: {}, defaults: defaults, notes: notes };
            if (!defaults) ctx.defaults = ctx.tokens;
            ctx.base = ref(scheme.base, ctx);
            var all = Object.assign({}, core.tokens, extras);
            Object.keys(all).forEach(function (id) {
                if (defaults && all[id].scope === 'global') { ctx.tokens[id] = defaults[id]; return; }
                ctx.current = id;
                var v = evalRule((scheme.overrides && scheme.overrides[id]) || all[id].rule, ctx);
                if (!defaults && pins && pins[id]) v = norm(pins[id]);
                ctx.tokens[id] = v;
            });
            return ctx.tokens;
        }

        function deriveOnce(inputs, extras, pins) {
            var clean = {};
            Object.keys(core.inputs).forEach(function (k) {
                if (!inputs || !inputs[k]) throw new Error('Missing input "' + k + '"');
                clean[k] = norm(inputs[k]);
            });
            var notes = [];
            var first = deriveScheme('default', clean, extras, null, pins, notes);
            var schemes = { 'default': first };
            Object.keys(core.schemes).forEach(function (s) {
                if (s !== 'default') schemes[s] = deriveScheme(s, clean, extras, first, null, notes);
            });
            return { schemes: schemes, notes: notes };
        }

        /**
         * Every token in every scheme for one palette.
         * opts.dropFailingPins: re-derive without any pin that takes part in a
         * failing check (Store Setup, after a merchant changes an input).
         * notes = where a rule had to move or swap a colour, or a pin was dropped.
         */
        function derive(inputs, extras, pins, opts) {
            extras = extras || {};
            var active = Object.assign({}, pins || {}), dropped = [];
            for (;;) {
                var out = deriveOnce(inputs, extras, active);
                if (!(opts && opts.dropFailingPins)) return out;
                var failing = check(out.schemes, extras).filter(function (r) { return r.status === 'fail'; });
                var bad = Object.keys(active).filter(function (id) {
                    return failing.some(function (r) { return r.fg === id || r.bg === id; });
                });
                if (!bad.length) {
                    dropped.forEach(function (id) { out.notes.push({ scheme: 'default', token: id, text: 'pin dropped: it no longer passes its checks' }); });
                    return out;
                }
                bad.forEach(function (id) { delete active[id]; dropped.push(id); });
            }
        }

        /* ---- Checks ----------------------------------------------------- */

        function checksFor(extras) {
            var list = core.checks.slice();
            Object.keys(extras || {}).forEach(function (id) {
                var x = extras[id];
                if (x.use === 'text') list.push({ fg: id, bg: 'bg', min: 4.5 }, { fg: id, bg: 'surface', min: 4.5 });
                if (x.use === 'fill') list.push({ fg: x.on, bg: id, min: 4.5 });
                if (x.use === 'border') list.push({ fg: id, bg: 'bg', min: 3 });
            });
            return list;
        }

        /**
         * Contrast results for every scheme: [{scheme, fg, bg, ratio, min, metric, status}].
         * opts.tone ('light' or 'dark') runs the checks limited to that tone.
         */
        function check(schemes, extras, opts) {
            var tone = opts && opts.tone, results = [];
            Object.keys(schemes).forEach(function (name) {
                var t = schemes[name], def = core.schemes[name];
                var warnings = def.warnings !== false;
                var ctx = { scheme: name, inputs: {}, tokens: t, defaults: schemes['default'], base: t.bg, notes: [] };
                var push = function (c, fgValue, bgValue, bgLabel) {
                    var ratio = c.metric === 'deltaE' ? deltaE(fgValue, bgValue) : contrast(fgValue, bgValue);
                    var warned = warnings && ((c.warn && ratio < c.warn) || (c.warnAbove && ratio > c.warnAbove));
                    var status = ratio < c.min ? 'fail' : warned ? 'warn' : 'pass';
                    results.push({ scheme: name, fg: c.fg, bg: bgLabel, ratio: ratio, min: c.min, metric: c.metric || 'contrast', status: status });
                };
                checksFor(extras).forEach(function (c) {
                    if (c.scope === 'default' && name !== 'default') return;
                    if (c.skipSchemes && c.skipSchemes.indexOf(name) >= 0) return;
                    if (c.tone && c.tone !== tone) return;
                    push(c, t[c.fg], c.bg in t ? t[c.bg] : ref(c.bg, ctx), c.bg);
                });
                (def.extraChecks || []).forEach(function (c) {
                    push(c, t[c.fg], ref(c.bg, ctx), c.label || 'extra');
                });
            });
            return results;
        }

        /* ---- Format rules ----------------------------------------------- */

        var REF_KEYS = ['from', 'a', 'b', 'of', 'label', 'on', 'candidates'];

        /** Every reference a rule makes, including nested rule objects, ensure.on and guard.fg. */
        function ruleRefs(rule, out) {
            out = out || [];
            REF_KEYS.forEach(function (key) {
                [].concat(rule[key] == null ? [] : rule[key]).forEach(function (r) {
                    if (typeof r === 'object') ruleRefs(r, out);
                    else out.push(r);
                });
            });
            if (rule.ensure) ruleRefs({ on: rule.ensure.on }, out);
            if (rule.guard) out.push(rule.guard.fg);
            return out;
        }

        /** Problems with one extra's rule: refs must name inputs, core tokens, earlier extras or fixed colours. */
        function extraRuleProblems(id, x, earlier) {
            if (!x.rule || typeof x.rule !== 'object') return ['extra "' + id + '" needs a rule'];
            var problems = [];
            ruleRefs(x.rule).forEach(function (r) {
                var parts = String(r).split(':'), kind = parts[0], name = parts[1];
                var known = r === 'base'
                    || (kind === 'input' && name in core.inputs)
                    || (kind === 'fixed' && name in core.fixed)
                    || ((kind === 'token' || kind === 'default') && (name in core.tokens || earlier.indexOf(name) >= 0));
                if (String(r).charAt(0) === '#') {
                    if (x.use !== 'decorative') problems.push('extra "' + id + '" uses the literal ' + r + '; only decorative extras may');
                } else if (!known) {
                    problems.push('extra "' + id + '" refers to "' + r + '", which is not an input, core token, earlier extra or fixed colour');
                }
            });
            return problems;
        }

        /**
         * Format problems in a template colour file, as plain strings ([] = valid).
         * opts.fixture: a test file, exempt from the palette count and the launch tones.
         * The checker runs it on every file; the import and Store Setup run it before
         * trusting a file they fetched.
         */
        function validate(tpl, opts) {
            var fixture = !!(opts && opts.fixture), problems = [];
            if (!tpl || typeof tpl !== 'object') return ['not a template colour file'];
            var extras = Object.keys(tpl.extras || {}).map(function (id) { return [id, tpl.extras[id]]; });
            if (tpl.format !== 'glowply-template-colors/0.1') problems.push('format must be glowply-template-colors/0.1');
            if (!tpl.template) problems.push('template id is missing');
            else if (!new RegExp(core.templateIdPattern).test(tpl.template))
                problems.push('template id "' + tpl.template + '" must be a lowercase slug (a-z, 0-9, -), not an address');
            if (['light', 'dark'].indexOf(tpl.tone) < 0) problems.push('tone must be light or dark');
            else if (!fixture && core.launchTones.indexOf(tpl.tone) < 0)
                problems.push('tone "' + tpl.tone + '" is not accepted for launch (launchTones: ' + core.launchTones.join(', ') + '); see COLORS.md "Decisions in this draft"');
            if (extras.length > core.extras.maxExtras) problems.push(extras.length + ' extras, max ' + core.extras.maxExtras);
            extras.forEach(function (e, i) {
                var id = e[0], x = e[1] || {};
                if (id in core.tokens) problems.push('extra "' + id + '" reuses a core token name');
                if (String(x.cssName || '').indexOf(core.extras.cssPrefix) !== 0) problems.push('extra "' + id + '" cssName must start with ' + core.extras.cssPrefix);
                if (core.extras.uses.indexOf(x.use) < 0) problems.push('extra "' + id + '" use must be one of ' + core.extras.uses.join(', '));
                if (core.extras.scopes.indexOf(x.scope) < 0) problems.push('extra "' + id + '" scope must be one of ' + core.extras.scopes.join(', '));
                if (x.use === 'fill' && !(x.on in core.tokens)) problems.push('extra "' + id + '" is a fill and needs "on" set to a core token');
                if (!x.job) problems.push('extra "' + id + '" needs a job');
                problems = problems.concat(extraRuleProblems(id, x, extras.slice(0, i).map(function (p) { return p[0]; })));
            });
            if (!Array.isArray(tpl.palettes)) return problems.concat(['palettes must be a list']);
            var n = tpl.palettes.length;
            if (!fixture && (n < 3 || n > 4)) problems.push(n + ' palettes; a template ships 3-4');
            tpl.palettes.forEach(function (p, i) {
                p = p || {};
                var label = p.id ? 'palette "' + p.id + '"' : 'palette ' + (i + 1);
                if (!p.id) problems.push(label + ' needs an id');
                if (!p.name || !p.name.ar || !p.name.en) problems.push(label + ' needs an Arabic and an English name');
                Object.keys(core.inputs).forEach(function (k) {
                    if (!p.inputs || !p.inputs[k]) problems.push(label + ' is missing input "' + k + '"');
                    else if (!isHex(p.inputs[k])) problems.push(label + ' input "' + k + '" is not a #RRGGBB colour');
                });
                Object.keys(p.pins || {}).forEach(function (k) {
                    if (k === 'bg') problems.push(label + " pins bg; set the bg input instead (a pin would override the merchant's background)");
                    else if (!(k in core.tokens) || core.tokens[k].scope === 'global') problems.push(label + ' pins "' + k + '", which is not a scheme token');
                    if (!isHex(p.pins[k])) problems.push(label + ' pin "' + k + '" is not a #RRGGBB colour');
                });
                if (p.inputs && isHex(p.inputs.bg)) {
                    var l = lum(p.inputs.bg);
                    if (tpl.tone === 'light' && l < 0.6) problems.push(label + ' background is too dark for a light template');
                    if (tpl.tone === 'dark' && l > 0.1) problems.push(label + ' background is too light for a dark template');
                }
            });
            return problems;
        }

        /* ---- Background swatches --------------------------------------- */

        function toneOf(template) {
            return template && template.tone === 'dark' ? 'dark' : 'light';
        }

        /**
         * The colour of a stored background choice, or null when it no longer applies:
         *   { kind: 'palette', palette: <id> }   that palette's background
         *   { kind: 'plain' }                    white (near-black for a dark template)
         *   { kind: 'brandTint', amount: n }     the brand colour mixed into the plain colour
         * Store Setup saves the choice, not the colour, so a brand tint follows the brand.
         */
        function resolveBackground(choice, template, brand) {
            var cfg = core.background[toneOf(template)];
            if (!choice) return null;
            if (choice.kind === 'palette') {
                var p = (template.palettes || []).filter(function (x) { return x.id === choice.palette; })[0];
                return p && isHex(p.inputs.bg) ? norm(p.inputs.bg) : null;
            }
            if (choice.kind === 'plain') return norm(cfg.plain);
            if (choice.kind === 'brandTint') {
                var allowed = cfg.brandTints.some(function (t) { return t.amount === choice.amount; });
                return allowed && isHex(brand) ? mix(cfg.plain, norm(brand), choice.amount) : null;
            }
            return null;
        }

        /**
         * The swatch row for one template and the merchant's current brand colour:
         * [{ choice, label: {ar, en}, value }], in core.background order, near-duplicates
         * dropped (the earlier one stays), at most core.background.maxCount. On a light
         * template a brand tint is left out when white product photos would show as boxes on it.
         */
        function backgroundSwatches(template, brand) {
            var tone = toneOf(template), cfg = core.background[tone], bg = core.background, out = [];
            var palettes = template.palettes || [];
            var add = function (choice, label, photoSafeOnly) {
                var value = resolveBackground(choice, template, brand);
                if (!value) return;
                if (photoSafeOnly && tone === 'light' && deltaE('#FFFFFF', value) > cfg.maxPhotoEdge) return;
                if (out.some(function (s) { return deltaE(s.value, value) < 1; })) return;
                out.push({ choice: choice, label: label, value: value });
            };
            var fromPalette = function (p) {
                var name = p.name || {};
                return { ar: bg.fromPaletteLabel.ar.replace('%s', name.ar || p.id), en: bg.fromPaletteLabel.en.replace('%s', name.en || p.id) };
            };
            if (palettes[0]) add({ kind: 'palette', palette: palettes[0].id }, bg.templateLabel, false);
            add({ kind: 'plain' }, cfg.plainLabel, false);
            cfg.brandTints.forEach(function (t) { add({ kind: 'brandTint', amount: t.amount }, t.label, true); });
            palettes.slice(1).forEach(function (p) { add({ kind: 'palette', palette: p.id }, fromPalette(p), false); });
            return out.slice(0, bg.maxCount);
        }

        /* ---- Output ----------------------------------------------------- */

        function outValue(def, v) {
            if (!def.alpha) return v;
            var c = rgb(v);
            return 'rgb(' + c[0] + ' ' + c[1] + ' ' + c[2] + ' / ' + def.alpha + ')';
        }

        /** The Breakdance Variable values: default-scheme tokens and extras, alpha applied, keyed by css name. */
        function variables(schemes, extras) {
            var all = Object.assign({}, core.tokens, extras || {}), out = {};
            Object.keys(schemes['default']).forEach(function (id) {
                out[all[id].cssName] = outValue(all[id], schemes['default'][id]);
            });
            return out;
        }

        /**
         * CSS for one palette, in three parts:
         *   1. :root token values. On a store these ARE the Breakdance Variables,
         *      which Breakdance prints itself; pass { variables: false } to leave them out.
         *   2. The Breakdance remap at core.breakdance.rootRemapSelector, for the
         *      variables no global setting reaches.
         *   3. One class per scheme: its token values, the same remap and the
         *      composite variables (so Breakdance's own colours follow the scheme),
         *      and the section's own background and text colour.
         * opts.scope prefixes every selector, for previews that show several
         * palettes on one page.
         */
        function css(schemes, extras, opts) {
            opts = opts || {};
            var all = Object.assign({}, core.tokens, extras || {});
            var remap = bd.schemeRemap || {}, composites = bd.schemeComposites || {};
            var name = function (id) { return all[id].cssName; };
            var remapLines = Object.keys(remap).map(function (v) {
                return '  --' + v + ': var(--' + name(remap[v]) + ');';
            });
            var compositeLines = Object.keys(composites).map(function (v) {
                return '  --' + v + ': ' + composites[v].replace(/\{([a-z-]+)\}/g, function (m, id) { return 'var(--' + name(id) + ')'; }) + ';';
            });
            var block = function (selector, lines) { return selector + ' {\n' + lines.join('\n') + '\n}\n'; };
            var out = '';

            if (opts.variables !== false) {
                var vars = variables(schemes, extras);
                out += block(opts.scope || ':root', Object.keys(vars).map(function (n) { return '  --' + n + ': ' + vars[n] + ';'; }));
            }
            if (remapLines.length) out += block(opts.scope || bd.rootRemapSelector || ':root', remapLines);

            Object.keys(schemes).forEach(function (s) {
                var def = core.schemes[s], t = schemes[s];
                var transparent = def.outputTransparent || [];
                var lines = Object.keys(t).filter(function (id) { return all[id].scope !== 'global'; }).map(function (id) {
                    return '  --' + name(id) + ': ' + (transparent.indexOf(id) >= 0 ? 'transparent' : outValue(all[id], t[id])) + ';';
                });
                lines = lines.concat(remapLines, compositeLines);
                lines.push('  background-color: var(--' + name('bg') + ');', '  color: var(--' + name('text') + ');');
                out += block((opts.scope ? opts.scope + ' ' : '') + '.' + def['class'], lines);
            });
            return out;
        }

        /**
         * Which tokens each input currently moves, per scheme: { brand: { default: ['bg', ...], inverse: [...] } }.
         * Found by re-deriving with the input nudged darker and lighter, so it reflects
         * this palette (a button that fell back to brand moves with brand, not button).
         * Drives Store Setup's "where is this colour used" ring.
         */
        function dependents(inputs, extras, pins) {
            var base = deriveOnce(inputs, extras || {}, pins).schemes, out = {};
            Object.keys(core.inputs).forEach(function (k) {
                var moved = {};
                ['#000000', '#FFFFFF'].forEach(function (p) {
                    var nudged = Object.assign({}, inputs);
                    nudged[k] = mix(norm(inputs[k]), p, 0.5);
                    var next = deriveOnce(nudged, extras || {}, pins).schemes;
                    Object.keys(base).forEach(function (s) {
                        Object.keys(base[s]).forEach(function (id) {
                            if (base[s][id] !== next[s][id]) (moved[s] = moved[s] || {})[id] = true;
                        });
                    });
                });
                out[k] = {};
                Object.keys(moved).forEach(function (s) { out[k][s] = Object.keys(moved[s]); });
            });
            return out;
        }

        return {
            derive: derive, check: check, validate: validate, variables: variables, css: css, dependents: dependents,
            backgroundSwatches: backgroundSwatches, resolveBackground: resolveBackground,
        };
    }

    return { create: create, norm: norm, isHex: isHex, mix: mix, lum: lum, contrast: contrast, deltaE: deltaE };
});
