<?php
/**
 * Title: Tankless Sizing Calculator
 * Slug: tankless/tk-calculator
 * Description: Estimates peak flow and unit size from the fixtures running at once.
 * Categories: tankless
 * Viewport Width: 1440
 *
 * @package Tankless\Theme
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:html -->
<div class="tk-calc" data-calc>
          <div class="tk-calc-form">
            <h3>At your busiest moment, what's running?</h3>
            <p>Use the + and − buttons for each fixture.</p>
            <div class="tk-fixture" data-gpm="2.0">
              <span class="tk-fixture-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 4h6a4 4 0 0 1 4 4v1M10 13v1M14 13v1M18 13v1M12 17v1M16 17v1"/><path d="M10 9h8"/></svg><span>Showers<small>~2.0 GPM each</small></span></span>
              <span class="tk-stepper"><button type="button" data-step="-1" aria-label="Fewer showers">−</button><output>2</output><button type="button" data-step="1" aria-label="More showers">+</button></span>
            </div>
            <div class="tk-fixture" data-gpm="1.5">
              <span class="tk-fixture-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3v6M8 9h8v3H8zM12 12v3M4 21h16"/></svg><span>Kitchen faucet<small>~1.5 GPM</small></span></span>
              <span class="tk-stepper"><button type="button" data-step="-1" aria-label="Fewer kitchen faucets">−</button><output>1</output><button type="button" data-step="1" aria-label="More kitchen faucets">+</button></span>
            </div>
            <div class="tk-fixture" data-gpm="1.0">
              <span class="tk-fixture-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M7 7h7a3 3 0 0 1 3 3v1M17 14v2M3 21h18"/></svg><span>Bathroom faucet<small>~1.0 GPM</small></span></span>
              <span class="tk-stepper"><button type="button" data-step="-1" aria-label="Fewer bathroom faucets">−</button><output>0</output><button type="button" data-step="1" aria-label="More bathroom faucets">+</button></span>
            </div>
            <div class="tk-fixture" data-gpm="1.5">
              <span class="tk-fixture-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="13" r="4"/><path d="M8 6h.01M12 6h4"/></svg><span>Dishwasher / washer<small>~1.5 GPM each</small></span></span>
              <span class="tk-stepper"><button type="button" data-step="-1" aria-label="Fewer appliances">−</button><output>0</output><button type="button" data-step="1" aria-label="More appliances">+</button></span>
            </div>
            <div class="tk-range-field">
              <label for="inletTemp">Incoming water temperature <span data-out="inlet">7°C</span></label>
              <input type="range" id="inletTemp" min="2" max="15" value="7" step="1">
            </div>
            <p style="font-size:.8125rem;line-height:1.25rem;margin-top:.6rem">Ontario winter groundwater is typically 4–10°C. Colder water needs a bigger unit.</p>
          </div>
          <div class="tk-calc-result" aria-live="polite">
            <span class="tk-eyebrow">Your estimate</span>
            <div class="tk-gauge">
              <svg viewBox="0 0 190 190" aria-hidden="true">
                <defs><linearGradient id="gaugeGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1ea7ff"/><stop offset="1" stop-color="#1ea7ff"/></linearGradient></defs>
                <circle class="tk-track" cx="95" cy="95" r="80"/>
                <circle class="tk-bar" cx="95" cy="95" r="80"/>
              </svg>
              <div class="tk-gauge-value"><strong data-out="gpm">0</strong><small>GPM peak flow</small></div>
            </div>
            <h3><span data-out="size">–</span> unit</h3>
            <p data-out="desc"></p>
            <p style="margin:0">Temperature rise needed: <strong style="color:#fff"><span data-out="rise">0</span>°F</strong></p>
            <p class="tk-calc-note">Rough guide only. Final sizing needs an on-site check of gas supply, venting and your actual fixtures.</p>
            <a href="#contact" class="tk-calc-cta">Book a sizing visit </a>
          </div>
        </div>
<!-- /wp:html -->
