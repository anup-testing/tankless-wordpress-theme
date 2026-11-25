<?php
/**
 * Title: Tankless Page: Installation
 * Slug: aktheme/tk-page-installation
 * Description: The whole Installation page. Insert it into an empty page.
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
<p class="tk-breadcrumb"><a href="<?php echo esc_url( Site::url( '' ) ); ?>">Home</a><span class="tk-sep">/</span>Installation</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Tankless Water Heater <span class="tk-accent">Installation in Ontario</span></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"tk-hero-lead"} -->
<p class="tk-hero-lead">Endless hot water, lower bills, and a more efficient home. Get professional tankless water heater installation by trusted experts across Ontario.</p>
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
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container tk-split","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Hot Water That Fits the Way Your Home Uses It</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>On-demand hot water in less space than a storage tank. We size, connect, vent and test the system to applicable Ontario requirements.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-photo-frame"} -->
<figure class="wp-block-image size-full tk-photo-frame"><img src="<?php echo esc_url( Site::image( 'tankless-buy-1.webp' ) ); ?>" alt="Homeowners looking on as a technician connects a Tankless unit"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002ddark","layout":{"type":"default"}} -->
<section id="process" class="wp-block-group alignfull tk-section tk-section--dark"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Step-by-step rigor</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Our Installation Process</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Five steps, from sizing to walkthrough.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-steps","layout":{"type":"default"}} -->
<div class="wp-block-group tk-steps"><!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Proper System Sizing</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We check peak demand, water temperature and fuel supply.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Professional Gas &amp; Electrical Connections</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Completed to the requirements for your installation and equipment.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Permits &amp; Required Inspections</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We coordinate them where required.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Testing &amp; Commissioning</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We confirm operation, temperature, flow and safety performance.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-step"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Installation Walkthrough</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>How to use it, maintain it and what the warranty covers.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Book Your Tankless Water Heater Installation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section"><!-- wp:group {"className":"tk-container tk-split","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Why choose tankless</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Why switch to a tankless water heater?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>A storage tank keeps a reservoir of water hot all day. A tankless system heats water as it passes through the unit, only when you turn on the tap.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>For homeowners considering the switch, the benefits can include:</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">See If Tankless Is Right for Your Home</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:list {"className":"tk-x-list"} -->
<ul class="wp-block-list tk-x-list"><!-- wp:list-item -->
<li><strong>Hot water on demand</strong> <em>Endless supply</em></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>More usable space</strong> <em>Wall-mounted</em></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>No storage tank</strong> <em>Less risk</em></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Potential energy savings</strong> <em>No standby loss</em></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Long service life</strong> <em>Built to last</em></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dalt","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--alt"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Our tankless installation services</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Tankless Water Heater Installation for Different Home Setups</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-tabs-group","layout":{"type":"default"}} -->
<div class="wp-block-group tk-tabs-group"><!-- wp:group {"className":"tk-tab-panel tk-card","layout":{"type":"default"}} -->
<div class="wp-block-group tk-tab-panel tk-card"><!-- wp:group {"className":"tk-split","layout":{"type":"default"}} -->
<div class="wp-block-group tk-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tankless-to-Tankless Replacement</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Replacement can be straightforward when the new unit is compatible with the existing installation. However, venting, gas supply, electrical requirements, connections and clearances must still be assessed.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:list {"className":"tk-check-list"} -->
<ul class="wp-block-list tk-check-list"><!-- wp:list-item -->
<li>Venting</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Gas supply</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Electrical requirements</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Connections</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Clearances</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-tab-panel tk-card","layout":{"type":"default"}} -->
<div class="wp-block-group tk-tab-panel tk-card"><!-- wp:group {"className":"tk-split","layout":{"type":"default"}} -->
<div class="wp-block-group tk-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tank-to-Tankless Conversion</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Conversion may require modifications to the gas supply, venting, electrical service, water connections, condensate drainage and mounting location. A site assessment determines your home's requirements.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:list {"className":"tk-check-list"} -->
<ul class="wp-block-list tk-check-list"><!-- wp:list-item -->
<li>Gas supply</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Venting</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Electrical service</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Water connections</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Condensate drainage</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Mounting location</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-tab-panel tk-card","layout":{"type":"default"}} -->
<div class="wp-block-group tk-tab-panel tk-card"><!-- wp:group {"className":"tk-split","layout":{"type":"default"}} -->
<div class="wp-block-group tk-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">New Tankless Installation</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We'll assess the location and requirements for equipment placement, water connections, fuel or electrical supply, venting and drainage.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:list {"className":"tk-check-list"} -->
<ul class="wp-block-list tk-check-list"><!-- wp:list-item -->
<li>Equipment placement</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Water connections</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Fuel or electrical supply</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Venting</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Drainage</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container tk-split tk-split\u002d\u002dreverse","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-split tk-split--reverse"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-photo-frame"} -->
<figure class="wp-block-image size-full tk-photo-frame"><img src="<?php echo esc_url( Site::image( 'tankless-installation.webp' ) ); ?>" alt="Technician installing a Tankless water heater"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Step-by-step rigor</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">What's Included in a Tankless Water Heater Installation?</h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"tk-check-list tk-check-list\u002d\u002dtwo"} -->
<ul class="wp-block-list tk-check-list tk-check-list--two"><!-- wp:list-item -->
<li>Home &amp; hot water assessment</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Installation planning</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>System sizing</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Mounting and connection</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Gas, venting, water and electrical work as required</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>System testing</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Homeowner walkthrough</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Get a Free Installation Quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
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
<details class="wp-block-details" open><summary>How long does a tankless water heater installation take?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Many straightforward tankless-to-tankless replacements can be completed in a day. Conversions from a storage tank, or installations that need changes to gas piping, venting, or electrical service, can take longer. We'll give you an estimated timeline after assessing your home.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Do I need a permit to install a tankless water heater in Ontario?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>It depends on the work involved and your municipality. Changes to gas piping, venting, or plumbing may require a permit or inspection, and gas appliance work in Ontario must be carried out by a certified gas technician. We'll confirm what applies to your installation and coordinate the required process.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Can I replace my traditional tank with a tankless water heater?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>In most homes, yes. A tank-to-tankless conversion can involve changes to the gas supply, venting, electrical service, water connections, condensate drainage, and mounting location. A site assessment determines what your home will require.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>What size tankless water heater do I need?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Sizing is based on the flow rate your household needs at peak times and the temperature of your incoming water, not simply the number of people living in the home. We look at your fixtures and usage to recommend an appropriately sized unit.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Can my existing gas line support a tankless water heater?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Not always. Tankless units typically need more gas flow than tank-style heaters, so the size and length of your gas line and the capacity of your meter need to be checked first. We'll assess your existing line and tell you whether an upgrade is needed.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Does a tankless water heater need maintenance?<span class="tk-faq-icon"></span></summary><!-- wp:paragraph -->
<p>Yes. Periodic maintenance, such as flushing the heat exchanger to remove scale and cleaning the inlet water filter, helps keep the unit running efficiently. How often depends on your water hardness and the manufacturer's recommendations.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<?php echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
