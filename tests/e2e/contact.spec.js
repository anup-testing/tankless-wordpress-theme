const { test, expect } = require( '@playwright/test' );

test( 'the contact page shows the quote form and contact cards', async ( {
	page,
} ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.goto( 'contact-us/' );

	await expect( page.getByRole( 'heading', { level: 1 } ) ).toHaveText(
		'Contact Us'
	);
	await expect( page.locator( 'form.quote-form' ) ).toBeVisible();
	await expect( page.locator( '.contact-features > .card' ) ).toHaveCount(
		3
	);
	await expect( page.locator( '.contact-cards > .card' ) ).toHaveCount( 2 );
	expect( errors ).toEqual( [] );
} );

test( 'a long field label stays inside its field on a phone', async ( {
	page,
} ) => {
	await page.setViewportSize( { width: 320, height: 700 } );
	await page.goto( 'contact-us/' );

	const label = await page.locator( 'label[for="tk-message"]' ).boundingBox();
	const field = await page.locator( '#tk-message' ).boundingBox();

	expect( label.x + label.width ).toBeLessThanOrEqual(
		field.x + field.width
	);
} );
