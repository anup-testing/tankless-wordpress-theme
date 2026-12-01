/**
 * Hides the header while the visitor scrolls down and shows it again on the way up. It stays visible near the top of
 * the page, while the menu is open and while something in it has focus.
 */
const header = document.querySelector(
	'.wp-site-blocks > header.wp-block-template-part'
);

if ( header ) {
	let lastY = window.scrollY;
	let ticking = false;

	const mustStay = () =>
		document.documentElement.classList.contains( 'has-modal-open' ) ||
		header.matches( ':focus-within' ) ||
		!! header.querySelector( '[aria-expanded="true"]' );

	const update = () => {
		ticking = false;
		const y = window.scrollY;
		const delta = y - lastY;

		if ( y < 120 || mustStay() ) {
			header.classList.remove( 'is-hidden' );
		} else if ( delta > 8 ) {
			header.classList.add( 'is-hidden' );
		} else if ( delta < -8 ) {
			header.classList.remove( 'is-hidden' );
		} else {
			return;
		}

		lastY = y;
	};

	window.addEventListener(
		'scroll',
		() => {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		},
		{ passive: true }
	);

	header.addEventListener( 'focusin', () =>
		header.classList.remove( 'is-hidden' )
	);
}
