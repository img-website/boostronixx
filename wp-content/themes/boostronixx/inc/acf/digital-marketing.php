<?php
/**
 * ACF field group for the Digital Marketing page template (page-digital-marketing.php).
 *
 * Registered in PHP (version-controlled, not DB-only) and bound to the page
 * template via location rules. Defaults mirror the original hard-coded content;
 * the template falls back to the same defaults via bx_field()/render helpers so
 * nothing ever blanks if ACF is off.
 *
 * Every field key/name is prefixed with `digital_marketing_` for global
 * uniqueness so it never collides with other page groups.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'bx_acf_digital_marketing' );
/**
 * Register the Digital Marketing field group.
 */
function bx_acf_digital_marketing() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'        => 'group_digital-marketing',
			'title'      => 'Digital Marketing Page Content',
			'location'   => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-digital-marketing.php',
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(

				// ---------------- HERO TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_hero',
					'label' => 'Hero',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_hero_badge',
					'name'          => 'digital_marketing_hero_badge',
					'label'         => 'Badge text',
					'type'          => 'text',
					'default_value' => 'Full-funnel growth, measured',
				),
				array(
					'key'           => 'f_digital_marketing_hero_heading',
					'name'          => 'digital_marketing_hero_heading',
					'label'         => 'H1 (before accent words)',
					'type'          => 'text',
					'default_value' => 'Digital Marketing Services ',
				),
				array(
					'key'           => 'f_digital_marketing_hero_heading_accent',
					'name'          => 'digital_marketing_hero_heading_accent',
					'label'         => 'H1 — accent words',
					'type'          => 'text',
					'default_value' => 'in Jaipur',
				),
				array(
					'key'           => 'f_digital_marketing_hero_text',
					'name'          => 'digital_marketing_hero_text',
					'label'         => 'Intro paragraph',
					'type'          => 'textarea',
					'rows'          => 4,
					'default_value' => 'BoostronixX offers full-funnel digital marketing services in Jaipur, with SEO, Google and Meta ads, social media and landing pages planned together from the first search to a repeat customer. Tell us the result you need most, like more calls, enquiries or online sales, and we plan the channels around it.',
				),
				array(
					'key'           => 'f_digital_marketing_hero_cta1',
					'name'          => 'digital_marketing_hero_cta_primary',
					'label'         => 'Primary button',
					'type'          => 'link',
					'return_format' => 'array',
				),
				array(
					'key'           => 'f_digital_marketing_hero_cta2',
					'name'          => 'digital_marketing_hero_cta_secondary',
					'label'         => 'Secondary button',
					'instructions'  => 'Default: "See plans and prices" → #pricing.',
					'type'          => 'link',
					'return_format' => 'array',
				),

				// ---------------- CHANNELS TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_channels',
					'label' => 'Channels',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_channels_eyebrow',
					'name'          => 'digital_marketing_channels_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'What\'s included',
				),
				array(
					'key'           => 'f_digital_marketing_channels_heading',
					'name'          => 'digital_marketing_channels_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Digital marketing services we run for Jaipur businesses',
				),
				array(
					'key'           => 'f_digital_marketing_channels_text',
					'name'          => 'digital_marketing_channels_text',
					'label'         => 'Text',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => 'Use one service or combine several. When we run more than one, they share one plan and one monthly report, so you can see which channel brought each enquiry.',
				),
				array(
					'key'          => 'f_digital_marketing_channels_items',
					'name'         => 'digital_marketing_channels',
					'label'        => 'Service tiles',
					'instructions' => 'Leave empty to keep the current defaults. Icon = Iconify name (e.g. lucide:search); the tile shows the matching Google / Meta / WhatsApp logo when the label names that service. Description may contain links: <a href="/path/">text</a>.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add channel',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_channel_icon',
							'name'  => 'digital_marketing_channel_icon',
							'label' => 'Icon',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_channel_label',
							'name'  => 'digital_marketing_channel_label',
							'label' => 'Label',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_channel_text',
							'name'  => 'digital_marketing_channel_text',
							'label' => 'Description (one line)',
							'type'  => 'textarea',
							'rows'  => 2,
						),
					),
				),

				// ---------------- FUNNEL FLOW TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_flow',
					'label' => 'Funnel flow',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_flow_eyebrow',
					'name'          => 'digital_marketing_flow_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'How it connects',
				),
				array(
					'key'           => 'f_digital_marketing_flow_heading',
					'name'          => 'digital_marketing_flow_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Full-funnel digital marketing in Jaipur, from first click to loyal customer',
				),
				array(
					'key'           => 'f_digital_marketing_flow_intro',
					'name'          => 'digital_marketing_flow_intro',
					'label'         => 'Intro line',
					'instructions'  => 'Links allowed: <a href="/path/">text</a>.',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => 'Ads bring enquiries only while you keep paying for them, which is <a href="/blog/why-ads-alone-dont-work-funnel-based-performance-marketing/">why ads alone don’t work</a> for most businesses. Each stage below does a different job, so enquiries keep coming after a campaign ends.',
				),
				array(
					'key'          => 'f_digital_marketing_flow_items',
					'name'         => 'digital_marketing_flow',
					'label'        => 'Flow cards',
					'instructions' => 'Leave empty to keep the current defaults. Icon = Iconify name. Text may contain links: <a href="/path/">text</a>.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add card',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_flow_icon',
							'name'  => 'digital_marketing_flow_icon',
							'label' => 'Icon',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_flow_title',
							'name'  => 'digital_marketing_flow_title',
							'label' => 'Title',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_flow_text',
							'name'  => 'digital_marketing_flow_text',
							'label' => 'Text',
							'type'  => 'textarea',
							'rows'  => 4,
						),
					),
				),

				// ---------------- CTA BAND (after "How it connects") ----------------
				array(
					'key'   => 'tab_digital_marketing_band',
					'label' => 'CTA band',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_band_heading',
					'name'          => 'digital_marketing_band_heading',
					'label'         => 'Heading (styled text, not an H2)',
					'type'          => 'text',
					'default_value' => 'Find out which services to start with',
				),
				array(
					'key'           => 'f_digital_marketing_band_text',
					'name'          => 'digital_marketing_band_text',
					'label'         => 'Text',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => 'Send us your website and your goal. We review your site, Google Business Profile and ads, then send 2–3 practical fixes and a cost plan. No cost, no obligation.',
				),
				array(
					'key'           => 'f_digital_marketing_band_cta1',
					'name'          => 'digital_marketing_band_cta_primary',
					'label'         => 'Primary button',
					'instructions'  => 'Default: "Tell us your goal" → /contact/.',
					'type'          => 'link',
					'return_format' => 'array',
				),
				array(
					'key'           => 'f_digital_marketing_band_cta2',
					'name'          => 'digital_marketing_band_cta_secondary',
					'label'         => 'Second button',
					'instructions'  => 'Default: "Chat on WhatsApp" → https://wa.me/918058212202.',
					'type'          => 'link',
					'return_format' => 'array',
				),
				array(
					'key'           => 'f_digital_marketing_band_image',
					'name'          => 'digital_marketing_band_image',
					'label'         => 'Image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
				array(
					'key'           => 'f_digital_marketing_band_image_alt',
					'name'          => 'digital_marketing_band_image_alt',
					'label'         => 'Image alt text',
					'type'          => 'text',
					'default_value' => 'Laptop showing a website and Google Business Profile review with a short list of fixes',
				),

				// ---------------- ANALYTICS TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_analytics',
					'label' => 'Analytics',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_analytics_eyebrow',
					'name'          => 'digital_marketing_analytics_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'No black boxes',
				),
				array(
					'key'           => 'f_digital_marketing_analytics_heading',
					'name'          => 'digital_marketing_analytics_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Dashboards, not vanity metrics',
				),
				array(
					'key'           => 'f_digital_marketing_analytics_text',
					'name'          => 'digital_marketing_analytics_text',
					'label'         => 'Text',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => "You get a live view of what's working: traffic, leads, conversion rate and revenue, with each result traced to the channel that brought it.",
				),
				array(
					'key'           => 'f_digital_marketing_analytics_img_file',
					'name'          => 'digital_marketing_analytics_image',
					'label'         => 'Analytics dashboard image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'mime_types'    => 'jpg,jpeg,png,webp,avif',
					'instructions'  => 'Upload the section image. Leave empty to show the placeholder box.',
				),
				array(
					'key'           => 'f_digital_marketing_analytics_img_alt',
					'name'          => 'digital_marketing_analytics_image_alt',
					'label'         => 'Dashboard image — alt text',
					'type'          => 'text',
					'default_value' => 'Google Analytics 4 dashboard showing traffic, leads and conversion trends',
				),
				array(
					'key'           => 'f_digital_marketing_analytics_img_cap_title',
					'name'          => 'digital_marketing_analytics_image_caption_title',
					'label'         => 'Dashboard image — caption title',
					'type'          => 'text',
					'default_value' => 'Analytics dashboard · 1280×720',
				),
				array(
					'key'           => 'f_digital_marketing_analytics_img_cap_text',
					'name'          => 'digital_marketing_analytics_image_caption_text',
					'label'         => 'Dashboard image — caption text',
					'type'          => 'text',
					'default_value' => 'Screenshot of a GA4 / Looker Studio report with traffic, leads and conversion trends. Anonymise data.',
				),

				// ---------------- PROCESS TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_process',
					'label' => 'Process',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_process_eyebrow',
					'name'          => 'digital_marketing_process_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'Our process',
				),
				array(
					'key'           => 'f_digital_marketing_process_heading',
					'name'          => 'digital_marketing_process_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Strategy first, always',
				),
				array(
					'key'          => 'f_digital_marketing_process_items',
					'name'         => 'digital_marketing_process',
					'label'        => 'Process steps',
					'instructions' => 'Leave empty to keep the current defaults. Title/text may contain &amp; entities.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add step',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_process_num',
							'name'  => 'digital_marketing_process_number',
							'label' => 'Number',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_process_title',
							'name'  => 'digital_marketing_process_title',
							'label' => 'Title',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_process_text',
							'name'  => 'digital_marketing_process_text',
							'label' => 'Text',
							'type'  => 'textarea',
							'rows'  => 3,
						),
					),
				),
				array(
					'key'           => 'f_digital_marketing_process_note',
					'name'          => 'digital_marketing_process_note',
					'label'         => 'Footnote',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => 'Run by the BoostronixX growth team — a growth marketing agency in Jaipur with strategy, content, design and analytics in-house, building your full funnel marketing strategy and reporting against real business goals.',
				),

				// ---------------- GOALS TAB (where to start) ----------------
				array(
					'key'   => 'tab_digital_marketing_goals',
					'label' => 'Where to start',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_goals_eyebrow',
					'name'          => 'digital_marketing_goals_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'Where to start',
				),
				array(
					'key'           => 'f_digital_marketing_goals_heading',
					'name'          => 'digital_marketing_goals_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Start with your goal, not a package',
				),
				array(
					'key'           => 'f_digital_marketing_goals_text',
					'name'          => 'digital_marketing_goals_text',
					'label'         => 'Intro text',
					'type'          => 'textarea',
					'default_value' => 'A small business in Jaipur doesn\'t need eight services in month one. Pick the goal that matters this quarter and start with the two or three services that serve it.',
				),
				array(
					'key'          => 'f_digital_marketing_goals_items',
					'name'         => 'digital_marketing_goals',
					'label'        => 'Goal cards',
					'instructions' => 'Leave empty to keep the current defaults.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add goal',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_goals_icon',
							'name'  => 'icon',
							'label' => 'Icon (e.g. lucide:map-pin)',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_goals_title',
							'name'  => 'title',
							'label' => 'Goal',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_goals_text',
							'name'  => 'text',
							'label' => 'Text',
							'type'  => 'textarea',
								'rows'  => 4,
						),
						array(
							'key'   => 'f_digital_marketing_goals_services',
							'name'  => 'services',
							'label' => 'Services (comma-separated chips)',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_goals_link_url',
							'name'  => 'link_url',
							'label' => 'Link URL',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_goals_link_label',
							'name'  => 'link_label',
							'label' => 'Link label',
							'type'  => 'text',
						),
					),
				),

				// ---------------- REPORT TAB (KPI tiles in the dashboards section) ----------------
				array(
					'key'   => 'tab_digital_marketing_report',
					'label' => 'Monthly report',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_report_label',
					'name'          => 'digital_marketing_report_label',
					'label'         => 'Label above the tiles',
					'type'          => 'text',
					'default_value' => 'What your monthly report shows',
				),
				array(
					'key'          => 'f_digital_marketing_report_items',
					'name'         => 'digital_marketing_report',
					'label'        => 'Report tiles',
					'instructions' => 'Leave empty to keep the current defaults.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add tile',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_report_stage',
							'name'  => 'stage',
							'label' => 'Stage',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_report_metric',
							'name'  => 'metric',
							'label' => 'What we report',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_report_source',
							'name'  => 'source',
							'label' => 'Where the number comes from',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'           => 'f_digital_marketing_report_note',
					'name'          => 'digital_marketing_report_note',
					'label'         => 'Note under the tiles',
					'type'          => 'text',
					'default_value' => 'One named person runs your account and sends you this report every month.',
				),

				// ---------------- PRICING TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_pricing',
					'label' => 'Pricing',
					'type'  => 'tab',
				),
				array(
					'key'     => 'f_digital_marketing_pricing_note_msg',
					'label'   => 'Note',
					'type'    => 'message',
					'message' => 'Monthly fees only. Ad spend is always extra. The comparison table below is shown as a table on desktop and as a plan switcher on phones; the highlighted plan is marked "Recommended" and is the one shown first on phones.',
				),
				array(
					'key'           => 'f_digital_marketing_pricing_eyebrow',
					'name'          => 'digital_marketing_pricing_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'Plans & pricing',
				),
				array(
					'key'           => 'f_digital_marketing_pricing_heading',
					'name'          => 'digital_marketing_pricing_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'What Digital Marketing Services Cost in Jaipur?',
				),
				array(
					'key'           => 'f_digital_marketing_pricing_text',
					'name'          => 'digital_marketing_pricing_text',
					'label'         => 'Intro text',
					'instructions'  => 'Links allowed, e.g. <a href="/blog/digital-marketing-cost-in-jaipur/">text</a>.',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => bx_dm_pricing_intro_default(),
				),
				array(
					'key'          => 'f_digital_marketing_pt_plans',
					'name'         => 'digital_marketing_pt_plans',
					'label'        => 'Plans (table columns)',
					'instructions' => 'Three plans, left to right. Leave empty to keep the defaults.',
					'type'         => 'repeater',
					'layout'       => 'table',
					'min'          => 0,
					'max'          => 3,
					'button_label' => 'Add plan',
					'sub_fields'   => array(
						array( 'key' => 'f_digital_marketing_pt_plan_name', 'name' => 'name', 'label' => 'Plan name', 'type' => 'text' ),
						array( 'key' => 'f_digital_marketing_pt_plan_price', 'name' => 'price', 'label' => 'Price (per month)', 'type' => 'text' ),
						array( 'key' => 'f_digital_marketing_pt_plan_rec', 'name' => 'recommended', 'label' => 'Recommended', 'type' => 'true_false', 'ui' => 1 ),
						array( 'key' => 'f_digital_marketing_pt_plan_btn', 'name' => 'button', 'label' => 'Button text', 'type' => 'text', 'default_value' => 'Get Quote' ),
					),
				),
				array(
					'key'          => 'f_digital_marketing_pt_rows',
					'name'         => 'digital_marketing_pt_rows',
					'label'        => 'Table rows',
					'instructions' => 'One row per service. Type — (a dash) where a plan does not include it. Leave empty to keep the defaults.',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add row',
					'sub_fields'   => array(
						array( 'key' => 'f_digital_marketing_pt_row_service', 'name' => 'service', 'label' => 'Service', 'type' => 'text' ),
						array( 'key' => 'f_digital_marketing_pt_row_p1', 'name' => 'plan_1', 'label' => 'Plan 1', 'type' => 'text' ),
						array( 'key' => 'f_digital_marketing_pt_row_p2', 'name' => 'plan_2', 'label' => 'Plan 2', 'type' => 'text' ),
						array( 'key' => 'f_digital_marketing_pt_row_p3', 'name' => 'plan_3', 'label' => 'Plan 3', 'type' => 'text' ),
					),
				),
				array(
					'key'           => 'f_digital_marketing_pt_note',
					'name'          => 'digital_marketing_pt_note',
					'label'         => 'Note under the table',
					'type'          => 'text',
					'default_value' => 'Monthly fees. Ad spend is extra, and you pay it to Google or Meta from your own account.',
				),

				// ---------------- JAIPUR + CHECKLIST TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_local',
					'label' => 'Jaipur & checklist',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_local_eyebrow',
					'name'          => 'digital_marketing_local_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'Built for Jaipur',
				),
				array(
					'key'           => 'f_digital_marketing_local_heading',
					'name'          => 'digital_marketing_local_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Marketing to Jaipur customers',
				),
				array(
					'key'          => 'f_digital_marketing_local_items',
					'name'         => 'digital_marketing_local',
					'label'        => 'Jaipur tiles',
					'instructions' => 'Leave empty to keep the current defaults.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add tile',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_local_icon',
							'name'  => 'icon',
							'label' => 'Icon',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_local_title',
							'name'  => 'title',
							'label' => 'Title',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_local_text',
							'name'  => 'text',
							'label' => 'Text',
							'type'  => 'textarea',
								'rows'  => 4,
						),
					),
				),
				array(
					'key'           => 'f_digital_marketing_checklist_eyebrow',
					'name'          => 'digital_marketing_checklist_eyebrow',
					'label'         => 'Checklist eyebrow',
					'type'          => 'text',
					'default_value' => 'Before you sign',
				),
				array(
					'key'           => 'f_digital_marketing_checklist_heading',
					'name'          => 'digital_marketing_checklist_heading',
					'label'         => 'Checklist heading',
					'type'          => 'text',
					'default_value' => 'Six checks for any agency, us included',
				),
				array(
					'key'          => 'f_digital_marketing_checklist_items',
					'name'         => 'digital_marketing_checklist',
					'label'        => 'Checklist items',
					'instructions' => 'Leave empty to keep the current defaults.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add item',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_checklist_text',
							'name'  => 'text',
							'label' => 'Item',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'           => 'f_digital_marketing_checklist_link_label',
					'name'          => 'digital_marketing_checklist_link_label',
					'label'         => 'Checklist link label',
					'type'          => 'text',
					'default_value' => 'How to choose an agency in Jaipur',
				),
				array(
					'key'           => 'f_digital_marketing_proof_text',
					'name'          => 'digital_marketing_proof_text',
					'label'         => 'Proof line (after the case-study link)',
					'type'          => 'text',
					'default_value' => 'Admissions-first website and SEO foundation for a CBSE school.',
				),

				// ---------------- INDUSTRIES TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_industries',
					'label' => 'Industries',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_industries_eyebrow',
					'name'          => 'digital_marketing_industries_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'Industries we serve',
				),
				array(
					'key'           => 'f_digital_marketing_industries_heading',
					'name'          => 'digital_marketing_industries_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'How we adapt digital marketing to your industry',
				),
				array(
					'key'           => 'f_digital_marketing_industries_intro',
					'name'          => 'digital_marketing_industries_intro',
					'label'         => 'Intro line',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'The same services work differently for a school, a clinic, a builder and an online store. Pick your industry to see how we plan for it.',
				),
				array(
					'key'          => 'f_digital_marketing_industries_items',
					'name'         => 'digital_marketing_industries',
					'label'        => 'Industry cards',
					'instructions' => 'Leave empty to keep the defaults. The whole card links to the URL; the link text is the anchor search engines read.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add industry',
					'sub_fields'   => array(
						array( 'key' => 'f_digital_marketing_industry_icon', 'name' => 'icon', 'label' => 'Icon', 'type' => 'text' ),
						array( 'key' => 'f_digital_marketing_industry_title', 'name' => 'title', 'label' => 'Title', 'type' => 'text' ),
						array( 'key' => 'f_digital_marketing_industry_text', 'name' => 'text', 'label' => 'Line', 'type' => 'textarea', 'rows' => 2 ),
						array( 'key' => 'f_digital_marketing_industry_link_label', 'name' => 'link_label', 'label' => 'Link text', 'type' => 'text' ),
						array( 'key' => 'f_digital_marketing_industry_link_url', 'name' => 'link_url', 'label' => 'Link URL', 'type' => 'text' ),
					),
				),

				// ---------------- FAQ TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_faq',
					'label' => 'FAQ',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_faq_eyebrow',
					'name'          => 'digital_marketing_faq_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'FAQ',
				),
				array(
					'key'           => 'f_digital_marketing_faq_heading',
					'name'          => 'digital_marketing_faq_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Digital marketing, answered',
				),
				array(
					'key'          => 'f_digital_marketing_faq_items',
					'name'         => 'digital_marketing_faq',
					'label'        => 'FAQ items',
					'instructions' => 'Leave empty to keep the current default questions.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add FAQ',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_faq_q',
							'name'  => 'digital_marketing_faq_question',
							'label' => 'Question',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_faq_a',
							'name'  => 'digital_marketing_faq_answer',
							'label' => 'Answer',
							'type'  => 'textarea',
							'rows'  => 3,
						),
					),
				),

				// ---------------- RELATED + CTA TAB ----------------
				array(
					'key'   => 'tab_digital_marketing_cta',
					'label' => 'Related & CTA',
					'type'  => 'tab',
				),
				array(
					'key'           => 'f_digital_marketing_related_eyebrow',
					'name'          => 'digital_marketing_related_eyebrow',
					'label'         => 'Related — eyebrow',
					'type'          => 'text',
					'default_value' => 'Pairs well with',
				),
				array(
					'key'          => 'f_digital_marketing_related_items',
					'name'         => 'digital_marketing_related',
					'label'        => 'Related cards',
					'instructions' => 'Leave empty to keep the current defaults. Icon = Iconify name.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add card',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_related_icon',
							'name'  => 'digital_marketing_related_icon',
							'label' => 'Icon',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_related_title',
							'name'  => 'digital_marketing_related_title',
							'label' => 'Title',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_related_meta',
							'name'  => 'digital_marketing_related_meta',
							'label' => 'Sub-line',
							'type'  => 'text',
						),
						array(
							'key'           => 'f_digital_marketing_related_link',
							'name'          => 'digital_marketing_related_link',
							'label'         => 'Link',
							'type'          => 'page_link',
							'allow_null'    => 1,
							'allow_archives' => 0,
						),
					),
				),
				array(
					'key'           => 'f_digital_marketing_cta_heading',
					'name'          => 'digital_marketing_cta_heading',
					'label'         => 'CTA — heading',
					'type'          => 'text',
					'default_value' => "Let's build your growth engine",
				),
				array(
					'key'           => 'f_digital_marketing_cta_text',
					'name'          => 'digital_marketing_cta_text',
					'label'         => 'CTA — text',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => "Book a free strategy call — we'll map your funnel and the channels that will move it fastest.",
				),
				array(
					'key'           => 'f_digital_marketing_cta_button',
					'name'          => 'digital_marketing_cta_button',
					'label'         => 'CTA — primary button',
					'type'          => 'link',
					'return_format' => 'array',
				),
				array(
					'key'           => 'f_digital_marketing_cta_button2',
					'name'          => 'digital_marketing_cta_button_secondary',
					'label'         => 'CTA — secondary button',
					'type'          => 'link',
					'return_format' => 'array',
				),
			),
		)
	);
}

/**
 * Heading text in title case (the doc's rule: capitalise every word except
 * short words like a, an, the, in, on, it, into, that).
 *
 * @param string $text Heading text (may contain HTML entities from ACF).
 * @return string Plain text, not escaped.
 */
function bx_dm_tc( $text ) {
	$text = html_entity_decode( (string) $text, ENT_QUOTES, 'UTF-8' );
	return function_exists( 'bx_home_title_case' ) ? bx_home_title_case( $text ) : $text;
}

/**
 * Short copy that may carry a link: only <a href> (plus <strong>/<em>) survive.
 *
 * @param string $text Text from ACF or the defaults.
 * @return string Safe HTML.
 */
function bx_dm_kses( $text ) {
	return wp_kses(
		(string) $text,
		array(
			'a'      => array( 'href' => array() ),
			'strong' => array(),
			'em'     => array(),
		)
	);
}

/**
 * Default service tiles (the SERVICE - DM brief's lines).
 *
 * @return array List of [icon, label, text].
 */
function bx_digital_marketing_channel_defaults() {
	return array(
		array( 'icon' => 'lucide:map-pin', 'label' => 'Local SEO & Google Business Profile', 'text' => 'Show up in Google Maps and “near me” searches in your part of Jaipur, with a complete profile and genuine reviews.' ),
		array( 'icon' => 'lucide:search', 'label' => 'Website SEO & AI search', 'text' => 'Pages written and structured to rank on Google and to be described correctly in <a href="/blog/how-to-optimize-for-ai-search-aeo-guide/">AI search results</a> such as Google AI Overviews and ChatGPT.' ),
		array( 'icon' => 'lucide:mouse-pointer-click', 'label' => 'Google Ads', 'text' => 'Search campaigns that reach people already looking for what you offer, judged by calls and form enquiries, not clicks.' ),
		array( 'icon' => 'lucide:megaphone', 'label' => 'Meta Ads', 'text' => 'Facebook and Instagram ads, including lead forms and click-to-WhatsApp, with versions tested against each other on cost per lead.' ),
		array( 'icon' => 'lucide:thumbs-up', 'label' => 'Social media management', 'text' => 'A monthly content plan for Instagram, Facebook, LinkedIn and YouTube, with comments and messages answered.' ),
		array( 'icon' => 'lucide:layout-template', 'label' => 'Landing pages & conversion', 'text' => 'One page per offer, built by our <a href="/services/website-design/">website design team</a>, with a short form and a WhatsApp button so more ad clicks turn into enquiries.' ),
		array( 'icon' => 'lucide:mail', 'label' => 'Email, WhatsApp & CRM', 'text' => 'Follow-up messages and reminders, so enquiries that don’t buy straight away aren’t lost.' ),
		array( 'icon' => 'lucide:bar-chart-3', 'label' => 'Tracking & monthly reports', 'text' => 'Every call, form and WhatsApp chat traced to its source and shown in one monthly report.' ),
	);
}

/**
 * Service tiles ("What's included"): icon, label and a one-line description,
 * from the digital_marketing_channels repeater or the defaults, each with the
 * key of the service it names (logo + hub node).
 *
 * @return array List of [icon, label, text, key].
 */
function bx_digital_marketing_channel_items() {
	$defaults = bx_digital_marketing_channel_defaults();
	$items    = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'digital_marketing_channels' ) ) {
		while ( have_rows( 'digital_marketing_channels' ) ) {
			the_row();
			$label = html_entity_decode( (string) get_sub_field( 'digital_marketing_channel_label' ), ENT_QUOTES, 'UTF-8' );
			if ( '' === trim( $label ) ) {
				continue;
			}
			$items[] = array(
				'icon'  => (string) get_sub_field( 'digital_marketing_channel_icon' ),
				'label' => $label,
				'text'  => (string) get_sub_field( 'digital_marketing_channel_text' ),
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}

	// The service each tile names decides its logo and its node in the hub.
	$keys = array(
		'maps'    => array( 'local', 'business profile', 'maps' ),
		'search'  => array( 'website seo', 'ai search', 'seo' ),
		'gads'    => array( 'google ads' ),
		'meta'    => array( 'meta', 'facebook' ),
		'social'  => array( 'social', 'instagram' ),
		'landing' => array( 'landing', 'conversion', 'website' ),
		'wa'      => array( 'whatsapp', 'email', 'crm' ),
		'ga'      => array( 'tracking', 'report', 'analytics' ),
	);
	$used = array();
	foreach ( $items as $i => $it ) {
		$label = strtolower( $it['label'] );
		$key   = '';
		foreach ( $keys as $k => $words ) {
			if ( isset( $used[ $k ] ) ) {
				continue;
			}
			foreach ( $words as $w ) {
				if ( false !== strpos( $label, $w ) ) {
					$key = $k;
					break 2;
				}
			}
		}
		if ( $key ) {
			$used[ $key ] = true;
		}
		$items[ $i ]['key'] = $key ? $key : 'c' . $i;
	}
	return $items;
}

/**
 * Logo (or icon) for a service key.
 *
 * @param string $key  Service key from bx_digital_marketing_channel_items().
 * @param string $icon Fallback Iconify name.
 * @return string Iconify name.
 */
function bx_dm_channel_logo( $key, $icon ) {
	$logos = array(
		'maps'   => 'logos:google-maps',
		'search' => 'logos:google-icon',
		'gads'   => 'logos:google-ads',
		'meta'   => 'logos:meta-icon',
		'social' => 'skill-icons:instagram',
		'wa'     => 'logos:whatsapp-icon',
		'ga'     => 'logos:google-analytics',
	);
	if ( isset( $logos[ $key ] ) ) {
		return $logos[ $key ];
	}
	return $icon ? $icon : 'lucide:sparkles';
}

/**
 * Print the service tiles.
 *
 * @param array $items From bx_digital_marketing_channel_items().
 */
function bx_digital_marketing_render_channels( $items = null ) {
	if ( null === $items ) {
		$items = bx_digital_marketing_channel_items();
	}
	foreach ( $items as $i => $c ) {
		$logo  = bx_dm_channel_logo( $c['key'], $c['icon'] );
		$plain = 0 !== strpos( $logo, 'logos:' ) && 0 !== strpos( $logo, 'skill-icons:' );
		printf(
			'<article class="dm-tile reveal" data-ch="%1$s"%2$s><div class="dm-tile-head"><span class="dm-tile-logo%3$s"><iconify-icon icon="%4$s" aria-hidden="true"></iconify-icon></span><span class="dm-tile-num" aria-hidden="true">%5$s</span></div><h3 class="dm-tile-t">%6$s</h3>%7$s</article>',
			esc_attr( $c['key'] ),
			$i ? ' data-delay="' . (int) min( 3, $i % 4 ) . '"' : '',
			$plain ? ' is-plain' : '',
			esc_attr( $logo ),
			esc_html( sprintf( '%02d', $i + 1 ) ),
			esc_html( bx_dm_tc( $c['label'] ) ),
			'' !== trim( (string) $c['text'] ) ? '<p class="dm-tile-d">' . bx_dm_kses( $c['text'] ) . '</p>' : ''
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
}

/**
 * The channel hub beside the tiles: every service as a node, wired into one
 * business in the middle. Decorative (the tiles carry the content).
 *
 * @param array $items From bx_digital_marketing_channel_items().
 */
function bx_digital_marketing_render_hub( $items ) {
	$short = array(
		'maps'    => 'Maps & reviews',
		'search'  => 'SEO & AI search',
		'gads'    => 'Google Ads',
		'meta'    => 'Meta Ads',
		'social'  => 'Social media',
		'landing' => 'Landing pages',
		'wa'      => 'WhatsApp & CRM',
		'ga'      => 'Monthly report',
	);
	$n     = max( 1, count( $items ) );
	$c     = 220;
	$r     = 158;
	$beams = '';
	$dots  = '';
	$nodes = '';
	foreach ( $items as $i => $it ) {
		$a   = deg2rad( -90 + $i * 360 / $n );
		$x   = $c + $r * cos( $a );
		$y   = $c + $r * sin( $a );
		$qx  = ( $x + $c ) / 2 - 30 * sin( $a );
		$qy  = ( $y + $c ) / 2 + 30 * cos( $a );
		$id  = 'dmb' . $i;
		$key = esc_attr( $it['key'] );
		$beams .= sprintf( '<path id="%1$s" class="dm-beam" data-ch="%2$s" d="M%3$.1f %4$.1fQ%5$.1f %6$.1f %7$d %7$d"/>', $id, $key, $x, $y, $qx, $qy, $c );
		$dots  .= sprintf( '<circle class="dm-pt" data-ch="%1$s" r="3"><animateMotion dur="3.2s" begin="-%2$.2fs" repeatCount="indefinite" keyPoints="0;1" keyTimes="0;1" calcMode="linear"><mpath href="#%3$s"/></animateMotion></circle>', $key, $i * 0.4, $id );
		$logo   = bx_dm_channel_logo( $it['key'], $it['icon'] );
		$label  = isset( $short[ $it['key'] ] ) ? $short[ $it['key'] ] : $it['label'];
		$nodes .= sprintf(
			'<span class="dm-node%1$s" data-ch="%2$s" style="left:%3$.2f%%;top:%4$.2f%%"><span class="dm-node-ic"><iconify-icon icon="%5$s"></iconify-icon></span><span class="dm-node-lbl">%6$s</span></span>',
			( $y > $c + 1 ) ? ' is-low' : '',
			$key,
			$x / 4.4,
			$y / 4.4,
			esc_attr( $logo ),
			esc_html( $label )
		);
	}
	?>
	<div class="dm-hub reveal" data-delay="1" aria-hidden="true">
		<div class="dm-hub-in">
			<svg class="dm-hub-svg" viewBox="0 0 440 440" fill="none">
				<defs>
					<radialGradient id="dmHubGlow" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#fa5539" stop-opacity=".22"/><stop offset=".55" stop-color="#fa5539" stop-opacity=".06"/><stop offset="1" stop-color="#fa5539" stop-opacity="0"/></radialGradient>
				</defs>
				<circle cx="220" cy="220" r="214" fill="url(#dmHubGlow)"/>
				<circle class="dm-ring" cx="220" cy="220" r="200"/>
				<circle class="dm-ring dm-ring-mid" cx="220" cy="220" r="158"/>
				<circle class="dm-ring" cx="220" cy="220" r="104"/>
				<g class="dm-beams"><?php echo $beams; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped values. ?></g>
				<g class="dm-pts"><?php echo $dots; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped values. ?></g>
			</svg>
			<div class="dm-core">
				<span class="dm-core-pulse"></span>
				<span class="dm-core-ic"><iconify-icon icon="lucide:store"></iconify-icon></span>
				<b>Your business</b>
				<small>One plan · one report</small>
			</div>
			<?php echo $nodes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped values. ?>
		</div>
	</div>
	<?php
}

/**
 * "How it connects" stage cards from ACF (digital_marketing_flow repeater) or
 * the defaults. Each stage has a small illustrative screen of one clinic's
 * journey: found on Google, seen on Instagram, enquiry from an ad, repeat visit.
 */
function bx_digital_marketing_render_flow() {
	$defaults = array(
		array( 'icon' => 'lucide:users', 'title' => 'Attract', 'text' => 'SEO, your Google Business Profile and useful content bring in people who are already searching for what you offer in Jaipur. This stage builds over months, but the visits it brings keep coming without paying for each click.' ),
		array( 'icon' => 'lucide:heart-handshake', 'title' => 'Engage', 'text' => 'Social media posts, reels and emails keep you in front of people who visited but didn’t enquire, so they remember you when they are ready to decide. Progress shows up as returning visitors and messages, not just likes.' ),
		array( 'icon' => 'lucide:badge-indian-rupee', 'title' => 'Convert', 'text' => 'Google and Meta ads and landing pages turn that interest into an enquiry: a call, a form or a WhatsApp chat. Each enquiry is tracked to the ad or search that brought it, so the budget moves to what works. Read the common <a href="/blog/why-your-landing-pages-are-not-converting-visitors/">reasons landing pages fail to convert</a>.' ),
		array( 'icon' => 'lucide:repeat', 'title' => 'Retain', 'text' => 'WhatsApp and email follow-ups and reminders bring past customers back. For a clinic that means repeat appointments, for an online store repeat orders, and for a school re-enrolments and sibling admissions.' ),
	);

	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'digital_marketing_flow' ) ) {
		while ( have_rows( 'digital_marketing_flow' ) ) {
			the_row();
			$items[] = array(
				'icon'  => (string) get_sub_field( 'digital_marketing_flow_icon' ),
				'title' => (string) get_sub_field( 'digital_marketing_flow_title' ),
				'text'  => (string) get_sub_field( 'digital_marketing_flow_text' ),
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}

	foreach ( $items as $i => $f ) {
		printf(
			'<li class="dm-stage reveal"%1$s><span class="dm-stage-node" aria-hidden="true"><b>%2$s</b></span>%3$s<div class="dm-stage-body"><span class="dm-stage-k"><iconify-icon icon="%4$s" aria-hidden="true"></iconify-icon>Stage %5$d</span><h3 class="dm-stage-t">%6$s</h3><p class="dm-stage-d">%7$s</p></div></li>',
			$i ? ' data-delay="' . (int) min( 3, $i ) . '"' : '',
			esc_html( sprintf( '%02d', $i + 1 ) ),
			bx_dm_flow_screen( $i ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			esc_attr( $f['icon'] ? $f['icon'] : 'lucide:circle' ),
			(int) $i + 1,
			esc_html( bx_dm_tc( $f['title'] ) ),
			bx_dm_kses( $f['text'] )
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
}

/**
 * Illustrative mini screen for a funnel stage (static, decorative markup).
 *
 * @param int $i Stage index (0–3).
 * @return string
 */
function bx_dm_flow_screen( $i ) {
	switch ( $i % 4 ) {
		case 0:
			return '<div class="dm-scr dm-scr-g" aria-hidden="true">'
				. '<div class="dm-g-top"><iconify-icon icon="logos:google-icon" class="dm-g-logo"></iconify-icon><span class="dm-g-q"><span class="dm-g-typed">dentist near Mansarovar</span><i class="dm-caret"></i></span><iconify-icon icon="lucide:search" class="dm-g-mag"></iconify-icon></div>'
				. '<div class="dm-g-map"><i class="dm-road r1"></i><i class="dm-road r2"></i><i class="dm-road r3"></i><i class="dm-road r4"></i><i class="dm-park"></i><span class="dm-pin p1"></span><span class="dm-pin p2"></span><span class="dm-pin is-you"><svg viewBox="0 0 24 24"><path fill="#ea4335" d="M12 1.6c-4.1 0-7.4 3.3-7.4 7.4 0 5.5 7.4 13.4 7.4 13.4s7.4-7.9 7.4-13.4c0-4.1-3.3-7.4-7.4-7.4Z"/><circle cx="12" cy="9" r="2.8" fill="#a50e0e"/></svg></span></div>'
				. '<div class="dm-g-row is-you"><span class="dm-g-name">Your clinic</span><span class="dm-g-rate">4.9 <i>★★★★★</i> (126)</span><span class="dm-g-meta">Dentist · Mansarovar · <em>Open now</em></span><span class="dm-g-btns"><b><iconify-icon icon="lucide:phone"></iconify-icon>Call</b><b><iconify-icon icon="lucide:navigation"></iconify-icon>Directions</b></span></div>'
				. '<div class="dm-g-row is-dim"><span class="dm-sk w60"></span><span class="dm-sk w40"></span></div>'
				. '</div>';
		case 1:
			return '<div class="dm-scr dm-scr-ig" aria-hidden="true">'
				. '<div class="dm-ig-top"><span class="dm-ig-av"><i></i></span><span class="dm-ig-user">yourclinic.jaipur</span><iconify-icon icon="mdi:dots-horizontal" class="dm-ig-more"></iconify-icon></div>'
				. '<div class="dm-ig-media"><span class="dm-ig-k"><iconify-icon icon="mdi:play-box-outline"></iconify-icon>Reel</span><b class="dm-ig-hl">3 signs you need a check-up</b><span class="dm-ig-prog"><i></i></span><span class="dm-heart h1"><iconify-icon icon="mdi:heart"></iconify-icon></span><span class="dm-heart h2"><iconify-icon icon="mdi:heart"></iconify-icon></span><span class="dm-heart h3"><iconify-icon icon="mdi:heart"></iconify-icon></span></div>'
				. '<div class="dm-ig-act"><iconify-icon icon="mdi:heart" class="is-liked"></iconify-icon><iconify-icon icon="mdi:comment-outline"></iconify-icon><iconify-icon icon="mdi:share-outline"></iconify-icon><iconify-icon icon="mdi:bookmark" class="dm-ig-save"></iconify-icon></div>'
				. '<div class="dm-ig-likes"><b>1,204 likes</b> · 38 saves</div>'
				. '<div class="dm-ig-dm"><span class="dm-ig-av sm"><i></i></span><span><b>New message</b>Do you have a slot on Saturday?</span></div>'
				. '</div>';
		case 2:
			return '<div class="dm-scr dm-scr-lp" aria-hidden="true">'
				. '<div class="dm-lp-bar"><span class="dm-dots"><i></i><i></i><i></i></span><span class="dm-lp-url"><iconify-icon icon="lucide:lock"></iconify-icon>yourclinic.in/book</span></div>'
				. '<div class="dm-lp-page"><span class="dm-lp-kick">First consultation free</span><b class="dm-lp-h">Book a check-up this week</b><span class="dm-lp-f"><i>Name</i><em>Priya S.</em></span><span class="dm-lp-f"><i>Phone</i><em>98290 •••21</em></span><span class="dm-lp-row"><span class="dm-lp-btn">Book now</span><span class="dm-lp-wa"><iconify-icon icon="logos:whatsapp-icon"></iconify-icon>WhatsApp</span></span></div>'
				. '<div class="dm-lp-toast"><span class="dm-lp-ok"><iconify-icon icon="lucide:check"></iconify-icon></span><span><b>New enquiry</b><em>Google Ads › “dentist near me”</em></span></div>'
				. '</div>';
		default:
			return '<div class="dm-scr dm-scr-wa" aria-hidden="true">'
				. '<div class="dm-wa-top"><iconify-icon icon="lucide:arrow-left"></iconify-icon><span class="dm-wa-av"><iconify-icon icon="lucide:stethoscope"></iconify-icon></span><span class="dm-wa-who"><b>Your clinic</b><small>Business account</small></span></div>'
				. '<div class="dm-wa-chat"><span class="dm-wa-day">Today</span><span class="dm-wa-b is-in">Hi Priya, your 6-month check-up is due. Shall we book Saturday, 11 am?<time>10:02</time></span><span class="dm-wa-b is-out">Yes please, see you then!<time>10:05 <i class="dm-ticks">✓✓</i></time></span><span class="dm-wa-badge"><iconify-icon icon="lucide:repeat"></iconify-icon>Repeat visit booked</span></div>'
				. '</div>';
	}
}

/**
 * Default FAQ rows (the live list with the SERVICE - DM doc edits, Dec 2026).
 *
 * @return array List of [q, a].
 */
function bx_digital_marketing_faq_defaults() {
	return array(
		array( 'q' => 'Is digital marketing different from just running ads?', 'a' => 'Yes. Ads bring enquiries only while you pay for them. Digital marketing also covers SEO, content, email and social media, which keep bringing visitors and enquiries after a campaign ends.' ),
		array( 'q' => 'Can I start with just one channel?', 'a' => "Absolutely. Many clients start with SEO or social and expand as results come in. We'll recommend the highest-impact starting point for your stage and budget." ),
		array( 'q' => 'How do you measure success?', 'a' => 'Against the KPIs we agree up front — traffic, leads, conversion rate and revenue impact — reported in a clear monthly dashboard, not vanity metrics.' ),
		array( 'q' => 'When will I see results?', 'a' => 'Ads can bring enquiries quickly, while SEO and your Google Business Profile build over months. By the end of the first 90 days you should see a clear trend in your monthly report.' ),
		array( 'q' => 'Which digital marketing services does a small business in Jaipur need?', 'a' => 'Two or three to start. Choose Google Business Profile and local SEO if your customers come from your area, and add Google Search Ads if you need leads this month. Add social media, content and email once those bring steady enquiries.' ),
		array( 'q' => 'How much do your digital marketing plans cost?', 'a' => bx_dm_faq_cost_answer() ),
		array( 'q' => 'Is the ad budget included in your fee?', 'a' => 'No. You pay Google and Meta yourself, from your own ad account. Our fee covers strategy, setup, management and reporting, and we agree it up front.' ),
		array( 'q' => 'Who owns the ad accounts and data?', 'a' => 'You do. We work inside your Google Ads, Meta, GA4 and Google Business Profile accounts with access you give us, and everything stays with you if you leave.' ),
		array( 'q' => 'Is there a lock-in contract?', 'a' => 'No lock-in. Either side can end the engagement with written notice, as set out in your proposal, and you pay only for work done up to that date.' ),
		array( 'q' => 'What do you need from me to get started?', 'a' => "Access to your website, Google Business Profile, ad accounts and analytics (we'll help you create any that are missing), your offers or price list, and one person who can approve content within a few days." ),
		array( 'q' => 'Do you work with businesses outside Jaipur?', 'a' => "Yes. We're based in Jaipur and work with clients across India and abroad over calls, shared docs and live dashboards." ),
	);
}

/**
 * Render the Digital Marketing FAQ accordion items from ACF
 * (digital_marketing_faq repeater), falling back to the original four default
 * questions when empty / ACF off.
 */
function bx_digital_marketing_render_faqs() {
	$defaults = bx_digital_marketing_faq_defaults();

	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'digital_marketing_faq' ) ) {
		while ( have_rows( 'digital_marketing_faq' ) ) {
			the_row();
			$items[] = array(
				'q' => (string) get_sub_field( 'digital_marketing_faq_question' ),
				'a' => (string) get_sub_field( 'digital_marketing_faq_answer' ),
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}

	foreach ( $items as $i => $it ) {
		printf(
			'<div class="faq border border-line rounded-2xl bg-paper px-6 group%s"><button class="faq-head w-full flex items-center justify-between gap-4 py-5 text-left font-display text-lg">%s<span class="plus text-accent text-2xl leading-none shrink-0 grid place-items-center"><iconify-icon icon="lucide:plus"></iconify-icon></span></button><div class="faq-body"><div class="group-[.open]:pb-5 pb-0 transition-all text-ink-soft text-sm leading-relaxed">%s</div></div></div>',
			0 === $i ? ' open' : '',
			esc_html( $it['q'] ),
			esc_html( $it['a'] )
		);
	}
}

/**
 * Render the Digital Marketing "Pairs well with" related cards from ACF
 * (digital_marketing_related repeater), falling back to the original three
 * defaults when empty / ACF off.
 */
function bx_digital_marketing_render_related() {
	$defaults = array(
		array( 'icon' => 'lucide:search', 'title' => 'SEO Services', 'meta' => 'Top of funnel', 'url' => '/services/seo-services/' ),
		array( 'icon' => 'lucide:target', 'title' => 'Performance Marketing', 'meta' => 'Convert faster', 'url' => '/services/performance-marketing/' ),
		array( 'icon' => 'lucide:thumbs-up', 'title' => 'Social Media', 'meta' => 'Stay top of mind', 'url' => '/services/social-media-marketing/' ),
	);

	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'digital_marketing_related' ) ) {
		while ( have_rows( 'digital_marketing_related' ) ) {
			the_row();
			$url     = (string) get_sub_field( 'digital_marketing_related_link' );
			$items[] = array(
				'icon'  => (string) get_sub_field( 'digital_marketing_related_icon' ),
				'title' => (string) get_sub_field( 'digital_marketing_related_title' ),
				'meta'  => (string) get_sub_field( 'digital_marketing_related_meta' ),
				'url'   => $url,
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}

	foreach ( $items as $i => $r ) {
		$delay = 0 === $i ? '' : ' data-delay="' . (int) $i . '"';
		$url   = $r['url'] ? $r['url'] : '/services/';
		printf(
			'<a href="%s" class="reveal card group rounded-2xl border border-line p-6 flex items-center gap-4"%s><span class="grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl"><iconify-icon icon="%s"></iconify-icon></span><span class="flex-1"><span class="font-display tt block">%s</span><span class="text-xs text-ink-soft">%s</span></span><iconify-icon icon="lucide:arrow-right" class="text-ink-soft group-hover:text-accent transition"></iconify-icon></a>',
			esc_url( $url ),
			$delay,
			esc_attr( $r['icon'] ),
			esc_html( $r['title'] ),
			esc_html( $r['meta'] )
		);
	}
}

/**
 * Read a repeater into a list of arrays with the given sub-field names, or
 * return $defaults when the repeater is empty / ACF is off.
 *
 * @param string $field    Repeater name.
 * @param array  $subs     Sub-field names to read.
 * @param array  $defaults Fallback rows.
 * @return array
 */
function bx_dm_rows( $field, array $subs, array $defaults ) {
	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( $field ) ) {
		while ( have_rows( $field ) ) {
			the_row();
			$row = array();
			foreach ( $subs as $s ) {
				$row[ $s ] = get_sub_field( $s );
			}
			$items[] = $row;
		}
	}
	return $items ? $items : $defaults;
}

/**
 * "Start with your goal" cards: goal, short text, service chips and a link.
 */
function bx_digital_marketing_render_goals() {
	$defaults = array(
		array( 'icon' => 'lucide:map-pin', 'title' => 'More calls and walk-ins from your area', 'text' => 'Clinics, showrooms and shops win most new customers from "near me" searches on Google and Maps.', 'services' => 'Local SEO, Google Business Profile, Reviews', 'link_url' => '/blog/local-seo-checklist-for-jaipur-businesses/', 'link_label' => 'Local SEO checklist' ),
		array( 'icon' => 'lucide:zap', 'title' => 'Leads this month', 'text' => 'Search ads put you in front of people searching today. One landing page and call tracking show which searches bring real enquiries.', 'services' => 'Google Search Ads, Landing page, Call tracking', 'link_url' => '/services/performance-marketing/', 'link_label' => 'Performance marketing' ),
		array( 'icon' => 'lucide:shopping-bag', 'title' => 'You sell online', 'text' => 'Meta Ads find new buyers, Google Shopping catches people already searching, and email and WhatsApp bring them back for a second order.', 'services' => 'Meta Ads, Google Shopping, Email & WhatsApp', 'link_url' => '/industries/d2c-ecommerce/', 'link_label' => 'D2C & ecommerce' ),
		array( 'icon' => 'lucide:calendar-range', 'title' => 'Your sales come in seasons', 'text' => 'Build rankings and content two to three months before admissions or the wedding season, then switch on ads at the peak.', 'services' => 'SEO, Content, Seasonal ads', 'link_url' => '/blog/school-admission-marketing-ideas/', 'link_label' => 'Admission marketing ideas' ),
	);
	$items = bx_dm_rows( 'digital_marketing_goals', array( 'icon', 'title', 'text', 'services', 'link_url', 'link_label' ), $defaults );
	foreach ( $items as $i => $g ) {
		$chips = '';
		foreach ( array_filter( array_map( 'trim', explode( ',', (string) $g['services'] ) ) ) as $chip ) {
			$chips .= '<span class="rounded-full border border-line bg-paper px-3 py-1 text-xs font-medium" data-dm="chip">' . esc_html( $chip ) . '</span>';
		}
		$link = '';
		if ( '' !== trim( (string) $g['link_url'] ) ) {
			$link = '<a href="' . esc_url( $g['link_url'] ) . '" class="mt-auto pt-4 inline-flex items-center gap-1.5 text-sm font-medium text-accent">' . esc_html( $g['link_label'] ) . ' <iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></a>';
		}
		printf(
			'<div class="reveal card rounded-xl2 border border-line bg-paper p-6 flex flex-col" data-dm="goal"%s><span class="inline-grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl"><iconify-icon icon="%s" aria-hidden="true"></iconify-icon></span><h3 class="font-display text-lg tt mt-4">%s</h3><p class="text-ink-soft text-sm mt-2 leading-relaxed">%s</p><div class="flex flex-wrap gap-2 mt-4">%s</div>%s</div>',
			0 === $i ? '' : ' data-delay="' . (int) min( $i, 3 ) . '"',
			esc_attr( $g['icon'] ),
			esc_html( bx_dm_tc( $g['title'] ) ),
			esc_html( $g['text'] ),
			$chips, // Escaped above.
			$link // Escaped above.
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * FAQ answer for the cost question, matching the plan table.
 *
 * @return string
 */
function bx_dm_faq_cost_answer() {
	return 'Our plans run from ₹50,000 to ₹75,000 a month for Basic, ₹75,000 to ₹1,00,000 for Growth, and ₹1,00,000 or more for Advanced. Ad spend comes on top, and you pay it to Google or Meta from your own account.';
}

/**
 * Pricing intro (SERVICE - DM doc, Dec 2026). Contains a link, so it is
 * printed through bx_dm_kses().
 *
 * @return string
 */
function bx_dm_pricing_intro_default() {
	return 'Complete digital marketing packages for every stage of growth, from building your online presence to scaling across channels. Want the full price breakdown? See our <a href="/blog/digital-marketing-cost-in-jaipur/">guide to digital marketing costs in Jaipur</a>.';
}

/**
 * Comparison table plans (columns), from ACF or the doc's defaults.
 *
 * @return array List of [name, price, recommended, button].
 */
function bx_dm_pt_plans() {
	$defaults = array(
		array( 'name' => 'Basic', 'price' => '₹50,000 – ₹75,000', 'recommended' => 0, 'button' => 'Get Quote' ),
		array( 'name' => 'Growth', 'price' => '₹75,000 – ₹1,00,000', 'recommended' => 1, 'button' => 'Get Quote' ),
		array( 'name' => 'Advanced', 'price' => '₹1,00,000+', 'recommended' => 0, 'button' => 'Get Quote' ),
	);
	$plans = array_values( array_filter( bx_dm_rows( 'digital_marketing_pt_plans', array( 'name', 'price', 'recommended', 'button' ), $defaults ), function ( $p ) {
		return '' !== trim( (string) $p['name'] );
	} ) );
	return $plans ? array_slice( $plans, 0, 3 ) : $defaults;
}

/**
 * Comparison table rows, from ACF or the doc's defaults.
 *
 * @return array List of [service, plan_1, plan_2, plan_3]. "—" = not included.
 */
function bx_dm_pt_rows() {
	$defaults = array(
		array( 'service' => 'Digital Marketing Strategy', 'plan_1' => 'Basic marketing roadmap', 'plan_2' => 'Goal-oriented marketing strategy', 'plan_3' => 'Comprehensive growth strategy' ),
		array( 'service' => 'Market Research', 'plan_1' => 'Basic audience research', 'plan_2' => 'Audience & competitor analysis', 'plan_3' => 'In-depth market & competitor research' ),
		array( 'service' => 'SEO Optimisation', 'plan_1' => 'Essential on-page SEO', 'plan_2' => 'On-page, technical & local SEO', 'plan_3' => 'Advanced SEO & organic growth strategy' ),
		array( 'service' => 'Social Media Marketing', 'plan_1' => 'Profile management & posting', 'plan_2' => 'Content planning & audience engagement', 'plan_3' => 'Multi-platform management & growth campaigns' ),
		array( 'service' => 'Google Ads Management', 'plan_1' => '—', 'plan_2' => 'Search & display ad campaigns', 'plan_3' => 'Advanced campaigns & continuous optimisation' ),
		array( 'service' => 'Meta Ads Management', 'plan_1' => '—', 'plan_2' => 'Facebook & Instagram ad campaigns', 'plan_3' => 'Advanced targeting & retargeting campaigns' ),
		array( 'service' => 'Content Marketing', 'plan_1' => 'Basic content creation', 'plan_2' => 'SEO blogs & social media content', 'plan_3' => 'Multi-channel content strategy' ),
		array( 'service' => 'Lead Generation', 'plan_1' => 'Basic enquiry generation', 'plan_2' => 'Targeted lead generation campaigns', 'plan_3' => 'Advanced lead generation & conversion strategy' ),
		array( 'service' => 'WhatsApp Marketing', 'plan_1' => '—', 'plan_2' => 'WhatsApp campaigns & customer engagement', 'plan_3' => 'Automated messaging & lead nurturing' ),
		array( 'service' => 'Website Optimisation', 'plan_1' => 'Website audit, speed & basic UX improvements', 'plan_2' => 'Website performance & landing page optimisation', 'plan_3' => 'Advanced website & landing page optimisation' ),
		array( 'service' => 'Conversion Rate Optimisation', 'plan_1' => '—', 'plan_2' => 'Basic conversion improvements', 'plan_3' => 'Advanced conversion analysis & optimisation' ),
	);
	$rows = array_values( array_filter( bx_dm_rows( 'digital_marketing_pt_rows', array( 'service', 'plan_1', 'plan_2', 'plan_3' ), $defaults ), function ( $r ) {
		return '' !== trim( (string) $r['service'] );
	} ) );
	return $rows ? $rows : $defaults;
}

/**
 * Icon for a table row, picked from the service name so edited rows keep one.
 *
 * @param string $service Service name.
 * @return string Iconify name.
 */
function bx_dm_pt_icon( $service ) {
	$map = array(
		'conversion' => 'lucide:mouse-pointer-click',
		'strategy'   => 'lucide:compass',
		'research'   => 'lucide:search',
		'seo'        => 'lucide:trending-up',
		'social'     => 'lucide:share-2',
		'google'     => 'lucide:megaphone',
		'meta'       => 'lucide:target',
		'content'    => 'lucide:pen-line',
		'lead'       => 'lucide:users',
		'whatsapp'   => 'lucide:message-circle',
		'website'    => 'lucide:gauge',
	);
	$s = strtolower( (string) $service );
	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $s, $needle ) ) {
			return $icon;
		}
	}
	return 'lucide:check';
}

/**
 * Digital Marketing plans comparison table (shared renderer below).
 */
function bx_digital_marketing_render_pricing_table() {
	bx_svc_pricing_table( bx_dm_pt_plans(), bx_dm_pt_rows(), 'bx_dm_pt_icon', 'Digital marketing plans compared: what each plan includes' );
}

/**
 * Plans comparison table, shared by the service pages (Digital Marketing,
 * SEO). A real <table> (desktop); on phones CSS shows one plan at a time and
 * the buttons above it switch plans (dm.js / seo.js). The recommended plan is
 * highlighted and is the one phones show first. Styles: .dm-pt-* in dm.css
 * and seo.css.
 *
 * @param array    $plans   Columns: name, price, recommended, button.
 * @param array    $rows    Rows: service, plan_1..plan_3 ("—" = not included).
 * @param callable $icon_cb Returns the row icon for a service name.
 * @param string   $caption Screen-reader caption.
 */
function bx_svc_pricing_table( array $plans, array $rows, $icon_cb, $caption ) {
	$rec   = 0;
	foreach ( $plans as $i => $p ) {
		if ( ! empty( $p['recommended'] ) ) {
			$rec = $i;
			break;
		}
	}
	$is_none = static function ( $v ) {
		$v = trim( (string) $v );
		return '' === $v || in_array( $v, array( '—', '–', '-', 'x', 'X' ), true );
	};

	// Phone plan switcher.
	echo '<div class="dm-pt-switch" role="group" aria-label="Choose a plan to compare">';
	foreach ( $plans as $i => $p ) {
		printf(
			'<button type="button" class="dm-pt-sw%1$s" data-p="%2$d" aria-pressed="%3$s">%4$s%5$s</button>',
			$i === $rec ? ' is-rec' : '',
			(int) $i,
			$i === $rec ? 'true' : 'false',
			esc_html( $p['name'] ),
			$i === $rec ? '<span class="dm-pt-sw-star" aria-hidden="true"><iconify-icon icon="lucide:star"></iconify-icon></span>' : ''
		);
	}
	echo '</div>';

	printf( '<div class="dm-pt reveal" data-sel="%1$d"><table class="dm-pt-table"><caption class="sr-only">%2$s</caption><thead><tr><th scope="col" class="dm-pt-corner"><span class="dm-pt-corner-k">Services</span><span class="dm-pt-corner-t">What each plan includes</span></th>', (int) $rec, esc_html( $caption ) );
	foreach ( $plans as $i => $p ) {
		printf(
			'<th scope="col" class="dm-pt-plan%1$s" data-p="%2$d">%3$s<span class="dm-pt-name">%4$s</span><span class="dm-pt-price">%5$s</span><span class="dm-pt-per">per month</span></th>',
			$i === $rec ? ' is-rec' : '',
			(int) $i,
			$i === $rec ? '<span class="dm-pt-badge"><iconify-icon icon="lucide:star" aria-hidden="true"></iconify-icon>Recommended</span>' : '',
			esc_html( $p['name'] ),
			esc_html( $p['price'] )
		);
	}
	echo '</tr></thead><tbody>';
	foreach ( $rows as $r ) {
		printf(
			'<tr><th scope="row"><span class="dm-pt-ic" aria-hidden="true"><iconify-icon icon="%1$s"></iconify-icon></span>%2$s</th>',
			esc_attr( call_user_func( $icon_cb, $r['service'] ) ),
			esc_html( $r['service'] )
		);
		foreach ( array( 'plan_1', 'plan_2', 'plan_3' ) as $i => $k ) {
			if ( ! isset( $plans[ $i ] ) ) {
				continue;
			}
			$v = isset( $r[ $k ] ) ? $r[ $k ] : '';
			if ( $is_none( $v ) ) {
				$cell = '<span class="dm-pt-no"><iconify-icon icon="lucide:minus" aria-hidden="true"></iconify-icon><span>Not included</span></span>';
			} else {
				$cell = '<span class="dm-pt-yes"><iconify-icon icon="lucide:check" aria-hidden="true"></iconify-icon><span>' . esc_html( $v ) . '</span></span>';
			}
			printf( '<td class="%1$s" data-p="%2$d">%3$s</td>', $i === $rec ? 'is-rec' : '', (int) $i, $cell ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above.
		}
		echo '</tr>';
	}
	echo '</tbody><tfoot><tr><td class="dm-pt-corner-b"></td>';
	foreach ( $plans as $i => $p ) {
		$hot   = $i === $rec;
		$label = '' !== trim( (string) $p['button'] ) ? $p['button'] : 'Get Quote';
		printf(
			'<td class="%1$s" data-p="%2$d"><a href="/contact/" class="dm-pt-btn %3$s inline-flex items-center justify-center gap-2 rounded-full px-5 py-3 font-medium"><span>%4$s</span><span class="sr-only"> for the %5$s plan</span><iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></a></td>',
			$hot ? 'is-rec' : '',
			(int) $i,
			$hot ? 'btn-glow-accent' : 'btn-glow',
			esc_html( $label ),
			esc_html( $p['name'] )
		);
	}
	echo '</tr></tfoot></table></div>';
}

/**
 * "Marketing to Jaipur customers" tiles.
 */
function bx_digital_marketing_render_local() {
	$defaults = array(
		array( 'icon' => 'lucide:map', 'title' => 'Searches name the area', 'text' => '"Dentist in Mansarovar", "PG near Jagatpura". Your Google profile and pages need those area names.' ),
		array( 'icon' => 'lucide:message-circle', 'title' => 'WhatsApp over forms', 'text' => 'We add click-to-WhatsApp and count those chats as leads in your report.' ),
		array( 'icon' => 'lucide:languages', 'title' => 'Hindi, Hinglish and English', 'text' => 'We test ads in all three and keep the version that brings leads at a lower cost.' ),
		array( 'icon' => 'lucide:sparkles', 'title' => 'Festive and wedding seasons', 'text' => 'Ad costs rise around Diwali and the wedding season, so we plan budgets for those weeks early.' ),
	);
	foreach ( bx_dm_rows( 'digital_marketing_local', array( 'icon', 'title', 'text' ), $defaults ) as $i => $l ) {
		printf(
			'<div class="reveal flex gap-4 rounded-xl2 border border-line bg-paper p-5" data-dm="local"%s><span class="grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl shrink-0"><iconify-icon icon="%s" aria-hidden="true"></iconify-icon></span><span><span class="font-display tt block">%s</span><span class="text-ink-soft text-sm mt-1 block leading-relaxed">%s</span></span></div>',
			0 === $i ? '' : ' data-delay="' . (int) min( $i, 3 ) . '"',
			esc_attr( $l['icon'] ),
			esc_html( $l['title'] ),
			esc_html( $l['text'] )
		);
	}
}

/**
 * "Before you sign" agency checklist items.
 */
function bx_digital_marketing_render_checklist() {
	$defaults = array(
		array( 'text' => 'You own the ad accounts, analytics and website.' ),
		array( 'text' => "You've seen a sample monthly report." ),
		array( 'text' => 'You know who runs your account and who to call.' ),
		array( 'text' => 'Nobody promises #1 rankings or a fixed number of leads.' ),
		array( 'text' => 'No lock-in: written notice, as set out in your proposal, ends it.' ),
		array( 'text' => 'You can check live work and Google reviews yourself.' ),
	);
	foreach ( bx_dm_rows( 'digital_marketing_checklist', array( 'text' ), $defaults ) as $c ) {
		printf(
			'<li class="flex items-start gap-3" data-dm="check"><span class="grid place-items-center h-6 w-6 rounded-full bg-accent text-paper text-sm shrink-0 mt-0.5"><iconify-icon icon="lucide:check" aria-hidden="true"></iconify-icon></span><span class="text-sm leading-relaxed text-paper/80">%s</span></li>',
			esc_html( $c['text'] )
		);
	}
}

/**
 * Smooth SVG path (Catmull-Rom → cubic Bézier) through points.
 *
 * @param array $pts List of [x, y].
 * @return string Path data.
 */
function bx_dm_smooth_path( array $pts ) {
	$d = sprintf( 'M%s %s', $pts[0][0], $pts[0][1] );
	$n = count( $pts );
	for ( $i = 0; $i < $n - 1; $i++ ) {
		$p0 = $pts[ max( 0, $i - 1 ) ];
		$p1 = $pts[ $i ];
		$p2 = $pts[ $i + 1 ];
		$p3 = $pts[ min( $n - 1, $i + 2 ) ];
		$d .= sprintf(
			'C%.1f %.1f %.1f %.1f %s %s',
			$p1[0] + ( $p2[0] - $p0[0] ) / 6,
			$p1[1] + ( $p2[1] - $p0[1] ) / 6,
			$p2[0] - ( $p3[0] - $p1[0] ) / 6,
			$p2[1] - ( $p3[1] - $p1[1] ) / 6,
			$p2[0],
			$p2[1]
		);
	}
	return $d;
}

/**
 * Sample monthly report window (dark), shown beside "Dashboards, not vanity
 * metrics". Illustrative numbers; decorative for screen readers except the
 * summary in its label.
 */
function bx_digital_marketing_render_report_mock() {
	$paid = array( array( 0, 112 ), array( 57, 104 ), array( 114, 106 ), array( 171, 86 ), array( 228, 80 ), array( 285, 62 ), array( 342, 52 ), array( 400, 28 ) );
	$org  = array( array( 0, 130 ), array( 57, 127 ), array( 114, 121 ), array( 171, 116 ), array( 228, 104 ), array( 285, 97 ), array( 342, 86 ), array( 400, 70 ) );
	$lp   = bx_dm_smooth_path( $paid );
	$lo   = bx_dm_smooth_path( $org );
	$kpis = array(
		array( 'k' => 'Visits', 'n' => 48, 'suf' => '.2k', 'd' => '128%', 'up' => true, 'good' => true, 'sp' => '0,16 8,14 16,15 24,10 32,11 40,6 48,4 56,1' ),
		array( 'k' => 'Leads', 'n' => 3140, 'suf' => '', 'd' => '42%', 'up' => true, 'good' => true, 'sp' => '0,15 8,15 16,12 24,13 32,9 40,8 48,5 56,3' ),
		array( 'k' => 'Conv. rate', 'n' => 4, 'suf' => '.2%', 'd' => '0.9 pts', 'up' => true, 'good' => true, 'sp' => '0,14 8,13 16,14 24,11 32,10 40,9 48,7 56,6' ),
		array( 'k' => 'Cost per lead', 'n' => 212, 'pre' => '₹', 'suf' => '', 'd' => '18%', 'up' => false, 'good' => true, 'sp' => '0,3 8,5 16,4 24,8 32,9 40,11 48,12 56,14' ),
	);
	$chan = array(
		array( 'logos:google-ads', 'Google Ads', 38 ),
		array( 'logos:google-icon', 'Organic search', 24 ),
		array( 'logos:meta-icon', 'Meta Ads', 19 ),
		array( 'logos:google-maps', 'Google Maps', 12 ),
		array( 'logos:whatsapp-icon', 'WhatsApp', 7 ),
	);
	?>
	<div class="dm-rep" role="img" aria-label="Sample monthly report (illustrative): 48.2k visits, 3,140 leads, 4.2% conversion rate, cost per lead ₹212, with leads split by channel">
		<div class="dm-rep-in">
			<div class="dm-rep-win">
				<div class="dm-rep-bar">
					<span class="dm-dots"><i></i><i></i><i></i></span>
					<span class="dm-rep-title"><iconify-icon icon="logos:google-analytics"></iconify-icon>Monthly report · November</span>
					<span class="dm-rep-filter">All channels<iconify-icon icon="lucide:chevron-down"></iconify-icon></span>
				</div>
				<div class="dm-rep-body">
					<div class="dm-kpis">
						<?php foreach ( $kpis as $k ) : ?>
						<div class="dm-kpi">
							<span class="dm-kpi-k"><?php echo esc_html( $k['k'] ); ?></span>
							<b><?php echo isset( $k['pre'] ) ? esc_html( $k['pre'] ) : ''; ?><span class="count" data-to="<?php echo (int) $k['n']; ?>"><?php echo esc_html( bx_count_text( $k['n'] ) ); ?></span><?php echo esc_html( $k['suf'] ); ?></b>
							<span class="dm-kpi-d<?php echo $k['good'] ? ' is-good' : ''; ?>"><?php echo $k['up'] ? '▲' : '▼'; ?> <?php echo esc_html( $k['d'] ); ?></span>
							<svg class="dm-kpi-sp" viewBox="0 0 56 18"><polyline points="<?php echo esc_attr( $k['sp'] ); ?>" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</div>
						<?php endforeach; ?>
					</div>
					<div class="dm-rep-grid">
						<div class="dm-rep-card dm-rep-chart">
							<div class="dm-rep-hd"><b>Leads by week</b><span class="dm-rep-lg"><i class="is-paid"></i>Paid<i class="is-org"></i>Organic</span></div>
							<svg viewBox="0 0 400 150" fill="none">
								<defs>
									<linearGradient id="dmRepA" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#fa5539" stop-opacity=".45"/><stop offset="1" stop-color="#fa5539" stop-opacity="0"/></linearGradient>
									<linearGradient id="dmRepB" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#8ab4f8" stop-opacity=".28"/><stop offset="1" stop-color="#8ab4f8" stop-opacity="0"/></linearGradient>
								</defs>
								<g class="dm-rep-gl"><path d="M0 30H400M0 66H400M0 102H400M0 138H400"/></g>
								<path class="dm-rep-area" d="<?php echo esc_attr( $lo ); ?>L400 150L0 150Z" fill="url(#dmRepB)"/>
								<path class="dm-rep-area" d="<?php echo esc_attr( $lp ); ?>L400 150L0 150Z" fill="url(#dmRepA)"/>
								<path class="dm-rep-line is-org" d="<?php echo esc_attr( $lo ); ?>" pathLength="1"/>
								<path class="dm-rep-line is-paid" d="<?php echo esc_attr( $lp ); ?>" pathLength="1"/>
								<circle class="dm-rep-ping" cx="400" cy="28" r="9"/>
								<circle cx="400" cy="28" r="4.5" fill="#fa5539" stroke="#151515" stroke-width="2"/>
							</svg>
							<span class="dm-rep-tip"><b>612 leads</b>Week 8 · +18%</span>
							<div class="dm-rep-x"><span>W1</span><span>W2</span><span>W3</span><span>W4</span><span>W5</span><span>W6</span><span>W7</span><span>W8</span></div>
						</div>
						<div class="dm-rep-card dm-rep-ch">
							<div class="dm-rep-hd"><b>Leads by channel</b></div>
							<ul>
								<?php foreach ( $chan as $ci => $c ) : ?>
								<li style="--w:<?php echo (int) round( $c[2] / 38 * 100 ); ?>%;--i:<?php echo (int) $ci; ?>"><iconify-icon icon="<?php echo esc_attr( $c[0] ); ?>"></iconify-icon><span class="dm-ch-n"><?php echo esc_html( $c[1] ); ?></span><span class="dm-ch-v"><?php echo (int) $c[2]; ?>%</span><i class="dm-ch-bar"><i></i></i></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="dm-rep-mail"><span class="dm-rep-mail-ic"><iconify-icon icon="logos:google-gmail"></iconify-icon></span><span><b>Your November report is ready</b><em>From your account manager</em></span></div>
			<div class="dm-rep-lead"><span class="dm-rep-lead-ic"><iconify-icon icon="logos:whatsapp-icon"></iconify-icon></span><span><b>New lead</b><em>Traced to Meta Ads · Reel 3</em></span></div>
		</div>
	</div>
	<?php
}

/**
 * Logos for a report source line ("Search Console, GA4" → two logos).
 *
 * @param string $source Source text.
 * @return string Icon markup.
 */
function bx_dm_source_logos( $source ) {
	$map = array(
		'search console'   => 'logos:google-search-console',
		'ga4'              => 'logos:google-analytics',
		'business profile' => 'logos:google-maps',
		'meta'             => 'logos:meta-icon',
		'ad platforms'     => 'logos:google-ads',
		'call tracking'    => 'lucide:phone-call',
		'crm'              => 'lucide:contact',
		'store'            => 'lucide:shopping-cart',
		'email'            => 'lucide:mail',
	);
	$src = strtolower( (string) $source );
	$out = '';
	$n   = 0;
	foreach ( $map as $word => $icon ) {
		if ( false !== strpos( $src, $word ) && $n < 3 ) {
			$out .= '<span class="dm-plogo' . ( 0 === strpos( $icon, 'lucide:' ) ? ' is-plain' : '' ) . '"><iconify-icon icon="' . esc_attr( $icon ) . '" aria-hidden="true"></iconify-icon></span>';
			++$n;
		}
	}
	return $out;
}

/**
 * "What your monthly report shows": the six stages as one connected pipeline.
 */
function bx_digital_marketing_render_report() {
	$defaults = array(
		array( 'stage' => 'Found', 'metric' => 'Organic visits, rankings, impressions', 'source' => 'Search Console, GA4' ),
		array( 'stage' => 'Local', 'metric' => 'Calls, direction requests, profile views', 'source' => 'Google Business Profile' ),
		array( 'stage' => 'Engaged', 'metric' => 'Engaged sessions, follower growth, replies', 'source' => 'GA4, Meta' ),
		array( 'stage' => 'Enquired', 'metric' => 'Leads, cost per lead, conversion rate', 'source' => 'GA4, ad platforms, call tracking' ),
		array( 'stage' => 'Bought', 'metric' => 'Sales or bookings, ROAS, cost per customer', 'source' => 'Your CRM or store, ad platforms' ),
		array( 'stage' => 'Came back', 'metric' => 'Repeat orders, returning customers', 'source' => 'CRM, store, email tool' ),
	);
	foreach ( bx_dm_rows( 'digital_marketing_report', array( 'stage', 'metric', 'source' ), $defaults ) as $i => $k ) {
		printf(
			'<li class="dm-pstage reveal"%1$s data-dm="kpi"><span class="dm-pnode" aria-hidden="true">%2$s</span><span class="dm-pstage-k">%3$s</span><p class="dm-pstage-m">%4$s</p><span class="dm-pstage-src"><span class="dm-plogos">%5$s</span><span>%6$s</span></span></li>',
			$i ? ' data-delay="' . (int) min( 3, $i % 4 ) . '"' : '',
			esc_html( sprintf( '%02d', $i + 1 ) ),
			esc_html( $k['stage'] ),
			esc_html( $k['metric'] ),
			bx_dm_source_logos( $k['source'] ), // Escaped inside.
			esc_html( $k['source'] )
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * "Your first 90 days" cards: sticker label, a small working-app screen for the
 * stage, title and text (from the digital_marketing_process repeater).
 */
function bx_digital_marketing_render_process() {
	$defaults = array(
		array( 'number' => 'Wk 1–2', 'title' => 'Audit & tracking', 'text' => 'We review your site, Google profile, ads and analytics, agree 3–5 KPIs, and set up conversion, call and WhatsApp tracking before any ad money goes out.' ),
		array( 'number' => 'Wk 3–4', 'title' => 'Quick wins', 'text' => 'We fix your Google profile and the slowest pages, launch the first campaign and publish the first content.' ),
		array( 'number' => 'Month 2', 'title' => 'Test', 'text' => 'We run two or three ad angles and landing-page versions, pause what costs too much per lead and move budget to what works.' ),
		array( 'number' => 'Month 3', 'title' => 'Scale & plan', 'text' => 'Budget goes to the best campaigns and SEO starts to show. At day 90 you get a review and the plan for the next quarter.' ),
	);
	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'digital_marketing_process' ) ) {
		while ( have_rows( 'digital_marketing_process' ) ) {
			the_row();
			$items[] = array(
				'number' => (string) get_sub_field( 'digital_marketing_process_number' ),
				'title'  => (string) get_sub_field( 'digital_marketing_process_title' ),
				'text'   => (string) get_sub_field( 'digital_marketing_process_text' ),
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}
	$icons = array( 'lucide:list-checks', 'lucide:zap', 'lucide:flask-conical', 'lucide:rocket' );
	foreach ( $items as $i => $s ) {
		printf(
			'<article class="dm-90c reveal" data-tone="%1$d"%2$s><span class="dm-90-sticker"><iconify-icon icon="%3$s" aria-hidden="true"></iconify-icon>%4$s</span>%5$s<h3 class="dm-90-t">%6$s</h3><p class="dm-90-d">%7$s</p></article>',
			(int) ( $i % 4 ),
			$i ? ' data-delay="' . (int) min( 3, $i ) . '"' : '',
			esc_attr( $icons[ $i % 4 ] ),
			esc_html( html_entity_decode( $s['number'], ENT_QUOTES, 'UTF-8' ) ),
			bx_dm_90_screen( $i ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			esc_html( bx_dm_tc( $s['title'] ) ),
			esc_html( html_entity_decode( $s['text'], ENT_QUOTES, 'UTF-8' ) )
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Small app screen for a 90-day stage (static, decorative markup).
 *
 * @param int $i Stage index.
 * @return string
 */
function bx_dm_90_screen( $i ) {
	switch ( $i % 4 ) {
		case 0:
			return '<div class="dm-90s dm-90s-todo" aria-hidden="true"><div class="dm-90s-hd"><b>Setup checklist</b><span class="dm-90s-count"><i class="dm-c3">3</i><i class="dm-c4">4</i>/4</span></div>'
				. '<span class="dm-todo is-done"><i><iconify-icon icon="lucide:check"></iconify-icon></i>Site, Google profile &amp; ads audit</span>'
				. '<span class="dm-todo is-done"><i><iconify-icon icon="lucide:check"></iconify-icon></i>3–5 KPIs agreed</span>'
				. '<span class="dm-todo is-done"><i><iconify-icon icon="lucide:check"></iconify-icon></i>Call + WhatsApp tracking</span>'
				. '<span class="dm-todo is-last"><i><iconify-icon icon="lucide:check"></iconify-icon></i>Ad budget unlocked</span></div>';
		case 1:
			return '<div class="dm-90s dm-90s-wins" aria-hidden="true"><div class="dm-90s-hd"><b>Google profile</b><span class="dm-90s-pct"><span class="dm-p1">64%</span><span class="dm-p2">100%</span></span></div><span class="dm-prog"><i></i></span>'
				. '<span class="dm-90s-row"><iconify-icon icon="lucide:gauge"></iconify-icon>Slow pages fixed<em class="dm-tag-ok">Done</em></span>'
				. '<span class="dm-90s-row"><iconify-icon icon="logos:google-ads"></iconify-icon>First campaign<span class="dm-switch"><i></i></span></span>'
				. '<span class="dm-90s-row"><iconify-icon icon="skill-icons:instagram"></iconify-icon>First post published<em class="dm-tag-new">Live</em></span></div>';
		case 2:
			return '<div class="dm-90s dm-90s-ab" aria-hidden="true"><div class="dm-90s-hd"><b>Ad test</b><span class="dm-90s-sub">Cost per lead</span></div>'
				. '<span class="dm-ab is-a"><span class="dm-ab-v">A</span><span class="dm-ab-n">Offer-led ad</span><b>₹340</b><span class="dm-ab-st">Paused</span></span>'
				. '<span class="dm-ab is-b"><span class="dm-ab-v">B</span><span class="dm-ab-n">Reviews-led ad</span><b>₹205</b><span class="dm-ab-st"><iconify-icon icon="lucide:trophy"></iconify-icon>Winner</span></span>'
				. '<span class="dm-ab-move"><iconify-icon icon="lucide:arrow-right"></iconify-icon>Budget moves to B</span></div>';
		default:
			return '<div class="dm-90s dm-90s-cal" aria-hidden="true"><div class="dm-cal"><span class="dm-cal-d"><small>Day</small><b>90</b></span><span class="dm-cal-t"><b>Quarter review</b><em>Results + next quarter plan</em><span class="dm-cal-avs"><i>Y</i><i>B</i></span></span></div>'
				. '<div class="dm-90s-hd is-sm"><b>Budget split</b><span class="dm-90s-sub">best campaigns</span></div><span class="dm-split"><i class="s1"></i><i class="s2"></i><i class="s3"></i></span>'
				. '<span class="dm-90s-row"><iconify-icon icon="lucide:trending-up"></iconify-icon>SEO starts to show<em class="dm-tag-ok">↗</em></span></div>';
	}
}

/**
 * "How we adapt digital marketing to your industry" cards: a 3D render of the
 * industry with a small result notification, the line and the keyword link.
 * The whole card is clickable (stretched link); the link text is the anchor.
 */
function bx_digital_marketing_render_industries() {
	$defaults = array(
		array( 'icon' => 'lucide:building-2', 'title' => 'Real Estate', 'text' => 'Buyer enquiries and site visits for each project, from searches and ads aimed at the localities your buyers want.', 'link_label' => 'Real estate digital marketing', 'link_url' => '/industries/real-estate/' ),
		array( 'icon' => 'lucide:stethoscope', 'title' => 'Hospitals & Clinics', 'text' => 'Patients find the right doctor on Google and book directly, with ads that stay within healthcare advertising rules.', 'link_label' => 'Hospital digital marketing', 'link_url' => '/industries/hospitals/' ),
		array( 'icon' => 'lucide:graduation-cap', 'title' => 'Schools & Education', 'text' => 'Admission campaigns timed to your session, with WhatsApp follow-ups until parents book a campus visit.', 'link_label' => 'Schools digital marketing', 'link_url' => '/industries/schools/' ),
		array( 'icon' => 'lucide:shopping-bag', 'title' => 'D2C & E-commerce', 'text' => 'Ads and product pages tuned for profitable orders, plus follow-up messages that bring first-time buyers back.', 'link_label' => 'E-commerce digital marketing', 'link_url' => '/industries/d2c-ecommerce/' ),
	);
	$art = array(
		'real-estate'   => array( 'img' => 'dm-ind-real-estate', 'alt' => '3D apartment tower with a map pin and a house key', 'ic' => 'lucide:key-round', 'b' => 'Site visit booked', 'e' => 'Sat · 11:00 am' ),
		'hospitals'     => array( 'img' => 'dm-ind-hospitals', 'alt' => '3D clinic building with a medical cross and a stethoscope', 'ic' => 'lucide:calendar-check', 'b' => 'Appointment booked', 'e' => 'Tue · 5:30 pm' ),
		'schools'       => array( 'img' => 'dm-ind-schools', 'alt' => '3D school building with a graduation cap and books', 'ic' => 'lucide:graduation-cap', 'b' => 'Campus visit booked', 'e' => 'Admissions 2027' ),
		'd2c-ecommerce' => array( 'img' => 'dm-ind-d2c', 'alt' => '3D shopping bag with a phone showing a product and a parcel', 'ic' => 'lucide:package', 'b' => 'Repeat order', 'e' => 'Order #2381 · ₹1,499' ),
	);
	$items = bx_dm_rows( 'digital_marketing_industries', array( 'icon', 'title', 'text', 'link_label', 'link_url' ), $defaults );
	foreach ( $items as $i => $it ) {
		$url  = $it['link_url'] ? $it['link_url'] : '/industries/';
		$slug = '';
		foreach ( array_keys( $art ) as $k ) {
			if ( false !== strpos( $url, $k ) ) {
				$slug = $k;
				break;
			}
		}
		$a     = $slug ? $art[ $slug ] : null;
		$media = '';
		if ( $a ) {
			$base  = BX_URI . '/assets/img/' . $a['img'];
			$media = sprintf(
				'<picture><source type="image/avif" srcset="%1$s.avif" /><img src="%1$s.webp" alt="%2$s" width="600" height="600" loading="lazy" decoding="async" /></picture><span class="dm-icard-note" aria-hidden="true"><i><iconify-icon icon="%3$s"></iconify-icon></i><span><b>%4$s</b><em>%5$s</em></span></span>',
				esc_url( $base ),
				esc_attr( $a['alt'] ),
				esc_attr( $a['ic'] ),
				esc_html( $a['b'] ),
				esc_html( $a['e'] )
			);
		}
		printf(
			'<article class="dm-icard reveal"%1$s><span class="dm-icard-glow" aria-hidden="true"></span><div class="dm-icard-media">%2$s<span class="dm-icard-ic" aria-hidden="true"><iconify-icon icon="%3$s"></iconify-icon></span><span class="dm-icard-go" aria-hidden="true"><iconify-icon icon="lucide:arrow-up-right"></iconify-icon></span></div><div class="dm-icard-body"><h3 class="dm-icard-t">%4$s</h3><p class="dm-icard-d">%5$s</p><a class="dm-icard-a" href="%6$s">%7$s<iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></a></div></article>',
			$i ? ' data-delay="' . (int) min( 3, $i ) . '"' : '',
			$media, // Escaped above.
			esc_attr( $it['icon'] ? $it['icon'] : 'lucide:briefcase' ),
			esc_html( $it['title'] ),
			esc_html( $it['text'] ),
			esc_url( $url ),
			esc_html( $it['link_label'] )
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

