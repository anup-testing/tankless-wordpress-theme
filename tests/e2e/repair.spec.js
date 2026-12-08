const { test, expect } = require( '@playwright/test' );

test.beforeEach( async ( { page } ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	page.errors = errors;
	await page.goto( 'repair/' );
} );

test.afterEach( ( { page } ) => {
	expect( page.errors ).toEqual( [] );
} );

test( 'choosing a symptom shows its causes, by click and by arrow key', async ( {
	page,
} ) => {
	const symptoms = page.locator( '.symptom-list [role="tab"]' );
	const panels = page.locator( '.symptom-panel' );

	await expect( symptoms ).toHaveCount( 6 );
	await expect( panels.nth( 0 ) ).toBeVisible();
	await expect( panels.nth( 3 ) ).toBeHidden();

	await symptoms.nth( 3 ).click();
	await expect( panels.nth( 3 ) ).toBeVisible();
	await expect( panels.nth( 0 ) ).toBeHidden();

	await symptoms.nth( 3 ).press( 'ArrowDown' );
	await expect( symptoms.nth( 4 ) ).toBeFocused();
	await expect( panels.nth( 4 ) ).toBeVisible();

	await symptoms.nth( 5 ).press( 'ArrowDown' );
	await expect( symptoms.nth( 0 ) ).toHaveAttribute(
		'aria-selected',
		'true'
	);
} );

test( 'the list sits beside the panel on wide screens', async ( { page } ) => {
	const list = await page.locator( '.symptom-list' ).boundingBox();
	const panel = await page.locator( '.symptom-panel:visible' ).boundingBox();

	expect( panel.x ).toBeGreaterThan( list.x + list.width );
} );

test( 'every card icon is drawn', async ( { page } ) => {
	const icons = page.locator(
		'.icon-cards-section .has-icon, .versus .has-icon'
	);

	await expect( icons ).toHaveCount( 9 );

	for ( const icon of await icons.all() ) {
		expect(
			await icon.evaluate(
				( node ) => window.getComputedStyle( node, '::after' ).maskImage
			)
		).toContain( 'data:image/svg' );
	}
} );

test( 'service cards link to the other service pages', async ( { page } ) => {
	const links = page.locator( '.services-section a' );

	await expect( links.nth( 0 ) ).toHaveAttribute( 'href', /installation\/$/ );
	await expect( links.nth( 1 ) ).toHaveAttribute( 'href', /maintenance\/$/ );
} );

test( 'the quote form preselects repair', async ( { page } ) => {
	await expect(
		page.locator( 'form.quote-form input[name="service"]' )
	).toHaveValue( 'repair' );
} );
