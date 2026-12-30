<?php
/**
 * Uninstall Login Customizer.
 *
 * @package         LoginCustomizer\Includes
 * @author          WPBrigade
 * @link            https://loginpress.pro/
 * @license         https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 */

namespace LoginCustomizer\Includes;

defined( 'ABSPATH' ) || exit;

/**
 * Removes the plugin data when the plugin is deleted.
 *
 * Runs from the Freemius `after_uninstall` hook in login-customizer.php.
 *
 * @since 2.6.1
 */
class Uninstaller {

	/**
	 * Run the cleanup.
	 *
	 * @return void
	 */
	public static function run() {
		// Remove the per-user Analytify MCP notice dismissal (user meta is network wide).
		delete_metadata( 'user', 0, 'logincust_mcp_notice_dismissed', '', true );

		if ( ! is_multisite() ) {
			self::clean_site();
			delete_option( 'login_customizer_settings' );
			return;
		}

		global $wpdb;

		// Go through each site and remove its page and settings.
		$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );

		foreach ( $blog_ids as $blog_id ) {
			switch_to_blog( $blog_id );

			// On multisite the page settings are only removed with "delete all data".
			if ( self::clean_site() ) {
				delete_option( 'login_customizer_settings' );
			}

			restore_current_blog();
		}
	}

	/**
	 * Remove the page and options of the current site.
	 *
	 * @return bool Whether "delete all data" is on for the site.
	 */
	private static function clean_site() {
		$settings   = get_option( 'logincust_setting' );
		$delete_all = isset( $settings['logincust_delete_all'] ) && 'on' === $settings['logincust_delete_all'];

		if ( $delete_all ) {
			delete_option( 'login_customizer_options' );
			delete_option( 'logincust_setting' );
		}

		$page_id = self::get_page_id();

		if ( $page_id ) {
			wp_delete_post( $page_id, true );
		}

		delete_option( 'logincustomizer_review_dismiss' );
		delete_option( 'logincustomizer_active_time' );

		return $delete_all;
	}

	/**
	 * Get the ID of the Login Customizer page on the current site.
	 *
	 * @return int Page ID, or 0 if the page doesn't exist.
	 */
	private static function get_page_id() {
		global $wpdb;

		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_name = %s LIMIT 1",
				'page',
				'login-customizer'
			)
		);
	}
}
