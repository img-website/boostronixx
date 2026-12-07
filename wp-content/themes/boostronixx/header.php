<?php
/**
 * Site header: <head>, top bar nav, and mobile menu drawer.
 *
 * SEO meta / title / canonical / OG / JSON-LD are intentionally NOT hardcoded
 * here — Yoast SEO is the source of truth and outputs them via wp_head()
 * (CLAUDE.md §9: no duplicate meta/schema).
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bx_logo  = bx_logo_url();
$bx_brand = is_front_page() ? '#top' : home_url( '/' );

// Header nav (ACF Site Settings) — falls back to the original links if empty.
$bx_nav = bx_option( 'header_nav', array() );
if ( ! $bx_nav ) {
	$bx_nav = array(
		array( 'link' => array( 'title' => 'Services', 'url' => home_url( '/services/' ) ) ),
		array( 'link' => array( 'title' => 'Work', 'url' => home_url( '/portfolio/' ) ) ),
		array( 'link' => array( 'title' => 'About', 'url' => home_url( '/about-us/' ) ) ),
		array( 'link' => array( 'title' => 'Industries', 'url' => home_url( '/industries/' ) ) ),
		array( 'link' => array( 'title' => 'Insights', 'url' => home_url( '/blog/' ) ) ),
	);
}

// Header CTA button.
$bx_cta              = bx_option( 'header_cta', array() );
$bx_cta_url          = ! empty( $bx_cta['url'] ) ? $bx_cta['url'] : home_url( '/contact/' );
$bx_cta_label        = ! empty( $bx_cta['title'] ) ? $bx_cta['title'] : "Let's Build Together";
$bx_cta_tgt          = ! empty( $bx_cta['target'] ) ? ' target="' . esc_attr( $bx_cta['target'] ) . '"' : '';
$bx_mobile_cta_label = bx_option( 'mobile_cta_label', 'Book a Free Strategy Call' );
?><!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="theme-color" content="#0a0a0a" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'antialiased' ); ?>>
<?php wp_body_open(); ?>
<a href="#top" class="skip-link">Skip to content</a>

<!-- ===================== HEADER ===================== -->
<header class="fixed top-0 inset-x-0 z-50">
	<div class="mx-auto max-w-7xl px-4 sm:px-6">
		<div id="hdrbar" class="mt-3 flex items-center justify-between rounded-full border border-line bg-paper/80 backdrop-blur-md px-3 sm:px-5 h-14 sm:h-16 transition-all duration-300">
			<a href="<?php echo esc_url( $bx_brand ); ?>" class="flex items-center gap-2 shrink-0"><img width="127" height="32" <?php echo bx_logo_img_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_logo_img_attrs(). ?> alt="BoostronixX — digital marketing agency in Jaipur" class="h-7 sm:h-8 w-auto" /></a>
			<?php
			// Services and Industries get dropdowns: reaching a specific one used
			// to take two hops (header -> /services/ -> the service), which mobile
			// visitors were giving up on. Keyed by the path segment in the nav URL.
			$bx_dropdowns = array();
			if ( function_exists( 'bx_service_pages' ) ) {
				$bx_dropdowns['services']   = bx_header_service_pages();
				$bx_dropdowns['industries'] = bx_industry_pages();
			}

			/**
			 * Child pages for a nav item, or an empty array when it has none.
			 *
			 * @param string $url Nav item URL.
			 * @return array
			 */
			$bx_children_for = function ( $url ) use ( $bx_dropdowns ) {
				$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
				return isset( $bx_dropdowns[ $path ] ) ? $bx_dropdowns[ $path ] : array();
			};
			?>
			<nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-ink-soft">
				<?php
				foreach ( $bx_nav as $bx_item ) :
					$bx_l = isset( $bx_item['link'] ) ? $bx_item['link'] : array();
					if ( empty( $bx_l['url'] ) ) {
						continue;
					}
					$bx_active   = bx_link_is_current( $bx_l['url'] ) ? ' active text-ink' : '';
					$bx_kids     = $bx_children_for( $bx_l['url'] );

					if ( $bx_kids ) :
						?>
				<div class="bx-navdrop relative">
					<a href="<?php echo esc_url( $bx_l['url'] ); ?>" class="nav-link inline-flex items-center gap-1<?php echo esc_attr( $bx_active ); ?>" aria-haspopup="true" aria-expanded="false"><?php echo esc_html( $bx_l['title'] ); ?><iconify-icon icon="lucide:chevron-down" class="text-xs bx-navdrop-chev" aria-hidden="true"></iconify-icon></a>
					<div class="bx-navdrop-menu" role="menu">
						<?php foreach ( $bx_kids as $bx_s ) : ?>
						<a href="<?php echo esc_url( $bx_s['url'] ); ?>" role="menuitem" class="bx-navdrop-item<?php echo bx_link_is_current( $bx_s['url'] ) ? ' is-current' : ''; ?>"><?php echo esc_html( $bx_s['title'] ); ?></a>
						<?php endforeach; ?>
						<a href="<?php echo esc_url( $bx_l['url'] ); ?>" role="menuitem" class="bx-navdrop-item bx-navdrop-all">All <?php echo esc_html( strtolower( $bx_l['title'] ) ); ?> <iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></a>
					</div>
				</div>
						<?php
					else :
						?>
				<a href="<?php echo esc_url( $bx_l['url'] ); ?>"<?php echo ! empty( $bx_l['target'] ) ? ' target="' . esc_attr( $bx_l['target'] ) . '"' : ''; ?> class="nav-link<?php echo esc_attr( $bx_active ); ?>"><?php echo esc_html( $bx_l['title'] ); ?></a>
						<?php
					endif;
				endforeach;
				?>
			</nav>
			<div class="flex items-center gap-2">
				<?php // data-bx-nolead: the header CTA stays a real link to the full contact page (see inc/lead-cta.php). ?>
				<a href="<?php echo esc_url( $bx_cta_url ); ?>"<?php echo $bx_cta_tgt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_attr above. ?> data-bx-nolead class="group btn-glow hidden sm:inline-flex items-center gap-2 rounded-full pl-4 pr-5 py-2.5 text-sm font-medium">
					<iconify-icon icon="lucide:sparkles" class="relative z-10 text-base"></iconify-icon>
					<span class="relative z-10 sheen-text"><?php echo esc_html( $bx_cta_label ); ?></span>
				</a>
				<button id="menuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu" class="lg:hidden grid place-items-center h-10 w-10 rounded-full border border-line text-xl">
					<iconify-icon icon="lucide:menu"></iconify-icon>
				</button>
			</div>
		</div>
	</div>
</header>

<div id="mobileMenu" class="fixed inset-0 z-[60] hidden">
	<div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" data-close></div>
	<div id="menuPanel" class="absolute right-0 top-0 h-full w-[86%] max-w-sm bg-paper p-6 flex flex-col translate-x-full transition-transform duration-300">
		<div class="flex items-center justify-between">
			<img width="111" height="28" <?php echo bx_logo_img_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_logo_img_attrs(). ?> alt="BoostronixX" class="h-7 w-auto" />
			<button data-close aria-label="Close menu" class="grid place-items-center h-10 w-10 rounded-full border border-line text-xl">
				<iconify-icon icon="lucide:x"></iconify-icon>
			</button>
		</div>
		<nav class="mt-10 flex flex-col gap-1 text-2xl font-display tt">
			<?php
			foreach ( $bx_nav as $bx_item ) :
				$bx_l = isset( $bx_item['link'] ) ? $bx_item['link'] : array();
				if ( empty( $bx_l['url'] ) ) {
					continue;
				}
				?>
				<?php
				$bx_mkids = $bx_children_for( $bx_l['url'] );
				if ( $bx_mkids ) :
					?>
			<div class="bx-macc border-b border-line">
				<button type="button" class="bx-macc-btn w-full py-3 flex items-center justify-between text-left" aria-expanded="false"><?php echo esc_html( $bx_l['title'] ); ?><span class="text-accent"><iconify-icon icon="lucide:chevron-down" class="bx-macc-chev"></iconify-icon></span></button>
				<?php // The 0fr -> 1fr collapse only works with a SINGLE grid child, hence this inner wrapper. ?>
				<div class="bx-macc-panel">
					<div class="bx-macc-inner">
						<?php foreach ( $bx_mkids as $bx_s ) : ?>
						<a href="<?php echo esc_url( $bx_s['url'] ); ?>" data-close class="bx-macc-item"><?php echo esc_html( $bx_s['title'] ); ?></a>
						<?php endforeach; ?>
						<a href="<?php echo esc_url( $bx_l['url'] ); ?>" data-close class="bx-macc-item bx-macc-all">All <?php echo esc_html( strtolower( $bx_l['title'] ) ); ?></a>
					</div>
				</div>
			</div>
				<?php else : ?>
			<a href="<?php echo esc_url( $bx_l['url'] ); ?>"<?php echo ! empty( $bx_l['target'] ) ? ' target="' . esc_attr( $bx_l['target'] ) . '"' : ''; ?> data-close class="py-3 border-b border-line flex items-center justify-between"><?php echo esc_html( $bx_l['title'] ); ?><span class="text-accent"><iconify-icon icon="lucide:arrow-right"></iconify-icon></span></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
		<a href="<?php echo esc_url( $bx_cta_url ); ?>"<?php echo $bx_cta_tgt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_attr above. ?> data-close data-bx-nolead class="group btn-glow-accent mt-auto inline-flex justify-center items-center gap-2 rounded-full px-6 py-4 font-medium">
			<span class="relative z-10 sheen-text-light"><?php echo esc_html( $bx_mobile_cta_label ); ?></span>
			<iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon>
		</a>
	</div>
</div>
