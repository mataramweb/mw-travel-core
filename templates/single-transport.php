<?php
/**
 * Single Template for `transport` Custom Post Type.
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

			$post_id         = get_the_ID();
			$title           = get_the_title();
			$thumb_url       = get_the_post_thumbnail_url( $post_id, 'full' );
			$seat            = get_post_meta( $post_id, 'seat', true );
			$cc              = get_post_meta( $post_id, 'cc', true );
			$mtat            = get_post_meta( $post_id, 'mtat', true );
			$bagasi          = get_post_meta( $post_id, 'bagasi', true );
			$bbm             = get_post_meta( $post_id, 'bbm', true );
			$badge_transport = get_post_meta( $post_id, 'badge_transport', true );
			$harga_html      = get_post_meta( $post_id, 'harga', true );
			$fasilitas_html  = get_post_meta( $post_id, 'fasilitas', true );
			$wa_direct_url   = travel_core_get_transport_whatsapp_url( $post_id );
			$archive_url     = travel_core_get_transport_archive_url();
			$first_price     = travel_core_extract_first_price( $harga_html );
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tc-single-article tc-single-transport' ); ?>>

				<!-- 1. Entry Header -->
				<header class="entry-header tc-entry-header">
					<nav class="tc-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'travel-core' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i> <?php esc_html_e( 'Beranda', 'travel-core' ); ?></a>
						<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
						<a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Sewa Mobil & Transport', 'travel-core' ); ?></a>
						<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
						<span class="tc-bc-current"><?php echo esc_html( $title ); ?></span>
					</nav>

					<div class="tc-single-badges">
						<span class="tc-badge tc-badge-category"><i class="fa-solid fa-car-side"></i> <?php esc_html_e( 'Armada Transport', 'travel-core' ); ?></span>
						<?php if ( ! empty( $badge_transport ) ) : ?>
							<span class="tc-badge tc-badge-promo"><i class="fa-solid fa-bolt"></i> <?php echo esc_html( $badge_transport ); ?></span>
						<?php endif; ?>
					</div>

					<h1 class="entry-title tc-single-title"><?php echo esc_html( $title ); ?></h1>

					<div class="entry-meta tc-entry-meta-bar">
						<?php if ( ! empty( $seat ) ) : ?>
							<span class="tc-meta-item"><i class="fa-solid fa-users"></i> <?php echo esc_html( $seat ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $cc ) ) : ?>
							<span class="tc-meta-item"><i class="fa-solid fa-gauge-high"></i> <?php echo esc_html( $cc ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $mtat ) ) : ?>
							<span class="tc-meta-item"><i class="fa-solid fa-gears"></i> <?php echo esc_html( $mtat ); ?></span>
						<?php endif; ?>
					</div>
				</header>

				<!-- 2. Main 2-Column MW Engine Layout -->
				<div class="tc-single-layout-grid">

					<!-- Left Column -->
					<div class="tc-single-main-col">

						<!-- High-Res Vehicle Showcase -->
						<div class="tc-vehicle-showcase-box">
							<?php if ( $thumb_url ) : ?>
								<?php
								echo wp_get_attachment_image(
									(int) get_post_thumbnail_id( $post_id ),
									'large',
									false,
									array(
										'alt'   => $title,
										'class' => 'tc-vehicle-showcase-img',
										'sizes' => '(max-width: 900px) 100vw, 720px',
									)
								);
								?>
							<?php else : ?>
								<div class="tc-media-placeholder tc-showcase-placeholder"><i class="fa-solid fa-car-side"></i></div>
							<?php endif; ?>
							<?php if ( ! empty( $badge_transport ) ) : ?>
								<span class="tc-showcase-badge"><i class="fa-solid fa-star"></i> <?php echo esc_html( $badge_transport ); ?></span>
							<?php endif; ?>
						</div>

						<!-- 5-Box Specification Grid (`seat`, `cc`, `mtat`, `bagasi`, `bbm`) -->
						<section class="tc-trn-5box-grid">
							<div class="tc-trn-spec-box">
								<div class="tc-spec-box-icon"><i class="fa-solid fa-users"></i></div>
								<span class="tc-spec-box-label"><?php esc_html_e( 'Kapasitas Seat', 'travel-core' ); ?></span>
								<strong class="tc-spec-box-val"><?php echo ! empty( $seat ) ? esc_html( $seat ) : '—'; ?></strong>
							</div>

							<div class="tc-trn-spec-box">
								<div class="tc-spec-box-icon"><i class="fa-solid fa-gauge-high"></i></div>
								<span class="tc-spec-box-label"><?php esc_html_e( 'Mesin (CC)', 'travel-core' ); ?></span>
								<strong class="tc-spec-box-val"><?php echo ! empty( $cc ) ? esc_html( $cc ) : '—'; ?></strong>
							</div>

							<div class="tc-trn-spec-box">
								<div class="tc-spec-box-icon"><i class="fa-solid fa-gears"></i></div>
								<span class="tc-spec-box-label"><?php esc_html_e( 'Transmisi', 'travel-core' ); ?></span>
								<strong class="tc-spec-box-val"><?php echo ! empty( $mtat ) ? esc_html( $mtat ) : '—'; ?></strong>
							</div>

							<div class="tc-trn-spec-box">
								<div class="tc-spec-box-icon"><i class="fa-solid fa-suitcase-rolling"></i></div>
								<span class="tc-spec-box-label"><?php esc_html_e( 'Bagasi', 'travel-core' ); ?></span>
								<strong class="tc-spec-box-val"><?php echo ! empty( $bagasi ) ? esc_html( $bagasi ) : esc_html__( 'Standar', 'travel-core' ); ?></strong>
							</div>

							<div class="tc-trn-spec-box">
								<div class="tc-spec-box-icon"><i class="fa-solid fa-gas-pump"></i></div>
								<span class="tc-spec-box-label"><?php esc_html_e( 'Layanan / BBM', 'travel-core' ); ?></span>
								<strong class="tc-spec-box-val"><?php echo ! empty( $bbm ) ? esc_html( $bbm ) : esc_html__( 'Fleksibel', 'travel-core' ); ?></strong>
							</div>
						</section>

						<!-- Structured Cards for `harga` & `fasilitas` -->
						<div class="tc-row tc-inc-exc-grid tc-mt-24">
							<?php if ( ! empty( $harga_html ) ) : ?>
								<div class="tc-col-md-6">
									<section class="tc-content-box tc-h-100">
										<h2 class="tc-section-heading">
											<i class="fa-solid fa-tags"></i>
											<span><?php esc_html_e( 'Detail Harga Sewa', 'travel-core' ); ?></span>
										</h2>
										<div class="entry-content clear tc-wysiwyg-Output">
											<?php echo wp_kses_post( wpautop( $harga_html ) ); ?>
										</div>
									</section>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $fasilitas_html ) ) : ?>
								<div class="tc-col-md-6">
									<section class="tc-content-box tc-h-100">
										<h2 class="tc-section-heading">
											<i class="fa-solid fa-circle-check"></i>
											<span><?php esc_html_e( 'Fasilitas Unit', 'travel-core' ); ?></span>
										</h2>
										<div class="entry-content clear tc-wysiwyg-Output">
											<?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?>
										</div>
									</section>
								</div>
							<?php endif; ?>
						</div>

						<!-- Vehicle Description (`the_content()`) -->
						<?php if ( '' !== trim( get_the_content() ) ) : ?>
							<section class="tc-content-box tc-mt-24">
								<h2 class="tc-section-heading">
									<i class="fa-solid fa-circle-info"></i>
									<span><?php esc_html_e( 'Informasi & Ketentuan Sewa Kendaraan', 'travel-core' ); ?></span>
								</h2>
								<div class="entry-content clear tc-package-entry-content">
									<?php the_content(); ?>
								</div>
							</section>
						<?php endif; ?>

					</div><!-- .tc-single-main-col -->

					<!-- Right Sticky Booking Sidebar Column -->
					<div class="tc-single-sidebar-col">
						<aside class="tc-sticky-sidebar">
							<div class="tc-booking-card">
								<div class="tc-booking-card-head">
									<span class="tc-booking-tag"><i class="fa-solid fa-car"></i> <?php esc_html_e( 'Formulir Pemesanan Unit', 'travel-core' ); ?></span>
									<strong class="tc-booking-price"><?php echo ! empty( $first_price ) ? esc_html( $first_price ) : esc_html( $title ); ?></strong>
								</div>

								<form
									class="tc-booking-wa-form"
									data-tc-wa-booking-form="transport"
									data-item-title="<?php echo esc_attr( $title ); ?>"
									data-item-url="<?php echo esc_url( get_permalink( $post_id ) ); ?>"
									data-wa-phone="<?php echo esc_attr( travel_core_format_whatsapp_phone() ); ?>"
								>
									<div class="tc-form-group">
										<label for="tc_trn_name"><i class="fa-regular fa-user"></i> <?php esc_html_e( 'Nama Penyewa', 'travel-core' ); ?></label>
										<input type="text" id="tc_trn_name" name="customer_name" class="tc-form-input" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap', 'travel-core' ); ?>" required />
									</div>

									<div class="tc-form-row-2">
										<div class="tc-form-group">
											<label for="tc_trn_date"><i class="fa-regular fa-calendar"></i> <?php esc_html_e( 'Tanggal Mulai Sewa', 'travel-core' ); ?></label>
											<input type="date" id="tc_trn_date" name="rental_date" class="tc-form-input" required />
										</div>

										<div class="tc-form-group">
											<label for="tc_trn_days"><i class="fa-regular fa-clock"></i> <?php esc_html_e( 'Durasi (Hari)', 'travel-core' ); ?></label>
											<input type="number" id="tc_trn_days" name="rental_days" min="1" value="1" class="tc-form-input" required />
										</div>
									</div>

									<div class="tc-form-group">
										<label for="tc_trn_service"><i class="fa-solid fa-id-card"></i> <?php esc_html_e( 'Pilihan Layanan', 'travel-core' ); ?></label>
										<select id="tc_trn_service" name="service_type" class="tc-form-input">
											<option value="Dengan Sopir + BBM"><?php esc_html_e( 'Dengan Sopir + BBM (All-In)', 'travel-core' ); ?></option>
											<option value="Dengan Sopir (Tanpa BBM)"><?php esc_html_e( 'Dengan Sopir (Tanpa BBM)', 'travel-core' ); ?></option>
											<option value="Lepas Kunci (Self Drive)"><?php esc_html_e( 'Lepas Kunci (Self Drive)', 'travel-core' ); ?></option>
											<option value="Antar / Jemput Bandara (Drop Off)"><?php esc_html_e( 'Antar / Jemput Bandara (Drop Off)', 'travel-core' ); ?></option>
										</select>
									</div>

									<div class="tc-form-group">
										<label for="tc_trn_pickup"><i class="fa-solid fa-location-dot"></i> <?php esc_html_e( 'Lokasi Pengantaran / Jemput', 'travel-core' ); ?></label>
										<input type="text" id="tc_trn_pickup" name="pickup_location" class="tc-form-input" placeholder="<?php esc_attr_e( 'Contoh: Bandara / Hotel Mataram', 'travel-core' ); ?>" />
									</div>

									<div class="tc-form-group">
										<label for="tc_trn_notes"><i class="fa-regular fa-comment-dots"></i> <?php esc_html_e( 'Catatan Tambahan (Opsional)', 'travel-core' ); ?></label>
										<textarea id="tc_trn_notes" name="notes" rows="2" class="tc-form-input" placeholder="<?php esc_attr_e( 'Jam kedatangan pesawat, rute tujuan, dll...', 'travel-core' ); ?>"></textarea>
									</div>

									<button type="submit" class="tc-btn tc-btn-wa tc-btn-block tc-btn-lg tc-pulse-btn">
										<i class="fa-brands fa-whatsapp"></i>
										<span><?php esc_html_e( 'Cek Ketersediaan & Booking WA', 'travel-core' ); ?></span>
									</button>
								</form>

								<div class="tc-booking-divider">
									<span><?php esc_html_e( 'atau hubungi langsung', 'travel-core' ); ?></span>
								</div>

								<a href="<?php echo esc_url( $wa_direct_url ); ?>" class="tc-btn tc-btn-outline tc-btn-block" target="_blank" rel="noopener noreferrer">
									<i class="fa-brands fa-whatsapp"></i>
									<span><?php esc_html_e( 'Tanya Tarif via WhatsApp', 'travel-core' ); ?></span>
								</a>

								<ul class="tc-trust-list">
									<li><i class="fa-solid fa-spray-can-sparkles"></i> <?php esc_html_e( 'Armada Bersih, Wangi & Terawat Berkala', 'travel-core' ); ?></li>
									<li><i class="fa-solid fa-user-tie"></i> <?php esc_html_e( 'Driver Ramah, Sopan & Hafal Rute Wisata', 'travel-core' ); ?></li>
									<li><i class="fa-solid fa-clock-rotate-left"></i> <?php esc_html_e( 'Jaminan Tepat Waktu Jemput Bandara/Hotel', 'travel-core' ); ?></li>
								</ul>
							</div>
						</aside>
					</div><!-- .tc-single-sidebar-col -->

				</div><!-- .tc-single-layout-grid -->

				<!-- 3. Other Vehicles Section -->
				<?php
				$other_vehicles = new WP_Query(
					array(
						'post_type'      => 'transport',
						'post_status'    => 'publish',
						'posts_per_page' => 3,
						'post__not_in'   => array( $post_id ),
					)
				);

				if ( $other_vehicles->have_posts() ) :
					?>
					<section class="tc-related-section">
						<div class="tc-section-heading-bar">
							<h2 class="tc-section-heading" style="margin-bottom:0;">
								<i class="fa-solid fa-car-rear"></i>
								<span><?php esc_html_e( 'Pilihan Armada Transport Lainnya', 'travel-core' ); ?></span>
							</h2>
							<a href="<?php echo esc_url( $archive_url ); ?>" class="tc-link-arrow">
								<?php esc_html_e( 'Lihat Semua Unit', 'travel-core' ); ?> <i class="fa-solid fa-arrow-right"></i>
							</a>
						</div>

						<div class="tc-grid tc-grid-cols-3">
							<?php
							$related_allowed = function_exists( 'travel_core_get_transport_card_styles' )
								? travel_core_get_transport_card_styles()
								: array( 'style-1', 'style-2', 'style-3', 'style-4', 'style-5', 'style-6', 'style-7' );
							$related_style = travel_core_get_setting( 'transport_archive_style', 'style-1' );
							if ( ! in_array( $related_style, $related_allowed, true ) ) {
								$related_style = 'style-1';
							}
							if ( 'style-6' === $related_style ) {
								$related_style = 'style-4';
							}
							$related_action = (string) travel_core_get_setting( 'transport_archive_detail_action', 'auto' );
							while ( $other_vehicles->have_posts() ) :
								$other_vehicles->the_post();
								travel_core_render_transport_card(
									get_the_ID(),
									array(
										'card_style'    => $related_style,
										'detail_action' => $related_action,
									)
								);
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</section>
				<?php endif; ?>

			</article><!-- #post-## -->

		<?php endwhile; ?>

	</div><!-- .mw-container -->
</main><!-- #primary -->

<?php
get_footer();
