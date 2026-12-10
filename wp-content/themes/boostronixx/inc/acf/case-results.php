<?php
/**
 * Case-study "results" section — shared by the portfolio case-study templates
 * (page-kidzee.php, page-mount-litera-zee-school.php).
 *
 * Fully CMS-editable: eyebrow, heading, text, a results image (e.g. a Search
 * Console performance chart), a caption and up to six stat tiles. The section
 * renders only once an image is uploaded, so a page never shows an empty block.
 * Rendered between the Showcase and Outcome sections via
 * bx_case_results_section().
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'bx_acf_case_results' );
/**
 * Register the shared results-section fields on the case-study templates.
 */
function bx_acf_case_results() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'             => 'group_bx_case_results',
			'title'           => 'Case study — results section',
			'fields'          => array(
				array(
					'key'           => 'field_bx_case_results_eyebrow',
					'name'          => 'case_results_eyebrow',
					'label'         => 'Eyebrow',
					'type'          => 'text',
					'default_value' => 'Search results',
				),
				array(
					'key'           => 'field_bx_case_results_heading',
					'name'          => 'case_results_heading',
					'label'         => 'Heading',
					'type'          => 'text',
					'default_value' => 'Search visibility, tracked every month',
				),
				array(
					'key'           => 'field_bx_case_results_text',
					'name'          => 'case_results_text',
					'label'         => 'Text',
					'type'          => 'textarea',
					'rows'          => 4,
					'new_lines'     => '',
					'default_value' => 'We track the website in Google Search Console from the day it goes live: clicks, impressions, click-through rate and average position. The report below shows how the site performs in Google search.',
				),
				array(
					'key'           => 'field_bx_case_results_stats',
					'name'          => 'case_results_stats',
					'label'         => 'Stat tiles',
					'type'          => 'repeater',
					'layout'        => 'table',
					'max'           => 6,
					'button_label'  => 'Add stat',
					'instructions'  => 'Optional. Each tile shows a big value and a short label (e.g. "901" / "Clicks in 3 months"). Rows with an empty value are skipped.',
					'sub_fields'    => array(
						array(
							'key'   => 'field_bx_case_results_stat_value',
							'name'  => 'value',
							'label' => 'Value',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_bx_case_results_stat_label',
							'name'  => 'label',
							'label' => 'Label',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'           => 'field_bx_case_results_image',
					'name'          => 'case_results_image',
					'label'         => 'Results image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'mime_types'    => 'jpg,jpeg,png,webp,avif',
					'instructions'  => 'Wide screenshot or chart (e.g. 1916×867). The whole section stays hidden until an image is set. Set the image\'s alt text in the media library.',
				),
				array(
					'key'           => 'field_bx_case_results_caption',
					'name'          => 'case_results_caption',
					'label'         => 'Image caption',
					'type'          => 'text',
					'default_value' => 'Google Search Console · Performance report',
				),
			),
			'location'        => array(
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-kidzee.php' ),
				),
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-mount-litera-zee-school.php' ),
				),
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-case-study.php' ),
				),
			),
			'menu_order'      => 30,
			'position'        => 'normal',
			'style'           => 'default',
			'label_placement' => 'top',
			'active'          => true,
			'description'     => 'Results section on the case-study page (hidden until an image is set).',
		)
	);
}

/**
 * Print the results section for the current case-study page.
 * Prints nothing until the results image is set.
 */
function bx_case_results_section() {
	$url = bx_img_url( 'case_results_image' );
	if ( '' === $url ) {
		return;
	}
	$img     = function_exists( 'get_field' ) ? get_field( 'case_results_image' ) : null;
	$width   = ( is_array( $img ) && ! empty( $img['width'] ) ) ? (int) $img['width'] : 1600;
	$height  = ( is_array( $img ) && ! empty( $img['height'] ) ) ? (int) $img['height'] : 900;
	$eyebrow = bx_field( 'case_results_eyebrow', false, 'Search results' );
	$heading = bx_field( 'case_results_heading', false, 'Search visibility, tracked every month' );
	$text    = bx_field( 'case_results_text', false, 'We track the website in Google Search Console from the day it goes live: clicks, impressions, click-through rate and average position. The report below shows how the site performs in Google search.' );
	$caption = bx_field( 'case_results_caption', false, 'Google Search Console · Performance report' );
	$alt     = ( is_array( $img ) && ! empty( $img['alt'] ) ) ? $img['alt'] : $heading;

	$stats = array();
	$rows  = function_exists( 'get_field' ) ? get_field( 'case_results_stats' ) : null;
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$value = isset( $row['value'] ) ? trim( (string) $row['value'] ) : '';
		if ( '' !== $value ) {
			$stats[] = array( 'value' => $value, 'label' => isset( $row['label'] ) ? (string) $row['label'] : '' );
		}
	}
	?>
      <!-- ===================== RESULTS (dark, CMS) ===================== -->
      <section class="py-20 sm:py-28 bg-ink text-paper relative overflow-hidden" aria-label="<?php echo esc_attr( $eyebrow ); ?>">
        <div class="absolute inset-0 grid-lines-d opacity-60"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="max-w-2xl mb-10">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( $eyebrow ); ?></p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( $heading ); ?></h2>
            <?php if ( '' !== trim( (string) $text ) ) : ?>
            <p class="reveal text-paper/60 mt-5 leading-relaxed" data-delay="1"><?php echo esc_html( $text ); ?></p>
            <?php endif; ?>
          </div>
          <?php if ( $stats ) : ?>
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <?php foreach ( $stats as $stat ) : ?>
            <div class="reveal rounded-2xl bg-white/5 border border-white/10 p-6" data-case-stat><p class="font-display text-3xl sm:text-4xl tt"><?php echo esc_html( $stat['value'] ); ?></p><p class="text-paper/55 text-sm mt-1.5"><?php echo esc_html( $stat['label'] ); ?></p></div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
          <div class="reveal rounded-xl2 bg-paper p-3 overflow-hidden" data-delay="1">
            <img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="<?php echo (int) $width; ?>" height="<?php echo (int) $height; ?>" loading="lazy" class="w-full h-auto rounded-xl" />
          </div>
          <?php if ( '' !== trim( (string) $caption ) ) : ?>
          <p class="text-sm text-paper/55 mt-3"><?php echo esc_html( $caption ); ?></p>
          <?php endif; ?>
        </div>
      </section>
	<?php
}
