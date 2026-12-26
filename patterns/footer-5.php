<?php
/**
 * Title: Footer 5 - Colored
 * Slug: shadcn/footer-5
 * Categories: shadcn, footer
 * Block Types: core/template-part/footer
 * Description: The site name in large letters on the site's main color, with the menu beside it.
 * AI Hint: Bold site footer on the primary color with the site's own menu; best for brands that want a strong close.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|8","right":"var:preset|spacing|4","bottom":"var:preset|spacing|8","left":"var:preset|spacing|4"}}},"backgroundColor":"primary","textColor":"primary-foreground","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-primary-foreground-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--4)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"600","textDecoration":"none","fontStyle":"normal"},"elements":{"link":{"color":{"text":"var:preset|color|primary-foreground"}}}},"textColor":"primary-foreground","fontSize":"3-xl"} /-->

<!-- wp:navigation {"textColor":"primary-foreground","overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|5"}},"fontSize":"sm","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-tagline {"textColor":"primary-foreground","fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
