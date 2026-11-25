<?php
/**
 * Title: Tankless Page: Zero Maintenance
 * Slug: aktheme/tk-page-maintenance
 * Description: The whole Zero Maintenance page. Insert it into an empty page.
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
<p class="tk-breadcrumb"><a href="<?php echo esc_url( Site::url( '' ) ); ?>">Home</a><span class="tk-sep">/</span>Zero Maintenance</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Tankless, simplified</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Zero Maintenance <span class="tk-accent-water">Required</span></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"tk-hero-lead"} -->
<p class="tk-hero-lead">Hot water every time you turn on the tap, with no annual tune-ups, draining or constant checks.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"tk-btn-row"} -->
<div class="wp-block-buttons tk-btn-row"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Get a Free Consultation</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dghost"} -->
<div class="wp-block-button tk-btn tk-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#compare">What you no longer do</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-hero-unit"} -->
<figure class="wp-block-image size-full tk-hero-unit"><img src="<?php echo esc_url( Site::image( 'tankless-product.png' ) ); ?>" alt="The Tankless wall-mounted water heater"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container tk-grid tk-grid-2","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-grid tk-grid-2"><!-- wp:group {"className":"tk-card tk-ico tk-i-built-for-long-term-performance","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-ico tk-i-built-for-long-term-performance"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Built for Long-Term Performance</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Engineered for reliability with minimal upkeep, just install and enjoy.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-ico tk-i-more-uptime-less-hassle","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-ico tk-i-more-uptime-less-hassle"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">More Uptime, Less Hassle</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Continuous hot water with fewer service visits and lower long-term costs.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002ddark","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--dark"><!-- wp:group {"className":"tk-container tk-split","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Why it matters</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Maintenance is the hidden cost of owning a water heater</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"tk-hero-lead"} -->
<p class="tk-hero-lead">Skipped servicing on a traditional tank can mean higher bills, lukewarm water and early breakdowns.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-grid tk-grid-2","layout":{"type":"default"}} -->
<div class="wp-block-group tk-grid tk-grid-2"><!-- wp:group {"className":"tk-benefit tk-ico tk-i-clock","layout":{"type":"default"}} -->
<div class="wp-block-group tk-benefit tk-ico tk-i-clock"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Your Time Back</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>No tune-ups or service windows.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-benefit tk-ico tk-i-predictable-costs","layout":{"type":"default"}} -->
<div class="wp-block-group tk-benefit tk-ico tk-i-predictable-costs"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Predictable Costs</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Fewer surprise service visits.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-benefit tk-ico tk-i-consistent-hot-water","layout":{"type":"default"}} -->
<div class="wp-block-group tk-benefit tk-ico tk-i-consistent-hot-water"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Consistent Hot Water</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>On-demand comfort, day after day.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-benefit tk-ico tk-i-peace-of-mind-at-home","layout":{"type":"default"}} -->
<div class="wp-block-group tk-benefit tk-ico tk-i-peace-of-mind-at-home"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Peace of Mind at Home</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>A system built to last.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section","layout":{"type":"default"}} -->
<section id="compare" class="wp-block-group alignfull tk-section"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head tk-section-head\u002d\u002dcenter","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head tk-section-head--center"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">The difference</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">What You No Longer Have to Do</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:table {"className":"tk-compare"} -->
<figure class="wp-block-table tk-compare"><table><thead><tr><th>Routine task</th><th>Traditional tank</th><th>The Tankless</th></tr></thead><tbody><tr><td>Draining sediment</td><td>Recommended yearly</td><td>No tank to drain</td></tr><tr><td>Anode rod inspection</td><td>Check and replace over time</td><td>No anode rod</td></tr><tr><td>Tank corrosion &amp; leak checks</td><td>Ongoing</td><td>No storage tank</td></tr><tr><td>Booking a service visit</td><td>Typically every year</td><td>Not required</td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002ddark","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--dark"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head tk-section-head\u002d\u002dcenter","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head tk-section-head--center"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">See it in action</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Install Once. Enjoy Endlessly.</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:video {"className":"tk-video-showcase"} -->
<figure class="wp-block-video tk-video-showcase"><video autoplay controls loop muted poster="https://thetankless.ca/wp-content/uploads/2026/11/cd0683c861fb384084634f4f0f01bed3194a7e1b.webp" preload="auto" src="https://thetankless.ca/wp-content/uploads/2026/05/the-Tankless.mp4" playsinline></video><figcaption class="wp-element-caption"><strong>Install once. Enjoy endlessly.</strong><br>No tank to drain · No anode rod · No yearly service visit</figcaption></figure>
<!-- /wp:video --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-cta-band","layout":{"type":"default"}} -->
<div class="wp-block-group tk-cta-band"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Install Once. Enjoy Endlessly.</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Speak with our advisor now to upgrade to The Tankless and experience a truly maintenance-free home.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"tk-btn-row"} -->
<div class="wp-block-buttons tk-btn-row"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Get a Free Consultation</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dghost"} -->
<div class="wp-block-button tk-btn tk-btn--ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( Site::url( '' ) ); ?>#compare">Compare Plans</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<?php echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
