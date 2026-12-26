<?php
/**
 * Title: Header 3 - Centered
 * Slug: shadcn/header-3
 * Categories: shadcn, header
 * Block Types: core/template-part/header
 * Description: Site name on top, the menu centered below it, with a line under both.
 * AI Hint: Centered site header: brand above, menu below; best for restaurants, studios and other sites with a name people should remember.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2","padding":{"top":"var:preset|spacing|5","right":"var:preset|spacing|4","bottom":"var:preset|spacing|3","left":"var:preset|spacing|4"}},"border":{"bottom":{"color":"var(--wp--preset--color--border)","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--5);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--3);padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-logo {"width":36,"shouldSyncIcon":true,"style":{"border":{"radius":"0.375rem"}}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"600","textDecoration":"none","fontStyle":"normal"}},"fontSize":"2-xl"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:navigation {"metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"overlayBackgroundColor":"background","overlayTextColor":"foreground","className":"is-style-pill","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} /-->

<!-- wp:icon {"icon":"core/styles","className":"dark-mode-toggle"} /-->

<?php if ( function_exists( 'WC' ) ) : ?>
<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","fontSize":"sm"} /-->
<?php endif; ?>

<?php if ( function_exists( 'WC' ) ) : ?>
<!-- wp:woocommerce/mini-cart {"cartAndCheckoutRenderStyle":"removed","style":{"typography":{"fontSize":"var:preset|font-size|sm"}}} /-->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
