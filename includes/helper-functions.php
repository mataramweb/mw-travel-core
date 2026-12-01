<?php
/**
 * Helper Functions for Travel Core & Elementor Addons.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get default plugin settings.
 *
 * @return array
 */
function travel_core_get_default_settings() {
	return array(
		'whatsapp_number'        => '6281234567890',
		'whatsapp_greeting_pkg'  => 'Halo Admin, saya tertarik memesan Paket Tour: *{title}* ({url}). Mohon informasi ketersediaan dan detailnya.',
		'whatsapp_greeting_trn'  => 'Halo Admin, saya ingin menyewa unit transport: *{title}* ({url}). Mohon info ketersediaan dan tarifnya.',
		'whatsapp_greeting_fb'   => 'Halo Admin, saya tertarik memesan tiket Fastboat *{title}* ({url}). Mohon info jadwal dan ketersediaan kursinya.',
		'agency_name'            => get_bloginfo( 'name' ),
		'agency_phone'           => '+62 812-3456-7890',
		'agency_email'           => get_option( 'admin_email' ),
		'agency_address'         => 'Mataram, Lombok, Nusa Tenggara Barat, Indonesia',
		'primary_color'          => '#0D5CE8',
		'secondary_color'        => '#f59e0b',
		'packages_archive_title' => 'Katalog Paket Tour',
		'packages_archive_desc'  => 'Temukan pilihan paket wisata terbaik dengan layanan profesional, itinerary fleksibel, dan harga transparan.',
		'packages_hero_bg'            => '',
		'packages_archive_style'      => 'style-2',
		'transport_archive_title'     => 'Katalog Sewa Mobil & Transport',
		'transport_archive_desc'      => 'Pilihan armada terawat, bersih, dan nyaman dengan layanan sopir berpengalaman maupun lepas kunci.',
		'transport_hero_bg'           => '',
		'transport_archive_style'     => 'style-1',
		'transport_archive_page_id'   => 0,
		'transport_archive_columns'   => 'auto',
		'transport_archive_orderby'   => 'menu_order',
		'transport_archive_open_first' => 0,
		'transport_archive_show_search'=> 1,
		'transport_archive_show_detail'=> 1,
		'transport_archive_detail_action' => 'auto',
		'fastboat_archive_title'      => 'Armada & Tiket Fastboat',
		'fastboat_archive_desc'       => 'Pilihan armada fastboat berstandar keselamatan tinggi dengan spesifikasi lengkap, jadwal pasti, dan pemesanan cepat.',
		'fastboat_hero_bg'            => '',
		'fastboat_archive_style'      => 'style-1',
		'visible_post_types'          => array(
			'packages'  => 1,
			'transport' => 1,
			'fastboat'  => 1,
		),
		'archive_posts_per_page'      => 9,
	);
}

/**
 * Retrieve all supported Transport card style slugs.
 *
 * @return string[]
 */
function travel_core_get_transport_card_styles() {
	return array( 'style-1', 'style-2', 'style-3', 'style-4', 'style-5', 'style-6', 'style-7' );
}

/**
 * Check whether a Transport card style defaults to opening the Quick View popup modal.
 *
 * @param string $style Card style slug.
 * @return bool
 */
function travel_core_is_popup_transport_style( $style ) {
	return in_array( (string) $style, array( 'style-4', 'style-5', 'style-6', 'style-7' ), true );
}

/**
 * Retrieve the active default Transport catalog/archive URL.
 * Uses the selected custom Page if configured and published, otherwise `/transport/`.
 *
 * @return string
 */
function travel_core_get_transport_archive_url() {
	$page_id = absint( travel_core_get_setting( 'transport_archive_page_id', 0 ) );
	if ( $page_id > 0 && 'publish' === get_post_status( $page_id ) ) {
		$permalink = get_permalink( $page_id );
		if ( $permalink ) {
			return $permalink;
		}
	}

	$archive_url = get_post_type_archive_link( 'transport' );
	return $archive_url ? $archive_url : home_url( '/transport/' );
}

/**
 * Retrieve a specific plugin setting with fallback.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Optional fallback value.
 * @return mixed
 */
function travel_core_get_setting( $key, $default = null ) {
	$defaults = travel_core_get_default_settings();
	$options  = get_option( 'travel_core_settings', array() );

	if ( isset( $options[ $key ] ) && '' !== $options[ $key ] ) {
		return $options[ $key ];
	}

	if ( null !== $default ) {
		return $default;
	}

	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Safely detect and return the term image URL whether JetEngine or native WP saved:
 * 1) Attachment ID (int or numeric string)
 * 2) Direct URL (string)
 * 3) Serialized array / associative array (e.g. ['id' => 123, 'url' => '...'])
 *
 * @param int    $term_id  Term ID.
 * @param string $meta_key Term meta key (default: 'foto').
 * @param string $size     Image size (default: 'large').
 * @return string Image URL or empty string.
 */
function travel_core_get_term_image_url( $term_id, $meta_key = 'foto', $size = 'large' ) {
	$term_id = absint( $term_id );
	if ( ! $term_id ) {
		return '';
	}

	$raw = get_term_meta( $term_id, $meta_key, true );
	if ( empty( $raw ) ) {
		return '';
	}

	// Unserialize if needed.
	if ( is_string( $raw ) && is_serialized( $raw ) ) {
		$raw = maybe_unserialize( $raw );
	}

	// Decode JSON if needed (some JetEngine configs store JSON).
	if ( is_string( $raw ) && 0 === strpos( trim( $raw ), '{' ) ) {
		$decoded = json_decode( $raw, true );
		if ( is_array( $decoded ) ) {
			$raw = $decoded;
		}
	}

	// Case 1: Array (JetEngine media array format or indexed array).
	if ( is_array( $raw ) ) {
		if ( ! empty( $raw['id'] ) && is_numeric( $raw['id'] ) ) {
			$url = wp_get_attachment_image_url( absint( $raw['id'] ), $size );
			if ( $url ) {
				return $url;
			}
		}
		if ( ! empty( $raw['url'] ) && is_string( $raw['url'] ) ) {
			return esc_url_raw( $raw['url'] );
		}
		// Check first element if indexed array.
		$first = reset( $raw );
		if ( is_numeric( $first ) ) {
			$url = wp_get_attachment_image_url( absint( $first ), $size );
			return $url ? $url : '';
		}
		if ( is_string( $first ) && filter_var( $first, FILTER_VALIDATE_URL ) ) {
			return esc_url_raw( $first );
		}
		return '';
	}

	// Case 2: Numeric attachment ID.
	if ( is_numeric( $raw ) && absint( $raw ) > 0 ) {
		$url = wp_get_attachment_image_url( absint( $raw ), $size );
		if ( $url ) {
			return $url;
		}
	}

	// Case 3: Direct URL string.
	if ( is_string( $raw ) ) {
		$raw = trim( $raw );
		if ( filter_var( $raw, FILTER_VALIDATE_URL ) || 0 === strpos( $raw, '/' ) ) {
			return esc_url_raw( $raw );
		}
	}

	return '';
}

/**
 * Get attachment IDs from a package gallery meta field.
 * Safely handles comma-separated IDs, JetEngine arrays, or single IDs.
 *
 * @param int    $post_id  Post ID.
 * @param string $meta_key Meta key (default: 'package_gallery').
 * @return int[] Array of attachment IDs.
 */
function travel_core_get_gallery_ids( $post_id, $meta_key = 'package_gallery' ) {
	$raw = get_post_meta( $post_id, $meta_key, true );
	if ( empty( $raw ) ) {
		return array();
	}

	if ( is_string( $raw ) && is_serialized( $raw ) ) {
		$raw = maybe_unserialize( $raw );
	}

	$ids = array();

	if ( is_array( $raw ) ) {
		foreach ( $raw as $item ) {
			if ( is_numeric( $item ) ) {
				$ids[] = absint( $item );
			} elseif ( is_array( $item ) && ! empty( $item['id'] ) ) {
				$ids[] = absint( $item['id'] );
			} elseif ( is_string( $item ) && filter_var( $item, FILTER_VALIDATE_URL ) ) {
				$att_id = attachment_url_to_postid( $item );
				if ( $att_id ) {
					$ids[] = absint( $att_id );
				}
			}
		}
	} elseif ( is_string( $raw ) ) {
		$parts = explode( ',', $raw );
		foreach ( $parts as $part ) {
			$part = trim( $part );
			if ( is_numeric( $part ) && absint( $part ) > 0 ) {
				$ids[] = absint( $part );
			} elseif ( filter_var( $part, FILTER_VALIDATE_URL ) ) {
				$att_id = attachment_url_to_postid( $part );
				if ( $att_id ) {
					$ids[] = absint( $att_id );
				}
			}
		}
	} elseif ( is_numeric( $raw ) ) {
		$ids[] = absint( $raw );
	}

	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * Get normalized gallery image data (large & full URLs + alt text) for a post.
 * Also includes the post's featured image first if available and not already in gallery.
 *
 * @param int    $post_id          Post ID.
 * @param string $meta_key         Gallery meta key.
 * @param bool   $include_featured Whether to prepend featured image.
 * @return array Array of ['id' => int, 'large' => string, 'full' => string, 'thumb' => string, 'alt' => string].
 */
function travel_core_get_gallery_images( $post_id, $meta_key = 'package_gallery', $include_featured = true ) {
	$ids = travel_core_get_gallery_ids( $post_id, $meta_key );

	if ( $include_featured && has_post_thumbnail( $post_id ) ) {
		$thumb_id = get_post_thumbnail_id( $post_id );
		if ( $thumb_id && ! in_array( (int) $thumb_id, $ids, true ) ) {
			array_unshift( $ids, (int) $thumb_id );
		}
	}

	$images = array();
	foreach ( $ids as $id ) {
		$full  = wp_get_attachment_image_url( $id, 'full' );
		$large = wp_get_attachment_image_url( $id, 'large' );
		$thumb = wp_get_attachment_image_url( $id, 'medium_large' );
		if ( ! $full && ! $large ) {
			continue;
		}
		$alt      = get_post_meta( $id, '_wp_attachment_image_alt', true );
		$images[] = array(
			'id'    => $id,
			'full'  => $full ? $full : $large,
			'large' => $large ? $large : $full,
			'thumb' => $thumb ? $thumb : ( $large ? $large : $full ),
			'alt'   => $alt ? $alt : get_the_title( $post_id ),
		);
	}

	return $images;
}

/**
 * Retrieve normalized itinerary repeater array for a package.
 *
 * @param int $post_id Post ID.
 * @return array Array of ['day_title' => string, 'day_time' => string, 'day_description' => string]
 */
function travel_core_get_itinerary_list( $post_id ) {
	$raw = get_post_meta( $post_id, 'itinerary_list', true );
	if ( empty( $raw ) ) {
		return array();
	}

	if ( is_string( $raw ) && is_serialized( $raw ) ) {
		$raw = maybe_unserialize( $raw );
	}

	if ( ! is_array( $raw ) ) {
		return array();
	}

	$normalized = array();
	foreach ( $raw as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$title = isset( $row['day_title'] ) ? trim( (string) $row['day_title'] ) : '';
		$time  = isset( $row['day_time'] ) ? trim( (string) $row['day_time'] ) : '';
		$desc  = isset( $row['day_description'] ) ? trim( (string) $row['day_description'] ) : '';

		if ( '' === $title && '' === $desc ) {
			continue;
		}

		$normalized[] = array(
			'day_title'       => $title,
			'day_time'        => $time,
			'day_description' => $desc,
		);
	}

	return $normalized;
}

/**
 * Clean and normalize a WhatsApp phone number to international digits (e.g. 62812...).
 *
 * @param string $phone Phone string.
 * @return string Digits only.
 */
function travel_core_format_whatsapp_phone( $phone = '' ) {
	if ( empty( $phone ) ) {
		$phone = travel_core_get_setting( 'whatsapp_number', '6281234567890' );
	}
	$digits = preg_replace( '/[^0-9]/', '', (string) $phone );
	if ( 0 === strpos( $digits, '08' ) ) {
		$digits = '62' . substr( $digits, 1 );
	}
	return $digits;
}

/**
 * Generate a direct WhatsApp URL with prefilled text.
 *
 * @param string $message Text message.
 * @param string $phone   Optional custom WhatsApp phone number.
 * @return string WhatsApp URL.
 */
function travel_core_get_whatsapp_url( $message = '', $phone = '' ) {
	$digits = travel_core_format_whatsapp_phone( $phone );
	$url    = 'https://wa.me/' . $digits;
	if ( ! empty( $message ) ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

/**
 * Generate WhatsApp booking URL for a specific Tour Package post.
 *
 * @param int    $post_id        Post ID.
 * @param string $custom_message Optional custom message template.
 * @param string $phone          Optional custom phone number.
 * @return string
 */
function travel_core_get_package_whatsapp_url( $post_id, $custom_message = '', $phone = '' ) {
	$title    = get_the_title( $post_id );
	$url      = get_permalink( $post_id );
	$harga    = get_post_meta( $post_id, 'harga', true );
	$durasi   = get_post_meta( $post_id, 'durasi', true );
	$template = ! empty( $custom_message ) ? $custom_message : travel_core_get_setting( 'whatsapp_greeting_pkg' );

	$message = str_replace(
		array( '{title}', '{url}', '{harga}', '{durasi}' ),
		array( $title, $url, (string) $harga, (string) $durasi ),
		$template
	);

	return travel_core_get_whatsapp_url( $message, $phone );
}

/**
 * Generate WhatsApp booking URL for a specific Transport post.
 *
 * @param int    $post_id        Post ID.
 * @param string $custom_message Optional custom message template.
 * @param string $phone          Optional custom phone number.
 * @return string
 */
function travel_core_get_transport_whatsapp_url( $post_id, $custom_message = '', $phone = '' ) {
	$title    = get_the_title( $post_id );
	$url      = get_permalink( $post_id );
	$template = ! empty( $custom_message ) ? $custom_message : travel_core_get_setting( 'whatsapp_greeting_trn' );

	$message = str_replace(
		array( '{title}', '{url}' ),
		array( $title, $url ),
		$template
	);

	return travel_core_get_whatsapp_url( $message, $phone );
}

/**
 * Extract a concise single-line price preview from Transport's WYSIWYG `harga` meta.
 *
 * @param string $raw_html Raw HTML or text from `harga` meta.
 * @return string Concise first line or price snippet.
 */
function travel_core_extract_first_price( $raw_html ) {
	if ( empty( $raw_html ) ) {
		return '';
	}
	$text  = wp_strip_all_tags( $raw_html );
	$lines = preg_split( '/\r\n|\r|\n/', trim( $text ) );
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( ! empty( $line ) ) {
			return wp_trim_words( $line, 8, '' );
		}
	}
	return '';
}

/**
 * Get structured "Start From" price (`price` and optional `unit`) for a Transport CPT item.
 * Prioritizes explicit `harga_mulai` meta, then falls back to parsing the WYSIWYG `harga` list
 * (skipping Overtime / unavailable lines).
 *
 * @param int $post_id Transport post ID.
 * @return array{price:string, unit:string}
 */
function travel_core_get_transport_start_price( $post_id ) {
	$explicit = trim( (string) get_post_meta( $post_id, 'harga_mulai', true ) );
	if ( '' !== $explicit ) {
		if ( preg_match( '/^(.+?)\s*(\/\s*.+)$/', $explicit, $m ) ) {
			return array(
				'price' => trim( $m[1] ),
				'unit'  => trim( $m[2] ),
			);
		}
		return array(
			'price' => $explicit,
			'unit'  => '',
		);
	}

	$raw_html = (string) get_post_meta( $post_id, 'harga', true );
	if ( '' === trim( $raw_html ) ) {
		return array(
			'price' => '',
			'unit'  => '',
		);
	}

	// Normalize block tags into line breaks before stripping tags.
	$normalized = preg_replace( '/<\/(li|p|div|tr)>|<br\s*\/?>/i', "\n", $raw_html );
	$lines      = preg_split( '/\r\n|\r|\n/', wp_strip_all_tags( (string) $normalized ) );

	foreach ( (array) $lines as $line ) {
		$line = trim( html_entity_decode( (string) $line, ENT_QUOTES, 'UTF-8' ) );
		if ( '' === $line ) {
			continue;
		}
		$lower = strtolower( $line );
		if ( false !== strpos( $lower, 'overtime' ) || false !== strpos( $lower, 'tidak tersedia' ) ) {
			continue;
		}
		if ( preg_match( '/(?:Rp\.?\s*)?([0-9]{1,3}(?:[.,][0-9]{3})+)(?:\s*(\/\s*[^,\n]+))?/i', $line, $m ) ) {
			$amount = 'Rp ' . str_replace( ',', '.', trim( $m[1] ) );
			$unit   = isset( $m[2] ) ? trim( preg_replace( '/\s+/', ' ', $m[2] ) ) : '';
			return array(
				'price' => $amount,
				'unit'  => $unit,
			);
		}
	}

	return array(
		'price' => '',
		'unit'  => '',
	);
}

/**
 * Safely sanitize HTML that may include Google Maps `<iframe>`.
 *
 * @param string $html Raw HTML.
 * @return string Sanitized HTML.
 */
function travel_core_kses_iframe( $html ) {
	if ( empty( $html ) ) {
		return '';
	}

	$allowed_tags           = wp_kses_allowed_html( 'post' );
	$allowed_tags['iframe'] = array(
		'src'             => true,
		'width'           => true,
		'height'          => true,
		'frameborder'     => true,
		'style'           => true,
		'allow'           => true,
		'allowfullscreen' => true,
		'loading'         => true,
		'referrerpolicy'  => true,
		'title'           => true,
		'class'           => true,
	);

	return wp_kses( $html, $allowed_tags );
}

/**
 * Retrieve all supported Fastboat card style slugs.
 *
 * @return string[]
 */
function travel_core_get_fastboat_card_styles() {
	return array( 'style-1', 'style-2', 'style-3', 'style-4', 'style-5' );
}

/**
 * Retrieve the Fastboat archive URL.
 *
 * @return string
 */
function travel_core_get_fastboat_archive_url() {
	$archive_url = get_post_type_archive_link( 'fastboat' );
	return $archive_url ? $archive_url : home_url( '/fastboat/' );
}

/**
 * Build a WhatsApp booking URL for a Fastboat item.
 *
 * @param int    $post_id        Fastboat post ID.
 * @param string $custom_message Optional custom message.
 * @return string
 */
function travel_core_get_fastboat_whatsapp_url( $post_id, $custom_message = '' ) {
	$phone = travel_core_format_whatsapp_phone();
	if ( '' === $custom_message ) {
		$template = travel_core_get_setting(
			'whatsapp_greeting_fb',
			'Halo Admin, saya tertarik memesan tiket Fastboat *{title}* ({url}). Mohon info jadwal dan ketersediaan kursinya.'
		);
		$message = str_replace(
			array( '{title}', '{url}' ),
			array( get_the_title( $post_id ), get_permalink( $post_id ) ),
			$template
		);
	} else {
		$message = $custom_message;
	}

	return 'https://wa.me/' . rawurlencode( $phone ) . '?text=' . rawurlencode( $message );
}

/**
 * Retrieve structured technical specifications for a Fastboat post.
 *
 * @param int  $post_id       Fastboat post ID.
 * @param bool $include_empty Whether to include empty specs.
 * @return array[]
 */
function travel_core_get_fastboat_specs( $post_id, $include_empty = false ) {
	$spec_defs = array(
		'fb_kapasitas'      => array(
			'label' => __( 'Kapasitas', 'travel-core' ),
			'icon'  => 'fa-solid fa-users',
		),
		'fb_mesin'          => array(
			'label' => __( 'Mesin', 'travel-core' ),
			'icon'  => 'fa-solid fa-gears',
		),
		'fb_kecepatan'      => array(
			'label' => __( 'Kecepatan', 'travel-core' ),
			'icon'  => 'fa-solid fa-gauge-high',
		),
		'fb_durasi'         => array(
			'label' => __( 'Waktu Tempuh', 'travel-core' ),
			'icon'  => 'fa-regular fa-clock',
		),
		'fb_panjang'        => array(
			'label' => __( 'Panjang (LOA)', 'travel-core' ),
			'icon'  => 'fa-solid fa-ruler-horizontal',
		),
		'fb_lebar'          => array(
			'label' => __( 'Lebar (Beam)', 'travel-core' ),
			'icon'  => 'fa-solid fa-arrows-left-right',
		),
		'fb_material'       => array(
			'label' => __( 'Material Lambung', 'travel-core' ),
			'icon'  => 'fa-solid fa-shield-halved',
		),
		'fb_tahun'          => array(
			'label' => __( 'Tahun Pembuatan', 'travel-core' ),
			'icon'  => 'fa-regular fa-calendar',
		),
		'fb_pelabuhan'      => array(
			'label' => __( 'Pelabuhan', 'travel-core' ),
			'icon'  => 'fa-solid fa-anchor',
		),
		'fb_jadwal_ringkas' => array(
			'label' => __( 'Jadwal', 'travel-core' ),
			'icon'  => 'fa-solid fa-calendar-day',
		),
		'fb_keselamatan'    => array(
			'label' => __( 'Keselamatan', 'travel-core' ),
			'icon'  => 'fa-solid fa-life-ring',
		),
	);

	$specs = array();
	foreach ( $spec_defs as $meta_key => $meta ) {
		$val = trim( (string) get_post_meta( $post_id, $meta_key, true ) );
		if ( '' === $val && ! $include_empty ) {
			continue;
		}
		$specs[ $meta_key ] = array(
			'key'   => $meta_key,
			'label' => $meta['label'],
			'icon'  => $meta['icon'],
			'value' => $val,
		);
	}

	return $specs;
}

/**
 * Get short description / summary for a Fastboat post with graceful fallback.
 *
 * @param int $post_id    Fastboat post ID.
 * @param int $word_limit Word limit.
 * @return string
 */
function travel_core_get_fastboat_excerpt( $post_id, $word_limit = 26 ) {
	$short = trim( (string) get_post_meta( $post_id, 'fb_deskripsi_singkat', true ) );
	if ( '' !== $short ) {
		return wp_trim_words( wp_strip_all_tags( $short ), absint( $word_limit ) );
	}

	$excerpt = get_post_field( 'post_excerpt', $post_id );
	if ( ! empty( $excerpt ) ) {
		return wp_trim_words( wp_strip_all_tags( (string) $excerpt ), absint( $word_limit ) );
	}

	$content = get_post_field( 'post_content', $post_id );
	if ( ! empty( $content ) ) {
		return wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) $content ) ), absint( $word_limit ) );
	}

	return '';
}


/**
 * Return registry of Travel Core custom post types whose admin menu visibility
 * can be toggled from Plugin Options. Future post types (e.g. rental motor, hotel)
 * can be registered here or via the `travel_core_managed_post_types` filter.
 *
 * @return array<string, array<string, mixed>>
 */
function travel_core_get_managed_post_types() {
	$post_types = array(
		'packages'  => array(
			'label'       => __( 'Packages (Paket Tour)', 'travel-core' ),
			'description' => __( 'Katalog paket wisata, itinerary, galeri, dan taksonomi Tour Categories.', 'travel-core' ),
			'icon'        => 'dashicons-palmtree',
			'default'     => true,
		),
		'transport' => array(
			'label'       => __( 'Transport (Sewa Mobil)', 'travel-core' ),
			'description' => __( 'Katalog armada sewa mobil, spesifikasi seat/CC/transmisi, tarif, dan popup detail.', 'travel-core' ),
			'icon'        => 'dashicons-car',
			'default'     => true,
		),
		'fastboat'  => array(
			'label'       => __( 'Fastboat', 'travel-core' ),
			'description' => __( 'Katalog armada fastboat, spesifikasi teknis kapal, jadwal, dan taksonomi Rute Fastboat.', 'travel-core' ),
			'icon'        => 'dashicons-location-alt',
			'default'     => true,
		),
	);

	return apply_filters( 'travel_core_managed_post_types', $post_types );
}

/**
 * Determine whether a managed Travel Core post type should appear in the WP Admin menu.
 *
 * @param string $post_type Post type slug.
 * @return bool
 */
function travel_core_is_post_type_menu_visible( $post_type ) {
	$post_type = sanitize_key( (string) $post_type );
	$registry  = travel_core_get_managed_post_types();
	$default   = isset( $registry[ $post_type ]['default'] ) ? (bool) $registry[ $post_type ]['default'] : true;

	$options = get_option( 'travel_core_settings', array() );
	if ( is_array( $options ) && isset( $options['visible_post_types'] ) && is_array( $options['visible_post_types'] ) ) {
		if ( array_key_exists( $post_type, $options['visible_post_types'] ) ) {
			return ! empty( $options['visible_post_types'][ $post_type ] );
		}
	}

	return $default;
}

/**
 * Format Rupiah/IDR price strings into compact Indonesian notation for Grid cards
 * (e.g. "Rp 1.500.000" -> "Rp 1,5Jt", "Rp 1.250.000" -> "Rp 1,25Jt", "Rp 750.000" -> "Rp 750rb").
 *
 * Keeps foreign currency strings (USD/$, EUR/€, SGD, etc.), already-shortened prices,
 * numbers under 10.000, and non-numeric labels ("Hubungi Kami") untouched.
 *
 * @param string $raw Raw price text.
 * @return string Compact price text.
 */
function travel_core_format_short_price( $raw ) {
	$text = trim( (string) $raw );
	if ( '' === $text ) {
		return '';
	}

	// Do not shorten foreign currency prices.
	if ( preg_match( '/(?:\$|€|£|¥|\b(?:USD|EUR|SGD|AUD|GBP|MYR|RM|JPY)\b)/i', $text ) ) {
		return $text;
	}

	$formatted = preg_replace_callback(
		'/(?<![0-9,\.])(\d{1,3}(?:\.\d{3})+(?:,00)?|\d{5,})(?![0-9,\.]|\s*(?:rb|ribu|jt|juta|m|miliar|k)\b)/i',
		static function ( $matches ) {
			$token  = (string) $matches[1];
			$clean  = preg_replace( '/,00$/', '', $token );
			$digits = str_replace( '.', '', (string) $clean );
			if ( ! ctype_digit( $digits ) ) {
				return $token;
			}

			$num = (float) $digits;
			if ( $num < 10000 ) {
				return $token;
			}

			if ( $num >= 1000000000 ) {
				$val = rtrim( rtrim( number_format( $num / 1000000000, 2, ',', '' ), '0' ), ',' );
				return $val . 'M';
			}

			if ( $num >= 1000000 ) {
				$val = rtrim( rtrim( number_format( $num / 1000000, 2, ',', '' ), '0' ), ',' );
				return $val . 'Jt';
			}

			$val = rtrim( rtrim( number_format( $num / 1000, 1, ',', '' ), '0' ), ',' );
			return $val . 'rb';
		},
		$text
	);

	return is_string( $formatted ) ? $formatted : $text;
}
