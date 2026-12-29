<?php
/**
 * Title: Card - Portrait
 * Slug: shadcn/card-portrait
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Description: Tall picture, category, name and price centered below.
 * AI Hint: Product card for a WooCommerce product grid. Applied through the theme's Change layout picker, not inserted.
 */

?>
<!-- wp:woocommerce/product-template {"className":"is-card-portrait"} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"single","isDescendentOfQueryLoop":true,"aspectRatio":"3/4"} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"product_cat","textColor":"muted-foreground","fontSize":"xs","className":"shadcn-card-category","textAlign":"center"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontWeight":"500","lineHeight":"1.4"}},"fontSize":"lg","textAlign":"center"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"base","textAlign":"center","textColor":"muted-foreground"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->
