/**
 * Testimonial slider: dots, arrows, swipe and autoplay.
 */
import {
	$,
	$$,
	createButton,
	prefersReducedMotion,
} from '../../../blocks-shared/view-helpers';

const AUTOPLAY_MS = 6000;

const perView = () => {
	if ( window.innerWidth <= 640 ) {
		return 1;
	}

	return window.innerWidth <= 960 ? 2 : 3;
};

function initSlider( root ) {
	const track = $( '.t-track', root );
	const cards = track ? $$( ':scope > .t-card', track ) : [];

	if ( ! cards.length ) {
		return;
	}

	const controls = document.createElement( 'div' );
	const dots = document.createElement( 'div' );
	const arrows = document.createElement( 'div' );
	const previousButton = createButton( 'Previous', 'icon-btn' );
	const nextButton = createButton( 'Next', 'icon-btn' );
	previousButton.dataset.prev = '';
	nextButton.dataset.next = '';
	controls.className = 't-controls';
	dots.className = 't-dots';
	arrows.className = 't-arrows';
	arrows.append( previousButton, nextButton );
	controls.append( dots, arrows );
	track.parentElement.after( controls );

	let index = 0;
	let timer;
	let startX = null;
	let resizeTimer;

	const maxIndex = () => Math.max( 0, cards.length - perView() );
	const go = ( target ) => {
		index = Math.max( 0, Math.min( target, maxIndex() ) );
		const gap =
			parseFloat( window.getComputedStyle( track ).columnGap ) || 0;
		const width = cards[ 0 ].getBoundingClientRect().width + gap;
		track.style.transform = `translateX(${ -index * width }px)`;
		[ ...dots.children ].forEach( ( dot, i ) =>
			dot.setAttribute( 'aria-current', String( i === index ) )
		);
	};
	const next = () => go( index >= maxIndex() ? 0 : index + 1 );
	const previous = () => go( index <= 0 ? maxIndex() : index - 1 );
	const stop = () => window.clearInterval( timer );
	const restart = () => {
		stop();

		if ( ! prefersReducedMotion() ) {
			timer = window.setInterval( next, AUTOPLAY_MS );
		}
	};
	const buildDots = () => {
		dots.replaceChildren(
			...Array.from( { length: maxIndex() + 1 }, ( _, i ) => {
				const dot = createButton( `Go to slide ${ i + 1 }` );
				dot.addEventListener( 'click', () => {
					go( i );
					restart();
				} );
				return dot;
			} )
		);
	};

	previousButton.addEventListener( 'click', () => {
		previous();
		restart();
	} );
	nextButton.addEventListener( 'click', () => {
		next();
		restart();
	} );
	root.addEventListener( 'mouseenter', stop );
	root.addEventListener( 'mouseleave', restart );
	track.addEventListener(
		'touchstart',
		( event ) => {
			startX = event.touches[ 0 ].clientX;
		},
		{ passive: true }
	);
	track.addEventListener( 'touchend', ( event ) => {
		if ( startX === null ) {
			return;
		}

		const distance = event.changedTouches[ 0 ].clientX - startX;

		if ( Math.abs( distance ) > 40 ) {
			( distance < 0 ? next : previous )();
			restart();
		}

		startX = null;
	} );
	window.addEventListener( 'resize', () => {
		window.clearTimeout( resizeTimer );
		resizeTimer = window.setTimeout( () => {
			buildDots();
			go( index );
			restart();
		}, 150 );
	} );

	buildDots();
	go( 0 );
	restart();
}

$$( '.testimonials' ).forEach( initSlider );
