<?php
/**
 * Elementor Widget 2: Tour Packages Listing Grid (`Packages_Grid_Widget`).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Class Packages_Grid_Widget
 */
class Packages_Grid_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'tc_packages_grid';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Tour Packages Grid', 'travel-core' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-posts-grid';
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
		return array( 'packages', 'tour', 'paket', 'grid', 'slider', 'carousel', 'wisata', 'travel' );
	}

	/**
	 * Helper to fetch `tour-categories` terms for control options.
	 *
	 * @return array
	 */
	private function get_tour_categories_options() {
		$options = array();
		$terms   = get_terms(
			array(
				'taxonomy'   => 'tour-categories',
				'hide_empty' => false,
			)
		);
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name . ' (' . $term->count . ')';
			}
		}
		return $options;
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Section 1: Layout & Skin.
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
				'default' => 'style-2',
				'options' => array(
					'style-1' => __( 'Style 1: Modern Overlay Card (Cover Card)', 'travel-core' ),
					'style-2' => __( 'Style 2: Clean Minimalist Card', 'travel-core' ),
					'style-3' => __( 'Style 3: Horizontal List Card', 'travel-core' ),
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
					'layout_mode'    => 'slider',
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
			'show_filter_tabs',
			array(
				'label'        => __( 'Tampilkan Filter Tab Kategori di Atas Grid', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'all_tab_label',
			array(
				'label'     => __( 'Label Tab "Semua"', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Semua Paket', 'travel-core' ),
				'condition' => array(
					'show_filter_tabs' => 'yes',
				),
			)
		);

		$this->add_control(
			'button_action',
			array(
				'label'   => __( 'Aksi Tombol Kartu', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'both',
				'options' => array(
					'permalink' => __( 'Halaman Detail Paket (Single Page)', 'travel-core' ),
					'whatsapp'  => __( 'Booking Langsung via WhatsApp', 'travel-core' ),
					'both'      => __( 'Tombol Detail + Ikon WhatsApp', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'   => __( 'Teks Tombol Detail', 'travel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Lihat Detail', 'travel-core' ),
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

		$this->add_control(
			'show_excerpt',
			array(
				'label'        => __( 'Tampilkan Kutipan Singkat (Excerpt)', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'no',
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

		$this->end_controls_section();

		// Section 2: Query Controls.
		$this->start_controls_section(
			'section_query',
			array(
				'label' => __( 'Query Paket Tour', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'posts_per_page',
			array(
				'label'   => __( 'Jumlah Paket Ditampilkan', 'travel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 6,
				'min'     => 1,
				'max'     => 50,
			)
		);

		$this->add_control(
			'selected_categories',
			array(
				'label'       => __( 'Filter Kategori (tour-categories)', 'travel-core' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $this->get_tour_categories_options(),
				'label_block' => true,
				'description' => __( 'Kosongkan untuk menampilkan semua kategori.', 'travel-core' ),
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
					'title'      => __( 'Judul Paket', 'travel-core' ),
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
				'label'   => __( 'Offset (Lewati X Post Pertama)', 'travel-core' ),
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
					'{{WRAPPER}} .tc-pkg-card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Warna Judul Paket', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-pkg-title a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => __( 'Warna Harga Utama', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-price-main' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_bg_color',
			array(
				'label'     => __( 'Warna Tombol Utama', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-btn-primary' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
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
			'post_type'      => 'packages',
			'post_status'    => 'publish',
			'posts_per_page' => ! empty( $s['posts_per_page'] ) ? absint( $s['posts_per_page'] ) : 6,
			'orderby'        => ! empty( $s['orderby'] ) ? sanitize_key( $s['orderby'] ) : 'date',
			'order'          => ! empty( $s['order'] ) ? sanitize_key( $s['order'] ) : 'DESC',
			'offset'         => ! empty( $s['offset'] ) ? absint( $s['offset'] ) : 0,
		);

		$selected_cats = ! empty( $s['selected_categories'] ) && is_array( $s['selected_categories'] ) ? $s['selected_categories'] : array();
		if ( ! empty( $selected_cats ) ) {
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => 'tour-categories',
					'field'    => 'slug',
					'terms'    => $selected_cats,
				),
			);
		}

		$query = new \WP_Query( $query_args );

		$is_slider  = isset( $s['layout_mode'] ) && 'slider' === $s['layout_mode'];
		$cols       = ! empty( $s['columns'] ) ? absint( $s['columns'] ) : 3;
		$grid_class = 'tc-grid tc-grid-cols-' . $cols;
		$loop       = ! isset( $s['slider_loop'] ) || 'yes' === $s['slider_loop'];
		$autoplay   = isset( $s['slider_autoplay'] ) && 'yes' === $s['slider_autoplay'];
		$speed      = isset( $s['slider_autoplay_speed'] ) ? max( 2000, absint( $s['slider_autoplay_speed'] ) ) : 5000;
		$arrows     = ! isset( $s['slider_arrows'] ) || 'yes' === $s['slider_arrows'];
		$dots       = ! isset( $s['slider_dots'] ) || 'yes' === $s['slider_dots'];
		?>
		<div class="tc-packages-grid-widget-wrap" data-tc-filterable-grid>

			<?php if ( ! $is_slider && 'yes' === $s['show_filter_tabs'] ) : ?>
				<?php
				$filter_terms = get_terms(
					array(
						'taxonomy'   => 'tour-categories',
						'hide_empty' => true,
						'slug'       => ! empty( $selected_cats ) ? $selected_cats : '',
					)
				);
				?>
				<?php if ( ! empty( $filter_terms ) && ! is_wp_error( $filter_terms ) ) : ?>
					<div class="tc-grid-filter-tabs" role="tablist">
						<button type="button" class="tc-filter-tab-btn is-active" data-tc-filter-cat="*">
							<?php echo esc_html( ! empty( $s['all_tab_label'] ) ? $s['all_tab_label'] : __( 'Semua Paket', 'travel-core' ) ); ?>
						</button>
						<?php foreach ( $filter_terms as $term ) : ?>
							<button type="button" class="tc-filter-tab-btn" data-tc-filter-cat="<?php echo esc_attr( $term->slug ); ?>">
								<?php echo esc_html( $term->name ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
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
						aria-label="<?php esc_attr_e( 'Slider paket tour', 'travel-core' ); ?>"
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
						travel_core_render_package_card(
							get_the_ID(),
							array(
								'card_style'    => ! empty( $s['card_style'] ) ? $s['card_style'] : 'style-2',
								'button_action' => ! empty( $s['button_action'] ) ? $s['button_action'] : 'both',
								'button_text'   => ! empty( $s['button_text'] ) ? $s['button_text'] : __( 'Lihat Detail', 'travel-core' ),
								'wa_text'       => ! empty( $s['wa_text'] ) ? $s['wa_text'] : __( 'Booking WA', 'travel-core' ),
								'show_excerpt'  => ( 'yes' === $s['show_excerpt'] ),
								'short_price'   => ( ! isset( $s['short_price'] ) || 'yes' === $s['short_price'] ),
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
					<p><?php esc_html_e( 'Belum ada paket tour yang dipublikasikan.', 'travel-core' ); ?></p>
				</div>
			<?php endif; ?>

		</div>
		<?php
	}
}
