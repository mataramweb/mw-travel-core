<?php
/**
 * Archive Template for `fastboat` Custom Post Type & `fastboat-routes` Taxonomy.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$is_route_tax = is_tax( 'fastboat-routes' );
$current_term = $is_route_tax ? get_queried_object() : null;

$hero_title = $is_route_tax && $current_term
	? $current_term->name
	: travel_core_get_setting( 'fastboat_archive_title', __( 'Armada & Tiket Fastboat', 'travel-core' ) );

$hero_desc = $is_route_tax && $current_term && ! empty( $current_term->description )
	? $current_term->description
	: travel_core_get_setting( 'fastboat_archive_desc', __( 'Pilihan armada fastboat berstandar keselamatan tinggi dengan spesifikasi lengkap, jadwal pasti, dan pemesanan cepat.', 'travel-core' ) );

$hero_bg    = travel_core_get_setting( 'fastboat_hero_bg', '' );
$hero_style = ! empty( $hero_bg ) ? 'background-image: url(' . esc_url( $hero_bg ) . ');' : '';
$card_style = travel_core_get_setting( 'fastboat_archive_style', 'style-1' );
$routes     = get_terms(
	array(
		'taxonomy'   => 'fastboat-routes',
		'hide_empty' => true,
	)
);
?>

<main id="primary" class="mw-main tc-astra-primary site-main">
	<section class="tc-archive-hero" style="<?php echo esc_attr( $hero_style ); ?>">
		<div class="mw-container tc-container">
			<span class="tc-hero-pill"><i class="fa-solid fa-ship"></i> <?php esc_html_e( 'Fastboat Fleet', 'travel-core' ); ?></span>
			<h1 class="tc-archive-title"><?php echo esc_html( $hero_title ); ?></h1>
			<p class="tc-archive-desc"><?php echo esc_html( $hero_desc ); ?></p>
		</div>
	</section>

	<div class="mw-container tc-container tc-archive-body">
		<?php if ( ! empty( $routes ) && ! is_wp_error( $routes ) ) : ?>
			<div class="tc-filter-tabs tc-fb-route-tabs">
				<a href="<?php echo esc_url( travel_core_get_fastboat_archive_url() ); ?>" class="tc-filter-tab<?php echo ! $is_route_tax ? ' is-active' : ''; ?>">
					<?php esc_html_e( 'Semua Rute', 'travel-core' ); ?>
				</a>
				<?php foreach ( $routes as $route ) : ?>
					<a href="<?php echo esc_url( get_term_link( $route ) ); ?>" class="tc-filter-tab<?php echo ( $is_route_tax && $current_term && $current_term->term_id === $route->term_id ) ? ' is-active' : ''; ?>">
						<?php echo esc_html( $route->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="tc-grid <?php echo 'style-3' === $card_style ? 'tc-archive-list' : 'tc-grid-cols-3'; ?>">
				<?php
				while ( have_posts() ) :
					the_post();
					travel_core_render_fastboat_card(
						get_the_ID(),
						array(
							'card_style' => $card_style,
						)
					);
				endwhile;
				?>
			</div>

			<div class="tc-pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => '<i class="fa-solid fa-chevron-left"></i>',
						'next_text' => '<i class="fa-solid fa-chevron-right"></i>',
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="tc-empty-state">
				<i class="fa-solid fa-ship"></i>
				<h3><?php esc_html_e( 'Belum ada armada fastboat tersedia', 'travel-core' ); ?></h3>
				<p><?php esc_html_e( 'Silakan tambahkan data kapal pada menu Fastboat di dashboard WordPress.', 'travel-core' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
