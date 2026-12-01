<?php
/**
 * Reusable HTML Card Renderers for `fastboat` Custom Post Type.
 * Supports 5 distinct card skins for Elementor Free widgets and archive templates.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a single Fastboat Card (`fastboat` CPT).
 *
 * @param int   $post_id Post ID.
 * @param array $args    Display configuration.
 */
function travel_core_render_fastboat_card( $post_id, $args = array() ) {
	$defaults = array(
		'card_style'        => 'style-1', // style-1..style-5.
		'show_description'  => true,
		'show_specs'        => true,
		'show_price'        => true,
		'short_price'       => true,
		'show_detail_btn'   => true,
		'detail_text'       => __( 'Detail Kapal', 'travel-core' ),
		'wa_text'           => __( 'Booking WA', 'travel-core' ),
		'desc_word_limit'   => 24,
	);

	$s = wp_parse_args( $args, $defaults );

	$title           = get_the_title( $post_id );
	$permalink       = get_permalink( $post_id );
	$wa_url          = travel_core_get_fastboat_whatsapp_url( $post_id );
	$thumb_id        = (int) get_post_thumbnail_id( $post_id );
	$thumb_url       = $thumb_id ? get_the_post_thumbnail_url( $post_id, 'large' ) : '';

	$operator        = trim( (string) get_post_meta( $post_id, 'fb_operator', true ) );
	$harga_mulai     = trim( (string) get_post_meta( $post_id, 'fb_harga_mulai', true ) );
	$harga_pp        = trim( (string) get_post_meta( $post_id, 'fb_harga_pp', true ) );
	$use_short       = ! empty( $s['short_price'] ) && function_exists( 'travel_core_format_short_price' );
	$harga_display   = ( $use_short && '' !== $harga_mulai ) ? travel_core_format_short_price( $harga_mulai ) : $harga_mulai;
	$harga_pp_disp   = ( $use_short && '' !== $harga_pp ) ? travel_core_format_short_price( $harga_pp ) : $harga_pp;
	$badge           = trim( (string) get_post_meta( $post_id, 'fb_badge', true ) );
	$rute_ringkas    = trim( (string) get_post_meta( $post_id, 'fb_rute_ringkas', true ) );
	$durasi          = trim( (string) get_post_meta( $post_id, 'fb_durasi', true ) );
	$kapasitas       = trim( (string) get_post_meta( $post_id, 'fb_kapasitas', true ) );
	$mesin           = trim( (string) get_post_meta( $post_id, 'fb_mesin', true ) );
	$kecepatan       = trim( (string) get_post_meta( $post_id, 'fb_kecepatan', true ) );
	$fasilitas_html  = trim( (string) get_post_meta( $post_id, 'fb_fasilitas', true ) );

	$short_desc = travel_core_get_fastboat_excerpt( $post_id, absint( $s['desc_word_limit'] ) );
	$all_specs  = travel_core_get_fastboat_specs( $post_id );

	$terms      = get_the_terms( $post_id, 'fastboat-routes' );
	$first_term = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? reset( $terms ) : null;
	$term_slugs = array();
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$term_slugs[] = $t->slug;
		}
	}

	$route_label = '' !== $rute_ringkas ? $rute_ringkas : ( $first_term ? $first_term->name : '' );
	$style_slug  = in_array( $s['card_style'], travel_core_get_fastboat_card_styles(), true ) ? $s['card_style'] : 'style-1';
	$skin_class  = 'tc-fb-card-' . sanitize_html_class( $style_slug );
	$uid         = 'fb-' . $post_id . '-' . wp_rand( 100, 999 );
	?>
	<article class="tc-fb-card <?php echo esc_attr( $skin_class ); ?>" data-routes="<?php echo esc_attr( implode( ' ', $term_slugs ) ); ?>">

		<?php if ( 'style-4' === $style_slug ) : ?>
			<!-- STYLE 4: VISUAL OVERLAY SHOWCASE CARD -->
			<div class="tc-fb-overlay-media">
				<?php if ( $thumb_url ) : ?>
					<?php echo wp_get_attachment_image( $thumb_id, 'large', false, array( 'alt' => $title, 'class' => 'tc-fb-img' ) ); ?>
				<?php else : ?>
					<div class="tc-media-placeholder"><i class="fa-solid fa-ship"></i></div>
				<?php endif; ?>
				<div class="tc-fb-overlay-gradient"></div>

				<div class="tc-card-top-badges">
					<?php if ( '' !== $route_label ) : ?>
						<span class="tc-badge tc-badge-category"><i class="fa-solid fa-route"></i> <?php echo esc_html( $route_label ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $badge ) : ?>
						<span class="tc-badge tc-badge-promo"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
				</div>

				<div class="tc-fb-overlay-content">
					<?php if ( '' !== $operator ) : ?>
						<span class="tc-fb-operator tc-fb-operator--light"><i class="fa-solid fa-anchor"></i> <?php echo esc_html( $operator ); ?></span>
					<?php endif; ?>

					<h3 class="tc-fb-title">
						<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
					</h3>

					<?php if ( ! empty( $s['show_description'] ) && '' !== $short_desc ) : ?>
						<p class="tc-fb-desc tc-fb-desc--light"><?php echo esc_html( $short_desc ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $s['show_specs'] ) ) : ?>
						<div class="tc-fb-spec-strip tc-fb-spec-strip--light">
							<?php if ( '' !== $kapasitas ) : ?>
								<span><i class="fa-solid fa-users"></i> <?php echo esc_html( $kapasitas ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $kecepatan ) : ?>
								<span><i class="fa-solid fa-gauge-high"></i> <?php echo esc_html( $kecepatan ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $durasi ) : ?>
								<span><i class="fa-regular fa-clock"></i> <?php echo esc_html( $durasi ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="tc-fb-overlay-footer">
						<?php if ( ! empty( $s['show_price'] ) ) : ?>
							<div class="tc-fb-price-wrap">
								<span class="tc-fb-price-caption"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
								<strong class="tc-fb-price-value"<?php echo '' !== $harga_mulai ? ' title="' . esc_attr( $harga_mulai ) . '" aria-label="' . esc_attr( $harga_mulai ) . '"' : ''; ?>><?php echo '' !== $harga_display ? esc_html( $harga_display ) : esc_html__( 'Hubungi Kami', 'travel-core' ); ?></strong>
							</div>
						<?php endif; ?>

						<div class="tc-fb-actions">
							<?php if ( ! empty( $s['show_detail_btn'] ) ) : ?>
								<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline-light tc-btn-sm"><?php echo esc_html( $s['detail_text'] ); ?></a>
							<?php endif; ?>
							<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa tc-btn-sm">
								<i class="fa-brands fa-whatsapp"></i> <?php echo esc_html( $s['wa_text'] ); ?>
							</a>
						</div>
					</div>
				</div>
			</div>

		<?php elseif ( 'style-3' === $style_slug ) : ?>
			<!-- STYLE 3: HORIZONTAL OTA LIST CARD -->
			<div class="tc-fb-h-media">
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-fb-media-link">
					<?php if ( $thumb_url ) : ?>
						<?php echo wp_get_attachment_image( $thumb_id, 'large', false, array( 'alt' => $title, 'class' => 'tc-fb-img' ) ); ?>
					<?php else : ?>
						<div class="tc-media-placeholder"><i class="fa-solid fa-ship"></i></div>
					<?php endif; ?>
				</a>
				<?php if ( '' !== $badge ) : ?>
					<span class="tc-badge tc-badge-promo tc-fb-corner-badge"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</div>

			<div class="tc-fb-h-body">
				<div class="tc-fb-meta-top">
					<?php if ( '' !== $route_label ) : ?>
						<span class="tc-fb-route-pill"><i class="fa-solid fa-route"></i> <?php echo esc_html( $route_label ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $operator ) : ?>
						<span class="tc-fb-operator"><i class="fa-solid fa-anchor"></i> <?php echo esc_html( $operator ); ?></span>
					<?php endif; ?>
				</div>

				<h3 class="tc-fb-title">
					<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
				</h3>

				<?php if ( ! empty( $s['show_description'] ) && '' !== $short_desc ) : ?>
					<p class="tc-fb-desc"><?php echo esc_html( $short_desc ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $s['show_specs'] ) && ! empty( $all_specs ) ) : ?>
					<div class="tc-fb-spec-chips">
						<?php
						$shown = 0;
						foreach ( $all_specs as $spec ) :
							if ( $shown >= 5 ) {
								break;
							}
							$shown++;
							?>
							<span class="tc-fb-spec-chip" title="<?php echo esc_attr( $spec['label'] ); ?>">
								<i class="<?php echo esc_attr( $spec['icon'] ); ?>"></i>
								<span><?php echo esc_html( $spec['value'] ); ?></span>
							</span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="tc-fb-h-aside">
				<?php if ( ! empty( $s['show_price'] ) ) : ?>
					<div class="tc-fb-price-box">
						<span class="tc-fb-price-caption"><?php esc_html_e( 'Tiket Mulai Dari', 'travel-core' ); ?></span>
						<strong class="tc-fb-price-value"<?php echo '' !== $harga_mulai ? ' title="' . esc_attr( $harga_mulai ) . '" aria-label="' . esc_attr( $harga_mulai ) . '"' : ''; ?>><?php echo '' !== $harga_display ? esc_html( $harga_display ) : esc_html__( 'Hubungi Kami', 'travel-core' ); ?></strong>
						<?php if ( '' !== $harga_pp ) : ?>
							<small class="tc-fb-price-pp" title="<?php echo esc_attr( sprintf( __( 'PP: %s', 'travel-core' ), $harga_pp ) ); ?>"><?php printf( esc_html__( 'PP: %s', 'travel-core' ), esc_html( $harga_pp_disp ) ); ?></small>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="tc-fb-actions tc-fb-actions--stack">
					<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa tc-btn-block">
						<i class="fa-brands fa-whatsapp"></i> <?php echo esc_html( $s['wa_text'] ); ?>
					</a>
					<?php if ( ! empty( $s['show_detail_btn'] ) ) : ?>
						<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline tc-btn-block">
							<?php echo esc_html( $s['detail_text'] ); ?> <i class="fa-solid fa-arrow-right"></i>
						</a>
					<?php endif; ?>
				</div>
			</div>

		<?php elseif ( 'style-2' === $style_slug ) : ?>
			<!-- STYLE 2: TABBED SHOWROOM CARD (DESKRIPSI / SPESIFIKASI / FASILITAS) -->
			<div class="tc-fb-media">
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-fb-media-link">
					<?php if ( $thumb_url ) : ?>
						<?php echo wp_get_attachment_image( $thumb_id, 'large', false, array( 'alt' => $title, 'class' => 'tc-fb-img' ) ); ?>
					<?php else : ?>
						<div class="tc-media-placeholder"><i class="fa-solid fa-ship"></i></div>
					<?php endif; ?>
				</a>
				<div class="tc-card-top-badges">
					<?php if ( '' !== $route_label ) : ?>
						<span class="tc-badge tc-badge-category"><i class="fa-solid fa-route"></i> <?php echo esc_html( $route_label ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $badge ) : ?>
						<span class="tc-badge tc-badge-promo"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
				</div>
			</div>

			<div class="tc-fb-body">
				<?php if ( '' !== $operator ) : ?>
					<span class="tc-fb-operator"><i class="fa-solid fa-anchor"></i> <?php echo esc_html( $operator ); ?></span>
				<?php endif; ?>

				<h3 class="tc-fb-title">
					<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
				</h3>

				<div class="tc-fb-card-tabs" data-tc-card-tabs>
					<div class="tc-fb-tab-nav" role="tablist">
						<button type="button" class="tc-fb-tab-btn is-active" data-tc-card-tab="<?php echo esc_attr( $uid . '-specs' ); ?>">
							<i class="fa-solid fa-sliders"></i> <?php esc_html_e( 'Spesifikasi', 'travel-core' ); ?>
						</button>
						<button type="button" class="tc-fb-tab-btn" data-tc-card-tab="<?php echo esc_attr( $uid . '-desc' ); ?>">
							<i class="fa-regular fa-file-lines"></i> <?php esc_html_e( 'Deskripsi', 'travel-core' ); ?>
						</button>
						<?php if ( '' !== $fasilitas_html ) : ?>
							<button type="button" class="tc-fb-tab-btn" data-tc-card-tab="<?php echo esc_attr( $uid . '-fac' ); ?>">
								<i class="fa-solid fa-circle-check"></i> <?php esc_html_e( 'Fasilitas', 'travel-core' ); ?>
							</button>
						<?php endif; ?>
					</div>

					<div class="tc-trn-tab-pane is-active" id="<?php echo esc_attr( $uid . '-specs' ); ?>">
						<?php if ( ! empty( $all_specs ) ) : ?>
							<dl class="tc-fb-spec-dl">
								<?php
								$shown = 0;
								foreach ( $all_specs as $spec ) :
									if ( $shown >= 6 ) {
										break;
									}
									$shown++;
									?>
									<div class="tc-fb-spec-dl-row">
										<dt><i class="<?php echo esc_attr( $spec['icon'] ); ?>"></i> <?php echo esc_html( $spec['label'] ); ?></dt>
										<dd><?php echo esc_html( $spec['value'] ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						<?php else : ?>
							<p class="tc-fb-desc"><?php esc_html_e( 'Spesifikasi teknis kapal tersedia pada halaman detail.', 'travel-core' ); ?></p>
						<?php endif; ?>
					</div>

					<div class="tc-trn-tab-pane" id="<?php echo esc_attr( $uid . '-desc' ); ?>">
						<p class="tc-fb-desc">
							<?php echo '' !== $short_desc ? esc_html( $short_desc ) : esc_html__( 'Armada fastboat modern dengan kenyamanan kabin dan standar keselamatan maritim.', 'travel-core' ); ?>
						</p>
					</div>

					<?php if ( '' !== $fasilitas_html ) : ?>
						<div class="tc-trn-tab-pane" id="<?php echo esc_attr( $uid . '-fac' ); ?>">
							<div class="tc-fb-wysiwyg-mini"><?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?></div>
						</div>
					<?php endif; ?>
				</div>

				<div class="tc-fb-footer">
					<?php if ( ! empty( $s['show_price'] ) ) : ?>
						<div class="tc-fb-price-wrap">
							<span class="tc-fb-price-caption"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
							<strong class="tc-fb-price-value"<?php echo '' !== $harga_mulai ? ' title="' . esc_attr( $harga_mulai ) . '" aria-label="' . esc_attr( $harga_mulai ) . '"' : ''; ?>><?php echo '' !== $harga_display ? esc_html( $harga_display ) : esc_html__( 'Hubungi Kami', 'travel-core' ); ?></strong>
						</div>
					<?php endif; ?>

					<div class="tc-fb-actions">
						<?php if ( ! empty( $s['show_detail_btn'] ) ) : ?>
							<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline tc-btn-sm"><?php echo esc_html( $s['detail_text'] ); ?></a>
						<?php endif; ?>
						<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa tc-btn-sm">
							<i class="fa-brands fa-whatsapp"></i> <?php echo esc_html( $s['wa_text'] ); ?>
						</a>
					</div>
				</div>
			</div>

		<?php elseif ( 'style-5' === $style_slug ) : ?>
			<!-- STYLE 5: COMPACT QUICK-BOOK CARD -->
			<div class="tc-fb-media tc-fb-media--compact">
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-fb-media-link">
					<?php if ( $thumb_url ) : ?>
						<?php echo wp_get_attachment_image( $thumb_id, 'medium_large', false, array( 'alt' => $title, 'class' => 'tc-fb-img' ) ); ?>
					<?php else : ?>
						<div class="tc-media-placeholder"><i class="fa-solid fa-ship"></i></div>
					<?php endif; ?>
				</a>
				<?php if ( '' !== $badge ) : ?>
					<span class="tc-badge tc-badge-promo tc-fb-corner-badge"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</div>

			<div class="tc-fb-body tc-fb-body--compact">
				<?php if ( '' !== $route_label ) : ?>
					<span class="tc-fb-route-pill"><i class="fa-solid fa-route"></i> <?php echo esc_html( $route_label ); ?></span>
				<?php endif; ?>

				<h3 class="tc-fb-title">
					<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
				</h3>

				<?php if ( ! empty( $s['show_specs'] ) ) : ?>
					<div class="tc-fb-spec-strip">
						<?php if ( '' !== $kapasitas ) : ?>
							<span><i class="fa-solid fa-users"></i> <?php echo esc_html( $kapasitas ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $kecepatan ) : ?>
							<span><i class="fa-solid fa-gauge-high"></i> <?php echo esc_html( $kecepatan ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $durasi ) : ?>
							<span><i class="fa-regular fa-clock"></i> <?php echo esc_html( $durasi ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $s['show_description'] ) && '' !== $short_desc ) : ?>
					<p class="tc-fb-desc tc-fb-desc--clamp2"><?php echo esc_html( $short_desc ); ?></p>
				<?php endif; ?>

				<div class="tc-fb-footer">
					<?php if ( ! empty( $s['show_price'] ) ) : ?>
						<div class="tc-fb-price-wrap">
							<strong class="tc-fb-price-value"<?php echo '' !== $harga_mulai ? ' title="' . esc_attr( $harga_mulai ) . '" aria-label="' . esc_attr( $harga_mulai ) . '"' : ''; ?>><?php echo '' !== $harga_display ? esc_html( $harga_display ) : esc_html__( 'Hubungi Kami', 'travel-core' ); ?></strong>
						</div>
					<?php endif; ?>
					<div class="tc-fb-actions">
						<?php if ( ! empty( $s['show_detail_btn'] ) ) : ?>
							<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline tc-btn-sm"><?php echo esc_html( $s['detail_text'] ); ?></a>
						<?php endif; ?>
						<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa tc-btn-sm" aria-label="<?php echo esc_attr( $s['wa_text'] ); ?>">
							<i class="fa-brands fa-whatsapp"></i>
						</a>
					</div>
				</div>
			</div>

		<?php else : ?>
			<!-- STYLE 1: MODERN MARITIME CARD (DEFAULT) -->
			<div class="tc-fb-media">
				<a href="<?php echo esc_url( $permalink ); ?>" class="tc-fb-media-link">
					<?php if ( $thumb_url ) : ?>
						<?php echo wp_get_attachment_image( $thumb_id, 'large', false, array( 'alt' => $title, 'class' => 'tc-fb-img' ) ); ?>
					<?php else : ?>
						<div class="tc-media-placeholder"><i class="fa-solid fa-ship"></i></div>
					<?php endif; ?>
				</a>
				<div class="tc-card-top-badges">
					<?php if ( '' !== $route_label ) : ?>
						<span class="tc-badge tc-badge-category"><i class="fa-solid fa-route"></i> <?php echo esc_html( $route_label ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $badge ) : ?>
						<span class="tc-badge tc-badge-promo"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
				</div>
			</div>

			<div class="tc-fb-body">
				<?php if ( '' !== $operator ) : ?>
					<span class="tc-fb-operator"><i class="fa-solid fa-anchor"></i> <?php echo esc_html( $operator ); ?></span>
				<?php endif; ?>

				<h3 class="tc-fb-title">
					<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
				</h3>

				<?php if ( ! empty( $s['show_description'] ) && '' !== $short_desc ) : ?>
					<p class="tc-fb-desc"><?php echo esc_html( $short_desc ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $s['show_specs'] ) ) : ?>
					<div class="tc-fb-spec-grid-4">
						<?php if ( '' !== $kapasitas ) : ?>
							<div class="tc-fb-spec-tile">
								<i class="fa-solid fa-users"></i>
								<div>
									<small><?php esc_html_e( 'Kapasitas', 'travel-core' ); ?></small>
									<strong><?php echo esc_html( $kapasitas ); ?></strong>
								</div>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $mesin ) : ?>
							<div class="tc-fb-spec-tile">
								<i class="fa-solid fa-gears"></i>
								<div>
									<small><?php esc_html_e( 'Mesin', 'travel-core' ); ?></small>
									<strong><?php echo esc_html( $mesin ); ?></strong>
								</div>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $kecepatan ) : ?>
							<div class="tc-fb-spec-tile">
								<i class="fa-solid fa-gauge-high"></i>
								<div>
									<small><?php esc_html_e( 'Kecepatan', 'travel-core' ); ?></small>
									<strong><?php echo esc_html( $kecepatan ); ?></strong>
								</div>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $durasi ) : ?>
							<div class="tc-fb-spec-tile">
								<i class="fa-regular fa-clock"></i>
								<div>
									<small><?php esc_html_e( 'Durasi', 'travel-core' ); ?></small>
									<strong><?php echo esc_html( $durasi ); ?></strong>
								</div>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="tc-fb-footer">
					<?php if ( ! empty( $s['show_price'] ) ) : ?>
						<div class="tc-fb-price-wrap">
							<span class="tc-fb-price-caption"><?php esc_html_e( 'Mulai dari', 'travel-core' ); ?></span>
							<strong class="tc-fb-price-value"<?php echo '' !== $harga_mulai ? ' title="' . esc_attr( $harga_mulai ) . '" aria-label="' . esc_attr( $harga_mulai ) . '"' : ''; ?>><?php echo '' !== $harga_display ? esc_html( $harga_display ) : esc_html__( 'Hubungi Kami', 'travel-core' ); ?></strong>
						</div>
					<?php endif; ?>

					<div class="tc-fb-actions">
						<?php if ( ! empty( $s['show_detail_btn'] ) ) : ?>
							<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline tc-btn-sm"><?php echo esc_html( $s['detail_text'] ); ?></a>
						<?php endif; ?>
						<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa tc-btn-sm">
							<i class="fa-brands fa-whatsapp"></i> <?php echo esc_html( $s['wa_text'] ); ?>
						</a>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</article>
	<?php
}
