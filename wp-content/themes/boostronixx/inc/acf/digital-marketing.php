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
					'label'         => 'Heading (before accent word)',
					'type'          => 'text',
					'default_value' => 'Marketing that turns traffic into ',
				),
				array(
					'key'           => 'f_digital_marketing_hero_heading_accent',
					'name'          => 'digital_marketing_hero_heading_accent',
					'label'         => 'Heading — accent word',
					'type'          => 'text',
					'default_value' => 'customers',
				),
				array(
					'key'           => 'f_digital_marketing_hero_text',
					'name'          => 'digital_marketing_hero_text',
					'label'         => 'Intro paragraph',
					'type'          => 'textarea',
					'rows'          => 4,
					'default_value' => 'Full-funnel digital marketing in Jaipur: SEO, content, email, social and ads working together as one funnel, with dashboards that show exactly how a click becomes a customer.',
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
					'default_value' => 'One connected engine',
				),
				array(
					'key'           => 'f_digital_marketing_channels_heading',
					'name'          => 'digital_marketing_channels_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Every channel, pulling together',
				),
				array(
					'key'           => 'f_digital_marketing_channels_text',
					'name'          => 'digital_marketing_channels_text',
					'label'         => 'Text',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => 'Channels in silos waste budget. As a digital marketing company in Jaipur, we orchestrate SEO, content, email, social and paid so each one amplifies the others — awareness, consideration and conversion all reporting into one place.',
				),
				array(
					'key'          => 'f_digital_marketing_channels_items',
					'name'         => 'digital_marketing_channels',
					'label'        => 'Channel chips',
					'instructions' => 'Leave empty to keep the current defaults. Icon = Iconify name (e.g. lucide:search). Label may contain &amp; entities.',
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
					'key'          => 'f_digital_marketing_flow_items',
					'name'         => 'digital_marketing_flow',
					'label'        => 'Flow cards',
					'instructions' => 'Leave empty to keep the current defaults. Icon = Iconify name. Text may contain &amp; entities.',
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
							'rows'  => 2,
						),
					),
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
					'default_value' => "As an online marketing agency in Jaipur, we give you a live view of what's working — traffic, leads, conversion rate and revenue impact — with clear attribution, so every rupee of marketing is accountable.",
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
					'message' => 'Monthly fees only. Prices must match the cost blog. Ad spend is always extra.',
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
					'default_value' => 'What digital marketing services cost in Jaipur',
				),
				array(
					'key'           => 'f_digital_marketing_pricing_text',
					'name'          => 'digital_marketing_pricing_text',
					'label'         => 'Intro text',
					'type'          => 'textarea',
					'default_value' => 'Monthly fees. Ad spend is extra, and you pay it to Google or Meta from your own account.',
				),
				array(
					'key'          => 'f_digital_marketing_plans_items',
					'name'         => 'digital_marketing_plans',
					'label'        => 'Plans',
					'instructions' => 'Leave empty to keep the current defaults.',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add plan',
					'sub_fields'   => array(
						array(
							'key'   => 'f_digital_marketing_plans_name',
							'name'  => 'name',
							'label' => 'Plan name',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_plans_price',
							'name'  => 'price',
							'label' => 'Price',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_plans_period',
							'name'  => 'period',
							'label' => 'Period (e.g. / month)',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_plans_best_for',
							'name'  => 'best_for',
							'label' => 'Best for',
							'type'  => 'text',
						),
						array(
							'key'   => 'f_digital_marketing_plans_items',
							'name'  => 'items',
							'label' => 'Included (one per line)',
							'type'  => 'textarea',
								'rows'  => 4,
						),
						array(
							'key'   => 'f_digital_marketing_plans_featured',
							'name'  => 'featured',
							'label' => 'Highlight this plan',
							'type'  => 'true_false',
								'ui'    => 1,
						),
					),
				),
				array(
					'key'           => 'f_digital_marketing_pricing_footer',
					'name'          => 'digital_marketing_pricing_footer',
					'label'         => 'Note under the plans',
					'type'          => 'text',
					'default_value' => 'A one-off Google Business Profile clean-up starts at about ₹3,000 to ₹5,000.',
				),
				array(
					'key'           => 'f_digital_marketing_pricing_link_label',
					'name'          => 'digital_marketing_pricing_link_label',
					'label'         => 'Cost guide link label',
					'type'          => 'text',
					'default_value' => 'Read the full cost guide',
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
 * Render the Digital Marketing channel chips from ACF (digital_marketing_channels
 * repeater), falling back to the original four defaults when empty / ACF off.
 */
function bx_digital_marketing_render_channels() {
	$defaults = array(
		array( 'icon' => 'lucide:search', 'label' => 'SEO &amp; organic' ),
		array( 'icon' => 'lucide:pen-tool', 'label' => 'Content marketing' ),
		array( 'icon' => 'lucide:mail', 'label' => 'Email &amp; CRM' ),
		array( 'icon' => 'lucide:megaphone', 'label' => 'Paid &amp; social' ),
	);

	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'digital_marketing_channels' ) ) {
		while ( have_rows( 'digital_marketing_channels' ) ) {
			the_row();
			$items[] = array(
				'icon'  => esc_attr( (string) get_sub_field( 'digital_marketing_channel_icon' ) ),
				'label' => esc_html( (string) get_sub_field( 'digital_marketing_channel_label' ) ),
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}

	foreach ( $items as $c ) {
		printf(
			'<div class="flex items-center gap-3 rounded-xl bg-paper border border-line p-4"><iconify-icon icon="%s" class="text-accent text-xl"></iconify-icon><span class="font-medium text-sm">%s</span></div>',
			$c['icon'], // Pre-escaped above / known-safe default markup.
			$c['label']
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values escaped above / default markup contains intentional entities.
	}
}

/**
 * Render the Digital Marketing "How it connects" flow cards from ACF
 * (digital_marketing_flow repeater), falling back to the original four defaults
 * when empty / ACF off.
 */
function bx_digital_marketing_render_flow() {
	$defaults = array(
		array( 'icon' => 'lucide:users', 'title' => 'Attract', 'text' => 'SEO &amp; content bring the right people in.' ),
		array( 'icon' => 'lucide:heart-handshake', 'title' => 'Engage', 'text' => 'Social &amp; email marketing nurture consideration into intent.' ),
		array( 'icon' => 'lucide:badge-indian-rupee', 'title' => 'Convert', 'text' => 'Landing pages &amp; ads close the loop.' ),
		array( 'icon' => 'lucide:repeat', 'title' => 'Retain', 'text' => 'Lifecycle and retention marketing turn buyers into fans.' ),
	);

	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'digital_marketing_flow' ) ) {
		while ( have_rows( 'digital_marketing_flow' ) ) {
			the_row();
			$items[] = array(
				'icon'  => esc_attr( (string) get_sub_field( 'digital_marketing_flow_icon' ) ),
				'title' => esc_html( (string) get_sub_field( 'digital_marketing_flow_title' ) ),
				'text'  => esc_html( (string) get_sub_field( 'digital_marketing_flow_text' ) ),
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}

	foreach ( $items as $f ) {
		printf(
			'<div class="card rounded-xl2 border border-line p-6"><span class="inline-grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl"><iconify-icon icon="%s"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">%s</h3><p class="text-ink-soft text-sm mt-1.5">%s</p></div>',
			$f['icon'], // Pre-escaped above / known-safe default markup.
			$f['title'],
			$f['text']
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values escaped above / default markup contains intentional entities.
	}
}

/**
 * Render the Digital Marketing process step cards from ACF
 * (digital_marketing_process repeater), falling back to the original four
 * defaults when empty / ACF off.
 */
function bx_digital_marketing_render_process() {
	$defaults = array(
		array( 'number' => '01', 'title' => 'Audit &amp; goals', 'text' => 'We map your funnel, baseline metrics and the outcomes that matter.' ),
		array( 'number' => '02', 'title' => 'Strategy', 'text' => 'A channel plan, calendar and KPIs aligned to your budget.' ),
		array( 'number' => '03', 'title' => 'Execute', 'text' => 'As a content marketing agency in Jaipur, we ship content, campaigns and automation consistently.' ),
		array( 'number' => '04', 'title' => 'Optimise', 'text' => 'Monthly reviews to double down on what drives revenue.' ),
	);

	$items = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'digital_marketing_process' ) ) {
		while ( have_rows( 'digital_marketing_process' ) ) {
			the_row();
			$items[] = array(
				'number' => esc_html( (string) get_sub_field( 'digital_marketing_process_number' ) ),
				'title'  => esc_html( (string) get_sub_field( 'digital_marketing_process_title' ) ),
				'text'   => esc_html( (string) get_sub_field( 'digital_marketing_process_text' ) ),
			);
		}
	}
	if ( ! $items ) {
		$items = $defaults;
	}

	foreach ( $items as $i => $s ) {
		$delay = 0 === $i ? '' : ' data-delay="' . (int) $i . '"';
		printf(
			'<div class="reveal card rounded-xl2 border border-line p-7"%s><span class="font-display text-5xl tt text-accent/25">%s</span><h3 class="font-display text-xl tt mt-3">%s</h3><p class="text-ink-soft text-sm mt-2 leading-relaxed">%s</p></div>',
			$delay,
			$s['number'], // Pre-escaped above / known-safe default markup.
			$s['title'],
			$s['text']
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values escaped above / default markup contains intentional entities.
	}
}

/**
 * Render the Digital Marketing FAQ accordion items from ACF
 * (digital_marketing_faq repeater), falling back to the original four default
 * questions when empty / ACF off.
 */
function bx_digital_marketing_render_faqs() {
	$defaults = array(
		array(
			'q' => 'Is digital marketing different from just running ads?',
			'a' => "Yes. Ads are one channel; full-funnel digital marketing in Jaipur is the whole funnel — SEO, content, email and social working together so you're not dependent on paid spend alone.",
		),
		array(
			'q' => 'Can I start with just one channel?',
			'a' => "Absolutely. Many clients start with SEO or social and expand as results come in. We'll recommend the highest-impact starting point for your stage and budget.",
		),
		array(
			'q' => 'How do you measure success?',
			'a' => 'Against the KPIs we agree up front — traffic, leads, conversion rate and revenue impact — reported in a clear monthly dashboard, not vanity metrics.',
		),
		array(
			'q' => 'When will I see results?',
			'a' => 'Paid channels can move quickly; organic compounds over months. A blended full funnel marketing strategy in Jaipur typically shows meaningful momentum across the first 60–90 days, from awareness through to retention.',
		),
	);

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
			esc_html( $g['title'] ),
			esc_html( $g['text'] ),
			$chips, // Escaped above.
			$link // Escaped above.
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Monthly-report KPI tiles (dark section): stage, metric, source.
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
	foreach ( bx_dm_rows( 'digital_marketing_report', array( 'stage', 'metric', 'source' ), $defaults ) as $k ) {
		printf(
			'<div class="rounded-xl bg-white/5 border border-white/10 p-5" data-dm="kpi"><p class="text-[11px] tracking-[.2em] uppercase text-accent">%s</p><p class="font-display tt text-lg mt-1.5 leading-snug">%s</p><p class="text-xs text-paper/50 mt-1.5">%s</p></div>',
			esc_html( $k['stage'] ),
			esc_html( $k['metric'] ),
			esc_html( $k['source'] )
		);
	}
}

/**
 * Pricing plan cards (monthly fees; one plan can be highlighted).
 */
function bx_digital_marketing_render_plans() {
	$defaults = array(
		array( 'name' => 'Starter', 'price' => '₹15,000 – ₹40,000', 'period' => '/ month', 'best_for' => 'Local businesses and early-stage startups', 'items' => "Local SEO\nGoogle Business Profile\nRegular social posts\nA small Google Ads campaign\nMonthly report", 'featured' => 0 ),
		array( 'name' => 'Growth', 'price' => '₹40,000 – ₹1,00,000', 'period' => '/ month', 'best_for' => 'SMEs that want to grow across channels', 'items' => "SEO\nGoogle Ads and social ads\nContent\nAnalytics reviewed every month\nMonthly report", 'featured' => 1 ),
		array( 'name' => 'Full-funnel', 'price' => '₹1,00,000 – ₹2,50,000', 'period' => '/ month', 'best_for' => 'Larger and national brands', 'items' => "Full-funnel strategy\nExecution across every channel\nInfluencer marketing\nVideo\nMonthly report", 'featured' => 0 ),
	);
	$plans = bx_dm_rows( 'digital_marketing_plans', array( 'name', 'price', 'period', 'best_for', 'items', 'featured' ), $defaults );
	foreach ( $plans as $i => $p ) {
		$hot   = ! empty( $p['featured'] );
		$soft  = $hot ? 'text-paper/60' : 'text-ink-soft';
		$lines = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $p['items'] ) ) );
		$list  = '';
		foreach ( $lines as $line ) {
			$list .= '<li class="flex items-start gap-2" data-dm="plan-item"><iconify-icon icon="lucide:check" class="text-accent text-base mt-0.5 shrink-0" aria-hidden="true"></iconify-icon><span>' . esc_html( $line ) . '</span></li>';
		}
		$box = $hot
			? 'reveal rounded-xl2 bg-ink text-paper p-7 flex flex-col shadow-[0_40px_80px_-50px_rgba(10,10,10,0.45)]'
			: 'reveal card rounded-xl2 border border-line bg-paper p-7 flex flex-col';
		$btn = $hot
			? '<a href="/contact/" class="group btn-glow-accent inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 font-medium"><span class="relative z-10 sheen-text-light">Get a quote</span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>'
			: '<a href="/contact/" class="group btn-glow inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 font-medium"><span class="relative z-10 sheen-text">Get a quote</span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>';
		printf(
			'<div class="%s" data-dm="plan" data-featured="%d"%s><p class="text-xs font-medium tracking-[.2em] uppercase text-accent">%s</p><p class="font-display tt text-2xl sm:text-3xl mt-3 leading-tight">%s <span class="block sm:inline text-sm font-normal %s">%s</span></p><p class="text-sm mt-2 %s">%s</p><ul class="mt-6 space-y-2.5 text-sm">%s</ul><div class="mt-auto pt-6">%s</div></div>',
			$box,
			$hot ? 1 : 0,
			0 === $i ? '' : ' data-delay="' . (int) min( $i, 3 ) . '"',
			esc_html( $p['name'] ),
			esc_html( $p['price'] ),
			$soft,
			esc_html( $p['period'] ),
			$soft,
			esc_html( $p['best_for'] ),
			$list, // Escaped above.
			$btn // Static markup.
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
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
