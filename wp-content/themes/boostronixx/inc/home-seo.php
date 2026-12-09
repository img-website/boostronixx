<?php
/**
 * Head tags from the Dec 2026 technical SEO brief.
 *
 * - og:locale is en_IN site-wide (the business and its audience are in India).
 * - Pages drop article:publisher and article:modified_time (a page is not an
 *   article; blog posts keep them). Site-wide since the SEO page doc, Dec 2026.
 * - The home page gets og:image:alt / twitter:image:alt.
 *
 * Titles, descriptions and the social image themselves live in Yoast's fields
 * on the home page (written once by bx_home_v2_migrate(), editable in wp-admin).
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Alt text for the home page's social image. */
define( 'BX_HOME_OG_ALT', 'BoostronixX – Digital Marketing Agency in Jaipur' );

/** File name of the home page's social image in the Media Library. */
define( 'BX_HOME_OG_FILE', 'boostronixx-ai-powered-marketing-growth-solutions-jaipur.jpg' );

add_filter( 'wpseo_og_locale', 'bx_og_locale_india' );
/**
 * Open Graph locale for India.
 *
 * @return string
 */
function bx_og_locale_india() {
	return 'en_IN';
}

add_filter( 'wpseo_frontend_presenter_classes', 'bx_home_drop_article_presenters' );
/**
 * Remove the article:publisher / article:modified_time Open Graph tags
 * everywhere except blog posts.
 *
 * @param array $classes Yoast presenter class names.
 * @return array
 */
function bx_home_drop_article_presenters( $classes ) {
	if ( ! is_array( $classes ) || is_singular( 'post' ) ) {
		return $classes;
	}
	$drop = array(
		'Yoast\WP\SEO\Presenters\Open_Graph\Article_Publisher_Presenter',
		'Yoast\WP\SEO\Presenters\Open_Graph\Article_Modified_Time_Presenter',
	);
	return array_values( array_diff( $classes, $drop ) );
}

add_action( 'wpseo_head', 'bx_home_image_alt_tags', 40 );
/**
 * og:image:alt and twitter:image:alt on the home page.
 */
function bx_home_image_alt_tags() {
	if ( ! is_front_page() ) {
		return;
	}
	printf( '<meta property="og:image:alt" content="%s" />' . "\n", esc_attr( BX_HOME_OG_ALT ) );
	printf( '<meta name="twitter:image:alt" content="%s" />' . "\n", esc_attr( BX_HOME_OG_ALT ) );
}

/**
 * Attachment ID of the home social image (by file name), or 0.
 *
 * @return int
 */
function bx_home_og_attachment_id() {
	$ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'     => '_wp_attached_file',
					'value'   => BX_HOME_OG_FILE,
					'compare' => 'LIKE',
				),
			),
		)
	);
	return $ids ? (int) $ids[0] : 0;
}
