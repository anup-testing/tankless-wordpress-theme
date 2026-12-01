const { test, expect } = require( '@playwright/test' );

// Home V2 still uses the old stylesheet, beside the shared quote section block.
test.beforeEach( async ( { page } ) => {
	await page.goto( 'homev2/' );
} );

test( 'the old styles leave the quote section alone', async ( { page } ) => {
	const items = page.locator( '.quote-cta .contact-item' );

	await expect( items ).toHaveCount( 3 );
	await expect( items.first().locator( 'a' ) ).toHaveCSS(
		'padding-left',
		'0px'
	);
	await expect( items.first().locator( '.has-icon' ) ).toHaveCSS(
		'border-top-width',
		'0px'
	);
} );

test( 'the card icons are icon sized', async ( { page } ) => {
	const icons = page.locator( '.why-card svg' );

	await expect( icons ).toHaveCount( 5 );

	for ( const icon of await icons.all() ) {
		await expect( icon ).toHaveCSS( 'width', '40px' );
	}
} );
