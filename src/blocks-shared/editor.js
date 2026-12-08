/**
 * Editor extras shared by all section blocks.
 *
 * Newly inserted blocks are filled by section-block.js from window.tanklessBlocks.defaults, printed by
 * inc/Modules/Blocks/Blocks.php. The design's reveal animations start only on the front end, where
 * src/js/frontend/effects.js runs, so nothing is hidden here.
 */
import { createHigherOrderComponent } from '@wordpress/compose';
import { dispatch, select, subscribe } from '@wordpress/data';
import { useEffect } from '@wordpress/element';
import { addFilter } from '@wordpress/hooks';
import './editor.scss';

/**
 * Keeps WordPress's global styles before the theme's styles, the order the front end uses. The post editor adds them
 * after, where they override the design's buttons and the space around its text.
 */
subscribe( () => {
	const styles = select( 'core/editor' )?.getEditorSettings()?.styles;

	if ( ! styles ) {
		return;
	}

	const global = styles.filter( ( style ) => style.isGlobalStyles );
	const own = styles.filter( ( style ) => ! style.isGlobalStyles );
	const ordered = [ ...global, ...own ];

	// Only when the order differs, so this does not repeat itself.
	if ( ordered.some( ( style, index ) => style !== styles[ index ] ) ) {
		dispatch( 'core/editor' ).updateEditorSettings( { styles: ordered } );
	}
}, 'core/editor' );

/**
 * The colour mode chosen with the site's light/dark switch, which this browser remembers. Without a choice it is the
 * dark design, as on a first visit. window.tanklessDarkOnly is set when the theme setting turns the switch off.
 */
function colourMode() {
	if ( window.tanklessDarkOnly ) {
		return 'dark';
	}

	try {
		return window.localStorage.getItem( 'theme' ) === 'light'
			? 'light'
			: 'dark';
	} catch {
		return 'dark';
	}
}

/** Shows the chosen colour mode in the editor canvas. */
function paintCanvas() {
	const frame = document.querySelector( 'iframe[name="editor-canvas"]' );
	const canvas = frame?.contentDocument || document;

	// On both elements: WordPress rewrites `html` selectors of editor styles to the canvas body.
	[ canvas.documentElement, canvas.body ].forEach( ( element ) =>
		element?.setAttribute( 'data-theme', colourMode() )
	);
}

// The switch used on the site in another tab changes the editor at once.
window.addEventListener( 'storage', ( event ) => {
	if ( 'theme' === event.key ) {
		paintCanvas();
	}
} );

const withColourMode = createHigherOrderComponent(
	( BlockEdit ) =>
		function ColourMode( props ) {
			// The canvas exists once its blocks are shown.
			useEffect( paintCanvas, [] );

			return <BlockEdit { ...props } />;
		},
	'withColourMode'
);

addFilter( 'editor.BlockEdit', 'tankless/colour-mode', withColourMode );
