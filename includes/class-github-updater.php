<?php
/**
 * GitHub Releases Auto-Updater & MU-Plugin Updater Manager.
 *
 * Memeriksa rilis terbaru dari repositori GitHub `mataramweb/mw-travel-core`,
 * mengintegrasikan notifikasi update ke sistem WordPress Plugins API, serta
 * mengelola MU-plugin pendamping (`wp-content/mu-plugins/mw-travel-core-updater.php`)
 * agar pengecekan pembaruan tetap berjalan meskipun plugin utama sedang nonaktif.
 *
 * @package Travel_Core
 * @since   1.2.11
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Travel_Core_GitHub_Updater' ) ) {

	/**
	 * Class Travel_Core_GitHub_Updater.
	 */
	class Travel_Core_GitHub_Updater {

		const GITHUB_OWNER       = 'mataramweb';
		const GITHUB_REPO        = 'mw-travel-core';
		const PLUGIN_SLUG        = 'mw-travel-core';
		const PLUGIN_BASENAME    = 'mw-travel-core/travel-core.php';
		const MU_PLUGIN_FILENAME = 'mw-travel-core-updater.php';
		const CACHE_KEY          = 'travel_core_github_release_cache';
		const MU_VERSION_OPTION  = 'travel_core_mu_updater_version';
		const CACHE_TTL          = 21600; // 6 hours.
		const ERROR_TTL          = 900;   // 15 minutes.

		/**
		 * Singleton instance.
		 *
		 * @var Travel_Core_GitHub_Updater|null
		 */
		private static $instance = null;

		/**
		 * Whether hooks have already been registered.
		 *
		 * @var bool
		 */
		private $hooks_registered = false;

		/**
		 * Get singleton instance.
		 *
		 * @return Travel_Core_GitHub_Updater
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
			$this->register_hooks();
		}

		/**
		 * Register WordPress update and admin hooks (idempotent).
		 */
		private function register_hooks() {
			if ( $this->hooks_registered ) {
				return;
			}
			$this->hooks_registered = true;

			add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'inject_update' ) );
			add_filter( 'plugins_api', array( $this, 'plugin_info' ), 20, 3 );
			add_filter( 'upgrader_source_selection', array( $this, 'normalize_source_dir' ), 10, 4 );
			add_filter( 'http_request_args', array( $this, 'inject_download_auth_headers' ), 10, 2 );
			add_action( 'upgrader_process_complete', array( $this, 'after_upgrade' ), 10, 2 );

			if ( is_admin() ) {
				add_filter( 'plugin_row_meta', array( $this, 'plugin_row_meta' ), 10, 2 );
				add_action( 'admin_init', array( $this, 'maybe_sync_mu_plugin' ) );
				add_action( 'admin_post_travel_core_check_update', array( $this, 'handle_manual_check' ) );
				add_action( 'admin_post_travel_core_sync_mu_updater', array( $this, 'handle_sync_mu_updater' ) );
				add_action( 'admin_notices', array( $this, 'render_admin_notices' ) );
			}
		}

		/**
		 * Resolve absolute path to the main plugin file.
		 *
		 * @return string
		 */
		public static function get_plugin_file() {
			if ( defined( 'TRAVEL_CORE_FILE' ) ) {
				return TRAVEL_CORE_FILE;
			}
			return WP_PLUGIN_DIR . '/' . self::PLUGIN_BASENAME;
		}

		/**
		 * Resolve absolute path to the plugin root directory (with trailing slash).
		 *
		 * @return string
		 */
		public static function get_plugin_dir() {
			if ( defined( 'TRAVEL_CORE_PATH' ) ) {
				return TRAVEL_CORE_PATH;
			}
			return trailingslashit( WP_PLUGIN_DIR . '/' . self::PLUGIN_SLUG );
		}

		/**
		 * Resolve the currently installed plugin version even when the plugin is inactive.
		 *
		 * @return string
		 */
		public static function get_current_version() {
			if ( defined( 'TRAVEL_CORE_VERSION' ) ) {
				return TRAVEL_CORE_VERSION;
			}

			$plugin_file = self::get_plugin_file();
			if ( file_exists( $plugin_file ) ) {
				$data = get_file_data(
					$plugin_file,
					array(
						'Version' => 'Version',
					)
				);
				if ( ! empty( $data['Version'] ) ) {
					return trim( $data['Version'] );
				}
			}

			return '0.0.0';
		}

		/**
		 * GitHub repository web URL.
		 *
		 * @return string
		 */
		public static function get_repo_url() {
			return sprintf( 'https://github.com/%s/%s', self::GITHUB_OWNER, self::GITHUB_REPO );
		}

		/**
		 * GitHub latest release API endpoint.
		 *
		 * @return string
		 */
		private static function get_api_url() {
			return sprintf( 'https://api.github.com/repos/%s/%s/releases/latest', self::GITHUB_OWNER, self::GITHUB_REPO );
		}

		/**
		 * Resolve optional GitHub Personal Access Token for private repositories or higher rate limits.
		 *
		 * @return string
		 */
		public static function get_github_token() {
			$token = '';
			if ( defined( 'MW_TRAVEL_CORE_GITHUB_TOKEN' ) && is_string( MW_TRAVEL_CORE_GITHUB_TOKEN ) ) {
				$token = MW_TRAVEL_CORE_GITHUB_TOKEN;
			} else {
				$opts = get_option( 'travel_core_settings', array() );
				if ( is_array( $opts ) && ! empty( $opts['github_token'] ) && is_string( $opts['github_token'] ) ) {
					$token = $opts['github_token'];
				}
			}

			$token = apply_filters( 'travel_core_github_updater_token', $token );
			return is_string( $token ) ? trim( $token ) : '';
		}

		/**
		 * Attach GitHub authentication headers when WordPress downloads private release packages.
		 *
		 * @param array  $args HTTP request arguments.
		 * @param string $url  Target request URL.
		 * @return array
		 */
		public function inject_download_auth_headers( $args, $url ) {
			$repo_api_prefix = sprintf( 'https://api.github.com/repos/%s/%s/', self::GITHUB_OWNER, self::GITHUB_REPO );
			if ( 0 !== strpos( (string) $url, $repo_api_prefix ) ) {
				return $args;
			}

			$token = self::get_github_token();
			if ( '' === $token ) {
				return $args;
			}

			if ( ! isset( $args['headers'] ) || ! is_array( $args['headers'] ) ) {
				$args['headers'] = array();
			}

			$args['headers']['Authorization'] = 'Bearer ' . $token;
			$args['headers']['User-Agent']    = 'MW-Travel-Core/' . self::get_current_version() . '; ' . home_url( '/' );

			if ( false !== strpos( (string) $url, '/releases/assets/' ) ) {
				$args['headers']['Accept'] = 'application/octet-stream';
			}

			return $args;
		}

		/**
		 * Fetch latest release metadata from GitHub (cached via site transient).
		 *
		 * @param bool $force_refresh Bypass transient cache when true.
		 * @return array|null Normalized release array or null on failure.
		 */
		public function get_latest_release( $force_refresh = false ) {
			if ( ! $force_refresh ) {
				$cached = get_site_transient( self::CACHE_KEY );
				if ( is_array( $cached ) ) {
					return ! empty( $cached['error'] ) ? null : $cached;
				}
			}

			$headers = array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'MW-Travel-Core/' . self::get_current_version() . '; ' . home_url( '/' ),
			);

			$token = self::get_github_token();
			if ( '' !== $token ) {
				$headers['Authorization'] = 'Bearer ' . $token;
			}

			$response = wp_remote_get(
				self::get_api_url(),
				array(
					'timeout' => 15,
					'headers' => $headers,
				)
			);

			if ( is_wp_error( $response ) ) {
				set_site_transient( self::CACHE_KEY, array( 'error' => $response->get_error_message() ), self::ERROR_TTL );
				return null;
			}

			$code = (int) wp_remote_retrieve_response_code( $response );
			$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );

			if ( 200 !== $code || ! is_array( $body ) || empty( $body['tag_name'] ) ) {
				set_site_transient( self::CACHE_KEY, array( 'error' => 'HTTP ' . $code ), self::ERROR_TTL );
				return null;
			}

			$version     = ltrim( (string) $body['tag_name'], 'vV' );
			$package_url = $this->resolve_package_url( $body, '' !== $token );

			if ( '' === $version || '' === $package_url ) {
				set_site_transient( self::CACHE_KEY, array( 'error' => 'missing_package' ), self::ERROR_TTL );
				return null;
			}

			$release = array(
				'version'      => $version,
				'tag_name'     => (string) $body['tag_name'],
				'name'         => ! empty( $body['name'] ) ? (string) $body['name'] : 'MW Travel Core v' . $version,
				'body'         => ! empty( $body['body'] ) ? (string) $body['body'] : '',
				'html_url'     => ! empty( $body['html_url'] ) ? (string) $body['html_url'] : self::get_repo_url(),
				'published_at' => ! empty( $body['published_at'] ) ? (string) $body['published_at'] : '',
				'package'      => $package_url,
				'checked_at'   => time(),
			);

			set_site_transient( self::CACHE_KEY, $release, self::CACHE_TTL );

			return $release;
		}

		/**
		 * Resolve best downloadable ZIP URL from a GitHub release payload.
		 * Prefers an uploaded `.zip` release asset over the auto-generated zipball.
		 * For authenticated/private repositories, uses the GitHub Asset API URL.
		 *
		 * @param array $release_data Raw GitHub API response.
		 * @param bool  $has_token    Whether a GitHub token is configured.
		 * @return string
		 */
		private function resolve_package_url( array $release_data, $has_token = false ) {
			if ( ! empty( $release_data['assets'] ) && is_array( $release_data['assets'] ) ) {
				foreach ( $release_data['assets'] as $asset ) {
					if ( empty( $asset['name'] ) || ! preg_match( '/\.zip$/i', (string) $asset['name'] ) ) {
						continue;
					}
					if ( $has_token && ! empty( $asset['url'] ) ) {
						return (string) $asset['url'];
					}
					if ( ! empty( $asset['browser_download_url'] ) ) {
						return (string) $asset['browser_download_url'];
					}
				}
			}

			return ! empty( $release_data['zipball_url'] ) ? (string) $release_data['zipball_url'] : '';
		}

		/**
		 * Inject available GitHub update into WordPress plugin update transient.
		 *
		 * @param object $transient WordPress update_plugins transient.
		 * @return object
		 */
		public function inject_update( $transient ) {
			if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
				return $transient;
			}

			$plugin_file = self::get_plugin_file();
			if ( ! file_exists( $plugin_file ) ) {
				return $transient;
			}

			$release = $this->get_latest_release();
			if ( empty( $release['version'] ) || empty( $release['package'] ) ) {
				return $transient;
			}

			$current_version = self::get_current_version();

			$item               = new stdClass();
			$item->id           = self::get_repo_url();
			$item->slug         = self::PLUGIN_SLUG;
			$item->plugin       = self::PLUGIN_BASENAME;
			$item->new_version  = $release['version'];
			$item->url          = $release['html_url'];
			$item->package      = $release['package'];
			$item->requires     = '5.8';
			$item->requires_php = '7.4';
			$item->tested       = get_bloginfo( 'version' );

			if ( version_compare( $release['version'], $current_version, '>' ) ) {
				$transient->response[ self::PLUGIN_BASENAME ] = $item;
				if ( isset( $transient->no_update[ self::PLUGIN_BASENAME ] ) ) {
					unset( $transient->no_update[ self::PLUGIN_BASENAME ] );
				}
			} else {
				$transient->no_update[ self::PLUGIN_BASENAME ] = $item;
				if ( isset( $transient->response[ self::PLUGIN_BASENAME ] ) ) {
					unset( $transient->response[ self::PLUGIN_BASENAME ] );
				}
			}

			return $transient;
		}

		/**
		 * Populate the WordPress "View version details" modal for MW Travel Core.
		 *
		 * @param false|object|array $result The result object or array.
		 * @param string             $action The type of information being requested.
		 * @param object             $args   Plugin API arguments.
		 * @return false|object|array
		 */
		public function plugin_info( $result, $action, $args ) {
			if ( 'plugin_information' !== $action || empty( $args->slug ) || self::PLUGIN_SLUG !== $args->slug ) {
				return $result;
			}

			$release = $this->get_latest_release();
			if ( empty( $release ) ) {
				return $result;
			}

			$info                = new stdClass();
			$info->name          = 'MW Travel Core';
			$info->slug          = self::PLUGIN_SLUG;
			$info->version       = $release['version'];
			$info->author        = '<a href="https://mataramweb.com">Mataram Web</a>';
			$info->homepage      = self::get_repo_url();
			$info->requires      = '5.8';
			$info->requires_php  = '7.4';
			$info->tested        = get_bloginfo( 'version' );
			$info->last_updated  = $release['published_at'];
			$info->download_link = $release['package'];
			$info->sections      = array(
				'description' => '<p>Core engine untuk website travel &amp; sewa kendaraan: post type Packages, Transport, Tour Categories, mesin pencarian &amp; filter, template katalog, serta widget Elementor khusus travel.</p>',
				'changelog'   => $this->format_changelog_html( $release['body'], $release['version'] ),
			);

			return $info;
		}

		/**
		 * Format GitHub release Markdown into safe HTML for the WP plugin modal.
		 *
		 * @param string $markdown Raw release body.
		 * @param string $version  Release version.
		 * @return string
		 */
		private function format_changelog_html( $markdown, $version ) {
			$markdown = trim( (string) $markdown );
			if ( '' === $markdown ) {
				return '<p>' . sprintf( esc_html__( 'Rilis MW Travel Core v%s dari GitHub Releases.', 'travel-core' ), esc_html( $version ) ) . '</p>';
			}

			$lines      = preg_split( '/\r\n|\r|\n/', $markdown );
			$html       = '';
			$in_list    = false;

			foreach ( $lines as $line ) {
				$trimmed = trim( $line );
				if ( '' === $trimmed ) {
					if ( $in_list ) {
						$html   .= '</ul>';
						$in_list = false;
					}
					continue;
				}

				if ( preg_match( '/^#{1,4}\s+(.+)$/', $trimmed, $m ) ) {
					if ( $in_list ) {
						$html   .= '</ul>';
						$in_list = false;
					}
					$html .= '<h4>' . esc_html( $m[1] ) . '</h4>';
					continue;
				}

				if ( preg_match( '/^[-*]\s+(.+)$/', $trimmed, $m ) ) {
					if ( ! $in_list ) {
						$html   .= '<ul>';
						$in_list = true;
					}
					$html .= '<li>' . $this->format_inline_markdown( $m[1] ) . '</li>';
					continue;
				}

				if ( $in_list ) {
					$html   .= '</ul>';
					$in_list = false;
				}
				$html .= '<p>' . $this->format_inline_markdown( $trimmed ) . '</p>';
			}

			if ( $in_list ) {
				$html .= '</ul>';
			}

			return $html;
		}

		/**
		 * Format basic inline markdown (bold, italic, code) safely.
		 *
		 * @param string $text Line text.
		 * @return string
		 */
		private function format_inline_markdown( $text ) {
			$safe = esc_html( $text );
			$safe = preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $safe );
			$safe = preg_replace( '/\*(.+?)\*/', '<em>$1</em>', $safe );
			$safe = preg_replace( '/`(.+?)`/', '<code>$1</code>', $safe );
			return (string) $safe;
		}

		/**
		 * Ensure extracted GitHub zipball directory is renamed to `mw-travel-core`.
		 *
		 * @param string      $source        File source location.
		 * @param string      $remote_source Remote file source location.
		 * @param WP_Upgrader $upgrader      WP_Upgrader instance.
		 * @param array       $hook_extra    Extra arguments passed to hooked filters.
		 * @return string|WP_Error
		 */
		public function normalize_source_dir( $source, $remote_source, $upgrader, $hook_extra ) {
			if ( is_wp_error( $source ) || empty( $hook_extra['plugin'] ) || self::PLUGIN_BASENAME !== $hook_extra['plugin'] ) {
				return $source;
			}

			$desired_source = trailingslashit( $remote_source ) . self::PLUGIN_SLUG . '/';
			if ( untrailingslashit( $source ) === untrailingslashit( $desired_source ) ) {
				return $source;
			}

			global $wp_filesystem;
			if ( ! $wp_filesystem ) {
				return $source;
			}

			if ( $wp_filesystem->move( $source, $desired_source, true ) ) {
				return $desired_source;
			}

			return $source;
		}

		/**
		 * Clear cache and refresh MU-plugin updater after plugin upgrade completes.
		 *
		 * @param WP_Upgrader $upgrader Upgrader instance.
		 * @param array       $options  Upgrade options.
		 */
		public function after_upgrade( $upgrader, $options ) {
			if ( empty( $options['action'] ) || 'update' !== $options['action'] || empty( $options['type'] ) || 'plugin' !== $options['type'] ) {
				return;
			}

			$plugins = array();
			if ( ! empty( $options['plugins'] ) && is_array( $options['plugins'] ) ) {
				$plugins = $options['plugins'];
			} elseif ( ! empty( $options['plugin'] ) ) {
				$plugins = array( $options['plugin'] );
			}

			if ( in_array( self::PLUGIN_BASENAME, $plugins, true ) ) {
				self::clear_cache();
				self::install_mu_plugin();
			}
		}

		/**
		 * Clear cached GitHub release transient.
		 */
		public static function clear_cache() {
			delete_site_transient( self::CACHE_KEY );
		}

		/**
		 * Get destination path for the MU-plugin updater file.
		 *
		 * @return string
		 */
		public static function get_mu_plugin_dest() {
			$mu_dir = defined( 'WPMU_PLUGIN_DIR' ) ? WPMU_PLUGIN_DIR : WP_CONTENT_DIR . '/mu-plugins';
			return trailingslashit( $mu_dir ) . self::MU_PLUGIN_FILENAME;
		}

		/**
		 * Get bundled source path for the MU-plugin updater file.
		 *
		 * @return string
		 */
		public static function get_mu_plugin_source() {
			return self::get_plugin_dir() . 'mu-plugin/' . self::MU_PLUGIN_FILENAME;
		}

		/**
		 * Check whether the MU-plugin updater is currently installed in wp-content/mu-plugins/.
		 *
		 * @return bool
		 */
		public static function is_mu_plugin_installed() {
			return file_exists( self::get_mu_plugin_dest() );
		}

		/**
		 * Install or update the MU-plugin updater file inside wp-content/mu-plugins/.
		 *
		 * @return true|WP_Error
		 */
		public static function install_mu_plugin() {
			$source = self::get_mu_plugin_source();
			if ( ! file_exists( $source ) ) {
				return new WP_Error( 'missing_source', __( 'File sumber MU-plugin updater tidak ditemukan di dalam plugin.', 'travel-core' ) );
			}

			$dest   = self::get_mu_plugin_dest();
			$mu_dir = dirname( $dest );

			if ( ! is_dir( $mu_dir ) ) {
				if ( ! wp_mkdir_p( $mu_dir ) ) {
					return new WP_Error( 'mu_dir_unwritable', __( 'Gagal membuat direktori wp-content/mu-plugins/.', 'travel-core' ) );
				}
			}

			if ( ! is_writable( $mu_dir ) ) {
				return new WP_Error( 'mu_dir_readonly', __( 'Direktori wp-content/mu-plugins/ tidak dapat ditulisi.', 'travel-core' ) );
			}

			$contents = file_get_contents( $source ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			if ( false === $contents ) {
				return new WP_Error( 'read_failed', __( 'Gagal membaca template MU-plugin updater.', 'travel-core' ) );
			}

			if ( file_exists( $dest ) ) {
				$existing = file_get_contents( $dest ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				if ( false !== $existing && hash_equals( md5( $existing ), md5( $contents ) ) ) {
					update_option( self::MU_VERSION_OPTION, self::get_current_version(), false );
					return true;
				}
			}

			$written = file_put_contents( $dest, $contents ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			if ( false === $written ) {
				return new WP_Error( 'write_failed', __( 'Gagal menulis file MU-plugin updater.', 'travel-core' ) );
			}

			update_option( self::MU_VERSION_OPTION, self::get_current_version(), false );
			return true;
		}

		/**
		 * Automatically install/sync the MU-plugin once per plugin version.
		 */
		public function maybe_sync_mu_plugin() {
			if ( ! current_user_can( 'update_plugins' ) ) {
				return;
			}

			$installed_ver = (string) get_option( self::MU_VERSION_OPTION, '' );
			$current_ver   = self::get_current_version();

			if ( $installed_ver !== $current_ver || ! self::is_mu_plugin_installed() ) {
				self::install_mu_plugin();
			}
		}

		/**
		 * Add "Cek Pembaruan" & "MU-Updater" links on the Plugins list table.
		 *
		 * @param array  $links Existing plugin row meta links.
		 * @param string $file  Plugin basename.
		 * @return array
		 */
		public function plugin_row_meta( $links, $file ) {
			if ( self::PLUGIN_BASENAME !== $file || ! current_user_can( 'update_plugins' ) ) {
				return $links;
			}

			$check_url = wp_nonce_url(
				admin_url( 'admin-post.php?action=travel_core_check_update' ),
				'travel_core_check_update'
			);

			$links[] = '<a href="' . esc_url( $check_url ) . '">' . esc_html__( 'Cek Pembaruan GitHub', 'travel-core' ) . '</a>';

			if ( self::is_mu_plugin_installed() ) {
				$links[] = '<span style="color:#15803d;font-weight:600;">' . esc_html__( 'MU-Updater Aktif', 'travel-core' ) . '</span>';
			} else {
				$sync_url = wp_nonce_url(
					admin_url( 'admin-post.php?action=travel_core_sync_mu_updater' ),
					'travel_core_sync_mu_updater'
				);
				$links[] = '<a href="' . esc_url( $sync_url ) . '">' . esc_html__( 'Pasang MU-Updater', 'travel-core' ) . '</a>';
			}

			return $links;
		}

		/**
		 * Handle manual GitHub update check request.
		 */
		public function handle_manual_check() {
			if ( ! current_user_can( 'update_plugins' ) ) {
				wp_die( esc_html__( 'Anda tidak memiliki izin untuk memeriksa pembaruan plugin.', 'travel-core' ) );
			}
			check_admin_referer( 'travel_core_check_update' );

			self::clear_cache();
			$release = $this->get_latest_release( true );

			delete_site_transient( 'update_plugins' );
			wp_update_plugins();

			$status = 'error';
			$ver    = '';
			if ( is_array( $release ) && ! empty( $release['version'] ) ) {
				$ver    = $release['version'];
				$status = version_compare( $ver, self::get_current_version(), '>' ) ? 'update_available' : 'up_to_date';
			}

			$redirect = wp_get_referer();
			if ( ! $redirect ) {
				$redirect = admin_url( 'plugins.php' );
			}
			$redirect = remove_query_arg( array( 'tc_update_status', 'tc_remote_ver', 'tc_mu_status' ), $redirect );
			$redirect = add_query_arg(
				array(
					'tc_update_status' => $status,
					'tc_remote_ver'    => $ver,
				),
				$redirect
			);

			wp_safe_redirect( $redirect );
			exit;
		}

		/**
		 * Handle manual MU-plugin updater installation/sync request.
		 */
		public function handle_sync_mu_updater() {
			if ( ! current_user_can( 'update_plugins' ) ) {
				wp_die( esc_html__( 'Anda tidak memiliki izin untuk memasang MU-plugin updater.', 'travel-core' ) );
			}
			check_admin_referer( 'travel_core_sync_mu_updater' );

			$result = self::install_mu_plugin();
			$status = is_wp_error( $result ) ? 'error' : 'installed';

			$redirect = wp_get_referer();
			if ( ! $redirect ) {
				$redirect = admin_url( 'plugins.php' );
			}
			$redirect = remove_query_arg( array( 'tc_update_status', 'tc_remote_ver', 'tc_mu_status' ), $redirect );
			$redirect = add_query_arg( 'tc_mu_status', $status, $redirect );

			wp_safe_redirect( $redirect );
			exit;
		}

		/**
		 * Display admin feedback notices after manual check or MU-plugin sync.
		 */
		public function render_admin_notices() {
			if ( ! current_user_can( 'update_plugins' ) ) {
				return;
			}

			if ( isset( $_GET['tc_update_status'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$status     = sanitize_key( wp_unslash( $_GET['tc_update_status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$remote_ver = isset( $_GET['tc_remote_ver'] ) ? sanitize_text_field( wp_unslash( $_GET['tc_remote_ver'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

				if ( 'update_available' === $status ) {
					echo '<div class="notice notice-warning is-dismissible"><p>';
					printf(
						/* translators: %s: remote version */
						esc_html__( 'MW Travel Core v%s tersedia di GitHub Releases. Silakan perbarui melalui halaman Plugin.', 'travel-core' ),
						esc_html( $remote_ver )
					);
					echo '</p></div>';
				} elseif ( 'up_to_date' === $status ) {
					echo '<div class="notice notice-success is-dismissible"><p>';
					printf(
						/* translators: %s: current version */
						esc_html__( 'MW Travel Core sudah menggunakan versi terbaru (v%s).', 'travel-core' ),
						esc_html( self::get_current_version() )
					);
					echo '</p></div>';
				} else {
					echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__( 'Gagal menghubungi GitHub Releases untuk memeriksa pembaruan MW Travel Core. Coba lagi beberapa saat lagi.', 'travel-core' ) . '</p></div>';
				}
			}

			if ( isset( $_GET['tc_mu_status'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$mu_status = sanitize_key( wp_unslash( $_GET['tc_mu_status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				if ( 'installed' === $mu_status ) {
					echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'MU-Plugin Auto-Updater MW Travel Core berhasil dipasang di wp-content/mu-plugins/mw-travel-core-updater.php.', 'travel-core' ) . '</p></div>';
				} else {
					echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__( 'Gagal memasang MU-Plugin Auto-Updater. Pastikan direktori wp-content/mu-plugins/ dapat ditulisi.', 'travel-core' ) . '</p></div>';
				}
			}
		}
	}
}
