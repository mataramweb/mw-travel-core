<?php
/**
 * Admin Settings Page for Travel Core & Elementor Addons.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Travel_Core_Settings_Page
 */
class Travel_Core_Settings_Page {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_Settings_Page|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_Settings_Page
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menus' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_filter( 'display_post_states', array( $this, 'add_transport_archive_post_state' ), 10, 2 );
	}

	/**
	 * Display a state badge next to the Page selected as the default Transport Archive.
	 *
	 * @param array   $post_states Existing post states.
	 * @param WP_Post $post        Current post object.
	 * @return array
	 */
	public function add_transport_archive_post_state( $post_states, $post ) {
		if ( 'page' !== $post->post_type ) {
			return $post_states;
		}

		$trn_page_id = absint( travel_core_get_setting( 'transport_archive_page_id', 0 ) );
		if ( $trn_page_id > 0 && (int) $post->ID === $trn_page_id ) {
			$post_states['tc_transport_archive_page'] = __( 'Halaman Arsip Transport', 'travel-core' );
		}

		return $post_states;
	}

	/**
	 * Register the settings page as a top-level admin menu, plus a shortcut
	 * under the Packages menu.
	 */
	public function register_menus() {
		add_menu_page(
			__( 'Travel Core Settings', 'travel-core' ),
			__( 'Travel Core', 'travel-core' ),
			'manage_options',
			'travel-core-settings',
			array( $this, 'render_settings_page' ),
			'dashicons-airplane',
			58
		);

		add_submenu_page(
			'travel-core-settings',
			__( 'Pengaturan Travel Core', 'travel-core' ),
			__( 'Pengaturan', 'travel-core' ),
			'manage_options',
			'travel-core-settings',
			array( $this, 'render_settings_page' )
		);

		if ( travel_core_is_post_type_menu_visible( 'packages' ) ) {
			add_submenu_page(
				'edit.php?post_type=packages',
				__( 'Pengaturan Travel Core', 'travel-core' ),
				__( 'Pengaturan Travel', 'travel-core' ),
				'manage_options',
				'travel-core-settings',
				array( $this, 'render_settings_page' )
			);
		}
	}

	/**
	 * Register option group and sanitization callback.
	 */
	public function register_settings() {
		register_setting(
			'travel_core_settings_group',
			'travel_core_settings',
			array(
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
			)
		);
	}

	/**
	 * Sanitize settings array before saving.
	 *
	 * @param array $input Raw input values.
	 * @return array Sanitized settings.
	 */
	public function sanitize_settings( $input ) {
		$defaults = travel_core_get_default_settings();
		$output   = array();

		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$output['whatsapp_number']         = isset( $input['whatsapp_number'] ) ? sanitize_text_field( $input['whatsapp_number'] ) : $defaults['whatsapp_number'];
		$output['whatsapp_greeting_pkg']   = isset( $input['whatsapp_greeting_pkg'] ) ? sanitize_textarea_field( $input['whatsapp_greeting_pkg'] ) : $defaults['whatsapp_greeting_pkg'];
		$output['whatsapp_greeting_trn']   = isset( $input['whatsapp_greeting_trn'] ) ? sanitize_textarea_field( $input['whatsapp_greeting_trn'] ) : $defaults['whatsapp_greeting_trn'];
		$output['agency_name']             = isset( $input['agency_name'] ) ? sanitize_text_field( $input['agency_name'] ) : $defaults['agency_name'];
		$output['agency_phone']            = isset( $input['agency_phone'] ) ? sanitize_text_field( $input['agency_phone'] ) : $defaults['agency_phone'];
		$output['agency_email']            = isset( $input['agency_email'] ) ? sanitize_email( $input['agency_email'] ) : $defaults['agency_email'];
		$output['agency_address']          = isset( $input['agency_address'] ) ? sanitize_text_field( $input['agency_address'] ) : $defaults['agency_address'];
		$output['primary_color']           = isset( $input['primary_color'] ) ? sanitize_hex_color( $input['primary_color'] ) : $defaults['primary_color'];
		$output['secondary_color']         = isset( $input['secondary_color'] ) ? sanitize_hex_color( $input['secondary_color'] ) : $defaults['secondary_color'];
		$output['packages_archive_title']  = isset( $input['packages_archive_title'] ) ? sanitize_text_field( $input['packages_archive_title'] ) : $defaults['packages_archive_title'];
		$output['packages_archive_desc']   = isset( $input['packages_archive_desc'] ) ? sanitize_textarea_field( $input['packages_archive_desc'] ) : $defaults['packages_archive_desc'];
		$output['packages_hero_bg']        = isset( $input['packages_hero_bg'] ) ? esc_url_raw( $input['packages_hero_bg'] ) : '';
		$output['packages_archive_style']  = isset( $input['packages_archive_style'] ) && in_array( $input['packages_archive_style'], array( 'style-1', 'style-2', 'style-3' ), true ) ? $input['packages_archive_style'] : $defaults['packages_archive_style'];
		$allowed_trn_styles = function_exists( 'travel_core_get_transport_card_styles' )
			? travel_core_get_transport_card_styles()
			: array( 'style-1', 'style-2', 'style-3', 'style-4', 'style-5', 'style-6', 'style-7' );

		$output['transport_archive_title']       = isset( $input['transport_archive_title'] ) ? sanitize_text_field( $input['transport_archive_title'] ) : $defaults['transport_archive_title'];
		$output['transport_archive_desc']        = isset( $input['transport_archive_desc'] ) ? sanitize_textarea_field( $input['transport_archive_desc'] ) : $defaults['transport_archive_desc'];
		$output['transport_hero_bg']             = isset( $input['transport_hero_bg'] ) ? esc_url_raw( $input['transport_hero_bg'] ) : '';
		$output['transport_archive_style']       = isset( $input['transport_archive_style'] ) && in_array( $input['transport_archive_style'], $allowed_trn_styles, true ) ? $input['transport_archive_style'] : $defaults['transport_archive_style'];
		$output['transport_archive_page_id']     = isset( $input['transport_archive_page_id'] ) ? absint( $input['transport_archive_page_id'] ) : 0;
		$output['transport_archive_columns']     = isset( $input['transport_archive_columns'] ) && in_array( (string) $input['transport_archive_columns'], array( 'auto', '2', '3', '4' ), true ) ? (string) $input['transport_archive_columns'] : $defaults['transport_archive_columns'];
		$output['transport_archive_orderby']     = isset( $input['transport_archive_orderby'] ) && in_array( (string) $input['transport_archive_orderby'], array( 'menu_order', 'date_desc', 'title_asc', 'title_desc' ), true ) ? (string) $input['transport_archive_orderby'] : $defaults['transport_archive_orderby'];
		$output['transport_archive_detail_action'] = isset( $input['transport_archive_detail_action'] ) && in_array( (string) $input['transport_archive_detail_action'], array( 'auto', 'popup', 'permalink' ), true ) ? (string) $input['transport_archive_detail_action'] : $defaults['transport_archive_detail_action'];
		$output['transport_archive_open_first']  = ! empty( $input['transport_archive_open_first'] ) ? 1 : 0;
		$output['transport_archive_show_search'] = ! empty( $input['transport_archive_show_search'] ) ? 1 : 0;
		$output['transport_archive_show_detail'] = ! empty( $input['transport_archive_show_detail'] ) ? 1 : 0;
		$output['archive_posts_per_page']        = isset( $input['archive_posts_per_page'] ) ? max( 1, absint( $input['archive_posts_per_page'] ) ) : 9;

		// Preserve Fastboat settings & sanitize visible post types menu toggles.
		$existing_opts = get_option( 'travel_core_settings', array() );
		foreach ( array( 'whatsapp_greeting_fb', 'fastboat_archive_title', 'fastboat_archive_desc', 'fastboat_hero_bg', 'fastboat_archive_style' ) as $fb_key ) {
			if ( isset( $input[ $fb_key ] ) ) {
				$output[ $fb_key ] = sanitize_text_field( $input[ $fb_key ] );
			} elseif ( is_array( $existing_opts ) && isset( $existing_opts[ $fb_key ] ) ) {
				$output[ $fb_key ] = $existing_opts[ $fb_key ];
			}
		}

		$managed_cpts        = function_exists( 'travel_core_get_managed_post_types' ) ? travel_core_get_managed_post_types() : array();
		$visible_post_types  = array();
		$raw_visible         = isset( $input['visible_post_types'] ) && is_array( $input['visible_post_types'] ) ? $input['visible_post_types'] : array();
		foreach ( $managed_cpts as $pt_slug => $pt_meta ) {
			$visible_post_types[ $pt_slug ] = ! empty( $raw_visible[ $pt_slug ] ) ? 1 : 0;
		}
		$output['visible_post_types'] = $visible_post_types;

		if ( empty( $output['primary_color'] ) ) {
			$output['primary_color'] = $defaults['primary_color'];
		}
		if ( empty( $output['secondary_color'] ) ) {
			$output['secondary_color'] = $defaults['secondary_color'];
		}

		// Sync brand colors & contact info with MW Engine Theme options (`mwe_theme_layout_options`).
		$mwe_opts = get_option( 'mwe_theme_layout_options', array() );
		if ( is_array( $mwe_opts ) ) {
			$mwe_opts['primary_color']   = $output['primary_color'];
			$mwe_opts['secondary_color'] = $output['secondary_color'];
			$mwe_opts['topbar_phone']    = $output['agency_phone'];
			$mwe_opts['topbar_email']    = $output['agency_email'];
			$mwe_opts['topbar_address']  = $output['agency_address'];
			update_option( 'mwe_theme_layout_options', $mwe_opts );
		}

		Travel_Core_Search_Filter::clear_all_transients();

		return $output;
	}

	/**
	 * Render the Settings Page UI.
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$pkg_counts  = wp_count_posts( 'packages' );
		$trn_counts  = wp_count_posts( 'transport' );
		$fb_counts   = wp_count_posts( 'fastboat' );
		$term_counts = wp_count_terms( array( 'taxonomy' => 'tour-categories', 'hide_empty' => false ) );

		$published_pkg  = isset( $pkg_counts->publish ) ? absint( $pkg_counts->publish ) : 0;
		$published_trn  = isset( $trn_counts->publish ) ? absint( $trn_counts->publish ) : 0;
		$published_fb   = isset( $fb_counts->publish ) ? absint( $fb_counts->publish ) : 0;
		$total_terms    = ! is_wp_error( $term_counts ) ? absint( $term_counts ) : 0;
		$managed_cpts   = travel_core_get_managed_post_types();

		$pkg_style         = travel_core_get_setting( 'packages_archive_style', 'style-2' );
		$trn_style         = travel_core_get_setting( 'transport_archive_style', 'style-1' );
		$trn_page_id       = absint( travel_core_get_setting( 'transport_archive_page_id', 0 ) );
		$trn_columns       = (string) travel_core_get_setting( 'transport_archive_columns', 'auto' );
		$trn_orderby       = (string) travel_core_get_setting( 'transport_archive_orderby', 'menu_order' );
		$trn_detail_action = (string) travel_core_get_setting( 'transport_archive_detail_action', 'auto' );
		$trn_open_first    = ! empty( travel_core_get_setting( 'transport_archive_open_first', 0 ) );
		$trn_show_search = (bool) travel_core_get_setting( 'transport_archive_show_search', 1 );
		$trn_show_detail = (bool) travel_core_get_setting( 'transport_archive_show_detail', 1 );
		?>
		<div class="wrap tc-settings-wrap tc-settings-modern">

			<?php if ( isset( $_GET['settings-updated'] ) ) : ?>
				<div class="tc-toast" role="status">
					<span class="dashicons dashicons-yes-alt"></span>
					<?php esc_html_e( 'Pengaturan Travel Core berhasil disimpan.', 'travel-core' ); ?>
				</div>
			<?php endif; ?>

			<header class="tc-hero">
				<div class="tc-hero-copy">
					<span class="tc-hero-kicker"><?php esc_html_e( 'TRAVEL CORE', 'travel-core' ); ?></span>
					<h1>
						<?php esc_html_e( 'Travel Core & Elementor Addons', 'travel-core' ); ?>
						<span class="tc-version-pill">v<?php echo esc_html( TRAVEL_CORE_VERSION ); ?></span>
					</h1>
					<p><?php esc_html_e( 'Mesin inti katalog Paket Tour & Sewa Mobil. Kelola kontak booking, template WhatsApp, warna brand, dan hero arsip dari satu tempat.', 'travel-core' ); ?></p>
				</div>
				<div class="tc-hero-side">
					<span class="tc-hero-status"><span class="tc-hero-dot"></span><?php esc_html_e( 'Plugin aktif', 'travel-core' ); ?></span>
					<div class="tc-hero-actions">
						<a class="tc-hero-btn" href="<?php echo esc_url( get_post_type_archive_link( 'packages' ) ); ?>" target="_blank" rel="noopener noreferrer">
							<span class="dashicons dashicons-external"></span>
							<?php esc_html_e( 'Katalog Paket', 'travel-core' ); ?>
						</a>
						<a class="tc-hero-btn" href="<?php echo esc_url( travel_core_get_transport_archive_url() ); ?>" target="_blank" rel="noopener noreferrer">
							<span class="dashicons dashicons-external"></span>
							<?php esc_html_e( 'Katalog Transport', 'travel-core' ); ?>
						</a>
						<?php if ( current_user_can( 'update_plugins' ) ) : ?>
							<a class="tc-hero-btn" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=travel_core_check_update' ), 'travel_core_check_update' ) ); ?>">
								<span class="dashicons dashicons-update"></span>
								<?php esc_html_e( 'Cek Pembaruan', 'travel-core' ); ?>
							</a>
						<?php endif; ?>
						<a class="tc-hero-btn" href="<?php echo esc_url( admin_url( 'admin.php?page=travel-core-translations' ) ); ?>">
							<span class="dashicons dashicons-translation"></span>
							<?php esc_html_e( 'Editor Bahasa (.po/.mo)', 'travel-core' ); ?>
						</a>
					</div>
				</div>
			</header>

			<form method="post" action="options.php" class="tc-modern-grid">
				<?php settings_fields( 'travel_core_settings_group' ); ?>

				<div class="tc-panel">
					<nav class="tc-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Bagian pengaturan Travel Core', 'travel-core' ); ?>">
						<button type="button" class="tc-tab is-active" role="tab" aria-selected="true" data-tc-tab="kontak"><?php esc_html_e( 'WhatsApp & Kontak', 'travel-core' ); ?></button>
						<button type="button" class="tc-tab" role="tab" aria-selected="false" data-tc-tab="arsip"><?php esc_html_e( 'Arsip & Warna', 'travel-core' ); ?></button>
						<button type="button" class="tc-tab" role="tab" aria-selected="false" data-tc-tab="modul"><?php esc_html_e( 'Modul & Menu Admin', 'travel-core' ); ?></button>
					</nav>

					<section class="tc-tab-panel is-active" role="tabpanel" data-tc-panel="kontak">
						<div class="tc-card">
							<div class="tc-card-head">
								<h2><?php esc_html_e( 'Identitas & Booking WhatsApp', 'travel-core' ); ?></h2>
								<p><?php esc_html_e( 'Nomor dan identitas agensi dipakai otomatis pada tombol booking paket, sewa mobil, dan kalkulator.', 'travel-core' ); ?></p>
							</div>

							<div class="tc-grid tc-grid-2">
								<div class="tc-field">
									<label class="tc-field-label" for="tc-whatsapp-number">
										<strong><?php esc_html_e( 'Nomor WhatsApp Utama', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Format internasional 62… tanpa tanda +.', 'travel-core' ); ?></small>
									</label>
									<input type="text" id="tc-whatsapp-number" name="travel_core_settings[whatsapp_number]" class="tc-input" value="<?php echo esc_attr( travel_core_get_setting( 'whatsapp_number' ) ); ?>" placeholder="6281234567890" />
								</div>
								<div class="tc-field">
									<label class="tc-field-label" for="tc-agency-name">
										<strong><?php esc_html_e( 'Nama Brand / Travel Agency', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Ditampilkan pada elemen identitas dan pesan otomatis.', 'travel-core' ); ?></small>
									</label>
									<input type="text" id="tc-agency-name" name="travel_core_settings[agency_name]" class="tc-input" value="<?php echo esc_attr( travel_core_get_setting( 'agency_name' ) ); ?>" />
								</div>
							</div>

							<div class="tc-grid tc-grid-3">
								<div class="tc-field">
									<label class="tc-field-label" for="tc-agency-phone"><strong><?php esc_html_e( 'Telepon Tampil', 'travel-core' ); ?></strong></label>
									<input type="text" id="tc-agency-phone" name="travel_core_settings[agency_phone]" class="tc-input" value="<?php echo esc_attr( travel_core_get_setting( 'agency_phone' ) ); ?>" />
								</div>
								<div class="tc-field">
									<label class="tc-field-label" for="tc-agency-email"><strong><?php esc_html_e( 'Email Resmi', 'travel-core' ); ?></strong></label>
									<input type="email" id="tc-agency-email" name="travel_core_settings[agency_email]" class="tc-input" value="<?php echo esc_attr( travel_core_get_setting( 'agency_email' ) ); ?>" />
								</div>
								<div class="tc-field">
									<label class="tc-field-label" for="tc-agency-address"><strong><?php esc_html_e( 'Alamat Kantor', 'travel-core' ); ?></strong></label>
									<input type="text" id="tc-agency-address" name="travel_core_settings[agency_address]" class="tc-input" value="<?php echo esc_attr( travel_core_get_setting( 'agency_address' ) ); ?>" />
								</div>
							</div>
						</div>

						<div class="tc-card">
							<div class="tc-card-head">
								<h2><?php esc_html_e( 'Template Pesan WhatsApp', 'travel-core' ); ?></h2>
								<p><?php esc_html_e( 'Pesan otomatis saat pengunjung menekan tombol booking. Variabel akan diganti sesuai item yang dibuka.', 'travel-core' ); ?></p>
							</div>

							<div class="tc-grid tc-grid-2">
								<div class="tc-field">
									<label class="tc-field-label" for="tc-greeting-pkg">
										<strong><?php esc_html_e( 'Pesan Paket Tour', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Variabel: {title}, {url}, {harga}, {durasi}', 'travel-core' ); ?></small>
									</label>
									<textarea id="tc-greeting-pkg" name="travel_core_settings[whatsapp_greeting_pkg]" rows="4" class="tc-textarea"><?php echo esc_textarea( travel_core_get_setting( 'whatsapp_greeting_pkg' ) ); ?></textarea>
								</div>
								<div class="tc-field">
									<label class="tc-field-label" for="tc-greeting-trn">
										<strong><?php esc_html_e( 'Pesan Sewa Mobil', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Variabel: {title}, {url}', 'travel-core' ); ?></small>
									</label>
									<textarea id="tc-greeting-trn" name="travel_core_settings[whatsapp_greeting_trn]" rows="4" class="tc-textarea"><?php echo esc_textarea( travel_core_get_setting( 'whatsapp_greeting_trn' ) ); ?></textarea>
								</div>
							</div>
						</div>
					</section>

					<section class="tc-tab-panel" role="tabpanel" data-tc-panel="arsip" hidden>
						<div class="tc-card">
							<div class="tc-card-head">
								<h2><?php esc_html_e( 'Warna Brand & Jumlah Item', 'travel-core' ); ?></h2>
								<p><?php esc_html_e( 'Warna disinkronkan dengan tema dan Elementor. Jumlah item mengatur banyaknya kartu pada halaman arsip.', 'travel-core' ); ?></p>
							</div>

							<div class="tc-grid tc-grid-3">
								<div class="tc-field">
									<span class="tc-field-label"><strong><?php esc_html_e( 'Warna Utama', 'travel-core' ); ?></strong><small><?php esc_html_e( 'Primary accent', 'travel-core' ); ?></small></span>
									<label class="tc-color-field">
										<input type="color" name="travel_core_settings[primary_color]" value="<?php echo esc_attr( travel_core_get_setting( 'primary_color', '#0D5CE8' ) ); ?>" />
										<span><?php echo esc_html( travel_core_get_setting( 'primary_color', '#0D5CE8' ) ); ?></span>
									</label>
								</div>
								<div class="tc-field">
									<span class="tc-field-label"><strong><?php esc_html_e( 'Warna Sekunder', 'travel-core' ); ?></strong><small><?php esc_html_e( 'Badge & highlight', 'travel-core' ); ?></small></span>
									<label class="tc-color-field">
										<input type="color" name="travel_core_settings[secondary_color]" value="<?php echo esc_attr( travel_core_get_setting( 'secondary_color', '#f59e0b' ) ); ?>" />
										<span><?php echo esc_html( travel_core_get_setting( 'secondary_color', '#f59e0b' ) ); ?></span>
									</label>
								</div>
								<div class="tc-field">
									<label class="tc-field-label" for="tc-per-page">
										<strong><?php esc_html_e( 'Item per Halaman', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Berlaku untuk arsip paket dan transport.', 'travel-core' ); ?></small>
									</label>
									<input type="number" id="tc-per-page" min="1" max="48" name="travel_core_settings[archive_posts_per_page]" class="tc-input" value="<?php echo esc_attr( travel_core_get_setting( 'archive_posts_per_page', 9 ) ); ?>" />
								</div>
							</div>
						</div>

						<div class="tc-card">
							<div class="tc-card-head">
								<h2><?php esc_html_e( 'Model Desain Arsip Paket Tour', 'travel-core' ); ?></h2>
								<p><?php esc_html_e( 'Pilih tampilan kartu pada arsip /packages/ dan halaman kategori tour.', 'travel-core' ); ?></p>
							</div>

							<div class="tc-grid tc-grid-3">
								<label class="tc-model-card">
									<input type="radio" name="travel_core_settings[packages_archive_style]" value="style-2" <?php checked( $pkg_style, 'style-2' ); ?> />
									<span class="tc-model-preview tc-mp--minimal" aria-hidden="true">
										<span class="tc-mp-media"></span>
										<span class="tc-mp-body"><i></i><i></i><i></i></span>
									</span>
									<span class="tc-model-copy">
										<strong><?php esc_html_e( 'Grid Minimalis', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Kartu bersih dengan durasi, lokasi, dan harga. Cocok untuk katalog padat.', 'travel-core' ); ?></small>
									</span>
								</label>

								<label class="tc-model-card">
									<input type="radio" name="travel_core_settings[packages_archive_style]" value="style-1" <?php checked( $pkg_style, 'style-1' ); ?> />
									<span class="tc-model-preview tc-mp--overlay" aria-hidden="true">
										<span class="tc-mp-media"></span>
										<span class="tc-mp-body"><i></i><i></i></span>
									</span>
									<span class="tc-model-copy">
										<strong><?php esc_html_e( 'Overlay Foto', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Foto penuh dengan teks dan harga di atasnya. Paling menonjol secara visual.', 'travel-core' ); ?></small>
									</span>
								</label>

								<label class="tc-model-card">
									<input type="radio" name="travel_core_settings[packages_archive_style]" value="style-3" <?php checked( $pkg_style, 'style-3' ); ?> />
									<span class="tc-model-preview tc-mp--list" aria-hidden="true">
										<span class="tc-mp-media"></span>
										<span class="tc-mp-body"><i></i><i></i><i></i></span>
									</span>
									<span class="tc-model-copy">
										<strong><?php esc_html_e( 'Daftar Horizontal', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Satu kartu per baris dengan foto di kiri dan ringkasan paket di kanan.', 'travel-core' ); ?></small>
									</span>
								</label>
							</div>
						</div>

						<div class="tc-card">
							<div class="tc-card-head">
								<h2><?php esc_html_e( 'Model Desain Arsip Transport', 'travel-core' ); ?></h2>
								<p><?php esc_html_e( 'Pilih tampilan kartu armada pada arsip /transport/ maupun default widget Elementor.', 'travel-core' ); ?></p>
							</div>

							<div class="tc-model-group">
								<span class="tc-model-group-label"><?php esc_html_e( 'Gaya Lengkap (Detail Langsung di Kartu)', 'travel-core' ); ?></span>
								<div class="tc-grid tc-grid-3">
									<label class="tc-model-card">
										<input type="radio" name="travel_core_settings[transport_archive_style]" value="style-1" <?php checked( $trn_style, 'style-1' ); ?> />
										<span class="tc-model-preview tc-mp--accordion" aria-hidden="true">
											<span class="tc-mp-media"></span>
											<span class="tc-mp-body"><i></i><i></i></span>
										</span>
										<span class="tc-model-copy">
											<strong><?php esc_html_e( 'Akordeon Spesifikasi', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Harga dan fasilitas dibuka-tutup. Ringkas saat banyak unit.', 'travel-core' ); ?></small>
										</span>
									</label>

									<label class="tc-model-card">
										<input type="radio" name="travel_core_settings[transport_archive_style]" value="style-2" <?php checked( $trn_style, 'style-2' ); ?> />
										<span class="tc-model-preview tc-mp--tabs" aria-hidden="true">
											<span class="tc-mp-media"></span>
											<span class="tc-mp-body"><i></i><i></i><i></i></span>
										</span>
										<span class="tc-model-copy">
											<strong><?php esc_html_e( 'Tab Harga & Fasilitas', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Panel tab untuk berpindah antara tarif sewa dan fasilitas unit.', 'travel-core' ); ?></small>
										</span>
									</label>

									<label class="tc-model-card">
										<input type="radio" name="travel_core_settings[transport_archive_style]" value="style-3" <?php checked( $trn_style, 'style-3' ); ?> />
										<span class="tc-model-preview tc-mp--direct" aria-hidden="true">
											<span class="tc-mp-media"></span>
											<span class="tc-mp-body"><i></i><i></i><i></i></span>
										</span>
										<span class="tc-model-copy">
											<strong><?php esc_html_e( 'Harga Langsung', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Tarif dan fasilitas langsung terlihat tanpa klik tambahan.', 'travel-core' ); ?></small>
										</span>
									</label>
								</div>
							</div>

							<div class="tc-model-group">
								<span class="tc-model-group-label"><?php esc_html_e( 'Gaya Simpel + Popup Detail (Quick View)', 'travel-core' ); ?></span>
								<div class="tc-grid tc-grid-2">
									<label class="tc-model-card">
										<input type="radio" name="travel_core_settings[transport_archive_style]" value="style-4" <?php checked( $trn_style, 'style-4' ); ?> />
										<span class="tc-model-preview tc-mp--simple-clean" aria-hidden="true">
											<span class="tc-mp-media"></span>
											<span class="tc-mp-body"><i></i><i></i><i></i></span>
										</span>
										<span class="tc-model-copy">
											<strong><?php esc_html_e( 'Simple Clean', 'travel-core' ); ?> <span class="tc-model-pill"><?php esc_html_e( 'Popup', 'travel-core' ); ?></span></strong>
											<small><?php esc_html_e( 'Kartu bersih dengan 3 spek inti, baris harga rapi, dan tombol Detail Popup + WA sejajar.', 'travel-core' ); ?></small>
										</span>
									</label>

									<label class="tc-model-card">
										<input type="radio" name="travel_core_settings[transport_archive_style]" value="style-5" <?php checked( $trn_style, 'style-5' ); ?> />
										<span class="tc-model-preview tc-mp--compact-qv" aria-hidden="true">
											<span class="tc-mp-media"></span>
											<span class="tc-mp-body"><i></i><i></i><i></i></span>
										</span>
										<span class="tc-model-copy">
											<strong><?php esc_html_e( 'Compact Quick-View', 'travel-core' ); ?> <span class="tc-model-pill"><?php esc_html_e( 'Popup', 'travel-core' ); ?></span></strong>
											<small><?php esc_html_e( 'Paling ringkas untuk grid 3–4 kolom atau slider, lengkap ikon intip cepat & tombol WA.', 'travel-core' ); ?></small>
										</span>
									</label>

									<label class="tc-model-card">
										<input type="radio" name="travel_core_settings[transport_archive_style]" value="style-6" <?php checked( $trn_style, 'style-6' ); ?> />
										<span class="tc-model-preview tc-mp--horizontal-ota" aria-hidden="true">
											<span class="tc-mp-media"></span>
											<span class="tc-mp-body"><i></i><i></i><i></i></span>
											<span class="tc-mp-side"><i></i><i></i></span>
										</span>
										<span class="tc-model-copy">
											<strong><?php esc_html_e( 'Daftar Horizontal OTA', 'travel-core' ); ?> <span class="tc-model-pill"><?php esc_html_e( 'Popup', 'travel-core' ); ?></span></strong>
											<small><?php esc_html_e( '3 zona ala OTA (foto kiri, spek tengah, harga & CTA kanan + Popup Detail).', 'travel-core' ); ?></small>
										</span>
									</label>

									<label class="tc-model-card">
										<input type="radio" name="travel_core_settings[transport_archive_style]" value="style-7" <?php checked( $trn_style, 'style-7' ); ?> />
										<span class="tc-model-preview tc-mp--trn-overlay" aria-hidden="true">
											<span class="tc-mp-media"></span>
											<span class="tc-mp-body"><i></i><i></i></span>
										</span>
										<span class="tc-model-copy">
											<strong><?php esc_html_e( 'Visual Overlay', 'travel-core' ); ?> <span class="tc-model-pill"><?php esc_html_e( 'Popup', 'travel-core' ); ?></span></strong>
											<small><?php esc_html_e( 'Foto armada penuh dengan pill kapasitas, harga kontras & tombol Popup.', 'travel-core' ); ?></small>
										</span>
									</label>
								</div>
							</div>

							<div class="tc-subcard">
								<div class="tc-subcard-head">
									<h3><?php esc_html_e( 'Pengaturan Default Arsip Transport', 'travel-core' ); ?></h3>
									<p><?php esc_html_e( 'Atur halaman katalog default, jumlah kolom, urutan armada, aksi detail, dan elemen tampilan bawaan untuk Arsip Transport.', 'travel-core' ); ?></p>
								</div>

								<div class="tc-grid tc-grid-2">
									<div class="tc-field">
										<label class="tc-field-label" for="tc-transport-page-id">
											<strong><?php esc_html_e( 'Halaman Arsip Transport Default', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Memilih halaman WordPress otomatis menjadikannya URL katalog & template Arsip Transport default.', 'travel-core' ); ?></small>
										</label>
										<?php
										wp_dropdown_pages(
											array(
												'name'              => 'travel_core_settings[transport_archive_page_id]',
												'id'                => 'tc-transport-page-id',
												'class'             => 'tc-input',
												'selected'          => $trn_page_id, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
												'show_option_none'  => __( '— Arsip Bawaan Plugin (/transport/) —', 'travel-core' ),
												'option_none_value' => '0',
											)
										);
										?>
									</div>

									<div class="tc-field">
										<label class="tc-field-label" for="tc-transport-columns">
											<strong><?php esc_html_e( 'Jumlah Kolom Default', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Atur jumlah kartu armada per baris pada tampilan desktop.', 'travel-core' ); ?></small>
										</label>
										<select id="tc-transport-columns" name="travel_core_settings[transport_archive_columns]" class="tc-input">
											<option value="auto" <?php selected( $trn_columns, 'auto' ); ?>><?php esc_html_e( 'Otomatis (3 tanpa sidebar / 2 dengan sidebar)', 'travel-core' ); ?></option>
											<option value="2" <?php selected( $trn_columns, '2' ); ?>><?php esc_html_e( '2 Kolom', 'travel-core' ); ?></option>
											<option value="3" <?php selected( $trn_columns, '3' ); ?>><?php esc_html_e( '3 Kolom', 'travel-core' ); ?></option>
											<option value="4" <?php selected( $trn_columns, '4' ); ?>><?php esc_html_e( '4 Kolom', 'travel-core' ); ?></option>
										</select>
									</div>

									<div class="tc-field">
										<label class="tc-field-label" for="tc-transport-orderby">
											<strong><?php esc_html_e( 'Urutan Default Armada', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Berlaku saat pengunjung membuka Arsip Transport tanpa filter sort.', 'travel-core' ); ?></small>
										</label>
										<select id="tc-transport-orderby" name="travel_core_settings[transport_archive_orderby]" class="tc-input">
											<option value="menu_order" <?php selected( $trn_orderby, 'menu_order' ); ?>><?php esc_html_e( 'Urutan Katalog (Menu Order)', 'travel-core' ); ?></option>
											<option value="date_desc" <?php selected( $trn_orderby, 'date_desc' ); ?>><?php esc_html_e( 'Terbaru Ditambahkan', 'travel-core' ); ?></option>
											<option value="title_asc" <?php selected( $trn_orderby, 'title_asc' ); ?>><?php esc_html_e( 'Nama Armada (A – Z)', 'travel-core' ); ?></option>
											<option value="title_desc" <?php selected( $trn_orderby, 'title_desc' ); ?>><?php esc_html_e( 'Nama Armada (Z – A)', 'travel-core' ); ?></option>
										</select>
									</div>

									<div class="tc-field">
										<label class="tc-field-label" for="tc-transport-detail-action">
											<strong><?php esc_html_e( 'Aksi Tombol Detail', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Tentukan apakah klik Detail Unit membuka Popup Quick View atau halaman unit penuh.', 'travel-core' ); ?></small>
										</label>
										<select id="tc-transport-detail-action" name="travel_core_settings[transport_archive_detail_action]" class="tc-input">
											<option value="auto" <?php selected( $trn_detail_action, 'auto' ); ?>><?php esc_html_e( 'Otomatis (Popup pada Style 4–7)', 'travel-core' ); ?></option>
											<option value="popup" <?php selected( $trn_detail_action, 'popup' ); ?>><?php esc_html_e( 'Selalu Buka Popup Detail', 'travel-core' ); ?></option>
											<option value="permalink" <?php selected( $trn_detail_action, 'permalink' ); ?>><?php esc_html_e( 'Selalu Buka Halaman Detail Unit', 'travel-core' ); ?></option>
										</select>
									</div>
								</div>

								<div class="tc-check-list">
									<label class="tc-check-item">
										<input type="hidden" name="travel_core_settings[transport_archive_show_search]" value="0" />
										<input type="checkbox" name="travel_core_settings[transport_archive_show_search]" value="1" <?php checked( $trn_show_search ); ?> />
										<span>
											<strong><?php esc_html_e( 'Tampilkan Kotak Pencarian & Filter', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Menampilkan filter kapasitas seat, transmisi, dan pencarian armada di atas katalog.', 'travel-core' ); ?></small>
										</span>
									</label>

									<label class="tc-check-item">
										<input type="hidden" name="travel_core_settings[transport_archive_show_detail]" value="0" />
										<input type="checkbox" name="travel_core_settings[transport_archive_show_detail]" value="1" <?php checked( $trn_show_detail ); ?> />
										<span>
											<strong><?php esc_html_e( 'Tampilkan Tombol Detail Unit', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Menyertakan tombol menuju halaman detail spesifikasi unit di sebelah tombol WhatsApp.', 'travel-core' ); ?></small>
										</span>
									</label>

									<label class="tc-check-item">
										<input type="hidden" name="travel_core_settings[transport_archive_open_first]" value="0" />
										<input type="checkbox" name="travel_core_settings[transport_archive_open_first]" value="1" <?php checked( $trn_open_first ); ?> />
										<span>
											<strong><?php esc_html_e( 'Buka Akordeon Harga Otomatis (Khusus Style 1)', 'travel-core' ); ?></strong>
											<small><?php esc_html_e( 'Membuka otomatis panel rincian tarif pada model kartu Akordeon Spesifikasi.', 'travel-core' ); ?></small>
										</span>
									</label>
								</div>
							</div>
						</div>

						<div class="tc-card">
							<div class="tc-card-head">
								<h2><?php esc_html_e( 'Hero Arsip Paket Tour', 'travel-core' ); ?></h2>
								<p><?php esc_html_e( 'Judul, deskripsi, dan gambar latar halaman /packages/.', 'travel-core' ); ?></p>
							</div>

							<div class="tc-grid tc-grid-2">
								<div class="tc-field">
									<label class="tc-field-label" for="tc-packages-title"><strong><?php esc_html_e( 'Judul Hero', 'travel-core' ); ?></strong></label>
									<input type="text" id="tc-packages-title" name="travel_core_settings[packages_archive_title]" class="tc-input" value="<?php echo esc_attr( travel_core_get_setting( 'packages_archive_title' ) ); ?>" />
									<label class="tc-field-label tc-field-label-spaced" for="tc-packages-desc"><strong><?php esc_html_e( 'Subjudul Hero', 'travel-core' ); ?></strong></label>
									<textarea id="tc-packages-desc" name="travel_core_settings[packages_archive_desc]" rows="3" class="tc-textarea"><?php echo esc_textarea( travel_core_get_setting( 'packages_archive_desc' ) ); ?></textarea>
								</div>
								<div class="tc-field">
									<label class="tc-field-label" for="tc-packages-bg">
										<strong><?php esc_html_e( 'Gambar Background Hero', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Opsional. Kosongkan untuk memakai warna brand.', 'travel-core' ); ?></small>
									</label>
									<input type="url" id="tc-packages-bg" name="travel_core_settings[packages_hero_bg]" class="tc-input" data-tc-hero-input="packages" value="<?php echo esc_attr( travel_core_get_setting( 'packages_hero_bg' ) ); ?>" placeholder="https://..." />
									<div class="tc-hero-preview" data-tc-hero-preview="packages" style="<?php echo travel_core_get_setting( 'packages_hero_bg' ) ? 'background-image:url(' . esc_url( travel_core_get_setting( 'packages_hero_bg' ) ) . ')' : ''; ?>">
										<span><?php esc_html_e( 'Pratinjau hero paket', 'travel-core' ); ?></span>
									</div>
								</div>
							</div>
						</div>

						<div class="tc-card">
							<div class="tc-card-head">
								<h2><?php esc_html_e( 'Hero Arsip Transport', 'travel-core' ); ?></h2>
								<p><?php esc_html_e( 'Judul, deskripsi, dan gambar latar halaman /transport/.', 'travel-core' ); ?></p>
							</div>

							<div class="tc-grid tc-grid-2">
								<div class="tc-field">
									<label class="tc-field-label" for="tc-transport-title"><strong><?php esc_html_e( 'Judul Hero', 'travel-core' ); ?></strong></label>
									<input type="text" id="tc-transport-title" name="travel_core_settings[transport_archive_title]" class="tc-input" value="<?php echo esc_attr( travel_core_get_setting( 'transport_archive_title' ) ); ?>" />
									<label class="tc-field-label tc-field-label-spaced" for="tc-transport-desc"><strong><?php esc_html_e( 'Subjudul Hero', 'travel-core' ); ?></strong></label>
									<textarea id="tc-transport-desc" name="travel_core_settings[transport_archive_desc]" rows="3" class="tc-textarea"><?php echo esc_textarea( travel_core_get_setting( 'transport_archive_desc' ) ); ?></textarea>
								</div>
								<div class="tc-field">
									<label class="tc-field-label" for="tc-transport-bg">
										<strong><?php esc_html_e( 'Gambar Background Hero', 'travel-core' ); ?></strong>
										<small><?php esc_html_e( 'Opsional. Kosongkan untuk memakai warna brand.', 'travel-core' ); ?></small>
									</label>
									<input type="url" id="tc-transport-bg" name="travel_core_settings[transport_hero_bg]" class="tc-input" data-tc-hero-input="transport" value="<?php echo esc_attr( travel_core_get_setting( 'transport_hero_bg' ) ); ?>" placeholder="https://..." />
									<div class="tc-hero-preview" data-tc-hero-preview="transport" style="<?php echo travel_core_get_setting( 'transport_hero_bg' ) ? 'background-image:url(' . esc_url( travel_core_get_setting( 'transport_hero_bg' ) ) . ')' : ''; ?>">
										<span><?php esc_html_e( 'Pratinjau hero transport', 'travel-core' ); ?></span>
									</div>
								</div>
							</div>
						</div>
					</section>

					<section class="tc-tab-panel" role="tabpanel" data-tc-panel="modul">
						<div class="tc-card">
							<div class="tc-card-head">
								<h2><?php esc_html_e( 'Tampilan Menu Post Type di Admin Area', 'travel-core' ); ?></h2>
								<p><?php esc_html_e( 'Pilih modul / post type mana saja yang ingin ditampilkan di menu sidebar admin WordPress. Menyembunyikan menu tidak akan menghapus data yang sudah tersimpan.', 'travel-core' ); ?></p>
							</div>

							<div class="tc-check-list">
								<?php foreach ( $managed_cpts as $pt_slug => $pt_meta ) : ?>
									<?php
									$is_visible = travel_core_is_post_type_menu_visible( $pt_slug );
									$pt_counts  = wp_count_posts( $pt_slug );
									$pt_pub     = isset( $pt_counts->publish ) ? absint( $pt_counts->publish ) : 0;
									?>
									<label class="tc-check-item">
										<input type="hidden" name="travel_core_settings[visible_post_types][<?php echo esc_attr( $pt_slug ); ?>]" value="0" />
										<input type="checkbox" name="travel_core_settings[visible_post_types][<?php echo esc_attr( $pt_slug ); ?>]" value="1" <?php checked( $is_visible ); ?> />
										<span>
											<strong>
												<?php echo esc_html( $pt_meta['label'] ); ?>
												<code style="font-size:11px;font-weight:500;margin-left:6px;"><?php echo esc_html( $pt_slug ); ?></code>
												<small style="display:inline;margin-left:6px;color:#64748b;">(<?php printf( esc_html__( '%d aktif', 'travel-core' ), (int) $pt_pub ); ?>)</small>
											</strong>
											<small><?php echo esc_html( $pt_meta['description'] ); ?></small>
										</span>
									</label>
								<?php endforeach; ?>
							</div>
						</div>
					</section>

					<div class="tc-savebar">
						<button type="submit" class="tc-save-btn"><?php esc_html_e( 'Simpan Pengaturan', 'travel-core' ); ?></button>
						<span><?php esc_html_e( 'Perubahan langsung dipakai pada katalog, tombol booking, dan warna tema.', 'travel-core' ); ?></span>
					</div>
				</div>

				<aside class="tc-side">
					<div class="tc-side-card">
						<h2><?php esc_html_e( 'Ringkasan Katalog', 'travel-core' ); ?></h2>
						<div class="tc-side-stat">
							<span class="dashicons dashicons-palmtree"></span>
							<div><strong><?php echo esc_html( $published_pkg ); ?></strong><span><?php esc_html_e( 'Paket Tour aktif', 'travel-core' ); ?></span></div>
						</div>
						<div class="tc-side-stat">
							<span class="dashicons dashicons-car"></span>
							<div><strong><?php echo esc_html( $published_trn ); ?></strong><span><?php esc_html_e( 'Unit Transport aktif', 'travel-core' ); ?></span></div>
						</div>
						<div class="tc-side-stat">
							<span class="dashicons dashicons-location-alt"></span>
							<div><strong><?php echo esc_html( $published_fb ); ?></strong><span><?php esc_html_e( 'Armada Fastboat aktif', 'travel-core' ); ?></span></div>
						</div>
						<div class="tc-side-stat">
							<span class="dashicons dashicons-category"></span>
							<div><strong><?php echo esc_html( $total_terms ); ?></strong><span><?php esc_html_e( 'Kategori Tour', 'travel-core' ); ?></span></div>
						</div>
					</div>

					<div class="tc-side-card">
						<h2><?php esc_html_e( 'Pintasan', 'travel-core' ); ?></h2>
						<?php if ( travel_core_is_post_type_menu_visible( 'packages' ) ) : ?>
							<a class="tc-side-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=packages' ) ); ?>">
								<span class="dashicons dashicons-palmtree"></span><?php esc_html_e( 'Kelola Paket Tour', 'travel-core' ); ?>
							</a>
						<?php endif; ?>
						<?php if ( travel_core_is_post_type_menu_visible( 'transport' ) ) : ?>
							<a class="tc-side-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=transport' ) ); ?>">
								<span class="dashicons dashicons-car"></span><?php esc_html_e( 'Kelola Transport', 'travel-core' ); ?>
							</a>
						<?php endif; ?>
						<?php if ( travel_core_is_post_type_menu_visible( 'fastboat' ) ) : ?>
							<a class="tc-side-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=fastboat' ) ); ?>">
								<span class="dashicons dashicons-location-alt"></span><?php esc_html_e( 'Kelola Fastboat', 'travel-core' ); ?>
							</a>
						<?php endif; ?>
						<?php if ( travel_core_is_post_type_menu_visible( 'packages' ) ) : ?>
							<a class="tc-side-link" href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=tour-categories&post_type=packages' ) ); ?>">
								<span class="dashicons dashicons-category"></span><?php esc_html_e( 'Kategori Tour', 'travel-core' ); ?>
							</a>
						<?php endif; ?>
						<a class="tc-side-link" href="<?php echo esc_url( admin_url( 'admin.php?page=travel-core-translations' ) ); ?>">
							<span class="dashicons dashicons-translation"></span><?php esc_html_e( 'Editor Bahasa (.po/.mo)', 'travel-core' ); ?>
						</a>
						<a class="tc-side-link" href="<?php echo esc_url( admin_url( 'admin.php?page=mw-engine-layout' ) ); ?>">
							<span class="dashicons dashicons-admin-appearance"></span><?php esc_html_e( 'Layout & Desain Tema', 'travel-core' ); ?>
						</a>
					</div>

					<div class="tc-side-note">
						<strong><?php esc_html_e( 'Tips', 'travel-core' ); ?></strong>
						<p><?php esc_html_e( 'Gunakan PNG transparan untuk logo dan konsisten memakai palet warna yang sama agar katalog terlihat menyatu dengan tema.', 'travel-core' ); ?></p>
					</div>
				</aside>
			</form>
		</div>
		<?php
	}
}
