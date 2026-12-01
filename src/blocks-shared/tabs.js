/**
 * Tabs built from content: one button per panel, labelled by the panel's heading. Without the script every panel is
 * shown.
 */
import { $, arrowKeyIndex, createButton } from './view-helpers';

/**
 * Turn a group of panels into tabs.
 *
 * @param {Element}   group              Element the list of tabs is added to, as its first child.
 * @param {Element[]} candidates         Panels; those without an `h3` are ignored.
 * @param {Object}    options            Options.
 * @param {string}    options.name       Unique name, used for the ids.
 * @param {string}    options.listClass  Class of the list of tabs.
 * @param {string}    options.tabClass   Class of each tab.
 * @param {boolean}   [options.vertical] Whether the tabs are stacked.
 */
export function initTabs(
	group,
	candidates,
	{ name, listClass, tabClass, vertical = false }
) {
	const panels = candidates.filter( ( panel ) => $( 'h3', panel ) );

	if ( panels.length < 2 ) {
		return;
	}

	const list = document.createElement( 'div' );
	list.className = listClass;
	list.setAttribute( 'role', 'tablist' );
	list.setAttribute(
		'aria-label',
		group.closest( 'section' )?.querySelector( 'h2' )?.textContent.trim() ||
			'Options'
	);

	if ( vertical ) {
		list.setAttribute( 'aria-orientation', 'vertical' );
	}

	const tabs = panels.map( ( panel, i ) => {
		const title = $( 'h3', panel ).textContent.trim();
		const tab = createButton( title, tabClass );
		tab.textContent = title;
		tab.id = `${ name }-tab-${ i }`;
		tab.setAttribute( 'role', 'tab' );
		panel.id = panel.id || `${ name }-panel-${ i }`;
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
