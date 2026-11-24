<?php
/**
 * Single Template for `packages` Custom Post Type.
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
			$harga             = get_post_meta( $post_id, 'harga', true );
			$harga_coret       = get_post_meta( $post_id, 'harga_coret', true );
			$lokasi            = get_post_meta( $post_id, 'lokasi', true );
			$durasi            = get_post_meta( $post_id, 'durasi', true );
			$min_pax           = get_post_meta( $post_id, 'min_pax', true );
			$meeting_point     = get_post_meta( $post_id, 'meeting_point', true );
			$badge_label       = get_post_meta( $post_id, 'badge_label', true );
			$fasilitas_include = get_post_meta( $post_id, 'fasilitas_include', true );
			$fasilitas_exclude = get_post_meta( $post_id, 'fasilitas_exclude', true );
			$map_embed         = get_post_meta( $post_id, 'map_embed', true );
			$itinerary_list    = travel_core_get_itinerary_list( $post_id );
			$gallery_images    = travel_core_get_gallery_images( $post_id, 'package_gallery', true );
			$terms             = get_the_terms( $post_id, 'tour-categories' );
			$wa_direct_url     = travel_core_get_package_whatsapp_url( $post_id );
			$archive_url       = get_post_type_archive_link( 'packages' );
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tc-single-article tc-single-package' ); ?>>

				<!-- 1. Entry Header: Breadcrumbs, Category Badges, Title & Meta Bar -->
				<header class="entry-header tc-entry-header">
					<nav class="tc-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'travel-core' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i> <?php esc_html_e( 'Beranda', 'travel-core' ); ?></a>
						<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
						<a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Katalog Paket Tour', 'travel-core' ); ?></a>
						<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
							<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
							<a href="<?php echo esc_url( get_term_link( $terms[0] ) ); ?>"><?php echo esc_html( $terms[0]->name ); ?></a>
						<?php endif; ?>
						<span class="tc-bc-sep"><i class="fa-solid fa-angle-right"></i></span>
						<span class="tc-bc-current"><?php echo esc_html( $title ); ?></span>
					</nav>

					<div class="tc-single-badges">
						<?php if ( ! empty( $badge_label ) ) : ?>
							<span class="tc-badge tc-badge-promo"><i class="fa-solid fa-fire"></i> <?php echo esc_html( $badge_label ); ?></span>
						<?php endif; ?>
						<?php
						if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
							foreach ( $terms as $term ) :
								?>
								<a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="tc-badge tc-badge-category">
									<i class="fa-solid fa-compass"></i> <?php echo esc_html( $term->name ); ?>
								</a>
								<?php
							endforeach;
						endif;
						?>
					</div>

					<h1 class="entry-title tc-single-title"><?php echo esc_html( $title ); ?></h1>

					<div class="entry-meta tc-entry-meta-bar">
						<?php if ( ! empty( $lokasi ) ) : ?>
							<span class="tc-meta-item">
								<i class="fa-solid fa-location-dot"></i>
								<strong><?php esc_html_e( 'Destinasi:', 'travel-core' ); ?></strong>
								<?php echo esc_html( $lokasi ); ?>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $durasi ) ) : ?>
							<span class="tc-meta-item">
								<i class="fa-regular fa-clock"></i>
								<strong><?php esc_html_e( 'Durasi:', 'travel-core' ); ?></strong>
								<?php echo esc_html( $durasi ); ?>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $min_pax ) ) : ?>
							<span class="tc-meta-item">
								<i class="fa-solid fa-user-group"></i>
								<?php echo esc_html( $min_pax ); ?>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $meeting_point ) ) : ?>
							<span class="tc-meta-item">
								<i class="fa-solid fa-plane-arrival"></i>
								<?php echo esc_html( $meeting_point ); ?>
							</span>
						<?php endif; ?>
					</div>
				</header>

				<!-- 2. Main 2-Column MW Engine Layout (Left: Media + Content + Itinerary | Right: Sticky Booking Card) -->
				<div class="tc-single-layout-grid">

					<!-- Left Main Column -->
					<div class="tc-single-main-col">

						<!-- Featured Photo + Gallery Thumbnails + Vanilla JS Lightbox -->
						<?php if ( ! empty( $gallery_images ) ) : ?>
							<?php
							$total_imgs   = count( $gallery_images );
							$main_img     = $gallery_images[0];
							$lightbox_arr = array();
							foreach ( $gallery_images as $img ) {
								$lightbox_arr[] = array(
									'src' => $img['full'],
									'alt' => $img['alt'],
								);
							}
							?>
							<section class="tc-media-showcase" data-tc-gallery="<?php echo esc_attr( wp_json_encode( $lightbox_arr ) ); ?>">
								<div class="tc-featured-photo-frame" data-tc-lightbox-index="0">
									<?php
									echo wp_get_attachment_image(
										(int) $main_img['id'],
										'large',
										false,
										array(
											'alt'   => $main_img['alt'],
											'sizes' => '(max-width: 900px) 100vw, 720px',
										)
									);
									?>
									<button type="button" class="tc-btn-gallery-open" data-tc-lightbox-index="0">
										<i class="fa-solid fa-expand"></i>
										<span>
											<?php
											if ( $total_imgs > 1 ) {
												echo esc_html( sprintf( __( 'Lihat Galeri (%d Foto)', 'travel-core' ), $total_imgs ) );
											} else {
												esc_html_e( 'Perbesar Foto', 'travel-core' );
											}
											?>
										</span>
									</button>
								</div>

								<?php if ( $total_imgs > 1 ) : ?>
									<div class="tc-gallery-thumbs-row">
										<?php foreach ( array_slice( $gallery_images, 1, 4 ) as $idx => $thumb_item ) : ?>
											<?php $real_index = $idx + 1; ?>
											<div class="tc-gallery-thumb-cell" data-tc-lightbox-index="<?php echo esc_attr( $real_index ); ?>">
												<?php
												echo wp_get_attachment_image(
													(int) $thumb_item['id'],
													'medium_large',
													false,
													array(
														'alt'   => $thumb_item['alt'],
														'sizes' => '(max-width: 767px) 25vw, 170px',
													)
												);
												?>
												<?php if ( 3 === $idx && $total_imgs > 5 ) : ?>
													<div class="tc-thumb-more-overlay">
														<span>+<?php echo esc_html( $total_imgs - 5 ); ?> <?php esc_html_e( 'Foto', 'travel-core' ); ?></span>
													</div>
												<?php endif; ?>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</section>
						<?php endif; ?>

						<!-- 4-Column Quick Spec Bar -->
						<section class="tc-quick-specs-grid">
							<div class="tc-quick-spec-card">
								<div class="tc-qs-icon"><i class="fa-regular fa-clock"></i></div>
								<div class="tc-qs-text">
									<span><?php esc_html_e( 'Durasi Tour', 'travel-core' ); ?></span>
									<strong><?php echo ! empty( $durasi ) ? esc_html( $durasi ) : esc_html__( 'Fleksibel', 'travel-core' ); ?></strong>
								</div>
							</div>

							<div class="tc-quick-spec-card">
								<div class="tc-qs-icon"><i class="fa-solid fa-map-location-dot"></i></div>
								<div class="tc-qs-text">
									<span><?php esc_html_e( 'Destinasi', 'travel-core' ); ?></span>
									<strong><?php echo ! empty( $lokasi ) ? esc_html( $lokasi ) : esc_html__( 'Sesuai Rute', 'travel-core' ); ?></strong>
								</div>
							</div>

							<div class="tc-quick-spec-card">
								<div class="tc-qs-icon"><i class="fa-solid fa-user-group"></i></div>
								<div class="tc-qs-text">
									<span><?php esc_html_e( 'Tipe / Peserta', 'travel-core' ); ?></span>
									<strong><?php echo ! empty( $min_pax ) ? esc_html( $min_pax ) : esc_html__( 'Private Tour', 'travel-core' ); ?></strong>
								</div>
							</div>

							<div class="tc-quick-spec-card">
								<div class="tc-qs-icon"><i class="fa-solid fa-plane-arrival"></i></div>
								<div class="tc-qs-text">
									<span><?php esc_html_e( 'Penjemputan', 'travel-core' ); ?></span>
									<strong><?php echo ! empty( $meeting_point ) ? esc_html( $meeting_point ) : esc_html__( 'Bandara / Hotel', 'travel-core' ); ?></strong>
								</div>
							</div>
						</section>

						<!-- Main Overview & Content -->
						<section class="tc-content-box">
							<h2 class="tc-section-heading">
								<i class="fa-solid fa-book-open"></i>
								<span><?php esc_html_e( 'Detail & Informasi Paket Tour', 'travel-core' ); ?></span>
							</h2>
							<div class="entry-content clear tc-package-entry-content">
								<?php the_content(); ?>
							</div>
						</section>

						<!-- Interactive Itinerary Timeline Accordion (`itinerary_list`) -->
						<?php if ( ! empty( $itinerary_list ) ) : ?>
							<section class="tc-content-box">
								<div class="tc-section-heading-bar">
									<h2 class="tc-section-heading" style="margin-bottom:0;">
										<i class="fa-solid fa-route"></i>
										<span><?php esc_html_e( 'Rencana Perjalanan (Itinerary)', 'travel-core' ); ?></span>
									</h2>
									<button type="button" class="tc-btn-expand-all" data-tc-itinerary-expand-all>
										<?php esc_html_e( 'Buka Semua', 'travel-core' ); ?>
									</button>
								</div>

								<div class="tc-itinerary-timeline" data-tc-itinerary-list>
									<?php foreach ( $itinerary_list as $idx => $item ) : ?>
										<?php $is_first = ( 0 === $idx ); ?>
										<div class="tc-itinerary-item <?php echo $is_first ? 'is-open' : ''; ?>">
											<div class="tc-itinerary-marker"><?php echo esc_html( $idx + 1 ); ?></div>
											<div class="tc-itinerary-card">
												<button
													type="button"
													class="tc-itinerary-header"
													data-tc-itinerary-toggle
													aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
												>
													<div class="tc-itinerary-title-group">
														<h3 class="tc-itinerary-day-title">
															<?php echo ! empty( $item['day_title'] ) ? esc_html( $item['day_title'] ) : esc_html( sprintf( __( 'Hari %d', 'travel-core' ), $idx + 1 ) ); ?>
														</h3>
														<?php if ( ! empty( $item['day_time'] ) ) : ?>
															<span class="tc-itinerary-time-pill">
																<i class="fa-regular fa-clock"></i> <?php echo esc_html( $item['day_time'] ); ?>
															</span>
														<?php endif; ?>
													</div>
													<span class="tc-itinerary-toggle-icon">
														<i class="fa-solid fa-chevron-down"></i>
													</span>
												</button>
												<div class="tc-itinerary-body" <?php echo $is_first ? 'style="display:block;"' : ''; ?>>
													<div class="tc-wysiwyg-Output">
														<?php echo wp_kses_post( wpautop( $item['day_description'] ) ); ?>
													</div>
												</div>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							</section>
						<?php endif; ?>

						<!-- Side-by-Side Include & Exclude Boxes (Green / Red) -->
						<?php if ( ! empty( $fasilitas_include ) || ! empty( $fasilitas_exclude ) ) : ?>
							<section class="tc-content-box">
								<h2 class="tc-section-heading">
									<i class="fa-solid fa-list-check"></i>
									<span><?php esc_html_e( 'Fasilitas & Ketentuan Paket', 'travel-core' ); ?></span>
								</h2>

								<div class="tc-row tc-inc-exc-grid">
									<?php if ( ! empty( $fasilitas_include ) ) : ?>
										<div class="tc-col-md-6">
											<div class="tc-inc-box">
												<div class="tc-inc-header">
													<i class="fa-solid fa-circle-check"></i>
													<h3><?php esc_html_e( 'Harga Termasuk (Include)', 'travel-core' ); ?></h3>
												</div>
												<div class="tc-inc-body tc-wysiwyg-Output">
													<?php echo wp_kses_post( wpautop( $fasilitas_include ) ); ?>
												</div>
											</div>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $fasilitas_exclude ) ) : ?>
										<div class="tc-col-md-6">
											<div class="tc-exc-box">
												<div class="tc-exc-header">
													<i class="fa-solid fa-circle-xmark"></i>
													<h3><?php esc_html_e( 'Harga Tidak Termasuk (Exclude)', 'travel-core' ); ?></h3>
												</div>
												<div class="tc-exc-body tc-wysiwyg-Output">
													<?php echo wp_kses_post( wpautop( $fasilitas_exclude ) ); ?>
												</div>
											</div>
										</div>
									<?php endif; ?>
								</div>
							</section>
						<?php endif; ?>

						<!-- Map Embed -->
						<?php if ( ! empty( $map_embed ) ) : ?>
							<section class="tc-content-box">
								<h2 class="tc-section-heading">
									<i class="fa-solid fa-map-pin"></i>
									<span><?php esc_html_e( 'Peta Lokasi & Rute Destinasi', 'travel-core' ); ?></span>
								</h2>
								<div class="tc-map-embed-container">
									<?php echo travel_core_kses_iframe( $map_embed ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							</section>
						<?php endif; ?>

					</div><!-- .tc-single-main-col -->

					<!-- Right Sticky Booking Sidebar Column -->
					<div class="tc-single-sidebar-col">
						<aside class="tc-sticky-sidebar">
							<div class="tc-booking-card">
								<div class="tc-booking-card-head">
									<span class="tc-booking-tag">
										<i class="fa-brands fa-whatsapp"></i>
										<?php esc_html_e( 'Reservasi & Konsultasi Instan', 'travel-core' ); ?>
									</span>
									<div class="tc-booking-price-row">
										<span class="tc-price-caption"><?php esc_html_e( 'Harga Mulai Dari', 'travel-core' ); ?></span>
										<?php if ( ! empty( $harga_coret ) ) : ?>
											<span class="tc-price-strike"><?php echo esc_html( $harga_coret ); ?></span>
										<?php endif; ?>
										<strong class="tc-booking-price"><?php echo ! empty( $harga ) ? esc_html( $harga ) : esc_html__( 'Hubungi Kami', 'travel-core' ); ?></strong>
									</div>
								</div>

								<form
									class="tc-booking-wa-form"
									data-tc-wa-booking-form="package"
									data-item-title="<?php echo esc_attr( $title ); ?>"
									data-item-url="<?php echo esc_url( get_permalink( $post_id ) ); ?>"
									data-item-price="<?php echo esc_attr( $harga ); ?>"
									data-wa-phone="<?php echo esc_attr( travel_core_format_whatsapp_phone() ); ?>"
								>
									<div class="tc-form-group">
										<label for="tc_book_name"><i class="fa-regular fa-user"></i> <?php esc_html_e( 'Nama Lengkap', 'travel-core' ); ?></label>
										<input type="text" id="tc_book_name" name="customer_name" class="tc-form-input" placeholder="<?php esc_attr_e( 'Masukkan nama Anda', 'travel-core' ); ?>" required />
									</div>

									<div class="tc-form-row-2">
										<div class="tc-form-group">
											<label for="tc_book_date"><i class="fa-regular fa-calendar"></i> <?php esc_html_e( 'Tanggal Tour', 'travel-core' ); ?></label>
											<input type="date" id="tc_book_date" name="travel_date" class="tc-form-input" required />
										</div>

										<div class="tc-form-group">
											<label for="tc_book_pax"><i class="fa-solid fa-users"></i> <?php esc_html_e( 'Peserta (Pax)', 'travel-core' ); ?></label>
											<input type="number" id="tc_book_pax" name="pax_count" min="1" value="2" class="tc-form-input" required />
										</div>
									</div>

									<div class="tc-form-group">
										<label for="tc_book_pickup"><i class="fa-solid fa-location-dot"></i> <?php esc_html_e( 'Lokasi Jemput (Hotel / Bandara)', 'travel-core' ); ?></label>
										<input type="text" id="tc_book_pickup" name="pickup_location" class="tc-form-input" placeholder="<?php esc_attr_e( 'Contoh: Bandara LOP / Hotel Senggigi', 'travel-core' ); ?>" />
									</div>

									<div class="tc-form-group">
										<label for="tc_book_notes"><i class="fa-regular fa-comment-dots"></i> <?php esc_html_e( 'Catatan Tambahan (Opsional)', 'travel-core' ); ?></label>
										<textarea id="tc_book_notes" name="notes" rows="2" class="tc-form-input" placeholder="<?php esc_attr_e( 'Pilihan hotel, request khusus, dll...', 'travel-core' ); ?>"></textarea>
									</div>

									<button type="submit" class="tc-btn tc-btn-wa tc-btn-block tc-btn-lg tc-pulse-btn">
										<i class="fa-brands fa-whatsapp"></i>
										<span><?php esc_html_e( 'Pesan Sekarang via WhatsApp', 'travel-core' ); ?></span>
									</button>
								</form>

								<div class="tc-booking-divider">
									<span><?php esc_html_e( 'atau tanya admin langsung', 'travel-core' ); ?></span>
								</div>

								<a href="<?php echo esc_url( $wa_direct_url ); ?>" class="tc-btn tc-btn-outline tc-btn-block" target="_blank" rel="noopener noreferrer">
									<i class="fa-regular fa-comments"></i>
									<span><?php esc_html_e( 'Konsultasi Itinerary Gratis', 'travel-core' ); ?></span>
								</a>

								<ul class="tc-trust-list">
									<li><i class="fa-solid fa-shield-heart"></i> <?php esc_html_e( 'Harga Transparan Tanpa Biaya Tersembunyi', 'travel-core' ); ?></li>
									<li><i class="fa-solid fa-calendar-check"></i> <?php esc_html_e( 'Jadwal Fleksibel & Private Tour', 'travel-core' ); ?></li>
									<li><i class="fa-solid fa-headset"></i> <?php esc_html_e( 'Layanan Support 24/7 Selama Tour', 'travel-core' ); ?></li>
								</ul>
							</div>
						</aside>
					</div><!-- .tc-single-sidebar-col -->

				</div><!-- .tc-single-layout-grid -->

				<!-- 3. Related Packages -->
				<?php
				$related_args = array(
					'post_type'      => 'packages',
					'post_status'    => 'publish',
					'posts_per_page' => 3,
					'post__not_in'   => array( $post_id ),
				);

				if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
					$term_ids                  = wp_list_pluck( $terms, 'term_id' );
					$related_args['tax_query'] = array(
						array(
							'taxonomy' => 'tour-categories',
							'field'    => 'term_id',
							'terms'    => $term_ids,
						),
					);
				}

				$related_query = new WP_Query( $related_args );
				if ( $related_query->have_posts() ) :
					?>
					<section class="tc-related-section">
						<div class="tc-section-heading-bar">
							<h2 class="tc-section-heading" style="margin-bottom:0;">
								<i class="fa-solid fa-compass"></i>
								<span><?php esc_html_e( 'Paket Tour Pilihan Lainnya', 'travel-core' ); ?></span>
							</h2>
							<a href="<?php echo esc_url( $archive_url ); ?>" class="tc-link-arrow">
								<?php esc_html_e( 'Lihat Semua Paket', 'travel-core' ); ?> <i class="fa-solid fa-arrow-right"></i>
							</a>
						</div>

						<div class="tc-grid tc-grid-cols-3">
							<?php
							while ( $related_query->have_posts() ) :
								$related_query->the_post();
								travel_core_render_package_card(
									get_the_ID(),
									array(
										'card_style'    => 'style-2',
										'button_action' => 'both',
									)
								);
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</section>
				<?php endif; ?>

			</article><!-- #post-## -->

			<!-- Vanilla JS Lightbox Modal -->
			<div id="tc_lightbox_modal" class="tc-lightbox-modal" aria-hidden="true" role="dialog">
				<button type="button" class="tc-lightbox-close" data-tc-lightbox-close aria-label="<?php esc_attr_e( 'Tutup Galeri', 'travel-core' ); ?>">&times;</button>
				<button type="button" class="tc-lightbox-nav tc-lightbox-prev" data-tc-lightbox-prev aria-label="<?php esc_attr_e( 'Sebelumnya', 'travel-core' ); ?>"><i class="fa-solid fa-chevron-left"></i></button>
				<div class="tc-lightbox-stage">
					<img id="tc_lightbox_img" src="" alt="" />
					<div id="tc_lightbox_caption" class="tc-lightbox-caption"></div>
				</div>
				<button type="button" class="tc-lightbox-nav tc-lightbox-next" data-tc-lightbox-next aria-label="<?php esc_attr_e( 'Selanjutnya', 'travel-core' ); ?>"><i class="fa-solid fa-chevron-right"></i></button>
			</div>

		<?php endwhile; ?>

	</div><!-- .mw-container -->
</main><!-- #primary -->

<?php
get_footer();
