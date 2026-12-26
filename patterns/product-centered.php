<?php
/**
 * Title: Product - Centered
 * Slug: shadcn/product-centered
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Template Types: single-product
 * Description: Name and short text centered on top, then a large gallery with the price beside it.
 * AI Hint: Single product template that opens like a landing page; best for shops with one or a few products.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|8","right":"var:preset|spacing|4","bottom":"var:preset|spacing|10","left":"var:preset|spacing|4"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--4)"><!-- wp:woocommerce/breadcrumbs {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|6"}}},"textColor":"muted-foreground","fontSize":"sm"} /-->

<!-- wp:woocommerce/store-notices {"align":"wide"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3","margin":{"top":"0","bottom":"var:preset|spacing|8"}}},"layout":{"type":"constrained","contentSize":"44rem"}} -->
<div class="wp-block-group" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--8)"><!-- wp:post-title {"level":1,"__woocommerceNamespace":"woocommerce/product-query/product-title","textAlign":"center","style":{"typography":{"fontWeight":"700","lineHeight":"1.15"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"4-xl"} /-->

<!-- wp:post-excerpt {"__woocommerceNamespace":"woocommerce/product-query/product-summary","textAlign":"center","excerptLength":100,"textColor":"muted-foreground","fontSize":"base"} /--></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|8","left":"var:preset|spacing|8"},"margin":{"bottom":"var:preset|spacing|10"}}}} -->
<div class="wp-block-columns alignwide" style="margin-bottom:var(--wp--preset--spacing--10)"><!-- wp:column {"width":"66%","style":{"spacing":{"blockGap":"var:preset|spacing|4"}}} -->
<div class="wp-block-column" style="flex-basis:66%"><!-- wp:woocommerce/product-image-gallery /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"34%","style":{"spacing":{"blockGap":"var:preset|spacing|4"}}} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:woocommerce/product-rating {"isDescendentOfSingleProductTemplate":true} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfSingleProductTemplate":true,"style":{"typography":{"fontWeight":"600"}},"fontSize":"2-xl"} /-->

<!-- wp:woocommerce/add-to-cart-form /-->

<!-- wp:woocommerce/product-meta -->
<div class="wp-block-woocommerce-product-meta"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"textColor":"muted-foreground","fontSize":"sm","layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap"}} -->
<div class="wp-block-group has-muted-foreground-color has-text-color has-sm-font-size"><!-- wp:woocommerce/product-sku /-->

<!-- wp:post-terms {"term":"product_cat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/product-meta --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:woocommerce/product-details {"align":"wide","className":"is-style-minimal"} /-->

<!-- wp:pattern {"slug":"shadcn/template-related-products"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
