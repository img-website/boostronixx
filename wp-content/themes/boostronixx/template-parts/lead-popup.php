<?php
/**
 * Lead-capture popup.
 *
 * Rendered site-wide so any CTA can open it with `data-bx-lead` instead of
 * sending the visitor off to /contact/ (mobile users were dropping out at that
 * jump). It still auto-opens after 10s on the FRONT PAGE ONLY — that was the
 * original design's behaviour and firing it on every page would be hostile.
 *
 * Dec 2026 redesign: form on the left; on desktop a dark desk photo with the
 * white logo, a "Grow your business" headline and three promises (layout from
 * the owner's reference image). Phones get a short photo strip instead. Sized
 * to fit the screen without scrolling (height-based rules in popup.css). Styles: assets/css/popup.css (loaded without blocking the page).
 * Open/close, submit fallback and the live preview: app.js. Submission,
 * validation and the +91 phone picker: the project-core plugin (forms.js),
 * which finds the fields by these IDs and the .bxfld wrappers, so keep them.
 * Note: forms.js hides every element inside the form whose id ends in
 * "Label" while sending, so no other id in the form may end that way.
 *
 * @package BoostronixX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Nothing to capture on the contact page — the full form is already there.
if ( is_page( 'contact' ) || is_page( 'thank-you' ) ) {
	return;
}

// When opened from a service page, that service is pre-selected.
$bx_pop_service = bx_current_service_slug();

// Side panel art: a dark desk photo (ChatGPT, Dec 2026) and the white logo.
$bx_pop_img  = get_template_directory_uri() . '/assets/img/';
$bx_pop_logo = bx_logo_white_url();
$bx_pop_logo = false !== strpos( $bx_pop_logo, '/boostronixx-white-logo.' ) ? $bx_pop_img . 'boostronixx-logo-white-320.webp' : $bx_pop_logo;

// Quick-pick goals: a tap writes the sentence into the message box.
$bx_pop_goals = array(
	array( 'lucide:phone-call', 'More enquiries', 'More calls and enquiries from Google.' ),
	array( 'lucide:graduation-cap', 'Admissions', 'More admission enquiries for our school.' ),
	array( 'lucide:stethoscope', 'Patients', 'More patient appointments for our hospital or clinic.' ),
	array( 'lucide:building-2', 'Site visits', 'More site visits for our real estate project.' ),
	array( 'lucide:shopping-bag', 'Online sales', 'More online orders for our store.' ),
);
?>
<div id="hpPop" role="dialog" aria-modal="true" aria-labelledby="hpTitle" aria-describedby="hpDesc" data-autoopen="<?php echo is_front_page() ? '1' : '0'; ?>" data-service="<?php echo esc_attr( $bx_pop_service ); ?>">
	<div class="hp-bd" data-hpclose></div>
	<div class="hp-card hp2<?php echo '' !== $bx_pop_service ? ' has-service' : ''; ?>">
		<button type="button" data-hpclose aria-label="Close" class="hp2-x"><iconify-icon icon="lucide:x" aria-hidden="true"></iconify-icon></button>

		<!-- Phones: a short photo strip with the logo instead of the side panel (decorative). -->
		<div class="hp2-strip" aria-hidden="true">
			<img class="hp2-strip-bg" src="<?php echo esc_url( $bx_pop_img . 'hp-desk-dark-480.webp' ); ?>" width="480" height="720" alt="" loading="lazy" decoding="async" />
			<img class="hp2-strip-logo" src="<?php echo esc_url( $bx_pop_logo ); ?>" width="320" height="72" alt="" loading="lazy" decoding="async" />
			<span>Grow your business</span>
		</div>

		<div class="hp2-grid">

			<!-- Form -->
			<div class="hp2-main">
				<p class="hp2-eye"><span class="hp2-dot" aria-hidden="true"></span>Free growth plan &middot; takes a minute</p>
				<h3 id="hpTitle" class="hp2-title font-display">Get a free <span class="hp2-hl">growth plan<svg viewBox="0 0 220 14" preserveAspectRatio="none" aria-hidden="true"><path d="M3 10c40-6 92-8 140-6 26 1 50 3 74 6" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg></span> for your business.</h3>
				<p id="hpDesc" class="hp2-sub">Tell us what you want more of. A real person replies with 2&ndash;3 practical wins within 24 hours.</p>

				<form id="hpForm" class="hp2-form" novalidate>
					<div class="bxfld hp2-f hp2-half">
						<input id="hpName" name="name" type="text" placeholder=" " autocomplete="name" required />
						<label for="hpName">Full name *</label>
						<span class="hp2-ok" aria-hidden="true"><iconify-icon icon="lucide:check"></iconify-icon></span>
					</div>
					<div class="bxfld hp2-f hp2-half">
						<input id="hpPhone" name="phone" type="tel" placeholder=" " autocomplete="tel" required />
						<label for="hpPhone">Phone *</label>
						<span class="hp2-ok" aria-hidden="true"><iconify-icon icon="lucide:check"></iconify-icon></span>
					</div>
					<div class="bxfld hp2-f hp2-email">
						<input id="hpEmail" name="email" type="email" placeholder=" " autocomplete="email" />
						<label for="hpEmail">Email</label>
						<span class="hp2-ok" aria-hidden="true"><iconify-icon icon="lucide:check"></iconify-icon></span>
					</div>
					<?php if ( '' !== $bx_pop_service ) : ?>
					<?php // Only shown on a service page, where it arrives already answered and just needs confirming. ?>
					<div class="bxfld float hp2-f hp2-half">
						<select id="hpService" name="service">
							<?php bx_service_select_options( $bx_pop_service ); ?>
						</select>
						<label for="hpService">Service needed</label>
						<span class="chev"><iconify-icon icon="lucide:chevron-down" aria-hidden="true"></iconify-icon></span>
					</div>
					<?php endif; ?>

					<div class="hp2-goals" role="group" aria-labelledby="hpGoalsHd">
						<p id="hpGoalsHd" class="hp2-goals-hd">Quick pick <span>&middot; or write your own below</span></p>
						<div class="hp2-chips">
							<?php foreach ( $bx_pop_goals as $bx_g ) : ?>
							<button type="button" class="hp2-chip" aria-pressed="false" data-goal="<?php echo esc_attr( $bx_g[1] ); ?>" data-msg="<?php echo esc_attr( $bx_g[2] ); ?>"><iconify-icon icon="<?php echo esc_attr( $bx_g[0] ); ?>" aria-hidden="true"></iconify-icon><?php echo esc_html( $bx_g[1] ); ?></button>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="bxfld hp2-f">
						<textarea id="hpMsg" name="message" rows="2" placeholder=" "></textarea>
						<label for="hpMsg">What do you want to grow?</label>
					</div>

					<p id="hpError" class="hp2-err hidden" role="alert"></p>

					<button id="hpSubmit" type="submit" class="hp2-btn">
						<span id="hpBtnLabel" class="hp2-btn-l">Get my free plan <iconify-icon icon="lucide:arrow-right" aria-hidden="true"></iconify-icon></span>
						<span id="hpSpinner" class="spinner hidden"></span>
					</button>
					<ul class="hp2-trust">
						<li><iconify-icon icon="lucide:lock" aria-hidden="true"></iconify-icon>Never shared</li>
						<li><iconify-icon icon="lucide:clock-3" aria-hidden="true"></iconify-icon>Reply in 24 hours</li>
						<li><iconify-icon icon="lucide:ban" aria-hidden="true"></iconify-icon>No spam</li>
					</ul>
				</form>
			</div>

			<!-- Side panel: dark desk photo, logo, headline and three promises. -->
			<aside class="hp2-vis" aria-label="Why BoostronixX">
				<picture class="hp2-v-photo" aria-hidden="true">
					<source type="image/avif" srcset="<?php echo esc_url( $bx_pop_img . 'hp-desk-dark-480.avif' ); ?> 480w, <?php echo esc_url( $bx_pop_img . 'hp-desk-dark-800.avif' ); ?> 800w" sizes="420px" />
					<img src="<?php echo esc_url( $bx_pop_img . 'hp-desk-dark-480.webp' ); ?>" srcset="<?php echo esc_url( $bx_pop_img . 'hp-desk-dark-480.webp' ); ?> 480w, <?php echo esc_url( $bx_pop_img . 'hp-desk-dark-800.webp' ); ?> 800w" sizes="420px" width="480" height="720" alt="" loading="lazy" decoding="async" />
				</picture>
				<span class="hp2-v-shade" aria-hidden="true"></span>
				<img class="hp2-v-logo" src="<?php echo esc_url( $bx_pop_logo ); ?>" width="320" height="72" alt="BoostronixX" loading="lazy" decoding="async" />
				<p class="hp2-v-h">Grow Your Business With <span>BoostronixX</span></p>
				<p class="hp2-v-sub">Let&rsquo;s turn your ideas into digital success.</p>
				<span class="hp2-v-rule" aria-hidden="true"></span>
				<ul class="hp2-v-feats">
					<li><iconify-icon icon="lucide:bar-chart-3" aria-hidden="true"></iconify-icon><span>More Growth</span></li>
					<li><iconify-icon icon="lucide:zap" aria-hidden="true"></iconify-icon><span>Smart Strategy</span></li>
					<li><iconify-icon icon="lucide:handshake" aria-hidden="true"></iconify-icon><span>Real Results</span></li>
				</ul>
			</aside>

		</div>
	</div>
</div>
