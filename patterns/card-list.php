<?php
/**
 * Title: Card - List
 * Slug: shadcn/card-list
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Description: One product a line, as in a menu: small picture, name, price and a round cart button.
 * AI Hint: Product card for a WooCommerce product grid. Applied through the theme's Change layout picker, not inserted.
 */

?>
<!-- wp:woocommerce/product-template {"className":"is-card-list"} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"aspectRatio":"1","style":{"border":{"radius":"0.5rem"}}} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"shadcn-card-body","style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group shadcn-card-body"><!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"base"} /-->

<!-- wp:post-excerpt {"excerptLength":10,"showMoreOnNewLine":false,"__woocommerceNamespace":"woocommerce/product-collection/product-summary","textColor":"muted-foreground","fontSize":"sm"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"base","style":{"typography":{"fontWeight":"600"}}} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"fontSize":"sm","className":"is-round"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->
