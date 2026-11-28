<?php
/**
 * Elementor Free Widget: Fastboat Detail & Spec Showcase (`Fastboat_Spotlight_Widget`).
 * Menampilkan profil 1 armada fastboat lengkap (deskripsi, spesifikasi teknis, fasilitas, jadwal, galeri & CTA).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Class Fastboat_Spotlight_Widget
 */
class Fastboat_Spotlight_Widget extends Widget_Base {

	public function get_name() {
		return 'tc_fastboat_spotlight';
	}

	public function get_title() {
		return __( 'Fastboat Detail & Spec Showcase', 'travel-core' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public function get_categories() {
		return array( 'travel-core-addons' );
	}

	public function get_keywords() {
		return array( 'fastboat', 'boat', 'spesifikasi', 'deskripsi', 'kapal', 'spotlight', 'showcase' );
	}

	/**
	 * Fetch published Fastboat posts for the selector dropdown.
	 *
	 * @return array
	 */
	private function get_fastboat_options() {
		$options = array(
			'0' => __( 'Otomatis (Kapal Terbaru / Post Saat Ini)', 'travel-core' ),
		);
		$posts = get_posts(
			array(
				'post_type'      => 'fastboat',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		foreach ( $posts as $p ) {
			$options[ (string) $p->ID ] = $p->post_title;
		}
		return $options;
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Pilih Kapal & Model Tampilan', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'fastboat_id',
			array(
				'label'   => __( 'Pilih Armada Fastboat', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '0',
				'options' => $this->get_fastboat_options(),
			)
		);

		$this->add_control(
			'layout_model',
			array(
				'label'   => __( 'Model Layout Showcase', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'model-1',
				'options' => array(
					'model-1' => __( 'Model 1: Split Showcase (Foto & Galeri + Deskripsi & Spec Grid)', 'travel-core' ),
					'model-2' => __( 'Model 2: Marine Spec Sheet (Tabel Spesifikasi + Tab Deskripsi/Fasilitas)', 'travel-core' ),
					'model-3' => __( 'Model 3: Editorial Feature Card (Highlight Kapal + CTA)', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'desc_source',
			array(
				'label'   => __( 'Sumber Deskripsi', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => array(
					'auto'  => __( 'Ringkasan + Deskripsi Utama', 'travel-core' ),
					'short' => __( 'Hanya Deskripsi Singkat', 'travel-core' ),
					'full'  => __( 'Deskripsi Lengkap (Editor Utama)', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'show_gallery',
			array(
				'label'        => __( 'Tampilkan Galeri Mini', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_specs',
			array(
				'label'        => __( 'Tampilkan Spesifikasi Teknis', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_facilities',
			array(
				'label'        => __( 'Tampilkan Fasilitas & Jadwal', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'wa_text',
			array(
				'label'   => __( 'Teks Tombol WhatsApp', 'travel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Booking Tiket via WhatsApp', 'travel-core' ),
			)
		);

		$this->add_control(
			'detail_text',
			array(
				'label'   => __( 'Teks Tombol Detail Lengkap', 'travel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Lihat Halaman Kapal', 'travel-core' ),
			)
		);

		$this->end_controls_section();

		// STYLE TAB.
		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'Gaya & Warna Showcase', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'box_bg_color',
			array(
				'label'     => __( 'Warna Background Container', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-spotlight' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => __( 'Warna Judul Kapal', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-spot-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => __( 'Warna Harga', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-price-value' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'spec_bg_color',
			array(
				'label'     => __( 'Background Item Spesifikasi', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-spec-card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'wa_btn_color',
			array(
				'label'     => __( 'Warna Tombol WhatsApp', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-btn-wa' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Resolve which Fastboat post ID to render.
	 *
	 * @param array $s Widget settings.
	 * @return int
	 */
	private function resolve_post_id( $s ) {
		$selected = ! empty( $s['fastboat_id'] ) ? absint( $s['fastboat_id'] ) : 0;
		if ( $selected > 0 && 'fastboat' === get_post_type( $selected ) ) {
			return $selected;
		}
		if ( is_singular( 'fastboat' ) ) {
			return get_the_ID();
		}
		$latest = get_posts(
			array(
				'post_type'      => 'fastboat',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		return ! empty( $latest ) ? absint( $latest[0] ) : 0;
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$post_id = $this->resolve_post_id( $s );

		if ( ! $post_id ) {
			echo '<div class="tc-empty-state tc-empty-compact"><p>' . esc_html__( 'Belum ada data Fastboat. Tambahkan kapal terlebih dahulu di menu Fastboat.', 'travel-core' ) . '</p></div>';
			return;
		}

		$model             = ! empty( $s['layout_model'] ) ? sanitize_key( $s['layout_model'] ) : 'model-1';
		$title             = get_the_title( $post_id );
		$permalink         = get_permalink( $post_id );
		$wa_url            = travel_core_get_fastboat_whatsapp_url( $post_id );
		$thumb_id          = (int) get_post_thumbnail_id( $post_id );
		$thumb_url         = $thumb_id ? get_the_post_thumbnail_url( $post_id, 'large' ) : '';
		$operator          = trim( (string) get_post_meta( $post_id, 'fb_operator', true ) );
		$badge             = trim( (string) get_post_meta( $post_id, 'fb_badge', true ) );
		$rute_ringkas      = trim( (string) get_post_meta( $post_id, 'fb_rute_ringkas', true ) );
		$harga_mulai       = trim( (string) get_post_meta( $post_id, 'fb_harga_mulai', true ) );
		$harga_pp          = trim( (string) get_post_meta( $post_id, 'fb_harga_pp', true ) );
		$deskripsi_singkat = trim( (string) get_post_meta( $post_id, 'fb_deskripsi_singkat', true ) );
		$full_content      = trim( (string) get_post_field( 'post_content', $post_id ) );
		$fasilitas_html    = trim( (string) get_post_meta( $post_id, 'fb_fasilitas', true ) );
		$jadwal_html       = trim( (string) get_post_meta( $post_id, 'fb_jadwal_detail', true ) );
		$gallery_csv       = trim( (string) get_post_meta( $post_id, 'fb_gallery', true ) );
		$gallery_ids       = array_filter( array_map( 'absint', explode( ',', $gallery_csv ) ) );
		$specs             = travel_core_get_fastboat_specs( $post_id );
		$uid               = 'fb-spot-' . $post_id . '-' . wp_rand( 100, 999 );

		// Build lightbox gallery.
		$lightbox = array();
		if ( $thumb_url ) {
			$lightbox[] = array( 'url' => wp_get_attachment_image_url( $thumb_id, 'full' ), 'caption' => $title );
		}
		foreach ( $gallery_ids as $gid ) {
			if ( $gid === $thumb_id ) {
				continue;
			}
			$u = wp_get_attachment_image_url( $gid, 'full' );
			if ( $u ) {
				$lightbox[] = array( 'url' => $u, 'caption' => $title );
			}
		}

		// Resolve description block.
		$desc_source = ! empty( $s['desc_source'] ) ? $s['desc_source'] : 'auto';
		$desc_html   = '';
		if ( 'short' === $desc_source ) {
			$desc_html = '<p>' . esc_html( travel_core_get_fastboat_excerpt( $post_id, 45 ) ) . '</p>';
		} elseif ( 'full' === $desc_source && '' !== $full_content ) {
			$desc_html = wp_kses_post( wpautop( $full_content ) );
		} else {
			if ( '' !== $deskripsi_singkat ) {
				$desc_html .= '<p class="tc-fb-lead-summary">' . esc_html( $deskripsi_singkat ) . '</p>';
			}
			if ( '' !== $full_content ) {
				$desc_html .= wp_kses_post( wpautop( $full_content ) );
			}
		}
		?>
		<section class="tc-fb-spotlight tc-fb-spotlight--<?php echo esc_attr( $model ); ?>">
			<?php if ( 'model-2' === $model ) : ?>
				<!-- MODEL 2: MARINE SPEC SHEET -->
				<div class="tc-fb-spot-header">
					<div class="tc-fb-spot-header-copy">
						<div class="tc-fb-meta-top">
							<?php if ( '' !== $rute_ringkas ) : ?>
								<span class="tc-fb-route-pill"><i class="fa-solid fa-route"></i> <?php echo esc_html( $rute_ringkas ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $badge ) : ?>
								<span class="tc-badge tc-badge-promo"><?php echo esc_html( $badge ); ?></span>
							<?php endif; ?>
						</div>
						<h2 class="tc-fb-spot-title"><?php echo esc_html( $title ); ?></h2>
						<?php if ( '' !== $operator ) : ?>
							<p class="tc-fb-operator"><i class="fa-solid fa-anchor"></i> <?php echo esc_html( $operator ); ?></p>
						<?php endif; ?>
					</div>
					<div class="tc-fb-spot-header-cta">
						<?php if ( '' !== $harga_mulai ) : ?>
							<div class="tc-fb-price-wrap">
								<span class="tc-fb-price-caption"><?php esc_html_e( 'Tiket Mulai Dari', 'travel-core' ); ?></span>
								<strong class="tc-fb-price-value"><?php echo esc_html( $harga_mulai ); ?></strong>
								<?php if ( '' !== $harga_pp ) : ?>
									<small class="tc-fb-price-pp"><?php printf( esc_html__( 'PP: %s', 'travel-core' ), esc_html( $harga_pp ) ); ?></small>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa">
							<i class="fa-brands fa-whatsapp"></i> <?php echo esc_html( $s['wa_text'] ); ?>
						</a>
					</div>
				</div>

				<div class="tc-fb-spot-sheet-grid">
					<div class="tc-fb-spot-media-col" data-tc-gallery="<?php echo esc_attr( wp_json_encode( $lightbox ) ); ?>">
						<div class="tc-fb-spot-main-img">
							<?php if ( $thumb_url ) : ?>
								<a href="<?php echo esc_url( $thumb_url ); ?>" data-tc-lightbox-index="0">
									<?php echo wp_get_attachment_image( $thumb_id, 'large', false, array( 'alt' => $title, 'class' => 'tc-fb-img' ) ); ?>
								</a>
							<?php else : ?>
								<div class="tc-media-placeholder"><i class="fa-solid fa-ship"></i></div>
							<?php endif; ?>
						</div>
						<?php if ( 'yes' === $s['show_gallery'] && count( $lightbox ) > 1 ) : ?>
							<div class="tc-fb-gallery-thumbs tc-fb-gallery-thumbs--sm">
								<?php
								foreach ( $lightbox as $idx => $img ) :
									if ( 0 === $idx || $idx > 4 ) {
										continue;
									}
									?>
									<button type="button" class="tc-fb-gallery-thumb" data-tc-lightbox-index="<?php echo esc_attr( (string) $idx ); ?>">
										<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ); ?>" loading="lazy" />
									</button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( 'yes' === $s['show_specs'] && ! empty( $specs ) ) : ?>
						<div class="tc-fb-spot-specs-table-wrap">
							<h3 class="tc-fb-subhead"><i class="fa-solid fa-sliders"></i> <?php esc_html_e( 'Spesifikasi Teknis Kapal', 'travel-core' ); ?></h3>
							<table class="tc-fb-spec-table">
								<tbody>
									<?php foreach ( $specs as $spec ) : ?>
										<tr>
											<th><i class="<?php echo esc_attr( $spec['icon'] ); ?>"></i> <?php echo esc_html( $spec['label'] ); ?></th>
											<td><?php echo esc_html( $spec['value'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				</div>

				<div class="tc-fb-card-tabs tc-fb-spot-tabs" data-tc-card-tabs>
					<div class="tc-fb-tab-nav" role="tablist">
						<button type="button" class="tc-fb-tab-btn is-active" data-tc-card-tab="<?php echo esc_attr( $uid . '-desc' ); ?>">
							<i class="fa-regular fa-file-lines"></i> <?php esc_html_e( 'Deskripsi Kapal', 'travel-core' ); ?>
						</button>
						<?php if ( 'yes' === $s['show_facilities'] && '' !== $fasilitas_html ) : ?>
							<button type="button" class="tc-fb-tab-btn" data-tc-card-tab="<?php echo esc_attr( $uid . '-fac' ); ?>">
								<i class="fa-solid fa-circle-check"></i> <?php esc_html_e( 'Fasilitas', 'travel-core' ); ?>
							</button>
						<?php endif; ?>
						<?php if ( 'yes' === $s['show_facilities'] && '' !== $jadwal_html ) : ?>
							<button type="button" class="tc-fb-tab-btn" data-tc-card-tab="<?php echo esc_attr( $uid . '-sch' ); ?>">
								<i class="fa-solid fa-calendar-days"></i> <?php esc_html_e( 'Jadwal & Tarif', 'travel-core' ); ?>
							</button>
						<?php endif; ?>
					</div>
					<div class="tc-trn-tab-pane is-active" id="<?php echo esc_attr( $uid . '-desc' ); ?>">
						<div class="tc-prose"><?php echo $desc_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
					<?php if ( 'yes' === $s['show_facilities'] && '' !== $fasilitas_html ) : ?>
						<div class="tc-trn-tab-pane" id="<?php echo esc_attr( $uid . '-fac' ); ?>">
							<div class="tc-prose"><?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?></div>
						</div>
					<?php endif; ?>
					<?php if ( 'yes' === $s['show_facilities'] && '' !== $jadwal_html ) : ?>
						<div class="tc-trn-tab-pane" id="<?php echo esc_attr( $uid . '-sch' ); ?>">
							<div class="tc-prose"><?php echo wp_kses_post( wpautop( $jadwal_html ) ); ?></div>
						</div>
					<?php endif; ?>
				</div>

			<?php else : ?>
				<!-- MODEL 1 (SPLIT SHOWCASE) & MODEL 3 (EDITORIAL FEATURE CARD) -->
				<div class="tc-fb-spot-split">
					<div class="tc-fb-spot-media-col" data-tc-gallery="<?php echo esc_attr( wp_json_encode( $lightbox ) ); ?>">
						<div class="tc-fb-spot-main-img">
							<?php if ( $thumb_url ) : ?>
								<a href="<?php echo esc_url( $thumb_url ); ?>" data-tc-lightbox-index="0">
									<?php echo wp_get_attachment_image( $thumb_id, 'large', false, array( 'alt' => $title, 'class' => 'tc-fb-img' ) ); ?>
								</a>
							<?php else : ?>
								<div class="tc-media-placeholder"><i class="fa-solid fa-ship"></i></div>
							<?php endif; ?>
							<?php if ( '' !== $badge ) : ?>
								<span class="tc-badge tc-badge-promo tc-fb-corner-badge"><?php echo esc_html( $badge ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( 'yes' === $s['show_gallery'] && count( $lightbox ) > 1 ) : ?>
							<div class="tc-fb-gallery-thumbs tc-fb-gallery-thumbs--sm">
								<?php
								foreach ( $lightbox as $idx => $img ) :
									if ( 0 === $idx || $idx > 4 ) {
										continue;
									}
									?>
									<button type="button" class="tc-fb-gallery-thumb" data-tc-lightbox-index="<?php echo esc_attr( (string) $idx ); ?>">
										<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ); ?>" loading="lazy" />
									</button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="tc-fb-spot-info-col">
						<div class="tc-fb-meta-top">
							<?php if ( '' !== $rute_ringkas ) : ?>
								<span class="tc-fb-route-pill"><i class="fa-solid fa-route"></i> <?php echo esc_html( $rute_ringkas ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $operator ) : ?>
								<span class="tc-fb-operator"><i class="fa-solid fa-anchor"></i> <?php echo esc_html( $operator ); ?></span>
							<?php endif; ?>
						</div>

						<h2 class="tc-fb-spot-title"><?php echo esc_html( $title ); ?></h2>

						<?php if ( '' !== $desc_html ) : ?>
							<div class="tc-fb-spot-desc tc-prose"><?php echo $desc_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>

						<?php if ( 'yes' === $s['show_specs'] && ! empty( $specs ) ) : ?>
							<div class="tc-fb-specs-matrix tc-fb-specs-matrix--compact">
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
						<?php endif; ?>

						<?php if ( 'yes' === $s['show_facilities'] && '' !== $fasilitas_html ) : ?>
							<div class="tc-fb-spot-fac-box">
								<h4 class="tc-fb-subhead"><i class="fa-solid fa-circle-check"></i> <?php esc_html_e( 'Fasilitas Kapal', 'travel-core' ); ?></h4>
								<div class="tc-prose tc-fb-wysiwyg-mini"><?php echo wp_kses_post( wpautop( $fasilitas_html ) ); ?></div>
							</div>
						<?php endif; ?>

						<div class="tc-fb-spot-footer">
							<?php if ( '' !== $harga_mulai ) : ?>
								<div class="tc-fb-price-wrap">
									<span class="tc-fb-price-caption"><?php esc_html_e( 'Tiket Mulai Dari', 'travel-core' ); ?></span>
									<strong class="tc-fb-price-value"><?php echo esc_html( $harga_mulai ); ?></strong>
									<?php if ( '' !== $harga_pp ) : ?>
										<small class="tc-fb-price-pp"><?php printf( esc_html__( 'PP: %s', 'travel-core' ), esc_html( $harga_pp ) ); ?></small>
									<?php endif; ?>
								</div>
							<?php endif; ?>
							<div class="tc-fb-actions">
								<a href="<?php echo esc_url( $permalink ); ?>" class="tc-btn tc-btn-outline"><?php echo esc_html( $s['detail_text'] ); ?></a>
								<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa">
									<i class="fa-brands fa-whatsapp"></i> <?php echo esc_html( $s['wa_text'] ); ?>
								</a>
							</div>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
