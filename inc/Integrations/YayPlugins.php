<?php

namespace Shadcn\Integrations;

use Shadcn\Traits\SingletonTrait;

/**
 * Gives the Yay plugins the theme's look, in light and dark mode.
 */
class YayPlugins {

	use SingletonTrait;

	/**
	 * A constant each plugin defines, in its free and its paid edition.
	 */
	const PLUGINS = array(
		'YAYREV_VERSION',
		'YAYBOOST_VERSION',
		'YAY_SWATCHES_VERSION',
		'YAYE_VERSION',
		'YAYDP_VERSION',
		'YAY_CURRENCY_VERSION',
		'YAYLOYALTY_VERSION',
	);

	protected function __construct() {
		// Late, so it follows the plugins' own stylesheets.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ), 100 );
		// After core has registered the theme's patterns.
		add_action( 'init', array( $this, 'remove_unusable_patterns' ), 20 );
		add_filter( 'render_block_core/shortcode', array( $this, 'hide_dead_switcher' ) );
	}

	public function enqueue_styles() {
		if ( ! self::has_yay_plugin() ) {
			return;
		}

		wp_enqueue_style(
			'shadcn-yay-plugins',
			get_template_directory_uri() . '/assets/css/yay-plugins.css',
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);
	}

	/**
	 * Header 8 is built around YayCurrency's switcher.
	 */
	public function remove_unusable_patterns() {
		if ( ! shortcode_exists( 'yaycurrency-switcher' ) && \WP_Block_Patterns_Registry::get_instance()->is_registered( 'shadcn/header-8' ) ) {
			unregister_block_pattern( 'shadcn/header-8' );
		}
	}

	/**
	 * With YayCurrency turned off later, visitors would read the shortcode in the header.
	 */
	public function hide_dead_switcher( $html ) {
		return false !== strpos( $html, '[yaycurrency-switcher' ) && ! shortcode_exists( 'yaycurrency-switcher' ) ? '' : $html;
	}

	private static function has_yay_plugin() {
		foreach ( self::PLUGINS as $constant ) {
			if ( defined( $constant ) ) {
				return true;
			}
		}

		return false;
	}
}

YayPlugins::get_instance();
