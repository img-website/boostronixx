<?php
/**
 * ACF image fields for the Kidzee portfolio case study (page-kidzee.php).
 *
 * The copy is static in the template (like the other case studies); only the
 * photographic slots are CMS-editable. Each field is read via bx_ph_image() /
 * bx_ph_figure() / bx_cta_image(), which fall back to a placeholder caption
 * until an image is set.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'bx_acf_kidzee_images' );
/**
 * Register the Kidzee case-study image fields.
 */
function bx_acf_kidzee_images() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$img = function ( $key, $name, $label, $instr ) {
		return array(
			'key'           => $key,
			'name'          => $name,
			'label'         => $label,
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'mime_types'    => 'jpg,jpeg,png,webp,avif',
			'instructions'  => $instr,
		);
	};

	acf_add_local_field_group(
		array(
			'key'             => 'group_bx_kidzee_images',
			'title'           => 'Kidzee — case-study images',
			'fields'          => array(
				$img( 'field_bx_kidzee_hero', 'kidzee_hero_image', 'Hero art (cut-out)', 'Hero — transparent cut-out (children + phone with the admission page). Portrait 420×620, PNG/WebP with transparency; shown at natural size on the page background.' ),
				$img( 'field_bx_kidzee_signage', 'kidzee_signage_image', 'Features — centre signage', 'Shown beside “From the search result to the school gate”. Wide 566×266 (about 2.13:1).' ),
				$img( 'field_bx_kidzee_mobile', 'kidzee_mobile_image', 'Mobile screens', 'Showcase — mobile website screens (programmes, centres, gallery, enquiry). Landscape 16:10, e.g. 814×509.' ),
				$img( 'field_bx_kidzee_styleguide', 'kidzee_styleguide_image', 'Style guide', 'Showcase — palette, typography and UI elements. Portrait 4:5, e.g. 397×497.' ),
				$img( 'field_bx_kidzee_desktop', 'kidzee_desktop_image', 'Desktop homepage', 'Showcase — desktop homepage (wide). About 2.9:1, e.g. 1232×424.' ),
				$img( 'field_bx_kidzee_cta', 'kidzee_cta_image', 'CTA side image', 'Shown beside the closing CTA. Portrait cut-out 420×525. Leave empty to show the CTA text full-width.' ),
			),
			'location'        => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-kidzee.php',
					),
				),
			),
			'menu_order'      => 20,
			'position'        => 'normal',
			'style'           => 'default',
			'label_placement' => 'top',
			'active'          => true,
			'description'     => 'Photographic slots for the Kidzee case study (placeholders show until set).',
		)
	);
}
