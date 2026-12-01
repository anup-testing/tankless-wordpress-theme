import {
	arrowKeyIndex,
	createButton,
} from '../../src/blocks-shared/view-helpers';

describe( 'arrowKeyIndex', () => {
	it( 'moves forwards and backwards', () => {
		expect( arrowKeyIndex( 'ArrowRight', 0, 3 ) ).toBe( 1 );
		expect( arrowKeyIndex( 'ArrowUp', 2, 3 ) ).toBe( 1 );
	} );

	it( 'wraps around at both ends', () => {
		expect( arrowKeyIndex( 'ArrowDown', 2, 3 ) ).toBe( 0 );
		expect( arrowKeyIndex( 'ArrowLeft', 0, 3 ) ).toBe( 2 );
	} );

	it( 'ignores other keys', () => {
		expect( arrowKeyIndex( 'Enter', 0, 3 ) ).toBeNull();
	} );
} );

describe( 'createButton', () => {
	it( 'makes a named button that does not submit forms', () => {
		const button = createButton( 'Next', 'icon-btn' );

		expect( button.type ).toBe( 'button' );
		expect( button.getAttribute( 'aria-label' ) ).toBe( 'Next' );
		expect( button.className ).toBe( 'icon-btn' );
	} );
} );
