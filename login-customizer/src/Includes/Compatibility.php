<?php

/**
 * Plugin Compatibility
 *
 * @package         LoginCustomizer\Includes
 * @author          WPBrigade
 * @copyright       Copyright (c) 2023, WPBrigade
 * @link            https://loginpress.pro/
 * @license         https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 */
namespace LoginCustomizer\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Compatibility {

	public function __construct() {
		$this->hooks();
	}

	/**
	 * The compatibility hooks
	 *
	 * @return void
	 */
	public function hooks() {
		// Mark the Login Customizer page as noindex.
		add_filter( 'wp_robots', array( $this, 'logincust_noindex_page' ) );

		// All in One SEO sitemap.
		add_filter( 'aioseo_sitemap_exclude_posts', array( $this, 'logincust_exclude_from_aioseo_sitemap' ), 10, 2 );

		// SEOPress sitemap.
		add_filter( 'seopress_sitemaps_single_query', array( $this, 'logincust_exclude_from_seopress_sitemap' ), 10, 2 );

		// The SEO Framework sitemap.
		add_filter( 'the_seo_framework_sitemap_exclude_ids', array( $this, 'logincust_exclude_from_tsf_sitemap' ), 10, 1 );

		// Squirrly SEO sitemap.
		add_action( 'sq_sitemap_xml_before_show', array( $this, 'logincust_exclude_from_squirrly_sitemap' ) );

		// Jetpack sitemap.
		add_filter( 'jetpack_sitemap_skip_post', array( $this, 'logincust_exclude_from_jetpack_sitemap' ), 10, 2 );

		if ( ! function_exists( 'is_plugin_active' ) && file_exists( ABSPATH . 'wp-admin/includes/plugin.php' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		if ( function_exists( 'is_plugin_active' ) ) {
			if ( is_plugin_active( 'wordpress-seo/wp-seo.php' ) ) {
				/**
				 * This filters the ID of the page/post which you want to remove from the sitemap XML.
				 *
				 * @since 2.3.2
				 *
				 * @documentation https://developer.yoast.com/features/xml-sitemaps/api/
				 */
				add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', array( $this, 'logincust_wpseo_exclude_from_sitemap' ), 10 );
			} else {
				add_filter( 'wp_sitemaps_posts_query_args', array( $this, 'logincust_exclude_from_sitemap' ), 10, 2 );
			}

			if ( is_plugin_active( 'seo-by-rank-math/rank-math.php' ) ) {
				add_filter( 'rank_math/sitemap/posts_to_exclude', array( $this, 'logincust_exclude_from_rankmath_sitemap' ), 10, 1 );
			}
		}
	}


	/**
	 * Callback function to exclude Login Customizer page from sitemap.
	 *
	 * @return bool Exclude page/s or post/s.
	 * @since 2.3.2
	 */
	public function logincust_exclude_from_sitemap( $args, $post_type ) {
		if ( 'page' !== $post_type ) {
			return $args;
		}

		$page = get_page_by_path( 'login-customizer' );
		if ( is_object( $page ) ) {

			$args['post__not_in'] = isset( $args['post__not_in'] ) ? $args['post__not_in'] : array();

			$args['post__not_in'][] = $page->ID;
		}
		return $args;
	}

	/**
	 * Callback function to exclude Login Customizer page from sitemap.
	 *
	 * @return bool Exclude page/s or post/s.
	 * @since 2.3.2
	 */
	public function logincust_wpseo_exclude_from_sitemap() {
		$page = get_page_by_path( 'login-customizer' );
		if ( is_object( $page ) ) {
			return array( $page->ID );
		}
	}

	/**
	 * Exclude Login Customizer page from Rank Math sitemap.
	 *
	 * @param  array $posts Array of post IDs.
	 * @return array        Array of post IDs.
	 * @since 2.5.3
	 */
	public function logincust_exclude_from_rankmath_sitemap( $posts ) {

		$page = get_page_by_path( 'login-customizer' );
		if ( is_object( $page ) ) {
			$posts[] = $page->ID;
		}
		return $posts;
	}
	/**
	 * Cached Login Customizer page ID.
	 *
	 * @since 2.6.0
	 * @var int|null
	 */
	private $page_id = null;

	/**
	 * Get the Login Customizer page ID.
	 *
	 * Uses the ID stored in the plugin settings and only falls back to a slug
	 * lookup when it isn't set. The result is cached for the request.
	 *
	 * @return int Page ID or 0 if the page doesn't exist.
	 * @since 2.6.0
	 */
	private function logincust_page_id() {
		if ( null === $this->page_id ) {
			$settings = get_option( 'login_customizer_settings', array() );

			if ( ! empty( $settings['page'] ) ) {
				$this->page_id = (int) $settings['page'];
			} else {
				$page          = get_page_by_path( 'login-customizer' );
				$this->page_id = is_object( $page ) ? (int) $page->ID : 0;
			}
		}

		return $this->page_id;
	}

	/**
	 * Add noindex to the Login Customizer page.
	 *
	 * @param  array $robots Associative array of robots directives.
	 * @return array         Robots directives.
	 * @since 2.6.0
	 */
	public function logincust_noindex_page( $robots ) {
		// Bail early on non-page views so no lookup runs on most front-end requests.
		if ( ! is_page() ) {
			return $robots;
		}

		$page_id = $this->logincust_page_id();
		if ( $page_id && is_page( $page_id ) ) {
			$robots['noindex'] = true;
		}
		return $robots;
	}

	/**
	 * Exclude Login Customizer page from All in One SEO sitemap.
	 *
	 * @param  array  $ids  Array of post IDs.
	 * @param  string $type Object type.
	 * @return array        Array of post IDs.
	 * @since 2.6.0
	 */
	public function logincust_exclude_from_aioseo_sitemap( $ids, $type = '' ) {
		$page_id = $this->logincust_page_id();
		if ( $page_id ) {
			$ids   = is_array( $ids ) ? $ids : array();
			$ids[] = $page_id;
		}
		return $ids;
	}

	/**
	 * Exclude Login Customizer page from SEOPress sitemap.
	 *
	 * @param  array  $args WP_Query arguments.
	 * @param  string $path Sitemap path.
	 * @return array        WP_Query arguments.
	 * @since 2.6.0
	 */
	public function logincust_exclude_from_seopress_sitemap( $args, $path = '' ) {
		$page_id = $this->logincust_page_id();
		if ( $page_id && is_array( $args ) ) {
			$args['post__not_in']   = isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array();
			$args['post__not_in'][] = $page_id;
		}
		return $args;
	}

	/**
	 * Exclude Login Customizer page from The SEO Framework sitemap.
	 *
	 * @param  array $ids Array of post IDs.
	 * @return array      Array of post IDs.
	 * @since 2.6.0
	 */
	public function logincust_exclude_from_tsf_sitemap( $ids ) {
		$page_id = $this->logincust_page_id();
		if ( $page_id ) {
			$ids   = is_array( $ids ) ? $ids : array();
			$ids[] = $page_id;
		}
		return $ids;
	}

	/**
	 * Exclude Login Customizer page from Squirrly SEO sitemap.
	 * Squirrly builds its sitemap query in the global $sq_query before showing it.
	 *
	 * @return void
	 * @since 2.6.0
	 */
	public function logincust_exclude_from_squirrly_sitemap() {
		global $sq_query;

		$page_id = $this->logincust_page_id();
		if ( $page_id && is_array( $sq_query ) && ! empty( $sq_query ) ) {
			$sq_query['post__not_in']   = isset( $sq_query['post__not_in'] ) ? (array) $sq_query['post__not_in'] : array();
			$sq_query['post__not_in'][] = $page_id;
		}
	}

	/**
	 * Exclude Login Customizer page from Jetpack sitemap.
	 *
	 * @param  bool    $skip Whether to skip the post.
	 * @param  WP_Post $post The post object.
	 * @return bool          Whether to skip the post.
	 * @since 2.6.0
	 */
	public function logincust_exclude_from_jetpack_sitemap( $skip, $post ) {
		if ( is_object( $post ) && isset( $post->ID ) && (int) $post->ID === $this->logincust_page_id() ) {
			return true;
		}
		return $skip;
	}
}
