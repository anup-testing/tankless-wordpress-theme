/* The Tankless: front-end behaviour. Every module does nothing when its markup is absent. */
( () => {
	'use strict';

	const $ = ( sel, ctx = document ) => ctx.querySelector( sel );
	const $$ = ( sel, ctx = document ) => [ ...ctx.querySelectorAll( sel ) ];
	const reduced = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	).matches;
	const smooth = reduced ? 'auto' : 'smooth';

	const button = ( label, text = '' ) => {
		const b = document.createElement( 'button' );
		b.type = 'button';
		b.textContent = text;
		b.setAttribute( 'aria-label', label );
		return b;
	};

	/* Header background, back-to-top and the phone "Free Quote" bar */
	function scrollUI() {
		const header = $( '.tk-header' );
		const toTop = $( '.tk-to-top' );
		const bar = $( '.tk-mobile-cta' );
		const update = () => {
			const y = window.scrollY;
			header?.classList.toggle( 'is-scrolled', y > 30 );
			toTop?.classList.toggle( 'is-shown', y > 700 );
			bar?.classList.toggle( 'is-shown', y > 500 );
		};
		window.addEventListener( 'scroll', update, { passive: true } );
		toTop?.addEventListener( 'click', () =>
			window.scrollTo( { top: 0, behavior: smooth } )
		);
		update();
	}

	/* Mark the current page when no menu is assigned to the header */
	function currentLink() {
		const path = ( u ) =>
			new URL( u, location.href ).pathname.replace( /\/$/, '' );
		$$( '.tk-nav a.wp-block-navigation-item__content' ).forEach( ( a ) => {
			const href = a.getAttribute( 'href' ) || '';
			if (
				! href.startsWith( '#' ) &&
				path( href ) === path( location.href )
			) {
				a.setAttribute( 'aria-current', 'page' );
			}
		} );
		/* Same-page links in the phone menu must close it */
		$$( '.tk-nav a[href^="#"]' ).forEach( ( a ) =>
			a.addEventListener( 'click', () => {
				a.closest( '.is-menu-open' )
					?.querySelector(
						'.wp-block-navigation__responsive-container-close'
					)
					?.click();
			} )
		);
	}

	/* Light / dark switch (dark by default, remembered) */
	function colorMode() {
		const root = document.documentElement;
		const btn = $( '[data-theme-toggle], .tk-theme-toggle' );
		if ( ! btn ) {
			return;
		}
		const sync = () => {
			const light = root.getAttribute( 'data-theme' ) === 'light';
			btn.setAttribute( 'aria-pressed', String( light ) );
			btn.setAttribute(
				'aria-label',
				light ? 'Switch to dark theme' : 'Switch to light theme'
			);
			const label = $( '.tk-tt-label', btn );
			if ( label ) {
				label.textContent = light ? 'Light mode' : 'Dark mode';
			}
		};
		btn.addEventListener( 'click', () => {
			const next =
				root.getAttribute( 'data-theme' ) === 'light'
					? 'dark'
					: 'light';
			root.setAttribute( 'data-theme', next );
			try {
				localStorage.setItem( 'theme', next );
			} catch ( e ) {}
			sync();
		} );
		sync();
	}

	/* Reviews: dots and arrows for a scroll-snap row */
	function sliders() {
		$$( '.tk-slider' ).forEach( ( root ) => {
			const track = $( '.tk-slider-track', root );
			if ( ! track || ! track.children.length ) {
				return;
			}
			const controls = document.createElement( 'div' );
			const dots = document.createElement( 'div' );
			const arrows = document.createElement( 'div' );
			const prev = button( 'Previous review', '‹' );
			const next = button( 'Next review', '›' );
			controls.className = 'tk-slider-controls';
			dots.className = 'tk-dots';
			arrows.className = 'tk-arrows';
			arrows.append( prev, next );
			controls.append( dots, arrows );
			track.after( controls );

			const cards = () => [ ...track.children ];
			const step = () =>
				cards()[ 0 ].getBoundingClientRect().width +
				( parseFloat( getComputedStyle( track ).columnGap ) || 0 );
			const last = () =>
				Math.max(
					0,
					Math.round(
						( track.scrollWidth - track.clientWidth ) / step()
					)
				);
			const index = () => Math.round( track.scrollLeft / step() );
			// Past either end, the slider wraps around.
			const wrap = ( i ) => {
				if ( i < 0 ) {
					return last();
				}
				return i > last() ? 0 : i;
			};
			const go = ( i ) =>
				track.scrollTo( {
					left: wrap( i ) * step(),
					behavior: smooth,
				} );
			const mark = () =>
				[ ...dots.children ].forEach( ( d, i ) =>
					d.setAttribute( 'aria-current', String( i === index() ) )
				);
			const build = () => {
				dots.replaceChildren(
					...Array.from( { length: last() + 1 }, ( _, i ) => {
						const d = button( `Go to slide ${ i + 1 }` );
						d.addEventListener( 'click', () => go( i ) );
						return d;
					} )
				);
				controls.hidden = last() === 0;
				mark();
			};
			prev.addEventListener( 'click', () => go( index() - 1 ) );
			next.addEventListener( 'click', () => go( index() + 1 ) );
			track.addEventListener( 'scroll', mark, { passive: true } );
			window.addEventListener( 'resize', build );
			build();
		} );
	}

	/* Tabs: one button per panel, labelled by the panel's heading. Without the script every panel is shown. */
	function tabs() {
		$$( '.tk-tabs-group' ).forEach( ( group, g ) => {
			const panels = [ ...group.children ].filter( ( p ) =>
				$( 'h3', p )
			);
			if ( panels.length < 2 ) {
				return;
			}
			const vertical = group.classList.contains( 'tk-symptoms' );
			const list = document.createElement( 'div' );
			list.className = 'tk-tablist';
			list.setAttribute( 'role', 'tablist' );
			if ( vertical ) {
				list.setAttribute( 'aria-orientation', 'vertical' );
			}
			const buttons = panels.map( ( panel, i ) => {
				const title = $( 'h3', panel ).textContent;
				const b = button( title, title );
				b.id = `tk-tab-${ g }-${ i }`;
				panel.id = panel.id || `tk-panel-${ g }-${ i }`;
				b.setAttribute( 'role', 'tab' );
				b.setAttribute( 'aria-controls', panel.id );
				panel.setAttribute( 'role', 'tabpanel' );
				panel.setAttribute( 'aria-labelledby', b.id );
				return b;
			} );
			const select = ( n ) =>
				buttons.forEach( ( b, i ) => {
					b.setAttribute( 'aria-selected', String( i === n ) );
					b.tabIndex = i === n ? 0 : -1;
					panels[ i ].hidden = i !== n;
				} );
			buttons.forEach( ( b, i ) => {
				b.addEventListener( 'click', () => select( i ) );
				b.addEventListener( 'keydown', ( e ) => {
					const dir = {
						ArrowRight: 1,
						ArrowDown: 1,
						ArrowLeft: -1,
						ArrowUp: -1,
					}[ e.key ];
					if ( ! dir ) {
						return;
					}
					e.preventDefault();
					const n = ( i + dir + buttons.length ) % buttons.length;
					buttons[ n ].focus();
					select( n );
				} );
			} );
			list.append( ...buttons );
			group.prepend( list );
			group.classList.add( 'is-ready' );
			select( 0 );
		} );
	}

	/* FAQ: one answer open at a time */
	function faq() {
		$$( '.tk-faq-list' ).forEach( ( list, i ) =>
			$$( 'details', list ).forEach( ( d ) =>
				d.setAttribute( 'name', `tk-faq-${ i }` )
			)
		);
	}

	/* Sizing estimator.
	   Peak flow = sum of fixtures running at once (GPM). Required BTU = GPM x 500 x temperature rise (F) / efficiency. */
	function calculator() {
		const root = $( '.tk-calc' );
		if ( ! root ) {
			return;
		}
		const out = ( name ) => $( `[data-out='${ name }']`, root );
		const temp = $( 'input[type="range"]', root );
		const bar = $( '.tk-gauge .tk-bar', root );
		if ( ! temp || ! bar ) {
			return;
		}
		const TARGET_C = 41; // About 105F delivered temperature.
		const EFFICIENCY = 0.95;
		const CIRC = 2 * Math.PI * 80;
		const SIZES = [
			[
				120000,
				'Compact',
				'A compact unit or point-of-use heater may cover this. Common for condos and smaller homes.',
			],
			[
				160000,
				'Mid-size',
				'A mid-capacity whole-home unit (roughly 150–160k BTU) is a typical fit.',
			],
			[
				199000,
				'Whole-home',
				'A full-capacity residential unit (about 199k BTU) is likely needed. Gas line and meter capacity should be checked.',
			],
			[
				Infinity,
				'High demand',
				'This exceeds a single residential unit. Two units in cascade, or staggering use, is usually the answer.',
			],
		];
		bar.style.strokeDasharray = CIRC;

		const update = () => {
			const gpm = $$( '.tk-fixture', root ).reduce(
				( sum, f ) =>
					sum +
					parseFloat( f.dataset.gpm ) *
						parseInt( $( 'output', f ).value, 10 ),
				0
			);
			const inlet = parseInt( temp.value, 10 );
			const rise = Math.round( ( TARGET_C - inlet ) * 1.8 );
			const btu = ( gpm * 500 * rise ) / EFFICIENCY;
			const [ , size, desc ] =
				gpm === 0
					? [
							0,
							'–',
							'Add the fixtures you run at the same time during your busiest moment.',
					  ]
					: SIZES.find( ( [ max ] ) => btu <= max );
			out( 'gpm' ).textContent = gpm.toFixed( 1 );
			out( 'rise' ).textContent = rise;
			out( 'size' ).textContent = size;
			out( 'desc' ).textContent = desc;
			out( 'inlet' ).textContent = `${ inlet }°C`;
			bar.style.strokeDashoffset = CIRC * ( 1 - Math.min( gpm / 10, 1 ) );
			temp.style.setProperty(
				'--fill',
				`${ ( ( inlet - temp.min ) / ( temp.max - temp.min ) ) * 100 }%`
			);
		};

		root.addEventListener( 'click', ( e ) => {
			const step = e.target.closest( '[data-step]' );
			if ( ! step ) {
				return;
			}
			const o = $( 'output', step.closest( '.tk-stepper' ) );
			const v = Math.max(
				0,
				Math.min(
					6,
					parseInt( o.value, 10 ) + parseInt( step.dataset.step, 10 )
				)
			);
			o.value = v;
			o.textContent = v;
			update();
		} );
		temp.addEventListener( 'input', update );
		update();
	}

	/* Article: table of contents from the H2s */
	function toc() {
		const mount = $( '.tk-toc' );
		const heads = $$( '.tk-prose h2' );
		if ( ! mount || heads.length < 2 ) {
			return;
		}
		const details = document.createElement( 'details' );
		const summary = document.createElement( 'summary' );
		const list = document.createElement( 'ol' );
		summary.textContent = 'On this page';
		details.open = window.matchMedia( '(min-width: 961px)' ).matches;
		heads.forEach( ( h, i ) => {
			h.id = h.id || `section-${ i + 1 }`;
			const li = document.createElement( 'li' );
			const a = document.createElement( 'a' );
			a.href = `#${ h.id }`;
			a.textContent = h.textContent;
			li.append( a );
			list.append( li );
		} );
		details.append( summary, list );
		mount.append( details );
	}

	/* Looping videos stay paused for visitors who ask for less motion */
	function videos() {
		if ( ! reduced ) {
			return;
		}
		$$( '.tk-video-showcase video' ).forEach( ( v ) => {
			v.removeAttribute( 'autoplay' );
			v.pause();
		} );
	}

	[
		scrollUI,
		currentLink,
		colorMode,
		sliders,
		tabs,
		faq,
		calculator,
		toc,
		videos,
	].forEach( ( init ) => init() );
} )();
