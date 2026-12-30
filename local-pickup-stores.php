<?php
/**
 * Plugin Name: Local Pickup Stores for WooCommerce
 * Tested up to: 7.1.4
 * Plugin URI:  https://github.com/Open-WP-Club/local-pickup-woocommerce
 * Description: Adds zone-aware store pickup locations with individual prices to the WooCommerce Checkout Block.
 * Version:     1.3.0
 * Author:      Open WP Club contributors
 * Author URI:  https://github.com/Open-WP-Club
 * Text Domain: local-pickup-woocommerce
 * Domain Path: /languages
 * Requires at least: 6.8
 * Requires PHP: 8.2
 * Requires Plugins: woocommerce
 * WC requires at least: 9.0
 * WC tested up to: 11.2.2
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

defined( 'ABSPATH' ) || exit;

define( 'LPS_VERSION', get_file_data( __FILE__, array( 'Version' => 'Version' ) )['Version'] );
define( 'LPS_FILE', __FILE__ );
define( 'LPS_PATH', plugin_dir_path( __FILE__ ) );
define( 'LPS_URL', plugin_dir_url( __FILE__ ) );

require_once LPS_PATH . 'includes/lps-plugin.php';

LPS_Plugin::instance();

/**
 * "Keep data when the plugin is deleted", under WooCommerce > Settings > Shipping > Shipping options.
 */
add_filter(
	'woocommerce_get_settings_shipping',
	static function ( $settings, $section = '' ) {
		if ( 'options' !== $section ) {
			return $settings;
		}
		$settings[] = array(
			'title' => __( 'Local pickup locations', 'local-pickup-woocommerce' ),
			'type'  => 'title',
			'id'    => 'lps_keep_data_section',
		);
		$settings[] = array(
			'title'    => __( 'Uninstall', 'local-pickup-woocommerce' ),
			'desc'     => __( 'Keep data when the plugin is deleted', 'local-pickup-woocommerce' ),
			'desc_tip' => __( 'When unticked, deleting the plugin from the Plugins screen also removes its settings and data.', 'local-pickup-woocommerce' ),
			'id'       => 'lps_keep_data',
			'type'     => 'checkbox',
			'default'  => 'no',
		);
		$settings[] = array(
			'type' => 'sectionend',
			'id'   => 'lps_keep_data_section',
		);
		return $settings;
	},
	10,
	2
);
