<?php
/**
 * Template Name: Portfolio — Case Study (shared)
 *
 * One layout for every newer portfolio case study. The page's copy, images
 * and SEO data come from bx_case_studies() in inc/case-studies.php, picked by
 * the page's `_bx_case_study` key. Same sections as the Mount Litera Zee
 * School page: hero, facts, challenge, approach, features, showcase, results,
 * outcome and CTA. Hero content is not wrapped in .reveal so it paints at once.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bx_key = bx_case_study_key( get_queried_object_id() );
if ( '' === $bx_key ) {
	get_template_part( 'page' );
	return;
}
$bx_cs   = bx_case_studies()[ $bx_key ];
$bx_kses = static function ( $html ) {
	return wp_kses_post( $html );
};
$bx_d    = static function ( $i ) {
	return $i ? ' data-delay="' . (int) $i . '"' : '';
};

get_header();
?>

<main id="top">
      <!-- ===================== HERO ===================== -->
      <section class="relative pt-24 sm:pt-28 pb-12 grid-lines overflow-hidden">
        <span class="orb orb-a" style="width:300px;height:300px;background:<?php echo esc_attr( $bx_cs['orbs'][0] ); ?>;top:-20px;right:-40px"></span>
        <span class="orb orb-b" style="width:240px;height:240px;background:<?php echo esc_attr( $bx_cs['orbs'][1] ); ?>;bottom:-40px;left:-30px"></span>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <nav class="flex items-center gap-2 text-xs text-ink-soft mb-6" aria-label="Breadcrumb">
            <a href="/" class="hover:text-accent">Home</a>
            <iconify-icon icon="lucide:chevron-right" class="text-sm"></iconify-icon>
            <a href="/portfolio/" class="hover:text-accent">Portfolio</a>
            <iconify-icon icon="lucide:chevron-right" class="text-sm"></iconify-icon>
            <span class="text-ink font-medium"><?php echo $bx_kses( $bx_cs['name'] ); ?></span>
          </nav>

          <div class="grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6">
              <div class="flex flex-wrap items-center gap-2 text-xs mb-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-accent/10 text-ink font-medium px-3 py-1.5"><iconify-icon icon="<?php echo esc_attr( $bx_cs['cat'][0] ); ?>" class="text-accent"></iconify-icon> <?php echo esc_html( $bx_cs['cat'][1] ); ?></span>
                <span class="rounded-full border border-line px-3 py-1.5"><?php echo esc_html( $bx_cs['type'] ); ?></span>
              </div>
              <h1 class="font-display text-[2.4rem] leading-[1.0] sm:text-6xl tt"><?php echo $bx_kses( $bx_cs['h1'] ); ?></h1>
              <p class="text-ink-soft mt-5 max-w-lg leading-relaxed"><?php echo $bx_kses( $bx_cs['intro'] ); ?></p>
              <div class="flex flex-wrap items-center gap-3 mt-7">
                <a href="#overview" class="group btn-glow inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><span class="relative z-10 sheen-text">Explore the case study</span><iconify-icon icon="lucide:arrow-down" class="relative z-10"></iconify-icon></a>
                <a href="<?php echo esc_url( $bx_cs['site']['url'] ); ?>" target="_blank" rel="noopener" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><iconify-icon icon="lucide:external-link" class="relative z-10 shrink-0"></iconify-icon><span class="relative z-10">Visit the live website</span></a>
              </div>
            </div>

            <!-- hero: live website in a browser frame -->
            <div class="lg:col-span-6">
              <div class="rounded-xl2 bg-[#0e1016] border border-white/10 p-3 shadow-[0_50px_100px_-50px_rgba(10,12,22,.6)] overflow-hidden">
                <div class="flex items-center gap-1.5 px-2 py-2">
                  <span class="h-2.5 w-2.5 rounded-full bg-white/15"></span><span class="h-2.5 w-2.5 rounded-full bg-white/15"></span><span class="h-2.5 w-2.5 rounded-full bg-white/15"></span>
                  <span class="ml-3 flex-1 rounded-full bg-white/6 px-3 py-1 text-[10px] text-paper/60 flex items-center gap-1.5"><iconify-icon icon="lucide:lock" class="text-accent"></iconify-icon> <?php echo esc_html( $bx_cs['site']['host'] ); ?></span>
                </div>
                <?php bx_case_study_figure( $bx_key, 'hero', 'aspect-[1280/635] !rounded-xl !bg-[#12141d]', 1140, 566, '(min-width: 1280px) 600px, (min-width: 1024px) 48vw, 94vw', true ); ?>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== OVERVIEW FACTS ===================== -->
      <section id="overview" class="border-y border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid grid-cols-2 lg:grid-cols-4 gap-px bg-line">
          <?php foreach ( $bx_cs['facts'] as $bx_i => $bx_f ) : ?>
          <div class="reveal bg-surface p-6"<?php echo $bx_d( $bx_i ); ?>><p class="text-xs text-ink-soft"><?php echo esc_html( $bx_f[0] ); ?></p><p class="font-display text-lg tt mt-1"><?php echo $bx_kses( $bx_f[1] ); ?></p></div>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- ===================== CHALLENGE ===================== -->
      <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-12 gap-10">
          <div class="lg:col-span-4">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">The challenge</p>
            <h2 class="reveal font-display text-3xl sm:text-4xl tt leading-tight"><?php echo $bx_kses( $bx_cs['challenge']['h2'] ); ?></h2>
            <p class="reveal text-ink-soft mt-5 leading-relaxed" data-delay="1"><?php echo $bx_kses( $bx_cs['challenge']['p'] ); ?></p>
          </div>
          <div class="lg:col-span-8 grid sm:grid-cols-2 gap-4">
            <?php foreach ( $bx_cs['challenge']['cards'] as $bx_i => $bx_c ) : ?>
            <div class="reveal lift rounded-2xl border border-line p-6"<?php echo $bx_d( (int) ceil( $bx_i / 2 ) ); ?>><span class="grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl"><iconify-icon icon="<?php echo esc_attr( $bx_c[0] ); ?>"></iconify-icon></span><h3 class="font-display text-lg tt mt-4"><?php echo $bx_kses( $bx_c[1] ); ?></h3><p class="text-ink-soft text-sm mt-1.5"><?php echo $bx_kses( $bx_c[2] ); ?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ===================== APPROACH (dark) ===================== -->
      <section class="py-20 sm:py-28 bg-ink text-paper relative overflow-hidden">
        <div class="absolute inset-0 grid-lines-d opacity-60"></div>
        <span class="orb" style="width:320px;height:320px;background:#fa5539;opacity:.2;top:-60px;right:8%"></span>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="max-w-2xl mb-12">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">The approach</p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo $bx_kses( $bx_cs['approach']['h2'] ); ?></h2>
            <p class="reveal text-paper/60 mt-5 leading-relaxed" data-delay="1"><?php echo $bx_kses( $bx_cs['approach']['p'] ); ?></p>
          </div>
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ( $bx_cs['approach']['cards'] as $bx_i => $bx_c ) : ?>
            <div class="reveal rounded-2xl bg-white/5 border border-white/10 p-6"<?php echo $bx_d( $bx_i ); ?>><span class="grid place-items-center h-11 w-11 rounded-xl bg-accent text-paper text-xl"><iconify-icon icon="<?php echo esc_attr( $bx_c[0] ); ?>"></iconify-icon></span><h3 class="font-display tt mt-4"><?php echo $bx_kses( $bx_c[1] ); ?></h3><p class="text-paper/55 text-sm mt-1.5"><?php echo $bx_kses( $bx_c[2] ); ?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ===================== FEATURES ===================== -->
      <section class="py-20 sm:py-28 bg-surface border-y border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-2 gap-12 items-center">
          <div>
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">Key features</p>
            <h2 class="reveal font-display text-3xl sm:text-4xl tt leading-tight"><?php echo $bx_kses( $bx_cs['features']['h2'] ); ?></h2>
            <p class="reveal text-ink-soft mt-5 max-w-md leading-relaxed" data-delay="1"><?php echo $bx_kses( $bx_cs['features']['p'] ); ?></p>
            <div class="grid sm:grid-cols-2 gap-3 mt-8">
              <?php foreach ( $bx_cs['features']['chips'] as $bx_i => $bx_c ) : ?>
              <div class="reveal flex items-center gap-3 rounded-xl border border-line bg-paper p-4"<?php echo $bx_d( $bx_i % 2 ); ?>><span class="text-accent text-xl"><iconify-icon icon="<?php echo esc_attr( $bx_c[0] ); ?>"></iconify-icon></span><span class="font-medium text-sm"><?php echo $bx_kses( $bx_c[1] ); ?></span></div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="reveal" data-delay="1">
            <?php bx_case_study_figure( $bx_key, 'features', 'aspect-[1076/869] bg-surface-2', 1184, 956, '(min-width: 1280px) 600px, (min-width: 1024px) 46vw, 94vw' ); ?>
          </div>
        </div>
      </section>

      <!-- ===================== SHOWCASE ===================== -->
      <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="max-w-2xl mb-10">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">The showcase</p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo $bx_kses( $bx_cs['showcase']['h2'] ); ?></h2>
            <p class="reveal text-ink-soft mt-5 leading-relaxed" data-delay="1"><?php echo $bx_kses( $bx_cs['showcase']['p'] ); ?></p>
          </div>
          <div class="grid lg:grid-cols-3 gap-5">
            <div class="reveal lg:col-span-2">
              <?php bx_case_study_figure( $bx_key, 'website', 'aspect-[16/10] bg-surface-2', 1630, 1018, '(min-width: 1280px) 820px, (min-width: 1024px) 64vw, 94vw' ); ?>
              <p class="text-sm text-ink-soft mt-3"><?php echo $bx_kses( $bx_cs['showcase']['website'] ); ?></p>
            </div>
            <div class="reveal" data-delay="1">
              <?php bx_case_study_figure( $bx_key, 'mobile', 'aspect-[4/5] bg-surface-2', 792, 992, '(min-width: 1280px) 400px, (min-width: 1024px) 31vw, 94vw' ); ?>
              <p class="text-sm text-ink-soft mt-3"><?php echo $bx_kses( $bx_cs['showcase']['mobile'] ); ?></p>
            </div>
          </div>
          <div class="reveal mt-5" data-delay="1">
            <?php bx_case_study_figure( $bx_key, 'wide', 'aspect-[16/7] bg-surface-2', 2464, 1080, '(min-width: 1280px) 1232px, 94vw' ); ?>
            <p class="text-sm text-ink-soft mt-3"><?php echo $bx_kses( $bx_cs['showcase']['wide'] ); ?></p>
          </div>
        </div>
      </section>

      <?php bx_case_results_section(); ?>

      <!-- ===================== OUTCOME ===================== -->
      <section class="py-20 sm:py-28 bg-surface border-y border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="max-w-2xl mb-12">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">The outcome</p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight"><?php echo $bx_kses( $bx_cs['outcome']['h2'] ); ?></h2>
          </div>
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ( $bx_cs['outcome']['cards'] as $bx_i => $bx_c ) : ?>
            <div class="reveal rounded-2xl bg-paper border border-line p-6"<?php echo $bx_d( $bx_i ); ?>><span class="text-accent text-2xl"><iconify-icon icon="<?php echo esc_attr( $bx_c[0] ); ?>"></iconify-icon></span><h3 class="font-display text-lg tt mt-3"><?php echo $bx_kses( $bx_c[1] ); ?></h3><p class="text-ink-soft text-sm mt-1.5"><?php echo $bx_kses( $bx_c[2] ); ?></p></div>
            <?php endforeach; ?>
          </div>

          <div class="reveal mt-12 rounded-xl2 bg-paper border border-line p-8 sm:p-12 relative overflow-hidden">
            <iconify-icon icon="lucide:quote" class="absolute right-6 top-6 text-6xl text-accent/10"></iconify-icon>
            <p class="font-display text-2xl sm:text-3xl tt leading-snug max-w-3xl relative">&ldquo;<?php echo $bx_kses( $bx_cs['outcome']['quote'] ); ?>&rdquo;</p>
            <p class="text-ink-soft text-sm mt-5">— BoostronixX · Web Design team</p>
          </div>
        </div>
      </section>

      <!-- ===================== NEXT / CTA ===================== -->
      <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="relative rounded-xl2 bg-ink text-paper px-6 sm:px-16 overflow-hidden">
            <div class="absolute inset-0 grid-lines-d opacity-[0.08]"></div>
            <div class="relative grid gap-12 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-center">
              <div class="relative max-w-2xl py-16">
                <p class="text-xs font-medium tracking-[.2em] uppercase text-accent mb-4"><?php echo $bx_kses( $bx_cs['cta']['kicker'] ); ?></p>
                <h2 class="font-display text-3xl sm:text-5xl tt leading-[1.04]"><?php echo $bx_kses( $bx_cs['cta']['h2'] ); ?></h2>
                <p class="text-paper/70 mt-5 text-lg max-w-xl"><?php echo $bx_kses( $bx_cs['cta']['p'] ); ?></p>
                <div class="flex flex-wrap items-center gap-3 mt-9">
                  <a href="/contact/" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light">Start your project</span><iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon></a>
                  <a href="<?php echo esc_url( $bx_cs['cta']['link'][0] ); ?>" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><iconify-icon icon="<?php echo esc_attr( $bx_cs['cta']['link'][1] ); ?>" class="relative z-10 shrink-0"></iconify-icon><span class="relative z-10"><?php echo esc_html( $bx_cs['cta']['link'][2] ); ?></span></a>
                </div>
              </div>
              <?php bx_case_study_cta_image( $bx_key ); ?>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
get_footer();
