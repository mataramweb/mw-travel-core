<?php
/**
 * Custom Post Types & Taxonomies Manager (100% Legacy JetEngine Compatible).
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Travel_Core_CPT_Manager
 */
class Travel_Core_CPT_Manager {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_CPT_Manager|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_CPT_Manager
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
		add_action( 'init', array( $this, 'register_post_types' ), 5 );
		add_action( 'init', array( $this, 'register_taxonomies' ), 5 );
		add_filter( 'get_the_archive_title', array( $this, 'filter_archive_titles' ) );

		// Term Meta Field `foto` for `tour-categories`.
		add_action( 'tour-categories_add_form_fields', array( $this, 'add_term_foto_field' ) );
		add_action( 'tour-categories_edit_form_fields', array( $this, 'edit_term_foto_field' ), 10, 2 );
		add_action( 'created_tour-categories', array( $this, 'save_term_foto_field' ) );
		add_action( 'edited_tour-categories', array( $this, 'save_term_foto_field' ) );

		// Admin list columns for Tour Categories, Packages, and Transport.
		add_filter( 'manage_edit-tour-categories_columns', array( $this, 'term_columns' ) );
		add_filter( 'manage_tour-categories_custom_column', array( $this, 'term_column_content' ), 10, 3 );

		add_filter( 'manage_packages_posts_columns', array( $this, 'packages_columns' ) );
		add_action( 'manage_packages_posts_custom_column', array( $this, 'packages_column_content' ), 10, 2 );

		add_filter( 'manage_transport_posts_columns', array( $this, 'transport_columns' ) );
		add_action( 'manage_transport_posts_custom_column', array( $this, 'transport_column_content' ), 10, 2 );

		add_filter( 'manage_fastboat_posts_columns', array( $this, 'fastboat_columns' ) );
		add_action( 'manage_fastboat_posts_custom_column', array( $this, 'fastboat_column_content' ), 10, 2 );
	}

	/**
	 * Register Custom Post Types (`packages` & `transport`).
	 */
	public function register_post_types() {
		// 1. Packages CPT.
		$packages_labels = array(
			'name'                  => _x( 'Packages', 'Post type general name', 'travel-core' ),
			'singular_name'         => _x( 'Package', 'Post type singular name', 'travel-core' ),
			'menu_name'             => _x( 'Packages', 'Admin Menu text', 'travel-core' ),
			'name_admin_bar'        => _x( 'Package', 'Add New on Toolbar', 'travel-core' ),
			'archives'              => __( 'Katalog Paket Tour', 'travel-core' ),
			'add_new'               => __( 'Tambah Paket Baru', 'travel-core' ),
			'add_new_item'          => __( 'Tambah Paket Tour Baru', 'travel-core' ),
			'new_item'              => __( 'Paket Tour Baru', 'travel-core' ),
			'edit_item'             => __( 'Edit Paket Tour', 'travel-core' ),
			'view_item'             => __( 'Lihat Paket Tour', 'travel-core' ),
			'all_items'             => __( 'Semua Paket Tour', 'travel-core' ),
			'search_items'          => __( 'Cari Paket Tour', 'travel-core' ),
			'not_found'             => __( 'Paket tour tidak ditemukan.', 'travel-core' ),
			'not_found_in_trash'    => __( 'Tidak ada paket tour di tong sampah.', 'travel-core' ),
			'featured_image'        => __( 'Foto Utama Paket', 'travel-core' ),
			'set_featured_image'    => __( 'Pilih Foto Utama Paket', 'travel-core' ),
			'remove_featured_image' => __( 'Hapus Foto Utama', 'travel-core' ),
		);

		$packages_args = array(
			'labels'             => $packages_labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => travel_core_is_post_type_menu_visible( 'packages' ),
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'packages',
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-palmtree',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		);

		register_post_type( 'packages', $packages_args );

		// 2. Transport CPT.
		$transport_labels = array(
			'name'                  => _x( 'Transport', 'Post type general name', 'travel-core' ),
			'singular_name'         => _x( 'Transport', 'Post type singular name', 'travel-core' ),
			'menu_name'             => _x( 'Transport', 'Admin Menu text', 'travel-core' ),
			'name_admin_bar'        => _x( 'Transport', 'Add New on Toolbar', 'travel-core' ),
			'archives'              => __( 'Katalog Sewa Mobil & Transport', 'travel-core' ),
			'add_new'               => __( 'Tambah Unit Baru', 'travel-core' ),
			'add_new_item'          => __( 'Tambah Unit Transport Baru', 'travel-core' ),
			'new_item'              => __( 'Unit Transport Baru', 'travel-core' ),
			'edit_item'             => __( 'Edit Unit Transport', 'travel-core' ),
			'view_item'             => __( 'Lihat Unit Transport', 'travel-core' ),
			'all_items'             => __( 'Semua Unit Transport', 'travel-core' ),
			'search_items'          => __( 'Cari Unit Transport', 'travel-core' ),
			'not_found'             => __( 'Unit transport tidak ditemukan.', 'travel-core' ),
			'not_found_in_trash'    => __( 'Tidak ada unit transport di tong sampah.', 'travel-core' ),
			'featured_image'        => __( 'Foto Kendaraan', 'travel-core' ),
			'set_featured_image'    => __( 'Pilih Foto Kendaraan', 'travel-core' ),
			'remove_featured_image' => __( 'Hapus Foto Kendaraan', 'travel-core' ),
		);

		$transport_args = array(
			'labels'             => $transport_labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => travel_core_is_post_type_menu_visible( 'transport' ),
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'transport',
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 21,
			'menu_icon'          => 'dashicons-car',
			'supports'           => array( 'title', 'editor', 'thumbnail' ),
		);

		register_post_type( 'transport', $transport_args );

		// 3. Fastboat CPT.
		$fastboat_labels = array(
			'name'                  => _x( 'Fastboat', 'Post type general name', 'travel-core' ),
			'singular_name'         => _x( 'Fastboat', 'Post type singular name', 'travel-core' ),
			'menu_name'             => _x( 'Fastboat', 'Admin Menu text', 'travel-core' ),
			'name_admin_bar'        => _x( 'Fastboat', 'Add New on Toolbar', 'travel-core' ),
			'archives'              => __( 'Armada & Tiket Fastboat', 'travel-core' ),
			'add_new'               => __( 'Tambah Fastboat', 'travel-core' ),
			'add_new_item'          => __( 'Tambah Armada Fastboat Baru', 'travel-core' ),
			'new_item'              => __( 'Armada Fastboat Baru', 'travel-core' ),
			'edit_item'             => __( 'Edit Armada Fastboat', 'travel-core' ),
			'view_item'             => __( 'Lihat Fastboat', 'travel-core' ),
			'all_items'             => __( 'Semua Fastboat', 'travel-core' ),
			'search_items'          => __( 'Cari Fastboat', 'travel-core' ),
			'not_found'             => __( 'Armada fastboat tidak ditemukan.', 'travel-core' ),
			'not_found_in_trash'    => __( 'Tidak ada fastboat di tong sampah.', 'travel-core' ),
			'featured_image'        => __( 'Foto Utama Kapal', 'travel-core' ),
			'set_featured_image'    => __( 'Pilih Foto Utama Kapal', 'travel-core' ),
			'remove_featured_image' => __( 'Hapus Foto Kapal', 'travel-core' ),
		);

		$fastboat_args = array(
			'labels'             => $fastboat_labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => travel_core_is_post_type_menu_visible( 'fastboat' ),
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'fastboat',
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 22,
			'menu_icon'          => 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="black"><path d="M20 21c-1.39 0-2.78-.47-4-1.32-2.44 1.71-5.56 1.71-8 0C6.78 20.53 5.39 21 4 21H2v2h2c1.38 0 2.74-.35 4-.99 2.52 1.29 5.48 1.29 8 0 1.26.65 2.62.99 4 .99h2v-2h-2zM3.95 19H4c1.6 0 3.02-.88 4-2 .98 1.12 2.4 2 4 2s3.02-.88 4-2c.98 1.12 2.4 2 4 2h.05l1.89-6.68c.08-.26.06-.54-.06-.78s-.34-.42-.6-.5L20 10.62V6c0-1.1-.9-2-2-2h-3V1H9v3H6c-1.1 0-2 .9-2 2v4.62l-1.29.42c-.26.08-.48.26-.6.5s-.15.52-.06.78L3.95 19zM6 6h12v3.97L12 8 6 9.97V6z"/></svg>' ),
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		);

		register_post_type( 'fastboat', $fastboat_args );
	}

	/**
	 * Register Custom Taxonomy (`tour-categories`).
	 */
	public function register_taxonomies() {
		$labels = array(
			'name'              => _x( 'Tour Categories', 'taxonomy general name', 'travel-core' ),
			'singular_name'     => _x( 'Tour Category', 'taxonomy singular name', 'travel-core' ),
			'search_items'      => __( 'Cari Kategori Tour', 'travel-core' ),
			'all_items'         => __( 'Semua Kategori Tour', 'travel-core' ),
			'parent_item'       => __( 'Kategori Induk', 'travel-core' ),
			'parent_item_colon' => __( 'Kategori Induk:', 'travel-core' ),
			'edit_item'         => __( 'Edit Kategori Tour', 'travel-core' ),
			'update_item'       => __( 'Update Kategori Tour', 'travel-core' ),
			'add_new_item'      => __( 'Tambah Kategori Tour Baru', 'travel-core' ),
			'new_item_name'     => __( 'Nama Kategori Tour Baru', 'travel-core' ),
			'menu_name'         => __( 'Tour Categories', 'travel-core' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'hierarchical'       => true,
			'show_admin_column'  => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'tour-categories',
				'with_front' => false,
			),
		);

		register_taxonomy( 'tour-categories', array( 'packages' ), $args );

		// 2. Fastboat Routes Taxonomy (`fastboat-routes`).
		$fb_route_labels = array(
			'name'              => _x( 'Rute Fastboat', 'taxonomy general name', 'travel-core' ),
			'singular_name'     => _x( 'Rute Fastboat', 'taxonomy singular name', 'travel-core' ),
			'search_items'      => __( 'Cari Rute Fastboat', 'travel-core' ),
			'all_items'         => __( 'Semua Rute Fastboat', 'travel-core' ),
			'parent_item'       => __( 'Rute Induk', 'travel-core' ),
			'parent_item_colon' => __( 'Rute Induk:', 'travel-core' ),
			'edit_item'         => __( 'Edit Rute Fastboat', 'travel-core' ),
			'update_item'       => __( 'Update Rute Fastboat', 'travel-core' ),
			'add_new_item'      => __( 'Tambah Rute Baru', 'travel-core' ),
			'new_item_name'     => __( 'Nama Rute Baru', 'travel-core' ),
			'menu_name'         => __( 'Rute Fastboat', 'travel-core' ),
		);

		$fb_route_args = array(
			'labels'             => $fb_route_labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'hierarchical'       => true,
			'show_admin_column'  => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'fastboat-routes',
				'with_front' => false,
			),
		);

		register_taxonomy( 'fastboat-routes', array( 'fastboat' ), $fb_route_args );
	}

	/**
	 * Customize archive titles for Packages and Transport.
	 *
	 * @param string $title Default archive title.
	 * @return string
	 */
	public function filter_archive_titles( $title ) {
		if ( is_post_type_archive( 'packages' ) ) {
			return travel_core_get_setting( 'packages_archive_title', __( 'Katalog Paket Tour', 'travel-core' ) );
		}
		if ( is_post_type_archive( 'transport' ) ) {
			return travel_core_get_setting( 'transport_archive_title', __( 'Katalog Sewa Mobil & Transport', 'travel-core' ) );
		}
		if ( is_post_type_archive( 'fastboat' ) ) {
			return travel_core_get_setting( 'fastboat_archive_title', __( 'Armada & Tiket Fastboat', 'travel-core' ) );
		}
		if ( is_tax( 'tour-categories' ) || is_tax( 'fastboat-routes' ) ) {
			return single_term_title( '', false );
		}
		return $title;
	}

	/**
	 * Render "Foto Kategori" field on "Add New Term" screen for `tour-categories`.
	 */
	public function add_term_foto_field() {
		wp_nonce_field( 'travel_core_term_foto_nonce', 'travel_core_term_foto_nonce_field' );
		?>
		<div class="form-field term-foto-wrap">
			<label for="tc_term_foto"><?php esc_html_e( 'Foto Kategori / Destinasi', 'travel-core' ); ?></label>
			<?php $this->render_term_foto_control( '', '' ); ?>
		</div>
		<?php
	}

	/**
	 * Shared photo picker control (used by Add & Edit term screens).
	 *
	 * @param string $value     Stored value (attachment ID or URL).
	 * @param string $image_url Preview image URL.
	 */
	private function render_term_foto_control( $value, $image_url ) {
		$has_image = ! empty( $image_url );
		?>
		<div class="tc-term-foto-field<?php echo $has_image ? ' has-image' : ''; ?>" id="tc_term_foto_field">
			<input type="hidden" name="foto" id="tc_term_foto" value="<?php echo esc_attr( $value ); ?>" />

			<div class="tc-term-foto-preview" id="tc_term_foto_preview" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Pilih foto kategori', 'travel-core' ); ?>">
				<img class="tc-term-foto-img" <?php echo $has_image ? 'src="' . esc_url( $image_url ) . '"' : ''; ?> alt="" />
				<div class="tc-term-foto-empty">
					<span class="dashicons dashicons-format-image"></span>
					<strong><?php esc_html_e( 'Belum ada foto', 'travel-core' ); ?></strong>
					<small><?php esc_html_e( 'Klik untuk memilih dari Media Library', 'travel-core' ); ?></small>
				</div>
				<span class="tc-term-foto-hover">
					<span class="dashicons dashicons-edit"></span>
					<?php esc_html_e( 'Ganti Foto', 'travel-core' ); ?>
				</span>
			</div>

			<div class="tc-term-media-buttons">
				<button type="button" class="button button-secondary" id="tc_upload_term_foto_btn">
					<span class="dashicons dashicons-upload"></span>
					<span class="tc-btn-label-empty"><?php esc_html_e( 'Pilih / Upload Foto', 'travel-core' ); ?></span>
					<span class="tc-btn-label-filled"><?php esc_html_e( 'Ganti Foto', 'travel-core' ); ?></span>
				</button>
				<button type="button" class="button-link button-link-delete" id="tc_remove_term_foto_btn">
					<span class="dashicons dashicons-trash"></span>
					<?php esc_html_e( 'Hapus', 'travel-core' ); ?>
				</button>
			</div>

			<p class="description">
				<?php esc_html_e( 'Rekomendasi rasio landscape 3:2 / 16:10, minimal 1200×800px. Foto akan otomatis di-crop (cover) pada kartu kategori.', 'travel-core' ); ?>
			</p>
		</div>
		<?php
	}

	/**
	 * Render "Foto Kategori" field on "Edit Term" screen for `tour-categories`.
	 *
	 * @param WP_Term $term     Current term object.
	 * @param string  $taxonomy Current taxonomy slug.
	 */
	public function edit_term_foto_field( $term, $taxonomy ) {
		wp_nonce_field( 'travel_core_term_foto_nonce', 'travel_core_term_foto_nonce_field' );
		$raw_value = get_term_meta( $term->term_id, 'foto', true );
		$image_url = travel_core_get_term_image_url( $term->term_id, 'foto', 'medium_large' );

		// Determine scalar value to store in hidden input (preserve attachment ID or URL).
		$scalar_val = '';
		if ( is_numeric( $raw_value ) || is_string( $raw_value ) ) {
			$scalar_val = (string) $raw_value;
		} elseif ( is_array( $raw_value ) && ! empty( $raw_value['id'] ) ) {
			$scalar_val = (string) $raw_value['id'];
		} elseif ( ! empty( $image_url ) ) {
			$scalar_val = $image_url;
		}
		?>
		<tr class="form-field term-foto-wrap">
			<th scope="row">
				<label for="tc_term_foto"><?php esc_html_e( 'Foto Kategori / Destinasi', 'travel-core' ); ?></label>
			</th>
			<td>
				<?php $this->render_term_foto_control( $scalar_val, (string) $image_url ); ?>
			</td>
		</tr>
		<?php
	}

	/**
	 * Save `foto` term meta on create/update of `tour-categories`.
	 *
	 * @param int $term_id Term ID.
	 */
	public function save_term_foto_field( $term_id ) {
		if ( ! isset( $_POST['travel_core_term_foto_nonce_field'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['travel_core_term_foto_nonce_field'] ) ), 'travel_core_term_foto_nonce' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_categories' ) ) {
			return;
		}

		if ( isset( $_POST['foto'] ) ) {
			$val = sanitize_text_field( wp_unslash( $_POST['foto'] ) );
			if ( '' === $val ) {
				delete_term_meta( $term_id, 'foto' );
			} elseif ( is_numeric( $val ) ) {
				update_term_meta( $term_id, 'foto', absint( $val ) );
			} else {
				update_term_meta( $term_id, 'foto', esc_url_raw( $val ) );
			}
		}
	}

	/**
	 * Add `Foto` column to `tour-categories` admin table.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public function term_columns( $columns ) {
		$new_columns = array();
		foreach ( $columns as $key => $label ) {
			if ( 'name' === $key ) {
				$new_columns['tc_foto'] = __( 'Foto', 'travel-core' );
			}
			$new_columns[ $key ] = $label;
		}
		return $new_columns;
	}

	/**
	 * Render `Foto` column content in `tour-categories` admin table.
	 *
	 * @param string $content     Column output.
	 * @param string $column_name Column key.
	 * @param int    $term_id     Term ID.
	 * @return string
	 */
	public function term_column_content( $content, $column_name, $term_id ) {
		if ( 'tc_foto' === $column_name ) {
			$url = travel_core_get_term_image_url( $term_id, 'foto', 'thumbnail' );
			if ( $url ) {
				return '<img class="tc-term-thumb" src="' . esc_url( $url ) . '" alt="" loading="lazy" />';
			}
			return '<span class="tc-term-thumb tc-term-thumb-empty"><span class="dashicons dashicons-format-image"></span></span>';
		}
		return $content;
	}

	/**
	 * Custom columns for `packages` CPT list table.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function packages_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $title ) {
			if ( 'title' === $key ) {
				$new['tc_thumb'] = __( 'Foto', 'travel-core' );
			}
			$new[ $key ] = $title;
			if ( 'title' === $key ) {
				$new['tc_harga']  = __( 'Harga Utama', 'travel-core' );
				$new['tc_lokasi'] = __( 'Lokasi', 'travel-core' );
				$new['tc_durasi'] = __( 'Durasi', 'travel-core' );
			}
		}
		return $new;
	}

	/**
	 * Populate custom columns for `packages` CPT list table.
	 *
	 * @param string $column  Column slug.
	 * @param int    $post_id Post ID.
	 */
	public function packages_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'tc_thumb':
				if ( has_post_thumbnail( $post_id ) ) {
					echo get_the_post_thumbnail( $post_id, array( 56, 56 ), array( 'style' => 'width:56px;height:56px;object-fit:cover;border-radius:6px;' ) );
				} else {
					echo '<span class="dashicons dashicons-palmtree" style="color:#c3c4c7;font-size:26px;"></span>';
				}
				break;
			case 'tc_harga':
				$harga = get_post_meta( $post_id, 'harga', true );
				echo $harga ? '<strong>' . esc_html( $harga ) . '</strong>' : '<span style="color:#999;">—</span>';
				break;
			case 'tc_lokasi':
				$lokasi = get_post_meta( $post_id, 'lokasi', true );
				echo $lokasi ? esc_html( $lokasi ) : '<span style="color:#999;">—</span>';
				break;
			case 'tc_durasi':
				$durasi = get_post_meta( $post_id, 'durasi', true );
				echo $durasi ? esc_html( $durasi ) : '<span style="color:#999;">—</span>';
				break;
		}
	}

	/**
	 * Custom columns for `transport` CPT list table.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function transport_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $title ) {
			if ( 'title' === $key ) {
				$new['tc_thumb'] = __( 'Unit', 'travel-core' );
			}
			$new[ $key ] = $title;
			if ( 'title' === $key ) {
				$new['tc_seat']  = __( 'Seat', 'travel-core' );
				$new['tc_cc']    = __( 'Mesin (CC)', 'travel-core' );
				$new['tc_mtat']  = __( 'Transmisi', 'travel-core' );
				$new['tc_badge'] = __( 'Badge', 'travel-core' );
			}
		}
		return $new;
	}

	/**
	 * Populate custom columns for `transport` CPT list table.
	 *
	 * @param string $column  Column slug.
	 * @param int    $post_id Post ID.
	 */
	public function transport_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'tc_thumb':
				if ( has_post_thumbnail( $post_id ) ) {
					echo get_the_post_thumbnail( $post_id, array( 64, 48 ), array( 'style' => 'width:64px;height:48px;object-fit:cover;border-radius:6px;' ) );
				} else {
					echo '<span class="dashicons dashicons-car" style="color:#c3c4c7;font-size:26px;"></span>';
				}
				break;
			case 'tc_seat':
				$seat = get_post_meta( $post_id, 'seat', true );
				echo $seat ? esc_html( $seat ) : '<span style="color:#999;">—</span>';
				break;
			case 'tc_cc':
				$cc = get_post_meta( $post_id, 'cc', true );
				echo $cc ? esc_html( $cc ) : '<span style="color:#999;">—</span>';
				break;
			case 'tc_mtat':
				$mtat = get_post_meta( $post_id, 'mtat', true );
				echo $mtat ? esc_html( $mtat ) : '<span style="color:#999;">—</span>';
				break;
			case 'tc_badge':
				$badge = get_post_meta( $post_id, 'badge_transport', true );
				echo $badge ? '<span class="tc-admin-badge">' . esc_html( $badge ) . '</span>' : '<span style="color:#999;">—</span>';
				break;
		}
	}

	/**
	 * Custom columns for `fastboat` CPT list table.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function fastboat_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $title ) {
			if ( 'title' === $key ) {
				$new['tc_thumb'] = __( 'Kapal', 'travel-core' );
			}
			$new[ $key ] = $title;
			if ( 'title' === $key ) {
				$new['tc_fb_operator']  = __( 'Operator', 'travel-core' );
				$new['tc_fb_kapasitas'] = __( 'Kapasitas', 'travel-core' );
				$new['tc_fb_kecepatan'] = __( 'Kecepatan', 'travel-core' );
				$new['tc_fb_harga']     = __( 'Harga Mulai', 'travel-core' );
				$new['tc_fb_badge']     = __( 'Badge', 'travel-core' );
			}
		}
		return $new;
	}

	/**
	 * Populate custom columns for `fastboat` CPT list table.
	 *
	 * @param string $column  Column slug.
	 * @param int    $post_id Post ID.
	 */
	public function fastboat_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'tc_thumb':
				if ( has_post_thumbnail( $post_id ) ) {
					echo get_the_post_thumbnail( $post_id, array( 64, 48 ), array( 'style' => 'width:64px;height:48px;object-fit:cover;border-radius:6px;' ) );
				} else {
					echo '<span class="dashicons dashicons-location-alt" style="color:#c3c4c7;font-size:26px;"></span>';
				}
				break;
			case 'tc_fb_operator':
				$val = get_post_meta( $post_id, 'fb_operator', true );
				echo $val ? esc_html( $val ) : '<span style="color:#999;">—</span>';
				break;
			case 'tc_fb_kapasitas':
				$val = get_post_meta( $post_id, 'fb_kapasitas', true );
				echo $val ? esc_html( $val ) : '<span style="color:#999;">—</span>';
				break;
			case 'tc_fb_kecepatan':
				$val = get_post_meta( $post_id, 'fb_kecepatan', true );
				echo $val ? esc_html( $val ) : '<span style="color:#999;">—</span>';
				break;
			case 'tc_fb_harga':
				$val = get_post_meta( $post_id, 'fb_harga_mulai', true );
				echo $val ? '<strong>' . esc_html( $val ) . '</strong>' : '<span style="color:#999;">—</span>';
				break;
			case 'tc_fb_badge':
				$val = get_post_meta( $post_id, 'fb_badge', true );
				echo $val ? '<span class="tc-admin-badge">' . esc_html( $val ) . '</span>' : '<span style="color:#999;">—</span>';
				break;
		}
	}
}
