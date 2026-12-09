<?php
/**
 * ACF field groups (registered in PHP so they are version-controlled and not
 * DB-only — CLAUDE.md §4 Rule D). Tab-wise per page section (§5).
 *
 * Defaults mirror the original hard-coded content; the templates also fall back
 * to the same defaults via bx_field()/?: so nothing ever blanks if ACF is off.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'bx_register_acf_fields' );
/**
 * Register all local field groups.
 */
function bx_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$d   = bx_home_defaults();
	$tab = function ( $key, $label ) {
		return array( 'key' => $key, 'label' => $label, 'type' => 'tab' );
	};
	$txt = function ( $name, $label, $key = '', $extra = array() ) use ( $d ) {
		return array_merge(
			array(
				'key'           => $key ? $key : 'f_' . $name,
				'name'          => $name,
				'label'         => $label,
				'type'          => 'text',
				'default_value' => isset( $d[ $name ] ) && is_string( $d[ $name ] ) ? $d[ $name ] : '',
			),
			$extra
		);
	};
	$area = function ( $name, $label, $key = '', $rows = 4, $extra = array() ) use ( $d ) {
		return array_merge(
			array(
				'key'           => $key ? $key : 'f_' . $name,
				'name'          => $name,
				'label'         => $label,
				'type'          => 'textarea',
				'rows'          => $rows,
				'default_value' => isset( $d[ $name ] ) && is_string( $d[ $name ] ) ? $d[ $name ] : '',
			),
			$extra
		);
	};
	$keep = 'Leave empty to keep the default rows shown on the site.';

	$fields = array(
		// ---------------- HERO ----------------
		$tab( 'tab_hero', 'Hero' ),
		$txt( 'hero_h1', 'H1 (main page heading for Google)', 'f_hero_h1', array( 'instructions' => 'The page\'s only H1. Hidden on screen (read by Google and screen readers); the big animated line below is the visible headline.' ) ),
		$txt( 'hero_heading', 'Big animated line (text before the rotating word)', 'f_hero_heading', array( 'instructions' => 'Display text, not a heading tag.' ) ),
		$area( 'hero_rotating_words', 'Rotating words', 'f_hero_words', 4, array( 'instructions' => 'One per line. They cycle after the big line.' ) ),
		$area( 'hero_subheading', 'Intro paragraph', 'f_hero_sub' ),
		array( 'key' => 'f_hero_cta1', 'name' => 'hero_cta_primary', 'label' => 'Primary button', 'type' => 'link', 'return_format' => 'array' ),
		array( 'key' => 'f_hero_cta2', 'name' => 'hero_cta_secondary', 'label' => 'Secondary button', 'type' => 'link', 'return_format' => 'array' ),
		array( 'key' => 'f_stat_eyebrow', 'name' => 'hero_stat_eyebrow', 'label' => 'Stat card — label', 'type' => 'text', 'default_value' => 'Businesses grown' ),
		array( 'key' => 'f_stat_number', 'name' => 'hero_stat_number', 'label' => 'Stat card — number', 'type' => 'number', 'default_value' => 35 ),
		array( 'key' => 'f_stat_suffix', 'name' => 'hero_stat_suffix', 'label' => 'Stat card — number suffix', 'type' => 'text', 'default_value' => '+' ),
		array( 'key' => 'f_stat_caption', 'name' => 'hero_stat_caption', 'label' => 'Stat card — caption', 'type' => 'text', 'default_value' => 'happy clients & counting' ),
		array( 'key' => 'f_stat_tags', 'name' => 'hero_stat_tags', 'label' => 'Stat card — tags', 'instructions' => 'One per line.', 'type' => 'textarea', 'rows' => 4, 'default_value' => "SEO\nSocial\nAds\nWeb" ),

		// ---------------- CLIENT MARQUEE ----------------
		$tab( 'tab_marquee', 'Client names strip' ),
		$area( 'marquee_brands', 'Client names', 'f_marquee', 9, array( 'instructions' => 'One per line, in the order they should scroll.' ) ),

		// ---------------- INDUSTRIES ----------------
		$tab( 'tab_industries', 'Industries' ),
		$txt( 'industries_eyebrow', 'Eyebrow', 'f_ind_eyebrow' ),
		$txt( 'industries_heading', 'Heading (H2)', 'f_ind_heading' ),
		$area( 'industries_intro', 'Intro line', 'f_industries_intro', 2 ),
		array(
			'key'          => 'f_industries_cards',
			'name'         => 'industries_cards',
			'label'        => 'Industries',
			'instructions' => $keep . ' The small illustration follows the industry name (school, real estate, hospital, anything else = D2C).',
			'type'         => 'repeater',
			'layout'       => 'block',
			'max'          => 6,
			'button_label' => 'Add industry',
			'sub_fields'   => array(
				array( 'key' => 'f_indc_name', 'name' => 'name', 'label' => 'Industry (H3)', 'type' => 'text' ),
				array( 'key' => 'f_indc_label', 'name' => 'label', 'label' => 'Outcome label', 'type' => 'text' ),
				array( 'key' => 'f_indc_text', 'name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'rows' => 4 ),
				array( 'key' => 'f_indc_lt', 'name' => 'link_text', 'label' => 'Link text', 'type' => 'text' ),
				array( 'key' => 'f_indc_lu', 'name' => 'link_url', 'label' => 'Link URL', 'type' => 'text' ),
			),
		),
		array( 'key' => 'f_ind_button', 'name' => 'industries_button', 'label' => 'Button', 'type' => 'link', 'return_format' => 'array' ),

		// ---------------- SERVICES ----------------
		$tab( 'tab_services', 'Services' ),
		array( 'key' => 'f_svc_note', 'label' => 'Note', 'type' => 'message', 'message' => 'The animated preview next to each service is part of the design. Tags: one per line (the SEO tags are fixed in the design).' ),
		$txt( 'services_eyebrow', 'Eyebrow', 'f_svc_eyebrow' ),
		$txt( 'services_heading', 'Heading (H2)', 'f_svc_heading' ),
		$area( 'services_intro', 'Intro paragraph', 'f_services_intro', 3 ),
	);

	$svcs = array(
		array( 1, '01 · Digital Marketing', 'f_svc1', true ),
		array( 2, '02 · SEO', 'f_svc2', false ),
		array( 3, '03 · Social Media', 'f_svc3', true ),
		array( 4, '04 · Performance', 'f_svc4', true ),
		array( 7, '05 · Website', 'f_svc7', true ),
		array( 6, '06 · UI/UX', 'f_svc6', true ),
	);
	foreach ( $svcs as $s ) {
		list( $n, $label, $title_key, $has_tags ) = $s;
		$fields[] = $txt( 'svc' . $n . '_title', $label . ' — headline (H3)', $title_key );
		$fields[] = $area( 'svc' . $n . '_text', $label . ' — text', '', 4 );
		if ( $has_tags ) {
			$fields[] = $area( 'svc' . $n . '_tags', $label . ' — tags', '', 4 );
		}
		$fields[] = $txt( 'svc' . $n . '_link', $label . ' — link text' );
	}

	$fields = array_merge(
		$fields,
		array(
			// ---------------- WHY US ----------------
			$tab( 'tab_whyus', 'Why BoostronixX' ),
			$txt( 'whyus_eyebrow', 'Eyebrow', 'f_wu_eyebrow' ),
			$txt( 'whyus_heading', 'Heading (H2)', 'f_wu_heading' ),
			$area( 'whyus_intro', 'Intro', 'f_whyus_intro', 3 ),
			array(
				'key'          => 'f_whyus_cards',
				'name'         => 'whyus_cards',
				'label'        => 'Reason cards',
				'instructions' => $keep . ' If the link text appears in the card text, that phrase becomes the link.',
				'type'         => 'repeater',
				'layout'       => 'block',
				'max'          => 4,
				'button_label' => 'Add card',
				'sub_fields'   => array(
					array( 'key' => 'f_wuc_title', 'name' => 'title', 'label' => 'Title (H3)', 'type' => 'text' ),
					array( 'key' => 'f_wuc_text', 'name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'rows' => 4 ),
					array( 'key' => 'f_wuc_lt', 'name' => 'link_text', 'label' => 'Link text (optional)', 'type' => 'text' ),
					array( 'key' => 'f_wuc_lu', 'name' => 'link_url', 'label' => 'Link URL (optional)', 'type' => 'text' ),
				),
			),

			// ---------------- WORK ----------------
			$tab( 'tab_work', 'Work' ),
			array( 'key' => 'f_work_eyebrow', 'name' => 'work_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'default_value' => 'Selected work' ),
			array( 'key' => 'f_work_heading', 'name' => 'work_heading', 'label' => 'Heading', 'type' => 'text', 'default_value' => 'Our latest projects' ),
			array( 'key' => 'f_work_button', 'name' => 'work_button', 'label' => 'Button', 'type' => 'link', 'return_format' => 'array' ),
			array(
				'key'          => 'f_work_items',
				'name'         => 'work_projects',
				'label'        => 'Projects',
				'instructions' => 'Leave empty to keep the current defaults.',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add project',
				'sub_fields'   => array(
					array( 'key' => 'f_wk_title', 'name' => 'title', 'label' => 'Title', 'type' => 'text' ),
					array( 'key' => 'f_wk_sub', 'name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'text' ),
					array( 'key' => 'f_wk_link', 'name' => 'link', 'label' => 'Link', 'type' => 'page_link', 'allow_null' => 1, 'allow_archives' => 0 ),
					array( 'key' => 'f_wk_img', 'name' => 'image', 'label' => 'Image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ),
				),
			),

			// ---------------- PROCESS ----------------
			$tab( 'tab_process', 'Our process' ),
			$txt( 'process_eyebrow', 'Eyebrow' ),
			$txt( 'process_heading', 'Heading (H2)' ),
			$area( 'process_intro', 'Intro', '', 3 ),
			array(
				'key'          => 'f_process_steps',
				'name'         => 'process_steps',
				'label'        => 'Steps',
				'instructions' => $keep,
				'type'         => 'repeater',
				'layout'       => 'block',
				'max'          => 6,
				'button_label' => 'Add step',
				'sub_fields'   => array(
					array( 'key' => 'f_ps_title', 'name' => 'title', 'label' => 'Step title (H3)', 'type' => 'text' ),
					array( 'key' => 'f_ps_text', 'name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'rows' => 3 ),
				),
			),

			// ---------------- GOOGLE REVIEWS ----------------
			$tab( 'tab_reviews', 'Google reviews' ),
			$txt( 'reviews_eyebrow', 'Eyebrow' ),
			$txt( 'reviews_heading', 'Heading (H2)' ),
			$txt( 'reviews_rating', 'Overall rating (as on Google)', '', array( 'instructions' => 'For example 4.8' ) ),
			array( 'key' => 'f_reviews_count', 'name' => 'reviews_count', 'label' => 'Number of Google reviews', 'type' => 'number', 'default_value' => $d['reviews_count'] ),
			$txt( 'reviews_profile_url', 'Google profile link ("See all reviews")', '', array( 'type' => 'url' ) ),
			$txt( 'reviews_write_url', '"Write a review" link', '', array( 'type' => 'url' ) ),
			array(
				'key'          => 'f_reviews',
				'name'         => 'reviews',
				'label'        => 'Reviews',
				'instructions' => 'Copy reviews word for word from the Google Business Profile. ' . $keep,
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add review',
				'sub_fields'   => array(
					array( 'key' => 'f_rv_name', 'name' => 'name', 'label' => 'Reviewer name', 'type' => 'text' ),
					array( 'key' => 'f_rv_stars', 'name' => 'stars', 'label' => 'Stars', 'type' => 'number', 'min' => 1, 'max' => 5, 'default_value' => 5 ),
					array( 'key' => 'f_rv_text', 'name' => 'text', 'label' => 'Review text', 'type' => 'textarea', 'rows' => 4 ),
				),
			),

			// ---------------- INSIGHTS ----------------
			$tab( 'tab_insights', 'Insights' ),
			array( 'key' => 'f_ins_eyebrow', 'name' => 'insights_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'default_value' => 'Insights' ),
			array( 'key' => 'f_ins_heading', 'name' => 'insights_heading', 'label' => 'Heading', 'type' => 'text', 'default_value' => 'Ideas on digital marketing & growth' ),
			array( 'key' => 'f_ins_note', 'label' => 'Articles', 'type' => 'message', 'message' => 'The 3 cards below the heading are pulled automatically from your latest blog posts — no editing needed here.' ),

			// ---------------- FAQ ----------------
			$tab( 'tab_faq', 'FAQ' ),
			array( 'key' => 'f_faq_eyebrow', 'name' => 'faq_eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'default_value' => 'FAQ' ),
			array( 'key' => 'f_faq_heading', 'name' => 'faq_heading', 'label' => 'Heading', 'type' => 'text', 'default_value' => 'Questions, answered' ),
			array(
				'key'          => 'f_faq_items',
				'name'         => 'faq_items',
				'label'        => 'FAQ items',
				'instructions' => 'The FAQ schema for Google is built from these rows automatically. ' . $keep,
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add FAQ',
				'sub_fields'   => array(
					array( 'key' => 'f_faq_q', 'name' => 'question', 'label' => 'Question', 'type' => 'text' ),
					array( 'key' => 'f_faq_a', 'name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rows' => 3 ),
				),
			),

			// ---------------- CTA ----------------
			$tab( 'tab_cta', 'Call to action' ),
			array( 'key' => 'f_cta_heading', 'name' => 'cta_heading', 'label' => 'Heading', 'type' => 'text', 'default_value' => 'Ready to build something great together?' ),
			array( 'key' => 'f_cta_text', 'name' => 'cta_text', 'label' => 'Text', 'type' => 'textarea', 'rows' => 4, 'default_value' => $d['cta_text'] ),
			array( 'key' => 'f_cta_button', 'name' => 'cta_button', 'label' => 'Button', 'type' => 'link', 'return_format' => 'array' ),
			array( 'key' => 'f_cta_phone', 'name' => 'cta_phone', 'label' => 'Phone (display)', 'type' => 'text', 'default_value' => '+91 80582 12202' ),
			array( 'key' => 'f_cta_email', 'name' => 'cta_email', 'label' => 'Email', 'type' => 'email', 'default_value' => 'growth@boostronixx.com' ),
			array( 'key' => 'f_cta_hours', 'name' => 'cta_hours', 'label' => 'Hours line', 'type' => 'text', 'default_value' => 'Mon–Sat, 9:30 AM–7 PM IST' ),
		)
	);

	acf_add_local_field_group(
		array(
			'key'        => 'group_home',
			'title'      => 'Home Page Content',
			'location'   => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => $fields,
		)
	);
}

/**
 * Split a textarea value into a trimmed array of non-empty lines.
 *
 * @param string $value Raw textarea value.
 * @return array
 */
function bx_lines( $value ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $value ) ) ) );
}

/**
 * Render the Home FAQ accordion items (ACF faq_items, else the v2 defaults —
 * see bx_home_faq_items(); the FAQPage schema uses the same rows).
 */
function bx_home_render_faqs() {
	$items = bx_home_faq_items();

	foreach ( $items as $i => $it ) {
		printf(
			'<div class="faq border border-line rounded-2xl px-6 group%s"><button class="faq-head w-full flex items-center justify-between gap-4 py-5 text-left font-display text-lg">%s<span class="plus text-accent text-2xl leading-none shrink-0 grid place-items-center"><iconify-icon icon="lucide:plus"></iconify-icon></span></button><div class="faq-body"><div class="group-[.open]:pb-5 pb-0 transition-all text-ink-soft text-sm leading-relaxed">%s</div></div></div>',
			0 === $i ? ' open' : '',
			esc_html( $it['q'] ),
			esc_html( $it['a'] )
		);
	}
}

/**
 * Render the Home "Insights" cards from the latest blog posts (auto-updating).
 * Other pages reuse the same cards: pass a category slug to show that
 * category's latest posts first, topped up with the newest posts.
 *
 * @param string $category Optional category slug.
 */
function bx_home_render_insights( $category = '', $fill_slugs = array() ) {
	$base = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	);
	$ids = array();
	if ( '' !== $category ) {
		$ids = get_posts( array_merge( $base, array( 'category_name' => $category, 'fields' => 'ids' ) ) );
	}
	// A page can name related posts to fill with instead of any recent post.
	if ( count( $ids ) < 3 && $fill_slugs ) {
		$ids = array_merge( $ids, get_posts( array_merge( $base, array( 'fields' => 'ids', 'post__not_in' => $ids ? $ids : array( 0 ), 'post_name__in' => (array) $fill_slugs, 'posts_per_page' => 3 - count( $ids ) ) ) ) );
	} elseif ( count( $ids ) < 3 ) {
		$ids = array_merge( $ids, get_posts( array_merge( $base, array( 'fields' => 'ids', 'post__not_in' => $ids, 'posts_per_page' => 3 - count( $ids ) ) ) ) );
	}
	if ( ! $ids ) {
		return;
	}
	$q = new WP_Query( array_merge( $base, array( 'post__in' => $ids, 'orderby' => 'post__in' ) ) );
	if ( ! $q->have_posts() ) {
		return;
	}
	$grads = array(
		'linear-gradient(135deg,#0a0a0a,#3a3a3a)',
		'linear-gradient(135deg,#fa5539,#2e1c16)',
		'linear-gradient(135deg,#7c3aed,#fa5539)',
	);
	$i = 0;
	while ( $q->have_posts() ) {
		$q->the_post();
		$pc  = function_exists( 'bx_primary_category' ) ? bx_primary_category() : null;
		$rt  = function_exists( 'bx_reading_time' ) ? bx_reading_time() : 5;
		$img = has_post_thumbnail() ? '<img src="' . esc_url( get_the_post_thumbnail_url( null, 'bx-blog-cover' ) ) . '" alt="' . esc_attr( get_the_title() ) . '" width="600" height="800" loading="lazy" class="relative" />' : '';
		$cat = $pc ? '<span class="rounded-full bg-paper border border-line px-3 py-1 font-medium">' . esc_html( $pc->name ) . '</span>' : '';
		printf(
			'<article class="reveal group"%s><a href="%s" class="block"><figure class="imgph rounded-xl2 aspect-[3/3.7] shadow-lg mb-5"><div class="ph-zoom absolute inset-0 z-0" style="background:%s" aria-hidden="true"></div>%s</figure><div class="flex flex-wrap items-center gap-3 text-xs text-ink-soft">%s<time datetime="%s">%s</time><span>· %d min read</span></div><h3 class="font-display text-xl tt mt-3 group-hover:text-accent transition-colors">%s</h3><p class="text-xs text-ink-soft mt-2">By <span class="font-medium text-ink">%s</span></p></a></article>',
			$i > 0 ? ' data-delay="' . (int) $i . '"' : '',
			esc_url( get_permalink() ),
			esc_attr( $grads[ $i % 3 ] ),
			$img,
			$cat,
			esc_attr( get_the_date( 'Y-m-d' ) ),
			esc_html( get_the_date( 'M j, Y' ) ),
			(int) $rt,
			esc_html( get_the_title() ),
			esc_html( get_the_author() )
		);
		$i++;
	}
	wp_reset_postdata();
}

/**
 * Output one marquee row of brand names (name • name • …) from ACF/defaults.
 */
function bx_home_marquee_row() {
	$brands = bx_lines( bx_home_text( 'marquee_brands' ) );
	$out    = '';
	foreach ( $brands as $b ) {
		$out .= '<span>' . esc_html( $b ) . '</span><span class="hx-mq-sep" aria-hidden="true">✳</span>';
	}
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped per item above.
}

/**
 * Drop branding items from a "Website · Branding · SEO" style subtitle
 * (branding is no longer offered as a service).
 *
 * @param string $subtitle Raw subtitle.
 * @return string
 */
function bx_home_clean_subtitle( $subtitle ) {
	$parts = array_filter(
		array_map( 'trim', preg_split( '/\s*(?:·|\||•)\s*/u', $subtitle ) ),
		function ( $p ) {
			return '' !== $p && ! preg_match( '/\bbrand/i', $p );
		}
	);
	return implode( ' · ', $parts );
}

/**
 * Render the Home "Work" project cards from ACF (work_projects), falling back
 * to the original two projects when empty / ACF off.
 */
function bx_home_render_work( $post_id = false ) {
	$defaults = array(
		array( 'title' => 'Kidzee — Preschool Website', 'subtitle' => 'Website · Landing pages · Signage', 'url' => home_url( '/portfolio/kidzee/' ), 'img' => '', 'alt' => '' ),
		array( 'title' => 'Mount Litera Zee School', 'subtitle' => 'School website · Branding · SEO', 'url' => home_url( '/portfolio/mount-litera-zee-school/' ), 'img' => '', 'alt' => '' ),
	);
	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'work_projects', $post_id ) ) {
		while ( have_rows( 'work_projects', $post_id ) ) {
			the_row();
			$img   = get_sub_field( 'image' );
			$items[] = array(
				'title'    => (string) get_sub_field( 'title' ),
				'subtitle' => bx_home_clean_subtitle( (string) get_sub_field( 'subtitle' ) ),
				'url'      => (string) get_sub_field( 'link' ),
				'img'      => ( is_array( $img ) && ! empty( $img['url'] ) ) ? $img['url'] : '',
				'alt'      => ( is_array( $img ) && ! empty( $img['alt'] ) ) ? $img['alt'] : '',
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}

	foreach ( $items as $i => $w ) {
		$offset = ( 1 === $i % 2 ) ? ' md:mt-16' : '';
		$delay  = 0 === $i ? '' : ' data-delay="1"';
		$alt    = ! empty( $w['alt'] ) ? $w['alt'] : $w['title'];
		$imgtag = $w['img'] ? '<img src="' . esc_url( $w['img'] ) . '" alt="' . esc_attr( $alt ) . '" width="604" height="435" loading="lazy" />' : '<figcaption class="lbl"><b style="color:#7d7d7d">Project · 1069×770</b><span style="color:#6a6a6a">' . esc_html( $w['title'] ) . '</span></figcaption>';
		printf(
			'<a href="%s" class="reveal group block%s"%s><figure class="imgph rounded-xl2 aspect-[1069/770] !bg-[#161616]">%s</figure><div class="flex items-center justify-between mt-5"><div><h3 class="font-display text-2xl tt">%s</h3><p class="text-sm text-paper/50 mt-1">%s</p></div><span class="grid place-items-center h-11 w-11 rounded-full border border-paper/20 group-hover:bg-accent group-hover:border-accent transition"><iconify-icon icon="lucide:arrow-up-right" class="text-lg"></iconify-icon></span></div></a>',
			esc_url( $w['url'] ? $w['url'] : home_url( '/portfolio/' ) ),
			$offset,
			$delay,
			$imgtag,
			esc_html( $w['title'] ),
			esc_html( $w['subtitle'] )
		);
	}
}
