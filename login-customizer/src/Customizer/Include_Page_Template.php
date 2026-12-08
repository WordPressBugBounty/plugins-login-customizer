<?php
/**
* Including Login template as a page template.
*
* @package 	    LoginCustomizer
* @author 			WPBrigade
* @copyright 		Copyright (c) 2021, WPBrigade
* @link 			https://loginpress.pro/
* @license			https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
* @since 2.2.0
* @version 2.2.0
*
*/
defined( 'ABSPATH' ) || exit;

class LoginCustomizerTemplate {

	/**
	 * A reference to an instance of this class.
	 */
	private static $instance;

	/**
	 * The array of templates that this plugin tracks.
	 */
	protected $templates;

	/**
	 * Returns an instance of this class.
	 */
	public static function get_instance() {

		if ( null == self::$instance ) {
			self::$instance = new LoginCustomizerTemplate();
		}

		return self::$instance;

	}

	/**
	 * Initializes the plugin by setting filters and administration functions.
	 */
	private function __construct() {

		$this->templates = array();

		// Add a filter to the attributes metabox to inject template into the cache.
		if ( version_compare( floatval( get_bloginfo( 'version' ) ), '4.7', '<' ) ) {

			// 4.6 and older
			add_filter( 'page_attributes_dropdown_pages_args', array( $this, 'register_project_templates' ) );

		} else {

			// Add a filter to the wp 4.7 version attributes metabox
			add_filter( 'theme_page_templates', array( $this, 'add_new_template' ) );

		}

		// Add a filter to the save post to inject out template into the page cache
		add_filter( 'wp_insert_post_data', array( $this, 'register_project_templates' ) );

		// Add a filter to the template include to determine if the page has our
		// template assigned and return it's path
		add_filter( 'template_include', array( $this, 'view_project_template') );


		add_action( 'init', array( $this, 'login_customizer_temp_init') );

		// Keep the Login Customizer page out of front-end navigation menus.
		add_filter( 'wp_nav_menu_objects', array( $this, 'logincust_exclude_customizer_page_from_menus' ), 10, 2 );
		add_filter( 'wp_list_pages_excludes', array( $this, 'logincust_exclude_customizer_page_from_list_pages' ) );
		// Only filter get_pages() while the core/page-list block renders, not for every front-end caller.
		add_filter( 'register_block_type_args', array( $this, 'logincust_wrap_page_list_render_callback' ), 10, 2 );
		add_filter( 'render_block_core/navigation-link', array( $this, 'logincust_exclude_customizer_page_from_nav_block' ), 10, 2 );
	}

	/**
	 * Wrap the core/page-list block render callback so the Login Customizer page
	 * is removed from get_pages() only while that block is rendering.
	 *
	 * @since 2.6.0
	 *
	 * @param array  $args       Block type arguments.
	 * @param string $block_type Block type name.
	 * @return array
	 */
	public function logincust_wrap_page_list_render_callback( $args, $block_type ) {

		if ( 'core/page-list' !== $block_type || empty( $args['render_callback'] ) || ! is_callable( $args['render_callback'] ) ) {
			return $args;
		}

		$render_callback = $args['render_callback'];
		$filter          = array( $this, 'logincust_exclude_customizer_page_from_get_pages' );

		$args['render_callback'] = function () use ( $render_callback, $filter ) {
			add_filter( 'get_pages', $filter );
			try {
				return call_user_func_array( $render_callback, func_get_args() );
			} finally {
				remove_filter( 'get_pages', $filter );
			}
		};

		return $args;
	}

	/**
	 * Adds our template to the page dropdown for v4.7+
	 *
	 * @since 2.1.0
	 * @version 2.3.2
	 */
	public function add_new_template( $posts_templates ) {
		$page            = get_page_by_path( 'login-customizer' );
		$admin_page      = isset( $_GET['post'] ) && $page->ID == sanitize_text_field( $_GET['post'] );
		$customizer_page = isset( $_GET['autofocus[panel]'] ) && 'logincust_panel' == sanitize_text_field( $_GET['autofocus[panel]'] );

		if ( $admin_page || $customizer_page ) {
			$posts_templates = array_merge( $posts_templates, $this->templates );
		}

		return $posts_templates;
	}

	/**
	 * init callback
	 * Used to initialize the login customizer template
	 *
	 * @since 2.5.2
	 */
	public function login_customizer_temp_init() {
		// Add your templates to this array.
		$this->templates = array( 'template-login-customizer.php' => __( 'Login Customizer Template', 'login-customizer' ), );
	}

	/**
	 * Adds our template to the pages cache in order to trick WordPress
	 * into thinking the template file exists where it doesn't really exist.
	 */
	public function register_project_templates( $atts ) {

		// Create the key used for the themes cache
		$cache_key = 'page_templates-' . md5( get_theme_root() . '/' . get_stylesheet() );

		// Retrieve the cache list.
		// If it doesn't exist, or it's empty prepare an array
		$templates = wp_get_theme()->get_page_templates();
		if ( empty( $templates ) ) {
			$templates = array();
		}

		// New cache, therefore remove the old one
		wp_cache_delete( $cache_key, 'themes' );

		// Now add our template to the list of templates by merging our templates
		// with the existing templates array from the cache.
		$templates = array_merge( $templates, $this->templates );

		// Add the modified cache to allow WordPress to pick it up for listing
		// available templates
		wp_cache_add( $cache_key, $templates, 'themes', 1800 );

		return $atts;

	}

	/**
	 * Checks if the template is assigned to the page
	 */
	public function view_project_template( $template ) {

		// Only apply the template on a single page view (not on search, archives, etc.).
		if ( ! is_page() ) {
			return $template;
		}

		// Use the queried page instead of the global post, which may be the first post of a loop.
		$post_id = get_queried_object_id();

		// Return template if there is no queried page
		if ( ! $post_id ) {
			return $template;
		}

		$page_template = get_post_meta( $post_id, '_wp_page_template', true );

		// Return default template if we don't have a custom one defined
		if ( ! is_string( $page_template ) || ! isset( $this->templates[ $page_template ] ) ) {
			return $template;
		}

		$file = plugin_dir_path( __FILE__ ) . $page_template;

		// Just to be safe, we check if the file exist first
		if ( file_exists( $file ) ) {
			return $file;
		}

		// Return template
		return $template;

	}

	/**
	 * Remove the Login Customizer page from front-end navigation menus.
	 *
	 * The page must stay published for the Customizer to work, but it should
	 * not appear as a navigable link for visitors. Themes that automatically
	 * add all pages to a menu would otherwise surface it.
	 *
	 * @since 2.6.0
	 *
	 * @param array  $sorted_menu_items The sorted menu items.
	 * @param object $args              The wp_nav_menu() arguments object.
	 * @return array Filtered menu items with the customizer page removed.
	 */
	public function logincust_exclude_customizer_page_from_menus( $sorted_menu_items, $args ) {

		$page_id = $this->logincust_get_customizer_page_id();

		if ( ! $page_id ) {
			return $sorted_menu_items;
		}

		foreach ( $sorted_menu_items as $key => $menu_item ) {
			// object_id is stored as a string, so cast before comparing.
			if ( isset( $menu_item->object, $menu_item->object_id ) && 'page' === $menu_item->object && (int) $menu_item->object_id === $page_id ) {
				unset( $sorted_menu_items[ $key ] );
			}
		}

		return array_values( $sorted_menu_items );
	}

	/**
	 * Exclude the Login Customizer page from wp_list_pages() / wp_page_menu()
	 * (classic themes' fallback menu when no menu is assigned).
	 *
	 * @since 2.6.0
	 *
	 * @param array $exclude_array Page IDs to exclude.
	 * @return array
	 */
	public function logincust_exclude_customizer_page_from_list_pages( $exclude_array ) {

		$page_id = $this->logincust_get_customizer_page_id();

		if ( $page_id ) {
			$exclude_array[] = $page_id;
		}

		return $exclude_array;
	}

	/**
	 * Remove the Login Customizer page from get_pages() results on the front end.
	 *
	 * Block themes render the core/page-list block (default header navigation)
	 * using get_pages(), which bypasses the menu filters. This filter is only
	 * attached while that block renders (see logincust_wrap_page_list_render_callback()).
	 *
	 * @since 2.6.0
	 *
	 * @param WP_Post[] $pages Pages returned by get_pages().
	 * @return WP_Post[]
	 */
	public function logincust_exclude_customizer_page_from_get_pages( $pages ) {

		if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_customize_preview() ) {
			return $pages;
		}

		$page_id = $this->logincust_get_customizer_page_id();

		if ( ! $page_id || empty( $pages ) ) {
			return $pages;
		}

		foreach ( $pages as $key => $page ) {
			if ( isset( $page->ID ) && (int) $page->ID === $page_id ) {
				unset( $pages[ $key ] );
			}
		}

		return array_values( $pages );
	}

	/**
	 * Hide a core/navigation-link block that points at the Login Customizer page.
	 *
	 * @since 2.6.0
	 *
	 * @param string $block_content Rendered block HTML.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	public function logincust_exclude_customizer_page_from_nav_block( $block_content, $block ) {

		$page_id = $this->logincust_get_customizer_page_id();

		if ( $page_id && ! empty( $block['attrs']['id'] ) && (int) $block['attrs']['id'] === $page_id ) {
			return '';
		}

		return $block_content;
	}

	/**
	 * Get the Login Customizer page ID.
	 *
	 * @since 2.6.0
	 *
	 * @return int
	 */
	private function logincust_get_customizer_page_id() {

		$options = get_option( 'login_customizer_settings', array() );

		return ! empty( $options['page'] ) ? (int) $options['page'] : 0;
	}

}

add_action( 'plugins_loaded', array( 'LoginCustomizerTemplate', 'get_instance' ) );
