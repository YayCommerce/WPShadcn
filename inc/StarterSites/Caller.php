<?php
/**
 * Appearance → Starter sites while YayCommerce Blocks for Shadcn UI is not
 * active: pictures of the websites it brings, and the button to get it.
 *
 * Shows only. The websites, and putting one on the site, are the plugin's:
 * wordpress.org allows no demo imports in themes. Once active, the plugin has
 * a page of its own at the same address.
 *
 * @package Shadcn
 */

namespace Shadcn\StarterSites;

defined( 'ABSPATH' ) || exit;

use Shadcn\BlocksPlugin\Caller as BlocksPlugin;
use Shadcn\Traits\SingletonTrait;

class Caller {
	use SingletonTrait;

	/** The same as the plugin's page. */
	const PAGE = 'shadcn-starter-sites';

	protected function __construct() {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	/**
	 * @param string $site Slug of the site to open, or '' for the list.
	 * @return string
	 */
	public static function url( $site = '' ) {
		return add_query_arg( array_filter( array( 'page' => self::PAGE, 'site' => $site ) ), admin_url( 'themes.php' ) );
	}

	/**
	 * The plugin's sites, in its order. Its scripts/check-starter-sites.php
	 * tells when the two differ.
	 *
	 * @return array[] By slug.
	 */
	public static function sites() {
		return array(
			'planbird'        => array(
				'name'  => 'Planbird',
				'kind'  => __( 'Software and apps', 'shadcn' ),
				'pages' => array( 'Home', 'Features', 'Pricing', 'About', 'Contact' ),
			),
			'marlow'          => array(
				'name'  => 'Marlow',
				'kind'  => __( 'Studio or agency', 'shadcn' ),
				'pages' => array( 'Home', 'Work', 'Services', 'About', 'Contact' ),
			),
			'ida-norberg'     => array(
				'name'  => 'Ida Norberg',
				'kind'  => __( 'Photographer or artist', 'shadcn' ),
				'pages' => array( 'Home', 'Work', 'Prices', 'About', 'Contact' ),
			),
			'juniper'         => array(
				'name'  => 'Juniper',
				'kind'  => __( 'Café or restaurant', 'shadcn' ),
				'pages' => array( 'Home', 'Menu', 'About', 'Contact' ),
			),
			'fernhill'        => array(
				'name'  => 'Fernhill',
				'kind'  => __( 'Local service', 'shadcn' ),
				'pages' => array( 'Home', 'Services', 'About', 'Contact' ),
			),
			'saltmarsh-house' => array(
				'name'  => 'Saltmarsh House',
				'kind'  => __( 'Guest house or hotel', 'shadcn' ),
				'pages' => array( 'Home', 'Rooms', 'Food', 'Nearby', 'About', 'Contact' ),
			),
			'alder-street'    => array(
				'name'  => 'Alder Street Dental',
				'kind'  => __( 'Dentist or clinic', 'shadcn' ),
				'pages' => array( 'Home', 'Treatments', 'Prices', 'First visit', 'About', 'Contact' ),
			),
			'sunday-mat'      => array(
				'name'  => 'Sunday Mat',
				'kind'  => __( 'Yoga or fitness studio', 'shadcn' ),
				'pages' => array( 'Home', 'Classes', 'Timetable', 'Prices', 'About', 'Contact' ),
			),
			'hartwell-boone'  => array(
				'name'  => 'Hartwell & Boone',
				'kind'  => __( 'Accountant or adviser', 'shadcn' ),
				'pages' => array( 'Home', 'Services', 'Prices', 'Dates', 'About', 'Contact' ),
			),
			'second-helping'  => array(
				'name'  => 'Second Helping',
				'kind'  => __( 'Charity or community', 'shadcn' ),
				'pages' => array( 'Home', 'Get food', 'Give', 'Volunteer', 'About', 'Contact' ),
			),
			'kiln-street'     => array(
				'name'  => 'Kiln Street',
				'kind'  => __( 'Online shop', 'shadcn' ),
				'pages' => array( 'Home', 'About', 'Help', 'Contact' ),
				'shop'  => true,
			),
		);
	}

	public function add_page() {
		// Who can't get the plugin has nothing to do here.
		if ( defined( 'SHADCN_BLOCKS_VERSION' ) || ! BlocksPlugin::get_instance()->start_action() ) {
			return;
		}
		add_theme_page(
			__( 'Starter sites', 'shadcn' ),
			__( 'Starter sites', 'shadcn' ),
			'edit_theme_options',
			self::PAGE,
			array( $this, 'render' )
		);
	}

	public function enqueue( $hook ) {
		if ( 'appearance_page_' . self::PAGE !== $hook || defined( 'SHADCN_BLOCKS_VERSION' ) ) {
			return;
		}
		wp_enqueue_style( 'shadcn-starter-sites', get_template_directory_uri() . '/inc/StarterSites/style.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );
	}

	public function render() {
		$sites = self::sites();
		$slug  = isset( $_GET['site'] ) ? sanitize_key( $_GET['site'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only chooses what to show.
		if ( isset( $sites[ $slug ] ) ) {
			$this->render_site( $slug, $sites[ $slug ] );
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Starter sites', 'shadcn' ); ?></h1>
			<div class="shadcn-starters-intro">
				<div>
					<p><?php esc_html_e( 'Whole websites with pages, a menu and colors, to make your own. No account needed.', 'shadcn' ); ?></p>
					<p><?php $this->say_plugin(); ?></p>
				</div>
				<?php $this->render_button( '' ); ?>
			</div>
			<ul class="shadcn-starters">
				<?php foreach ( $sites as $slug => $site ) : ?>
					<li>
						<a href="<?php echo esc_url( self::url( $slug ) ); ?>">
							<?php $this->render_picture( $slug, '', 'lazy' ); ?>
							<span class="shadcn-starters__text">
								<strong><?php echo esc_html( $site['name'] ); ?></strong>
								<span><?php echo esc_html( $site['kind'] ); ?></span>
								<span>
									<?php
									$count = count( $site['pages'] );
									/* translators: %d: number of pages. */
									echo esc_html( sprintf( _n( '%d page', '%d pages', $count, 'shadcn' ), $count ) );
									?>
								</span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}

	/**
	 * @param string $slug
	 * @param array  $site See sites().
	 */
	private function render_site( $slug, array $site ) {
		?>
		<div class="wrap">
			<p><a href="<?php echo esc_url( self::url() ); ?>"><?php esc_html_e( '← All starter sites', 'shadcn' ); ?></a></p>
			<div class="shadcn-starter">
				<div class="shadcn-starter__side">
					<h1><?php echo esc_html( $site['name'] ); ?></h1>
					<p><?php echo esc_html( $site['kind'] ); ?></p>
					<h2><?php esc_html_e( 'Pages', 'shadcn' ); ?></h2>
					<ul>
						<?php foreach ( $site['pages'] as $page ) : ?>
							<li><?php echo esc_html( $page ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php $this->render_button( $slug ); ?>
					<p><?php $this->say_plugin(); ?></p>
					<p><?php esc_html_e( 'Next you look through every page and change its name and color. Visitors see nothing until you put it live.', 'shadcn' ); ?></p>
					<?php if ( ! empty( $site['shop'] ) && ! class_exists( 'WooCommerce' ) ) : ?>
						<p><?php esc_html_e( 'This one also needs WooCommerce, which is free too.', 'shadcn' ); ?></p>
					<?php endif; ?>
				</div>
				<?php
				/* translators: %s: name of a starter site. */
				$this->render_picture( $slug, sprintf( __( 'Homepage of %s', 'shadcn' ), $site['name'] ), 'eager' );
				?>
			</div>
		</div>
		<?php
	}

	/** What the button does. */
	private function say_plugin() {
		echo esc_html(
			BlocksPlugin::get_instance()->is_installed()
				? __( 'Starter sites come with the plugin YayCommerce Blocks for Shadcn UI, which is installed but not active. The button activates it.', 'shadcn' )
				: __( 'Starter sites come with the free plugin YayCommerce Blocks for Shadcn UI. The button installs it from WordPress.org.', 'shadcn' )
		);
	}

	private function render_button( $site ) {
		$action = BlocksPlugin::get_instance()->start_action( $site );
		if ( $action ) {
			printf( '<p><a class="button button-primary button-hero" href="%1$s">%2$s</a></p>', esc_url( $action['url'] ), esc_html( $action['label'] ) );
		}
	}

	/** The whole homepage in one long picture. */
	private function render_picture( $slug, $alt, $loading ) {
		$size = wp_getimagesize( get_template_directory() . '/assets/images/starter-sites/' . $slug . '.webp' );
		if ( ! $size ) {
			return;
		}
		printf(
			'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" loading="%5$s" style="--shadcn-starter-length:%6$s" />',
			esc_url( get_template_directory_uri() . '/assets/images/starter-sites/' . $slug . '.webp' ),
			esc_attr( $alt ),
			(int) $size[0],
			(int) $size[1],
			esc_attr( $loading ),
			esc_attr( number_format( $size[1] / $size[0], 2, '.', '' ) )
		);
	}
}

Caller::get_instance();
