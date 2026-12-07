<?php
/**
 * Page cache (LiteSpeed Cache plugin) integration.
 *
 * The page cache keeps whole pages for visitors who are not logged in. Two
 * things depend on that setup:
 *
 * - The lead forms carry a WordPress nonce (project-core, action bx_lead) in
 *   the page HTML. A nonce stays valid for at least 12 hours, so the cache
 *   lifetime for public pages and the front page is set to 10 hours
 *   (LiteSpeed Cache → Cache → TTL). Do not raise it above 12 hours.
 * - Site-wide settings live in the ACF "Site Settings" options page, which the
 *   cache plugin does not watch. Purge every cached page when those settings
 *   are saved or when maintenance mode is switched from the admin bar.
 *
 * The litespeed_purge_all action does nothing when the plugin is inactive.
 *
 * @package boostronixx
 */

defined( 'ABSPATH' ) || exit;

add_action( 'acf/save_post', 'bx_cache_purge_on_options_save', 20 );
/**
 * Purge the page cache after an ACF options page is saved.
 *
 * @param int|string $post_id ACF post ID; options pages use 'options' or 'option'.
 */
function bx_cache_purge_on_options_save( $post_id ) {
	if ( in_array( $post_id, array( 'options', 'option' ), true ) ) {
		do_action( 'litespeed_purge_all' );
	}
}

add_action( 'update_option_options_maintenance_enabled', 'bx_cache_purge_all' );
add_action( 'update_option_options_maintenance_scope', 'bx_cache_purge_all' );
/**
 * Purge the page cache, so visitors stop getting pages cached before a
 * maintenance switch from the admin bar.
 */
function bx_cache_purge_all() {
	do_action( 'litespeed_purge_all' );
}
