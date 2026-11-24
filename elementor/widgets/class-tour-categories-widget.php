<?php
/**
 * Elementor Widget 4: Tour Categories / Destination Showcase (`Tour_Categories_Grid_Widget`).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Class Tour_Categories_Grid_Widget
 */
class Tour_Categories_Grid_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'tc_tour_categories_grid';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Tour Categories & Destinations', 'travel-core' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-image-box';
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
		return array( 'categories', 'destination', 'tour', 'kategori', 'destinasi', 'foto' );
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Pengaturan Kategori Destinasi', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'card_style',
			array(
				'label'   => __( 'Desain Kartu Kategori', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => array(
					'style-1' => __( 'Style 1: Destination Overlay Card', 'travel-core' ),
					'style-2' => __( 'Style 2: Clean Boxed Card', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Jumlah Kolom (Desktop)', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '4',
				'options' => array(
					'2' => __( '2 Kolom', 'travel-core' ),
					'3' => __( '3 Kolom', 'travel-core' ),
					'4' => __( '4 Kolom', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'number',
			array(
				'label'   => __( 'Jumlah Maksimal Kategori', 'travel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 8,
				'min'     => 1,
				'max'     => 24,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Urutkan Berdasarkan', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'name',
				'options' => array(
					'name'    => __( 'Nama Kategori', 'travel-core' ),
					'count'   => __( 'Jumlah Paket', 'travel-core' ),
					'term_id' => __( 'Tanggal Dibuat (ID)', 'travel-core' ),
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
					'ASC'  => __( 'Menaik (A-Z / Terkecil)', 'travel-core' ),
					'DESC' => __( 'Menurun (Z-A / Terbanyak)', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'hide_empty',
			array(
				'label'        => __( 'Sembunyikan Kategori Kosong', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'show_count',
			array(
				'label'        => __( 'Tampilkan Badge Jumlah Paket', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'count_suffix',
			array(
				'label'     => __( 'Label Satuan Jumlah', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Paket Tour', 'travel-core' ),
				'condition' => array(
					'show_count' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_description',
			array(
				'label'        => __( 'Tampilkan Deskripsi Singkat', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'explore_text',
			array(
				'label'       => __( 'Teks Tautan Jelajahi', 'travel-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Jelajahi Paket', 'travel-core' ),
				'placeholder' => __( 'Kosongkan untuk menyembunyikan', 'travel-core' ),
			)
		);

		$this->end_controls_section();

		// STYLE TAB.
		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'Gaya Kartu Kategori', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'card_height',
			array(
				'label'      => __( 'Tinggi Kartu (px)', 'travel-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 180,
						'max' => 560,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .tc-cat-card-style-1' => 'height: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'card_style' => 'style-1',
				),
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'      => __( 'Tinggi Gambar (px)', 'travel-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 140,
						'max' => 380,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .tc-cat-card-style-2 .tc-cat-media' => 'height: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'card_style' => 'style-2',
				),
			)
		);

		$this->add_control(
			'image_position',
			array(
				'label'     => __( 'Posisi Fokus Gambar (Cover)', 'travel-core' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'center center',
				'options'   => array(
					'center center' => __( 'Tengah (Default)', 'travel-core' ),
					'center top'    => __( 'Atas (Cocok untuk Potret)', 'travel-core' ),
					'center bottom' => __( 'Bawah', 'travel-core' ),
					'left center'   => __( 'Kiri', 'travel-core' ),
					'right center'  => __( 'Kanan', 'travel-core' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .tc-cat-media img' => 'object-position: {{VALUE}} !important;',
				),
			)
		);

		$this->add_responsive_control(
			'card_gap',
			array(
				'label'      => __( 'Jarak Antar Kartu (px)', 'travel-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .tc-tour-categories-widget-wrap .tc-grid' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'border_radius',
			array(
				'label'      => __( 'Border Radius', 'travel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .tc-cat-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

		$allowed_orderby = array( 'name', 'count', 'term_id' );
		$orderby         = ! empty( $s['orderby'] ) && in_array( $s['orderby'], $allowed_orderby, true ) ? $s['orderby'] : 'name';
		$order           = ( ! empty( $s['order'] ) && 'DESC' === strtoupper( $s['order'] ) ) ? 'DESC' : 'ASC';

		$terms = get_terms(
			array(
				'taxonomy'   => 'tour-categories',
				'hide_empty' => ( 'yes' === $s['hide_empty'] ),
				'number'     => ! empty( $s['number'] ) ? absint( $s['number'] ) : 8,
				'orderby'    => $orderby,
				'order'      => $order,
			)
		);

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			echo '<div class="tc-empty-state tc-empty-compact"><p>' . esc_html__( 'Belum ada kategori tour (tour-categories) yang dibuat.', 'travel-core' ) . '</p></div>';
			return;
		}

		$cols         = ! empty( $s['columns'] ) ? absint( $s['columns'] ) : 4;
		$style        = ! empty( $s['card_style'] ) ? $s['card_style'] : 'style-1';
		$grid_class   = 'tc-grid tc-grid-cols-' . $cols;
		$suffix       = ! empty( $s['count_suffix'] ) ? $s['count_suffix'] : __( 'Paket Tour', 'travel-core' );
		$show_desc    = ( isset( $s['show_description'] ) && 'yes' === $s['show_description'] );
		$explore_text = isset( $s['explore_text'] ) ? trim( (string) $s['explore_text'] ) : __( 'Jelajahi Paket', 'travel-core' );
		?>
		<div class="tc-tour-categories-widget-wrap">
			<div class="<?php echo esc_attr( $grid_class ); ?>">
				<?php foreach ( $terms as $term ) : ?>
					<?php
					$img_url   = travel_core_get_term_image_url( $term->term_id, 'foto', 'large' );
					$term_link = get_term_link( $term );
					if ( is_wp_error( $term_link ) ) {
						continue;
					}
					$term_desc = trim( wp_strip_all_tags( (string) $term->description ) );
					?>
					<a href="<?php echo esc_url( $term_link ); ?>" class="tc-cat-card tc-cat-card-<?php echo esc_attr( $style ); ?>">
						<div class="tc-cat-media">
							<?php if ( ! empty( $img_url ) ) : ?>
								<img class="tc-cat-img" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" loading="lazy" decoding="async" />
							<?php else : ?>
								<div class="tc-media-placeholder"><i class="fa-solid fa-compass"></i></div>
							<?php endif; ?>
							<div class="tc-cat-overlay"></div>
						</div>

						<?php if ( 'yes' === $s['show_count'] ) : ?>
							<span class="tc-cat-count-badge">
								<?php echo esc_html( $term->count . ' ' . $suffix ); ?>
							</span>
						<?php endif; ?>

						<div class="tc-cat-content">
							<h3 class="tc-cat-title"><?php echo esc_html( $term->name ); ?></h3>
							<?php if ( $show_desc && '' !== $term_desc ) : ?>
								<p class="tc-cat-desc"><?php echo esc_html( $term_desc ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $explore_text ) : ?>
								<span class="tc-cat-explore">
									<span><?php echo esc_html( $explore_text ); ?></span>
									<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
								</span>
							<?php endif; ?>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
