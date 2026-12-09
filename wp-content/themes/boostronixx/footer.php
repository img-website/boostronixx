<?php
/**
 * Site footer + mobile bottom nav + (home-only) lead popup.
 *
 * All content is driven by the Site Settings options page (inc/site-options.php),
 * each value falling back to the original design content when empty.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bx_logo    = bx_logo_url();
$bx_tagline = bx_option( 'footer_tagline', 'A digital marketing agency in Jaipur, India — SEO, social media, performance ads and websites that bring you customers.' );

$bx_social = bx_option( 'social_links', array() );
if ( ! $bx_social ) {
	$bx_social = array(
		array( 'platform' => 'linkedin', 'url' => 'https://www.linkedin.com/company/boostronixx' ),
		array( 'platform' => 'instagram', 'url' => 'https://www.instagram.com/boostronixx_/' ),
		array( 'platform' => 'youtube', 'url' => 'https://www.youtube.com/@boostronixx' ),
		array( 'platform' => 'facebook', 'url' => 'https://www.facebook.com/boostronixx' ),
	);
}

$bx_col1 = bx_option( 'footer_col1', array() );
if ( ! $bx_col1 ) {
	$bx_col1 = array(
		array( 'link' => array( 'title' => 'All Services', 'url' => home_url( '/services/' ) ) ),
		array( 'link' => array( 'title' => 'Digital Marketing', 'url' => home_url( '/services/digital-marketing/' ) ) ),
		array( 'link' => array( 'title' => 'SEO Services', 'url' => home_url( '/services/seo-services/' ) ) ),
		array( 'link' => array( 'title' => 'Social Media Marketing', 'url' => home_url( '/services/social-media-marketing/' ) ) ),
		array( 'link' => array( 'title' => 'Performance Marketing', 'url' => home_url( '/services/performance-marketing/' ) ) ),
		array( 'link' => array( 'title' => 'Website Design', 'url' => home_url( '/services/website-design/' ) ) ),
		array( 'link' => array( 'title' => 'UI/UX Design', 'url' => home_url( '/services/ui-ux-design/' ) ) ),
	);
}
$bx_col2 = bx_option( 'footer_col2', array() );
if ( ! $bx_col2 ) {
	$bx_col2 = array(
		array( 'link' => array( 'title' => 'About Us', 'url' => home_url( '/about-us/' ) ) ),
		array( 'link' => array( 'title' => 'Industries', 'url' => home_url( '/industries/' ) ) ),
		array( 'link' => array( 'title' => 'Work', 'url' => home_url( '/portfolio/' ) ) ),
		array( 'link' => array( 'title' => 'Insights', 'url' => home_url( '/blog/' ) ) ),
		array( 'link' => array( 'title' => 'FAQ', 'url' => home_url( '/faqs/' ) ) ),
		array( 'link' => array( 'title' => 'Contact', 'url' => home_url( '/contact/' ) ) ),
	);
}
$bx_legal = bx_option( 'footer_legal', array() );
if ( ! $bx_legal ) {
	$bx_legal = array(
		array( 'link' => array( 'title' => 'Privacy', 'url' => home_url( '/privacy-policy/' ) ) ),
		array( 'link' => array( 'title' => 'Terms', 'url' => home_url( '/terms-and-conditions/' ) ) ),
		array( 'link' => array( 'title' => 'Disclaimer', 'url' => home_url( '/disclaimer/' ) ) ),
		array( 'link' => array( 'title' => 'Sitemap', 'url' => home_url( '/sitemap/' ) ) ),
	);
}

$bx_phone      = bx_option( 'contact_phone', '+91 80582 12202' );
$bx_phone_link = bx_option( 'contact_phone_link', '+918058212202' );
$bx_email      = bx_option( 'contact_email', 'growth@boostronixx.com' );
$bx_address    = bx_option( 'contact_address', "880, Rani Sati Nagar, Gautam Marg,\nNirman Nagar, Jaipur, Rajasthan 302019, India" );
$bx_hours      = bx_option( 'contact_hours', 'Mon–Fri · 9 AM–7 PM IST' );

$bx_appnav = bx_option( 'app_nav', array() );
if ( ! $bx_appnav ) {
	$bx_appnav = array(
		array( 'icon' => 'lucide:house', 'label' => 'Home', 'link' => array( 'url' => home_url( '/' ) ) ),
		array( 'icon' => 'lucide:layout-grid', 'label' => 'Services', 'link' => array( 'url' => home_url( '/services/' ) ) ),
		array( 'icon' => 'lucide:briefcase', 'label' => 'Work', 'link' => array( 'url' => home_url( '/portfolio/' ) ) ),
		array( 'icon' => 'lucide:message-square', 'label' => 'Contact', 'link' => array( 'url' => home_url( '/contact/' ) ) ),
	);
}

/**
 * Render a simple footer link list from an ACF link-repeater array.
 *
 * @param array $rows Repeater rows each with a 'link' => {title,url,target}.
 * @return void
 */
function bx_footer_links( $rows ) {
	foreach ( (array) $rows as $row ) {
		$l = isset( $row['link'] ) ? $row['link'] : array();
		if ( empty( $l['url'] ) ) {
			continue;
		}
		$t = ! empty( $l['target'] ) ? ' target="' . esc_attr( $l['target'] ) . '"' : '';
		printf(
			'<li><a href="%s"%s class="hover:text-accent">%s</a></li>',
			esc_url( $l['url'] ),
			$t, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_attr above.
			esc_html( $l['title'] )
		);
	}
}
?>

<!-- ===================== FOOTER ===================== -->
<footer class="border-t border-line pt-16 pb-28 lg:pb-16">
	<div class="mx-auto max-w-7xl px-4 sm:px-6">
		<div class="grid sm:grid-cols-2 lg:grid-cols-12 gap-10">
			<div class="lg:col-span-5">
				<img width="127" height="32" <?php echo bx_logo_img_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_logo_img_attrs(). ?> alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="h-8 w-auto" />
				<p class="text-ink-soft mt-5 max-w-sm text-sm leading-relaxed"><?php echo esc_html( $bx_tagline ); ?></p>
				<div class="flex items-center gap-3 mt-6 text-xs font-medium">
					<?php
					foreach ( $bx_social as $bx_s ) :
						if ( empty( $bx_s['url'] ) ) {
							continue;
						}
						?>
					<a href="<?php echo esc_url( $bx_s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $bx_s['platform'] ) ); ?>" class="grid place-items-center h-10 w-10 rounded-full border border-line text-base hover:bg-ink hover:text-paper transition"><iconify-icon icon="<?php echo esc_attr( bx_social_icon( $bx_s['platform'] ) ); ?>" aria-hidden="true"></iconify-icon></a>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="lg:col-span-2">
				<h3 class="font-display text-sm mb-4"><?php echo esc_html( bx_option( 'footer_col1_heading', 'Services' ) ); ?></h3>
				<ul class="space-y-3 text-sm text-ink-soft">
					<?php bx_footer_links( $bx_col1 ); ?>
				</ul>
			</div>
			<div class="lg:col-span-2">
				<h3 class="font-display text-sm mb-4"><?php echo esc_html( bx_option( 'footer_col2_heading', 'Company' ) ); ?></h3>
				<ul class="space-y-3 text-sm text-ink-soft">
					<?php bx_footer_links( $bx_col2 ); ?>
				</ul>
			</div>
			<div class="lg:col-span-3">
				<h3 class="font-display text-sm mb-4"><?php echo esc_html( bx_option( 'footer_col3_heading', 'Get in touch' ) ); ?></h3>
				<address class="not-italic space-y-3 text-sm text-ink-soft">
					<?php if ( $bx_phone ) : ?><p><a href="tel:<?php echo esc_attr( $bx_phone_link ); ?>" class="hover:text-accent font-medium text-ink"><?php echo esc_html( $bx_phone ); ?></a></p><?php endif; ?>
					<?php if ( $bx_email ) : ?><p><a href="mailto:<?php echo esc_attr( $bx_email ); ?>" class="hover:text-accent"><?php echo esc_html( $bx_email ); ?></a></p><?php endif; ?>
					<?php if ( $bx_address ) : ?><p><?php echo nl2br( esc_html( $bx_address ) ); ?></p><?php endif; ?>
					<?php if ( $bx_hours ) : ?><p class="text-xs"><?php echo esc_html( $bx_hours ); ?></p><?php endif; ?>
				</address>
			</div>
		</div>
		<div class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-14 pt-6 border-t border-line text-xs text-ink-soft">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( bx_option( 'copyright_text', 'BoostronixX. All rights reserved.' ) ); ?><?php $bx_upd = function_exists( 'bx_last_updated_ts' ) ? bx_last_updated_ts() : 0; ?><?php if ( $bx_upd ) : ?> <span>&middot; Updated <time datetime="<?php echo esc_attr( gmdate( 'Y-m-d', $bx_upd ) ); ?>"><?php echo esc_html( date_i18n( 'M j, Y', $bx_upd ) ); ?></time></span><?php endif; ?></p>
			<div class="flex flex-wrap gap-5">
				<?php
				foreach ( $bx_legal as $bx_row ) :
					$bx_l = isset( $bx_row['link'] ) ? $bx_row['link'] : array();
					if ( empty( $bx_l['url'] ) ) {
						continue;
					}
					?>
				<a href="<?php echo esc_url( $bx_l['url'] ); ?>" class="hover:text-accent"><?php echo esc_html( $bx_l['title'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</footer>

<!-- ===================== MOBILE APP BOTTOM NAV ===================== -->
<nav class="appnav lg:hidden fixed bottom-0 inset-x-0 z-40 bg-paper/90 backdrop-blur-md border-t border-line" aria-label="Quick navigation">
	<div class="grid grid-cols-4 max-w-md mx-auto">
		<?php
		foreach ( $bx_appnav as $bx_a ) :
			$bx_url = isset( $bx_a['link']['url'] ) ? $bx_a['link']['url'] : '';
			if ( ! $bx_url ) {
				continue;
			}
			$bx_cls = 'flex flex-col items-center gap-1 py-2.5 text-[11px] font-medium ' . ( bx_link_is_current( $bx_url ) ? 'text-accent' : 'text-ink-soft' );
			?>
		<a href="<?php echo esc_url( $bx_url ); ?>" class="<?php echo esc_attr( $bx_cls ); ?>"><iconify-icon icon="<?php echo esc_attr( $bx_a['icon'] ); ?>" class="text-[22px]" aria-hidden="true"></iconify-icon><?php echo esc_html( $bx_a['label'] ); ?></a>
		<?php endforeach; ?>
	</div>
</nav>

<?php
// Floating WhatsApp button on every page. The home page keeps it hidden while its
// hero (which has its own WhatsApp button) is on screen; home.js shows it after.
$bx_wa_on = ! is_front_page();
?>
<a href="https://wa.me/918058212202" target="_blank" rel="noopener" class="hx-wa-float<?php echo $bx_wa_on ? ' is-on' : ''; ?>" id="hxWaFloat" aria-label="Chat on WhatsApp"<?php echo $bx_wa_on ? '' : ' tabindex="-1" aria-hidden="true"'; ?>>
	<svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.01 3 3.3 8.7 3.3 15.73c0 2.25.59 4.44 1.7 6.37L3.2 28.8l6.88-1.8a12.7 12.7 0 0 0 5.96 1.5h.01c7.03 0 12.74-5.7 12.74-12.73 0-3.4-1.32-6.6-3.73-9A12.66 12.66 0 0 0 16.04 3Zm0 23.35h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-4.08 1.07 1.09-3.98-.25-.41a10.56 10.56 0 0 1-1.62-5.6c0-5.85 4.76-10.6 10.62-10.6 2.84 0 5.5 1.1 7.5 3.11a10.53 10.53 0 0 1 3.1 7.5c0 5.85-4.76 10.62-10.56 10.62Zm5.82-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.56-1.58a9.6 9.6 0 0 1-1.77-2.2c-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.34-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65s1.14 3.08 1.3 3.29c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.46.21 2 .13.61-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>
	<span class="hx-wa-tip">Chat on WhatsApp</span>
</a>

<?php get_template_part( 'template-parts/lead-popup' ); ?>

<?php wp_footer(); ?>
</body>
</html>
