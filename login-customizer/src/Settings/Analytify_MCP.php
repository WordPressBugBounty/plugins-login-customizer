<?php
/**
 * Analytify MCP promotion: settings sidebar card, admin notice and admin submenu.
 *
 * @package         LoginCustomizer
 * @author          WPBrigade
 * @copyright       Copyright (c) 2021, WPBrigade
 * @link            https://loginpress.pro/
 * @license         https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 */

namespace LoginCustomizer\Settings;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/wpbrigade-analytify-mcp-coordinator.php';

// Analytify MCP notice: one plugin shows it (see wpbrigade-analytify-mcp-coordinator.php).
add_filter(
	'wpbrigade_analytify_mcp_notice_candidates',
	function ( $candidates ) {
		$candidates['login-customizer'] = array(
			'priority'     => 50,
			'dismiss_meta' => 'logincust_mcp_notice_dismissed',
		);
		return $candidates;
	}
);

/**
 * Class Analytify_MCP.
 *
 * Keep this file PHP 5.6 compatible.
 */
class Analytify_MCP {

	/**
	 * Destination of every MCP promotional link.
	 *
	 * @var string
	 */
	const BASE_URL = 'https://analytify.io/mcp/';

	/**
	 * Query argument that triggers the notice dismissal.
	 *
	 * @var string
	 */
	const DISMISS_ARG = 'logincust_mcp_notice_dismiss';

	/**
	 * Nonce action of the notice dismissal.
	 *
	 * @var string
	 */
	const DISMISS_NONCE = 'logincust-mcp-notice';

	/**
	 * User meta key storing the notice dismissal time.
	 *
	 * @var string
	 */
	const DISMISS_META = 'logincust_mcp_notice_dismissed';

	/**
	 * Slug of the plugin's main settings page.
	 *
	 * @var string
	 */
	const PAGE_SLUG = 'login-customizer';

	/**
	 * Register the hooks.
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'handle_dismiss' ), 5 );
		add_action( 'wp_ajax_' . self::DISMISS_ARG, array( $this, 'ajax_dismiss' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'current_screen', array( $this, 'maybe_show_everywhere' ) );
	}

	/**
	 * Build the Analytify MCP landing page URL.
	 *
	 * @param string $medium The utm_medium value (sidebar, notice or submenu).
	 * @return string Unescaped URL.
	 */
	public static function url( $medium ) {
		return add_query_arg(
			array(
				'utm_source'   => 'login-customizer-lite',
				'utm_medium'   => $medium,
				'utm_campaign' => 'mcp-pro-upgrade',
			),
			self::BASE_URL
		);
	}

	/**
	 * Base URL of the MCP images.
	 *
	 * @return string
	 */
	public static function images_url() {
		return LOGINCUST_FREE_URL . 'Settings/Assets/images/mcp/';
	}

	/**
	 * Example prompts shown in the sidebar card and in the notice.
	 *
	 * @return array List of arrays with the keys `q` (question) and `a` (answer).
	 */
	public static function prompts() {
		return array(
			array(
				'q' => __( 'Which pages lost traffic this week?', 'login-customizer' ),
				'a' => __( 'Example: 3 pages dropped, mostly from Google organic. Biggest fall is on your pricing page.', 'login-customizer' ),
			),
			array(
				'q' => __( 'Where do my buyers come from?', 'login-customizer' ),
				'a' => __( 'Example: Organic search brings the most purchases, followed by email.', 'login-customizer' ),
			),
			array(
				'q' => __( 'Which posts gained the most views?', 'login-customizer' ),
				'a' => __( 'Example: Your top post this month more than doubled its views.', 'login-customizer' ),
			),
			array(
				'q' => __( 'How did my site do in the last 7 days?', 'login-customizer' ),
				'a' => __( 'Example: Visits are up, most new readers came from Google, and mobile grew fastest.', 'login-customizer' ),
			),
		);
	}

	/**
	 * Whether the current user has dismissed the notice.
	 *
	 * @return bool
	 */
	public static function notice_dismissed() {
		return (bool) get_user_meta( get_current_user_id(), self::DISMISS_META, true );
	}

	/**
	 * Whether the notice should be displayed to the current user.
	 *
	 * @return bool
	 */
	public static function show_notice() {
		return current_user_can( 'manage_options' )
			&& ! self::notice_dismissed()
			&& 'login-customizer' === \wpbrigade_analytify_mcp_notice_owner();
	}

	/**
	 * Nonce protected URL that dismisses the notice for the current user and returns to
	 * the current page. The notice script saves the dismissal with Ajax instead, when it can.
	 *
	 * @return string Unescaped URL.
	 */
	public static function dismiss_url() {
		return wp_nonce_url( add_query_arg( self::DISMISS_ARG, '1' ), self::DISMISS_NONCE );
	}

	/**
	 * Dismiss the notice for the current user.
	 *
	 * @return void
	 */
	public function handle_dismiss() {
		if ( ! isset( $_GET[ self::DISMISS_ARG ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Verified below.
			return;
		}

		check_admin_referer( self::DISMISS_NONCE );

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		update_user_meta( get_current_user_id(), self::DISMISS_META, time() );

		wp_safe_redirect( remove_query_arg( array( self::DISMISS_ARG, '_wpnonce' ) ) );
		exit;
	}

	/**
	 * Dismiss the notice for the current user (Ajax, from the × of the notice).
	 *
	 * @return void
	 */
	public function ajax_dismiss() {
		check_ajax_referer( self::DISMISS_NONCE );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}

		update_user_meta( get_current_user_id(), self::DISMISS_META, time() );

		wp_send_json_success();
	}

	/**
	 * Show the notice at the top of every other admin page as well.
	 *
	 * Runs once per admin page, before anything is enqueued or printed. Nothing more is
	 * hooked, enqueued or printed unless Login Customizer is the plugin that shows the
	 * notice (see wpbrigade-analytify-mcp-coordinator.php) and the user has not dismissed it.
	 *
	 * @param \WP_Screen $screen Current admin screen.
	 * @return void
	 */
	public function maybe_show_everywhere( $screen ) {
		if ( ! self::show_on_screen( $screen ) ) {
			return;
		}

		// First among the admin notices, below Screen Options. Screens that strip admin_notices
		// (SSB, for one) still get it: the last in_admin_header callback prints it there instead.
		add_action( 'admin_notices', array( __CLASS__, 'render_global_notice' ), 1 );
		add_action(
			'in_admin_header',
			static function () {
				if ( ! has_action( 'admin_notices', array( __CLASS__, 'render_global_notice' ) ) ) {
					call_user_func( array( __CLASS__, 'render_global_notice' ) );
				}
			},
			PHP_INT_MAX
		);
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_notice_assets' ) );
	}

	/**
	 * Whether the site-wide copy of the notice belongs on this screen.
	 *
	 * @param \WP_Screen $screen Current admin screen.
	 * @return bool
	 */
	private static function show_on_screen( $screen ) {
		if ( ! $screen instanceof \WP_Screen || is_network_admin() || is_user_admin() || ( defined( 'IFRAME_REQUEST' ) && IFRAME_REQUEST ) ) {
			return false;
		}

		// The settings page prints its own copy below the header; the block editor has no room for it.
		if ( 'toplevel_page_' . self::PAGE_SLUG === $screen->id || $screen->is_block_editor() || ( function_exists( 'wpbrigade_analytify_mcp_notice_skip_page' ) && wpbrigade_analytify_mcp_notice_skip_page() ) ) {
			return false;
		}

		return self::show_notice();
	}

	/**
	 * Notice styles and script.
	 *
	 * @return void
	 */
	public static function enqueue_notice_assets() {
		wp_enqueue_style( 'logincust_analytify_mcp_notice', plugins_url( '/Assets/CSS/analytify-mcp-notice.css', __FILE__ ), array(), LOGINCUST_FREE_VERSION );
		wp_enqueue_script( 'logincust_analytify_mcp_notice', plugins_url( '/Assets/JS/analytify-mcp-notice.js', __FILE__ ), array(), LOGINCUST_FREE_VERSION, true );
	}

	/**
	 * Notice printed at the top of every other admin page, below the admin bar.
	 *
	 * @return void
	 */
	public static function render_global_notice() {
		echo '<div class="logincust-mcp-notice-global" data-mcp-notice-box="logincust">';
		self::render_notice();
		echo '</div>';
	}

	/**
	 * Enqueue the card animation (and the notice styles and script, when it shows) on the settings
	 * page, and the submenu new-tab script on every admin page.
	 *
	 * @param string $hook The current admin page hook.
	 * @return void
	 */
	public function enqueue( $hook ) {
		if ( current_user_can( 'manage_options' ) ) {
			wp_add_inline_script( 'common', $this->menu_script() );
		}

		if ( 'toplevel_page_' . self::PAGE_SLUG !== $hook ) {
			return;
		}

		wp_enqueue_script( 'logincust_analytify_mcp', plugins_url( '/Assets/JS/analytify-mcp.js', __FILE__ ), array(), LOGINCUST_FREE_VERSION, true );

		if ( self::show_notice() ) {
			self::enqueue_notice_assets();
		}
	}

	/**
	 * Inline script opening the Analytify MCP submenu link in a new tab.
	 *
	 * @return string
	 */
	public function menu_script() {
		return "(function(){var run=function(){Array.prototype.forEach.call(document.querySelectorAll('#toplevel_page_login-customizer a[href^=\"https://analytify.io/mcp/\"]'),function(a){a.target='_blank';a.rel='noopener noreferrer';});};if('loading'===document.readyState){document.addEventListener('DOMContentLoaded',run);}else{run();}})();";
	}

	/**
	 * Label of the admin submenu item, including the "New" tag.
	 *
	 * @return string HTML.
	 */
	public static function menu_label() {
		return esc_html__( 'Analytify MCP', 'login-customizer' ) . '<sup class="logincust-mcp-new-tag">' . esc_html__( 'New', 'login-customizer' ) . '</sup>';
	}

	/**
	 * Badge CSS of the admin submenu item.
	 *
	 * @return string
	 */
	public static function menu_css() {
		return '#toplevel_page_login-customizer .logincust-mcp-new-tag{position:relative;display:inline-block;margin-inline-start:4px;padding:3px 4px;border-radius:2px;background:#E33B3B;color:#fff;font-size:10px;font-weight:600;line-height:9px;text-align:center;vertical-align:middle;overflow:hidden}#toplevel_page_login-customizer .logincust-mcp-new-tag::before{content:"";position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(120deg,rgba(255,255,255,.4),rgba(255,255,255,0));transform:skewX(-25deg);animation:logincust-mcp-shine 1.5s infinite}@keyframes logincust-mcp-shine{0%{left:-100%}50%{left:50%}100%{left:100%}}@media (prefers-reduced-motion:reduce){#toplevel_page_login-customizer .logincust-mcp-new-tag::before{animation:none}}';
	}

	/**
	 * Logo with the "MCP" corner badge.
	 *
	 * @return void
	 */
	private static function render_logo() {
		?>
		<span class="logincust-mcp-logo">
			<img src="<?php echo esc_url( self::images_url() . 'analytify-icon.svg' ); ?>" width="34" height="34" alt="<?php esc_attr_e( 'Analytify', 'login-customizer' ); ?>">
			<span class="logincust-mcp-logo__badge" aria-hidden="true"><?php echo esc_html( 'MCP' ); ?></span>
		</span>
		<?php
	}

	/**
	 * The AI-app icons (one image).
	 *
	 * @param string $label Accessible label of the group.
	 * @return void
	 */
	private static function render_apps( $label ) {
		echo '<span class="logincust-mcp-apps" role="img" aria-label="' . esc_attr( $label ) . '">';
		echo '<img src="' . esc_url( self::images_url() . 'mcp-ai-models.png' ) . '" width="61" height="25" alt="" decoding="async">';
		echo '</span>';
	}

	/**
	 * Visually hidden "opens in a new tab" text.
	 *
	 * @return void
	 */
	private static function render_new_tab_text() {
		echo '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'login-customizer' ) . '</span>';
	}

	/**
	 * Arrow icon.
	 *
	 * @return void
	 */
	private static function render_arrow() {
		echo '<svg width="14" height="13.1" viewBox="0 0 9.3 8.72" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M5.38423 0.417969L7.75308 2.77566C8.49996 3.52254 8.86782 3.89041 8.86782 4.35303C8.86782 4.81565 8.49996 5.18909 7.75308 5.9304L5.38981 8.29924M0.41803 4.3586H8.68946" stroke="currentColor" stroke-width="0.836061" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	}

	/**
	 * Settings sidebar card.
	 *
	 * @return void
	 */
	public static function render_sidebar_card() {
		$prompts = self::prompts();
		?>
		<div class="logincust-mcp-card" data-logincust-mcp-card>
			<div class="logincust-mcp-card__header">
				<?php self::render_logo(); ?>
				<h3 class="logincust-mcp-card__title"><?php esc_html_e( 'Analytify MCP', 'login-customizer' ); ?></h3>
				<span class="logincust-mcp-card__new"><?php esc_html_e( 'NEW', 'login-customizer' ); ?></span>
			</div>
			<p class="logincust-mcp-card__headline"><?php esc_html_e( 'Ask your Google Analytics anything, in plain English.', 'login-customizer' ); ?></p>
			<div class="logincust-mcp-chat">
				<div class="logincust-mcp-chat__row logincust-mcp-chat__row--q">
					<?php foreach ( $prompts as $prompt ) : ?>
						<span class="logincust-mcp-chat__q logincust-mcp-chat__ph" aria-hidden="true" data-mcp-q><?php echo esc_html( $prompt['q'] ); ?><span class="logincust-mcp-chat__caret">|</span></span>
					<?php endforeach; ?>
					<span class="logincust-mcp-chat__q logincust-mcp-chat__live"><span data-mcp-q-text><?php echo esc_html( $prompts[0]['q'] ); ?></span><span class="logincust-mcp-chat__caret" aria-hidden="true" data-mcp-caret>|</span></span>
				</div>
				<div class="logincust-mcp-chat__row logincust-mcp-chat__row--a">
					<?php foreach ( $prompts as $prompt ) : ?>
						<span class="logincust-mcp-chat__a logincust-mcp-chat__ph" aria-hidden="true" data-mcp-a><?php echo esc_html( $prompt['a'] ); ?></span>
					<?php endforeach; ?>
					<span class="logincust-mcp-chat__dots logincust-mcp-chat__live" role="img" aria-label="<?php esc_attr_e( 'Analytify MCP is answering', 'login-customizer' ); ?>" data-mcp-dots hidden><span></span><span></span><span></span></span>
					<span class="logincust-mcp-chat__a logincust-mcp-chat__live" data-mcp-a-text><?php echo esc_html( $prompts[0]['a'] ); ?></span>
				</div>
			</div>
			<div class="logincust-mcp-card__note">
				<?php self::render_apps( __( 'Claude, ChatGPT and other AI apps', 'login-customizer' ) ); ?>
				<span class="logincust-mcp-card__note-text"><?php esc_html_e( 'Works with all top AI models · Nothing to install', 'login-customizer' ); ?></span>
			</div>
			<a class="logincust-mcp-card__cta" href="<?php echo esc_url( self::url( 'sidebar' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See What You Can Ask', 'login-customizer' ); ?><?php self::render_new_tab_text(); ?></a>
			<span class="logincust-mcp-card__price"><?php esc_html_e( 'Pro from $8.25/mo, billed yearly', 'login-customizer' ); ?></span>
		</div>
		<?php
	}

	/**
	 * Dismissible notice: below the settings page header, and at the top of every other admin page.
	 *
	 * @return void
	 */
	public static function render_notice() {
		if ( ! self::show_notice() ) {
			return;
		}

		$prompts = self::prompts();
		?>
		<div class="logincust-mcp-notice-box" data-mcp-notice-box="logincust">
			<section class="logincust-mcp-notice" aria-label="<?php esc_attr_e( 'Analytify MCP announcement', 'login-customizer' ); ?>" data-logincust-mcp-notice data-mcp-dismiss-action="<?php echo esc_attr( self::DISMISS_ARG ); ?>">
				<?php self::render_logo(); ?>
				<p class="logincust-mcp-notice__text">
					<span class="logincust-mcp-notice__pill"><?php esc_html_e( 'NEW', 'login-customizer' ); ?></span><strong><?php esc_html_e( 'Analytify MCP', 'login-customizer' ); ?></strong><span class="logincust-mcp-notice__divider" aria-hidden="true"></span><span class="logincust-mcp-notice__tagline"><?php esc_html_e( 'Just Ask Your Google Analytics:', 'login-customizer' ); ?></span>
				</p>
				<span class="logincust-mcp-notice__field" aria-hidden="true">
					<span class="logincust-mcp-notice__typed"><span data-mcp-typed><?php echo esc_html( $prompts[0]['q'] ); ?></span><span class="logincust-mcp-notice__caret" data-mcp-caret>&#9613;</span></span>
					<?php foreach ( $prompts as $prompt ) : ?>
						<span class="logincust-mcp-notice__prompt" data-mcp-prompt><?php echo esc_html( $prompt['q'] ); ?></span>
					<?php endforeach; ?>
					<span class="logincust-mcp-notice__send"><?php self::render_arrow(); ?></span>
				</span>
				<span class="screen-reader-text"><?php esc_html_e( 'Example question: Which pages lost traffic this week?', 'login-customizer' ); ?></span>
				<span class="logincust-mcp-notice__apps">
					<?php self::render_apps( __( 'Works with Claude, ChatGPT and other AI apps', 'login-customizer' ) ); ?>
					<span class="logincust-mcp-notice__apps-text"><?php esc_html_e( 'In Your AI App', 'login-customizer' ); ?></span>
				</span>
				<a class="logincust-mcp-notice__link" href="<?php echo esc_url( self::url( 'notice' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See How It Works', 'login-customizer' ); ?><?php self::render_new_tab_text(); ?><?php self::render_arrow(); ?></a>
				<a class="logincust-mcp-notice__dismiss" href="<?php echo esc_url( self::dismiss_url() ); ?>" aria-label="<?php esc_attr_e( 'Dismiss Analytify MCP notice', 'login-customizer' ); ?>"><span aria-hidden="true">&times;</span></a>
			</section>
		</div>
		<?php
	}
}
