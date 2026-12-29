<?php

namespace Shadcn;

use Shadcn\Traits\SingletonTrait;

class Core {
	use SingletonTrait;

	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'setup_theme' ) );
		add_action( 'after_setup_theme', array( $this, 'setup_editor_styles' ) );

		require_once __DIR__ . '/Core/Blocks.php';
		require_once __DIR__ . '/Core/Patterns.php';
		// Shared markup for the checkout layout patterns. Loaded here rather
		// than from a pattern file because WordPress requires the files in
		// patterns/ in an unspecified order, so no pattern can depend on
		// another having been loaded first.
		require_once __DIR__ . '/Patterns/CheckoutLayout.php';
		// One color for the whole palette, and the toolbar menu that opens it.
		require_once __DIR__ . '/SiteColor/Caller.php';
		require_once __DIR__ . '/AdminBar.php';
		// The blocks, the section patterns and Shadcn AI all ship with the
		// YayCommerce Blocks for Shadcn UI plugin; this only asks for it when missing.
		require_once __DIR__ . '/BlocksPlugin/Caller.php';
		require_once __DIR__ . '/StarterSites/Caller.php';
	}

	public function setup_theme() {
		// Add theme support for various features
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'custom-logo' );
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
		// Add theme support
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
	}

	public function setup_editor_styles() {
		add_theme_support( 'editor-styles' );
		add_editor_style( get_template_directory_uri() . '/assets/css/editor-style.css' );
	}
}

Core::get_instance();
