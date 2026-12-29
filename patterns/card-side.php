<?php
/**
 * Title: Card - Side by side
 * Slug: shadcn/card-side
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Description: Picture on the left; name, rating, short text, price and button on the right.
 * AI Hint: Product card for a WooCommerce product grid. Applied through the theme's Change layout picker, not inserted.
 */

?>
<!-- wp:woocommerce/product-template {"className":"is-card-side"} -->
<!-- wp:group {"backgroundColor":"card","style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|3","right":"var:preset|spacing|3","bottom":"var:preset|spacing|3","left":"var:preset|spacing|3"}},"border":{"radius":"0.75rem","color":"var(--wp--preset--color--muted)","width":"1px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
<div class="wp-block-group has-border-color has-card-background-color has-background" style="border-color:var(--wp--preset--color--muted);border-width:1px;border-radius:0.75rem;padding-top:var(--wp--preset--spacing--3);padding-right:var(--wp--preset--spacing--3);padding-bottom:var(--wp--preset--spacing--3);padding-left:var(--wp--preset--spacing--3)"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"single","isDescendentOfQueryLoop":true,"aspectRatio":"1","style":{"border":{"radius":"0.5rem"}}} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"shadcn-card-body","style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group shadcn-card-body"><!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"lg"} /-->

<!-- wp:woocommerce/product-rating {"isDescendentOfQueryLoop":true,"fontSize":"sm"} /-->

<!-- wp:post-excerpt {"excerptLength":12,"showMoreOnNewLine":false,"__woocommerceNamespace":"woocommerce/product-collection/product-summary","textColor":"muted-foreground","fontSize":"sm"} /-->

<!-- wp:group {"className":"shadcn-card-foot","style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group shadcn-card-foot"><!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"base","style":{"typography":{"fontWeight":"600"}}} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->
