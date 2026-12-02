<?php
/**
 * Template Name: Portfolio — Kidzee
 *
 * Case study: Kidzee, Alwar — admissions-first preschool website, admission and
 * franchise landing pages, and centre signage in the same style. Kidzee's own
 * purple/yellow shows in the orbs and the client's images; the site accent stays
 * for brand consistency. Photographic slots use bx_ph_figure()/bx_ph_image()
 * (ACF images: kidzee_*). Copy describes the delivered work only: no result
 * figures. Schema: inc/schema/kidzee.json (via bx_page_schema_raw()).
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="top">
      <!-- ===================== HERO ===================== -->
      <section class="relative pt-24 sm:pt-28 pb-12 grid-lines overflow-hidden">
        <span class="orb orb-a" style="width:300px;height:300px;background:#7c3aed;top:-20px;right:-40px"></span>
        <span class="orb orb-b" style="width:240px;height:240px;background:#facc15;bottom:-40px;left:-30px"></span>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <nav class="reveal flex items-center gap-2 text-xs text-ink-soft mb-6" aria-label="Breadcrumb">
            <a href="/" class="hover:text-accent">Home</a>
            <iconify-icon icon="lucide:chevron-right" class="text-sm"></iconify-icon>
            <a href="/portfolio/" class="hover:text-accent">Portfolio</a>
            <iconify-icon icon="lucide:chevron-right" class="text-sm"></iconify-icon>
            <span class="text-ink font-medium">Kidzee</span>
          </nav>

          <div class="grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6">
              <div class="reveal flex flex-wrap items-center gap-2 text-xs mb-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-500/10 text-indigo-700 font-medium px-3 py-1.5"><iconify-icon icon="lucide:backpack"></iconify-icon> Preschool</span>
                <span class="rounded-full border border-line px-3 py-1.5">Admissions Website</span>
                <span class="rounded-full border border-line px-3 py-1.5">Alwar</span>
              </div>
              <h1 class="reveal font-display text-[2.4rem] leading-[1.0] sm:text-6xl tt">
                Preschool admissions, <span class="text-accent">one tap away</span>
              </h1>
              <p class="reveal text-ink-soft mt-5 max-w-lg leading-relaxed" data-delay="1">
                Kidzee is one of India&rsquo;s best-known preschool names, and Alwar parents
                compare preschools on their phones long before they visit one. BoostronixX
                designed the Kidzee Alwar website and admission pages: an enquiry page for
                parents, programme pages from Playgroup to Daycare, a franchise page and the
                Admission Open banners outside the centre. Parents see the same purple and
                yellow from the first search to the school gate.
              </p>
              <div class="reveal flex flex-wrap items-center gap-3 mt-7" data-delay="2">
                <a href="#overview" class="group btn-glow inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><span class="relative z-10 sheen-text">Explore the case study</span><iconify-icon icon="lucide:arrow-down" class="relative z-10"></iconify-icon></a>
                <a href="/industries/schools/" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-6 py-3.5 font-medium"><iconify-icon icon="lucide:school" class="relative z-10 shrink-0"></iconify-icon><span class="relative z-10">School marketing</span></a>
              </div>
            </div>

            <!-- hero art (transparent cut-out: children with the admissions page on a phone) -->
            <div class="lg:col-span-6 reveal flex justify-center" data-delay="1">
              <?php bx_ph_image( 'kidzee_hero_image', 'w-full max-w-[420px] h-auto object-contain', 'Hero render', 'Two Kidzee preschoolers running past a phone showing the preschool admission enquiry page', 420, 620 ); ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== OVERVIEW FACTS ===================== -->
      <section id="overview" class="border-y border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid grid-cols-2 lg:grid-cols-4 gap-px bg-line">
          <div class="reveal bg-surface p-6"><p class="text-xs text-ink-soft">Client</p><p class="font-display text-lg tt mt-1">Kidzee</p></div>
          <div class="reveal bg-surface p-6" data-delay="1"><p class="text-xs text-ink-soft">Category</p><p class="font-display text-lg tt mt-1">Preschool · Early education</p></div>
          <div class="reveal bg-surface p-6" data-delay="2"><p class="text-xs text-ink-soft">Engagement</p><p class="font-display text-lg tt mt-1">Website · Landing pages · Signage</p></div>
          <div class="reveal bg-surface p-6" data-delay="3"><p class="text-xs text-ink-soft">Location</p><p class="font-display text-lg tt mt-1">Alwar, Rajasthan</p></div>
        </div>
      </section>

      <!-- ===================== CHALLENGE ===================== -->
      <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-12 gap-10">
          <div class="lg:col-span-4">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">The challenge</p>
            <h2 class="reveal font-display text-3xl sm:text-4xl tt leading-tight">Win a parent&rsquo;s trust before the first visit</h2>
            <p class="reveal text-ink-soft mt-5 leading-relaxed" data-delay="1">Parents choosing a preschool ask a short list of questions. Is it safe? Who will teach my child? What does a day look like, and can we visit this week? Kidzee needed a site that answers them on a phone in under a minute, then makes booking a visit the easy next step.</p>
          </div>
          <div class="lg:col-span-8 grid sm:grid-cols-2 gap-4">
            <div class="reveal lift rounded-2xl border border-line p-6"><span class="grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl"><iconify-icon icon="lucide:shield-check"></iconify-icon></span><h3 class="font-display text-lg tt mt-4">Earn trust on the first screen</h3><p class="text-ink-soft text-sm mt-1.5">Safety, caring teachers and play-based learning had to show up before a parent decides to scroll or leave.</p></div>
            <div class="reveal lift rounded-2xl border border-line p-6" data-delay="1"><span class="grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl"><iconify-icon icon="lucide:calendar-check"></iconify-icon></span><h3 class="font-display text-lg tt mt-4">Make the visit easy to book</h3><p class="text-ink-soft text-sm mt-1.5">Most parents want to see the classroom before they decide, so booking a school visit had to take a few taps.</p></div>
            <div class="reveal lift rounded-2xl border border-line p-6" data-delay="1"><span class="grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl"><iconify-icon icon="lucide:blocks"></iconify-icon></span><h3 class="font-display text-lg tt mt-4">Explain programmes by age</h3><p class="text-ink-soft text-sm mt-1.5">Playgroup, Nursery, Kindergarten and Daycare each carry their age band, so a parent sees where their child fits.</p></div>
            <div class="reveal lift rounded-2xl border border-line p-6" data-delay="2"><span class="grid place-items-center h-11 w-11 rounded-xl bg-surface text-accent text-xl"><iconify-icon icon="lucide:handshake"></iconify-icon></span><h3 class="font-display text-lg tt mt-4">Serve parents and franchise owners</h3><p class="text-ink-soft text-sm mt-1.5">A parent looking for admission and an entrepreneur looking for a franchise each get their own page and their own form.</p></div>
          </div>
        </div>
      </section>

      <!-- ===================== APPROACH (dark) ===================== -->
      <section class="py-20 sm:py-28 bg-ink text-paper relative overflow-hidden">
        <div class="absolute inset-0 grid-lines-d opacity-60"></div>
        <span class="orb" style="width:320px;height:320px;background:#7c3aed;opacity:.2;top:-60px;left:10%"></span>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="max-w-2xl mb-12">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">Our approach</p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">Bright, simple and built around the enquiry</h2>
            <p class="reveal text-paper/60 mt-5 leading-relaxed" data-delay="1">We kept Kidzee&rsquo;s purple and yellow, picked rounded type and photos of children at play, and planned each page around one action: enquire or book a visit. Our <a href="/services/website-design/" class="text-paper font-medium hover:text-accent">website design</a> team wrote a one-page style guide first, so the website, the landing pages and the centre banners all came out of the same kit.</p>
          </div>
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="reveal rounded-2xl bg-white/5 border border-white/10 p-6"><span class="grid place-items-center h-11 w-11 rounded-xl bg-indigo-500 text-paper text-xl"><iconify-icon icon="lucide:palette"></iconify-icon></span><h3 class="font-display tt mt-4">One style guide</h3><p class="text-paper/55 text-sm mt-1.5">Kidzee&rsquo;s palette, Poppins type and friendly icons in one reference, so a new page or banner matches the last one.</p></div>
            <div class="reveal rounded-2xl bg-white/5 border border-white/10 p-6" data-delay="1"><span class="grid place-items-center h-11 w-11 rounded-xl bg-indigo-500 text-paper text-xl"><iconify-icon icon="lucide:mouse-pointer-click"></iconify-icon></span><h3 class="font-display tt mt-4">Enquiry on every page</h3><p class="text-paper/55 text-sm mt-1.5">An Enquire Now button stays in reach, and the form asks for what the centre needs to call a parent back.</p></div>
            <div class="reveal rounded-2xl bg-white/5 border border-white/10 p-6" data-delay="2"><span class="grid place-items-center h-11 w-11 rounded-xl bg-indigo-500 text-paper text-xl"><iconify-icon icon="lucide:smartphone"></iconify-icon></span><h3 class="font-display tt mt-4">Designed for one hand</h3><p class="text-paper/55 text-sm mt-1.5">Big tap targets and a bottom menu for a parent holding a phone in one hand and a toddler in the other.</p></div>
            <div class="reveal rounded-2xl bg-white/5 border border-white/10 p-6" data-delay="3"><span class="grid place-items-center h-11 w-11 rounded-xl bg-indigo-500 text-paper text-xl"><iconify-icon icon="lucide:images"></iconify-icon></span><h3 class="font-display tt mt-4">Classrooms up front</h3><p class="text-paper/55 text-sm mt-1.5">Photo-led sections and a gallery show creative play, art and storytelling before a parent walks in.</p></div>
          </div>
        </div>
      </section>

      <!-- ===================== FEATURES + CENTRE SIGNAGE ===================== -->
      <section class="py-20 sm:py-28 bg-surface border-y border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 grid lg:grid-cols-2 gap-12 items-center">
          <div>
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">Key features</p>
            <h2 class="reveal font-display text-3xl sm:text-4xl tt leading-tight">From the search result to the school gate</h2>
            <p class="reveal text-ink-soft mt-5 max-w-md leading-relaxed" data-delay="1">We designed both ends of the journey. A parent who found Kidzee online recognises the banners outside the centre, and a parent who walked past a banner finds the same message, colours and Enquire Now button on the site.</p>
            <div class="grid sm:grid-cols-2 gap-3 mt-8">
              <div class="reveal flex items-center gap-3 rounded-xl border border-line bg-paper p-4"><span class="text-accent text-xl"><iconify-icon icon="lucide:clipboard-pen-line"></iconify-icon></span><span class="font-medium text-sm">Admission enquiry form</span></div>
              <div class="reveal flex items-center gap-3 rounded-xl border border-line bg-paper p-4" data-delay="1"><span class="text-accent text-xl"><iconify-icon icon="lucide:blocks"></iconify-icon></span><span class="font-medium text-sm">Programmes by age</span></div>
              <div class="reveal flex items-center gap-3 rounded-xl border border-line bg-paper p-4"><span class="text-accent text-xl"><iconify-icon icon="lucide:map-pin"></iconify-icon></span><span class="font-medium text-sm">Locate the centre</span></div>
              <div class="reveal flex items-center gap-3 rounded-xl border border-line bg-paper p-4" data-delay="1"><span class="text-accent text-xl"><iconify-icon icon="lucide:calendar-check"></iconify-icon></span><span class="font-medium text-sm">Book a school visit</span></div>
              <div class="reveal flex items-center gap-3 rounded-xl border border-line bg-paper p-4"><span class="text-accent text-xl"><iconify-icon icon="lucide:message-square-quote"></iconify-icon></span><span class="font-medium text-sm">Parent testimonials</span></div>
              <div class="reveal flex items-center gap-3 rounded-xl border border-line bg-paper p-4" data-delay="1"><span class="text-accent text-xl"><iconify-icon icon="lucide:store"></iconify-icon></span><span class="font-medium text-sm">Franchise enquiry page</span></div>
            </div>
          </div>
          <!-- centre signage in the website's style -->
          <div class="reveal" data-delay="1">
            <?php bx_ph_figure( 'kidzee_signage_image', 'aspect-[1340/630] bg-surface-2', 'Centre signage', 'Kidzee Alwar preschool centre with Admission Open banners in the website style', 566, 266 ); ?>
            <p class="text-sm text-ink-soft mt-3">Centre signage · Admission Open banners in the same style as the site</p>
          </div>
        </div>
      </section>

      <!-- ===================== SHOWCASE ===================== -->
      <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="max-w-2xl mb-10">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">The showcase</p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">The Kidzee website, screen by screen</h2>
            <p class="reveal text-ink-soft mt-5 leading-relaxed" data-delay="1">Programme cards, the gallery, parent reviews and the admissions banner share one set of colours, shapes and buttons. A parent moves from page to page without having to learn the layout again.</p>
          </div>
          <div class="grid lg:grid-cols-3 gap-5">
            <div class="reveal lg:col-span-2">
              <?php bx_ph_figure( 'kidzee_mobile_image', 'aspect-[16/10] bg-surface-2', 'Mobile screens', 'Kidzee Alwar mobile website screens with programmes, gallery, parent testimonials and the enquiry form', 814, 509 ); ?>
              <p class="text-sm text-ink-soft mt-3">Mobile screens · programmes, gallery, testimonials &amp; enquiry</p>
            </div>
            <div class="reveal" data-delay="1">
              <?php bx_ph_figure( 'kidzee_styleguide_image', 'aspect-[4/5] bg-surface-2', 'Style guide', 'Kidzee website style guide with colour palette, Poppins typography and interface elements', 397, 497 ); ?>
              <p class="text-sm text-ink-soft mt-3">Style guide · palette, type &amp; UI elements</p>
            </div>
          </div>
          <div class="reveal mt-5" data-delay="1">
            <?php bx_ph_figure( 'kidzee_desktop_image', 'aspect-[1800/620] bg-surface-2', 'Desktop homepage', 'Kidzee preschool website homepage on desktop with an Admission Open hero and Enroll Now button', 1232, 424 ); ?>
            <p class="text-sm text-ink-soft mt-3">Desktop homepage · admissions-first hero with Enroll Now</p>
          </div>
        </div>
      </section>

      <?php bx_case_results_section(); ?>

      <!-- ===================== OUTCOMES ===================== -->
      <section class="py-20 sm:py-28 bg-surface border-y border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="max-w-2xl mb-12">
            <p class="reveal text-xs font-medium tracking-[.2em] uppercase text-accent mb-3">The outcome</p>
            <h2 class="reveal font-display text-3xl sm:text-5xl tt leading-tight">A website that feels like a good preschool</h2>
          </div>
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="reveal rounded-2xl bg-paper border border-line p-6"><span class="text-accent text-2xl"><iconify-icon icon="lucide:heart-handshake"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">Warm from the first screen</h3><p class="text-ink-soft text-sm mt-1.5">Parents meet happy children and an Admissions Open message before they scroll.</p></div>
            <div class="reveal rounded-2xl bg-paper border border-line p-6" data-delay="1"><span class="text-accent text-2xl"><iconify-icon icon="lucide:clipboard-check"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">Enquiries in a few taps</h3><p class="text-ink-soft text-sm mt-1.5">A short form and a visible button on each page, built for parents on their phones.</p></div>
            <div class="reveal rounded-2xl bg-paper border border-line p-6" data-delay="2"><span class="text-accent text-2xl"><iconify-icon icon="lucide:book-open"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">Programmes parents understand</h3><p class="text-ink-soft text-sm mt-1.5">Each programme page states the age band and what a child does there, so parents know which class fits.</p></div>
            <div class="reveal rounded-2xl bg-paper border border-line p-6" data-delay="3"><span class="text-accent text-2xl"><iconify-icon icon="lucide:layers"></iconify-icon></span><h3 class="font-display text-lg tt mt-3">One look, online and outside</h3><p class="text-ink-soft text-sm mt-1.5">The website, the landing pages and the centre banners come from the same style guide.</p></div>
          </div>

          <div class="reveal mt-12 rounded-xl2 bg-paper border border-line p-8 sm:p-12 relative overflow-hidden">
            <iconify-icon icon="lucide:quote" class="absolute right-6 top-6 text-6xl text-accent/10"></iconify-icon>
            <p class="font-display text-2xl sm:text-3xl tt leading-snug max-w-3xl relative">&ldquo;We designed for a parent with a toddler on one hip and a phone in the other hand. Each page answers one question and points to the next step.&rdquo;</p>
            <p class="text-ink-soft text-sm mt-5">— BoostronixX · Web &amp; UI/UX Design team</p>
          </div>

          <p class="reveal mt-8 text-sm text-ink-soft">Another Alwar school project: <a href="/portfolio/mount-litera-zee-school/" class="text-ink font-medium hover:text-accent">Mount Litera Zee School</a>, a CBSE school website built around admission enquiries.</p>
        </div>
      </section>

      <!-- ===================== NEXT / CTA ===================== -->
      <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="relative rounded-xl2 bg-ink text-paper px-6 sm:px-16 overflow-hidden">
            <div class="absolute inset-0 grid-lines-d opacity-[0.08]"></div>
            <div class="relative grid gap-12 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-center">
              <div class="relative max-w-2xl py-16">
                <p class="text-xs font-medium tracking-[.2em] uppercase text-accent mb-4">Preschools · Schools · Admissions</p>
                <h2 class="font-display text-3xl sm:text-5xl tt leading-[1.04]">Running a preschool or school?</h2>
                <p class="text-paper/70 mt-5 text-lg max-w-xl">We build admission-focused websites and run the SEO and ads that bring parents to them. Tell us about your next admission season.</p>
                <div class="flex flex-wrap items-center gap-3 mt-9">
                  <a href="/contact/" class="group btn-glow-accent inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><span class="relative z-10 sheen-text-light">Start your project</span><iconify-icon icon="lucide:arrow-right" class="relative z-10"></iconify-icon></a>
                  <a href="/portfolio/" class="group btn-glow-light inline-flex items-center gap-2 rounded-full px-7 py-4 font-medium"><iconify-icon icon="lucide:layout-grid" class="relative z-10 shrink-0"></iconify-icon><span class="relative z-10">All projects</span></a>
                </div>
              </div>
              <?php bx_cta_image( 'kidzee_cta_image', '', false, 'Kidzee franchise page on a phone beside a preschooler on a toy telephone', 420, 525 ); ?>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
get_footer();
