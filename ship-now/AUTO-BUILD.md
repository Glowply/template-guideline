# The automatic template builder

What the scheduled task `glowply-template-builder` does in one run. The owner asked for it on 2026-12-31: when the Store categories page needs a template, one is built, checked, switched on in the picker and pushed to GitHub, with nobody asked ([OWNER-RULES.txt](../OWNER-RULES.txt) rule 11). Nobody looks at the design before merchants do, so the checks here are the only review it gets. When one can't be passed, leave the design switched off and say so: a missing template costs little, a bad one is seen by every new merchant.

The daily task `glowply-store-categories-daily` places the stores, adds the new store categories, and matches the designs to them, at about 9 AM. This one starts by itself at 10 AM, and again at 2 PM in case the first was missed. The daily task can't start it: a run can't start another one without a person's approval.

Read before the first build of a run: [OWNER-RULES.txt](../OWNER-RULES.txt), [themes/README.md](themes/README.md) and [PHOTOS.md](PHOTOS.md). Run the commands with the Bash tool from `ship-now/`.

## 1. What to build

```
git -C .. fetch origin && git -C .. status -sb | head -1
node tools/next-templates.js 3 --start
```

- When GitHub has commits that aren't here, `git merge origin/main` first. If that conflicts, `git merge --abort`, build nothing and report it.
- `--start` marks the run as going, so a second one can't build beside it. **However the run ends, finish with `node tools/next-templates.js --done`,** except when the answer was "another run started".
- `ready: false`: report `why` and stop. There is nothing to fix here, with one exception: a `skipped` category that has no picker type (section 5).
- **Designs not matched to a category** is the usual answer after a run: the numbers would be too high until the daily task has matched the new designs. Don't match them here.
- Build the `picks`, at most **three a run**, one at a time and in that order. Each pick gives the category, how many stores sell there, the picker type (`type`), the layouts still free in that type (`free_layouts`) and the designs already there (`there`). `only`, where present, limits what the design may show.
- A demo file, or a design that is switched off, may be left from a run that stopped: it's under `there`, marked `off`, with `auto` in its demo file. Finish that one first. **Any other design that is off is waiting for the owner. Never switch it on.**

## 2. Write the demo file

`themes/<layout>/demos/<name>.json`, with `"auto": "<today, YYYY-MM-DD>"` and `"for": "<the category's key>"` after `slug`.

1. **Pick the shop.** One small Egyptian shop that belongs in the category and sells something the designs in `there` don't. A second design for women's clothing sells a different kind of clothes from the first, not the same ones in another colour.
2. **Pick the layout** from `free_layouts` only. Read `mood`, `photos` and `text` in the `theme.json` of three or four candidates and look at one of their demos on the library. Take the one whose blocks this shop can fill honestly. If a block would have to be bent (an "occasions" block for spare parts), take another.
3. **Copy the shape** of an existing demo of that layout, never its words. Every slot under `text` and `photos` in theme.json has to be filled.
4. **Words:** Egyptian Arabic, plain, written for this shop. No invented reviews, delivery promises, timers, discounts, guarantees or health claims. `picker.name` is «<layout's Arabic name> · <what it sells>»; the part after the dot is what the merchant reads, so it must say it in two to four words.
5. **Prices** a shopper in Egypt would believe, in EGP. Six products, four of them featured, two on sale. The first featured product is the one some layouts hang on the hero photo, so make it the thing in that photo.
6. **Photos** by PHOTOS.md. Choose from sheets, then look at each chosen photo at full size:
   ```
   python -I tools/find-photos.py <scratchpad>/sheet.png "linen robe|vertical|8" "slippers|horizontal|8"
   ```
   - Prefer products on their own. No brand, no writing, no face.
   - White text lies on some photos (see the slot's note): the part under the text has to be dark or plain.
   - Generate a photo on fal.ai only when Pixabay and Pexels have nothing that fits (rule 3), **at most six in a whole run**. When a shop needs more than that, choose another shop.
7. **Colours:** the original and two alternatives that fit the shop, by the lightness rules in BUILD-PROMPT rule 1.
8. `node tools/build-demo.js check-file <demo.json>` until it says ok. It refuses a photo another demo has and anything on the block list. Never get round it with `same_photos_as`: that key is for the owner's own rebuilds.

## 3. Build and check

```
node tools/build-demo.js run <demo.json>           # the site, and its entry in the list, switched off
node tools/page-check.js <demo.json>               # home, shop, product, cart at 1440 and 390, and every palette
```

Both must finish without a problem. The page check takes about two minutes; run it alone, not beside other builds. When it says a page "could not be opened" or "photo not loaded", the connection may be slow: run it once more before you look for a fault.

**Then look at the pictures yourself** (the folder is in the last line). At full size: the home page at both widths, then the shop and product pages, then each palette. It passes when every answer is yes:

- Is every word easy to read, also where it lies on a photo?
- Does each photo show what its text and product name say?
- Is every subject whole: nothing important cut at an edge, on the phone too?
- Do the photos look like one shoot, and the six products like one catalogue?
- Does it look like a different shop from the designs in `there`, not the same one repainted?
- Would you show it to a merchant as the shop they could have?

Fix what fails in the demo file, then `run <demo.json> data layout` and check again. A changed product name needs `wp post update` first (README, "The layout kit"). After three rounds without a pass, stop working on it: it stays switched off, and the report says what is wrong.

## 4. Switch it on

```
node tools/build-demo.js run <demo.json> thumb on
```

`thumb` takes the picker's picture. `on` repeats the whole page check, and refuses when a page fails, when the entry has no picture or when the type already has that layout. Merchants who open the picker see the design at once. Then open `https://glowplylibrary.com/wp-content/glowply_websites.json` and confirm that the entry is there with its picture.

To take back a design that turns out wrong: `node tools/build-demo.js run <demo.json> off`. **Never delete** a site, an entry, a photo or a file (rule 4), and never switch off a design this task didn't build.

## 5. A new category

New categories in the Store categories tree are added by the daily task. The picker only needs a new **store type** when a whole new top category appears, one `next-templates.js` reports with "no picker type". Then:

1. Look at the picker's types first (`CATEGORY_LABELS` in `modules/onboarding/assets/picker.js` of `glowply-builder-patch`). When one of them already says it to a merchant, add the category to `TYPE` in `tools/next-templates.js` and go on. Most cases end here.
2. Otherwise add the type. Work in a fresh clone in the scratchpad, never in the checkout under Local Sites, where other sessions work:
   ```
   git clone --depth 20 https://github.com/Glowply/glowply-builder-patch.git <scratchpad>/builder-patch
   ```
   Add the label in Arabic (the words a shopper uses) and in English, add the slug to `CATEGORY_ORDER`, and raise the version in both places in `glowply-builder-patch.php`. `node --check` the file, run the tests in `tools/tests` that mention the picker, look at the diff, then commit and push to `main` (also with `GLOWPLY_LINEAR=none`, unless a Linear task asks for that store type: then post its release comment first, as the push check explains). New stores get it from there. Existing stores don't need it: the picker is what a merchant sees while a store is new.
3. Add the category to `TYPE` here, and run `node --test tools/next-templates.test.js`.

One new type a run at most. A blocked category (rule 8) never gets a type.

## 6. When a type has used every layout

`skipped` says "it needs a new layout". Then that is the whole run: one new layout, and one demo on it.

- Build it by [BUILD-PROMPT.md](BUILD-PROMPT.md) with the kit (`tools/layout-kit.php`, copy `khotwa`), Impeccable for the direction and the build, then unslop for the finish. It has to differ from the layouts in that type in structure (header, hero, how categories and products are shown), not in colours.
- Add its slots to PHOTOS.md and a row to the README table.
- Judge it on the test store, as rule 7 asks: `node tools/real-store-check.js run <demo.json> https://donotremovetest.myglowply.com/ --ssh <the login in themes/README.md>`. It passes when the report is clean and the store still looks cared for in both passes. If the test store is in use or can't be reached, the design stays switched off until a later run.

## 7. Save and push

1. Add each design to the README's theme table: the demo file, its address, its blog number and "built by the automatic builder, <date>".
2. Send the layout list to the library: `echo "cd ~/public_html && wp $(node tools/layout-list.js command)" | ssh -o BatchMode=yes "$(cat ~/.glowply/library-ssh.txt)" bash -s`. It answers "33 layouts saved", or more.
3. Commit **only the files this run wrote**, by name: other sessions may have work in the same folder. Never `git add -A`, never `stash`, `reset` or `checkout` a file you didn't write.
4. `GLOWPLY_LINEAR=none git push origin main`. The owner's push check asks every push which Linear task it ships, and no task covers the templates this builds. If GitHub has moved on, fetch, merge and push again. Never force a push.

No address of a server, no key and no merchant's name goes into a commit: the repository is public.

## 8. The report

The last message of the run, in plain words, for an owner who isn't a developer:

- what was built, each with its link, the category it's for and how many stores sell there;
- how many templates are still needed after it;
- what stayed switched off, and why;
- new store types, and AI photos used;
- anything the owner has to decide. Say "nothing" when there is nothing.
