<?php
/**
 * Elementor Free Widget: Fastboat Fleet Grid & Slider (`Fastboat_Grid_Widget`).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Class Fastboat_Grid_Widget
 */
class Fastboat_Grid_Widget extends Widget_Base {

	public function get_name() {
		return 'tc_fastboat_grid';
	}

	public function get_title() {
		return __( 'Fastboat Fleet Grid & Slider', 'travel-core' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return array( 'travel-core-addons' );
	}

	public function get_keywords() {
		return array( 'fastboat', 'boat', 'kapal', 'ferry', 'gili', 'nusa penida', 'grid', 'slider', 'fleet' );
	}

	/**
	 * Fetch available `fastboat-routes` taxonomy options for query control.
	 *
	 * @return array
	 */
	private function get_route_options() {
		$options = array( '' => __( 'Semua Rute', 'travel-core' ) );
		$terms   = get_terms(
			array(
				'taxonomy'   => 'fastboat-routes',
				'hide_empty' => false,
			)
		);
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name;
			}
		}
		return $options;
	}

	protected function register_controls() {
		// Section 1: Layout & Card Skin.
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => __( 'Model Kartu & Layout', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'card_style',
			array(
				'label'   => __( 'Desain Kartu (Card Skin)', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => array(
					'style-1' => __( 'Style 1: Modern Maritime (Spec Grid + Deskripsi)', 'travel-core' ),
					'style-2' => __( 'Style 2: Tabbed Showroom (Spesifikasi / Deskripsi / Fasilitas)', 'travel-core' ),
					'style-3' => __( 'Style 3: Horizontal OTA List', 'travel-core' ),
					'style-4' => __( 'Style 4: Visual Overlay Showcase', 'travel-core' ),
					'style-5' => __( 'Style 5: Compact Quick-Book', 'travel-core' ),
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
					'grid'   => __( 'Grid', 'travel-core' ),
					'slider' => __( 'Slider / Carousel Horizontal', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Jumlah Kolom / Slide (Desktop)', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => array(
					'1' => __( '1 Kolom', 'travel-core' ),
					'2' => __( '2 Kolom', 'travel-core' ),
					'3' => __( '3 Kolom', 'travel-core' ),
					'4' => __( '4 Kolom', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'show_route_tabs',
			array(
				'label'        => __( 'Tampilkan Tab Filter Rute', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => array(
					'layout_mode' => 'grid',
				),
			)
		);

		$this->add_control(
			'slider_arrows',
			array(
				'label'        => __( 'Panah Navigasi Slider', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout_mode' => 'slider' ),
			)
		);

		$this->add_control(
			'slider_dots',
			array(
				'label'        => __( 'Dot Navigasi Slider', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout_mode' => 'slider' ),
			)
		);

		$this->add_control(
			'slider_autoplay',
			array(
				'label'        => __( 'Autoplay', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => array( 'layout_mode' => 'slider' ),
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
				'label'        => __( 'Loop Slider', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout_mode' => 'slider' ),
			)
		);

		$this->end_controls_section();

		// Section 2: Elemen Konten Kartu.
		$this->start_controls_section(
			'section_elements',
			array(
				'label' => __( 'Elemen Kartu & Tombol', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_description',
			array(
				'label'        => __( 'Tampilkan Deskripsi Singkat', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_specs',
			array(
				'label'        => __( 'Tampilkan Spesifikasi Kapal', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_price',
			array(
				'label'        => __( 'Tampilkan Harga Tiket', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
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
				'condition'    => array( 'show_price' => 'yes' ),
			)
		);

		$this->add_control(
			'show_detail_btn',
			array(
				'label'        => __( 'Tampilkan Tombol Detail Kapal', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'detail_text',
			array(
				'label'     => __( 'Teks Tombol Detail', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Detail Kapal', 'travel-core' ),
				'condition' => array( 'show_detail_btn' => 'yes' ),
			)
		);

		$this->add_control(
			'wa_text',
			array(
				'label'   => __( 'Teks Tombol WhatsApp', 'travel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Booking WA', 'travel-core' ),
			)
		);

		$this->end_controls_section();

		// Section 3: Query.
		$this->start_controls_section(
			'section_query',
			array(
				'label' => __( 'Query Armada Fastboat', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'route_slug',
			array(
				'label'   => __( 'Filter Rute Fastboat', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => $this->get_route_options(),
			)
		);

		$this->add_control(
			'posts_per_page',
			array(
				'label'   => __( 'Jumlah Kapal Ditampilkan', 'travel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 6,
				'min'     => 1,
				'max'     => 50,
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
					'date'       => __( 'Tanggal Publikasi', 'travel-core' ),
					'title'      => __( 'Nama Kapal', 'travel-core' ),
					'rand'       => __( 'Acak (Random)', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'Arah Urutan', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'ASC',
				'options' => array(
					'ASC'  => __( 'Menaik (ASC)', 'travel-core' ),
					'DESC' => __( 'Menurun (DESC)', 'travel-core' ),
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
			'section_style',
			array(
				'label' => __( 'Gaya & Warna Kartu', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg_color',
			array(
				'label'     => __( 'Warna Background Kartu', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Warna Judul Kapal', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-title a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => __( 'Warna Harga Tiket', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-price-value' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'spec_tile_bg',
			array(
				'label'     => __( 'Background Kotak Spesifikasi', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-fb-spec-tile, {{WRAPPER}} .tc-fb-spec-chip' => 'background-color: {{VALUE}};',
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

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$query_args = array(
			'post_type'      => 'fastboat',
			'post_status'    => 'publish',
			'posts_per_page' => ! empty( $s['posts_per_page'] ) ? absint( $s['posts_per_page'] ) : 6,
			'orderby'        => ! empty( $s['orderby'] ) ? sanitize_key( $s['orderby'] ) : 'menu_order',
			'order'          => ! empty( $s['order'] ) ? sanitize_key( $s['order'] ) : 'ASC',
			'offset'         => ! empty( $s['offset'] ) ? absint( $s['offset'] ) : 0,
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

		$query      = new \WP_Query( $query_args );
		$is_slider  = isset( $s['layout_mode'] ) && 'slider' === $s['layout_mode'];
		$card_style = ! empty( $s['card_style'] ) ? sanitize_key( $s['card_style'] ) : 'style-1';
		$cols       = ! empty( $s['columns'] ) ? absint( $s['columns'] ) : 3;
		if ( 'style-3' === $card_style && ! $is_slider && 3 === $cols ) {
			$grid_class = 'tc-grid tc-archive-list';
		} else {
			$grid_class = 'tc-grid tc-grid-cols-' . $cols;
		}

		$show_tabs = ! $is_slider && isset( $s['show_route_tabs'] ) && 'yes' === $s['show_route_tabs'];
		$routes    = $show_tabs ? get_terms( array( 'taxonomy' => 'fastboat-routes', 'hide_empty' => true ) ) : array();
		$loop      = ! isset( $s['slider_loop'] ) || 'yes' === $s['slider_loop'];
		$autoplay  = isset( $s['slider_autoplay'] ) && 'yes' === $s['slider_autoplay'];
		$speed     = isset( $s['slider_autoplay_speed'] ) ? max( 2000, absint( $s['slider_autoplay_speed'] ) ) : 5000;
		$arrows    = ! isset( $s['slider_arrows'] ) || 'yes' === $s['slider_arrows'];
		$dots      = ! isset( $s['slider_dots'] ) || 'yes' === $s['slider_dots'];
		?>
		<div class="tc-fastboat-grid-widget-wrap" <?php echo $show_tabs ? 'data-tc-fb-filterable-grid' : ''; ?>>
			<?php if ( $show_tabs && ! empty( $routes ) && ! is_wp_error( $routes ) ) : ?>
				<div class="tc-filter-tabs tc-fb-route-tabs">
					<button type="button" class="tc-filter-tab is-active" data-tc-fb-filter-route="*">
						<?php esc_html_e( 'Semua Rute', 'travel-core' ); ?>
					</button>
					<?php foreach ( $routes as $route ) : ?>
						<button type="button" class="tc-filter-tab" data-tc-fb-filter-route="<?php echo esc_attr( $route->slug ); ?>">
							<?php echo esc_html( $route->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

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
						aria-label="<?php esc_attr_e( 'Slider armada fastboat', 'travel-core' ); ?>"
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
						travel_core_render_fastboat_card(
							get_the_ID(),
							array(
								'card_style'       => $card_style,
								'show_description' => ( 'yes' === $s['show_description'] ),
								'show_specs'       => ( 'yes' === $s['show_specs'] ),
								'show_price'       => ( 'yes' === $s['show_price'] ),
								'short_price'      => ( ! isset( $s['short_price'] ) || 'yes' === $s['short_price'] ),
								'show_detail_btn'  => ( 'yes' === $s['show_detail_btn'] ),
								'detail_text'      => ! empty( $s['detail_text'] ) ? $s['detail_text'] : __( 'Detail Kapal', 'travel-core' ),
								'wa_text'          => ! empty( $s['wa_text'] ) ? $s['wa_text'] : __( 'Booking WA', 'travel-core' ),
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
					<p><?php esc_html_e( 'Belum ada armada fastboat yang dipublikasikan.', 'travel-core' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
