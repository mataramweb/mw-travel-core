<?php
/**
 * Reusable HTML Card Renderers for Packages and Transport CPTs.
 * Used by Elementor Grid Widgets, Archive Templates, and Related Sections.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a single Tour Package Card (`packages` CPT).
 *
 * @param int   $post_id Post ID.
 * @param array $args    Card display configuration.
 * @return void
 */
function travel_core_render_package_card( $post_id, $args = array() ) {
	$defaults = array(
		'card_style'    => 'style-2', // 'style-1' (Overlay) | 'style-2' (Minimalist) | 'style-3' (Horizontal).
		'button_action' => 'permalink', // 'permalink' | 'whatsapp' | 'both'.
		'button_text'   => __( 'Lihat Detail', 'travel-core' ),
		'wa_text'       => __( 'Booking WA', 'travel-core' ),
		'show_excerpt'  => false,
		'short_price'   => true,
	);

	$settings = wp_parse_args( $args, $defaults );

	$title         = get_the_title( $post_id );
	$permalink     = get_permalink( $post_id );
	$wa_url        = travel_core_get_package_whatsapp_url( $post_id );
	$thumb_url     = get_the_post_thumbnail_url( $post_id, 'large' );
	$harga         = trim( (string) get_post_meta( $post_id, 'harga', true ) );
	$harga_coret   = trim( (string) get_post_meta( $post_id, 'harga_coret', true ) );
	$use_short     = ! empty( $settings['short_price'] ) && function_exists( 'travel_core_format_short_price' );
	$harga_display = ( $use_short && '' !== $harga ) ? travel_core_format_short_price( $harga ) : $harga;
	$coret_display = ( $use_short && '' !== $harga_coret ) ? travel_core_format_short_price( $harga_coret ) : $harga_coret;
	$lokasi        = get_post_meta( $post_id, 'lokasi', true );
	$durasi        = get_post_meta( $post_id, 'durasi', true );
	$min_pax       = get_post_meta( $post_id, 'min_pax', true );
	$badge_label   = get_post_meta( $post_id, 'badge_label', true );

	$terms      = get_the_terms( $post_id, 'tour-categories' );
	$first_term = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? reset( $terms ) : null;
	$term_slugs = array();
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$term_slugs[] = $t->slug;
		}
	}

	// Determine primary CTA URL and icon.
	$is_wa_only  = ( 'whatsapp' === $settings['button_action'] );
	$primary_url = $is_wa_only ? $wa_url : $permalink;
	$target_attr = $is_wa_only ? ' target="_blank" rel="noopener noreferrer"' : '';
	$btn_label   = $is_wa_only ? $settings['wa_text'] : $settings['button_text'];
	$btn_icon    = $is_wa_only ? 'fa-brands fa-whatsapp' : 'fa-solid fa-arrow-right';

	$skin_class = 'tc-pkg-card-' . sanitize_html_class( $settings['card_style'] );
	?>
	<article class="tc-pkg-card <?php echo esc_attr( $skin_class ); ?>" data-categories="<?php echo esc_attr( implode( ' ', $term_slugs ) ); ?>">

		<?php if ( 'style-1' === $settings['card_style'] ) : ?>
			<!-- STYLE 1: MODERN OVERLAY CARD (Legacy Cover Card Replacement) -->
			<div class="tc-pkg-overlay-media">
				<?php if ( $thumb_url ) : ?>
					<?php
					echo wp_get_attachment_image(
						(int) get_post_thumbnail_id( $post_id ),
						'large',
						false,
						array(
							'alt'   => $title,
							'sizes' => '(max-width: 767px) 100vw, (max-width: 1100px) 50vw, 380px',
						)
					);
					?>
				<?php else : ?>
					<div class="tc-media-placeholder"><i class="fa-solid fa-umbrella-beach"></i></div>
				<?php endif; ?>
				<div class="tc-pkg-overlay-gradient"></div>

				<div class="tc-card-top-badges">
					<?php if ( $first_term ) : ?>
						<a href="<?php echo esc_url( get_term_link( $first_term ) ); ?>" class="tc-badge tc-badge-category">
							<i class="fa-solid fa-compass"></i> <?php echo esc_html( $first_term->name ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $badge_label ) ) : ?>
						<span class="tc-badge tc-badge-promo"><?php echo esc_html( $badge_label ); ?></span>
					<?php endif; ?>
				</div>

				<div class="tc-pkg-overlay-content">
					<div class="tc-pkg-meta-inline">
						<?php if ( ! empty( $durasi ) ) : ?>
							<span><i class="fa-regular fa-clock"></i> <?php echo esc_html( $durasi ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $lokasi ) ) : ?>
							<span><i class="fa-solid fa-location-dot"></i> <?php echo esc_html( $lokasi ); ?></span>
						<?php endif; ?>
					</div>

					<h3 class="tc-pkg-title" title="<?php echo esc_attr( $title ); ?>">
						<a href="<?php echo esc_url( $permalink ); ?>" title="<?php echo esc_attr( $title ); ?>"><?php echo esc_html( $title ); ?></a>
					</h3>

					<div class="tc-pkg-overlay-footer">
						<div class="tc-pkg-price-wrap">
							<span class="tc-price-caption"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
							<?php if ( '' !== $harga_coret ) : ?>
								<span class="tc-price-strike" title="<?php echo esc_attr( $harga_coret ); ?>" aria-label="<?php echo esc_attr( $harga_coret ); ?>"><?php echo esc_html( $coret_display ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $harga ) : ?>
								<span class="tc-price-main" title="<?php echo esc_attr( $harga ); ?>" aria-label="<?php echo esc_attr( $harga ); ?>"><?php echo esc_html( $harga_display ); ?></span>
							<?php else : ?>
								<span class="tc-price-main"><?php esc_html_e( 'Hubungi Kami', 'travel-core' ); ?></span>
							<?php endif; ?>
						</div>

						<div class="tc-pkg-actions">
							<a href="<?php echo esc_url( $primary_url ); ?>" class="tc-btn tc-btn-primary tc-btn-sm"<?php echo $target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span><?php echo esc_html( $btn_label ); ?></span>
								<i class="<?php echo esc_attr( $btn_icon ); ?>"></i>
							</a>
							<?php if ( 'both' === $settings['button_action'] ) : ?>
								<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-icon-only" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'Booking via WhatsApp', 'travel-core' ); ?>">
									<i class="fa-brands fa-whatsapp"></i>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>

		<?php else : ?>
			<!-- STYLE 2 (CLEAN MINIMALIST CARD) & STYLE 3 (HORIZONTAL LIST CARD) -->
			<div class="tc-pkg-media">
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-pkg-media-link" aria-label="<?php echo esc_attr( $title ); ?>">
					<?php if ( $thumb_url ) : ?>
						<?php
						echo wp_get_attachment_image(
							(int) get_post_thumbnail_id( $post_id ),
							'large',
							false,
							array(
								'alt'   => $title,
								'sizes' => '(max-width: 767px) 100vw, (max-width: 1100px) 50vw, 380px',
							)
						);
						?>
					<?php else : ?>
						<div class="tc-media-placeholder"><i class="fa-solid fa-umbrella-beach"></i></div>
					<?php endif; ?>
				</a>

				<div class="tc-card-top-badges">
					<?php if ( $first_term ) : ?>
						<a href="<?php echo esc_url( get_term_link( $first_term ) ); ?>" class="tc-badge tc-badge-category">
							<?php echo esc_html( $first_term->name ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $badge_label ) ) : ?>
						<span class="tc-badge tc-badge-promo"><?php echo esc_html( $badge_label ); ?></span>
					<?php endif; ?>
				</div>
			</div>

			<div class="tc-pkg-body">
				<ul class="tc-pkg-specs-list">
					<?php if ( ! empty( $durasi ) ) : ?>
						<li>
							<i class="fa-regular fa-clock"></i>
							<span><?php echo esc_html( $durasi ); ?></span>
						</li>
					<?php endif; ?>
					<?php if ( ! empty( $lokasi ) ) : ?>
						<li>
							<i class="fa-solid fa-location-dot"></i>
							<span><?php echo esc_html( $lokasi ); ?></span>
						</li>
					<?php endif; ?>
					<?php if ( ! empty( $min_pax ) ) : ?>
						<li>
							<i class="fa-solid fa-user-group"></i>
							<span><?php echo esc_html( $min_pax ); ?></span>
						</li>
					<?php endif; ?>
				</ul>

				<h3 class="tc-pkg-title" title="<?php echo esc_attr( $title ); ?>">
					<a href="<?php echo esc_url( $permalink ); ?>" title="<?php echo esc_attr( $title ); ?>"><?php echo esc_html( $title ); ?></a>
				</h3>

				<?php if ( ( ! empty( $settings['show_excerpt'] ) || 'style-3' === $settings['card_style'] ) && has_excerpt( $post_id ) ) : ?>
					<p class="tc-pkg-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post_id ), 18 ) ); ?></p>
				<?php endif; ?>

				<div class="tc-pkg-footer">
					<div class="tc-pkg-price-wrap">
						<span class="tc-price-caption"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
						<?php if ( '' !== $harga_coret ) : ?>
							<span class="tc-price-strike" title="<?php echo esc_attr( $harga_coret ); ?>" aria-label="<?php echo esc_attr( $harga_coret ); ?>"><?php echo esc_html( $coret_display ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $harga ) : ?>
							<span class="tc-price-main" title="<?php echo esc_attr( $harga ); ?>" aria-label="<?php echo esc_attr( $harga ); ?>"><?php echo esc_html( $harga_display ); ?></span>
						<?php else : ?>
							<span class="tc-price-main"><?php esc_html_e( 'Hubungi Kami', 'travel-core' ); ?></span>
						<?php endif; ?>
					</div>

					<div class="tc-pkg-actions">
						<a href="<?php echo esc_url( $primary_url ); ?>" class="tc-btn tc-btn-primary tc-btn-sm"<?php echo $target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<span><?php echo esc_html( $btn_label ); ?></span>
							<i class="<?php echo esc_attr( $btn_icon ); ?>"></i>
						</a>
						<?php if ( 'both' === $settings['button_action'] ) : ?>
							<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-icon-only" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'Booking via WhatsApp', 'travel-core' ); ?>">
								<i class="fa-brands fa-whatsapp"></i>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>

	</article>
	<?php
}

/**
 * Format Transport WYSIWYG `harga` list (`<li>Label : Price</li>`) into a crisp
 * key-value tariff list for the Quick-View popup, falling back to sanitized HTML
 * when custom markup or tables are present.
 *
 * @param string $harga_html Raw WYSIWYG HTML from `harga` meta.
 * @return string Safe HTML markup.
 */
function travel_core_format_transport_price_html( $harga_html ) {
	$raw = trim( (string) $harga_html );
	if ( '' === $raw ) {
		return '';
	}

	if ( false === stripos( $raw, '<table' ) && preg_match_all( '/<li[^>]*>(.*?)<\/li>/is', $raw, $matches ) && ! empty( $matches[1] ) ) {
		$rows       = array();
		$all_paired = true;

		foreach ( $matches[1] as $item_html ) {
			$line = trim( html_entity_decode( wp_strip_all_tags( $item_html ), ENT_QUOTES, 'UTF-8' ) );
			if ( '' === $line ) {
				continue;
			}
			$pos = strpos( $line, ':' );
			if ( false === $pos ) {
				$all_paired = false;
				break;
			}
			$label = trim( substr( $line, 0, $pos ) );
			$val   = trim( substr( $line, $pos + 1 ) );
			if ( '' === $label || '' === $val ) {
				$all_paired = false;
				break;
			}
			$rows[] = array(
				'label' => $label,
				'value' => $val,
			);
		}

		if ( $all_paired && ! empty( $rows ) ) {
			$out = '<ul class="tc-trn-price-list">';
			foreach ( $rows as $row ) {
				$out .= '<li>';
				$out .= '<span class="tc-trn-pr-label">' . esc_html( $row['label'] ) . '</span>';
				$out .= '<strong class="tc-trn-pr-val">' . esc_html( $row['value'] ) . '</strong>';
				$out .= '</li>';
			}
			$out .= '</ul>';
			return $out;
		}
	}

	return wp_kses_post( wpautop( $raw ) );
}

/**
 * Render an inert `<template>` containing the Transport Quick-View & Booking popup markup.
 * Cloned on demand by `travel-core-frontend.js` when a card detail trigger is clicked.
 *
 * @param int   $post_id Transport post ID.
 * @param array $ctx     Normalized card & meta context.
 * @return void
 */
function travel_core_render_transport_popup_template( $post_id, $ctx ) {
	$title           = (string) $ctx['title'];
	$permalink       = (string) $ctx['permalink'];
	$wa_url          = (string) $ctx['wa_url'];
	$thumb_id        = (int) $ctx['thumb_id'];
	$thumb_url       = (string) $ctx['thumb_url'];
	$badge_transport = (string) $ctx['badge_transport'];
	$harga_html      = (string) $ctx['harga_html'];
	$fasilitas_html  = (string) $ctx['fasilitas_html'];
	$start_price     = is_array( $ctx['start_price'] ) ? $ctx['start_price'] : array( 'price' => '', 'unit' => '' );
	$spec_items      = is_array( $ctx['spec_items'] ) ? $ctx['spec_items'] : array();
	$uid             = wp_unique_id( 'tc-trn-modal-' . $post_id . '-' );

	$raw_content  = (string) get_post_field( 'post_content', $post_id );
	$clean_desc   = trim( wp_strip_all_tags( strip_shortcodes( $raw_content ) ) );
	$desc_excerpt = '' !== $clean_desc ? wp_trim_words( $clean_desc, 90, '...' ) : '';
	?>
	<template class="tc-trn-popup-tpl">
		<div class="tc-trn-modal-hero">
			<div class="tc-trn-modal-media">
				<?php if ( $thumb_url ) : ?>
					<?php
					echo wp_get_attachment_image(
						$thumb_id,
						'large',
						false,
						array(
							'alt'     => $title,
							'loading' => 'lazy',
							'sizes'   => '(max-width: 720px) 100vw, 360px',
						)
					);
					?>
				<?php else : ?>
					<div class="tc-media-placeholder"><i class="fa-solid fa-car-side"></i></div>
				<?php endif; ?>

				<?php if ( '' !== $badge_transport ) : ?>
					<span class="tc-badge tc-badge-promo tc-trn-modal-badge">
						<i class="fa-solid fa-bolt"></i> <?php echo esc_html( $badge_transport ); ?>
					</span>
				<?php endif; ?>
			</div>

			<div class="tc-trn-modal-summary">
				<h3 class="tc-trn-modal-title"><?php echo esc_html( $title ); ?></h3>

				<div class="tc-trn-modal-price-box">
					<span class="tc-trn-price-label"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
					<div class="tc-trn-modal-price-row">
						<?php if ( ! empty( $start_price['price'] ) ) : ?>
							<strong class="tc-trn-modal-price-val"><?php echo esc_html( $start_price['price'] ); ?></strong>
							<?php if ( ! empty( $start_price['unit'] ) ) : ?>
								<span class="tc-trn-modal-price-unit"><?php echo esc_html( $start_price['unit'] ); ?></span>
							<?php endif; ?>
						<?php else : ?>
							<strong class="tc-trn-modal-price-val"><?php esc_html_e( 'Hubungi Admin', 'travel-core' ); ?></strong>
						<?php endif; ?>
					</div>
				</div>

				<ul class="tc-trn-modal-trust">
					<li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> <?php esc_html_e( 'Unit bersih, terawat rutin & siap jalan', 'travel-core' ); ?></li>
					<li><i class="fa-solid fa-bolt" aria-hidden="true"></i> <?php esc_html_e( 'Konfirmasi jadwal & ketersediaan cepat via WhatsApp', 'travel-core' ); ?></li>
				</ul>
			</div>
		</div>

		<?php if ( ! empty( $spec_items ) ) : ?>
			<div class="tc-trn-modal-specs-strip">
				<?php foreach ( $spec_items as $spec ) : ?>
					<div class="tc-trn-modal-spec">
						<span class="tc-trn-modal-spec-ico"><i class="<?php echo esc_attr( $spec['icon'] ); ?>" aria-hidden="true"></i></span>
						<div>
							<span><?php echo esc_html( $spec['label'] ); ?></span>
							<strong><?php echo esc_html( $spec['value'] ); ?></strong>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="tc-trn-modal-tabs" data-tc-modal-tabs>
			<div class="tc-trn-modal-tab-bar">
				<div class="tc-trn-modal-tab-nav" role="tablist">
					<button type="button" class="tc-trn-modal-tab is-active" role="tab" aria-selected="true" data-tc-modal-tab="info">
						<i class="fa-solid fa-tags" aria-hidden="true"></i>
						<span><?php esc_html_e( 'Tarif & Fasilitas', 'travel-core' ); ?></span>
					</button>
					<button type="button" class="tc-trn-modal-tab" role="tab" aria-selected="false" data-tc-modal-tab="booking">
						<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
						<span><?php esc_html_e( 'Booking Cepat WA', 'travel-core' ); ?></span>
					</button>
				</div>
			</div>

			<div class="tc-trn-modal-pane is-active" role="tabpanel" data-tc-modal-pane="info">
				<?php if ( '' !== trim( $harga_html ) || '' !== trim( $fasilitas_html ) ) : ?>
					<div class="tc-trn-modal-info-grid">
						<?php if ( '' !== trim( $harga_html ) ) : ?>
							<div class="tc-trn-modal-box tc-trn-modal-box--harga">
								<h4><i class="fa-solid fa-tags" aria-hidden="true"></i> <?php esc_html_e( 'Rincian Tarif Sewa', 'travel-core' ); ?></h4>
								<div class="tc-wysiwyg-Output">
									<?php echo travel_core_format_transport_price_html( $harga_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized inside helper. ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( '' !== trim( $fasilitas_html ) ) : ?>
							<div class="tc-trn-modal-box tc-trn-modal-box--fasilitas">
								<h4><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?php esc_html_e( 'Fasilitas Unit', 'travel-core' ); ?></h4>
								<div class="tc-wysiwyg-Output">
									<?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
				<?php else : ?>
					<p class="tc-muted-note"><?php esc_html_e( 'Hubungi tim kami untuk informasi tarif sewa terbaru, jadwal ketersediaan, serta fasilitas lengkap unit ini.', 'travel-core' ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $desc_excerpt ) : ?>
					<div class="tc-trn-modal-note">
						<h4><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <?php esc_html_e( 'Informasi & Ketentuan', 'travel-core' ); ?></h4>
						<p><?php echo esc_html( $desc_excerpt ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<div class="tc-trn-modal-pane" role="tabpanel" data-tc-modal-pane="booking" hidden>
				<form
					class="tc-booking-wa-form tc-trn-modal-form"
					data-tc-wa-booking-form="transport"
					data-item-title="<?php echo esc_attr( $title ); ?>"
					data-item-url="<?php echo esc_url( $permalink ); ?>"
					data-wa-phone="<?php echo esc_attr( travel_core_format_whatsapp_phone() ); ?>"
				>
					<div class="tc-trn-modal-form-grid">
						<div class="tc-form-group">
							<label for="<?php echo esc_attr( $uid . '-name' ); ?>"><i class="fa-regular fa-user" aria-hidden="true"></i> <?php esc_html_e( 'Nama Penyewa', 'travel-core' ); ?></label>
							<input type="text" id="<?php echo esc_attr( $uid . '-name' ); ?>" name="customer_name" class="tc-form-input" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap', 'travel-core' ); ?>" required />
						</div>

						<div class="tc-form-group">
							<label for="<?php echo esc_attr( $uid . '-service' ); ?>"><i class="fa-solid fa-id-card" aria-hidden="true"></i> <?php esc_html_e( 'Pilihan Layanan', 'travel-core' ); ?></label>
							<select id="<?php echo esc_attr( $uid . '-service' ); ?>" name="service_type" class="tc-form-input">
								<option value="Dengan Sopir + BBM"><?php esc_html_e( 'Dengan Sopir + BBM (All-In)', 'travel-core' ); ?></option>
								<option value="Dengan Sopir (Tanpa BBM)"><?php esc_html_e( 'Dengan Sopir (Tanpa BBM)', 'travel-core' ); ?></option>
								<option value="Lepas Kunci (Self Drive)"><?php esc_html_e( 'Lepas Kunci (Self Drive)', 'travel-core' ); ?></option>
								<option value="Antar / Jemput Bandara (Drop Off)"><?php esc_html_e( 'Antar / Jemput Bandara (Drop Off)', 'travel-core' ); ?></option>
							</select>
						</div>

						<div class="tc-form-group">
							<label for="<?php echo esc_attr( $uid . '-date' ); ?>"><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?php esc_html_e( 'Tanggal Mulai Sewa', 'travel-core' ); ?></label>
							<input type="date" id="<?php echo esc_attr( $uid . '-date' ); ?>" name="rental_date" class="tc-form-input" required />
						</div>

						<div class="tc-form-group">
							<label for="<?php echo esc_attr( $uid . '-days' ); ?>"><i class="fa-regular fa-clock" aria-hidden="true"></i> <?php esc_html_e( 'Durasi (Hari)', 'travel-core' ); ?></label>
							<input type="number" id="<?php echo esc_attr( $uid . '-days' ); ?>" name="rental_days" min="1" value="1" class="tc-form-input" required />
						</div>

						<div class="tc-form-group tc-trn-modal-field-full">
							<label for="<?php echo esc_attr( $uid . '-pickup' ); ?>"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php esc_html_e( 'Lokasi Jemput / Antar', 'travel-core' ); ?></label>
							<input type="text" id="<?php echo esc_attr( $uid . '-pickup' ); ?>" name="pickup_location" class="tc-form-input" placeholder="<?php esc_attr_e( 'Contoh: Bandara / Hotel Mataram', 'travel-core' ); ?>" />
						</div>

						<div class="tc-form-group tc-trn-modal-field-full">
							<label for="<?php echo esc_attr( $uid . '-notes' ); ?>"><i class="fa-regular fa-comment-dots" aria-hidden="true"></i> <?php esc_html_e( 'Catatan Tambahan (Opsional)', 'travel-core' ); ?></label>
							<textarea id="<?php echo esc_attr( $uid . '-notes' ); ?>" name="notes" rows="2" class="tc-form-input" placeholder="<?php esc_attr_e( 'Jam tiba, rute tujuan, atau permintaan khusus...', 'travel-core' ); ?>"></textarea>
						</div>
					</div>

					<button type="submit" class="tc-btn tc-btn-wa tc-btn-block">
						<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
						<span><?php esc_html_e( 'Kirim Pesanan via WhatsApp', 'travel-core' ); ?></span>
					</button>
				</form>
			</div>
		</div>

		<div class="tc-trn-modal-footer">
			<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline tc-btn-sm">
				<span><?php esc_html_e( 'Halaman Detail Penuh', 'travel-core' ); ?></span>
				<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
			</a>
			<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-sm" target="_blank" rel="noopener noreferrer">
				<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
				<span><?php esc_html_e( 'Sewa via WhatsApp', 'travel-core' ); ?></span>
			</a>
		</div>
	</template>
	<?php
}

/**
 * Render a single Transport / Car Rental Card (`transport` CPT).
 *
 * @param int   $post_id Post ID.
 * @param array $args    Card display configuration.
 * @return void
 */
function travel_core_render_transport_card( $post_id, $args = array() ) {
	$defaults = array(
		'card_style'           => 'style-1', // 'style-1'..'style-7'.
		'open_first_accordion' => false,
		'wa_text'              => __( 'Sewa via WhatsApp', 'travel-core' ),
		'detail_text'          => __( 'Detail Unit', 'travel-core' ),
		'show_detail_btn'      => true,
		'detail_action'        => 'auto', // 'auto' | 'popup' | 'permalink'.
		'short_price'          => true,
	);

	$settings = wp_parse_args( $args, $defaults );

	$allowed_styles = function_exists( 'travel_core_get_transport_card_styles' )
		? travel_core_get_transport_card_styles()
		: array( 'style-1', 'style-2', 'style-3', 'style-4', 'style-5', 'style-6', 'style-7' );

	$card_style = sanitize_key( (string) $settings['card_style'] );
	if ( ! in_array( $card_style, $allowed_styles, true ) ) {
		$card_style = 'style-1';
	}
	$settings['card_style'] = $card_style;

	$detail_action = sanitize_key( (string) $settings['detail_action'] );
	if ( ! in_array( $detail_action, array( 'auto', 'popup', 'permalink' ), true ) ) {
		$detail_action = 'auto';
	}

	$is_popup_default = function_exists( 'travel_core_is_popup_transport_style' )
		? travel_core_is_popup_transport_style( $card_style )
		: in_array( $card_style, array( 'style-4', 'style-5', 'style-6', 'style-7' ), true );

	$use_popup  = ( 'popup' === $detail_action ) || ( 'auto' === $detail_action && $is_popup_default );
	$popup_attr = $use_popup ? ' data-tc-trn-popup-trigger="1"' : '';

	$post_id         = absint( $post_id );
	$title           = get_the_title( $post_id );
	$permalink       = get_permalink( $post_id );
	$wa_url          = travel_core_get_transport_whatsapp_url( $post_id );
	$thumb_id        = (int) get_post_thumbnail_id( $post_id );
	$thumb_url       = get_the_post_thumbnail_url( $post_id, 'large' );
	$seat            = get_post_meta( $post_id, 'seat', true );
	$cc              = get_post_meta( $post_id, 'cc', true );
	$mtat            = get_post_meta( $post_id, 'mtat', true );
	$bagasi          = get_post_meta( $post_id, 'bagasi', true );
	$bbm             = get_post_meta( $post_id, 'bbm', true );
	$badge_transport = get_post_meta( $post_id, 'badge_transport', true );
	$harga_html      = get_post_meta( $post_id, 'harga', true );
	$fasilitas_html  = get_post_meta( $post_id, 'fasilitas', true );
	$start_price     = travel_core_get_transport_start_price( $post_id );
	$start_price_raw = isset( $start_price['price'] ) ? trim( (string) $start_price['price'] ) : '';
	$use_short_price = ! empty( $settings['short_price'] ) && function_exists( 'travel_core_format_short_price' );
	$start_price_dsp = ( $use_short_price && '' !== $start_price_raw ) ? travel_core_format_short_price( $start_price_raw ) : $start_price_raw;

	$spec_items = array();
	if ( ! empty( $seat ) ) {
		$spec_items[] = array( 'key' => 'seat', 'icon' => 'fa-solid fa-users', 'label' => __( 'Seat', 'travel-core' ), 'value' => $seat );
	}
	if ( ! empty( $mtat ) ) {
		$spec_items[] = array( 'key' => 'mtat', 'icon' => 'fa-solid fa-gears', 'label' => __( 'Transmisi', 'travel-core' ), 'value' => $mtat );
	}
	if ( ! empty( $cc ) ) {
		$spec_items[] = array( 'key' => 'cc', 'icon' => 'fa-solid fa-gauge-high', 'label' => __( 'Mesin', 'travel-core' ), 'value' => $cc );
	}
	if ( ! empty( $bagasi ) ) {
		$spec_items[] = array( 'key' => 'bagasi', 'icon' => 'fa-solid fa-suitcase-rolling', 'label' => __( 'Bagasi', 'travel-core' ), 'value' => $bagasi );
	}
	if ( ! empty( $bbm ) ) {
		$spec_items[] = array( 'key' => 'bbm', 'icon' => 'fa-solid fa-gas-pump', 'label' => __( 'BBM / Layanan', 'travel-core' ), 'value' => $bbm );
	}

	$skin_class = 'tc-trn-card-' . sanitize_html_class( $card_style );
	$uid        = wp_unique_id( 'tc-trn-' . $post_id . '-' );

	$popup_ctx = array(
		'title'           => $title,
		'permalink'       => $permalink,
		'wa_url'          => $wa_url,
		'thumb_id'        => $thumb_id,
		'thumb_url'       => $thumb_url ? $thumb_url : '',
		'badge_transport' => (string) $badge_transport,
		'harga_html'      => (string) $harga_html,
		'fasilitas_html'  => (string) $fasilitas_html,
		'start_price'     => $start_price,
		'spec_items'      => $spec_items,
	);
	?>
	<article class="tc-trn-card <?php echo esc_attr( $skin_class ); ?>">
		<?php if ( in_array( $card_style, array( 'style-1', 'style-2', 'style-3' ), true ) ) : ?>
			<div class="tc-trn-media">
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-trn-media-link" aria-label="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php if ( $thumb_url ) : ?>
						<?php
						echo wp_get_attachment_image(
							$thumb_id,
							'large',
							false,
							array(
								'alt'   => $title,
								'sizes' => '(max-width: 767px) 100vw, (max-width: 1100px) 50vw, 380px',
							)
						);
						?>
					<?php else : ?>
						<div class="tc-media-placeholder"><i class="fa-solid fa-car-side"></i></div>
					<?php endif; ?>
				</a>

				<?php if ( ! empty( $badge_transport ) ) : ?>
					<div class="tc-card-top-badges">
						<span class="tc-badge tc-badge-promo">
							<i class="fa-solid fa-bolt"></i> <?php echo esc_html( $badge_transport ); ?>
						</span>
					</div>
				<?php endif; ?>
			</div>

			<div class="tc-trn-body">
				<h3 class="tc-trn-title" title="<?php echo esc_attr( $title ); ?>">
					<a href="<?php echo esc_url( $permalink ); ?>" title="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $title ); ?></a>
				</h3>

				<!-- Core Specification Icon Bar (Legacy Keys: seat, cc, mtat + Extended: bagasi, bbm) -->
				<div class="tc-trn-specs-bar">
					<?php if ( ! empty( $seat ) ) : ?>
						<div class="tc-trn-spec-pill" title="<?php esc_attr_e( 'Kapasitas Seat', 'travel-core' ); ?>">
							<i class="fa-solid fa-users"></i>
							<span><?php echo esc_html( $seat ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $cc ) ) : ?>
						<div class="tc-trn-spec-pill" title="<?php esc_attr_e( 'Kapasitas Mesin (CC)', 'travel-core' ); ?>">
							<i class="fa-solid fa-gauge-high"></i>
							<span><?php echo esc_html( $cc ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $mtat ) ) : ?>
						<div class="tc-trn-spec-pill" title="<?php esc_attr_e( 'Transmisi', 'travel-core' ); ?>">
							<i class="fa-solid fa-gears"></i>
							<span><?php echo esc_html( $mtat ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $bagasi ) ) : ?>
						<div class="tc-trn-spec-pill" title="<?php esc_attr_e( 'Bagasi', 'travel-core' ); ?>">
							<i class="fa-solid fa-suitcase-rolling"></i>
							<span><?php echo esc_html( $bagasi ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $bbm ) ) : ?>
						<div class="tc-trn-spec-pill" title="<?php esc_attr_e( 'Layanan / BBM', 'travel-core' ); ?>">
							<i class="fa-solid fa-gas-pump"></i>
							<span><?php echo esc_html( $bbm ); ?></span>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $start_price['price'] ) ) : ?>
					<div class="tc-trn-start-price">
						<span class="tc-trn-price-label"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
						<div class="tc-trn-price-amount">
							<strong class="tc-trn-price-value" title="<?php echo esc_attr( $start_price_raw ); ?>" aria-label="<?php echo esc_attr( $start_price_raw ); ?>"><?php echo esc_html( $start_price_dsp ); ?></strong>
							<?php if ( ! empty( $start_price['unit'] ) ) : ?>
								<span class="tc-trn-price-unit"><?php echo esc_html( $start_price['unit'] ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( 'style-1' === $card_style ) : ?>
					<!-- STYLE 1: INTERACTIVE ACCORDION SPEC CARD (Replaces Legacy UAEL FAQ Widget) -->
					<div class="tc-trn-accordion-group" data-tc-accordion>
						<?php if ( ! empty( $harga_html ) ) : ?>
							<div class="tc-accordion-item <?php echo ! empty( $settings['open_first_accordion'] ) ? 'is-open' : ''; ?>">
								<button
									type="button"
									class="tc-accordion-trigger"
									data-tc-accordion-trigger
									aria-expanded="<?php echo ! empty( $settings['open_first_accordion'] ) ? 'true' : 'false'; ?>"
								>
									<span class="tc-accordion-title">
										<i class="fa-solid fa-tags"></i>
										<?php esc_html_e( 'Detail Harga Sewa', 'travel-core' ); ?>
									</span>
									<i class="fa-solid fa-chevron-down tc-accordion-arrow"></i>
								</button>
								<div class="tc-accordion-content" <?php echo ! empty( $settings['open_first_accordion'] ) ? 'style="display:block;"' : ''; ?>>
									<div class="tc-wysiwyg-Output">
										<?php echo wp_kses_post( wpautop( $harga_html ) ); ?>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $fasilitas_html ) ) : ?>
							<div class="tc-accordion-item">
								<button
									type="button"
									class="tc-accordion-trigger"
									data-tc-accordion-trigger
									aria-expanded="false"
								>
									<span class="tc-accordion-title">
										<i class="fa-solid fa-circle-check"></i>
										<?php esc_html_e( 'Fasilitas Unit', 'travel-core' ); ?>
									</span>
									<i class="fa-solid fa-chevron-down tc-accordion-arrow"></i>
								</button>
								<div class="tc-accordion-content">
									<div class="tc-wysiwyg-Output">
										<?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?>
									</div>
								</div>
							</div>
						<?php endif; ?>
					</div>

				<?php elseif ( 'style-2' === $card_style ) : ?>
					<!-- STYLE 2: TABBED SHOWROOM CARD -->
					<div class="tc-trn-tabs-wrap" data-tc-card-tabs>
						<div class="tc-trn-tab-nav" role="tablist">
							<button type="button" class="tc-trn-tab-btn is-active" data-tc-card-tab="<?php echo esc_attr( $uid . '-harga' ); ?>">
								<i class="fa-solid fa-tags"></i> <?php esc_html_e( 'Harga Sewa', 'travel-core' ); ?>
							</button>
							<button type="button" class="tc-trn-tab-btn" data-tc-card-tab="<?php echo esc_attr( $uid . '-fasilitas' ); ?>">
								<i class="fa-solid fa-shield-halved"></i> <?php esc_html_e( 'Fasilitas', 'travel-core' ); ?>
							</button>
						</div>
						<div class="tc-trn-tab-panels">
							<div id="<?php echo esc_attr( $uid . '-harga' ); ?>" class="tc-trn-tab-pane is-active">
								<?php if ( ! empty( $harga_html ) ) : ?>
									<div class="tc-wysiwyg-Output"><?php echo wp_kses_post( wpautop( $harga_html ) ); ?></div>
								<?php else : ?>
									<p class="tc-muted-note"><?php esc_html_e( 'Hubungi kami untuk info harga terbaru.', 'travel-core' ); ?></p>
								<?php endif; ?>
							</div>
							<div id="<?php echo esc_attr( $uid . '-fasilitas' ); ?>" class="tc-trn-tab-pane">
								<?php if ( ! empty( $fasilitas_html ) ) : ?>
									<div class="tc-wysiwyg-Output"><?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?></div>
								<?php else : ?>
									<p class="tc-muted-note"><?php esc_html_e( 'Unit bersih, AC dingin, dan terawat.', 'travel-core' ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					</div>

				<?php else : ?>
					<!-- STYLE 3: DIRECT PRICING CARD -->
					<div class="tc-trn-direct-pricing">
						<?php if ( ! empty( $harga_html ) ) : ?>
							<div class="tc-direct-section">
								<span class="tc-direct-heading"><i class="fa-solid fa-tags"></i> <?php esc_html_e( 'Tarif Sewa:', 'travel-core' ); ?></span>
								<div class="tc-wysiwyg-Output"><?php echo wp_kses_post( wpautop( $harga_html ) ); ?></div>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $fasilitas_html ) ) : ?>
							<div class="tc-direct-section tc-mt-10">
								<span class="tc-direct-heading"><i class="fa-solid fa-circle-check"></i> <?php esc_html_e( 'Fasilitas:', 'travel-core' ); ?></span>
								<div class="tc-wysiwyg-Output"><?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?></div>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="tc-trn-footer">
					<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-block" target="_blank" rel="noopener noreferrer">
						<i class="fa-brands fa-whatsapp"></i>
						<span><?php echo esc_html( $settings['wa_text'] ); ?></span>
					</a>
					<?php if ( ! empty( $settings['show_detail_btn'] ) ) : ?>
						<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline tc-btn-sm"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<span><?php echo esc_html( $settings['detail_text'] ); ?></span>
							<i class="fa-solid fa-arrow-right"></i>
						</a>
					<?php endif; ?>
				</div>
			</div>

		<?php elseif ( 'style-4' === $card_style ) : ?>
			<!-- STYLE 4: SIMPLE CLEAN + POPUP DETAIL -->
			<div class="tc-trn-media">
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-trn-media-link" aria-label="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php if ( $thumb_url ) : ?>
						<?php
						echo wp_get_attachment_image(
							$thumb_id,
							'large',
							false,
							array(
								'alt'   => $title,
								'sizes' => '(max-width: 767px) 100vw, (max-width: 1100px) 50vw, 380px',
							)
						);
						?>
					<?php else : ?>
						<div class="tc-media-placeholder"><i class="fa-solid fa-car-side"></i></div>
					<?php endif; ?>
				</a>

				<?php if ( ! empty( $badge_transport ) ) : ?>
					<div class="tc-card-top-badges">
						<span class="tc-badge tc-badge-promo">
							<i class="fa-solid fa-bolt"></i> <?php echo esc_html( $badge_transport ); ?>
						</span>
					</div>
				<?php endif; ?>
			</div>

			<div class="tc-trn-body">
				<h3 class="tc-trn-title" title="<?php echo esc_attr( $title ); ?>">
					<a href="<?php echo esc_url( $permalink ); ?>" title="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $title ); ?></a>
				</h3>

				<?php $core_specs = array_slice( $spec_items, 0, 3 ); ?>
				<?php if ( ! empty( $core_specs ) ) : ?>
					<div class="tc-trn-specs-inline">
						<?php foreach ( $core_specs as $spec ) : ?>
							<span class="tc-trn-spec-inline-item">
								<i class="<?php echo esc_attr( $spec['icon'] ); ?>" aria-hidden="true"></i>
								<span><?php echo esc_html( $spec['value'] ); ?></span>
							</span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="tc-trn-s4-footer">
					<div class="tc-trn-s4-price-row">
						<span class="tc-trn-price-label"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
						<div class="tc-trn-price-amount">
							<?php if ( ! empty( $start_price['price'] ) ) : ?>
								<strong class="tc-trn-price-value" title="<?php echo esc_attr( $start_price_raw ); ?>" aria-label="<?php echo esc_attr( $start_price_raw ); ?>"><?php echo esc_html( $start_price_dsp ); ?></strong>
								<?php if ( ! empty( $start_price['unit'] ) ) : ?>
									<span class="tc-trn-price-unit"><?php echo esc_html( $start_price['unit'] ); ?></span>
								<?php endif; ?>
							<?php else : ?>
								<strong class="tc-trn-price-value"><?php esc_html_e( 'Hubungi Kami', 'travel-core' ); ?></strong>
							<?php endif; ?>
						</div>
					</div>

					<div class="tc-trn-s4-actions <?php echo empty( $settings['show_detail_btn'] ) ? 'is-single' : ''; ?>">
						<?php if ( ! empty( $settings['show_detail_btn'] ) ) : ?>
							<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline tc-btn-sm"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<i class="<?php echo $use_popup ? 'fa-regular fa-eye' : 'fa-solid fa-arrow-right'; ?>" aria-hidden="true"></i>
								<span><?php echo esc_html( $settings['detail_text'] ); ?></span>
							</a>
						<?php endif; ?>
						<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-sm" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( $settings['wa_text'] ); ?>">
							<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
							<span><?php echo ! empty( $settings['show_detail_btn'] ) ? esc_html__( 'Sewa WA', 'travel-core' ) : esc_html( $settings['wa_text'] ); ?></span>
						</a>
					</div>
				</div>
			</div>

		<?php elseif ( 'style-5' === $card_style ) : ?>
			<!-- STYLE 5: COMPACT QUICK-VIEW + POPUP DETAIL -->
			<div class="tc-trn-media tc-trn-media-compact">
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-trn-media-link" aria-label="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php if ( $thumb_url ) : ?>
						<?php
						echo wp_get_attachment_image(
							$thumb_id,
							'large',
							false,
							array(
								'alt'   => $title,
								'sizes' => '(max-width: 767px) 100vw, (max-width: 1100px) 50vw, 320px',
							)
						);
						?>
					<?php else : ?>
						<div class="tc-media-placeholder"><i class="fa-solid fa-car-side"></i></div>
					<?php endif; ?>
				</a>

				<?php if ( ! empty( $badge_transport ) ) : ?>
					<div class="tc-card-top-badges">
						<span class="tc-badge tc-badge-promo">
							<i class="fa-solid fa-bolt"></i> <?php echo esc_html( $badge_transport ); ?>
						</span>
					</div>
				<?php endif; ?>

				<?php if ( $use_popup ) : ?>
					<a href="<?php echo esc_url( $permalink ); ?>" class="tc-trn-qv-icon" data-tc-trn-popup-trigger="1" title="<?php esc_attr_e( 'Lihat Tarif & Spesifikasi', 'travel-core' ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Quick view %s', 'travel-core' ), $title ) ); ?>">
						<i class="fa-regular fa-eye" aria-hidden="true"></i>
					</a>
				<?php endif; ?>
			</div>

			<div class="tc-trn-body tc-trn-body-compact">
				<h3 class="tc-trn-title" title="<?php echo esc_attr( $title ); ?>">
					<a href="<?php echo esc_url( $permalink ); ?>" title="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $title ); ?></a>
				</h3>

				<?php
				$micro_parts = array();
				foreach ( array_slice( $spec_items, 0, 3 ) as $spec ) {
					$micro_parts[] = $spec['value'];
				}
				?>
				<?php if ( ! empty( $micro_parts ) ) : ?>
					<p class="tc-trn-s5-meta"><?php echo esc_html( implode( ' • ', $micro_parts ) ); ?></p>
				<?php endif; ?>

				<div class="tc-trn-s5-price">
					<?php if ( ! empty( $start_price['price'] ) ) : ?>
						<strong class="tc-trn-price-value" title="<?php echo esc_attr( $start_price_raw ); ?>" aria-label="<?php echo esc_attr( $start_price_raw ); ?>"><?php echo esc_html( $start_price_dsp ); ?></strong>
						<?php if ( ! empty( $start_price['unit'] ) ) : ?>
							<span class="tc-trn-price-unit"><?php echo esc_html( $start_price['unit'] ); ?></span>
						<?php endif; ?>
					<?php else : ?>
						<strong class="tc-trn-price-value"><?php esc_html_e( 'Hubungi Kami', 'travel-core' ); ?></strong>
					<?php endif; ?>
				</div>

				<div class="tc-trn-s5-actions">
					<?php if ( ! empty( $settings['show_detail_btn'] ) ) : ?>
						<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-soft-primary tc-btn-sm tc-trn-s5-detail"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<i class="<?php echo $use_popup ? 'fa-regular fa-eye' : 'fa-solid fa-arrow-right'; ?>" aria-hidden="true"></i>
							<span><?php echo esc_html( $settings['detail_text'] ); ?></span>
						</a>
						<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-icon-only" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( $settings['wa_text'] ); ?>" aria-label="<?php echo esc_attr( $settings['wa_text'] ); ?>">
							<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-sm tc-btn-block" target="_blank" rel="noopener noreferrer">
							<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
							<span><?php echo esc_html( $settings['wa_text'] ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			</div>

		<?php elseif ( 'style-6' === $card_style ) : ?>
			<!-- STYLE 6: DAFTAR HORIZONTAL OTA + POPUP DETAIL -->
			<?php
			$perk_line = '';
			if ( '' !== trim( (string) $fasilitas_html ) ) {
				$norm  = preg_replace( '/<\/(li|p|div|tr)>|<br\s*\/?>/i', "\n", (string) $fasilitas_html );
				$lines = preg_split( '/\r\n|\r|\n/', wp_strip_all_tags( (string) $norm ) );
				foreach ( (array) $lines as $line ) {
					$line = trim( html_entity_decode( (string) $line, ENT_QUOTES, 'UTF-8' ) );
					if ( '' !== $line ) {
						$perk_line = wp_trim_words( $line, 11, '...' );
						break;
					}
				}
			}
			if ( '' === $perk_line && ! empty( $bbm ) ) {
				$perk_line = (string) $bbm;
			}
			?>
			<div class="tc-trn-s6-inner">
				<div class="tc-trn-s6-media">
					<a href="<?php echo esc_url( $permalink ); ?>" class="tc-trn-media-link" aria-label="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php if ( $thumb_url ) : ?>
							<?php
							echo wp_get_attachment_image(
								$thumb_id,
								'large',
								false,
								array(
									'alt'   => $title,
									'sizes' => '(max-width: 767px) 100vw, 320px',
								)
							);
							?>
						<?php else : ?>
							<div class="tc-media-placeholder"><i class="fa-solid fa-car-side"></i></div>
						<?php endif; ?>
					</a>

					<?php if ( ! empty( $badge_transport ) ) : ?>
						<div class="tc-card-top-badges">
							<span class="tc-badge tc-badge-promo">
								<i class="fa-solid fa-bolt"></i> <?php echo esc_html( $badge_transport ); ?>
							</span>
						</div>
					<?php endif; ?>
				</div>

				<div class="tc-trn-s6-main">
					<h3 class="tc-trn-title" title="<?php echo esc_attr( $title ); ?>">
						<a href="<?php echo esc_url( $permalink ); ?>" title="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $title ); ?></a>
					</h3>

					<?php $s6_specs = array_slice( $spec_items, 0, 4 ); ?>
					<?php if ( ! empty( $s6_specs ) ) : ?>
						<div class="tc-trn-s6-specs">
							<?php foreach ( $s6_specs as $spec ) : ?>
								<span class="tc-trn-spec-pill">
									<i class="<?php echo esc_attr( $spec['icon'] ); ?>" aria-hidden="true"></i>
									<span><?php echo esc_html( $spec['value'] ); ?></span>
								</span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $perk_line ) : ?>
						<p class="tc-trn-s6-perk">
							<i class="fa-solid fa-circle-check" aria-hidden="true"></i>
							<span><?php echo esc_html( $perk_line ); ?></span>
						</p>
					<?php endif; ?>
				</div>

				<div class="tc-trn-s6-aside">
					<div class="tc-trn-s6-price">
						<span class="tc-trn-price-label"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
						<div class="tc-trn-price-amount">
							<?php if ( ! empty( $start_price['price'] ) ) : ?>
								<strong class="tc-trn-price-value" title="<?php echo esc_attr( $start_price_raw ); ?>" aria-label="<?php echo esc_attr( $start_price_raw ); ?>"><?php echo esc_html( $start_price_dsp ); ?></strong>
								<?php if ( ! empty( $start_price['unit'] ) ) : ?>
									<span class="tc-trn-price-unit"><?php echo esc_html( $start_price['unit'] ); ?></span>
								<?php endif; ?>
							<?php else : ?>
								<strong class="tc-trn-price-value"><?php esc_html_e( 'Hubungi Kami', 'travel-core' ); ?></strong>
							<?php endif; ?>
						</div>
					</div>

					<div class="tc-trn-s6-actions">
						<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-sm tc-btn-block" target="_blank" rel="noopener noreferrer">
							<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
							<span><?php echo esc_html( $settings['wa_text'] ); ?></span>
						</a>
						<?php if ( ! empty( $settings['show_detail_btn'] ) ) : ?>
							<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline tc-btn-sm tc-btn-block"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<i class="<?php echo $use_popup ? 'fa-regular fa-eye' : 'fa-solid fa-arrow-right'; ?>" aria-hidden="true"></i>
								<span><?php echo esc_html( $settings['detail_text'] ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>

		<?php else : ?>
			<!-- STYLE 7: VISUAL OVERLAY + POPUP DETAIL -->
			<?php
			$overlay_submeta = array();
			if ( ! empty( $mtat ) ) {
				$overlay_submeta[] = $mtat;
			}
			if ( ! empty( $cc ) ) {
				$overlay_submeta[] = $cc;
			}
			?>
			<div class="tc-trn-overlay-media">
				<?php if ( $thumb_url ) : ?>
					<?php
					echo wp_get_attachment_image(
						$thumb_id,
						'large',
						false,
						array(
							'alt'   => $title,
							'sizes' => '(max-width: 767px) 100vw, (max-width: 1100px) 50vw, 380px',
						)
					);
					?>
				<?php else : ?>
					<div class="tc-media-placeholder"><i class="fa-solid fa-car-side"></i></div>
				<?php endif; ?>
				<div class="tc-trn-overlay-gradient"></div>
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-trn-overlay-bg-link" aria-label="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>></a>

				<div class="tc-card-top-badges">
					<?php if ( ! empty( $badge_transport ) ) : ?>
						<span class="tc-badge tc-badge-promo">
							<i class="fa-solid fa-bolt"></i> <?php echo esc_html( $badge_transport ); ?>
						</span>
					<?php endif; ?>

					<?php if ( ! empty( $seat ) ) : ?>
						<span class="tc-trn-overlay-spec-pill">
							<i class="fa-solid fa-users" aria-hidden="true"></i>
							<span><?php echo esc_html( $seat ); ?></span>
						</span>
					<?php endif; ?>
				</div>

				<div class="tc-trn-overlay-content">
					<h3 class="tc-trn-title" title="<?php echo esc_attr( $title ); ?>">
						<a href="<?php echo esc_url( $permalink ); ?>" title="<?php echo esc_attr( $title ); ?>"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $title ); ?></a>
					</h3>

					<?php if ( ! empty( $overlay_submeta ) ) : ?>
						<p class="tc-trn-overlay-meta"><?php echo esc_html( implode( ' • ', $overlay_submeta ) ); ?></p>
					<?php endif; ?>

					<div class="tc-trn-overlay-price-row">
						<?php if ( ! empty( $start_price['price'] ) ) : ?>
							<strong class="tc-trn-price-value" title="<?php echo esc_attr( $start_price_raw ); ?>" aria-label="<?php echo esc_attr( $start_price_raw ); ?>"><?php echo esc_html( $start_price_dsp ); ?></strong>
							<?php if ( ! empty( $start_price['unit'] ) ) : ?>
								<span class="tc-trn-price-unit"><?php echo esc_html( $start_price['unit'] ); ?></span>
							<?php endif; ?>
						<?php else : ?>
							<strong class="tc-trn-price-value"><?php esc_html_e( 'Tanya Tarif', 'travel-core' ); ?></strong>
						<?php endif; ?>
					</div>

					<div class="tc-trn-overlay-actions <?php echo empty( $settings['show_detail_btn'] ) ? 'is-single' : ''; ?>">
						<?php if ( ! empty( $settings['show_detail_btn'] ) ) : ?>
							<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-overlay-detail tc-btn-sm"<?php echo $popup_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<i class="<?php echo $use_popup ? 'fa-regular fa-eye' : 'fa-solid fa-arrow-right'; ?>" aria-hidden="true"></i>
								<span><?php echo esc_html( $settings['detail_text'] ); ?></span>
							</a>
							<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-icon-only" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( $settings['wa_text'] ); ?>" aria-label="<?php echo esc_attr( $settings['wa_text'] ); ?>">
								<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
							</a>
						<?php else : ?>
							<a href="<?php echo esc_url( $wa_url ); ?>" class="tc-btn tc-btn-wa tc-btn-sm tc-btn-block" target="_blank" rel="noopener noreferrer">
								<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
								<span><?php echo esc_html( $settings['wa_text'] ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php
		if ( $use_popup ) {
			travel_core_render_transport_popup_template( $post_id, $popup_ctx );
		}
		?>
	</article>
	<?php
}
