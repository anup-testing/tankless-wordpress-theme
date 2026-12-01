/**
 * The panels become tabs.
 */
import { initTabs } from '../../../blocks-shared/tabs';
import { $$ } from '../../../blocks-shared/view-helpers';

$$( '.tabs-group' ).forEach( ( group, i ) =>
	initTabs( group, $$( ':scope > .tab-panel', group ), {
		name: `tankless-tabs-${ i }`,
		listClass: 'tabs',
		tabClass: 'tab',
	} )
);
