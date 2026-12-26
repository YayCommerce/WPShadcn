<?php
/**
 * Title: Footer 4 - Brand and menu
 * Slug: shadcn/footer-4
 * Categories: shadcn, footer
 * Block Types: core/template-part/footer
 * Description: Site name and tagline on the left, the menu on the right, the copyright under a line.
 * AI Hint: Two-column site footer with the site's own menu; best for services and small businesses.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|6","padding":{"top":"var:preset|spacing|8","right":"var:preset|spacing|4","bottom":"var:preset|spacing|6","left":"var:preset|spacing|4"}}},"backgroundColor":"code","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-code-background-color has-background" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--6);padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|7"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"constrained","contentSize":"24rem","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":36,"shouldSyncIcon":true,"style":{"border":{"radius":"0.375rem"}}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"600","textDecoration":"none","fontStyle":"normal"}},"fontSize":"lg"} /-->

<!-- wp:site-tagline {"textColor":"muted-foreground","fontSize":"sm"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"textColor":"muted-foreground","overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"fontSize":"sm","layout":{"type":"flex","justifyContent":"left","orientation":"vertical"}} /--></div>
<!-- /wp:group -->

<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"textColor":"muted-foreground","fontSize":"sm","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
<div class="wp-block-group has-muted-foreground-color has-text-color has-sm-font-size"><!-- wp:paragraph -->
<p>©</p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"isLink":false,"style":{"typography":{"fontStyle":"normal","fontWeight":"400"}},"fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
