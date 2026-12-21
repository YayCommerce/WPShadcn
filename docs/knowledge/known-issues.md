---
area: known-issues
updated: 2026-12-21
updated_ref: dc89996
covers: [readme.txt, README.md, style.css, theme.json, styles/, composer.json, tools/, run.sh, phpcs.xml, BUILD-RELEASE.sh, .distignore, inc/Core.php, inc/DarkMode.php, inc/Integrations/WooCommerce.php]
---
# Known issues

> Update when: one of these is fixed or confirmed intentional, a stated requirement (PHP, WP, licence, tags) changes, or the build or tooling changes.

None of the configured commands (`composer install`, `bash BUILD-RELEASE.sh`) were run while writing this. There is no lint, test or typecheck command in `.yay/config.json`, and no tests.

## Requirements don't match the code

- **PHP floor.** `style.css` and `readme.txt` say `Requires PHP: 5.3`, `.yay/config.json` has `requires.php: "5.3"` (so the kit's rule says "PHP 5.3+"), `README.md` says 7.4, `composer.json` says `>=7.0`, and `phpcs.xml` tests `7.2-`. The code actually needs **PHP 7.1**: `private const` in `inc/Patterns/CheckoutLayout.php` (7.1), `??` in `inc/Blocks/SvgImage/Caller.php` (7.0), `...$args` in `inc/Traits/SingletonTrait.php` (5.6), traits (5.4). Until this is settled, write code that runs on 7.1 and don't add newer syntax.
- **WordPress floor.** `style.css` says `Requires at least: 6.4`, and `readme.txt` has no `Requires at least` line. `theme.json` is `version: 3`, and `styles/blocks/*.json` are block style variations. WordPress introduced both in 6.6. `phpcs.xml` sets `minimum_supported_wp_version` to 5.2.
- The header toggle uses `<!-- wp:icon … /-->` (`patterns/header-1.php`, `patterns/header-2.php`, since `e381e7d`). Which WordPress version ships that block was not checked (see Open questions).

## readme.txt and style.css

- The FAQ says colours are customised "through the WordPress Customizer (Appearance > Customize)". This is a block theme with no `customize_register` code, so colours are set in the Site Editor (`theme.json` palette).
- **Licence mismatch:** the `readme.txt` header and `style.css` say `GPLv3 or later`, but the `== License ==` section says "GNU General Public License v2 or later".
- **`style-variations` tag** in `style.css` `Tags:`, but there are no global style variations (`styles/*.json`). `styles/` only holds `styles/blocks/`. Other tags have nothing behind them in code either: `footer-widgets` (no `register_sidebar`), `left-sidebar`/`right-sidebar`, `custom-menu` (no `register_nav_menus`). This was not checked against the WordPress.org tag rules.
- `readme.txt` `Tags:` (3) and `style.css` `Tags:` (27) differ.
- Smaller things: the Installation step says to find "WP Shadcn" but the theme name is `Shadcn`; "Getting Started" numbering starts at 2; `README.md` still shows version 1.0.0.

## Build and release

- **`vendor/` is gitignored but required.** `functions.php` requires `vendor/autoload.php`, so a fresh clone fatals until `composer install` runs. `BUILD-RELEASE.sh` zips the working tree as it is (minus `.distignore`) and never runs Composer, so `vendor/` must exist before packaging. It keeps `vendor/composer` and `vendor/autoload.php` and drops only `vendor/bin` and `vendor/squizlabs`.
- **Run `BUILD-RELEASE.sh` from the theme root.** Its first step is `rm -rf "$(pwd)/release"`, before it resolves `THEME_DIR`. Run from elsewhere, it deletes `./release` in that directory.
- **`.distignore` misses harness files.** It excludes `.claude/`, `docs/`, `plans/`, `CLAUDE.md`, but not `.yay/`, `.github/`, `REVIEW.md` or `README.md`, so those would ship in the zip.
- The output is `release/shadcn-<Version from style.css>.zip`, matching `package.output` in `.yay/config.json`.

## Tooling leftovers

- `tools/composer.json`: the `cs-log` script points at `../includes` (no such directory), and `lint`/`lint-fix` call a bare `phpcs`/`phpcbf`. phpcs is not wired into `.yay/config.json`.
- `run.sh dev` runs `yarn run dev`, but there is no package.json. JS is plain `wp.*` scripts with no build.

## Looks wrong, check before "fixing"

- `Core::starter_content_setup()` declares widgets for `sidebar-1`, `panel_1`–`panel_4` theme mods and `top`/`social` menus. The theme registers none of these; it looks copied from a classic theme.
- `DarkMode::enqueue_scripts()` localizes `shadcn.ajax_url` and a `shadcn_nonce` nonce that `assets/js/dark-mode.js` never reads, and no handler verifies.
- `inc/Integrations/WooCommerce.php` enqueues the three WooCommerce stylesheets even when WooCommerce is not active.
- `CLAUDE.md` above the project block still had the previous harness's instructions after the harness install (`dc89996`); they were replaced by this block in the knowledge commit.

## Open questions

1. What is the real PHP floor: 5.3 (config/readme), 7.0 (composer), 7.1 (code), or 7.4 (README.md)? Fix `style.css`, `readme.txt` and `.yay/config.json` to match.
2. What is the real WordPress floor? `theme.json` v3 and `styles/blocks/` suggest 6.6. Is the `core/icon` block used by the dark-mode toggle available on every supported version?
3. Licence: GPLv3-or-later (header) or GPLv2-or-later (`== License ==`)?
4. Should `style-variations` and the other unbacked tags be dropped, or should global style variations be added?
5. Is the classic-theme starter content intentional, or should it be removed or rewritten for a block theme?
6. Should `.distignore` exclude `.yay/`, `.github/`, `REVIEW.md` and `README.md`?
7. Should `BUILD-RELEASE.sh` run `composer install --no-dev` itself so the zip never depends on local `vendor/` state?
8. Should a `lint` command (phpcs via `tools/`) be added to `.yay/config.json`?
