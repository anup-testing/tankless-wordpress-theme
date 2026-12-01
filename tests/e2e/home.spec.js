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
	await expect( figures ).toHaveText( [ '20', '0', '24' ] );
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
	await expect( page.locator( '.map-light' ) ).toBeVisible();
	await expect( page.locator( '.map-dark' ) ).toBeHidden();

	await page.locator( '[data-theme-toggle]' ).click();
	await expect( page.locator( '.map-dark' ) ).toBeVisible();
	await expect( page.locator( '.map-light' ) ).toBeHidden();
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
	const button = page.getByRole( 'link', { name: 'Lock-In your Tankless' } );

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
