<?php
/**
 * Title: Footer 2
 * Slug: shadcn/footer-2
 * Categories: shadcn, footer
 * Block Types: core/template-part/footer
 * Description: A footer with logo, title, tagline, navigation, and social media links.
 * AI Hint: Slim single-row footer with brand, short tagline, and inline links; best for minimal sites wanting a quiet footer.
 */

?>

<!-- wp:group {"className":"is-style-default","style":{"spacing":{"blockGap":"var:preset|spacing|8","padding":{"top":"var:preset|spacing|8","bottom":"var:preset|spacing|8","left":"var:preset|spacing|4","right":"var:preset|spacing|4"}}},"backgroundColor":"code","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-default has-code-background-color has-background" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|muted-foreground"}}},"spacing":{"blockGap":"0"}},"textColor":"muted-foreground","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-muted-foreground-color has-text-color has-link-color"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|sm"},"spacing":{"margin":{"right":"6px"}}}} -->
<p style="margin-right:6px;font-size:var(--wp--preset--font-size--sm)">© <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"isLink":false,"style":{"typography":{"fontStyle":"normal","fontWeight":"400"}},"fontSize":"sm"} /-->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size">. All rights reserved.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|muted-foreground"}}},"spacing":{"blockGap":"var:preset|spacing|1"}},"textColor":"muted-foreground","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-muted-foreground-color has-text-color has-link-color"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|sm"}}} -->
<p style="font-size:var(--wp--preset--font-size--sm)">Powered by</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|sm","fontWeight":"600"}}} -->
<p style="font-size:var(--wp--preset--font-size--sm);font-weight:600">Shadcn WP Theme</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->