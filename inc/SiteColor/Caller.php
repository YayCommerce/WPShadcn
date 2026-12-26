<?php
/**
 * Site color: the user picks one color in the Site Editor and the whole
 * palette follows, for light and dark.
 *
 * The editor script works out the colors (palette.js) and stores them in the
 * user's global styles, so WordPress saves, previews, undoes and restores
 * them like any style: the light palette as the theme's palette, the rest
 * under settings.custom.siteColor. WordPress prints the palette itself; this
 * class prints the rest, over the values in the theme's stylesheet.
 *
 * @package Shadcn
 */

namespace Shadcn\SiteColor;

defined( 'ABSPATH' ) || exit;

use Shadcn\Traits\SingletonTrait;

class Caller {
	use SingletonTrait;

	/** Query argument that opens the panel with the Site Editor. */
	const QUERY = 'shadcn-site-color';

	/**
	 * Where the theme writes in the primary color. A pale one is fine for a
	 * button's background, but text takes the stronger primary-text.
	 * editor.css has the same for the editor.
	 */
	const TEXT_RULES = 'a:where(:not(.wp-element-button)){color:var(--wp--preset--color--primary-text)}'
		. 'html .has-primary-color:not(.has-background){color:var(--wp--preset--color--primary-text)!important}'
		// Quiet text on the color itself: a softer shade of what is read there.
		. '.has-primary-background-color .has-muted-foreground-color{color:color-mix(in oklab,var(--wp--preset--color--primary-foreground) 88%,var(--wp--preset--color--primary))!important}'
		. '.wp-block-button:is(.is-style-outline,.is-style-ghost) .wp-block-button__link:not(.has-text-color,:hover){color:var(--wp--preset--color--primary-text)}';

	protected function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_editor_assets' ) );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_canvas_style' ) );
		// After the theme's stylesheet.
		add_action( 'wp_enqueue_scripts', array( $this, 'print_colors' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_page_panel' ), 20 );
		add_action( 'wp_head', array( $this, 'print_try_script' ), 100 );
		add_action( 'rest_api_init', array( $this, 'register_route' ) );
	}

	/**
	 * Appearance → Site Color: the Site Editor with the panel open.
	 */
	public function add_menu() {
		add_theme_page(
			__( 'Site Color', 'shadcn' ),
			__( 'Site Color', 'shadcn' ),
			'edit_theme_options',
			'site-editor.php?canvas=edit&' . self::QUERY . '=1'
		);
	}

	public function enqueue_editor_assets() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'site-editor' !== $screen->id || ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		$url = get_template_directory_uri() . '/inc/SiteColor/';
		self::register_shared();
		wp_enqueue_script(
			'shadcn-site-color',
			$url . 'script.js',
			array( 'shadcn-site-color-settings', 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-core-data', 'wp-data', 'wp-i18n', 'wp-notices' ),
			self::version(),
			true
		);
		wp_set_script_translations( 'shadcn-site-color', 'shadcn' );
		wp_enqueue_style( 'shadcn-site-color', $url . 'style.css', array(), self::version() );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only opens a panel.
		if ( isset( $_GET[ self::QUERY ] ) ) {
			wp_add_inline_script( 'shadcn-site-color', 'window.shadcnSiteColorOpen = true;', 'before' );
		}
	}

	/**
	 * The colors the palette doesn't have, and dark, in every editor's canvas.
	 */
	public function enqueue_canvas_style() {
		if ( is_admin() ) {
			wp_enqueue_style( 'shadcn-site-color-editor', get_template_directory_uri() . '/inc/SiteColor/editor.css', array(), self::version() );
		}
	}

	/**
	 * @return string The theme's version, also under a child theme.
	 */
	private static function version() {
		return wp_get_theme( get_template() )->get( 'Version' );
	}

	/**
	 * The scripts that work out a palette. Public: Shadcn AI offers the colors
	 * for a new site too.
	 */
	public static function register_shared() {
		$url = get_template_directory_uri() . '/inc/SiteColor/';
		wp_register_script( 'shadcn-palette', $url . 'palette.js', array(), self::version(), true );
		wp_register_script( 'shadcn-site-color-settings', $url . 'settings.js', array( 'shadcn-palette', 'wp-i18n' ), self::version(), true );
		wp_set_script_translations( 'shadcn-site-color-settings', 'shadcn' );
	}

	/**
	 * @return bool Whether this visitor can change the color on the page: the panel opens from the toolbar.
	 */
	private static function has_page_panel() {
		return ! is_admin() && is_admin_bar_showing() && current_user_can( 'edit_theme_options' );
	}

	/**
	 * The panel on the page itself. Other visitors load nothing of it.
	 */
	public function enqueue_page_panel() {
		if ( ! self::has_page_panel() ) {
			return;
		}

		$url = get_template_directory_uri() . '/inc/SiteColor/';
		self::register_shared();
		wp_enqueue_script( 'shadcn-site-color-page', $url . 'page.js', array( 'shadcn-site-color-settings' ), self::version(), true );
		wp_set_script_translations( 'shadcn-site-color-page', 'shadcn' );
		wp_add_inline_script(
			'shadcn-site-color-page',
			'window.shadcnSiteColorPage = ' . wp_json_encode(
				array(
					'read'      => rest_url( 'shadcn/v1/site-color' ),
					'save'      => rest_url( 'wp/v2/global-styles/' ),
					'nonce'     => wp_create_nonce( 'wp_rest' ),
					'css'       => $url . 'page.css?ver=' . self::version(),
					'textRules' => self::TEXT_RULES,
					'key'       => self::try_key(),
				),
				JSON_HEX_TAG
			) . ';',
			'before'
		);
	}

	/**
	 * Where the browser keeps the color being tried, for each site of a network.
	 */
	private static function try_key() {
		return 'shadcn-site-color:' . wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	}

	/**
	 * A color being tried stays from page to page. Set in the head, so the
	 * page doesn't show the old one first.
	 */
	public function print_try_script() {
		if ( ! self::has_page_panel() ) {
			return;
		}

		wp_print_inline_script_tag(
			sprintf(
				'try{var t=JSON.parse(sessionStorage.getItem(%s));if(t&&t.css){var s=new CSSStyleSheet();s.replaceSync(t.css);document.adoptedStyleSheets=document.adoptedStyleSheets.concat(s);window.shadcnSiteColorTry=s;var o=document.getElementById("shadcn-site-color-inline-css");if(o){o.disabled=true}}}catch(e){}',
				wp_json_encode( self::try_key(), JSON_HEX_TAG )
			)
		);
	}

	public function register_route() {
		register_rest_route(
			'shadcn/v1',
			'/site-color',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( $this, 'handle_read' ),
				'permission_callback' => static function () {
					return current_user_can( 'edit_theme_options' );
				},
			)
		);
	}

	/**
	 * What the panel on the page starts from. It saves through WordPress' own
	 * global styles route, which also keeps the revisions.
	 *
	 * @return \WP_REST_Response {id, settings, theme}: the user's global styles, and the theme's own palette.
	 */
	public function handle_read() {
		$id     = \WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		$post   = $id ? get_post( $id ) : null;
		$styles = $post ? json_decode( $post->post_content, true ) : null;
		$theme  = wp_get_global_settings( array( 'color', 'palette' ), array( 'origin' => 'base' ) );

		return rest_ensure_response(
			array(
				'id'       => (int) $id,
				'settings' => (object) ( isset( $styles['settings'] ) && is_array( $styles['settings'] ) ? $styles['settings'] : array() ),
				'theme'    => isset( $theme['theme'] ) ? array_values( $theme['theme'] ) : array(),
			)
		);
	}

	public function print_colors() {
		$color = wp_get_global_settings( array( 'custom', 'siteColor' ) );
		if ( ! is_array( $color ) ) {
			return;
		}

		// One step above the theme's `:root` and `.dark`, wherever they are printed.
		$css = self::rule( 'html:root', isset( $color['light'] ) ? $color['light'] : null )
			. self::rule( 'html.dark:root', isset( $color['dark'] ) ? $color['dark'] : null );

		if ( '' !== $css ) {
			wp_register_style( 'shadcn-site-color', false, array(), self::version() );
			wp_enqueue_style( 'shadcn-site-color' );
			wp_add_inline_style( 'shadcn-site-color', $css . self::TEXT_RULES );
		}
	}

	/**
	 * @param string $selector CSS selector.
	 * @param mixed  $colors   Hex colors by palette slug.
	 * @return string A CSS rule that sets their variables, or ''.
	 */
	private static function rule( $selector, $colors ) {
		$css = '';
		foreach ( is_array( $colors ) ? $colors : array() as $slug => $color ) {
			if ( preg_match( '/^[a-z-]+$/', (string) $slug ) && is_string( $color ) && preg_match( '/^#[0-9a-f]{6}$/i', $color ) ) {
				$css .= "--wp--preset--color--$slug:$color;";
			}
		}

		return '' === $css ? '' : $selector . '{' . $css . '}';
	}
}

Caller::get_instance();
