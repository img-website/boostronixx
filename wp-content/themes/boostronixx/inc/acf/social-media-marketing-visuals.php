<?php
/**
 * Social Media Marketing page: the animated pictures, built in HTML/CSS
 * (styles in assets/css/smm.css, played only while on screen by smm.js).
 *
 * The phone screens copy how each app really looks (Instagram, Facebook,
 * LinkedIn, YouTube) and use small stills cut from the reels we made for a
 * client school (assets/img/smm-v-*.webp, one photo per slot), so they read as real screens.
 * Everything here is decorative (aria-hidden on the wrappers); the real
 * content is the text next to it.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A still from assets/img (decorative).
 *
 * @param string $name  smm-v-{name}.webp (first letter = shape).
 * @param string $class Class.
 * @param bool   $eager Load with the page (hero only).
 * @return string
 */
function bx_smm_img( $name, $class = '', $eager = false ) {
	// Full size, half size (-sm) and the width each kind is shown at.
	$sizes = array(
		'p' => array( 338, 600, 240, '(min-width: 640px) 230px, 190px' ),
		'l' => array( 480, 270, 240, '230px' ),
		's' => array( 240, 240, 120, '110px' ),
		'q' => array( 320, 400, 160, '120px' ),
	);
	$k     = isset( $sizes[ $name[0] ] ) ? $sizes[ $name[0] ] : $sizes['s'];
	$base  = BX_URI . '/assets/img/smm-v-' . $name;
	return sprintf(
		'<img src="%1$s" srcset="%2$s %3$dw, %1$s %4$dw" sizes="%5$s" alt="" width="%4$d" height="%6$d"%7$s decoding="async"%8$s />',
		esc_url( $base . '.webp' ),
		esc_url( $base . '-sm.webp' ),
		$k[2],
		$k[0],
		esc_attr( $k[3] ),
		$k[1],
		$eager ? '' : ' loading="lazy"',
		$class ? ' class="' . esc_attr( $class ) . '"' : ''
	);
}

/**
 * Icon shorthand.
 *
 * @param string $icon  set:name.
 * @param string $class Class.
 * @return string
 */
function bx_smm_ic( $icon, $class = '' ) {
	return '<iconify-icon icon="' . esc_attr( $icon ) . '"' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '></iconify-icon>';
}

/**
 * Phone status bar (time, signal, wifi, battery).
 *
 * @return string
 */
function bx_smm_status() {
	return '<div class="ap-sb"><b>9:41</b><span>' . bx_smm_ic( 'lucide:signal' ) . bx_smm_ic( 'lucide:wifi' ) . bx_smm_ic( 'lucide:battery-full' ) . '</span></div>';
}

/**
 * A school crest avatar (stands in for a profile picture).
 *
 * @param string $class Extra class.
 * @return string
 */
function bx_smm_crest( $class = '' ) {
	return '<span class="ap-crest' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">' . bx_smm_ic( 'lucide:graduation-cap' ) . '</span>';
}

/**
 * A realistic phone (titanium frame, side buttons, Dynamic Island, glass).
 *
 * @param string $screen Screen markup.
 * @param string $class  Extra class.
 * @return string
 */
function bx_smm_phone( $screen, $class = '' ) {
	return '<div class="ph' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '"><div class="ph-scr">' . $screen . '<span class="ph-isl"></span><span class="ph-glare"></span></div></div>';
}

/* ---------------------------------------------------------------------------
 * Screens
 * ------------------------------------------------------------------------- */

/**
 * Instagram Reels tab playing a school reel, a parent's DM arriving on top.
 *
 * @param bool $eager Hero (load the stills with the page).
 * @return string
 */
function bx_smm_scr_ig_reel( $eager = false ) {
	return '<div class="ap ap-ig">'
		. '<div class="ig-media">' . bx_smm_img( 'p-hero-ig-1', 'f1', $eager ) . bx_smm_img( 'p-hero-ig-2', 'f2', $eager ) . bx_smm_img( 'p-hero-ig-3', 'f3', $eager ) . '</div><span class="ig-shade"></span>'
		. bx_smm_status()
		. '<div class="ig-top"><b>Reels ' . bx_smm_ic( 'lucide:chevron-down' ) . '</b>' . bx_smm_ic( 'lucide:camera' ) . '</div>'
		. '<div class="ig-push"><span class="app">' . bx_smm_ic( 'simple-icons:instagram' ) . '</span><span class="tx"><span class="hd"><b>Instagram</b><em>now</em></span><span class="msg"><b>riya.parent</b> Are admissions open for Class 1? 😊</span></span></div>'
		. '<span class="ig-dbl">' . bx_smm_ic( 'mdi:heart' ) . '</span>'
		. '<div class="ig-rail"><span class="lk"><span class="hw">' . bx_smm_ic( 'lucide:heart' ) . bx_smm_ic( 'mdi:heart', 'fill' ) . '</span><em><i>3.4K</i><i>3.5K</i></em></span><span>' . bx_smm_ic( 'lucide:message-circle' ) . '<em>126</em></span><span>' . bx_smm_ic( 'lucide:send' ) . '<em>418</em></span><span class="sv">' . bx_smm_ic( 'lucide:bookmark' ) . '</span><span>' . bx_smm_ic( 'lucide:ellipsis' ) . '</span><span class="disc">' . bx_smm_img( 's-hero-disc', '', $eager ) . '</span></div>'
		. '<div class="ig-foot"><div class="acc">' . bx_smm_crest( 'ring' ) . '<b>yourschool</b><span class="fl">Follow</span></div><p>Stage, sports and everything in between 💙 <span>… more</span></p><span class="au">' . bx_smm_ic( 'lucide:music' ) . '<span class="mq"><i>yourschool · Original audio</i><i>yourschool · Original audio</i></span></span></div>'
		. '<span class="ig-prog"><i></i></span>'
		. '<div class="ig-nav">' . bx_smm_ic( 'lucide:house' ) . bx_smm_ic( 'lucide:search' ) . bx_smm_ic( 'lucide:square-plus' ) . bx_smm_ic( 'lucide:clapperboard', 'on' ) . '<span class="me">' . bx_smm_crest() . '</span></div>'
		. '</div>';
}

/**
 * YouTube home feed: a school video, a Shorts shelf, the next video.
 *
 * @param bool $eager Hero.
 * @return string
 */
function bx_smm_scr_yt_home( $eager = false ) {
	return '<div class="ap ap-yt">' . bx_smm_status()
		. '<div class="yt-top"><span class="yt-logo">' . bx_smm_ic( 'simple-icons:youtube' ) . '<b>YouTube</b></span><span class="ics">' . bx_smm_ic( 'lucide:cast' ) . '<span class="bell">' . bx_smm_ic( 'lucide:bell' ) . '<i>9+</i></span>' . bx_smm_ic( 'lucide:search' ) . '</span></div>'
		. '<div class="yt-chips"><i class="ex">' . bx_smm_ic( 'lucide:compass' ) . '</i><i class="on">All</i><i>Schools</i><i>Jaipur</i><i>Live</i></div>'
		. '<div class="yt-feed"><div class="yt-roll">'
		. '<div class="yt-v"><div class="th">' . bx_smm_img( 'l-hero-yt-main', '', $eager ) . '<span class="dur">4:32</span><span class="wp"><i></i></span></div><div class="mt">' . bx_smm_crest() . '<span><b>Inside our new science labs 🔬</b><em>Your School · 12K views · 3 days ago</em></span>' . bx_smm_ic( 'lucide:ellipsis-vertical' ) . '</div></div>'
		. '<div class="yt-sh"><span class="hd">' . bx_smm_ic( 'simple-icons:youtubeshorts' ) . 'Shorts</span><div class="row"><span class="s">' . bx_smm_img( 'p-hero-yt-sh1', '', $eager ) . '<b>Skating practice before the finals 🛼</b><em>48K views</em></span><span class="s">' . bx_smm_img( 'p-hero-yt-sh2', '', $eager ) . '<b>Rehearsal day 💃</b><em>21K views</em></span></div></div>'
		. '<div class="yt-v"><div class="th">' . bx_smm_img( 'l-hero-yt-2', '', $eager ) . '<span class="dur">2:08</span></div><div class="mt">' . bx_smm_crest() . '<span><b>Inter-house swimming finals 🏊</b><em>Your School · 8.1K views · 1 week ago</em></span>' . bx_smm_ic( 'lucide:ellipsis-vertical' ) . '</div></div>'
		. '</div></div>'
		. '<div class="yt-nav"><span class="on">' . bx_smm_ic( 'lucide:house' ) . '<em>Home</em></span><span>' . bx_smm_ic( 'simple-icons:youtubeshorts' ) . '<em>Shorts</em></span><span class="add">' . bx_smm_ic( 'lucide:circle-plus' ) . '</span><span>' . bx_smm_ic( 'lucide:square-play' ) . '<em>Subscriptions</em></span><span>' . bx_smm_ic( 'lucide:circle-user' ) . '<em>You</em></span></div>'
		. '</div>';
}

/**
 * Facebook Page: cover, page name, Follow, tabs and a post.
 *
 * @param bool   $eager Hero.
 * @param string $post  'post' (admissions post) or 'event' (an event card).
 * @return string
 */
function bx_smm_scr_fb_page( $eager = false, $post = 'post' ) {
	if ( 'event' === $post ) {
		$body = '<div class="fb-ev"><div class="ev-img">' . bx_smm_img( 'l-fb-event', '', $eager ) . '<span class="dt"><em>DEC</em><b>14</b></span></div><div class="ev-tx"><em>SAT, 14 DEC AT 10:00</em><b>Inter-House Role Play Competition</b><span>Your School, Jaipur</span><span class="go"><i class="n"><i>42</i><i>43</i></i> going · 118 interested</span></div><div class="ev-act"><span class="int">' . bx_smm_ic( 'lucide:star' ) . 'Interested</span><span>' . bx_smm_ic( 'lucide:forward' ) . 'Share</span></div></div>';
	} else {
		$body = '<div class="fb-post"><div class="hd">' . bx_smm_crest() . '<span><b>Your School, Jaipur</b><em>2h · ' . bx_smm_ic( 'lucide:globe' ) . '</em></span>' . bx_smm_ic( 'lucide:ellipsis' ) . '</div><p>Admissions are open for 2027–28 🎒 Visit our campus this Saturday, 10 am to 1 pm.</p>' . bx_smm_img( 'l-hero-fb-post', '', $eager ) . '<div class="rx"><span class="em"><i class="lk">' . bx_smm_ic( 'lucide:thumbs-up' ) . '</i><i class="lv">' . bx_smm_ic( 'lucide:heart' ) . '</i></span><b>248</b><em>32 comments · 12 shares</em></div><div class="act"><span class="lkb">' . bx_smm_ic( 'lucide:thumbs-up' ) . 'Like</span><span>' . bx_smm_ic( 'lucide:message-circle' ) . 'Comment</span><span>' . bx_smm_ic( 'lucide:forward' ) . 'Share</span></div></div>';
	}
	return '<div class="ap ap-fb">' . bx_smm_status()
		. '<div class="fb-top">' . bx_smm_ic( 'lucide:arrow-left' ) . '<b>Your School, Jaipur</b>' . bx_smm_ic( 'lucide:search' ) . '</div>'
		. '<div class="fb-feed"><div class="fb-roll">'
		. '<div class="fb-cover">' . bx_smm_img( 'event' === $post ? 'l-fb-cover' : 'l-hero-fb-cover', '', $eager ) . '</div>'
		. '<div class="fb-id">' . bx_smm_crest( 'pp' ) . '<b>Your School, Jaipur</b><em><b>2.1K</b> likes · <b>2.4K</b> followers</em><div class="fb-btns"><span class="fol"><span class="a">' . bx_smm_ic( 'lucide:thumbs-up' ) . 'Follow</span><span class="b">' . bx_smm_ic( 'lucide:check' ) . 'Following</span></span><span class="msg">' . bx_smm_ic( 'simple-icons:messenger' ) . 'Message</span><span class="more">' . bx_smm_ic( 'lucide:ellipsis' ) . '</span></div></div>'
		. '<div class="fb-tabs"><i class="on">Posts</i><i>About</i><i>Photos</i><i>Events</i></div>'
		. $body
		. '</div></div></div>';
}

/* ---------------------------------------------------------------------------
 * Hero
 * ------------------------------------------------------------------------- */

/**
 * Hero: three phones fanned out like cards in a hand, YouTube, Facebook and
 * Instagram in front, with a parent's DM landing on the Instagram phone.
 */
function bx_smm_hero_visual() {
	?>
	<figure class="smm-hv" aria-hidden="true">
		<span class="smm-hv-glow"></span>
		<div class="smm-fan">
			<div class="smm-fan-c c-yt"><?php echo bx_smm_phone( bx_smm_scr_yt_home( true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></div>
			<div class="smm-fan-c c-fb"><?php echo bx_smm_phone( bx_smm_scr_fb_page( true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></div>
			<div class="smm-fan-c c-ig"><?php echo bx_smm_phone( bx_smm_scr_ig_reel( true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></div>
		</div>
		<div class="smm-hv-toast"><span class="ic"><iconify-icon icon="lucide:inbox"></iconify-icon></span><span><b>New enquiry</b><em>from an Instagram DM</em></span><small>now</small></div>
	</figure>
	<?php
}

/* ---------------------------------------------------------------------------
 * Platform cards: the top of a phone with the real app on it.
 * ------------------------------------------------------------------------- */

/**
 * Platform card pictures.
 *
 * @param string $k ig|fb|li|yt.
 * @return string
 */
function bx_smm_plat_visual( $k ) {
	switch ( $k ) {
		case 'ig':
			$grid = '';
			foreach ( array( 's-ig-g1', 's-ig-g2', 's-ig-g3', 's-ig-g4', 's-ig-g5', 's-ig-g6' ) as $n => $g ) {
				$grid .= '<span class="g' . ( $n + 1 ) . '">' . bx_smm_img( $g ) . ( 1 === $n ? bx_smm_ic( 'lucide:clapperboard', 'tp' ) : '' ) . '</span>';
			}
			$hl = '';
			// Highlight covers are icons, as many school accounts use.
			foreach ( array( array( 'lucide:graduation-cap', 'Admissions' ), array( 'lucide:trophy', 'Sports' ), array( 'lucide:party-popper', 'Events' ), array( 'lucide:school', 'Campus' ) ) as $h ) {
				$hl .= '<span><i>' . bx_smm_ic( $h[0] ) . '</i><em>' . $h[1] . '</em></span>';
			}
			$screen = '<div class="ap ap-igp">' . bx_smm_status()
				. '<div class="igp-top">' . bx_smm_ic( 'lucide:lock' ) . '<b>yourschool</b>' . bx_smm_ic( 'lucide:chevron-down' ) . '<span class="r">' . bx_smm_ic( 'lucide:square-plus' ) . bx_smm_ic( 'lucide:menu' ) . '</span></div>'
				. '<div class="igp-push"><span class="app">' . bx_smm_ic( 'simple-icons:instagram' ) . '</span><span><b>sunita.k</b> Can we visit the campus on Saturday?</span></div>'
				. '<div class="igp-pro">' . bx_smm_crest( 'ring' ) . '<span><b>248</b><em>posts</em></span><span><b class="n"><i>3,412</i><i>3,413</i></b><em>followers</em></span><span><b>180</b><em>following</em></span></div>'
				. '<div class="igp-bio"><b>Your School, Jaipur</b><em>School</em><span>CBSE · Nursery to XII 🎓 Admissions open 2027–28</span></div>'
				. '<div class="igp-btn"><span>Following ' . bx_smm_ic( 'lucide:chevron-down' ) . '</span><span>Message</span><span>Contact</span></div>'
				. '<div class="igp-hl">' . $hl . '</div>'
				. '<div class="igp-tabs">' . bx_smm_ic( 'lucide:grid-3x3', 'on' ) . bx_smm_ic( 'lucide:clapperboard' ) . bx_smm_ic( 'lucide:square-user' ) . '</div>'
				. '<div class="igp-grid">' . $grid . '</div></div>';
			return bx_smm_phone( $screen, 'peek' );
		case 'fb':
			return bx_smm_phone( bx_smm_scr_fb_page( false, 'event' ), 'peek' );
		case 'li':
			$screen = '<div class="ap ap-li">' . bx_smm_status()
				. '<div class="li-top"><span class="me">' . bx_smm_ic( 'lucide:user' ) . '</span><span class="q">' . bx_smm_ic( 'lucide:search' ) . 'Search</span>' . bx_smm_ic( 'lucide:message-square' ) . '</div>'
				. '<div class="li-post"><div class="hd">' . bx_smm_crest( 'av' ) . '<span><b>Your School, Jaipur</b><em>2,140 followers</em><em>2d · ' . bx_smm_ic( 'lucide:globe' ) . '</em></span><span class="fw">+ Follow</span></div>'
				. '<p>Three things we changed in our classrooms this year, and what our students taught us. <span>…more</span></p>'
				. '<div class="im">' . bx_smm_img( 'l-li-post' ) . '</div>'
				. '<div class="rx"><span class="em"><i class="a">' . bx_smm_ic( 'lucide:thumbs-up' ) . '</i><i class="b">' . bx_smm_ic( 'lucide:hand-heart' ) . '</i><i class="c">' . bx_smm_ic( 'lucide:heart' ) . '</i></span><b class="n"><i>1,204</i><i>1,205</i></b><em>86 comments · 14 reposts</em></div>'
				. '<div class="act"><span class="lk">' . bx_smm_ic( 'lucide:thumbs-up' ) . 'Like</span><span>' . bx_smm_ic( 'lucide:message-square' ) . 'Comment</span><span>' . bx_smm_ic( 'lucide:repeat-2' ) . 'Repost</span><span>' . bx_smm_ic( 'lucide:send' ) . 'Send</span></div></div></div>';
			return bx_smm_phone( $screen, 'peek' );
		default:
			$screen = '<div class="ap ap-yts">' . bx_smm_status()
				. '<div class="yts-q">' . bx_smm_ic( 'lucide:arrow-left' ) . '<span class="f"><span class="t">campus tour cbse school jaipur</span></span>' . bx_smm_ic( 'lucide:mic', 'mic' ) . '</div>'
				. '<div class="yt-chips"><i class="on">All</i><i>Videos</i><i>Shorts</i><i>Unwatched</i></div>'
				. '<div class="yts-res"><div class="yt-v"><div class="th">' . bx_smm_img( 'l-yts-result' ) . '<span class="dur">4:32</span><span class="wp"><i></i></span></div><div class="mt">' . bx_smm_crest() . '<span><b>Campus Tour 2027 | Your School, Jaipur</b><em>Your School · 31K views · 2 months ago</em></span>' . bx_smm_ic( 'lucide:ellipsis-vertical' ) . '</div></div>'
				. '<div class="yt-sh"><span class="hd">' . bx_smm_ic( 'simple-icons:youtubeshorts' ) . 'Shorts</span><div class="row"><span class="s">' . bx_smm_img( 'p-yts-sh1' ) . '</span><span class="s">' . bx_smm_img( 'p-yts-sh2' ) . '</span></div></div></div></div>';
			return bx_smm_phone( $screen, 'peek' );
	}
}

/* ---------------------------------------------------------------------------
 * "What we create": each format as a real, full-width scene.
 * ------------------------------------------------------------------------- */

/**
 * Format card pictures.
 *
 * @param int $i Format.
 * @return string
 */
function bx_smm_create_visual( $i ) {
	switch ( $i ) {
		case 0: // A reel in the editor: preview, filmstrip, captions, audio.
			$strip = '';
			foreach ( array( 's-ed-1', 's-ed-2', 's-ed-3', 's-ed-4', 's-ed-5', 's-ed-6', 's-ed-7', 's-ed-8' ) as $s ) {
				$strip .= bx_smm_img( $s );
			}
			return '<div class="fx fx-ed"><div class="ed-bar">' . bx_smm_ic( 'lucide:x' ) . '<span class="q">1080p ' . bx_smm_ic( 'lucide:chevron-down' ) . '</span><span class="ex">Export</span></div>'
				. '<div class="ed-prev"><div class="pv">' . bx_smm_img( 'p-ed-1', 'f1' ) . bx_smm_img( 'p-ed-2', 'f2' ) . '<p class="cap"><span class="w1">Field trip</span> <span class="w2">to the</span> <span class="w3">city ✨</span></p><span class="cc">CC</span></div>'
				. '<span class="fx-tag t1">' . bx_smm_ic( 'lucide:zap' ) . 'Hook in 2 s</span><span class="fx-tag t2">' . bx_smm_ic( 'lucide:captions' ) . 'Works on mute</span></div>'
				. '<div class="ed-tl"><div class="ruler"><i>0:00</i><i>0:05</i><i>0:10</i><i>0:15</i><i>0:20</i></div><div class="trk vid">' . $strip . '</div><div class="trk txt"><i>Field trip</i><i>to the city</i><i>best day</i><i>ever ✨</i></div><div class="trk aud"><span>' . bx_smm_ic( 'lucide:music' ) . 'Original audio</span></div><span class="ph-head"></span></div></div>';
		case 1: // Meme post being shared to chats.
			return '<div class="fx fx-meme"><div class="mm-post"><div class="hd">' . bx_smm_crest() . '<b>yourschool</b>' . bx_smm_ic( 'lucide:ellipsis' ) . '</div><div class="mm-img"><p>Parents at 7:59 am when the school bus is early:</p>' . bx_smm_img( 's-meme' ) . '</div><div class="ac">' . bx_smm_ic( 'lucide:heart', 'lv' ) . bx_smm_ic( 'lucide:message-circle' ) . bx_smm_ic( 'lucide:send', 'sd' ) . bx_smm_ic( 'lucide:bookmark', 'r' ) . '</div><span class="lb">Liked by <b>riya.parent</b> and <b>1,284 others</b></span></div>'
				. '<div class="mm-share"><b class="t">Send to</b><div class="who"><span class="u1"><i>R</i><em>Riya</em></span><span class="u2"><i>S</i><em>Sunita</em></span><span class="u3"><i>K</i><em>Karan</em></span><span class="u4"><i>P</i><em>Parents gp</em></span></div><span class="sent">' . bx_smm_ic( 'lucide:check' ) . 'Sent to <b class="n"><i>17</i><i>18</i></b> chats</span></div></div>';
		case 2: // Carousel post swiping through admission steps.
			$sl = array(
				array( 's-car-1', '1', 'Fill the form' ),
				array( 's-car-2', '2', 'Visit the campus' ),
				array( 's-car-3', '3', 'Confirm the seat' ),
			);
			$s  = '';
			foreach ( $sl as $x ) {
				$s .= '<span class="sl">' . bx_smm_img( $x[0] ) . '<span class="ov"><em>Step ' . $x[1] . '</em><b>' . esc_html( $x[2] ) . '</b></span></span>';
			}
			return '<div class="fx fx-car"><div class="car-win"><div class="car-track">' . $s . '</div></div><div class="car-ui"><span class="ct"><i>1/3</i><i>2/3</i><i>3/3</i></span><span class="dots"><i></i><i></i><i></i></span></div><span class="fx-save">' . bx_smm_ic( 'lucide:bookmark' ) . 'Saved</span><span class="fx-swipe">Swipe ' . bx_smm_ic( 'lucide:arrow-right' ) . '</span></div>';
		case 3: // Three finished posts (real ones we designed), the middle one just published.
			return '<div class="fx fx-st"><div class="st-p a">' . bx_smm_img( 'q-st-1' ) . '</div>'
				. '<div class="st-p b">' . bx_smm_img( 'q-st-2' ) . '<span class="shine"></span></div>'
				. '<div class="st-p c">' . bx_smm_img( 'q-st-3' ) . '</div>'
				. '<span class="st-ok">' . bx_smm_ic( 'lucide:circle-check' ) . 'Posted</span></div>';
		case 4: // Three stories: question box, poll, link sticker.
			return '<div class="fx fx-sto"><div class="so a">' . bx_smm_img( 'p-sto-a' ) . '<span class="seg"><i></i><i></i><i></i></span><span class="who">' . bx_smm_crest() . 'yourschool <em>2h</em></span><span class="qbox"><b>Ask us anything about admissions</b><i>Type something…</i></span></div>'
				. '<div class="so b">' . bx_smm_img( 'p-sto-b' ) . '<span class="seg"><i></i><i class="run"></i><i></i></span><span class="who">' . bx_smm_crest() . 'yourschool <em>now</em></span><span class="poll"><b>Which club should we start next?</b><span class="op o1"><i></i><em>Robotics</em><s>62%</s></span><span class="op o2"><i></i><em>Music</em><s>38%</s></span></span><span class="tap"></span></div>'
				. '<div class="so c">' . bx_smm_img( 'p-sto-c' ) . '<span class="seg"><i></i><i></i><i></i></span><span class="who">' . bx_smm_crest() . 'yourschool <em>5h</em></span><span class="lnk">' . bx_smm_ic( 'lucide:link' ) . 'Trip photos</span></div>'
				. '<span class="fx-tag t3">' . bx_smm_ic( 'lucide:message-circle-reply' ) . 'Replies open a chat</span></div>';
		default: // YouTube watch page: chapters, and a Short cut from it.
			return '<div class="fx fx-yt"><div class="yt-pl"><div class="scr">' . bx_smm_img( 'l-yt-player' ) . '<span class="crop"></span><span class="ctl"><span class="pbar"><i></i><b class="m1"></b><b class="m2"></b></span><span class="row">' . bx_smm_ic( 'lucide:pause' ) . '<em>1:12 / 4:32 · Student talks</em>' . bx_smm_ic( 'lucide:maximize' ) . '</span></span></div><b class="tt">Parent panel: choosing the right school</b><span class="ch">' . bx_smm_crest() . '<em>Your School<br><i>4.6K subscribers</i></em><span class="sub">Subscribe</span></span></div>'
				. '<div class="yt-chp"><b>Chapters</b><span class="c1">' . bx_smm_img( 'l-yt-ch1' ) . '<em>0:00</em>Lamp lighting</span><span class="c2">' . bx_smm_img( 'l-yt-ch2' ) . '<em>1:12</em>Student talks</span><span class="c3">' . bx_smm_img( 'l-yt-ch3' ) . '<em>3:40</em>Parent Q&amp;A</span></div>'
				. '<span class="yt-short">' . bx_smm_img( 'p-yt-short' ) . '<span>' . bx_smm_ic( 'simple-icons:youtubeshorts' ) . 'Short</span></span></div>';
	}
}

/* ---------------------------------------------------------------------------
 * "Why us": the top of a phone showing the work being done.
 * ------------------------------------------------------------------------- */

/**
 * "Why us" pictures.
 *
 * @param int $i Point.
 * @return string
 */
function bx_smm_why_visual( $i ) {
	switch ( $i ) {
		case 0: // Instagram DMs: a new message comes in and gets a reply.
			$screen = '<div class="ap ap-dm">' . bx_smm_status()
				. '<div class="dm-top">' . bx_smm_ic( 'lucide:arrow-left' ) . '<b>yourschool ' . bx_smm_ic( 'lucide:chevron-down' ) . '</b>' . bx_smm_ic( 'lucide:pen-line' ) . '</div>'
				. '<span class="dm-q">' . bx_smm_ic( 'lucide:search' ) . 'Search</span>'
				. '<div class="dm-h"><b>Messages</b><em>Requests (3)</em></div>'
				. '<div class="dm-list"><span class="r new"><i class="av a1">N</i><span><b>neha.verma</b><em class="sw"><i>Is the bus available from Vaishali?</i><i>You: Yes, route 4 covers Vaishali 👍</i></em></span><i class="dot"></i></span>'
				. '<span class="r"><i class="av a2">R</i><span><b>riya.parent</b><em>You: Sharing the form now 😊 · 4m</em></span>' . bx_smm_ic( 'lucide:camera' ) . '</span>'
				. '<span class="r"><i class="av a3">S</i><span><b>sunita.k</b><em>Seen by your team · 12m</em></span>' . bx_smm_ic( 'lucide:camera' ) . '</span>'
				. '<span class="r"><i class="av a4">K</i><span><b>karan_m</b><em>Loved the sports day reel! · 1h</em></span>' . bx_smm_ic( 'lucide:camera' ) . '</span></div></div>';
			return bx_smm_phone( $screen, 'peek' );
		case 1: // New reel: clips picked from the camera roll, in order.
			$clips = array( array( 's-roll-1', '0:12', '1' ), array( 's-roll-2', '0:08', '' ), array( 's-roll-3', '0:15', '2' ), array( 's-roll-4', '0:06', '' ), array( 's-roll-5', '0:10', '3' ), array( 's-roll-6', '0:21', '' ) );
			$g     = '';
			foreach ( $clips as $c ) {
				$g .= '<span class="cl' . ( $c[2] ? ' pick p' . $c[2] : '' ) . '">' . bx_smm_img( $c[0] ) . '<em>' . $c[1] . '</em><i>' . $c[2] . '</i></span>';
			}
			$screen = '<div class="ap ap-roll">' . bx_smm_status()
				. '<div class="rl-top">' . bx_smm_ic( 'lucide:x' ) . '<b>New reel</b><span class="nx">Next</span></div>'
				. '<div class="rl-h"><b>Recents ' . bx_smm_ic( 'lucide:chevron-down' ) . '</b><em>' . bx_smm_ic( 'lucide:copy' ) . 'Select</em></div>'
				. '<div class="rl-grid">' . $g . '</div></div>';
			return bx_smm_phone( $screen, 'peek' );
		case 2: // The link in the post opens a page with the same photo and words.
			return '<div class="wx wx-match"><div class="mp">' . bx_smm_img( 'p-match' ) . '<span class="who">' . bx_smm_crest() . 'yourschool</span><b>Admissions open<br>2027–28</b><span class="lnk">' . bx_smm_ic( 'lucide:link' ) . 'yourschool.in</span><span class="tap"></span></div>'
				. '<span class="go">' . bx_smm_ic( 'lucide:arrow-right' ) . '</span>'
				. '<div class="br"><span class="url">' . bx_smm_ic( 'lucide:lock' ) . 'yourschool.in/admissions</span><div class="hero">' . bx_smm_img( 'l-match' ) . '<b>Admissions open<br>2027–28</b></div><span class="f"><i>Parent’s name</i><i>Phone</i></span><span class="btn">Enquire now</span></div>'
				. '<span class="ok">' . bx_smm_ic( 'lucide:check' ) . 'Same photo, same words</span></div>';
		default: // Instagram Insights for the month, and next month's plan from it.
			$rows = array( array( 'lucide:bookmark', 'Saves', '1,284', '32%' ), array( 'lucide:send', 'Shares', '418', '18%' ), array( 'lucide:message-circle', 'DMs', '96', '41%' ), array( 'lucide:link', 'Link clicks', '132', '26%' ), array( 'lucide:inbox', 'Enquiries', '21', '40%' ) );
			$o    = '';
			foreach ( $rows as $k => $r ) {
				$o .= '<span class="r" style="--d:' . $k . '">' . bx_smm_ic( $r[0] ) . '<em>' . $r[1] . '</em><b>' . $r[2] . '</b><i>' . bx_smm_ic( 'lucide:trending-up' ) . $r[3] . '</i></span>';
			}
			$screen = '<div class="ap ap-ins">' . bx_smm_status()
				. '<div class="in-top">' . bx_smm_ic( 'lucide:arrow-left' ) . '<b>Insights</b>' . bx_smm_ic( 'lucide:calendar' ) . '</div>'
				. '<div class="in-push"><span class="app">' . bx_smm_ic( 'lucide:calendar-check' ) . '</span><span><b>December plan ready</b>4 more reels like “Respect”, 2 parent Q&amp;As</span></div>'
				. '<div class="in-rng"><b>Last 30 days ' . bx_smm_ic( 'lucide:chevron-down' ) . '</b><em>1 Nov – 30 Nov</em></div>'
				. '<div class="in-h"><b>What people did</b><em>vs. October</em></div>'
				. '<div class="in-list">' . $o . '</div></div>';
			return bx_smm_phone( $screen, 'peek' );
	}
}
