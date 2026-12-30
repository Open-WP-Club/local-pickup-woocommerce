<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes its
 * settings and data, unless "Keep data when the plugin is deleted" is ticked
 * in its settings. On multisite every site is cleaned up.
 *
 * The pickup location saved on each order stays: it belongs to the order record.
 *
 * @package Local_Pickup_WooCommerce
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function lps_uninstall_site() {
	global $wpdb;

	if ( 'yes' === get_option( 'lps_keep_data' ) ) {
		return;
	}

	$post_ids = get_posts(
		array(
			'post_type'      => array( 'lps_pickup_location' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $post_ids as $post_id ) {
		wp_delete_post( $post_id, true );
	}

	// The pickup method in shipping zones, and the settings of each of them.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->prefix}woocommerce_shipping_zone_methods WHERE method_id = %s", 'lps_local_pickup' ) );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'woocommerce_lps_local_pickup_' ) . '%' ) );
	delete_transient( 'wc_shipping_method_count_legacy' );
	delete_transient( 'wc_shipping_method_count' );

	delete_option( 'lps_keep_data' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $lps_site_id ) {
		switch_to_blog( $lps_site_id );
		lps_uninstall_site();
		restore_current_blog();
	}
} else {
	lps_uninstall_site();
}
