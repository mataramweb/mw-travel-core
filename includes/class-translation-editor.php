<?php
/**
 * Built-in PO / MO Translation Editor for MW Travel Core.
 * Allows site administrators to search, edit, save `.po` files, and
 * automatically compile binary GNU gettext `.mo` files directly from WP Admin.
 *
 * @package Travel_Core
 * @since   1.2.15
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Travel_Core_Translation_Editor
 */
class Travel_Core_Translation_Editor {

	/**
	 * Singleton instance.
	 *
	 * @var Travel_Core_Translation_Editor|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Travel_Core_Translation_Editor
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_submenu' ), 20 );
		add_action( 'wp_ajax_travel_core_save_translations', array( $this, 'ajax_save_translations' ) );
		add_action( 'wp_ajax_travel_core_recompile_mo', array( $this, 'ajax_recompile_mo' ) );
	}

	/**
	 * Supported locales managed by the built-in editor.
	 *
	 * @return array<string, array<string, string>>
	 */
	public static function get_supported_locales() {
		return array(
			'id_ID' => array(
				'label'        => __( 'Bahasa Indonesia (id_ID)', 'travel-core' ),
				'short_label'  => 'Indonesia (id_ID)',
				'plural_forms' => 'nplurals=2; plural=n > 1;',
			),
			'en_US' => array(
				'label'        => __( 'English US (en_US)', 'travel-core' ),
				'short_label'  => 'English (en_US)',
				'plural_forms' => 'nplurals=2; plural=(n != 1);',
			),
		);
	}

	/**
	 * Resolve absolute path to a locale's `.po` or `.mo` file.
	 *
	 * @param string $locale Locale code (`id_ID` or `en_US`).
	 * @param string $ext    File extension (`po` or `mo`).
	 * @return string
	 */
	public static function get_lang_file_path( $locale, $ext = 'po' ) {
		$locale = sanitize_text_field( (string) $locale );
		$ext    = ( 'mo' === $ext ) ? 'mo' : 'po';
		return TRAVEL_CORE_PATH . 'languages/travel-core-' . $locale . '.' . $ext;
	}

	/**
	 * Register submenu under Travel Core.
	 */
	public function register_submenu() {
		add_submenu_page(
			'travel-core-settings',
			__( 'Editor Bahasa (.po / .mo)', 'travel-core' ),
			__( 'Editor Bahasa (.po/.mo)', 'travel-core' ),
			'manage_options',
			'travel-core-translations',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Unescape a PO quoted string literal.
	 *
	 * @param string $str Raw inner string (without surrounding quotes).
	 * @return string
	 */
	private static function po_unescape( $str ) {
		$len = strlen( $str );
		$out = '';
		for ( $i = 0; $i < $len; $i++ ) {
			$ch = $str[ $i ];
			if ( '\\' === $ch && ( $i + 1 ) < $len ) {
				$next = $str[ $i + 1 ];
				if ( 'n' === $next ) {
					$out .= "\n";
					$i++;
					continue;
				}
				if ( 'r' === $next ) {
					$out .= "\r";
					$i++;
					continue;
				}
				if ( 't' === $next ) {
					$out .= "\t";
					$i++;
					continue;
				}
				if ( '"' === $next || '\\' === $next ) {
					$out .= $next;
					$i++;
					continue;
				}
			}
			$out .= $ch;
		}
		return $out;
	}

	/**
	 * Escape a PHP string for writing inside a PO quoted line.
	 *
	 * @param string $str Plain string.
	 * @return string
	 */
	private static function po_escape( $str ) {
		$str = str_replace( "\r", '', (string) $str );
		return str_replace(
			array( '\\', '"', "\t", "\n" ),
			array( '\\\\', '\\"', '\\t', '\\n' ),
			$str
		);
	}

	/**
	 * Format a PO keyword + value (supports multiline values).
	 *
	 * @param string $keyword `msgctxt`, `msgid`, or `msgstr`.
	 * @param string $value   Plain UTF-8 string.
	 * @return string
	 */
	private static function format_po_field( $keyword, $value ) {
		$value = str_replace( "\r", '', (string) $value );
		if ( false === strpos( $value, "\n" ) ) {
			return $keyword . ' "' . self::po_escape( $value ) . "\"\n";
		}

		$parts = explode( "\n", $value );
		$out   = $keyword . " \"\"\n";
		$last  = count( $parts ) - 1;
		foreach ( $parts as $idx => $part ) {
			$suffix = ( $idx < $last ) ? '\\n' : '';
			if ( $idx === $last && '' === $part ) {
				continue;
			}
			$out .= '"' . self::po_escape( $part ) . $suffix . "\"\n";
		}
		return $out;
	}

	/**
	 * Parse a `.po` file into structured entries.
	 *
	 * @param string $path Absolute path to `.po` file.
	 * @return array{header:string,entries:array<int,array<string,mixed>>}
	 */
	public static function parse_po_file( $path ) {
		$result = array(
			'header'  => '',
			'entries' => array(),
		);

		if ( ! file_exists( $path ) || ! is_readable( $path ) ) {
			return $result;
		}

		$raw = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( false === $raw ) {
			return $result;
		}

		// Strip UTF-8 BOM if present.
		$raw   = preg_replace( '/^\xEF\xBB\xBF/', '', $raw );
		$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );

		$cur = array(
			'refs'    => array(),
			'msgctxt' => null,
			'msgid'   => null,
			'msgstr'  => null,
		);
		$active_field = null;

		$flush = static function () use ( &$cur, &$result ) {
			if ( null === $cur['msgid'] ) {
				return;
			}
			if ( '' === $cur['msgid'] && null === $cur['msgctxt'] ) {
				$result['header'] = (string) $cur['msgstr'];
			} else {
				$result['entries'][] = array(
					'refs'    => $cur['refs'],
					'msgctxt' => $cur['msgctxt'],
					'msgid'   => (string) $cur['msgid'],
					'msgstr'  => (string) $cur['msgstr'],
				);
			}
			$cur = array(
				'refs'    => array(),
				'msgctxt' => null,
				'msgid'   => null,
				'msgstr'  => null,
			);
		};

		foreach ( $lines as $line ) {
			$trimmed = trim( $line );

			if ( '' === $trimmed ) {
				$flush();
				$active_field = null;
				continue;
			}

			if ( 0 === strpos( $trimmed, '#:' ) ) {
				$ref = trim( substr( $trimmed, 2 ) );
				if ( '' !== $ref ) {
					$cur['refs'][] = $ref;
				}
				continue;
			}

			if ( '#' === $trimmed[0] ) {
				continue;
			}

			if ( preg_match( '/^(msgctxt|msgid|msgstr)\s+"(.*)"$/', $trimmed, $m ) ) {
				$active_field = $m[1];
				$val          = self::po_unescape( $m[2] );
				if ( null === $cur[ $active_field ] ) {
					$cur[ $active_field ] = $val;
				} else {
					$cur[ $active_field ] .= $val;
				}
				continue;
			}

			if ( null !== $active_field && preg_match( '/^"(.*)"$/', $trimmed, $m ) ) {
				$cur[ $active_field ] .= self::po_unescape( $m[1] );
			}
		}

		$flush();

		return $result;
	}

	/**
	 * Build a standard PO/MO header block for a locale.
	 *
	 * @param string $locale Locale code.
	 * @return string
	 */
	private static function build_header( $locale ) {
		$locales      = self::get_supported_locales();
		$plural_forms = isset( $locales[ $locale ]['plural_forms'] ) ? $locales[ $locale ]['plural_forms'] : 'nplurals=2; plural=(n != 1);';
		$now          = gmdate( 'Y-m-d H:i+0000' );
		$version      = defined( 'TRAVEL_CORE_VERSION' ) ? TRAVEL_CORE_VERSION : '1.2.14';

		$lines = array(
			'Project-Id-Version: MW Travel Core ' . $version,
			'Report-Msgid-Bugs-To: https://github.com/mataramweb/mw-travel-core/issues',
			'POT-Creation-Date: ' . $now,
			'PO-Revision-Date: ' . $now,
			'Last-Translator: Mataram Web <support@mataramweb.com>',
			'Language-Team: ' . $locale,
			'Language: ' . $locale,
			'MIME-Version: 1.0',
			'Content-Type: text/plain; charset=UTF-8',
			'Content-Transfer-Encoding: 8bit',
			'X-Generator: MW Travel Core Admin Translation Editor',
			'X-Domain: travel-core',
			'Plural-Forms: ' . $plural_forms,
		);

		return implode( "\n", $lines ) . "\n";
	}

	/**
	 * Write entries back to a `.po` file.
	 *
	 * @param string $path    Target `.po` path.
	 * @param string $locale  Locale code.
	 * @param array  $entries Parsed entries array.
	 * @return true|WP_Error
	 */
	public static function write_po_file( $path, $locale, array $entries ) {
		$dir = dirname( $path );
		if ( ! is_dir( $dir ) && ! wp_mkdir_p( $dir ) ) {
			return new WP_Error( 'dir_create_failed', __( 'Gagal membuat folder languages/.', 'travel-core' ) );
		}
		if ( ! is_writable( $dir ) || ( file_exists( $path ) && ! is_writable( $path ) ) ) {
			return new WP_Error( 'po_not_writable', __( 'File .po tidak dapat ditulisi. Periksa izin folder languages/.', 'travel-core' ) );
		}

		$header = self::build_header( $locale );
		$out    = "# Copyright (C) 2026 Mataram Web\n";
		$out   .= "# This file is distributed under the same license as the MW Travel Core plugin.\n";
		$out   .= "msgid \"\"\n";
		$out   .= self::format_po_field( 'msgstr', $header ) . "\n";

		foreach ( $entries as $item ) {
			if ( ! empty( $item['refs'] ) && is_array( $item['refs'] ) ) {
				foreach ( $item['refs'] as $ref ) {
					$out .= '#: ' . $ref . "\n";
				}
			}
			if ( isset( $item['msgctxt'] ) && null !== $item['msgctxt'] && '' !== $item['msgctxt'] ) {
				$out .= self::format_po_field( 'msgctxt', (string) $item['msgctxt'] );
			}
			$out .= self::format_po_field( 'msgid', (string) $item['msgid'] );
			$out .= self::format_po_field( 'msgstr', (string) $item['msgstr'] ) . "\n";
		}

		$written = file_put_contents( $path, $out, LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		if ( false === $written ) {
			return new WP_Error( 'po_write_failed', __( 'Gagal menulis file .po.', 'travel-core' ) );
		}

		return true;
	}

	/**
	 * Compile entries into a valid GNU gettext binary `.mo` file
	 * (compatible with WordPress 6.5+ WP_Translation_Controller and legacy POMO).
	 *
	 * @param string $path    Target `.mo` path.
	 * @param string $locale  Locale code.
	 * @param array  $entries Parsed entries array.
	 * @return true|WP_Error
	 */
	public static function compile_mo_file( $path, $locale, array $entries ) {
		$dir = dirname( $path );
		if ( ! is_writable( $dir ) || ( file_exists( $path ) && ! is_writable( $path ) ) ) {
			return new WP_Error( 'mo_not_writable', __( 'File .mo tidak dapat ditulisi. Periksa izin folder languages/.', 'travel-core' ) );
		}

		$catalog       = array();
		$catalog['']   = self::build_header( $locale );

		foreach ( $entries as $item ) {
			$msgid   = (string) $item['msgid'];
			$msgstr  = (string) $item['msgstr'];
			$msgctxt = isset( $item['msgctxt'] ) && null !== $item['msgctxt'] && '' !== $item['msgctxt'] ? (string) $item['msgctxt'] : null;

			if ( '' === $msgid ) {
				continue;
			}

			$key             = ( null !== $msgctxt ) ? ( $msgctxt . "\x04" . $msgid ) : $msgid;
			$catalog[ $key ] = $msgstr;
		}

		ksort( $catalog, SORT_STRING );

		$count             = count( $catalog );
		$header_size       = 28;
		$orig_table_offset = $header_size;
		$trans_table_off   = $orig_table_offset + ( $count * 8 );
		$strings_offset    = $trans_table_off + ( $count * 8 );

		$total_orig_bytes = 0;
		foreach ( array_keys( $catalog ) as $k ) {
			$total_orig_bytes += strlen( $k ) + 1;
		}

		$cur_orig_off  = $strings_offset;
		$cur_trans_off = $strings_offset + $total_orig_bytes;

		$orig_table  = '';
		$trans_table = '';
		$orig_blob   = '';
		$trans_blob  = '';

		foreach ( $catalog as $k => $v ) {
			$k_len       = strlen( $k );
			$v_len       = strlen( $v );
			$orig_table .= pack( 'VV', $k_len, $cur_orig_off );
			$orig_blob  .= $k . "\x00";
			$cur_orig_off += $k_len + 1;

			$trans_table .= pack( 'VV', $v_len, $cur_trans_off );
			$trans_blob  .= $v . "\x00";
			$cur_trans_off += $v_len + 1;
		}

		// Magic 0x950412DE (LE), revision 0, count, orig offset, trans offset, hash size 0, hash offset = strings_offset.
		$binary = pack( 'V7', 0x950412DE, 0, $count, $orig_table_offset, $trans_table_off, 0, $strings_offset )
			. $orig_table
			. $trans_table
			. $orig_blob
			. $trans_blob;

		$written = file_put_contents( $path, $binary, LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		if ( false === $written ) {
			return new WP_Error( 'mo_write_failed', __( 'Gagal menulis file biner .mo.', 'travel-core' ) );
		}

		// Remove cached PHP translation file if WordPress created one alongside .mo.
		$l10n_php = preg_replace( '/\.mo$/', '.l10n.php', $path );
		if ( $l10n_php && file_exists( $l10n_php ) && is_writable( $l10n_php ) ) {
			@unlink( $l10n_php ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}

		return true;
	}

	/**
	 * AJAX handler: Save modified translations into `.po` and recompile `.mo`.
	 */
	public function ajax_save_translations() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Izin ditolak.', 'travel-core' ) ), 403 );
		}
		check_ajax_referer( 'travel_core_translation_editor', 'nonce' );

		$locale  = isset( $_POST['locale'] ) ? sanitize_text_field( wp_unslash( $_POST['locale'] ) ) : '';
		$locales = self::get_supported_locales();
		if ( ! isset( $locales[ $locale ] ) ) {
			wp_send_json_error( array( 'message' => __( 'Kode bahasa tidak valid.', 'travel-core' ) ), 400 );
		}

		$raw_changes = isset( $_POST['changes'] ) ? wp_unslash( $_POST['changes'] ) : '';
		$changes     = json_decode( (string) $raw_changes, true );
		if ( ! is_array( $changes ) ) {
			wp_send_json_error( array( 'message' => __( 'Payload perubahan tidak valid.', 'travel-core' ) ), 400 );
		}

		$po_path = self::get_lang_file_path( $locale, 'po' );
		$mo_path = self::get_lang_file_path( $locale, 'mo' );
		$parsed  = self::parse_po_file( $po_path );
		$entries = $parsed['entries'];

		if ( empty( $entries ) ) {
			wp_send_json_error( array( 'message' => __( 'File .po kosong atau tidak ditemukan.', 'travel-core' ) ), 404 );
		}

		$updated_count = 0;
		foreach ( $changes as $idx => $new_val ) {
			$i = (int) $idx;
			if ( isset( $entries[ $i ] ) ) {
				$clean_val = str_replace( "\r\n", "\n", (string) $new_val );
				if ( $entries[ $i ]['msgstr'] !== $clean_val ) {
					$entries[ $i ]['msgstr'] = $clean_val;
					$updated_count++;
				}
			}
		}

		$po_res = self::write_po_file( $po_path, $locale, $entries );
		if ( is_wp_error( $po_res ) ) {
			wp_send_json_error( array( 'message' => $po_res->get_error_message() ), 500 );
		}

		$mo_res = self::compile_mo_file( $mo_path, $locale, $entries );
		if ( is_wp_error( $mo_res ) ) {
			wp_send_json_error( array( 'message' => $mo_res->get_error_message() ), 500 );
		}

		wp_send_json_success(
			array(
				'message'       => sprintf(
					/* translators: 1: updated count, 2: locale */
					__( 'Berhasil menyimpan %1$d perubahan ke file .po dan mengompilasi .mo (%2$s).', 'travel-core' ),
					$updated_count,
					$locale
				),
				'updated_count' => $updated_count,
				'po_size'       => file_exists( $po_path ) ? size_format( filesize( $po_path ) ) : '—',
				'mo_size'       => file_exists( $mo_path ) ? size_format( filesize( $mo_path ) ) : '—',
			)
		);
	}

	/**
	 * AJAX handler: Recompile `.mo` directly from current `.po`.
	 */
	public function ajax_recompile_mo() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Izin ditolak.', 'travel-core' ) ), 403 );
		}
		check_ajax_referer( 'travel_core_translation_editor', 'nonce' );

		$locale  = isset( $_POST['locale'] ) ? sanitize_text_field( wp_unslash( $_POST['locale'] ) ) : '';
		$locales = self::get_supported_locales();
		if ( ! isset( $locales[ $locale ] ) ) {
			wp_send_json_error( array( 'message' => __( 'Kode bahasa tidak valid.', 'travel-core' ) ), 400 );
		}

		$po_path = self::get_lang_file_path( $locale, 'po' );
		$mo_path = self::get_lang_file_path( $locale, 'mo' );
		$parsed  = self::parse_po_file( $po_path );

		if ( empty( $parsed['entries'] ) ) {
			wp_send_json_error( array( 'message' => __( 'File .po tidak ditemukan atau kosong.', 'travel-core' ) ), 404 );
		}

		$mo_res = self::compile_mo_file( $mo_path, $locale, $parsed['entries'] );
		if ( is_wp_error( $mo_res ) ) {
			wp_send_json_error( array( 'message' => $mo_res->get_error_message() ), 500 );
		}

		wp_send_json_success(
			array(
				'message' => sprintf(
					/* translators: 1: entry count, 2: locale */
					__( 'Berhasil mengompilasi ulang %1$d entri ke travel-core-%2$s.mo.', 'travel-core' ),
					count( $parsed['entries'] ),
					$locale
				),
				'mo_size' => file_exists( $mo_path ) ? size_format( filesize( $mo_path ) ) : '—',
			)
		);
	}

	/**
	 * Render the admin Translation Editor page.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$locales = self::get_supported_locales();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$active_locale = isset( $_GET['locale'] ) ? sanitize_text_field( wp_unslash( $_GET['locale'] ) ) : 'en_US';
		if ( ! isset( $locales[ $active_locale ] ) ) {
			$active_locale = 'en_US';
		}

		$po_path     = self::get_lang_file_path( $active_locale, 'po' );
		$mo_path     = self::get_lang_file_path( $active_locale, 'mo' );
		$parsed      = self::parse_po_file( $po_path );
		$entries     = $parsed['entries'];
		$total_count = count( $entries );
		$empty_count = 0;
		foreach ( $entries as $e ) {
			if ( '' === trim( (string) $e['msgstr'] ) ) {
				$empty_count++;
			}
		}

		$is_writable = is_writable( dirname( $po_path ) ) && ( ! file_exists( $po_path ) || is_writable( $po_path ) );
		$nonce       = wp_create_nonce( 'travel_core_translation_editor' );
		$po_url      = TRAVEL_CORE_URL . 'languages/travel-core-' . $active_locale . '.po';
		$mo_url      = TRAVEL_CORE_URL . 'languages/travel-core-' . $active_locale . '.mo';
		?>
		<div class="wrap tc-i18n-wrap">
			<style>
				.tc-i18n-wrap { max-width: 1320px; margin: 18px 20px 80px 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
				.tc-i18n-hero { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: #fff; padding: 24px 28px; border-radius: 16px; display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; margin-bottom: 18px; }
				.tc-i18n-hero h1 { color: #fff; margin: 0 0 6px; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
				.tc-i18n-hero p { margin: 0; color: rgba(255,255,255,.82); font-size: 13.5px; }
				.tc-i18n-locale-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
				.tc-i18n-locale-btn { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 10px; background: rgba(255,255,255,.12); color: #fff; text-decoration: none; font-weight: 600; font-size: 13px; border: 1px solid rgba(255,255,255,.2); transition: all .18s ease; }
				.tc-i18n-locale-btn:hover { background: rgba(255,255,255,.22); color: #fff; }
				.tc-i18n-locale-btn.is-active { background: #fff; color: #0f172a; border-color: #fff; }
				.tc-i18n-meta-bar { display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 18px; margin-bottom: 14px; }
				.tc-i18n-stats { display: flex; gap: 16px; flex-wrap: wrap; font-size: 13px; color: #334155; align-items: center; }
				.tc-i18n-pill { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #f1f5f9; color: #0f172a; }
				.tc-i18n-pill--ok { background: #dcfce7; color: #166534; }
				.tc-i18n-pill--warn { background: #fef3c7; color: #92400e; }
				.tc-i18n-toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
				.tc-i18n-search { flex: 1 1 320px; max-width: 460px; position: relative; }
				.tc-i18n-search input { width: 100%; padding: 9px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 13.5px; }
				.tc-i18n-filters { display: flex; gap: 6px; flex-wrap: wrap; }
				.tc-i18n-filter-btn { padding: 7px 13px; border: 1px solid #cbd5e1; background: #fff; color: #334155; border-radius: 8px; font-size: 12.5px; font-weight: 600; cursor: pointer; }
				.tc-i18n-filter-btn.is-active { background: #0d5ce8; border-color: #0d5ce8; color: #fff; }
				.tc-i18n-table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 10px rgba(15,23,42,.04); }
				.tc-i18n-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
				.tc-i18n-table thead th { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 14px; text-align: left; font-size: 12.5px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: .03em; }
				.tc-i18n-table tbody td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
				.tc-i18n-table tbody tr.is-dirty { background: #eff6ff; }
				.tc-i18n-table tbody tr.is-hidden { display: none; }
				.tc-i18n-num { font-size: 12px; color: #94a3b8; font-weight: 600; }
				.tc-i18n-source { font-size: 13.5px; color: #0f172a; font-weight: 500; word-break: break-word; line-height: 1.5; }
				.tc-i18n-ctx { display: inline-block; margin-top: 5px; font-size: 11px; background: #fef3c7; color: #92400e; padding: 2px 7px; border-radius: 6px; font-weight: 600; }
				.tc-i18n-ref { display: block; margin-top: 5px; font-size: 11px; color: #94a3b8; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
				.tc-i18n-input { width: 100%; min-height: 40px; padding: 8px 11px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; line-height: 1.45; color: #0f172a; resize: vertical; box-sizing: border-box; }
				.tc-i18n-input:focus { border-color: #0d5ce8; outline: none; box-shadow: 0 0 0 2px rgba(13,92,232,.15); }
				.tc-i18n-savebar { position: fixed; bottom: 0; left: 160px; right: 0; background: #0f172a; color: #fff; padding: 12px 28px; display: flex; justify-content: space-between; align-items: center; gap: 16px; z-index: 9990; box-shadow: 0 -4px 20px rgba(15,23,42,.2); }
				.folded .tc-i18n-savebar { left: 36px; }
				@media (max-width: 782px) { .tc-i18n-savebar { left: 0; padding: 12px 16px; } }
				.tc-i18n-save-btn { background: #16a34a; color: #fff; border: 0; border-radius: 10px; padding: 10px 20px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
				.tc-i18n-save-btn:hover { background: #15803d; }
				.tc-i18n-save-btn:disabled { opacity: .6; cursor: not-allowed; }
				.tc-i18n-status-msg { font-size: 13px; font-weight: 500; }
				.tc-i18n-status-msg.is-success { color: #86efac; }
				.tc-i18n-status-msg.is-error { color: #fca5a5; }
			</style>

			<header class="tc-i18n-hero">
				<div>
					<h1>
						<span class="dashicons dashicons-translation"></span>
						<?php esc_html_e( 'Editor Bahasa MW Travel Core (.po & .mo)', 'travel-core' ); ?>
					</h1>
					<p><?php esc_html_e( 'Cari dan koreksi teks terjemahan secara langsung. Saat disimpan, file .po diperbarui dan file biner .mo otomatis dikompilasi ulang.', 'travel-core' ); ?></p>
				</div>

				<div class="tc-i18n-locale-tabs">
					<?php foreach ( $locales as $loc_code => $loc_meta ) : ?>
						<?php $tab_url = add_query_arg( array( 'page' => 'travel-core-translations', 'locale' => $loc_code ), admin_url( 'admin.php' ) ); ?>
						<a href="<?php echo esc_url( $tab_url ); ?>" class="tc-i18n-locale-btn<?php echo $loc_code === $active_locale ? ' is-active' : ''; ?>">
							<span class="dashicons dashicons-admin-site-alt3"></span>
							<?php echo esc_html( $loc_meta['short_label'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</header>

			<?php if ( ! $is_writable ) : ?>
				<div class="notice notice-error"><p><?php esc_html_e( 'Peringatan: Folder languages/ tidak dapat ditulisi oleh PHP. Perubahan tidak dapat disimpan sampai izin direktori diperbaiki.', 'travel-core' ); ?></p></div>
			<?php endif; ?>

			<div class="tc-i18n-meta-bar">
				<div class="tc-i18n-stats">
					<span class="tc-i18n-pill"><?php printf( esc_html__( 'Total String: %d', 'travel-core' ), (int) $total_count ); ?></span>
					<span class="tc-i18n-pill <?php echo 0 === $empty_count ? 'tc-i18n-pill--ok' : 'tc-i18n-pill--warn'; ?>">
						<?php printf( esc_html__( 'Terterjemahkan: %d', 'travel-core' ), (int) ( $total_count - $empty_count ) ); ?>
					</span>
					<span>
						<code>languages/travel-core-<?php echo esc_html( $active_locale ); ?>.po</code>
						(<span id="tc-po-size"><?php echo file_exists( $po_path ) ? esc_html( size_format( filesize( $po_path ) ) ) : '—'; ?></span>)
						&middot;
						<code>.mo</code>
						(<span id="tc-mo-size"><?php echo file_exists( $mo_path ) ? esc_html( size_format( filesize( $mo_path ) ) ) : '—'; ?></span>)
					</span>
				</div>
				<div style="display:flex;gap:8px;flex-wrap:wrap;">
					<button type="button" id="tc-recompile-mo-btn" class="button">
						<span class="dashicons dashicons-update" style="vertical-align:text-bottom;"></span>
						<?php esc_html_e( 'Kompilasi Ulang .mo', 'travel-core' ); ?>
					</button>
					<?php if ( file_exists( $po_path ) ) : ?>
						<a href="<?php echo esc_url( $po_url ); ?>" download class="button"><?php esc_html_e( 'Unduh .po', 'travel-core' ); ?></a>
					<?php endif; ?>
					<?php if ( file_exists( $mo_path ) ) : ?>
						<a href="<?php echo esc_url( $mo_url ); ?>" download class="button"><?php esc_html_e( 'Unduh .mo', 'travel-core' ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<div class="tc-i18n-toolbar">
				<div class="tc-i18n-search">
					<input type="search" id="tc-i18n-search-input" placeholder="<?php esc_attr_e( 'Cari teks asli, terjemahan, atau nama file PHP...', 'travel-core' ); ?>" />
				</div>
				<div class="tc-i18n-filters">
					<button type="button" class="tc-i18n-filter-btn is-active" data-tc-i18n-filter="all">
						<?php printf( esc_html__( 'Semua (%d)', 'travel-core' ), (int) $total_count ); ?>
					</button>
					<button type="button" class="tc-i18n-filter-btn" data-tc-i18n-filter="empty">
						<?php printf( esc_html__( 'Kosong (%d)', 'travel-core' ), (int) $empty_count ); ?>
					</button>
					<button type="button" class="tc-i18n-filter-btn" data-tc-i18n-filter="dirty">
						<?php esc_html_e( 'Diubah', 'travel-core' ); ?> (<span id="tc-dirty-tab-count">0</span>)
					</button>
				</div>
			</div>

			<div class="tc-i18n-table-card">
				<table class="tc-i18n-table">
					<thead>
						<tr>
							<th style="width:54px;">#</th>
							<th style="width:45%;"><?php esc_html_e( 'Teks Sumber (msgid)', 'travel-core' ); ?></th>
							<th><?php printf( esc_html__( 'Terjemahan — %s (msgstr)', 'travel-core' ), esc_html( $locales[ $active_locale ]['short_label'] ) ); ?></th>
						</tr>
					</thead>
					<tbody id="tc-i18n-tbody">
						<?php foreach ( $entries as $idx => $item ) : ?>
							<?php
							$refs_str = ! empty( $item['refs'] ) ? implode( ', ', array_slice( $item['refs'], 0, 3 ) ) : '';
							$search_blob = strtolower( $item['msgid'] . ' ' . $item['msgstr'] . ' ' . (string) $item['msgctxt'] . ' ' . $refs_str );
							$rows_attr = ( strlen( $item['msgstr'] ) > 85 || false !== strpos( $item['msgstr'], "\n" ) ) ? 3 : 1;
							?>
							<tr data-index="<?php echo esc_attr( (string) $idx ); ?>" data-search="<?php echo esc_attr( $search_blob ); ?>">
								<td class="tc-i18n-num"><?php echo esc_html( (string) ( $idx + 1 ) ); ?></td>
								<td>
									<div class="tc-i18n-source"><?php echo esc_html( $item['msgid'] ); ?></div>
									<?php if ( ! empty( $item['msgctxt'] ) ) : ?>
										<span class="tc-i18n-ctx">msgctxt: <?php echo esc_html( $item['msgctxt'] ); ?></span>
									<?php endif; ?>
									<?php if ( '' !== $refs_str ) : ?>
										<span class="tc-i18n-ref"><?php echo esc_html( $refs_str ); ?></span>
									<?php endif; ?>
								</td>
								<td>
									<textarea
										class="tc-i18n-input"
										rows="<?php echo esc_attr( (string) $rows_attr ); ?>"
										data-index="<?php echo esc_attr( (string) $idx ); ?>"
										data-original="<?php echo esc_attr( $item['msgstr'] ); ?>"
									><?php echo esc_textarea( $item['msgstr'] ); ?></textarea>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<div class="tc-i18n-savebar">
				<div class="tc-i18n-status-msg" id="tc-i18n-status">
					<span id="tc-dirty-summary"><?php esc_html_e( 'Belum ada perubahan.', 'travel-core' ); ?></span>
				</div>
				<button type="button" id="tc-i18n-save-btn" class="tc-i18n-save-btn" <?php disabled( ! $is_writable ); ?>>
					<span class="dashicons dashicons-saved"></span>
					<?php esc_html_e( 'Simpan & Kompilasi .po + .mo', 'travel-core' ); ?>
				</button>
			</div>
		</div>

		<script>
		(function () {
			'use strict';
			var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
			var nonce = <?php echo wp_json_encode( $nonce ); ?>;
			var activeLocale = <?php echo wp_json_encode( $active_locale ); ?>;

			var tbody = document.getElementById('tc-i18n-tbody');
			var searchInput = document.getElementById('tc-i18n-search-input');
			var saveBtn = document.getElementById('tc-i18n-save-btn');
			var recompileBtn = document.getElementById('tc-recompile-mo-btn');
			var statusEl = document.getElementById('tc-i18n-status');
			var dirtyTabCount = document.getElementById('tc-dirty-tab-count');
			var activeFilter = 'all';
			var dirtyMap = {};

			function updateDirtyUI() {
				var count = Object.keys(dirtyMap).length;
				if (dirtyTabCount) dirtyTabCount.textContent = String(count);
				statusEl.classList.remove('is-success', 'is-error');
				if (count > 0) {
					statusEl.textContent = count + ' perubahan belum disimpan ke .po & .mo';
				} else {
					statusEl.textContent = 'Belum ada perubahan.';
				}
			}

			function applyFilters() {
				var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
				var rows = tbody.querySelectorAll('tr');
				rows.forEach(function (tr) {
					var idx = tr.getAttribute('data-index');
					var input = tr.querySelector('.tc-i18n-input');
					var val = input ? input.value : '';
					var matchQuery = !q || (tr.getAttribute('data-search') || '').indexOf(q) !== -1 || val.toLowerCase().indexOf(q) !== -1;
					var matchFilter = true;
					if (activeFilter === 'empty') {
						matchFilter = val.trim() === '';
					} else if (activeFilter === 'dirty') {
						matchFilter = Object.prototype.hasOwnProperty.call(dirtyMap, idx);
					}
					tr.classList.toggle('is-hidden', !(matchQuery && matchFilter));
				});
			}

			tbody.addEventListener('input', function (e) {
				var input = e.target.closest('.tc-i18n-input');
				if (!input) return;
				var idx = input.getAttribute('data-index');
				var orig = input.getAttribute('data-original') || '';
				var tr = input.closest('tr');
				if (input.value !== orig) {
					dirtyMap[idx] = input.value;
					if (tr) tr.classList.add('is-dirty');
				} else {
					delete dirtyMap[idx];
					if (tr) tr.classList.remove('is-dirty');
				}
				updateDirtyUI();
			});

			if (searchInput) {
				searchInput.addEventListener('input', applyFilters);
			}

			document.querySelectorAll('[data-tc-i18n-filter]').forEach(function (btn) {
				btn.addEventListener('click', function () {
					activeFilter = btn.getAttribute('data-tc-i18n-filter');
					document.querySelectorAll('[data-tc-i18n-filter]').forEach(function (b) {
						b.classList.toggle('is-active', b === btn);
					});
					applyFilters();
				});
			});

			if (saveBtn) {
				saveBtn.addEventListener('click', function () {
					saveBtn.disabled = true;
					statusEl.classList.remove('is-success', 'is-error');
					statusEl.textContent = 'Menyimpan .po & mengompilasi .mo...';

					var fd = new FormData();
					fd.append('action', 'travel_core_save_translations');
					fd.append('nonce', nonce);
					fd.append('locale', activeLocale);
					fd.append('changes', JSON.stringify(dirtyMap));

					fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body: fd })
						.then(function (r) { return r.json(); })
						.then(function (res) {
							if (res && res.success) {
								Object.keys(dirtyMap).forEach(function (idx) {
									var tr = tbody.querySelector('tr[data-index="' + idx + '"]');
									if (tr) {
										tr.classList.remove('is-dirty');
										var inp = tr.querySelector('.tc-i18n-input');
										if (inp) inp.setAttribute('data-original', dirtyMap[idx]);
									}
								});
								dirtyMap = {};
								if (dirtyTabCount) dirtyTabCount.textContent = '0';
								if (res.data.po_size) document.getElementById('tc-po-size').textContent = res.data.po_size;
								if (res.data.mo_size) document.getElementById('tc-mo-size').textContent = res.data.mo_size;
								statusEl.classList.add('is-success');
								statusEl.textContent = res.data.message;
							} else {
								statusEl.classList.add('is-error');
								statusEl.textContent = (res && res.data && res.data.message) ? res.data.message : 'Gagal menyimpan terjemahan.';
							}
						})
						.catch(function () {
							statusEl.classList.add('is-error');
							statusEl.textContent = 'Terjadi kesalahan jaringan saat menyimpan.';
						})
						.finally(function () {
							saveBtn.disabled = false;
						});
				});
			}

			if (recompileBtn) {
				recompileBtn.addEventListener('click', function () {
					recompileBtn.disabled = true;
					statusEl.classList.remove('is-success', 'is-error');
					statusEl.textContent = 'Mengompilasi ulang file .mo...';

					var fd = new FormData();
					fd.append('action', 'travel_core_recompile_mo');
					fd.append('nonce', nonce);
					fd.append('locale', activeLocale);

					fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body: fd })
						.then(function (r) { return r.json(); })
						.then(function (res) {
							if (res && res.success) {
								if (res.data.mo_size) document.getElementById('tc-mo-size').textContent = res.data.mo_size;
								statusEl.classList.add('is-success');
								statusEl.textContent = res.data.message;
							} else {
								statusEl.classList.add('is-error');
								statusEl.textContent = (res && res.data && res.data.message) ? res.data.message : 'Gagal mengompilasi .mo.';
							}
						})
						.catch(function () {
							statusEl.classList.add('is-error');
							statusEl.textContent = 'Terjadi kesalahan jaringan.';
						})
						.finally(function () {
							recompileBtn.disabled = false;
						});
				});
			}
		})();
		</script>
		<?php
	}
}
