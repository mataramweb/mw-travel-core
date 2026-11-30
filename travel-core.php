<?php
/**
 * Plugin Name:       MW Travel Core
 * Plugin URI:        https://mataramweb.com
 * Description:       Core engine untuk website travel & sewa kendaraan: post type Packages, Transport, Tour Categories, mesin pencarian & filter, template katalog, serta widget Elementor khusus travel. Widget presentasi umum (About, CTA, USP, Section Heading) kini disediakan oleh tema MW Engine.
 * Version:           1.2.16
 * Update URI:        https://github.com/mataramweb/mw-travel-core
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Mataram Web
 * Author URI:        https://mataramweb.com
 * Text Domain:       travel-core
 * Domain Path:       /languages
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define plugin constants.
define( 'TRAVEL_CORE_VERSION', '1.2.16' );
define( 'TRAVEL_CORE_FILE', __FILE__ );
define( 'TRAVEL_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'TRAVEL_CORE_URL', plugin_dir_url( __FILE__ ) );
define( 'TRAVEL_CORE_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main Travel_Core Class.
 *
 * @since 1.0.0
 */
final class Travel_Core_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_Plugin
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
		$this->includes();
		$this->init_hooks();
	}

	/**
	 * Include required core files.
	 */
	private function includes() {
		require_once TRAVEL_CORE_PATH . 'includes/helper-functions.php';
		require_once TRAVEL_CORE_PATH . 'includes/card-renderers.php';
		require_once TRAVEL_CORE_PATH . 'includes/fastboat-renderers.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-cpt-manager.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-metabox-manager.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-search-filter.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-settings-page.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-template-loader.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-assets-manager.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-widgets.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-github-updater.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-translation-editor.php';
		require_once TRAVEL_CORE_PATH . 'elementor/class-elementor-init.php';
	}

	/**
	 * Initialize hooks and subsystems.
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

		// Initialize core managers.
		Travel_Core_CPT_Manager::instance();
		Travel_Core_Metabox_Manager::instance();
		Travel_Core_Search_Filter::instance();
		Travel_Core_Settings_Page::instance();
		Travel_Core_Template_Loader::instance();
		Travel_Core_Assets_Manager::instance();
		Travel_Core_GitHub_Updater::instance();
		Travel_Core_Translation_Editor::instance();
		Travel_Core_Elementor_Init::instance();

		// Plugin action links.
		add_filter( 'plugin_action_links_' . TRAVEL_CORE_BASENAME, array( $this, 'plugin_action_links' ) );
	}

	/**
	 * Load plugin textdomain.
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'travel-core',
			false,
			dirname( TRAVEL_CORE_BASENAME ) . '/languages/'
		);
	}

	/**
	 * Add Settings link on Plugins screen.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function plugin_action_links( $links ) {
		$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=travel-core-settings' ) ) . '">' . esc_html__( 'Settings', 'travel-core' ) . '</a>';
		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Plugin activation callback.
	 */
	public static function activate() {
		require_once TRAVEL_CORE_PATH . 'includes/helper-functions.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-cpt-manager.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-search-filter.php';
		require_once TRAVEL_CORE_PATH . 'includes/class-github-updater.php';

		$cpt_manager = Travel_Core_CPT_Manager::instance();
		$cpt_manager->register_post_types();
		$cpt_manager->register_taxonomies();

		Travel_Core_Search_Filter::clear_all_transients();
		Travel_Core_GitHub_Updater::install_mu_plugin();
		flush_rewrite_rules();
	}

	/**
	 * Plugin deactivation callback.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}
}

register_activation_hook( __FILE__, array( 'Travel_Core_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Travel_Core_Plugin', 'deactivate' ) );

/**
 * Boot the plugin.
 *
 * @return Travel_Core_Plugin
 */
function travel_core() {
	return Travel_Core_Plugin::instance();
}

travel_core();
