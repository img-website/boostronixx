<?php
/**
 * One-time content update for the Digital Marketing page (SERVICE - DM brief,
 * Dec 2026).
 *
 * The page's copy lives in ACF fields on the live page, so new template
 * defaults alone don't change what visitors see. The first time an admin
 * opens wp-admin after deploy, this:
 *  - saves the old field values and SEO meta to the option
 *    bx_dm_doc_2026_12_backup (not autoloaded);
 *  - writes the brief's copy into the page fields (hero, service tiles,
 *    "How it connects", dashboards intro, pricing, FAQ rows by question);
 *  - sets the Yoast title and meta description and bumps the modified date;
 *  - makes the brief's internal-link changes in six blog posts (5 links point
 *    to the right page, 5 links removed, words kept). A link is changed only
 *    when its exact text is found as a link; anything not found is logged.
 * The result is stored in the option bx_dm_doc_2026_12 (done + log) so it
 * never runs twice. Blog edits go through wp_update_post, so each post keeps
 * a revision to roll back to.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_init', 'bx_dm_doc_2026_12_maybe_run' );
/**
 * Run the update once, for an admin.
 */
function bx_dm_doc_2026_12_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_dm_doc_2026_12' ) ) {
		return;
	}
	if ( ! function_exists( 'update_field' ) ) {
		return;
	}
	$log = bx_dm_doc_2026_12_run();
	update_option( 'bx_dm_doc_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => $log ), false );
}

/**
 * Apply the update. Returns a log of what changed.
 *
 * @return array
 */
function bx_dm_doc_2026_12_run() {
	$log  = array();
	$page = get_page_by_path( 'services/digital-marketing' );
	if ( ! $page ) {
		return array( 'page not found' );
	}
	$id = (int) $page->ID;

	// Backup first.
	update_option(
		'bx_dm_doc_2026_12_backup',
		array(
			'fields'   => function_exists( 'get_fields' ) ? get_fields( $id ) : array(),
			'title'    => get_post_meta( $id, '_yoast_wpseo_title', true ),
			'metadesc' => get_post_meta( $id, '_yoast_wpseo_metadesc', true ),
		),
		false
	);

	// Plain fields (by field key, so ACF never has to guess).
	$plain = array(
		'f_digital_marketing_hero_heading'        => 'Digital Marketing Services ',
		'f_digital_marketing_hero_heading_accent' => 'in Jaipur',
		'f_digital_marketing_hero_text'           => 'BoostronixX offers full-funnel digital marketing services in Jaipur, with SEO, Google and Meta ads, social media and landing pages planned together from the first search to a repeat customer. Tell us the result you need most, like more calls, enquiries or online sales, and we plan the channels around it.',
		'f_digital_marketing_hero_cta2'           => array( 'title' => 'See plans and prices', 'url' => '#pricing', 'target' => '' ),
		'f_digital_marketing_channels_eyebrow'    => "What's included",
		'f_digital_marketing_channels_heading'    => 'Digital marketing services we run for Jaipur businesses',
		'f_digital_marketing_channels_text'       => 'Use one service or combine several. When we run more than one, they share one plan and one monthly report, so you can see which channel brought each enquiry.',
		'f_digital_marketing_analytics_text'      => "You get a live view of what's working: traffic, leads, conversion rate and revenue, with each result traced to the channel that brought it.",
		'f_digital_marketing_pricing_eyebrow'     => 'Plans & pricing',
		'f_digital_marketing_pricing_heading'     => 'What Digital Marketing Services Cost in Jaipur?',
		'f_digital_marketing_pricing_text'        => bx_dm_pricing_intro_default(),
	);
	foreach ( $plain as $key => $value ) {
		update_field( $key, $value, $id );
	}
	$log[] = 'page fields: ' . count( $plain );

	// Service tiles: add the one-line description to each tile by its label.
	$tile_text = array();
	foreach ( bx_digital_marketing_channel_defaults() as $d ) {
		$tile_text[ strtolower( html_entity_decode( $d['label'], ENT_QUOTES, 'UTF-8' ) ) ] = $d['text'];
	}
	$rows = get_field( 'f_digital_marketing_channels_items', $id, false );
	if ( is_array( $rows ) && $rows ) {
		$hit = 0;
		foreach ( $rows as $i => $r ) {
			$label = strtolower( html_entity_decode( (string) ( isset( $r['f_digital_marketing_channel_label'] ) ? $r['f_digital_marketing_channel_label'] : '' ), ENT_QUOTES, 'UTF-8' ) );
			if ( isset( $tile_text[ $label ] ) ) {
				$rows[ $i ]['f_digital_marketing_channel_text'] = $tile_text[ $label ];
				++$hit;
			}
		}
		update_field( 'f_digital_marketing_channels_items', $rows, $id );
		$log[] = 'service tiles: ' . $hit . '/' . count( $rows );
	}

	// "How it connects" cards: new text by title (Attract / Engage / Convert / Retain).
	$flow_text = array(
		'attract' => 'SEO, your Google Business Profile and useful content bring in people who are already searching for what you offer in Jaipur. This stage builds over months, but the visits it brings keep coming without paying for each click.',
		'engage'  => 'Social media posts, reels and emails keep you in front of people who visited but didn’t enquire, so they remember you when they are ready to decide. Progress shows up as returning visitors and messages, not just likes.',
		'convert' => 'Google and Meta ads and landing pages turn that interest into an enquiry: a call, a form or a WhatsApp chat. Each enquiry is tracked to the ad or search that brought it, so the budget moves to what works. Read the common <a href="/blog/why-your-landing-pages-are-not-converting-visitors/">reasons landing pages fail to convert</a>.',
		'retain'  => 'WhatsApp and email follow-ups and reminders bring past customers back. For a clinic that means repeat appointments, for an online store repeat orders, and for a school re-enrolments and sibling admissions.',
	);
	$rows = get_field( 'f_digital_marketing_flow_items', $id, false );
	if ( is_array( $rows ) && $rows ) {
		$hit = 0;
		foreach ( $rows as $i => $r ) {
			$title = strtolower( trim( (string) ( isset( $r['f_digital_marketing_flow_title'] ) ? $r['f_digital_marketing_flow_title'] : '' ) ) );
			if ( isset( $flow_text[ $title ] ) ) {
				$rows[ $i ]['f_digital_marketing_flow_text'] = $flow_text[ $title ];
				++$hit;
			}
		}
		update_field( 'f_digital_marketing_flow_items', $rows, $id );
		$log[] = 'flow cards: ' . $hit . '/' . count( $rows );
	}

	// FAQ: one question renamed, three answers rewritten (matched by question).
	// The cost answer follows the doc's new plan table (Basic / Growth / Advanced).
	$faq_q = array(
		'how much do digital marketing services cost in jaipur?' => 'How much do your digital marketing plans cost?',
	);
	$faq_a = array(
		'is digital marketing different from just running ads?' => 'Yes. Ads bring enquiries only while you pay for them. Digital marketing also covers SEO, content, email and social media, which keep bringing visitors and enquiries after a campaign ends.',
		'when will i see results?'                              => 'Ads can bring enquiries quickly, while SEO and your Google Business Profile build over months. By the end of the first 90 days you should see a clear trend in your monthly report.',
		'how much do digital marketing services cost in jaipur?' => bx_dm_faq_cost_answer(),
		'how much do your digital marketing plans cost?'         => bx_dm_faq_cost_answer(),
	);
	$rows = get_field( 'f_digital_marketing_faq_items', $id, false );
	if ( is_array( $rows ) && $rows ) {
		$hit = 0;
		foreach ( $rows as $i => $r ) {
			$q = strtolower( trim( (string) ( isset( $r['f_digital_marketing_faq_q'] ) ? $r['f_digital_marketing_faq_q'] : '' ) ) );
			if ( isset( $faq_a[ $q ] ) ) {
				$rows[ $i ]['f_digital_marketing_faq_a'] = $faq_a[ $q ];
				++$hit;
			}
			if ( isset( $faq_q[ $q ] ) ) {
				$rows[ $i ]['f_digital_marketing_faq_q'] = $faq_q[ $q ];
				++$hit;
			}
		}
		update_field( 'f_digital_marketing_faq_items', $rows, $id );
		$log[] = 'faq edits: ' . $hit . '/4';
	}

	// SEO title + description, then save the page (new modified date; Yoast
	// and the page cache pick the change up on save).
	update_post_meta( $id, '_yoast_wpseo_title', 'Digital Marketing Services in Jaipur | BoostronixX' );
	update_post_meta( $id, '_yoast_wpseo_metadesc', 'Digital marketing services in Jaipur, including SEO, Google and Meta ads, social media and website design, planned together so more customers find you.' );
	wp_update_post( array( 'ID' => $id ) );
	$log[] = 'seo meta + modified date';

	return array_merge( $log, bx_dm_doc_2026_12_blog_links() );
}

/**
 * The brief's internal-link changes in six blog posts.
 *
 * Each entry: post slug, link text, new href ('' = remove the link and keep
 * the words). Only an <a> whose text is exactly the link text is changed.
 *
 * @return array Log lines.
 */
function bx_dm_doc_2026_12_blog_links() {
	$edits = array(
		array( 'digital-marketing-cost-in-jaipur', 'digital marketing services in Jaipur', '/services/digital-marketing/' ),
		array( 'digital-marketing-cost-in-jaipur', 'Digital Marketing Company in Jaipur', '' ),
		array( 'seo-audit-cost-in-jaipur', 'Digital Marketing Agency in Jaipur', '/' ),
		array( 'seo-audit-cost-in-jaipur', 'digital marketing company in Jaipur', '' ),
		array( 'how-to-optimize-for-ai-search-aeo-guide', 'Digital Marketing Agency in Jaipur', '/' ),
		array( 'how-to-choose-digital-marketing-agency-jaipur', 'ROI-driven digital marketing agency', '/' ),
		array( 'how-to-choose-digital-marketing-agency-jaipur', 'best digital marketing company in Jaipur', '' ),
		array( 'benefits-of-hiring-digital-marketing-company-jaipur', 'digital marketing services for startups in Jaipur', '/services/digital-marketing/' ),
		array( 'benefits-of-hiring-digital-marketing-company-jaipur', 'best digital marketing company in Jaipur', '' ),
		array( 'local-seo-checklist-for-jaipur-businesses', 'Hire digital marketing agency in Jaipur', '' ),
	);

	$by_post = array();
	foreach ( $edits as $e ) {
		$by_post[ $e[0] ][] = array( $e[1], $e[2] );
	}

	$log = array();
	foreach ( $by_post as $slug => $list ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $post ) {
			$log[] = "blog {$slug}: post not found";
			continue;
		}
		$content = (string) $post->post_content;
		$changed = 0;
		foreach ( $list as $edit ) {
			list( $text, $href ) = $edit;
			// <a ...>text</a>, optionally with the text wrapped in <strong>/<em>.
			$re    = '#<a\b[^>]*>(\s*(?:<(?:strong|em|b)>)?)' . preg_quote( $text, '#' ) . '((?:</(?:strong|em|b)>)?\s*)</a>#u';
			$count = 0;
			$content = preg_replace_callback(
				$re,
				function ( $m ) use ( $text, $href ) {
					$inner = $m[1] . $text . $m[2];
					return '' === $href ? $inner : '<a href="' . esc_url( $href ) . '">' . $inner . '</a>';
				},
				$content,
				1,
				$count
			);
			$log[] = sprintf( 'blog %s: "%s" %s', $slug, $text, $count ? ( '' === $href ? 'unlinked' : '-> ' . $href ) : 'NOT FOUND' );
			$changed += $count;
		}
		if ( $changed ) {
			kses_remove_filters();
			wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $content ) ) );
			kses_init();
		}
	}
	return $log;
}

/* ---------------------------------------------------------------------------
 * One-time: take reviews the owner asked to hide off the site (Dec 2026):
 * Mohit Mittal and Khushi Vijay.
 *
 * The Google reviews slider (home and Digital Marketing pages) reads the home
 * page's "Reviews" repeater. This deletes the listed reviewers' rows from it,
 * so wp-admin and the site match. The old rows are kept in the option
 * bx_reviews_2026_12_backup; the result is logged in bx_reviews_2026_12.
 * ------------------------------------------------------------------------- */

add_action( 'admin_init', 'bx_reviews_2026_12_maybe_run' );
/**
 * Run the clean-up once, for an admin.
 */
function bx_reviews_2026_12_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_reviews_2026_12' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	update_option( 'bx_reviews_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => bx_reviews_2026_12_run() ), false );
}

/**
 * Remove the hidden reviewers' rows. Names match case-insensitively.
 *
 * @return array Log.
 */
function bx_reviews_2026_12_run() {
	$hide = array( 'mohit mittal', 'khushi vijay' );
	$id   = (int) get_option( 'page_on_front' );
	$rows = $id ? get_field( 'reviews', $id ) : false;
	if ( ! is_array( $rows ) || ! $rows ) {
		return array( 'no review rows' );
	}
	$keep = array();
	$log  = array();
	foreach ( $rows as $r ) {
		$name = strtolower( trim( (string) ( isset( $r['name'] ) ? $r['name'] : '' ) ) );
		if ( in_array( $name, $hide, true ) ) {
			$log[] = 'removed review by ' . $r['name'];
			continue;
		}
		$keep[] = $r;
	}
	if ( count( $keep ) === count( $rows ) ) {
		return array( 'nothing to remove' );
	}
	if ( ! get_option( 'bx_reviews_2026_12_backup' ) ) {
		update_option( 'bx_reviews_2026_12_backup', $rows, false );
	}
	update_field( 'f_reviews', $keep, $id );
	return $log;
}

/* ---------------------------------------------------------------------------
 * One-time: new plan prices everywhere (Dec 2026).
 *
 * The Digital Marketing page now has Basic ₹50,000–₹75,000, Growth
 * ₹75,000–₹1,00,000 and Advanced ₹1,00,000+. The home page keeps its copy in
 * ACF fields on the live site, so its "Prices published upfront" card and its
 * cost FAQ answer are updated here. Old values go to the option
 * bx_prices_2026_12_backup; the result is logged in bx_prices_2026_12.
 * ------------------------------------------------------------------------- */

add_action( 'admin_init', 'bx_prices_2026_12_maybe_run' );
/**
 * Run the price update once, for an admin.
 */
function bx_prices_2026_12_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_prices_2026_12' ) ) {
		return;
	}
	update_option( 'bx_prices_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => bx_prices_2026_12_run() ), false );
}

/**
 * Update the home page's stored card text and FAQ answer.
 *
 * @return array Log.
 */
function bx_prices_2026_12_run() {
	$id = (int) get_option( 'page_on_front' );
	if ( ! $id ) {
		return array( 'no front page' );
	}
	$log    = array();
	$backup = array();

	// "Prices published upfront" card: only the starting price changes.
	$n = (int) get_post_meta( $id, 'whyus_cards', true );
	for ( $i = 0; $i < $n; $i++ ) {
		$k = 'whyus_cards_' . $i . '_text';
		$v = (string) get_post_meta( $id, $k, true );
		if ( false !== strpos( $v, '₹15,000 a month' ) ) {
			$backup[ $k ] = $v;
			update_post_meta( $id, $k, str_replace( '₹15,000 a month', '₹50,000 a month', $v ) );
			$log[] = 'home card ' . $i . ': starting price -> ₹50,000';
		}
	}

	// Cost FAQ: the answer that lists the three old tiers.
	$n = (int) get_post_meta( $id, 'faq_items', true );
	for ( $i = 0; $i < $n; $i++ ) {
		$k = 'faq_items_' . $i . '_answer';
		$v = (string) get_post_meta( $id, $k, true );
		if ( false !== strpos( $v, '₹15,000 to ₹40,000' ) ) {
			$backup[ $k ] = $v;
			update_post_meta( $id, $k, bx_home_cost_faq_answer() );
			$log[] = 'home faq ' . $i . ': new tiers';
		}
	}

	if ( $backup ) {
		update_option( 'bx_prices_2026_12_backup', $backup, false );
	}
	return array_merge( $log ? $log : array( 'home: nothing to change' ), bx_prices_2026_12_blogs() );
}

/**
 * The plan-tier parts of two blogs (owner approved, 8 Dec 2026): the package
 * tables, the agency guide's two summary lines and its FAQ answer. General
 * Jaipur market figures in the articles are left as they are. Each edit
 * applies only where its old text is found; anything missing is logged.
 * Saved with wp_update_post, so each post keeps a revision to roll back to.
 *
 * @return array Log.
 */
function bx_prices_2026_12_blogs() {
	$covers = array(
		'basic'    => array( 'Marketing roadmap, audience research, essential on-page SEO, social media posting and basic content', 'Local businesses building their online presence' ),
		'growth'   => array( 'Everything in Basic, plus Google and Meta ads, technical and local SEO, WhatsApp campaigns and conversion improvements', 'SMEs ready to grow across channels' ),
		'advanced' => array( 'Comprehensive growth strategy, advanced SEO, retargeting campaigns, automated WhatsApp nurturing and conversion analysis', 'Larger and multi-location brands' ),
	);
	$row = static function ( $name, $key, $price ) use ( $covers ) {
		return '<tr><td><strong>' . $name . '</strong></td><td>' . $covers[ $key ][0] . '</td><td>' . $price . '</td><td>' . $covers[ $key ][1] . '</td></tr>';
	};
	$tr = static function ( $name ) {
		return '#<tr>\s*<td><strong>' . preg_quote( $name, '#' ) . '(?:&nbsp;|\s)*</strong></td>(?:(?!</tr>).)*</tr>#su';
	};

	$edits = array(
		'digital-marketing-cost-in-jaipur'              => array(
			array( 're', $tr( 'Starter' ), $row( 'Basic', 'basic', '₹50,000 to ₹75,000' ) ),
			array( 're', $tr( 'Growth' ), $row( 'Growth', 'growth', '₹75,000 to ₹1,00,000' ) ),
			array( 're', $tr( 'Full-Funnel' ), $row( 'Advanced', 'advanced', '₹1,00,000+' ) ),
		),
		'how-to-choose-digital-marketing-agency-jaipur' => array(
			array( 'str', 'roughly &#8377;15,000&ndash;&#8377;40,000 for local work and &#8377;1,00,000+ for full-funnel campaigns', 'roughly &#8377;50,000&ndash;&#8377;75,000 for a Basic plan and &#8377;1,00,000+ for Advanced, full-funnel campaigns' ),
			array( 're', $tr( 'Starter' ), $row( 'Basic', 'basic', '<strong>₹50,000 – ₹75,000</strong>' ) ),
			array( 're', $tr( 'Growth' ), $row( 'Growth', 'growth', '<strong>₹75,000 – ₹1,00,000</strong>' ) ),
			array( 're', $tr( 'Full-funnel' ), $row( 'Advanced', 'advanced', '<strong>₹1,00,000+</strong>' ) ),
			array( 'str', 'roughly &#8377;15,000&ndash;&#8377;40,000 for local, &#8377;40,000&ndash;&#8377;1,00,000 for multi-channel growth, and &#8377;1,00,000&ndash;&#8377;2,50,000+ for full-funnel', 'roughly &#8377;50,000&ndash;&#8377;75,000 for Basic, &#8377;75,000&ndash;&#8377;1,00,000 for Growth, and &#8377;1,00,000+ for Advanced, full-funnel work' ),
		),
	);

	$log    = array();
	$backup = get_option( 'bx_prices_2026_12_backup', array() );
	foreach ( $edits as $slug => $list ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $post ) {
			$log[] = 'blog ' . $slug . ': NOT FOUND';
			continue;
		}
		$content = (string) $post->post_content;
		$changed = 0;
		foreach ( $list as $i => $e ) {
			$count = 0;
			if ( 're' === $e[0] ) {
				// Skip a row that already reads as the new one (re-runs).
				if ( preg_match( $e[1], $content, $m ) && $m[0] !== $e[2] ) {
					$repl    = $e[2];
					$content = preg_replace_callback( $e[1], static function () use ( $repl ) {
						return $repl;
					}, $content, 1, $count );
				}
			} elseif ( false !== strpos( $content, $e[1] ) ) {
				$content = str_replace( $e[1], $e[2], $content, $count );
			}
			$log[]    = 'blog ' . $slug . ' edit ' . ( $i + 1 ) . ': ' . ( $count ? 'done' : 'not found' );
			$changed += $count;
		}
		if ( $changed ) {
			if ( ! isset( $backup[ 'post_' . $post->ID ] ) ) {
				$backup[ 'post_' . $post->ID ] = $post->post_content;
			}
			kses_remove_filters();
			wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $content ) ) );
			kses_init();
		}
	}

	// The agency guide's FAQ answer (also its FAQPage schema).
	$guide = get_page_by_path( 'how-to-choose-digital-marketing-agency-jaipur', OBJECT, 'post' );
	if ( $guide ) {
		$n   = (int) get_post_meta( $guide->ID, 'f_post_faqs', true );
		$hit = 0;
		for ( $i = 0; $i < max( 1, $n ); $i++ ) {
			$k = 'f_post_faqs_' . $i . '_answer';
			$v = (string) get_post_meta( $guide->ID, $k, true );
			if ( false !== strpos( $v, '₹15,000–₹40,000' ) ) {
				$backup[ 'post_' . $guide->ID . '_' . $k ] = $v;
				update_post_meta( $guide->ID, $k, 'Most Jaipur agencies work on a monthly retainer rather than a one-off project fee. Our plans start at ₹50,000–₹75,000 a month for Basic (strategy, essential SEO, social media and content); Growth, which adds Google and Meta ads and WhatsApp campaigns, runs ₹75,000–₹1,00,000; and Advanced multi-channel work is ₹1,00,000+. Ad spend is normally billed separately from agency fees, and your exact quote depends on scope and how competitive your category is.' );
				++$hit;
			}
		}
		$log[] = 'blog agency guide FAQ: ' . ( $hit ? 'done' : 'not found' );
	}
	update_option( 'bx_prices_2026_12_backup', $backup, false );
	return $log;
}


/* ---------------------------------------------------------------------------
 * One-time: new contact email growth@boostronixx.com everywhere (Dec 2026).
 *
 * Swaps boostronixx@gmail.com in published content, page fields (ACF), the
 * stored page schema (_bx_schema), Yoast settings and the site settings.
 * Serialized values are unserialized, swapped and saved again, so their
 * lengths stay right. Lead notifications go to the new address with the
 * Gmail inbox kept as a second copy (Site settings → Contact → Leads
 * notification email; delete it there when the new inbox is in use).
 * Skipped: revisions, transients, the FAQ assistant's page cache (rebuilt
 * nightly) and the backup options. Old values: bx_email_2026_12_backup.
 * ------------------------------------------------------------------------- */

add_action( 'admin_init', 'bx_email_2026_12_maybe_run' );
/**
 * Run the email swap once, for an admin.
 */
function bx_email_2026_12_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_email_2026_12' ) ) {
		return;
	}
	update_option( 'bx_email_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => bx_email_2026_12_run() ), false );
}

/**
 * Replace the old address inside any value (strings, arrays, objects).
 *
 * @param mixed $v Value.
 * @param int   $n Replacements made (by reference).
 * @return mixed
 */
function bx_email_2026_12_swap( $v, &$n ) {
	if ( is_string( $v ) ) {
		$c  = 0;
		$v  = str_replace( 'boostronixx@gmail.com', 'growth@boostronixx.com', $v, $c );
		$n += $c;
	} elseif ( is_array( $v ) ) {
		foreach ( $v as $k => $x ) {
			$v[ $k ] = bx_email_2026_12_swap( $x, $n );
		}
	} elseif ( is_object( $v ) && ! ( $v instanceof __PHP_Incomplete_Class ) ) {
		foreach ( get_object_vars( $v ) as $k => $x ) {
			$v->$k = bx_email_2026_12_swap( $x, $n );
		}
	}
	return $v;
}

/**
 * Swap the address across the site.
 *
 * @return array Log.
 */
function bx_email_2026_12_run() {
	global $wpdb;
	$like   = '%' . $wpdb->esc_like( 'boostronixx@gmail.com' ) . '%';
	$log    = array();
	$backup = array();

	// Published content.
	$posts = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE ( post_content LIKE %s OR post_excerpt LIKE %s ) AND post_type <> 'revision' AND post_status IN ( 'publish', 'draft', 'private', 'future' )", $like, $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $posts as $p ) {
		$n = 0;
		$c = bx_email_2026_12_swap( $p->post_content, $n );
		$e = bx_email_2026_12_swap( $p->post_excerpt, $n );
		if ( $n ) {
			$backup[ 'post_' . $p->ID ] = array( $p->post_content, $p->post_excerpt );
			kses_remove_filters();
			wp_update_post( wp_slash( array( 'ID' => (int) $p->ID, 'post_content' => $c, 'post_excerpt' => $e ) ) );
			kses_init();
			$log[] = 'post ' . $p->ID . ': ' . $n;
		}
	}

	// Post meta (ACF fields, _bx_schema JSON). By meta id, so nothing is unslashed.
	$metas = $wpdb->get_results( $wpdb->prepare( "SELECT m.meta_id, m.post_id, m.meta_key, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_value LIKE %s AND p.post_type <> 'revision'", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $metas as $m ) {
		$n = 0;
		$v = bx_email_2026_12_swap( maybe_unserialize( $m->meta_value ), $n );
		if ( $n ) {
			$backup[ 'meta_' . $m->meta_id ] = $m->meta_value;
			update_metadata_by_mid( 'post', (int) $m->meta_id, $v );
			clean_post_cache( (int) $m->post_id );
			$log[] = 'meta ' . $m->post_id . ' ' . $m->meta_key;
		}
	}

	// Options (site settings, Yoast). Lead notifications keep a Gmail copy.
	$skip  = array( 'bxcore_faq_kb_pages', 'bx_email_2026_12', 'bx_email_2026_12_backup' );
	$names = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_value LIKE %s AND option_name NOT LIKE %s AND option_name NOT LIKE %s AND option_name NOT LIKE %s", $like, $wpdb->esc_like( '_transient' ) . '%', $wpdb->esc_like( '_site_transient' ) . '%', '%' . $wpdb->esc_like( '_backup' ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $names as $name ) {
		if ( in_array( $name, $skip, true ) ) {
			continue;
		}
		$old = get_option( $name );
		if ( 'options_leads_email' === $name ) {
			$backup[ 'opt_' . $name ] = $old;
			update_option( $name, 'growth@boostronixx.com, boostronixx@gmail.com' );
			$log[] = 'option leads_email: new + Gmail copy';
			continue;
		}
		$n = 0;
		$v = bx_email_2026_12_swap( $old, $n );
		if ( $n ) {
			$backup[ 'opt_' . $name ] = $old;
			update_option( $name, $v );
			$log[] = 'option ' . $name . ': ' . $n;
		}
	}

	update_option( 'bx_email_2026_12_backup', $backup, false );
	return $log ? $log : array( 'nothing to change' );
}

/* ---------------------------------------------------------------------------
 * SEO Services page (the "Seo" tab of the content doc, Dec 2026).
 *
 * The page copy itself needs no migration: the rebuilt template reads new
 * seo_* fields whose defaults are the doc's copy. Only the Yoast fields are
 * stored per page, so the first admin visit after deploy sets the doc's meta
 * title and description, the shorter social title, and a social description
 * that matches the meta description; then it saves the page (new modified
 * date). Old values go to bx_seo_doc_2026_12_backup; the result is stored in
 * bx_seo_doc_2026_12 so it never runs twice. The social image is set in the
 * editor after its upload.
 * ------------------------------------------------------------------------- */

add_action( 'admin_init', 'bx_seo_doc_2026_12_maybe_run' );
/**
 * Run the SEO page update once, for an admin.
 */
function bx_seo_doc_2026_12_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_seo_doc_2026_12' ) ) {
		return;
	}
	$log = bx_seo_doc_2026_12_run();
	update_option( 'bx_seo_doc_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => $log ), false );
}

/**
 * Apply the SEO page update. Returns a log.
 *
 * @return array
 */
function bx_seo_doc_2026_12_run() {
	$page = get_page_by_path( 'services/seo-services' );
	if ( ! $page ) {
		return array( 'page not found' );
	}
	$id    = (int) $page->ID;
	$desc  = 'BoostronixX is an SEO service in Jaipur for schools, hospitals, real estate and D2C brands, with technical, local and AI search SEO.';
	$meta  = array(
		'_yoast_wpseo_title'                 => 'SEO Services in Jaipur | AEO & GEO | BoostronixX',
		'_yoast_wpseo_metadesc'              => $desc,
		'_yoast_wpseo_opengraph-title'       => 'SEO Services in Jaipur | AEO & GEO',
		'_yoast_wpseo_twitter-title'         => 'SEO Services in Jaipur | AEO & GEO',
		'_yoast_wpseo_opengraph-description' => $desc,
		'_yoast_wpseo_twitter-description'   => $desc,
	);
	$backup = array();
	foreach ( array_keys( $meta ) as $k ) {
		$backup[ $k ] = get_post_meta( $id, $k, true );
	}
	update_option( 'bx_seo_doc_2026_12_backup', $backup, false );

	$log = array();
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, $v );
		$log[] = $k;
	}
	wp_update_post( array( 'ID' => $id ) );
	$log[] = 'modified date';
	return $log;
}

/* ---------------------------------------------------------------------------
 * Social Media Marketing page (the "smm" tab of the content doc, Dec 2026).
 * Same pattern as the SEO page: copy comes from the template defaults; only
 * the Yoast fields are stored per page. Backup: bx_smm_doc_2026_12_backup.
 * ------------------------------------------------------------------------- */

add_action( 'admin_init', 'bx_smm_doc_2026_12_maybe_run' );
/**
 * Run the SMM page update once, for an admin.
 */
function bx_smm_doc_2026_12_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_smm_doc_2026_12' ) ) {
		return;
	}
	$page = get_page_by_path( 'services/social-media-marketing' );
	if ( ! $page ) {
		update_option( 'bx_smm_doc_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => array( 'page not found' ) ), false );
		return;
	}
	$id   = (int) $page->ID;
	$desc = 'Social media marketing company in Jaipur for Instagram, Facebook, LinkedIn and YouTube, with reels, design and community management.';
	$meta = array(
		'_yoast_wpseo_title'                 => 'Social Media Marketing Company in Jaipur | BoostronixX',
		'_yoast_wpseo_metadesc'              => $desc,
		'_yoast_wpseo_opengraph-title'       => 'Social Media Marketing Company in Jaipur',
		'_yoast_wpseo_twitter-title'         => 'Social Media Marketing Company in Jaipur',
		'_yoast_wpseo_opengraph-description' => $desc,
		'_yoast_wpseo_twitter-description'   => $desc,
	);
	$backup = array();
	foreach ( array_keys( $meta ) as $k ) {
		$backup[ $k ] = get_post_meta( $id, $k, true );
	}
	update_option( 'bx_smm_doc_2026_12_backup', $backup, false );
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, $v );
	}
	wp_update_post( array( 'ID' => $id ) );
	update_option( 'bx_smm_doc_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => array_keys( $meta ) ), false );
}

add_action( 'admin_init', 'bx_smm_reels_2026_12b_maybe_run' );
/**
 * Reels update from the content doc (9 Dec 2026): new view counts (76.8K,
 * 65.8K) and the third reel swapped for Dc5Ly8qqH6J (20.3K). Saving the page
 * stored the old rows as ACF values, so the rows are rewritten once here.
 * Backup: bx_smm_reels_2026_12b_backup.
 */
function bx_smm_reels_2026_12b_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_smm_reels_2026_12b' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$page = get_page_by_path( 'services/social-media-marketing' );
	if ( ! $page ) {
		update_option( 'bx_smm_reels_2026_12b', array( 'done' => current_time( 'mysql' ), 'log' => array( 'page not found' ) ), false );
		return;
	}
	$id = (int) $page->ID;
	update_option( 'bx_smm_reels_2026_12b_backup', get_field( 'smm_reels', $id, false ), false );
	$ok = update_field(
		'smm_reels',
		array(
			array( 'url' => 'https://www.instagram.com/reel/DdG66a2I9l-/', 'views' => '76.8K' ),
			array( 'url' => 'https://www.instagram.com/reel/DcJmwJZzaBR/', 'views' => '65.8K' ),
			array( 'url' => 'https://www.instagram.com/reel/Dc5Ly8qqH6J/', 'views' => '20.3K' ),
		),
		$id
	);
	update_option( 'bx_smm_reels_2026_12b', array( 'done' => current_time( 'mysql' ), 'log' => array( 'smm_reels ' . ( $ok ? 'updated' : 'update_field returned false' ) ) ), false );
}
