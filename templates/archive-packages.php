<?php
/**
 * Archive Template for `packages` CPT and `tour-categories` Taxonomy.
 * Synchronized with MW Engine Theme Blueprint (`.mw-main > .mw-container` & Sidebar Layout).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$is_tax_archive = is_tax( 'tour-categories' );
$queried_term   = $is_tax_archive ? get_queried_object() : null;

$hero_title = travel_core_get_setting( 'packages_archive_title', __( 'Katalog Paket Tour', 'travel-core' ) );
$hero_desc  = travel_core_get_setting( 'packages_archive_desc', __( 'Temukan pilihan paket wisata terbaik dengan layanan profesional, itinerary fleksibel, dan harga transparan.', 'travel-core' ) );
$hero_bg    = travel_core_get_setting( 'packages_hero_bg', '' );

if ( $is_tax_archive && $queried_term && ! is_wp_error( $queried_term ) ) {
	$hero_title = $queried_term->name;
	if ( ! empty( $queried_term->description ) ) {
		$hero_desc = $queried_term->description;
	}
	$term_foto = travel_core_get_term_image_url( $queried_term->term_id, 'foto', 'full' );
	if ( ! empty( $term_foto ) ) {
		$hero_bg = $term_foto;
	}
}

$hero_style = ! empty( $hero_bg ) ? 'background-image: url(' . esc_url( $hero_bg ) . ');' : '';

// Active GET parameters for filter badges.
// phpcs:disable WordPress.Security.NonceVerification.Recommended
$active_keyword = isset( $_GET['tc_keyword'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_keyword'] ) ) : '';
$active_cat     = isset( $_GET['tc_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_cat'] ) ) : '';
$active_lokasi  = isset( $_GET['tc_lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_lokasi'] ) ) : '';
$active_durasi  = isset( $_GET['tc_durasi'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_durasi'] ) ) : '';
// phpcs:enable WordPress.Security.NonceVerification.Recommended

$packages_archive_url = get_post_type_archive_link( 'packages' );
$has_filters          = ( '' !== $active_keyword || '' !== $active_cat || '' !== $active_lokasi || '' !== $active_durasi );

global $wp_query;
$found_posts = isset( $wp_query->found_posts ) ? absint( $wp_query->found_posts ) : 0;

$sidebar_pos = class_exists( '\MWNiche\Features\LayoutManager' )
	? \MWNiche\Features\LayoutManager::get_sidebar_position()
	: 'no-sidebar';
$grid_cols   = ( 'no-sidebar' === $sidebar_pos ) ? 3 : 2;

$pkg_card_style = travel_core_get_setting( 'packages_archive_style', 'style-2' );
if ( ! in_array( $pkg_card_style, array( 'style-1', 'style-2', 'style-3' ), true ) ) {
	$pkg_card_style = 'style-2';
}
$grid_class = ( 'style-3' === $pkg_card_style ) ? 'tc-grid tc-archive-list' : 'tc-grid tc-grid-cols-' . $grid_cols;
?>

<main id="primary" class="mw-main tc-astra-primary site-main tc-archive-packages-page">
	<div class="mw-container tc-container">

		<!-- Dynamic Hero Banner -->
		<section class="tc-archive-hero <?php echo ! empty( $hero_bg ) ? 'has-bg-image' : ''; ?>" style="<?php echo esc_attr( $hero_style ); ?>">
			<div class="tc-archive-hero-overlay"></div>
			<div class="tc-archive-hero-inner">
				<nav class="tc-breadcrumbs tc-breadcrumbs-light" aria-label="<?php esc_attr_e( 'Breadcrumb', 'travel-core' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i> <?php esc_html_e( 'Beranda', 'travel-core' ); ?></a>
					<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
					<?php if ( $is_tax_archive ) : ?>
						<a href="<?php echo esc_url( $packages_archive_url ); ?>"><?php esc_html_e( 'Katalog Paket Tour', 'travel-core' ); ?></a>
						<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
						<span class="tc-bc-current"><?php echo esc_html( $hero_title ); ?></span>
					<?php else : ?>
						<span class="tc-bc-current"><?php echo esc_html( $hero_title ); ?></span>
					<?php endif; ?>
				</nav>

				<h1 class="tc-archive-hero-title"><?php echo esc_html( $hero_title ); ?></h1>
				<?php if ( ! empty( $hero_desc ) ) : ?>
					<p class="tc-archive-hero-desc"><?php echo esc_html( $hero_desc ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<!-- Integrated Tour Search & Filter Bar -->
		<div class="tc-archive-filter-bar-wrap">
			<?php
			travel_core_render_search_box(
				array(
					'search_mode'        => 'packages',
					'layout_style'       => 'style-1',
					'show_tour_keyword'  => true,
					'show_tour_category' => true,
					'show_tour_lokasi'   => true,
					'show_tour_durasi'   => true,
					'show_sort'          => true,
					'show_reset'         => true,
					'reset_url'          => $packages_archive_url,
					'tour_btn_text'      => __( 'Terapkan Filter', 'travel-core' ),
				)
			);
			?>
		</div>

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
								/* translators: %d: number of tour packages found */
								__( 'Menampilkan <strong>%d</strong> paket wisata pilihan', 'travel-core' ),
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
									<i class="fa-solid fa-magnifying-glass"></i> "<?php echo esc_html( $active_keyword ); ?>"
								</span>
							<?php endif; ?>

							<?php if ( '' !== $active_cat ) : ?>
								<span class="tc-active-filter-pill">
									<i class="fa-solid fa-compass"></i> <?php echo esc_html( $active_cat ); ?>
								</span>
							<?php endif; ?>

							<?php if ( '' !== $active_lokasi ) : ?>
								<span class="tc-active-filter-pill">
									<i class="fa-solid fa-location-dot"></i> <?php echo esc_html( $active_lokasi ); ?>
								</span>
							<?php endif; ?>

							<?php if ( '' !== $active_durasi ) : ?>
								<span class="tc-active-filter-pill">
									<i class="fa-regular fa-clock"></i> <?php echo esc_html( $active_durasi ); ?>
								</span>
							<?php endif; ?>

							<a href="<?php echo esc_url( $packages_archive_url ); ?>" class="tc-clear-all-link">
								<i class="fa-solid fa-xmark"></i> <?php esc_html_e( 'Reset Semua', 'travel-core' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>

				<!-- Packages Listing Grid -->
				<?php if ( have_posts() ) : ?>
					<div class="<?php echo esc_attr( $grid_class ); ?>">
						<?php
						while ( have_posts() ) :
							the_post();
							travel_core_render_package_card(
								get_the_ID(),
								array(
									'card_style'    => $pkg_card_style,
									'button_action' => 'both',
								)
							);
						endwhile;
						?>
					</div>

					<!-- Pagination -->
					<div class="tc-pagination-wrap">
						<?php
						the_posts_pagination(
							array(
								'mid_size'  => 2,
								'prev_text' => '<i class="fa-solid fa-chevron-left"></i> ' . esc_html__( 'Sebelumnya', 'travel-core' ),
								'next_text' => esc_html__( 'Selanjutnya', 'travel-core' ) . ' <i class="fa-solid fa-chevron-right"></i>',
							)
						);
						?>
					</div>

				<?php else : ?>
					<div class="tc-empty-state">
						<div class="tc-empty-icon"><i class="fa-solid fa-map-location-dot"></i></div>
						<h3><?php esc_html_e( 'Paket Tour Tidak Ditemukan', 'travel-core' ); ?></h3>
						<p><?php esc_html_e( 'Maaf, belum ada paket wisata yang sesuai dengan kriteria pencarian Anda. Silakan reset filter atau hubungi tim kami untuk request Custom Tour.', 'travel-core' ); ?></p>
						<div class="tc-empty-actions">
							<a href="<?php echo esc_url( $packages_archive_url ); ?>" class="tc-btn tc-btn-primary">
								<i class="fa-solid fa-rotate-left"></i> <?php esc_html_e( 'Reset Filter Pencarian', 'travel-core' ); ?>
							</a>
							<a href="<?php echo esc_url( travel_core_get_whatsapp_url( __( 'Halo Admin, saya ingin konsultasi paket tour custom.', 'travel-core' ) ) ); ?>" class="tc-btn tc-btn-wa" target="_blank" rel="noopener noreferrer">
								<i class="fa-brands fa-whatsapp"></i> <?php esc_html_e( 'Konsultasi Custom Tour', 'travel-core' ); ?>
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
