# CLAUDE.md

<!-- yay:managed:start v=0.44.0 -->
<!-- Kit-managed by the yay plugin 0.44.0. Don't edit this block; run /yay:harness-update. Project knowledge goes in the yay:project block below. -->
## How we work here

This repo uses the **yay** harness. Work through its skills so every developer and every Claude session follows the same flow:

| Step | Skill | Writes |
|---|---|---|
| Not sure? Say it in plain words | `/yay:go` | nothing: shows what's next, or picks the skill below |
| Ask a question, change nothing | `/yay:ask` | nothing: an answer with `file:line` proof, or 2-3 approaches and a pick |
| Plan the roadmap | `/yay:roadmap` | the roadmap (`R-<n>`): the vision, then one file per version with its missions and items |
| Describe an item for developers | `/yay:roadmap --brief=R-<n>` | `docs/briefs/` (what the item is: flow, rules, out of scope, done when) |
| Explore an idea | `/yay:brainstorm` | `docs/brainstorms/` (`BS-<n>`) |
| Design a UI | `/yay:design` | `docs/designs/` (`UX-<n>`) |
| Decide the work | `/yay:plan` | `docs/plans/` (`P-<n>`) |
| Build it | `/yay:implement` | worktree, branch, commits, PR |
| Find a bug's cause | `/yay:debug` | `docs/bugs/` (`B-<n>`) |
| Fix a bug | `/yay:fix` | worktree, branch, commits, PR |
| Test build for QA | `/yay:release --bundle` | `release/bundles/<slug>-<x.y.z>-rc.<n>/` |
| Ship | `/yay:release` → merge → `/yay:release --tag-only` | readme.txt changelog, `docs/releases/`, checked bundle, tag |
| Keep docs true | `/yay:knowledge-update` | this file's project block, `docs/knowledge/` |
| Urgent work off the roadmap | `/yay:issue` | a GitHub issue (English) + `docs/backlog/` (`BL-<n>`) linked to it |
| Free disk from old test sites | `/yay:cleanup` | removes test sites of merged or deleted work (also automatic) and merged worktrees; `/yay:archive` runs it |

- A worked example from roadmap to release tag, with the exact prompts, is in `docs/yay-workflow.md`.
- Each skill checks for the previous step's output and says when it's missing. You can still run any skill on its own.
- Lost? `yayh status` lists the work in flight in every worktree, most urgent first, each with the command that moves it on. `yayh next [ID]` prints just that command.
- The repo's commands, editions, branches and generated paths are in `.yay/config.json`. Read them with `yayh config get <key>`; never guess a command.
- Get IDs and slugs from `yayh id next <R|BS|P|B|BL|UX>` and `yayh slug "<text>"`.
- Git: branches are `<type>/<slug>`, commits are `type(scope): summary`, and you never commit to `main` directly. The full rules are in `.claude/rules/yay-git.md`.
- Never hand-edit generated paths: vendor/, node_modules/, release/. A hook blocks it.
- Product PHP runs on PHP 5.3+. `.claude/rules/yay-wordpress.md` lists what that rules out.
<!-- yay:managed:end -->

<!-- yay:project:start ref=dc89996 updated=2026-12-21 -->
## What this is
Shadcn is a free WordPress block (FSE) theme in the Shadcn UI style: light/dark mode, 40 patterns with `AI Hint:` headers, WooCommerce templates, and editor extras (button size, hover colours, SVG image, Mini-Cart and Checkout layout picker). It has one edition (free), listed on wordpress.org as `shadcn`. Its blocks, section patterns and Shadcn AI ship in the companion plugin **YayCommerce Blocks for Shadcn UI**, which the theme offers to install in one click. The theme works without it.

## Layout
| Path | What |
|---|---|
| `style.css` | Theme header (version, requirements, tags) and the light/dark CSS custom properties |
| `functions.php` | Boot: `vendor/autoload.php`, then `inc/Core.php`, `inc/DarkMode.php`, `inc/Integrations.php` |
| `inc/` | PSR-4 `Shadcn\`. Feature classes are singletons that start themselves when their file is required |
| `inc/BlockSettings/` | Editor extensions: `ButtonSize/`, `HoverSettings/`, `LayoutPicker/` (PHP `Caller.php` + plain `wp.*` `script.js`) |
| `inc/Integrations/` | WooCommerce styles, and the Yay plugins in the theme's look |
| `inc/SiteColor/`, `inc/AdminBar.php` | One color for the whole palette (Site Editor panel, panel on the page) and the "Edit with Shadcn" toolbar menu |
| `inc/BlocksPlugin/` | Install/activate prompt and editor one-click setup for the companion plugin |
| `patterns/` | 40 patterns (`shadcn/<file>`). `checkout-*` and `mini-cart-*` are layout-picker-only |
| `templates/`, `parts/` | 18 block templates (incl. WooCommerce) and 4 template parts |
| `theme.json`, `styles/blocks/` | Global styles (v3) and 8 block style variations |
| `assets/` | Dark-mode JS, editor CSS, WooCommerce and layout CSS |
| `tools/` | Separate Composer project for phpcs/WPCS (not wired into `.yay/config.json`) |

## Commands
- `composer install`: builds `vendor/autoload.php`, which `functions.php` requires. A fresh clone fatals without it.
- `bash BUILD-RELEASE.sh`: zips the working tree minus `.distignore` into `release/shadcn-<version>.zip`. It runs Composer only when `vendor/autoload.php` is missing.
- No lint, test or build step: JS and CSS ship as written.

## Hard rules
1. PHP 7.4 floor, WordPress 7.0 floor (the header's light/dark button needs `core/icon`).
2. Every pattern keeps an `AI Hint:` header. The companion plugin's Shadcn AI reads it, and a pattern without one is invisible to it.
3. Don't rename `checkout-*` / `mini-cart-*` pattern files: the layout class (`is-<slug>`) comes from the slug, and existing sites' markup uses it.
4. Checkout layouts go through `CheckoutLayout::render()` with the full block tree and every root attribute, or WooCommerce re-adds blocks and old attributes linger.
5. Keep `BlocksPlugin\Caller::PLUGIN_SLUG` / `PLUGIN_FILE` in step with the plugin's wp.org slug and main file, or install and detection break.
6. Requests that change state check a nonce and a capability (see `ajax_install_blocks()`). Escape all output.

## Tests
There are no automated tests. Verify by hand in the editor and on the front end, in light and dark mode, with and without WooCommerce and the companion plugin.

## Read when…
- adding any function, hook, block setting or JS global → [docs/knowledge/helpers.md](docs/knowledge/helpers.md) (reuse first)
- changing boot, patterns, templates or block settings → [docs/knowledge/architecture.md](docs/knowledge/architecture.md)
- touching the layout picker or a checkout/mini-cart layout → [docs/knowledge/architecture.md § Layout picker contract](docs/knowledge/architecture.md#layout-picker-contract)
- changing dark mode → [docs/knowledge/architecture.md § Dark mode](docs/knowledge/architecture.md#dark-mode)
- changing how the theme finds or installs the companion plugin → [docs/knowledge/architecture.md § Companion plugin](docs/knowledge/architecture.md#companion-plugin-yaycommerce-blocks-for-shadcn-ui)
- editing `readme.txt`, `style.css` requirements or tags, or packaging a release → [docs/knowledge/known-issues.md](docs/knowledge/known-issues.md)
<!-- yay:project:end -->
