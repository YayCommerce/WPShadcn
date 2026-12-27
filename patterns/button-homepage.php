<?php
/**
 * Title: Button to the Homepage
 * Slug: shadcn/button-homepage
 * Categories: shadcn, 404
 * Inserter: no
 * Description: The button of the 404 template. A template can't know the site's address, a pattern can.
 * AI Hint: One centered button back to the homepage; only for the 404 template.
 */

?>
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to Homepage', 'shadcn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
