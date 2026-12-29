<?php
/**
 * Title: Card - Reveal
 * Slug: shadcn/card-reveal
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Description: The cart button slides over the picture when the pointer or the keyboard gets there.
 * AI Hint: Product card for a WooCommerce product grid. Applied through the theme's Change layout picker, not inserted.
 */

?>
<!-- wp:woocommerce/product-template {"className":"is-card-reveal"} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"shadcn-card-media","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group shadcn-card-media"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"single","isDescendentOfQueryLoop":true,"aspectRatio":"1","style":{"border":{"radius":"0.75rem"}}} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"fontSize":"sm","width":100} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontWeight":"500","lineHeight":"1.4"}},"fontSize":"base"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"base","textColor":"muted-foreground"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->
