=== Shadcn ===
Contributors: yaycommerce
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Tags: blog, block-patterns, full-site-editing
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.5.0

WP Shadcn is a modern, lightweight WordPress theme built with Shadcn UI components and contemporary web technologies.

== Description ==

WP Shadcn is a modern, lightweight WordPress theme built with Shadcn UI components and contemporary web technologies. Designed for developers and content creators who value clean code and excellent user experience. This theme emphasizes performance, accessibility, and ease of customization.

== Features ==

* Modern block-based theme architecture
* Dark mode support
* Responsive design
* Clean and semantic HTML
* Performance optimized
* Built with Shadcn UI principles
* A website from one sentence: with the free plugin YayCommerce Blocks for Shadcn UI, describe your business and get the pages, the menu and the look. You see everything before it goes live
* Site Color: one color restyles the whole site, tried on the page itself before you save
* Customizable color palette
* Full-width and centered layout options
* 6 headers and 3 footers with your own menu, for phones and dark mode too
* With WooCommerce: 4 product page and 4 shop page layouts, 6 checkout and 6 cart drawer layouts
* Custom block patterns for quick content creation

== Installation ==

1. Upload the `shadcn` folder to your WordPress themes directory (usually `/wp-content/themes/`)
2. Go to Appearance > Themes in the WordPress admin dashboard
3. Find "Shadcn" and click "Activate"
4. (Optional) Go to Appearance > Editor to adjust theme settings

== Getting Started ==

1. **Configure Theme Settings**: Adjust header and footer content through the WordPress Site Editor
2. **Create Content**: Use the included block patterns for quick page creation
3. **Dark Mode**: The theme includes built-in dark mode support that respects user preferences

== Frequently Asked Questions ==

**Q: Does this theme support dark mode?**
A: Yes! The theme includes built-in dark mode support that automatically detects user system preferences.

**Q: How do I get a website from one sentence?**
A: Activate the theme and click "Install the plugin" in the notice. It installs the free plugin YayCommerce Blocks for Shadcn UI from WordPress.org, which then asks what your site is about. The plugin uses an AI service and sends nothing before you agree.

**Q: Can I customize the colors?**
A: Yes. Open "Edit with Shadcn > Site Color" in the toolbar while you look at your site, or Appearance > Site Color, and pick one color: buttons, cards, borders, backgrounds and dark mode follow. Single colors are under Appearance > Editor > Styles > Colors.

**Q: Is this theme SEO friendly?**
A: Yes, the theme follows WordPress best practices and semantic HTML standards for better SEO.

**Q: How do I use the block patterns?**
A: When creating or editing pages/posts, look for the "Patterns" section in the Block Editor to insert pre-designed content blocks.

== Changelog ==

= 1.5.0 =
Product cards and colors to choose from, together with YayCommerce Blocks for Shadcn UI 1.4.0.

* Added: 10 product cards - Clean, Portrait, Overlay, Reveal, Quick add, Detailed, Soft, Price tag, Side by side and List. Select a product grid in the editor and use "Change layout" in its toolbar. "Bordered" brings back the card of before.
* Added: 10 colors under Styles - Blue, Violet, Rose, Orange, Yellow, Green, Teal, Olive, Plum and Cocoa. The last four are new under Appearance > Site Color too.
* Added: Appearance > Shadcn Blocks shows what the free blocks plugin adds to the editor, before you install it.
* Added: YaySwatches, YayReviews, YayExtra, YayPricing, YayBoost, YayLoyalty and YayCurrency follow the site color, corners and dark mode, in every shop layout. A header with a currency switcher for YayCurrency.
* Fixed: The light and dark mode button works with the keyboard, and quiet text is easier to read.
* Fixed: Cart on phones, the classic checkout, and text on buttons in the Rose color.
* Fixed: The button on the 404 page leads to the homepage. It had no link before.
* Fixed: The footer shows the current year instead of 2025.
* Fixed: Striped tables in dark mode and the CTA Centered Text pattern are readable.
* Removed: "Free returns within 30 days" and "Fast delivery" from the cart page. A shop makes its own promises.
* Security: SVG code pasted into an SVG Image can no longer run scripts in the editor. The published page was not affected.

= 1.4.0 =
A website from one sentence, together with YayCommerce Blocks for Shadcn UI 1.3.0.

* Added: 5 headers - Centered, Menu in the middle, With a top bar, Floating and Shop. They show your own menu, on phones and in dark mode too.
* Added: 3 footers with your own menu - Centered, Brand and menu, and Colored.
* Added: 3 product page and 3 shop page layouts for WooCommerce.
* Added: One button in the notice installs the free blocks plugin and opens "Describe my site".
* Updated: New screenshot.
* Removed: The starter content, which was made for classic themes and never showed.

= 1.3.0 =
Now requires WordPress 7.0 and PHP 7.4 or later. The light and dark mode button in the header needs a block that older WordPress versions don't have.

* Added: Site Color. Pick one color and the buttons, cards, borders, backgrounds and dark mode of the whole site follow. Try it on the page itself, only you see it until you save.
* Added: Base colors for the grays, as in Shadcn: Neutral, Stone, Zinc, Mauve, Olive, Mist or Taupe, under Appearance > Site Color.
* Added: "Edit with Shadcn" in the toolbar, one menu for the page, its template and the site color.
* Fixed: The install button for the blocks plugin, in the admin notice and in the block editor, looks for the plugin under its current name, YayCommerce Blocks for Shadcn UI. It asked for the old name before and could not find it.
* Fixed: The admin notice about the blocks plugin can be closed, and stays closed.
* Updated: Tested with WordPress 7.2.
* Updated: The theme's tags, FAQ and license text describe what the theme really has.

= 1.2.0 =
* Added: Layout picker for the Mini-Cart and Checkout blocks. Select the block in the editor and use "Change layout" in its toolbar to browse the layouts and apply one.
* Added: 6 Mini-Cart drawer layouts - Grid 2 Columns, Card List, Compact, Large Thumbnail, Bold Header and Summary. Each one ends with a "You might also like" strip of best sellers, with an add to cart button.
* Added: 6 Checkout layouts - Two Column, Summary First, Single Column, Stepped, Compact and Wide Summary.
* Added: WooCommerce templates for product archives, single products, product taxonomies, order confirmation and product search results, plus blog archive and coming soon templates, backed by new query loop, product loop, product archive and related products patterns.
* Updated: The theme's WooCommerce styles now load in the editor as well, so the Cart and Checkout blocks are laid out on the canvas the way they appear on the site.
* Updated: The cart and checkout templates are now named page-cart and page-checkout so they resolve as page templates.
* Fixed: The Mini-Cart drawer and its badge kept the colours of the mode the page loaded in after switching between light and dark mode. The badge was invisible on a dark header even before switching.
* Fixed: The item count on Checkout order summary lines was unreadable in dark mode.
* Fixed: Form labels shifted down as soon as a field took a value, visible on the Cart coupon field and on the prefilled Checkout email field.
* Fixed: Product cards in a row ended at different heights when a product had no price, and the add to cart button was centred instead of aligned with the title and price.
* Fixed: Cart and Mini-Cart thumbnails sat flush against the row border, and the quantity plus button overlapped the remove icon.
* Fixed: The separator on single product pages rendered as a short centred rule.

= 1.1.0 =
* Added: Shadcn AI in the block editor. The panel offers a one-click install of the Shadcn Blocks plugin, which ships the blocks the patterns are built from and the prompt-to-layout builder itself.
* Added: An AI Hint on every pattern, describing what the section is for so Shadcn AI can match a request to the right one.
* Added: Testimonial 12 pattern.
* Updated: The dark mode toggle now uses the WordPress icon block instead of a bundled PNG.
* Fixed: The dark mode script no longer replaces the toggle markup on load, and it keeps aria-label and aria-pressed in sync on every toggle on the page, not just the first.
* Removed: The JSX to Gutenberg converter admin tool, along with the example and reference files it shipped with.

= 1.0.5 =
* Added: 4 Incentives patterns.
* Added: 2 Logo patterns.
* Updated: Button outline spacing.
* Fixed: Patterns grid layout.
* Fixed: Viewbox attribute for SVG tags.

= 1.0.4 =
* Added: Support WooCommerce Cart/Checkout template
* Added: WooCommerce Checkout header
* Added: New patterns (404 section, Hero section, CTA section, ...)
* Added: Block hover settings
* Added: SVG Image block variation
* Added: 5 Features patterns
* Updated: Navigation styles
* Updated: Integrate with WooCommerce 10.4
* Fixed: Header menu issue

= 1.0.2 =
* Update Navigation style
* Update layout

= 1.0.1 =
* Fixed: Some small issues

= 1.0.0 =
* Initial release
* Modern block-based theme architecture
* Dark mode support
* Responsive design
* Block patterns for quick content creation

== Support ==

For support, questions, or to report bugs, please contact the theme author or visit the theme repository.

== Credits ==

* Built with Shadcn UI principles
* Block-based architecture inspired by modern WordPress theme development

== License ==

This theme is licensed under the GNU General Public License v3 or later.

== Copyright ==
WP Shadcn Theme, Copyright 2025 WPShadcn.
WP Shadcn is distributed under the terms of the GNU GPL