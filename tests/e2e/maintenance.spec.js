const { test, expect } = require( '@playwright/test' );

test.beforeEach( async ( { page } ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	page.errors = errors;
	await page.goto( 'maintenance/' );
} );

test.afterEach( ( { page } ) => {
	expect( page.errors ).toEqual( [] );
} );

test( 'the comparison is a table with a heading for every row', async ( {
	page,
} ) => {
	const table = page.locator( '.task-table-section table' );

	await expect( table.locator( 'thead th' ) ).toHaveCount( 3 );
	await expect( table.locator( 'tbody th[scope="row"]' ) ).toHaveCount( 4 );
} );

test( 'every card and benefit icon is drawn', async ( { page } ) => {
	const icons = page.locator(
		'.icon-cards-section .has-icon, .benefit .has-icon'
	);

	await expect( icons ).toHaveCount( 6 );

	for ( const icon of await icons.all() ) {
		expect(
			await icon.evaluate(
				( node ) => window.getComputedStyle( node, '::after' ).maskImage
			)
		).toContain( 'data:image/svg' );
	}
} );

test( 'the showcase video plays while it is on screen', async ( { page } ) => {
	const video = page.locator( '.video-showcase video' );
	const paused = () => video.evaluate( ( node ) => node.paused );

	expect( await paused() ).toBe( true );
	await video.scrollIntoViewIfNeeded();
	await expect.poll( paused ).toBe( false );
	await page.evaluate( () => window.scrollTo( 0, 0 ) );
	await expect.poll( paused ).toBe( true );
} );

test( 'the showcase video stays still when less motion is asked for', async ( {
	page,
} ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.reload();

	const video = page.locator( '.video-showcase video' );
	await video.scrollIntoViewIfNeeded();
	await page.waitForTimeout( 500 );

	expect( await video.evaluate( ( node ) => node.paused ) ).toBe( true );
} );

test( 'the quote form preselects maintenance', async ( { page } ) => {
	await expect(
		page.locator( 'form.quote-form input[name="service"]' )
	).toHaveValue( 'maintenance' );
} );

test( 'the showcase video shows its whole frame', async ( { page } ) => {
	for ( const width of [ 1280, 390 ] ) {
		await page.setViewportSize( { width, height: 800 } );

		await expect( page.locator( '.video-showcase video' ) ).toHaveCSS(
			'object-fit',
			'contain'
		);
	}

	// On a phone the caption sits under the video, off the product.
	const video = await page.locator( '.video-showcase video' ).boundingBox();
	const caption = await page.locator( '.video-caption' ).boundingBox();

	expect( caption.y ).toBeGreaterThanOrEqual( video.y + video.height - 1 );
} );
