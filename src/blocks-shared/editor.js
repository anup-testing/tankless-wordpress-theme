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
 * The editor canvas shows the light design, which is what a visitor sees first.
 */
const withLightCanvas = createHigherOrderComponent(
	( BlockEdit ) =>
		function LightCanvas( props ) {
			useEffect( () => {
				const frame = document.querySelector(
					'iframe[name="editor-canvas"]'
				);
				const canvas = frame?.contentDocument || document;

				// On both elements: WordPress rewrites `html` selectors of editor styles to the canvas body.
				[ canvas.documentElement, canvas.body ].forEach( ( element ) =>
					element?.setAttribute( 'data-theme', 'light' )
				);
			}, [] );

			return <BlockEdit { ...props } />;
		},
	'withLightCanvas'
);

addFilter( 'editor.BlockEdit', 'tankless/light-canvas', withLightCanvas );
