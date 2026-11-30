<?php
/**
 * Plugin Name:       MW Travel Core — GitHub Auto-Updater (MU)
 * Plugin URI:        https://github.com/mataramweb/mw-travel-core
 * Description:       Must-Use loader untuk menjaga auto-updater GitHub Releases bagi plugin MW Travel Core tetap aktif meskipun plugin utama sedang nonaktif.
 * Version:           1.2.16
 * Author:            Mataram Web
 * Author URI:        https://mataramweb.com
 *
 * File ini disinkronkan otomatis dari:
 * wp-content/plugins/mw-travel-core/mu-plugin/mw-travel-core-updater.php
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'plugins_loaded',
	static function () {
		$updater_file = WP_PLUGIN_DIR . '/mw-travel-core/includes/class-github-updater.php';

		if ( ! file_exists( $updater_file ) ) {
			return;
		}

		if ( ! class_exists( 'Travel_Core_GitHub_Updater' ) ) {
			require_once $updater_file;
		}

		if ( class_exists( 'Travel_Core_GitHub_Updater' ) ) {
			Travel_Core_GitHub_Updater::instance();
		}
	},
	5
);
