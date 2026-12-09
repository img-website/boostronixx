<?php
/**
 * Social Media Marketing page (template page-social-media-marketing.php):
 * ACF fields, the doc's copy as defaults, and the section renderers.
 *
 * Rebuilt from the "smm" tab of the content doc (Dec 2026). Every text is an
 * editable field whose default is the doc's copy; repeaters fall back to the
 * same defaults while empty (bx_dm_rows). New field names start with smm_.
 * The final CTA keeps its old social_media_marketing_cta_* fields (the doc
 * says "no change"). The animated pictures live in
 * inc/acf/social-media-marketing-visuals.php.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'bx_acf_social_media_marketing' );
/**
 * Register the Social Media Marketing field group.
 */
function bx_acf_social_media_marketing() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$tab  = static function ( $key, $label ) {
		return array( 'key' => 'tab_smm_' . $key, 'label' => $label, 'type' => 'tab' );
	};
	$txt  = static function ( $name, $label, $default, $type = 'text', $extra = array() ) {
		return array_merge( array( 'key' => 'f_' . $name, 'name' => $name, 'label' => $label, 'type' => $type, 'default_value' => $default ), $extra );
	};
	$link = static function ( $name, $label, $title, $url ) {
		return array( 'key' => 'f_' . $name, 'name' => $name, 'label' => $label, 'type' => 'link', 'return_format' => 'array', 'instructions' => 'Default: "' . $title . '" → ' . $url );
	};
	$rep  = static function ( $name, $label, array $subs, $note = 'Leave empty to keep the default rows.' ) {
		$sub_fields = array();
		foreach ( $subs as $s ) {
			$sub_fields[] = array( 'key' => 'f_' . $name . '_' . $s[0], 'name' => $s[0], 'label' => $s[1], 'type' => isset( $s[2] ) ? $s[2] : 'text' ) + ( isset( $s[3] ) ? $s[3] : array() );
		}
		return array( 'key' => 'f_' . $name, 'name' => $name, 'label' => $label, 'type' => 'repeater', 'layout' => 'block', 'instructions' => $note, 'button_label' => 'Add row', 'sub_fields' => $sub_fields );
	};
	$html = array( 'instructions' => 'Links allowed: <a href="/page/">text</a>.' );
	$ta   = static function ( $rows ) {
		return array( 'rows' => $rows );
	};
	$d    = bx_smm_defaults();

	acf_add_local_field_group(
		array(
			'key'      => 'group_social-media-marketing',
			'title'    => 'Social Media Marketing Page Content',
			'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-social-media-marketing.php' ) ) ),
			'position' => 'normal',
			'fields'   => array(
				$tab( 'hero', 'Hero' ),
				$txt( 'smm_hero_eyebrow', 'Eyebrow', $d['hero_eyebrow'] ),
				$txt( 'smm_hero_h1', 'H1 (before the orange words)', $d['hero_h1'] ),
				$txt( 'smm_hero_h1_accent', 'H1 — orange words', $d['hero_h1_accent'] ),
				$txt( 'smm_hero_text', 'Intro', $d['hero_text'], 'textarea', $ta( 3 ) ),
				$link( 'smm_hero_cta1', 'Primary button', 'Plan my social media', '/contact/' ),
				$link( 'smm_hero_cta2', 'Second button', 'Chat on WhatsApp', 'https://wa.me/918058212202' ),

				$tab( 'plat', 'Platforms' ),
				$txt( 'smm_plat_eyebrow', 'Eyebrow', $d['plat_eyebrow'] ),
				$txt( 'smm_plat_heading', 'Heading', $d['plat_heading'] ),
				$txt( 'smm_plat_text', 'Intro', $d['plat_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_plat_items', 'Platforms (4; the picture follows the position: Instagram, Facebook, LinkedIn, YouTube)', array( array( 'title', 'Platform' ), array( 'text', 'Text', 'textarea', $ta( 3 ) ) ) ),

				$tab( 'reels', 'Reels' ),
				$txt( 'smm_reels_eyebrow', 'Eyebrow', $d['reels_eyebrow'] ),
				$txt( 'smm_reels_heading', 'Heading', $d['reels_heading'] ),
				$txt( 'smm_reels_text', 'Intro', $d['reels_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_reels', 'Instagram reels (3)', array( array( 'url', 'Reel link (https://www.instagram.com/…/reel/…/)', 'url' ), array( 'views', 'Views (e.g. 20.3K)' ) ) ),

				$tab( 'chal', 'Challenges' ),
				$txt( 'smm_chal_eyebrow', 'Eyebrow', $d['chal_eyebrow'] ),
				$txt( 'smm_chal_heading', 'Heading', $d['chal_heading'] ),
				$txt( 'smm_chal_text', 'Intro', $d['chal_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_chal_rows', 'Rows (challenge → our approach)', array( array( 'title', 'Challenge (short)' ), array( 'challenge', 'Challenge (detail)', 'textarea', $ta( 2 ) ), array( 'approach', 'Our approach (links allowed)', 'textarea', $ta( 3 ) ) ) ),

				$tab( 'band', 'CTA band' ),
				$txt( 'smm_band_heading', 'Heading', $d['band_heading'] ),
				$txt( 'smm_band_text', 'Text', $d['band_text'], 'textarea', $ta( 2 ) ),
				$link( 'smm_band_button', 'Button', 'Discuss my social media', '/contact/' ),
				array( 'key' => 'f_smm_band_image', 'name' => 'smm_band_image', 'label' => 'Image (optional; transparent PNG/WebP looks best)', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ),

				$tab( 'create', 'What we create' ),
				$txt( 'smm_create_eyebrow', 'Eyebrow', $d['create_eyebrow'] ),
				$txt( 'smm_create_heading', 'Heading', $d['create_heading'] ),
				$txt( 'smm_create_text', 'Intro', $d['create_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_create_items', 'Formats (6; the picture follows the position)', array( array( 'title', 'Format' ), array( 'text', 'Text', 'textarea', $ta( 3 ) ) ) ),

				$tab( 'price', 'Cost' ),
				$txt( 'smm_price_eyebrow', 'Eyebrow', $d['price_eyebrow'] ),
				$txt( 'smm_price_heading', 'Heading', $d['price_heading'] ),
				$txt( 'smm_price_text', 'Intro', $d['price_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_pt_plans', 'Plans (table columns, max 3)', array( array( 'name', 'Plan' ), array( 'price', 'Price (per month)' ), array( 'recommended', 'Recommended', 'true_false', array( 'ui' => 1 ) ), array( 'button', 'Button text' ) ) ),
				$rep( 'smm_pt_rows', 'Table rows (type — where a plan does not include it)', array( array( 'service', 'Service' ), array( 'plan_1', 'Plan 1' ), array( 'plan_2', 'Plan 2' ), array( 'plan_3', 'Plan 3' ) ) ),
				$link( 'smm_price_button', 'Button under the table', 'Request a proposal', '/contact/' ),

				$tab( 'work', 'Our work' ),
				$txt( 'smm_work_eyebrow', 'Eyebrow', $d['work_eyebrow'] ),
				$txt( 'smm_work_heading', 'Heading', $d['work_heading'] ),
				$txt( 'smm_work_text', 'Intro', $d['work_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_work_items', 'Clients (2)', array( array( 'name', 'Client' ), array( 'place', 'Place / type' ), array( 'challenge', 'Challenge (one per line)', 'textarea', $ta( 3 ) ), array( 'approach', 'Our approach (one per line)', 'textarea', $ta( 3 ) ), array( 'link_label', 'Link text' ), array( 'link_url', 'Link URL' ) ) ),

				$tab( 'impact', 'Business impact' ),
				$txt( 'smm_impact_eyebrow', 'Eyebrow', $d['impact_eyebrow'] ),
				$txt( 'smm_impact_heading', 'Heading', $d['impact_heading'] ),
				$txt( 'smm_impact_text', 'Intro', $d['impact_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_impact_items', 'Steps (6)', array( array( 'title', 'Step' ), array( 'text', 'Text', 'textarea', $ta( 3 ) ) ) ),

				$tab( 'ind', 'Industries' ),
				$txt( 'smm_ind_eyebrow', 'Eyebrow', $d['ind_eyebrow'] ),
				$txt( 'smm_ind_heading', 'Heading', $d['ind_heading'] ),
				$txt( 'smm_ind_text', 'Intro', $d['ind_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_ind_items', 'Industries (4; the picture follows the position)', array( array( 'title', 'Title' ), array( 'text', 'Text (links allowed)', 'textarea', $ta( 3 ) ), array( 'link_label', 'Button text' ), array( 'link_url', 'Button link' ) ) ),

				$tab( 'rel', 'Other services' ),
				$txt( 'smm_rel_eyebrow', 'Eyebrow', $d['rel_eyebrow'] ),
				$txt( 'smm_rel_heading', 'Heading', $d['rel_heading'] ),
				$txt( 'smm_rel_text', 'Intro', $d['rel_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_rel_items', 'Services (5)', array( array( 'title', 'Title' ), array( 'text', 'Text', 'textarea', $ta( 3 ) ), array( 'link_label', 'Link text' ), array( 'link_url', 'Link URL' ) ) ),

				$tab( 'why', 'Why us' ),
				$txt( 'smm_why_eyebrow', 'Eyebrow', $d['why_eyebrow'] ),
				$txt( 'smm_why_heading', 'Heading', $d['why_heading'] ),
				$rep( 'smm_why_items', 'Points (4; the picture follows the position)', array( array( 'title', 'Title' ), array( 'text', 'Text', 'textarea', $ta( 3 ) ) ) ),

				$tab( 'proc', 'Process' ),
				$txt( 'smm_proc_eyebrow', 'Eyebrow', $d['proc_eyebrow'] ),
				$txt( 'smm_proc_heading', 'Heading', $d['proc_heading'] ),
				$txt( 'smm_proc_text', 'Intro', $d['proc_text'], 'textarea', $ta( 2 ) ),
				$rep( 'smm_proc_steps', 'Steps (6)', array( array( 'title', 'Title' ), array( 'text', 'Text', 'textarea', $ta( 3 ) ) ) ),

				$tab( 'faq', 'FAQ' ),
				$txt( 'smm_faq_heading', 'Heading', $d['faq_heading'] ),
				$rep( 'smm_faq', 'Questions (also used for the FAQ schema; links allowed in answers)', array( array( 'question', 'Question' ), array( 'answer', 'Answer', 'textarea', $ta( 3 ) ) ) ),

				$tab( 'cta', 'Final CTA' ),
				$txt( 'social_media_marketing_cta_heading', 'Heading', 'Make your brand impossible to scroll past' ),
				$txt( 'social_media_marketing_cta_text', 'Text', "Let's plan a month of content and show you what consistent, on-brand social can do.", 'textarea', $ta( 3 ) ),
				array( 'key' => 'f_social_media_marketing_cta_button', 'name' => 'social_media_marketing_cta_button', 'label' => 'Primary button', 'type' => 'link', 'return_format' => 'array' ),
				array( 'key' => 'f_social_media_marketing_cta_button2', 'name' => 'social_media_marketing_cta_button_secondary', 'label' => 'Secondary button', 'type' => 'link', 'return_format' => 'array' ),
			),
		)
	);
}

/**
 * Doc copy (single fields). Repeater defaults live with their renderers.
 *
 * @return array
 */
function bx_smm_defaults() {
	return array(
		'hero_eyebrow'   => 'Strategy · Content · Community',
		'hero_h1'        => 'Social Media Marketing Company in Jaipur that Turns ',
		'hero_h1_accent' => 'Followers into Enquiries',
		'hero_text'      => 'BoostronixX is a social media marketing company in Jaipur that plans, creates and manages your Instagram, Facebook, LinkedIn and YouTube, from reels and carousels to replies in your DMs. We work with schools, hospitals, builders and D2C brands, and we judge each month by the enquiries it brings, not by likes.',
		'plat_eyebrow'   => 'Platforms we serve',
		'plat_heading'   => 'Platforms we manage for your business',
		'plat_text'      => 'Each platform reaches people in a different mood, so we don’t post the same thing everywhere. As a social media marketing agency in Jaipur, we give each platform its own job.',
		'reels_eyebrow'  => 'Social media content creation',
		'reels_heading'  => 'We plan, shoot and edit your reels',
		'reels_text'     => 'As a social media agency, we turn raw footage from your school, clinic, project site or store into finished reels. Here are three we made for Mount Litera Zee School, Alwar.',
		'chal_eyebrow'   => 'Challenges and our approach',
		'chal_heading'   => 'Why isn’t social media working for your business?',
		'chal_text'      => 'Social media takes time every week, and it should bring customers. Whether you post yourself or have used a social media agency in Jaipur, these six problems usually stand in the way.',
		'band_heading'   => 'Let’s look at your social media together',
		'band_text'      => 'Share your Instagram or Facebook page and the result you want. We’ll review your recent posts and tell you what to change first. No cost, no obligation.',
		'create_eyebrow' => 'What we create',
		'create_heading' => 'Content we create for your social media',
		'create_text'    => 'Our social media marketing services in Jaipur cover six formats. Each does a different job, so a good month mixes them instead of repeating one.',
		'price_eyebrow'  => 'Cost',
		'price_heading'  => 'What decides the cost of social media marketing in Jaipur?',
		'price_text'     => 'As a social media marketing company in Jaipur, we price by how much work your accounts need each month. These are the factors that change it:',
		'work_eyebrow'   => 'Our work',
		'work_heading'   => 'Our social media work',
		'work_text'      => 'Two schools in Alwar whose social media we have worked on: what wasn’t working before, and what we changed.',
		'impact_eyebrow' => 'Business impact',
		'impact_heading' => 'How social media marketing turns into business growth',
		'impact_text'    => 'Social media pays off when each activity is tied to a step a customer takes before buying. This is how that chain works.',
		'ind_eyebrow'    => 'Industries we serve',
		'ind_heading'    => 'How social media works in your industry',
		'ind_text'       => 'Home buyers, patients, parents and online shoppers each decide in their own way, so a good social media agency in Jaipur plans differently for each. Here’s how we do it for your industry.',
		'rel_eyebrow'    => 'Other services',
		'rel_heading'    => 'Services that work alongside social media',
		'rel_text'       => 'Social media works better when the rest of your marketing pulls in the same direction. These services are often added to it.',
		'why_eyebrow'    => 'Why BoostronixX',
		'why_heading'    => 'Why choose BoostronixX as your social media marketing company in Jaipur',
		'proc_eyebrow'   => 'Our process',
		'proc_heading'   => 'How we run your social media',
		'proc_text'      => 'Here’s what happens after you choose us, from the first call about your business to the report you get every month.',
		'faq_heading'    => 'Social media marketing questions, answered',
	);
}

/**
 * A single field with the doc default.
 *
 * @param string $key Default key (without the smm_ prefix).
 * @return string
 */
function bx_smm_text( $key ) {
	$d = bx_smm_defaults();
	return (string) bx_field( 'smm_' . $key, false, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/**
 * Section head: eyebrow, H2 (title-cased) and an intro.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $heading Heading.
 * @param string $intro   Intro (links allowed).
 * @param string $id      H2 id.
 * @param string $class   Extra wrapper class.
 */
function bx_smm_head( $eyebrow, $heading, $intro = '', $id = '', $class = 'smm-head-c' ) {
	printf(
		'<div class="smm-head %1$s"><p class="reveal smm-eyebrow">%2$s</p><h2%3$s class="reveal font-display text-3xl sm:text-5xl tt leading-tight">%4$s</h2>%5$s</div>',
		esc_attr( $class ),
		esc_html( $eyebrow ),
		$id ? ' id="' . esc_attr( $id ) . '"' : '',
		esc_html( bx_dm_tc( $heading ) ),
		'' !== $intro ? '<p class="reveal smm-intro" data-delay="1">' . bx_dm_kses( $intro ) . '</p>' : '' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bx_dm_kses.
	);
}

/**
 * Lines of a textarea.
 *
 * @param string $text Text.
 * @return array
 */
function bx_smm_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}

/* ---------------------------------------------------------------------------
 * Platforms
 * ------------------------------------------------------------------------- */

/**
 * Default platforms.
 *
 * @return array
 */
function bx_smm_plat_defaults() {
	return array(
		array( 'title' => 'Instagram', 'text' => 'Where many people in Jaipur discover local brands, schools and clinics. Reels reach new people, carousels explain your offer and stories keep followers talking. Many enquiries arrive here as DMs.' ),
		array( 'title' => 'Facebook', 'text' => 'Still strong with parents, families and older audiences in Jaipur and nearby towns. We use it for community posts, events and local groups, where people ask each other for recommendations.' ),
		array( 'title' => 'LinkedIn', 'text' => 'For B2B services, founders and hiring. Posts from your founder, doctors or senior team build credibility with partners, institutions and job seekers, which matters more here than reach.' ),
		array( 'title' => 'YouTube', 'text' => 'Shorts reach new viewers, while longer videos such as campus tours, project walkthroughs and doctor explainers keep working for months because people find them in search.' ),
	);
}

/**
 * Platform cards.
 */
function bx_smm_render_platforms() {
	$meta = array(
		array( 'ig', 'simple-icons:instagram', 'Discovery & DMs' ),
		array( 'fb', 'simple-icons:facebook', 'Community & groups' ),
		array( 'li', 'simple-icons:linkedin', 'Credibility' ),
		array( 'yt', 'simple-icons:youtube', 'Search & watch time' ),
	);
	foreach ( bx_dm_rows( 'smm_plat_items', array( 'title', 'text' ), bx_smm_plat_defaults() ) as $i => $p ) {
		$m = isset( $meta[ $i ] ) ? $meta[ $i ] : $meta[0];
		printf(
			'<article class="smm-plat p-%1$s reveal"%2$s><div class="smm-plat-vis" aria-hidden="true">%3$s</div><div class="smm-plat-body"><span class="smm-plat-tag"><iconify-icon icon="%4$s" aria-hidden="true"></iconify-icon>%5$s</span><h3>%6$s</h3><p>%7$s</p></div></article>',
			esc_attr( $m[0] ),
			$i ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			bx_smm_plat_visual( $m[0] ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			esc_attr( $m[1] ),
			esc_html( $m[2] ),
			esc_html( $p['title'] ),
			esc_html( $p['text'] )
		);
	}
}

/* ---------------------------------------------------------------------------
 * Reels: our own player in a phone, playing the reel files we host
 * ------------------------------------------------------------------------- */

/**
 * The reels we host (assets/img/smm-reel-N.mp4 + poster), keyed by
 * Instagram shortcode. Likes, comments and captions read from the public
 * posts on 9 Dec 2026; views are the counts given in the content doc.
 *
 * @return array
 */
function bx_smm_hosted_reels() {
	return array(
		'DdG66a2I9l-' => array( 'n' => 1, 'likes' => '409', 'comments' => '3', 'caption' => 'The values that truly matter are often taught through the smallest acts. 💙' ),
		'DcJmwJZzaBR' => array( 'n' => 2, 'likes' => '194', 'comments' => '3', 'caption' => 'A school’s true success lies in the confidence it builds in every child. 💙' ),
		'Dc5Ly8qqH6J' => array( 'n' => 4, 'likes' => '279', 'comments' => '8', 'caption' => 'A school is built with walls, but it comes alive through its teachers. ✨' ),
	);
}

/**
 * Reel cards. A hosted reel plays in our own player (smm.js loads the video
 * only when the section is near and plays the one in view, muted). A reel
 * with no hosted file falls back to Instagram's embed.
 */
function bx_smm_render_reels() {
	$defaults = array(
		array( 'url' => 'https://www.instagram.com/reel/DdG66a2I9l-/', 'views' => '76.8K' ),
		array( 'url' => 'https://www.instagram.com/reel/DcJmwJZzaBR/', 'views' => '65.8K' ),
		array( 'url' => 'https://www.instagram.com/reel/Dc5Ly8qqH6J/', 'views' => '20.3K' ),
	);
	$hosted   = bx_smm_hosted_reels();
	$profile  = 'https://www.instagram.com/mlzs_alwar/';
	$ic       = static function ( $i ) {
		return '<iconify-icon icon="' . esc_attr( $i ) . '" aria-hidden="true"></iconify-icon>';
	};
	foreach ( bx_dm_rows( 'smm_reels', array( 'url', 'views' ), $defaults ) as $i => $r ) {
		// Instagram links come as /reel/ID/ or /username/reel/ID/; keep the ID.
		if ( ! preg_match( '#instagram\.com/(?:[^/]+/)?(reel|p|tv)/([A-Za-z0-9_-]+)#', (string) $r['url'], $m ) ) {
			continue;
		}
		$id    = $m[2];
		$url   = 'https://www.instagram.com/' . ( 'p' === $m[1] ? 'p' : 'reel' ) . '/' . $id . '/';
		$delay = $i ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '';
		$views = '<span class="smm-reel-views">' . $ic( 'lucide:eye' ) . '<b>' . esc_html( $r['views'] ) . '</b> views</span>';
		$h     = isset( $hosted[ $id ] ) ? $hosted[ $id ] : null;
		$file  = $h ? '/assets/img/smm-reel-' . $h['n'] : '';
		if ( ! $h || ! file_exists( BX_DIR . $file . '.mp4' ) ) {
			printf(
				'<figure class="smm-reel reveal"%1$s><div class="smm-reel-embed"><blockquote class="instagram-media" data-instgrm-permalink="%2$s?utm_source=ig_embed" data-instgrm-version="14"><a href="%2$s" target="_blank" rel="noopener">Watch this reel on Instagram</a></blockquote></div><p class="smm-reel-ig">%3$s</p></figure>',
				$delay, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from an int.
				esc_url( $url ),
				$views // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			);
			continue;
		}
		$cap    = $h['caption'];
		$screen = '<div class="rp">'
			. '<video playsinline muted loop preload="none" poster="' . esc_url( BX_URI . $file . '-poster.webp' ) . '" data-src="' . esc_url( BX_URI . $file . '.mp4' ) . '" aria-label="' . esc_attr( 'Reel by @mlzs_alwar: ' . $cap ) . '"></video>'
			. '<span class="rp-shade" aria-hidden="true"></span>'
			. '<div class="ap-sb" aria-hidden="true"><b>9:41</b><span>' . $ic( 'lucide:signal' ) . $ic( 'lucide:wifi' ) . $ic( 'lucide:battery-full' ) . '</span></div>'
			. '<button type="button" class="rp-hit" aria-label="' . esc_attr( 'Play reel: ' . $cap ) . '"><span class="pl">' . $ic( 'lucide:play' ) . '</span></button>'
			. '<div class="rp-top">' . $views . '<button type="button" class="rp-mute" aria-pressed="false"><span class="off">' . $ic( 'lucide:volume-x' ) . '</span><span class="on">' . $ic( 'lucide:volume-2' ) . '</span><span class="sr-only">Sound</span></button></div>'
			. '<div class="rp-rail"><span>' . $ic( 'lucide:heart' ) . '<em>' . esc_html( $h['likes'] ) . '<span class="sr-only"> likes</span></em></span><span>' . $ic( 'lucide:message-circle' ) . '<em>' . esc_html( $h['comments'] ) . '<span class="sr-only"> comments</span></em></span><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="Open this reel on Instagram">' . $ic( 'lucide:send' ) . '</a><span>' . $ic( 'lucide:bookmark' ) . '</span></div>'
			. '<div class="rp-foot"><div class="acc"><a href="' . esc_url( $profile ) . '" target="_blank" rel="noopener"><img src="' . esc_url( BX_URI . '/assets/img/smm-mlzs-avatar.webp' ) . '" alt="" width="96" height="96" loading="lazy" decoding="async" /><b>mlzs_alwar</b></a><a class="fl" href="' . esc_url( $profile ) . '" target="_blank" rel="noopener" aria-label="Follow mlzs_alwar on Instagram">Follow</a></div><p>' . esc_html( $cap ) . '</p><span class="au">' . $ic( 'lucide:music-2' ) . 'mlzs_alwar · Original audio</span></div>'
			. '<span class="rp-bar" aria-hidden="true"><i></i></span>'
			. '</div>';
		printf(
			'<figure class="smm-reel reveal"%1$s data-reel>%2$s</figure>',
			$delay, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from an int.
			bx_smm_phone( $screen ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		);
	}
}

/* ---------------------------------------------------------------------------
 * Challenges → our approach (numbered pairs)
 * ------------------------------------------------------------------------- */

/**
 * Default rows (doc table).
 *
 * @return array
 */
function bx_smm_chal_defaults() {
	return array(
		array( 'title' => 'Low engagement', 'challenge' => 'Posts get a few likes from staff and friends, but no comments, saves or shares.', 'approach' => 'Reels that hook in the first two seconds and posts that answer real questions instead of event photo dumps, one of the <a href="/blog/instagram-marketing-mistakes-to-avoid-for-schools/">Instagram mistakes schools make</a>.' ),
		array( 'title' => 'Inconsistent content', 'challenge' => 'The page goes quiet in busy months, then fills up with rushed posts.', 'approach' => 'A monthly content calendar that you approve in advance, with posts produced in batches, so the page stays active even when your team has no time.' ),
		array( 'title' => 'Poor reach', 'challenge' => 'Followers have stopped growing and new people never see your posts.', 'approach' => 'Reels and shorts built for reach, with location tags, local topics people in Jaipur care about and timely trends, so new people find your page.' ),
		array( 'title' => 'No clear content strategy', 'challenge' => 'Posts go up with no idea who they are for or what they should achieve.', 'approach' => 'We start by <a href="/blog/how-to-define-your-target-audience/">defining your target audience</a> and the one action you want from them, then build three or four content pillars that every post fits into.' ),
		array( 'title' => 'Low-quality leads', 'challenge' => 'DMs and form fills from students, job seekers or people far outside your budget.', 'approach' => 'Posts that say clearly who the offer is for, and qualifying questions in DMs and enquiry forms, so fewer unsuitable enquiries reach your team.' ),
		array( 'title' => 'Attention that never becomes an enquiry', 'challenge' => 'People watch and like, but never call.', 'approach' => 'Every post ends with one next step, like a WhatsApp chat or a call. Linked pages match the post, because a mismatch is where <a href="/blog/why-your-landing-pages-are-not-converting-visitors/">most landing pages lose visitors</a>.' ),
	);
}

/**
 * Challenge → approach rows (a real table, styled as numbered pairs).
 */
function bx_smm_render_challenges() {
	$icons = array( 'lucide:heart-crack', 'lucide:calendar-x', 'lucide:eye-off', 'lucide:compass', 'lucide:filter-x', 'lucide:phone-off' );
	echo '<div class="smm-ch reveal"><table class="smm-ch-table"><caption class="sr-only">Social media challenges and the BoostronixX approach</caption><thead><tr><th scope="col"><span class="smm-ch-hd ch"><iconify-icon icon="lucide:triangle-alert" aria-hidden="true"></iconify-icon>Challenges</span></th><th scope="col" class="smm-ch-mid"><span class="sr-only">Number</span></th><th scope="col"><span class="smm-ch-hd ap"><iconify-icon icon="lucide:sparkles" aria-hidden="true"></iconify-icon>BoostronixX approach</span></th></tr></thead><tbody>';
	foreach ( bx_dm_rows( 'smm_chal_rows', array( 'title', 'challenge', 'approach' ), bx_smm_chal_defaults() ) as $i => $r ) {
		printf(
			'<tr style="--i:%1$d"><td class="smm-ch-c"><span class="smm-ch-ic" aria-hidden="true"><iconify-icon icon="%2$s"></iconify-icon></span><span><b>%3$s</b>%4$s</span></td><th scope="row" class="smm-ch-n"><span>%5$s</span></th><td class="smm-ch-a"><span>%6$s</span></td></tr>',
			(int) $i,
			esc_attr( isset( $icons[ $i ] ) ? $icons[ $i ] : 'lucide:circle-alert' ),
			esc_html( $r['title'] ),
			esc_html( $r['challenge'] ),
			esc_html( sprintf( '%02d', $i + 1 ) ),
			bx_dm_kses( $r['approach'] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bx_dm_kses.
		);
	}
	echo '</tbody></table></div>';
}

/* ---------------------------------------------------------------------------
 * What we create (6 formats)
 * ------------------------------------------------------------------------- */

/**
 * Default formats.
 *
 * @return array
 */
function bx_smm_create_defaults() {
	return array(
		array( 'title' => 'Reels marketing', 'text' => 'Short vertical videos are the quickest way to reach people who don’t follow you yet. We write the hook, plan the shots, film or edit your footage and add captions, so each reel still works with the sound off.' ),
		array( 'title' => 'Meme marketing', 'text' => 'Light-hearted posts that ride a trend, a festival or a local moment while it’s still fresh. People share them, carrying your name to new audiences for free. We keep them on-brand and never offensive.' ),
		array( 'title' => 'Carousel posts', 'text' => 'Swipe-through posts that explain something step by step, such as an admission process, a treatment or a floor plan. People save them, and saves tell Instagram the post is worth showing to more people.' ),
		array( 'title' => 'Static creative posts', 'text' => 'Single images for announcements, offers, results and events, designed in your colours so the grid looks consistent. They are quick to produce and right for news that needs to be seen at a glance.' ),
		array( 'title' => 'Stories and interactive content', 'text' => 'Polls, quizzes, question boxes and countdowns that get followers to tap and reply. Stories keep you in front of people who already follow you, and every reply opens a conversation that can become an enquiry.' ),
		array( 'title' => 'Video and short-form content', 'text' => 'Longer videos for YouTube and Facebook, such as campus tours, project walkthroughs, doctor explainers and product demos, plus Shorts cut from them. They answer the detailed questions people have before they decide.' ),
	);
}

/**
 * Format cards.
 */
function bx_smm_render_create() {
	foreach ( bx_dm_rows( 'smm_create_items', array( 'title', 'text' ), bx_smm_create_defaults() ) as $i => $c ) {
		printf(
			'<article class="smm-fmt f%1$d reveal"%2$s><div class="smm-fmt-vis" aria-hidden="true">%3$s</div><div class="smm-fmt-body"><span class="smm-fmt-no" aria-hidden="true">%4$s</span><h3>%5$s</h3><p>%6$s</p></div></article>',
			(int) $i + 1,
			$i ? ' data-delay="' . (int) min( $i % 3, 2 ) . '"' : '',
			bx_smm_create_visual( (int) $i ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			esc_html( sprintf( '%02d', $i + 1 ) ),
			esc_html( bx_dm_tc( $c['title'] ) ),
			esc_html( $c['text'] )
		);
	}
}

/* ---------------------------------------------------------------------------
 * Cost (shared comparison table)
 * ------------------------------------------------------------------------- */

/**
 * Plans (columns).
 *
 * @return array
 */
function bx_smm_pt_plans() {
	$defaults = array(
		array( 'name' => 'Starter', 'price' => '₹20,000 – ₹30,000', 'recommended' => 0, 'button' => 'Get Quote' ),
		array( 'name' => 'Growth', 'price' => '₹30,000 – ₹40,000', 'recommended' => 1, 'button' => 'Get Quote' ),
		array( 'name' => 'Advanced', 'price' => '₹40,000+', 'recommended' => 0, 'button' => 'Get Quote' ),
	);
	$plans = array_values(
		array_filter(
			bx_dm_rows( 'smm_pt_plans', array( 'name', 'price', 'recommended', 'button' ), $defaults ),
			static function ( $p ) {
				return '' !== trim( (string) $p['name'] );
			}
		)
	);
	return $plans ? array_slice( $plans, 0, 3 ) : $defaults;
}

/**
 * Rows (services), from the doc's cost sheet.
 *
 * @return array
 */
function bx_smm_pt_rows() {
	$defaults = array(
		array( 'service' => 'Social Media Strategy', 'plan_1' => 'Monthly content strategy', 'plan_2' => 'Detailed strategy', 'plan_3' => 'Advanced growth strategy' ),
		array( 'service' => 'Social Media Account Management', 'plan_1' => '1 platform', 'plan_2' => '2 platforms', 'plan_3' => '4 platforms' ),
		array( 'service' => 'Content Creation (Static & Carousel)', 'plan_1' => '8 posts a month', 'plan_2' => '12 posts a month', 'plan_3' => '16 posts a month' ),
		array( 'service' => 'Reels & Video Editing', 'plan_1' => '2 reels a month', 'plan_2' => '4 reels a month', 'plan_3' => '7 reels a month' ),
		array( 'service' => 'Professional Photoshoot & Video Shoot', 'plan_1' => '—', 'plan_2' => '1 shoot a month', 'plan_3' => '2 shoots a month' ),
		array( 'service' => 'Stories & Daily Updates', 'plan_1' => '4 a month', 'plan_2' => '8 a month', 'plan_3' => '12+ a month' ),
		array( 'service' => 'Trend & Meme Marketing', 'plan_1' => 'Basic trends', 'plan_2' => '2 meme posts a month', 'plan_3' => '4 meme posts a month' ),
		array( 'service' => 'Performance Tracking & Reporting', 'plan_1' => 'Monthly report', 'plan_2' => 'Detailed report', 'plan_3' => 'Advanced analytics & optimisation' ),
		array( 'service' => 'Content Calendar & Publishing', 'plan_1' => 'Monthly calendar + scheduling', 'plan_2' => 'Strategic calendar + scheduling', 'plan_3' => 'Campaign-based calendar + publishing' ),
	);
	$rows = array_values(
		array_filter(
			bx_dm_rows( 'smm_pt_rows', array( 'service', 'plan_1', 'plan_2', 'plan_3' ), $defaults ),
			static function ( $r ) {
				return '' !== trim( (string) $r['service'] );
			}
		)
	);
	return $rows ? $rows : $defaults;
}

/**
 * Icon for a cost row, picked from its name.
 *
 * @param string $service Row name.
 * @return string
 */
function bx_smm_pt_icon( $service ) {
	$map = array(
		'strategy'    => 'lucide:compass',
		'management'  => 'lucide:layout-grid',
		'carousel'    => 'lucide:gallery-horizontal',
		'reels'       => 'lucide:clapperboard',
		'shoot'       => 'lucide:camera',
		'stories'     => 'lucide:circle-dashed',
		'meme'        => 'lucide:laugh',
		'report'      => 'lucide:bar-chart-3',
		'calendar'    => 'lucide:calendar-days',
	);
	$s = strtolower( (string) $service );
	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $s, $needle ) ) {
			return $icon;
		}
	}
	return 'lucide:check';
}

/* ---------------------------------------------------------------------------
 * Our work (Kidzee + Mount Litera Zee School)
 * ------------------------------------------------------------------------- */

/**
 * Default clients.
 *
 * @return array
 */
function bx_smm_work_defaults() {
	return array(
		array( 'name' => 'Kidzee', 'place' => 'Alwar · Preschool', 'challenge' => "The school was hardly active on social media, so parents rarely saw what happened on campus.\nThe few reels it did post got very little reach, so new families in Alwar rarely came across it.", 'approach' => "Planned a monthly calendar of campus life, events and teacher introductions to keep the page active.\nRebuilt the reels to hook viewers in two seconds, with captions so they work with the sound off.", 'link_label' => 'See the Kidzee case study', 'link_url' => '/portfolio/kidzee/' ),
		array( 'name' => 'Mount Litera Zee School', 'place' => 'Alwar · CBSE school', 'challenge' => "Most posts were event photos, so parents saw campus life but not what made the school different.\nThe Litera Octave approach was hard to explain in a post, so parents rarely understood it.", 'approach' => "Filmed reels on campus with our own team: classrooms, sports, arts and the teachers behind them.\nExplained the Litera Octave approach in short reels and carousels, in the words parents use.", 'link_label' => 'See @mlzs_alwar on Instagram', 'link_url' => 'https://www.instagram.com/mlzs_alwar/' ),
	);
}

/**
 * Portfolio image for a client from the home page's work list.
 *
 * @param string $needle Part of the project title.
 * @param string $fallback Fallback URL.
 * @return string
 */
function bx_smm_work_image( $needle, $fallback ) {
	$front = (int) get_option( 'page_on_front' );
	$rows  = function_exists( 'get_field' ) ? get_field( 'work_projects', $front ) : false;
	foreach ( is_array( $rows ) ? $rows : array() as $r ) {
		if ( false !== stripos( (string) ( isset( $r['title'] ) ? $r['title'] : '' ), $needle ) && is_array( $r['image'] ) && ! empty( $r['image']['url'] ) ) {
			return $r['image']['url'];
		}
	}
	return $fallback;
}

/**
 * Client cards.
 */
function bx_smm_render_work() {
	$imgs = array(
		array( 'kidzee', 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/kidzee-preschool-website-case-study.webp', 'lucide:baby' ),
		array( 'litera', 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/mount-litera-zee-school.webp', 'lucide:school' ),
	);
	$list = static function ( $text, $icon ) {
		$out = '';
		foreach ( bx_smm_lines( $text ) as $l ) {
			$out .= '<li><iconify-icon icon="' . esc_attr( $icon ) . '" aria-hidden="true"></iconify-icon><span>' . esc_html( $l ) . '</span></li>';
		}
		return $out;
	};
	foreach ( bx_dm_rows( 'smm_work_items', array( 'name', 'place', 'challenge', 'approach', 'link_label', 'link_url' ), bx_smm_work_defaults() ) as $i => $w ) {
		$im   = isset( $imgs[ $i ] ) ? $imgs[ $i ] : $imgs[0];
		$ext  = false !== strpos( (string) $w['link_url'], 'instagram.com' );
		printf(
			'<article class="smm-work reveal"%1$s><div class="smm-work-vis"><span class="smm-work-blob" aria-hidden="true"></span><div class="smm-work-frame"><div class="smm-work-bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="%2$s" width="604" height="435" alt="%3$s" loading="lazy" decoding="async" /></div><span class="smm-work-chip" aria-hidden="true"><iconify-icon icon="lucide:map-pin"></iconify-icon>%4$s</span></div><div class="smm-work-body"><div class="smm-work-head"><span class="smm-work-logo" aria-hidden="true"><iconify-icon icon="%5$s"></iconify-icon></span><h3>%6$s</h3></div><div class="smm-work-box ch"><span class="smm-work-pill">Challenge</span><ul>%7$s</ul></div><div class="smm-work-box ap"><span class="smm-work-pill">Our approach</span><ul>%8$s</ul></div><a class="smm-work-btn" href="%9$s"%10$s><span>%11$s</span></a></div></article>',
			$i ? ' data-delay="1"' : '',
			esc_url( bx_smm_work_image( $im[0], $im[1] ) ),
			esc_attr( $w['name'] . ' work by BoostronixX' ),
			esc_html( $w['place'] ),
			esc_attr( $im[2] ),
			esc_html( $w['name'] ),
			$list( $w['challenge'], 'lucide:x' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $list.
			$list( $w['approach'], 'lucide:check' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $list.
			esc_url( $w['link_url'] ),
			$ext ? ' target="_blank" rel="noopener"' : '',
			bx_seo_arrow_label( $w['link_label'], $ext ? 'lucide:arrow-up-right' : 'lucide:arrow-right' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_seo_arrow_label().
		);
	}
}

/* ---------------------------------------------------------------------------
 * Business impact (6-step chain)
 * ------------------------------------------------------------------------- */

/**
 * Default steps.
 *
 * @return array
 */
function bx_smm_impact_defaults() {
	return array(
		array( 'title' => 'Visibility', 'text' => 'Reels, Shorts and local targeting put your name in front of people in your area who have never heard of you. Without this step, every number further down stays small.' ),
		array( 'title' => 'Engagement and trust', 'text' => 'Regular posts, real people on camera, replies in your brand voice and social proof show you are active and reliable, so people feel they know you before they enquire.' ),
		array( 'title' => 'Qualified enquiries', 'text' => 'Clear calls to action and a few quick questions in DMs turn attention into conversations and filter out people who were never going to buy.' ),
		array( 'title' => 'Website traffic', 'text' => 'Profile links and story links send interested people to your website, where they can see your fees, projects, doctors or products in detail.' ),
		array( 'title' => 'Customer acquisition', 'text' => 'Regular posts keep you in front of people while they decide, so when they’re ready for an admission, appointment, site visit or order, yours is the page they message.' ),
		array( 'title' => 'Conversions you can see', 'text' => 'Every month we report reach, saves, shares, DMs, link clicks and enquiries, so you can tell which posts moved people closer to buying, not just which ones got likes.' ),
	);
}

/**
 * The chain.
 */
function bx_smm_render_impact() {
	$meta = array(
		array( 'lucide:eye', 'People who see you' ),
		array( 'lucide:heart-handshake', 'People who trust you' ),
		array( 'lucide:message-circle-more', 'People who ask' ),
		array( 'lucide:mouse-pointer-click', 'People who visit' ),
		array( 'lucide:user-check', 'People who buy' ),
		array( 'lucide:file-bar-chart', 'What you can measure' ),
	);
	$rows = bx_dm_rows( 'smm_impact_items', array( 'title', 'text' ), bx_smm_impact_defaults() );
	$n    = count( $rows );
	foreach ( $rows as $i => $s ) {
		$m = isset( $meta[ $i ] ) ? $meta[ $i ] : $meta[0];
		printf(
			'<li class="smm-imp reveal" style="--k:%1$d;--w:%2$s"%3$s><div class="smm-imp-top" aria-hidden="true"><span class="smm-imp-ic"><iconify-icon icon="%4$s"></iconify-icon></span><span class="smm-imp-no">%5$s</span></div><div class="smm-imp-funnel" aria-hidden="true"><i></i><span>%6$s</span></div><h3>%7$s</h3><p>%8$s</p></li>',
			(int) $i,
			esc_attr( round( 1 - ( $i / max( 1, $n ) ) * 0.62, 2 ) ),
			$i ? ' data-delay="' . (int) min( $i % 3, 2 ) . '"' : '',
			esc_attr( $m[0] ),
			esc_html( sprintf( '%02d', $i + 1 ) ),
			esc_html( $m[1] ),
			esc_html( bx_dm_tc( $s['title'] ) ),
			esc_html( $s['text'] )
		);
	}
}

/* ---------------------------------------------------------------------------
 * Industries
 * ------------------------------------------------------------------------- */

/**
 * Default industries (doc order).
 *
 * @return array
 */
function bx_smm_ind_defaults() {
	return array(
		array( 'title' => 'Real Estate', 'text' => 'Buyers want to see a project before they visit. We make walkthrough reels, location and connectivity posts and construction updates, and post more around launches so buyers book site visits.', 'link_label' => 'Explore real estate', 'link_url' => '/industries/real-estate/' ),
		array( 'title' => 'Hospitals and Clinics', 'text' => 'Patients choose doctors they trust. Posts centre on doctors explaining conditions and answering patient questions, within platform rules, with no promised cures or misleading before-and-after claims.', 'link_label' => 'Explore hospitals', 'link_url' => '/industries/hospitals/' ),
		array( 'title' => 'Schools', 'text' => 'Parents follow a school for months before admission. We post campus life, events and results all year, then switch to Admission Open posts as the session nears. See our <a href="/blog/school-admission-marketing-ideas/">admission marketing ideas</a>.', 'link_label' => 'Explore schools', 'link_url' => '/industries/schools/' ),
		array( 'title' => 'D2C and E-commerce', 'text' => 'Here social media is a sales channel. We focus on product reels, customer reviews, user-generated content and shoppable posts that take people straight to the product page.', 'link_label' => 'Explore D2C brands', 'link_url' => '/industries/d2c-ecommerce/' ),
	);
}

/**
 * Industry cards: the industry render plus the post that works there.
 */
function bx_smm_render_industries() {
	$art = array(
		array( 'dm-ind-real-estate', 'lucide:building-2', 'Walkthrough reel', 'lucide:clapperboard' ),
		array( 'dm-ind-hospitals', 'lucide:stethoscope', 'Doctor Q&A post', 'lucide:message-circle-question' ),
		array( 'dm-ind-schools', 'lucide:graduation-cap', 'Admission Open post', 'lucide:megaphone' ),
		array( 'dm-ind-d2c', 'lucide:shopping-bag', 'Shoppable product reel', 'lucide:shopping-cart' ),
	);
	$img = get_template_directory_uri() . '/assets/img/';
	foreach ( bx_dm_rows( 'smm_ind_items', array( 'title', 'text', 'link_label', 'link_url' ), bx_smm_ind_defaults() ) as $i => $c ) {
		$a = isset( $art[ $i ] ) ? $art[ $i ] : $art[0];
		printf(
			'<article class="smm-ind reveal"%1$s><div class="smm-ind-media"><picture><source type="image/avif" srcset="%2$s.avif" /><img src="%2$s.webp" width="600" height="600" alt="" loading="lazy" decoding="async" /></picture><span class="smm-ind-ic" aria-hidden="true"><iconify-icon icon="%3$s"></iconify-icon></span><span class="smm-ind-post" aria-hidden="true"><i><iconify-icon icon="%4$s"></iconify-icon></i><span><b>%5$s</b><em><iconify-icon icon="lucide:heart"></iconify-icon><iconify-icon icon="lucide:message-circle"></iconify-icon><iconify-icon icon="lucide:send"></iconify-icon></em></span></span></div><div class="smm-ind-body"><h3>%6$s</h3><p>%7$s</p><a class="smm-ind-btn" href="%8$s">%9$s<iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></a></div></article>',
			$i ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			esc_url( $img . $a[0] ),
			esc_attr( $a[1] ),
			esc_attr( $a[3] ),
			esc_html( $a[2] ),
			esc_html( bx_dm_tc( $c['title'] ) ),
			bx_dm_kses( $c['text'] ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bx_dm_kses.
			esc_url( $c['link_url'] ),
			esc_html( $c['link_label'] )
		);
	}
}

/* ---------------------------------------------------------------------------
 * Other services
 * ------------------------------------------------------------------------- */

/**
 * Default services.
 *
 * @return array
 */
function bx_smm_rel_defaults() {
	return array(
		array( 'title' => 'Digital Marketing', 'text' => 'Our digital marketing services plan social media together with SEO, Google ads and email, under one plan and one report.', 'link_label' => 'Explore digital marketing', 'link_url' => '/services/digital-marketing/' ),
		array( 'title' => 'SEO Services', 'text' => 'SEO services help people find you on Google and in AI answers when they search for the services you offer.', 'link_label' => 'Explore SEO services', 'link_url' => '/services/seo-services/' ),
		array( 'title' => 'Performance Marketing', 'text' => 'Our performance marketing team turns your best posts into Instagram and Facebook ads, measured by cost per enquiry.', 'link_label' => 'Explore performance marketing', 'link_url' => '/services/performance-marketing/' ),
		array( 'title' => 'Website Design', 'text' => 'Website design gives your social traffic a fast page to land on, with an enquiry form and a WhatsApp button.', 'link_label' => 'Explore website design', 'link_url' => '/services/website-design/' ),
		array( 'title' => 'UI/UX Design', 'text' => 'UI/UX design for apps, portals and booking flows, so the people your posts bring in find them easy to use.', 'link_label' => 'Explore UI/UX design', 'link_url' => '/services/ui-ux-design/' ),
	);
}

/**
 * Service cards.
 */
function bx_smm_render_related() {
	$icons = array( 'lucide:layers', 'lucide:search', 'lucide:mouse-pointer-click', 'lucide:monitor-smartphone', 'lucide:pen-tool' );
	foreach ( bx_dm_rows( 'smm_rel_items', array( 'title', 'text', 'link_label', 'link_url' ), bx_smm_rel_defaults() ) as $i => $r ) {
		printf(
			'<article class="smm-rel reveal"%1$s><span class="smm-rel-ic" aria-hidden="true"><iconify-icon icon="%2$s"></iconify-icon></span><h3>%3$s</h3><p>%4$s</p><a href="%5$s" class="smm-rel-a">%6$s</a></article>',
			$i ? ' data-delay="' . (int) min( $i, 4 ) . '"' : '',
			esc_attr( isset( $icons[ $i ] ) ? $icons[ $i ] : 'lucide:check' ),
			esc_html( $r['title'] ),
			esc_html( $r['text'] ),
			esc_url( $r['link_url'] ),
			bx_seo_arrow_label( $r['link_label'], 'lucide:arrow-up-right' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_seo_arrow_label().
		);
	}
}

/* ---------------------------------------------------------------------------
 * Why us
 * ------------------------------------------------------------------------- */

/**
 * Default points.
 *
 * @return array
 */
function bx_smm_why_defaults() {
	return array(
		array( 'title' => 'Comments and DMs handled', 'text' => 'Community management is part of the service. We reply in your brand voice and pass genuine enquiries and anything sensitive to your team.' ),
		array( 'title' => 'Reels from your own footage', 'text' => 'When a shoot isn’t practical, we guide your team on what to film, then edit the clips into finished reels that match the rest of your page.' ),
		array( 'title' => 'Posts and pages that match', 'text' => 'The reel someone watches and the page your bio or story link opens carry the same message and look, so nothing changes between the post and the enquiry form.' ),
		array( 'title' => 'Each month built on the last', 'text' => 'Your monthly report shows saves, shares, DMs, link clicks and enquiries from your posts, and next month’s content calendar is planned from what worked.' ),
	);
}

/**
 * Why cards.
 */
function bx_smm_render_why() {
	foreach ( bx_dm_rows( 'smm_why_items', array( 'title', 'text' ), bx_smm_why_defaults() ) as $i => $w ) {
		printf(
			'<article class="smm-why w%1$d reveal"%2$s><div class="smm-why-vis" aria-hidden="true">%3$s</div><div class="smm-why-body"><h3>%4$s</h3><p>%5$s</p></div></article>',
			(int) $i + 1,
			$i ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			bx_smm_why_visual( (int) $i ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			esc_html( bx_dm_tc( $w['title'] ) ),
			esc_html( $w['text'] )
		);
	}
}

/* ---------------------------------------------------------------------------
 * Process
 * ------------------------------------------------------------------------- */

/**
 * Default steps.
 *
 * @return array
 */
function bx_smm_proc_defaults() {
	return array(
		array( 'title' => 'Understand your business', 'text' => 'A call to learn about your customers, offers and competitors, and what a good enquiry looks like for you.' ),
		array( 'title' => 'Set goals and choose platforms', 'text' => 'We agree what success means for the next three months, such as DMs or site visits, and pick the platforms to match.' ),
		array( 'title' => 'Build the content plan', 'text' => 'Content pillars, a mix of formats and a monthly calendar that you approve before anything goes live.' ),
		array( 'title' => 'Create the content', 'text' => 'Scripts, shoots, design and editing, with each post sent to you for approval before it is scheduled.' ),
		array( 'title' => 'Publish and manage', 'text' => 'We post on schedule, answer comments and DMs, and send genuine enquiries straight to your team.' ),
		array( 'title' => 'Measure and improve', 'text' => 'A monthly report on what worked, and next month’s plan shifts toward the formats and topics that brought enquiries.' ),
	);
}

/**
 * Process steps.
 */
function bx_smm_render_process() {
	$icons = array( 'lucide:phone-call', 'lucide:target', 'lucide:calendar-range', 'lucide:clapperboard', 'lucide:send', 'lucide:trending-up' );
	foreach ( bx_dm_rows( 'smm_proc_steps', array( 'title', 'text' ), bx_smm_proc_defaults() ) as $i => $s ) {
		printf(
			'<li class="smm-step reveal"%1$s><span class="smm-step-node" aria-hidden="true"><iconify-icon icon="%2$s"></iconify-icon></span><div class="smm-step-card"><span class="smm-step-no">Step %3$d</span><h3>%4$s</h3><p>%5$s</p></div></li>',
			$i ? ' data-delay="' . (int) min( $i % 3, 2 ) . '"' : '',
			esc_attr( isset( $icons[ $i ] ) ? $icons[ $i ] : 'lucide:check' ),
			(int) $i + 1,
			esc_html( bx_dm_tc( $s['title'] ) ),
			esc_html( $s['text'] )
		);
	}
}

/* ---------------------------------------------------------------------------
 * FAQ (also read by the FAQPage schema)
 * ------------------------------------------------------------------------- */

/**
 * FAQ rows as [q, a] (ACF rows, or the doc defaults). Answers may hold links.
 *
 * @return array
 */
function bx_smm_faq_items() {
	$defaults = array(
		array( 'question' => 'What does a social media marketing company do?', 'answer' => 'It plans what to post, creates the content, publishes it and replies to your audience, then reports what each month achieved. A good one works from your business goals, such as enquiries or orders, rather than follower counts.' ),
		array( 'question' => 'How do I choose a social media marketing company in Jaipur?', 'answer' => 'Ask to see work from your industry, who will run your account day to day, whether your pages and accounts stay in your name, and what the monthly report shows. Be wary of any social media marketing agency in Jaipur that promises a fixed number of followers or leads.' ),
		array( 'question' => 'How much does social media marketing cost per month?', 'answer' => 'It depends on the number of platforms, how many posts and reels you need, and whether video is shot or edited from your footage. Share your requirements and we’ll send a proposal.' ),
		array( 'question' => 'Which social media platforms should my business be on?', 'answer' => 'Start where your customers already spend time. For most Jaipur schools, clinics and local brands that means Instagram and Facebook. LinkedIn suits B2B services and hiring, and YouTube suits businesses with a lot to explain. Two platforms done well beat four done badly.' ),
		array( 'question' => 'Do you create the content, or do we have to provide it?', 'answer' => 'Either works. We design from the assets you have, edit footage your team shoots, or plan and film shoots at your location in Jaipur. You approve every post before it goes live.' ),
		array( 'question' => 'How long does social media marketing take to show results?', 'answer' => 'Engagement usually improves within the first few weeks of consistent posting. Steady growth in followers and enquiries from organic posts takes a few months. Your monthly report shows the trend.' ),
		array( 'question' => 'How do you measure social media marketing success?', 'answer' => 'By the actions that lead to business: saves, shares, DMs, link clicks, form fills and enquiries, tracked month by month. We report likes and follower counts too, but they are not the goal.' ),
		array( 'question' => 'Do you manage paid social media ads as well?', 'answer' => 'Ads are a separate service. Our <a href="/services/performance-marketing/">performance marketing</a> team runs Instagram and Facebook ads, often behind posts that are already doing well, and reports the cost per enquiry.' ),
	);
	$out = array();
	foreach ( bx_dm_rows( 'smm_faq', array( 'question', 'answer' ), $defaults ) as $r ) {
		if ( '' !== trim( (string) $r['question'] ) ) {
			$out[] = array( 'q' => (string) $r['question'], 'a' => (string) $r['answer'] );
		}
	}
	return $out;
}

/**
 * FAQ accordion (same markup as the other service pages).
 */
function bx_smm_render_faqs() {
	foreach ( bx_smm_faq_items() as $i => $f ) {
		printf(
			'<div class="faq border border-line rounded-2xl px-6 bg-paper group%1$s"><button class="faq-head w-full flex items-center justify-between gap-4 py-5 text-left font-display text-lg">%2$s<span class="plus text-accent text-2xl leading-none shrink-0 grid place-items-center"><iconify-icon icon="lucide:plus" aria-hidden="true"></iconify-icon></span></button><div class="faq-body"><div class="group-[.open]:pb-5 pb-0 transition-all text-ink-soft text-sm leading-relaxed smm-faq-a">%3$s</div></div></div>',
			0 === $i ? ' open' : '',
			esc_html( $f['q'] ),
			bx_dm_kses( $f['a'] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bx_dm_kses.
		);
	}
}
