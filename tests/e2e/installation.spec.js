const { test, expect } = require( '@playwright/test' );

test.beforeEach( async ( { page } ) => {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	page.errors = errors;
	await page.goto( 'installation/' );
} );

test.afterEach( ( { page } ) => {
	expect( page.errors ).toEqual( [] );
} );

test( 'tabs show one panel at a time, by click and by arrow key', async ( {
	page,
} ) => {
	const tabs = page.getByRole( 'tab' );
	const panels = page.locator( '.tab-panel' );

	await expect( tabs ).toHaveCount( 3 );
	await expect( panels.nth( 0 ) ).toBeVisible();
	await expect( panels.nth( 1 ) ).toBeHidden();

	await tabs.nth( 1 ).click();
	await expect( panels.nth( 1 ) ).toBeVisible();
	await expect( panels.nth( 0 ) ).toBeHidden();

	await tabs.nth( 1 ).press( 'ArrowRight' );
	await expect( tabs.nth( 2 ) ).toBeFocused();
	await expect( tabs.nth( 2 ) ).toHaveAttribute( 'aria-selected', 'true' );
	await expect( panels.nth( 2 ) ).toBeVisible();
} );

test( 'one answer is open at a time', async ( { page } ) => {
	const items = page.locator( '.faq-list > details' );

	await expect( items ).toHaveCount( 6 );
	await expect( items.nth( 0 ) ).toHaveAttribute( 'open', '' );

	await items.nth( 1 ).locator( 'summary' ).click();
	await expect( items.nth( 1 ) ).toHaveAttribute( 'open', '' );
	await expect( items.nth( 0 ) ).not.toHaveAttribute( 'open', '' );
	await expect( items.nth( 1 ).locator( 'p' ) ).toBeVisible();
} );

test( 'the testimonial slider moves with its arrows and dots', async ( {
	page,
} ) => {
	const track = page.locator( '.t-track' );
	const dots = page.locator( '.t-dots button' );

	await track.scrollIntoViewIfNeeded();
	await expect( dots ).toHaveCount( 3 );

	await page.getByRole( 'button', { name: 'Next' } ).click();
	await expect( dots.nth( 1 ) ).toHaveAttribute( 'aria-current', 'true' );

	await dots.nth( 2 ).click();
	await expect( track ).not.toHaveCSS( 'transform', 'none' );
	await expect( dots.nth( 2 ) ).toHaveAttribute( 'aria-current', 'true' );
} );

test( 'testimonial photos load', async ( { page } ) => {
	const photos = page.locator( '.t-author img' );

	await expect( photos ).toHaveCount( 3 );

	for ( const photo of await photos.all() ) {
		await photo.scrollIntoViewIfNeeded();
		await expect
			.poll( () => photo.evaluate( ( image ) => image.naturalWidth ) )
			.toBeGreaterThan( 0 );
	}
} );

test( 'content fades in as it scrolls into view', async ( { page } ) => {
	const list = page.locator( '.faq-list' );

	await expect( list ).toHaveCSS( 'opacity', '0' );
	await list.scrollIntoViewIfNeeded();
	await expect( list ).toHaveCSS( 'opacity', '1' );
} );

test( 'the light and dark choice is remembered', async ( { page } ) => {
	const html = page.locator( 'html' );

	await expect( html ).toHaveAttribute( 'data-theme', 'light' );
	await page.locator( '[data-theme-toggle]' ).click();
	await expect( html ).toHaveAttribute( 'data-theme', 'dark' );
	await page.reload();
	await expect( html ).toHaveAttribute( 'data-theme', 'dark' );
} );

test( 'the header hides on the way down and returns on the way up', async ( {
	page,
} ) => {
	const header = page.locator(
		'.wp-site-blocks > header.wp-block-template-part'
	);

	await page.mouse.wheel( 0, 1200 );
	await expect( header ).toHaveClass( /is-hidden/ );
	await page.mouse.wheel( 0, -400 );
	await expect( header ).not.toHaveClass( /is-hidden/ );
} );

test( 'the phone menu opens and closes', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.getByRole( 'button', { name: 'Open menu' } ).click();

	const menu = page.locator(
		'.wp-block-navigation__responsive-container.is-menu-open'
	);
	await expect( menu.getByRole( 'link', { name: 'Repair' } ) ).toBeVisible();

	await page.getByRole( 'button', { name: 'Close menu' } ).click();
	await expect( menu ).toHaveCount( 0 );
} );

test( 'the quote form is present, protected and validated', async ( {
	page,
} ) => {
	const form = page.locator( 'form.quote-form' );

	await expect( form.locator( 'input[name="tk_nonce"]' ) ).toHaveCount( 1 );
	await expect( form.locator( 'select[name="service"]' ) ).toHaveValue(
		'installation'
	);
	await form.getByRole( 'button', { name: 'Send request' } ).click();
	expect( await form.evaluate( ( node ) => node.checkValidity() ) ).toBe(
		false
	);
	await expect( page ).toHaveURL( /installation\/(#contact)?$/ );
} );
