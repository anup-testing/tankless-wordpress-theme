const { test, expect } = require( '@playwright/test' );

test( 'the blog lists posts as cards, the newest one across the page', async ( {
	page,
} ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.goto( 'blog/' );

	await expect( page.getByRole( 'heading', { level: 1 } ) ).toHaveText(
		'Tankless water heater guides'
	);

	const cards = page.locator( '.blog-grid > li' );
	expect( await cards.count() ).toBeGreaterThan( 1 );

	const first = await cards.nth( 0 ).boundingBox();
	const second = await cards.nth( 1 ).boundingBox();
	expect( first.width ).toBeGreaterThan( second.width * 1.8 );

	await expect( page.locator( 'form.quote-form' ) ).toBeVisible();
	expect( errors ).toEqual( [] );
} );

test( 'a post without a featured image shows its first picture', async ( {
	page,
} ) => {
	await page.goto( 'blog/' );

	const card = page.locator( '.blog-grid > li', {
		hasText: 'How Do Tankless Water Heaters Work?',
	} );

	await expect( card.locator( '.post-card-media img' ) ).toHaveCount( 1 );
} );

test( 'a category page lists its posts under the category name', async ( {
	page,
} ) => {
	await page.goto( 'category/basics/' );

	await expect( page.getByRole( 'heading', { level: 1 } ) ).toHaveText(
		'Basics'
	);
	await expect( page.locator( '.blog-grid .post-card' ) ).not.toHaveCount(
		0
	);
} );

test( 'a search without results says so', async ( { page } ) => {
	await page.goto( '?s=nothingmatchesthis' );

	await expect( page.getByText( 'Nothing to show here yet.' ) ).toBeVisible();
	await expect( page.getByRole( 'searchbox' ).first() ).toHaveValue(
		'nothingmatchesthis'
	);
} );

test( 'the missing page offers a search and a way home', async ( { page } ) => {
	const response = await page.goto( 'no-such-page-here/' );

	expect( response.status() ).toBe( 404 );
	await expect( page.getByRole( 'searchbox' ).first() ).toBeVisible();
	await expect(
		page.getByRole( 'link', { name: 'Back to the home page' } )
	).toBeVisible();
} );
