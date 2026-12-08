const { test, expect } = require( '@playwright/test' );

// Home V2 still uses the old stylesheet, beside the shared quote section block.
test.beforeEach( async ( { page } ) => {
	await page.goto( 'homev2/' );
} );

test( 'the old styles leave the quote section alone', async ( { page } ) => {
	const card = page.locator( '.quote-cta .quote-card' );

	await expect( card ).toHaveCount( 1 );
	await expect( card ).toHaveCSS( 'display', 'grid' );
	await expect( card ).toHaveCSS( 'padding-left', '0px' );
	await expect( card.locator( 'input[name="full_name"]' ) ).toBeVisible();
} );

test( 'the card icons are icon sized', async ( { page } ) => {
	const icons = page.locator( '.why-card svg' );

	await expect( icons ).toHaveCount( 5 );

	for ( const icon of await icons.all() ) {
		await expect( icon ).toHaveCSS( 'width', '40px' );
	}
} );
