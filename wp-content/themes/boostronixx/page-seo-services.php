<?php
/**
 * Template Name: SEO Services
 *
 * Rebuilt from the "Seo" tab of the content doc (Dec 2026). Copy, defaults
 * and the section renderers: inc/acf/seo-services.php. Styles: seo.css,
 * behaviour: seo.js (both enqueued for this template only).
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$seo_front    = (int) get_option( 'page_on_front' );
$seo_rating   = bx_home_text( 'reviews_rating', $seo_front );
$seo_reviews  = (int) bx_field( 'reviews_count', $seo_front, bx_home_default( 'reviews_count' ) );
$seo_rv_url   = bx_home_text( 'reviews_profile_url', $seo_front );
$seo_stat_num = (int) bx_field( 'hero_stat_number', $seo_front, 35 );
$seo_stat_suf = (string) bx_field( 'hero_stat_suffix', $seo_front, '+' );
$seo_stat_lbl = strtolower( (string) bx_field( 'hero_stat_eyebrow', $seo_front, 'Businesses grown' ) );
$seo_wa_svg   = '<svg class="hx-wa-ic" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.01 3 3.3 8.7 3.3 15.73c0 2.25.59 4.44 1.7 6.37L3.2 28.8l6.88-1.8a12.7 12.7 0 0 0 5.96 1.5h.01c7.03 0 12.74-5.7 12.74-12.73 0-3.4-1.32-6.6-3.73-9A12.66 12.66 0 0 0 16.04 3Zm0 23.35h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-4.08 1.07 1.09-3.98-.25-.41a10.56 10.56 0 0 1-1.62-5.6c0-5.85 4.76-10.6 10.62-10.6 2.84 0 5.5 1.1 7.5 3.11a10.53 10.53 0 0 1 3.1 7.5c0 5.85-4.76 10.62-10.56 10.62Zm5.82-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.56-1.58a9.6 9.6 0 0 1-1.77-2.2c-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.34-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65s1.14 3.08 1.3 3.29c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.46.21 2 .13.61-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>';

list( $seo_c1_url, $seo_c1_label ) = bx_seo_link( 'seo_hero_cta1', '/contact/', 'Get a Free SEO Audit' );
list( $seo_c2_url, $seo_c2_label ) = bx_seo_link( 'seo_hero_cta2', 'https://wa.me/918058212202', 'Chat on WhatsApp' );
list( $seo_bd_url, $seo_bd_label ) = bx_seo_link( 'seo_band_button', '/contact/', 'Talk to our SEO experts' );

// H1 exactly as written in the doc (already in title case), last words orange.
$seo_h1_txt = rtrim( bx_seo_text( 'hero_h1' ) ) . ' ';
$seo_h1_acc = bx_seo_text( 'hero_h1_accent' );
?>

<main id="top" class="seo-page">
      <!-- ===================== 1. HERO ===================== -->
      <section class="seo-hero relative pt-24 sm:pt-28 grid-lines overflow-hidden">
        <span class="orb orb-a" style="width:320px;height:320px;background:#fa5539;top:0;right:-60px" aria-hidden="true"></span>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="seo-hero-grid grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-6">
              <nav class="reveal flex items-center gap-2 text-xs text-ink-soft mb-6" aria-label="Breadcrumb">
                <a href="/" class="hover:text-accent">Home</a>
                <iconify-icon icon="lucide:chevron-right" class="text-sm" aria-hidden="true"></iconify-icon>
                <a href="/services/" class="hover:text-accent">Services</a>
                <iconify-icon icon="lucide:chevron-right" class="text-sm" aria-hidden="true"></iconify-icon>
                <span class="text-ink font-medium">SEO Services</span>
              </nav>
              <p class="reveal seo-hero-eye"><iconify-icon icon="lucide:sparkles" aria-hidden="true"></iconify-icon><?php echo esc_html( bx_seo_text( 'hero_eyebrow' ) ); ?></p>
              <h1 class="reveal seo-h1 font-display tt"><?php echo esc_html( $seo_h1_txt ); ?><span class="text-accent"><?php echo esc_html( $seo_h1_acc ); ?></span></h1>
              <p class="reveal text-ink-soft mt-5 max-w-xl leading-relaxed" data-delay="1"><?php echo esc_html( bx_seo_text( 'hero_text' ) ); ?></p>
              <div class="reveal seo-ctas" data-delay="2">
                <a href="<?php echo esc_url( $seo_c1_url ); ?>" class="group btn-glow inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><span class="relative z-10 sheen-text"><?php echo esc_html( $seo_c1_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
                <a href="<?php echo esc_url( $seo_c2_url ); ?>"<?php echo false !== strpos( $seo_c2_url, 'wa.me' ) ? ' target="_blank" rel="noopener"' : ''; ?> class="hx-wa-btn group inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><?php echo $seo_wa_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG (same as the home hero). ?><span class="relative z-10"><?php echo esc_html( $seo_c2_label ); ?></span></a>
              </div>
              <div class="dm-proof reveal" data-delay="3">
                <a class="dm-proof-g" href="<?php echo esc_url( $seo_rv_url ); ?>" target="_blank" rel="noopener">
                  <span class="dm-proof-glogo"><iconify-icon icon="logos:google-icon" aria-hidden="true"></iconify-icon></span>
                  <span class="dm-proof-txt"><b><?php echo esc_html( $seo_rating ); ?></b> <span class="dm-proof-stars" aria-hidden="true">★★★★★</span><span class="sr-only"> out of 5 stars</span> <small><?php echo esc_html( sprintf( 'from %d Google reviews', $seo_reviews ) ); ?></small></span>
                </a>
                <span class="dm-proof-sep" aria-hidden="true"></span>
                <span class="dm-proof-n"><b><span class="count" data-to="<?php echo (int) $seo_stat_num; ?>"><?php echo esc_html( bx_count_text( $seo_stat_num ) ); ?></span><?php echo esc_html( $seo_stat_suf ); ?></b><small><?php echo esc_html( $seo_stat_lbl ); ?></small></span>
              </div>
            </div>
            <div class="lg:col-span-6 reveal" data-delay="1">
              <?php bx_seo_hero_visual(); ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== 2. WHAT'S INCLUDED ===================== -->
      <section id="services" class="seo-inc py-20 sm:py-28 bg-surface border-y border-line" aria-labelledby="seo-inc-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_seo_head( bx_seo_text( 'inc_eyebrow' ), bx_seo_text( 'inc_heading' ), bx_seo_text( 'inc_text' ), 'seo-inc-h', 'dm-head-c max-w-3xl mb-8' ); ?>
          <?php bx_seo_render_included(); ?>
        </div>
      </section>

      <!-- ===================== 3. AI SEO, AEO AND GEO ===================== -->
      <section id="aeo-geo" class="seo-ai py-20 sm:py-28 bg-ink text-paper relative overflow-hidden" aria-labelledby="seo-ai-h">
        <div class="absolute inset-0 grid-lines opacity-[0.06]" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_seo_head( bx_seo_text( 'ai_eyebrow' ), bx_seo_text( 'ai_heading' ), bx_seo_text( 'ai_text' ), 'seo-ai-h', 'dm-head-c max-w-4xl mb-12' ); ?>
          <?php bx_seo_render_ai_table(); ?>
        </div>
      </section>

      <!-- ===================== 4. CTA BAND ===================== -->
      <section class="dm-band-wrap seo-band-wrap py-16 sm:py-24" aria-label="Free SEO check">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-band seo-band reveal">
            <div class="dm-band-bg" aria-hidden="true"></div>
            <div class="dm-band-copy">
              <p class="dm-band-h"><?php echo esc_html( bx_seo_text( 'band_heading' ) ); ?></p>
              <p class="dm-band-t"><?php echo esc_html( bx_seo_text( 'band_text' ) ); ?></p>
              <div class="dm-band-btns">
                <a href="<?php echo esc_url( $seo_bd_url ); ?>" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light"><?php echo esc_html( $seo_bd_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
              </div>
            </div>
            <div class="dm-band-art seo-band-art">
              <?php
              $seo_band_img = function_exists( 'get_field' ) ? get_field( 'seo_band_image' ) : false;
              $seo_band_alt = 'Laptop showing an SEO audit: a site health score, issues turning into fixes and rising organic traffic';
              if ( is_array( $seo_band_img ) && ! empty( $seo_band_img['url'] ) ) :
                  ?>
              <img src="<?php echo esc_url( $seo_band_img['url'] ); ?>" alt="<?php echo esc_attr( ! empty( $seo_band_img['alt'] ) ? $seo_band_img['alt'] : $seo_band_alt ); ?>" width="1000" height="647" loading="lazy" decoding="async" />
              <?php else : ?>
              <picture>
                <source type="image/avif" srcset="<?php echo esc_url( BX_URI . '/assets/img/seo-cta-audit-560.avif' ); ?> 560w, <?php echo esc_url( BX_URI . '/assets/img/seo-cta-audit-1000.avif' ); ?> 1000w" sizes="(min-width: 1024px) 520px, 90vw" />
                <img src="<?php echo esc_url( BX_URI . '/assets/img/seo-cta-audit-560.webp' ); ?>" srcset="<?php echo esc_url( BX_URI . '/assets/img/seo-cta-audit-560.webp' ); ?> 560w, <?php echo esc_url( BX_URI . '/assets/img/seo-cta-audit-1000.webp' ); ?> 1000w" sizes="(min-width: 1024px) 520px, 90vw" alt="<?php echo esc_attr( $seo_band_alt ); ?>" width="1000" height="647" loading="lazy" decoding="async" />
              </picture>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== 5. PROCESS ===================== -->
      <section id="process" class="seo-proc py-20 sm:py-28 bg-surface border-y border-line" aria-labelledby="seo-proc-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_seo_head( bx_seo_text( 'proc_eyebrow' ), bx_seo_text( 'proc_heading' ), bx_seo_text( 'proc_text' ), 'seo-proc-h', 'dm-head-c max-w-3xl mb-14' ); ?>
          <div class="seo-steps-wrap">
            <div class="seo-steps-track" aria-hidden="true"><i></i></div>
            <ol class="seo-steps">
              <?php bx_seo_render_process(); ?>
            </ol>
          </div>
        </div>
      </section>

      <!-- ===================== 6. CASE STUDY ===================== -->
      <section id="results" class="seo-case py-20 sm:py-28" aria-labelledby="seo-case-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_seo_head( bx_seo_text( 'case_eyebrow' ), bx_seo_text( 'case_heading' ), bx_seo_text( 'case_text' ), 'seo-case-h', 'dm-head-c max-w-3xl mb-8' ); ?>
          <?php bx_seo_render_case(); ?>
        </div>
      </section>

      <!-- ===================== 7. RESULTS TIMELINE ===================== -->
      <section class="seo-time py-20 sm:py-28 bg-ink text-paper relative overflow-hidden" aria-labelledby="seo-time-h">
        <div class="absolute inset-0 grid-lines opacity-[0.06]" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <h2 id="seo-time-h" class="reveal font-display text-3xl sm:text-5xl tt leading-tight text-center max-w-4xl mx-auto"><?php echo esc_html( bx_dm_tc( bx_seo_text( 'time_heading' ) ) ); ?></h2>
          <?php bx_seo_render_gantt(); ?>
          <ol class="seo-tls">
            <?php bx_seo_render_timeline(); ?>
          </ol>
          <?php bx_seo_render_report_strip(); ?>
          <p class="reveal seo-time-note"><iconify-icon icon="lucide:info" aria-hidden="true"></iconify-icon><?php echo esc_html( bx_seo_text( 'time_note' ) ); ?></p>
        </div>
      </section>

      <!-- ===================== 8. INDUSTRIES ===================== -->
      <section class="seo-inds py-20 sm:py-28 bg-surface border-b border-line" aria-labelledby="seo-ind-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_seo_head( bx_seo_text( 'ind_eyebrow' ), bx_seo_text( 'ind_heading' ), bx_seo_text( 'ind_text' ), 'seo-ind-h', 'dm-head-c max-w-4xl mb-12' ); ?>
          <div class="seo-ind-grid">
            <?php bx_seo_render_industries(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 9. WHY BOOSTRONIXX ===================== -->
      <section class="seo-whys py-20 sm:py-28" aria-labelledby="seo-why-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_seo_head( bx_seo_text( 'why_eyebrow' ), bx_seo_text( 'why_heading' ), bx_seo_text( 'why_text' ), 'seo-why-h', 'dm-head-c max-w-3xl mb-12' ); ?>
          <div class="seo-why-grid">
            <?php bx_seo_render_why(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 10. PRICING ===================== -->
      <section id="pricing" class="dm-pricing seo-pricing py-20 sm:py-28 bg-surface border-y border-line" aria-labelledby="seo-price-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_seo_head( bx_seo_text( 'price_eyebrow' ), bx_seo_text( 'price_heading' ), bx_seo_text( 'price_text' ), 'seo-price-h', 'dm-pricing-head dm-head-c max-w-3xl' ); ?>
          <?php bx_svc_pricing_table( bx_seo_pt_plans(), bx_seo_pt_rows(), 'bx_seo_pt_icon', 'SEO plans compared: what each plan includes' ); ?>
          <p class="reveal dm-pt-note"><iconify-icon icon="lucide:info" aria-hidden="true"></iconify-icon><span><?php echo esc_html( bx_seo_text( 'pt_note' ) ); ?></span></p>
        </div>
      </section>

      <!-- ===================== 11. RELATED SERVICES ===================== -->
      <section class="seo-rels py-20 sm:py-28" aria-labelledby="seo-rel-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_seo_head( bx_seo_text( 'rel_eyebrow' ), bx_seo_text( 'rel_heading' ), bx_seo_text( 'rel_text' ), 'seo-rel-h', 'dm-head-c max-w-3xl mb-12' ); ?>
          <div class="seo-rel-grid">
            <?php bx_seo_render_related(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 12. CTA (moved up from the bottom) ===================== -->
      <?php list( $seo_cta_url, $seo_cta_label ) = bx_seo_link( 'seo_services_cta_button', '/contact/', 'Get my SEO proposal' ); ?>
      <section class="seo-cta-wrap pb-20 sm:pb-28" aria-labelledby="seo-cta-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="relative rounded-xl2 bg-ink text-paper px-6 sm:px-16 overflow-hidden">
            <div class="absolute inset-0 grid-lines opacity-[0.06]" aria-hidden="true"></div>
            <div class="relative grid gap-12 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-center">
              <div class="relative max-w-2xl py-16">
                <h2 id="seo-cta-h" class="font-display text-3xl sm:text-5xl tt leading-[1.04]"><?php echo esc_html( bx_field( 'seo_services_cta_heading', false, 'Ready to rank on page one?' ) ); ?></h2>
                <p class="text-paper/70 mt-5 text-lg max-w-xl"><?php echo esc_html( bx_field( 'seo_services_cta_text', false, "Tell us about your site and we'll come back with a clear SEO proposal — the quick wins, the plan, and what it costs." ) ); ?></p>
                <div class="flex flex-wrap items-center gap-3 mt-9">
                  <a href="<?php echo esc_url( $seo_cta_url ); ?>" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light"><?php echo esc_html( $seo_cta_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
                  <a href="<?php echo esc_url( bx_field( 'seo_services_cta_phone_href', false, 'tel:+918058212202' ) ); ?>" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><iconify-icon icon="lucide:phone" class="relative z-10 shrink-0" aria-hidden="true"></iconify-icon><span class="relative z-10"><?php echo esc_html( bx_field( 'seo_services_cta_phone', false, '+91 80582 12202' ) ); ?></span></a>
                </div>
              </div>
              <?php bx_cta_image( 'seo_services_cta_image', '', false, 'SEO expert reviewing rankings growth on a tablet', 420, 447 ); ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== 13. GOOGLE REVIEWS (home page reviews) ===================== -->
      <?php
      $seo_rv_full = (int) floor( (float) $seo_rating );
      $seo_rv_half = ( (float) $seo_rating - $seo_rv_full ) >= 0.25;
      ?>
      <section id="reviews" class="hx-reviews py-20 sm:py-28 bg-ink text-paper">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-end mb-12">
            <div class="lg:col-span-7">
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_home_text( 'reviews_eyebrow', $seo_front ) ); ?></p>
              <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo bx_home_heading( bx_home_text( 'reviews_heading', $seo_front ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_home_heading(). ?></h2>
            </div>
            <div class="reveal lg:col-span-5" data-delay="1">
              <div class="hx-rv-sum">
                <div class="hx-rv-sum-score">
                  <span class="hx-rv-sum-num"><?php echo esc_html( $seo_rating ); ?></span>
                  <span class="hx-rv-sum-meta">
                    <span class="hx-rv-stars" role="img" aria-label="<?php echo esc_attr( $seo_rating ); ?> out of 5 stars">
                      <?php
                      for ( $seo_s = 1; $seo_s <= 5; $seo_s++ ) {
                          if ( $seo_s <= $seo_rv_full ) {
                              echo '<iconify-icon icon="material-symbols:star-rounded"></iconify-icon>';
                          } elseif ( $seo_rv_half && $seo_s === $seo_rv_full + 1 ) {
                              echo '<iconify-icon icon="material-symbols:star-half-rounded"></iconify-icon>';
                          } else {
                              echo '<iconify-icon icon="material-symbols:star-rounded" class="off"></iconify-icon>';
                          }
                      }
                      ?>
                    </span>
                    <span class="hx-rv-sum-count"><?php echo esc_html( sprintf( 'Based on %d Google reviews', $seo_reviews ) ); ?></span>
                  </span>
                </div>
                <div class="hx-rv-sum-actions">
                  <a href="<?php echo esc_url( $seo_rv_url ); ?>" target="_blank" rel="noopener" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"><span class="relative z-10 sheen-text-dark">See all reviews on Google</span><iconify-icon icon="lucide:arrow-up-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
                  <a href="<?php echo esc_url( bx_home_text( 'reviews_write_url', $seo_front ) ); ?>" target="_blank" rel="noopener" class="hx-rv-write inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"><iconify-icon icon="lucide:pen-line" aria-hidden="true"></iconify-icon> Write a review</a>
                </div>
              </div>
            </div>
          </div>
          <div id="tViewport">
            <div id="tTrack">
              <?php bx_home_render_reviews( $seo_front ); ?>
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

      <?php get_template_part( 'template-parts/service-guide' ); ?>

      <!-- ===================== 14. FAQ ===================== -->
      <section class="py-20 sm:py-28 bg-surface border-b border-line" aria-labelledby="seo-faq-h">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
          <div class="text-center mb-12">
            <p class="reveal seo-eyebrow"><?php echo esc_html( bx_seo_text( 'faq_eyebrow' ) ); ?></p>
            <h2 id="seo-faq-h" class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_seo_text( 'faq_heading' ) ) ); ?></h2>
          </div>
          <div class="space-y-3">
            <?php bx_seo_render_faqs(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 15. LATEST SEO BLOGS (same cards as the home page) ===================== -->
      <section class="py-20 sm:py-28" aria-labelledby="seo-blog-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
            <div>
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">From the blog</p>
              <h2 id="seo-blog-h" class="reveal font-display text-3xl sm:text-5xl tt max-w-xl leading-tight"><?php echo esc_html( bx_dm_tc( 'Latest SEO guides' ) ); ?></h2>
            </div>
            <a href="/blog/" class="reveal text-sm font-medium underline underline-offset-4 decoration-accent decoration-2" data-delay="1">Read the blog <iconify-icon icon="lucide:arrow-right" class="align-middle" aria-hidden="true"></iconify-icon></a>
          </div>
          <div class="grid md:grid-cols-3 gap-6">
            <?php bx_home_render_insights( 'seo' ); ?>
          </div>
        </div>
      </section>
    </main>

<?php
get_footer();
