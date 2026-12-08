<?php
/**
 * Front page (home) template.
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="top">
      <!-- ===================== HERO ===================== -->
      <?php
      $bx_hero_words = array_map( 'bx_home_title_case', bx_lines( bx_home_text( 'hero_rotating_words' ) ) );
      // Start on the longest word: later (shorter) words never repaint a larger
      // text box, so the hero line can't become a late LCP candidate.
      $bx_hero_first = '';
      foreach ( $bx_hero_words as $bx_w ) {
          if ( strlen( $bx_w ) > strlen( $bx_hero_first ) ) {
              $bx_hero_first = $bx_w;
          }
      }
      $bx_cta1      = bx_home_link( 'hero_cta_primary' );
      $bx_cta2      = bx_home_link( 'hero_cta_secondary' );
      $bx_cta2_wa   = false !== strpos( $bx_cta2['url'], 'wa.me' ) || false !== strpos( $bx_cta2['url'], 'whatsapp' );
      $bx_stat_num  = (int) bx_field( 'hero_stat_number', false, 35 );
      $bx_stat_suf  = bx_field( 'hero_stat_suffix', false, '+' );
      $bx_stat_lbl  = strtolower( bx_field( 'hero_stat_eyebrow', false, 'Businesses grown' ) );
      $bx_rv_rating = bx_home_text( 'reviews_rating' );
      $bx_rv_count  = (int) bx_field( 'reviews_count', false, bx_home_default( 'reviews_count' ) );
      $bx_clients   = bx_home_hero_clients();
      $bx_first     = $bx_clients[0];
      $bx_g_svg     = '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>';
      ?>
      <section id="hero" class="hx-hero relative overflow-hidden">
        <h1 class="hx-sr"><?php echo esc_html( bx_home_text( 'hero_h1' ) ); ?></h1>
        <div class="hx-hero-bg" aria-hidden="true"><span class="hx-glow hx-glow-a"></span><span class="hx-glow hx-glow-b"></span><span class="hx-hero-grid-bg"></span></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="hx-hero-layout">
            <!-- copy -->
            <div class="hx-hero-copy">

              <div class="hx-display font-display tt">
                <?php echo bx_home_heading( bx_home_text( 'hero_heading' ) ); ?><br />
                <span class="hx-rot"><span id="rotator" class="text-accent" data-words="<?php echo esc_attr( implode( '|', $bx_hero_words ) ); ?>"><?php echo esc_html( $bx_hero_first ); ?></span><svg class="hx-rot-line" viewBox="0 0 300 18" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M3 12C48 5 96 3 150 6s98 7 147 2" stroke="#fa5539" stroke-width="5" stroke-linecap="round"/></svg></span><span class="caret" aria-hidden="true"></span>
              </div>

              <p class="hx-lead"><?php echo esc_html( bx_home_text( 'hero_subheading' ) ); ?></p>

              <div class="hx-ctas">
                <a href="<?php echo esc_url( $bx_cta1['url'] ); ?>"<?php echo '_blank' === $bx_cta1['target'] ? ' target="_blank" rel="noopener"' : ''; ?> class="group btn-glow inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium">
                  <span class="relative z-10 sheen-text"><?php echo esc_html( $bx_cta1['title'] ); ?></span>
                  <iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon>
                </a>
                <a href="<?php echo esc_url( $bx_cta2['url'] ); ?>"<?php echo '_blank' === $bx_cta2['target'] ? ' target="_blank" rel="noopener"' : ''; ?> class="hx-wa-btn group inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium">
                  <?php if ( $bx_cta2_wa ) : ?>
                  <svg class="hx-wa-ic" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.01 3 3.3 8.7 3.3 15.73c0 2.25.59 4.44 1.7 6.37L3.2 28.8l6.88-1.8a12.7 12.7 0 0 0 5.96 1.5h.01c7.03 0 12.74-5.7 12.74-12.73 0-3.4-1.32-6.6-3.73-9A12.66 12.66 0 0 0 16.04 3Zm0 23.35h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-4.08 1.07 1.09-3.98-.25-.41a10.56 10.56 0 0 1-1.62-5.6c0-5.85 4.76-10.6 10.62-10.6 2.84 0 5.5 1.1 7.5 3.11a10.53 10.53 0 0 1 3.1 7.5c0 5.85-4.76 10.62-10.56 10.62Zm5.82-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.56-1.58a9.6 9.6 0 0 1-1.77-2.2c-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.34-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65s1.14 3.08 1.3 3.29c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.46.21 2 .13.61-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>
                  <?php else : ?>
                  <iconify-icon icon="lucide:eye" class="shrink-0" aria-hidden="true"></iconify-icon>
                  <?php endif; ?>
                  <span><?php echo esc_html( $bx_cta2['title'] ); ?></span>
                </a>
              </div>

              <div class="hx-proof">
                <a class="hx-proof-g" href="<?php echo esc_url( bx_home_text( 'reviews_profile_url' ) ); ?>" target="_blank" rel="noopener">
                  <span class="hx-proof-glogo"><?php echo $bx_g_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
                  <span class="hx-proof-txt"><b><?php echo esc_html( $bx_rv_rating ); ?></b> <span class="hx-proof-stars" aria-hidden="true">★★★★★</span><br /><small><?php echo esc_html( sprintf( '%d Google reviews', $bx_rv_count ) ); ?></small></span>
                </a>
                <span class="hx-proof-sep" aria-hidden="true"></span>
                <span class="hx-proof-n">
                  <b><span class="count" data-to="<?php echo (int) $bx_stat_num; ?>"><?php echo esc_html( bx_count_text( $bx_stat_num ) ); ?></span><?php echo esc_html( $bx_stat_suf ); ?></b>
                  <small><?php echo esc_html( $bx_stat_lbl ); ?></small>
                </span>
              </div>
            </div>

            <!-- stage: live search + Instagram (illustrative, real clients) -->
            <div class="hx-stage" id="hxStage" role="group" aria-label="Live example: Google search and Instagram ads for our clients">
              <div class="hx-stage-inner">
              <script type="application/json" id="hxHeroData"><?php echo wp_json_encode( $bx_clients ); ?></script>

              <!-- browser: Google search -->
              <div class="hx-browser">
                <div class="hx-chrome">
                  <span class="hx-dots"><i></i><i></i><i></i></span>
                  <span class="hx-tab"><span class="hx-tab-g"><?php echo $bx_g_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span id="hxTabTitle"><?php echo esc_html( $bx_first['kw'] ); ?> - Google Search</span></span>
                </div>
                <div class="hx-addr"><svg viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M8 1a3 3 0 0 0-3 3v2H4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1h-1V4a3 3 0 0 0-3-3Zm-2 3a2 2 0 1 1 4 0v2H6V4Z"/></svg><span>google.com/search</span></div>
                <div class="hx-gpage">
                  <div class="hx-gbar">
                    <span class="hx-gword"><b style="color:#4285f4">G</b><b style="color:#ea4335">o</b><b style="color:#fbbc05">o</b><b style="color:#4285f4">g</b><b style="color:#34a853">l</b><b style="color:#ea4335">e</b></span>
                    <span class="hx-gsearch"><span id="hxQuery"><?php echo esc_html( $bx_first['kw'] ); ?></span><i class="hx-qcaret"></i><svg class="hx-gmic" viewBox="0 0 24 24"><path fill="#4285f4" d="M12 15a3 3 0 0 0 3-3V6a3 3 0 1 0-6 0v6a3 3 0 0 0 3 3Z"/><path fill="#34a853" d="M17 12a5 5 0 0 1-10 0H5a7 7 0 0 0 6 6.92V21h2v-2.08A7 7 0 0 0 19 12h-2Z"/></svg><svg class="hx-glens" viewBox="0 0 24 24"><path fill="none" stroke="#4285f4" stroke-width="2.2" d="M10.5 18a7.5 7.5 0 1 1 5.3-2.2L21 21"/></svg></span>
                  </div>
                  <div class="hx-gtabs" role="tablist" aria-label="Search result views"><button type="button" role="tab" aria-selected="false" data-tab="overview"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l1.9 5.6L19.5 9.5l-5.6 1.9L12 17l-1.9-5.6L4.5 9.5l5.6-1.9L12 2Z" fill="currentColor"/></svg>Overview</button><button type="button" role="tab" aria-selected="true" data-tab="all" class="on">All</button><button type="button" role="tab" aria-selected="false" data-tab="maps">Maps</button><button type="button" role="tab" aria-selected="false" data-tab="images">Images</button><button type="button" role="tab" aria-selected="false" data-tab="news">News</button></div>
                  <div class="hx-gpanels">
                  <div class="hx-gpanel is-on" data-panel="all">
                  <p class="hx-gmeta" id="hxMeta">Results near Jaipur, Rajasthan</p>
                  <div class="hx-serp" id="hxSerp">
                    <div class="hx-res hx-ghost" data-slot="1"><span class="hx-sk hx-sk-a"></span><span class="hx-sk hx-sk-t"></span><span class="hx-sk hx-sk-l"></span><span class="hx-sk hx-sk-s"></span></div>
                    <div class="hx-res hx-ghost" data-slot="2"><span class="hx-sk hx-sk-a"></span><span class="hx-sk hx-sk-t"></span><span class="hx-sk hx-sk-l"></span><span class="hx-sk hx-sk-s"></span></div>
                    <div class="hx-res hx-client is-top" data-slot="0">
                      <div class="hx-res-site"><img id="hxFav" src="<?php echo esc_url( $bx_first['logo'] ); ?>" width="26" height="26" alt="" /><span><b id="hxSite"><?php echo esc_html( $bx_first['name'] ); ?></b><em id="hxCrumb">https://www.<?php echo esc_html( $bx_first['domain'] ); ?></em></span></div>
                      <p class="hx-res-title" id="hxTitle"><?php echo esc_html( $bx_first['title'] ); ?></p>
                      <p class="hx-res-snip" id="hxSnip"><?php echo esc_html( $bx_first['snippet'] ); ?></p>
                      <span class="hx-rank" id="hxRank">#<b>1</b></span>
                    </div>
                  </div>
                  </div>
                  <div class="hx-gpanel" data-panel="overview">
                    <div class="hx-ov">
                      <p class="hx-ov-head"><svg viewBox="0 0 24 24" aria-hidden="true"><defs><linearGradient id="hxOvG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4285f4"/><stop offset=".5" stop-color="#a142f4"/><stop offset="1" stop-color="#ea4335"/></linearGradient></defs><path d="M12 2l1.9 5.6L19.5 9.5l-5.6 1.9L12 17l-1.9-5.6L4.5 9.5l5.6-1.9L12 2Z" fill="url(#hxOvG)"/></svg>AI Overview</p>
                      <p class="hx-ov-txt"><span id="hxOvTxt"><?php echo esc_html( $bx_first['snippet'] ); ?></span> <span class="hx-ov-cite">1</span></p>
                      <span class="hx-ov-l"></span><span class="hx-ov-l w80"></span><span class="hx-ov-l w55"></span>
                      <div class="hx-ov-src"><img id="hxOvFav" src="<?php echo esc_url( $bx_first['logo'] ); ?>" width="22" height="22" alt="" /><span><b id="hxOvName"><?php echo esc_html( $bx_first['name'] ); ?></b><em id="hxOvDom"><?php echo esc_html( $bx_first['domain'] ); ?></em></span><i>Cited</i></div>
                    </div>
                  </div>
                  <div class="hx-gpanel" data-panel="maps">
                    <div class="hx-gmap"><svg viewBox="0 0 400 150" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="400" height="150" fill="#eef1f4"/><rect x="250" y="12" width="110" height="52" rx="8" fill="#d8ebd2"/><rect x="30" y="92" width="80" height="44" rx="6" fill="#e3e6ea"/><rect x="290" y="96" width="90" height="40" rx="6" fill="#e3e6ea"/><path d="M-10 78H410M170-10V160M-10 20 230 150M300-10 260 160" stroke="#fff" stroke-width="12"/><path d="M-10 78H410M170-10V160" stroke="#f8d27a" stroke-width="3"/></svg><span class="hx-gpin p1"></span><span class="hx-gpin p2"></span><span class="hx-gpin main"><img id="hxMapFav" src="<?php echo esc_url( $bx_first['logo'] ); ?>" width="20" height="20" alt="" /></span></div>
                    <div class="hx-gmapcard"><b id="hxMapName"><?php echo esc_html( $bx_first['name'] ); ?></b><em id="hxMapTag"><?php echo esc_html( $bx_first['tag'] . ( $bx_first['city'] ? ' · ' . $bx_first['city'] : '' ) ); ?></em><span class="hx-gmapbtns"><span>Directions</span><span>Call</span><span>Website</span></span></div>
                  </div>
                  <div class="hx-gpanel" data-panel="images"><div class="hx-gimgs" id="hxImgs"></div></div>
                  <div class="hx-gpanel" data-panel="news"><div class="hx-gnews" id="hxNews"></div></div>
                  </div>
                </div>
              </div>

              <!-- phone: Instagram -->
              <div class="hx-phone">
                <span class="hx-btn hx-btn-a"></span><span class="hx-btn hx-btn-b"></span><span class="hx-btn hx-btn-c"></span>
                <div class="hx-screen">
                  <div class="hx-status"><span class="hx-time">9:41</span><span class="hx-island"></span><span class="hx-sys"><svg viewBox="0 0 18 12"><rect x="0" y="8" width="3" height="4" rx="1"/><rect x="5" y="5.5" width="3" height="6.5" rx="1"/><rect x="10" y="3" width="3" height="9" rx="1"/><rect x="15" y="0" width="3" height="12" rx="1"/></svg><svg viewBox="0 0 16 12"><path d="M8 11.5 5.6 9a3.4 3.4 0 0 1 4.8 0L8 11.5Zm-4.2-4.3L2.4 5.8a8 8 0 0 1 11.2 0l-1.4 1.4a6 6 0 0 0-8.4 0ZM.9 4.3-.5 2.9a12 12 0 0 1 17 0l-1.4 1.4a10 10 0 0 0-14.2 0Z"/></svg><span class="hx-batt"><i></i></span></span></div>
                  <div class="hx-igbar"><span class="hx-igword">Instagram</span><span class="hx-igicons"><svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.4-9.6-9.2C.8 8.3 2.9 4.5 6.6 4.5c2.1 0 3.6 1.2 4.4 2.5.8-1.3 2.3-2.5 4.4-2.5 3.7 0 5.8 3.8 4.2 7.3C19.5 16.6 12 21 12 21Z" fill="none" stroke="currentColor" stroke-width="1.9"/></svg><svg viewBox="0 0 24 24"><path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg></span></div>
                  <div class="hx-stories">
                    <?php foreach ( array_slice( $bx_clients, 0, 5 ) as $bx_i => $bx_c ) : ?>
                    <span class="hx-story<?php echo 0 === $bx_i ? ' is-on' : ''; ?>"><span class="hx-story-ring"><img src="<?php echo esc_url( $bx_c['logo'] ); ?>" width="34" height="34" alt="" loading="lazy" /></span><em><?php echo esc_html( strtok( $bx_c['name'], ' ' ) ); ?></em></span>
                    <?php endforeach; ?>
                  </div>
                  <article class="hx-post">
                    <header class="hx-post-head"><span class="hx-ring"><img id="hxIgAv" src="<?php echo esc_url( $bx_first['logo'] ); ?>" width="30" height="30" alt="" /></span><span class="hx-post-who"><b id="hxIgName"><?php echo esc_html( $bx_first['name'] ); ?></b><em>Sponsored</em></span><span class="hx-post-more">•••</span></header>
                    <div class="hx-media">
                      <div class="hx-track" id="hxTrack">
                        <?php foreach ( $bx_clients as $bx_i => $bx_c ) : ?>
                        <img src="<?php echo esc_url( $bx_c['post'] ); ?>" width="262" height="150" alt="" <?php echo $bx_i > 1 ? 'loading="lazy" ' : ''; ?>/>
                        <?php endforeach; ?>
                      </div>
                      <span class="hx-count" id="hxCount">1/<?php echo count( $bx_clients ); ?></span>
                      <span class="hx-burst" id="hxBurst"><svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.4-9.6-9.2C.8 8.3 2.9 4.5 6.6 4.5c2.1 0 3.6 1.2 4.4 2.5.8-1.3 2.3-2.5 4.4-2.5 3.7 0 5.8 3.8 4.2 7.3C19.5 16.6 12 21 12 21Z"/></svg></span>
                    </div>
                    <div class="hx-learn"><span>Learn more</span><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></div>
                    <div class="hx-acts">
                      <button type="button" class="hx-like-btn" aria-label="Like this post"><svg class="hx-like" id="hxLike" viewBox="0 0 24 24"><path d="M12 21s-7.5-4.4-9.6-9.2C.8 8.3 2.9 4.5 6.6 4.5c2.1 0 3.6 1.2 4.4 2.5.8-1.3 2.3-2.5 4.4-2.5 3.7 0 5.8 3.8 4.2 7.3C19.5 16.6 12 21 12 21Z"/></svg></button>
                      <svg viewBox="0 0 24 24"><path d="M20.5 11.6a8.4 8.4 0 0 1-12.3 7.4L3.5 20.5l1.6-4.5A8.4 8.4 0 1 1 20.5 11.6Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
                      <svg viewBox="0 0 24 24"><path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
                      <span class="hx-dots-ig" id="hxIgDots"></span>
                      <svg class="hx-save" viewBox="0 0 24 24"><path d="M6 3.5h12v17l-6-4.6-6 4.6v-17Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
                    </div>
                    <p class="hx-cap"><b id="hxIgName2"><?php echo esc_html( $bx_first['name'] ); ?></b> <span id="hxIgCap"><?php echo esc_html( $bx_first['caption'] ); ?></span></p>
                  </article>
                  <div class="hx-next"><header class="hx-post-head"><span class="hx-ring"><img src="<?php echo esc_url( $bx_clients[1]['logo'] ); ?>" width="30" height="30" alt="" loading="lazy" /></span><span class="hx-post-who"><b><?php echo esc_html( $bx_clients[1]['name'] ); ?></b><em>Sponsored</em></span><span class="hx-post-more">•••</span></header><div class="hx-next-img"></div></div>
                  <span class="hx-home-ind"></span>
                </div>
              </div>

              <!-- sticker -->
              <div class="hx-sticker">
                <svg viewBox="0 0 120 120"><defs><path id="hxCirc" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/></defs><text><textPath href="#hxCirc"><?php echo esc_html( strtoupper( $bx_stat_lbl ) ); ?> · JAIPUR · ONE TEAM ·</textPath></text></svg>
                <b><?php echo esc_html( $bx_stat_num . $bx_stat_suf ); ?></b>
              </div>

              <!-- enquiry toast -->
              <div class="hx-toast" id="hxToast">
                <span class="hx-toast-ic"><svg viewBox="0 0 24 24"><path d="M4 5h16v11H8l-4 4V5Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M8 9.5h8M8 12.5h5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
                <span class="hx-toast-txt"><b id="hxToastLead">New enquiry</b><em id="hxToastSrc">via Google Search · just now</em></span>
              </div>
              </div>
              <script>/* Hero stage scale, set while the page parses so the first paint already has the right size, without forcing a layout. Reading window.innerWidth/innerHeight at this point forces a full layout (on phones and desktops alike), so the viewport size comes from a short binary search over min-width / min-height media queries, which never trigger layout. The ResizeObserver then sets the exact value from the real width right after layout, before paint, where reading the window size is free. Resizes reuse that width and run at most once per frame. */(function(){var s=document.getElementById("hxStage");if(!s)return;var mm=window.matchMedia,w=0,q=0;function size(f){var lo=0,hi=6000,m;while(lo<hi){m=(lo+hi+1)>>1;if(mm("(min-"+f+":"+m+"px)").matches)lo=m;else hi=m-1;}return lo;}function set(iw,ih){var k=Math.min(1,w/600,iw>=1024?(ih-100)/590:1);s.style.setProperty("--hx-s",Math.max(.48,k).toFixed(3));}function live(){set(window.innerWidth,window.innerHeight);}if(mm){var iw=size("width"),ih=size("height");if(iw){w=iw<640?iw-32:iw<1024?iw-48:(Math.min(iw,1280)-88)/2.02;set(iw,ih);}}if(!("ResizeObserver" in window)){window.addEventListener("load",function(){w=s.clientWidth;live();});return;}new ResizeObserver(function(e){w=e[0].contentRect.width;live();}).observe(s);window.addEventListener("resize",function(){if(!q)q=requestAnimationFrame(function(){q=0;if(w)live();});});})();</script>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== CLIENT MARQUEE ===================== -->
      <section class="hx-marquee py-6 border-y border-line bg-surface overflow-hidden" aria-label="Clients we work with">
        <div class="marquee">
          <div class="flex items-center gap-12 pr-12 font-display text-xl tt">
<?php bx_home_marquee_row(); ?>
          </div>
          <div
            class="flex items-center gap-12 pr-12 font-display text-xl tt"
            aria-hidden="true"
          >
<?php bx_home_marquee_row(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== INDUSTRIES ===================== -->
      <?php
      $bx_ind     = function_exists( 'get_field' ) ? get_field( 'industries_button' ) : false;
      $bx_ind_url = ( is_array( $bx_ind ) && ! empty( $bx_ind['url'] ) ) ? $bx_ind['url'] : home_url( '/industries/' );
      $bx_ind_txt = ( is_array( $bx_ind ) && ! empty( $bx_ind['title'] ) ) ? $bx_ind['title'] : 'View all industries';
      ?>
      <section id="industries" class="hx-industries py-20 sm:py-28 bg-surface border-b border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-12 gap-10 lg:gap-14">
          <header class="hx-sticky lg:col-span-4">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">
              <?php echo esc_html( bx_home_text( 'industries_eyebrow' ) ); ?>
            </p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">
              <?php echo bx_home_heading( bx_home_text( 'industries_heading' ) ); ?>
            </h2>
            <p class="reveal text-ink-soft mt-5 leading-relaxed max-w-sm" data-delay="1">
              <?php echo esc_html( bx_home_text( 'industries_intro' ) ); ?>
            </p>
            <svg class="hx-scribble reveal" data-delay="2" viewBox="0 0 220 60" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M6 40c26-22 58-30 92-20 18 5 30 16 50 16 22 0 36-14 54-24" stroke="#fa5539" stroke-width="2.2" stroke-linecap="round"/><path class="draw" pathLength="1" d="M198 4l14 9-15 8" stroke="#fa5539" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <a
              href="<?php echo esc_url( $bx_ind_url ); ?>"
              class="reveal group btn-glow mt-7 inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"
              data-delay="2"
            >
              <span class="relative z-10 sheen-text"><?php echo esc_html( $bx_ind_txt ); ?></span>
              <iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon>
            </a>
          </header>
          <div class="hx-ind-list lg:col-span-8">
            <?php bx_home_render_industries(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== SERVICES — VISUAL SHOWCASES ===================== -->
      <section id="services" class="pt-20 sm:pt-28">
        <div class="hx-svc-head relative mx-auto max-w-7xl px-4 sm:px-6 mb-14">
        <div class="hx-orbit" aria-hidden="true">
          <span class="hx-ob l1"><iconify-icon icon="logos:google-ads"></iconify-icon><span><b>Google Ads</b><em>Search &amp; Maps</em></span></span>
          <span class="hx-ob l2"><iconify-icon icon="logos:meta-icon"></iconify-icon><span><b>Meta Ads</b><em>Lead forms</em></span></span>
          <span class="hx-ob l3"><iconify-icon icon="skill-icons:instagram"></iconify-icon><span><b>Instagram</b><em>Reels &amp; posts</em></span></span>
          <span class="hx-ob r1"><iconify-icon icon="logos:google-icon"></iconify-icon><span><b>SEO + AEO</b><em>Google &amp; AI search</em></span></span>
          <span class="hx-ob r2"><iconify-icon icon="logos:whatsapp-icon"></iconify-icon><span><b>WhatsApp</b><em>Follow-ups</em></span></span>
          <span class="hx-ob r3"><iconify-icon icon="logos:google-analytics"></iconify-icon><span><b>GA4</b><em>Every lead tracked</em></span></span>
          <svg class="hx-orbit-lines" viewBox="0 0 1200 300" preserveAspectRatio="none" fill="none"><path d="M200 40C330 60 360 120 420 150M150 150H400M210 260C330 240 360 190 420 160M1000 40C870 60 840 120 780 150M1050 150H800M990 260C870 240 840 190 780 160" stroke="#fa5539" stroke-opacity=".28" stroke-width="1.5" stroke-dasharray="4 6"/></svg>
        </div>
        <div class="hx-center-head relative mx-auto max-w-3xl text-center">
          <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">
            <?php echo esc_html( bx_home_text( 'services_eyebrow' ) ); ?>
          </p>
          <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">
            <?php echo bx_home_heading( bx_home_text( 'services_heading' ) ); ?>
          </h2>
          <p class="reveal text-ink-soft leading-relaxed mt-5 mx-auto max-w-2xl" data-delay="1">
            <?php echo esc_html( bx_home_text( 'services_intro' ) ); ?>
          </p>
        </div>
        </div>

        <!-- 01 DIGITAL MARKETING -->
        <div class="border-t border-line">
          <div
            class="mx-auto max-w-7xl px-4 sm:px-6 py-16 sm:py-20 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center"
          >
            <div class="reveal">
              <div class="flex items-center gap-3 text-sm text-ink-soft">
                <span class="font-display text-accent">01</span
                ><span class="h-px w-8 bg-line"></span> Digital Marketing
              </div>
              <h3
                class="font-display text-3xl sm:text-4xl tt mt-4 leading-tight"
              ><?php echo bx_home_heading( bx_home_text( 'svc1_title' ) ); ?></h3>
              <p class="text-ink-soft mt-4 max-w-md">
                <?php echo esc_html( bx_home_text( 'svc1_text' ) ); ?>
              </p>
              <div class="flex flex-wrap gap-2 mt-6 text-sm">
                <?php bx_home_service_tags( 'svc1_tags' ); ?>
              </div>
              <a
                href="/services/digital-marketing/"
                class="group btn-glow mt-8 inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"
              >
                <span class="relative z-10 sheen-text"
                  ><?php echo esc_html( bx_home_text( 'svc1_link' ) ); ?></span
                >
                <iconify-icon
                  icon="lucide:arrow-right"
                  class="relative z-10"
                ></iconify-icon>
              </a>
            </div>
            <!-- mock: GA4 reports snapshot -->
            <div class="reveal" data-delay="1">
              <div class="hx-mock hx-ga hx-play" id="hxGa" data-fitw="560">
                <div class="hx-ga-top">
                  <svg class="hx-ga-logo" viewBox="0 0 24 24" aria-hidden="true"><rect x="15" y="2" width="6" height="20" rx="3" fill="#f9ab00"/><rect x="8.5" y="9" width="6" height="13" rx="3" fill="#e37400"/><circle cx="5" cy="19" r="3" fill="#e37400"/></svg>
                  <span class="hx-ga-brand">Analytics</span>
                  <span class="hx-ga-prop">All accounts › <b>yourbusiness.in</b><iconify-icon icon="lucide:chevron-down"></iconify-icon></span>
                  <span class="hx-ga-search"><iconify-icon icon="lucide:search"></iconify-icon> Try searching “users by city”</span>
                  <span class="hx-ga-av">Y</span>
                </div>
                <div class="hx-ga-body">
                  <nav class="hx-ga-rail" aria-hidden="true"><iconify-icon icon="lucide:house"></iconify-icon><iconify-icon icon="lucide:chart-column" class="on"></iconify-icon><iconify-icon icon="lucide:compass"></iconify-icon><iconify-icon icon="lucide:target"></iconify-icon><iconify-icon icon="lucide:settings" class="hx-ga-set"></iconify-icon></nav>
                  <div class="hx-ga-main">
                    <div class="hx-ga-h"><b>Reports snapshot</b><span class="hx-ga-date"><iconify-icon icon="lucide:calendar"></iconify-icon> Last 28 days <iconify-icon icon="lucide:chevron-down"></iconify-icon></span></div>
                    <div class="hx-ga-card">
                      <div class="hx-ga-kpis">
                        <div class="on"><em>Users</em><b><span class="count" data-to="48">48</span>.2K</b><i class="up">▲ <span class="count" data-to="128">128</span>.0%</i></div>
                        <div><em>New users</em><b>39.6K</b><i class="up">▲ 112.4%</i></div>
                        <div><em>Engagement rate</em><b>64.8%</b><i class="up">▲ 9.2%</i></div>
                        <div><em>Key events</em><b><span class="count" data-to="1240">1,240</span></b><i class="up">▲ 86.1%</i></div>
                      </div>
                      <div class="hx-ga-chart">
                        <span class="hx-ga-y" style="top:6%">60K</span><span class="hx-ga-y" style="top:36%">40K</span><span class="hx-ga-y" style="top:66%">20K</span><span class="hx-ga-y" style="top:94%">0</span>
                        <svg viewBox="0 0 400 140" preserveAspectRatio="none" fill="none" aria-hidden="true">
                          <defs><linearGradient id="hxGaA" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1a73e8" stop-opacity=".22"/><stop offset="1" stop-color="#1a73e8" stop-opacity="0"/></linearGradient></defs>
                          <path d="M0 8H400M0 50H400M0 92H400M0 132H400" stroke="#e8eaed"/>
                          <polyline class="area" points="0,140 0,104 57,98 114,96 171,82 229,74 286,56 343,44 400,24 400,140" fill="url(#hxGaA)"/>
                          <polyline points="0,118 57,116 114,112 171,110 229,104 286,100 343,96 400,92" stroke="#80868b" stroke-width="1.6" stroke-dasharray="4 4"/>
                          <polyline class="draw" points="0,104 57,98 114,96 171,82 229,74 286,56 343,44 400,24" pathLength="1" stroke="#1a73e8" stroke-width="2.6" stroke-linejoin="round" stroke-linecap="round"/>
                        </svg>
                        <span class="hx-ga-vline" id="hxGaV"></span>
                        <span class="hx-ga-pt" id="hxGaPt"></span>
                        <span class="hx-ga-tip" id="hxGaTip"><em id="hxGaTipD">Jun 28</em><b><i></i>Users <span id="hxGaTipV">48,214</span></b><b class="prev"><i></i>Prev. period <span id="hxGaTipP">21,140</span></b></span>
                      </div>
                      <div class="hx-ga-x"><span>Jun 1</span><span>Jun 8</span><span>Jun 15</span><span>Jun 22</span><span>Jun 28</span></div>
                    </div>
                    <div class="hx-ga-row">
                      <div class="hx-ga-sm">
                        <p class="hx-ga-sml">Users in last 30 minutes</p>
                        <b class="hx-ga-rtn" id="hxGaRt">37</b>
                        <div class="hx-ga-rtbars" id="hxGaBars"></div>
                        <p class="hx-ga-sml2">Top cities · <span>Jaipur</span> <span>Alwar</span> <span>Delhi</span></p>
                      </div>
                      <div class="hx-ga-sm">
                        <p class="hx-ga-sml">Sessions by channel</p>
                        <ul class="hx-ga-ch">
                          <li><span>Organic Search</span><i style="--w:52%"></i><b>52%</b></li>
                          <li><span>Paid Search</span><i style="--w:21%"></i><b>21%</b></li>
                          <li><span>Organic Social</span><i style="--w:14%"></i><b>14%</b></li>
                          <li><span>Direct</span><i style="--w:9%"></i><b>9%</b></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 02 SEO -->
        <div class="border-t border-line bg-surface">
          <div
            class="mx-auto max-w-7xl px-4 sm:px-6 py-16 sm:py-20 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center"
          >
            <div class="reveal lg:order-2">
              <div class="flex items-center gap-3 text-sm text-ink-soft">
                <span class="font-display text-accent">02</span
                ><span class="h-px w-8 bg-line"></span> SEO Services
              </div>
              <h3
                class="font-display text-3xl sm:text-4xl tt mt-4 leading-tight"
              ><?php echo bx_home_heading( bx_home_text( 'svc2_title' ) ); ?></h3>
              <p class="text-ink-soft mt-4 max-w-md">
                <?php echo esc_html( bx_home_text( 'svc2_text' ) ); ?>
              </p>
              <div class="flex flex-wrap gap-2 mt-6 text-sm">
                <span
                  class="rounded-full border border-line bg-paper px-3 py-1.5"
                  >Local SEO Jaipur</span
                >
                <span
                  class="rounded-full border border-line bg-paper px-3 py-1.5"
                  >Technical SEO</span
                >
                <span
                  class="inline-flex items-center gap-1.5 rounded-full border border-accent/40 bg-accent/10 text-accent font-medium px-3 py-1.5"
                  ><iconify-icon
                    icon="lucide:message-square-quote"
                    class="text-sm"
                  ></iconify-icon
                  >AEO · Answer Engines</span
                >
                <span
                  class="inline-flex items-center gap-1.5 rounded-full border border-accent/40 bg-accent/10 text-accent font-medium px-3 py-1.5"
                  ><iconify-icon
                    icon="lucide:sparkles"
                    class="text-sm"
                  ></iconify-icon
                  >GEO · AI Search</span
                >
              </div>
              <a
                href="/services/seo-services/"
                class="group btn-glow mt-8 inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"
              >
                <span class="relative z-10 sheen-text"
                  ><?php echo esc_html( bx_home_text( 'svc2_link' ) ); ?></span
                >
                <iconify-icon
                  icon="lucide:arrow-right"
                  class="relative z-10"
                ></iconify-icon>
              </a>
            </div>
            <!-- mock: Google results page + Search Console -->
            <div class="reveal lg:order-1" data-delay="1">
              <div class="hx-mock hx-mbrowser hx-seo" data-fitw="560">
                <div class="hx-mchrome"><span class="hx-dots"><i></i><i></i><i></i></span><span class="hx-murl"><iconify-icon icon="lucide:lock"></iconify-icon> google.com/search</span></div>
                <div class="hx-mbody">
                  <div class="hx-seo-top">
                    <span class="hx-gword"><b style="color:#4285f4">G</b><b style="color:#ea4335">o</b><b style="color:#fbbc05">o</b><b style="color:#4285f4">g</b><b style="color:#34a853">l</b><b style="color:#ea4335">e</b></span>
                    <div class="hx-gsearch hx-gsearch-lg">
                      <span id="seoType"></span><span class="caret"></span>
                      <svg class="hx-gmic" viewBox="0 0 24 24"><path fill="#4285f4" d="M12 15a3 3 0 0 0 3-3V6a3 3 0 1 0-6 0v6a3 3 0 0 0 3 3Z"/><path fill="#34a853" d="M17 12a5 5 0 0 1-10 0H5a7 7 0 0 0 6 6.92V21h2v-2.08A7 7 0 0 0 19 12h-2Z"/></svg>
                      <iconify-icon icon="lucide:search" class="hx-gsrch"></iconify-icon>
                    </div>
                  </div>
                  <div class="hx-gtabs hx-gtabs-static"><span class="on">All</span><span>Images</span><span>Maps</span><span>News</span><span>Videos</span><span>More</span></div>
                  <div class="hx-aio2">
                    <p class="hx-ov-head"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l1.9 5.6L19.5 9.5l-5.6 1.9L12 17l-1.9-5.6L4.5 9.5l5.6-1.9L12 2Z" fill="#a142f4"/></svg>AI Overview <span class="hx-aio-cited">Your site · cited <iconify-icon icon="lucide:check"></iconify-icon></span></p>
                    <span class="hx-ov-l"></span><span class="hx-ov-l w80"></span><span class="hx-ov-l w55"></span>
                    <div class="hx-aio2-src"><span class="me"><iconify-icon icon="lucide:link"></iconify-icon> From your website</span><span class="sk"></span><span class="sk"></span></div>
                  </div>
                  <div id="serpCard" class="hx-gres2 transition-opacity duration-500">
                    <div class="hx-gres-site">
                      <span class="hx-gres-fav"><img width="20" height="20" id="serpFav" src="https://boostronixx.s3.ap-south-1.amazonaws.com/images/maharaja-sawai-man-singh-vidyalaya-logo.webp" alt="" /></span>
                      <span id="serpDomain">www.msmsvidyalaya.in</span>
                      <span id="serpRank" class="hx-gres-rank">Rank #1 <iconify-icon icon="lucide:check"></iconify-icon></span>
                    </div>
                    <p id="serpTitle" class="hx-gres-title">Maharaja Sawai Man Singh Vidyalaya — Jaipur</p>
                    <p id="serpSnippet" class="hx-gres-snip">CBSE co-educational school in Jaipur fostering academic excellence and holistic growth.</p>
                    <div class="hx-sitelinks"><span>Contact us</span><span>About</span><span>Services</span><span>Gallery</span></div>
                  </div>
                  <div class="hx-paa"><p>People also ask</p><span><i></i><iconify-icon icon="lucide:chevron-down"></iconify-icon></span><span><i class="w70"></i><iconify-icon icon="lucide:chevron-down"></iconify-icon></span></div>
                  <div class="hx-gsc">
                    <div class="hx-gsc-h"><span><iconify-icon icon="logos:google-search-console"></iconify-icon> Search Console · Total clicks</span><em>Last 7 months</em></div>
                    <div class="hx-rankchart">
                      <div class="bar dark" style="height: 24%; width: 11%; transition: height 1.1s cubic-bezier(0.2, 0.7, 0.2, 1);"></div>
                      <div class="bar dark" style="height: 36%; width: 11%; transition: height 1.1s cubic-bezier(0.2, 0.7, 0.2, 1);"></div>
                      <div class="bar dark" style="height: 30%; width: 11%; transition: height 1.1s cubic-bezier(0.2, 0.7, 0.2, 1);"></div>
                      <div class="bar dark" style="height: 48%; width: 11%; transition: height 1.1s cubic-bezier(0.2, 0.7, 0.2, 1);"></div>
                      <div class="bar dark" style="height: 58%; width: 11%; transition: height 1.1s cubic-bezier(0.2, 0.7, 0.2, 1);"></div>
                      <div class="bar" style="height: 76%; width: 11%; transition: height 1.1s cubic-bezier(0.2, 0.7, 0.2, 1);"></div>
                      <div class="bar" style="height: 94%; width: 11%; transition: height 1.1s cubic-bezier(0.2, 0.7, 0.2, 1);"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 03 SOCIAL -->
        <div class="border-t border-line">
          <div
            class="mx-auto max-w-7xl px-4 sm:px-6 py-16 sm:py-20 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center"
          >
            <div class="reveal">
              <div class="flex items-center gap-3 text-sm text-ink-soft">
                <span class="font-display text-accent">03</span
                ><span class="h-px w-8 bg-line"></span> Social Media Marketing
              </div>
              <h3
                class="font-display text-3xl sm:text-4xl tt mt-4 leading-tight"
              ><?php echo bx_home_heading( bx_home_text( 'svc3_title' ) ); ?></h3>
              <p class="text-ink-soft mt-4 max-w-md">
                <?php echo esc_html( bx_home_text( 'svc3_text' ) ); ?>
              </p>
              <div class="flex flex-wrap gap-2 mt-6 text-sm">
                <?php bx_home_service_tags( 'svc3_tags' ); ?>
              </div>
              <a
                href="/services/social-media-marketing/"
                class="group btn-glow mt-8 inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"
              >
                <span class="relative z-10 sheen-text"
                  ><?php echo esc_html( bx_home_text( 'svc3_link' ) ); ?></span
                >
                <iconify-icon
                  icon="lucide:arrow-right"
                  class="relative z-10"
                ></iconify-icon>
              </a>
            </div>
            <!-- mock: phone that flips between Instagram and Facebook -->
            <?php
            $bx_s3     = 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/';
            $bx_heart  = '<path d="M12 21s-7.5-4.4-9.6-9.2C.8 8.3 2.9 4.5 6.6 4.5c2.1 0 3.6 1.2 4.4 2.5.8-1.3 2.3-2.5 4.4-2.5 3.7 0 5.8 3.8 4.2 7.3C19.5 16.6 12 21 12 21Z"/>';
            $bx_status = '<div class="hx-status"><span class="hx-time">9:41</span><span class="hx-island"></span><span class="hx-sys"><svg viewBox="0 0 18 12"><rect x="0" y="8" width="3" height="4" rx="1"/><rect x="5" y="5.5" width="3" height="6.5" rx="1"/><rect x="10" y="3" width="3" height="9" rx="1"/><rect x="15" y="0" width="3" height="12" rx="1"/></svg><span class="hx-batt"><i></i></span></span></div>';
            $bx_slides = '';
            for ( $bx_n = 1; $bx_n <= 5; $bx_n++ ) {
                $bx_slides .= '<img src="' . esc_url( $bx_s3 . 'mlzs-' . $bx_n . '.webp' ) . '" width="272" height="272" alt="MLZS Alwar social post ' . $bx_n . '" loading="lazy" />';
            }
            ?>
            <div class="reveal flex justify-center" data-delay="1">
              <div class="hx-flip hx-play" id="hxFlip">
                <div class="hx-flip-lift">
                <div class="hx-flip-inner">
                  <span class="hx-edge r" aria-hidden="true"></span><span class="hx-edge l" aria-hidden="true"></span>
                  <!-- Instagram -->
                  <div class="hx-face hx-face-ig hx-mock hx-iphone">
                    <span class="hx-btn hx-btn-a"></span><span class="hx-btn hx-btn-b"></span><span class="hx-btn hx-btn-c"></span>
                    <div class="hx-screen">
                      <?php echo $bx_status; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?>
                      <div class="hx-igbar"><span class="hx-igword">Instagram</span><span class="hx-igicons"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><?php echo $bx_heart; // phpcs:ignore ?></svg><svg viewBox="0 0 24 24"><path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg></span></div>
                      <header class="hx-post-head"><span class="hx-ring"><img width="30" height="30" src="<?php echo esc_url( $bx_s3 . 'mlzs-favicon.webp' ); ?>" alt="" loading="lazy" /></span><span class="hx-post-who"><b>MLZS Alwar</b><em>Sponsored</em></span><span class="hx-follow">Follow</span></header>
                      <div class="hx-media hx-sqm"><div class="hx-track"><?php echo $bx_slides; // phpcs:ignore ?></div><span class="hx-count">1/5</span><span class="hx-burst"><svg viewBox="0 0 24 24"><?php echo $bx_heart; // phpcs:ignore ?></svg></span></div>
                      <div class="hx-learn"><span>Learn more</span><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></div>
                      <div class="hx-acts">
                        <button type="button" class="hx-like-btn" aria-label="Like this post"><svg class="hx-like" viewBox="0 0 24 24"><?php echo $bx_heart; // phpcs:ignore ?></svg></button>
                        <svg viewBox="0 0 24 24"><path d="M20.5 11.6a8.4 8.4 0 0 1-12.3 7.4L3.5 20.5l1.6-4.5A8.4 8.4 0 1 1 20.5 11.6Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
                        <span class="hx-dots-ig"><i class="on"></i><i></i><i></i><i></i><i></i></span>
                        <svg class="hx-save" viewBox="0 0 24 24"><path d="M6 3.5h12v17l-6-4.6-6 4.6v-17Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
                      </div>
                      <p class="hx-cap"><b>MLZS Alwar</b> Swipe-worthy visuals with crisp school storytelling.</p>
                      <p class="hx-cap hx-cap-muted">View all comments</p>
                      <span class="hx-home-ind"></span>
                    </div>
                  </div>
                  <!-- Facebook -->
                  <div class="hx-face hx-face-fb hx-mock hx-iphone">
                    <span class="hx-btn hx-btn-a"></span><span class="hx-btn hx-btn-b"></span><span class="hx-btn hx-btn-c"></span>
                    <div class="hx-screen">
                      <?php echo $bx_status; // phpcs:ignore ?>
                      <div class="hx-fbbar"><span class="hx-fbword">facebook</span><span class="hx-fbicons"><iconify-icon icon="lucide:plus"></iconify-icon><iconify-icon icon="lucide:search"></iconify-icon><iconify-icon icon="mdi:facebook-messenger"></iconify-icon></span></div>
                      <div class="hx-fbtabs"><iconify-icon icon="mdi:home" class="on"></iconify-icon><iconify-icon icon="mdi:play-box-outline"></iconify-icon><iconify-icon icon="mdi:storefront-outline"></iconify-icon><iconify-icon icon="mdi:bell-outline"></iconify-icon><iconify-icon icon="mdi:menu"></iconify-icon></div>
                      <div class="hx-fbmind"><span class="hx-fbav">Y</span><span class="hx-fbin">What's on your mind?</span><iconify-icon icon="mdi:image-multiple" class="hx-fbimg"></iconify-icon></div>
                      <article class="hx-fbpost">
                        <header><img width="34" height="34" src="<?php echo esc_url( $bx_s3 . 'mlzs-favicon.webp' ); ?>" alt="" loading="lazy" /><span><b>MLZS Alwar</b><em>Sponsored · <iconify-icon icon="mdi:earth"></iconify-icon></em></span><span class="hx-post-more">•••</span></header>
                        <p class="hx-fbtxt">Campus moments and achievements.</p>
                        <div class="hx-media hx-sqm hx-fbm"><div class="hx-track"><?php echo $bx_slides; // phpcs:ignore ?></div><span class="hx-burst hx-burst-fb"><svg viewBox="0 0 24 24"><path d="M2 21h4V9H2v12Zm20-11a2 2 0 0 0-2-2h-6.3l1-4.6v-.3c0-.4-.2-.8-.4-1.1L13.2 1 6.6 7.6C6.2 7.9 6 8.4 6 9v10a2 2 0 0 0 2 2h9c.8 0 1.5-.5 1.8-1.2l3-7.1c.1-.2.2-.5.2-.7v-2Z"/></svg></span></div>
                        <div class="hx-fbcta"><span><em>MLZSALWAR.AC.IN</em><b>Visit the school website</b></span><span class="hx-fbbtn">Learn more</span></div>
                        <div class="hx-fbreact"><span class="r1"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="8" fill="#0866ff"/><path d="M4 12h1.6V7.2H4V12Zm8-4.4a.8.8 0 0 0-.8-.8H8.7l.4-1.8v-.1c0-.2-.1-.3-.2-.4L8.5 4 6 6.6c-.1.1-.2.3-.2.5V11c0 .4.4.8.8.8h3.6c.3 0 .6-.2.7-.5l1.2-2.8V7.6Z" fill="#fff"/></svg></span><span class="r2"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="8" fill="#f33e58"/><path d="M8 12s-3.4-2-4.3-4.2C3.2 6.3 4.1 4.6 5.7 4.6c.9 0 1.6.5 2 1.1.4-.6 1.1-1.1 2-1.1 1.6 0 2.5 1.7 1.9 3.2C11.4 10 8 12 8 12Z" fill="#fff"/></svg></span><em class="hx-fbyou">You and others</em></div>
                        <div class="hx-fbacts"><button type="button" class="hx-fblike" aria-label="Like this post"><iconify-icon icon="mdi:thumb-up-outline" class="o"></iconify-icon><iconify-icon icon="mdi:thumb-up" class="f"></iconify-icon> Like</button><span><iconify-icon icon="mdi:comment-outline"></iconify-icon> Comment</span><span><iconify-icon icon="mdi:share-outline"></iconify-icon> Share</span></div>
                      </article>
                      <span class="hx-home-ind"></span>
                    </div>
                  </div>
                </div>
                </div>
                <span class="hx-flip-shadow" aria-hidden="true"></span>
                <div class="hx-flip-tag" role="tablist" aria-label="Show the Instagram or Facebook post"><button type="button" role="tab" aria-selected="true" class="ig on"><iconify-icon icon="skill-icons:instagram" aria-hidden="true"></iconify-icon> Instagram</button><button type="button" role="tab" aria-selected="false" class="fb"><iconify-icon icon="logos:facebook" aria-hidden="true"></iconify-icon> Facebook</button></div>
              </div>
            </div>
          </div>
        </div>

        <!-- 04 PERFORMANCE -->
        <div class="border-t border-line bg-ink text-paper">
          <div
            class="mx-auto max-w-7xl px-4 sm:px-6 py-16 sm:py-20 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center"
          >
            <div class="reveal lg:order-2">
              <div class="flex items-center gap-3 text-sm text-paper/60">
                <span class="font-display text-accent">04</span
                ><span class="h-px w-8 bg-paper/20"></span> Performance
                Marketing
              </div>
              <h3
                class="font-display text-3xl sm:text-4xl tt mt-4 leading-tight"
              ><?php echo bx_home_heading( bx_home_text( 'svc4_title' ) ); ?></h3>
              <p class="text-paper/70 mt-4 max-w-md">
                <?php echo esc_html( bx_home_text( 'svc4_text' ) ); ?>
              </p>
              <div class="flex flex-wrap gap-2 mt-6 text-sm">
                <?php bx_home_service_tags( 'svc4_tags', true ); ?>
              </div>
              <a
                href="/services/performance-marketing/"
                class="group btn-glow-light mt-8 inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"
              >
                <span class="relative z-10 sheen-text-dark"
                  ><?php echo esc_html( bx_home_text( 'svc4_link' ) ); ?></span
                >
                <iconify-icon
                  icon="lucide:arrow-right"
                  class="relative z-10"
                ></iconify-icon>
              </a>
            </div>
            <!-- mock: laptop; desktop ad views turn to dust and rebuild (Google Ads -> Instagram -> Facebook -> Google search ad) -->
            <?php
            $bx_th  = get_template_directory_uri() . '/assets/img/clients/';
            $bx_s3i = 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/';
            $bx_gw  = '<span class="hx-gword"><b style="color:#4285f4">G</b><b style="color:#ea4335">o</b><b style="color:#fbbc05">o</b><b style="color:#4285f4">g</b><b style="color:#34a853">l</b><b style="color:#ea4335">e</b></span>';
            ?>
            <div class="reveal lg:order-1" data-delay="1">
              <div class="hx-laptop" data-fitw="560">
                <div class="hx-lap-screen">
                  <span class="hx-lap-cam"></span>
                  <div class="hx-lap-view hx-dust hx-play" data-hold="3000" data-dust>
                    <!-- 1. Google Ads -->
                    <div class="hx-dl is-on" data-palette="#1a73e8,#ea4335,#fbbc04,#34a853,#ffffff,#dadce0">
                      <div class="hx-vw hx-vw-gads" data-fit="1000">
                        <div class="hx-v-top"><svg class="hx-gads-logo" viewBox="0 0 24 24"><path d="M8.6 3.4 2.5 14a3.4 3.4 0 1 0 5.9 3.4l6.1-10.6a3.4 3.4 0 1 0-5.9-3.4Z" fill="#fbbc04"/><path d="M15.4 3.4a3.4 3.4 0 0 0-5.9 3.4l6.1 10.6a3.4 3.4 0 1 0 5.9-3.4L15.4 3.4Z" fill="#4285f4"/><circle cx="5.5" cy="18.5" r="3.4" fill="#34a853"/></svg><b>Google Ads</b><span class="hx-v-search"><iconify-icon icon="lucide:search"></iconify-icon> Search for a page or campaign</span><span class="hx-v-acc">yourbusiness.in</span><span class="hx-v-av">Y</span></div>
                        <div class="hx-v-body">
                          <nav class="hx-v-nav"><span><iconify-icon icon="lucide:house"></iconify-icon>Overview</span><span><iconify-icon icon="lucide:lightbulb"></iconify-icon>Recommendations</span><span><iconify-icon icon="lucide:sparkles"></iconify-icon>Insights</span><span class="on"><iconify-icon icon="lucide:megaphone"></iconify-icon>Campaigns</span><span><iconify-icon icon="lucide:target"></iconify-icon>Goals</span><span><iconify-icon icon="lucide:wrench"></iconify-icon>Tools</span></nav>
                          <div class="hx-v-main">
                            <div class="hx-v-h"><b>Campaigns overview</b><span class="hx-v-date">This month <iconify-icon icon="lucide:chevron-down"></iconify-icon></span></div>
                            <div class="hx-v-cards"><div class="b"><em>Clicks</em><b>12.4K</b></div><div class="r"><em>Impressions</em><b>2.1L</b></div><div class="y"><em>Avg. CPC</em><b>₹18.40</b></div><div class="g"><em>Conversions</em><b><span class="count" data-to="1240">1,240</span></b></div></div>
                            <svg class="hx-v-chart" viewBox="0 0 700 150" preserveAspectRatio="none" fill="none"><path d="M0 30H700M0 75H700M0 120H700" stroke="#ececec"/><polyline points="0,118 88,108 175,110 263,92 350,84 438,66 525,58 613,44 700,26" stroke="#4285f4" stroke-width="3"/><polyline points="0,96 88,94 175,98 263,86 350,80 438,76 525,72 613,66 700,60" stroke="#ea4335" stroke-width="2.4"/><polyline points="0,134 88,130 175,128 263,122 350,116 438,108 525,98 613,90 700,78" stroke="#34a853" stroke-width="2.4"/></svg>
                            <div class="hx-v-table"><div class="h"><span>Campaign</span><span>Status</span><span>Clicks</span><span>Conv.</span><span>Cost / conv.</span></div><div><span><i class="hx-tg on"></i>Search · admissions</span><span class="ok">Eligible</span><span>6,840</span><span>612</span><span>₹38</span></div><div><span><i class="hx-tg on"></i>Performance Max · site visits</span><span class="ok">Eligible</span><span>4,120</span><span>428</span><span>₹46</span></div><div><span><i class="hx-tg"></i>Display · remarketing</span><span class="lr">Learning</span><span>1,460</span><span>200</span><span>₹31</span></div></div>
                          </div>
                        </div>
                      </div>
                      <span class="hx-dl-tag"><iconify-icon icon="logos:google-ads"></iconify-icon> Google Ads</span>
                    </div>
                    <!-- 2. Instagram web -->
                    <div class="hx-dl" data-palette="#fa7e1e,#d62976,#962fbf,#4f5bd5,#feda75,#ffffff">
                      <div class="hx-vw hx-vw-ig" data-fit="1000">
                        <nav class="hx-ig-side"><span class="hx-igword">Instagram</span><span class="on"><iconify-icon icon="mdi:home"></iconify-icon>Home</span><span><iconify-icon icon="lucide:search"></iconify-icon>Search</span><span><iconify-icon icon="lucide:compass"></iconify-icon>Explore</span><span><iconify-icon icon="lucide:clapperboard"></iconify-icon>Reels</span><span><iconify-icon icon="lucide:send"></iconify-icon>Messages</span><span><iconify-icon icon="lucide:heart"></iconify-icon>Notifications</span><span><iconify-icon icon="lucide:square-plus"></iconify-icon>Create</span></nav>
                        <div class="hx-ig-feed">
                          <div class="hx-ig-stories"><?php foreach ( array( 'maharaja-sawai-man-singh-vidyalaya-logo.webp', 'gupta-skin-and-dental-hospital-logo.webp', 'bynocs-logo.webp', 'the-sagar-school-logo.webp', 'silver-oak-school-logo.webp' ) as $bx_lg ) : ?><span class="hx-story-ring"><img src="<?php echo esc_url( $bx_s3i . $bx_lg ); ?>" width="44" height="44" alt="" loading="lazy" /></span><?php endforeach; ?></div>
                          <article class="hx-ig-wpost">
                            <header class="hx-post-head"><span class="hx-ring"><img src="<?php echo esc_url( $bx_th . 'manglam-group-logo.webp' ); ?>" width="30" height="30" alt="" loading="lazy" /></span><span class="hx-post-who"><b>Manglam Group</b><em>Sponsored</em></span><span class="hx-post-more">•••</span></header>
                            <div class="hx-ig-wimg"><img src="<?php echo esc_url( $bx_th . 'manglam-group.webp' ); ?>" width="262" height="150" alt="" loading="lazy" /></div>
                            <div class="hx-learn"><span>Book a site visit</span><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></div>
                            <p class="hx-cap"><b>Manglam Group</b> 3 to 5 BHK homes in Jagatpura. Visit this weekend.</p>
                          </article>
                        </div>
                        <aside class="hx-ig-right"><p>Suggested for you</p><?php foreach ( array( array( 'Chordia Group', $bx_th . 'chordia-builders-logo.webp' ), array( 'The Sagar School', $bx_s3i . 'the-sagar-school-logo.webp' ), array( 'Bynocs', $bx_s3i . 'bynocs-logo.webp' ) ) as $bx_sg ) : ?><span><img src="<?php echo esc_url( $bx_sg[1] ); ?>" width="30" height="30" alt="" loading="lazy" /><b><?php echo esc_html( $bx_sg[0] ); ?></b><em>Follow</em></span><?php endforeach; ?></aside>
                      </div>
                      <span class="hx-dl-tag"><iconify-icon icon="skill-icons:instagram"></iconify-icon> Instagram ad</span>
                    </div>
                    <!-- 3. Facebook web -->
                    <div class="hx-dl" data-palette="#0866ff,#1877f2,#e4e6eb,#ffffff,#65676b">
                      <div class="hx-vw hx-vw-fb" data-fit="1000">
                        <div class="hx-fbw-top"><span class="hx-fbw-logo">f</span><span class="hx-fbw-search"><iconify-icon icon="lucide:search"></iconify-icon> Search Facebook</span><span class="hx-fbw-nav"><iconify-icon icon="mdi:home" class="on"></iconify-icon><iconify-icon icon="mdi:play-box-outline"></iconify-icon><iconify-icon icon="mdi:storefront-outline"></iconify-icon><iconify-icon icon="mdi:account-group-outline"></iconify-icon></span><span class="hx-fbw-r"><i></i><i></i><i></i></span></div>
                        <div class="hx-fbw-body">
                          <nav class="hx-fbw-left"><span><b class="hx-fbav">Y</b>Your profile</span><span><iconify-icon icon="mdi:account-multiple"></iconify-icon>Friends</span><span><iconify-icon icon="mdi:clock-outline"></iconify-icon>Memories</span><span><iconify-icon icon="mdi:bookmark"></iconify-icon>Saved</span><span><iconify-icon icon="mdi:storefront"></iconify-icon>Marketplace</span></nav>
                          <div class="hx-fbw-feed">
                            <div class="hx-fbmind"><span class="hx-fbav">Y</span><span class="hx-fbin">What's on your mind?</span></div>
                            <article class="hx-fbw-post">
                              <header class="hx-mini-fbh"><img src="<?php echo esc_url( $bx_s3i . 'gupta-skin-and-dental-hospital-logo.webp' ); ?>" width="34" height="34" alt="" loading="lazy" /><span><b>Gupta Skin &amp; Dental Hospital</b><em>Sponsored · <iconify-icon icon="mdi:earth"></iconify-icon></em></span></header>
                              <p class="hx-fbtxt">Skin and dental care in Alwar. Book your consultation online.</p>
                              <div class="hx-fbw-img"><img src="<?php echo esc_url( $bx_s3i . 'gupta-skin-and-dental-hospital.webp' ); ?>" width="262" height="150" alt="" loading="lazy" /></div>
                              <div class="hx-fbcta"><span><em>GUPTASKINHOSPITAL.IN</em><b>Book an appointment</b></span><span class="hx-fbbtn">Book now</span></div>
                              <div class="hx-fbacts"><span><iconify-icon icon="mdi:thumb-up-outline"></iconify-icon> Like</span><span><iconify-icon icon="mdi:comment-outline"></iconify-icon> Comment</span><span><iconify-icon icon="mdi:share-outline"></iconify-icon> Share</span></div>
                            </article>
                          </div>
                          <aside class="hx-fbw-right"><p>Sponsored</p><span><i></i><b></b></span><span><i></i><b></b></span><p>Contacts</p><span class="c"><i></i><b></b></span><span class="c"><i></i><b></b></span><span class="c"><i></i><b></b></span></aside>
                        </div>
                      </div>
                      <span class="hx-dl-tag"><iconify-icon icon="logos:facebook"></iconify-icon> Facebook ad</span>
                    </div>
                    <!-- 4. Google search ad -->
                    <div class="hx-dl" data-palette="#1a0dab,#202124,#4285f4,#ffffff,#dadce0">
                      <div class="hx-vw hx-vw-g" data-fit="1000">
                        <div class="hx-gw-top"><?php echo $bx_gw; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="hx-gsearch">2 bhk flats in jaipur<iconify-icon icon="lucide:search" class="hx-gsrch"></iconify-icon></span><span class="hx-v-av">Y</span></div>
                        <div class="hx-gtabs hx-gtabs-static hx-gw-tabs"><span class="on">All</span><span>Images</span><span>Maps</span><span>News</span><span>Shopping</span></div>
                        <div class="hx-gw-res">
                          <p class="hx-sp">Sponsored</p>
                          <div class="hx-gres-site"><span class="hx-gres-fav"><img src="<?php echo esc_url( $bx_th . 'chordia-builders-logo.webp' ); ?>" width="18" height="18" alt="" loading="lazy" /></span><span>Chordia Builders<br /><em>www.chordiabuilders.com</em></span></div>
                          <p class="hx-gres-title">Chordia Builders — 2 &amp; 3 BHK Apartments in Jaipur</p>
                          <p class="hx-gres-snip">Luxury 2 and 3 BHK apartments and premium commercial spaces across Jaipur. Book a site visit today.</p>
                          <div class="hx-sitelinks"><span>Floor plans</span><span>Site visit</span><span>Projects</span><span>Contact</span></div>
                          <div class="hx-mini-org"><i></i><i class="w70"></i><i class="w50"></i><i></i><i class="w70"></i></div>
                        </div>
                      </div>
                      <span class="hx-dl-tag"><iconify-icon icon="logos:google-icon"></iconify-icon> Google search ad</span>
                    </div>
                    <canvas class="hx-dust-c" aria-hidden="true"></canvas>
                  </div>
                </div>
                <div class="hx-lap-base"><i></i></div>
              </div>
            </div>
          </div>
        </div>

        <!-- 05 WEBSITE -->
        <div class="border-t border-line">
          <div
            class="mx-auto max-w-7xl px-4 sm:px-6 py-16 sm:py-20 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center"
          >
            <div class="reveal">
              <div class="flex items-center gap-3 text-sm text-ink-soft">
                <span class="font-display text-accent">05</span
                ><span class="h-px w-8 bg-line"></span> Website Design
              </div>
              <h3
                class="font-display text-3xl sm:text-4xl tt mt-4 leading-tight"
              ><?php echo bx_home_heading( bx_home_text( 'svc7_title' ) ); ?></h3>
              <p class="text-ink-soft mt-4 max-w-md">
                <?php echo esc_html( bx_home_text( 'svc7_text' ) ); ?>
              </p>
              <div class="flex flex-wrap gap-2 mt-6 text-sm">
                <?php bx_home_service_tags( 'svc7_tags' ); ?>
              </div>
              <a
                href="/services/website-design/"
                class="group btn-glow mt-8 inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"
              >
                <span class="relative z-10 sheen-text"
                  ><?php echo esc_html( bx_home_text( 'svc7_link' ) ); ?></span
                >
                <iconify-icon
                  icon="lucide:arrow-right"
                  class="relative z-10"
                ></iconify-icon>
              </a>
            </div>
            <!-- mock: monitor with a drag-to-compare before / after slider -->
            <div class="reveal from-right" data-delay="1">
              <div class="hx-monitor" data-fitw="560">
                <div class="hx-mon-screen hx-cmp" id="hxCmp" style="--pos:50%">
                  <div class="hx-cmp-layer hx-good">
                    <div class="hx-good-nav"><span class="hx-site-logo"><i></i>Your business</span><span class="hx-site-links"><em>Services</em><em>Work</em><em>About</em><b>Enquire</b></span></div>
                    <div class="hx-good-hero">
                      <div><p class="hx-good-k">Jaipur · book online</p><p class="hx-good-h">Care your family can <span>trust</span></p><p class="hx-good-p">Book a visit online in under a minute.</p><span class="hx-good-cta">Book a visit</span><span class="hx-good-ghost">Call us</span></div>
                      <div class="hx-site-img"><span class="hx-site-sun"></span><span class="hx-site-hill a"></span><span class="hx-site-hill b"></span></div>
                    </div>
                    <div class="hx-good-trust"><span>★★★★★ Google reviews</span><span>Open Mon–Sat</span><span>Free parking</span></div><div class="hx-good-cards"><span><iconify-icon icon="lucide:calendar-check"></iconify-icon><b>Book online</b><i></i></span><span><iconify-icon icon="lucide:map-pin"></iconify-icon><b>Find us</b><i></i></span><span><iconify-icon icon="lucide:message-circle"></iconify-icon><b>Ask on WhatsApp</b><i></i></span></div>
                    <span class="hx-psi good"><b><span class="count" data-to="100">100</span></b> PageSpeed · mobile</span>
                  </div>
                  <div class="hx-cmp-layer hx-bad" aria-hidden="true">
                    <div class="hx-bw">
                    <div class="hx-bad-top"><span class="hx-bad-logo">★ YOUR BUSINESS ★</span><span class="hx-bad-nav">Home | About Us | Our Services | Gallery | Downloads | Contact Us | Sitemap</span></div>
                    <div class="hx-bad-marq"><span>!!! WELCOME TO OUR OFFICIAL WEBSITE !!! BEST SERVICES IN THE CITY !!! CALL NOW !!!</span></div>
                    <div class="hx-bad-body">
                      <div class="hx-bad-side"><b>LINKS</b><u>Click here</u><u>Click here</u><u>Click here</u><span class="hx-bad-count">Visitor No. 000123</span></div>
                      <div class="hx-bad-main"><h5>Welcome To Our Website</h5><p>We are the leading and best company providing best quality services at best prices with best customer satisfaction...</p><span class="hx-bad-img">🖼 image.jpg</span><span class="hx-bad-btn">CLICK HERE TO KNOW MORE &gt;&gt;</span></div>
                    </div>
                    </div>
                    <span class="hx-psi bad"><b>34</b> PageSpeed · mobile</span>
                  </div>
                  <div class="hx-ba-clip before" aria-hidden="true"><span class="hx-ba before">Before</span></div>
                  <div class="hx-ba-clip after" aria-hidden="true"><span class="hx-ba after">After</span></div>
                  <div class="hx-cmp-handle" role="slider" tabindex="0" aria-label="Drag to compare the old and the new website" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50">
                    <span class="hx-cmp-knob"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l-6 6 6 6M15 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                  </div>
                </div>
                <div class="hx-mon-chin"><i></i></div>
                <div class="hx-mon-neck"></div>
                <div class="hx-mon-foot"></div>
                <p class="hx-cmp-hint"><iconify-icon icon="lucide:move-horizontal" aria-hidden="true"></iconify-icon> Drag to compare</p>
              </div>
            </div>
          </div>
        </div>

        <!-- 06 UI/UX -->
        <div class="border-t border-b border-line bg-surface">
          <div
            class="mx-auto max-w-7xl px-4 sm:px-6 py-16 sm:py-20 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center"
          >
            <div class="reveal lg:order-2">
              <div class="flex items-center gap-3 text-sm text-ink-soft">
                <span class="font-display text-accent">06</span
                ><span class="h-px w-8 bg-line"></span> UI/UX Design
              </div>
              <h3
                class="font-display text-3xl sm:text-4xl tt mt-4 leading-tight"
              ><?php echo bx_home_heading( bx_home_text( 'svc6_title' ) ); ?></h3>
              <p class="text-ink-soft mt-4 max-w-md">
                <?php echo esc_html( bx_home_text( 'svc6_text' ) ); ?>
              </p>
              <div class="flex flex-wrap gap-2 mt-6 text-sm">
                <?php bx_home_service_tags( 'svc6_tags' ); ?>
              </div>
              <a
                href="/services/ui-ux-design/"
                class="group btn-glow mt-8 inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium"
              >
                <span class="relative z-10 sheen-text"
                  ><?php echo esc_html( bx_home_text( 'svc6_link' ) ); ?></span
                >
                <iconify-icon
                  icon="lucide:arrow-right"
                  class="relative z-10"
                ></iconify-icon>
              </a>
            </div>
            <!-- mock: design canvas (wireframe -> UI) -->
            <div class="reveal lg:order-1" data-delay="1">
              <div class="hx-mock hx-figma hx-play" id="hxFigma" data-fitw="560">
                <div class="hx-fg-bar">
                  <span class="hx-fg-tools"><iconify-icon icon="lucide:mouse-pointer-2" class="on"></iconify-icon><iconify-icon icon="lucide:frame"></iconify-icon><iconify-icon icon="lucide:square"></iconify-icon><iconify-icon icon="lucide:pen-tool"></iconify-icon><iconify-icon icon="lucide:type"></iconify-icon></span>
                  <span class="hx-fg-file">App · Admissions flow</span>
                  <span class="hx-fg-share">Share</span>
                </div>
                <div class="hx-fg-canvas">
                  <div class="hx-fg-frame hx-fg-wf">
                    <span class="hx-fg-label">Wireframe</span>
                    <div class="hx-fg-screen"><span class="g h"></span><span class="g p"></span><span class="g p s"></span><span class="g img"></span><span class="g btn"></span></div>
                  </div>
                  <svg class="hx-fg-arrow" viewBox="0 0 60 24" fill="none"><path d="M2 14C18 2 38 2 54 12" stroke="#fa5539" stroke-width="2" stroke-dasharray="3 4" stroke-linecap="round"/><path d="m48 6 7 6-8 4" stroke="#fa5539" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  <div class="hx-fg-frame hx-fg-hf">
                    <span class="hx-fg-label">Final UI</span>
                    <div class="hx-fg-screen ui">
                      <p class="hx-fg-h">Grow your <span>business</span></p>
                      <p class="hx-fg-p">A clean, conversion-first interface built around your customer's journey.</p>
                      <div class="hx-fg-img"><span></span></div>
                      <span class="hx-fg-btn">Get started</span><span class="hx-fg-sel"></span>
                    </div>
                  </div>
                  <span class="hx-fg-cursor c1"><svg viewBox="0 0 16 16"><path d="M1 1l5.5 13 2-5.5 5.5-2L1 1Z" fill="#7c3aed" stroke="#fff" stroke-width="1.2" stroke-linejoin="round"/></svg><em style="background:#7c3aed">Designer</em></span><span class="hx-fg-cursor c2"><svg viewBox="0 0 16 16"><path d="M1 1l5.5 13 2-5.5 5.5-2L1 1Z" fill="#0d99ff" stroke="#fff" stroke-width="1.2" stroke-linejoin="round"/></svg><em style="background:#0d99ff">Developer</em></span><span class="hx-fg-cursor c3"><svg viewBox="0 0 16 16"><path d="M1 1l5.5 13 2-5.5 5.5-2L1 1Z" fill="#f97316" stroke="#fff" stroke-width="1.2" stroke-linejoin="round"/></svg><em style="background:#f97316">Client</em></span><span class="hx-fg-me" id="hxFgMe"><svg viewBox="0 0 16 16"><path d="M1 1l5.5 13 2-5.5 5.5-2L1 1Z" fill="#14ae5c" stroke="#fff" stroke-width="1.2" stroke-linejoin="round"/></svg><em>You</em></span>
                  <span class="hx-fg-comment"><b>R</b><span>Bigger CTA on mobile?</span></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== WHY BOOSTRONIXX ===================== -->
      <section id="why" class="hx-why py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-12 gap-10 lg:gap-16">
          <div class="hx-sticky lg:col-span-5">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">
              <?php echo esc_html( bx_home_text( 'whyus_eyebrow' ) ); ?>
            </p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">
              <?php echo bx_home_heading( bx_home_text( 'whyus_heading' ) ); ?>
            </h2>
            <p class="reveal text-ink-soft mt-5 leading-relaxed max-w-md" data-delay="1">
              <?php echo esc_html( bx_home_text( 'whyus_intro' ) ); ?>
            </p>
            <a
              href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
              class="reveal group btn-glow mt-8 inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"
              data-delay="2"
            >
              <span class="relative z-10 sheen-text">Book your free audit</span>
              <iconify-icon icon="lucide:arrow-right" class="relative z-10" aria-hidden="true"></iconify-icon>
            </a>
          </div>
          <div class="hx-why-grid lg:col-span-7">
            <?php bx_home_render_why_cards(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== WORK ===================== -->
      <section id="work" class="py-20 sm:py-28 bg-ink text-paper">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div
            class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12"
          >
            <div>
              <p
                class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"
              >
                <?php echo esc_html( bx_field( 'work_eyebrow', false, 'Selected work' ) ); ?>
              </p>
              <h2
                class="reveal font-display text-3xl sm:text-5xl tt max-w-xl leading-tight"
              >
                <?php echo bx_home_heading( bx_field( 'work_heading', false, 'Our latest projects' ) ); ?>
              </h2>
            </div>
            <?php
            $bx_wk     = function_exists( 'get_field' ) ? get_field( 'work_button' ) : false;
            $bx_wk_url = ( is_array( $bx_wk ) && ! empty( $bx_wk['url'] ) ) ? $bx_wk['url'] : home_url( '/portfolio/' );
            $bx_wk_txt = ( is_array( $bx_wk ) && ! empty( $bx_wk['title'] ) ) ? $bx_wk['title'] : 'View all projects';
            ?>
            <a
              href="<?php echo esc_url( $bx_wk_url ); ?>"
              class="reveal group btn-glow-light inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"
              data-delay="1"
            >
              <span class="relative z-10 sheen-text-dark"
                ><?php echo esc_html( $bx_wk_txt ); ?></span
              >
              <iconify-icon
                icon="lucide:arrow-right"
                class="relative z-10"
              ></iconify-icon>
            </a>
          </div>
          <div class="grid md:grid-cols-2 gap-6">
            <?php bx_home_render_work(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== OUR PROCESS ===================== -->
      <section id="process" class="hx-process py-20 sm:py-28 bg-surface border-y border-line overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="hx-center-head mx-auto max-w-3xl text-center mb-14">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">
              <?php echo esc_html( bx_home_text( 'process_eyebrow' ) ); ?>
            </p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">
              <?php echo bx_home_heading( bx_home_text( 'process_heading' ) ); ?>
            </h2>
            <p class="reveal text-ink-soft leading-relaxed mt-5 mx-auto max-w-2xl" data-delay="1">
              <?php echo esc_html( bx_home_text( 'process_intro' ) ); ?>
            </p>
          </div>
          <div class="hx-steps-wrap">
            <svg class="hx-path hx-road reveal" viewBox="0 0 1200 120" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M24 24 C 110 24, 180 80, 270 80 S 430 24, 515 24 S 675 80, 761 80 S 920 24, 1006 24 S 1150 56, 1196 44" stroke="#d8d0c3" stroke-width="30" stroke-linecap="round"/><path d="M24 24 C 110 24, 180 80, 270 80 S 430 24, 515 24 S 675 80, 761 80 S 920 24, 1006 24 S 1150 56, 1196 44" stroke="#3a3936" stroke-width="23" stroke-linecap="round"/><path d="M24 24 C 110 24, 180 80, 270 80 S 430 24, 515 24 S 675 80, 761 80 S 920 24, 1006 24 S 1150 56, 1196 44" stroke="#4a4844" stroke-width="13" stroke-linecap="round" opacity=".55"/><path d="M24 24 C 110 24, 180 80, 270 80 S 430 24, 515 24 S 675 80, 761 80 S 920 24, 1006 24 S 1150 56, 1196 44" stroke="#f5f1ea" stroke-width="2" stroke-dasharray="14 12"/><g class="hx-veh"><animateMotion dur="24s" begin="0s" repeatCount="indefinite" rotate="auto" path="M24 24 C 110 24, 180 80, 270 80 S 430 24, 515 24 S 675 80, 761 80 S 920 24, 1006 24 S 1150 56, 1196 44"/><rect x="-18" y="-7.5" width="36" height="13.5" rx="2.6" fill="#ffffff" stroke="#cfc7ba" stroke-width=".6"/><rect x="9" y="-6.3" width="8" height="6" rx="1.6" fill="#a9d6ff"/><rect x="-18" y="0.6" width="36" height="2.3" fill="#e53935"/><path d="M-7 -4.2h2.6v-2.4h2.8v2.4H1v2.8h-2.6V1H-4.4v-2.6H-7z" fill="#e53935"/><rect class="hx-siren" x="-3.5" y="-10" width="7" height="2.6" rx="1.2" fill="#1e88e5"/><circle cx="-10" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-10" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="10" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="10" cy="6.6" r="1" fill="#9a9a9a"/></g><g class="hx-veh"><animateMotion dur="24s" begin="-6s" repeatCount="indefinite" rotate="auto" path="M24 24 C 110 24, 180 80, 270 80 S 430 24, 515 24 S 675 80, 761 80 S 920 24, 1006 24 S 1150 56, 1196 44"/><rect x="-22" y="-7.5" width="44" height="13.5" rx="3" fill="#fbbc04" stroke="#d99a00" stroke-width=".6"/><rect x="-19" y="-5.6" width="6" height="4.4" rx="1" fill="#d6ecff"/><rect x="-11" y="-5.6" width="6" height="4.4" rx="1" fill="#d6ecff"/><rect x="-3" y="-5.6" width="6" height="4.4" rx="1" fill="#d6ecff"/><rect x="5" y="-5.6" width="6" height="4.4" rx="1" fill="#d6ecff"/><rect x="13" y="-5.6" width="7" height="6" rx="1.4" fill="#bfe1ff"/><rect x="-22" y="0.4" width="44" height="1.4" fill="#222"/><text x="-12" y="4.6" font-size="3.2" font-family="Arial" font-weight="700" fill="#222">SCHOOL BUS</text><circle cx="-13" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-13" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="13" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="13" cy="6.6" r="1" fill="#9a9a9a"/></g><g class="hx-veh"><animateMotion dur="24s" begin="-12s" repeatCount="indefinite" rotate="auto" path="M24 24 C 110 24, 180 80, 270 80 S 430 24, 515 24 S 675 80, 761 80 S 920 24, 1006 24 S 1150 56, 1196 44"/><rect x="-22" y="-9" width="30" height="15" rx="1.8" fill="#f5f1ea" stroke="#cfc7ba" stroke-width=".6"/><path d="M-12.5 -5.5h9v8h-9z" fill="#c98a4b"/><path d="M-12.5 -5.5h9l-1.2 2.2h-6.6z" fill="#b5763a"/><path d="M-8 -5.5v8" stroke="#e8c79a" stroke-width=".8"/><path d="M8 -4h7.5l4.5 4.6V6H8z" fill="#fa5539"/><path d="M10 -2.6h5l3 3.2h-8z" fill="#ffd9cf"/><circle cx="-14" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-14" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="-6" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-6" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="13" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="13" cy="6.6" r="1" fill="#9a9a9a"/></g><g class="hx-veh"><animateMotion dur="24s" begin="-18s" repeatCount="indefinite" rotate="auto" path="M24 24 C 110 24, 180 80, 270 80 S 430 24, 515 24 S 675 80, 761 80 S 920 24, 1006 24 S 1150 56, 1196 44"/><rect x="-21" y="-3" width="36" height="9" rx="1.6" fill="#f59e0b" stroke="#c97a06" stroke-width=".6"/><path d="M-14 -3 L4 -16" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"/><path d="M-14 -3 L4 -16" stroke="#7a4d05" stroke-width=".6" stroke-dasharray="1.5 1.5"/><path d="M4 -16 V-9" stroke="#333" stroke-width=".7"/><rect x="2.6" y="-9.5" width="3" height="2" fill="#333"/><path d="M9 -8h7l4 5v9H9z" fill="#ffb020"/><path d="M11 -6.6h4.5l2.8 3.6H11z" fill="#d6ecff"/><path d="M-21 2h36" stroke="#222" stroke-width=".8" stroke-dasharray="2.5 2"/><circle cx="-14" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-14" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="-6" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-6" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="13" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="13" cy="6.6" r="1" fill="#9a9a9a"/></g></svg>
            <div class="hx-mroad" aria-hidden="true"><span class="hx-mv v1"><svg viewBox="-24 -12 48 24"><rect x="-18" y="-7.5" width="36" height="13.5" rx="2.6" fill="#ffffff" stroke="#cfc7ba" stroke-width=".6"/><rect x="9" y="-6.3" width="8" height="6" rx="1.6" fill="#a9d6ff"/><rect x="-18" y="0.6" width="36" height="2.3" fill="#e53935"/><path d="M-7 -4.2h2.6v-2.4h2.8v2.4H1v2.8h-2.6V1H-4.4v-2.6H-7z" fill="#e53935"/><rect class="hx-siren" x="-3.5" y="-10" width="7" height="2.6" rx="1.2" fill="#1e88e5"/><circle cx="-10" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-10" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="10" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="10" cy="6.6" r="1" fill="#9a9a9a"/></svg></span><span class="hx-mv v2"><svg viewBox="-24 -12 48 24"><rect x="-22" y="-7.5" width="44" height="13.5" rx="3" fill="#fbbc04" stroke="#d99a00" stroke-width=".6"/><rect x="-19" y="-5.6" width="6" height="4.4" rx="1" fill="#d6ecff"/><rect x="-11" y="-5.6" width="6" height="4.4" rx="1" fill="#d6ecff"/><rect x="-3" y="-5.6" width="6" height="4.4" rx="1" fill="#d6ecff"/><rect x="5" y="-5.6" width="6" height="4.4" rx="1" fill="#d6ecff"/><rect x="13" y="-5.6" width="7" height="6" rx="1.4" fill="#bfe1ff"/><rect x="-22" y="0.4" width="44" height="1.4" fill="#222"/><text x="-12" y="4.6" font-size="3.2" font-family="Arial" font-weight="700" fill="#222">SCHOOL BUS</text><circle cx="-13" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-13" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="13" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="13" cy="6.6" r="1" fill="#9a9a9a"/></svg></span><span class="hx-mv v3"><svg viewBox="-24 -12 48 24"><rect x="-22" y="-9" width="30" height="15" rx="1.8" fill="#f5f1ea" stroke="#cfc7ba" stroke-width=".6"/><path d="M-12.5 -5.5h9v8h-9z" fill="#c98a4b"/><path d="M-12.5 -5.5h9l-1.2 2.2h-6.6z" fill="#b5763a"/><path d="M-8 -5.5v8" stroke="#e8c79a" stroke-width=".8"/><path d="M8 -4h7.5l4.5 4.6V6H8z" fill="#fa5539"/><path d="M10 -2.6h5l3 3.2h-8z" fill="#ffd9cf"/><circle cx="-14" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-14" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="-6" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-6" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="13" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="13" cy="6.6" r="1" fill="#9a9a9a"/></svg></span><span class="hx-mv v4"><svg viewBox="-24 -12 48 24"><rect x="-21" y="-3" width="36" height="9" rx="1.6" fill="#f59e0b" stroke="#c97a06" stroke-width=".6"/><path d="M-14 -3 L4 -16" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"/><path d="M-14 -3 L4 -16" stroke="#7a4d05" stroke-width=".6" stroke-dasharray="1.5 1.5"/><path d="M4 -16 V-9" stroke="#333" stroke-width=".7"/><rect x="2.6" y="-9.5" width="3" height="2" fill="#333"/><path d="M9 -8h7l4 5v9H9z" fill="#ffb020"/><path d="M11 -6.6h4.5l2.8 3.6H11z" fill="#d6ecff"/><path d="M-21 2h36" stroke="#222" stroke-width=".8" stroke-dasharray="2.5 2"/><circle cx="-14" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-14" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="-6" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="-6" cy="6.6" r="1" fill="#9a9a9a"/><circle cx="13" cy="6.6" r="2.7" fill="#1d1d1d"/><circle cx="13" cy="6.6" r="1" fill="#9a9a9a"/></svg></span></div>
            <ol class="hx-steps">
              <?php bx_home_render_process(); ?>
            </ol>
          </div>
        </div>
      </section>

      <!-- ===================== GOOGLE REVIEWS (slider) ===================== -->
      <?php
      $bx_rv_rating = bx_home_text( 'reviews_rating' );
      $bx_rv_count  = (int) bx_field( 'reviews_count', false, bx_home_default( 'reviews_count' ) );
      $bx_rv_full   = (int) floor( (float) $bx_rv_rating );
      $bx_rv_half   = ( (float) $bx_rv_rating - $bx_rv_full ) >= 0.25;
      ?>
      <section id="reviews" class="hx-reviews py-20 sm:py-28 bg-ink text-paper">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-end mb-12">
            <div class="lg:col-span-7">
              <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">
                <?php echo esc_html( bx_home_text( 'reviews_eyebrow' ) ); ?>
              </p>
              <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">
                <?php echo bx_home_heading( bx_home_text( 'reviews_heading' ) ); ?>
              </h2>
            </div>
            <div class="reveal lg:col-span-5" data-delay="1">
              <div class="hx-rv-sum">
                <div class="hx-rv-sum-score">
                  <span class="hx-rv-sum-num"><?php echo esc_html( $bx_rv_rating ); ?></span>
                  <span class="hx-rv-sum-meta">
                    <span class="hx-rv-stars" role="img" aria-label="<?php echo esc_attr( $bx_rv_rating ); ?> out of 5 stars">
                      <?php
                      for ( $bx_s = 1; $bx_s <= 5; $bx_s++ ) {
                          if ( $bx_s <= $bx_rv_full ) {
                              echo '<iconify-icon icon="material-symbols:star-rounded"></iconify-icon>';
                          } elseif ( $bx_rv_half && $bx_s === $bx_rv_full + 1 ) {
                              echo '<iconify-icon icon="material-symbols:star-half-rounded"></iconify-icon>';
                          } else {
                              echo '<iconify-icon icon="material-symbols:star-rounded" class="off"></iconify-icon>';
                          }
                      }
                      ?>
                    </span>
                    <span class="hx-rv-sum-count"><?php echo esc_html( sprintf( 'Based on %d Google reviews', $bx_rv_count ) ); ?></span>
                  </span>
                </div>
                <div class="hx-rv-sum-actions">
                  <a href="<?php echo esc_url( bx_home_text( 'reviews_profile_url' ) ); ?>" target="_blank" rel="noopener" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium">
                    <span class="relative z-10 sheen-text-dark">See all reviews on Google</span>
                    <iconify-icon icon="lucide:arrow-up-right" class="relative z-10" aria-hidden="true"></iconify-icon>
                  </a>
                  <a href="<?php echo esc_url( bx_home_text( 'reviews_write_url' ) ); ?>" target="_blank" rel="noopener" class="hx-rv-write inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-medium">
                    <iconify-icon icon="lucide:pen-line" aria-hidden="true"></iconify-icon> Write a review
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div id="tViewport">
            <div id="tTrack">
              <?php bx_home_render_reviews(); ?>
            </div>
          </div>
          <div class="flex items-center justify-between gap-4 mt-8">
            <div id="tDots" class="flex items-center gap-2"></div>
            <div class="flex items-center gap-3">
              <button id="tPrev" type="button" aria-label="Previous reviews" class="hx-rv-arrow grid place-items-center h-12 w-12 rounded-full text-xl">
                <iconify-icon icon="lucide:arrow-left" aria-hidden="true"></iconify-icon>
              </button>
              <button id="tNext" type="button" aria-label="Next reviews" class="hx-rv-arrow grid place-items-center h-12 w-12 rounded-full text-xl">
                <iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon>
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== INSIGHTS ===================== -->
      <section id="insights" class="py-20 sm:py-28 bg-surface">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div
            class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12"
          >
            <div>
              <p
                class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"
              >
                <?php echo esc_html( bx_field( 'insights_eyebrow', false, 'Insights' ) ); ?>
              </p>
              <h2
                class="reveal font-display text-3xl sm:text-5xl tt max-w-xl leading-tight"
              >
                <?php echo bx_home_heading( bx_field( 'insights_heading', false, 'Ideas on digital marketing & growth' ) ); ?>
              </h2>
            </div>
            <a
              href="/blog/"
              class="reveal text-sm font-medium underline underline-offset-4 decoration-accent decoration-2"
              data-delay="1"
              >Read the blog
              <iconify-icon
                icon="lucide:arrow-right"
                class="align-middle"
              ></iconify-icon
            ></a>
          </div>
          <div class="grid md:grid-cols-3 gap-6">
            <?php bx_home_render_insights(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== FAQ ===================== -->
      <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
          <div class="text-center mb-12">
            <p
              class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3"
            >
              <?php echo esc_html( bx_field( 'faq_eyebrow', false, 'FAQ' ) ); ?>
            </p>
            <h2
              class="reveal font-display text-3xl sm:text-5xl tt leading-tight"
            >
              <?php echo bx_home_heading( bx_field( 'faq_heading', false, 'Questions, answered' ) ); ?>
            </h2>
          </div>
          <div class="space-y-3">
            <?php bx_home_render_faqs(); ?>
          </div>
        </div>
      </section>

      <!-- ===================== CTA ===================== -->
      <?php
      $bx_cta_btn     = function_exists( 'get_field' ) ? get_field( 'cta_button' ) : false;
      $bx_cta_btn_url = ( is_array( $bx_cta_btn ) && ! empty( $bx_cta_btn['url'] ) ) ? $bx_cta_btn['url'] : home_url( '/contact/' );
      $bx_cta_btn_txt = ( is_array( $bx_cta_btn ) && ! empty( $bx_cta_btn['title'] ) ) ? $bx_cta_btn['title'] : 'Book a Free Strategy Call';
      $bx_cta_phone   = bx_field( 'cta_phone', false, '+91 80582 12202' );
      $bx_cta_tel     = preg_replace( '/[^0-9+]/', '', $bx_cta_phone );
      $bx_cta_email   = bx_field( 'cta_email', false, 'boostronixx@gmail.com' );
      ?>
      <section id="contact" class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div
            class="relative rounded-xl2 bg-ink text-paper px-6 sm:px-16 overflow-hidden"
          >
            <div class="absolute inset-0 grid-lines opacity-[0.06]"></div>
            <div
              class="absolute right-6 top-6 sm:right-12 sm:top-12 h-24 w-24 spin hidden sm:block"
            >
              <svg viewBox="0 0 100 100" class="w-full h-full">
                <defs>
                  <path
                    id="cir2"
                    d="M50,50 m-37,0 a37,37 0 1,1 74,0 a37,37 0 1,1 -74,0"
                  />
                </defs>
                <text
                  font-size="10.5"
                  font-family="Bricolage Grotesque"
                  fill="#fff"
                  letter-spacing="2"
                >
                  <textPath href="#cir2">BOOK A CALL · FREE PLAN ·</textPath>
                </text>
              </svg>
              <span
                class="absolute inset-0 grid place-items-center text-accent text-lg"
                ><iconify-icon icon="lucide:sparkles"></iconify-icon
              ></span>
            </div>
            <div class="relative grid gap-12 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-center">
              <div class="max-w-2xl py-16">
                <h2 class="font-display text-3xl sm:text-6xl tt leading-[1.02]">
                  <?php echo bx_home_heading( bx_field( 'cta_heading', false, 'Ready to build something great together?' ) ); ?>
                </h2>
                <p class="text-paper/70 mt-6 text-lg max-w-xl">
                  <?php echo esc_html( bx_home_text( 'cta_text' ) ); ?>
                </p>
                <div class="flex flex-wrap items-center gap-3 mt-9">
                  <a
                    href="<?php echo esc_url( $bx_cta_btn_url ); ?>"
                    class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"
                  >
                    <span class="relative z-10 sheen-text-light"
                      ><?php echo esc_html( $bx_cta_btn_txt ); ?></span
                    >
                    <iconify-icon
                      icon="lucide:arrow-right"
                      class="relative z-10"
                    ></iconify-icon>
                  </a>
                  <a
                    href="tel:<?php echo esc_attr( $bx_cta_tel ); ?>"
                    class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"
                    ><iconify-icon
                      icon="lucide:phone"
                      class="relative z-10 shrink-0"
                    ></iconify-icon
                    ><span class="relative z-10"><?php echo esc_html( $bx_cta_phone ); ?></span></a
                  >
                </div>
                <p class="text-paper/50 text-sm mt-5">
                  Or email
                  <a
                    href="mailto:<?php echo esc_attr( $bx_cta_email ); ?>"
                    class="text-paper underline underline-offset-4 decoration-accent"
                    ><?php echo esc_html( $bx_cta_email ); ?></a
                  >
                  · <?php echo esc_html( bx_field( 'cta_hours', false, 'Mon–Sat, 9:30 AM–7 PM IST' ) ); ?>
                </p>
              </div>
              <div class="relative overflow-hidden">
                <img width="420" height="377" loading="lazy" decoding="async"
                  src="https://boostronixx.s3.ap-south-1.amazonaws.com/images/cta1.avif"
                  alt="BoostronixX strategy call"
                  class="h-auto md:h-full w-full object-contain object-center"
                />
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- floating WhatsApp (shown once the hero is scrolled past) -->
      <a href="https://wa.me/918058212202" target="_blank" rel="noopener" class="hx-wa-float" id="hxWaFloat" aria-label="Chat on WhatsApp" tabindex="-1">
        <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.01 3 3.3 8.7 3.3 15.73c0 2.25.59 4.44 1.7 6.37L3.2 28.8l6.88-1.8a12.7 12.7 0 0 0 5.96 1.5h.01c7.03 0 12.74-5.7 12.74-12.73 0-3.4-1.32-6.6-3.73-9A12.66 12.66 0 0 0 16.04 3Zm0 23.35h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-4.08 1.07 1.09-3.98-.25-.41a10.56 10.56 0 0 1-1.620-5.6c0-5.85 4.76-10.6 10.62-10.6 2.84 0 5.5 1.1 7.5 3.11a10.53 10.53 0 0 1 3.1 7.5c0 5.85-4.76 10.62-10.56 10.62Zm5.82-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.56-1.58a9.6 9.6 0 0 1-1.77-2.2c-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.340-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65s1.14 3.08 1.3 3.29c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.46.21 2 .13.61-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>
        <span class="hx-wa-tip">Chat on WhatsApp</span>
      </a>
    </main>

<?php
get_footer();
