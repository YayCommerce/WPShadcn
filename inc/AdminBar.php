<?php
/**
 * "Edit with Shadcn" in the toolbar on the site: one menu for this page, its
 * template and the site color, in place of WordPress' separate "Edit Site"
 * and "Edit Page".
 *
 * @package Shadcn
 */

namespace Shadcn;

defined( 'ABSPATH' ) || exit;

use Shadcn\Traits\SingletonTrait;

class AdminBar {
	use SingletonTrait;

	const MENU = 'shadcn-edit';

	protected function __construct() {
		// The menu stands where "Edit Site" did (40); "Edit Page" comes at 80.
		add_action( 'admin_bar_menu', array( $this, 'add_menu' ), 41 );
		add_action( 'admin_bar_menu', array( $this, 'fill_menu' ), 81 );
		add_action( 'wp_enqueue_scripts', array( $this, 'add_style' ) );
	}

	/**
	 * @param \WP_Admin_Bar $bar
	 */
	public function add_menu( $bar ) {
		if ( is_admin() ) {
			return;
		}

		$bar->add_node(
			array(
				'id'    => self::MENU,
				'title' => '<span class="ab-icon" aria-hidden="true"></span><span class="ab-label">' . esc_html__( 'Edit with Shadcn', 'shadcn' ) . '</span>',
				'href'  => false,
			)
		);
	}

	/**
	 * @param \WP_Admin_Bar $bar
	 */
	public function fill_menu( $bar ) {
		if ( ! $bar->get_node( self::MENU ) ) {
			return;
		}

		$links = array();

		// A page of another editor, such as a product, keeps its own button.
		$edit   = $bar->get_node( 'edit' );
		$object = get_queried_object();
		if ( $edit && $object instanceof \WP_Post && self::in_block_editor( $object ) ) {
			$bar->remove_node( 'edit' );
			$links['edit'] = array(
				'title' => $edit->title,
				'href'  => $edit->href,
			);
		}

		$template = $bar->get_node( 'site-editor' );
		if ( $template ) {
			$bar->remove_node( 'site-editor' );
			$links['site-editor'] = array(
				'title' => self::template_title(),
				'href'  => $template->href,
			);
			$links['shadcn-color'] = array(
				'title' => esc_html__( 'Site Color', 'shadcn' ),
				'href'  => admin_url( 'site-editor.php?canvas=edit&' . SiteColor\Caller::QUERY . '=1' ),
			);
		}

		if ( ! $links ) {
			$bar->remove_node( self::MENU );
			return;
		}

		// A click on the menu itself does the first thing in it.
		$bar->add_node(
			array(
				'id'   => self::MENU,
				'href' => reset( $links )['href'],
			)
		);
		foreach ( $links as $id => $link ) {
			$bar->add_node(
				array(
					'id'     => $id,
					'parent' => self::MENU,
				) + $link
			);
		}
	}

	private static function in_block_editor( \WP_Post $post ) {
		require_once ABSPATH . 'wp-admin/includes/post.php';

		return use_block_editor_for_post( $post );
	}

	/**
	 * With the template's name: a change to it shows on every page that uses it.
	 */
	private static function template_title() {
		global $_wp_current_template_id;

		$template = $_wp_current_template_id ? get_block_template( $_wp_current_template_id ) : null;
		if ( ! $template || '' === (string) $template->title ) {
			return esc_html__( 'Edit template', 'shadcn' );
		}

		/* translators: %s: name of a template, e.g. Pages. */
		return esc_html( sprintf( __( 'Edit template: %s', 'shadcn' ), $template->title ) );
	}

	/**
	 * The icon, and the menu on small screens, where WordPress hides those it
	 * doesn't know.
	 */
	public function add_style() {
		if ( ! is_admin_bar_showing() ) {
			return;
		}

		wp_add_inline_style(
			'admin-bar',
			'#wpadminbar #wp-admin-bar-' . self::MENU . '>.ab-item .ab-icon:before{content:"\f464";top:2px}'
			. '@media screen and (max-width:782px){#wpadminbar #wp-admin-bar-' . self::MENU . '{display:block}'
			. '#wpadminbar #wp-admin-bar-' . self::MENU . '>.ab-item .ab-label{display:none}}'
		);
	}
}

AdminBar::get_instance();
