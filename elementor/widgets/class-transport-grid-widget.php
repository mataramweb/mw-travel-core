<?php
/**
 * Elementor Widget 3: Car Rental / Transport Listing Grid (`Transport_Grid_Widget`).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Class Transport_Grid_Widget
 */
class Transport_Grid_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'tc_transport_grid';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Transport & Car Rental Grid', 'travel-core' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'travel-core-addons' );
	}

	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'transport', 'car', 'rental', 'mobil', 'sewa', 'accordion', 'grid', 'slider', 'carousel', 'popup', 'modal', 'quickview' );
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Section 1: Card Skin & Layout.
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => __( 'Gaya Kartu & Layout Grid', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'card_style',
			array(
				'label'   => __( 'Desain Kartu (Card Skin)', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => array(
					'default' => __( 'Default (Ikuti Pengaturan Arsip Transport Travel Core)', 'travel-core' ),
					'style-1' => __( 'Style 1: Akordeon Spesifikasi (Accordion)', 'travel-core' ),
					'style-2' => __( 'Style 2: Tab Harga & Fasilitas (Showroom)', 'travel-core' ),
					'style-3' => __( 'Style 3: Harga Langsung (Direct Pricing)', 'travel-core' ),
					'style-4' => __( 'Style 4: Simple Clean + Popup Detail', 'travel-core' ),
					'style-5' => __( 'Style 5: Compact Quick-View + Popup Detail', 'travel-core' ),
					'style-6' => __( 'Style 6: Daftar Horizontal OTA + Popup Detail', 'travel-core' ),
					'style-7' => __( 'Style 7: Visual Overlay + Popup Detail', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'layout_mode',
			array(
				'label'   => __( 'Mode Tampilan', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => array(
					'grid'   => __( 'Grid (default)', 'travel-core' ),
					'slider' => __( 'Slider / Carousel Horizontal', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Jumlah Kolom / Slide Tampil (Desktop)', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => array(
					'1' => __( '1 Kolom / Slide', 'travel-core' ),
					'2' => __( '2 Kolom / Slide', 'travel-core' ),
					'3' => __( '3 Kolom / Slide', 'travel-core' ),
					'4' => __( '4 Kolom / Slide', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'slider_arrows',
			array(
				'label'        => __( 'Tampilkan Panah Navigasi', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'layout_mode' => 'slider',
				),
			)
		);

		$this->add_control(
			'slider_dots',
			array(
				'label'        => __( 'Tampilkan Dot Navigasi', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'layout_mode' => 'slider',
				),
			)
		);

		$this->add_control(
			'slider_autoplay',
			array(
				'label'        => __( 'Autoplay', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => array(
					'layout_mode' => 'slider',
				),
			)
		);

		$this->add_control(
			'slider_autoplay_speed',
			array(
				'label'     => __( 'Jeda Autoplay (ms)', 'travel-core' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 5000,
				'min'       => 2000,
				'max'       => 15000,
				'step'      => 500,
				'condition' => array(
					'layout_mode'     => 'slider',
					'slider_autoplay' => 'yes',
				),
			)
		);

		$this->add_control(
			'slider_loop',
			array(
				'label'        => __( 'Loop (Kembali ke Slide Pertama)', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'layout_mode' => 'slider',
				),
			)
		);

		$this->add_control(
			'open_first_accordion',
			array(
				'label'        => __( 'Buka Accordion "Harga" Secara Default', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => array(
					'card_style' => 'style-1',
				),
			)
		);

		$this->add_control(
			'wa_text',
			array(
				'label'   => __( 'Teks Tombol WhatsApp', 'travel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Sewa via WhatsApp', 'travel-core' ),
			)
		);

		$this->add_control(
			'show_detail_btn',
			array(
				'label'        => __( 'Tampilkan Tombol Detail Unit', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'short_price',
			array(
				'label'        => __( 'Ringkas Harga (1,5Jt / 750rb)', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'detail_text',
			array(
				'label'     => __( 'Teks Tombol Detail', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Detail Unit', 'travel-core' ),
				'condition' => array(
					'show_detail_btn' => 'yes',
				),
			)
		);

		$this->add_control(
			'detail_action',
			array(
				'label'   => __( 'Aksi Klik Detail / Kartu', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => array(
					'auto'      => __( 'Otomatis (Popup untuk Style 4–7, Halaman untuk Style 1–3)', 'travel-core' ),
					'popup'     => __( 'Selalu Buka Popup Detail (Quick View)', 'travel-core' ),
					'permalink' => __( 'Buka Halaman Detail Unit', 'travel-core' ),
				),
			)
		);

		$this->end_controls_section();

		// Section 2: Query Controls.
		$this->start_controls_section(
			'section_query',
			array(
				'label' => __( 'Query Unit Transport', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'posts_per_page',
			array(
				'label'   => __( 'Jumlah Unit Ditampilkan', 'travel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 6,
				'min'     => 1,
				'max'     => 50,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Urutkan Berdasarkan (Order By)', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'       => __( 'Tanggal Publikasi', 'travel-core' ),
					'title'      => __( 'Nama Kendaraan', 'travel-core' ),
					'menu_order' => __( 'Menu Order', 'travel-core' ),
					'rand'       => __( 'Acak (Random)', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'Arah Urutan (Order)', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => array(
					'DESC' => __( 'Terbaru / Menurun (DESC)', 'travel-core' ),
					'ASC'  => __( 'Terlama / Menaik (ASC)', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'offset',
			array(
				'label'   => __( 'Offset', 'travel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 0,
				'min'     => 0,
			)
		);

		$this->end_controls_section();

		// STYLE TAB.
		$this->start_controls_section(
			'section_style_cards',
			array(
				'label' => __( 'Desain & Warna Kartu', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg_color',
			array(
				'label'     => __( 'Warna Background Kartu', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-trn-card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Warna Nama Kendaraan', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-trn-title a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => __( 'Warna Harga Mulai Dari', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-trn-price-value' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'spec_pill_bg',
			array(
				'label'     => __( 'Background Pill Spesifikasi (Seat/CC/MTAT)', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-trn-spec-pill' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'wa_btn_bg',
			array(
				'label'     => __( 'Warna Tombol WhatsApp', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-btn-wa' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'widget_padding_top',
			array(
				'label'      => __( 'Jarak Atas Widget (px)', 'travel-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 160,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}}' => 'padding-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'widget_padding_bottom',
			array(
				'label'      => __( 'Jarak Bawah Widget (px)', 'travel-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 160,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}}' => 'padding-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output.
	 */
	protected function render() {
		$s = $this->get_settings_for_display();

		$query_args = array(
			'post_type'      => 'transport',
			'post_status'    => 'publish',
			'posts_per_page' => ! empty( $s['posts_per_page'] ) ? absint( $s['posts_per_page'] ) : 6,
			'orderby'        => ! empty( $s['orderby'] ) ? sanitize_key( $s['orderby'] ) : 'date',
			'order'          => ! empty( $s['order'] ) ? sanitize_key( $s['order'] ) : 'DESC',
			'offset'         => ! empty( $s['offset'] ) ? absint( $s['offset'] ) : 0,
		);

		$query      = new \WP_Query( $query_args );
		$is_slider  = isset( $s['layout_mode'] ) && 'slider' === $s['layout_mode'];
		$cols       = ! empty( $s['columns'] ) ? absint( $s['columns'] ) : 3;
		$grid_class = 'tc-grid tc-grid-cols-' . $cols;
		$loop       = ! isset( $s['slider_loop'] ) || 'yes' === $s['slider_loop'];
		$autoplay   = isset( $s['slider_autoplay'] ) && 'yes' === $s['slider_autoplay'];
		$speed      = isset( $s['slider_autoplay_speed'] ) ? max( 2000, absint( $s['slider_autoplay_speed'] ) ) : 5000;
		$arrows     = ! isset( $s['slider_arrows'] ) || 'yes' === $s['slider_arrows'];
		$dots       = ! isset( $s['slider_dots'] ) || 'yes' === $s['slider_dots'];
		?>
		<div class="tc-transport-grid-widget-wrap">
			<?php if ( $query->have_posts() ) : ?>
				<?php if ( $is_slider ) : ?>
					<div
						class="tc-card-slider tc-card-slider--cols-<?php echo esc_attr( (string) $cols ); ?>"
						data-tc-card-slider
						data-cols="<?php echo esc_attr( (string) $cols ); ?>"
						data-loop="<?php echo $loop ? '1' : '0'; ?>"
						data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
						data-speed="<?php echo esc_attr( (string) $speed ); ?>"
						role="region"
						aria-roledescription="carousel"
						aria-label="<?php esc_attr_e( 'Slider unit transport', 'travel-core' ); ?>"
					>
						<div class="tc-card-slider-viewport" style="--tc-slides:<?php echo esc_attr( (string) $cols ); ?>">
				<?php else : ?>
					<div class="<?php echo esc_attr( $grid_class ); ?>">
				<?php endif; ?>
					<?php
					while ( $query->have_posts() ) :
						$query->the_post();
						if ( $is_slider ) {
							echo '<div class="tc-card-slide" role="group" aria-roledescription="slide">';
						}
						$allowed_styles = function_exists( 'travel_core_get_transport_card_styles' )
							? travel_core_get_transport_card_styles()
							: array( 'style-1', 'style-2', 'style-3', 'style-4', 'style-5', 'style-6', 'style-7' );
						$card_style_val = ! empty( $s['card_style'] ) ? sanitize_key( (string) $s['card_style'] ) : 'default';
						if ( 'default' === $card_style_val || ! in_array( $card_style_val, $allowed_styles, true ) ) {
							$card_style_val = travel_core_get_setting( 'transport_archive_style', 'style-1' );
						}
						$detail_action = ! empty( $s['detail_action'] ) ? sanitize_key( (string) $s['detail_action'] ) : 'auto';
						travel_core_render_transport_card(
							get_the_ID(),
							array(
								'card_style'            => $card_style_val,
								'open_first_accordion'  => ( 'yes' === $s['open_first_accordion'] ),
								'wa_text'               => ! empty( $s['wa_text'] ) ? $s['wa_text'] : __( 'Sewa via WhatsApp', 'travel-core' ),
								'show_detail_btn'       => ( 'yes' === $s['show_detail_btn'] ),
								'detail_text'           => ! empty( $s['detail_text'] ) ? $s['detail_text'] : __( 'Detail Unit', 'travel-core' ),
								'detail_action'         => $detail_action,
								'short_price'           => ( ! isset( $s['short_price'] ) || 'yes' === $s['short_price'] ),
							)
						);
						if ( $is_slider ) {
							echo '</div>';
						}
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php if ( $is_slider ) : ?>
					<?php if ( $arrows ) : ?>
						<button type="button" class="tc-card-slider-arrow tc-card-slider-prev" data-tc-slide-dir="-1" aria-label="<?php esc_attr_e( 'Kartu sebelumnya', 'travel-core' ); ?>">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
						<button type="button" class="tc-card-slider-arrow tc-card-slider-next" data-tc-slide-dir="1" aria-label="<?php esc_attr_e( 'Kartu berikutnya', 'travel-core' ); ?>">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
					<?php endif; ?>
					<?php if ( $dots ) : ?>
						<div class="tc-card-slider-dots" data-tc-slider-dots role="tablist" aria-label="<?php esc_attr_e( 'Navigasi kartu', 'travel-core' ); ?>"></div>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			<?php else : ?>
				<div class="tc-empty-state tc-empty-compact">
					<p><?php esc_html_e( 'Belum ada unit kendaraan yang dipublikasikan.', 'travel-core' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
