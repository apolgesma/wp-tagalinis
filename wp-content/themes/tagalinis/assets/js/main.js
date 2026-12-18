/**
 * TagaLinis — site-wide behaviour: mobile menu, smooth anchors with a header offset,
 * and the primary navigation's active bar (scroll spy). No dependencies.
 */
( function () {
	'use strict';

	const html = document.documentElement;
	const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const header = document.querySelector( '[data-tl-header]' );
	const headerH = () => ( header ? header.offsetHeight : 0 );

	/* ---------- Smooth anchors ---------- */
	function goTo( target, focus ) {
		// The scroll story loads on the first interaction. If that interaction is this
		// click, wait until the story is pinned: pinning changes every offset below it.
		if ( html.classList.contains( 'tl-booting' ) && ! document.querySelector( '.tl-live' ) ) {
			let done = false;
			const resume = () => {
				if ( ! done ) {
					done = true;
					html.classList.remove( 'tl-booting' );
					goTo( target, focus );
				}
			};
			document.addEventListener( 'tagalinis:story-live', resume, { once: true } );
			setTimeout( resume, 4000 );
			return;
		}
		// Render every section first (see content-visibility in sections.css) so the
		// offset below counts real heights, not placeholders.
		html.classList.add( 'tl-cv-all' );
		const y = target.getBoundingClientRect().top + window.scrollY - headerH() + 1;
		window.scrollTo( { top: Math.max( 0, y ), behavior: reduce.matches ? 'auto' : 'smooth' } );
		if ( focus ) {
			if ( ! target.hasAttribute( 'tabindex' ) && ! /^(A|BUTTON|INPUT|SELECT|TEXTAREA)$/.test( target.tagName ) ) {
				target.setAttribute( 'tabindex', '-1' );
				target.addEventListener( 'blur', () => target.removeAttribute( 'tabindex' ), { once: true } );
			}
			target.focus( { preventScroll: true } );
		}
	}
	window.TagaLinis = Object.assign( window.TagaLinis || {}, { goTo } );

	document.addEventListener( 'click', ( e ) => {
		if ( e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
			return;
		}
		const a = e.target.closest( 'a[href*="#"]' );
		if ( ! a || a.hasAttribute( 'data-tl-goto' ) ) {
			return;
		}
		const url = new URL( a.href, location.href );
		if ( url.origin !== location.origin || url.pathname !== location.pathname || ! url.hash || url.hash === '#' ) {
			return;
		}
		const id = decodeURIComponent( url.hash.slice( 1 ) );
		const target = document.getElementById( id );
		if ( ! target ) {
			return;
		}
		e.preventDefault();
		closeMenu( false );
		history.pushState( null, '', '#' + id );
		goTo( target, true );
	} );

	/* ---------- Mobile menu ---------- */
	const btn = document.querySelector( '[data-tl-menu-btn]' );
	const menu = document.getElementById( 'tl-menu' );
	let open = false;

	function focusables() {
		return [ btn ].concat( Array.from( menu.querySelectorAll( 'a, button' ) ) );
	}
	function openMenu() {
		open = true;
		menu.hidden = false;
		menu.classList.add( 'is-entering' );
		btn.setAttribute( 'aria-expanded', 'true' );
		btn.querySelector( '.tl-menu-btn__label' ).textContent = btn.dataset.close;
		html.classList.add( 'tl-menu-open' );
		const first = menu.querySelector( 'a' );
		if ( first ) {
			first.focus();
		}
	}
	function closeMenu( returnFocus ) {
		if ( ! open ) {
			return;
		}
		open = false;
		menu.hidden = true;
		menu.classList.remove( 'is-entering' );
		btn.setAttribute( 'aria-expanded', 'false' );
		btn.querySelector( '.tl-menu-btn__label' ).textContent = btn.dataset.open;
		html.classList.remove( 'tl-menu-open' );
		if ( returnFocus ) {
			btn.focus();
		}
	}
	if ( btn && menu ) {
		// Without JS the button is a link to the footer navigation; with JS it toggles the menu.
		btn.setAttribute( 'role', 'button' );
		btn.setAttribute( 'aria-expanded', 'false' );
		btn.removeAttribute( 'href' );
		btn.tabIndex = 0;
		btn.dataset.open = btn.querySelector( '.tl-menu-btn__label' ).textContent;
		btn.dataset.close = btn.getAttribute( 'data-close-label' ) || 'Close';
		const toggle = () => ( open ? closeMenu( true ) : openMenu() );
		btn.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			toggle();
		} );
		btn.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'Enter' || e.key === ' ' ) {
				e.preventDefault();
				toggle();
			}
		} );
		document.addEventListener( 'keydown', ( e ) => {
			if ( ! open ) {
				return;
			}
			if ( e.key === 'Escape' ) {
				closeMenu( true );
			} else if ( e.key === 'Tab' ) {
				const f = focusables();
				const i = f.indexOf( document.activeElement );
				if ( e.shiftKey && i <= 0 ) {
					e.preventDefault();
					f[ f.length - 1 ].focus();
				} else if ( ! e.shiftKey && i === f.length - 1 ) {
					e.preventDefault();
					f[ 0 ].focus();
				}
			}
		} );
		window.matchMedia( '(min-width: 1100px)' ).addEventListener( 'change', ( m ) => m.matches && closeMenu( false ) );
	}

	/* ---------- Active bar (scroll spy) ---------- */
	const nav = document.querySelector( '.tl-nav' );
	const bar = nav && nav.querySelector( '.tl-nav__bar' );
	if ( nav && bar && 'IntersectionObserver' in window ) {
		const links = Array.from( nav.querySelectorAll( 'a[href*="#"]' ) ).filter( ( a ) => {
			const u = new URL( a.href, location.href );
			return u.pathname === location.pathname && document.getElementById( u.hash.slice( 1 ) );
		} );
		const sections = links.map( ( a ) => document.getElementById( new URL( a.href ).hash.slice( 1 ) ) );
		let current = null;
		const place = () => {
			if ( ! current ) {
				nav.classList.remove( 'has-active' );
				return;
			}
			const r = current.getBoundingClientRect();
			const n = nav.getBoundingClientRect();
			bar.style.transform = 'translateX(' + ( r.left - n.left + 10 ) + 'px) scaleX(' + Math.max( 1, r.width - 20 ) + ')';
			nav.classList.add( 'has-active' );
		};
		const pick = () => {
			const line = headerH() + window.innerHeight * 0.3;
			let found = null;
			sections.forEach( ( s, i ) => {
				const r = s.getBoundingClientRect();
				if ( r.top <= line && r.bottom > line ) {
					found = links[ i ];
				}
			} );
			if ( found !== current ) {
				if ( current ) {
					current.removeAttribute( 'aria-current' );
				}
				current = found;
				if ( current ) {
					current.setAttribute( 'aria-current', 'true' );
				}
				place();
			}
		};
		let ticking = false;
		window.addEventListener( 'scroll', () => {
			if ( ! ticking ) {
				ticking = true;
				requestAnimationFrame( () => {
					ticking = false;
					pick();
				} );
			}
		}, { passive: true } );
		window.addEventListener( 'resize', place );
		requestAnimationFrame( pick ); // Reads layout: wait for the first frame.
	}
}() );
