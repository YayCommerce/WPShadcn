<?php
/**
 * Title: Shop - Categories on the side
 * Slug: shadcn/shop-sidebar
 * Categories: shadcn, woocommerce
 * Inserter: no
 * Template Types: archive-product, taxonomy-product_cat, taxonomy-product_tag, taxonomy-product_brand, taxonomy-product_attribute
 * Description: A product search and the list of categories beside a three-column grid.
 * AI Hint: Shop template with a sidebar; best for shops with many categories.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|8","right":"var:preset|spacing|4","bottom":"var:preset|spacing|10","left":"var:preset|spacing|4"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--4)"><!-- wp:woocommerce/breadcrumbs {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|6"}}},"textColor":"muted-foreground","fontSize":"sm"} /-->

<!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"align":"wide","style":{"typography":{"fontWeight":"700","lineHeight":"1.1"},"spacing":{"margin":{"bottom":"var:preset|spacing|2"}}},"fontSize":"4-xl"} /-->

<!-- wp:term-description {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|8"}}},"textColor":"muted-foreground","fontSize":"base"} /-->

<!-- wp:woocommerce/store-notices {"align":"wide"} /-->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|8","left":"var:preset|spacing|8"},"margin":{"bottom":"var:preset|spacing|10"}}}} -->
<div class="wp-block-columns alignwide" style="margin-bottom:var(--wp--preset--spacing--10)"><!-- wp:column {"width":"24%","style":{"spacing":{"blockGap":"var:preset|spacing|4"}}} -->
<div class="wp-block-column" style="flex-basis:24%"><!-- wp:search {"label":"<?php echo esc_attr__( 'Search products', 'shadcn' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search products…', 'shadcn' ); ?>","width":100,"widthUnit":"%","buttonText":"<?php echo esc_attr__( 'Search', 'shadcn' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"query":{"post_type":"product"}} /-->

<!-- wp:heading {"level":2,"style":{"typography":{"fontWeight":"600"}},"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size" style="font-weight:600"><?php esc_html_e( 'Categories', 'shadcn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-categories {"hasCount":true,"isHierarchical":true,"fontSize":"sm"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"76%","style":{"spacing":{"blockGap":"var:preset|spacing|4"}}} -->
<div class="wp-block-column" style="flex-basis:76%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4","margin":{"bottom":"var:preset|spacing|6"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--6)"><!-- wp:woocommerce/product-results-count /-->

<!-- wp:woocommerce/catalog-sorting /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"woocommerceAttributes":[],"woocommerceStockStatus":["instock","outofstock","onbackorder"],"taxQuery":{},"isProductCollectionBlock":true,"perPage":12,"pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"title","author":"","search":"","exclude":[],"sticky":"","inherit":true},"tagName":"div","dimensions":{"widthType":"fill","fixedWidth":""},"displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"convertedFromProducts":false,"queryContextIncludes":["collection"]} -->
<div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/product-image {"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"style":{"border":{"radius":"0.625rem"}}} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"right"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontWeight":"500","lineHeight":"1.4"}},"fontSize":"base"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"textColor":"muted-foreground","fontSize":"base"} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"fontSize":"sm"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->

<!-- wp:query-pagination {"style":{"spacing":{"margin":{"top":"var:preset|spacing|8"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:paragraph {"align":"center","textColor":"muted-foreground"} -->
<p class="has-text-align-center has-muted-foreground-color has-text-color"><?php esc_html_e( 'No products found.', 'shadcn' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
