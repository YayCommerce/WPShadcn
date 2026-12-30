<?php
/**
 * Appearance → Starter sites while YayCommerce Blocks for Shadcn UI is not
 * active: what the plugin adds to the editor, and the button to get it.
 *
 * About the plugin only: its starter sites are its own. Once active, it has a
 * page of its own at the same address.
 *
 * @package Shadcn
 */

namespace Shadcn\BlocksPlugin;

defined( 'ABSPATH' ) || exit;

use Shadcn\Traits\SingletonTrait;

class Page {
	use SingletonTrait;

	/** The same as the plugin's page. */
	const SLUG = 'shadcn-starter-sites';

	protected function __construct() {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	/**
	 * @return string
	 */
	public static function url() {
		return admin_url( 'themes.php?page=' . self::SLUG );
	}

	public function add_page() {
		// Who can't get the plugin has nothing to do here.
		if ( defined( 'SHADCN_BLOCKS_VERSION' ) || ! Caller::get_instance()->start_action() ) {
			return;
		}
		add_theme_page(
			__( 'Starter sites', 'shadcn' ),
			__( 'Starter sites', 'shadcn' ),
			'edit_theme_options',
			self::SLUG,
			array( $this, 'render' )
		);
	}

	public function enqueue( $hook ) {
		if ( 'appearance_page_' . self::SLUG === $hook && ! defined( 'SHADCN_BLOCKS_VERSION' ) ) {
			wp_enqueue_style( 'shadcn-blocks-page', get_template_directory_uri() . '/inc/BlocksPlugin/page.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );
		}
	}

	/**
	 * @return array[] {title, text, drawing: shapes in a 240 x 140 picture, see page.css for their classes}
	 */
	private static function parts() {
		return array(
			array(
				'title'   => __( 'Section patterns', 'shadcn' ),
				'text'    => __( 'More than 500 sections for your pages, such as heroes, features, pricing and questions.', 'shadcn' ),
				'drawing' => '<rect class="ink" x="70" y="22" width="100" height="10" rx="3"></rect><rect x="52" y="40" width="136" height="5" rx="2.5"></rect><rect class="accent" x="96" y="54" width="48" height="14" rx="4"></rect><rect class="card" x="24" y="84" width="58" height="38" rx="5"></rect><rect class="card" x="91" y="84" width="58" height="38" rx="5"></rect><rect class="card" x="158" y="84" width="58" height="38" rx="5"></rect><rect x="32" y="94" width="28" height="5" rx="2.5"></rect><rect x="99" y="94" width="28" height="5" rx="2.5"></rect><rect x="166" y="94" width="28" height="5" rx="2.5"></rect>',
			),
			array(
				'title'   => __( 'Tabs, accordions and carousels', 'shadcn' ),
				'text'    => __( 'Blocks that fit more on a page and work with the keyboard.', 'shadcn' ),
				'drawing' => '<rect class="card" x="24" y="20" width="192" height="24" rx="6"></rect><rect class="accent" x="28" y="24" width="60" height="16" rx="4"></rect><rect x="104" y="30" width="34" height="5" rx="2.5"></rect><rect x="164" y="30" width="34" height="5" rx="2.5"></rect><rect class="ink" x="24" y="60" width="90" height="7" rx="3"></rect><rect x="24" y="74" width="192" height="5" rx="2.5"></rect><rect x="24" y="84" width="150" height="5" rx="2.5"></rect><path class="line" d="M24 100h192M24 120h192M206 108l4 4 4-4"></path><rect class="ink" x="24" y="107" width="70" height="6" rx="3"></rect>',
			),
			array(
				'title'   => __( 'Drawers, sheets and dialogs', 'shadcn' ),
				'text'    => __( 'Panels that open over the page for a menu, details or a form.', 'shadcn' ),
				'drawing' => '<rect x="24" y="24" width="80" height="7" rx="3"></rect><rect x="24" y="40" width="96" height="5" rx="2.5"></rect><rect x="24" y="50" width="84" height="5" rx="2.5"></rect><rect class="shade" x="0" y="0" width="240" height="140"></rect><rect class="card" x="136" y="0" width="104" height="140"></rect><rect class="ink" x="150" y="22" width="56" height="8" rx="3"></rect><rect x="150" y="40" width="74" height="5" rx="2.5"></rect><rect x="150" y="50" width="62" height="5" rx="2.5"></rect><rect class="accent" x="150" y="106" width="74" height="16" rx="4"></rect>',
			),
			array(
				'title'   => __( 'Forms', 'shadcn' ),
				'text'    => __( 'Contact and sign-up forms. Messages reach you by email, with a copy in your dashboard.', 'shadcn' ),
				'drawing' => '<rect class="card" x="50" y="14" width="140" height="112" rx="8"></rect><rect x="64" y="26" width="34" height="5" rx="2.5"></rect><rect class="field" x="64" y="35" width="112" height="15" rx="4"></rect><rect x="64" y="58" width="44" height="5" rx="2.5"></rect><rect class="field" x="64" y="67" width="112" height="24" rx="4"></rect><rect class="accent" x="64" y="100" width="50" height="15" rx="4"></rect>',
			),
			array(
				'title'   => __( 'Shop sections', 'shadcn' ),
				'text'    => __( 'New arrivals, best sellers and categories, filled with your own products. Needs WooCommerce.', 'shadcn' ),
				'drawing' => '<rect class="ink" x="24" y="16" width="70" height="8" rx="3"></rect><rect class="card" x="24" y="34" width="58" height="90" rx="5"></rect><rect class="card" x="91" y="34" width="58" height="90" rx="5"></rect><rect class="card" x="158" y="34" width="58" height="90" rx="5"></rect><rect class="soft" x="29" y="39" width="48" height="44" rx="3"></rect><rect class="soft" x="96" y="39" width="48" height="44" rx="3"></rect><rect class="soft" x="163" y="39" width="48" height="44" rx="3"></rect><rect x="30" y="91" width="34" height="5" rx="2.5"></rect><rect x="97" y="91" width="34" height="5" rx="2.5"></rect><rect x="164" y="91" width="34" height="5" rx="2.5"></rect><rect class="accent" x="30" y="104" width="24" height="9" rx="3"></rect><rect class="accent" x="97" y="104" width="24" height="9" rx="3"></rect><rect class="accent" x="164" y="104" width="24" height="9" rx="3"></rect>',
			),
			array(
				'title'   => __( 'Shadcn AI', 'shadcn' ),
				'text'    => __( 'Describe a page and get it made of these patterns, with texts of your own. It sends nothing before you agree.', 'shadcn' ),
				'drawing' => '<rect class="card" x="34" y="20" width="172" height="44" rx="8"></rect><rect x="46" y="32" width="110" height="5" rx="2.5"></rect><rect x="46" y="43" width="74" height="5" rx="2.5"></rect><path class="accent" d="M186 33l2.6 6.4L195 42l-6.4 2.6L186 51l-2.6-6.4L177 42l6.4-2.6z"></path><rect class="card" x="34" y="78" width="80" height="44" rx="5"></rect><rect class="card" x="126" y="78" width="80" height="44" rx="5"></rect><rect class="ink" x="44" y="88" width="44" height="6" rx="3"></rect><rect x="44" y="101" width="58" height="5" rx="2.5"></rect><rect class="soft" x="132" y="84" width="68" height="32" rx="3"></rect>',
			),
		);
	}

	public function render() {
		$action = Caller::get_instance()->start_action();
		$shapes = array(
			'rect' => array_fill_keys( array( 'class', 'x', 'y', 'width', 'height', 'rx' ), true ),
			'path' => array_fill_keys( array( 'class', 'd' ), true ),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Starter sites', 'shadcn' ); ?></h1>
			<div class="shadcn-blocks-intro">
				<div>
					<p><?php esc_html_e( 'Starter sites are part of YayCommerce Blocks for Shadcn UI, the free plugin made for this theme. It also adds these blocks and patterns to the block editor.', 'shadcn' ); ?></p>
					<p>
						<?php
						echo esc_html(
							Caller::get_instance()->is_installed()
								? __( 'The plugin is installed but not active.', 'shadcn' )
								: __( 'The theme works without it too. The button installs it from WordPress.org.', 'shadcn' )
						);
						?>
					</p>
				</div>
				<?php if ( $action ) : ?>
					<p><a class="button button-primary button-hero" href="<?php echo esc_url( $action['url'] ); ?>"><?php echo esc_html( $action['label'] ); ?></a></p>
				<?php endif; ?>
			</div>
			<ul class="shadcn-blocks-parts">
				<?php foreach ( self::parts() as $part ) : ?>
					<li>
						<svg viewBox="0 0 240 140" aria-hidden="true" focusable="false"><?php echo wp_kses( $part['drawing'], $shapes ); ?></svg>
						<h2><?php echo esc_html( $part['title'] ); ?></h2>
						<p><?php echo esc_html( $part['text'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}
}

Page::get_instance();
