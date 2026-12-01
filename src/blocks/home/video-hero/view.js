/**
 * The background video: starts once the page has loaded, pauses off screen and for visitors who ask for less motion,
 * and has a pause button.
 */
import {
	$,
	$$,
	createButton,
	prefersReducedMotion,
} from '../../../blocks-shared/view-helpers';

const icon = ( path ) =>
	`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${ path }</svg>`;
const PLAY = icon( '<path d="M7 4v16l13-8z" fill="currentColor"/>' );
const PAUSE = icon( '<path d="M8 5v14M16 5v14"/>' );

function initVideo( media ) {
	const video = $( 'video', media );

	if ( ! video ) {
		return;
	}

	const button = createButton( 'Pause background video', 'video-toggle' );
	let inView = true;
	let loaded = document.readyState === 'complete';
	let pausedByVisitor = false;

	video.muted = true;
	video.setAttribute( 'aria-hidden', 'true' );
	media.append( button );

	const autoPlay = () => {
		if (
			loaded &&
			inView &&
			! pausedByVisitor &&
			! prefersReducedMotion()
		) {
			video.play().catch( () => {} );
		}
	};
	const sync = () => {
		button.innerHTML = video.paused ? PLAY : PAUSE;
		button.setAttribute(
			'aria-label',
			video.paused ? 'Play background video' : 'Pause background video'
		);
	};

	// The video starts only after the page has loaded, so it never delays the first paint.
	if ( ! loaded ) {
		window.addEventListener(
			'load',
			() => {
				loaded = true;
				autoPlay();
			},
			{ once: true }
		);
	}

	button.addEventListener( 'click', () => {
		pausedByVisitor = ! video.paused;

		if ( video.paused ) {
			video.play().catch( () => {} );
		} else {
			video.pause();
		}
	} );
	video.addEventListener( 'play', sync );
	video.addEventListener( 'pause', sync );

	// Some phones block autoplay: start on the first tap instead.
	[ 'touchend', 'click' ].forEach( ( type ) =>
		document.addEventListener(
			type,
			( event ) => {
				if (
					video.paused &&
					! event.target.closest?.( '.video-toggle' )
				) {
					autoPlay();
				}
			},
			{ passive: true }
		)
	);

	if ( 'IntersectionObserver' in window ) {
		new window.IntersectionObserver(
			( [ entry ] ) => {
				inView = entry.isIntersecting;

				if ( inView ) {
					autoPlay();
				} else {
					video.pause();
				}
			},
			{ threshold: 0.1 }
		).observe( video );
	}

	sync();
	autoPlay();
}

$$( '.vhero-media' ).forEach( initVideo );
