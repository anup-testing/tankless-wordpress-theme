const { test, expect } = require( '@playwright/test' );

test.beforeEach( async ( { page } ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	page.errors = errors;
	await page.goto( './' );
} );

test.afterEach( ( { page } ) => {
	expect( page.errors ).toEqual( [] );
} );

test( 'the background video plays and can be paused', async ( { page } ) => {
	const video = page.locator( '.vhero-media video' );
	const playing = () => video.evaluate( ( node ) => ! node.paused );

	await expect.poll( playing ).toBe( true );
	await page
		.getByRole( 'button', { name: 'Pause background video' } )
		.click();
	await expect.poll( playing ).toBe( false );
	await expect(
		page.getByRole( 'button', { name: 'Play background video' } )
	).toBeVisible();
} );

test( 'the video stays still for visitors who ask for less motion', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.reload();
	await page.waitForTimeout( 800 );

	expect(
		await page
			.locator( '.vhero-media video' )
			.evaluate( ( node ) => node.paused )
	).toBe( true );
} );

test( 'the key figures count up to their values', async ( { page } ) => {
	const figures = page.locator( '.stats .count' );

	await figures.first().scrollIntoViewIfNeeded();
	await expect( figures ).toHaveText( [ '20', '24' ] );
} );

test( 'the sizing calculator follows the fixtures and temperature', async ( {
	page,
} ) => {
	const calculator = page.locator( '.calc' );
	const flow = calculator.locator( '[data-out="gpm"]' );
	const size = calculator.locator( '[data-out="size"]' );

	await expect( flow ).toHaveText( '5.5' );
	await expect( size ).toHaveText( 'Whole-home' );

	await calculator.getByRole( 'button', { name: 'Fewer showers' } ).click();
	await expect( flow ).toHaveText( '3.5' );
	await expect( size ).toHaveText( 'Compact' );

	// Colder water needs a bigger unit for the same flow.
	await calculator.locator( 'input[type="range"]' ).fill( '2' );
	await expect( calculator.locator( '[data-out="inlet"]' ) ).toHaveText(
		'2°C'
	);
	await expect( size ).toHaveText( 'Mid-size' );
} );

test( 'only the map for the current colour mode shows', async ( { page } ) => {
	await expect( page.locator( '.map-dark' ) ).toBeVisible();
	await expect( page.locator( '.map-light' ) ).toBeHidden();

	await page.locator( '[data-theme-toggle]' ).click();
	await expect( page.locator( '.map-light' ) ).toBeVisible();
	await expect( page.locator( '.map-dark' ) ).toBeHidden();
} );

test( 'every photo loads from this site', async ( { page } ) => {
	const sources = await page
		.locator( 'main .wp-block-tankless-smart-models img' )
		.evaluateAll( ( images ) => images.map( ( image ) => image.src ) );

	expect( sources ).toHaveLength( 2 );
	sources.forEach( ( source ) =>
		expect( source ).toContain( '/assets/images/tankless/' )
	);
} );

test( 'pressing a button makes a ripple', async ( { page } ) => {
	const button = page.locator( '.vhero .btn--ghost a' );
	await button.dispatchEvent( 'pointerdown' );

	await expect( button.locator( '.ripple' ) ).toHaveCount( 1 );
} );

test( 'the page does not scroll sideways on a phone', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	// Content waiting to slide in from the side is offset until it has been revealed.
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.reload();

	expect(
		await page.evaluate( () => document.documentElement.scrollWidth )
	).toBeLessThanOrEqual( 390 );
} );

test( 'the header stays dark while the video is behind it', async ( {
	page,
} ) => {
	const header = page.locator( '.tk-header' );

	await expect( header ).toHaveClass( /is-over-video/ );
	await page.mouse.wheel( 0, 3000 );
	await expect( header ).not.toHaveClass( /is-over-video/ );
} );

test( 'the comparison puts the picture between the two lists', async ( {
	page,
} ) => {
	const tank = page.locator( '.vs-column--tank li' );
	const tankless = page.locator( '.vs-column--tankless li' );
	const picture = page.locator( '.vs-combined img' );

	await expect( tank ).toHaveCount( 6 );
	await expect( tankless ).toHaveCount( 5 );
	await picture.scrollIntoViewIfNeeded();
	await expect
		.poll( () => picture.evaluate( ( image ) => image.naturalWidth ) )
		.toBeGreaterThan( 0 );

	const left = await tank.first().boundingBox();
	const middle = await picture.boundingBox();
	const right = await tankless.first().boundingBox();

	expect( middle.x ).toBeGreaterThan( left.x + left.width );
	expect( right.x ).toBeGreaterThan( middle.x + middle.width );
} );

test( 'the comparison stacks with named lists on a phone', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );

	const name = page.getByRole( 'heading', {
		name: 'The Tankless',
		exact: true,
	} );
	await name.scrollIntoViewIfNeeded();

	const picture = await page.locator( '.vs-combined img' ).boundingBox();
	const heading = await name.boundingBox();

	expect( heading.height ).toBeGreaterThan( 10 );
	expect( heading.y ).toBeGreaterThan( picture.y + picture.height - 1 );
} );

test( 'the offer button leads to the quote form', async ( { page } ) => {
	const button = page.getByRole( 'link', { name: 'Lock In Your Tankless' } );

	await button.scrollIntoViewIfNeeded();
	await button.click();
	await expect( page ).toHaveURL( /#contact$/ );
	await expect( page.locator( '#contact form.quote-form' ) ).toBeInViewport();
} );

test( 'the offer product reaches past the banner above and below', async ( {
	page,
} ) => {
	const banner = await page.locator( '.offer-banner' ).boundingBox();
	const unit = await page.locator( '.offer-unit img' ).boundingBox();

	expect( unit.y ).toBeLessThan( banner.y );
	expect( unit.y + unit.height ).toBeGreaterThan( banner.y + banner.height );
} );

test( 'the offer banner spans the whole screen', async ( { page } ) => {
	for ( const width of [ 1920, 1280, 390 ] ) {
		await page.setViewportSize( { width, height: 800 } );

		const banner = await page.locator( '.offer-banner' ).boundingBox();
		const pageWidth = await page.evaluate(
			() => document.documentElement.clientWidth
		);

		expect( banner.x ).toBe( 0 );
		expect( banner.width ).toBe( pageWidth );
	}
} );

test( 'the "Why go tankless" picture is shown whole', async ( { page } ) => {
	const picture = page.locator( '#why-tankless .photo-frame img' );

	await picture.scrollIntoViewIfNeeded();
	await expect
		.poll( () => picture.evaluate( ( image ) => image.naturalWidth ) )
		.toBeGreaterThan( 0 );

	for ( const width of [ 1440, 390 ] ) {
		await page.setViewportSize( { width, height: 800 } );

		const difference = await picture.evaluate(
			( image ) =>
				image.clientWidth / image.clientHeight -
				image.naturalWidth / image.naturalHeight
		);

		expect( Math.abs( difference ) ).toBeLessThan( 0.02 );
	}
} );

test( 'the reasons make a row of three above a wide card and one more', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 1280, height: 800 } );
	// Content waiting to slide in is offset until it has been revealed.
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.reload();

	const cards = page.locator( '.why-card' );
	await expect( cards ).toHaveCount( 5 );
	const boxes = await cards.evaluateAll( ( nodes ) =>
		nodes.map( ( node ) => node.getBoundingClientRect().toJSON() )
	);
	const [ first, second, third, wide, last ] = boxes;

	expect( [ second.y, third.y ] ).toEqual( [ first.y, first.y ] );
	expect( wide.y ).toBeGreaterThan( first.y + first.height );
	expect( last.y ).toBe( wide.y );
	expect( wide.width ).toBeGreaterThan( first.width * 1.9 );

	// The product stands beside the wide card's text.
	const text = await page.locator( '.why-card--feature p' ).boundingBox();
	const unit = await page.locator( '.why-card--feature img' ).boundingBox();

	expect( unit.x ).toBeGreaterThan( text.x + text.width );
} );

test( 'the reasons stack on a phone with the product below its text', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 390, height: 800 } );

	const text = await page.locator( '.why-card--feature p' ).boundingBox();
	const unit = await page.locator( '.why-card--feature img' ).boundingBox();
	const widths = await page
		.locator( '.why-card' )
		.evaluateAll( ( nodes ) => nodes.map( ( node ) => node.offsetWidth ) );

	expect( new Set( widths ).size ).toBe( 1 );
	expect( unit.y ).toBeGreaterThan( text.y + text.height );
} );

test( 'the offer banner has the same colour above and below in dark mode', async ( {
	page,
} ) => {
	const colours = await page
		.locator( 'main :is(.smart, .offer-section, .calculator-section)' )
		.evaluateAll( ( sections ) =>
			sections.map( ( section ) => {
				// A section without its own colour shows the page's.
				const own = window.getComputedStyle( section ).backgroundColor;
				return own === 'rgba(0, 0, 0, 0)'
					? window.getComputedStyle( document.body ).backgroundColor
					: own;
			} )
		);

	expect( colours ).toHaveLength( 3 );
	expect( new Set( colours ).size ).toBe( 1 );
} );

for ( const mode of [ 'light', 'dark' ] ) {
	test( `neighbouring sections differ in colour in ${ mode } mode`, async ( {
		page,
	} ) => {
		if ( mode === 'light' ) {
			await page.locator( '[data-theme-toggle]' ).click();
		}

		const sections = await page
			.locator( '.wp-block-post-content > section' )
			.evaluateAll( ( nodes ) =>
				nodes.map( ( node ) => ( {
					name: node.className,
					colour: window.getComputedStyle( node ).backgroundColor,
				} ) )
			);

		// After the hero and figures, only the offer banner and its neighbours may share a colour.
		const same = sections
			.slice( 3 )
			.filter(
				( section, index ) =>
					section.colour === sections[ index + 2 ].colour
			)
			.map(
				( section ) =>
					section.name.match(
						/offer-section|calculator-section/
					)?.[ 0 ]
			);

		expect( same ).toEqual(
			mode === 'dark'
				? [ 'offer-section', 'calculator-section' ]
				: [ 'calculator-section' ]
		);
	} );
}

test( 'the corner light moves, except for visitors who ask for less motion', async ( {
	page,
} ) => {
	const animation = () =>
		page
			.locator( '#why-tankless' )
			.evaluate(
				( node ) =>
					window.getComputedStyle( node, '::before' ).animationName
			);

	expect( await animation() ).toBe( 'corner-drift' );

	await page.emulateMedia( { reducedMotion: 'reduce' } );
	expect( await animation() ).toBe( 'none' );
} );

test( 'only every other section has the corner light', async ( { page } ) => {
	const lit = await page
		.locator( '.wp-block-post-content > section' )
		.evaluateAll( ( nodes ) =>
			nodes.flatMap( ( node, index ) =>
				window.getComputedStyle( node, '::before' ).content === 'none'
					? []
					: [ index + 1 ]
			)
		);

	expect( lit.length ).toBeGreaterThan( 3 );
	expect( lit.filter( ( position ) => position % 2 ) ).toEqual( [] );
} );

test( 'the whole video frame shows, so the product is not cut', async ( {
	page,
} ) => {
	for ( const [ width, height ] of [
		[ 390, 844 ],
		[ 768, 1024 ],
		[ 1366, 650 ],
	] ) {
		await page.setViewportSize( { width, height } );

		const video = await page
			.locator( '.vhero-media video' )
			.evaluate( ( node ) => ( {
				fit: window.getComputedStyle( node ).objectFit,
				...node.getBoundingClientRect().toJSON(),
			} ) );
		const header = await page.locator( '.tk-header' ).boundingBox();

		expect( video.fit ).toBe( 'contain' );
		// The product starts 7% down the frame, clear of the header.
		expect( video.top + video.height * 0.07 ).toBeGreaterThanOrEqual(
			header.y + header.height - 1
		);
		expect( video.right ).toBeLessThanOrEqual( width );
	}
} );
