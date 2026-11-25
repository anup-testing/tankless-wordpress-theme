<?php
/**
 * Title: Tankless Page: Repair
 * Slug: aktheme/tk-page-repair
 * Description: The whole Repair page. Insert it into an empty page.
 * Categories: ak-pages, tankless
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1440
 *
 * @package AK\Theme
 */

use AK\Theme\Modules\Patterns\SyncedSections;
use AK\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tk-hero tk-hero\u002d\u002dsub","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-hero tk-hero--sub"><!-- wp:group {"className":"tk-container tk-hero-grid","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-hero-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"tk-breadcrumb"} -->
<p class="tk-breadcrumb"><a href="<?php echo esc_url( Site::url( '' ) ); ?>">Home</a><span class="tk-sep">/</span>Repair</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Professional repair in Ontario</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Tankless Water Heater <span class="tk-accent">Repair in Ontario</span></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"tk-hero-lead"} -->
<p class="tk-hero-lead">We repair no hot water, ignition failures, fluctuating temperatures, error codes and unusual system noises with professional service.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"tk-btn-row"} -->
<div class="wp-block-buttons tk-btn-row"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Get a Free Installation Quote</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dghost"} -->
<div class="wp-block-button tk-btn tk-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#contact">Book a Free Consultation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-hero-unit"} -->
<figure class="wp-block-image size-full tk-hero-unit"><img src="<?php echo esc_url( Site::image( 'tankless-product.png' ) ); ?>" alt="The Tankless wall-mounted water heater"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section","layout":{"type":"default"}} -->
<section id="symptoms" class="wp-block-group alignfull tk-section"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Diagnostic guide</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Common Tankless Water Heater Problems and What Causes Them</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-tabs-group tk-symptoms","layout":{"type":"default"}} -->
<div class="wp-block-group tk-tabs-group tk-symptoms"><!-- wp:group {"className":"tk-card tk-tab-panel tk-symptom-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-tab-panel tk-symptom-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">No Hot Water</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>A complete loss of hot water usually stems from power or gas supply interruptions, ignition failure, or flow sensor issues. Venting restrictions or safety shutdowns can also stop the heating process before it starts.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"tk-cause-list"} -->
<ul class="wp-block-list tk-cause-list"><!-- wp:list-item -->
<li>Power or gas interruption</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Ignition failure</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Flow sensor fault</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Venting restriction</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Safety shutdown</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002dsm tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--sm tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Book a diagnosis</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-tab-panel tk-symptom-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-tab-panel tk-symptom-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Fluctuating Water Temperature</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Temperature swings are typically caused by sudden changes in water demand or an undersized unit. Scale buildup in the heat exchanger and faulty temperature or flow sensors also lead to inconsistent heating.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"tk-cause-list"} -->
<ul class="wp-block-list tk-cause-list"><!-- wp:list-item -->
<li>Sudden demand changes</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Undersized unit</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Heat exchanger scale</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Faulty temperature sensors</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002dsm tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--sm tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Book a diagnosis</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-tab-panel tk-symptom-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-tab-panel tk-symptom-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Cold Water Sandwich Effect</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>This temporary burst of cold water occurs when a tap is turned off and on quickly, reflecting normal on-demand heating rather than a breakdown. Adding a recirculation system can help eliminate this issue.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002doutline tk-btn\u002d\u002dsm tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--outline tk-btn--sm tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Ask about recirculation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-tab-panel tk-symptom-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-tab-panel tk-symptom-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Low Water Flow</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Reduced water volume is typically caused by scale buildup, inlet filter restrictions, or clogged plumbing lines. Malfunctioning flow sensors and high simultaneous household demand can also limit overall flow.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"tk-cause-list"} -->
<ul class="wp-block-list tk-cause-list"><!-- wp:list-item -->
<li>Scale build-up</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Clogged inlet filter</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Restricted plumbing</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Faulty flow sensor</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>High simultaneous demand</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002dsm tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--sm tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Book a diagnosis</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-tab-panel tk-symptom-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-tab-panel tk-symptom-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Water Leaks</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Leaks often stem from loose fittings, worn valves, pressure issues, or heat exchanger corrosion. Because water, gas, and electrical components share a compact space, leaks require prompt professional attention.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"tk-cause-list"} -->
<ul class="wp-block-list tk-cause-list"><!-- wp:list-item -->
<li>Loose fittings</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Worn valves</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Pressure problems</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Heat exchanger corrosion</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002dsm tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--sm tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Get help now</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-tab-panel tk-symptom-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-tab-panel tk-symptom-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Unit Shutting Off / Short Cycling</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Premature shutdowns usually happen when safety controls detect flow irregularities, venting blockages, or inconsistent gas supply. Scale buildup and failing sensors can also trigger automatic safety cutoffs.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"tk-cause-list"} -->
<ul class="wp-block-list tk-cause-list"><!-- wp:list-item -->
<li>Flow irregularities</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Venting blockage</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Inconsistent gas supply</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Scale build-up</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Failing sensors</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002dsm tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--sm tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Book a diagnosis</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002ddark","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--dark"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Service process</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Tankless Water Heater Diagnosis and Repair Process</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>A clear, step-by-step approach to get your hot water system back to reliable performance.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-steps tk-steps\u002d\u002d4","layout":{"type":"default"}} -->
<div class="wp-block-group tk-steps tk-steps--4"><!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Initial Diagnosis</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We review error codes, symptoms, flow and repair history.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">System Inspection</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We check supply, venting, flow, sensors and heating parts.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Repair Recommendation</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We explain the fault and fix before proceeding.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Repair and Testing</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We verify temperature, flow, cleared errors and safety.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-grid tk-grid-2 tk-image-strip","layout":{"type":"default"}} -->
<div class="wp-block-group tk-grid tk-grid-2 tk-image-strip"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-photo-frame"} -->
<figure class="wp-block-image size-full tk-photo-frame"><img src="<?php echo esc_url( Site::image( 'tankless-repair.webp' ) ); ?>" alt="Technician testing a Tankless unit with a handheld meter"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-photo-frame"} -->
<figure class="wp-block-image size-full tk-photo-frame"><img src="<?php echo esc_url( Site::image( 'tankless-service-2.webp' ) ); ?>" alt="Technician reading the display on a Tankless unit"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Homeowner checks</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">What You Can Safely Check Before Calling a Technician</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>A few simple observations can help our technician diagnose the problem faster. Stick to looking, never to repairing.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-grid tk-grid-3","layout":{"type":"default"}} -->
<div class="wp-block-group tk-grid tk-grid-3"><!-- wp:group {"className":"tk-card tk-check-card tk-ico tk-i-power-supply","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-check-card tk-ico tk-i-power-supply"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Power Supply</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Whether the unit is receiving power.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-check-card tk-ico tk-i-breaker","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-check-card tk-ico tk-i-breaker"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Breaker</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Whether a relevant breaker has tripped.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-check-card tk-ico tk-i-gas-supply","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-check-card tk-ico tk-i-gas-supply"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Gas Supply</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Whether the gas supply has been unintentionally shut off.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-check-card tk-ico tk-i-display","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-check-card tk-ico tk-i-display"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Display</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>What, if anything, the unit's display is showing.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-check-card tk-ico tk-i-intake-exhaust","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-check-card tk-ico tk-i-intake-exhaust"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Intake &amp; Exhaust</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Whether outdoor intake or exhaust openings are visibly blocked.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-check-card tk-ico tk-i-pin","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-check-card tk-ico tk-i-pin"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Scope of Issue</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Whether the issue affects every fixture in the home or just one.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-warning-card tk-check-card tk-ico tk-i-what-not-to-do-by-yourself","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-warning-card tk-check-card tk-ico tk-i-what-not-to-do-by-yourself"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">What Not to Do by Yourself</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Tankless systems involve gas, electricity, combustion and venting, all of which carry real safety risk if handled incorrectly. This type of work should be left to a qualified technician.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002ddark tk-versus","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--dark tk-versus"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head tk-section-head\u002d\u002dcenter","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head tk-section-head--center"><!-- wp:heading -->
<h2 class="wp-block-heading"><span class="tk-versus-kicker">Tankless water heater</span> Replacement vs. <em>Repair</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-versus-grid","layout":{"type":"default"}} -->
<div class="wp-block-group tk-versus-grid"><!-- wp:group {"tagName":"article","className":"tk-versus-card tk-versus-card\u002d\u002dreplace","layout":{"type":"default"}} -->
<article class="wp-block-group tk-versus-card tk-versus-card--replace"><!-- wp:group {"className":"tk-versus-head tk-ico tk-i-refresh","layout":{"type":"default"}} -->
<div class="wp-block-group tk-versus-head tk-ico tk-i-refresh"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><small>When</small> <strong>Replacement</strong> <small class="tk-versus-sense">Makes Sense</small></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p>Consider a new unit when ongoing issues and rising costs make replacement the smarter long-term solution.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"tk-versus-list"} -->
<ul class="wp-block-list tk-versus-list"><!-- wp:list-item -->
<li>Frequent breakdowns</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Costly component failure</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Higher energy bills</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Unit is 10+ years old</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Better performance with a new system</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-versus-btn tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-versus-btn tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Get a Replacement Quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></article>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-versus-unit"} -->
<figure class="wp-block-image size-full tk-versus-unit"><img src="<?php echo esc_url( Site::image( 'tankless-unit.png' ) ); ?>" alt="The Tankless water heater unit"/></figure>
<!-- /wp:image -->
<!-- wp:group {"tagName":"article","className":"tk-versus-card tk-versus-card\u002d\u002drepair","layout":{"type":"default"}} -->
<article class="wp-block-group tk-versus-card tk-versus-card--repair"><!-- wp:group {"className":"tk-versus-head tk-ico tk-i-wrench","layout":{"type":"default"}} -->
<div class="wp-block-group tk-versus-head tk-ico tk-i-wrench"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><small>When</small> <strong>Repair</strong> <small class="tk-versus-sense">Makes Sense</small></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p>A repair can often restore your system quickly and affordably when the issue is minor and the unit is still in good condition.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"tk-versus-list"} -->
<ul class="wp-block-list tk-versus-list"><!-- wp:list-item -->
<li>Isolated fault or minor issue</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Unit is otherwise operating well</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Lower upfront cost</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Fast and convenient service</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Genuine parts readily available</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-versus-btn tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-versus-btn tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Schedule a Repair Service</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></article>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002ddark","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--dark"><!-- wp:group {"className":"tk-container tk-split","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Questions to Consider Before Replacing</h2>
<!-- /wp:heading -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Get a Free Replacement Quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:list {"ordered":true,"className":"tk-q-list"} -->
<ol class="wp-block-list tk-q-list"><!-- wp:list-item -->
<li>How old is the unit?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>What component exactly has failed?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Has the unit needed repairs before?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Are replacement parts still readily available?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Is the unit properly sized for the home?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Does the current system still meet the household's hot water needs?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Would a newer system provide better performance, capacity, or efficiency?</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Tankless water heater</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Installation &amp; Maintenance</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-grid tk-grid-2","layout":{"type":"default"}} -->
<div class="wp-block-group tk-grid tk-grid-2"><!-- wp:group {"tagName":"article","className":"tk-card","layout":{"type":"default"}} -->
<article class="wp-block-group tk-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-card-media"} -->
<figure class="wp-block-image size-full tk-card-media"><img src="<?php echo esc_url( Site::image( 'tankless-buy-1.webp' ) ); ?>" alt="Technician connecting a new Tankless unit"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tankless Water Heater Installation</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Sizing, professional installation and testing.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tk-link-arrow"} -->
<p class="tk-link-arrow"><a href="<?php echo esc_url( Site::url( 'installation' ) ); ?>">Learn more about tankless water heater installation</a></p>
<!-- /wp:paragraph --></article>
<!-- /wp:group -->
<!-- wp:group {"tagName":"article","className":"tk-card","layout":{"type":"default"}} -->
<article class="wp-block-group tk-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-card-media"} -->
<figure class="wp-block-image size-full tk-card-media"><img src="<?php echo esc_url( Site::image( 'tankless-maintenance.webp' ) ); ?>" alt="Technician checking a Tankless unit"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tankless Water Heater Maintenance</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Helps reduce scale and keep hot water consistent.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tk-link-arrow"} -->
<p class="tk-link-arrow"><a href="<?php echo esc_url( Site::url( 'maintenance' ) ); ?>">Learn more about tankless water heater maintenance</a></p>
<!-- /wp:paragraph --></article>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<?php echo SyncedSections::block( 'tk-reviews' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container tk-faq-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-faq-wrap"><!-- wp:group {"className":"tk-faq-aside","layout":{"type":"default"}} -->
<div class="wp-block-group tk-faq-aside"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Frequently asked questions</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Frequently Asked Questions</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Find quick answers to common questions about the Tankless installation, maintenance, and support services.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-faq-list","layout":{"type":"default"}} -->
<div class="wp-block-group tk-faq-list"><!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary>Why does my tankless water heater have no hot water?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Common causes include an interrupted gas or power supply, a tripped breaker, ignition failure, a faulty flow sensor, or a safety shutdown caused by blocked venting. Check that the unit has power and gas and note any error code on the display. If hot water doesn't return, book a diagnosis with a qualified technician.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Why is my tankless water heater temperature fluctuating?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Temperature swings are usually caused by sudden changes in water demand, a unit that is undersized for the household, scale buildup in the heat exchanger, or a faulty temperature or flow sensor. A technician can check flow rates and test the sensors to find the cause.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Why does my tankless water heater keep shutting off?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Repeated shutdowns usually mean a safety control has detected a problem, such as a flow irregularity, a venting blockage, or an inconsistent gas supply. Scale buildup and failing sensors can also trigger automatic cutoffs. Because these are safety systems, the cause should be diagnosed by a qualified technician.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Is the cold water sandwich effect normal?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Yes. A brief burst of cold water when a tap is turned off and quickly back on is a normal trait of on-demand heating, not a sign of a breakdown. Adding a recirculation system can help reduce or eliminate it.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Can my existing gas line support a tankless water heater?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Not always. Tankless units typically need more gas flow than tank-style heaters, so the size and length of your gas line and the capacity of your meter need to be checked first. A technician can assess your existing line and tell you whether an upgrade is needed.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Why is my tankless water heater leaking?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Leaks usually come from loose fittings, worn valves, pressure issues, or corrosion in the heat exchanger. Because water, gas, and electrical components share a compact space, shut off the water supply to the unit if it's safe to do so and have it inspected promptly.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Can a tankless water heater be repaired instead of replaced?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Often, yes. A repair usually makes sense when the fault is isolated, the unit is otherwise working well, and parts are readily available. Replacement is worth considering when breakdowns are frequent, a costly component has failed, or the unit is more than 10 years old.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<?php echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
