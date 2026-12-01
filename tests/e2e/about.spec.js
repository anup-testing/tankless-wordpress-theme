const { test, expect } = require( '@playwright/test' );

test.beforeEach( async ( { page } ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	page.errors = errors;
	await page.goto( 'about/' );
} );

test.afterEach( ( { page } ) => {
	expect( page.errors ).toEqual( [] );
} );

test( 'every photo comes from this site and loads', async ( { page } ) => {
	const photos = page.locator( 'main img' );
	const { origin } = new URL( page.url() );

	expect( await photos.count() ).toBeGreaterThan( 8 );

	for ( const photo of await photos.all() ) {
		await photo.scrollIntoViewIfNeeded();
		await expect
			.poll( () => photo.evaluate( ( image ) => image.naturalWidth ) )
			.toBeGreaterThan( 0 );
		expect( await photo.getAttribute( 'src' ) ).toContain( origin );
	}
} );

test( 'each review shows its rating', async ( { page } ) => {
	const stars = page.locator( '.about-stars img' );

	await expect( stars ).toHaveCount( 3 );
	await expect( stars.nth( 2 ) ).toHaveAttribute( 'alt', '4 out of 5 stars' );
} );

test( 'the highlights stack on a phone', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );

	const first = await page.locator( '.about-pillar' ).nth( 0 ).boundingBox();
	const second = await page.locator( '.about-pillar' ).nth( 1 ).boundingBox();

	expect( second.y ).toBeGreaterThan( first.y + first.height - 1 );
} );
