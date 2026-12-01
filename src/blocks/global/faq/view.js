/**
 * One answer open at a time: Details elements that share a name close each other.
 */
import { $$ } from '../../../blocks-shared/view-helpers';

$$( '.faq-list' ).forEach( ( list, i ) =>
	$$( ':scope > details', list ).forEach( ( item ) =>
		item.setAttribute( 'name', `tankless-faq-${ i }` )
	)
);
