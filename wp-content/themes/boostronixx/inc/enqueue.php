<?php
/**
 * Front-end asset enqueueing.
 *
 * Performance notes (CLAUDE.md §7):
 * - Tailwind is pre-compiled into app.min.css (no runtime CDN compilation).
 * - JS is deferred and loaded in the footer.
 * - Extra font families (Caveat, JetBrains Mono) load only on the pages that use them.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'wp_resource_hints', 'bx_resource_hints', 10, 2 );
/**
 * Preconnect to the icon CDN (and Google Fonts where an accent font loads).
 *
 * @param array  $hints    Hints for this relation.
 * @param string $relation Relation type.
 * @return array
 */
function bx_resource_hints( $hints, $relation ) {
	if ( 'preconnect' === $relation ) {
		// Google Fonts only serves the page-specific accent fonts now (the
		// brand font is self-hosted), so connect to it only where used.
		if ( is_page( array( 'schools', 'hospitals' ) ) ) {
			$hints[] = 'https://fonts.googleapis.com';
			$hints[] = array(
				'href'        => 'https://fonts.gstatic.com',
				'crossorigin' => 'anonymous',
			);
		}
		$hints[] = 'https://cdn.jsdelivr.net';
		// Media (including the home page hero mock-ups) is served from this
		// S3 bucket; opening the connection early saves the handshake.
		$hints[] = 'https://boostronixx.s3.ap-south-1.amazonaws.com';
	}
	return $hints;
}

add_action( 'wp_head', 'bx_brand_font_face', 1 );
/**
 * Self-hosted brand font (Bricolage Grotesque, variable opsz + wght 400–800).
 *
 * Inlined @font-face + a preload for the Latin file: the text can paint
 * without waiting on a render-blocking third-party stylesheet (the old Google
 * Fonts link cost ~1 s on mobile). Same files Google serves (OFL licence).
 */
function bx_brand_font_face() {
	$base = BX_URI . '/assets/fonts/';
	$ver  = '9';
	printf(
		'<link rel="preload" href="%1$s" as="font" type="font/woff2" crossorigin />' . "\n" .
		'<style id="bx-brand-font">@font-face{font-family:"Bricolage Grotesque";font-style:normal;font-weight:400 800;font-stretch:100%%;font-display:swap;src:url(%1$s) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}@font-face{font-family:"Bricolage Grotesque";font-style:normal;font-weight:400 800;font-stretch:100%%;font-display:swap;src:url(%2$s) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF}</style>' . "\n",
		esc_url( $base . 'bricolage-grotesque-latin.woff2?v=' . $ver ),
		esc_url( $base . 'bricolage-grotesque-latin-ext.woff2?v=' . $ver )
	);

	// Fallback faces sized to Bricolage Grotesque's proportions, so text takes
	// about the same space before and after the web font arrives (no reflow or
	// layout shift on the swap). Measured in page text against Arial (Liberation
	// Sans is its metric twin). Bricolage has an optical-size axis, so its width
	// relative to Arial depends on size: regular body text 104%, 500 weight
	// 105.5%, 600 weight 99%, bold headings 94% at desktop hero sizes (60-80px)
	// and 97.5% at phone hero sizes (38-43px). Hence two families: "Bricolage
	// Fallback" (desktop) and "Bricolage Fallback M" (phones); nav.css picks
	// one in --brand-font. Bricolage ascent 0.93 em, descent 0.27 em, no line
	// gap; the overrides are divided by size-adjust because the browser scales
	// them by it.
	$reg  = 'src:local("Arial"),local("ArialMT"),local("Liberation Sans"),local("Helvetica");';
	$bold = 'src:local("Arial Bold"),local("Arial-BoldMT"),local("Liberation Sans Bold"),local("Helvetica Bold");';
	$face = static function ( $family, $src, $weights, $adjust ) {
		return sprintf(
			'@font-face{font-family:"%1$s";%2$sfont-weight:%3$s;size-adjust:%4$s%%;ascent-override:%5$s%%;descent-override:%6$s%%;line-gap-override:0%%}',
			$family,
			$src,
			$weights,
			$adjust,
			round( 9300 / $adjust, 2 ),
			round( 2700 / $adjust, 2 )
		);
	};
	echo '<style id="bx-brand-font-fallback">'
		. $face( 'Bricolage Fallback', $reg, '100 449', 104 )
		. $face( 'Bricolage Fallback', $reg, '450 549', 105.5 )
		. $face( 'Bricolage Fallback', $bold, '550 649', 99 )
		. $face( 'Bricolage Fallback', $bold, '650 1000', 94 )
		. $face( 'Bricolage Fallback M', $reg, '100 449', 104 )
		. $face( 'Bricolage Fallback M', $reg, '450 549', 105.5 )
		. $face( 'Bricolage Fallback M', $bold, '550 649', 99 )
		. $face( 'Bricolage Fallback M', $bold, '650 1000', 97.5 )
		. '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed CSS.
}

/**
 * URL + version for a theme asset, preferring its .min copy when that copy
 * exists and is at least as new as the source (so an edited source is never
 * shadowed by a stale minified file).
 *
 * @param string $rel Path relative to the theme, e.g. 'assets/js/app.js'.
 * @return array { 0: string URL, 1: int|string version }
 */
function bx_asset( $rel ) {
	$src = BX_DIR . '/' . $rel;
	$min = preg_replace( '/\.(js|css)$/', '.min.$1', $rel );
	if ( $min !== $rel && file_exists( BX_DIR . '/' . $min ) && ( ! file_exists( $src ) || filemtime( BX_DIR . '/' . $min ) >= filemtime( $src ) ) ) {
		$rel = $min;
	}
	$path = BX_DIR . '/' . $rel;
	return array( BX_URI . '/' . $rel, file_exists( $path ) ? filemtime( $path ) : BX_VER );
}

add_action( 'wp_enqueue_scripts', 'bx_enqueue_assets' );
/**
 * Register and enqueue theme styles and scripts.
 */
add_filter( 'style_loader_tag', 'bx_async_accent_fonts', 10, 2 );
/**
 * The page accent fonts (Caveat on Schools, JetBrains Mono on Hospitals) are
 * decorative, so their Google Fonts stylesheets load without blocking the
 * first paint. That text shows in the fallback font and swaps in when the font
 * arrives (display=swap). A noscript copy keeps the font for no-JS visitors.
 *
 * @param string $tag    The <link> tag.
 * @param string $handle Style handle.
 * @return string
 */
function bx_async_accent_fonts( $tag, $handle ) {
	if ( ! in_array( $handle, array( 'bx-font-caveat', 'bx-font-jetbrains' ), true ) ) {
		return $tag;
	}
	$async = preg_replace( '/\smedia=([\'"])all\1/', ' media="print" onload="this.media=\'all\'"', $tag, 1 );
	return $async . '<noscript>' . trim( $tag ) . '</noscript>' . "\n";
}

function bx_enqueue_assets() {

	// Brand font: self-hosted, see bx_brand_font_face().

	// Page-specific accent fonts (only where the design actually uses them).
	if ( is_page( 'schools' ) ) {
		wp_enqueue_style( 'bx-font-caveat', 'https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&display=swap', array(), null );
	}
	if ( is_page( 'hospitals' ) ) {
		wp_enqueue_style( 'bx-font-jetbrains', 'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&display=swap', array(), null );
	}

	// Compiled Tailwind + custom CSS layer.
	$css_path = BX_DIR . '/assets/css/app.min.css';
	wp_enqueue_style(
		'bx-app',
		BX_URI . '/assets/css/app.min.css',
		array(),
		file_exists( $css_path ) ? filemtime( $css_path ) : BX_VER
	);

	// Header services dropdown + mobile accordion. Kept out of app.min.css
	// because that file is rebuilt from the design HTML by build_css.py.
	list( $nav_css_url, $nav_css_ver ) = bx_asset( 'assets/css/nav.css' );
	wp_enqueue_style( 'bx-nav', $nav_css_url, array( 'bx-app' ), $nav_css_ver );

	// Lead popup (template-parts/lead-popup.php). Hidden until opened, so it
	// loads without blocking the first paint — see bx_defer_popup_style().
	if ( ! is_page( 'contact' ) && ! is_page( 'thank-you' ) ) {
		list( $pop_css_url, $pop_css_ver ) = bx_asset( 'assets/css/popup.css' );
		wp_enqueue_style( 'bx-popup', $pop_css_url, array( 'bx-nav' ), $pop_css_ver );
	}

	// Home page v2 sections (hand-written; app.min.css has no build step here).
	if ( is_front_page() ) {
		list( $home_css_url, $home_css_ver ) = bx_asset( 'assets/css/home.css' );
		wp_enqueue_style( 'bx-home', $home_css_url, array( 'bx-app' ), $home_css_ver );
	}

	if ( is_front_page() ) {
		list( $home_js_url, $home_js_ver ) = bx_asset( 'assets/js/home.js' );
		wp_enqueue_script( 'bx-home', $home_js_url, array(), $home_js_ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	// Digital Marketing page: hero funnel, service hub, stage screens, industries.
	if ( is_page_template( 'page-digital-marketing.php' ) ) {
		list( $dm_css_url, $dm_css_ver ) = bx_asset( 'assets/css/dm.css' );
		wp_enqueue_style( 'bx-dm', $dm_css_url, array( 'bx-nav' ), $dm_css_ver );
		list( $dm_js_url, $dm_js_ver ) = bx_asset( 'assets/js/dm.js' );
		wp_enqueue_script( 'bx-dm', $dm_js_url, array(), $dm_js_ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	// SEO Services page: results-page hero, service pictures, process track.
	if ( is_page_template( 'page-seo-services.php' ) ) {
		list( $seo_css_url, $seo_css_ver ) = bx_asset( 'assets/css/seo.css' );
		wp_enqueue_style( 'bx-seo', $seo_css_url, array( 'bx-nav' ), $seo_css_ver );
		list( $seo_js_url, $seo_js_ver ) = bx_asset( 'assets/js/seo.js' );
		wp_enqueue_script( 'bx-seo', $seo_js_url, array(), $seo_js_ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	// Social Media Marketing page: reel phone hero, platform + format pictures.
	if ( is_page_template( 'page-social-media-marketing.php' ) ) {
		list( $smm_css_url, $smm_css_ver ) = bx_asset( 'assets/css/smm.css' );
		wp_enqueue_style( 'bx-smm', $smm_css_url, array( 'bx-nav' ), $smm_css_ver );
		list( $smm_js_url, $smm_js_ver ) = bx_asset( 'assets/js/smm.js' );
		wp_enqueue_script( 'bx-smm', $smm_js_url, array(), $smm_js_ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	// Portfolio page: hero deck of live client homepages.
	if ( is_page_template( 'page-portfolio.php' ) ) {
		list( $pf_css_url, $pf_css_ver ) = bx_asset( 'assets/css/portfolio.css' );
		wp_enqueue_style( 'bx-portfolio', $pf_css_url, array( 'bx-nav' ), $pf_css_ver );
		list( $pf_js_url, $pf_js_ver ) = bx_asset( 'assets/js/portfolio.js' );
		wp_enqueue_script( 'bx-portfolio', $pf_js_url, array(), $pf_js_ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	// Contact page mobile source order (form right after the heading).
	if ( is_page( 'contact' ) ) {
		$contact_css_path = BX_DIR . '/assets/css/contact.css';
		wp_enqueue_style(
			'bx-contact',
			BX_URI . '/assets/css/contact.css',
			array( 'bx-app' ),
			file_exists( $contact_css_path ) ? filemtime( $contact_css_path ) : BX_VER
		);
	}

	// Iconify web component (icons) — deferred.
	wp_enqueue_script(
		'bx-iconify',
		'https://cdn.jsdelivr.net/npm/iconify-icon@2/dist/iconify-icon.min.js',
		array(),
		null,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Theme behaviour — deferred, footer.
	list( $js_url, $js_ver ) = bx_asset( 'assets/js/app.js' );
	wp_enqueue_script(
		'bx-app',
		$js_url,
		array(),
		$js_ver,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Expose the theme image base + a few flags to app.js
	// (the original markup used relative "assets/img/" paths).
	$data = array(
		'img'     => 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/',
		'isFront' => is_front_page(),
		'theme'   => BX_URI,
		'urls'    => array(
			'thankYou' => home_url( '/thank-you/' ),
		),
	);
	wp_add_inline_script( 'bx-app', 'window.BX = ' . wp_json_encode( $data ) . ';', 'before' );
}

add_filter( 'style_loader_tag', 'bx_defer_form_styles', 10, 2 );
/**
 * On the home page the form styles (lead popup only, nothing above the fold)
 * load without blocking the first paint.
 *
 * @param string $tag    Stylesheet <link> tag.
 * @param string $handle Style handle.
 * @return string
 */
function bx_defer_form_styles( $tag, $handle ) {
	if ( ! is_front_page() || ! in_array( $handle, array( 'intl-tel-input', 'bx-forms' ), true ) ) {
		return $tag;
	}
	$async = preg_replace( "/media=(['\"])all\\1/", "media='print' onload=\"this.media='all'\"", $tag, 1 );
	return $async === $tag ? $tag : $async . '<noscript>' . $tag . '</noscript>';
}

add_filter( 'style_loader_tag', 'bx_defer_popup_style', 10, 2 );
/**
 * The lead popup's stylesheet loads without blocking the first paint: the
 * popup is hidden (by app.min.css) until a visitor opens it.
 *
 * @param string $tag    Stylesheet <link> tag.
 * @param string $handle Style handle.
 * @return string
 */
function bx_defer_popup_style( $tag, $handle ) {
	if ( 'bx-popup' !== $handle ) {
		return $tag;
	}
	$async = preg_replace( "/media=(['\"])all\\1/", "media='print' onload=\"this.media='all'\"", $tag, 1 );
	return $async === $tag ? $tag : $async . '<noscript>' . $tag . '</noscript>';
}

add_action( 'enqueue_block_editor_assets', 'bx_enqueue_editor_assets' );
/**
 * Load the Iconify web component inside the block editor so the <iconify-icon>
 * elements in our block patterns (callouts, key-takeaways, etc.) render with
 * their icons in the editor preview, not just on the front end.
 */
function bx_enqueue_editor_assets() {
	wp_enqueue_script(
		'bx-iconify-editor',
		'https://cdn.jsdelivr.net/npm/iconify-icon@2/dist/iconify-icon.min.js',
		array(),
		null,
		true
	);
}
