<?php


/**
 * Enqeueue Scripts and Styles for Plugin
 *
 * Defines the plugin constants.
 *
* @author 			WPBrigade
* @copyright 		Copyright (c) 2021, WPBrigade
* @link 			https://loginpress.pro/
* @license			https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 */

namespace LoginCustomizer\Customizer;

defined( 'ABSPATH' ) || exit;

/**
 * Class to enqueue CSS and JS for Pro-templates.
 *
 * @since  2.2.0
 * @access public
 */

class Customizer_Enqueue {

	/**
	 * Enqueue script to Customizer
	 */
	public function logincust_customizer_script() {
			add_action( 'customize_controls_print_scripts',array( $this, 'enqueue_js_script' ) );

	}

	public function enqueue_js_script(){

			// Enqueue script to Customizer
			wp_enqueue_script( 'logincust_control_js', LOGINCUST_FREE_URL . 'Customizer/Panel/Assets/JS/customizer.js', array( 'jquery' ), LOGINCUST_FREE_VERSION . '.' . filemtime( LOGINCUST_DIR_PATH . 'Customizer/Panel/Assets/JS/customizer.js' ), true );

				// Generate the redirect url.
				$options = get_option( 'login_customizer_settings', array() );
		
				$localize = array(
					'page' => get_permalink( $options['page'] ),
					'url' => LOGINCUST_FREE_URL,
				);
				
				// Localize Script
				wp_localize_script( 'logincust_control_js', 'logincust_free', $localize );
	}

}
