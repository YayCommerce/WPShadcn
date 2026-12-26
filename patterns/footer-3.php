<?php
/**
 * Title: Footer 3 - Centered
 * Slug: shadcn/footer-3
 * Categories: shadcn, footer
 * Block Types: core/template-part/footer
 * Description: Site name, tagline and menu, centered, with the copyright below.
 * AI Hint: Small centered site footer with the site's own menu; best for sites of a few pages.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|8","right":"var:preset|spacing|4","bottom":"var:preset|spacing|6","left":"var:preset|spacing|4"}}},"backgroundColor":"code","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-code-background-color has-background" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--6);padding-left:var(--wp--preset--spacing--4)"><!-- wp:site-title {"level":0,"textAlign":"center","style":{"typography":{"fontWeight":"600","textDecoration":"none","fontStyle":"normal"}},"fontSize":"lg"} /-->

<!-- wp:site-tagline {"textAlign":"center","textColor":"muted-foreground","fontSize":"sm"} /-->

<!-- wp:navigation {"textColor":"muted-foreground","overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|5"}},"fontSize":"sm","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|4"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--4)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"textColor":"muted-foreground","fontSize":"sm","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
<div class="wp-block-group has-muted-foreground-color has-text-color has-sm-font-size"><!-- wp:paragraph -->
<p>©</p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"isLink":false,"style":{"typography":{"fontStyle":"normal","fontWeight":"400"}},"fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
