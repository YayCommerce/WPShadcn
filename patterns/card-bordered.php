<?php
/**
 * Title: Card - Bordered
 * Slug: shadcn/card-bordered
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Description: The theme's own card: picture, name, price and button in a thin border.
 * AI Hint: Product card for a WooCommerce product grid. Applied through the theme's Change layout picker, not inserted.
 */

?>
<!-- wp:woocommerce/product-template {"className":"is-card-bordered"} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3","padding":{"top":"var:preset|spacing|4","right":"var:preset|spacing|4","bottom":"var:preset|spacing|4","left":"var:preset|spacing|4"}},"border":{"radius":"0.5rem","color":"var(--wp--preset--color--muted)","width":"1px"}},"backgroundColor":"card","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group has-border-color has-card-background-color has-background" style="border-color:var(--wp--preset--color--muted);border-width:1px;border-radius:0.5rem;padding-top:var(--wp--preset--spacing--4);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--4);padding-left:var(--wp--preset--spacing--4)"><!-- wp:woocommerce/product-image {"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"style":{"border":{"radius":"0.375rem"}}} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"right"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"base"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"style":{"typography":{"fontWeight":"600"}},"fontSize":"lg"} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"fontSize":"sm"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->
