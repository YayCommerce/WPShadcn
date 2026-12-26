<?php
/**
 * Title: Product - Pictures on the right
 * Slug: shadcn/product-right
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Template Types: single-product
 * Description: Name, price and cart button first, the gallery on the right.
 * AI Hint: Single product template with the text first; best for services, courses and products that need explaining.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|8","right":"var:preset|spacing|4","bottom":"var:preset|spacing|10","left":"var:preset|spacing|4"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--4)"><!-- wp:woocommerce/breadcrumbs {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|6"}}},"textColor":"muted-foreground","fontSize":"sm"} /-->

<!-- wp:woocommerce/store-notices {"align":"wide"} /-->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|8","left":"var:preset|spacing|8"},"margin":{"bottom":"var:preset|spacing|10"}}}} -->
<div class="wp-block-columns alignwide" style="margin-bottom:var(--wp--preset--spacing--10)"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}}} -->
<div class="wp-block-column"><!-- wp:post-title {"level":1,"__woocommerceNamespace":"woocommerce/product-query/product-title","style":{"typography":{"fontWeight":"700","lineHeight":"1.15"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"3-xl"} /-->

<!-- wp:woocommerce/product-rating {"isDescendentOfSingleProductTemplate":true} /-->

<!-- wp:post-excerpt {"__woocommerceNamespace":"woocommerce/product-query/product-summary","excerptLength":100,"textColor":"muted-foreground","fontSize":"base"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfSingleProductTemplate":true,"style":{"typography":{"fontWeight":"600"}},"fontSize":"2-xl"} /-->

<!-- wp:woocommerce/add-to-cart-form /-->

<!-- wp:woocommerce/product-meta -->
<div class="wp-block-woocommerce-product-meta"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"textColor":"muted-foreground","fontSize":"sm","layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap"}} -->
<div class="wp-block-group has-muted-foreground-color has-text-color has-sm-font-size"><!-- wp:woocommerce/product-sku /-->

<!-- wp:post-terms {"term":"product_cat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/product-meta --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}}} -->
<div class="wp-block-column"><!-- wp:woocommerce/product-image-gallery /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:woocommerce/product-details {"align":"wide","className":"is-style-minimal"} /-->

<!-- wp:pattern {"slug":"shadcn/template-related-products"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
