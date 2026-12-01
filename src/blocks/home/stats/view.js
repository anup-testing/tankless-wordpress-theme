/**
 * Figures marked `count` count up from zero when they scroll into view.
 */
import { $$, prefersReducedMotion } from '../../../blocks-shared/view-helpers';

const DURATION_MS = 1600;

function countUp( element ) {
	const text = element.textContent.trim();
	const target = Number( text );

	if ( ! target ) {
		return;
	}

	const decimals = ( text.split( '.' )[ 1 ] || '' ).length;
	const start = window.performance.now();
	const tick = ( now ) => {
		const progress = Math.min( ( now - start ) / DURATION_MS, 1 );
		const eased = 1 - Math.pow( 1 - progress, 3 );
		element.textContent = ( target * eased ).toFixed( decimals );

		if ( progress < 1 ) {
			window.requestAnimationFrame( tick );
		}
	};

	window.requestAnimationFrame( tick );
}

if ( ! prefersReducedMotion() && 'IntersectionObserver' in window ) {
	const observer = new window.IntersectionObserver(
		( entries ) =>
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					countUp( entry.target );
					observer.unobserve( entry.target );
				}
			} ),
		{ threshold: 0.6 }
	);

	$$( '.stats .count' ).forEach( ( element ) => observer.observe( element ) );
}
