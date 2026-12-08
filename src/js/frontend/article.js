/**
 * Blog article: a table of contents from its H2 headings, collapsed on small screens, with the section being read
 * highlighted.
 */
import { $, $$ } from '../../blocks-shared/view-helpers';

const NARROW = '(max-width: 960px)';

function buildToc( mount, headings ) {
	const details = document.createElement( 'details' );
	const summary = document.createElement( 'summary' );
	const list = document.createElement( 'ol' );
	const navigation = document.createElement( 'nav' );

	navigation.setAttribute( 'aria-label', 'Table of contents' );
	summary.textContent = 'In this article';
	details.open = ! window.matchMedia( NARROW ).matches;

	headings.forEach( ( heading, i ) => {
		heading.id = heading.id || `section-${ i + 1 }`;

		const item = document.createElement( 'li' );
		const link = document.createElement( 'a' );
		link.href = `#${ heading.id }`;
		link.textContent = heading.textContent;
		link.addEventListener( 'click', () => {
			if ( window.matchMedia( NARROW ).matches ) {
				details.open = false;
			}
		} );
		item.append( link );
		list.append( item );
	} );

	details.append( summary, list );
	navigation.append( details );
	mount.append( navigation );

	return $$( 'a', list );
}

function markCurrent( links, headings ) {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const visible = new Set();
	const observer = new window.IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) =>
				entry.isIntersecting
					? visible.add( entry.target )
					: visible.delete( entry.target )
			);

			const current = headings.find( ( heading ) =>
				visible.has( heading )
			);

			if ( ! current ) {
				return;
			}

			links.forEach( ( link ) => {
				if ( link.hash === `#${ current.id }` ) {
					link.setAttribute( 'aria-current', 'true' );
				} else {
					link.removeAttribute( 'aria-current' );
				}
			} );
		},
		{ rootMargin: '-80px 0px -65% 0px' }
	);

	headings.forEach( ( heading ) => observer.observe( heading ) );
}

const mount = $( '.toc' );
const headings = $$( '.prose h2' );

if ( mount && headings.length > 1 ) {
	markCurrent( buildToc( mount, headings ), headings );
}
