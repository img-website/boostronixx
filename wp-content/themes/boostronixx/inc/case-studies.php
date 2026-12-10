<?php
/**
 * Portfolio case studies that share one template (page-case-study.php).
 *
 * Each case study's copy, image alt text, SEO fields and schema subject live
 * in bx_case_studies(), keyed by a short case key. A page shows a case study
 * when its `_bx_case_study` meta holds that key (set by the one-time setup
 * below); the page slug is only a fallback, so renaming a page never breaks it.
 *
 * Images ship with the theme as assets/img/cs-{key}-{slot}.webp (plus a
 * half-width -sm copy for srcset). The ACF fields in inc/acf/case-study.php
 * can override any slot from wp-admin.
 *
 * Copy rule: describe the delivered work and the client's own published facts
 * only. No invented results, figures or quotes from the client.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All case studies on the shared template.
 *
 * @return array<string,array>
 */
function bx_case_studies() {
	return array(

		/* ------------------------------------------------------------------
		 * Shyamansh Group, Jaipur (real estate).
		 * ---------------------------------------------------------------- */
		'shyamansh'         => array(
			'slug'      => 'shyamansh-real-estate-website',
			'list'      => 'Shyamansh Group, Jaipur — real estate project-showcase website',
			'name'      => 'Shyamansh Group',
			'site'      => array( 'url' => 'https://shyamanshgroup.in/', 'host' => 'shyamanshgroup.in' ),
			'orbs'      => array( '#fa5539', '#ffb4a2' ),
			'cat'       => array( 'lucide:building-2', 'Real Estate' ),
			'type'      => 'Project Showcase Website',
			'h1'        => 'Real Estate Website Design for <span class="text-accent">13 Jaipur Projects</span>',
			'intro'     => 'Shyamansh Group markets 13 residential projects across Jaipur: flats, duplex villas and a furnished kothi, from Vaishali Nagar to Ajmer Road. We designed and built a website where buyers can browse every project, see which ones are still open for booking, and start a WhatsApp chat without filling in a form.',
			'facts'     => array(
				array( 'Client', 'Shyamansh Group' ),
				array( 'Category', 'Real Estate · Residential' ),
				array( 'Engagement', 'Website Design · Development' ),
				array( 'Location', 'Jaipur, Rajasthan' ),
			),
			'challenge' => array(
				'h2'    => 'Thirteen Projects and a Buyer Short on Time',
				'p'     => 'Most home buyers shortlist on a phone, flicking between several builder and broker sites at once. A site that hides unit sizes behind a form, or lists every project in one long scroll, loses them in seconds. Shyamansh needed each project to be easy to find, easy to compare and easy to ask about.',
				'cards' => array(
					array( 'lucide:layers', 'Many projects, one list', 'Flats, duplex villas and a furnished kothi, all at different stages, had to sit side by side without turning into a wall of photos.' ),
					array( 'lucide:badge-check', 'Proof before the phone call', 'Buyers want the RERA number, approvals and unit sizes up front. If they have to ask, plenty of them simply don’t.' ),
					array( 'lucide:hard-hat', 'Homes still going up', 'Most of the portfolio is under construction, so booking and construction-linked payments had to be explained in plain words.' ),
					array( 'lucide:message-circle', 'Enquiries that actually happen', 'Long forms get abandoned on mobile. In India, the quickest route from interest to a conversation is WhatsApp.' ),
				),
			),
			'approach'  => array(
				'h2'    => 'Designed Like a Sales Gallery, Not a Brochure',
				'p'     => 'We treated the homepage the way a good site office treats a walk-in: a calm welcome, the current projects on the table, and someone ready to talk. Deep navy and gold set a premium tone without shouting, and every project page follows the same order, so comparing two of them takes seconds.',
				'cards' => array(
					array( 'lucide:palette', 'Navy and gold, used sparingly', 'A quiet premium palette and serif headlines that leave room for the project photography.' ),
					array( 'lucide:list-filter', 'Filter by stage', 'All, Ongoing &amp; Bookings Open, Completed. One tap narrows the list to homes a buyer can still book.' ),
					array( 'lucide:layout-template', 'One layout for every project', 'Location, BHK mix, unit sizes, amenities and RERA details appear in the same place on each project page.' ),
					array( 'lucide:wallet', 'Payments, step by step', '“Book today. Pay as your home rises.” Four short steps explain construction-linked payments before anyone has to ask.' ),
				),
			),
			'features'  => array(
				'h2'    => 'Everything a Buyer Checks Before a Site Visit',
				'p'     => 'Under the navy and gold sits the practical layer a real estate website needs when most of the homes are still being built. It works on a phone first, because that’s where most property searches start. This is the kind of <a href="/services/website-design/" class="underline underline-offset-4 decoration-accent hover:text-accent">website design and development</a> we do for builders and property firms.',
				'chips' => array(
					array( 'lucide:list-filter', 'Project filters by stage' ),
					array( 'lucide:badge-check', 'RERA &amp; approval details' ),
					array( 'lucide:ruler', 'BHK mix &amp; unit sizes' ),
					array( 'lucide:wallet', 'Payment plan explainer' ),
					array( 'lucide:trees', 'Amenities per project' ),
					array( 'lucide:message-circle', 'One-tap WhatsApp enquiry' ),
				),
			),
			'showcase'  => array(
				'h2'      => 'A Homepage that Opens Straight onto the Projects',
				'p'       => 'The hero carries one line, “Live where every view feels considered,” and then gets out of the way. Directly below it, a strip answers a buyer’s first four questions: how many projects, which city, what sizes, and how to ask.',
				'website' => 'Lifestyle imagery that sells the home, not only the floor plan',
				'mobile'  => 'Project list with stage filters on mobile',
				'wide'    => 'Project list, payment plan and amenities, designed for a small screen',
			),
			'outcome'   => array(
				'h2'    => 'A Website the Sales Team Can Share with Confidence',
				'cards' => array(
					array( 'lucide:layout-grid', 'Every project in one place', 'Ongoing and completed projects, browsable from a single page with simple filters.' ),
					array( 'lucide:shield-check', 'Trust shown, not claimed', 'RERA and approval details sit on the project pages, right where buyers look for them.' ),
					array( 'lucide:message-circle', 'A shorter path to a conversation', 'WhatsApp from any page, so interest becomes a chat instead of a half-filled form.' ),
					array( 'lucide:smartphone', 'Built for the phone', 'Filters, project cards and payment steps designed for a small screen first.' ),
				),
				'quote' => 'Nobody buys a flat from a website. They buy it after a site visit and a few honest conversations. Our job was to make sure Shyamansh gets more of those conversations.',
			),
			'cta'       => array(
				'kicker' => 'Real estate · Project websites · Enquiries',
				'h2'     => 'Selling Homes that Are Still Going Up?',
				'p'      => 'We design real estate websites and run the marketing that brings serious buyers to them, for builders, developers and channel partners in Jaipur.',
				'link'   => array( '/industries/real-estate/', 'lucide:building-2', 'Real estate marketing' ),
			),
			'alts'      => array(
				'hero'     => 'Shyamansh Group real estate website homepage designed by BoostronixX',
				'features' => 'Home buyer browsing Shyamansh Group projects on a phone outside an apartment complex',
				'website'  => 'Modern apartment interior with a dining area and floating staircase',
				'mobile'   => 'Shyamansh Group project list on mobile, showing Krishna Kunj Heights and stage filters',
				'wide'     => 'Three mobile screens from the Shyamansh Group website: project list, payment plan steps and amenities',
				'cta'      => 'Start a real estate website project with BoostronixX',
				'card'     => 'Shyamansh Group real estate website screens on three phones',
			),
			'card'      => array(
				'cat'  => 'Real Estate',
				'desc' => 'A project-showcase website for a Jaipur real estate firm, with stage filters, RERA details and WhatsApp enquiry.',
			),
			'seo'       => array(
				'title'    => 'Shyamansh Group — Real Estate Website Design | Case Study',
				'og_title' => 'Real Estate Website Design for Shyamansh Group, Jaipur',
				'desc'     => 'How we designed a project-showcase website for Shyamansh Group, Jaipur: 13 residential projects, stage filters, RERA details and WhatsApp enquiry.',
				'focus'    => 'real estate website design',
				'keywords' => array( 'real estate website design', 'real estate website design Jaipur', 'builder website design', 'property project website', 'real estate website with WhatsApp enquiry' ),
			),
			'about'     => array(
				'@type'   => 'LocalBusiness',
				'name'    => 'Shyamansh Group',
				'url'     => 'https://shyamanshgroup.in/',
				'address' => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => 'Jaipur',
					'addressRegion'   => 'Rajasthan',
					'addressCountry'  => 'IN',
				),
			),
		),

		/* ------------------------------------------------------------------
		 * National Gears, Alwar (industrial manufacturing).
		 * ---------------------------------------------------------------- */
		'national-gears'    => array(
			'slug'      => 'national-gears-manufacturer-website',
			'list'      => 'National Gears, Alwar — B2B gear manufacturer website',
			'name'      => 'National Gears',
			'site'      => array( 'url' => 'https://nationalgears.in/', 'host' => 'nationalgears.in' ),
			'orbs'      => array( '#fa5539', '#ffb4a2' ),
			'cat'       => array( 'lucide:cog', 'Manufacturing' ),
			'type'      => 'B2B Website',
			'h1'        => 'Manufacturing Website Design for <span class="text-accent">a Precision Gear Maker</span>',
			'intro'     => 'National Gears has been making gears in Alwar since 1997: spur, helical, ring and hydraulic pump gears, spline shafts and worm wheels for agricultural equipment, cars, railways and three-wheelers. We designed and built a B2B website that shows buyers and OEM engineers what the plant can make, how it is certified, and where it is heading next.',
			'facts'     => array(
				array( 'Client', 'National Gears' ),
				array( 'Category', 'Industrial · Gear Manufacturing' ),
				array( 'Engagement', 'Website Design · Development' ),
				array( 'Location', 'Alwar, Rajasthan' ),
			),
			'challenge' => array(
				'h2'    => 'Buyers Who Read Spec Sheets, Not Slogans',
				'p'     => 'A purchase manager or design engineer looking for a gear supplier is checking capability, not adjectives. What can you machine, to what accuracy, under which certification, and who already trusts you with their parts? Plenty of manufacturer websites still bury those answers in a PDF brochure. National Gears needed them on the page.',
				'cards' => array(
					array( 'lucide:boxes', 'A wide product range', 'Nine product families, from spur gears to bull gears and worm shafts, each needing a clear place of its own.' ),
					array( 'lucide:badge-check', 'Credentials at a glance', 'ISO 9001:2015 certification and almost three decades in the trade had to show up in the first scroll.' ),
					array( 'lucide:globe', 'Buyers far from Alwar', 'OEM and export buyers judge a supplier by its website long before they plan a visit to the plant.' ),
					array( 'lucide:ruler', 'Technical, but readable', 'Enough detail to satisfy an engineer, without losing the purchase manager reading on a phone.' ),
				),
			),
			'approach'  => array(
				'h2'    => 'Built Like a Spec Sheet, Paced Like a Story',
				'p'     => 'We kept the look honest to the shop floor: dark steel tones, machined-gear textures and one strong orange saved for actions. The site follows the order in which a buyer qualifies a supplier: products first, then industries served, then quality, then the people and history behind the plant.',
				'cards' => array(
					array( 'lucide:boxes', 'Products as a catalogue', 'Each gear family has its own entry, so a buyer can go straight to the part type they need.' ),
					array( 'lucide:factory', 'Industries served', 'Agricultural equipment, cars, railways and three-wheelers, so visitors spot their own sector quickly.' ),
					array( 'lucide:history', 'A timeline worth reading', 'From the 1997 start to the 2023 milestone of 1,200+ hydraulic pump gear models and global exports.' ),
					array( 'lucide:file-down', 'Specs and brochure on hand', 'Technical specs and the brochure sit one click from the hero, ready to forward to a colleague.' ),
				),
			),
			'features'  => array(
				'h2'    => 'What a Buyer Needs Before Asking for a Quote',
				'p'     => 'The site does the slow part of supplier qualification for National Gears. It answers the standard questions up front, so the first call can be about drawings and quantities instead of basics. It’s the same <a href="/services/website-design/" class="underline underline-offset-4 decoration-accent hover:text-accent">website design</a> process we follow for every B2B and industrial client.',
				'chips' => array(
					array( 'lucide:boxes', 'Product catalogue' ),
					array( 'lucide:badge-check', 'ISO 9001:2015 badge' ),
					array( 'lucide:factory', 'Industries served' ),
					array( 'lucide:history', 'Company timeline' ),
					array( 'lucide:file-down', 'Brochure download' ),
					array( 'lucide:search', 'Technical spec search' ),
				),
			),
			'showcase'  => array(
				'h2'      => 'Heavy Industry, Light on the Page',
				'p'       => 'The hero pairs the ISO badge with two clear actions, Explore Products and Technical Specs. Further down, the expansion plan (an induction heat treatment plant, tooth grinding to DIN Class 5 and more CNC cylindrical grinding) tells OEM buyers the plant is still investing.',
				'website' => 'The Alwar plant, which anchors the 1997 chapter of the company timeline',
				'mobile'  => 'The mobile homepage, with products and technical specs a tap away',
				'wide'    => 'Mobile screens: homepage, products, industries served, company timeline and expansion plan',
			),
			'outcome'   => array(
				'h2'    => 'A Supplier Website that Earns the First Call',
				'cards' => array(
					array( 'lucide:badge-check', 'Credentials up front', 'Certification, history and plant capability are visible without opening a brochure.' ),
					array( 'lucide:boxes', 'A catalogue, not a list', 'Nine product families laid out so buyers find their part type in a couple of taps.' ),
					array( 'lucide:globe', 'Ready for export buyers', 'A clear, English-first site that reads as credible to OEM and overseas buyers.' ),
					array( 'lucide:trending-up', 'Room to grow', 'The timeline and expansion plan give new capability a place to show up as it comes online.' ),
				),
				'quote' => 'Gear buyers are engineers. They’ll forgive plain design, but never a vague claim. So we let the product range, the certification and the plant do the talking.',
			),
			'cta'       => array(
				'kicker' => 'Manufacturing · B2B websites · Export enquiries',
				'h2'     => 'Is Your Website Selling What Your Plant Can Make?',
				'p'      => 'We design B2B websites for manufacturers and industrial suppliers, from product catalogues to enquiry forms, so buyers understand your capability before the first call.',
				'link'   => array( '/services/website-design/', 'lucide:monitor-smartphone', 'Website design services' ),
			),
			'alts'      => array(
				'hero'     => 'National Gears manufacturer website homepage designed by BoostronixX',
				'features' => 'Worm wheels, helical gears and spur gears made by National Gears on display',
				'website'  => 'National Gears manufacturing plant building in Alwar',
				'mobile'   => 'Engineers inspecting gears beside a screen showing the National Gears mobile website',
				'wide'     => 'Five mobile screens from the National Gears website: homepage, products, industries served, timeline and expansion plan',
				'cta'      => 'Start a manufacturing website project with BoostronixX',
				'card'     => 'National Gears website screens on mobile',
			),
			'card'      => array(
				'cat'  => 'Manufacturing',
				'desc' => 'A B2B website for an ISO-certified gear manufacturer in Alwar: product range, industries served and plant story.',
			),
			'seo'       => array(
				'title'    => 'National Gears — Manufacturing Website Design | Case Study',
				'og_title' => 'Manufacturing Website Design for National Gears, Alwar',
				'desc'     => 'How we built a B2B website for National Gears, an ISO 9001:2015 gear maker in Alwar: product range, industries served, company timeline and spec search.',
				'focus'    => 'manufacturing website design',
				'keywords' => array( 'manufacturing website design', 'industrial website design', 'gear manufacturer website', 'B2B manufacturing website', 'manufacturer website design India' ),
			),
			'about'     => array(
				'@type'   => 'Organization',
				'name'    => 'National Gears',
				'url'     => 'https://nationalgears.in/',
				'address' => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => 'Alwar',
					'addressRegion'   => 'Rajasthan',
					'addressCountry'  => 'IN',
				),
			),
		),

		/* ------------------------------------------------------------------
		 * Gupta Skin & Dental Hospital, Alwar (healthcare).
		 * ---------------------------------------------------------------- */
		'gupta-skin-dental' => array(
			'slug'      => 'gupta-skin-dental-hospital-website',
			'list'      => 'Gupta Skin & Dental Hospital, Alwar — skin and dental clinic website',
			'name'      => 'Gupta Skin &amp; Dental Hospital',
			'site'      => array( 'url' => 'https://www.guptaskinhospital.in/', 'host' => 'guptaskinhospital.in' ),
			'orbs'      => array( '#fa5539', '#ffb4a2' ),
			'cat'       => array( 'lucide:stethoscope', 'Healthcare' ),
			'type'      => 'Clinic Website',
			'h1'        => 'Skin &amp; Dental Clinic Website Design <span class="text-accent">that Books Appointments</span>',
			'intro'     => 'Gupta Skin &amp; Dental Hospital in Alwar treats skin, hair and dental problems under one roof in Scheme No. 1, with Dr. Rahul Gupta (MD, Skin &amp; V.D.) leading the dermatology practice. We designed and built a website that explains treatments in plain language, introduces the doctor, and keeps Book Appointment within thumb’s reach on every page.',
			'facts'     => array(
				array( 'Client', 'Gupta Skin &amp; Dental Hospital' ),
				array( 'Category', 'Healthcare · Dermatology &amp; Dental' ),
				array( 'Engagement', 'Website Design · Development' ),
				array( 'Location', 'Alwar, Rajasthan' ),
			),
			'challenge' => array(
				'h2'    => 'Two Specialities, One Front Door',
				'p'     => 'Patients rarely search for a hospital by name. They search for a problem: pigmentation, hair fall, a toothache. A combined skin and dental hospital has to meet both kinds of patient, explain treatments without sounding like a textbook, and get them booked before they move on to the next clinic in the search results.',
				'cards' => array(
					array( 'lucide:split', 'Two services, two audiences', 'Skin and dental patients arrive with different worries, and the site had to welcome both.' ),
					array( 'lucide:search', 'Patients search symptoms', 'Acne, melasma, vitiligo, psoriasis, hair fall. Each needed an answer that is easy to find.' ),
					array( 'lucide:user-round-check', 'Trust in the doctor', 'In healthcare, qualifications and experience count for more than any design flourish.' ),
					array( 'lucide:calendar-check', 'Booking without friction', 'Most patients book from a phone, so booking had to take seconds, not a page of fields.' ),
				),
			),
			'approach'  => array(
				'h2'    => 'Calm, Clinical and Clear',
				'p'     => 'We chose a deep green and white palette that feels clean without feeling cold, and gave every section one job. Whether a patient arrives worried about acne or simply wants an appointment, the next step is obvious.',
				'cards' => array(
					array( 'lucide:leaf', 'Green that feels clinical, not cold', 'A calm green-and-white palette with generous spacing, so treatment pages are easy to read.' ),
					array( 'lucide:list-tree', 'Treatment-first navigation', 'Skin conditions and cosmetic procedures, from melasma to laser hair removal, each have a clear home.' ),
					array( 'lucide:award', 'The doctor, up front', 'Degrees and specialisation appear early, because that’s what patients check first.' ),
					array( 'lucide:smartphone', 'From website to app', 'Book Appointment and Get App sit side by side, so returning patients can move to the hospital’s Android app.' ),
				),
			),
			'features'  => array(
				'h2'    => 'Everything a Patient Looks for Before Booking',
				'p'     => 'The site answers what a patient wants to know before the first visit: what’s treated, who treats it, when the hospital is open and how to book. Our guide to <a href="/blog/custom-hospital-website-design-vs-templates/" class="underline underline-offset-4 decoration-accent hover:text-accent">custom hospital website design versus templates</a> explains why we build healthcare sites like this one from scratch.',
				'chips' => array(
					array( 'lucide:calendar-check', 'Book Appointment' ),
					array( 'lucide:sparkles', 'Skin &amp; cosmetic treatments' ),
					array( 'lucide:user-round-check', 'Doctor profile' ),
					array( 'lucide:images', 'Photo gallery' ),
					array( 'lucide:clock', 'Hours &amp; location' ),
					array( 'lucide:smartphone', 'App download' ),
				),
			),
			'showcase'  => array(
				'h2'      => 'A Homepage that Starts with the Patient’s Problem',
				'p'       => 'The hero speaks to the most common reason people visit, “Expert Skin Care for Healthy, Glowing Skin,” with Book Appointment and Download Our App right underneath. The hospital’s own frontage and signboard sit beside the headline, so patients recognise the building before they arrive.',
				'website' => 'The hospital frontage in Scheme No. 1, Alwar, as patients see it on arrival',
				'mobile'  => 'The About section on mobile, with the hospital’s promise and quick contact',
				'wide'    => 'The mobile homepage, with Book Appointment and the app download in the first screen',
			),
			'outcome'   => array(
				'h2'    => 'A Clinic Website Patients Can Act On',
				'cards' => array(
					array( 'lucide:calendar-check', 'Booking in a tap', 'Book Appointment stays visible on every screen size, with no hunting through menus.' ),
					array( 'lucide:sparkles', 'Treatments explained simply', 'Skin conditions and cosmetic procedures described in the words patients actually use.' ),
					array( 'lucide:award', 'A doctor patients can check', 'Qualifications and experience are clear, the first thing most patients look for.' ),
					array( 'lucide:smartphone', 'Website and app, connected', 'The site points returning patients to the hospital’s Android app for their next visit.' ),
				),
				'quote' => 'Someone with melasma doesn’t want a lecture on pigment. They want to know a good doctor treats it here, and how to get an appointment this week. That was the whole brief, really.',
			),
			'cta'       => array(
				'kicker' => 'Healthcare · Clinic websites · Appointments',
				'h2'     => 'Need a Clinic Website that Fills Your Appointment Book?',
				'p'      => 'We design websites and run digital marketing for clinics and hospitals: clear treatment pages, doctor profiles patients trust, and booking that works on a phone.',
				'link'   => array( '/industries/hospitals/', 'lucide:hospital', 'Healthcare marketing' ),
			),
			'alts'      => array(
				'hero'     => 'Gupta Skin & Dental Hospital website homepage designed by BoostronixX',
				'features' => 'Doctor consulting a patient at Gupta Skin & Dental Hospital, Alwar',
				'website'  => 'Gupta Skin & Dental Hospital building and signboard in Alwar',
				'mobile'   => 'Gupta Skin & Dental Hospital website on mobile beside a doctor at reception',
				'wide'     => 'Gupta Skin & Dental Hospital mobile homepage with the Book Appointment button',
				'cta'      => 'Start a clinic website project with BoostronixX',
				'card'     => 'Gupta Skin & Dental Hospital website on a phone at the hospital reception',
			),
			'card'      => array(
				'cat'  => 'Healthcare',
				'desc' => 'A skin and dental clinic website for Alwar, with treatment pages, the doctor’s profile and appointment booking.',
			),
			'seo'       => array(
				'title'    => 'Gupta Skin & Dental Hospital — Clinic Website | Case Study',
				'og_title' => 'Skin & Dental Clinic Website for Gupta Hospital, Alwar',
				'desc'     => 'How we designed the website for Gupta Skin & Dental Hospital, Alwar: treatment pages, the doctor’s profile, appointment booking and a link to the app.',
				'focus'    => 'skin clinic website design',
				'keywords' => array( 'skin clinic website design', 'dermatology clinic website', 'dental clinic website design', 'clinic website with appointment booking', 'healthcare website design Alwar' ),
			),
			'about'     => array(
				'@type'            => 'MedicalClinic',
				'name'             => 'Gupta Skin & Dental Hospital',
				'url'              => 'https://www.guptaskinhospital.in/',
				'medicalSpecialty' => array( 'Dermatology', 'Dentistry' ),
				'address'          => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => '148-A, Scheme No. 1',
					'addressLocality' => 'Alwar',
					'postalCode'      => '301001',
					'addressRegion'   => 'Rajasthan',
					'addressCountry'  => 'IN',
				),
			),
		),
	);
}

/**
 * The case-study key for a page: its `_bx_case_study` meta, else a slug match.
 *
 * @param int $page_id Page ID.
 * @return string Key, or '' when the page is not a case study.
 */
function bx_case_study_key( $page_id ) {
	$all = bx_case_studies();
	$key = (string) get_post_meta( $page_id, '_bx_case_study', true );
	if ( isset( $all[ $key ] ) ) {
		return $key;
	}
	$slug = (string) get_post_field( 'post_name', $page_id );
	foreach ( $all as $k => $cs ) {
		if ( $cs['slug'] === $slug ) {
			return $k;
		}
	}
	return '';
}

/**
 * Theme URL of a case-study image.
 *
 * @param string $key  Case key.
 * @param string $slot hero|features|website|mobile|wide|cta|card.
 * @param bool   $sm   Half-width copy.
 * @return string
 */
function bx_case_study_img_url( $key, $slot, $sm = false ) {
	return BX_URI . '/assets/img/cs-' . $key . '-' . $slot . ( $sm ? '-sm' : '' ) . '.webp';
}

/**
 * Print a case-study image figure (same `.imgph` box as bx_ph_figure()).
 *
 * Uses the ACF override (cs_{slot}_image) when set, else the theme image with
 * a 2-step srcset.
 *
 * @param string $key     Case key.
 * @param string $slot    Image slot.
 * @param string $classes Figure classes (aspect ratio + background).
 * @param int    $w       Full image width.
 * @param int    $h       Full image height.
 * @param string $sizes   sizes attribute.
 * @param bool   $eager   Load eagerly with high priority (hero).
 */
function bx_case_study_figure( $key, $slot, $classes, $w, $h, $sizes, $eager = false ) {
	$cs  = bx_case_studies()[ $key ];
	$alt = $cs['alts'][ $slot ];
	$acf = bx_img_url( 'cs_' . $slot . '_image' );
	$load = $eager ? 'loading="eager" fetchpriority="high"' : 'loading="lazy" decoding="async"';
	printf( '<figure class="imgph rounded-xl2 %s">', esc_attr( $classes ) );
	if ( $acf ) {
		printf( '<img src="%s" alt="%s" width="%d" height="%d" %s />', esc_url( $acf ), esc_attr( $alt ), (int) $w, (int) $h, $load ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		printf(
			'<img src="%1$s" srcset="%2$s %3$dw, %1$s %4$dw" sizes="%5$s" alt="%6$s" width="%4$d" height="%7$d" %8$s />',
			esc_url( bx_case_study_img_url( $key, $slot ) ),
			esc_url( bx_case_study_img_url( $key, $slot, true ) ),
			(int) floor( $w / 2 ),
			(int) $w,
			esc_attr( $sizes ),
			esc_attr( $alt ),
			(int) $h,
			$load // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
	echo '</figure>';
}

/**
 * Print the CTA cut-out column (same markup as bx_cta_image()).
 *
 * @param string $key Case key.
 */
function bx_case_study_cta_image( $key ) {
	$cs  = bx_case_studies()[ $key ];
	$alt = $cs['alts']['cta'];
	$acf = bx_img_url( 'cs_cta_image' );
	echo '<div class="relative overflow-hidden">';
	if ( $acf ) {
		printf( '<img width="420" height="464" src="%s" alt="%s" loading="lazy" class="h-auto md:h-full w-full object-contain object-center" />', esc_url( $acf ), esc_attr( $alt ) );
	} else {
		printf(
			'<img width="840" height="928" src="%1$s" srcset="%2$s 420w, %1$s 840w" sizes="(min-width: 1024px) 420px, 90vw" alt="%3$s" loading="lazy" decoding="async" class="h-auto md:h-full w-full object-contain object-center" />',
			esc_url( bx_case_study_img_url( $key, 'cta' ) ),
			esc_url( bx_case_study_img_url( $key, 'cta', true ) ),
			esc_attr( $alt )
		);
	}
	echo '</div>';
}

/**
 * JSON-LD for a case-study page (breadcrumb + CreativeWork), built from the
 * same data as the page so the two never drift apart.
 *
 * @param int $page_id Page ID.
 * @return string JSON, or '' when the page is not a case study.
 */
function bx_case_study_schema_json( $page_id ) {
	$key = bx_case_study_key( $page_id );
	if ( '' === $key ) {
		return '';
	}
	$cs   = bx_case_studies()[ $key ];
	$url  = get_permalink( $page_id );
	$home = home_url( '/' );
	$name = html_entity_decode( $cs['name'], ENT_QUOTES, 'UTF-8' );
	$org  = array(
		'@type'   => 'Organization',
		'name'    => 'BoostronixX',
		'url'     => untrailingslashit( $home ),
		'address' => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Jaipur',
			'addressRegion'   => 'Rajasthan',
			'addressCountry'  => 'IN',
		),
	);
	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => array(
					array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home ),
					array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Portfolio', 'item' => home_url( '/portfolio/' ) ),
					array( '@type' => 'ListItem', 'position' => 3, 'name' => $name, 'item' => $url ),
				),
			),
			array(
				'@type'         => 'CreativeWork',
				'@id'           => $url . '#casestudy',
				'headline'      => $cs['seo']['og_title'],
				'name'          => $name . ' — Case Study',
				'description'   => $cs['seo']['desc'],
				'url'           => $url,
				'image'         => BX_URI . '/assets/img/og-cs-' . $key . '.jpg',
				'inLanguage'    => 'en-IN',
				'datePublished' => get_the_date( 'Y-m-d', $page_id ),
				'dateModified'  => get_the_modified_date( 'Y-m-d', $page_id ),
				'keywords'      => $cs['seo']['keywords'],
				'about'         => $cs['about'],
				'creator'       => $org,
				'provider'      => array(
					'@type'      => 'Organization',
					'name'       => 'BoostronixX',
					'url'        => untrailingslashit( $home ),
					'areaServed' => array( '@type' => 'Country', 'name' => 'India' ),
				),
			),
		),
	);
	return (string) wp_json_encode( $graph, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
}

/* ---------------------------------------------------------------------------
 * One-time setup (Dec 2026): create the three case-study pages under
 * /portfolio/, store their Yoast fields, and add them to the portfolio page's
 * ItemList schema. Runs once for an admin, like the other content updates in
 * inc/dm-content-update.php. Backup of the old portfolio schema:
 * bx_case_studies_2026_12_backup.
 * ------------------------------------------------------------------------- */

add_action( 'admin_init', 'bx_case_studies_2026_12_maybe_run' );
/**
 * Run the case-study setup once, for an admin.
 */
function bx_case_studies_2026_12_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_case_studies_2026_12' ) ) {
		return;
	}
	update_option( 'bx_case_studies_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => bx_case_studies_2026_12_run() ), false );
}

/**
 * Create or update the case-study pages. Returns a log.
 *
 * @return array
 */
function bx_case_studies_2026_12_run() {
	$parent = get_page_by_path( 'portfolio' );
	if ( ! $parent ) {
		return array( 'portfolio page not found' );
	}
	$log   = array();
	$items = array();
	foreach ( bx_case_studies() as $key => $cs ) {
		$name = html_entity_decode( $cs['name'], ENT_QUOTES, 'UTF-8' );
		$page = get_page_by_path( 'portfolio/' . $cs['slug'] );
		if ( $page ) {
			$id = (int) $page->ID;
		} else {
			$id = (int) wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $name,
					'post_name'    => $cs['slug'],
					'post_parent'  => (int) $parent->ID,
					'post_content' => '',
				)
			);
			if ( ! $id ) {
				$log[] = $key . ': insert failed';
				continue;
			}
		}
		update_post_meta( $id, '_wp_page_template', 'page-case-study.php' );
		update_post_meta( $id, '_bx_case_study', $key );
		$og   = BX_URI . '/assets/img/og-cs-' . $key . '.jpg';
		$meta = array(
			'_yoast_wpseo_title'                 => $cs['seo']['title'],
			'_yoast_wpseo_metadesc'              => $cs['seo']['desc'],
			'_yoast_wpseo_focuskw'               => $cs['seo']['focus'],
			'_yoast_wpseo_opengraph-title'       => $cs['seo']['title'],
			'_yoast_wpseo_twitter-title'         => $cs['seo']['title'],
			'_yoast_wpseo_opengraph-description' => $cs['seo']['desc'],
			'_yoast_wpseo_twitter-description'   => $cs['seo']['desc'],
			'_yoast_wpseo_opengraph-image'       => $og,
			'_yoast_wpseo_twitter-image'         => $og,
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		$items[] = array( 'name' => $cs['list'], 'url' => get_permalink( $id ) );
		$log[]   = $key . ': page ' . $id;
	}

	// Add the new pages to the portfolio page's ItemList (keeps existing items).
	$raw = (string) get_post_meta( $parent->ID, '_bx_schema', true );
	$doc = json_decode( $raw, true );
	if ( is_array( $doc ) && isset( $doc['@graph'] ) && is_array( $doc['@graph'] ) ) {
		update_option( 'bx_case_studies_2026_12_backup', $raw, false );
		foreach ( $doc['@graph'] as &$node ) {
			if ( isset( $node['mainEntity']['itemListElement'] ) && is_array( $node['mainEntity']['itemListElement'] ) ) {
				$list = &$node['mainEntity']['itemListElement'];
				$have = wp_list_pluck( $list, 'url' );
				foreach ( $items as $it ) {
					if ( ! in_array( $it['url'], $have, true ) ) {
						$list[] = array( '@type' => 'ListItem', 'position' => count( $list ) + 1, 'name' => $it['name'], 'url' => $it['url'] );
					}
				}
				unset( $list );
			}
		}
		unset( $node );
		update_post_meta( $parent->ID, '_bx_schema', wp_slash( wp_json_encode( $doc, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) );
		$log[] = 'portfolio ItemList updated';
	} else {
		$log[] = 'portfolio schema not JSON, left alone';
	}
	return $log;
}

/* ---------------------------------------------------------------------------
 * Case-study meta titles (10 Dec 2026): every case study uses
 * "{Client} — {keyword} | Case Study", 60 characters or fewer, for the SEO,
 * Open Graph and Twitter titles. Runs once for an admin. Backup of the old
 * values: bx_case_titles_2026_12_backup.
 * ------------------------------------------------------------------------- */

/**
 * Meta title for every case-study page, keyed by page path.
 *
 * @return array<string,string>
 */
function bx_case_study_titles() {
	$titles = array(
		'portfolio/kidzee'                  => 'Kidzee Alwar — Preschool Website Design | Case Study',
		'portfolio/mount-litera-zee-school' => 'Mount Litera Zee School — CBSE School Website | Case Study',
	);
	foreach ( bx_case_studies() as $cs ) {
		$titles[ 'portfolio/' . $cs['slug'] ] = $cs['seo']['title'];
	}
	return $titles;
}

add_action( 'admin_init', 'bx_case_titles_2026_12_maybe_run' );
/**
 * Apply the case-study meta titles once, for an admin.
 */
function bx_case_titles_2026_12_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'bx_case_titles_2026_12' ) ) {
		return;
	}
	$log    = array();
	$backup = array();
	foreach ( bx_case_study_titles() as $path => $title ) {
		$page = get_page_by_path( $path );
		if ( ! $page ) {
			$log[] = $path . ': not found';
			continue;
		}
		foreach ( array( '_yoast_wpseo_title', '_yoast_wpseo_opengraph-title', '_yoast_wpseo_twitter-title' ) as $k ) {
			$backup[ $page->ID ][ $k ] = get_post_meta( $page->ID, $k, true );
			update_post_meta( $page->ID, $k, $title );
		}
		$log[] = $path . ': ' . $title;
	}
	update_option( 'bx_case_titles_2026_12_backup', $backup, false );
	update_option( 'bx_case_titles_2026_12', array( 'done' => current_time( 'mysql' ), 'log' => $log ), false );
}
