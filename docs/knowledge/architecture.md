---
area: architecture
updated: 2026-12-26
updated_ref: dc89996
covers: [functions.php, inc/, assets/, theme.json, style.css, templates/, parts/, patterns/, styles/]
---
# Architecture

> Update when: a file is added to the boot chain in `functions.php` or `inc/`, a pattern family, template or template part is added or renamed, a block setting is added, or the contract with the blocks plugin changes.

Shadcn is a free block (FSE) theme. Its main file is `style.css` (theme header, version, and the light/dark CSS custom properties). Most of what a merchant sees is markup in `templates/`, `parts/` and `patterns/`, styled by `theme.json` and `style.css`. The PHP in `inc/` adds a few editor features on top.

## Boot

`functions.php` loads in this order:

1. `vendor/autoload.php`, the Composer PSR-4 map `Shadcn\` → `inc/` (`composer.json`). `vendor/` is gitignored, so a fresh checkout fatals until `composer install` runs. The autoloader is what finds `Shadcn\Traits\SingletonTrait` and `Shadcn\Interfaces\BlockSettingsInterface`; nothing `require`s them.
2. `inc/Core.php`: theme supports (`after_setup_theme`), and the editor stylesheet `assets/css/editor-style.css`. It also requires:
   - `inc/Core/Blocks.php`: on `init` (priority 1) registers the `shadcn` and `shadcn-banner` pattern categories (filterable, see [helpers.md](helpers.md#hooks-the-theme-exposes)), then requires `inc/BlockSettings/BlockSettingsBootstrap.php` and `inc/Blocks/SvgImage/Caller.php`.
   - `inc/Core/Patterns.php`: registers one PHP pattern, `shadcn/banner-heading`.
   - `inc/Patterns/CheckoutLayout.php`: shared markup builder for the checkout layout patterns. It is loaded here, not from a pattern file, because WordPress loads `patterns/` in no fixed order (comment in `inc/Core.php`).
   - `inc/SiteColor/Caller.php` and `inc/AdminBar.php`: the site color and the toolbar menu (below).
   - `inc/BlocksPlugin/Caller.php`: the companion-plugin prompt (below).
3. `inc/DarkMode.php`: enqueues `style.css` (handle `shadcn-style`) and `assets/js/dark-mode.js`, and adds the `dark` class server side.
4. `inc/Integrations.php` → `inc/Integrations/WooCommerce.php`: enqueues the WooCommerce stylesheets.

Every class uses `SingletonTrait` and instantiates itself on the last line of its own file (`Foo::get_instance();`). Loading a file is what turns the feature on; there is no central registry.

## Markup: templates, parts, patterns, styles

| Path | What |
|---|---|
| `templates/` | 18 block templates, including WooCommerce ones (`archive-product.html`, `single-product.html`, `taxonomy-product_*.html`, `page-cart.html`, `page-checkout.html`, `order-confirmation.html`, `product-search-results.html`) and `coming-soon.html` |
| `parts/` | `header`, `footer`, `checkout-header`, `checkout-footer`, declared in `theme.json` → `templateParts`. Parts embed patterns (`parts/checkout-header.html` uses `shadcn/header-2`) |
| `patterns/` | 67 file-based patterns, slug `shadcn/<file>`. Every one has an `AI Hint:` header line |
| `styles/blocks/*.json` | 8 block style variations (badge, card group, button variants, pill navigation), each with `blockTypes`. |
| `styles/*.json` | 10 color variations, one per color of Site Color. Written by `node tools/make-style-variations.js`: run it after changing `palette.js`, the theme's palette or `COLORS`, never edit them by hand |
| `theme.json` | `version: 3`, palette, typography, spacing, template parts |

### The `AI Hint:` header

Each pattern's docblock carries `AI Hint: <one sentence>`. The theme itself never reads it. The companion plugin's PatternHintReader (inc/ShadcnAi/PatternHintReader.php in the plugin repo) reads it from the active theme's pattern files so Shadcn AI can match a prompt to a pattern. A pattern without the line is invisible to Shadcn AI. Keep it on every new pattern.

### Pattern families

- **Section patterns** (`hero-*`, `features-*`, `incentives-*`, `logo-*`, `testimonial-12`, `cta-*`, `blog-1`, `404-*`, `header-*`, `footer-*`): in the inserter under `shadcn` plus a topic category.
- **Layout patterns** (`checkout-*`, `mini-cart-*`, `card-*`): `Inserter: no`. Only the layout picker uses them. 33 patterns are `Inserter: no`: these 23, the four `template-*` patterns that templates embed, and the six page layouts below.
- **Page layouts** (`product-*`, `shop-*`): whole templates with `Template Types`, offered under a template's Design in the Site Editor, and by Shadcn AI for a new shop.
- **Headers and footers** (`header-<n>`, `footer-<n>`): `Block Types: core/template-part/header|footer`, so "Replace" offers them. Shadcn AI finds them by these names, gives their Navigation block the new menu and points the `site-cta` button at the contact page. `header-7` and the others state `customer-account` themselves and list it under `ignoredHookedBlocks`, or WooCommerce adds a second one.

## Toolbar (`inc/AdminBar.php`)
On the site, "Edit with Shadcn" takes in WordPress' `site-editor` and `edit` nodes (same ids, new parent) and Site Color. Posts of another editor, such as products, and categories keep their own Edit button.

## Site color (`inc/SiteColor/`)
One color → the whole palette. `palette.js` (no WordPress, runs in Node) makes the colors; `TONES` holds Shadcn's base colors for the grays (stored as `grays`; "plain" is Neutral, "tinted" follows the main color); `settings.js` turns a choice into global settings, for both panels: `page.js` on the site, opened from the toolbar, main color only, in a shadow root and only loaded for users who can edit the theme (a color being tried lives in `sessionStorage` and is set by a script in the head), and `script.js`, the Site Editor panel and stores them in the user's global styles: the light palette as `settings.color.palette.theme`, everything else in `settings.custom.siteColor` (`seed`, `grays`, `light`, `dark`). `Caller` prints what WordPress doesn't: border, ring, sidebar and all dark colors, over the theme's `:root` and `.dark`. The editor gets the same from `inc/SiteColor/editor.css` (dark and text) and `assets/css/editor-style.css` (light border, input, ring and sidebar), which must never set a palette color themselves. `primary-text` is the primary color where it is text; `TEXT_RULES` and the editor stylesheet say where, change them together.
- The color being tried is in `document.adoptedStyleSheets`, not a `<style>`: when a list or product collection loads its next page without a reload, WordPress' interactivity router turns off every style the new page doesn't have and turns the saved color on again. `hold()` in `page.js` keeps the saved one off while another is tried.

## Block settings (editor extensions)

`inc/BlockSettings/BlockSettingsBootstrap.php` loads three features. Each pairs a PHP `Caller.php` with a plain `script.js` that uses `wp.*` globals. There is no build step.

| Feature | PHP side | What it does |
|---|---|---|
| Button size | `inc/BlockSettings/ButtonSize/Caller.php` | Adds a `size` attribute to `core/button` via `block_type_metadata_settings`; the size control and class are in `script.js`, the sizes in `style.css` |
| Hover settings | `inc/BlockSettings/HoverSettings/Caller.php` | Reads `style.hoverBackgroundColor`, `style.hoverTextColor`, `style.hoverBorder` on any block that supports colour or border, and writes `--hover-*` CSS variables into the rendered `style` attribute (`render_block`, plus a separate `render_block_woocommerce/product-button` path that also reads `data-hover-*` attributes). The frontend stylesheet is enqueued only when a block needed it |
| Layout picker | `inc/BlockSettings/LayoutPicker/Caller.php` | "Change layout" toolbar button on `woocommerce/mini-cart-contents`, `woocommerce/checkout` and product grids (`woocommerce/product-template`, also from the `product-collection` around it) |

`inc/Blocks/SvgImage/Caller.php` adds an "SVG Image" variation of `core/image`: attributes `svgCode`, `svgColor`, `svgSize`, rendered inline on `render_block_core/image` after `wp_kses` with an SVG allow-list (`get_allowed_svg_tags()`).

### Layout picker contract

- A **family** is a target block plus a pattern-name prefix (`shadcn/mini-cart-`, `shadcn/checkout-`, `shadcn/card-`), defined in `LayoutPicker\Caller::get_families()`. A family with no matching registered patterns gets no button.
- The layout class is derived from the pattern slug: `shadcn/checkout-stepped` → `is-checkout-stepped`. The CSS for that class lives in `assets/css/checkout-layouts.css`, `mini-cart-layouts.css` or `product-card-layouts.css`. Product card rules use the `.wp-block-woocommerce-*` classes: the editor wraps each WooCommerce block once more, and only those are the outer element in both. Renaming a pattern file renames its class and breaks existing sites' markup.
- Layout markup is passed from PHP as `window.shadcnLayoutPickers`, because the editor's `getBlockPatterns()` omits `Inserter: no` patterns.
- Root attributes come from `parse_blocks()` and not the editor parser, so a layout change does not reset the Checkout block's store settings. `className` is dropped so classes the user added survive (`get_root_attributes()` docblock).
- Checkout layouts all call `\Shadcn\Patterns\CheckoutLayout::render( $attributes )`. The block tree must stay complete, because WooCommerce re-inserts missing children of `checkout-fields-block` and `checkout-totals-block`. Pass every attribute a layout cares about, including those switched off, or the previous layout's value stays.
- `patterns/mini-cart-compact.php` is the only mini-cart layout whose block tree differs (no cart button block).

## Dark mode

- State: `localStorage` key `shadcn_dark_mode` (`'true'`/`'false'`) and cookie `shadcn-theme-mode` (`dark`/`light`).
- `DarkMode::add_dark_mode_sync()` prints an inline script at `wp_head` priority 1 that copies localStorage, or the system preference, into the cookie.
- `DarkMode::html_classes()` (`language_attributes` filter) adds `class="dark" style="color-scheme: dark;"` to `<html>` when the cookie says dark, on the front end only. This is what avoids the flash on load.
- `assets/js/dark-mode.js` binds every `.dark-mode-toggle` element. The toggle in `patterns/header-*.php` is `<!-- wp:icon {"icon":"core/styles","className":"dark-mode-toggle"} /-->`.
- Dark colours are CSS custom properties under `.dark` in `style.css` and `assets/css/woocommerce.css`.

## WooCommerce

`inc/Integrations/WooCommerce.php` enqueues `assets/css/woocommerce.css`, `mini-cart-layouts.css` and `checkout-layouts.css` on both `wp_enqueue_scripts` and `enqueue_block_assets`, so the editor canvas looks like the front end. It does this whether or not WooCommerce is active. The layout CSS only matches once a layout class is applied. The theme has no PHP hooks into WooCommerce data, only templates, patterns and CSS.

## Companion plugin: YayCommerce Blocks for Shadcn UI

The section blocks, extra patterns and Shadcn AI ship in a separate plugin (repo `wpshadcn-blocks`, main file yaycommerce-blocks-for-shadcn-ui.php). The theme works without it. `inc/BlocksPlugin/Caller.php`:

- **Detects it** by the constant `SHADCN_BLOCKS_VERSION` (defined by the plugin when it loads) for "active", and by scanning `get_plugins()` for the basename yaycommerce-blocks-for-shadcn-ui.php for "installed", whatever its folder is called.
- **Admin notice** on the dashboard, themes, plugins and plugin-install screens: one button (`admin_post_shadcn_start_site`) that installs and activates the plugin and goes on to its "Describe your site" window, shown only to users with `install_plugins` / `activate_plugins`. A host that asks for FTP details gets WordPress' own install screen instead.
- **Editor one-click setup**: when the plugin is inactive, enqueues `inc/BlocksPlugin/editor-setup-script.js`, which registers a `shadcn-ai` editor plugin whose modal installs it from WordPress.org and activates it via AJAX action `shadcn_ai_install_blocks` (nonce checked in `ajax_install_blocks()`, capabilities in `set_up()`). The plugin registers the same `shadcn-ai` name, which is why the theme never enqueues this script while the plugin is active.
- `PLUGIN_SLUG` (`yaycommerce-blocks-for-shadcn-ui`) must match the plugin's wp.org slug and `PLUGIN_SLUG` in its release.sh. Renaming either side breaks install.

## Storage

The theme stores no options, meta or tables of its own. Its only state is the dark-mode cookie and localStorage key above.

## Yay plugins
`inc/Integrations/YayPlugins.php` loads `assets/css/yay-plugins.css` when YayReviews, YayBoost, YaySwatches, YayExtra, YayPricing, YayCurrency or YayLoyalty is active (it checks the version constant each one defines), so they follow the site color, corners and dark mode.

- **The shop owner's own colors win.** Plugins print their settings as inline styles, so a rule matches only the plugin's default value (`[style*="#E53935" i]`). When a plugin changes a default color, its rule here stops matching: update it. A text color and its background are matched together, or white text for dark mode lands on a pale background the owner chose.
- Plugins without a color setting get their CSS variables set on `body …`, one step stronger than their own rule.
- `patterns/header-8.php` holds YayCurrency's switcher and is unregistered when the shortcode is missing.
- Checked with the wordpress.org versions of 2026-12-27 (YayLoyalty: development 1.1.1), axe color contrast in light and dark: 66 findings before, 0 after, on the product, reviews, Q&A, shop, cart, checkout, order and My Points pages (My Points without earned points: the test copy's licence was paused).
- YayBoost and YayPricing print some things once per page, and the header's mini-cart comes first. Its "You might also like" strip therefore leaves out the viewed product and YayPricing's tags (`Integrations\WooCommerce::in_suggestions()`).
- YayCheckout draws its checkout without the theme, so it isn't covered.
