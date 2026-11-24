<?php
/**
 * Elementor Widget 1: Smart Tour & Transport Search Box (`Travel_Search_Filter_Widget`).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;

/**
 * Class Travel_Search_Filter_Widget
 */
class Travel_Search_Filter_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'tc_travel_search_filter';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Smart Tour & Transport Search', 'travel-core' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-search';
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
		return array( 'search', 'filter', 'tour', 'transport', 'ota', 'travel', 'cari' );
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Section 1: Mode & Layout.
		$this->start_controls_section(
			'section_mode_layout',
			array(
				'label' => __( 'Mode & Layout Pencarian', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'search_mode',
			array(
				'label'   => __( 'Mode Pencarian', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'dual',
				'options' => array(
					'dual'      => __( 'Mode 1: Dual-Tab OTA Search Bar (Tour + Transport)', 'travel-core' ),
					'packages'  => __( 'Mode 2: Tour Packages Search Only', 'travel-core' ),
					'transport' => __( 'Mode 3: Transport / Car Rental Search Only', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'layout_style',
			array(
				'label'   => __( 'Gaya Tampilan (Layout Style)', 'travel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => array(
					'style-1' => __( 'Style 1: Horizontal Floating Bar', 'travel-core' ),
					'style-2' => __( 'Style 2: Glassmorphism Hero Card', 'travel-core' ),
					'style-3' => __( 'Style 3: Vertical Sidebar Filter Box', 'travel-core' ),
				),
			)
		);

		$this->add_control(
			'active_tab',
			array(
				'label'     => __( 'Tab Aktif Default', 'travel-core' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'packages',
				'options'   => array(
					'packages'  => __( 'Paket Tour', 'travel-core' ),
					'transport' => __( 'Sewa Mobil / Transport', 'travel-core' ),
				),
				'condition' => array(
					'search_mode' => 'dual',
				),
			)
		);

		$this->add_control(
			'tab_tour_label',
			array(
				'label'     => __( 'Label Tab Paket Tour', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( '🏝️ Cari Paket Tour', 'travel-core' ),
				'condition' => array(
					'search_mode' => 'dual',
				),
			)
		);

		$this->add_control(
			'tab_transport_label',
			array(
				'label'     => __( 'Label Tab Sewa Mobil', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( '🚗 Cari Sewa Mobil', 'travel-core' ),
				'condition' => array(
					'search_mode' => 'dual',
				),
			)
		);

		$this->end_controls_section();

		// Section 2: Tour Packages Search Fields.
		$this->start_controls_section(
			'section_tour_fields',
			array(
				'label'     => __( 'Field Pencarian Paket Tour', 'travel-core' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => array(
					'search_mode' => array( 'dual', 'packages' ),
				),
			)
		);

		$this->add_control(
			'show_tour_keyword',
			array(
				'label'        => __( 'Tampilkan Input Kata Kunci', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'tour_keyword_label',
			array(
				'label'     => __( 'Label Kata Kunci', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Kata Kunci', 'travel-core' ),
				'condition' => array(
					'show_tour_keyword' => 'yes',
				),
			)
		);

		$this->add_control(
			'tour_keyword_placeholder',
			array(
				'label'     => __( 'Placeholder Kata Kunci', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Mau liburan ke mana?', 'travel-core' ),
				'condition' => array(
					'show_tour_keyword' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_tour_category',
			array(
				'label'        => __( 'Tampilkan Pilihan Kategori (tour-categories)', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'tour_category_label',
			array(
				'label'     => __( 'Label Kategori', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Kategori Tour', 'travel-core' ),
				'condition' => array(
					'show_tour_category' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_tour_lokasi',
			array(
				'label'        => __( 'Tampilkan Pilihan Lokasi (Meta: lokasi)', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'tour_lokasi_label',
			array(
				'label'     => __( 'Label Lokasi', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Destinasi / Lokasi', 'travel-core' ),
				'condition' => array(
					'show_tour_lokasi' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_tour_durasi',
			array(
				'label'        => __( 'Tampilkan Pilihan Durasi (Meta: durasi)', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'tour_durasi_label',
			array(
				'label'     => __( 'Label Durasi', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Durasi Tour', 'travel-core' ),
				'condition' => array(
					'show_tour_durasi' => 'yes',
				),
			)
		);

		$this->add_control(
			'tour_btn_text',
			array(
				'label'   => __( 'Teks Tombol Submit Tour', 'travel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Cari Paket', 'travel-core' ),
			)
		);

		$this->end_controls_section();

		// Section 3: Transport Search Fields.
		$this->start_controls_section(
			'section_transport_fields',
			array(
				'label'     => __( 'Field Pencarian Transport / Mobil', 'travel-core' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => array(
					'search_mode' => array( 'dual', 'transport' ),
				),
			)
		);

		$this->add_control(
			'show_trn_keyword',
			array(
				'label'        => __( 'Tampilkan Input Nama Kendaraan', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'trn_keyword_label',
			array(
				'label'     => __( 'Label Nama Kendaraan', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Nama Kendaraan', 'travel-core' ),
				'condition' => array(
					'show_trn_keyword' => 'yes',
				),
			)
		);

		$this->add_control(
			'trn_keyword_placeholder',
			array(
				'label'     => __( 'Placeholder Nama Kendaraan', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Cari nama mobil, misal: Avanza, Hiace...', 'travel-core' ),
				'condition' => array(
					'show_trn_keyword' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_trn_seat',
			array(
				'label'        => __( 'Tampilkan Pilihan Kapasitas (Meta: seat)', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'trn_seat_label',
			array(
				'label'     => __( 'Label Kapasitas Seat', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Kapasitas Seat', 'travel-core' ),
				'condition' => array(
					'show_trn_seat' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_trn_mtat',
			array(
				'label'        => __( 'Tampilkan Pilihan Transmisi (Meta: mtat)', 'travel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Ya', 'travel-core' ),
				'label_off'    => __( 'Tidak', 'travel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'trn_mtat_label',
			array(
				'label'     => __( 'Label Transmisi', 'travel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Transmisi', 'travel-core' ),
				'condition' => array(
					'show_trn_mtat' => 'yes',
				),
			)
		);

		$this->add_control(
			'trn_btn_text',
			array(
				'label'   => __( 'Teks Tombol Submit Transport', 'travel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Cari Mobil', 'travel-core' ),
			)
		);

		$this->end_controls_section();

		// STYLE TAB: Container, Tabs, Inputs, & Submit Button.
		$this->start_controls_section(
			'section_style_container',
			array(
				'label' => __( 'Container & Box', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'surface_bg_color',
			array(
				'label'     => __( 'Warna Background Kotak', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-box-surface' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'surface_border_radius',
			array(
				'label'      => __( 'Border Radius Kotak', 'travel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .tc-search-box-surface' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'surface_box_shadow',
				'selector' => '{{WRAPPER}} .tc-search-box-surface',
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

		$this->start_controls_section(
			'section_style_tabs',
			array(
				'label'     => __( 'Tab Switcher', 'travel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'search_mode' => 'dual',
				),
			)
		);

		$this->add_control(
			'tab_active_bg',
			array(
				'label'     => __( 'Background Tab Aktif', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-tab-btn.is-active' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'tab_active_color',
			array(
				'label'     => __( 'Warna Teks Tab Aktif', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-tab-btn.is-active' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'tab_inactive_bg',
			array(
				'label'     => __( 'Background Tab Non-Aktif', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-tab-btn:not(.is-active)' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'tab_inactive_color',
			array(
				'label'     => __( 'Warna Teks Tab Non-Aktif', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-tab-btn:not(.is-active)' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_inputs_btn',
			array(
				'label' => __( 'Input Fields & Tombol Cari', 'travel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'label_color',
			array(
				'label'     => __( 'Warna Label Field', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-field-label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'input_bg_color',
			array(
				'label'     => __( 'Background Input / Select', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-control' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'input_text_color',
			array(
				'label'     => __( 'Warna Teks Input / Select', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-control' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'submit_btn_bg',
			array(
				'label'     => __( 'Warna Tombol Submit', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-submit-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'submit_btn_text_color',
			array(
				'label'     => __( 'Warna Teks Tombol Submit', 'travel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tc-search-submit-btn' => 'color: {{VALUE}};',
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

		travel_core_render_search_box(
			array(
				'search_mode'              => ! empty( $s['search_mode'] ) ? $s['search_mode'] : 'dual',
				'layout_style'             => ! empty( $s['layout_style'] ) ? $s['layout_style'] : 'style-1',
				'active_tab'               => ! empty( $s['active_tab'] ) ? $s['active_tab'] : 'packages',
				'tab_tour_label'           => ! empty( $s['tab_tour_label'] ) ? $s['tab_tour_label'] : __( '🏝️ Cari Paket Tour', 'travel-core' ),
				'tab_transport_label'      => ! empty( $s['tab_transport_label'] ) ? $s['tab_transport_label'] : __( '🚗 Cari Sewa Mobil', 'travel-core' ),
				'show_tour_keyword'        => ( 'yes' === $s['show_tour_keyword'] ),
				'tour_keyword_label'       => ! empty( $s['tour_keyword_label'] ) ? $s['tour_keyword_label'] : __( 'Kata Kunci', 'travel-core' ),
				'tour_keyword_placeholder' => ! empty( $s['tour_keyword_placeholder'] ) ? $s['tour_keyword_placeholder'] : __( 'Mau liburan ke mana?', 'travel-core' ),
				'show_tour_category'       => ( 'yes' === $s['show_tour_category'] ),
				'tour_category_label'      => ! empty( $s['tour_category_label'] ) ? $s['tour_category_label'] : __( 'Kategori Tour', 'travel-core' ),
				'show_tour_lokasi'         => ( 'yes' === $s['show_tour_lokasi'] ),
				'tour_lokasi_label'        => ! empty( $s['tour_lokasi_label'] ) ? $s['tour_lokasi_label'] : __( 'Destinasi / Lokasi', 'travel-core' ),
				'show_tour_durasi'         => ( 'yes' === $s['show_tour_durasi'] ),
				'tour_durasi_label'        => ! empty( $s['tour_durasi_label'] ) ? $s['tour_durasi_label'] : __( 'Durasi Tour', 'travel-core' ),
				'tour_btn_text'            => ! empty( $s['tour_btn_text'] ) ? $s['tour_btn_text'] : __( 'Cari Paket', 'travel-core' ),
				'show_trn_keyword'         => ( 'yes' === $s['show_trn_keyword'] ),
				'trn_keyword_label'        => ! empty( $s['trn_keyword_label'] ) ? $s['trn_keyword_label'] : __( 'Nama Kendaraan', 'travel-core' ),
				'trn_keyword_placeholder'  => ! empty( $s['trn_keyword_placeholder'] ) ? $s['trn_keyword_placeholder'] : __( 'Cari nama mobil, misal: Avanza, Hiace...', 'travel-core' ),
				'show_trn_seat'            => ( 'yes' === $s['show_trn_seat'] ),
				'trn_seat_label'           => ! empty( $s['trn_seat_label'] ) ? $s['trn_seat_label'] : __( 'Kapasitas Seat', 'travel-core' ),
				'show_trn_mtat'            => ( 'yes' === $s['show_trn_mtat'] ),
				'trn_mtat_label'           => ! empty( $s['trn_mtat_label'] ) ? $s['trn_mtat_label'] : __( 'Transmisi', 'travel-core' ),
				'trn_btn_text'             => ! empty( $s['trn_btn_text'] ) ? $s['trn_btn_text'] : __( 'Cari Mobil', 'travel-core' ),
			)
		);
	}
}
