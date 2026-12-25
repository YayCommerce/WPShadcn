---
area: known-issues
updated: 2026-12-25
updated_ref: dc89996
covers: [readme.txt, README.md, style.css, theme.json, styles/, composer.json, tools/, run.sh, phpcs.xml, BUILD-RELEASE.sh, .distignore, inc/Core.php, inc/DarkMode.php, inc/Integrations/WooCommerce.php]
---
# Known issues

> Update when: one of these is fixed or confirmed intentional, a stated requirement (PHP, WP, licence, tags) changes, or the build or tooling changes.

None of the configured commands (`composer install`, `bash BUILD-RELEASE.sh`) were run while writing this. There is no lint, test or typecheck command in `.yay/config.json`, and no tests.

## Requirements
- **WordPress 7.0, PHP 7.4** since 1.2.1, in `style.css`, `readme.txt`, `README.md`, `composer.json` and `.yay/config.json`. The header's light/dark button is a `core/icon` block (`patterns/header-1.php`, `patterns/header-2.php`): on WordPress 6.9 the site works but the button is missing, on 7.0 it is there (checked 2026-12-25). `phpcs.xml` still sets `minimum_supported_wp_version` to 5.2.
- `readme.txt` `Tags:` (3) and `style.css` `Tags:` differ.

## Build and release

- **`vendor/` is gitignored but required.** `functions.php` requires `vendor/autoload.php`, so a fresh clone fatals until `composer install` runs. `BUILD-RELEASE.sh` zips the working tree as it is (minus `.distignore`) and runs `composer install --no-dev` only when `vendor/autoload.php` is missing. It keeps `vendor/composer` and `vendor/autoload.php` and drops only `vendor/bin` and `vendor/squizlabs`.
- `.distignore` needs a newline after its last line: the script skips a line without one. A new dev file in the theme root needs a line there, or it ships.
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

1. Is the classic-theme starter content intentional, or should it be removed or rewritten for a block theme?
2. Should a `lint` command (phpcs via `tools/`) be added to `.yay/config.json`?
