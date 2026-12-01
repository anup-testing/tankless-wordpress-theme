/**
 * Effects shared by the section blocks: content that fades in on scroll and the light that travels round image borders.
 */
import { $$ } from '../../blocks-shared/view-helpers';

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

initReveal();
initRings();
