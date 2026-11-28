<?php
/**
 * Elementor Free Integration & Custom Widgets Initializer.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Travel_Core_Elementor_Init
 */
class Travel_Core_Elementor_Init {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_Elementor_Init|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_Elementor_Init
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
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_widget_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
	}

	/**
	 * Register custom Elementor widget category: "Travel & Tour Addons".
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_widget_category( $elements_manager ) {
		$elements_manager->add_category(
			'travel-core-addons',
			array(
				'title' => __( 'Travel & Tour Addons', 'travel-core' ),
				'icon'  => 'eicon-global-settings',
			)
		);
	}

	/**
	 * Register the travel-specific Custom Elementor Free Widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		$widget_files = array(
			'class-travel-search-widget.php'       => 'Travel_Search_Filter_Widget',
			'class-packages-grid-widget.php'       => 'Packages_Grid_Widget',
			'class-transport-grid-widget.php'      => 'Transport_Grid_Widget',
			'class-tour-categories-widget.php'     => 'Tour_Categories_Grid_Widget',
			'class-fastboat-grid-widget.php'       => 'Fastboat_Grid_Widget',
			'class-fastboat-spotlight-widget.php'  => 'Fastboat_Spotlight_Widget',
			'class-fastboat-comparison-widget.php' => 'Fastboat_Comparison_Widget',
		);

		foreach ( $widget_files as $file => $class_name ) {
			$path = TRAVEL_CORE_PATH . 'elementor/widgets/' . $file;
			if ( file_exists( $path ) ) {
				require_once $path;
				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}
}
