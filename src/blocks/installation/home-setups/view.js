/**
 * Tabs: one button per panel, labelled by the panel's heading. Without the script every panel is shown.
 */
import {
	$,
	$$,
	arrowKeyIndex,
	createButton,
} from '../../../blocks-shared/view-helpers';

function initTabs( group, groupIndex ) {
	const panels = $$( ':scope > .tab-panel', group ).filter( ( panel ) =>
		$( 'h3', panel )
	);

	if ( panels.length < 2 ) {
		return;
	}

	const list = document.createElement( 'div' );
	list.className = 'tabs';
	list.setAttribute( 'role', 'tablist' );
	list.setAttribute(
		'aria-label',
		group.closest( 'section' )?.querySelector( 'h2' )?.textContent.trim() ||
			'Options'
	);

	const tabs = panels.map( ( panel, i ) => {
		const title = $( 'h3', panel ).textContent.trim();
		const tab = createButton( title, 'tab' );
		tab.textContent = title;
		tab.id = `tankless-tab-${ groupIndex }-${ i }`;
		tab.setAttribute( 'role', 'tab' );
		panel.id = panel.id || `tankless-panel-${ groupIndex }-${ i }`;
		tab.setAttribute( 'aria-controls', panel.id );
		panel.setAttribute( 'role', 'tabpanel' );
		panel.setAttribute( 'aria-labelledby', tab.id );

		return tab;
	} );

	const select = ( selected ) =>
		tabs.forEach( ( tab, i ) => {
			tab.setAttribute( 'aria-selected', String( i === selected ) );
			tab.tabIndex = i === selected ? 0 : -1;
			panels[ i ].hidden = i !== selected;
		} );

	tabs.forEach( ( tab, i ) => {
		tab.addEventListener( 'click', () => select( i ) );
		tab.addEventListener( 'keydown', ( event ) => {
			const target = arrowKeyIndex( event.key, i, tabs.length );

			if ( target !== null ) {
				event.preventDefault();
				tabs[ target ].focus();
				select( target );
			}
		} );
	} );

	list.append( ...tabs );
	group.prepend( list );
	group.classList.add( 'tabs-ready' );
	select( 0 );
}

$$( '.tabs-group' ).forEach( initTabs );
