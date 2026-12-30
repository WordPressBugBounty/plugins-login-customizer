<?php
/**
 * Custom CSS & JS output to customize login page.
 *
 *
 * @author 			WPBrigade
 * @copyright 		Copyright (c) 2021, WPBrigade
 * @link 			https://loginpress.pro/
 * @license			https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
*/

namespace LoginCustomizer\Customizer\Panel;

defined( 'ABSPATH' ) || exit;
 
 class Custom_Code {

	public function __construct() {
		add_action( 'login_enqueue_scripts', array( $this, 'logincust_render_styles' ) );
		add_action( 'login_footer', 		 array( $this, 'logincust_render_script' ) );
		add_filter( 'login_body_class', array( $this, 'logincust_body_class' ) );
		add_action( 'login_form_lostpassword', array( $this, 'logincust_block_lost_password' ) );
		add_action( 'login_form_retrievepassword', array( $this, 'logincust_block_lost_password' ) );
		add_filter( 'wp_login_errors', array( $this, 'logincust_reset_link_error' ) );
		add_filter( 'login_errors', array( $this, 'logincust_strip_lost_password_link' ) );
	}

	/**
	 * Redirect the Lost Password screen to the login form when "Disable Lost Password?" is on,
	 * so hiding the link also closes the direct wp-login.php?action=lostpassword URL.
	 *
	 * @since 2.6.1
	 */
	public function logincust_block_lost_password() {
		if ( ! self::lost_password_disabled() ) {
			return;
		}
		$url = wp_login_url();
		// WordPress sends bad or expired reset links here with an "error" code; keep it so the user is told why.
		$error = isset( $_GET['error'] ) ? sanitize_key( wp_unslash( $_GET['error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( in_array( $error, array( 'invalidkey', 'expiredkey' ), true ) ) {
			$url = add_query_arg( 'logincust_reset_error', $error, $url );
		}
		wp_safe_redirect( $url );
		exit;
	}

	/**
	 * Whether a value is only the default the Customizer preview fills in for a setting nobody saved.
	 * The login page prints no CSS for such a setting, so the preview must not either.
	 *
	 * @since 2.6.1
	 *
	 * @param array  $options       Plugin options as seen by the current request.
	 * @param string $key           Option key.
	 * @param string $default_value Customizer default of the setting.
	 * @return bool
	 */
	private static function is_preview_default( $options, $key, $default_value ) {
		global $wpdb;
		if ( ! is_customize_preview() || ! isset( $options[ $key ] ) || $default_value !== $options[ $key ] ) {
			return false;
		}
		// get_option() is filtered in the preview, so read what is really stored.
		$saved = maybe_unserialize( $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name = 'login_customizer_options'" ) );
		return ! isset( $saved[ $key ] );
	}

	/**
	 * Whether the "Disable Lost Password?" option is on.
	 *
	 * @since 2.6.1
	 *
	 * @return bool
	 */
	private static function lost_password_disabled() {
		$options = get_option( 'login_customizer_options' );
		return ! empty( $options['logincust_field_lost_password'] ) && 1 === (int) $options['logincust_field_lost_password'];
	}

	/**
	 * Explain an invalid or expired reset link on the login form when the Lost Password screen is disabled.
	 *
	 * @since 2.6.1
	 *
	 * @param \WP_Error $errors Login errors.
	 * @return \WP_Error
	 */
	public function logincust_reset_link_error( $errors ) {
		$error = isset( $_GET['logincust_reset_error'] ) ? sanitize_key( wp_unslash( $_GET['logincust_reset_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! self::lost_password_disabled() || ! is_wp_error( $errors ) ) {
			return $errors;
		}
		if ( 'invalidkey' === $error ) {
			$errors->add( 'logincust_invalidkey', __( '<strong>Error:</strong> Your password reset link appears to be invalid. Please contact the site administrator.', 'login-customizer' ) );
		} elseif ( 'expiredkey' === $error ) {
			$errors->add( 'logincust_expiredkey', __( '<strong>Error:</strong> Your password reset link has expired. Please contact the site administrator.', 'login-customizer' ) );
		}
		return $errors;
	}

	/**
	 * Remove the "Lost your password?" link WordPress adds to the wrong-password error when the option is on.
	 *
	 * @since 2.6.1
	 *
	 * @param string $errors Error markup of the login page.
	 * @return string
	 */
	public function logincust_strip_lost_password_link( $errors ) {
		if ( ! self::lost_password_disabled() || ! did_action( 'login_init' ) ) {
			return $errors;
		}
		return preg_replace( '#\s*<a href="' . preg_quote( wp_lostpassword_url(), '#' ) . '">.*?</a>#', '', $errors );
	}

	/**
	 * Whether the "Hide Labels" option is enabled.
	 *
	 * @since 2.6.0
	 *
	 * @param array|false $options Plugin options.
	 * @return bool
	 */
	public static function hide_labels_enabled( $options ) {
		return is_array( $options ) && ! empty( $options['logincust_hide_placeholder'] ) && 1 === (int) $options['logincust_hide_placeholder'];
	}

	/**
	 * Add a body class when "Hide Labels" is enabled.
	 *
	 * @since 2.6.0
	 *
	 * @param array $classes Login page body classes.
	 * @return array
	 */
	public function logincust_body_class( $classes ) {
		if ( self::hide_labels_enabled( get_option( 'login_customizer_options' ) ) ) {
			$classes[] = 'logincust-hide-labels';
		}
		return $classes;
	}

	public function logincust_render_styles() {
		// Enqueue stylesheet for login styles
		wp_enqueue_style( 'logincust_styles', LOGINCUST_FREE_URL . 'Customizer/Panel/Assets/CSS/customizer.css' );

		// Get plugin options array
		$options = get_option( 'login_customizer_options' );

		// Initialize empty string
		$custom_css = '';

		// Login Page Background CSS
		$custom_css .= 'body.login {';
		if ( ! empty( $options['logincust_bg_image'] ) ) {
			$custom_css .= 'background-image: url(" ' . $options['logincust_bg_image'] . ' ");';
		}
		if ( ! empty( $options['logincust_bg_color'] ) ) {
			$custom_css .= 'background-color: ' . $options['logincust_bg_color'] . ';';
		}
		if ( ! empty( $options['logincust_bg_image_size'] ) ) {
			$bg_size = $options['logincust_bg_image_size'];
			if ( 'custom' === $bg_size ) {
				$bg_size = ! empty( $options['logincust_bg_size'] ) ? $options['logincust_bg_size'] : '';
			}
			if ( '' !== $bg_size ) {
				$custom_css .= 'background-size: ' . $bg_size . ';';
			}
		}
		if ( ! empty( $options['logincust_bg_image_repeat'] ) ) {
			$custom_css .= 'background-repeat: ' . $options['logincust_bg_image_repeat'] . ';';
		}
		// Only changed values are saved, so fall back to the Customizer default for the other axis.
		if ( ! empty( $options['logincust_bg_image_position_x'] ) || ! empty( $options['logincust_bg_image_position_y'] ) ) {
			$position_x  = ! empty( $options['logincust_bg_image_position_x'] ) ? $options['logincust_bg_image_position_x'] : 'left';
			$position_y  = ! empty( $options['logincust_bg_image_position_y'] ) ? $options['logincust_bg_image_position_y'] : 'top';
			$custom_css .= 'background-position: ' . $position_x . ' ' . $position_y . ';';
		}
		$custom_css .= '}';

		// Login Page Logo CSS
		$custom_css .= 'body.login div#login h1 a {';
		if ( ! empty( $options['logincust_logo_show'] ) && $options['logincust_logo_show'] === 1 ) {
			$custom_css .= 'display: none;';
		} else {
			if ( ! empty( $options['logincust_logo'] ) ) {
				$custom_css .= 'background-image: url(" ' . $options['logincust_logo'] . ' ");';
			}
			if ( ! empty( $options['logincust_logo_width'] ) ) {
				$custom_css .= 'width: ' . $options['logincust_logo_width'] . ';';
			}
			if ( ! empty( $options['logincust_logo_height'] ) ) {
				$custom_css .= 'height: ' . $options['logincust_logo_height'] . ';';
			}
			if ( ! empty( $options['logincust_logo_width'] ) || ! empty( $options['logincust_logo_height'] ) ) {

				$options['logincust_logo_height'] 	= isset( $options['logincust_logo_height'] ) ? $options['logincust_logo_height'] : '84px';
				$options['logincust_logo_width'] 	= isset( $options['logincust_logo_width'] ) ? $options['logincust_logo_width'] : '84px';
				
				$custom_css .= 'background-size: ' . $options['logincust_logo_width'] . ' ' . $options['logincust_logo_height'] . ';';
			}
			if ( ! empty( $options['logincust_logo_padding'] ) ) {
				$custom_css .= 'padding-bottom: ' . $options['logincust_logo_padding'] . ';';
			}
		}
		$custom_css .= '}';

		// Login Page Form CSS
		$custom_css .= '#login form#loginform, #login form#registerform, #login form#lostpasswordform, #login form#resetpassform {';
		if ( ! empty( $options['logincust_form_bg_image'] ) ) {
			$custom_css .= 'background-image: url(" ' . $options['logincust_form_bg_image'] . ' ");';
		}
		if ( ! empty( $options['logincust_form_bg_color'] ) ) {
			$custom_css .= 'background-color: ' . $options['logincust_form_bg_color'] . ';';
		}
		if ( ! empty( $options['logincust_form_padding'] ) ) {
			$custom_css .= 'padding: ' . $options['logincust_form_padding'] . ';';
		}
		if ( ! empty( $options['logincust_form_radius'] ) ) {
			$custom_css .= 'border-radius: ' . $options['logincust_form_radius'] . ';';
		}
		// Fall back to the defaults when only one of the two values has been saved (Customizer saves changed values only).
		// Nothing is printed until one of them is saved, so other plugins' and custom CSS shadows stay in charge.
		if ( ! empty( $options['logincust_form_shadow_spread'] ) || ! empty( $options['logincust_form_shadow'] ) ) {
			$form_shadow_spread = ! empty( $options['logincust_form_shadow_spread'] ) ? $options['logincust_form_shadow_spread'] : '3px';
			$form_shadow_color  = ! empty( $options['logincust_form_shadow'] ) ? $options['logincust_form_shadow'] : 'rgba(0,0,0, 0.04)';
			$custom_css        .= 'box-shadow: 0 1px ' . $form_shadow_spread . ' ' . $form_shadow_color . ';';
		}
		$custom_css .= '}';

		// The height is meant for the login form; the shorter Lost Password and other forms fit their content.
		if ( ! empty( $options['logincust_form_height'] ) && ! self::is_preview_default( $options, 'logincust_form_height', '194px' ) ) {
			// A percentage min-height has no effect (the form's parent has auto height), so "%" means % of the screen height.
			$custom_css .= '#login form#loginform { min-height: ' . preg_replace( '/%$/', 'vh', $options['logincust_form_height'] ) . '; }';
		}

		// Login Form Width CSS
		if ( ! empty( $options['logincust_form_width'] ) ) {
			$custom_css .= 'div#login {';
				$custom_css .= 'width: ' . $options['logincust_form_width'] . ';';
			$custom_css .= '}';
		}

		// Keep the form inside narrow screens (and the Customizer's mobile preview) instead of scrolling sideways.
		// :where() has no specificity, so a max-width set by a theme or another plugin still wins.
		$custom_css .= ':where(div#login) { max-width: 100%; }';

		// WordPress gives the password field a monospace font; keep its placeholder in the same font as the other fields.
		$custom_css .= '#login form input.password-input::placeholder, #login form input[type="password"]::placeholder { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif; }';

		// Remember Me Link CSS
		if ( ! empty( $options['logincust_field_remember_me'] ) && $options['logincust_field_remember_me'] === 1 ) {
			$custom_css .= '#login form .forgetmenot {';
				$custom_css .= 'display: none;';
			$custom_css .= '}';
		}
		if ( ! empty( $options['logincust_privacy_policy_link'] ) && $options['logincust_privacy_policy_link'] === 1 ) {
			$custom_css .= '.login .privacy-policy-page-link {';
				$custom_css .= 'display: none;';
			$custom_css .= '}';
		}
		// Register Link CSS
		if ( is_customize_preview() ) {
			if ( ! empty( $options['logincust_field_register_link'] ) && $options['logincust_field_register_link'] === 1 ) {
				$custom_css .= '#login #nav a:first-child {';
					$custom_css .= 'display: none;';
				$custom_css .= '}';
			}
			if ( ! empty( $options['logincust_privacy_policy_link'] ) && $options['logincust_privacy_policy_link'] === 1 ) {
				$custom_css .= '.login .privacy-policy-page-link {';
					$custom_css .= 'display: none;';
				$custom_css .= '}';
			}
		}

		// Lost Password Link CSS
		if ( ! empty( $options['logincust_field_lost_password'] ) && $options['logincust_field_lost_password'] === 1 ) {
			// Target the lost password link itself; ":last-child" hid "Register" on the Lost Password screen.
			$custom_css .= '#login #nav a.wp-login-lost-password, #login #nav a[href*="action=lostpassword"] {';
				$custom_css .= 'display: none;';
			$custom_css .= '}';
		}

		// Login Page Fields CSS
		$custom_css .= '#login form#loginform .input, #login form#registerform .input, #login form#lostpasswordform .input, #login form#resetpassform .input {';
		if ( ! empty( $options['logincust_field_width'] ) ) {
			$custom_css .= 'width: ' . $options['logincust_field_width'] . ';';
		}
		// Fall back to the plugin's default (16px) instead of WordPress core's 24px when no size has been saved.
		$custom_css .= 'font-size: ' . ( ! empty( $options['logincust_field_font_size'] ) ? $options['logincust_field_font_size'] : '16px' ) . ';';
		if ( ! empty( $options['logincust_field_border_width'] ) ) {
			$custom_css .= 'border-width: ' . $options['logincust_field_border_width'] . ';';
		}
		if ( ! empty( $options['logincust_field_border_color'] ) ) {
			$custom_css .= 'border-color: ' . $options['logincust_field_border_color'] . ';';
		}
		if ( ! empty( $options['logincust_field_radius'] ) ) {
			$custom_css .= 'border-radius: ' . $options['logincust_field_radius'] . ';';
		}
		if ( ! empty( $options['logincust_field_box_shadow'] ) && $options['logincust_field_box_shadow'] === 1 ) {
			$custom_css .= 'box-shadow: unset;';
		}
		if ( ! empty( $options['logincust_field_margin'] ) ) {
			$custom_css .= 'margin: ' . $options['logincust_field_margin'] . ';';
		}
		if ( ! empty( $options['logincust_field_padding'] ) ) {
			$custom_css .= 'padding: ' . $options['logincust_field_padding'] . ';';
		}
		if ( ! empty( $options['logincust_field_bg'] ) ) {
			$custom_css .= 'background-color: ' . $options['logincust_field_bg'] . ';';
		}
		if ( ! empty( $options['logincust_field_color'] ) ) {
			$custom_css .= 'color: ' . $options['logincust_field_color'] . ';';
		}
		$custom_css .= '}';

		// Keep room for core's show/hide password button when custom field padding is applied.
		$custom_css .= '#login form#loginform .wp-pwd input.password-input, #login form#resetpassform .wp-pwd input.password-input { padding-right: 2.5rem; }';

		// Center the show/hide password button on the field itself (core pins it to the top and ignores the field's bottom margin).
		$pwd_margin_top    = '0';
		$pwd_margin_bottom = '16px';
		if ( ! empty( $options['logincust_field_margin'] ) ) {
			$margin_parts = preg_split( '/\s+/', trim( $options['logincust_field_margin'] ) );
			if ( isset( $margin_parts[0] ) && preg_match( '/^-?[\d.]+(px|em|rem|%)?$/', $margin_parts[0] ) ) {
				$pwd_margin_top = $margin_parts[0];
			}
			if ( isset( $margin_parts[2] ) && preg_match( '/^-?[\d.]+(px|em|rem|%)?$/', $margin_parts[2] ) ) {
				$pwd_margin_bottom = $margin_parts[2];
			}
		}
		$custom_css .= '#login form#loginform .wp-pwd .wp-hide-pw { top: ' . $pwd_margin_top . '; bottom: ' . $pwd_margin_bottom . '; height: auto; min-height: 0; display: flex; align-items: center; justify-content: center; }';

		// The reset password form's button shares its box with the strength meter, so only its top follows the field margin.
		if ( '0' !== $pwd_margin_top ) {
			$custom_css .= '#login form#resetpassform .wp-pwd .wp-hide-pw { top: ' . $pwd_margin_top . '; }';
		}

		// Login Form Labels CSS
		$custom_css .= '#login form#loginform label, #login form#registerform label, #login form#lostpasswordform label, #login form#resetpassform label {';
		if ( ! empty( $options['logincust_field_label'] ) ) {
			$custom_css .= 'color: ' . $options['logincust_field_label'] . ';';
		}
		if ( ! empty( $options['logincust_field_label_font_size'] ) ) {
			$custom_css .= 'font-size: ' . $options['logincust_field_label_font_size'] . ';';
		}
		$custom_css .= '}';
		// The hints under the register and reset password fields need the label colour too, but keep their own size.
		if ( ! empty( $options['logincust_field_label'] ) ) {
			$custom_css .= '#login #reg_passmail, #login form#resetpassform .indicator-hint { color: ' . $options['logincust_field_label'] . '; }';
		}

		$custom_css .= '#login form#loginform .forgetmenot label, #login form#registerform .forgetmenot label, #login form#lostpasswordform .forgetmenot label {';
		if ( ! empty( $options['logincust_field_label_font_size'] ) && ! self::is_preview_default( $options, 'logincust_field_label_font_size', '14px' ) ) {
			$custom_css .= 'font-size: ' . ( intval( $options['logincust_field_label_font_size'] ) - 2 ) . 'px;';
		}
		$custom_css .= '}';

		// Login Button CSS
		$custom_css .= '#login form .submit .button {';
			$custom_css .= 'height: auto;';
		if ( ! empty( $options['logincust_button_bg'] ) ) {
			$custom_css .= 'background-color: ' . $options['logincust_button_bg'] . ';';
		}
		if ( ! empty( $options['logincust_button_font_size'] ) ) {
			$custom_css .= 'font-size: ' . $options['logincust_button_font_size'] . ';';
		}
		if ( ! empty( $options['logincust_button_height_width'] ) && $options['logincust_button_height_width'] === 'custom' ) {
			if ( ! empty( $options['logincust_button_width_size'] ) ) {
				$custom_css .= 'width: ' . $options['logincust_button_width_size'] . ';';
			}
			if ( ! empty( $options['logincust_button_height_size'] ) ) {
				$custom_css .= 'height: ' . $options['logincust_button_height_size'] . ';';
			}
		}
		if ( ! empty( $options['logincust_button_color'] ) ) {
			$custom_css .= 'color: ' . $options['logincust_button_color'] . ';';
		}
		if ( ! empty( $options['logincust_button_padding'] ) ) {
			$custom_css .= 'padding: ' . $options['logincust_button_padding'] . ';';
		}
		if ( ! empty( $options['logincust_button_border_width'] ) ) {
			$custom_css .= 'border-width: ' . $options['logincust_button_border_width'] . ';';
		}
		if ( ! empty( $options['logincust_button_border_radius'] ) ) {
			$custom_css .= 'border-radius: ' . $options['logincust_button_border_radius'] . ';';
		}
		if ( ! empty( $options['logincust_button_border'] ) ) {
			$custom_css .= 'border-color: ' . $options['logincust_button_border'] . ';';
		}
		// A shadow spread above 0 is enough to show the shadow; the colour falls back to its default if never saved.
		// Either control alone is enough: a picked color shows even at spread 0, and a spread above 0 uses a default color if none was picked.
		$button_shadow_spread = ! empty( $options['logincust_button_shadow_spread'] ) ? $options['logincust_button_shadow_spread'] : '0px';
		$button_shadow_color  = ! empty( $options['logincust_button_shadow'] ) ? trim( $options['logincust_button_shadow'] ) : '';
		$shadow_is_clear      = ( '' === $button_shadow_color || 'transparent' === $button_shadow_color || preg_match( '/^rgba\(\s*\d+\s*,\s*\d+\s*,\s*\d+\s*,\s*0*\.?0*\s*\)$/', $button_shadow_color ) );
		if ( $shadow_is_clear && floatval( $button_shadow_spread ) > 0 ) {
			$button_shadow_color = 'rgba(0,0,0, 0.25)';
			$shadow_is_clear     = false;
		}
		if ( ! $shadow_is_clear ) {
			$custom_css .= 'box-shadow: 0px 1px ' . $button_shadow_spread . ' ' . $button_shadow_color . ';';
		}
		if ( ! empty( $options['logincust_button_text_shadow'] ) ) {
			$custom_css .= 'text-shadow: 0 -1px 1px ' . $options['logincust_button_text_shadow'] . ',1px 0 1px ' . $options['logincust_button_text_shadow'] . ',0 1px 1px ' . $options['logincust_button_text_shadow'] . ',-1px 0 1px ' . $options['logincust_button_text_shadow'] . ';';
		}
		$custom_css .= '}';

		// Login Button on Hover CSS
		$custom_css .= '#login form .submit .button:hover, #login form .submit .button:focus {';
		if ( ! empty( $options['logincust_button_hover_bg'] ) ) {
			$custom_css .= 'background-color: ' . $options['logincust_button_hover_bg'] . ';';
		}
		if ( ! empty( $options['logincust_button_hover_border'] ) ) {
			$custom_css .= 'border-color: ' . $options['logincust_button_hover_border'] . ';';
		}
		$custom_css .= '}';

		// A narrow custom width must not cut off the button text on any form.
		if ( ! empty( $options['logincust_button_height_width'] ) && 'custom' === $options['logincust_button_height_width'] ) {
			$custom_css .= '#login form .submit .button { min-width: max-content; }';
		}

		// Hide Login, Registration and Lost Password Forms Labels.
		// Uses the screen-reader-text pattern so labels stay available to assistive technology.
		// The rule is scoped to a body class (see logincust_body_class()) so the Customizer preview can toggle it live.
		if ( self::hide_labels_enabled( $options ) || is_customize_preview() ) {
			$custom_css .= 'body.logincust-hide-labels #login form#loginform label[for="user_login"], body.logincust-hide-labels #login form#loginform label[for="user_pass"], body.logincust-hide-labels #login form#registerform label, body.logincust-hide-labels #login form#lostpasswordform label {';
			$custom_css .= 'border: 0; clip: rect(1px, 1px, 1px, 1px); clip-path: inset(50%); height: 1px; margin: -1px; overflow: hidden; padding: 0; position: absolute !important; width: 1px; word-wrap: normal !important; white-space: nowrap;';
			$custom_css .= '}';
		}

		// Other Styling
		if ( ! empty( $options['logincust_field_back_blog'] ) && $options['logincust_field_back_blog'] === 1 ) {
			$custom_css .= '#login #backtoblog {';
				$custom_css .= 'display: none;';
			$custom_css .= '}';
		}
		if ( ! empty( $options['logincust_other_font_size'] ) ) {
			$custom_css .= '.login #nav, .login #nav a, .login #backtoblog a {';
				$custom_css .= 'font-size: ' . $options['logincust_other_font_size'] . ';';
			$custom_css .= '}';
		}
		if ( ! empty( $options['logincust_other_color'] ) ) {
			$custom_css .= '.login #nav, .login #nav a, .login #backtoblog a, .login .privacy-policy-page-link a, .login .language-switcher label, .login .language-switcher label .dashicons {';
				$custom_css .= 'color: ' . $options['logincust_other_color'] . ';';
			$custom_css .= '}';
			// The language "Change" button is transparent, so it needs the same colour to stay readable.
			$custom_css .= '.login .language-switcher .button, .login .language-switcher .button:hover, .login .language-switcher .button:focus {';
				$custom_css .= 'color: ' . $options['logincust_other_color'] . ';';
				$custom_css .= 'border-color: ' . $options['logincust_other_color'] . ';';
			$custom_css .= '}';
		}
		if ( ! empty( $options['logincust_other_color_hover'] ) ) {
			$custom_css .= '.login #backtoblog a:hover, .login #nav a:hover, .login .privacy-policy-page-link a:hover {';
				$custom_css .= 'color: ' . $options['logincust_other_color_hover'] . ';';
			$custom_css .= '}';
		}

		// Custom CSS
		if ( ! empty( $options['logincust_other_css'] ) ) {
			$custom_css .= $options['logincust_other_css'];
		}

		// Hook inline styles to stylesheet
		wp_add_inline_style( 'logincust_styles', $custom_css );

	}

// Hook stylesheet to login page

	public function logincust_render_script() {
		// Get plugin options array
		$options = get_option( 'login_customizer_options' );
		if ( ! empty( $options['logincust_other_js'] ) ) {
			echo '<script>' . "\n" . $options['logincust_other_js'] . "\n" . '</script>' . "\n";
		}
	}
 }


// Hook script to login page
