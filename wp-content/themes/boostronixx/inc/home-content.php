<?php
/**
 * Home page content: default copy, repeater helpers, section renderers and the
 * one-time v2 content migration (Dec 2026 home redesign).
 *
 * Every section reads ACF first and falls back to the defaults below, so the
 * page is complete even with ACF off. The defaults are also what the v2
 * migration writes into the live ACF fields, so wp-admin shows the same copy.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default copy for the home page (single source for templates + migration).
 *
 * @return array
 */
function bx_home_defaults() {
	return array(
		'hero_h1'             => 'Digital Marketing Agency in Jaipur for Schools, Hospitals, Real Estate and D2C Brands',
		'hero_heading'        => 'Growth partner in Jaipur that scales',
		'hero_rotating_words' => "schools\nreal estate\nhospitals\nD2C",
		'hero_subheading'     => 'BoostronixX is a digital marketing agency in Jaipur. We work with schools, hospitals, real estate and D2C brands, and handle their SEO, ads, social media and websites. You get one team to talk to and a lead report every month.',
		'hero_cta_primary'    => array( 'title' => 'Get a free audit', 'url' => '/contact/', 'target' => '' ),
		'hero_cta_secondary'  => array( 'title' => 'Chat on WhatsApp', 'url' => 'https://wa.me/918058212202', 'target' => '_blank' ),

		'hero_stat_eyebrow'   => 'Businesses grown',
		'hero_stat_number'    => 35,
		'hero_stat_suffix'    => '+',
		'hero_stat_caption'   => 'happy clients & counting',
		'hero_stat_tags'      => "SEO
Social
Ads
Web",
		'insights_heading'    => 'Ideas on digital marketing & growth',
		'cta_text'            => 'Running a school, hospital, real estate project or D2C business in Jaipur? BoostronixX is your digital marketing partner for ROI-driven, affordable growth. Book a free strategy call today.',

		'marquee_brands'      => "Mount Litera Zee School, Alwar\nKidzee, Alwar\nGupta Skin & Dental Hospital\nBynocs\nSilver Oak School\nMaharaja Sawai Man Singh Vidyalaya\nThe Sagar School\nManglam Group\nChordia Group",

		'industries_eyebrow'  => 'Industries we work in',
		'industries_heading'  => 'How we market schools, hospitals, real estate and D2C brands in Jaipur',
		'industries_intro'    => 'Planned around how parents, patients, homebuyers and online shoppers search and choose.',
		'industries_cards'    => array(
			array(
				'key'       => 'schools',
				'name'      => 'Schools',
				'label'     => 'Admission enquiries',
				'text'      => 'We bring in admission enquiries from parents near your campus and follow each one up until they book a visit. That means a Google Business Profile and website built for searches like “CBSE school near me”, Meta lead ads in the months before admissions, and WhatsApp follow-ups.',
				'link_text' => 'Admission marketing for schools',
				'link_url'  => '/industries/schools/',
			),
			array(
				'key'       => 'real-estate',
				'name'      => 'Real estate',
				'label'     => 'Buyer leads and site visits',
				'text'      => 'We bring you buyer enquiries for a specific project and filter them before they reach your sales team. Each project gets a landing page with price range, floor plans and RERA number, backed by Google ads on locality searches like “3 BHK in Jagatpura” and Meta lead forms.',
				'link_text' => 'Real estate lead generation',
				'link_url'  => '/industries/real-estate/',
			),
			array(
				'key'       => 'hospitals',
				'name'      => 'Hospitals and clinics',
				'label'     => 'Patient appointments',
				'text'      => 'We help patients find your doctors on Google and book with you directly. Each doctor and department gets a complete Google Business Profile. We ask patients for reviews, run ads within Google’s healthcare policy, and track which search or ad brought each call and booking.',
				'link_text' => 'Healthcare marketing for hospitals and clinics',
				'link_url'  => '/industries/hospitals/',
			),
			array(
				'key'       => 'd2c',
				'name'      => 'D2C eCommerce',
				'label'     => 'Orders and repeat buyers',
				'text'      => 'We grow online orders at a cost per order your margins can carry, and bring first-time buyers back. Meta ads and Google Shopping run against a target ROAS, product pages are fixed to rank and convert, and abandoned-cart and reorder messages go out on WhatsApp and email.',
				'link_text' => 'D2C and ecommerce marketing',
				'link_url'  => '/industries/d2c-ecommerce/',
			),
		),

		'services_eyebrow'    => 'What we do',
		'services_heading'    => '360° Digital Marketing in Jaipur, Delivered by One In-House Team',
		'services_intro'      => 'We handle digital marketing for schools, real estate, hospitals and D2C brands, with a specialist team on every service. Start with what your goal needs today, whether that’s admissions, site visits, patient appointments or online sales, and add more as results come in.',
		// Field names keep their original numbers: svc7 = Website (shown 5th), svc6 = UI/UX (shown 6th).
		'svc1_title'          => 'Full-funnel growth you can actually measure',
		'svc1_text'           => 'We provide complete digital marketing services in Jaipur, covering SEO, Google Ads, Meta Ads, social media, email and WhatsApp marketing. Every channel is planned around one business goal, whether that’s more enquiries, admissions or sales, and you get a single monthly report showing exactly what each channel brought in.',
		'svc1_tags'           => "SEO\nGoogle & Meta Ads\nSocial Media\nWhatsApp Marketing",
		'svc1_link'           => 'Explore digital marketing services',
		'svc2_title'          => 'Get custom SEO built around your business goals',
		'svc2_text'           => 'We provide SEO services in Jaipur, planned around your goals, to help your website rank on Google through on-page, technical and local SEO. Our AEO and GEO work makes your content easy for ChatGPT, Perplexity and Google AI Overviews to quote, so your brand can appear where buyers ask questions.',
		'svc2_link'           => 'Explore SEO services',
		'svc3_title'          => 'Grow your brand on social media with BoostronixX',
		'svc3_text'           => 'We offer social media marketing services in Jaipur for Instagram, Facebook, LinkedIn and YouTube. Our team plans your content calendar, designs posts and reels, runs paid campaigns and manages comments and DMs, all built to grow your reach and bring in enquiries, not just likes.',
		'svc3_tags'           => "Content Calendar\nPost & Reel Design\nPaid Social\nCommunity Replies",
		'svc3_link'           => 'Explore social media marketing',
		'svc4_title'          => 'Turn your ad budget into leads you can track',
		'svc4_text'           => 'We run performance marketing on Google Ads and Meta Ads for businesses in Jaipur with one clear target: leads or sales at a cost that works for you. Every campaign gets conversion tracking, ongoing A/B tests and regular budget changes, and you see the cost per lead in your report.',
		'svc4_tags'           => "Google Ads\nMeta Ads\nLead Generation\nConversion Tracking",
		'svc4_link'           => 'Explore performance marketing',
		'svc7_title'          => 'Get a personalised website built for your business',
		'svc7_text'           => 'We design and develop your dream website, built around how your customers search, browse and enquire. Whether you need a business site, a landing page or an online store in Jaipur, you get a personalised design, fast load times, mobile-first layouts and an SEO-ready structure from day one.',
		'svc7_tags'           => "Custom Websites\nE-Commerce\nCore Web Vitals\nSEO-Ready",
		'svc7_link'           => 'Explore website design',
		'svc6_title'          => 'Get custom UI/UX design for your website or app',
		'svc6_text'           => 'We plan and design user experiences for websites, apps and dashboards, so people can find what they need and act without confusion. Our process covers user flows, wireframes, interactive prototypes and final UI screens, reviewed with you and handed to developers with clear specs.',
		'svc6_tags'           => "UX Research\nWireframing\nPrototyping\nDesign Systems",
		'svc6_link'           => 'Explore UI/UX design',

		'whyus_eyebrow'       => 'Why BoostronixX',
		'whyus_heading'       => 'Where we differ from a typical digital marketing company in Jaipur',
		'whyus_intro'         => 'BoostronixX is a 360° marketing agency in Jaipur covering SEO, ads, social media and websites. Here are four reasons businesses choose us over other agencies.',
		'whyus_cards'         => array(
			array(
				'title'     => 'Focused on four sectors.',
				'text'      => 'We specialise in schools, hospitals, real estate and D2C brands. The people on your account already market businesses like yours, with the same busy seasons, buyers and ad rules, so your first month goes into campaigns instead of learning how admissions, patient bookings, site visits or online orders work.',
				'link_text' => '',
				'link_url'  => '',
			),
			array(
				'title'     => 'Prices published upfront.',
				'text'      => 'Plans start at ₹15,000 a month, and every plan’s price range is on our website, so you can judge the fit before you speak to anyone. You pay ad spend straight to Google or Meta, separate from our fee, and every proposal we send is costed in full.',
				'link_text' => '',
				'link_url'  => '',
			),
			array(
				'title'     => 'Your accounts, no lock-in.',
				'text'      => 'Google Ads, Meta, GA4 and Google Business Profile accounts stay in your name, and the website is yours once paid for. Either side can stop with written notice, and you pay only for work done until then. Ask every agency you compare for the same in writing.',
				'link_text' => '',
				'link_url'  => '',
			),
			array(
				'title'     => 'Nothing outsourced.',
				'text'      => 'Strategy, SEO, ads, design and development are done by our own staff at the Nirman Nagar studio in Jaipur, with no freelancers or outside agencies. One named person runs your account, sends the monthly report and replies within 24 hours, Monday to Saturday. Come and meet the team before you decide.',
				'link_text' => 'meet the team',
				'link_url'  => '/about-us/',
			),
		),

		'process_eyebrow'     => 'Our process',
		'process_heading'     => 'How we plan, run and measure your marketing',
		'process_intro'       => 'At BoostronixX, every project follows the same five steps, so you always know what’s happening and what it’s delivering.',
		'process_steps'       => array(
			array( 'title' => 'Free website audit', 'text' => 'We audit your website and online presence for free, then show you exactly what’s stopping enquiries and what to fix first.' ),
			array( 'title' => 'Your custom plan', 'text' => 'We prepare a tailored plan with recommended channels, monthly targets and clear pricing. Work begins only after your approval.' ),
			array( 'title' => 'Setup and tracking', 'text' => 'We set up conversion tracking, analytics and dashboards before launch, so every lead and sale is measured from day one.' ),
			array( 'title' => 'Specialist execution', 'text' => 'We assign a specialist team to each channel, covering SEO, ads, design and content, all aligned to your core business goal.' ),
			array( 'title' => 'Report and optimise', 'text' => 'We share a clear monthly report showing what each channel delivered, what it cost, and the improvements planned for next month.' ),
		),

		'reviews_eyebrow'     => 'Google reviews',
		'reviews_heading'     => 'What clients say about working with us',
		'reviews_rating'      => '4.8',
		'reviews_count'       => 10,
		'reviews_profile_url' => 'https://maps.google.com/?cid=8393166036343723367',
		'reviews_write_url'   => 'https://maps.google.com/?cid=8393166036343723367',
		// Copied word for word from the BoostronixX Google Business Profile (3 Dec 2026).
		'reviews'             => array(
			array( 'name' => 'Monika saini', 'stars' => 5, 'text' => 'I had a great experience working with this company. The team is knowledgeable, responsive, and committed to delivering quality results. Their professionalism, transparent communication, and timely project delivery made the entire process smooth. I would definitely recommend them to anyone looking for reliable and high-quality services.' ),
			array( 'name' => 'Ishika Poddar', 'stars' => 4, 'text' => 'Had a good experience with their hospital marketing services in jaipur. The team understood our requirements and was easy to communicate with. I especially liked that they actually listened to our concerns and made changes accordingly. Overall, a smooth and satisfactory experience.' ),
			array( 'name' => 'Aayushi Khandelwal', 'stars' => 5, 'text' => 'One of the best digital marketing services I\'ve came across with. Very knowledgeable team and result-oriented approach. I would definitely recommend them to others.Very satisfied with their SEO, Google Ads and Social Media services. They explained everything clearly and provided regular updates. My website traffic has increased significantly. Great work!' ),
			array( 'name' => 'Rupendra Chauhan', 'stars' => 5, 'text' => 'Fantastic experience from start to finish! They built an incredible website for us and handled the SEO seamlessly. We\'ve seen a noticeable increase in traffic and client inquiries already. Professional, skilled, and reliable—10/10 service!' ),
			array( 'name' => 'Khushi Vijay', 'stars' => 5, 'text' => 'We took social media marketing services from BoostronixX, and the results have been amazing. Their team is creative, supportive, and focused on delivering real growth. Our social media engagement improved significantly, and the overall experience was smooth and professional. Highly recommended!' ),
			array( 'name' => 'mohit mittal', 'stars' => 4, 'text' => 'it is really a nice working with team boostronixx. we choose them for a complete digital marketing setup. from our website to social media to seo services in jaipur. they are doing good job overall.  i must recommended them for digital marketing services in jaipur.' ),
			array( 'name' => 'Mukesh Mittal', 'stars' => 5, 'text' => 'Had good experience with team for our new website. They develop it very professionally. I will take next services from this team only.' ),
			array( 'name' => 'Ranjeetdudi30', 'stars' => 5, 'text' => 'Their team is professional, supportive, and understanding. They helped me with digital marketing and SEO services, and I was happy with their work.' ),
			array( 'name' => 'Shaina2389', 'stars' => 5, 'text' => 'My experience with Boostronixx was excellent. The team is very supportive and understands the work well. Their approach to digital marketing also seemed very practical. Communication is smooth and responses to queries are timely. This is definitely a good team for digital marketing services in Jaipur. Overall, a good experience.' ),
		),

		'faq_items'           => array(
			array(
				'question' => 'Which digital marketing agency is best for a business in Jaipur?',
				'answer'   => 'The best agency for you has already worked in your sector, can show results you are allowed to check and sets up ad and analytics accounts in your name. Ask for proof in the number your business counts: admission enquiries for a school, appointments for a hospital, site visits for a builder and repeat orders for a D2C brand.',
			),
			array(
				'question' => 'What is a 360° marketing agency?',
				'answer'   => 'A 360° marketing agency runs all your marketing channels as one plan: usually SEO, Google and Meta ads, social media, the website and tracking, sometimes with print or outdoor too. For a school or hospital, that means one team from the first search to the booked visit or appointment, and one report showing where each enquiry came from.',
			),
			array(
				'question' => 'Do schools, hospitals and real estate firms need a specialist marketing agency?',
				'answer'   => 'Usually yes, because each of these sectors has its own rules and buying cycle. School enquiries bunch into a few months a year, medical ads cannot promise cures or guaranteed results, and homebuyers often compare projects for months before a site visit. A general agency can suit a simple local business that has none of these constraints.',
			),
			array(
				'question' => 'How much does it cost to hire an agency for SEO, social media and ads in Jaipur?',
				'answer'   => 'For most businesses in Jaipur, packages fall into three tiers: Starter at ₹15,000 to ₹40,000 per month (local SEO, Google Business Profile, basic social and light ads), Growth at ₹40,000 to ₹1,00,000 per month (SEO, ads, social and content together), and Full-Funnel at ₹1,00,000 to ₹2,50,000 per month for enterprise or highly competitive campaigns. Single services like SEO, Google Ads management or social media usually start around ₹10,000 to ₹15,000 per month. Your ad budget is paid directly to Google or Meta and is separate from the agency fee. For an exact quote, book a free strategy call.',
			),
			array(
				'question' => 'What are AEO and GEO, and does my business need them?',
				'answer'   => 'AEO (Answer Engine Optimisation) and GEO (Generative Engine Optimisation) help your business appear in answers from AI tools like ChatGPT, Perplexity and Google AI Overviews. More people now ask these tools which agency, school or hospital to choose, so your content needs to be clear and structured enough for AI to cite.',
			),
		),
	);
}

/**
 * Client data for the hero's search + Instagram mock-ups (real clients only;
 * each search is one the client ranks first for, per the previous design).
 *
 * @return array
 */
function bx_home_hero_clients() {
	$s3 = 'https://boostronixx.s3.ap-south-1.amazonaws.com/images/';
	$th = get_template_directory_uri() . '/assets/img/clients/';
	return array(
		array( 'name' => 'Maharaja Sawai Man Singh Vidyalaya', 'kw' => 'best cbse school in jaipur', 'domain' => 'msmsvidyalaya.in', 'title' => 'Maharaja Sawai Man Singh Vidyalaya — Jaipur', 'snippet' => 'CBSE co-educational school in Jaipur fostering academic excellence and holistic growth.', 'logo' => $s3 . 'maharaja-sawai-man-singh-vidyalaya-logo.webp', 'post' => $s3 . 'maharaja-sawai-man-singh-vidyalaya.webp', 'caption' => 'Campus stories and admission creatives that parents actually stop for.', 'lead' => 'Admission enquiry', 'tag' => 'School', 'city' => 'Jaipur' ),
		array( 'name' => 'Gupta Skin & Dental Hospital', 'kw' => 'best skin and dental hospital in alwar', 'domain' => 'guptaskinhospital.in', 'title' => 'Gupta Skin & Dental Hospital — Alwar', 'snippet' => 'Trusted dermatology, skin care and dental treatment clinic in Alwar, Rajasthan.', 'logo' => $s3 . 'gupta-skin-and-dental-hospital-logo.webp', 'post' => $s3 . 'gupta-skin-and-dental-hospital.webp', 'caption' => 'Patient-first visuals for a clinic people trust.', 'lead' => 'Appointment request', 'tag' => 'Hospital', 'city' => 'Alwar' ),
		array( 'name' => 'Manglam Group', 'kw' => 'manglam rambagh jaipur', 'domain' => 'manglamgroup.com', 'title' => 'Manglam Group — Rambagh, Jagatpura', 'snippet' => '3 to 5 BHK apartments in Jagatpura, Jaipur with modern amenities and green surroundings.', 'logo' => $th . 'manglam-group-logo.webp', 'post' => $th . 'manglam-group.webp', 'caption' => 'Project launches and site-visit campaigns for homebuyers.', 'lead' => 'Site visit request', 'tag' => 'Real estate', 'city' => 'Jaipur' ),
		array( 'name' => 'Bynocs', 'kw' => 'vision therapy software for amblyopia', 'domain' => 'bynocs.com', 'title' => 'Bynocs — Digital Vision Therapy & Eye Care', 'snippet' => 'Cloud-based binocular vision therapy software for amblyopia and eye clinics worldwide.', 'logo' => $s3 . 'bynocs-logo.webp', 'post' => $s3 . 'bynocs.webp', 'caption' => 'Medical-tech storytelling that keeps it simple.', 'lead' => 'Demo request', 'tag' => 'Health tech', 'city' => '' ),
		array( 'name' => 'The Sagar School', 'kw' => 'best boarding school alwar', 'domain' => 'thesagarschool.org', 'title' => 'The Sagar School — Co-Ed Boarding School', 'snippet' => 'CBSE residential school in Tijara, Alwar offering global learning and campus life.', 'logo' => $s3 . 'the-sagar-school-logo.webp', 'post' => $s3 . 'the-sagar-school.webp', 'caption' => 'Residential-school highlights that bring in admissions.', 'lead' => 'Admission enquiry', 'tag' => 'School', 'city' => 'Alwar' ),
		array( 'name' => 'Chordia Group', 'kw' => 'chordia builders jaipur', 'domain' => 'chordiabuilders.com', 'title' => 'Chordia Builders — Top Builder in Jaipur', 'snippet' => 'Luxury 2 and 3 BHK apartments and premium commercial spaces across Jaipur.', 'logo' => $th . 'chordia-builders-logo.webp', 'post' => $th . 'chordia-builders.webp', 'caption' => 'Commercial and residential project creatives for Jaipur.', 'lead' => 'Site visit request', 'tag' => 'Real estate', 'city' => 'Jaipur' ),
		array( 'name' => 'Silver Oak School', 'kw' => 'top cbse school in alwar', 'domain' => 'silveroakschoolalwar.com', 'title' => 'Silver Oak School — Alwar', 'snippet' => 'Senior secondary CBSE school in Alwar committed to modern learning and values.', 'logo' => $s3 . 'silver-oak-school-logo.webp', 'post' => $s3 . 'silver-oak-school.webp', 'caption' => 'School campaigns for families across Alwar.', 'lead' => 'Admission enquiry', 'tag' => 'School', 'city' => 'Alwar' ),
	);
}

/**
 * Headline title case: major words capitalised, short joining words kept
 * lower case ("Growth Partner in Jaipur that Scales"). Each part of a
 * hyphenated word is capitalised ("Full-Funnel"). Words with capitals after
 * the first letter (D2C, eCommerce, BoostronixX) are left alone.
 *
 * @param string $text Text.
 * @return string
 */
function bx_home_title_case( $text ) {
	$small = array( 'a', 'an', 'and', 'as', 'at', 'but', 'by', 'for', 'from', 'in', 'into', 'nor', 'of', 'on', 'or', 'per', 'that', 'the', 'to', 'via', 'vs', 'with' );
	$words = preg_split( '/(\s+)/', (string) $text, -1, PREG_SPLIT_DELIM_CAPTURE );
	$first = true;
	foreach ( $words as $i => $w ) {
		if ( '' === trim( $w ) ) {
			continue;
		}
		$lower = strtolower( $w );
		if ( ! $first && in_array( $lower, $small, true ) ) {
			$words[ $i ] = $lower;
		} elseif ( substr( $w, 1 ) === strtolower( substr( $w, 1 ) ) ) {
			$words[ $i ] = preg_replace_callback(
				'/(^|-)([^\p{L}]*)(\p{Ll})/u',
				function ( $m ) {
					return $m[1] . $m[2] . strtoupper( $m[3] );
				},
				$w
			);
		}
		$first = false;
	}
	return implode( '', $words );
}

/**
 * A heading ready to print: title case, then HTML-escaped.
 *
 * @param string $text Heading text (from ACF or the defaults).
 * @return string
 */
function bx_home_heading( $text ) {
	return esc_html( bx_home_title_case( $text ) );
}

/**
 * One default value.
 *
 * @param string $key Default key.
 * @return mixed
 */
function bx_home_default( $key ) {
	$d = bx_home_defaults();
	return isset( $d[ $key ] ) ? $d[ $key ] : '';
}

/**
 * Home text field: ACF value, else the v2 default.
 *
 * @param string $key Field name.
 * @return string
 */
function bx_home_text( $key ) {
	return (string) bx_field( $key, false, bx_home_default( $key ) );
}

/**
 * Home link field as [url, title, target], falling back to the v2 default.
 *
 * @param string $key Field name.
 * @return array
 */
function bx_home_link( $key ) {
	$l = function_exists( 'get_field' ) ? get_field( $key ) : false;
	$d = bx_home_default( $key );
	if ( ! is_array( $l ) || empty( $l['url'] ) ) {
		$l = $d;
	}
	return array(
		'url'    => (string) $l['url'],
		'title'  => ! empty( $l['title'] ) ? (string) $l['title'] : (string) $d['title'],
		'target' => ! empty( $l['target'] ) ? (string) $l['target'] : '',
	);
}

/**
 * Repeater rows from ACF (as arrays of sub-field values), else the default rows.
 * Rows whose first required sub-field is empty are skipped.
 *
 * @param string $key      Repeater field name.
 * @param string $required Sub-field that must be non-empty.
 * @return array
 */
function bx_home_rows( $key, $required ) {
	$rows = function_exists( 'get_field' ) ? get_field( $key ) : false;
	$out  = array();
	foreach ( is_array( $rows ) ? $rows : array() as $r ) {
		if ( is_array( $r ) && isset( $r[ $required ] ) && '' !== trim( (string) $r[ $required ] ) ) {
			$out[] = $r;
		}
	}
	return $out ? $out : (array) bx_home_default( $key );
}

/**
 * FAQ rows shown on the home page (and used for its FAQPage schema).
 *
 * @return array List of [q, a].
 */
function bx_home_faq_items() {
	$items = array();
	foreach ( bx_home_rows( 'faq_items', 'question' ) as $r ) {
		$items[] = array(
			'q' => trim( (string) $r['question'] ),
			'a' => isset( $r['answer'] ) ? (string) $r['answer'] : '',
		);
	}
	return $items;
}

/**
 * Industry card art (decorative, aria-hidden). Kept from the previous design.
 *
 * @param string $key Industry key.
 * @return string
 */
function bx_home_industry_art( $key ) {
	$img   = get_template_directory_uri() . '/assets/img/clients/';
	$ticks = '<svg class="hx-wa-ticks" viewBox="0 0 18 11"><path d="M1 6l3 3 6-7M7 9l1 1 7-8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	$check = '<svg class="hx-chk" viewBox="0 0 24 24"><circle cx="12" cy="12" r="11" fill="currentColor"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	switch ( $key ) {
		case 'schools':
			return '<div class="hx-art-wrap"><div data-fitw="380" class="hx-art hx-sc hx-fl hx-fl-sch" aria-hidden="true"><span class="hx-blob"></span>'
				. '<span class="hx-fl-badge wa"><iconify-icon icon="logos:whatsapp-icon"></iconify-icon></span>'
				. '<div class="hx-fl-who"><span class="hx-wa-av"><iconify-icon icon="lucide:graduation-cap"></iconify-icon></span><span><b>Admissions Desk</b><em><span class="hx-st-on">online</span><span class="hx-st-typ">typing…</span></em></span></div>'
				. '<p class="hx-bub in hx-q1 b1">Hi! Is admission open for Class 3? <i>10:42</i></p>'
				. '<p class="hx-bub out hx-q2 b2">Yes. Campus visit this Saturday at 10 AM? <i>10:43 ' . $ticks . '</i></p>'
				. '<p class="hx-bub in hx-q3 b3">Saturday works. Thank you! <i>10:45</i></p>'
				. '<p class="hx-fl-toast hx-q4"><iconify-icon icon="lucide:calendar-check"></iconify-icon><span><b>Campus visit booked</b><em>Sat · 10:00 AM</em></span></p>'
				. '</div></div>';
		case 'hospitals':
			return '<div class="hx-art-wrap"><div data-fitw="380" class="hx-art hx-sc hx-fl hx-fl-hos" aria-hidden="true"><span class="hx-blob"></span>'
				. '<span class="hx-fl-badge g"><iconify-icon icon="logos:google-icon"></iconify-icon></span>'
				. '<div class="hx-fl-clinic"><span class="hx-appt-av"><iconify-icon icon="lucide:stethoscope"></iconify-icon></span><span><b>Skin &amp; Dental Clinic</b><em><span class="hx-stars">★★★★★</span> · Book online</em></span></div>'
				. '<div class="hx-fl-days"><span><em>Mon</em>8</span><span class="hx-day-pick"><em>Tue</em>9</span><span><em>Wed</em>10</span><span><em>Thu</em>11</span></div>'
				. '<div class="hx-fl-slots"><span>10:00</span><span class="hx-slot-pick">10:30</span><span>11:00</span></div>'
				. '<span class="hx-fl-btn blue hx-press">Book appointment</span>'
				. '<div class="hx-fl-toast ok hx-q4">' . $check . '<span><b>Appointment confirmed</b><em>Tue 9 · 10:30 AM</em></span></div>'
				. '</div></div>';
		case 'real-estate':
			return '<div class="hx-art-wrap"><div data-fitw="380" class="hx-art hx-sc hx-fl hx-fl-re" aria-hidden="true"><span class="hx-blob"></span>'
				. '<span class="hx-fl-photo"><img src="' . esc_url( $img . 'chordia-builders.webp' ) . '" alt="" width="262" height="150" loading="lazy" /></span>'
				. '<span class="hx-fl-tag">New launch · 3 BHK · Jagatpura</span>'
				. '<span class="hx-fl-badge pin"><iconify-icon icon="lucide:map-pin"></iconify-icon></span>'
				. '<div class="hx-fl-form hx-q2"><p>Book a site visit</p><span class="hx-re-in"><em>Name</em><b class="hx-type t1">Rohit Sharma</b></span><span class="hx-re-in"><em>Phone</em><b class="hx-type t2">98xxx xx210</b></span><span class="hx-fl-btn dark hx-press">Request a visit</span></div>'
				. '<div class="hx-fl-toast ok hx-q4">' . $check . '<span><b>Site visit booked</b><em>Sat · 11:00 AM</em></span></div>'
				. '</div></div>';
		default:
			return '<div class="hx-art-wrap"><div data-fitw="380" class="hx-art hx-sc hx-fl hx-fl-d2c" aria-hidden="true"><span class="hx-blob"></span>'
				. '<span class="hx-fl-prod"><span class="hx-bottle big"><i></i></span><span class="hx-d2c-shadow"></span></span>'
				. '<span class="hx-fl-price"><b>Daily face serum</b><em>₹649 <s>₹899</s></em><span class="hx-stars">★★★★★</span></span>'
				. '<span class="hx-fl-btn dark hx-press add">Add to cart <i class="hx-cart-n hx-q2">1</i></span>'
				. '<div class="hx-fl-toast ok hx-q3">' . $check . '<span><b>Order placed</b><em>Arriving Thursday</em></span></div>'
				. '<div class="hx-fl-push hx-q4"><span class="hx-d2c-wa-ic"><iconify-icon icon="mdi:whatsapp"></iconify-icon></span><span><b>Running low on serum?</b><em>Reorder in one tap</em></span><span class="hx-d2c-re">Reorder</span></div>'
				. '</div></div>';
	}
}

/**
 * Industries: editorial index rows (number, sector, outcome label, copy, link, art).
 */
function bx_home_render_industries() {
	foreach ( bx_home_rows( 'industries_cards', 'name' ) as $i => $c ) {
		$n    = strtolower( (string) $c['name'] );
		$key  = false !== strpos( $n, 'school' ) ? 'schools' : ( false !== strpos( $n, 'estate' ) ? 'real-estate' : ( preg_match( '/hospital|clinic|health/', $n ) ? 'hospitals' : 'd2c' ) );
		$link = ! empty( $c['link_url'] ) ? $c['link_url'] : '/industries/';
		printf(
			'<article class="hx-ind reveal"%1$s><div class="hx-ind-body"><span class="hx-ind-no" aria-hidden="true">%2$s</span><p class="hx-ind-label"><iconify-icon icon="%9$s" aria-hidden="true"></iconify-icon>%3$s</p><h3 class="hx-ind-name">%4$s</h3><p class="hx-ind-text">%5$s</p><a class="hx-ind-link" href="%6$s">%7$s <iconify-icon icon="lucide:arrow-up-right" aria-hidden="true"></iconify-icon></a></div>%8$s</article>',
			$i > 0 ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			esc_html( sprintf( '%02d', $i + 1 ) ),
			esc_html( isset( $c['label'] ) ? $c['label'] : '' ),
			bx_home_heading( $c['name'] ),
			esc_html( isset( $c['text'] ) ? $c['text'] : '' ),
			esc_url( $link ),
			esc_html( ! empty( $c['link_text'] ) ? $c['link_text'] : $c['name'] ),
			bx_home_industry_art( $key ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static first-party markup.
			esc_attr( array( 'schools' => 'lucide:graduation-cap', 'real-estate' => 'lucide:building-2', 'hospitals' => 'lucide:hospital', 'd2c' => 'lucide:shopping-bag' )[ $key ] )
		);
	}
}

/**
 * Service tags (one per line) as pill markup.
 *
 * @param string $key  Tags field name.
 * @param bool   $dark Dark section variant.
 */
function bx_home_service_tags( $key, $dark = false ) {
	$cls = $dark ? 'rounded-full border border-paper/20 px-3 py-1.5' : 'rounded-full border border-line bg-paper px-3 py-1.5';
	foreach ( bx_lines( bx_home_text( $key ) ) as $tag ) {
		printf( '<span class="%s">%s</span>', esc_attr( $cls ), esc_html( $tag ) );
	}
}

/**
 * Small proof visual for each "Why BoostronixX" card (decorative).
 *
 * @param int $i Card index.
 * @return string
 */
function bx_home_why_visual( $i ) {
	switch ( $i ) {
		case 0:
			return '<div class="hx-why-vis hx-stickers" aria-hidden="true">'
				. '<span class="hx-stk s1"><iconify-icon icon="lucide:graduation-cap"></iconify-icon>Schools</span>'
				. '<span class="hx-stk s2"><iconify-icon icon="lucide:hospital"></iconify-icon>Hospitals</span>'
				. '<span class="hx-stk s3"><iconify-icon icon="lucide:building-2"></iconify-icon>Real estate</span>'
				. '<span class="hx-stk s4"><iconify-icon icon="lucide:shopping-bag"></iconify-icon>D2C</span>'
				. '</div>';
		case 1:
			return '<div class="hx-why-vis" aria-hidden="true"><span class="hx-ptag">'
				. '<svg class="hx-ptag-string" viewBox="0 0 90 40" fill="none"><path d="M88 22C70 22 64 6 44 8S14 34 2 30" stroke="#8a6a46" stroke-width="1.6" stroke-linecap="round"/></svg>'
				. '<span class="hx-ptag-hole"></span><em>Plans from</em><b>₹15,000</b><small>per month</small></span></div>';
		case 2:
			return '<div class="hx-why-vis hx-own" aria-hidden="true">'
				. '<span class="hx-own-row"><iconify-icon icon="logos:google-ads"></iconify-icon><span><b>Google Ads</b><em>Admin access · you</em></span><i><iconify-icon icon="lucide:check"></iconify-icon></i></span>'
				. '<span class="hx-own-row"><iconify-icon icon="logos:meta-icon"></iconify-icon><span><b>Meta Business</b><em>Admin access · you</em></span><i><iconify-icon icon="lucide:check"></iconify-icon></i></span>'
				. '<span class="hx-own-row"><iconify-icon icon="logos:google-analytics"></iconify-icon><span><b>GA4 + Business Profile</b><em>Owner · you</em></span><i><iconify-icon icon="lucide:check"></iconify-icon></i></span>'
				. '<span class="hx-stamp">Owner: you</span></div>';
		default:
			return '<div class="hx-why-vis hx-map" aria-hidden="true"><span class="hx-map-tile">'
				. '<svg viewBox="0 0 220 90" preserveAspectRatio="xMidYMid slice"><rect width="220" height="90" fill="#f1ede5"/><rect x="128" y="8" width="54" height="30" rx="4" fill="#d7e8cf"/><rect x="18" y="52" width="40" height="26" rx="4" fill="#e6e0d4"/><rect x="150" y="56" width="52" height="24" rx="4" fill="#e6e0d4"/>'
				. '<path d="M-10 46H230M86-10V100M-10 14 120 84" stroke="#fff" stroke-width="9"/><path d="M-10 46H230M86-10V100M-10 14 120 84" stroke="#e2dccf" stroke-width="9" stroke-dasharray="0" opacity=".0"/><path d="M-10 46H230M86-10V100" stroke="#f6c26b" stroke-width="2.4" opacity=".9"/></svg>'
				. '<span class="hx-map-pin"><svg viewBox="0 0 24 32"><path d="M12 0C5.4 0 0 5.2 0 11.7 0 20.4 12 32 12 32s12-11.6 12-20.3C24 5.2 18.6 0 12 0Z" fill="#fa5539"/><circle cx="12" cy="11.5" r="4.6" fill="#fff"/></svg></span><span class="hx-map-shadow"></span></span>'
				. '<span class="hx-map-lbl"><b>Nirman Nagar, Jaipur</b><em><iconify-icon icon="lucide:clock-3"></iconify-icon> Replies within 24 hours · Mon–Sat</em></span></div>';
	}
}

/**
 * "Why BoostronixX" cards. A card's link phrase is linked inside its text.
 */
function bx_home_render_why_cards() {
	foreach ( bx_home_rows( 'whyus_cards', 'title' ) as $i => $c ) {
		$text = esc_html( isset( $c['text'] ) ? $c['text'] : '' );
		$lt   = isset( $c['link_text'] ) ? trim( (string) $c['link_text'] ) : '';
		$lu   = isset( $c['link_url'] ) ? trim( (string) $c['link_url'] ) : '';
		if ( '' !== $lt && '' !== $lu ) {
			$a   = '<a href="' . esc_url( $lu ) . '">' . esc_html( $lt ) . '</a>';
			$pos = strpos( $text, esc_html( $lt ) );
			$text = false !== $pos ? substr_replace( $text, $a, $pos, strlen( esc_html( $lt ) ) ) : $text . ' ' . $a;
		}
		printf(
			'<article class="hx-why-card reveal"%1$s><span class="hx-why-no" aria-hidden="true">%2$s</span><h3 class="hx-why-title">%3$s</h3><p class="hx-why-text">%4$s</p>%5$s</article>',
			$i > 0 ? ' data-delay="' . (int) min( $i, 3 ) . '"' : '',
			esc_html( sprintf( '%02d', $i + 1 ) ),
			esc_html( str_replace( '-', "\u{2011}", bx_home_title_case( (string) $c['title'] ) ) ), // Non-breaking hyphen keeps "lock-in" on one line.
			$text, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			bx_home_why_visual( (int) $i ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
		);
	}
}

/**
 * Process steps along a hand-drawn path.
 */
function bx_home_render_process() {
	$icons = array( 'lucide:scan-search', 'lucide:clipboard-list', 'lucide:gauge', 'lucide:users-round', 'lucide:chart-no-axes-combined' );
	foreach ( bx_home_rows( 'process_steps', 'title' ) as $i => $s ) {
		printf(
			'<li class="hx-step reveal"%1$s><div class="hx-step-node" aria-hidden="true"><iconify-icon icon="%2$s"></iconify-icon></div><p class="hx-step-no">Step %3$d</p><h3 class="hx-step-title">%4$s</h3><p class="hx-step-text">%5$s</p>%6$s</li>',
			$i > 0 ? ' data-delay="' . (int) min( $i, 4 ) . '"' : '',
			esc_attr( isset( $icons[ $i ] ) ? $icons[ $i ] : 'lucide:check' ),
			(int) $i + 1,
			bx_home_heading( $s['title'] ),
			esc_html( isset( $s['text'] ) ? $s['text'] : '' ),
			0 === $i ? '<span class="hx-step-stamp" aria-hidden="true">Free</span>' : ''
		);
	}
}

/**
 * Google review cards for the reviews slider (uses the #tTrack slider JS).
 */
function bx_home_render_reviews() {
	$palette = array( '#fa5539', '#1a73e8', '#188038', '#a142f4', '#e37400', '#12a4af' );
	$g       = '<svg class="hx-rv-g" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>';
	foreach ( bx_home_rows( 'reviews', 'text' ) as $i => $r ) {
		$name  = trim( (string) ( isset( $r['name'] ) ? $r['name'] : '' ) );
		$stars = max( 1, min( 5, (int) ( isset( $r['stars'] ) ? $r['stars'] : 5 ) ) );
		$text  = trim( (string) $r['text'] );
		$init  = function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $name, 0, 1 ) ) : strtoupper( substr( $name, 0, 1 ) );
		$long  = ( function_exists( 'mb_strlen' ) ? mb_strlen( $text ) : strlen( $text ) ) > 230;
		$star  = str_repeat( '<iconify-icon icon="material-symbols:star-rounded"></iconify-icon>', $stars ) . str_repeat( '<iconify-icon icon="material-symbols:star-rounded" class="off"></iconify-icon>', 5 - $stars );
		printf(
			'<div class="tslide pr-5"><figure class="hx-rv"><figcaption class="hx-rv-head"><span class="hx-rv-av" style="background:%1$s" aria-hidden="true">%2$s</span><span class="hx-rv-who"><span class="hx-rv-name">%3$s</span><span class="hx-rv-src">Google review</span></span>%4$s</figcaption><div class="hx-rv-stars" role="img" aria-label="%5$d out of 5 stars">%6$s</div><blockquote class="hx-rv-text%7$s">%8$s</blockquote>%9$s</figure></div>',
			esc_attr( $palette[ $i % count( $palette ) ] ),
			esc_html( $init ),
			esc_html( $name ),
			$g, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
			(int) $stars,
			$star, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			$long ? ' is-clamped' : '',
			nl2br( esc_html( $text ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped.
			$long ? '<button type="button" class="hx-rv-more">Read more</button>' : ''
		);
	}
}

/* ---------------------------------------------------------------------------
 * One-time v2 content migration.
 *
 * Writes the redesign copy into the home page's ACF fields (so wp-admin shows
 * it and stays the place to edit it) and the Yoast SEO/social fields. Runs once
 * per site when an administrator loads wp-admin; guarded by an option.
 * ------------------------------------------------------------------------- */

define( 'BX_HOME_V2_FLAG', 'bx_home_v2_migrated' );

add_action( 'admin_init', 'bx_home_v2_maybe_migrate' );
/**
 * Run the migration once, for administrators.
 */
function bx_home_v2_maybe_migrate() {
	if ( get_option( BX_HOME_V2_FLAG ) || ! current_user_can( 'manage_options' ) || wp_doing_ajax() ) {
		return;
	}
	if ( bx_home_v2_migrate() ) {
		update_option( BX_HOME_V2_FLAG, gmdate( 'c' ), false );
	}
}

/**
 * Yoast SEO + social values for the home page (doc: Technical SEO, 3 Dec 2026).
 *
 * @return array Post meta key => value.
 */
function bx_home_v2_yoast_meta() {
	return array(
		'_yoast_wpseo_title'                 => 'AI-Powered Marketing & Growth Solutions in Jaipur | BoostronixX',
		'_yoast_wpseo_metadesc'              => 'AI-powered marketing agency in Jaipur by BoostronixX for schools, real estate, hospitals and D2C brands. Grow online, reach more customers. Contact us today!',
		'_yoast_wpseo_opengraph-title'       => 'BoostronixX – AI-Driven Marketing & Growth Agency in Jaipur',
		'_yoast_wpseo_opengraph-description' => 'BoostronixX helps schools, real estate, hospitals and D2C brands in Jaipur grow online and reach more customers with AI-driven marketing. Get in touch!',
		'_yoast_wpseo_twitter-title'         => 'Grow Your Business with AI Marketing Agency in Jaipur | BoostronixX',
		'_yoast_wpseo_twitter-description'   => 'Jaipur\'s AI-powered marketing agency for schools, real estate, hospitals and D2C brands. Grow online with BoostronixX. Talk to us today.',
	);
}

/**
 * Write the v2 copy. Returns false (so it retries later) when ACF is missing.
 *
 * @return bool
 */
function bx_home_v2_migrate() {
	$id = (int) get_option( 'page_on_front' );
	if ( ! $id || ! function_exists( 'update_field' ) ) {
		return false;
	}
	$d = bx_home_defaults();

	$keys = array(
		'hero_h1', 'hero_heading', 'hero_rotating_words', 'hero_subheading', 'hero_cta_primary', 'hero_cta_secondary',
		'hero_stat_eyebrow', 'hero_stat_number', 'hero_stat_suffix', 'hero_stat_caption', 'hero_stat_tags', 'insights_heading', 'cta_text',
		'marquee_brands', 'industries_eyebrow', 'industries_heading', 'industries_intro', 'industries_cards',
		'services_eyebrow', 'services_heading', 'services_intro',
		'svc1_title', 'svc1_text', 'svc1_tags', 'svc1_link', 'svc2_title', 'svc2_text', 'svc2_link',
		'svc3_title', 'svc3_text', 'svc3_tags', 'svc3_link', 'svc4_title', 'svc4_text', 'svc4_tags', 'svc4_link',
		'svc7_title', 'svc7_text', 'svc7_tags', 'svc7_link', 'svc6_title', 'svc6_text', 'svc6_tags', 'svc6_link',
		'whyus_eyebrow', 'whyus_heading', 'whyus_intro', 'whyus_cards',
		'process_eyebrow', 'process_heading', 'process_intro', 'process_steps',
		'reviews_eyebrow', 'reviews_heading', 'reviews_rating', 'reviews_count', 'reviews_profile_url', 'reviews_write_url', 'reviews',
		'faq_items',
	);
	// Resolve field names to keys so ACF writes the right reference meta.
	$map = array();
	foreach ( function_exists( 'acf_get_fields' ) ? (array) acf_get_fields( 'group_home' ) : array() as $f ) {
		if ( ! empty( $f['name'] ) ) {
			$map[ $f['name'] ] = $f['key'];
		}
	}
	// Wait until the v2 field group is registered (e.g. mid-deploy, the old
	// acf-fields.php may still be live); returning false retries on a later load.
	if ( ! isset( $map['hero_h1'], $map['process_steps'], $map['reviews'] ) ) {
		return false;
	}
	foreach ( $keys as $k ) {
		$v = $d[ $k ];
		if ( 'industries_cards' === $k ) {
			// The art key is a design detail, not an editable field.
			$v = array_map(
				function ( $c ) {
					unset( $c['key'] );
					return $c;
				},
				$v
			);
		}
		update_field( isset( $map[ $k ] ) ? $map[ $k ] : $k, $v, $id );
	}

	foreach ( bx_home_v2_yoast_meta() as $mk => $mv ) {
		update_post_meta( $id, $mk, $mv );
	}
	// New social image (uploaded to the Media Library before this runs).
	$og_id = function_exists( 'bx_home_og_attachment_id' ) ? bx_home_og_attachment_id() : 0;
	if ( $og_id ) {
		$og_url = (string) wp_get_attachment_url( $og_id );
		update_post_meta( $id, '_yoast_wpseo_opengraph-image', $og_url );
		update_post_meta( $id, '_yoast_wpseo_opengraph-image-id', (string) $og_id );
		update_post_meta( $id, '_yoast_wpseo_twitter-image', $og_url );
		update_post_meta( $id, '_yoast_wpseo_twitter-image-id', (string) $og_id );
		update_post_meta( $og_id, '_wp_attachment_image_alt', BX_HOME_OG_ALT );
	}
	// Re-save so Yoast rebuilds the page's indexable from the new meta.
	wp_update_post( array( 'ID' => $id ) );
	return true;
}
