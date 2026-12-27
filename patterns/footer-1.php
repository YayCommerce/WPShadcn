<?php
/**
 * Title: Footer 1
 * Slug: shadcn/footer-1
 * Categories: shadcn, footer
 * Block Types: core/template-part/footer
 * Description: A footer with logo, title, tagline, navigation, and social media links.
 * AI Hint: Three-column footer with brand block, tagline, H4 link groups, and social icons; best as a full site footer for content-rich sites.
 */

?>

<!-- wp:group {"className":"is-style-default","style":{"spacing":{"blockGap":"var:preset|spacing|8","padding":{"top":"var:preset|spacing|8","bottom":"var:preset|spacing|8","left":"var:preset|spacing|4","right":"var:preset|spacing|4"}}},"backgroundColor":"code","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-default has-code-background-color has-background" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--4)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|8"}}}} -->
	<div class="wp-block-columns alignwide"><!-- wp:column -->
	<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":40,"shouldSyncIcon":true,"style":{"border":{"radius":"0.375rem"},"spacing":{"margin":{"bottom":"var:preset|spacing|2"}}}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"600","textDecoration":"none","fontStyle":"normal"}},"fontSize":"lg"} /-->

<!-- wp:site-tagline {"style":{"typography":{"fontSize":"var:preset|font-size|sm"},"elements":{"link":{"color":{"text":"var:preset|color|muted-foreground"}}}},"textColor":"muted-foreground"} /--></div>
<!-- /wp:group --></div>
	<!-- /wp:column -->
	
	<!-- wp:column -->
	<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group"><!-- wp:heading {"level":4,"style":{"typography":{"fontSize":"var:preset|font-size|base","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|4"}}}} -->
	<h4 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--4);font-size:var(--wp--preset--font-size--base);font-weight:600"><?php esc_html_e( 'Quick Links', 'shadcn' ); ?></h4>
	<!-- /wp:heading -->
	
	<!-- wp:navigation {"textColor":"muted-foreground","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
	<!-- wp:navigation-link {"label":"Shop","url":"#"} /-->

	<!-- wp:navigation-link {"label":"Blog","url":"#"} /-->

	<!-- wp:navigation-link {"label":"About","url":"#"} /-->

	<!-- /wp:navigation -->
	</div>
	<!-- /wp:group --></div>
	<!-- /wp:column -->
	
	<!-- wp:column -->
	<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group"><!-- wp:heading {"level":4,"style":{"typography":{"fontSize":"var:preset|font-size|base","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|4"}}}} -->
	<h4 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--4);font-size:var(--wp--preset--font-size--base);font-weight:600"><?php esc_html_e( 'Connect', 'shadcn' ); ?></h4>
	<!-- /wp:heading -->
	
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|sm"},"elements":{"link":{"color":{"text":"var:preset|color|muted-foreground"}}}},"textColor":"muted-foreground"} -->
	<p class="has-muted-foreground-color has-text-color has-link-color" style="font-size:var(--wp--preset--font-size--sm)"><?php esc_html_e( 'Follow us on social media for updates and news.', 'shadcn' ); ?></p>
	<!-- /wp:paragraph -->
	
	<!-- wp:social-links {"iconColor":"muted-foreground","iconColorValue":"var(\u002d\u002dmuted-foreground)","iconBackgroundColor":"transparent","iconBackgroundColorValue":"transparent","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|2"}}}} -->
	<ul class="wp-block-social-links has-icon-color has-icon-background-color"><!-- wp:social-link {"url":"#","service":"twitter"} /-->
	
	<!-- wp:social-link {"url":"#","service":"facebook"} /-->
	
	<!-- wp:social-link {"url":"#","service":"instagram"} /-->
	
	<!-- wp:social-link {"url":"#","service":"linkedin"} /--></ul>
	<!-- /wp:social-links --></div>
	<!-- /wp:group --></div>
	<!-- /wp:column --></div>
	<!-- /wp:columns -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->
	
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|muted-foreground"}}},"spacing":{"blockGap":"0"}},"textColor":"muted-foreground","layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group has-muted-foreground-color has-text-color has-link-color"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|sm"},"spacing":{"margin":{"right":"6px"}}}} -->
	<p style="margin-right:6px;font-size:var(--wp--preset--font-size--sm)">© <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
	<!-- /wp:paragraph -->
	
	<!-- wp:site-title {"level":0,"isLink":false,"style":{"typography":{"fontStyle":"normal","fontWeight":"400"}},"fontSize":"sm"} /-->
	
	<!-- wp:paragraph {"fontSize":"sm"} -->
	<p class="has-sm-font-size">. <?php esc_html_e( 'All rights reserved.', 'shadcn' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group -->
	
	<!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|muted-foreground"}}},"spacing":{"blockGap":"var:preset|spacing|1"}},"textColor":"muted-foreground","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group has-muted-foreground-color has-text-color has-link-color"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|sm"}}} -->
	<p style="font-size:var(--wp--preset--font-size--sm)"><?php esc_html_e( 'Powered by', 'shadcn' ); ?></p>
	<!-- /wp:paragraph -->
	
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|sm","fontWeight":"600"}}} -->
	<p style="font-size:var(--wp--preset--font-size--sm);font-weight:600"><?php esc_html_e( 'Shadcn WP Theme', 'shadcn' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group --></div>
	<!-- /wp:group --></div>
	<!-- /wp:group -->
