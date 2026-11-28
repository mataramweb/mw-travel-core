<?php
/**
 * Single Template for `fastboat` Custom Post Type.
 * Synchronized with MW Engine Theme Blueprint (`.mw-main > .mw-container`).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="mw-main tc-astra-primary site-main">
	<div class="mw-container tc-container">

		<?php
		while ( have_posts() ) :
			the_post();

			$post_id           = get_the_ID();
			$title             = get_the_title();
			$thumb_id          = (int) get_post_thumbnail_id( $post_id );
			$thumb_url         = $thumb_id ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';
			$operator          = trim( (string) get_post_meta( $post_id, 'fb_operator', true ) );
			$harga_mulai       = trim( (string) get_post_meta( $post_id, 'fb_harga_mulai', true ) );
			$harga_pp          = trim( (string) get_post_meta( $post_id, 'fb_harga_pp', true ) );
			$badge             = trim( (string) get_post_meta( $post_id, 'fb_badge', true ) );
			$rute_ringkas      = trim( (string) get_post_meta( $post_id, 'fb_rute_ringkas', true ) );
			$pelabuhan         = trim( (string) get_post_meta( $post_id, 'fb_pelabuhan', true ) );
			$durasi            = trim( (string) get_post_meta( $post_id, 'fb_durasi', true ) );
			$jadwal_ringkas    = trim( (string) get_post_meta( $post_id, 'fb_jadwal_ringkas', true ) );
			$deskripsi_singkat = trim( (string) get_post_meta( $post_id, 'fb_deskripsi_singkat', true ) );
			$fasilitas_html    = trim( (string) get_post_meta( $post_id, 'fb_fasilitas', true ) );
			$jadwal_html       = trim( (string) get_post_meta( $post_id, 'fb_jadwal_detail', true ) );
			$syarat_html       = trim( (string) get_post_meta( $post_id, 'fb_syarat', true ) );
			$gallery_csv       = trim( (string) get_post_meta( $post_id, 'fb_gallery', true ) );
			$gallery_ids       = array_filter( array_map( 'absint', explode( ',', $gallery_csv ) ) );

			$specs       = travel_core_get_fastboat_specs( $post_id );
			$wa_url      = travel_core_get_fastboat_whatsapp_url( $post_id );
			$archive_url = travel_core_get_fastboat_archive_url();
			$terms       = get_the_terms( $post_id, 'fastboat-routes' );
			$first_term  = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? reset( $terms ) : null;

			// Build lightbox gallery array.
			$lightbox_images = array();
			if ( $thumb_url ) {
				$lightbox_images[] = array(
					'url'     => $thumb_url,
					'caption' => $title,
				);
			}
			foreach ( $gallery_ids as $gid ) {
				if ( $gid === $thumb_id ) {
					continue;
				}
				$full_src = wp_get_attachment_image_url( $gid, 'full' );
				if ( $full_src ) {
					$lightbox_images[] = array(
						'url'     => $full_src,
						'caption' => wp_get_attachment_caption( $gid ) ? wp_get_attachment_caption( $gid ) : $title,
					);
				}
			}
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tc-single-article tc-single-fastboat' ); ?>>

				<!-- 1. Entry Header -->
				<header class="entry-header tc-entry-header">
					<nav class="tc-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'travel-core' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i> <?php esc_html_e( 'Beranda', 'travel-core' ); ?></a>
						<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
						<a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Fastboat', 'travel-core' ); ?></a>
						<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
						<span class="tc-bc-current"><?php echo esc_html( $title ); ?></span>
					</nav>

					<div class="tc-single-badges">
						<span class="tc-badge tc-badge-category"><i class="fa-solid fa-ship"></i> <?php esc_html_e( 'Armada Fastboat', 'travel-core' ); ?></span>
						<?php if ( $first_term ) : ?>
							<a href="<?php echo esc_url( get_term_link( $first_term ) ); ?>" class="tc-badge tc-badge-route">
								<i class="fa-solid fa-route"></i> <?php echo esc_html( $first_term->name ); ?>
							</a>
						<?php endif; ?>
						<?php if ( '' !== $badge ) : ?>
							<span class="tc-badge tc-badge-promo"><i class="fa-solid fa-bolt"></i> <?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
					</div>

					<h1 class="entry-title tc-single-title"><?php echo esc_html( $title ); ?></h1>

					<div class="entry-meta tc-entry-meta-bar">
						<?php if ( '' !== $operator ) : ?>
							<span class="tc-meta-item"><i class="fa-solid fa-anchor"></i> <?php echo esc_html( $operator ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $rute_ringkas ) : ?>
							<span class="tc-meta-item"><i class="fa-solid fa-route"></i> <?php echo esc_html( $rute_ringkas ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $durasi ) : ?>
							<span class="tc-meta-item"><i class="fa-regular fa-clock"></i> <?php echo esc_html( $durasi ); ?></span>
						<?php endif; ?>
					</div>
				</header>

				<!-- 2. Main 2-Column Layout -->
				<div class="tc-single-layout-grid">

					<!-- Left Column -->
					<div class="tc-single-main-col">

						<!-- Hero Showcase + Gallery Strip -->
						<div class="tc-fb-hero-gallery" data-tc-gallery="<?php echo esc_attr( wp_json_encode( $lightbox_images ) ); ?>">
							<div class="tc-vehicle-showcase-box tc-fb-showcase-box">
								<?php if ( $thumb_url ) : ?>
									<a href="<?php echo esc_url( $thumb_url ); ?>" data-tc-lightbox-index="0" class="tc-fb-showcase-link">
										<?php
										echo wp_get_attachment_image(
											$thumb_id,
											'large',
											false,
											array(
												'alt'   => $title,
												'class' => 'tc-vehicle-showcase-img tc-fb-showcase-img',
											)
										);
										?>
									</a>
								<?php else : ?>
									<div class="tc-media-placeholder tc-showcase-placeholder"><i class="fa-solid fa-ship"></i></div>
								<?php endif; ?>
								<?php if ( '' !== $badge ) : ?>
									<span class="tc-showcase-badge"><i class="fa-solid fa-star"></i> <?php echo esc_html( $badge ); ?></span>
								<?php endif; ?>
							</div>

							<?php if ( count( $lightbox_images ) > 1 ) : ?>
								<div class="tc-fb-gallery-thumbs">
									<?php
									foreach ( $lightbox_images as $idx => $img ) :
										if ( 0 === $idx ) {
											continue;
										}
										if ( $idx > 5 ) {
											break;
										}
										?>
										<button type="button" class="tc-fb-gallery-thumb" data-tc-lightbox-index="<?php echo esc_attr( (string) $idx ); ?>">
											<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ); ?>" loading="lazy" />
										</button>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<!-- Technical Specifications Grid -->
						<?php if ( ! empty( $specs ) ) : ?>
							<section class="tc-content-box tc-mt-24">
								<h2 class="tc-section-heading">
									<i class="fa-solid fa-sliders"></i>
									<?php esc_html_e( 'Spesifikasi Teknis Kapal', 'travel-core' ); ?>
								</h2>
								<div class="tc-fb-specs-matrix">
									<?php foreach ( $specs as $spec ) : ?>
										<div class="tc-fb-spec-card">
											<div class="tc-spec-box-icon"><i class="<?php echo esc_attr( $spec['icon'] ); ?>"></i></div>
											<div class="tc-fb-spec-card-body">
												<span class="tc-spec-box-label"><?php echo esc_html( $spec['label'] ); ?></span>
												<strong class="tc-spec-box-val"><?php echo esc_html( $spec['value'] ); ?></strong>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							</section>
						<?php endif; ?>

						<!-- Deskripsi Kapal -->
						<section class="tc-content-box tc-mt-24">
							<h2 class="tc-section-heading">
								<i class="fa-solid fa-ship"></i>
								<?php esc_html_e( 'Deskripsi Kapal', 'travel-core' ); ?>
							</h2>
							<?php if ( '' !== $deskripsi_singkat ) : ?>
								<p class="tc-fb-lead-summary"><?php echo esc_html( $deskripsi_singkat ); ?></p>
							<?php endif; ?>
							<div class="tc-prose">
								<?php the_content(); ?>
							</div>
						</section>

						<!-- Fasilitas & Jadwal -->
						<?php if ( '' !== $fasilitas_html || '' !== $jadwal_html ) : ?>
							<div class="tc-row tc-inc-exc-grid tc-mt-24">
								<?php if ( '' !== $fasilitas_html ) : ?>
									<div class="tc-col-md-6">
										<section class="tc-content-box tc-h-100">
											<h2 class="tc-section-heading">
												<i class="fa-solid fa-circle-check"></i>
												<?php esc_html_e( 'Fasilitas di Atas Kapal', 'travel-core' ); ?>
											</h2>
											<div class="tc-prose"><?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?></div>
										</section>
									</div>
								<?php endif; ?>

								<?php if ( '' !== $jadwal_html ) : ?>
									<div class="tc-col-md-6">
										<section class="tc-content-box tc-h-100">
											<h2 class="tc-section-heading">
												<i class="fa-solid fa-calendar-days"></i>
												<?php esc_html_e( 'Jadwal & Tarif Rute', 'travel-core' ); ?>
											</h2>
											<div class="tc-prose"><?php echo wp_kses_post( wpautop( $jadwal_html ) ); ?></div>
										</section>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<!-- Syarat & Kebijakan Bagasi -->
						<?php if ( '' !== $syarat_html ) : ?>
							<section class="tc-content-box tc-mt-24">
								<h2 class="tc-section-heading">
									<i class="fa-solid fa-suitcase-rolling"></i>
									<?php esc_html_e( 'Kebijakan Bagasi & Check-in', 'travel-core' ); ?>
								</h2>
								<div class="tc-prose"><?php echo wp_kses_post( wpautop( $syarat_html ) ); ?></div>
							</section>
						<?php endif; ?>

					</div>

					<!-- Right Column: Sticky Booking Sidebar -->
					<aside class="tc-single-sidebar">
						<div class="tc-booking-card tc-sticky-card">
							<div class="tc-booking-price-header">
								<span class="tc-booking-price-label"><?php esc_html_e( 'Harga Tiket Mulai Dari', 'travel-core' ); ?></span>
								<div class="tc-booking-price-main">
									<?php echo '' !== $harga_mulai ? esc_html( $harga_mulai ) : esc_html__( 'Hubungi Kami', 'travel-core' ); ?>
								</div>
								<?php if ( '' !== $harga_pp ) : ?>
									<div class="tc-fb-sidebar-pp">
										<i class="fa-solid fa-right-left"></i>
										<?php printf( esc_html__( 'Pulang-Pergi (PP): %s', 'travel-core' ), esc_html( $harga_pp ) ); ?>
									</div>
								<?php endif; ?>
							</div>

							<ul class="tc-fb-sidebar-facts">
								<?php if ( '' !== $rute_ringkas ) : ?>
									<li><i class="fa-solid fa-route"></i><span><strong><?php esc_html_e( 'Rute:', 'travel-core' ); ?></strong> <?php echo esc_html( $rute_ringkas ); ?></span></li>
								<?php endif; ?>
								<?php if ( '' !== $pelabuhan ) : ?>
									<li><i class="fa-solid fa-anchor"></i><span><strong><?php esc_html_e( 'Pelabuhan:', 'travel-core' ); ?></strong> <?php echo esc_html( $pelabuhan ); ?></span></li>
								<?php endif; ?>
								<?php if ( '' !== $jadwal_ringkas ) : ?>
									<li><i class="fa-regular fa-clock"></i><span><strong><?php esc_html_e( 'Jadwal:', 'travel-core' ); ?></strong> <?php echo esc_html( $jadwal_ringkas ); ?></span></li>
								<?php endif; ?>
								<?php if ( '' !== $durasi ) : ?>
									<li><i class="fa-solid fa-stopwatch"></i><span><strong><?php esc_html_e( 'Durasi:', 'travel-core' ); ?></strong> <?php echo esc_html( $durasi ); ?></span></li>
								<?php endif; ?>
							</ul>

							<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa tc-btn-block tc-btn-lg">
								<i class="fa-brands fa-whatsapp"></i>
								<?php esc_html_e( 'Pesan Tiket via WhatsApp', 'travel-core' ); ?>
							</a>

							<p class="tc-booking-note">
								<i class="fa-solid fa-shield-halved"></i>
								<?php esc_html_e( 'Konfirmasi instan, e-ticket resmi, dan bantuan penjemputan pelabuhan.', 'travel-core' ); ?>
							</p>
						</div>
					</aside>

				</div>

				<!-- 3. Related Fastboats -->
				<?php
				$related = new WP_Query(
					array(
						'post_type'      => 'fastboat',
						'post_status'    => 'publish',
						'posts_per_page' => 3,
						'post__not_in'   => array( $post_id ),
						'orderby'        => 'menu_order date',
						'order'          => 'ASC',
					)
				);
				if ( $related->have_posts() ) :
					?>
					<section class="tc-related-section tc-mt-40">
						<h2 class="tc-section-heading">
							<i class="fa-solid fa-ship"></i>
							<?php esc_html_e( 'Armada Fastboat Lainnya', 'travel-core' ); ?>
						</h2>
						<div class="tc-grid tc-grid-cols-3">
							<?php
							while ( $related->have_posts() ) :
								$related->the_post();
								travel_core_render_fastboat_card( get_the_ID(), array( 'card_style' => 'style-1' ) );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</section>
				<?php endif; ?>

			</article>

		<?php endwhile; ?>

	</div>
</main>

<?php
get_footer();
