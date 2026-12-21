---
area: helpers
updated: 2026-12-21
updated_ref: dc89996
covers: [inc/, assets/js/]
---
# Helpers and reuse map

> Update when: a reusable trait, interface, builder or hook is added, renamed or removed in `inc/`, or a JS helper becomes shared.

The theme is small, and most code is feature-local `Caller` classes. Reuse these before writing new ones.

## Bootstrapping a feature

| Helper | File | Use when |
|---|---|---|
| `Shadcn\Traits\SingletonTrait` (`get_instance()`) | `inc/Traits/SingletonTrait.php` | Every feature class. Add `use SingletonTrait;`, register hooks in a `protected function __construct()`, and end the file with `Caller::get_instance();`. Then `require_once` the file from its parent (`BlockSettingsBootstrap`, `Core\Blocks` or `Core`). The PSR-4 autoloader alone won't run it |
| `Shadcn\Interfaces\BlockSettingsInterface` (`declare_attribute( $settings )`) | `inc/Interfaces/BlockSettingsInterface.php` | A block setting that adds an attribute to a core block through `block_type_metadata_settings`. Only `ButtonSize\Caller` implements it today; `SvgImage\Caller` has the same method without the interface |

## Adding a block attribute (copy one of these)

| Example | Pattern |
|---|---|
| `ButtonSize\Caller::declare_attribute()` | PHP adds the attribute on `block_type_metadata_settings` so server render and validation know it; `script.js` adds the same attribute with `wp.hooks.addFilter( 'blocks.registerBlockType', … )` plus the inspector control |
| `SvgImage\Caller::declare_attribute()` + `render_svg_image()` | Attribute plus a `render_block_<name>` filter that replaces the output |
| `HoverSettings\Caller::apply_hover_settings_to_blocks()` | Changing the rendered wrapper with `WP_HTML_Tag_Processor` (never regex on block HTML) and enqueueing the frontend CSS only when a block uses it (`maybe_enqueue_frontend_styles()`) |

## Markup builders

| Helper | File | Use when |
|---|---|---|
| `\Shadcn\Patterns\CheckoutLayout::render( array $attributes )` | `inc/Patterns/CheckoutLayout.php` | Any new checkout layout pattern. Pass every root attribute the layout cares about, including those switched off (see [architecture.md § Layout picker contract](architecture.md#layout-picker-contract)) |

## Escaping and sanitizing

| Helper | File | Use when |
|---|---|---|
| `SvgImage\Caller::sanitize_svg( $svg )` | `inc/Blocks/SvgImage/Caller.php` | User-supplied inline SVG. `wp_kses` with the allow-list in `get_allowed_svg_tags()` (private; extend it there) |

## Companion plugin

| Helper | File | Use when |
|---|---|---|
| `defined( 'SHADCN_BLOCKS_VERSION' )` | defined by the plugin | Checking that YayCommerce Blocks for Shadcn UI is active. `inc/BlocksPlugin/Caller.php` uses it instead of `is_plugin_active()` |
| `BlocksPlugin\Caller::PLUGIN_SLUG`, `::PLUGIN_FILE`, `::SETUP_ACTION` | `inc/BlocksPlugin/Caller.php` | The plugin's wp.org slug, main file basename, and the AJAX action/nonce name. Don't repeat the strings |

## Hooks the theme exposes

| Hook | Type | Where | Purpose |
|---|---|---|---|
| `shadcn_block_pattern_categories` | filter | `Core\Blocks::register_pattern_category()` | Array of `slug => array( 'label' => … )` pattern categories, registered at `init` priority 1 if not already registered |

## JS globals handed from PHP

| Global | Set by | Read by |
|---|---|---|
| `window.shadcnLayoutPickers` (`{ families: [...] }`) | `LayoutPicker\Caller::enqueue_editor_assets()` | `inc/BlockSettings/LayoutPicker/script.js` |
| `shadcnAiSetup` (`installed`, `canSetup`, `nonce`, `ajaxUrl`, `fallbackUrl`) | `BlocksPlugin\Caller::enqueue_editor_setup()` | `inc/BlocksPlugin/editor-setup-script.js` |
| `shadcn` (`ajax_url`, `nonce`) | `DarkMode::enqueue_scripts()` | nothing: `assets/js/dark-mode.js` doesn't use it |

## Dark mode (JS)

`assets/js/dark-mode.js` keeps its helpers (`isDarkMode`, `toggleDarkMode`, `setCookie`, `getCookie`) inside an IIFE, so nothing is exported. To make an element a toggle, give it the class `dark-mode-toggle`. Don't add a second toggle script.
