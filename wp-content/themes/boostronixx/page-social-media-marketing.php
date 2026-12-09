<?php
/**
 * Template Name: Social Media Marketing
 *
 * Rebuilt from the "smm" tab of the content doc (Dec 2026). Copy, defaults
 * and renderers: inc/acf/social-media-marketing.php; animated pictures:
 * inc/acf/social-media-marketing-visuals.php. Styles: smm.css, behaviour:
 * smm.js (both enqueued for this template only).
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$smm_front    = (int) get_option( 'page_on_front' );
$smm_rating   = bx_home_text( 'reviews_rating', $smm_front );
$smm_reviews  = (int) bx_field( 'reviews_count', $smm_front, bx_home_default( 'reviews_count' ) );
$smm_rv_url   = bx_home_text( 'reviews_profile_url', $smm_front );
$smm_stat_num = (int) bx_field( 'hero_stat_number', $smm_front, 35 );
$smm_stat_suf = (string) bx_field( 'hero_stat_suffix', $smm_front, '+' );
$smm_stat_lbl = strtolower( (string) bx_field( 'hero_stat_eyebrow', $smm_front, 'Businesses grown' ) );
$smm_wa_svg   = '<svg class="hx-wa-ic" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.01 3 3.3 8.7 3.3 15.73c0 2.25.59 4.44 1.7 6.37L3.2 28.8l6.88-1.8a12.7 12.7 0 0 0 5.96 1.5h.01c7.03 0 12.74-5.7 12.74-12.73 0-3.4-1.32-6.6-3.73-9A12.66 12.66 0 0 0 16.04 3Zm0 23.35h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-4.08 1.07 1.09-3.98-.25-.41a10.56 10.56 0 0 1-1.62-5.6c0-5.85 4.76-10.6 10.62-10.6 2.84 0 5.5 1.1 7.5 3.11a10.53 10.53 0 0 1 3.1 7.5c0 5.85-4.76 10.62-10.56 10.62Zm5.82-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.56-1.58a9.6 9.6 0 0 1-1.77-2.2c-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.34-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65s1.14 3.08 1.3 3.29c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.46.21 2 .13.61-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>';

list( $smm_c1_url, $smm_c1_label ) = bx_seo_link( 'smm_hero_cta1', '/contact/', 'Plan my social media' );
list( $smm_c2_url, $smm_c2_label ) = bx_seo_link( 'smm_hero_cta2', 'https://wa.me/918058212202', 'Chat on WhatsApp' );
list( $smm_bd_url, $smm_bd_label ) = bx_seo_link( 'smm_band_button', '/contact/', 'Discuss my social media' );
list( $smm_pr_url, $smm_pr_label ) = bx_seo_link( 'smm_price_button', '/contact/', 'Request a proposal' );
?>

<main id="top" class="smm-page">
      <!-- ===================== 1. HERO ===================== -->
      <section class="smm-hero relative pt-24 sm:pt-28 grid-lines overflow-hidden">
        <span class="orb orb-a" style="width:320px;height:320px;background:#fa5539;top:0;right:-60px" aria-hidden="true"></span>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="smm-hero-grid grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-6">
              <nav class="reveal flex items-center gap-2 text-xs text-ink-soft mb-6" aria-label="Breadcrumb">
                <a href="/" class="hover:text-accent">Home</a>
                <iconify-icon icon="lucide:chevron-right" class="text-sm" aria-hidden="true"></iconify-icon>
                <a href="/services/" class="hover:text-accent">Services</a>
                <iconify-icon icon="lucide:chevron-right" class="text-sm" aria-hidden="true"></iconify-icon>
                <span class="text-ink font-medium">Social Media Marketing</span>
              </nav>
              <p class="reveal smm-hero-eye"><iconify-icon icon="lucide:heart" aria-hidden="true"></iconify-icon><?php echo esc_html( bx_smm_text( 'hero_eyebrow' ) ); ?></p>
              <h1 class="reveal smm-h1 font-display tt"><?php echo esc_html( rtrim( bx_dm_tc( bx_smm_text( 'hero_h1' ) ) ) . ' ' ); ?><span class="text-accent"><?php echo esc_html( bx_dm_tc( bx_smm_text( 'hero_h1_accent' ) ) ); ?></span></h1>
              <p class="reveal text-ink-soft mt-5 max-w-xl leading-relaxed" data-delay="1"><?php echo esc_html( bx_smm_text( 'hero_text' ) ); ?></p>
              <div class="reveal smm-ctas" data-delay="2">
                <a href="<?php echo esc_url( $smm_c1_url ); ?>" class="group btn-glow inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><span class="relative z-10 sheen-text"><?php echo esc_html( $smm_c1_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
                <a href="<?php echo esc_url( $smm_c2_url ); ?>"<?php echo false !== strpos( $smm_c2_url, 'wa.me' ) ? ' target="_blank" rel="noopener"' : ''; ?> class="hx-wa-btn group inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><?php echo $smm_wa_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG copied from the home hero. ?><span class="relative z-10"><?php echo esc_html( $smm_c2_label ); ?></span></a>
              </div>
              <div class="dm-proof reveal" data-delay="3">
                <a class="dm-proof-g" href="<?php echo esc_url( $smm_rv_url ); ?>" target="_blank" rel="noopener">
                  <span class="dm-proof-glogo"><iconify-icon icon="logos:google-icon" aria-hidden="true"></iconify-icon></span>
                  <span class="dm-proof-txt"><b><?php echo esc_html( $smm_rating ); ?></b> <span class="dm-proof-stars" aria-hidden="true">★★★★★</span><span class="sr-only"> out of 5 stars</span> <small><?php echo esc_html( sprintf( 'from %d Google reviews', $smm_reviews ) ); ?></small></span>
                </a>
                <span class="dm-proof-sep" aria-hidden="true"></span>
                <span class="dm-proof-n"><b><span class="count" data-to="<?php echo (int) $smm_stat_num; ?>"><?php echo esc_html( bx_count_text( $smm_stat_num ) ); ?></span><?php echo esc_html( $smm_stat_suf ); ?></b><small><?php echo esc_html( $smm_stat_lbl ); ?></small></span>
              </div>
            </div>
            <div class="lg:col-span-6 reveal" data-delay="1">
              <?php bx_smm_hero_visual(); ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== 2. PLATFORMS ===================== -->
      <section id="platforms" class="smm-plats py-20 sm:py-28 bg-surface border-y border-line" aria-labelledby="smm-plat-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'plat_eyebrow' ), bx_smm_text( 'plat_heading' ), bx_smm_text( 'plat_text' ), 'smm-plat-h', 'smm-head-c max-w-3xl mb-12' ); ?>
          <div class="smm-plat-grid">
            <?php bx_smm_render_platforms(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 3. REELS ===================== -->
      <section id="reels" class="smm-reels py-20 sm:py-28 bg-ink text-paper relative overflow-hidden" aria-labelledby="smm-reels-h">
        <div class="absolute inset-0 grid-lines opacity-[0.06]" aria-hidden="true"></div>
        <span class="smm-reels-glow" aria-hidden="true"></span>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'reels_eyebrow' ), bx_smm_text( 'reels_heading' ), bx_smm_text( 'reels_text' ), 'smm-reels-h', 'smm-head-c max-w-3xl mb-12' ); ?>
          <div class="smm-reel-row" data-reels>
            <?php bx_smm_render_reels(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 4. CHALLENGES ===================== -->
      <section class="smm-chals py-20 sm:py-28" aria-labelledby="smm-chal-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'chal_eyebrow' ), bx_smm_text( 'chal_heading' ), bx_smm_text( 'chal_text' ), 'smm-chal-h', 'smm-head-c max-w-3xl mb-12' ); ?>
          <?php bx_smm_render_challenges(); ?>
        </div>
      </section>

      <!-- ===================== 5. CTA BAND ===================== -->
      <section class="dm-band-wrap smm-band-wrap py-16 sm:py-24" aria-label="Free social media review">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="dm-band smm-band reveal">
            <div class="dm-band-bg" aria-hidden="true"></div>
            <div class="dm-band-copy">
              <p class="dm-band-h"><?php echo esc_html( bx_smm_text( 'band_heading' ) ); ?></p>
              <p class="dm-band-t"><?php echo esc_html( bx_smm_text( 'band_text' ) ); ?></p>
              <div class="dm-band-btns">
                <a href="<?php echo esc_url( $smm_bd_url ); ?>" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light"><?php echo esc_html( $smm_bd_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
              </div>
            </div>
            <div class="dm-band-art smm-band-art">
              <?php
              $smm_band_img = function_exists( 'get_field' ) ? get_field( 'smm_band_image' ) : false;
              $smm_band_alt = 'A phone showing a busy social media feed with likes, comments and new messages';
              if ( is_array( $smm_band_img ) && ! empty( $smm_band_img['url'] ) ) :
                  ?>
              <img src="<?php echo esc_url( $smm_band_img['url'] ); ?>" alt="<?php echo esc_attr( ! empty( $smm_band_img['alt'] ) ? $smm_band_img['alt'] : $smm_band_alt ); ?>" width="1000" height="647" loading="lazy" decoding="async" />
              <?php elseif ( file_exists( BX_DIR . '/assets/img/smm-cta-feed-1000.webp' ) ) : ?>
              <picture>
                <source type="image/avif" srcset="<?php echo esc_url( BX_URI . '/assets/img/smm-cta-feed-560.avif' ); ?> 560w, <?php echo esc_url( BX_URI . '/assets/img/smm-cta-feed-1000.avif' ); ?> 1000w" sizes="(min-width: 1024px) 520px, 90vw" />
                <img src="<?php echo esc_url( BX_URI . '/assets/img/smm-cta-feed-560.webp' ); ?>" srcset="<?php echo esc_url( BX_URI . '/assets/img/smm-cta-feed-560.webp' ); ?> 560w, <?php echo esc_url( BX_URI . '/assets/img/smm-cta-feed-1000.webp' ); ?> 1000w" sizes="(min-width: 1024px) 520px, 90vw" alt="<?php echo esc_attr( $smm_band_alt ); ?>" width="1000" height="647" loading="lazy" decoding="async" />
              </picture>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== 6. WHAT WE CREATE ===================== -->
      <section id="formats" class="smm-create py-20 sm:py-28 bg-surface border-y border-line" aria-labelledby="smm-create-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'create_eyebrow' ), bx_smm_text( 'create_heading' ), bx_smm_text( 'create_text' ), 'smm-create-h', 'smm-head-c max-w-3xl mb-12' ); ?>
          <div class="smm-fmt-grid">
            <?php bx_smm_render_create(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 7. COST ===================== -->
      <section id="pricing" class="dm-pricing smm-pricing py-20 sm:py-28" aria-labelledby="smm-price-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'price_eyebrow' ), bx_smm_text( 'price_heading' ), bx_smm_text( 'price_text' ), 'smm-price-h', 'smm-head-c dm-pricing-head max-w-3xl' ); ?>
          <?php bx_svc_pricing_table( bx_smm_pt_plans(), bx_smm_pt_rows(), 'bx_smm_pt_icon', 'Social media marketing plans compared: what each plan includes' ); ?>
          <div class="reveal smm-price-cta">
            <a href="<?php echo esc_url( $smm_pr_url ); ?>" class="group btn-glow inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text"><?php echo esc_html( $smm_pr_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
          </div>
        </div>
      </section>

      <!-- ===================== 8. OUR WORK ===================== -->
      <section id="work" class="smm-works py-20 sm:py-28 bg-surface border-y border-line" aria-labelledby="smm-work-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'work_eyebrow' ), bx_smm_text( 'work_heading' ), bx_smm_text( 'work_text' ), 'smm-work-h', 'smm-head-c max-w-3xl mb-10' ); ?>
          <div class="smm-work-grid">
            <?php bx_smm_render_work(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 9. BUSINESS IMPACT ===================== -->
      <section id="impact" class="smm-impact py-20 sm:py-28 bg-ink text-paper relative overflow-hidden" aria-labelledby="smm-impact-h">
        <div class="absolute inset-0 grid-lines opacity-[0.06]" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'impact_eyebrow' ), bx_smm_text( 'impact_heading' ), bx_smm_text( 'impact_text' ), 'smm-impact-h', 'smm-head-c max-w-3xl mb-12' ); ?>
          <div class="smm-imp-wrap">
            <span class="smm-imp-line" aria-hidden="true"><i></i></span>
            <ol class="smm-imp-list">
              <?php bx_smm_render_impact(); ?>
            </ol>
          </div>
        </div>
      </section>

      <!-- ===================== 10. INDUSTRIES ===================== -->
      <section class="smm-inds py-20 sm:py-28 bg-surface border-b border-line" aria-labelledby="smm-ind-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'ind_eyebrow' ), bx_smm_text( 'ind_heading' ), bx_smm_text( 'ind_text' ), 'smm-ind-h', 'smm-head-c max-w-4xl mb-12' ); ?>
          <div class="smm-ind-grid">
            <?php bx_smm_render_industries(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 11. OTHER SERVICES ===================== -->
      <section class="smm-rels py-20 sm:py-28" aria-labelledby="smm-rel-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'rel_eyebrow' ), bx_smm_text( 'rel_heading' ), bx_smm_text( 'rel_text' ), 'smm-rel-h', 'smm-head-c max-w-3xl mb-12' ); ?>
          <div class="smm-rel-grid">
            <?php bx_smm_render_related(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 12. WHY BOOSTRONIXX ===================== -->
      <section class="smm-whys py-20 sm:py-28 bg-surface border-y border-line" aria-labelledby="smm-why-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'why_eyebrow' ), bx_smm_text( 'why_heading' ), '', 'smm-why-h', 'smm-head-c max-w-4xl mb-12' ); ?>
          <div class="smm-why-grid">
            <?php bx_smm_render_why(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 13. PROCESS ===================== -->
      <section id="process" class="smm-proc py-20 sm:py-28" aria-labelledby="smm-proc-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <?php bx_smm_head( bx_smm_text( 'proc_eyebrow' ), bx_smm_text( 'proc_heading' ), bx_smm_text( 'proc_text' ), 'smm-proc-h', 'smm-head-c max-w-3xl mb-14' ); ?>
          <div class="smm-steps-wrap">
            <span class="smm-steps-track" aria-hidden="true"><i></i></span>
            <ol class="smm-steps">
              <?php bx_smm_render_process(); ?>
            </ol>
          </div>
        </div>
      </section>

      <!-- ===================== 14. GOOGLE REVIEWS (home page reviews) ===================== -->
      <?php
      $smm_rv_full = (int) floor( (float) $smm_rating );
      $smm_rv_half = ( (float) $smm_rating - $smm_rv_full ) >= 0.25;
      ?>
      <section id="reviews" class="hx-reviews py-20 sm:py-28 bg-ink text-paper">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-end mb-12">
            <div class="lg:col-span-7">
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"><?php echo esc_html( bx_home_text( 'reviews_eyebrow', $smm_front ) ); ?></p>
              <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo bx_home_heading( bx_home_text( 'reviews_heading', $smm_front ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bx_home_heading(). ?></h2>
            </div>
            <div class="reveal lg:col-span-5" data-delay="1">
              <div class="hx-rv-sum">
                <div class="hx-rv-sum-score">
                  <span class="hx-rv-sum-num"><?php echo esc_html( $smm_rating ); ?></span>
                  <span class="hx-rv-sum-meta">
                    <span class="hx-rv-stars" role="img" aria-label="<?php echo esc_attr( $smm_rating ); ?> out of 5 stars">
                      <?php
                      for ( $smm_s = 1; $smm_s <= 5; $smm_s++ ) {
                          if ( $smm_s <= $smm_rv_full ) {
                              echo '<iconify-icon icon="material-symbols:star-rounded"></iconify-icon>';
                          } elseif ( $smm_rv_half && $smm_s === $smm_rv_full + 1 ) {
                              echo '<iconify-icon icon="material-symbols:star-half-rounded"></iconify-icon>';
                          } else {
                              echo '<iconify-icon icon="material-symbols:star-rounded" class="off"></iconify-icon>';
                          }
                      }
                      ?>
                    </span>
                    <span class="hx-rv-sum-count"><?php echo esc_html( sprintf( 'Based on %d Google reviews', $smm_reviews ) ); ?></span>
                  </span>
                </div>
                <div class="hx-rv-sum-actions">
                  <a href="<?php echo esc_url( $smm_rv_url ); ?>" target="_blank" rel="noopener" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"><span class="relative z-10 sheen-text-dark">See all reviews on Google</span><iconify-icon icon="lucide:arrow-up-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
                  <a href="<?php echo esc_url( bx_home_text( 'reviews_write_url', $smm_front ) ); ?>" target="_blank" rel="noopener" class="hx-rv-write inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"><iconify-icon icon="lucide:pen-line" aria-hidden="true"></iconify-icon> Write a review</a>
                </div>
              </div>
            </div>
          </div>
          <div id="tViewport">
            <div id="tTrack">
              <?php bx_home_render_reviews( $smm_front ); ?>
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

      <!-- ===================== 15. FAQ ===================== -->
      <section class="py-20 sm:py-28 bg-surface border-b border-line" aria-labelledby="smm-faq-h">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
          <div class="text-center mb-12">
            <p class="reveal smm-eyebrow">FAQ</p>
            <h2 id="smm-faq-h" class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo esc_html( bx_dm_tc( bx_smm_text( 'faq_heading' ) ) ); ?></h2>
          </div>
          <div class="space-y-3">
            <?php bx_smm_render_faqs(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 16. LATEST SOCIAL MEDIA BLOGS ===================== -->
      <section class="py-20 sm:py-28" aria-labelledby="smm-blog-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
            <div>
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">From the blog</p>
              <h2 id="smm-blog-h" class="reveal font-display text-3xl sm:text-5xl tt max-w-xl leading-tight"><?php echo esc_html( bx_dm_tc( 'Latest social media guides' ) ); ?></h2>
            </div>
            <a href="/blog/" class="reveal text-sm font-medium underline underline-offset-4 decoration-accent decoration-2" data-delay="1">Read the blog <iconify-icon icon="lucide:arrow-right" class="align-middle" aria-hidden="true"></iconify-icon></a>
          </div>
          <div class="grid md:grid-cols-3 gap-6">
            <?php bx_home_render_insights( 'social-media-marketing', array( 'school-admission-marketing-ideas' ) ); ?>
          </div>
        </div>
      </section>

      <!-- ===================== 17. FINAL CTA (unchanged) ===================== -->
      <?php
      $smm_cta_btn        = get_field( 'social_media_marketing_cta_button' );
      $smm_cta_btn_url    = is_array( $smm_cta_btn ) && ! empty( $smm_cta_btn['url'] ) ? $smm_cta_btn['url'] : '/contact/';
      $smm_cta_btn_label  = is_array( $smm_cta_btn ) && ! empty( $smm_cta_btn['title'] ) ? $smm_cta_btn['title'] : 'Grow my socials';
      $smm_cta_btn2       = get_field( 'social_media_marketing_cta_button_secondary' );
      $smm_cta_btn2_url   = is_array( $smm_cta_btn2 ) && ! empty( $smm_cta_btn2['url'] ) ? $smm_cta_btn2['url'] : '/portfolio/';
      $smm_cta_btn2_label = is_array( $smm_cta_btn2 ) && ! empty( $smm_cta_btn2['title'] ) ? $smm_cta_btn2['title'] : 'See our content';
      ?>
      <section class="pb-20 sm:pb-28" aria-labelledby="smm-cta-h">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="relative rounded-xl2 bg-ink text-paper px-6 sm:px-16 overflow-hidden">
            <div class="absolute inset-0 grid-lines opacity-[0.06]" aria-hidden="true"></div>
            <div class="relative grid gap-12 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-center">
              <div class="relative max-w-2xl py-16">
                <h2 id="smm-cta-h" class="font-display text-3xl sm:text-5xl tt leading-[1.04]"><?php echo esc_html( bx_field( 'social_media_marketing_cta_heading', false, 'Make your brand impossible to scroll past' ) ); ?></h2>
                <p class="text-paper/70 mt-5 text-lg max-w-xl"><?php echo esc_html( bx_field( 'social_media_marketing_cta_text', false, "Let's plan a month of content and show you what consistent, on-brand social can do." ) ); ?></p>
                <div class="flex flex-wrap items-center gap-3 mt-9">
                  <a href="<?php echo esc_url( $smm_cta_btn_url ); ?>" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light"><?php echo esc_html( $smm_cta_btn_label ); ?></span><iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon></a>
                  <a href="<?php echo esc_url( $smm_cta_btn2_url ); ?>" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><iconify-icon icon="lucide:images" class="relative z-10" aria-hidden="true"></iconify-icon><span class="relative z-10"><?php echo esc_html( $smm_cta_btn2_label ); ?></span></a>
                </div>
              </div>
              <?php bx_cta_image( 'social_media_marketing_cta_image', 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/social-media-cta-image.avif', false, 'BoostronixX social media marketing team in Jaipur', 420, 447 ); ?>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
get_footer();
