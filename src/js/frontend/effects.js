/**
 * Effects shared by the section blocks: content that fades in on scroll, the light that travels round image borders and
 * the ripple of a pressed button.
 */
import { $$, prefersReducedMotion } from '../../blocks-shared/view-helpers';

/** Add `is-visible` to `.reveal` elements and process steps once they scroll into view. */
function initReveal() {
	const items = $$( '.reveal, .step' );

	if ( ! ( 'IntersectionObserver' in window ) ) {
		items.forEach( ( item ) => item.classList.add( 'is-visible' ) );
		return;
	}

	const observer = new window.IntersectionObserver(
		( entries ) =>
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			} ),
		{ threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
	);

	items.forEach( ( item ) => observer.observe( item ) );
}

/** Image borders only animate while the image is on screen. */
function initRings() {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const observer = new window.IntersectionObserver( ( entries ) =>
		entries.forEach( ( entry ) =>
			entry.target.classList.toggle( 'is-live', entry.isIntersecting )
		)
	);

	$$(
		'.media-frame, .photo-frame, .video-showcase, .about-banner, .about-photo, .card-media, .model-card, .post-card-media, .post-cover, .post-feature-media'
	).forEach( ( frame ) => observer.observe( frame ) );
}

/** A ripple spreads from where a button is pressed. */
function initRipple() {
	document.addEventListener( 'pointerdown', ( event ) => {
		const button = event.target.closest( '.btn > .wp-block-button__link' );

		if ( ! button || prefersReducedMotion() ) {
			return;
		}

		const box = button.getBoundingClientRect();
		const size = Math.max( box.width, box.height );
		const ripple = document.createElement( 'span' );
		ripple.className = 'ripple';
		ripple.style.cssText = `width:${ size }px;height:${ size }px;left:${
			event.clientX - box.left - size / 2
		}px;top:${ event.clientY - box.top - size / 2 }px`;
		button.append( ripple );
		ripple.addEventListener( 'animationend', () => ripple.remove() );
	} );
}

initReveal();
initRings();
initRipple();
