<?php
/**
 * Title: Header 6 - Floating
 * Slug: shadcn/header-6
 * Categories: shadcn, header
 * Block Types: core/template-part/header
 * Description: A rounded card with the site name, the menu and a contact button, a little off the page's edge.
 * AI Hint: Floating rounded site header with a button; best for apps, agencies and modern one-product sites.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|4","right":"var:preset|spacing|4","bottom":"var:preset|spacing|4","left":"var:preset|spacing|4"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--4);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--4);padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|2","right":"var:preset|spacing|3","bottom":"var:preset|spacing|2","left":"var:preset|spacing|4"}},"border":{"color":"var(--wp--preset--color--border)","width":"1px","radius":"0.875rem"}},"backgroundColor":"card","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide has-border-color has-card-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:0.875rem;padding-top:var(--wp--preset--spacing--2);padding-right:var(--wp--preset--spacing--3);padding-bottom:var(--wp--preset--spacing--2);padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":36,"shouldSyncIcon":true,"style":{"border":{"radius":"0.375rem"}}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"600","textDecoration":"none","fontStyle":"normal"}},"fontSize":"lg"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"overlayBackgroundColor":"background","overlayTextColor":"foreground","className":"is-style-pill","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/styles","className":"dark-mode-toggle"} /-->

<?php if ( function_exists( 'WC' ) ) : ?>
<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","fontSize":"sm"} /-->
<?php endif; ?>

<?php if ( function_exists( 'WC' ) ) : ?>
<!-- wp:woocommerce/mini-cart {"cartAndCheckoutRenderStyle":"removed","style":{"typography":{"fontSize":"var:preset|font-size|sm"}}} /-->
<?php endif; ?>

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"site-cta","fontSize":"sm"} -->
<div class="wp-block-button site-cta"><a class="wp-block-button__link has-sm-font-size has-custom-font-size wp-element-button" href="#"><?php esc_html_e( 'Contact us', 'shadcn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
