/**
 * The panels become a vertical list of symptoms beside the chosen one.
 */
import { initTabs } from '../../../blocks-shared/tabs';
import { $$ } from '../../../blocks-shared/view-helpers';

$$( '.symptoms' ).forEach( ( group, i ) =>
	initTabs( group, $$( '.tab-panel', group ), {
		name: `tankless-symptoms-${ i }`,
		listClass: 'symptom-list',
		tabClass: 'symptom-btn',
		vertical: true,
	} )
);
