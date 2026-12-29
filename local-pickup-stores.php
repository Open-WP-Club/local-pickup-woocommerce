<?php
/**
 * Plugin Name: Local Pickup Stores for WooCommerce
 * Tested up to: 7.1.4
 * Plugin URI:  https://github.com/Open-WP-Club/local-pickup-woocommerce
 * Description: Adds zone-aware store pickup locations with individual prices to the WooCommerce Checkout Block.
 * Version:     1.2.0
 * Author:      Open WP Club contributors
 * Author URI:  https://github.com/Open-WP-Club
 * Text Domain: local-pickup-woocommerce
 * Domain Path: /languages
 * Requires at least: 6.8
 * Requires PHP: 8.2
 * Requires Plugins: woocommerce
 * WC requires at least: 9.0
 * WC tested up to: 11.2.2
 * License: Apache-2.0
 * License URI: https://www.apache.org/licenses/LICENSE-2.0
 */

defined( 'ABSPATH' ) || exit;

define( 'LPS_VERSION', get_file_data( __FILE__, array( 'Version' => 'Version' ) )['Version'] );
define( 'LPS_FILE', __FILE__ );
define( 'LPS_PATH', plugin_dir_path( __FILE__ ) );
define( 'LPS_URL', plugin_dir_url( __FILE__ ) );

require_once LPS_PATH . 'includes/lps-plugin.php';

LPS_Plugin::instance();
