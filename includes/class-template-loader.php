<?php
/**
 * Custom Template Loader for Astra Free & Standard WordPress Themes.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Travel_Core_Template_Loader
 */
class Travel_Core_Template_Loader {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_Template_Loader|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_Template_Loader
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
		add_filter( 'template_include', array( $this, 'load_templates' ), 99 );

		// Astra Theme native layout integration.
		add_filter( 'astra_page_layout', array( $this, 'astra_force_no_sidebar' ), 99 );
		add_filter( 'astra_get_content_layout', array( $this, 'astra_set_content_layout' ), 99 );
		add_filter( 'astra_is_content_layout_boxed', array( $this, 'astra_disable_outer_boxed_wrapper' ), 99 );
		add_filter( 'astra_the_title_enabled', array( $this, 'astra_disable_default_banner' ), 99 );
		add_filter( 'astra_single_layout_one_banner_visibility', array( $this, 'astra_disable_default_banner' ), 99 );
		add_filter( 'astra_remove_entry_header_content', array( $this, 'astra_remove_default_header_content' ), 99 );
		add_filter( 'body_class', array( $this, 'add_travel_core_body_classes' ), 99 );
	}

	/**
	 * Check if current request is a custom WordPress page designated as the default Transport archive.
	 * Pages edited with Elementor retain their own builder template.
	 *
	 * @return bool
	 */
	public static function is_selected_transport_archive_page() {
		$trn_page_id = absint( travel_core_get_setting( 'transport_archive_page_id', 0 ) );
		if ( $trn_page_id <= 0 || ! is_page( $trn_page_id ) ) {
			return false;
		}

		return 'builder' !== get_post_meta( $trn_page_id, '_elementor_edit_mode', true );
	}

	/**
	 * Check if current request is a Travel Core managed page.
	 *
	 * @return bool
	 */
	public static function is_travel_core_template() {
		return (
			is_singular( 'packages' ) ||
			is_singular( 'transport' ) ||
			is_singular( 'fastboat' ) ||
			is_post_type_archive( 'packages' ) ||
			is_post_type_archive( 'transport' ) ||
			is_post_type_archive( 'fastboat' ) ||
			is_tax( 'tour-categories' ) ||
			is_tax( 'fastboat-routes' ) ||
			self::is_selected_transport_archive_page()
		);
	}

	/**
	 * Load plugin templates for `packages`, `transport`, `fastboat`, and related taxonomies.
	 *
	 * @param string $template Default template path.
	 * @return string
	 */
	public function load_templates( $template ) {
		$file = '';

		if ( is_singular( 'packages' ) ) {
			$file = 'single-packages.php';
		} elseif ( is_singular( 'transport' ) ) {
			$file = 'single-transport.php';
		} elseif ( is_singular( 'fastboat' ) ) {
			$file = 'single-fastboat.php';
		} elseif ( is_post_type_archive( 'packages' ) || is_tax( 'tour-categories' ) ) {
			$file = 'archive-packages.php';
		} elseif ( is_post_type_archive( 'transport' ) || self::is_selected_transport_archive_page() ) {
			$file = 'archive-transport.php';
		} elseif ( is_post_type_archive( 'fastboat' ) || is_tax( 'fastboat-routes' ) ) {
			$file = 'archive-fastboat.php';
		}

		if ( ! empty( $file ) ) {
			// Allow theme override inside `your-theme/travel-core/{file}`.
			$theme_override = locate_template( array( 'travel-core/' . $file ) );
			if ( $theme_override ) {
				return $theme_override;
			}

			$plugin_template = TRAVEL_CORE_PATH . 'templates/' . $file;
			if ( file_exists( $plugin_template ) ) {
				return $plugin_template;
			}
		}

		return $template;
	}

	/**
	 * Force Astra to use `no-sidebar` on Travel Core single & archive templates
	 * (since single pages render our dedicated Sticky Booking Sidebar).
	 *
	 * @param string $layout Current Astra sidebar layout.
	 * @return string
	 */
	public function astra_force_no_sidebar( $layout ) {
		if ( self::is_travel_core_template() ) {
			return 'no-sidebar';
		}
		return $layout;
	}

	/**
	 * Use Astra's native `plain-container` (Normal Width Container) on Travel Core pages
	 * so `.site-content > .ast-container` aligns 100% with Astra's Header & Footer `.ast-container`.
	 *
	 * @param string $content_layout Current Astra content layout.
	 * @return string
	 */
	public function astra_set_content_layout( $content_layout ) {
		if ( self::is_travel_core_template() ) {
			return 'plain-container';
		}
		return $content_layout;
	}

	/**
	 * Disable single outer boxed wrapper on Travel Core templates so individual cards
	 * (Main Content Card, Itinerary Card, Sticky Booking Sidebar) sit cleanly on Astra's surface.
	 *
	 * @param bool $is_boxed Whether content layout is boxed.
	 * @return bool
	 */
	public function astra_disable_outer_boxed_wrapper( $is_boxed ) {
		if ( self::is_travel_core_template() ) {
			return false;
		}
		return $is_boxed;
	}

	/**
	 * Disable default Astra title banner on Travel Core archives/singles.
	 *
	 * @param bool $enabled Whether title is enabled.
	 * @return bool
	 */
	public function astra_disable_default_banner( $enabled ) {
		if ( self::is_travel_core_template() ) {
			return false;
		}
		return $enabled;
	}

	/**
	 * Remove duplicate Astra entry header content on Travel Core templates.
	 *
	 * @param bool $remove Whether to remove entry header content.
	 * @return bool
	 */
	public function astra_remove_default_header_content( $remove ) {
		if ( self::is_travel_core_template() ) {
			return true;
		}
		return $remove;
	}

	/**
	 * Ensure body classes reflect Astra's `ast-plain-container` and `ast-no-sidebar` cleanly.
	 *
	 * @param array $classes Body classes.
	 * @return array
	 */
	public function add_travel_core_body_classes( $classes ) {
		if ( self::is_travel_core_template() ) {
			$classes   = array_diff( $classes, array( 'ast-page-builder-template', 'ast-separate-container', 'ast-two-container', 'ast-left-sidebar', 'ast-right-sidebar' ) );
			$classes[] = 'ast-plain-container';
			$classes[] = 'ast-no-sidebar';
			$classes[] = 'tc-astra-compat';
		}
		return array_unique( $classes );
	}
}
