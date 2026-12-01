/**
 * Small helpers for the front-end scripts.
 * @param selector
 * @param context
 */
/**
 * The first element matching a selector.
 *
 * @param {string}           selector CSS selector.
 * @param {Document|Element} context  Where to look.
 * @return {Element|null} Element.
 */
export const $ = ( selector, context = document ) =>
	context.querySelector( selector );

/**
 * Every element matching a selector.
 *
 * @param {string}           selector CSS selector.
 * @param {Document|Element} context  Where to look.
 * @return {Element[]} Elements.
 */
export const $$ = ( selector, context = document ) => [
	...context.querySelectorAll( selector ),
];

export const prefersReducedMotion = () =>
	window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

/**
 * Index reached by an arrow key in a list of controls, wrapping around; null for any other key.
 *
 * @param {string} key    KeyboardEvent.key.
 * @param {number} index  Current index.
 * @param {number} length Number of controls.
 * @return {number|null} New index.
 */
export function arrowKeyIndex( key, index, length ) {
	const step = {
		ArrowRight: 1,
		ArrowDown: 1,
		ArrowLeft: -1,
		ArrowUp: -1,
	}[ key ];

	return step ? ( index + step + length ) % length : null;
}

/**
 * A button element.
 *
 * @param {string} label     Accessible name.
 * @param {string} className Class names.
 * @return {HTMLButtonElement} Button.
 */
export function createButton( label, className = '' ) {
	const button = document.createElement( 'button' );
	button.type = 'button';
	button.className = className;
	button.setAttribute( 'aria-label', label );

	return button;
}
