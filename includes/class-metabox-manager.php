<?php
/**
 * Native Custom Meta Boxes Manager for Packages & Transport (100% Legacy + Extended).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Travel_Core_Metabox_Manager
 */
class Travel_Core_Metabox_Manager {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_Metabox_Manager|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_Metabox_Manager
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
		add_action( 'add_meta_boxes', array( $this, 'register_meta_boxes' ) );
		add_action( 'save_post_packages', array( $this, 'save_packages_meta' ), 10, 2 );
		add_action( 'save_post_transport', array( $this, 'save_transport_meta' ), 10, 2 );
		add_action( 'save_post_fastboat', array( $this, 'save_fastboat_meta' ), 10, 2 );
	}

	/**
	 * Register native custom meta boxes for `packages` and `transport`.
	 */
	public function register_meta_boxes() {
		// Packages Meta Box 1: Informasi Utama Paket (Legacy Compatible).
		add_meta_box(
			'tc_packages_main_info',
			__( 'Informasi Utama Paket (Legacy Compatible)', 'travel-core' ),
			array( $this, 'render_packages_main_metabox' ),
			'packages',
			'normal',
			'high'
		);

		// Packages Meta Box 2: Detail Paket, Galeri & Itinerary.
		add_meta_box(
			'tc_packages_details_itinerary',
			__( 'Detail Paket, Galeri & Itinerary', 'travel-core' ),
			array( $this, 'render_packages_details_metabox' ),
			'packages',
			'normal',
			'high'
		);

		// Transport Meta Box: Spesifikasi & Harga Transport (Legacy + Extended).
		add_meta_box(
			'tc_transport_specs_pricing',
			__( 'Spesifikasi & Harga Transport (Legacy + Extended)', 'travel-core' ),
			array( $this, 'render_transport_metabox' ),
			'transport',
			'normal',
			'high'
		);

		// Fastboat Meta Box 1: Identitas, Rute & Spesifikasi Teknis Kapal.
		add_meta_box(
			'tc_fastboat_specs_info',
			__( 'Identitas, Rute & Spesifikasi Teknis Fastboat', 'travel-core' ),
			array( $this, 'render_fastboat_specs_metabox' ),
			'fastboat',
			'normal',
			'high'
		);

		// Fastboat Meta Box 2: Ringkasan, Galeri, Fasilitas & Jadwal Kapal.
		add_meta_box(
			'tc_fastboat_details_media',
			__( 'Deskripsi Ringkas, Galeri, Fasilitas & Jadwal Fastboat', 'travel-core' ),
			array( $this, 'render_fastboat_details_metabox' ),
			'fastboat',
			'normal',
			'high'
		);
	}

	/**
	 * Render Meta Box 1 for `packages`: "Informasi Utama Paket (Legacy Compatible)".
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_packages_main_metabox( $post ) {
		wp_nonce_field( 'tc_save_packages_meta', 'tc_packages_meta_nonce' );

		// Row 1: Legacy Keys.
		$harga  = get_post_meta( $post->ID, 'harga', true );
		$lokasi = get_post_meta( $post->ID, 'lokasi', true );
		$durasi = get_post_meta( $post->ID, 'durasi', true );

		// Row 2: Extended Info.
		$harga_coret   = get_post_meta( $post->ID, 'harga_coret', true );
		$min_pax       = get_post_meta( $post->ID, 'min_pax', true );
		$meeting_point = get_post_meta( $post->ID, 'meeting_point', true );
		$badge_label   = get_post_meta( $post->ID, 'badge_label', true );
		?>
		<div class="tc-metabox-wrapper">
			<div class="tc-section-label">
				<span class="dashicons dashicons-database-view"></span>
				<?php esc_html_e( 'Baris 1: Informasi Utama (Legacy JetEngine Keys)', 'travel-core' ); ?>
			</div>

			<div class="tc-row tc-cols-3">
				<div class="tc-col">
					<label for="tc_field_harga" class="tc-label">
						<?php esc_html_e( 'Harga Utama (Tampil di Grid)', 'travel-core' ); ?>
						<code class="tc-key-pill">harga</code>
					</label>
					<input
						type="text"
						id="tc_field_harga"
						name="harga"
						class="tc-input"
						value="<?php echo esc_attr( $harga ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Rp 750.000 / Pax', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_lokasi" class="tc-label">
						<?php esc_html_e( 'Lokasi Destinasi', 'travel-core' ); ?>
						<code class="tc-key-pill">lokasi</code>
					</label>
					<input
						type="text"
						id="tc_field_lokasi"
						name="lokasi"
						class="tc-input"
						value="<?php echo esc_attr( $lokasi ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Lombok Barat & Utara', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_durasi" class="tc-label">
						<?php esc_html_e( 'Durasi Tour', 'travel-core' ); ?>
						<code class="tc-key-pill">durasi</code>
					</label>
					<input
						type="text"
						id="tc_field_durasi"
						name="durasi"
						class="tc-input"
						value="<?php echo esc_attr( $durasi ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: 3 Hari 2 Malam', 'travel-core' ); ?>"
					/>
				</div>
			</div>

			<div class="tc-section-label tc-mt-20">
				<span class="dashicons dashicons-star-filled"></span>
				<?php esc_html_e( 'Baris 2: Informasi Tambahan & Badge Promo (Extended Keys)', 'travel-core' ); ?>
			</div>

			<div class="tc-row tc-cols-4">
				<div class="tc-col">
					<label for="tc_field_harga_coret" class="tc-label">
						<?php esc_html_e( 'Harga Coret / Normal (Opsional)', 'travel-core' ); ?>
						<code class="tc-key-pill">harga_coret</code>
					</label>
					<input
						type="text"
						id="tc_field_harga_coret"
						name="harga_coret"
						class="tc-input"
						value="<?php echo esc_attr( $harga_coret ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Rp 950.000', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_min_pax" class="tc-label">
						<?php esc_html_e( 'Minimal Peserta', 'travel-core' ); ?>
						<code class="tc-key-pill">min_pax</code>
					</label>
					<input
						type="text"
						id="tc_field_min_pax"
						name="min_pax"
						class="tc-input"
						value="<?php echo esc_attr( $min_pax ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Min. 2 Orang', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_meeting_point" class="tc-label">
						<?php esc_html_e( 'Meeting Point / Penjemputan', 'travel-core' ); ?>
						<code class="tc-key-pill">meeting_point</code>
					</label>
					<input
						type="text"
						id="tc_field_meeting_point"
						name="meeting_point"
						class="tc-input"
						value="<?php echo esc_attr( $meeting_point ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Bandara / Hotel', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_badge_label" class="tc-label">
						<?php esc_html_e( 'Label Badge (Opsional)', 'travel-core' ); ?>
						<code class="tc-key-pill">badge_label</code>
					</label>
					<input
						type="text"
						id="tc_field_badge_label"
						name="badge_label"
						class="tc-input"
						value="<?php echo esc_attr( $badge_label ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Best Seller, Private Tour', 'travel-core' ); ?>"
					/>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Meta Box 2 for `packages`: "Detail Paket, Galeri & Itinerary".
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_packages_details_metabox( $post ) {
		$gallery_ids       = travel_core_get_gallery_ids( $post->ID, 'package_gallery' );
		$gallery_csv       = implode( ',', $gallery_ids );
		$fasilitas_include = get_post_meta( $post->ID, 'fasilitas_include', true );
		$fasilitas_exclude = get_post_meta( $post->ID, 'fasilitas_exclude', true );
		$itinerary_list    = travel_core_get_itinerary_list( $post->ID );
		$map_embed         = get_post_meta( $post->ID, 'map_embed', true );
		?>
		<div class="tc-metabox-wrapper">
			<!-- 1. Galeri Foto Paket -->
			<div class="tc-field-group">
				<label class="tc-label">
					<?php esc_html_e( 'Galeri Foto Paket', 'travel-core' ); ?>
					<code class="tc-key-pill">package_gallery</code>
				</label>
				<p class="tc-help-text"><?php esc_html_e( 'Pilih beberapa foto sekaligus untuk Bento Photo Gallery & Lightbox di halaman detail paket. Drag foto untuk mengubah urutan.', 'travel-core' ); ?></p>

				<input type="hidden" name="package_gallery" id="tc_package_gallery_input" value="<?php echo esc_attr( $gallery_csv ); ?>" />

				<div id="tc_gallery_preview_list" class="tc-gallery-preview-grid">
					<?php
					foreach ( $gallery_ids as $att_id ) :
						$thumb_url = wp_get_attachment_image_url( $att_id, 'thumbnail' );
						if ( ! $thumb_url ) {
							continue;
						}
						?>
						<div class="tc-gallery-item" data-id="<?php echo esc_attr( $att_id ); ?>">
							<img src="<?php echo esc_url( $thumb_url ); ?>" alt="" />
							<button type="button" class="tc-gallery-remove" title="<?php esc_attr_e( 'Hapus foto ini', 'travel-core' ); ?>">&times;</button>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="tc-gallery-actions">
					<button type="button" class="button button-primary" id="tc_add_gallery_btn">
						<span class="dashicons dashicons-images-alt2" style="vertical-align:text-top;"></span>
						<?php esc_html_e( 'Tambah / Kelola Galeri Foto', 'travel-core' ); ?>
					</button>
					<button type="button" class="button button-link-delete" id="tc_clear_gallery_btn" style="<?php echo empty( $gallery_ids ) ? 'display:none;' : ''; ?>">
						<?php esc_html_e( 'Kosongkan Galeri', 'travel-core' ); ?>
					</button>
				</div>
			</div>

			<hr class="tc-divider" />

			<!-- 2 & 3. Include & Exclude Editors (50% / 50%) -->
			<div class="tc-row tc-cols-2">
				<div class="tc-col">
					<label class="tc-label">
						<?php esc_html_e( 'Harga Termasuk (Include)', 'travel-core' ); ?>
						<code class="tc-key-pill">fasilitas_include</code>
					</label>
					<?php
					wp_editor(
						(string) $fasilitas_include,
						'tc_editor_fasilitas_include',
						array(
							'textarea_name' => 'fasilitas_include',
							'textarea_rows' => 8,
							'media_buttons' => false,
							'teeny'         => false,
							'quicktags'     => true,
						)
					);
					?>
				</div>

				<div class="tc-col">
					<label class="tc-label">
						<?php esc_html_e( 'Harga Tidak Termasuk (Exclude)', 'travel-core' ); ?>
						<code class="tc-key-pill">fasilitas_exclude</code>
					</label>
					<?php
					wp_editor(
						(string) $fasilitas_exclude,
						'tc_editor_fasilitas_exclude',
						array(
							'textarea_name' => 'fasilitas_exclude',
							'textarea_rows' => 8,
							'media_buttons' => false,
							'teeny'         => false,
							'quicktags'     => true,
						)
					);
					?>
				</div>
			</div>

			<hr class="tc-divider" />

			<!-- 4. Itinerary Repeater -->
			<div class="tc-field-group">
				<div class="tc-repeater-header-bar">
					<div>
						<label class="tc-label" style="margin-bottom:2px;">
							<?php esc_html_e( 'Rencana Perjalanan (Itinerary Repeater)', 'travel-core' ); ?>
							<code class="tc-key-pill">itinerary_list</code>
						</label>
						<p class="tc-help-text" style="margin:0;"><?php esc_html_e( 'Tambahkan jadwal perjalanan per hari atau per sesi. Ditampilkan sebagai Interactive Timeline Accordion.', 'travel-core' ); ?></p>
					</div>
					<button type="button" class="button button-primary" id="tc_add_itinerary_row">
						<span class="dashicons dashicons-plus-alt2" style="vertical-align:text-top;"></span>
						<?php esc_html_e( 'Tambah Hari / Jadwal', 'travel-core' ); ?>
					</button>
				</div>

				<div id="tc_itinerary_repeater_rows" class="tc-repeater-container">
					<?php
					if ( ! empty( $itinerary_list ) ) :
						foreach ( $itinerary_list as $idx => $item ) :
							$this->render_itinerary_row_template( $idx, $item );
						endforeach;
					else :
						// Render one blank starter row so admin immediately sees the structure.
						$this->render_itinerary_row_template(
							0,
							array(
								'day_title'       => '',
								'day_time'        => '',
								'day_description' => '',
							)
						);
					endif;
					?>
				</div>

				<!-- Hidden JS Template for new rows -->
				<script type="text/html" id="tmpl-tc-itinerary-row">
					<?php
					$this->render_itinerary_row_template(
						'__INDEX__',
						array(
							'day_title'       => '',
							'day_time'        => '',
							'day_description' => '',
						)
					);
					?>
				</script>
			</div>

			<hr class="tc-divider" />

			<!-- 5. Google Maps Iframe -->
			<div class="tc-field-group">
				<label for="tc_field_map_embed" class="tc-label">
					<?php esc_html_e( 'Google Maps Iframe / Lokasi (Opsional)', 'travel-core' ); ?>
					<code class="tc-key-pill">map_embed</code>
				</label>
				<p class="tc-help-text"><?php esc_html_e( 'Tempelkan kode semat (Embed <iframe>) dari Google Maps untuk menampilkan peta titik kumpul atau rute wisata.', 'travel-core' ); ?></p>
				<textarea
					id="tc_field_map_embed"
					name="map_embed"
					rows="4"
					class="tc-textarea tc-code-textarea"
					placeholder='<iframe src="https://www.google.com/maps/embed?..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'
				><?php echo esc_textarea( $map_embed ); ?></textarea>
			</div>
		</div>
		<?php
	}

	/**
	 * Helper to render a single Itinerary repeater row.
	 *
	 * @param int|string $index Row index.
	 * @param array      $item  Row data (`day_title`, `day_time`, `day_description`).
	 */
	private function render_itinerary_row_template( $index, $item ) {
		$day_title       = isset( $item['day_title'] ) ? $item['day_title'] : '';
		$day_time        = isset( $item['day_time'] ) ? $item['day_time'] : '';
		$day_description = isset( $item['day_description'] ) ? $item['day_description'] : '';
		$display_num     = is_numeric( $index ) ? ( absint( $index ) + 1 ) : '#';
		?>
		<div class="tc-repeater-row" data-index="<?php echo esc_attr( $index ); ?>">
			<div class="tc-repeater-row-head">
				<span class="tc-repeater-badge">
					<span class="dashicons dashicons-calendar-alt"></span>
					<span class="tc-row-num-label"><?php echo esc_html( sprintf( __( 'Jadwal #%s', 'travel-core' ), $display_num ) ); ?></span>
				</span>
				<div class="tc-repeater-row-controls">
					<button type="button" class="button button-small tc-move-row-up" title="<?php esc_attr_e( 'Geser Naik', 'travel-core' ); ?>">&uarr;</button>
					<button type="button" class="button button-small tc-move-row-down" title="<?php esc_attr_e( 'Geser Turun', 'travel-core' ); ?>">&darr;</button>
					<button type="button" class="button button-small button-link-delete tc-remove-itinerary-row"><?php esc_html_e( 'Hapus', 'travel-core' ); ?></button>
				</div>
			</div>
			<div class="tc-repeater-row-body">
				<div class="tc-row tc-cols-2">
					<div class="tc-col">
						<label class="tc-sublabel"><?php esc_html_e( 'Judul Hari / Sesi (day_title)', 'travel-core' ); ?></label>
						<input
							type="text"
							name="itinerary_list[<?php echo esc_attr( $index ); ?>][day_title]"
							class="tc-input tc-itinerary-title-input"
							value="<?php echo esc_attr( $day_title ); ?>"
							placeholder="<?php esc_attr_e( 'Contoh: Hari 01: Penjemputan & Sasak Tour', 'travel-core' ); ?>"
						/>
					</div>
					<div class="tc-col">
						<label class="tc-sublabel"><?php esc_html_e( 'Rentang Waktu (day_time)', 'travel-core' ); ?></label>
						<input
							type="text"
							name="itinerary_list[<?php echo esc_attr( $index ); ?>][day_time]"
							class="tc-input tc-itinerary-time-input"
							value="<?php echo esc_attr( $day_time ); ?>"
							placeholder="<?php esc_attr_e( 'Contoh: 08:00 - 18:00 WITA', 'travel-core' ); ?>"
						/>
					</div>
				</div>
				<div class="tc-mt-10">
					<label class="tc-sublabel"><?php esc_html_e( 'Deskripsi Aktivitas Perjalanan (day_description)', 'travel-core' ); ?></label>
					<textarea
						name="itinerary_list[<?php echo esc_attr( $index ); ?>][day_description]"
						rows="3"
						class="tc-textarea tc-itinerary-desc-input"
						placeholder="<?php esc_attr_e( 'Jelaskan rincian destinasi dan kegiatan pada hari/sesi ini...', 'travel-core' ); ?>"
					><?php echo esc_textarea( $day_description ); ?></textarea>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Meta Box for `transport`: "Spesifikasi & Harga Transport (Legacy + Extended)".
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_transport_metabox( $post ) {
		wp_nonce_field( 'tc_save_transport_meta', 'tc_transport_meta_nonce' );

		// Row 1: Legacy Keys.
		$seat = get_post_meta( $post->ID, 'seat', true );
		$cc   = get_post_meta( $post->ID, 'cc', true );
		$mtat = get_post_meta( $post->ID, 'mtat', true );

		// Row 2: Extended Specs.
		$bagasi          = get_post_meta( $post->ID, 'bagasi', true );
		$bbm             = get_post_meta( $post->ID, 'bbm', true );
		$badge_transport = get_post_meta( $post->ID, 'badge_transport', true );

		// Row 3: Legacy WYSIWYG Keys.
		$harga     = get_post_meta( $post->ID, 'harga', true );
		$fasilitas = get_post_meta( $post->ID, 'fasilitas', true );
		?>
		<div class="tc-metabox-wrapper">
			<div class="tc-section-label">
				<span class="dashicons dashicons-car"></span>
				<?php esc_html_e( 'Baris 1: Spesifikasi Utama Kendaraan (Legacy JetEngine Keys)', 'travel-core' ); ?>
			</div>

			<div class="tc-row tc-cols-3">
				<div class="tc-col">
					<label for="tc_field_seat" class="tc-label">
						<?php esc_html_e( 'Kapasitas Seat', 'travel-core' ); ?>
						<code class="tc-key-pill">seat</code>
					</label>
					<input
						type="text"
						id="tc_field_seat"
						name="seat"
						class="tc-input"
						value="<?php echo esc_attr( $seat ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: 7 Seat / 14 Penumpang', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_cc" class="tc-label">
						<?php esc_html_e( 'Kapasitas Mesin (CC)', 'travel-core' ); ?>
						<code class="tc-key-pill">cc</code>
					</label>
					<input
						type="text"
						id="tc_field_cc"
						name="cc"
						class="tc-input"
						value="<?php echo esc_attr( $cc ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: 1500 CC', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_mtat" class="tc-label">
						<?php esc_html_e( 'Transmisi (MT/AT)', 'travel-core' ); ?>
						<code class="tc-key-pill">mtat</code>
					</label>
					<input
						type="text"
						id="tc_field_mtat"
						name="mtat"
						class="tc-input"
						value="<?php echo esc_attr( $mtat ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Manual / Automatic (AT)', 'travel-core' ); ?>"
					/>
				</div>
			</div>

			<div class="tc-section-label tc-mt-20">
				<span class="dashicons dashicons-awards"></span>
				<?php esc_html_e( 'Baris 2: Harga Mulai Dari, Spesifikasi Tambahan & Badge Unit (Extended Keys)', 'travel-core' ); ?>
			</div>

			<?php $harga_mulai = get_post_meta( $post->ID, 'harga_mulai', true ); ?>
			<div class="tc-row tc-cols-4">
				<div class="tc-col">
					<label for="tc_field_harga_mulai" class="tc-label">
						<?php esc_html_e( 'Harga Mulai Dari (Start From)', 'travel-core' ); ?>
						<code class="tc-key-pill">harga_mulai</code>
					</label>
					<input
						type="text"
						id="tc_field_harga_mulai"
						name="harga_mulai"
						class="tc-input"
						value="<?php echo esc_attr( $harga_mulai ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Rp 650.000 / 12 Jam', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_bagasi" class="tc-label">
						<?php esc_html_e( 'Kapasitas Bagasi (Opsional)', 'travel-core' ); ?>
						<code class="tc-key-pill">bagasi</code>
					</label>
					<input
						type="text"
						id="tc_field_bagasi"
						name="bagasi"
						class="tc-input"
						value="<?php echo esc_attr( $bagasi ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: 3 Koper', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_bbm" class="tc-label">
						<?php esc_html_e( 'Layanan / BBM (Opsional)', 'travel-core' ); ?>
						<code class="tc-key-pill">bbm</code>
					</label>
					<input
						type="text"
						id="tc_field_bbm"
						name="bbm"
						class="tc-input"
						value="<?php echo esc_attr( $bbm ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Include Sopir + BBM', 'travel-core' ); ?>"
					/>
				</div>

				<div class="tc-col">
					<label for="tc_field_badge_transport" class="tc-label">
						<?php esc_html_e( 'Badge Unit (Opsional)', 'travel-core' ); ?>
						<code class="tc-key-pill">badge_transport</code>
					</label>
					<input
						type="text"
						id="tc_field_badge_transport"
						name="badge_transport"
						class="tc-input"
						value="<?php echo esc_attr( $badge_transport ); ?>"
						placeholder="<?php esc_attr_e( 'Contoh: Unit Baru, Terlaris', 'travel-core' ); ?>"
					/>
				</div>
			</div>

			<hr class="tc-divider" />

			<div class="tc-section-label">
				<span class="dashicons dashicons-editor-table"></span>
				<?php esc_html_e( 'Baris 3: Detail Harga Sewa & Fasilitas Unit (Legacy JetEngine WYSIWYG Keys)', 'travel-core' ); ?>
			</div>

			<div class="tc-row tc-cols-2">
				<div class="tc-col">
					<label class="tc-label">
						<?php esc_html_e( 'Detail Harga Sewa', 'travel-core' ); ?>
						<code class="tc-key-pill">harga</code>
					</label>
					<?php
					wp_editor(
						(string) $harga,
						'tc_editor_transport_harga',
						array(
							'textarea_name' => 'harga',
							'textarea_rows' => 8,
							'media_buttons' => false,
							'teeny'         => false,
							'quicktags'     => true,
						)
					);
					?>
				</div>

				<div class="tc-col">
					<label class="tc-label">
						<?php esc_html_e( 'Fasilitas Unit', 'travel-core' ); ?>
						<code class="tc-key-pill">fasilitas</code>
					</label>
					<?php
					wp_editor(
						(string) $fasilitas,
						'tc_editor_transport_fasilitas',
						array(
							'textarea_name' => 'fasilitas',
							'textarea_rows' => 8,
							'media_buttons' => false,
							'teeny'         => false,
							'quicktags'     => true,
						)
					);
					?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Save meta fields for `packages` CPT.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public function save_packages_meta( $post_id, $post ) {
		if ( ! isset( $_POST['tc_packages_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tc_packages_meta_nonce'] ) ), 'tc_save_packages_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// 1. Text inputs (Row 1 & Row 2 + Gallery CSV).
		$text_fields = array(
			'harga',
			'lokasi',
			'durasi',
			'harga_coret',
			'min_pax',
			'meeting_point',
			'badge_label',
			'package_gallery',
		);

		foreach ( $text_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				$value = sanitize_text_field( wp_unslash( $_POST[ $field ] ) );
				update_post_meta( $post_id, $field, $value );
			}
		}

		// 2. WYSIWYG fields (`fasilitas_include`, `fasilitas_exclude`).
		$wysiwyg_fields = array( 'fasilitas_include', 'fasilitas_exclude' );
		foreach ( $wysiwyg_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				$value = wp_kses_post( wp_unslash( $_POST[ $field ] ) );
				update_post_meta( $post_id, $field, $value );
			}
		}

		// 3. Itinerary Repeater (`itinerary_list`).
		if ( isset( $_POST['itinerary_list'] ) && is_array( $_POST['itinerary_list'] ) ) {
			$raw_rows   = wp_unslash( $_POST['itinerary_list'] );
			$clean_rows = array();

			foreach ( $raw_rows as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$day_title       = isset( $row['day_title'] ) ? sanitize_text_field( $row['day_title'] ) : '';
				$day_time        = isset( $row['day_time'] ) ? sanitize_text_field( $row['day_time'] ) : '';
				$day_description = isset( $row['day_description'] ) ? wp_kses_post( $row['day_description'] ) : '';

				if ( '' === $day_title && '' === $day_description ) {
					continue;
				}

				$clean_rows[] = array(
					'day_title'       => $day_title,
					'day_time'        => $day_time,
					'day_description' => $day_description,
				);
			}

			update_post_meta( $post_id, 'itinerary_list', $clean_rows );
		} else {
			delete_post_meta( $post_id, 'itinerary_list' );
		}

		// 4. Google Maps Iframe (`map_embed`).
		if ( isset( $_POST['map_embed'] ) ) {
			$map_embed = travel_core_kses_iframe( wp_unslash( $_POST['map_embed'] ) );
			update_post_meta( $post_id, 'map_embed', $map_embed );
		}
	}

	/**
	 * Save meta fields for `transport` CPT.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public function save_transport_meta( $post_id, $post ) {
		if ( ! isset( $_POST['tc_transport_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tc_transport_meta_nonce'] ) ), 'tc_save_transport_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// 1. Text inputs (Row 1 & Row 2).
		$text_fields = array(
			'seat',
			'cc',
			'mtat',
			'harga_mulai',
			'bagasi',
			'bbm',
			'badge_transport',
		);

		foreach ( $text_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				$value = sanitize_text_field( wp_unslash( $_POST[ $field ] ) );
				update_post_meta( $post_id, $field, $value );
			}
		}

		// 2. WYSIWYG fields (`harga`, `fasilitas`).
		$wysiwyg_fields = array( 'harga', 'fasilitas' );
		foreach ( $wysiwyg_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				$value = wp_kses_post( wp_unslash( $_POST[ $field ] ) );
				update_post_meta( $post_id, $field, $value );
			}
		}
	}

	/**
	 * Render Meta Box 1 for `fastboat`: Identitas, Rute & Spesifikasi Teknis Kapal.
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_fastboat_specs_metabox( $post ) {
		wp_nonce_field( 'tc_save_fastboat_meta', 'tc_fastboat_meta_nonce' );

		$fields = array(
			'fb_operator'       => get_post_meta( $post->ID, 'fb_operator', true ),
			'fb_harga_mulai'    => get_post_meta( $post->ID, 'fb_harga_mulai', true ),
			'fb_harga_pp'       => get_post_meta( $post->ID, 'fb_harga_pp', true ),
			'fb_badge'          => get_post_meta( $post->ID, 'fb_badge', true ),
			'fb_rute_ringkas'   => get_post_meta( $post->ID, 'fb_rute_ringkas', true ),
			'fb_pelabuhan'      => get_post_meta( $post->ID, 'fb_pelabuhan', true ),
			'fb_durasi'         => get_post_meta( $post->ID, 'fb_durasi', true ),
			'fb_jadwal_ringkas' => get_post_meta( $post->ID, 'fb_jadwal_ringkas', true ),
			'fb_kapasitas'      => get_post_meta( $post->ID, 'fb_kapasitas', true ),
			'fb_mesin'          => get_post_meta( $post->ID, 'fb_mesin', true ),
			'fb_kecepatan'      => get_post_meta( $post->ID, 'fb_kecepatan', true ),
			'fb_panjang'        => get_post_meta( $post->ID, 'fb_panjang', true ),
			'fb_lebar'          => get_post_meta( $post->ID, 'fb_lebar', true ),
			'fb_material'       => get_post_meta( $post->ID, 'fb_material', true ),
			'fb_tahun'          => get_post_meta( $post->ID, 'fb_tahun', true ),
			'fb_keselamatan'    => get_post_meta( $post->ID, 'fb_keselamatan', true ),
		);
		?>
		<div class="tc-metabox-wrapper">
			<div class="tc-section-label">
				<span class="dashicons dashicons-tag"></span>
				<?php esc_html_e( 'Baris 1: Identitas Kapal & Tarif Tiket', 'travel-core' ); ?>
			</div>

			<div class="tc-row tc-cols-4">
				<div class="tc-col">
					<label for="tc_fb_operator" class="tc-label">
						<?php esc_html_e( 'Operator / Perusahaan', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_operator</code>
					</label>
					<input type="text" id="tc_fb_operator" name="fb_operator" class="tc-input" value="<?php echo esc_attr( $fields['fb_operator'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Eka Jaya Fast Boat', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_harga_mulai" class="tc-label">
						<?php esc_html_e( 'Harga Sekali Jalan (One Way)', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_harga_mulai</code>
					</label>
					<input type="text" id="tc_fb_harga_mulai" name="fb_harga_mulai" class="tc-input" value="<?php echo esc_attr( $fields['fb_harga_mulai'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Rp 350.000 / Pax', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_harga_pp" class="tc-label">
						<?php esc_html_e( 'Harga Pulang-Pergi (Return)', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_harga_pp</code>
					</label>
					<input type="text" id="tc_fb_harga_pp" name="fb_harga_pp" class="tc-input" value="<?php echo esc_attr( $fields['fb_harga_pp'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Rp 650.000 / PP', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_badge" class="tc-label">
						<?php esc_html_e( 'Badge Unggulan', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_badge</code>
					</label>
					<input type="text" id="tc_fb_badge" name="fb_badge" class="tc-input" value="<?php echo esc_attr( $fields['fb_badge'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Best Seller, AC Cabin', 'travel-core' ); ?>" />
				</div>
			</div>

			<hr class="tc-divider" />

			<div class="tc-section-label">
				<span class="dashicons dashicons-location-alt"></span>
				<?php esc_html_e( 'Baris 2: Rute, Pelabuhan & Jadwal Operasional', 'travel-core' ); ?>
			</div>

			<div class="tc-row tc-cols-4">
				<div class="tc-col">
					<label for="tc_fb_rute_ringkas" class="tc-label">
						<?php esc_html_e( 'Rute Utama', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_rute_ringkas</code>
					</label>
					<input type="text" id="tc_fb_rute_ringkas" name="fb_rute_ringkas" class="tc-input" value="<?php echo esc_attr( $fields['fb_rute_ringkas'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Padangbai ⇄ Gili Trawangan', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_pelabuhan" class="tc-label">
						<?php esc_html_e( 'Pelabuhan Keberangkatan', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_pelabuhan</code>
					</label>
					<input type="text" id="tc_fb_pelabuhan" name="fb_pelabuhan" class="tc-input" value="<?php echo esc_attr( $fields['fb_pelabuhan'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Pelabuhan Padangbai, Bali', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_durasi" class="tc-label">
						<?php esc_html_e( 'Estimasi Waktu Tempuh', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_durasi</code>
					</label>
					<input type="text" id="tc_fb_durasi" name="fb_durasi" class="tc-input" value="<?php echo esc_attr( $fields['fb_durasi'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: ± 1 Jam 30 Menit', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_jadwal_ringkas" class="tc-label">
						<?php esc_html_e( 'Jadwal Keberangkatan', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_jadwal_ringkas</code>
					</label>
					<input type="text" id="tc_fb_jadwal_ringkas" name="fb_jadwal_ringkas" class="tc-input" value="<?php echo esc_attr( $fields['fb_jadwal_ringkas'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: 09:00 & 13:00 WITA', 'travel-core' ); ?>" />
				</div>
			</div>

			<hr class="tc-divider" />

			<div class="tc-section-label">
				<span class="dashicons dashicons-admin-tools"></span>
				<?php esc_html_e( 'Baris 3: Spesifikasi Teknis Kapal (Marine Specifications)', 'travel-core' ); ?>
			</div>

			<div class="tc-row tc-cols-4">
				<div class="tc-col">
					<label for="tc_fb_kapasitas" class="tc-label">
						<?php esc_html_e( 'Kapasitas Penumpang', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_kapasitas</code>
					</label>
					<input type="text" id="tc_fb_kapasitas" name="fb_kapasitas" class="tc-input" value="<?php echo esc_attr( $fields['fb_kapasitas'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: 210 Penumpang', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_mesin" class="tc-label">
						<?php esc_html_e( 'Mesin (Engine)', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_mesin</code>
					</label>
					<input type="text" id="tc_fb_mesin" name="fb_mesin" class="tc-input" value="<?php echo esc_attr( $fields['fb_mesin'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: 4 × Volvo Penta 750 HP', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_kecepatan" class="tc-label">
						<?php esc_html_e( 'Kecepatan Jelajah', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_kecepatan</code>
					</label>
					<input type="text" id="tc_fb_kecepatan" name="fb_kecepatan" class="tc-input" value="<?php echo esc_attr( $fields['fb_kecepatan'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: 35 Knots', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_material" class="tc-label">
						<?php esc_html_e( 'Material Lambung', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_material</code>
					</label>
					<input type="text" id="tc_fb_material" name="fb_material" class="tc-input" value="<?php echo esc_attr( $fields['fb_material'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Aluminium Alloy', 'travel-core' ); ?>" />
				</div>
			</div>

			<div class="tc-row tc-cols-4" style="margin-top:12px;">
				<div class="tc-col">
					<label for="tc_fb_panjang" class="tc-label">
						<?php esc_html_e( 'Panjang Kapal (LOA)', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_panjang</code>
					</label>
					<input type="text" id="tc_fb_panjang" name="fb_panjang" class="tc-input" value="<?php echo esc_attr( $fields['fb_panjang'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: 34 Meter', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_lebar" class="tc-label">
						<?php esc_html_e( 'Lebar Kapal (Beam)', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_lebar</code>
					</label>
					<input type="text" id="tc_fb_lebar" name="fb_lebar" class="tc-input" value="<?php echo esc_attr( $fields['fb_lebar'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: 5.5 Meter', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_tahun" class="tc-label">
						<?php esc_html_e( 'Tahun Pembuatan', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_tahun</code>
					</label>
					<input type="text" id="tc_fb_tahun" name="fb_tahun" class="tc-input" value="<?php echo esc_attr( $fields['fb_tahun'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: 2023', 'travel-core' ); ?>" />
				</div>
				<div class="tc-col">
					<label for="tc_fb_keselamatan" class="tc-label">
						<?php esc_html_e( 'Perlengkapan Keselamatan', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_keselamatan</code>
					</label>
					<input type="text" id="tc_fb_keselamatan" name="fb_keselamatan" class="tc-input" value="<?php echo esc_attr( $fields['fb_keselamatan'] ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Life Jacket, Life Raft, GPS, Radar', 'travel-core' ); ?>" />
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Meta Box 2 for `fastboat`: Deskripsi Ringkas, Galeri, Fasilitas & Jadwal.
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_fastboat_details_metabox( $post ) {
		$deskripsi_singkat = get_post_meta( $post->ID, 'fb_deskripsi_singkat', true );
		$gallery_csv       = get_post_meta( $post->ID, 'fb_gallery', true );
		$fasilitas         = get_post_meta( $post->ID, 'fb_fasilitas', true );
		$jadwal_detail     = get_post_meta( $post->ID, 'fb_jadwal_detail', true );
		$syarat            = get_post_meta( $post->ID, 'fb_syarat', true );

		$gallery_ids = array_filter( array_map( 'absint', explode( ',', (string) $gallery_csv ) ) );
		?>
		<div class="tc-metabox-wrapper">
			<div class="tc-section-label">
				<span class="dashicons dashicons-text"></span>
				<?php esc_html_e( 'Ringkasan Deskripsi Kapal (Tampil di Kartu & Highlight Widget)', 'travel-core' ); ?>
			</div>

			<div class="tc-row">
				<div class="tc-col">
					<label for="tc_fb_deskripsi_singkat" class="tc-label">
						<?php esc_html_e( 'Deskripsi Singkat Kapal', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_deskripsi_singkat</code>
					</label>
					<textarea id="tc_fb_deskripsi_singkat" name="fb_deskripsi_singkat" rows="3" class="tc-input" placeholder="<?php esc_attr_e( 'Tulis ringkasan keunggulan kapal (2-3 kalimat). Deskripsi lengkap dapat ditulis di editor utama di atas.', 'travel-core' ); ?>"><?php echo esc_textarea( (string) $deskripsi_singkat ); ?></textarea>
				</div>
			</div>

			<hr class="tc-divider" />

			<div class="tc-section-label">
				<span class="dashicons dashicons-images-alt2"></span>
				<?php esc_html_e( 'Galeri Foto Kapal (Kabin, Sundeck, Eksterior)', 'travel-core' ); ?>
			</div>

			<div class="tc-gallery-metabox-area">
				<input type="hidden" id="tc_package_gallery_input" name="fb_gallery" value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>" />
				<div id="tc_gallery_preview_list" class="tc-gallery-grid">
					<?php foreach ( $gallery_ids as $att_id ) : ?>
						<?php $thumb_src = wp_get_attachment_image_url( $att_id, 'thumbnail' ); ?>
						<?php if ( $thumb_src ) : ?>
							<div class="tc-gallery-item" data-id="<?php echo esc_attr( (string) $att_id ); ?>">
								<img src="<?php echo esc_url( $thumb_src ); ?>" alt="" />
								<button type="button" class="tc-gallery-remove" title="<?php esc_attr_e( 'Hapus', 'travel-core' ); ?>">&times;</button>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
				<div class="tc-gallery-actions">
					<button type="button" id="tc_add_gallery_btn" class="button button-primary">
						<span class="dashicons dashicons-plus-alt2"></span>
						<?php esc_html_e( 'Pilih / Tambah Foto Kapal', 'travel-core' ); ?>
					</button>
					<button type="button" id="tc_clear_gallery_btn" class="button button-link-delete" <?php echo empty( $gallery_ids ) ? 'style="display:none;"' : ''; ?>>
						<?php esc_html_e( 'Kosongkan Galeri', 'travel-core' ); ?>
					</button>
				</div>
			</div>

			<hr class="tc-divider" />

			<div class="tc-section-label">
				<span class="dashicons dashicons-list-view"></span>
				<?php esc_html_e( 'Fasilitas di Atas Kapal & Detail Jadwal', 'travel-core' ); ?>
			</div>

			<div class="tc-row tc-cols-2">
				<div class="tc-col">
					<label class="tc-label">
						<?php esc_html_e( 'Fasilitas di Atas Kapal', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_fasilitas</code>
					</label>
					<?php
					wp_editor(
						(string) $fasilitas,
						'tc_editor_fb_fasilitas',
						array(
							'textarea_name' => 'fb_fasilitas',
							'textarea_rows' => 7,
							'media_buttons' => false,
							'teeny'         => false,
							'quicktags'     => true,
						)
					);
					?>
				</div>
				<div class="tc-col">
					<label class="tc-label">
						<?php esc_html_e( 'Detail Jadwal & Tarif Rute', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_jadwal_detail</code>
					</label>
					<?php
					wp_editor(
						(string) $jadwal_detail,
						'tc_editor_fb_jadwal',
						array(
							'textarea_name' => 'fb_jadwal_detail',
							'textarea_rows' => 7,
							'media_buttons' => false,
							'teeny'         => false,
							'quicktags'     => true,
						)
					);
					?>
				</div>
			</div>

			<div class="tc-row" style="margin-top:16px;">
				<div class="tc-col">
					<label class="tc-label">
						<?php esc_html_e( 'Kebijakan Bagasi, Check-in & Syarat Ketentuan (Opsional)', 'travel-core' ); ?>
						<code class="tc-key-pill">fb_syarat</code>
					</label>
					<?php
					wp_editor(
						(string) $syarat,
						'tc_editor_fb_syarat',
						array(
							'textarea_name' => 'fb_syarat',
							'textarea_rows' => 5,
							'media_buttons' => false,
							'teeny'         => true,
							'quicktags'     => true,
						)
					);
					?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Save meta fields for `fastboat` CPT.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public function save_fastboat_meta( $post_id, $post ) {
		if ( ! isset( $_POST['tc_fastboat_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tc_fastboat_meta_nonce'] ) ), 'tc_save_fastboat_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$text_fields = array(
			'fb_operator',
			'fb_harga_mulai',
			'fb_harga_pp',
			'fb_badge',
			'fb_rute_ringkas',
			'fb_pelabuhan',
			'fb_durasi',
			'fb_jadwal_ringkas',
			'fb_kapasitas',
			'fb_mesin',
			'fb_kecepatan',
			'fb_panjang',
			'fb_lebar',
			'fb_material',
			'fb_tahun',
			'fb_keselamatan',
			'fb_gallery',
		);

		foreach ( $text_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
			}
		}

		if ( isset( $_POST['fb_deskripsi_singkat'] ) ) {
			update_post_meta( $post_id, 'fb_deskripsi_singkat', sanitize_textarea_field( wp_unslash( $_POST['fb_deskripsi_singkat'] ) ) );
		}

		$wysiwyg_fields = array( 'fb_fasilitas', 'fb_jadwal_detail', 'fb_syarat' );
		foreach ( $wysiwyg_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $field, wp_kses_post( wp_unslash( $_POST[ $field ] ) ) );
			}
		}
	}
}
