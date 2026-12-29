<?php

namespace Shadcn\Integrations;

use Shadcn\Traits\SingletonTrait;

class WooCommerce {

	use SingletonTrait;

	public function __construct() {
		add_action( 'init', array( $this, 'init' ) );
	}

	public function init() {
		// enqueue_block_assets covers the editor as well as the front end. The
		// editor renders the same cart and checkout DOM, so without these the
		// canvas shows unstyled WooCommerce markup and a merchant cannot judge
		// what they are editing; the layout picker's schematics are laid out by
		// the same rules.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_styles' ) );
		add_filter( 'render_block_data', array( $this, 'enter_suggestions' ) );
		add_filter( 'render_block_woocommerce/product-collection', array( $this, 'leave_suggestions' ), 10, 2 );
		// After WooCommerce has made its own query of the block's.
		add_filter( 'query_loop_block_query_vars', array( $this, 'leave_out_viewed_product' ), 20 );
	}

	/** Whether the "You might also like" strip of a mini-cart layout is being printed. */
	private static $in_suggestions = false;

	public static function in_suggestions() {
		return self::$in_suggestions;
	}

	public function enter_suggestions( $block ) {
		if ( self::is_suggestions( $block ) ) {
			self::$in_suggestions = true;
		}

		return $block;
	}

	public function leave_suggestions( $html, $block ) {
		if ( self::is_suggestions( $block ) ) {
			self::$in_suggestions = false;
		}

		return $html;
	}

	/**
	 * The strip doesn't offer the product the shopper is looking at. The
	 * mini-cart comes first on the page, so plugins that print once for that
	 * product would do it in there, out of sight.
	 *
	 * @param array $query WP_Query arguments.
	 * @return array
	 */
	public function leave_out_viewed_product( $query ) {
		if ( ! self::$in_suggestions || ! function_exists( 'is_product' ) || ! is_product() ) {
			return $query;
		}

		$viewed                = get_queried_object_id();
		$query['post__not_in'] = array_merge( isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array(), array( $viewed ) );
		// WordPress looks at only one of the two.
		if ( ! empty( $query['post__in'] ) ) {
			$left              = array_diff( array_map( 'intval', (array) $query['post__in'] ), array( $viewed ) );
			$query['post__in'] = $left ? array_values( $left ) : array( 0 );
		}

		return $query;
	}

	private static function is_suggestions( $block ) {
		return 'woocommerce/product-collection' === $block['blockName']
			&& isset( $block['attrs']['className'] )
			&& in_array( 'is-mini-cart-suggestions', explode( ' ', $block['attrs']['className'] ), true );
	}

	/**
	 * The theme's WooCommerce styling.
	 *
	 * The layout stylesheets only match once a layout class is applied, so
	 * loading them unconditionally costs a request and changes nothing else.
	 */
	public function enqueue_styles() {
		$version = wp_get_theme()->get( 'Version' );
		$base    = get_template_directory_uri() . '/assets/css/';

		wp_enqueue_style( 'shadcn-woocommerce', $base . 'woocommerce.css', array(), $version );
		wp_enqueue_style( 'shadcn-mini-cart-layouts', $base . 'mini-cart-layouts.css', array(), $version );
		wp_enqueue_style( 'shadcn-checkout-layouts', $base . 'checkout-layouts.css', array(), $version );
		wp_enqueue_style( 'shadcn-product-card-layouts', $base . 'product-card-layouts.css', array(), $version );
	}
}

WooCommerce::get_instance();
