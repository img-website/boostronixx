<?php
/**
 * SEO Services page (template page-seo-services.php): ACF fields + renderers.
 *
 * Rebuilt from the "Seo" tab of the content doc (Dec 2026). Every text is an
 * editable field whose default is the doc's copy, so the page is complete
 * even before anything is saved in wp-admin. Repeaters fall back to the same
 * defaults while empty (bx_dm_rows). Field names start with seo_ (the old
 * seo_services_* fields are no longer used, except the bottom CTA, which kept
 * its fields and image when it moved).
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'bx_acf_seo_services' );
/**
 * Register the SEO page field group.
 */
function bx_acf_seo_services() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$tab  = static function ( $key, $label ) {
		return array( 'key' => 'tab_seo_' . $key, 'label' => $label, 'type' => 'tab' );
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
	$d    = bx_seo_defaults();

	acf_add_local_field_group(
		array(
			'key'      => 'group_seo-services',
			'title'    => 'SEO Services Page Content',
			'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-seo-services.php' ) ) ),
			'position' => 'normal',
			'fields'   => array(
				$tab( 'hero', 'Hero' ),
				$txt( 'seo_hero_eyebrow', 'Eyebrow', $d['hero_eyebrow'] ),
				$txt( 'seo_hero_h1', 'H1 (before the orange words)', $d['hero_h1'] ),
				$txt( 'seo_hero_h1_accent', 'H1 — orange words', $d['hero_h1_accent'] ),
				$txt( 'seo_hero_text', 'Intro', $d['hero_text'], 'textarea', array( 'rows' => 3 ) ),
				$link( 'seo_hero_cta1', 'Primary button', 'Get a Free SEO Audit', '/contact/' ),
				$link( 'seo_hero_cta2', 'Second button', 'Chat on WhatsApp', 'https://wa.me/918058212202' ),

				$tab( 'inc', "What's included" ),
				$txt( 'seo_inc_eyebrow', 'Eyebrow', $d['inc_eyebrow'] ),
				$txt( 'seo_inc_heading', 'Heading', $d['inc_heading'] ),
				$txt( 'seo_inc_text', 'Intro', $d['inc_text'], 'textarea', array( 'rows' => 2 ) ),
				$rep( 'seo_inc_cards', 'Service cards (5; the picture on each card follows its position)', array( array( 'title', 'Title' ), array( 'text', 'One-line intro', 'textarea', array( 'rows' => 2 ) ), array( 'points', 'Points (one per line; links allowed)', 'textarea', array( 'rows' => 5 ) ) ) ),

				$tab( 'ai', 'AI search' ),
				$txt( 'seo_ai_eyebrow', 'Eyebrow', $d['ai_eyebrow'] ),
				$txt( 'seo_ai_heading', 'Heading', $d['ai_heading'] ),
				$txt( 'seo_ai_text', 'Intro', $d['ai_text'], 'textarea', array( 'rows' => 4 ) ),
				$rep( 'seo_ai_rows', 'Table rows', array( array( 'approach', 'Approach' ), array( 'does', 'What it does', 'textarea', array( 'rows' => 2 ) ), array( 'deliver', 'What we deliver', 'textarea', array( 'rows' => 2 ) ) ) ),

				$tab( 'band', 'CTA band' ),
				$txt( 'seo_band_heading', 'Heading', $d['band_heading'] ),
				$txt( 'seo_band_text', 'Text', $d['band_text'], 'textarea', array( 'rows' => 2 ) ),
				$link( 'seo_band_button', 'Button', 'Talk to our SEO experts', '/contact/' ),
				array( 'key' => 'f_seo_band_image', 'name' => 'seo_band_image', 'label' => 'Image (optional; transparent PNG/WebP looks best)', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ),

				$tab( 'process', 'Process' ),
				$txt( 'seo_proc_eyebrow', 'Eyebrow', $d['proc_eyebrow'] ),
				$txt( 'seo_proc_heading', 'Heading', $d['proc_heading'] ),
				$txt( 'seo_proc_text', 'Intro', $d['proc_text'], 'textarea', array( 'rows' => 2 ) ),
				$rep( 'seo_proc_steps', 'Steps', array( array( 'when', 'When (e.g. Week 1)' ), array( 'title', 'Title' ), array( 'text', 'Text', 'textarea', array( 'rows' => 3 ) ) ) ),

				$tab( 'case', 'Case study' ),
				$txt( 'seo_case_eyebrow', 'Eyebrow', $d['case_eyebrow'] ),
				$txt( 'seo_case_heading', 'Heading', $d['case_heading'] ),
				$txt( 'seo_case_text', 'Intro', $d['case_text'], 'textarea', array( 'rows' => 2 ) ),
				$txt( 'seo_case_name', 'Client', $d['case_name'] ),
				$txt( 'seo_case_challenges', 'Challenges (one per line)', $d['case_challenges'], 'textarea', array( 'rows' => 3 ) ),
				$txt( 'seo_case_approach', 'SEO approach (one per line)', $d['case_approach'], 'textarea', array( 'rows' => 3 ) ),
				$rep( 'seo_case_stats', 'Results (3)', array( array( 'value', 'Number (e.g. 72%)' ), array( 'kind', 'Small word (e.g. Growth)' ), array( 'label', 'Label (e.g. Clicks)' ) ) ),
				$link( 'seo_case_button', 'Button', 'View our Portfolio', '/portfolio/' ),

				$tab( 'time', 'Results timeline' ),
				$txt( 'seo_time_heading', 'Heading', $d['time_heading'] ),
				$rep( 'seo_time_items', 'Phases (3)', array( array( 'when', 'When' ), array( 'text', 'Text', 'textarea', array( 'rows' => 4 ) ) ) ),
				$txt( 'seo_time_note', 'Note', $d['time_note'] ),

				$tab( 'ind', 'Industries' ),
				$txt( 'seo_ind_eyebrow', 'Eyebrow', $d['ind_eyebrow'] ),
				$txt( 'seo_ind_heading', 'Heading', $d['ind_heading'] ),
				$txt( 'seo_ind_text', 'Intro', $d['ind_text'], 'textarea', array( 'rows' => 2 ) ),
				$rep( 'seo_ind_items', 'Industries (4; the picture follows the position)', array( array( 'title', 'Title' ), array( 'text', 'Text', 'textarea', array( 'rows' => 3 ) ), array( 'link_label', 'Button text' ), array( 'link_url', 'Button link' ) ) ),

				$tab( 'why', 'Why us' ),
				$txt( 'seo_why_eyebrow', 'Eyebrow', $d['why_eyebrow'] ),
				$txt( 'seo_why_heading', 'Heading', $d['why_heading'] ),
				$txt( 'seo_why_text', 'Intro', $d['why_text'], 'textarea', array( 'rows' => 3 ) + $html ),
				$rep( 'seo_why_items', 'Points (4)', array( array( 'title', 'Title' ), array( 'text', 'Text (links allowed)', 'textarea', array( 'rows' => 3 ) ) ) ),

				$tab( 'price', 'Pricing' ),
				$txt( 'seo_price_eyebrow', 'Eyebrow', $d['price_eyebrow'] ),
				$txt( 'seo_price_heading', 'Heading', $d['price_heading'] ),
				$txt( 'seo_price_text', 'Intro', $d['price_text'], 'textarea', array( 'rows' => 3 ) + $html ),
				$rep( 'seo_pt_plans', 'Plans (table columns, max 3)', array( array( 'name', 'Plan' ), array( 'price', 'Price (per month)' ), array( 'recommended', 'Recommended', 'true_false', array( 'ui' => 1 ) ), array( 'button', 'Button text' ) ) ),
				$rep( 'seo_pt_rows', 'Table rows (type — where a plan does not include it)', array( array( 'service', 'Service' ), array( 'plan_1', 'Plan 1' ), array( 'plan_2', 'Plan 2' ), array( 'plan_3', 'Plan 3' ) ) ),
				$txt( 'seo_pt_note', 'Note under the table', $d['pt_note'] ),

				$tab( 'rel', 'Related services' ),
				$txt( 'seo_rel_eyebrow', 'Eyebrow', $d['rel_eyebrow'] ),
				$txt( 'seo_rel_heading', 'Heading', $d['rel_heading'] ),
				$txt( 'seo_rel_text', 'Intro', $d['rel_text'], 'textarea', array( 'rows' => 2 ) ),
				$rep( 'seo_rel_items', 'Services (4)', array( array( 'title', 'Title' ), array( 'text', 'Text', 'textarea', array( 'rows' => 3 ) ), array( 'link_label', 'Link text' ), array( 'link_url', 'Link URL' ) ) ),

				$tab( 'cta', 'Bottom CTA' ),
				$txt( 'seo_services_cta_heading', 'Heading', 'Ready to rank on page one?' ),
				$txt( 'seo_services_cta_text', 'Text', "Tell us about your site and we'll come back with a clear SEO proposal — the quick wins, the plan, and what it costs.", 'textarea', array( 'rows' => 2 ) ),
				$link( 'seo_services_cta_button', 'Button', 'Get my SEO proposal', '/contact/' ),
				$txt( 'seo_services_cta_phone', 'Phone (display)', '+91 80582 12202' ),
				$txt( 'seo_services_cta_phone_href', 'Phone link', 'tel:+918058212202' ),
				array( 'key' => 'f_seo_services_cta_image', 'name' => 'seo_services_cta_image', 'label' => 'Image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ),

				$tab( 'faq', 'FAQ' ),
				$txt( 'seo_faq_eyebrow', 'Eyebrow', $d['faq_eyebrow'] ),
				$txt( 'seo_faq_heading', 'Heading', $d['faq_heading'] ),
				$rep( 'seo_faq', 'Questions (also used for the FAQ schema)', array( array( 'question', 'Question' ), array( 'answer', 'Answer', 'textarea', array( 'rows' => 3 ) ) ) ),
			),
		)
	);
}

/**
 * Doc copy (single fields). Repeater defaults live with their renderers.
 *
 * @return array
 */
function bx_seo_defaults() {
	return array(
		'hero_eyebrow'    => 'SEO, AEO & GEO Experts · Jaipur, Rajasthan',
		'hero_h1'         => 'SEO Services in Jaipur That Help You ',
		'hero_h1_accent'  => 'Rank & Convert',
		'hero_text'       => 'BoostronixX is an SEO service in Jaipur for schools, hospitals, real estate and D2C brands. We fix what stops Google from crawling and ranking your site, build pages around what your customers search for, and report rankings, organic traffic and enquiries every month.',
		'inc_eyebrow'     => 'What’s Included',
		'inc_heading'     => 'Our SEO Services in Jaipur',
		'inc_text'        => 'Five areas of work, planned from one audit and run as one plan. Each card lists what you get, so you can compare it line by line with other SEO proposals.',
		'ai_eyebrow'      => 'AI Search',
		'ai_heading'      => 'AI SEO: AEO and GEO for AI Search',
		'ai_text'         => 'Buyers now use Google AI Overviews, AI Mode, ChatGPT, Gemini and Perplexity to shortlist businesses. Google states that its AI features need no special markup or files: a page has to be indexed, eligible for a search snippet and helpful to the reader. Our AEO and GEO work therefore builds on your SEO foundation rather than replacing it.',
		'band_heading'    => 'Want to Know What’s Holding Your Site Back?',
		'band_text'       => 'Send us your website and one of our SEO experts will reply within 24 hours, Monday to Saturday.',
		'proc_eyebrow'    => 'Our Process',
		'proc_heading'    => 'How an SEO Project Runs with Us',
		'proc_text'       => 'What happens after you choose us as your SEO company in Jaipur, from the first audit to the monthly review, and what you receive at each step.',
		'case_eyebrow'    => 'Case Study',
		'case_heading'    => 'SEO Results for Our Clients',
		'case_text'       => 'Our work as an SEO company in Jaipur: the problem we found, what we changed and the numbers from Google Search Console.',
		'case_name'       => 'Mount Litera Zee School',
		'case_challenges' => "The website was not ranking for key searches like “CBSE school in Alwar”, so organic traffic stayed low.\nMany Mount Litera Zee Schools share one name, so the Alwar campus was hard to find even in brand searches.",
		'case_approach'   => "Set up technical and on-page SEO, including titles, meta descriptions, headings and indexing.\nImproved the school’s Google Business Profile, so the Alwar campus shows up in Google Maps searches.",
		'time_heading'    => 'When to Expect SEO Results and How We Report Them',
		'time_note'       => 'These are typical ranges, not guarantees. They vary with competition, budget and where your site starts.',
		'ind_eyebrow'     => 'Industries We Serve',
		'ind_heading'     => 'How SEO Differs for Schools, Hospitals, Real Estate and D2C Brands',
		'ind_text'        => 'We are a Jaipur-based SEO company working with four sectors, and each one searches in its own way, so the keyword map, the pages and the timing change with it.',
		'why_eyebrow'     => 'Why BoostronixX',
		'why_heading'     => 'Choosing an SEO Agency in Jaipur',
		'why_text'        => 'Google’s <a href="https://developers.google.com/search/docs/fundamentals/do-i-need-seo">advice on hiring an SEO</a> suggests asking about Google’s guidelines, expected results, experience in your industry and how changes are shared. Here are our answers.',
		'price_eyebrow'   => 'Pricing',
		'price_heading'   => 'SEO Cost in Jaipur: What Decides',
		'price_text'      => 'Our SEO services in Jaipur are billed monthly, with the fee finalized after a free website audit. The audit helps us understand your website’s current condition and the work required, which is why <a href="/blog/seo-audit-cost-in-jaipur/">SEO audit costs in Jaipur</a> can vary from one project to another.',
		'pt_note'         => 'The quoted cost may vary depending on website size, project requirements, competition and additional services requested.',
		'rel_eyebrow'     => 'Related Services',
		'rel_heading'     => 'Other Services You Might Need',
		'rel_text'        => 'SEO works best alongside these services. If you use more than one, they share one plan and one monthly report.',
		'faq_eyebrow'     => 'Pricing FAQ',
		'faq_heading'     => 'Your SEO questions',
	);
}

/**
 * A single field with the doc default.
 *
 * @param string $key Default key (without the seo_ prefix).
 * @return string
 */
function bx_seo_text( $key ) {
	$d = bx_seo_defaults();
	return (string) bx_field( 'seo_' . $key, false, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/**
 * Link field as [url, label] with a default.
 *
 * @param string $name  Field name.
 * @param string $url   Default URL.
 * @param string $label Default label.
 * @return array
 */
function bx_seo_link( $name, $url, $label ) {
	$l = function_exists( 'get_field' ) ? get_field( $name ) : false;
	return array(
		is_array( $l ) && ! empty( $l['url'] ) ? $l['url'] : $url,
		is_array( $l ) && ! empty( $l['title'] ) ? $l['title'] : $label,
	);
}

/**
 * Section head: eyebrow, H2 (title-cased) and an intro.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $heading Heading.
 * @param string $intro   Intro (links allowed).
 * @param string $id      Optional H2 id.
 * @param string $class   Extra wrapper class.
 */
function bx_seo_head( $eyebrow, $heading, $intro = '', $id = '', $class = '' ) {
	printf(
		'<div class="seo-head %1$s"><p class="reveal seo-eyebrow">%2$s</p><h2%3$s class="reveal font-display text-3xl sm:text-5xl tt leading-tight">%4$s</h2>%5$s</div>',
		esc_attr( $class ),
		esc_html( $eyebrow ),
		$id ? ' id="' . esc_attr( $id ) . '"' : '',
		esc_html( bx_dm_tc( $heading ) ),
		'' !== $intro ? '<p class="reveal seo-intro dm-intro" data-delay="1">' . bx_dm_kses( $intro ) . '</p>' : '' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bx_dm_kses.
	);
}

/* ---------------------------------------------------------------------------
 * Hero visual: a Google results page where "your site" climbs to #1.
 * ------------------------------------------------------------------------- */

/**
 * Hero picture (decorative): a Google results page in a browser window. Your
 * site climbs from #4 to #1, a visitor clicks it and enquiries come in
 * ("Rank & Convert"), with a Search Console card and a 3D trophy.
 */
function bx_seo_hero_visual() {
	$rows = array(
		array( 'competitor-one.in', 'Top SEO Agency in Jaipur | 15 Years' ),
		array( 'jaipur-marketing.co', 'SEO Company Jaipur – Packages & Prices' ),
		array( 'webrank-studio.com', 'Best SEO Services in Jaipur 2026' ),
	);
	$skel = '';
	foreach ( $rows as $i => $r ) {
		$skel .= '<li class="seo-serp-row r' . ( $i + 1 ) . '"><span class="seo-serp-fav">' . esc_html( strtoupper( $r[0][0] ) ) . '</span><span class="seo-serp-tx"><em>' . esc_html( $r[0] ) . '</em><b>' . esc_html( $r[1] ) . '</b><i></i></span></li>';
	}
	$toasts = array(
		array( 'lucide:phone-call', 'New call from Google Search', '“seo services in jaipur”' ),
		array( 'lucide:navigation', 'Directions request on Maps', 'From Malviya Nagar, 4 km away' ),
		array( 'whatsapp', 'New WhatsApp enquiry', '“Can you audit my website?”' ),
	);
	$wa = '<svg viewBox="0 0 32 32"><path fill="currentColor" d="M16.04 3C9.01 3 3.3 8.7 3.3 15.73c0 2.25.59 4.44 1.7 6.37L3.2 28.8l6.88-1.8a12.7 12.7 0 0 0 5.96 1.5h.01c7.03 0 12.74-5.7 12.74-12.73 0-3.4-1.32-6.6-3.73-9A12.66 12.66 0 0 0 16.04 3Zm5.82 15.41c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.56-1.58a9.6 9.6 0 0 1-1.77-2.2c-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.34-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65s1.14 3.08 1.3 3.29c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.46.21 2 .13.61-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>';
	$tw = '';
	foreach ( $toasts as $i => $t ) {
		$ic  = 'whatsapp' === $t[0] ? $wa : '<iconify-icon icon="' . esc_attr( $t[0] ) . '"></iconify-icon>';
		$tw .= '<span class="seo-toast t' . ( $i + 1 ) . '"><span class="seo-toast-ic">' . $ic . '</span><span class="seo-toast-tx"><b>' . esc_html( $t[1] ) . '</b><em>' . esc_html( $t[2] ) . '</em></span><small>now</small></span>';
	}
	?>
	<figure class="seo-hv" aria-hidden="true">
		<span class="seo-hv-glow"></span>
		<div class="seo-win">
			<div class="seo-win-bar"><span class="seo-win-dots"><i></i><i></i><i></i></span><span class="seo-win-url"><iconify-icon icon="lucide:lock"></iconify-icon>google.com/search?q=seo+services+in+jaipur</span></div>
			<div class="seo-serp">
				<div class="seo-serp-top">
					<span class="seo-g">Google</span>
					<span class="seo-serp-q"><iconify-icon icon="lucide:search"></iconify-icon><span class="seo-type">seo services in jaipur</span></span>
				</div>
				<div class="seo-serp-tabs"><span class="on">All</span><span>Maps</span><span>Images</span><span>News</span></div>
				<div class="seo-ai-ov"><span class="seo-ai-ic"><iconify-icon icon="lucide:sparkles"></iconify-icon></span><span><b>AI Overview</b><em>Cites <u>yourbusiness.in</u> as a source</em></span></div>
				<ol class="seo-serp-list">
					<li class="seo-serp-row you"><span class="seo-serp-fav">Y</span><span class="seo-serp-tx"><em>yourbusiness.in</em><b>SEO Services in Jaipur | Rank &amp; Convert</b><i></i></span><span class="seo-rank"><span class="from">#4</span><iconify-icon icon="lucide:arrow-up"></iconify-icon><span class="to">#1</span></span><span class="seo-cursor"><svg viewBox="0 0 24 24"><path d="M5 3l14 8.2-6.1 1.5L10 19z" fill="#0a0a0a" stroke="#fff" stroke-width="1.6" stroke-linejoin="round"/></svg><i></i></span></li>
					<?php echo $skel; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
				</ol>
			</div>
		</div>
		<div class="seo-hv-gsc">
			<span class="seo-hv-k"><iconify-icon icon="logos:google-search-console"></iconify-icon> Search Console</span>
			<b>Clicks <i>↑</i></b><small>from Google Search</small>
			<svg viewBox="0 0 120 40" preserveAspectRatio="none"><path d="M0 34C14 33 20 30 30 31s18-6 28-8 16 2 26-6 20-12 36-15V40H0Z" fill="rgba(250,85,57,.12)"/><path d="M0 34C14 33 20 30 30 31s18-6 28-8 16 2 26-6 20-12 36-15" fill="none" stroke="#fa5539" stroke-width="2.5" stroke-linecap="round" class="seo-draw"/></svg>
		</div>
		<div class="seo-toasts"><?php echo $tw; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></div>
	</figure>
	<?php
}

/**
 * A 3D render from assets/img/seo-3d-{name}.(avif|webp), or '' when missing.
 *
 * @param string $name  Render name.
 * @param string $class Class for the <picture>.
 * @param int    $size  Width/height attribute (renders are square).
 * @param string $alt   Alt text ('' = decorative).
 * @return string
 */
function bx_seo_3d( $name, $class = '', $size = 240, $alt = '' ) {
	$base = '/assets/img/seo-3d-' . sanitize_file_name( $name );
	if ( ! file_exists( BX_DIR . $base . '.webp' ) ) {
		return '';
	}
	$uri = BX_URI . $base;
	return sprintf(
		'<picture class="%1$s">%2$s<img src="%3$s.webp" width="%4$d" height="%4$d" alt="%5$s" loading="lazy" decoding="async" /></picture>',
		esc_attr( $class ),
		file_exists( BX_DIR . $base . '.avif' ) ? '<source type="image/avif" srcset="' . esc_url( $uri . '.avif' ) . '" />' : '',
		esc_url( $uri ),
		(int) $size,
		esc_attr( $alt )
	);
}

/* ---------------------------------------------------------------------------
 * What's included: five cards, each with a small working picture.
 * ------------------------------------------------------------------------- */

/**
 * Default service cards (doc copy).
 *
 * @return array
 */
function bx_seo_inc_defaults() {
	return array(
		array(
			'title'  => 'On-Page SEO and Content',
			'text'   => 'We write and rewrite pages so they answer what the searcher wants and show why they can trust you.',
			'points' => "Title tags, meta descriptions and headings written for the searches each page should rank for\nService pages, and location pages only for places where you serve customers\nNew pages and updates to pages that slipped, approved by you before they go live\nAuthor or reviewer names, real photos and client results you’re allowed to share\nImage alt text, FAQs and internal links with clear, descriptive anchor text",
		),
		array(
			'title'  => 'Off-Page SEO and Link Building',
			'text'   => 'Off-page SEO is work outside your site: links and mentions that show Google other people trust your business.',
			'points' => "Links earned from Jaipur associations, suppliers, events and local news sites\nContent other sites want to cite, such as local guides or figures from your business\nUnlinked mentions of your brand followed up and turned into links\nA backlink check every quarter, with clean-up only when there’s a real problem\nNo bought links or private blog networks, which Google’s spam policies treat as link spam",
		),
		array(
			'title'  => 'Keyword Research and Search Intent',
			'text'   => 'We find the searches your buyers make before they choose a business like yours.',
			'points' => "A keyword map that gives each page its own main search, so your pages don’t compete\nLocality and “near me” searches for the areas you serve, such as Mansarovar or Jagatpura\nQuestions buyers ask before enquiring, from “People also ask”, sales calls and enquiry forms\nA check of what Google ranks for each search, so we build the right type of page\nSearches your competitors appear for and you don’t, in priority order",
		),
		array(
			'title'  => 'Technical SEO and Core Web Vitals',
			'text'   => 'We make sure Google can crawl, render and index your pages, and that every page loads fast on a phone.',
			'points' => "A crawl and indexing check in Search Console, with excluded pages explained and fixed\nXML sitemap, robots.txt, canonical tags and 301 redirects set up correctly\nStructured data, site structure and internal links that help Google read each page\n<a href=\"/blog/what-are-core-web-vitals-seo-performance/\">Core Web Vitals</a> within Google’s “good” limits: LCP 2.5 s, INP 200 ms, CLS 0.1\nJavaScript rendering, mobile and speed fixes, with rebuilds by our <a href=\"/services/website-design/\">website design and development team</a>",
		),
		array(
			'title'  => 'Local SEO and Google Business Profile',
			'text'   => 'Our local SEO services improve the two local ranking factors you can change: relevance and how well known you are.',
			'points' => "Business Profile name, categories, services, hours and photos set up to Google’s rules\nA profile for each branch, and for individual doctors where Google allows it\nA review routine: asking real customers at the right time and replying to each review\nThe same name, address and phone number on your site, Justdial and IndiaMART\nRegular posts and festival hours, following our <a href=\"/blog/local-seo-checklist-for-jaipur-businesses/\">local SEO checklist for Jaipur businesses</a>",
		),
	);
}

/**
 * The live screen for service $i (decorative, built in HTML/CSS and animated
 * by seo.css while its slide is on screen).
 *
 * @param int $i Service position.
 * @return string
 */
function bx_seo_inc_visual( $i ) {
	$ck  = '<iconify-icon icon="lucide:check"></iconify-icon>';
	$bar = static function ( $label, $tag = '' ) {
		return '<div class="sv-bar"><span class="sv-dots"><i></i><i></i><i></i></span><span class="sv-url"><iconify-icon icon="lucide:lock"></iconify-icon>' . esc_html( $label ) . '</span>' . ( $tag ? '<span class="sv-tag">' . esc_html( $tag ) . '</span>' : '' ) . '</div>';
	};
	switch ( $i ) {
		case 0: // On-page: a page editor with a live Google preview and checks.
			$checks = array( 'Title · 58/60', 'Meta description · 148/160', 'One clear H1', 'Image alt text', 'FAQ added' );
			$li     = '';
			foreach ( $checks as $k => $c ) {
				$li .= '<li style="--d:' . $k . '"><i>' . $ck . '</i>' . esc_html( $c ) . '</li>';
			}
			return '<div class="sv sv-on"><div class="sv-win">' . $bar( 'yourschool.in/admissions', 'Editing' )
				. '<div class="sv-on-grid"><div class="sv-on-doc"><span class="sv-k">H1</span><p class="sv-on-h1"><span class="sv-type">CBSE School in Mansarovar, Jaipur</span></p><span class="sv-ln" style="--w:94%"></span><span class="sv-ln" style="--w:86%"></span><span class="sv-ln" style="--w:62%"></span>'
				. '<div class="sv-on-img"><span class="sv-on-photo"><i></i><i></i><i></i></span><span class="sv-alt">alt="Smart classroom, Mansarovar campus"</span></div>'
				. '<span class="sv-k">FAQ</span><div class="sv-on-faq"><span>What are the fees for 2027–28?</span><iconify-icon icon="lucide:plus"></iconify-icon></div></div>'
				. '<div class="sv-on-side"><span class="sv-k">Google preview</span><div class="sv-snip"><em>yourschool.in › admissions</em><b>CBSE School in Mansarovar, Jaipur | Admissions 2027</b><span>Visit our Mansarovar campus: CBSE curriculum, smart classrooms and school bus routes.</span></div>'
				. '<ul class="sv-checks">' . $li . '</ul><span class="sv-btn">Send for approval</span></div></div></div>'
				. '<span class="sv-toast"><i><iconify-icon icon="lucide:circle-check"></iconify-icon></i><span><b>Approved by you</b><em>Page published</em></span></span></div>';
		case 1: // Off-page: four real-looking sites link to yours.
			$sites = array(
				array( 's1', 'lucide:newspaper', 'Jaipur City News', '<b class="sv-hl">Jaipur Edu Fair 2027: schools to visit</b><span class="sv-ln" style="--w:90%"></span><span class="sv-mention">…campus tours at <u>yourschool.in</u></span>' ),
				array( 's2', 'lucide:users', 'Rajasthan Schools Assoc.', '<span class="sv-ln" style="--w:70%"></span><span class="sv-mention">Members: <u>yourschool.in</u></span><span class="sv-ln" style="--w:55%"></span>' ),
				array( 's3', 'lucide:calendar-check', 'Edu Fair 2027', '<span class="sv-ln" style="--w:80%"></span><span class="sv-mention">Exhibitor: <u>yourschool.in</u></span><span class="sv-ln" style="--w:60%"></span>' ),
				array( 's4', 'lucide:book-open', 'BookHub · Partners', '<span class="sv-ln" style="--w:75%"></span><span class="sv-mention">Partner school: <u>yourschool.in</u></span><span class="sv-ln" style="--w:50%"></span>' ),
			);
			$out = '<div class="sv sv-lk"><svg class="sv-lk-svg" viewBox="0 0 400 320" preserveAspectRatio="none"><path d="M104 62 C104 100 140 118 168 122"/><path d="M296 62 C296 100 260 118 232 122"/><path d="M104 258 C104 220 140 202 168 198"/><path d="M296 258 C296 220 260 202 232 198"/>'
				. '<path class="pulse" pathLength="100" d="M104 62 C104 100 140 118 168 122"/><path class="pulse q2" pathLength="100" d="M296 62 C296 100 260 118 232 122"/><path class="pulse q3" pathLength="100" d="M104 258 C104 220 140 202 168 198"/><path class="pulse q4" pathLength="100" d="M296 258 C296 220 260 202 232 198"/></svg>';
			foreach ( $sites as $st ) {
				$out .= '<div class="sv-site ' . $st[0] . '"><div class="sv-site-h"><span><iconify-icon icon="' . esc_attr( $st[1] ) . '"></iconify-icon></span>' . esc_html( $st[2] ) . '</div><div class="sv-site-b">' . $st[3] . '</div></div>';
			}
			return $out . '<div class="sv-hub"><span class="sv-hub-fav">Y</span><b>yourschool.in</b><span class="sv-hub-k">Sites linking to you</span><span class="sv-hub-n"><span class="sv-roll"><i>12</i><i>13</i><i>14</i><i>15</i><i>16</i></span></span><span class="sv-hub-up"><iconify-icon icon="lucide:arrow-up"></iconify-icon>+4 this quarter</span></div>'
				. '<span class="sv-chip-ok"><iconify-icon icon="lucide:shield-check"></iconify-icon>No paid links</span></div>';
		case 2: // Keyword research: suggestions mapped to pages.
			$kw = array(
				array( 'cbse school in mansarovar', 4, 'Local', '/mansarovar-campus/' ),
				array( 'cbse school fees jaipur 2027', 3, 'Buyer', '/fees/' ),
				array( 'cbse school near me', 4, 'Near me', 'Business Profile' ),
				array( 'how to choose a cbse school', 2, 'Question', 'FAQ' ),
				array( 'best cbse school in jaipur', 3, 'Compare', '/why-choose-us/' ),
				array( 'cbse school vaishali nagar', 2, 'Gap', 'New page' ),
			);
			$li = '';
			foreach ( $kw as $k => $r ) {
				$dots = '';
				for ( $d = 1; $d <= 4; $d++ ) {
					$dots .= '<i' . ( $d <= $r[1] ? ' class="on"' : '' ) . '></i>';
				}
				$li .= '<li style="--d:' . $k . '"' . ( 'Gap' === $r[2] ? ' class="gap"' : '' ) . '><span class="sv-kw-t"><iconify-icon icon="lucide:search"></iconify-icon>' . esc_html( $r[0] ) . '</span><span class="sv-kw-pop">' . $dots . '</span><em>' . esc_html( $r[2] ) . '</em><span class="sv-kw-pg"><iconify-icon icon="lucide:corner-down-right"></iconify-icon>' . esc_html( $r[3] ) . '</span></li>';
			}
			return '<div class="sv sv-kw"><div class="sv-win">' . $bar( 'Keyword research · Jaipur', 'Live' )
				. '<div class="sv-kw-in"><div class="sv-kw-q"><iconify-icon icon="lucide:search"></iconify-icon><span class="sv-type">cbse school</span></div>'
				. '<div class="sv-kw-h"><span>What people search</span><span>How often</span><span>Intent</span><span>Page that answers it</span></div><ul class="sv-kw-list">' . $li . '</ul></div></div>'
				. '<span class="sv-toast"><i><iconify-icon icon="lucide:map"></iconify-icon></i><span><b>Keyword map ready</b><em>One main search per page</em></span></span></div>';
		case 3: // Technical: a phone loads fast, Core Web Vitals pass, pages indexed.
			$m  = array( array( 'LCP', 'Main content shows', '1.9 s', 0.62 ), array( 'INP', 'Reacts to a tap', '140 ms', 0.55 ), array( 'CLS', 'Layout stays still', '0.04', 0.3 ) );
			$mt = '';
			foreach ( $m as $k => $x ) {
				$mt .= '<li style="--d:' . $k . ';--v:' . $x[3] . '"><span class="sv-cw-k"><b>' . esc_html( $x[0] ) . '</b><em>' . esc_html( $x[1] ) . '</em></span><span class="sv-cw-bar"><i></i></span><b class="sv-cw-v">' . esc_html( $x[2] ) . '</b></li>';
			}
			return '<div class="sv sv-tech"><div class="sv-phone"><span class="sv-phone-isl"></span><div class="sv-phone-scr"><span class="sv-phone-url">yourschool.in</span><div class="sv-skel"><i class="h"></i><i></i><i></i><i class="s"></i><i class="img"></i><i></i><i class="s"></i></div><div class="sv-page"><span class="sv-page-hero"><b>Admissions open 2027–28</b><em>CBSE · Mansarovar, Jaipur</em><span class="sv-page-cta">Book a visit</span></span><i></i><i></i><i class="s"></i><span class="sv-page-img"></span><span class="sv-page-cards"><span></span><span></span></span></div><span class="sv-load"><i></i></span></div><span class="sv-time"><iconify-icon icon="lucide:zap"></iconify-icon>Loaded in 1.9 s</span></div>'
				. '<div class="sv-tech-side"><div class="sv-card sv-cwv"><div class="sv-card-h"><span>Core Web Vitals · mobile</span><span class="sv-pass"><iconify-icon icon="lucide:circle-check"></iconify-icon>Passed</span></div><ul>' . $mt . '</ul></div>'
				. '<div class="sv-card sv-crawl"><div class="sv-card-h"><span>Crawl &amp; index</span><span class="sv-idx">48 / 48 indexed</span></div><ul><li style="--d:0"><b>200</b><span>/admissions</span><em>' . $ck . 'Indexed</em></li><li style="--d:1"><b class="r">301</b><span>/fees-old → /fees</span><em>' . $ck . 'Fixed</em></li><li style="--d:2"><b>200</b><span>sitemap.xml</span><em>' . $ck . '48 URLs</em></li></ul></div></div></div>';
		default: // Local: a map, the local pack with you first, a new review.
			return '<div class="sv sv-loc"><div class="sv-map"><svg viewBox="0 0 440 330" preserveAspectRatio="xMidYMid slice"><defs><pattern id="svBlk" width="36" height="30" patternUnits="userSpaceOnUse"><rect x="3" y="3" width="30" height="24" rx="4" fill="#e6dfd5"/></pattern><pattern id="svTree" width="12" height="12" patternUnits="userSpaceOnUse"><circle cx="6" cy="6" r="2.2" fill="#d3cbbf"/></pattern></defs><rect width="440" height="330" fill="#f1ece5"/><rect width="440" height="330" fill="url(#svBlk)"/>'
				. '<rect x="150" y="96" width="104" height="70" rx="12" fill="#e3dccf"/><rect x="150" y="96" width="104" height="70" rx="12" fill="url(#svTree)"/><text x="202" y="135" font-size="7.5" text-anchor="middle" fill="#8a8178" font-family="sans-serif">City Park</text>'
				. '<path d="M0 74 H440" stroke="#fff" stroke-width="13"/><path d="M0 74 H440" stroke="#f8d9cb" stroke-width="6"/><path d="M274 0 V330" stroke="#fff" stroke-width="11"/><path d="M120 0 C126 110 98 210 86 330" stroke="#fff" stroke-width="7" fill="none"/><path d="M0 196 C140 184 300 210 440 186" stroke="#fff" stroke-width="7" fill="none"/><path d="M330 74 L440 150" stroke="#fff" stroke-width="5"/>'
				. '<text x="300" y="66" font-size="7" fill="#8a8178" font-family="sans-serif" letter-spacing="1">NEW SANGANER RD</text><text x="18" y="112" font-size="8" fill="#9b9187" font-family="sans-serif" letter-spacing="2.5" font-weight="700">MANSAROVAR</text><text x="300" y="120" font-size="7.5" fill="#a49a8e" font-family="sans-serif" letter-spacing="2" font-weight="700">GOPALPURA</text><text x="282" y="30" font-size="6.5" fill="#a49a8e" font-family="sans-serif" transform="rotate(90 282 30)">Patel Marg</text></svg>'
				. '<span class="sv-pin o1"></span><span class="sv-pin o2"></span><span class="sv-pin o3"></span><span class="sv-pin you"><iconify-icon icon="lucide:map-pin"></iconify-icon><b>Your Clinic</b></span></div>'
				. '<div class="sv-pack"><div class="sv-pack-h"><iconify-icon icon="lucide:search"></iconify-icon>dentist near me</div>'
				. '<div class="sv-pack-r you"><span class="sv-pack-n">1</span><span class="sv-pack-tx"><b>Your Clinic · Mansarovar</b><em><span class="sv-st">4.8 ★★★★★</span> (126) · Open · Closes 8 pm</em></span><span class="sv-pack-btn"><iconify-icon icon="lucide:phone"></iconify-icon></span><span class="sv-pack-btn"><iconify-icon icon="lucide:navigation"></iconify-icon></span></div>'
				. '<div class="sv-pack-r"><span class="sv-pack-n">2</span><span class="sv-pack-tx"><b>City Dental Care</b><em>4.3 ★★★★ (58) · 2.1 km</em></span></div></div>'
				. '<span class="sv-toast"><i><iconify-icon icon="lucide:star"></iconify-icon></i><span><b>New 5-star review</b><em>“Very caring doctors.” — Priya S.</em></span><span class="sv-reply">Reply</span></span></div>';
	}
}

/**
 * What's included: a carousel, one service per slide (tabs + live screen).
 */
function bx_seo_render_included() {
	$short = array( 'On-Page SEO', 'Off-Page & Links', 'Keyword Research', 'Technical SEO', 'Local SEO & GBP' );
	$rows  = bx_dm_rows( 'seo_inc_cards', array( 'title', 'text', 'points' ), bx_seo_inc_defaults() );
	$n     = count( $rows );
	$tabs  = '';
	$pan   = '';
	foreach ( $rows as $i => $c ) {
		$no     = sprintf( '%02d', $i + 1 );
		$points = '';
		foreach ( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $c['points'] ) ) ) as $p ) {
			$points .= '<li><iconify-icon icon="lucide:check" aria-hidden="true"></iconify-icon><span>' . bx_dm_kses( $p ) . '</span></li>';
		}
		$tabs .= sprintf(
			'<button type="button" role="tab" class="seo-car-tab" id="seo-tab-%1$d" aria-controls="seo-panel-%1$d" aria-selected="%2$s"%3$s><span class="no">%4$s</span>%5$s<i class="bar" aria-hidden="true"></i></button>',
			(int) $i + 1,
			0 === $i ? 'true' : 'false',
			0 === $i ? '' : ' tabindex="-1"',
			esc_html( $no ),
			esc_html( isset( $short[ $i ] ) ? $short[ $i ] : bx_dm_tc( $c['title'] ) )
		);
		$pan .= sprintf(
			'<div class="seo-slide%1$s" role="tabpanel" id="seo-panel-%2$d" aria-labelledby="seo-tab-%2$d"><div class="seo-slide-vis" aria-hidden="true">%3$s</div><div class="seo-slide-body"><span class="seo-slide-no">%4$s <i>/ %5$s</i></span><h3>%6$s</h3><p>%7$s</p><ul>%8$s</ul></div></div>',
			0 === $i ? ' is-on' : '',
			(int) $i + 1,
			bx_seo_inc_visual( (int) $i ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			esc_html( $no ),
			esc_html( sprintf( '%02d', $n ) ),
			esc_html( bx_dm_tc( $c['title'] ) ),
			esc_html( $c['text'] ),
			$points // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bx_dm_kses.
		);
	}
	printf(
		'<div class="seo-car reveal" data-seo-car><div class="seo-car-tabs" role="tablist" aria-label="Our SEO services">%1$s</div><div class="seo-car-stage">%2$s<div class="seo-car-nav"><button type="button" class="seo-car-prev" aria-label="Previous service"><iconify-icon icon="lucide:arrow-left" aria-hidden="true"></iconify-icon></button><button type="button" class="seo-car-next" aria-label="Next service"><iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></button></div></div></div>',
		$tabs, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		$pan // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	);
}

/* ---------------------------------------------------------------------------
 * AI search: comparison table + an AI visibility report picture.
 * ------------------------------------------------------------------------- */

/**
 * Default table rows.
 *
 * @return array
 */
function bx_seo_ai_defaults() {
	return array(
		array( 'approach' => 'SEO', 'does' => 'Ranks your pages in Google Search and Google Maps', 'deliver' => 'Keyword research, technical, on-page and local SEO, and link building' ),
		array( 'approach' => 'AI-assisted SEO', 'does' => 'Uses AI tools to speed up research and analysis', 'deliver' => 'Faster keyword, competitor and content analysis, with a person checking every page before it goes live' ),
		array( 'approach' => 'AEO (Answer Engine Optimisation)', 'does' => 'Helps search features and voice assistants lift a clear answer from your page', 'deliver' => 'Question-led headings, a direct one- or two-sentence answer under each, and structured data that matches the page' ),
		array( 'approach' => 'GEO (Generative Engine Optimisation)', 'does' => 'Helps AI assistants describe your business correctly and cite your pages', 'deliver' => 'The same business details everywhere, key facts in plain text, and genuine mentions on sites AI answers cite' ),
	);
}

/**
 * AI comparison table.
 */
function bx_seo_render_ai_table() {
	$icons = array( 'lucide:search', 'lucide:bot', 'lucide:message-square-quote', 'lucide:sparkles' );
	echo '<div class="seo-ait reveal"><table><caption class="sr-only">SEO, AI-assisted SEO, AEO and GEO compared</caption><thead><tr><th scope="col">Approach</th><th scope="col">What It Does</th><th scope="col">What We Deliver</th></tr></thead><tbody>';
	foreach ( bx_dm_rows( 'seo_ai_rows', array( 'approach', 'does', 'deliver' ), bx_seo_ai_defaults() ) as $i => $r ) {
		printf(
			'<tr><th scope="row"><span class="seo-ait-th"><span class="seo-ait-ic" aria-hidden="true"><iconify-icon icon="%1$s"></iconify-icon></span><span>%2$s</span></span></th><td><span class="seo-ait-k" aria-hidden="true">What it does</span>%3$s</td><td><span class="seo-ait-k" aria-hidden="true">What we deliver</span>%4$s</td></tr>',
			esc_attr( isset( $icons[ $i ] ) ? $icons[ $i ] : 'lucide:check' ),
			esc_html( $r['approach'] ),
			esc_html( $r['does'] ),
			esc_html( $r['deliver'] )
		);
	}
	echo '</tbody></table></div>';
}

/* ---------------------------------------------------------------------------
 * Process: five steps on a track.
 * ------------------------------------------------------------------------- */

/**
 * Default steps.
 *
 * @return array
 */
function bx_seo_proc_defaults() {
	return array(
		array( 'when' => 'Before you sign', 'title' => 'Free SEO Audit', 'text' => 'We check your website, Google Business Profile and the businesses ranking above you, then send the main problems and the first fixes in writing.' ),
		array( 'when' => 'Week 1', 'title' => 'Plan and Proposal', 'text' => 'You get the keyword map, a priority list for the first three months, the monthly scope and the fee. Work starts only after you approve it.' ),
		array( 'when' => 'Weeks 1 to 2', 'title' => 'Access and Tracking', 'text' => 'We get Search Console, Google Analytics 4 and Business Profile access in your name, set up call, form and WhatsApp tracking, and record your starting rankings.' ),
		array( 'when' => 'Months 1 to 3', 'title' => 'Fixes, Then Pages', 'text' => 'Problems that block crawling or slow the site are fixed first. Then we update existing pages, publish new ones and start local and link work.' ),
		array( 'when' => 'Every month', 'title' => 'Report and Review', 'text' => 'You get the monthly report described below and the plan for next month. Every quarter we check the keyword map against the searches that bring enquiries.' ),
	);
}

/**
 * Process steps: a node on the track, then a card with a 3D render and what
 * you receive at that step.
 */
function bx_seo_render_process() {
	$art = array(
		array( 'audit', 'Audit in writing' ),
		array( 'plan', 'Keyword map & fee' ),
		array( 'access', 'Tracking set up' ),
		array( 'fixes', 'Fixes & new pages' ),
		array( 'report', 'Monthly report' ),
	);
	foreach ( bx_dm_rows( 'seo_proc_steps', array( 'when', 'title', 'text' ), bx_seo_proc_defaults() ) as $i => $s ) {
		$a = isset( $art[ $i ] ) ? $art[ $i ] : $art[0];
		printf(
			'<li class="seo-step reveal"%1$s><span class="seo-step-node" aria-hidden="true">%2$s</span><div class="seo-step-card"><div class="seo-step-art" aria-hidden="true"><span class="seo-art-glow"></span>%3$s<span class="seo-step-get"><iconify-icon icon="lucide:circle-check"></iconify-icon>%4$s</span></div><div class="seo-step-body"><span class="seo-step-when">%5$s</span><h3><span class="seo-step-no">Step %6$d</span>%7$s</h3><p>%8$s</p></div></div></li>',
			$i ? ' data-delay="' . (int) min( $i, 4 ) . '"' : '',
			esc_html( sprintf( '%02d', $i + 1 ) ),
			bx_seo_3d( $a[0], 'seo-step-3d', 400 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built in bx_seo_3d().
			esc_html( $a[1] ),
			esc_html( $s['when'] ),
			(int) $i + 1,
			esc_html( bx_dm_tc( $s['title'] ) ),
			esc_html( $s['text'] )
		);
	}
}

/* ---------------------------------------------------------------------------
 * Case study (Mount Litera Zee School).
 * ------------------------------------------------------------------------- */

/**
 * The Mount Litera Zee School project image from the home page portfolio.
 *
 * @return string URL.
 */
function bx_seo_case_image() {
	$front = (int) get_option( 'page_on_front' );
	$rows  = function_exists( 'get_field' ) ? get_field( 'work_projects', $front ) : false;
	foreach ( is_array( $rows ) ? $rows : array() as $r ) {
		if ( false !== stripos( (string) ( isset( $r['title'] ) ? $r['title'] : '' ), 'litera' ) && is_array( $r['image'] ) && ! empty( $r['image']['url'] ) ) {
			return $r['image']['url'];
		}
	}
	return 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/mount-litera-zee-school.webp';
}

/**
 * Case study card.
 */
function bx_seo_render_case() {
	$lines = static function ( $text ) {
		return array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) );
	};
	$stats = bx_dm_rows(
		'seo_case_stats',
		array( 'value', 'kind', 'label' ),
		array(
			array( 'value' => '72%', 'kind' => 'Growth', 'label' => 'Clicks' ),
			array( 'value' => '108%', 'kind' => 'Growth', 'label' => 'Impressions' ),
			array( 'value' => '20+', 'kind' => 'Keywords', 'label' => 'Keyword Rankings' ),
		)
	);
	list( $btn_url, $btn_label ) = bx_seo_link( 'seo_case_button', '/portfolio/', 'View our Portfolio' );
	$name = bx_seo_text( 'case_name' );
	$list = static function ( $items, $icon ) {
		$out = '';
		foreach ( $items as $l ) {
			$out .= '<li><iconify-icon icon="' . esc_attr( $icon ) . '" aria-hidden="true"></iconify-icon><span>' . esc_html( $l ) . '</span></li>';
		}
		return $out;
	};
	// Each result once: the number, then one plain label ("Growth in clicks").
	$st = '';
	foreach ( $stats as $s ) {
		$num   = (string) $s['value'];
		$kind  = trim( (string) $s['kind'] );
		$label = trim( (string) $s['label'] );
		$text  = ( '' !== $kind && false === stripos( $label, rtrim( $kind, 's' ) ) ) ? $kind . ' in ' . strtolower( $label ) : ucfirst( strtolower( $label ) );
		preg_match( '/^(\d+)(.*)$/', $num, $m );
		$st .= sprintf(
			'<li class="seo-cs-stat"><b>%1$s</b><span>%2$s</span></li>',
			$m ? '<span class="count" data-to="' . (int) $m[1] . '">' . (int) $m[1] . '</span><span class="seo-cs-suf">' . esc_html( $m[2] ) . '</span>' : esc_html( $num ),
			esc_html( $text )
		);
	}
	?>
	<article class="seo-cs reveal">
		<div class="seo-cs-visual">
			<span class="seo-cs-blob" aria-hidden="true"></span>
			<div class="seo-cs-frame">
				<div class="seo-cs-bar" aria-hidden="true"><i></i><i></i><i></i><span><iconify-icon icon="lucide:lock"></iconify-icon><?php echo esc_html( $name ); ?>, Alwar</span></div>
				<img src="<?php echo esc_url( bx_seo_case_image() ); ?>" width="604" height="435" alt="<?php echo esc_attr( $name . ' website, shown on a laptop and phones' ); ?>" loading="lazy" decoding="async" />
			</div>
			<span class="seo-cs-chip c1" aria-hidden="true"><iconify-icon icon="lucide:map-pin"></iconify-icon>Alwar, Rajasthan</span>
			<span class="seo-cs-chip c2" aria-hidden="true"><iconify-icon icon="lucide:graduation-cap"></iconify-icon>CBSE school</span>
		</div>
		<div class="seo-cs-body">
			<div class="seo-cs-head">
				<span class="seo-cs-logo" aria-hidden="true"><iconify-icon icon="lucide:school"></iconify-icon></span>
				<div><p class="seo-cs-kicker">Case study · Education</p><h3 class="seo-cs-name"><?php echo esc_html( $name ); ?></h3></div>
			</div>
			<div class="seo-cs-ba">
				<div class="seo-cs-box ch">
					<span class="seo-cs-pill">Before</span>
					<h4>Challenges</h4>
					<ul><?php echo $list( $lines( bx_seo_text( 'case_challenges' ) ), 'lucide:x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $list. ?></ul>
				</div>
				<span class="seo-cs-arrow" aria-hidden="true"><iconify-icon icon="lucide:arrow-right"></iconify-icon></span>
				<div class="seo-cs-box ap">
					<span class="seo-cs-pill">What we did</span>
					<h4>SEO Approach</h4>
					<ul><?php echo $list( $lines( bx_seo_text( 'case_approach' ) ), 'lucide:check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $list. ?></ul>
				</div>
			</div>
			<div class="seo-cs-foot">
				<ul class="seo-cs-stats"><?php echo $st; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></ul>
				<a href="<?php echo esc_url( $btn_url ); ?>" class="group btn-glow inline-flex items-center justify-center gap-2 rounded-full px-6 py-3.5 font-medium seo-cs-btn"><span class="relative z-10 sheen-text"><?php echo esc_html( $btn_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
			</div>
		</div>
	</article>
	<?php
}

/* ---------------------------------------------------------------------------
 * Results timeline: a growth curve with three phases.
 * ------------------------------------------------------------------------- */

/**
 * Default phases.
 *
 * @return array
 */
function bx_seo_time_defaults() {
	return array(
		array( 'when' => '4 to 8 Weeks', 'text' => 'Your Business Profile and local rankings usually start to move first. We fix your profile, start a review routine and correct your listings on other sites. These changes usually show up on Google Maps sooner than website rankings do, so calls and direction requests from local searches tend to grow early.' ),
		array( 'when' => '3 to 6 Months', 'text' => 'Rankings and organic traffic usually show clearer gains on the pages we have improved and published. By now the technical fixes are in place, new pages are indexed and the keyword map is being worked through, so more of your important searches can move onto the first two pages of Google.' ),
		array( 'when' => '6 to 12 Months', 'text' => 'Competitive searches can reach page one, depending on your competitors and your content and off-page work. This is when steady publishing, earned links and genuine mentions add up, and pages sitting on page two can move into the top results. Progress is slower here, so we track each priority search monthly.' ),
	);
}

/**
 * 12-month calendar strip (decorative): a "today" marker sweeps across and
 * the three phases fill in as their time comes.
 */
function bx_seo_render_gantt() {
	$rows = array(
		array( 0.9, 2, 'Google Maps & local rankings', 'lucide:map-pin' ),
		array( 3, 6, 'Rankings & organic traffic', 'lucide:trending-up' ),
		array( 6, 12, 'Competitive searches reach page one', 'lucide:trophy' ),
	);
	$ticks = '';
	foreach ( array( 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12 ) as $m ) {
		$ticks .= '<span style="--m:' . $m . '"' . ( in_array( $m, array( 1, 3, 6, 9, 12 ), true ) ? ' class="on"' : '' ) . '>' . ( 1 === $m ? 'Month 1' : $m ) . '</span>';
	}
	$bars = '';
	foreach ( $rows as $k => $r ) {
		$bars .= sprintf(
			'<div class="seo-gantt-row g%1$d" style="--s:%2$s;--e:%3$s"><span class="seo-gantt-lbl"><iconify-icon icon="%4$s"></iconify-icon>%5$s</span><span class="seo-gantt-bar"><i></i></span></div>',
			$k + 1,
			esc_attr( $r[0] ),
			esc_attr( $r[1] ),
			esc_attr( $r[3] ),
			esc_html( $r[2] )
		);
	}
	echo '<div class="seo-gantt reveal" aria-hidden="true"><div class="seo-gantt-head">' . $ticks . '</div><div class="seo-gantt-body">' . $bars . '<span class="seo-gantt-now"><b>Today</b></span></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
}

/**
 * The small screen on each phase card (decorative): what that phase looks
 * like in Google. Numbers are examples (marked so).
 *
 * @param int $i Phase.
 * @return string
 */
function bx_seo_time_visual( $i ) {
	$ex = '<span class="seo-tv-ex">Example</span>';
	switch ( $i ) {
		case 0: // Google Maps: your business moves to the top of the local pack.
			return '<div class="seo-tv seo-tv-map">' . $ex . '<div class="seo-tv-mapbg"><svg viewBox="0 0 300 110" preserveAspectRatio="xMidYMid slice"><rect width="300" height="110" fill="#ece6dd"/><path d="M0 70 C60 62 110 80 170 66 S260 40 300 46" stroke="#fff" stroke-width="9" fill="none"/><path d="M120 0 L138 110" stroke="#fff" stroke-width="7"/><path d="M228 0 L214 110" stroke="#fff" stroke-width="5"/><rect x="16" y="12" width="64" height="34" rx="6" fill="#dfe9d6"/><text x="160" y="34" font-size="9" fill="#8a8178" font-family="sans-serif">Mansarovar</text><text x="20" y="98" font-size="8" fill="#a49a8e" font-family="sans-serif">Gopalpura</text></svg>'
				. '<span class="seo-tv-pin you"><iconify-icon icon="lucide:map-pin"></iconify-icon></span><span class="seo-tv-pin o1"></span><span class="seo-tv-pin o2"></span></div>'
				. '<ol class="seo-tv-pack"><li class="you"><span class="seo-tv-n">1</span><span><b>Your Business</b><em>4.8 ★★★★★ (126) · Open now</em></span><span class="seo-tv-act"><iconify-icon icon="lucide:phone"></iconify-icon></span></li><li><span class="seo-tv-n">2</span><span><b>Nearby competitor</b><em>4.3 ★★★★ (58)</em></span></li></ol>'
				. '<span class="seo-tv-pop"><iconify-icon icon="lucide:phone-call"></iconify-icon>New call from Maps</span></div>';
		case 1: // Search results: your page moves from page 2 to page 1.
			return '<div class="seo-tv seo-tv-serp">' . $ex . '<div class="seo-tv-q"><iconify-icon icon="lucide:search"></iconify-icon>cbse school near me</div>'
				. '<ol class="seo-tv-res"><li><i></i><i class="s"></i></li><li class="you"><span>yourschool.in</span><b>CBSE School in Mansarovar | Admissions</b></li><li><i></i><i class="s"></i></li></ol>'
				. '<div class="seo-tv-pages"><span>Results page</span><b class="pg1">1</b><b class="pg2">2</b><b>3</b><span class="seo-tv-move"><iconify-icon icon="lucide:arrow-up"></iconify-icon>Page 2 → Page 1</span></div></div>';
		default: // Rank tracker: competitive searches climb to page one.
			$kw  = array( array( 'seo company jaipur', 14, 4 ), array( 'best cbse school jaipur', 11, 3 ), array( '3 bhk flats jagatpura', 9, 2 ) );
			$out = '<div class="seo-tv seo-tv-rank">' . $ex . '<div class="seo-tv-rh"><span>Search</span><span>Position</span></div><ul>';
			foreach ( $kw as $k => $r ) {
				$out .= '<li class="k' . ( $k + 1 ) . '"><span class="seo-tv-kw">' . esc_html( $r[0] ) . '</span><span class="seo-tv-pos"><s>#' . (int) $r[1] . '</s><iconify-icon icon="lucide:arrow-right"></iconify-icon><b>#' . (int) $r[2] . '</b></span><span class="seo-tv-p1">Page 1</span></li>';
			}
			return $out . '</ul></div>';
	}
}

/**
 * Timeline phases: a screen that shows the phase, then the text.
 */
function bx_seo_render_timeline() {
	$tags = array( 'Maps & local first', 'Rankings & traffic', 'Competitive searches' );
	foreach ( bx_dm_rows( 'seo_time_items', array( 'when', 'text' ), bx_seo_time_defaults() ) as $i => $t ) {
		printf(
			'<li class="seo-tl reveal t%1$d"%2$s><div class="seo-tl-vis" aria-hidden="true">%3$s</div><div class="seo-tl-body"><span class="seo-tl-tag"><i></i>%4$s</span><h3>%5$s</h3><p>%6$s</p></div></li>',
			(int) $i + 1,
			$i ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			bx_seo_time_visual( (int) $i ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			esc_html( isset( $tags[ $i ] ) ? $tags[ $i ] : '' ),
			esc_html( $t['when'] ),
			esc_html( $t['text'] )
		);
	}
}

/**
 * What the monthly report covers (the "How we report them" part).
 */
function bx_seo_render_report_strip() {
	$items = array(
		array( 'lucide:list-ordered', 'Rankings', 'for your priority searches' ),
		array( 'lucide:users', 'Organic traffic', 'visitors who came from Google' ),
		array( 'lucide:phone-call', 'Enquiries', 'calls, forms and WhatsApp chats' ),
		array( 'lucide:calendar-check', 'Next month’s plan', 'what we will work on next' ),
	);
	$li = '';
	foreach ( $items as $it ) {
		$li .= '<li><span class="seo-rep-ic" aria-hidden="true"><iconify-icon icon="' . esc_attr( $it[0] ) . '"></iconify-icon></span><span><b>' . esc_html( $it[1] ) . '</b><em>' . esc_html( $it[2] ) . '</em></span></li>';
	}
	echo '<div class="seo-rep reveal"><p class="seo-rep-h"><iconify-icon icon="lucide:file-bar-chart" aria-hidden="true"></iconify-icon>What your monthly report covers</p><ul>' . $li . '</ul></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
}

/* ---------------------------------------------------------------------------
 * Industries (the same 3D renders as the Digital Marketing page).
 * ------------------------------------------------------------------------- */

/**
 * Default industries.
 *
 * @return array
 */
function bx_seo_ind_defaults() {
	return array(
		array( 'title' => 'Schools & Education', 'text' => 'Parents start searching months before admissions open. We update admission, fee and transport pages and your Business Profile before the season, target searches like “CBSE school in Mansarovar” and report enquiries month by month.', 'link_label' => 'Explore schools', 'link_url' => '/industries/schools/' ),
		array( 'title' => 'Hospitals & Clinics', 'text' => 'Patients search for a doctor or treatment near them. Each doctor and department gets a page and a Business Profile where Google allows it, your doctors review medical content, and nothing on the site promises a cure.', 'link_label' => 'Explore hospitals', 'link_url' => '/industries/hospitals/' ),
		array( 'title' => 'Real Estate', 'text' => 'Homebuyers search by locality and size, such as “3 BHK flats in Jagatpura”. Each project gets a page with the RERA number, price range, floor plans and location, and locality pages exist only where you have projects.', 'link_label' => 'Explore real estate', 'link_url' => '/industries/real-estate/' ),
		array( 'title' => 'D2C Brands', 'text' => 'Shoppers compare products on Google before they buy. We fix category and product pages, add Product structured data, keep out-of-stock pages live instead of showing errors and set up free listings in Google Merchant Center.', 'link_label' => 'Explore D2C brands', 'link_url' => '/industries/d2c-ecommerce/' ),
	);
}

/**
 * Industry cards.
 */
function bx_seo_render_industries() {
	$art = array(
		array( 'dm-ind-schools', 'lucide:graduation-cap', 'cbse school in mansarovar' ),
		array( 'dm-ind-hospitals', 'lucide:stethoscope', 'dentist near me' ),
		array( 'dm-ind-real-estate', 'lucide:building-2', '3 bhk flats in jagatpura' ),
		array( 'dm-ind-d2c', 'lucide:shopping-bag', 'cold pressed oil online' ),
	);
	$img = get_template_directory_uri() . '/assets/img/';
	foreach ( bx_dm_rows( 'seo_ind_items', array( 'title', 'text', 'link_label', 'link_url' ), bx_seo_ind_defaults() ) as $i => $c ) {
		$a = isset( $art[ $i ] ) ? $art[ $i ] : $art[0];
		printf(
			'<article class="seo-ind reveal"%1$s><div class="seo-ind-media"><picture><source type="image/avif" srcset="%2$s.avif" /><img src="%2$s.webp" width="600" height="600" alt="" loading="lazy" decoding="async" /></picture><span class="seo-ind-q" aria-hidden="true"><iconify-icon icon="lucide:search"></iconify-icon>%3$s<b>#1</b></span><span class="seo-ind-ic" aria-hidden="true"><iconify-icon icon="%4$s"></iconify-icon></span></div><div class="seo-ind-body"><h3>%5$s</h3><p>%6$s</p><a class="seo-ind-btn" href="%7$s">%8$s<iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></a></div></article>',
			$i ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			esc_url( $img . $a[0] ),
			esc_html( $a[2] ),
			esc_attr( $a[1] ),
			esc_html( bx_dm_tc( $c['title'] ) ),
			esc_html( $c['text'] ),
			esc_url( $c['link_url'] ),
			esc_html( $c['link_label'] )
		);
	}
}

/* ---------------------------------------------------------------------------
 * Why us: Google's four hiring questions, answered.
 * ------------------------------------------------------------------------- */

/**
 * Default points.
 *
 * @return array
 */
function bx_seo_why_defaults() {
	return array(
		array( 'title' => 'Google’s Guidelines on Every Project', 'text' => 'We follow Google Search Essentials: no bought links, no hidden text, no fake reviews and no pages copied with only the city name changed, even if competitors use them.' ),
		array( 'title' => 'Targets and Timing Agreed Upfront', 'text' => 'Before work starts, we agree on the searches, pages and enquiry numbers we will report on. The timeline above sets expectations; it is not a promise of rankings.' ),
		array( 'title' => 'Specialist SEO Team', 'text' => 'Your SEO is done by specialists, not freelancers, who work with schools, hospitals, real estate and D2C brands. They sit inside a <a href="/">digital marketing agency in Jaipur</a> with its own designers and developers.' ),
		array( 'title' => 'Clear Communication and Full Access', 'text' => 'One named person runs your account and replies within 24 hours, Monday to Saturday. Your accounts stay in your name, with no lock-in, and you can <a href="/about-us/">meet the team</a> first.' ),
	);
}

/**
 * Why cards: a 3D render, the question a client asks (from Google's advice on
 * hiring an SEO) as a chat bubble, then our answer.
 */
function bx_seo_render_why() {
	$meta = array(
		array( 'shield', 'Do you follow Google’s guidelines?' ),
		array( 'target', 'What results can we expect, and when?' ),
		array( 'team', 'Have you worked in our industry?' ),
		array( 'chat', 'How will you share changes with us?' ),
	);
	foreach ( bx_dm_rows( 'seo_why_items', array( 'title', 'text' ), bx_seo_why_defaults() ) as $i => $w ) {
		$m = isset( $meta[ $i ] ) ? $meta[ $i ] : $meta[0];
		printf(
			'<article class="seo-why reveal"%1$s><div class="seo-why-art" aria-hidden="true"><span class="seo-art-glow"></span>%2$s</div><div class="seo-why-body"><p class="seo-why-q"><span class="seo-why-av" aria-hidden="true"><iconify-icon icon="lucide:user-round"></iconify-icon></span><span><small>You ask</small>%3$s</span></p><span class="seo-why-a" aria-hidden="true"><i>B</i>BoostronixX</span><h3>%4$s</h3><p>%5$s</p></div></article>',
			$i ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			bx_seo_3d( $m[0], 'seo-why-3d', 400 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built in bx_seo_3d().
			esc_html( $m[1] ),
			esc_html( bx_dm_tc( $w['title'] ) ),
			bx_dm_kses( $w['text'] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bx_dm_kses.
		);
	}
}

/* ---------------------------------------------------------------------------
 * Pricing: the shared comparison table with the SEO price sheet.
 * ------------------------------------------------------------------------- */

/**
 * Plans (columns).
 *
 * @return array
 */
function bx_seo_pt_plans() {
	$defaults = array(
		array( 'name' => 'Starter', 'price' => '₹15,000 – ₹30,000', 'recommended' => 0, 'button' => 'Get Quote' ),
		array( 'name' => 'Growth', 'price' => '₹30,000 – ₹40,000', 'recommended' => 1, 'button' => 'Get Quote' ),
		array( 'name' => 'Advanced', 'price' => '₹40,000+', 'recommended' => 0, 'button' => 'Get Quote' ),
	);
	$plans = array_values(
		array_filter(
			bx_dm_rows( 'seo_pt_plans', array( 'name', 'price', 'recommended', 'button' ), $defaults ),
			static function ( $p ) {
				return '' !== trim( (string) $p['name'] );
			}
		)
	);
	return $plans ? array_slice( $plans, 0, 3 ) : $defaults;
}

/**
 * Rows (services).
 *
 * @return array
 */
function bx_seo_pt_rows() {
	$defaults = array(
		array( 'service' => 'Website SEO Audit', 'plan_1' => 'Initial SEO audit', 'plan_2' => 'Detailed SEO audit', 'plan_3' => 'Comprehensive SEO audit' ),
		array( 'service' => 'Keyword Research', 'plan_1' => 'Up to 10 keywords', 'plan_2' => 'Up to 20 keywords', 'plan_3' => '30+ keywords' ),
		array( 'service' => 'Competitor Analysis', 'plan_1' => '—', 'plan_2' => '3–5 competitors', 'plan_3' => '5+ competitors' ),
		array( 'service' => 'Content Optimisation', 'plan_1' => 'Existing content optimisation', 'plan_2' => 'Existing content + new content planning', 'plan_3' => 'Comprehensive content strategy and optimisation' ),
		array( 'service' => 'On-Page SEO', 'plan_1' => '5 pages a month', 'plan_2' => '10–15 pages a month', 'plan_3' => '20+ pages a month' ),
		array( 'service' => 'Technical SEO', 'plan_1' => 'Basic technical checks', 'plan_2' => 'Detailed technical audit and monitoring', 'plan_3' => 'Advanced technical audit and ongoing monitoring' ),
		array( 'service' => 'Off-Page SEO', 'plan_1' => '3–5 outreach activities', 'plan_2' => '10–15 outreach activities', 'plan_3' => '20+ outreach activities, including guest posts' ),
		array( 'service' => 'Google Business Profile', 'plan_1' => '—', 'plan_2' => 'Regular optimisation for 1 location', 'plan_3' => 'Advanced local SEO for multiple locations' ),
		array( 'service' => 'AEO / GEO', 'plan_1' => '—', 'plan_2' => 'Basic content structuring', 'plan_3' => 'Advanced AEO/GEO content strategy' ),
		array( 'service' => 'Reporting', 'plan_1' => '1 monthly report', 'plan_2' => 'Detailed monthly report', 'plan_3' => 'Weekly report' ),
		array( 'service' => 'SEO Research Tools', 'plan_1' => 'Google Keyword Planner, Google Search Console', 'plan_2' => 'SEMrush, Google Search Console, GA4, Moz', 'plan_3' => 'Ahrefs, Google Search Console, GA4, Screaming Frog, Microsoft Clarity' ),
	);
	$rows = array_values(
		array_filter(
			bx_dm_rows( 'seo_pt_rows', array( 'service', 'plan_1', 'plan_2', 'plan_3' ), $defaults ),
			static function ( $r ) {
				return '' !== trim( (string) $r['service'] );
			}
		)
	);
	return $rows ? $rows : $defaults;
}

/**
 * Icon for an SEO table row, picked from its name.
 *
 * @param string $service Row name.
 * @return string
 */
function bx_seo_pt_icon( $service ) {
	$map = array(
		'tool'        => 'lucide:wrench',
		'audit'       => 'lucide:scan-search',
		'keyword'     => 'lucide:key-round',
		'competitor'  => 'lucide:swords',
		'content'     => 'lucide:pen-line',
		'on-page'     => 'lucide:file-text',
		'technical'   => 'lucide:gauge',
		'off-page'    => 'lucide:link',
		'business'    => 'lucide:map-pin',
		'gmb'         => 'lucide:map-pin',
		'aeo'         => 'lucide:sparkles',
		'report'      => 'lucide:bar-chart-3',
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
 * Related services.
 * ------------------------------------------------------------------------- */

/**
 * Default related services.
 *
 * @return array
 */
function bx_seo_rel_defaults() {
	return array(
		array( 'title' => 'Digital Marketing', 'text' => 'If you want more than SEO, our digital marketing plans combine SEO with Google and Meta ads, social media, email and WhatsApp follow-ups. Every channel works toward one goal, and you get a single monthly report showing which channel brought each enquiry.', 'link_label' => 'Explore digital marketing services', 'link_url' => '/services/digital-marketing/' ),
		array( 'title' => 'Performance Marketing', 'text' => 'SEO takes months to build, while ads can bring enquiries within days. We run Google Ads and Meta Ads with call and form tracking, test different ads against each other and move budget to the ones that bring leads at a cost you can afford.', 'link_label' => 'Explore performance marketing', 'link_url' => '/services/performance-marketing/' ),
		array( 'title' => 'Social Media Marketing', 'text' => 'Many buyers see a business on Instagram, Facebook or YouTube before they search for it. We plan a monthly content calendar, design posts and reels, run paid social for local audiences and answer comments and messages, so followers turn into enquiries.', 'link_label' => 'Explore social media marketing', 'link_url' => '/services/social-media-marketing/' ),
		array( 'title' => 'Website Design and Development', 'text' => 'Rankings only help if the page loads fast and makes enquiring easy. Our website team designs and builds business sites, online stores and landing pages built for Core Web Vitals, easy to use on phones and set up for SEO and enquiry tracking from launch day.', 'link_label' => 'Explore website design', 'link_url' => '/services/website-design/' ),
	);
}

/**
 * Related service cards.
 */
function bx_seo_render_related() {
	$icons = array( 'lucide:layers', 'lucide:mouse-pointer-click', 'lucide:share-2', 'lucide:monitor-smartphone' );
	foreach ( bx_dm_rows( 'seo_rel_items', array( 'title', 'text', 'link_label', 'link_url' ), bx_seo_rel_defaults() ) as $i => $r ) {
		printf(
			'<article class="seo-rel reveal"%1$s><span class="seo-rel-ic" aria-hidden="true"><iconify-icon icon="%2$s"></iconify-icon></span><h3>%3$s</h3><p>%4$s</p><a href="%5$s" class="seo-rel-a">%6$s</a></article>',
			$i ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			esc_attr( isset( $icons[ $i ] ) ? $icons[ $i ] : 'lucide:check' ),
			esc_html( bx_dm_tc( $r['title'] ) ),
			esc_html( $r['text'] ),
			esc_url( $r['link_url'] ),
			bx_seo_arrow_label( $r['link_label'], 'lucide:arrow-up-right' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_seo_arrow_label().
		);
	}
}

/**
 * A link label whose arrow icon stays on the same line as the last word.
 *
 * @param string $label Label.
 * @param string $icon  Iconify icon.
 * @return string Safe HTML.
 */
function bx_seo_arrow_label( $label, $icon ) {
	$label = trim( (string) $label );
	$cut   = strrpos( $label, ' ' );
	$head  = false === $cut ? '' : substr( $label, 0, $cut + 1 );
	$last  = false === $cut ? $label : substr( $label, $cut + 1 );
	return esc_html( $head ) . '<span class="seo-nowrap">' . esc_html( $last ) . '<iconify-icon icon="' . esc_attr( $icon ) . '" aria-hidden="true"></iconify-icon></span>';
}

/* ---------------------------------------------------------------------------
 * FAQ (also read by the FAQPage schema while the repeater is empty).
 * ------------------------------------------------------------------------- */

/**
 * FAQ rows as [q, a] (ACF rows, or the doc defaults).
 *
 * @return array
 */
function bx_seo_faq_items() {
	$defaults = array(
		array( 'question' => 'How much does SEO cost per month?', 'answer' => 'It depends on how many pages need work, how competitive your searches are and how much new content you need, so we quote after the free audit. As a guide, a one-off Google Business Profile clean-up starts at about ₹3,000 to ₹5,000, and SEO plans start at ₹15,000 a month.' ),
		array( 'question' => 'How long does SEO take to show results?', 'answer' => 'Local rankings and your Business Profile usually start to move within 4 to 8 weeks, with clearer gains in rankings and organic traffic within 3 to 6 months. Competitive searches can take 6 to 12 months. The exact time depends on your competitors and where your site starts.' ),
		array( 'question' => 'Does BoostronixX change its SEO strategy with Google updates?', 'answer' => 'Yes, when the data shows a change is needed. We follow the updates Google confirms on its Search Status Dashboard and check each client’s Search Console after every update.' ),
		array( 'question' => 'Can you work on a website another agency built?', 'answer' => 'Yes. We need admin access to the website, whether it runs on WordPress, Shopify or custom code, or a contact for your developer.' ),
		array( 'question' => 'Do you write the content, or do I have to?', 'answer' => 'We write it. Our team drafts new pages and updates to existing ones, and you approve them before they go live. We only need facts from you, such as your services, prices, team details and real photos, because those make a page useful and believable.' ),
		array( 'question' => 'Will SEO work for a new website?', 'answer' => 'Yes, but it takes longer, because Google knows little about a new site at first. We start with your Google Business Profile, local searches and less competitive keywords, where a new site can rank sooner, then move to harder searches as the site builds trust.' ),
	);
	$out = array();
	foreach ( bx_dm_rows( 'seo_faq', array( 'question', 'answer' ), $defaults ) as $r ) {
		if ( '' !== trim( (string) $r['question'] ) ) {
			$out[] = array( 'q' => (string) $r['question'], 'a' => (string) $r['answer'] );
		}
	}
	return $out;
}

/**
 * FAQ accordion (same markup as the other service pages).
 */
function bx_seo_render_faqs() {
	foreach ( bx_seo_faq_items() as $i => $f ) {
		printf(
			'<div class="faq border border-line rounded-2xl px-6 bg-paper group%1$s"><button class="faq-head w-full flex items-center justify-between gap-4 py-5 text-left font-display text-lg">%2$s<span class="plus text-accent text-2xl leading-none shrink-0 grid place-items-center"><iconify-icon icon="lucide:plus" aria-hidden="true"></iconify-icon></span></button><div class="faq-body"><div class="group-[.open]:pb-5 pb-0 transition-all text-ink-soft text-sm leading-relaxed">%3$s</div></div></div>',
			0 === $i ? ' open' : '',
			esc_html( $f['q'] ),
			esc_html( $f['a'] )
		);
	}
}
