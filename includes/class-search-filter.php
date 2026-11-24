<?php
/**
 * Dynamic Search & Filter Engine for Packages and Transport.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Travel_Core_Search_Filter
 */
class Travel_Core_Search_Filter {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_Search_Filter|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_Search_Filter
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
		add_action( 'pre_get_posts', array( $this, 'filter_archive_queries' ) );
		add_action( 'save_post', array( $this, 'flush_meta_transients_on_save' ), 20, 2 );
		add_action( 'deleted_post', array( $this, 'flush_all_transients' ) );
		add_action( 'trashed_post', array( $this, 'flush_all_transients' ) );
	}

	/**
	 * Clear unique meta transients when a `packages` or `transport` post is saved.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public function flush_meta_transients_on_save( $post_id, $post ) {
		if ( ! $post || ! in_array( $post->post_type, array( 'packages', 'transport' ), true ) ) {
			return;
		}
		self::clear_all_transients();
	}

	/**
	 * Flush all transients wrapper.
	 */
	public function flush_all_transients() {
		self::clear_all_transients();
	}

	/**
	 * Delete all cached unique meta value transients.
	 */
	public static function clear_all_transients() {
		$keys = array(
			'tc_unique_meta_packages_lokasi',
			'tc_unique_meta_packages_durasi',
			'tc_unique_meta_transport_seat',
			'tc_unique_meta_transport_mtat',
		);
		foreach ( $keys as $transient_key ) {
			delete_transient( $transient_key );
		}
	}

	/**
	 * Query unique non-empty meta values for a post type and meta key with transient caching.
	 *
	 * @param string $post_type Post type slug (`packages` or `transport`).
	 * @param string $meta_key  Meta key (`lokasi`, `durasi`, `seat`, `mtat`).
	 * @return string[] Sorted list of unique meta values.
	 */
	public static function get_unique_meta_values( $post_type, $meta_key ) {
		global $wpdb;

		$post_type     = sanitize_key( $post_type );
		$meta_key      = sanitize_key( $meta_key );
		$transient_key = 'tc_unique_meta_' . $post_type . '_' . $meta_key;

		$cached = get_transient( $transient_key );
		if ( false !== $cached && is_array( $cached ) ) {
			return $cached;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$results = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT DISTINCT TRIM(pm.meta_value)
				FROM {$wpdb->postmeta} pm
				INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
				WHERE p.post_type = %s
				  AND p.post_status = 'publish'
				  AND pm.meta_key = %s
				  AND pm.meta_value != ''
				ORDER BY pm.meta_value ASC",
				$post_type,
				$meta_key
			)
		);

		$values = array();
		if ( ! empty( $results ) ) {
			foreach ( $results as $val ) {
				$clean = trim( wp_strip_all_tags( (string) $val ) );
				if ( '' !== $clean && ! in_array( $clean, $values, true ) ) {
					$values[] = $clean;
				}
			}
		}

		set_transient( $transient_key, $values, 12 * HOUR_IN_SECONDS );

		return $values;
	}

	/**
	 * Hook into `pre_get_posts` to handle dynamic search, taxonomy, meta, and sort filtering
	 * on `/packages/`, `/tour-categories/*`, and `/transport/` archives.
	 *
	 * @param WP_Query $query Current WP_Query instance.
	 */
	public function filter_archive_queries( $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		$is_packages_archive  = $query->is_post_type_archive( 'packages' ) || $query->is_tax( 'tour-categories' );
		$is_transport_archive = $query->is_post_type_archive( 'transport' );

		if ( ! $is_packages_archive && ! $is_transport_archive ) {
			return;
		}

		// Posts per page setting.
		$per_page = absint( travel_core_get_setting( 'archive_posts_per_page', 9 ) );
		if ( $per_page > 0 ) {
			$query->set( 'posts_per_page', $per_page );
		}

		// 1. Keyword Search (`tc_keyword`).
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! empty( $_GET['tc_keyword'] ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$keyword = sanitize_text_field( wp_unslash( $_GET['tc_keyword'] ) );
			$query->set( 's', $keyword );
		}

		$meta_query = $query->get( 'meta_query' );
		if ( ! is_array( $meta_query ) ) {
			$meta_query = array();
		}

		// 2. Packages Archive / Tour Categories Taxonomy Filters.
		if ( $is_packages_archive ) {
			// Ensure post_type is `packages` when on `tour-categories` taxonomy archive.
			if ( $query->is_tax( 'tour-categories' ) ) {
				$query->set( 'post_type', 'packages' );
			}

			// Category filter (`tc_cat`).
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( ! empty( $_GET['tc_cat'] ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$cat_val   = sanitize_text_field( wp_unslash( $_GET['tc_cat'] ) );
				$tax_query = $query->get( 'tax_query' );
				if ( ! is_array( $tax_query ) ) {
					$tax_query = array();
				}
				$tax_query[] = array(
					'taxonomy' => 'tour-categories',
					'field'    => is_numeric( $cat_val ) ? 'term_id' : 'slug',
					'terms'    => is_numeric( $cat_val ) ? absint( $cat_val ) : $cat_val,
				);
				$query->set( 'tax_query', $tax_query );
			}

			// Location meta filter (`tc_lokasi` -> `lokasi` LIKE).
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( ! empty( $_GET['tc_lokasi'] ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$lokasi       = sanitize_text_field( wp_unslash( $_GET['tc_lokasi'] ) );
				$meta_query[] = array(
					'key'     => 'lokasi',
					'value'   => $lokasi,
					'compare' => 'LIKE',
				);
			}

			// Duration meta filter (`tc_durasi` -> `durasi` LIKE).
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( ! empty( $_GET['tc_durasi'] ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$durasi       = sanitize_text_field( wp_unslash( $_GET['tc_durasi'] ) );
				$meta_query[] = array(
					'key'     => 'durasi',
					'value'   => $durasi,
					'compare' => 'LIKE',
				);
			}
		}

		// 3. Transport Archive Filters.
		if ( $is_transport_archive ) {
			// Seat capacity filter (`tc_seat` -> `seat` LIKE).
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( ! empty( $_GET['tc_seat'] ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$seat         = sanitize_text_field( wp_unslash( $_GET['tc_seat'] ) );
				$meta_query[] = array(
					'key'     => 'seat',
					'value'   => $seat,
					'compare' => 'LIKE',
				);
			}

			// Transmission filter (`tc_mtat` -> `mtat` LIKE).
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( ! empty( $_GET['tc_mtat'] ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$mtat         = sanitize_text_field( wp_unslash( $_GET['tc_mtat'] ) );
				$meta_query[] = array(
					'key'     => 'mtat',
					'value'   => $mtat,
					'compare' => 'LIKE',
				);
			}
		}

		if ( ! empty( $meta_query ) ) {
			if ( count( $meta_query ) > 1 && ! isset( $meta_query['relation'] ) ) {
				$meta_query['relation'] = 'AND';
			}
			$query->set( 'meta_query', $meta_query );
		}

		// 4. Sorting (`tc_sort`: newest, oldest, title_asc, title_desc, menu_order).
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! empty( $_GET['tc_sort'] ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$sort = sanitize_key( wp_unslash( $_GET['tc_sort'] ) );
			switch ( $sort ) {
				case 'title_asc':
					$query->set( 'orderby', 'title' );
					$query->set( 'order', 'ASC' );
					break;
				case 'title_desc':
					$query->set( 'orderby', 'title' );
					$query->set( 'order', 'DESC' );
					break;
				case 'oldest':
					$query->set( 'orderby', 'date' );
					$query->set( 'order', 'ASC' );
					break;
				case 'menu_order':
					$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
					break;
				case 'newest':
				default:
					$query->set( 'orderby', 'date' );
					$query->set( 'order', 'DESC' );
					break;
			}
		} elseif ( $is_transport_archive ) {
			$default_orderby = travel_core_get_setting( 'transport_archive_orderby', 'menu_order' );
			switch ( $default_orderby ) {
				case 'title_asc':
					$query->set( 'orderby', 'title' );
					$query->set( 'order', 'ASC' );
					break;
				case 'title_desc':
					$query->set( 'orderby', 'title' );
					$query->set( 'order', 'DESC' );
					break;
				case 'date_desc':
					$query->set( 'orderby', 'date' );
					$query->set( 'order', 'DESC' );
					break;
				case 'menu_order':
				default:
					$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
					break;
			}
		}
	}
}

/**
 * Global helper function: Get unique meta values for a post type and meta key.
 *
 * @param string $post_type Post type (`packages` or `transport`).
 * @param string $meta_key  Meta key (`lokasi`, `durasi`, `seat`, `mtat`).
 * @return string[]
 */
function travel_core_get_unique_meta_values( $post_type, $meta_key ) {
	return Travel_Core_Search_Filter::get_unique_meta_values( $post_type, $meta_key );
}

/**
 * Reusable Search Bar Renderer (`travel_core_render_search_box($args)`).
 * Powers both `Travel_Search_Filter_Widget` and the Archive filter bars.
 *
 * @param array $args Configuration options.
 * @return void
 */
function travel_core_render_search_box( $args = array() ) {
	$defaults = array(
		'search_mode'             => 'dual', // 'dual' | 'packages' | 'transport'.
		'layout_style'            => 'style-1', // 'style-1' (Horizontal) | 'style-2' (Glassmorphism) | 'style-3' (Vertical Sidebar).
		'active_tab'              => 'packages', // 'packages' | 'transport'.
		'tab_tour_label'          => __( '🏝️ Cari Paket Tour', 'travel-core' ),
		'tab_transport_label'     => __( '🚗 Cari Sewa Mobil', 'travel-core' ),
		// Tour field toggles & placeholders.
		'show_tour_keyword'       => true,
		'tour_keyword_label'      => __( 'Kata Kunci', 'travel-core' ),
		'tour_keyword_placeholder'=> __( 'Mau liburan ke mana?', 'travel-core' ),
		'show_tour_category'      => true,
		'tour_category_label'     => __( 'Kategori Tour', 'travel-core' ),
		'show_tour_lokasi'        => true,
		'tour_lokasi_label'       => __( 'Destinasi / Lokasi', 'travel-core' ),
		'show_tour_durasi'        => true,
		'tour_durasi_label'       => __( 'Durasi Tour', 'travel-core' ),
		'tour_btn_text'           => __( 'Cari Paket', 'travel-core' ),
		// Transport field toggles & placeholders.
		'show_trn_keyword'        => true,
		'trn_keyword_label'       => __( 'Nama Kendaraan', 'travel-core' ),
		'trn_keyword_placeholder' => __( 'Cari nama mobil, misal: Avanza, Hiace...', 'travel-core' ),
		'show_trn_seat'           => true,
		'trn_seat_label'          => __( 'Kapasitas Seat', 'travel-core' ),
		'show_trn_mtat'           => true,
		'trn_mtat_label'          => __( 'Transmisi', 'travel-core' ),
		'trn_btn_text'            => __( 'Cari Mobil', 'travel-core' ),
		// Archive extras (Sort & Reset).
		'show_sort'               => false,
		'show_reset'              => false,
		'reset_url'               => '',
	);

	$settings = wp_parse_args( $args, $defaults );

	// Current GET values for pre-filling on archive pages.
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$cur_keyword = isset( $_GET['tc_keyword'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_keyword'] ) ) : '';
	$cur_cat     = isset( $_GET['tc_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_cat'] ) ) : '';
	$cur_lokasi  = isset( $_GET['tc_lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_lokasi'] ) ) : '';
	$cur_durasi  = isset( $_GET['tc_durasi'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_durasi'] ) ) : '';
	$cur_seat    = isset( $_GET['tc_seat'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_seat'] ) ) : '';
	$cur_mtat    = isset( $_GET['tc_mtat'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_mtat'] ) ) : '';
	$cur_sort    = isset( $_GET['tc_sort'] ) ? sanitize_key( wp_unslash( $_GET['tc_sort'] ) ) : 'newest';
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	// If currently viewing a `tour-categories` taxonomy archive and `tc_cat` is not set in GET, preselect the current term.
	if ( empty( $cur_cat ) && is_tax( 'tour-categories' ) ) {
		$queried_term = get_queried_object();
		if ( $queried_term && ! is_wp_error( $queried_term ) && ! empty( $queried_term->slug ) ) {
			$cur_cat = $queried_term->slug;
		}
	}

	$packages_archive_url  = get_post_type_archive_link( 'packages' );
	$transport_archive_url = travel_core_get_transport_archive_url();

	if ( ! $packages_archive_url ) {
		$packages_archive_url = home_url( '/packages/' );
	}
	$cur_trn_sort = isset( $_GET['tc_sort'] ) ? sanitize_key( wp_unslash( $_GET['tc_sort'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	// Dynamic dropdown data.
	$tour_categories = get_terms(
		array(
			'taxonomy'   => 'tour-categories',
			'hide_empty' => false,
		)
	);
	$unique_lokasi = travel_core_get_unique_meta_values( 'packages', 'lokasi' );
	$unique_durasi = travel_core_get_unique_meta_values( 'packages', 'durasi' );
	$unique_seat   = travel_core_get_unique_meta_values( 'transport', 'seat' );
	$unique_mtat   = travel_core_get_unique_meta_values( 'transport', 'mtat' );

	$mode         = $settings['search_mode'];
	$layout_class = 'tc-search-layout-' . sanitize_html_class( $settings['layout_style'] );
	$mode_class   = 'tc-search-mode-' . sanitize_html_class( $mode );
	$uid          = wp_unique_id( 'tc-search-' );

	$has_active_filters = ( '' !== $cur_keyword || '' !== $cur_cat || '' !== $cur_lokasi || '' !== $cur_durasi || '' !== $cur_seat || '' !== $cur_mtat || ( 'newest' !== $cur_sort && '' !== $cur_sort ) );
	?>
	<div id="<?php echo esc_attr( $uid ); ?>" class="tc-search-widget-wrapper <?php echo esc_attr( $layout_class . ' ' . $mode_class ); ?>" data-tc-search-box>
		<?php if ( 'dual' === $mode ) : ?>
			<div class="tc-search-tabs" role="tablist">
				<button
					type="button"
					class="tc-search-tab-btn <?php echo 'packages' === $settings['active_tab'] ? 'is-active' : ''; ?>"
					data-tc-search-tab="packages"
					role="tab"
					aria-selected="<?php echo 'packages' === $settings['active_tab'] ? 'true' : 'false'; ?>"
				>
					<span><?php echo esc_html( $settings['tab_tour_label'] ); ?></span>
				</button>
				<button
					type="button"
					class="tc-search-tab-btn <?php echo 'transport' === $settings['active_tab'] ? 'is-active' : ''; ?>"
					data-tc-search-tab="transport"
					role="tab"
					aria-selected="<?php echo 'transport' === $settings['active_tab'] ? 'true' : 'false'; ?>"
				>
					<span><?php echo esc_html( $settings['tab_transport_label'] ); ?></span>
				</button>
			</div>
		<?php endif; ?>

		<div class="tc-search-box-surface">
			<?php if ( 'dual' === $mode || 'packages' === $mode ) : ?>
				<?php
				$is_pkg_visible = ( 'packages' === $mode || ( 'dual' === $mode && 'packages' === $settings['active_tab'] ) );
				$pkg_reset_url  = ! empty( $settings['reset_url'] ) ? $settings['reset_url'] : $packages_archive_url;
				?>
				<div class="tc-search-panel <?php echo $is_pkg_visible ? 'is-active' : ''; ?>" data-tc-search-panel="packages">
					<form action="<?php echo esc_url( $packages_archive_url ); ?>" method="get" class="tc-search-form">
						<div class="tc-search-fields-grid">

							<?php if ( ! empty( $settings['show_tour_keyword'] ) ) : ?>
								<div class="tc-search-field-item tc-field-keyword">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-pkg-kw' ); ?>">
										<i class="fa-solid fa-magnifying-glass"></i>
										<span><?php echo esc_html( $settings['tour_keyword_label'] ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<input
											type="text"
											id="<?php echo esc_attr( $uid . '-pkg-kw' ); ?>"
											name="tc_keyword"
											class="tc-search-control"
											value="<?php echo esc_attr( $cur_keyword ); ?>"
											placeholder="<?php echo esc_attr( $settings['tour_keyword_placeholder'] ); ?>"
										/>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $settings['show_tour_category'] ) ) : ?>
								<div class="tc-search-field-item">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-pkg-cat' ); ?>">
										<i class="fa-solid fa-compass"></i>
										<span><?php echo esc_html( $settings['tour_category_label'] ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<select id="<?php echo esc_attr( $uid . '-pkg-cat' ); ?>" name="tc_cat" class="tc-search-control">
											<option value=""><?php esc_html_e( 'Semua Kategori', 'travel-core' ); ?></option>
											<?php
											if ( ! empty( $tour_categories ) && ! is_wp_error( $tour_categories ) ) :
												foreach ( $tour_categories as $term ) :
													?>
													<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $cur_cat, $term->slug ); ?>>
														<?php echo esc_html( $term->name ); ?>
													</option>
													<?php
												endforeach;
											endif;
											?>
										</select>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $settings['show_tour_lokasi'] ) ) : ?>
								<div class="tc-search-field-item">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-pkg-lok' ); ?>">
										<i class="fa-solid fa-location-dot"></i>
										<span><?php echo esc_html( $settings['tour_lokasi_label'] ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<select id="<?php echo esc_attr( $uid . '-pkg-lok' ); ?>" name="tc_lokasi" class="tc-search-control">
											<option value=""><?php esc_html_e( 'Semua Lokasi', 'travel-core' ); ?></option>
											<?php foreach ( $unique_lokasi as $lok ) : ?>
												<option value="<?php echo esc_attr( $lok ); ?>" <?php selected( $cur_lokasi, $lok ); ?>>
													<?php echo esc_html( $lok ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $settings['show_tour_durasi'] ) ) : ?>
								<div class="tc-search-field-item">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-pkg-dur' ); ?>">
										<i class="fa-solid fa-clock"></i>
										<span><?php echo esc_html( $settings['tour_durasi_label'] ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<select id="<?php echo esc_attr( $uid . '-pkg-dur' ); ?>" name="tc_durasi" class="tc-search-control">
											<option value=""><?php esc_html_e( 'Semua Durasi', 'travel-core' ); ?></option>
											<?php foreach ( $unique_durasi as $dur ) : ?>
												<option value="<?php echo esc_attr( $dur ); ?>" <?php selected( $cur_durasi, $dur ); ?>>
													<?php echo esc_html( $dur ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $settings['show_sort'] ) ) : ?>
								<div class="tc-search-field-item">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-pkg-sort' ); ?>">
										<i class="fa-solid fa-arrow-up-wide-short"></i>
										<span><?php esc_html_e( 'Urutkan', 'travel-core' ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<select id="<?php echo esc_attr( $uid . '-pkg-sort' ); ?>" name="tc_sort" class="tc-search-control">
											<option value="newest" <?php selected( $cur_sort, 'newest' ); ?>><?php esc_html_e( 'Terbaru', 'travel-core' ); ?></option>
											<option value="title_asc" <?php selected( $cur_sort, 'title_asc' ); ?>><?php esc_html_e( 'Nama (A - Z)', 'travel-core' ); ?></option>
											<option value="title_desc" <?php selected( $cur_sort, 'title_desc' ); ?>><?php esc_html_e( 'Nama (Z - A)', 'travel-core' ); ?></option>
										</select>
									</div>
								</div>
							<?php endif; ?>

							<div class="tc-search-submit-wrap">
								<button type="submit" class="tc-search-submit-btn">
									<i class="fa-solid fa-magnifying-glass"></i>
									<span><?php echo esc_html( $settings['tour_btn_text'] ); ?></span>
								</button>

								<?php if ( ! empty( $settings['show_reset'] ) && $has_active_filters ) : ?>
									<a href="<?php echo esc_url( $pkg_reset_url ); ?>" class="tc-search-reset-btn" title="<?php esc_attr_e( 'Reset Filter', 'travel-core' ); ?>">
										<i class="fa-solid fa-rotate-left"></i>
										<span><?php esc_html_e( 'Reset', 'travel-core' ); ?></span>
									</a>
								<?php endif; ?>
							</div>

						</div>
					</form>
				</div>
			<?php endif; ?>

			<?php if ( 'dual' === $mode || 'transport' === $mode ) : ?>
				<?php
				$is_trn_visible = ( 'transport' === $mode || ( 'dual' === $mode && 'transport' === $settings['active_tab'] ) );
				$trn_reset_url  = ! empty( $settings['reset_url'] ) ? $settings['reset_url'] : $transport_archive_url;
				?>
				<div class="tc-search-panel <?php echo $is_trn_visible ? 'is-active' : ''; ?>" data-tc-search-panel="transport">
					<form action="<?php echo esc_url( $transport_archive_url ); ?>" method="get" class="tc-search-form">
						<?php
						$trn_query_str = wp_parse_url( $transport_archive_url, PHP_URL_QUERY );
						if ( is_string( $trn_query_str ) && '' !== $trn_query_str ) {
							parse_str( $trn_query_str, $trn_query_params );
							foreach ( $trn_query_params as $q_key => $q_val ) {
								if ( is_scalar( $q_val ) ) {
									echo '<input type="hidden" name="' . esc_attr( $q_key ) . '" value="' . esc_attr( (string) $q_val ) . '" />';
								}
							}
						}
						?>
						<div class="tc-search-fields-grid">

							<?php if ( ! empty( $settings['show_trn_keyword'] ) ) : ?>
								<div class="tc-search-field-item tc-field-keyword">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-trn-kw' ); ?>">
										<i class="fa-solid fa-car"></i>
										<span><?php echo esc_html( $settings['trn_keyword_label'] ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<input
											type="text"
											id="<?php echo esc_attr( $uid . '-trn-kw' ); ?>"
											name="tc_keyword"
											class="tc-search-control"
											value="<?php echo esc_attr( $cur_keyword ); ?>"
											placeholder="<?php echo esc_attr( $settings['trn_keyword_placeholder'] ); ?>"
										/>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $settings['show_trn_seat'] ) ) : ?>
								<div class="tc-search-field-item">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-trn-seat' ); ?>">
										<i class="fa-solid fa-users"></i>
										<span><?php echo esc_html( $settings['trn_seat_label'] ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<select id="<?php echo esc_attr( $uid . '-trn-seat' ); ?>" name="tc_seat" class="tc-search-control">
											<option value=""><?php esc_html_e( 'Semua Kapasitas', 'travel-core' ); ?></option>
											<?php foreach ( $unique_seat as $seat_val ) : ?>
												<option value="<?php echo esc_attr( $seat_val ); ?>" <?php selected( $cur_seat, $seat_val ); ?>>
													<?php echo esc_html( $seat_val ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $settings['show_trn_mtat'] ) ) : ?>
								<div class="tc-search-field-item">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-trn-mtat' ); ?>">
										<i class="fa-solid fa-gears"></i>
										<span><?php echo esc_html( $settings['trn_mtat_label'] ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<select id="<?php echo esc_attr( $uid . '-trn-mtat' ); ?>" name="tc_mtat" class="tc-search-control">
											<option value=""><?php esc_html_e( 'Semua Transmisi', 'travel-core' ); ?></option>
											<?php foreach ( $unique_mtat as $mtat_val ) : ?>
												<option value="<?php echo esc_attr( $mtat_val ); ?>" <?php selected( $cur_mtat, $mtat_val ); ?>>
													<?php echo esc_html( $mtat_val ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $settings['show_sort'] ) ) : ?>
								<div class="tc-search-field-item">
									<label class="tc-search-field-label" for="<?php echo esc_attr( $uid . '-trn-sort' ); ?>">
										<i class="fa-solid fa-arrow-up-wide-short"></i>
										<span><?php esc_html_e( 'Urutkan', 'travel-core' ); ?></span>
									</label>
									<div class="tc-search-input-wrap">
										<select id="<?php echo esc_attr( $uid . '-trn-sort' ); ?>" name="tc_sort" class="tc-search-control">
											<option value="" <?php selected( $cur_trn_sort, '' ); ?>><?php esc_html_e( 'Urutan Default', 'travel-core' ); ?></option>
											<option value="newest" <?php selected( $cur_trn_sort, 'newest' ); ?>><?php esc_html_e( 'Terbaru', 'travel-core' ); ?></option>
											<option value="title_asc" <?php selected( $cur_trn_sort, 'title_asc' ); ?>><?php esc_html_e( 'Nama Unit (A - Z)', 'travel-core' ); ?></option>
											<option value="title_desc" <?php selected( $cur_trn_sort, 'title_desc' ); ?>><?php esc_html_e( 'Nama Unit (Z - A)', 'travel-core' ); ?></option>
										</select>
									</div>
								</div>
							<?php endif; ?>

							<div class="tc-search-submit-wrap">
								<button type="submit" class="tc-search-submit-btn">
									<i class="fa-solid fa-magnifying-glass"></i>
									<span><?php echo esc_html( $settings['trn_btn_text'] ); ?></span>
								</button>

								<?php if ( ! empty( $settings['show_reset'] ) && $has_active_filters ) : ?>
									<a href="<?php echo esc_url( $trn_reset_url ); ?>" class="tc-search-reset-btn" title="<?php esc_attr_e( 'Reset Filter', 'travel-core' ); ?>">
										<i class="fa-solid fa-rotate-left"></i>
										<span><?php esc_html_e( 'Reset', 'travel-core' ); ?></span>
									</a>
								<?php endif; ?>
							</div>

						</div>
					</form>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
