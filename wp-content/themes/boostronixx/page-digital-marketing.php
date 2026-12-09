<?php
/**
 * Template Name: Digital Marketing
 *
 * Digital marketing services page (SERVICE - DM brief, Dec 2026). Copy comes
 * from the page's ACF fields (inc/acf/digital-marketing.php) with the brief's
 * text as defaults; the portfolio, Google reviews and rating line read the
 * home page's fields so they stay in one place. Styles: assets/css/dm.css,
 * behaviour: assets/js/dm.js.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$dm_front    = (int) get_option( 'page_on_front' );
$dm_rating   = bx_home_text( 'reviews_rating', $dm_front );
$dm_reviews  = (int) bx_field( 'reviews_count', $dm_front, bx_home_default( 'reviews_count' ) );
$dm_rv_url   = bx_home_text( 'reviews_profile_url', $dm_front );
$dm_wa_url   = 'https://wa.me/918058212202';
// "35+ businesses grown": the same stat as the home hero (home page fields).
$dm_stat_num = (int) bx_field( 'hero_stat_number', $dm_front, 35 );
$dm_stat_suf = (string) bx_field( 'hero_stat_suffix', $dm_front, '+' );
$dm_stat_lbl = strtolower( (string) bx_field( 'hero_stat_eyebrow', $dm_front, 'Businesses grown' ) );
$dm_link     = static function ( $field, $url, $label ) {
	$l = function_exists( 'get_field' ) ? get_field( $field ) : false;
	return array(
		is_array( $l ) && ! empty( $l['url'] ) ? $l['url'] : $url,
		is_array( $l ) && ! empty( $l['title'] ) ? $l['title'] : $label,
	);
};
list( $dm_cta1_url, $dm_cta1_label ) = $dm_link( 'digital_marketing_hero_cta_primary', '/contact/', 'Plan my growth' );
list( $dm_cta2_url, $dm_cta2_label ) = $dm_link( 'digital_marketing_hero_cta_secondary', '#pricing', 'See plans and prices' );
$dm_channels = bx_digital_marketing_channel_items();
// H1 = text + accent words, title-cased as one heading (so "in" stays lower case).
$dm_h1_a     = trim( (string) bx_field( 'digital_marketing_hero_heading', false, 'Digital Marketing Services ' ) );
$dm_h1_b     = trim( (string) bx_field( 'digital_marketing_hero_heading_accent', false, 'in Jaipur' ) );
$dm_h1_full  = bx_dm_tc( $dm_h1_a . ' ' . $dm_h1_b );
$dm_h1_cut   = mb_strlen( html_entity_decode( $dm_h1_a, ENT_QUOTES, 'UTF-8' ) );
$dm_h1       = array( mb_substr( $dm_h1_full, 0, $dm_h1_cut ), ltrim( mb_substr( $dm_h1_full, $dm_h1_cut ) ) );
$dm_wa_svg   = '<svg class="dm-wa-ic" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.01 3 3.3 8.7 3.3 15.73c0 2.25.59 4.44 1.7 6.37L3.2 28.8l6.88-1.8a12.7 12.7 0 0 0 5.96 1.5h.01c7.03 0 12.74-5.7 12.74-12.73 0-3.4-1.32-6.6-3.73-9A12.66 12.66 0 0 0 16.04 3Zm0 23.35h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-4.08 1.07 1.09-3.98-.25-.41a10.56 10.56 0 0 1-1.62-5.6c0-5.85 4.76-10.6 10.62-10.6 2.84 0 5.5 1.1 7.5 3.11a10.53 10.53 0 0 1 3.1 7.5c0 5.85-4.76 10.62-10.56 10.62Zm5.82-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.56-1.58a9.6 9.6 0 0 1-1.77-2.2c-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.34-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65s1.14 3.08 1.3 3.29c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.46.21 2 .13.61-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>';

// Funnel geometry (viewBox 560 × 330): four stacked layers around x = 170.
$dm_layers = array(
	array( 'yt' => 100, 'yb' => 146, 'wt' => 124, 'wb' => 104 ),
	array( 'yt' => 158, 'yb' => 200, 'wt' => 100, 'wb' => 82 ),
	array( 'yt' => 212, 'yb' => 252, 'wt' => 76, 'wb' => 60 ),
	array( 'yt' => 264, 'yb' => 302, 'wt' => 52, 'wb' => 38 ),
);
$dm_sources = array(
	array( 'x' => 52, 'icon' => 'logos:google-icon', 'name' => 'Search', 'c' => '#4285f4' ),
	array( 'x' => 166, 'icon' => 'logos:google-maps', 'name' => 'Maps', 'c' => '#34a853' ),
	array( 'x' => 280, 'icon' => 'skill-icons:instagram', 'name' => 'Instagram', 'c' => '#e1306c' ),
	array( 'x' => 394, 'icon' => 'logos:facebook', 'name' => 'Facebook', 'c' => '#1877f2' ),
	array( 'x' => 508, 'icon' => 'logos:youtube-icon', 'name' => 'YouTube', 'c' => '#ff0000' ),
);
$dm_stages = array(
	array( 'k' => 'Awareness · Traffic', 'n' => 48, 'suf' => '.2k', 'rate' => '' ),
	array( 'k' => 'Interest · Engaged', 'n' => 12, 'suf' => '.4k', 'rate' => '25.7%' ),
	array( 'k' => 'Intent · Leads', 'n' => 3, 'suf' => '.1k', 'rate' => '25.0%' ),
	array( 'k' => 'Action · Customers', 'n' => 640, 'suf' => '', 'rate' => '20.6%' ),
);
?>

<main id="top" class="dm-page">
      <!-- ===================== HERO ===================== -->
      <section class="dm-hero relative pt-24 sm:pt-28 pb-16 sm:pb-20 grid-lines overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <nav class="reveal flex items-center gap-2 text-xs text-ink-soft mb-6" aria-label="Breadcrumb">
            <a href="/" class="hover:text-accent">Home</a><iconify-icon icon="lucide:chevron-right" class="text-sm"></iconify-icon>
            <a href="/services/" class="hover:text-accent">Services</a><iconify-icon icon="lucide:chevron-right" class="text-sm"></iconify-icon>
            <span class="text-ink font-medium">Digital Marketing</span>
          </nav>
          <div class="grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
            <div class="lg:col-span-6">
              <div class="reveal inline-flex items-center gap-2 rounded-full border border-line bg-paper px-3 py-1.5 text-xs font-medium text-ink-soft mb-5"><iconify-icon icon="lucide:filter" class="text-accent text-sm"></iconify-icon> <?php echo esc_html( bx_field( 'digital_marketing_hero_badge', false, 'Full-funnel growth, measured' ) ); ?></div>
              <h1 class="reveal font-display text-[2.6rem] leading-[1.02] sm:text-6xl xl:text-[4.1rem] tt"><?php echo esc_html( $dm_h1[0] ); ?> <span class="text-accent"><?php echo esc_html( $dm_h1[1] ); ?></span></h1>
              <p class="reveal text-ink-soft mt-5 max-w-xl leading-relaxed" data-delay="1"><?php echo esc_html( bx_field( 'digital_marketing_hero_text', false, 'BoostronixX offers full-funnel digital marketing services in Jaipur, with SEO, Google and Meta ads, social media and landing pages planned together from the first search to a repeat customer. Tell us the result you need most, like more calls, enquiries or online sales, and we plan the channels around it.' ) ); ?></p>
              <div class="reveal dm-ctas flex flex-wrap items-center gap-3 mt-7" data-delay="2">
                <a href="<?php echo esc_url( $dm_cta1_url ); ?>" class="group btn-glow inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><span class="relative z-10 sheen-text"><?php echo esc_html( $dm_cta1_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon></a>
                <a href="<?php echo esc_url( $dm_cta2_url ); ?>" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><iconify-icon icon="lucide:indian-rupee" class="relative z-10 shrink-0"></iconify-icon><span class="relative z-10"><?php echo esc_html( $dm_cta2_label ); ?></span></a>
              </div>
              <div class="dm-proof reveal" data-delay="2">
                <a class="dm-proof-g" href="<?php echo esc_url( $dm_rv_url ); ?>" target="_blank" rel="noopener">
                  <span class="dm-proof-glogo"><iconify-icon icon="logos:google-icon" aria-hidden="true"></iconify-icon></span>
                  <span class="dm-proof-txt"><b><?php echo esc_html( $dm_rating ); ?></b> <span class="dm-proof-stars" aria-hidden="true">★★★★★</span><span class="dm-sr"> out of 5 stars</span> <small><?php echo esc_html( sprintf( 'from %d Google reviews', $dm_reviews ) ); ?></small></span>
                </a>
                <span class="dm-proof-sep" aria-hidden="true"></span>
                <span class="dm-proof-n"><b><span class="count" data-to="<?php echo (int) $dm_stat_num; ?>"><?php echo esc_html( bx_count_text( $dm_stat_num ) ); ?></span><?php echo esc_html( $dm_stat_suf ); ?></b><small><?php echo esc_html( $dm_stat_lbl ); ?></small></span>
              </div>
            </div>

            <!-- example funnel: traffic from five sources becomes customers -->
            <div class="lg:col-span-6 reveal" data-delay="1">
              <figure class="dm-fn">
                <div class="dm-fn-in">
                  <div class="dm-win">
                    <div class="dm-win-bar">
                      <span class="dm-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                      <span class="dm-win-title"><iconify-icon icon="lucide:filter" aria-hidden="true"></iconify-icon>Example funnel</span>
                      <span class="dm-win-range" aria-hidden="true"><iconify-icon icon="lucide:calendar"></iconify-icon>Last 30 days</span>
                    </div>
                    <div class="dm-fn-stage">
                      <ul class="dm-src" aria-hidden="true">
                        <?php foreach ( $dm_sources as $dm_s ) : ?>
                        <li style="left:<?php echo esc_attr( round( $dm_s['x'] / 5.6, 2 ) ); ?>%"><iconify-icon icon="<?php echo esc_attr( $dm_s['icon'] ); ?>"></iconify-icon><span><?php echo esc_html( $dm_s['name'] ); ?></span></li>
                        <?php endforeach; ?>
                      </ul>
                      <svg class="dm-fn-svg" viewBox="0 0 560 330" fill="none" aria-hidden="true">
                        <defs>
                          <?php
                          $dm_tones = array(
                              array( '#ffd3c8', '#ffe9e3', '#fbbcab' ),
                              array( '#ffab95', '#ffcdbf', '#f7917a' ),
                              array( '#fd7f62', '#ffa58f', '#ec6447' ),
                              array( '#fa5539', '#ff8165', '#d93a1b' ),
                          );
                          foreach ( $dm_tones as $dm_ti => $dm_t ) :
                              ?>
                          <linearGradient id="dmL<?php echo (int) $dm_ti; ?>" x1="0" x2="1" y1="0" y2="0"><stop offset="0" stop-color="<?php echo esc_attr( $dm_t[2] ); ?>"/><stop offset=".32" stop-color="<?php echo esc_attr( $dm_t[1] ); ?>"/><stop offset=".58" stop-color="<?php echo esc_attr( $dm_t[0] ); ?>"/><stop offset="1" stop-color="<?php echo esc_attr( $dm_t[2] ); ?>"/></linearGradient>
                          <?php endforeach; ?>
                          <radialGradient id="dmMouth" cx="50%" cy="38%" r="62%"><stop offset="0" stop-color="#7a2414"/><stop offset=".7" stop-color="#c2492f"/><stop offset="1" stop-color="#f3a08c"/></radialGradient>
                          <linearGradient id="dmShine" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".75"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
                          <filter id="dmSoft" x="-20%" y="-20%" width="140%" height="160%"><feGaussianBlur stdDeviation="6"/></filter>
                        </defs>
                        <ellipse cx="170" cy="318" rx="70" ry="7" fill="#0a0a0a" opacity=".12" filter="url(#dmSoft)"/>
                        <?php foreach ( $dm_sources as $dm_si => $dm_s ) : ?>
                        <path id="dmF<?php echo (int) $dm_si; ?>" class="dm-flow" d="M<?php echo (int) $dm_s['x']; ?> 46C<?php echo (int) $dm_s['x']; ?> 74 170 62 170 96"/>
                        <?php endforeach; ?>
                        <?php
                        foreach ( array_reverse( $dm_layers, true ) as $dm_li => $dm_l ) :
                            $dm_cx  = 170;
                            $dm_ryt = round( $dm_l['wt'] * 0.17, 1 );
                            $dm_ryb = round( $dm_l['wb'] * 0.17, 1 );
                            $dm_d   = sprintf(
                                'M%1$s %2$sL%3$s %4$sA%5$s %6$s 0 0 0 %7$s %4$sL%8$s %2$sA%9$s %10$s 0 0 1 %1$s %2$sZ',
                                $dm_cx - $dm_l['wt'],
                                $dm_l['yt'],
                                $dm_cx - $dm_l['wb'],
                                $dm_l['yb'],
                                $dm_l['wb'],
                                $dm_ryb,
                                $dm_cx + $dm_l['wb'],
                                $dm_cx + $dm_l['wt'],
                                $dm_l['wt'],
                                $dm_ryt
                            );
                            ?>
                        <g class="dm-layer" style="--i:<?php echo (int) $dm_li; ?>">
                          <path d="<?php echo esc_attr( $dm_d ); ?>" fill="url(#dmL<?php echo (int) $dm_li; ?>)"/>
                          <path d="M<?php echo esc_attr( ( $dm_cx - $dm_l['wt'] * 0.62 ) . ' ' . ( $dm_l['yt'] + $dm_ryt * 0.9 ) ); ?>L<?php echo esc_attr( ( $dm_cx - $dm_l['wb'] * 0.62 ) . ' ' . ( $dm_l['yb'] + $dm_ryb * 0.75 ) ); ?>" stroke="url(#dmShine)" stroke-width="5" stroke-linecap="round" opacity=".55"/>
                          <ellipse cx="<?php echo (int) $dm_cx; ?>" cy="<?php echo (int) $dm_l['yt']; ?>" rx="<?php echo (int) $dm_l['wt']; ?>" ry="<?php echo esc_attr( $dm_ryt ); ?>" fill="<?php echo 0 === $dm_li ? 'url(#dmMouth)' : esc_attr( $dm_tones[ $dm_li ][1] ); ?>" stroke="#fff" stroke-opacity=".7" stroke-width="1.5"/>
                          <path class="dm-lead" d="M<?php echo (int) ( $dm_cx + ( $dm_l['wt'] + $dm_l['wb'] ) / 2 + 8 ); ?> <?php echo (int) ( ( $dm_l['yt'] + $dm_l['yb'] ) / 2 + 4 ); ?>H316"/>
                          <circle cx="316" cy="<?php echo (int) ( ( $dm_l['yt'] + $dm_l['yb'] ) / 2 + 4 ); ?>" r="3" fill="#fa5539"/>
                        </g>
                        <?php endforeach; ?>
                        <g class="dm-fn-pts">
                          <?php foreach ( $dm_sources as $dm_si => $dm_s ) : ?>
                            <?php for ( $dm_k = 0; $dm_k < 2; $dm_k++ ) : ?>
                          <circle r="4" fill="<?php echo esc_attr( $dm_s['c'] ); ?>"><animateMotion dur="2.6s" begin="-<?php echo esc_attr( round( $dm_si * 0.47 + $dm_k * 1.3, 2 ) ); ?>s" repeatCount="indefinite"><mpath href="#dmF<?php echo (int) $dm_si; ?>"/></animateMotion><animate attributeName="opacity" values="0;1;1;0" keyTimes="0;.12;.82;1" dur="2.6s" begin="-<?php echo esc_attr( round( $dm_si * 0.47 + $dm_k * 1.3, 2 ) ); ?>s" repeatCount="indefinite"/></circle>
                            <?php endfor; ?>
                          <?php endforeach; ?>
                          <?php for ( $dm_k = 0; $dm_k < 3; $dm_k++ ) : ?>
                          <circle cx="170" cy="300" r="3.5" fill="#d93a1b" opacity="0"><animate attributeName="cy" values="300;326" dur="1.5s" begin="-<?php echo esc_attr( $dm_k * 0.5 ); ?>s" repeatCount="indefinite"/><animate attributeName="opacity" values="0;1;0" dur="1.5s" begin="-<?php echo esc_attr( $dm_k * 0.5 ); ?>s" repeatCount="indefinite"/></circle>
                          <?php endfor; ?>
                        </g>
                      </svg>
                      <ol class="dm-fn-lbl">
                        <?php foreach ( $dm_stages as $dm_i => $dm_st ) : ?>
                        <li style="top:<?php echo esc_attr( round( ( ( $dm_layers[ $dm_i ]['yt'] + $dm_layers[ $dm_i ]['yb'] ) / 2 + 4 ) / 3.3, 2 ) ); ?>%">
                          <span class="dm-fn-k"><?php echo esc_html( $dm_st['k'] ); ?></span>
                          <span class="dm-fn-v"><b><span class="count" data-to="<?php echo (int) $dm_st['n']; ?>"><?php echo esc_html( bx_count_text( $dm_st['n'] ) ); ?></span><?php echo esc_html( $dm_st['suf'] ); ?></b><?php if ( $dm_st['rate'] ) : ?><em><iconify-icon icon="lucide:arrow-down-right" aria-hidden="true"></iconify-icon><?php echo esc_html( $dm_st['rate'] ); ?></em><?php endif; ?></span>
                        </li>
                        <?php endforeach; ?>
                      </ol>
                    </div>
                    <div class="dm-fn-foot">
                      <span class="dm-avs" aria-hidden="true"><i style="background:#1a73e8">P</i><i style="background:#188038">A</i><i style="background:#a142f4">R</i><i style="background:#e37400">S</i></span>
                      <span class="dm-fn-cust"><b><span class="count" data-to="640">640</span> new customers</b><small>from 48.2k visits</small></span>
                      <span class="dm-fn-up"><svg viewBox="0 0 64 22" aria-hidden="true"><polyline points="1,19 12,15 22,17 33,10 44,11 54,5 63,2" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg><b>+<span class="count" data-to="128">128</span>%</b><small>vs previous 30 days</small></span>
                    </div>
                  </div>
                  <div class="dm-toast" aria-hidden="true"><span class="dm-toast-ic"><iconify-icon icon="logos:whatsapp-icon"></iconify-icon></span><span class="dm-toast-txt"><b>New enquiry on WhatsApp</b><em>From Google Search · just now</em></span></div>
                </div>
                <figcaption class="dm-fn-cap">Illustrative funnel · awareness → conversion</figcaption>
              </figure>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== SERVICES ===================== -->
      <section id="services" class="dm-svc py-20 sm:py-28 bg-surface border-y border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-12 gap-12 lg:gap-14">
          <div class="lg:col-span-5">
            <div class="dm-svc-side">
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_channels_eyebrow', false, "What's included" ) ); ?></p>
              <h2 class="reveal font-display text-3xl sm:text-[2.6rem] tt leading-[1.08]"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_channels_heading', false, 'Digital marketing services we run for Jaipur businesses' ) ) ); ?></h2>
              <p class="reveal text-ink-soft mt-5 max-w-md leading-relaxed" data-delay="1"><?php echo esc_html( bx_field( 'digital_marketing_channels_text', false, 'Use one service or combine several. When we run more than one, they share one plan and one monthly report, so you can see which channel brought each enquiry.' ) ); ?></p>
              <?php bx_digital_marketing_render_hub( $dm_channels ); ?>
            </div>
          </div>
          <div class="lg:col-span-7">
            <div class="dm-tiles">
              <?php bx_digital_marketing_render_channels( $dm_channels ); ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== HOW IT CONNECTS ===================== -->
      <section id="funnel" class="dm-flow py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-head-c max-w-4xl mb-14">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_flow_eyebrow', false, 'How it connects' ) ); ?></p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_flow_heading', false, 'Full-funnel digital marketing in Jaipur, from first click to loyal customer' ) ) ); ?></h2>
            <p class="reveal dm-intro text-ink-soft mt-5 leading-relaxed" data-delay="1"><?php echo bx_dm_kses( bx_field( 'digital_marketing_flow_intro', false, 'Ads bring enquiries only while you keep paying for them, which is <a href="/blog/why-ads-alone-dont-work-funnel-based-performance-marketing/">why ads alone don’t work</a> for most businesses. Each stage below does a different job, so enquiries keep coming after a campaign ends.' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses. ?></p>
          </div>
          <div class="dm-stages-wrap">
            <div class="dm-track reveal" aria-hidden="true"><i class="dm-track-fill"></i><i class="dm-track-dot"></i></div>
            <ol class="dm-stages">
              <?php bx_digital_marketing_render_flow(); ?>
            </ol>
          </div>
        </div>
      </section>

      <!-- ===================== INDUSTRIES ===================== -->
      <section class="dm-ind py-20 sm:py-28 bg-surface border-y border-line" aria-labelledby="dm-ind-h">
        <div class="dm-ind-bg" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-ind-head dm-head-c">
            <div class="max-w-3xl">
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_industries_eyebrow', false, 'Industries we serve' ) ); ?></p>
              <h2 id="dm-ind-h" class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_industries_heading', false, 'How we adapt digital marketing to your industry' ) ) ); ?></h2>
            </div>
            <p class="reveal text-ink-soft leading-relaxed max-w-2xl" data-delay="1"><?php echo esc_html( bx_field( 'digital_marketing_industries_intro', false, 'The same services work differently for a school, a clinic, a builder and an online store. Pick your industry to see how we plan for it.' ) ); ?></p>
          </div>
          <div class="dm-ind-grid">
            <?php bx_digital_marketing_render_industries(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== CTA BAND ===================== -->
      <?php
      list( $dm_b1_url, $dm_b1_label ) = $dm_link( 'digital_marketing_band_cta_primary', '/contact/', 'Tell us your goal' );
      list( $dm_b2_url, $dm_b2_label ) = $dm_link( 'digital_marketing_band_cta_secondary', $dm_wa_url, 'Chat on WhatsApp' );
      $dm_band_img                       = bx_img_url( 'digital_marketing_band_image', '' );
      ?>
      <section class="dm-band-wrap py-16 sm:py-24" aria-label="Free review">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-band reveal">
            <div class="dm-band-bg" aria-hidden="true"></div>
            <div class="dm-band-copy">
              <p class="dm-band-h"><?php echo esc_html( bx_field( 'digital_marketing_band_heading', false, 'Find out which services to start with' ) ); ?></p>
              <p class="dm-band-t"><?php echo esc_html( bx_field( 'digital_marketing_band_text', false, 'Send us your website and your goal. We review your site, Google Business Profile and ads, then send 2–3 practical fixes and a cost plan. No cost, no obligation.' ) ); ?></p>
              <div class="dm-band-btns">
                <a href="<?php echo esc_url( $dm_b1_url ); ?>" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light"><?php echo esc_html( $dm_b1_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon></a>
                <a href="<?php echo esc_url( $dm_b2_url ); ?>"<?php echo false !== strpos( $dm_b2_url, 'wa.me' ) ? ' target="_blank" rel="noopener"' : ''; ?> class="dm-band-wa inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><?php echo $dm_wa_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php echo esc_html( $dm_b2_label ); ?></span></a>
              </div>
            </div>
            <div class="dm-band-art">
              <?php
              $dm_band_alt = bx_field( 'digital_marketing_band_image_alt', false, 'Laptop showing a website and Google Business Profile review with a short list of fixes' );
              if ( $dm_band_img ) :
                  ?>
              <img src="<?php echo esc_url( $dm_band_img ); ?>" alt="<?php echo esc_attr( $dm_band_alt ); ?>" width="1040" height="693" loading="lazy" decoding="async" />
              <?php else : ?>
              <picture>
                <source type="image/avif" srcset="<?php echo esc_url( BX_URI . '/assets/img/dm-cta-band.avif' ); ?>" />
                <img src="<?php echo esc_url( BX_URI . '/assets/img/dm-cta-band.webp' ); ?>" alt="<?php echo esc_attr( $dm_band_alt ); ?>" width="1040" height="693" loading="lazy" decoding="async" />
              </picture>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== DASHBOARDS ===================== -->
      <section class="dm-dash py-20 sm:py-28 bg-ink text-paper">
        <div class="dm-dash-bg" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-12 gap-14 lg:gap-12 items-center">
          <div class="lg:col-span-7 lg:order-1 order-2 reveal" data-delay="1">
            <div class="dm-dash-stage">
              <figure class="dm-dash-shot" aria-hidden="true">
                <img width="590" height="332" src="<?php echo esc_url( bx_img_url( 'digital_marketing_analytics_image', 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/ga-dashboard.avif' ) ); ?>" alt="" loading="lazy" decoding="async" onerror="this.parentNode.remove()" />
              </figure>
              <?php bx_digital_marketing_render_report_mock(); ?>
            </div>
          </div>
          <div class="lg:col-span-5 lg:order-2 order-1">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_analytics_eyebrow', false, 'No black boxes' ) ); ?></p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-[1.05]"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_analytics_heading', false, 'Dashboards, not vanity metrics' ) ) ); ?></h2>
            <p class="reveal text-paper/70 mt-5 max-w-md leading-relaxed" data-delay="1"><?php echo esc_html( bx_field( 'digital_marketing_analytics_text', false, "You get a live view of what's working: traffic, leads, conversion rate and revenue, with each result traced to the channel that brought it." ) ); ?></p>
            <ul class="dm-dash-pts reveal" data-delay="2">
              <li><iconify-icon icon="lucide:gauge" aria-hidden="true"></iconify-icon><span><b>Live dashboard</b>Open it any day, on any phone</span></li>
              <li><iconify-icon icon="lucide:mail" aria-hidden="true"></iconify-icon><span><b>Monthly report</b>Every result traced to its channel</span></li>
              <li><iconify-icon icon="lucide:users" aria-hidden="true"></iconify-icon><span><b>One named person</b>Runs your account, sends the report</span></li>
            </ul>
          </div>
        </div>
        <div class="dm-pipe-block relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-pipe-head">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-paper/60"><?php echo esc_html( bx_field( 'digital_marketing_report_label', false, 'What your monthly report shows' ) ); ?></p>
            <p class="reveal dm-pipe-note" data-delay="1"><iconify-icon icon="lucide:users" aria-hidden="true"></iconify-icon><?php echo esc_html( bx_field( 'digital_marketing_report_note', false, 'One named person runs your account and sends you this report every month.' ) ); ?></p>
          </div>
          <div class="dm-pipe-wrap">
            <div class="dm-pipe-line reveal" aria-hidden="true"><i></i></div>
            <ol class="dm-pipe">
              <?php bx_digital_marketing_render_report(); ?>
            </ol>
          </div>
        </div>
      </section>

      <!-- ===================== START WITH YOUR GOAL ===================== -->
      <section id="goals" class="py-20 sm:py-28 bg-surface border-y border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-head-c max-w-3xl mb-12"><p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_goals_eyebrow', false, 'Where to start' ) ); ?></p><h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_goals_heading', false, 'Start with your goal, not a package' ) ) ); ?></h2><p class="reveal text-ink-soft mt-5 leading-relaxed" data-delay="1"><?php echo esc_html( bx_field( 'digital_marketing_goals_text', false, "A small business in Jaipur doesn't need eight services in month one. Pick the goal that matters this quarter and start with the two or three services that serve it." ) ); ?></p></div>
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
            <?php bx_digital_marketing_render_goals(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== FIRST 90 DAYS ===================== -->
      <section id="first-90-days" class="dm-90 py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-90-head">
            <div>
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_process_eyebrow', false, 'Our process' ) ); ?></p>
              <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_process_heading', false, 'Strategy first, always' ) ) ); ?></h2>
            </div>
            <div class="dm-90-badge reveal" data-delay="1" aria-hidden="true"><svg viewBox="0 0 120 120"><defs><path id="dm90c" d="M60,60 m-45,0 a45,45 0 1,1 90,0 a45,45 0 1,1 -90,0"/></defs><text><textPath href="#dm90c">DAY 0 → DAY 90 · ONE PLAN · ONE REPORT ·</textPath></text></svg><b>90</b><small>days</small></div>
          </div>
          <div class="dm-90-bar reveal" aria-hidden="true">
            <span class="dm-90-end">Day 0</span>
            <span class="dm-90-track"><i class="dm-90-fill"></i><i class="dm-90-ms" style="left:0%"></i><i class="dm-90-ms" style="left:15.5%"></i><i class="dm-90-ms" style="left:31%"></i><i class="dm-90-ms" style="left:66%"></i><i class="dm-90-ms" style="left:100%"></i><span class="dm-90-now">Day <b>0</b></span></span>
            <span class="dm-90-end">Day 90</span>
          </div>
          <div class="dm-90-grid">
            <?php bx_digital_marketing_render_process(); ?>
          </div>
          <div class="dm-90-note reveal" data-delay="1">
            <span class="dm-90-note-ic"><iconify-icon icon="lucide:pin" aria-hidden="true"></iconify-icon></span>
            <p><span class="dm-90-note-k">Pinned</span><?php echo esc_html( bx_field( 'digital_marketing_process_note', false, 'Run by the BoostronixX growth team — a growth marketing agency in Jaipur with strategy, content, design and analytics in-house, building your full funnel marketing strategy and reporting against real business goals.' ) ); ?></p>
          </div>
        </div>
      </section>

      <!-- ===================== PLANS & PRICING ===================== -->
      <section id="pricing" class="dm-pricing py-20 sm:py-28 bg-surface border-y border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-pricing-head">
            <div class="max-w-3xl">
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_pricing_eyebrow', false, 'Plans & pricing' ) ); ?></p>
              <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_pricing_heading', false, 'What Digital Marketing Services Cost in Jaipur?' ) ) ); ?></h2>
              <p class="reveal dm-intro text-ink-soft mt-5 leading-relaxed" data-delay="1"><?php echo bx_dm_kses( bx_field( 'digital_marketing_pricing_text', false, bx_dm_pricing_intro_default() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bx_dm_kses. ?></p>
            </div>
          </div>
          <?php bx_digital_marketing_render_pricing_table(); ?>
          <p class="reveal dm-pt-note"><iconify-icon icon="lucide:info" aria-hidden="true"></iconify-icon><span><?php echo esc_html( bx_field( 'digital_marketing_pt_note', false, 'Monthly fees. Ad spend is extra, and you pay it to Google or Meta from your own account.' ) ); ?></span></p>
        </div>
      </section>

      <!-- ===================== PORTFOLIO (home page projects) ===================== -->
      <?php
      $dm_wk     = function_exists( 'get_field' ) ? get_field( 'work_button', $dm_front ) : false;
      $dm_wk_url = ( is_array( $dm_wk ) && ! empty( $dm_wk['url'] ) ) ? $dm_wk['url'] : home_url( '/portfolio/' );
      $dm_wk_txt = ( is_array( $dm_wk ) && ! empty( $dm_wk['title'] ) ) ? $dm_wk['title'] : 'View all projects';
      ?>
      <section id="work" class="dm-work py-20 sm:py-28 bg-ink text-paper">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
            <div>
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'work_eyebrow', $dm_front, 'Selected work' ) ); ?></p>
              <h2 class="reveal font-display text-3xl sm:text-5xl tt max-w-xl leading-tight"><?php echo bx_home_heading( bx_field( 'work_heading', $dm_front, 'Our latest projects' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_home_heading(). ?></h2>
            </div>
            <a href="<?php echo esc_url( $dm_wk_url ); ?>" class="reveal group btn-glow-light inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium" data-delay="1"><span class="relative z-10 sheen-text-dark"><?php echo esc_html( $dm_wk_txt ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon></a>
          </div>
          <div class="grid md:grid-cols-2 gap-6">
            <?php bx_home_render_work( $dm_front ); ?>
          </div>
        </div>
      </section>

      <!-- ===================== JAIPUR + AGENCY CHECKLIST ===================== -->
      <section id="jaipur" class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-12 gap-10 items-start">
          <div class="lg:col-span-7">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_local_eyebrow', false, 'Built for Jaipur' ) ); ?></p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_local_heading', false, 'Marketing to Jaipur customers' ) ) ); ?></h2>
            <div class="grid sm:grid-cols-2 gap-3 mt-10">
              <?php bx_digital_marketing_render_local(); ?>
            </div>
          </div>
          <div class="lg:col-span-5">
            <div class="reveal rounded-xl2 bg-ink text-paper p-7 sm:p-8" data-delay="1">
              <p class="text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_checklist_eyebrow', false, 'Before you sign' ) ); ?></p>
              <h3 class="font-display text-2xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_checklist_heading', false, 'Six checks for any agency, us included' ) ) ); ?></h3>
              <ul class="mt-6 space-y-3">
                <?php bx_digital_marketing_render_checklist(); ?>
              </ul>
              <a href="/blog/how-to-choose-digital-marketing-agency-jaipur/" class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-accent"><?php echo esc_html( bx_field( 'digital_marketing_checklist_link_label', false, 'How to choose an agency in Jaipur' ) ); ?> <iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></a>
              <p class="mt-6 pt-6 border-t border-white/10 text-sm text-paper/60"><a href="/portfolio/mount-litera-zee-school/" class="text-paper font-medium hover:text-accent">Mount Litera Zee School, Alwar</a>: <?php echo esc_html( bx_field( 'digital_marketing_proof_text', false, 'Admissions-first website and SEO foundation for a CBSE school.' ) ); ?></p>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== GOOGLE REVIEWS (home page reviews) ===================== -->
      <?php
      $dm_rv_full = (int) floor( (float) $dm_rating );
      $dm_rv_half = ( (float) $dm_rating - $dm_rv_full ) >= 0.25;
      ?>
      <section id="reviews" class="hx-reviews py-20 sm:py-28 bg-ink text-paper">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-end mb-12">
            <div class="lg:col-span-7">
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_home_text( 'reviews_eyebrow', $dm_front ) ); ?></p>
              <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo bx_home_heading( bx_home_text( 'reviews_heading', $dm_front ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_home_heading(). ?></h2>
            </div>
            <div class="reveal lg:col-span-5" data-delay="1">
              <div class="hx-rv-sum">
                <div class="hx-rv-sum-score">
                  <span class="hx-rv-sum-num"><?php echo esc_html( $dm_rating ); ?></span>
                  <span class="hx-rv-sum-meta">
                    <span class="hx-rv-stars" role="img" aria-label="<?php echo esc_attr( $dm_rating ); ?> out of 5 stars">
                      <?php
                      for ( $dm_s = 1; $dm_s <= 5; $dm_s++ ) {
                          if ( $dm_s <= $dm_rv_full ) {
                              echo '<iconify-icon icon="material-symbols:star-rounded"></iconify-icon>';
                          } elseif ( $dm_rv_half && $dm_s === $dm_rv_full + 1 ) {
                              echo '<iconify-icon icon="material-symbols:star-half-rounded"></iconify-icon>';
                          } else {
                              echo '<iconify-icon icon="material-symbols:star-rounded" class="off"></iconify-icon>';
                          }
                      }
                      ?>
                    </span>
                    <span class="hx-rv-sum-count"><?php echo esc_html( sprintf( 'Based on %d Google reviews', $dm_reviews ) ); ?></span>
                  </span>
                </div>
                <div class="hx-rv-sum-actions">
                  <a href="<?php echo esc_url( $dm_rv_url ); ?>" target="_blank" rel="noopener" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"><span class="relative z-10 sheen-text-dark">See all reviews on Google</span><iconify-icon icon="lucide:arrow-up-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
                  <a href="<?php echo esc_url( bx_home_text( 'reviews_write_url', $dm_front ) ); ?>" target="_blank" rel="noopener" class="hx-rv-write inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"><iconify-icon icon="lucide:pen-line" aria-hidden="true"></iconify-icon> Write a review</a>
                </div>
              </div>
            </div>
          </div>
          <div id="tViewport">
            <div id="tTrack">
              <?php bx_home_render_reviews( $dm_front ); ?>
            </div>
          </div>
          <div class="flex items-center justify-between gap-4 mt-8">
            <div id="tDots" class="flex items-center gap-2"></div>
            <div class="flex items-center gap-3">
              <button id="tPrev" type="button" aria-label="Previous reviews" class="hx-rv-arrow grid place-items-center h-12 w-12 rounded-full text-xl"><iconify-icon icon="lucide:arrow-left" aria-hidden="true"></iconify-icon></button>
              <button id="tNext" type="button" aria-label="Next reviews" class="hx-rv-arrow grid place-items-center h-12 w-12 rounded-full text-xl"><iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></button>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== FAQ ===================== -->
      <section class="py-20 sm:py-28 bg-surface border-b border-line">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
          <div class="text-center mb-12"><p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_field( 'digital_marketing_faq_eyebrow', false, 'FAQ' ) ); ?></p><h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_faq_heading', false, 'Digital marketing, answered' ) ) ); ?></h2></div>
          <div class="space-y-3">
            <?php bx_digital_marketing_render_faqs(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== LATEST BLOGS (same cards as the home page) ===================== -->
      <section class="py-20 sm:py-28" aria-labelledby="dm-blog-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
            <div>
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">From the blog</p>
              <h2 id="dm-blog-h" class="reveal font-display text-3xl sm:text-5xl tt max-w-xl leading-tight"><?php echo esc_html( bx_dm_tc( 'Latest digital marketing guides' ) ); ?></h2>
            </div>
            <a href="/blog/" class="reveal text-sm font-medium underline underline-offset-4 decoration-accent decoration-2" data-delay="1">Read the blog <iconify-icon icon="lucide:arrow-right" class="align-middle" aria-hidden="true"></iconify-icon></a>
          </div>
          <div class="grid md:grid-cols-3 gap-6">
            <?php bx_home_render_insights( 'digital-marketing' ); ?>
          </div>
        </div>
      </section>

      <!-- ===================== RELATED + CTA ===================== -->
      <section class="pb-20 sm:pb-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-6"><?php echo esc_html( bx_field( 'digital_marketing_related_eyebrow', false, 'Pairs well with' ) ); ?></p>
          <div class="grid sm:grid-cols-3 gap-4 mb-12">
            <?php bx_digital_marketing_render_related(); ?>
          </div>
          <?php
          list( $dm_cta_btn_url, $dm_cta_btn_label )   = $dm_link( 'digital_marketing_cta_button', '/contact/', 'Plan my growth' );
          list( $dm_cta_btn2_url, $dm_cta_btn2_label ) = $dm_link( 'digital_marketing_cta_button_secondary', '/services/', 'All services' );
          ?>
          <div class="relative rounded-xl2 bg-ink text-paper px-6 sm:px-16 overflow-hidden">
            <div class="absolute inset-0 grid-lines opacity-[0.06]"></div>
            <div class="relative grid gap-12 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-center">
              <div class="relative max-w-2xl py-16">
                <h2 class="font-display text-3xl sm:text-5xl tt leading-[1.04]"><?php echo esc_html( bx_dm_tc( bx_field( 'digital_marketing_cta_heading', false, "Let's build your growth engine" ) ) ); ?></h2>
                <p class="text-paper/70 mt-5 text-lg max-w-xl"><?php echo esc_html( bx_field( 'digital_marketing_cta_text', false, "Book a free strategy call — we'll map your funnel and the channels that will move it fastest." ) ); ?></p>
                <div class="flex flex-wrap items-center gap-3 mt-9">
                  <a href="<?php echo esc_url( $dm_cta_btn_url ); ?>" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light"><?php echo esc_html( $dm_cta_btn_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon></a>
                  <a href="<?php echo esc_url( $dm_cta_btn2_url ); ?>" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><iconify-icon icon="lucide:layout-grid" class="relative z-10 shrink-0"></iconify-icon><span class="relative z-10"><?php echo esc_html( $dm_cta_btn2_label ); ?></span></a>
                </div>
              </div>
              <?php bx_cta_image( 'digital_marketing_cta_image', 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/digital-marketing-cta-image.avif', false, 'BoostronixX digital marketing team in Jaipur', 420, 447 ); ?>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
get_footer();
