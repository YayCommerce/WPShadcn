<?php
/**
 * Title: Card - Detailed
 * Slug: shadcn/card-detailed
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Description: Picture to the edge, then category, rating, a short text, price and button.
 * AI Hint: Product card for a WooCommerce product grid. Applied through the theme's Change layout picker, not inserted.
 */

?>
<!-- wp:woocommerce/product-template {"className":"is-card-detailed"} -->
<!-- wp:group {"backgroundColor":"card","style":{"spacing":{"blockGap":"0","padding":{"top":"0","right":"0","bottom":"0","left":"0"}},"border":{"radius":"0.75rem","color":"var(--wp--preset--color--muted)","width":"1px"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group has-border-color has-card-background-color has-background" style="border-color:var(--wp--preset--color--muted);border-width:1px;border-radius:0.75rem;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"single","isDescendentOfQueryLoop":true,"aspectRatio":"4/3","style":{"border":{"radius":"0px"}}} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"shadcn-card-body","style":{"spacing":{"blockGap":"var:preset|spacing|2","padding":{"top":"var:preset|spacing|4","right":"var:preset|spacing|4","bottom":"var:preset|spacing|4","left":"var:preset|spacing|4"}}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group shadcn-card-body" style="padding-top:var(--wp--preset--spacing--4);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--4);padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"product_cat","textColor":"muted-foreground","fontSize":"xs","className":"shadcn-card-category"} /-->

<!-- wp:woocommerce/product-rating {"isDescendentOfQueryLoop":true,"fontSize":"sm"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"lg"} /-->

<!-- wp:post-excerpt {"excerptLength":16,"showMoreOnNewLine":false,"__woocommerceNamespace":"woocommerce/product-collection/product-summary","textColor":"muted-foreground","fontSize":"sm"} /-->

<!-- wp:group {"className":"shadcn-card-foot","style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group shadcn-card-foot"><!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"lg","style":{"typography":{"fontWeight":"600"}}} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->
