<?php
/**
 * ACF image overrides for the shared case-study template (page-case-study.php).
 *
 * Every slot already has a theme image (assets/img/cs-{key}-{slot}.webp), so
 * these fields are optional: set one only to replace that picture from
 * wp-admin. Read by bx_case_study_figure() / bx_case_study_cta_image().
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'bx_acf_case_study_images' );
/**
 * Register the shared case-study image override fields.
 */
function bx_acf_case_study_images() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$img = function ( $slot, $label, $instr ) {
		return array(
			'key'           => 'field_bx_cs_' . $slot,
			'name'          => 'cs_' . $slot . '_image',
			'label'         => $label,
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'mime_types'    => 'jpg,jpeg,png,webp,avif',
			'instructions'  => $instr . ' Leave empty to keep the built-in image.',
		);
	};

	acf_add_local_field_group(
		array(
			'key'             => 'group_bx_case_study_images',
			'title'           => 'Case study — image overrides',
			'fields'          => array(
				$img( 'hero', 'Hero — website homepage', 'Inside the browser frame in the hero. Wide, about 1140×566.' ),
				$img( 'features', 'Key features image', 'Beside the feature list. About 1184×956.' ),
				$img( 'website', 'Showcase — large image', 'Landscape 16:10, about 1630×1018.' ),
				$img( 'mobile', 'Showcase — portrait image', 'Portrait 4:5, about 792×992.' ),
				$img( 'wide', 'Showcase — wide image', 'Wide 16:7, about 2464×1080.' ),
				$img( 'cta', 'CTA cut-out', 'Beside the closing CTA. Transparent PNG/WebP cut-out, about 840×928.' ),
			),
			'location'        => array(
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-case-study.php' ),
				),
			),
			'menu_order'      => 20,
			'position'        => 'normal',
			'style'           => 'default',
			'label_placement' => 'top',
			'active'          => true,
			'description'     => 'Optional replacements for the built-in case-study images.',
		)
	);
}
