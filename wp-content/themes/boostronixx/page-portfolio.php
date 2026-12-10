<?php
/**
 * Template Name: Portfolio
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="top">
      <!-- ===================== HERO =====================
           Heading + stats, and a deck of real client homepages in browser
           windows (assets/css/portfolio.css + assets/js/portfolio.js). -->
      <?php
      $bx_cs_all = function_exists( 'bx_case_studies' ) ? bx_case_studies() : array();
      $bx_deck   = array();
      $bx_add    = static function ( $key, $img, $sm, $w, $h, $host, $name, $place, $cat, $url, $alt, $cx, $cy ) use ( &$bx_deck ) {
        $bx_deck[] = compact( 'key', 'img', 'sm', 'w', 'h', 'host', 'name', 'place', 'cat', 'url', 'alt', 'cx', 'cy' );
      };
      $bx_cs_one = static function ( $key, $place, $cx, $cy ) use ( $bx_cs_all, $bx_add ) {
        if ( ! isset( $bx_cs_all[ $key ] ) ) {
          return;
        }
        $c = $bx_cs_all[ $key ];
        $bx_add( $key, bx_case_study_img_url( $key, 'hero' ), bx_case_study_img_url( $key, 'hero', true ), 1140, 566, $c['site']['host'], html_entity_decode( $c['name'], ENT_QUOTES, 'UTF-8' ), $place, $c['card']['cat'], '/portfolio/' . $c['slug'] . '/', $c['alts']['hero'], $cx, $cy );
      };
      $bx_img = BX_URI . '/assets/img/';
      $bx_cs_one( 'shyamansh', 'Jaipur', '9.3%', '69.5%' );
      $bx_add( 'kidzee', $bx_img . 'pf-deck-kidzee.webp', $bx_img . 'pf-deck-kidzee-sm.webp', 854, 424, 'Kidzee Preschool, Alwar', 'Kidzee', 'Alwar', 'Preschool', '/portfolio/kidzee/', 'Kidzee preschool website homepage with an Admission Open hero and Enroll Now button', '8.4%', '69.3%' );
      $bx_cs_one( 'national-gears', 'Alwar', '42.7%', '83%' );
      $bx_cs_one( 'gupta-skin-dental', 'Alwar', '22.2%', '64%' );
      $bx_add( 'mlzs', $bx_img . 'pf-deck-mlzs.webp', $bx_img . 'pf-deck-mlzs-sm.webp', 1140, 566, 'mlzsalwar.ac.in', 'Mount Litera Zee School', 'Alwar', 'Education', '/portfolio/mount-litera-zee-school/', 'Mount Litera Zee School Alwar website homepage', '17.3%', '67.5%' );
      $bx_first = $bx_deck[0];
      ?>
      <section class="pfh grid-lines">
        <span class="orb orb-a" style="width:300px;height:300px;background:#fa5539;top:-30px;left:-50px"></span>
        <span class="orb orb-b" style="width:260px;height:260px;background:#ffc59e;bottom:-50px;right:8%"></span>
        <div class="pfh-in mx-auto max-w-7xl px-4 sm:px-6">
          <div class="pfh-grid">
            <div class="pfh-left">
              <nav class="pfh-crumb" aria-label="Breadcrumb">
                <a href="/">Home</a>
                <iconify-icon icon="lucide:chevron-right" class="text-sm"></iconify-icon>
                <span class="text-ink font-medium">Portfolio</span>
              </nav>
              <h1 class="pfh-h1 font-display tt">Proof, Not<br />Promises<span class="text-accent">.</span></h1>
              <p class="pfh-lead">Websites, digital marketing and design from our Jaipur studio, for schools, clinics, real estate firms and manufacturers. These are real projects, running for real businesses today.</p>
              <div class="pfh-ctas">
                <a href="#projects" class="group btn-glow inline-flex items-center gap-2 rounded-full font-medium"><span class="relative z-10 sheen-text">Jump to the work</span><iconify-icon icon="lucide:arrow-down" class="relative z-10"></iconify-icon></a>
                <a href="/contact/" class="group btn-glow-light inline-flex items-center gap-2 rounded-full font-medium"><span class="relative z-10">Start your project</span><iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon></a>
              </div>
              <div class="pfh-stats">
                <div class="pfh-stat"><b><span class="count" data-to="35">35</span>+</b><span>Brands transformed</span></div>
                <div class="pfh-stat"><b><span class="count" data-to="65">65</span>+</b><span>Projects delivered</span></div>
                <div class="pfh-stat"><b><span class="count" data-to="15">15</span>+</b><span>Industries served</span></div>
                <div class="pfh-stat"><b><span class="count" data-to="98">98</span>%</b><span>Client satisfaction</span></div>
              </div>
            </div>

            <div class="pfh-right">
              <div class="pfh-deck" data-pfh-deck role="region" aria-roledescription="carousel" aria-label="Live client websites">
                <div class="pfh-stage">
                  <span class="pfh-floor" aria-hidden="true"></span>
                  <div class="pfh-tilt">
                    <?php foreach ( $bx_deck as $bx_i => $bx_s ) : ?>
                    <div class="pfh-win" data-pos="<?php echo (int) $bx_i; ?>" aria-hidden="<?php echo $bx_i ? 'true' : 'false'; ?>" data-name="<?php echo esc_attr( $bx_s['name'] ); ?>" data-place="<?php echo esc_attr( $bx_s['place'] ); ?>" data-cat="<?php echo esc_attr( $bx_s['cat'] ); ?>" data-url="<?php echo esc_attr( $bx_s['url'] ); ?>" style="--cx:<?php echo esc_attr( $bx_s['cx'] ); ?>;--cy:<?php echo esc_attr( $bx_s['cy'] ); ?>">
                      <div class="pfh-bar">
                        <span class="pfh-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                        <span class="pfh-nav" aria-hidden="true"><iconify-icon icon="lucide:chevron-left"></iconify-icon><iconify-icon icon="lucide:chevron-right"></iconify-icon></span>
                        <span class="pfh-url"><iconify-icon icon="lucide:lock"></iconify-icon><span><?php echo esc_html( $bx_s['host'] ); ?></span></span>
                        <iconify-icon icon="lucide:rotate-cw" aria-hidden="true"></iconify-icon>
                      </div>
                      <div class="pfh-shot">
                        <img src="<?php echo esc_url( $bx_s['img'] ); ?>" srcset="<?php echo esc_url( $bx_s['sm'] ); ?> <?php echo (int) floor( $bx_s['w'] / 2 ); ?>w, <?php echo esc_url( $bx_s['img'] ); ?> <?php echo (int) $bx_s['w']; ?>w" sizes="(min-width: 1280px) 620px, (min-width: 1024px) 48vw, 88vw" width="<?php echo (int) $bx_s['w']; ?>" height="<?php echo (int) $bx_s['h']; ?>" alt="<?php echo esc_attr( $bx_s['alt'] ); ?>" <?php echo $bx_i ? 'loading="lazy" decoding="async"' : 'fetchpriority="high"'; ?> />
                        <span class="pfh-ring" aria-hidden="true"></span>
                        <span class="pfh-cur" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3.6 2.9 20.1 9.6c.9.4.9 1.6-.1 1.9l-6.4 2c-.3.1-.6.4-.7.7l-2 6.4c-.3 1-1.5 1-1.9.1L2.3 4.2c-.4-.8.4-1.6 1.3-1.3Z" fill="#d97757" stroke="#fff" stroke-width="1.6" stroke-linejoin="round"/></svg></span>
                      </div>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
                <div class="pfh-cap">
                  <div class="pfh-cap-txt" aria-live="polite">
                    <p class="pfh-cap-cat"><span class="live inline-block h-1.5 w-1.5 rounded-full bg-accent"></span><span data-pfh-cat><?php echo esc_html( $bx_first['cat'] ); ?></span></p>
                    <p class="pfh-cap-name"><span data-pfh-name><?php echo esc_html( $bx_first['name'] ); ?></span><span data-pfh-place> · <?php echo esc_html( $bx_first['place'] ); ?></span></p>
                  </div>
                  <a class="pfh-cap-link" data-pfh-link href="<?php echo esc_url( $bx_first['url'] ); ?>" aria-label="<?php echo esc_attr( 'View case study: ' . $bx_first['name'] ); ?>">View case study&nbsp;<iconify-icon icon="lucide:arrow-up-right"></iconify-icon></a>
                </div>
                <div class="pfh-prog">
                  <?php foreach ( $bx_deck as $bx_i => $bx_s ) : ?>
                  <button type="button" aria-label="<?php echo esc_attr( 'Show ' . $bx_s['name'] ); ?>" aria-current="<?php echo $bx_i ? 'false' : 'true'; ?>"><i></i></button>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== CATEGORY MARQUEE ===================== -->
      <section class="py-5 border-y border-line bg-surface overflow-hidden">
        <div class="marquee text-ink/60">
          <div class="flex items-center gap-10 pr-10 font-display text-lg tt">
            <span>Brand Identity</span><span class="text-accent">✶</span><span>SaaS Product Design</span><span class="text-accent">✶</span><span>Mobile Apps</span><span class="text-accent">✶</span><span>UI / UX</span><span class="text-accent">✶</span><span>Web Design</span><span class="text-accent">✶</span><span>Digital Marketing</span><span class="text-accent">✶</span>
          </div>
          <div class="flex items-center gap-10 pr-10 font-display text-lg tt" aria-hidden="true">
            <span>Brand Identity</span><span class="text-accent">✶</span><span>SaaS Product Design</span><span class="text-accent">✶</span><span>Mobile Apps</span><span class="text-accent">✶</span><span>UI / UX</span><span class="text-accent">✶</span><span>Web Design</span><span class="text-accent">✶</span><span>Digital Marketing</span><span class="text-accent">✶</span>
          </div>
        </div>
      </section>

      <!-- ===================== WORK GRID (3 per row on desktop, 2 on tablet; pf-grid in portfolio.css) ===================== -->
      <section id="projects" class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="pf-head max-w-2xl mx-auto text-center mb-10 sm:mb-14">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">Selected work</p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">Case Studies from Our Jaipur Studio</h2>
            <p class="reveal text-ink-soft mt-4 leading-relaxed" data-delay="1">A closer look at the brands we&rsquo;ve shaped end to end &mdash; strategy, design and build, from first sketch to live.</p>
          </div>
          <?php
          $bx_pf = array(
            'kidzee' => array(
              'title' => 'Kidzee',
              'cat'   => 'Preschool',
              'desc'  => 'An admissions-first preschool website, landing pages and centre signage for Kidzee in Alwar.',
              'year'  => '',
              'alt'   => 'Kidzee preschool website on two phones beside children colouring at a table',
            ),
            'mount-litera-zee-school' => array(
              'title' => 'Mount Litera Zee School',
              'cat'   => 'Education',
              'desc'  => 'A warm, admissions-focused CBSE school website, branding and SEO.',
              'year'  => '2025',
              'alt'   => 'Mount Litera Zee School Alwar — school website case study cover',
            ),
          );
          // Case studies on the shared template: card text + image come from inc/case-studies.php.
          foreach ( bx_case_studies() as $bx_ck => $bx_cv ) {
            $bx_pf[ $bx_cv['slug'] ] = array(
              'title' => html_entity_decode( $bx_cv['name'], ENT_QUOTES, 'UTF-8' ),
              'cat'   => $bx_cv['card']['cat'],
              'desc'  => $bx_cv['card']['desc'],
              'year'  => '',
              'alt'   => $bx_cv['alts']['card'],
              'img'   => bx_case_study_img_url( $bx_ck, 'card' ),
            );
          }
          $bx_kids  = get_posts( array( 'post_type' => 'page', 'post_parent' => get_the_ID(), 'post_status' => 'publish', 'orderby' => 'menu_order title', 'order' => 'ASC', 'numberposts' => -1 ) );
          $bx_cards = array();
          foreach ( $bx_kids as $bx_kid ) {
            if ( isset( $bx_pf[ $bx_kid->post_name ] ) ) {
              $bx_cards[] = array( 'id' => $bx_kid->ID, 'url' => get_permalink( $bx_kid->ID ), 'm' => $bx_pf[ $bx_kid->post_name ] );
            }
          }
          ?>
          <div class="pf-grid">
            <?php foreach ( $bx_cards as $bx_idx => $bx_c ) : $bx_m = $bx_c['m']; ?>
            <a href="<?php echo esc_url( $bx_c['url'] ); ?>" class="pcard reveal group block"<?php echo ( $bx_idx % 3 ) ? ' data-delay="' . (int) ( $bx_idx % 3 ) . '"' : ''; ?>>
              <div class="pf-media relative overflow-hidden rounded-xl2 border border-line">
                <?php bx_ph_figure( 'portfolio_card_image', 'aspect-[1069/770] bg-surface-2 mb-0', $bx_m['cat'], $bx_m['alt'], 1069, 770, $bx_c['id'], isset( $bx_m['img'] ) ? $bx_m['img'] : '' ); ?>
                <span class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-ink/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none z-[3]"></span>
                <span class="absolute top-4 left-4 z-[4] inline-flex items-center gap-1.5 rounded-full bg-paper/85 backdrop-blur-sm border border-line px-3 py-1.5 text-xs font-medium"><span class="h-1.5 w-1.5 rounded-full bg-accent"></span> <?php echo esc_html( $bx_m['cat'] ); ?></span>
                <?php if ( '' !== $bx_m['year'] ) : ?><span class="absolute top-4 right-4 z-[4] rounded-full bg-ink/65 text-paper backdrop-blur-sm px-3 py-1.5 text-xs font-medium"><?php echo esc_html( $bx_m['year'] ); ?></span><?php endif; ?>
              </div>
              <div class="flex items-start justify-between gap-4 mt-6">
                <div>
                  <h3 class="pf-title font-display text-2xl sm:text-3xl tt group-hover:text-accent transition"><?php echo esc_html( $bx_m['title'] ); ?></h3>
                  <p class="text-ink-soft mt-2 leading-relaxed max-w-sm"><?php echo wp_kses_post( $bx_m['desc'] ); ?></p>
                  <span class="inline-flex items-center gap-1.5 mt-4 text-sm font-medium text-ink group-hover:text-accent transition">View case study <iconify-icon icon="lucide:arrow-right" class="transition-transform group-hover:translate-x-1"></iconify-icon></span>
                </div>
                <span class="parrow shrink-0 grid place-items-center h-12 w-12 rounded-full border border-line"><iconify-icon icon="lucide:arrow-up-right" class="text-lg"></iconify-icon></span>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ===================== CAPABILITIES ===================== -->
      <section class="py-16 sm:py-20 bg-surface border-y border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="max-w-xl mb-10">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">What's inside every project</p>
            <h2 class="reveal font-display text-3xl sm:text-4xl tt leading-tight">From first sketch to live and growing</h2>
          </div>
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="reveal rounded-2xl bg-paper border border-line p-6"><span class="text-accent text-2xl"><iconify-icon icon="lucide:search-check"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">Research</h3><p class="text-ink-soft text-sm mt-1.5">Audience, market and competitor deep-dives.</p></div>
            <div class="reveal rounded-2xl bg-paper border border-line p-6" data-delay="1"><span class="text-accent text-2xl"><iconify-icon icon="lucide:palette"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">Design</h3><p class="text-ink-soft text-sm mt-1.5">Identity, UI/UX and design systems that scale.</p></div>
            <div class="reveal rounded-2xl bg-paper border border-line p-6" data-delay="2"><span class="text-accent text-2xl"><iconify-icon icon="lucide:code-2"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">Build</h3><p class="text-ink-soft text-sm mt-1.5">Fast, responsive websites and product front-ends.</p></div>
            <div class="reveal rounded-2xl bg-paper border border-line p-6" data-delay="3"><span class="text-accent text-2xl"><iconify-icon icon="lucide:trending-up"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">Grow</h3><p class="text-ink-soft text-sm mt-1.5">SEO, social and ads that compound results.</p></div>
          </div>
        </div>
      </section>

      <!-- ===================== CTA ===================== -->
      <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="relative rounded-xl2 bg-ink text-paper px-6 sm:px-16 overflow-hidden">
            <div class="absolute inset-0 grid-lines opacity-[0.06]"></div>
            <div class="absolute right-6 top-6 sm:right-12 sm:top-12 h-24 w-24 spin hidden sm:block">
              <svg viewBox="0 0 100 100" class="w-full h-full"><defs><path id="c2" d="M50,50 m-37,0 a37,37 0 1,1 74,0 a37,37 0 1,1 -74,0" /></defs><text font-size="10.5" font-family="Bricolage Grotesque" fill="#fff" letter-spacing="2"><textPath href="#c2">YOUR PROJECT NEXT · LET'S BUILD ·</textPath></text></svg>
              <span class="absolute inset-0 grid place-items-center text-accent text-lg"><iconify-icon icon="lucide:sparkles"></iconify-icon></span>
            </div>
            <div class="relative grid gap-12 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-center">
            	<div class="relative max-w-2xl py-16">
              <h2 class="font-display text-3xl sm:text-6xl tt leading-[1.02]">Want to be our next case study?</h2>
              <p class="text-paper/70 mt-5 text-lg max-w-xl">Tell us what you're building. We'll bring the strategy, the design and the growth to make it impossible to ignore.</p>
              <div class="flex flex-wrap items-center gap-3 mt-9">
                <a href="/contact/" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light">Start your project</span><iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon></a>
                <a href="/services/" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><iconify-icon icon="lucide:layout-grid" class="relative z-10 shrink-0"></iconify-icon><span class="relative z-10">See our services</span></a>
              </div>
            </div>
            	<?php bx_cta_image( 'portfolio_cta_image', 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/portfolio-cta-image.avif', false, 'BoostronixX portfolio and creative work', 420, 525 ); ?>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
get_footer();
