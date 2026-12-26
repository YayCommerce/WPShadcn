<?php
/**
 * Title: Header 5 - With a top bar
 * Slug: shadcn/header-5
 * Categories: shadcn, header
 * Block Types: core/template-part/header
 * Description: A narrow bar with the tagline above the site name and the menu.
 * AI Hint: Two-row site header: tagline in a colored bar, then brand and menu; best for clinics, schools and local shops with one thing to announce.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"shadcn-header-topbar","style":{"spacing":{"padding":{"top":"var:preset|spacing|2","right":"var:preset|spacing|4","bottom":"var:preset|spacing|2","left":"var:preset|spacing|4"}}},"backgroundColor":"primary","textColor":"primary-foreground","layout":{"type":"constrained"}} -->
<div class="wp-block-group shadcn-header-topbar has-primary-foreground-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--2);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--2);padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-tagline {"textAlign":"center","textColor":"primary-foreground","fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"border":{"bottom":{"color":"var(--wp--preset--color--border)","width":"1px"}},"spacing":{"padding":{"top":"0","right":"var:preset|spacing|4","bottom":"0","left":"var:preset|spacing|4"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:0;padding-right:var(--wp--preset--spacing--4);padding-bottom:0;padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|5","padding":{"top":"var:preset|spacing|4","right":"0","bottom":"var:preset|spacing|4","left":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--4);padding-right:0;padding-bottom:var(--wp--preset--spacing--4);padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":36,"shouldSyncIcon":true,"style":{"border":{"radius":"0.375rem"}}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"600","textDecoration":"none","fontStyle":"normal"}},"fontSize":"xl"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:navigation {"metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"overlayBackgroundColor":"background","overlayTextColor":"foreground","className":"is-style-pill","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->

<!-- wp:icon {"icon":"core/styles","className":"dark-mode-toggle"} /-->

<?php if ( function_exists( 'WC' ) ) : ?>
<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","fontSize":"sm"} /-->
<?php endif; ?>

<?php if ( function_exists( 'WC' ) ) : ?>
<!-- wp:woocommerce/mini-cart {"cartAndCheckoutRenderStyle":"removed","style":{"typography":{"fontSize":"var:preset|font-size|sm"}}} /-->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
