<?php
/**
 * Title: Header 4 - Menu in the middle
 * Slug: shadcn/header-4
 * Categories: shadcn, header
 * Block Types: core/template-part/header
 * Description: Site name on the left, the menu in the middle and a contact button on the right.
 * AI Hint: Site header with a button; best for services and businesses that want a call or a booking.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"var:preset|spacing|4","bottom":"0","left":"var:preset|spacing|4"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:var(--wp--preset--spacing--4);padding-bottom:0;padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|5","padding":{"top":"var:preset|spacing|4","right":"0","bottom":"var:preset|spacing|4","left":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--4);padding-right:0;padding-bottom:var(--wp--preset--spacing--4);padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":36,"shouldSyncIcon":true,"style":{"border":{"radius":"0.375rem"}}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"600","textDecoration":"none","fontStyle":"normal"}},"fontSize":"xl"} /--></div>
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
