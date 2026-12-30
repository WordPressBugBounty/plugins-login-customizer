<?php
/**
 * Main File which is customized and changes make to a.k.a the login page
 *
 * @package 	    LoginCustomizer
 * @author 			WPBrigade
 * @copyright 		Copyright (c) 2021, WPBrigade
 * @link 			https://loginpress.pro/
 * @license			https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 *
 */
namespace LoginCustomizer\Customizer\Panel;

defined( 'ABSPATH' ) || exit;

 class Functions {

	/**
	 * Customizer options.
	 *
	 * @since 2.6.0
	 * @var array
	 */
	public $options;

	/**
	 * Constructor
	 *
	 * @version 2.6.0
	 */
	public function __construct() {

		 // Get plugin options array
		$this->options = get_option( 'login_customizer_options' );

		if( !is_customize_preview() ) {

			$logincust_setting = get_option( 'logincust_setting' );
			$is_auto_remeber_on = isset( $logincust_setting['auto_remember_me'] ) ? $logincust_setting['auto_remember_me'] : 'off';

			if ( 'off' != $is_auto_remeber_on ) {
				add_filter( 'login_footer', array( $this, 'logincust_always_checked_rememberme' ) );
			}
			add_filter( 'gettext', array( $this, 'change_username_label'), 20, 3 );
		}

		add_action( 'login_head', 	array( $this, 'login_page_custom_head' ) );
		add_action( 'register_form', 	array( $this, 'register_form_customize' ) );


		// Hook to login_headerurl
		if ( ! empty( $this->options['logincust_logo_link'] ) ) {
			add_filter( 'login_headerurl', array( $this, 'logincust_login_logo_url' ), 99 );
		}

		/**
		 * Change login page title
		 * @since 2.1.4
		 */
		if ( ! empty( $this->options['logincust_login_title'] ) ) {
			add_filter( 'login_title',	array( $this, 'logincust_login_page_title' ), 99 );
		}

		/**
		 * Compare WP version: login_headertitle was deprecated in WordPress 5.2
		 *
		 * @since 2.1.0
		 *
		 **/
		if ( version_compare( $GLOBALS['wp_version'], '5.2', '<' ) ) {
			add_filter( 'login_headertitle', array( $this, 'logincust_login_logo_url_title' ) );
		} else {
			add_filter( 'login_headertext', array( $this, 'logincust_login_logo_url_title' ) );
		}


		// Hook to register and login_link_separator
		if ( ! is_customize_preview() ) {
			$this->hide_login_links();
		}

	}

	/**
	 * Hide the register / lost password links based on the customizer options.
	 *
	 * @since 2.6.0
	 * @return void
	 */
	private function hide_login_links() {

		if ( $this->is_register_link_hidden() ) {
			add_filter( 'register', array( $this, 'logincust_no_register_link' ) );
		}
		if ( $this->is_lost_password_hidden() ) {
			// WP 6.1+. Older versions fall back to the CSS rule in Custom_Code.php.
			add_filter( 'lost_password_html_link', array( $this, 'logincust_no_register_link' ) );
		}
		if ( $this->is_register_link_hidden() || $this->is_lost_password_hidden() ) {
			add_filter( 'login_link_separator', array( $this, 'logincust_login_link_separator' ) );
		}
	}

	/**
	 * Whether "Disable Register Link" is on.
	 *
	 * @since 2.6.0
	 * @return bool
	 */
	private function is_register_link_hidden() {
		return ! empty( $this->options['logincust_field_register_link'] ) && 1 === (int) $this->options['logincust_field_register_link'];
	}

	/**
	 * Whether "Disable Lost Password" is on.
	 *
	 * @since 2.6.0
	 * @return bool
	 */
	private function is_lost_password_hidden() {
		return ! empty( $this->options['logincust_field_lost_password'] ) && 1 === (int) $this->options['logincust_field_lost_password'];
	}

	/**
	 * Remove the "|" separator only on screens where it sits next to a hidden link.
	 *
	 * wp-login.php nav links per screen:
	 * - login:                                  Register | Lost your password?
	 * - register:                               Log in | Lost your password?
	 * - lostpassword, retrievepassword, rp, resetpass: Log in | Register
	 *
	 * @since 2.6.0
	 * @param string $separator Separator between login form navigation links.
	 * @return string
	 */
	public function logincust_login_link_separator( $separator ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only screen detection, same as wp-login.php.
		$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login';
		// wp-login.php treats any request with a reset key as the reset password screen.
		if ( isset( $_GET['key'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$action = 'resetpass';
		}

		if ( 'register' === $action ) {
			$hide = $this->is_lost_password_hidden();
		} elseif ( in_array( $action, array( 'lostpassword', 'retrievepassword', 'rp', 'resetpass' ), true ) ) {
			$hide = $this->is_register_link_hidden();
		} else {
			$hide = $this->is_register_link_hidden() || $this->is_lost_password_hidden();
		}

		return $hide ? '' : $separator;
	}


	/**
	 * Change login logo title attribute
	 *
	 * @since 2.0.0
	 *
	 */
	public function logincust_login_logo_url_title() {
		// Return blog title
		return get_bloginfo( 'name', 'display' );
	}


	/**
	 * Change login logo URL
	 *
	 * @since 2.0.0
	 *
	 */

	public function logincust_login_logo_url() {
		// Return logo link option
		$options = get_option( 'login_customizer_options' );

		return $options['logincust_logo_link'];
	}

	/**
	 * Change login page title
	 * @since 2.1.4
	 */

	public function logincust_login_page_title() {

		// Return logo link option
		$logincust_setting 	= get_option( 'login_customizer_options' );

		return isset( $logincust_setting['logincust_login_title'] ) ? $logincust_setting['logincust_login_title'] : '';
	}



	/**
	 * Change Label of the Username from login Form.
	 *
	 * @param  [string] $translated_text
	 * @param  [string] $text
	 * @param  [string] $domain
	 * @return string
	 *
	 * @since 2.2.0
	 * @version 2.2.0
	 *
	 */
	public function change_username_label( $translated_text, $text, $domain ){

		$logincust_setting = get_option( 'logincust_setting' );

		// If the option does not exist or this is not the targeted string, return the text unchanged.
		if ( ! $logincust_setting || 'Username or Email Address' !== $text ) {
			return $translated_text;
		}

		$login_order = isset( $logincust_setting['login_order'] ) ? $logincust_setting['login_order'] : '';

		// Keep the default label when no custom login order is set.
		if ( '' == $login_order || 'default' == $login_order ) {
			return $translated_text;
		}

		if ( 'username' == $login_order ) {
			$label = __( 'Username', 'login-customizer' );
		} elseif ( 'email' == $login_order ) {
			$label = __( 'Email Address', 'login-customizer' );
		} else {
			$label = __( 'Username or Email Address', 'login-customizer' );
		}

		return esc_html( $label );
	}


	/**
	 * Remove register link
	 */
	public function logincust_no_register_link( $url ) {
		return '';
	}


	/**
	 * logincust_always_checked_rememberme
	 *
	* @since 2.2.0
	* @version 2.0.0

	* @return void
	*/
	public function logincust_always_checked_rememberme() {
		echo "<script>(function(){var r=document.getElementById('rememberme');if(r){r.checked=true;}})();</script>";
	}


	/**
	 * Manage the Login Head
	*
	* @since 2.0.0
	* @version 2.6.0
	* * * * * * * * * * * */
	public function login_page_custom_head() {

		$uname = isset( $this->options['logincust_uname_email_login'] ) ? $this->options['logincust_uname_email_login'] : '';
		$pass  = isset( $this->options['logincust_pass_reg_login'] ) ? $this->options['logincust_pass_reg_login'] : '';

		$placeholders = array(
			'user_login' => $uname,
			'user_pass'  => $pass,
			'pass1'      => $pass, // Reset password form.
		);

		// The register form has its own Username placeholder (see register_form_customize()).
		if ( isset( $GLOBALS['action'] ) && 'register' === $GLOBALS['action'] ) {
			unset( $placeholders['user_login'] );
		}

		// Only touch fields whose placeholder option is set, so placeholders added by themes/plugins are kept.
		$this->print_placeholder_script( $placeholders );

		do_action( 'logincust_header_menu' );

	}

	/**
	 * Manage the Registration form
	*
	* @since 2.6.0
	* @version 2.6.0
	* * * * * * * * * * * */
	public function register_form_customize() {

		$uname        = isset( $this->options['logincust_uname_register'] ) ? $this->options['logincust_uname_register'] : '';
		$email        = isset( $this->options['logincust_email_reg'] ) ? $this->options['logincust_email_reg'] : '';
		$pass         = isset( $this->options['logincust_pass_reg_login'] ) ? $this->options['logincust_pass_reg_login'] : '';
		$confirm_pass = isset( $this->options['logincust_reg_confirm_pass'] ) ? $this->options['logincust_reg_confirm_pass'] : '';

		$this->print_placeholder_script(
			array(
				'user_login'           => $uname,
				'user_email'           => $email,
				'logincust-reg-pass'   => $pass,
				'logincust-reg-pass-2' => $confirm_pass,
			)
		);
	}

	/**
	 * Print an inline script that sets placeholders on login form fields.
	 *
	 * Fields with an empty placeholder option are skipped, and nothing is printed
	 * when every option is empty, so existing placeholders are never cleared.
	 *
	 * @since 2.6.0
	 *
	 * @param array $placeholders Field ID => placeholder text.
	 * @return void
	 */
	private function print_placeholder_script( $placeholders ) {

		$placeholders = array_filter( array_map( 'strval', $placeholders ), 'strlen' );

		if ( empty( $placeholders ) ) {
			return;
		}
		?>
		<script>
			document.addEventListener("DOMContentLoaded", function() {
				var placeholders = <?php echo wp_json_encode( $placeholders ); ?>;
				Object.keys(placeholders).forEach(function(id) {
					var field = document.getElementById(id);
					if (field) {
						field.setAttribute("placeholder", placeholders[id]);
					}
				});
			});
		</script>
		<?php
	}

}
