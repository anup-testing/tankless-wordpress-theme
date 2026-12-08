const { test, expect } = require( '@playwright/test' );

test.beforeEach( async ( { page } ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	page.errors = errors;
	await page.goto( 'how-do-tankless-water-heaters-work/' );
} );

test.afterEach( ( { page } ) => {
	expect( page.errors ).toEqual( [] );
} );

test( 'the hero names the article, its category and reading time', async ( {
	page,
} ) => {
	const hero = page.locator( '.wp-block-tankless-sub-hero' );

	await expect( hero.getByRole( 'heading', { level: 1 } ) ).toHaveText(
		'How Do Tankless Water Heaters Work?'
	);
	await expect( hero.locator( '.post-eyebrow' ) ).toContainText( 'Basics' );
	await expect( hero.locator( '.post-meta' ) ).toContainText( 'min read' );
} );

test( 'the table of contents lists the headings and follows reading', async ( {
	page,
} ) => {
	const links = page.locator( '.toc li a' );
	const headings = page.locator( '.prose h2' );

	await expect( links ).toHaveCount( await headings.count() );
	await links.nth( 2 ).click();
	await expect( links.nth( 2 ) ).toHaveAttribute( 'aria-current', 'true' );
} );

test( 'the table of contents is collapsed on a phone', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.reload();

	await expect( page.locator( '.toc details' ) ).not.toHaveAttribute(
		'open',
		''
	);
} );

test( 'related posts are shown with their pictures', async ( { page } ) => {
	const cards = page.locator( '.post-card' );

	await expect( cards ).toHaveCount( 2 );
	await expect( cards.locator( 'h3', { hasText: 'How Do' } ) ).toHaveCount(
		0
	);
	await expect(
		cards.filter( { hasText: 'Hot Water Not Hot Enough' } ).locator( 'img' )
	).toHaveCount( 1 );
	await expect( cards.first().getByText( 'Read the blog' ) ).toBeVisible();
} );

test( 'the quote form has labelled fields', async ( { page } ) => {
	const form = page.locator( 'form.quote-form' );

	await expect( form.getByLabel( 'Full name' ) ).toBeVisible();
	await form.getByLabel( 'Full name' ).fill( 'Test' );
	await expect( form.getByLabel( 'Phone' ) ).toBeVisible();
	await expect( form.getByLabel( 'Postal code' ) ).toBeVisible();
	await expect( form.getByLabel( 'Bathrooms' ) ).toBeVisible();
	await expect( form.locator( 'input[name="tk_nonce"]' ) ).toHaveCount( 1 );
} );
