<?php
/**
 * Elementor Free Widget: Fastboat Specs & Comparison Table (`Fastboat_Comparison_Widget`).
 * Membandingkan spesifikasi, rute, kapasitas, mesin, kecepatan, dan harga beberapa armada fastboat.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Class Fastboat_Comparison_Widget
 */
class Fastboat_Comparison_Widget extends Widget_Base {

	public function get_name() {
		return 'tc_fastboat_comparison';
	}

	public function get_title() {
		return __( 'Fastboat Specs & Comparison Table', 'travel-core' );
	}

	public function get_icon() {
		return 'eicon-table';
	}

	public function get_categories() {
		return array( 'travel-core-addons' );
	}

	public function get_keywords() {
		return array( 'fastboat', 'table', 'comparison', 'spesifikasi', 'jadwal', 'kapal', 'harga' );
	}

	private function get_route_options() {
		$options = array( '' => __( 'Semua Rute', 'travel-core' ) );
		$terms   = get_terms( array( 'taxonomy' => 'fastboat-routes', 'hide_empty' => false ) );
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name;
			}
		}
		return $options;
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => __( 'Model Perbandingan & Query', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'display_model',
			array(
				'label'   => __( 'Model Tampilan', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'table',
				'options' => array(
					'table' => __( 'Model 1: Tabel Perbandingan Horizontal', 'travel-core' ),
					'cards' => __( 'Model 2: Kolom Perbandingan Berdampingan', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'route_slug',
			array(
				'label'   => __( 'Filter Rute', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => $this->get_route_options(),
			)
		);

		$this->add_control(
			'posts_per_page',
			array(
				'label'   => __( 'Jumlah Kapal Dibandingkan', 'travel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 4,
				'min'     => 2,
				'max'     => 12,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Urutkan Berdasarkan', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'menu_order',
				'options' => array(
					'menu_order' => __( 'Menu Order', 'travel-core' ),
					'title'      => __( 'Nama Kapal', 'travel-core' ),
					'date'       => __( 'Tanggal Publikasi', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'wa_text',
			array(
				'label'   => __( 'Teks Tombol Booking', 'travel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Booking', 'travel-core' ),
			)
		);

		$this->end_controls_section();

		// Section 2: Visible Spec Columns.
		$this->start_controls_section(
			'section_columns',
			array(
				'label' => __( 'Kolom Spesifikasi Ditampilkan', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$col_toggles = array(
			'col_route'    => array( 'label' => __( 'Rute & Jadwal', 'travel-core' ), 'default' => 'yes' ),
			'col_capacity' => array( 'label' => __( 'Kapasitas Penumpang', 'travel-core' ), 'default' => 'yes' ),
			'col_engine'   => array( 'label' => __( 'Mesin & Kecepatan', 'travel-core' ), 'default' => 'yes' ),
			'col_hull'     => array( 'label' => __( 'Dimensi & Material Lambung', 'travel-core' ), 'default' => 'yes' ),
			'col_duration' => array( 'label' => __( 'Estimasi Waktu Tempuh', 'travel-core' ), 'default' => 'yes' ),
			'col_price'    => array( 'label' => __( 'Harga Tiket', 'travel-core' ), 'default' => 'yes' ),
		);

		foreach ( $col_toggles as $key => $cfg ) {
			$this->add_control(
				$key,
				array(
					'label'        => $cfg['label'],
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => $cfg['default'],
				)
			);
		}

		$this->end_controls_section();

		// STYLE TAB.
		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'Warna & Gaya Tabel', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'header_bg',
			array(
				'label'     => __( 'Background Header Tabel', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-cmp-table thead th' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'header_color',
			array(
				'label'     => __( 'Warna Teks Header', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-cmp-table thead th' => 'color: {{VALUE}};',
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

	protected function render() {
		$s = $this->get_settings_for_display();

		$query_args = array(
			'post_type'      => 'fastboat',
			'post_status'    => 'publish',
			'posts_per_page' => ! empty( $s['posts_per_page'] ) ? absint( $s['posts_per_page'] ) : 4,
			'orderby'        => ! empty( $s['orderby'] ) ? sanitize_key( $s['orderby'] ) : 'menu_order',
			'order'          => 'ASC',
		);

		if ( ! empty( $s['route_slug'] ) ) {
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => 'fastboat-routes',
					'field'    => 'slug',
					'terms'    => sanitize_title( $s['route_slug'] ),
				),
			);
		}

		$boats = get_posts( $query_args );
		if ( empty( $boats ) ) {
			echo '<div class="tc-empty-state tc-empty-compact"><p>' . esc_html__( 'Belum ada armada fastboat untuk dibandingkan.', 'travel-core' ) . '</p></div>';
			return;
		}

		$model = ! empty( $s['display_model'] ) ? sanitize_key( $s['display_model'] ) : 'table';
		?>
		<div class="tc-fb-comparison-wrap">
			<?php if ( 'cards' === $model ) : ?>
				<!-- MODEL 2: SIDE-BY-SIDE SPEC COLUMNS -->
				<div class="tc-fb-cmp-cards tc-grid tc-grid-cols-<?php echo esc_attr( (string) min( 4, max( 2, count( $boats ) ) ) ); ?>">
					<?php foreach ( $boats as $boat ) : ?>
						<?php
						$pid       = $boat->ID;
						$thumb_url = get_the_post_thumbnail_url( $pid, 'medium_large' );
						$operator  = trim( (string) get_post_meta( $pid, 'fb_operator', true ) );
						$badge     = trim( (string) get_post_meta( $pid, 'fb_badge', true ) );
						$harga     = trim( (string) get_post_meta( $pid, 'fb_harga_mulai', true ) );
						$rute      = trim( (string) get_post_meta( $pid, 'fb_rute_ringkas', true ) );
						$kapasitas = trim( (string) get_post_meta( $pid, 'fb_kapasitas', true ) );
						$mesin     = trim( (string) get_post_meta( $pid, 'fb_mesin', true ) );
						$kecepatan = trim( (string) get_post_meta( $pid, 'fb_kecepatan', true ) );
						$panjang   = trim( (string) get_post_meta( $pid, 'fb_panjang', true ) );
						$material  = trim( (string) get_post_meta( $pid, 'fb_material', true ) );
						$durasi    = trim( (string) get_post_meta( $pid, 'fb_durasi', true ) );
						$wa_url    = travel_core_get_fastboat_whatsapp_url( $pid );
						?>
						<div class="tc-fb-cmp-card">
							<div class="tc-fb-cmp-card-head">
								<?php if ( $thumb_url ) : ?>
									<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $boat->post_title ); ?>" class="tc-fb-cmp-thumb" loading="lazy" />
								<?php endif; ?>
								<?php if ( '' !== $badge ) : ?>
									<span class="tc-badge tc-badge-promo"><?php echo esc_html( $badge ); ?></span>
								<?php endif; ?>
								<h3 class="tc-fb-title"><a href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><?php echo esc_html( $boat->post_title ); ?></a></h3>
								<?php if ( '' !== $operator ) : ?>
									<span class="tc-fb-operator"><?php echo esc_html( $operator ); ?></span>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_price'] ) : ?>
									<strong class="tc-fb-price-value"><?php echo '' !== $harga ? esc_html( $harga ) : '—'; ?></strong>
								<?php endif; ?>
							</div>

							<ul class="tc-fb-cmp-list">
								<?php if ( 'yes' === $s['col_route'] ) : ?>
									<li><span><?php esc_html_e( 'Rute', 'travel-core' ); ?></span><strong><?php echo '' !== $rute ? esc_html( $rute ) : '—'; ?></strong></li>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_capacity'] ) : ?>
									<li><span><?php esc_html_e( 'Kapasitas', 'travel-core' ); ?></span><strong><?php echo '' !== $kapasitas ? esc_html( $kapasitas ) : '—'; ?></strong></li>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_engine'] ) : ?>
									<li><span><?php esc_html_e( 'Mesin', 'travel-core' ); ?></span><strong><?php echo '' !== $mesin ? esc_html( $mesin ) : '—'; ?></strong></li>
									<li><span><?php esc_html_e( 'Kecepatan', 'travel-core' ); ?></span><strong><?php echo '' !== $kecepatan ? esc_html( $kecepatan ) : '—'; ?></strong></li>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_hull'] ) : ?>
									<li><span><?php esc_html_e( 'Dimensi / Lambung', 'travel-core' ); ?></span><strong><?php echo esc_html( trim( $panjang . ( '' !== $panjang && '' !== $material ? ' · ' : '' ) . $material ) ?: '—' ); ?></strong></li>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_duration'] ) : ?>
									<li><span><?php esc_html_e( 'Waktu Tempuh', 'travel-core' ); ?></span><strong><?php echo '' !== $durasi ? esc_html( $durasi ) : '—'; ?></strong></li>
								<?php endif; ?>
							</ul>

							<div class="tc-fb-cmp-card-foot">
								<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa tc-btn-block tc-btn-sm">
									<i class="fa-brands fa-whatsapp"></i> <?php echo esc_html( $s['wa_text'] ); ?>
								</a>
								<a href="<?php echo esc_url( get_permalink( $pid ) ); ?>" class="tc-btn tc-btn-outline tc-btn-block tc-btn-sm">
									<?php esc_html_e( 'Detail Kapal', 'travel-core' ); ?>
								</a>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<!-- MODEL 1: HORIZONTAL COMPARISON TABLE -->
				<div class="tc-fb-cmp-scroll">
					<table class="tc-fb-cmp-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Armada Fastboat', 'travel-core' ); ?></th>
								<?php if ( 'yes' === $s['col_route'] ) : ?>
									<th><?php esc_html_e( 'Rute & Jadwal', 'travel-core' ); ?></th>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_capacity'] ) : ?>
									<th><?php esc_html_e( 'Kapasitas', 'travel-core' ); ?></th>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_engine'] ) : ?>
									<th><?php esc_html_e( 'Mesin & Kecepatan', 'travel-core' ); ?></th>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_hull'] ) : ?>
									<th><?php esc_html_e( 'Dimensi & Lambung', 'travel-core' ); ?></th>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_duration'] ) : ?>
									<th><?php esc_html_e( 'Durasi', 'travel-core' ); ?></th>
								<?php endif; ?>
								<?php if ( 'yes' === $s['col_price'] ) : ?>
									<th><?php esc_html_e( 'Harga Mulai', 'travel-core' ); ?></th>
								<?php endif; ?>
								<th><?php esc_html_e( 'Aksi', 'travel-core' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $boats as $boat ) : ?>
								<?php
								$pid       = $boat->ID;
								$thumb_url = get_the_post_thumbnail_url( $pid, 'thumbnail' );
								$operator  = trim( (string) get_post_meta( $pid, 'fb_operator', true ) );
								$rute      = trim( (string) get_post_meta( $pid, 'fb_rute_ringkas', true ) );
								$jadwal    = trim( (string) get_post_meta( $pid, 'fb_jadwal_ringkas', true ) );
								$kapasitas = trim( (string) get_post_meta( $pid, 'fb_kapasitas', true ) );
								$mesin     = trim( (string) get_post_meta( $pid, 'fb_mesin', true ) );
								$kecepatan = trim( (string) get_post_meta( $pid, 'fb_kecepatan', true ) );
								$panjang   = trim( (string) get_post_meta( $pid, 'fb_panjang', true ) );
								$material  = trim( (string) get_post_meta( $pid, 'fb_material', true ) );
								$durasi    = trim( (string) get_post_meta( $pid, 'fb_durasi', true ) );
								$harga     = trim( (string) get_post_meta( $pid, 'fb_harga_mulai', true ) );
								$wa_url    = travel_core_get_fastboat_whatsapp_url( $pid );
								?>
								<tr>
									<td>
										<div class="tc-fb-cmp-boat-cell">
											<?php if ( $thumb_url ) : ?>
												<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $boat->post_title ); ?>" loading="lazy" />
											<?php endif; ?>
											<div>
												<a href="<?php echo esc_url( get_permalink( $pid ) ); ?>" class="tc-fb-cmp-name"><?php echo esc_html( $boat->post_title ); ?></a>
												<?php if ( '' !== $operator ) : ?>
													<small><?php echo esc_html( $operator ); ?></small>
												<?php endif; ?>
											</div>
										</div>
									</td>
									<?php if ( 'yes' === $s['col_route'] ) : ?>
										<td>
											<strong><?php echo '' !== $rute ? esc_html( $rute ) : '—'; ?></strong>
											<?php if ( '' !== $jadwal ) : ?>
												<br /><small class="tc-muted"><?php echo esc_html( $jadwal ); ?></small>
											<?php endif; ?>
										</td>
									<?php endif; ?>
									<?php if ( 'yes' === $s['col_capacity'] ) : ?>
										<td><?php echo '' !== $kapasitas ? esc_html( $kapasitas ) : '—'; ?></td>
									<?php endif; ?>
									<?php if ( 'yes' === $s['col_engine'] ) : ?>
										<td>
											<?php echo '' !== $mesin ? esc_html( $mesin ) : '—'; ?>
											<?php if ( '' !== $kecepatan ) : ?>
												<br /><small class="tc-muted"><?php echo esc_html( $kecepatan ); ?></small>
											<?php endif; ?>
										</td>
									<?php endif; ?>
									<?php if ( 'yes' === $s['col_hull'] ) : ?>
										<td>
											<?php echo '' !== $panjang ? esc_html( $panjang ) : '—'; ?>
											<?php if ( '' !== $material ) : ?>
												<br /><small class="tc-muted"><?php echo esc_html( $material ); ?></small>
											<?php endif; ?>
										</td>
									<?php endif; ?>
									<?php if ( 'yes' === $s['col_duration'] ) : ?>
										<td><?php echo '' !== $durasi ? esc_html( $durasi ) : '—'; ?></td>
									<?php endif; ?>
									<?php if ( 'yes' === $s['col_price'] ) : ?>
										<td><strong class="tc-fb-price-value"><?php echo '' !== $harga ? esc_html( $harga ) : '—'; ?></strong></td>
									<?php endif; ?>
									<td>
										<div class="tc-fb-cmp-actions">
											<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="tc-btn tc-btn-wa tc-btn-sm">
												<i class="fa-brands fa-whatsapp"></i> <?php echo esc_html( $s['wa_text'] ); ?>
											</a>
											<a href="<?php echo esc_url( get_permalink( $pid ) ); ?>" class="tc-btn tc-btn-outline tc-btn-sm">
												<?php esc_html_e( 'Detail', 'travel-core' ); ?>
											</a>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
