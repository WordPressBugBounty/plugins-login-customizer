<?php
/**
 * Custom sanitizers for Customizer controls
 */

/**
 * Sanitizer's Claas for Customizer Controls
 *
 * @package 	    LoginCustomizer
 * @author 			WPBrigade
 * @copyright 		Copyright (c) 2021, WPBrigade
 * @link 			https://loginpress.pro/
 * @license			https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 *
 */
namespace LoginCustomizer\Customizer\Panel;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

include_once ABSPATH . 'wp-includes/class-wp-customize-control.php';

 class Sanitizers {

	public static function radio_option( $input, $setting ) {
		// global wp_customize
		global $wp_customize;

		// Get control ID
		$control = $wp_customize->get_control( $setting->id );

		// Check if option exists in choice array (guard null for PHP 8.5+).
		if ( is_string( $input ) && array_key_exists( $input, $control->choices ) ) {
			return $input;
		}

		return $setting->default;
	}

	/**
	 * Sanitizer for Background Position Control
	 */
	public function logincust_sanitize_position( $input, $setting ) {
		// Check if value is one of the positions (guard null for PHP 8.5+).
		if ( is_string( $input ) && in_array( $input, array( 'top', 'bottom', 'left', 'right', 'center' ), true ) ) {
			return $input;
		}

		return $setting->default;
	}
 }
