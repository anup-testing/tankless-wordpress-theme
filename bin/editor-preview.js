/**
 * Screenshot of a page in the block editor's canvas, without signing in: WordPress's block editor components render
 * the page's blocks, with the editor's styles, inside a blank page. Like the post editor, it lays the page out as its
 * template's Post Content block does and puts WordPress's global styles after the theme's.
 *
 *   npm run build && node bin/editor-preview.js <page-slug> <output.png> [width] [insert|dark]
 *
 * With `dark`, the site's light/dark switch is set to dark first.
 * With `insert`, a new copy of every section block is inserted instead of showing the page's content (the page still
 * supplies the editor's settings). Prints each top-level block with the number of blocks inside it, and any element
 * wider than the canvas.
 */
/* eslint-disable no-console */
const { execFileSync } = require( 'child_process' );
const path = require( 'path' );
const { chromium } = require( '@playwright/test' );

const [ slug, output, width = '1280', mode ] = process.argv.slice( 2 );

if ( ! output ) {
	console.log(
		'Usage: node bin/editor-preview.js <page-slug> <output.png> [width] [insert]'
	);
	process.exit( 1 );
}

const data = JSON.parse(
	execFileSync( 'wp', [ 'eval-file', 'bin/editor-preview-data.php', slug ], {
		cwd: path.resolve( __dirname, '..' ),
		encoding: 'utf8',
		maxBuffer: 64 * 1024 * 1024,
	} )
);

( async () => {
	const browser = await chromium.launch();
	const page = await browser.newPage( {
		viewport: { width: Number( width ), height: 900 },
		reducedMotion: 'reduce',
	} );
	const url = `${ data.home }/__editor-preview__`;
	const errors = [];

	page.on( 'pageerror', ( error ) => errors.push( error.message ) );

	await page.addInitScript(
		( theme ) => window.localStorage.setItem( 'theme', theme ),
		mode === 'dark' ? 'dark' : 'light'
	);

	await page.route( url, ( route ) =>
		route.fulfill( {
			contentType: 'text/html',
			body: `<!doctype html><meta charset="utf-8"><style>body{margin:0}#editor,#editor div{width:100%}#editor iframe{width:100%;border:0;display:block;flex:1}</style><div id="editor"></div>${ data.scripts }`,
		} )
	);
	await page.goto( url, { waitUntil: 'load' } );

	await page.evaluate(
		async ( { content, settings, insert, postContent } ) => {
			const { element, blocks, blockEditor, blockLibrary } = window.wp;
			const wpData = window.wp.data;
			blockLibrary.registerCoreBlocks();

			for ( const src of window.themeScripts ) {
				await new Promise( ( done, fail ) => {
					const script = document.createElement( 'script' );
					script.src = src;
					script.onload = done;
					script.onerror = () => fail( new Error( src ) );
					document.head.append( script );
				} );
			}

			const h = element.createElement;
			const initial = insert
				? blocks
						.getBlockTypes()
						.filter( ( type ) =>
							type.name.startsWith( 'tankless/' )
						)
						.map( ( type ) => blocks.createBlock( type.name ) )
				: blocks.parse( content );

			// As the post editor's global styles renderer does, then lets the theme's script react.
			wpData.dispatch( 'core/editor' ).updateEditorSettings( {
				...settings,
				styles: [
					...settings.styles.filter( ( s ) => ! s.isGlobalStyles ),
					...settings.styles.filter( ( s ) => s.isGlobalStyles ),
				],
			} );
			await new Promise( ( done ) => setTimeout( done, 100 ) );
			const styles = wpData
				.select( 'core/editor' )
				.getEditorSettings().styles;

			// The post editor's layout rules, from the template's Post Content block.
			const sizes = settings.__experimentalFeatures?.layout || {};
			const own = postContent?.layout || {};
			const constrained =
				! postContent ||
				own.type === 'constrained' ||
				own.inherit ||
				own.contentSize ||
				own.wideSize;
			const layout = {
				...sizes,
				...own,
				type: constrained ? 'constrained' : 'default',
			};
			// A default layout inside a group still gets the content width, but offers no full width.
			const limited = constrained || ! postContent.atRoot;
			const rootCss = limited
				? `.is-root-container > :where(:not(.alignleft):not(.alignright):not(.alignfull)) { max-width: ${ sizes.contentSize }; margin-left: auto !important; margin-right: auto !important; } .is-root-container > .alignwide { max-width: ${ sizes.wideSize }; } .is-root-container > .alignfull { max-width: none; }`
				: '';

			function Editor() {
				const [ value, setValue ] = element.useState( initial );
				window.editorBlocks = value;

				return h(
					blockEditor.BlockEditorProvider,
					{
						value,
						settings,
						onInput: setValue,
						onChange: setValue,
					},
					h(
						blockEditor.BlockCanvas,
						{ height: '900px', styles },
						h( 'style', null, rootCss ),
						h( blockEditor.BlockList, {
							className: `${
								constrained
									? 'is-layout-constrained'
									: 'is-layout-flow'
							} wp-block-post-content has-global-padding`,
							layout,
						} )
					)
				);
			}

			element
				.createRoot( document.getElementById( 'editor' ) )
				.render( h( Editor ) );
		},
		{
			content: data.content,
			settings: data.settings,
			insert: mode === 'insert',
			postContent: data.postContent,
		}
	);

	const frameElement = await page.waitForSelector( 'iframe' );
	await frameElement.evaluate( ( node, value ) => {
		node.style.width = `${ value }px`;
		node.style.minWidth = `${ value }px`;
	}, Number( width ) );
	const frame = await frameElement.contentFrame();
	await frame.waitForSelector( '.is-root-container > *' );
	await page.waitForLoadState( 'networkidle' ).catch( () => {} );

	// Grow the canvas to the whole page, so one screenshot shows all of it.
	const height = await frame.evaluate( () => document.body.scrollHeight );
	await page.setViewportSize( { width: Number( width ), height: 900 } );
	await frameElement.evaluate( ( node, value ) => {
		node.style.height = `${ value }px`;
		node.parentElement.style.height = `${ value }px`;
	}, height );
	await page.setViewportSize( { width: Number( width ), height } );
	await page.waitForTimeout( 1500 );
	await page.screenshot( { path: output, fullPage: true } );

	const report = await frame.evaluate( () => ( {
		height: document.body.scrollHeight,
		canvas: document.documentElement.clientWidth,
		scrollWidth: document.documentElement.scrollWidth,
		wide: [ ...document.querySelectorAll( '.is-root-container *' ) ]
			.filter(
				( node ) =>
					node.getBoundingClientRect().right >
					document.documentElement.clientWidth + 1
			)
			.slice( 0, 5 )
			.map( ( node ) => node.className.toString().slice( 0, 80 ) ),
	} ) );

	const inserted = await page.evaluate( () =>
		window.editorBlocks.map( ( block ) => {
			const { serialize, parse } = window.wp.blocks;
			const [ saved ] = parse( serialize( [ block ] ) );

			return `${ block.name }: ${
				block.innerBlocks.length
			} inside, class "${ block.attributes.className || '' }", anchor "${
				block.attributes.anchor || ''
			}", valid ${ saved.isValid }`;
		} )
	);

	const widths = await frame.evaluate( () => {
		const sections = [
			...document.querySelectorAll( '.is-root-container > section' ),
		];
		const button = document.querySelector( '.btn .wp-block-button__link' );

		return {
			narrowSections: sections.filter(
				( s ) =>
					s.clientWidth < document.documentElement.clientWidth - 1
			).length,
			sections: sections.length,
			button: button && getComputedStyle( button ).borderRadius,
		};
	} );

	await browser.close();
	console.log( JSON.stringify( widths ) );
	inserted.forEach( ( line ) => console.log( line ) );
	console.log( JSON.stringify( report ) );
	errors.forEach( ( error ) => console.log( `script error: ${ error }` ) );
} )();
