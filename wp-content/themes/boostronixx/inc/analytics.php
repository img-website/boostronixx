<?php
/**
 * Google Analytics (added by Site Kit) loads after the page instead of during it.
 *
 * Site Kit prints the gtag.js library tag (handle google_gtagjs) followed by an
 * inline script that sets up dataLayer and runs the config commands. That
 * inline setup still runs straight away, so every command and event is queued
 * in dataLayer from the first moment. Only the library download is held back
 * until the visitor's first tap, scroll, mouse move or key press, or 4 seconds
 * after the page has loaded, whichever comes first. The library then sends
 * everything that was queued.
 *
 * Trade-off accepted by the site owner on 7 Dec 2026: visitors who leave within
 * about 4 seconds without touching the page are not counted. In return the
 * library's 150-200 ms of script work no longer competes with the page while
 * it loads.
 *
 * @package boostronixx
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'script_loader_tag', 'bx_delay_gtag_tag', 10, 2 );
/**
 * Rename the gtag.js src to data-bx-src (and drop async) so the browser does
 * not fetch it yet. bx_delay_gtag_loader() starts the download later.
 *
 * @param string $tag    Full HTML for the script handle, including inline parts.
 * @param string $handle Script handle.
 * @return string
 */
function bx_delay_gtag_tag( $tag, $handle ) {
	if ( 'google_gtagjs' !== $handle || is_admin() ) {
		return $tag;
	}
	return preg_replace_callback(
		'/<script\b[^>]*\bid=(["\'])google_gtagjs-js\1[^>]*>/i',
		static function ( $m ) {
			$open = preg_replace( '/\ssrc=(["\'])/i', ' data-bx-src=$1', $m[0], 1 );
			return preg_replace( '/\sasync(?:=(["\'])[^"\']*\1)?(?=[\s>])/i', '', $open );
		},
		$tag,
		1
	);
}

add_action( 'wp_footer', 'bx_delay_gtag_loader', 99 );
/**
 * Start the gtag.js download on the first interaction or 4 s after load.
 * Does nothing on pages where Site Kit printed no tag.
 */
function bx_delay_gtag_loader() {
	if ( is_admin() ) {
		return;
	}
	?>
<script id="bx-gtag-loader">/* Loads gtag.js on the first interaction or 4 s after load; see inc/analytics.php. */(function(){var t=document.getElementById("google_gtagjs-js"),src=t&&t.getAttribute("data-bx-src");if(!src)return;var done=0,evs=["pointerdown","pointermove","touchstart","keydown","wheel","scroll"];function go(){if(done)return;done=1;evs.forEach(function(e){window.removeEventListener(e,go,true);});var s=document.createElement("script");s.async=true;s.src=src;document.head.appendChild(s);}evs.forEach(function(e){window.addEventListener(e,go,{capture:true,passive:true});});function wait(){setTimeout(go,4000);}if(document.readyState==="complete")wait();else window.addEventListener("load",wait);})();</script>
	<?php
}
