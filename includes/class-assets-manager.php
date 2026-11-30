<?php
/**
 * Frontend & Admin Assets Manager for Travel Core & Elementor Addons.
 * Synchronized with MW Engine Theme (`mwe-main` & `--mw-*` design tokens).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Travel_Core_Assets_Manager
 */
class Travel_Core_Assets_Manager {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_Assets_Manager|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_Assets_Manager
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		// Load at priority 20 so our stylesheet loads after `mwe-main` (MW Engine Theme).
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ), 20 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		// Ensure assets load inside Elementor Editor Preview iframe.
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'elementor/frontend/after_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
	}

	/**
	 * Enqueue Frontend CSS & Vanilla JS.
	 */
	public function enqueue_frontend_assets() {
		// Enqueue Google Font Plus Jakarta Sans (400, 500, 600, 700, 800) if not already enqueued by MW Engine Theme.
		if ( ! wp_style_is( 'mwe-google-font-plus-jakarta', 'enqueued' ) ) {
			wp_enqueue_style(
				'travel-core-plus-jakarta-sans',
				'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
				array(),
				null
			);
		}

		// Font Awesome 6 Free for icons across Elementor widgets and cards.
		if ( ! wp_style_is( 'font-awesome', 'enqueued' ) && ! wp_style_is( 'elementor-icons-fa-solid', 'enqueued' ) ) {
			wp_enqueue_style(
				'travel-core-fontawesome',
				'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
				array(),
				'6.5.2'
			);
		}

		$style_deps = array();
		if ( wp_style_is( 'mwe-main', 'enqueued' ) || wp_style_is( 'mwe-main', 'registered' ) ) {
			$style_deps[] = 'mwe-main';
		} elseif ( wp_style_is( 'astra-theme-css', 'enqueued' ) || wp_style_is( 'astra-theme-css', 'registered' ) ) {
			$style_deps[] = 'astra-theme-css';
		}

		$css_file = TRAVEL_CORE_PATH . 'assets/css/travel-core-frontend.css';
		$css_ver  = file_exists( $css_file ) ? TRAVEL_CORE_VERSION . '.' . filemtime( $css_file ) : TRAVEL_CORE_VERSION;

		// Main Frontend Stylesheet (MW Engine Theme & Elementor Free integrated).
		wp_enqueue_style(
			'travel-core-frontend',
			TRAVEL_CORE_URL . 'assets/css/travel-core-frontend.css',
			$style_deps,
			$css_ver
		);

		// Inject custom colors only if explicitly saved in Travel Core Settings and MW Engine theme variables aren't overriding.
		$saved_options = get_option( 'travel_core_settings', array() );
		$inline_vars   = array();

		if ( ! empty( $saved_options['primary_color'] ) ) {
			$inline_vars[] = '--tc-primary: ' . esc_attr( $saved_options['primary_color'] ) . ';';
		}
		if ( ! empty( $saved_options['secondary_color'] ) ) {
			$inline_vars[] = '--tc-secondary: ' . esc_attr( $saved_options['secondary_color'] ) . ';';
		}

		if ( ! empty( $inline_vars ) ) {
			wp_add_inline_style(
				'travel-core-frontend',
				':root { ' . implode( ' ', $inline_vars ) . ' }'
			);
		}

		// Main Frontend Script (Vanilla JS).
		wp_enqueue_script(
			'travel-core-frontend',
			TRAVEL_CORE_URL . 'assets/js/travel-core-frontend.js',
			array(),
			TRAVEL_CORE_VERSION,
			true
		);

		wp_localize_script(
			'travel-core-frontend',
			'TravelCoreConfig',
			array(
				'whatsappNumber' => travel_core_format_whatsapp_phone(),
				'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			)
		);
	}

	/**
	 * Enqueue Admin CSS & JS on CPT edit screens, taxonomy screens, and plugin settings.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		$is_settings_screen = false !== strpos( $hook_suffix, 'travel-core-settings' );

		if ( $is_settings_screen ) {
			wp_enqueue_style(
				'travel-core-settings',
				TRAVEL_CORE_URL . 'assets/css/travel-core-settings.css',
				array(),
				TRAVEL_CORE_VERSION
			);
			wp_enqueue_script(
				'travel-core-settings',
				TRAVEL_CORE_URL . 'assets/js/travel-core-settings.js',
				array(),
				TRAVEL_CORE_VERSION,
				true
			);
			return;
		}

		$is_tc_screen = (
			in_array( $screen->post_type, array( 'packages', 'transport', 'fastboat' ), true ) ||
			in_array( $screen->taxonomy, array( 'tour-categories', 'fastboat-routes' ), true )
		);

		if ( ! $is_tc_screen ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script( 'jquery-ui-sortable' );

		wp_enqueue_style(
			'travel-core-admin',
			TRAVEL_CORE_URL . 'assets/css/travel-core-admin.css',
			array(),
			TRAVEL_CORE_VERSION
		);

		wp_enqueue_script(
			'travel-core-admin',
			TRAVEL_CORE_URL . 'assets/js/travel-core-admin.js',
			array( 'jquery', 'jquery-ui-sortable' ),
			TRAVEL_CORE_VERSION,
			true
		);

		wp_localize_script(
			'travel-core-admin',
			'TravelCoreAdmin',
			array(
				'galleryTitle'  => __( 'Pilih Foto Galeri Paket Tour', 'travel-core' ),
				'galleryButton' => __( 'Tambahkan ke Galeri', 'travel-core' ),
				'termFotoTitle' => __( 'Pilih Foto Kategori Tour', 'travel-core' ),
				'termFotoBtn'   => __( 'Gunakan Foto Ini', 'travel-core' ),
				'scheduleLabel' => __( 'Jadwal #', 'travel-core' ),
			)
		);
	}
}
