<?php
/**
 * Archive Template for `transport` Custom Post Type (or selected default Transport Page).
 * Synchronized with MW Engine Theme Blueprint (`.mw-main > .mw-container` & Sidebar Layout).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hero_title = travel_core_get_setting( 'transport_archive_title', __( 'Katalog Sewa Mobil & Transport', 'travel-core' ) );
$hero_desc  = travel_core_get_setting( 'transport_archive_desc', __( 'Pilihan armada terawat, bersih, dan nyaman dengan layanan sopir berpengalaman maupun lepas kunci.', 'travel-core' ) );
$hero_bg    = travel_core_get_setting( 'transport_hero_bg', '' );
$hero_style = ! empty( $hero_bg ) ? 'background-image: url(' . esc_url( $hero_bg ) . ');' : '';

// Active GET parameters.
// phpcs:disable WordPress.Security.NonceVerification.Recommended
$active_keyword = isset( $_GET['tc_keyword'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_keyword'] ) ) : '';
$active_seat    = isset( $_GET['tc_seat'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_seat'] ) ) : '';
$active_mtat    = isset( $_GET['tc_mtat'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_mtat'] ) ) : '';
$active_sort    = isset( $_GET['tc_sort'] ) ? sanitize_key( wp_unslash( $_GET['tc_sort'] ) ) : '';
// phpcs:enable WordPress.Security.NonceVerification.Recommended

$transport_archive_url = travel_core_get_transport_archive_url();
$has_filters           = ( '' !== $active_keyword || '' !== $active_seat || '' !== $active_mtat );

$sidebar_pos = class_exists( '\MWNiche\Features\LayoutManager' )
	? \MWNiche\Features\LayoutManager::get_sidebar_position()
	: 'no-sidebar';

$allowed_trn_styles = function_exists( 'travel_core_get_transport_card_styles' )
	? travel_core_get_transport_card_styles()
	: array( 'style-1', 'style-2', 'style-3', 'style-4', 'style-5', 'style-6', 'style-7' );

$trn_card_style = travel_core_get_setting( 'transport_archive_style', 'style-1' );
if ( ! in_array( $trn_card_style, $allowed_trn_styles, true ) ) {
	$trn_card_style = 'style-1';
}

$cols_setting = (string) travel_core_get_setting( 'transport_archive_columns', 'auto' );
if ( in_array( $cols_setting, array( '2', '3', '4' ), true ) ) {
	$grid_cols = (int) $cols_setting;
} else {
	$grid_cols = ( 'no-sidebar' === $sidebar_pos ) ? 3 : 2;
}

$open_first    = ! empty( travel_core_get_setting( 'transport_archive_open_first', 0 ) );
$show_search   = (bool) travel_core_get_setting( 'transport_archive_show_search', 1 );
$show_detail   = (bool) travel_core_get_setting( 'transport_archive_show_detail', 1 );
$detail_action = (string) travel_core_get_setting( 'transport_archive_detail_action', 'auto' );
$grid_class    = ( 'style-6' === $trn_card_style && 'auto' === $cols_setting ) ? 'tc-grid tc-archive-list' : 'tc-grid tc-grid-cols-' . $grid_cols;

$is_custom_page = is_page();
$trn_query      = null;

if ( $is_custom_page ) {
	$paged      = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
	$per_page   = max( 1, absint( travel_core_get_setting( 'archive_posts_per_page', 9 ) ) );
	$query_args = array(
		'post_type'      => 'transport',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
	);

	if ( '' !== $active_keyword ) {
		$query_args['s'] = $active_keyword;
	}

	$meta_query = array();
	if ( '' !== $active_seat ) {
		$meta_query[] = array(
			'key'     => 'seat',
			'value'   => $active_seat,
			'compare' => 'LIKE',
		);
	}
	if ( '' !== $active_mtat ) {
		$meta_query[] = array(
			'key'     => 'mtat',
			'value'   => $active_mtat,
			'compare' => 'LIKE',
		);
	}
	if ( ! empty( $meta_query ) ) {
		if ( count( $meta_query ) > 1 ) {
			$meta_query['relation'] = 'AND';
		}
		$query_args['meta_query'] = $meta_query;
	}

	$sort_key = '' !== $active_sort ? $active_sort : (string) travel_core_get_setting( 'transport_archive_orderby', 'menu_order' );
	switch ( $sort_key ) {
		case 'title_asc':
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'ASC';
			break;
		case 'title_desc':
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'DESC';
			break;
		case 'oldest':
			$query_args['orderby'] = 'date';
			$query_args['order']   = 'ASC';
			break;
		case 'newest':
		case 'date_desc':
			$query_args['orderby'] = 'date';
			$query_args['order']   = 'DESC';
			break;
		case 'menu_order':
		default:
			$query_args['orderby'] = array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			);
			break;
	}

	$trn_query   = new WP_Query( $query_args );
	$found_posts = absint( $trn_query->found_posts );
} else {
	global $wp_query;
	$found_posts = isset( $wp_query->found_posts ) ? absint( $wp_query->found_posts ) : 0;
}
?>

<main id="primary" class="mw-main tc-astra-primary site-main tc-archive-transport-page">
	<div class="mw-container tc-container">

		<!-- Hero Header -->
		<section class="tc-archive-hero <?php echo ! empty( $hero_bg ) ? 'has-bg-image' : ''; ?>" style="<?php echo esc_attr( $hero_style ); ?>">
			<div class="tc-archive-hero-overlay"></div>
			<div class="tc-archive-hero-inner">
				<nav class="tc-breadcrumbs tc-breadcrumbs-light" aria-label="<?php esc_attr_e( 'Breadcrumb', 'travel-core' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i> <?php esc_html_e( 'Beranda', 'travel-core' ); ?></a>
					<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
					<span class="tc-bc-current"><?php echo esc_html( $hero_title ); ?></span>
				</nav>

				<h1 class="tc-archive-hero-title"><?php echo esc_html( $hero_title ); ?></h1>
				<?php if ( ! empty( $hero_desc ) ) : ?>
					<p class="tc-archive-hero-desc"><?php echo esc_html( $hero_desc ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( $show_search ) : ?>
			<!-- Integrated Transport Search & Filter Bar -->
			<div class="tc-archive-filter-bar-wrap">
				<?php
				travel_core_render_search_box(
					array(
						'search_mode'      => 'transport',
						'layout_style'     => 'style-1',
						'show_trn_keyword' => true,
						'show_trn_seat'    => true,
						'show_trn_mtat'    => true,
						'show_sort'        => true,
						'show_reset'       => true,
						'reset_url'        => $transport_archive_url,
						'trn_btn_text'     => __( 'Cari Armada', 'travel-core' ),
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="mw-content-sidebar-wrap mw-pos-<?php echo esc_attr( $sidebar_pos ); ?>">

			<?php if ( 'left-sidebar' === $sidebar_pos ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>

			<div class="mw-primary-content">
				<!-- Results Summary & Active Filter Badges -->
				<div class="tc-archive-status-bar">
					<div class="tc-results-count">
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %d: number of transport units found */
								__( 'Menampilkan <strong>%d</strong> unit kendaraan tersedia', 'travel-core' ),
								$found_posts
							)
						);
						?>
					</div>

					<?php if ( $has_filters ) : ?>
						<div class="tc-active-filter-badges">
							<span class="tc-filter-badge-label"><?php esc_html_e( 'Filter Aktif:', 'travel-core' ); ?></span>

							<?php if ( '' !== $active_keyword ) : ?>
								<span class="tc-active-filter-pill">
									<i class="fa-solid fa-car"></i> "<?php echo esc_html( $active_keyword ); ?>"
								</span>
							<?php endif; ?>

							<?php if ( '' !== $active_seat ) : ?>
								<span class="tc-active-filter-pill">
									<i class="fa-solid fa-users"></i> <?php echo esc_html( $active_seat ); ?>
								</span>
							<?php endif; ?>

							<?php if ( '' !== $active_mtat ) : ?>
								<span class="tc-active-filter-pill">
									<i class="fa-solid fa-gears"></i> <?php echo esc_html( $active_mtat ); ?>
								</span>
							<?php endif; ?>

							<a href="<?php echo esc_url( $transport_archive_url ); ?>" class="tc-clear-all-link">
								<i class="fa-solid fa-xmark"></i> <?php esc_html_e( 'Reset Semua', 'travel-core' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>

				<!-- Transport Listing Grid -->
				<?php $has_items = $is_custom_page ? $trn_query->have_posts() : have_posts(); ?>
				<?php if ( $has_items ) : ?>
					<div class="<?php echo esc_attr( $grid_class ); ?>">
						<?php
						while ( $is_custom_page ? $trn_query->have_posts() : have_posts() ) :
							if ( $is_custom_page ) {
								$trn_query->the_post();
							} else {
								the_post();
							}
							travel_core_render_transport_card(
								get_the_ID(),
								array(
									'card_style'           => $trn_card_style,
									'open_first_accordion' => $open_first,
									'show_detail_btn'      => $show_detail,
									'detail_action'        => $detail_action,
								)
							);
						endwhile;
						if ( $is_custom_page ) {
							wp_reset_postdata();
						}
						?>
					</div>

					<!-- Pagination -->
					<div class="tc-pagination-wrap">
						<?php
						if ( $is_custom_page ) {
							if ( $trn_query->max_num_pages > 1 ) {
								$links = paginate_links(
									array(
										'total'     => $trn_query->max_num_pages,
										'current'   => max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) ),
										'mid_size'  => 2,
										'type'      => 'list',
										'prev_text' => '<i class="fa-solid fa-chevron-left"></i> ' . esc_html__( 'Sebelumnya', 'travel-core' ),
										'next_text' => esc_html__( 'Selanjutnya', 'travel-core' ) . ' <i class="fa-solid fa-chevron-right"></i>',
									)
								);
								if ( $links ) {
									echo '<nav class="navigation pagination"><div class="nav-links">' . wp_kses_post( $links ) . '</div></nav>';
								}
							}
						} else {
							the_posts_pagination(
								array(
									'mid_size'  => 2,
									'prev_text' => '<i class="fa-solid fa-chevron-left"></i> ' . esc_html__( 'Sebelumnya', 'travel-core' ),
									'next_text' => esc_html__( 'Selanjutnya', 'travel-core' ) . ' <i class="fa-solid fa-chevron-right"></i>',
								)
							);
						}
						?>
					</div>

				<?php else : ?>
					<div class="tc-empty-state">
						<div class="tc-empty-icon"><i class="fa-solid fa-car-side"></i></div>
						<h3><?php esc_html_e( 'Unit Kendaraan Tidak Ditemukan', 'travel-core' ); ?></h3>
						<p><?php esc_html_e( 'Maaf, belum ada unit kendaraan yang sesuai dengan filter Anda. Silakan reset filter atau hubungi WhatsApp kami untuk menanyakan ketersediaan unit.', 'travel-core' ); ?></p>
						<div class="tc-empty-actions">
							<a href="<?php echo esc_url( $transport_archive_url ); ?>" class="tc-btn tc-btn-primary">
								<i class="fa-solid fa-rotate-left"></i> <?php esc_html_e( 'Reset Filter Pencarian', 'travel-core' ); ?>
							</a>
							<a href="<?php echo esc_url( travel_core_get_whatsapp_url( __( 'Halo Admin, saya ingin menanyakan ketersediaan unit sewa mobil.', 'travel-core' ) ) ); ?>" class="tc-btn tc-btn-wa" target="_blank" rel="noopener noreferrer">
								<i class="fa-brands fa-whatsapp"></i> <?php esc_html_e( 'Hubungi Admin via WhatsApp', 'travel-core' ); ?>
							</a>
						</div>
					</div>
				<?php endif; ?>
			</div><!-- .mw-primary-content -->

			<?php if ( 'right-sidebar' === $sidebar_pos ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>

		</div><!-- .mw-content-sidebar-wrap -->

	</div><!-- .mw-container -->
</main><!-- #primary -->

<?php
get_footer();
