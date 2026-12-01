/**
 * The video plays, muted, while it is on screen. It stays on its poster for visitors who ask for less motion.
 */
import {
	$,
	$$,
	prefersReducedMotion,
} from '../../../blocks-shared/view-helpers';

function initShowcase( box ) {
	const video = $( 'video', box );

	if ( ! video ) {
		return;
	}

	let inView = ! ( 'IntersectionObserver' in window );

	video.muted = true;
	video.loop = true;
	video.controls = false;

	const play = () => {
		if ( inView && video.paused && ! prefersReducedMotion() ) {
			video.play().catch( () => {} );
		}
	};

	// Some phones block autoplay: start on the first interaction instead.
	[ 'pointerdown', 'touchstart', 'scroll', 'keydown' ].forEach( ( type ) =>
		window.addEventListener( type, play, { once: true, passive: true } )
	);

	if ( 'IntersectionObserver' in window ) {
		new window.IntersectionObserver(
			( [ entry ] ) => {
				inView = entry.isIntersecting;

				if ( inView ) {
					play();
				} else {
					video.pause();
				}
			},
			{ threshold: 0.15 }
		).observe( box );
	}

	play();
}

$$( '.video-showcase' ).forEach( initShowcase );
