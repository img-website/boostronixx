<?php
/**
 * Server-side icons.
 *
 * The theme writes icons as <iconify-icon icon="set:name">. Left alone, each
 * one stays empty until the Iconify web component loads from a CDN and fetches
 * the SVG from the Iconify API, so icons pop in late and add main-thread work.
 *
 * This fills every <iconify-icon> with its SVG from assets/icons/icons.json
 * before the page is sent. Each icon's artwork goes once into an SVG sprite at
 * the top of <body>; every icon on the page points at it with <use>, so
 * repeated icons (stars, arrows) don't repeat their paths. The <iconify-icon>
 * element itself is kept (theme CSS targets it), so the markup and look stay
 * the same. The Iconify script is only kept on a page that still has an icon
 * missing from the local set.
 *
 * To add an icon: add its "set:name" entry to icons.json (body, width, height
 * from https://api.iconify.design/{set}.json?icons={name}).
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon set, keyed "set:name" => array( 'b' => body, 'w' => width, 'h' => height ).
 *
 * @return array
 */
function bx_icons_data() {
	static $data = null;
	if ( null === $data ) {
		$file = BX_DIR . '/assets/icons/icons.json';
		$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
		if ( ! is_array( $data ) ) {
			$data = array();
		}
	}
	return $data;
}

/**
 * Sprite id for an icon name ("set:name" -> "bxi-set-name").
 *
 * @param string $name "set:name".
 * @return string
 */
function bx_icon_key( $name ) {
	return 'bxi-' . trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $name ) ), '-' );
}

/**
 * Prefix the internal ids of an icon body (gradients, clip paths) so they stay
 * unique in the page.
 *
 * @param string $body   SVG body.
 * @param string $prefix Prefix.
 * @return string
 */
function bx_icon_prefix_ids( $body, $prefix ) {
	if ( false === strpos( $body, 'id="' ) ) {
		return $body;
	}
	$body = preg_replace( '/\bid="([^"]+)"/', 'id="' . $prefix . '-$1"', $body );
	$body = preg_replace( '/url\(#([^)]+)\)/', 'url(#' . $prefix . '-$1)', $body );
	return preg_replace( '/href="#([^"]+)"/', 'href="#' . $prefix . '-$1"', $body );
}

/**
 * Opening <svg> tag sized like the Iconify component: 1em tall, width from the
 * icon's aspect ratio.
 *
 * @param array $icon Icon data.
 * @return string
 */
function bx_icon_svg_open( $icon ) {
	$w = (float) ( $icon['w'] ?? 24 );
	$h = (float) ( $icon['h'] ?? 24 );
	return sprintf(
		'<svg xmlns="http://www.w3.org/2000/svg" width="%sem" height="1em" viewBox="0 0 %s %s" aria-hidden="true" focusable="false">',
		$h > 0 ? round( $w / $h, 4 ) : 1,
		$w + 0,
		$h + 0
	);
}

/**
 * Full inline SVG for one icon (used when a page has no <body> to hold the
 * sprite), or '' when the icon is not in the local set.
 *
 * @param string $name "set:name".
 * @return string
 */
function bx_icon_svg( $name ) {
	static $n = 0;
	$icons = bx_icons_data();
	if ( empty( $icons[ $name ]['b'] ) ) {
		return '';
	}
	++$n;
	return bx_icon_svg_open( $icons[ $name ] ) . bx_icon_prefix_ids( $icons[ $name ]['b'], 'bxi' . $n ) . '</svg>';
}

/**
 * Sprite <symbol> for one icon.
 *
 * @param string $name "set:name".
 * @return string
 */
function bx_icon_symbol( $name ) {
	$icons = bx_icons_data();
	$icon  = $icons[ $name ];
	$key   = bx_icon_key( $name );
	return sprintf(
		'<symbol id="%s" viewBox="0 0 %s %s">%s</symbol>',
		$key,
		(float) ( $icon['w'] ?? 24 ) + 0,
		(float) ( $icon['h'] ?? 24 ) + 0,
		bx_icon_prefix_ids( $icon['b'], $key )
	);
}

/**
 * Fill every <iconify-icon> in a page with its SVG.
 *
 * Script, style, textarea and template blocks are skipped so icon markup
 * inside JS strings or JSON is never touched.
 *
 * @param string $html Page HTML.
 * @return array { 0: string HTML, 1: bool true if any icon is missing locally }
 */
function bx_inline_icons_html( $html ) {
	$missing = false;
	if ( false === strpos( $html, '<iconify-icon' ) ) {
		return array( $html, $missing );
	}
	$icons  = bx_icons_data();
	$sprite = (bool) preg_match( '~<body\b[^>]*>~i', $html );
	$used   = array();
	$out    = preg_replace_callback(
		'~<(script|style|textarea|template)\b[^>]*>.*?</\1\s*>|<iconify-icon\b([^>]*)>\s*</iconify-icon\s*>~is',
		function ( $m ) use ( &$missing, &$used, $icons, $sprite ) {
			if ( ! empty( $m[1] ) ) {
				return $m[0];
			}
			$attrs = $m[2];
			if ( ! preg_match( '/\sicon\s*=\s*(["\'])([^"\']+)\1/', $attrs, $im ) ) {
				return $m[0];
			}
			$name = trim( $im[2] );
			if ( empty( $icons[ $name ]['b'] ) ) {
				$missing = true;
				return $m[0];
			}
			if ( ! $sprite ) {
				return '<iconify-icon' . $attrs . '>' . bx_icon_svg( $name ) . '</iconify-icon>';
			}
			$used[ $name ] = true;
			return '<iconify-icon' . $attrs . '>' . bx_icon_svg_open( $icons[ $name ] ) . '<use href="#' . bx_icon_key( $name ) . '"/></svg></iconify-icon>';
		},
		$html
	);
	if ( null === $out ) {
		return array( $html, true );
	}
	if ( $used ) {
		$symbols = '';
		foreach ( array_keys( $used ) as $name ) {
			$symbols .= bx_icon_symbol( $name );
		}
		// Hidden with zero size, not display:none, so gradients inside symbols still render.
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" id="bx-icon-sprite" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden">' . $symbols . '</svg>';
		$out = preg_replace_callback(
			'~<body\b[^>]*>~i',
			function ( $m ) use ( $svg ) {
				return $m[0] . $svg;
			},
			$out,
			1
		);
	}
	// Safety net: any icon element still without an SVG keeps the script.
	if ( ! $missing && preg_match( '~<iconify-icon\b[^>]*>(?!\s*<svg)~i', preg_replace( '~<(script|style|textarea|template)\b[^>]*>.*?</\1\s*>~is', '', $out ) ) ) {
		$missing = true;
	}
	return array( $out, $missing );
}

add_action( 'template_redirect', 'bx_inline_icons_buffer_start', 3 );
/**
 * Buffer front-end pages so their icons can be filled in.
 */
function bx_inline_icons_buffer_start() {
	if ( is_admin() || is_feed() || is_embed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || wp_doing_ajax() ) {
		return;
	}
	ob_start( 'bx_inline_icons_buffer' );
}

/**
 * Output-buffer callback: inline the icons, then drop the Iconify script tag
 * when every icon on the page was found locally.
 *
 * @param string $html Page HTML.
 * @return string
 */
function bx_inline_icons_buffer( $html ) {
	if ( '' === $html || false === stripos( $html, '</html>' ) ) {
		return $html;
	}
	list( $html, $missing ) = bx_inline_icons_html( $html );
	if ( ! $missing ) {
		$html = preg_replace( '~<script\b[^>]*\bid=(["\'])bx-iconify-js\1[^>]*>\s*</script>\s*~i', '', $html, 1 );
		// The icon CDN is no longer used on this page, so drop its connection hints too.
		$html = preg_replace( '~<link\b[^>]*\brel=(["\'])(?:preconnect|dns-prefetch)\1[^>]*\bhref=(["\'])(?:https:)?//cdn\.jsdelivr\.net/?\2[^>]*>\s*~i', '', $html );
	}
	return $html;
}

add_action( 'wp_head', 'bx_inline_icons_css', 2 );
/**
 * Base icon styles, matching what the Iconify component applies, so inlined
 * icons sit and size exactly as before.
 */
function bx_inline_icons_css() {
	echo '<style id="bx-icons">iconify-icon{display:inline-block;vertical-align:0}iconify-icon>svg{display:block;margin:auto}</style>' . "\n";
}
