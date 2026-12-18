/**
 * TagaLinis — homepage sections: quote calculator, accordions, tabs, before/after
 * compare, booking form validation and prefill, sticky CTA with the quick-quote sheet,
 * and one-time reveals. Everything here enhances markup that already works without it.
 */
( function () {
	'use strict';

	const html = document.documentElement;
	const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const $ = ( sel, ctx ) => ( ctx || document ).querySelector( sel );
	const $$ = ( sel, ctx ) => Array.from( ( ctx || document ).querySelectorAll( sel ) );
	const fmt = ( s, ...args ) => {
		let i = 0;
		return s.replace( /%(?:(\d)\$)?([sd%])/g, ( m, n, t ) => ( t === '%' ? '%' : String( args[ n ? n - 1 : i++ ] ) ) );
	};

	const dataEl = document.getElementById( 'tl-pricing-data' );
	const P = dataEl ? JSON.parse( dataEl.textContent ) : null;
	const T = P ? P.i18n : {};
	const money = ( n ) => '$' + Math.round( n ).toLocaleString( 'en-US' );
	const halves = ( h ) => {
		const whole = Math.floor( h );
		return ( whole || '' ) + ( h - whole ? '½' : '' );
	};

	/* ---------- Pricing (mirrors tagalinis_price() in inc/content-data.php) ---------- */
	function price( size, baths, type, freq, addons ) {
		const base = P.sizes[ size ].price + Math.max( 0, ( baths | 0 ) - 1 ) * P.bath;
		const sub = Math.round( ( base * Math.round( P.types[ type ].mult * 10 ) ) / 10 );
		const pct = type === 'move' ? 0 : Math.round( P.freq[ freq ].off * 100 );
		let sum = Math.round( ( sub * ( 100 - pct ) ) / 100 );
		( addons || [] ).forEach( ( a ) => {
			sum += P.addons[ a ] ? P.addons[ a ].price : 0;
		} );
		return { base, sub, pct, total: sum };
	}
	function hours( size, baths, type ) {
		const h = ( P.sizes[ size ].hours + 0.5 * Math.max( 0, ( baths | 0 ) - 1 ) ) * P.types[ type ].time;
		return Math.round( h * 2 ) / 2;
	}
	const bathLabel = ( b ) => fmt( +b === 1 ? T.bath1 : T.bathN, b );
	function describe( s ) {
		const r = price( s.size, s.baths, s.type, s.freq, s.addons );
		let text = fmt( T.summary, P.sizes[ s.size ].label, bathLabel( s.baths ), P.types[ s.type ].label, P.freq[ s.type === 'move' ? 'once' : s.freq ].label, money( r.total ) );
		if ( s.addons && s.addons.length ) {
			text += ' (' + fmt( T.with, s.addons.map( ( a ) => P.addons[ a ].label.toLowerCase() ).join( ', ' ) ) + ')';
		}
		return text;
	}
	if ( P ) {
		window.TagaLinis = Object.assign( window.TagaLinis || {}, {
			price: ( size, baths, type, freq, addons ) => price( size, baths || 1, type || 'regular', freq || 'once', addons ).total,
			hours,
		} );
	}

	/* ---------- Booking form: prefill + validation ---------- */
	const form = $( '[data-tl-form]' );
	function prefill( s ) {
		if ( ! form ) {
			return;
		}
		const set = ( name, v ) => {
			const el = form.elements[ name ];
			if ( el && v !== undefined ) {
				el.value = String( v );
			}
		};
		const typeRadio = form.querySelector( 'input[name="tl_type"][value="' + s.type + '"]' );
		if ( typeRadio ) {
			typeRadio.checked = true;
		}
		set( 'tl_size', s.size );
		set( 'tl_baths', s.baths );
		set( 'tl_freq', s.type === 'move' ? 'once' : s.freq );
		$$( 'input[name="tl_addons[]"]', form ).forEach( ( c ) => {
			c.checked = ( s.addons || [] ).indexOf( c.value ) > -1;
		} );
		const text = describe( s );
		const qf = $( '[data-tl-quotefield]', form );
		$( '[data-tl-quoteinput]', form ).value = text;
		$( '[data-tl-quotetext]', form ).textContent = text;
		qf.hidden = false;
		const more = $( '.tl-more', form );
		if ( more ) {
			more.open = true;
		}
		validateField( 'type', true );
	}

	const msgsEl = document.getElementById( 'tl-form-msgs' );
	const M = msgsEl ? JSON.parse( msgsEl.textContent ) : {};
	const today = () => {
		const d = new Date();
		return d.getFullYear() + '-' + String( d.getMonth() + 1 ).padStart( 2, '0' ) + '-' + String( d.getDate() ).padStart( 2, '0' );
	};
	const rules = {
		name: ( f ) => {
			const v = f.elements.tl_name.value.trim();
			return v.length >= 2 && v.length <= 80 ? '' : M.name;
		},
		email: ( f ) => ( /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( f.elements.tl_email.value.trim() ) ? '' : M.email ),
		phone: ( f ) => {
			const raw = f.elements.tl_phone.value.trim();
			const d = raw.replace( /\D/g, '' );
			return ! raw || d.length === 10 || ( d.length === 11 && d[ 0 ] === '1' ) ? '' : M.phone;
		},
		zip: ( f ) => ( /^\d{5}$/.test( f.elements.tl_zip.value.trim() ) ? '' : M.zip ),
		type: ( f ) => ( f.querySelector( 'input[name="tl_type"]:checked' ) ? '' : M.type ),
		date: ( f ) => {
			const el = f.elements.tl_date;
			const v = el.value;
			if ( el.validity && el.validity.badInput ) {
				return M.date;
			}
			if ( ! v ) {
				return '';
			}
			if ( ! /^\d{4}-\d{2}-\d{2}$/.test( v ) ) {
				return M.date;
			}
			return v < today() ? M.past : '';
		},
		notes: ( f ) => ( f.elements.tl_notes.value.length > 600 ? M.notes : '' ),
	};
	const fieldEl = ( key ) => document.getElementById( 'tl-f-' + key );
	function showError( key, msg ) {
		const el = fieldEl( key );
		const err = document.getElementById( 'tl-e-' + key );
		if ( ! el || ! err ) {
			return;
		}
		err.textContent = msg;
		err.hidden = ! msg;
		if ( msg ) {
			el.setAttribute( 'aria-invalid', 'true' );
		} else {
			el.removeAttribute( 'aria-invalid' );
		}
	}
	function validateField( key, onlyIfShown ) {
		if ( ! form || ! rules[ key ] ) {
			return '';
		}
		const el = fieldEl( key );
		if ( onlyIfShown && el && el.getAttribute( 'aria-invalid' ) !== 'true' ) {
			return '';
		}
		const msg = rules[ key ]( form );
		showError( key, msg );
		return msg;
	}

	if ( form ) {
		form.setAttribute( 'novalidate', '' );
		const summary = $( '[data-tl-summary]', form );
		const demoDone = $( '[data-tl-demo-done]', form );
		const keyOf = ( target ) => {
			const m = ( target.closest( '[id^="tl-f-"]' ) || target ).id.match( /^tl-f-(\w+)/ );
			return m ? m[ 1 ] : '';
		};
		// Check a field when the user leaves it (if they typed something), and clear errors as soon as it is fixed.
		form.addEventListener( 'focusout', ( e ) => {
			const key = keyOf( e.target );
			if ( key && key !== 'type' && ( e.target.value || e.target.getAttribute( 'aria-invalid' ) === 'true' ) ) {
				validateField( key );
			}
		} );
		form.addEventListener( 'input', ( e ) => {
			const key = keyOf( e.target );
			if ( key ) {
				validateField( key, true );
			}
			if ( demoDone ) {
				demoDone.hidden = true;
			}
		} );
		form.addEventListener( 'change', ( e ) => {
			if ( e.target.name === 'tl_type' ) {
				validateField( 'type', true );
			}
		} );
		form.addEventListener( 'submit', ( e ) => {
			const errors = Object.keys( rules ).map( ( k ) => [ k, validateField( k ) ] ).filter( ( x ) => x[ 1 ] );
			if ( errors.length ) {
				e.preventDefault();
				summary.innerHTML = '';
				const p = document.createElement( 'p' );
				p.className = 'tl-form__summary-title';
				p.textContent = M.summary;
				const ul = document.createElement( 'ul' );
				errors.forEach( ( [ k, msg ] ) => {
					const li = document.createElement( 'li' );
					const a = document.createElement( 'a' );
					a.href = '#tl-f-' + k;
					a.textContent = msg;
					li.appendChild( a );
					ul.appendChild( li );
				} );
				summary.append( p, ul );
				summary.hidden = false;
				if ( errors.some( ( x ) => x[ 0 ] === 'notes' ) ) {
					$( '.tl-more', form ).open = true;
				}
				summary.focus( { preventScroll: true } );
				window.TagaLinis.goTo( summary, false );
				return;
			}
			summary.hidden = true;
			if ( form.hasAttribute( 'data-demo' ) ) {
				// Static preview: nothing leaves the page.
				e.preventDefault();
				demoDone.hidden = false;
				demoDone.focus( { preventScroll: true } );
				return;
			}
			const btn = form.querySelector( 'button[type="submit"]' );
			btn.disabled = true;
			btn.textContent = M.sending;
		} );
		const done = $( '[data-tl-done]' );
		if ( done ) {
			done.focus( { preventScroll: true } );
		}
		if ( summary && ! summary.hidden ) {
			summary.focus( { preventScroll: true } );
		}
	}

	/* ---------- Quote calculator ---------- */
	const calc = $( '[data-tl-calc]' );
	const sheet = $( '[data-tl-sheet]' );
	function calcState() {
		const v = ( n ) => {
			const el = calc.querySelector( 'input[name="' + n + '"]:checked' );
			return el ? el.value : '';
		};
		return {
			size: v( 'size' ),
			baths: +v( 'baths' ) || 1,
			type: v( 'type' ),
			freq: v( 'freq' ) || 'once',
			addons: $$( 'input[name="addons"]:checked', calc ).map( ( c ) => c.value ),
		};
	}
	function setCalc( s ) {
		Object.keys( s ).forEach( ( k ) => {
			if ( k === 'addons' ) {
				return;
			}
			const el = calc.querySelector( 'input[name="' + k + '"][value="' + s[ k ] + '"]' );
			if ( el ) {
				el.checked = true;
			}
		} );
		updateCalc();
	}
	let savedFreq = null;
	function updateCalc() {
		const s = calcState();
		const r = price( s.size, s.baths, s.type, s.freq, s.addons );
		// Move-outs are one-time: lock frequency to "once" and restore the choice afterwards.
		const freqInputs = $$( 'input[name="freq"]', calc );
		const hint = $( '[data-tl-freq-hint]', calc );
		if ( s.type === 'move' ) {
			if ( savedFreq === null ) {
				savedFreq = s.freq;
			}
			freqInputs.forEach( ( i ) => {
				i.disabled = i.value !== 'once';
				i.checked = i.value === 'once';
			} );
			hint.hidden = false;
		} else {
			freqInputs.forEach( ( i ) => {
				i.disabled = false;
			} );
			if ( savedFreq !== null ) {
				const back = calc.querySelector( 'input[name="freq"][value="' + savedFreq + '"]' );
				if ( back ) {
					back.checked = true;
				}
				savedFreq = null;
				return updateCalc();
			}
			hint.hidden = true;
		}

		const rows = [ [ P.sizes[ s.size ].label + ', ' + bathLabel( s.baths ), money( r.base ) ] ];
		rows.push( [ fmt( T.clean, P.types[ s.type ].label ), '×' + P.types[ s.type ].mult ] );
		if ( r.pct ) {
			rows.push( [ fmt( T.off, P.freq[ s.freq ].label ), '−' + r.pct + '%', 'is-off' ] );
		}
		s.addons.forEach( ( a ) => rows.push( [ P.addons[ a ].label, '+' + money( P.addons[ a ].price ) ] ) );
		const dl = $( '[data-tl-receipt]', sheet );
		dl.innerHTML = '';
		rows.forEach( ( row ) => {
			const d = document.createElement( 'div' );
			if ( row[ 2 ] ) {
				d.className = row[ 2 ];
			}
			const dt = document.createElement( 'dt' );
			dt.textContent = row[ 0 ];
			const dd = document.createElement( 'dd' );
			dd.textContent = row[ 1 ];
			d.append( dt, dd );
			dl.appendChild( d );
		} );
		$( '[data-tl-total]', sheet ).textContent = money( r.total );
		$( '[data-tl-time]', sheet ).textContent = fmt( T.time, halves( hours( s.size, s.baths, s.type ) ) );
		$$( '.tl-sheet__size', sheet ).forEach( ( g ) => {
			g.style.opacity = g.dataset.size === s.size ? '1' : '0';
		} );
		$( '[data-tl-baths-label]', sheet ).textContent = bathLabel( s.baths ).toUpperCase();
		return undefined;
	}
	if ( calc && P ) {
		calc.addEventListener( 'change', updateCalc );
		calc.addEventListener( 'submit', ( e ) => e.preventDefault() );
		updateCalc();
		$( '[data-tl-book]', sheet ).addEventListener( 'click', () => prefill( calcState() ) );
		$$( '[data-tl-pick-type]' ).forEach( ( a ) => a.addEventListener( 'click', () => setCalc( { type: a.dataset.tlPickType } ) ) );
	}

	/* ---------- Accordions: <details> with a height animation (motion only) ---------- */
	function accordion( details, bodySel ) {
		const summary = details.querySelector( 'summary' );
		const body = details.querySelector( bodySel );
		let anim = null;
		summary.addEventListener( 'click', ( e ) => {
			if ( reduce.matches || ! body.animate ) {
				return;
			}
			e.preventDefault();
			if ( anim ) {
				anim.cancel();
			}
			const ease = 'cubic-bezier(.2,.7,.1,1)';
			if ( ! details.open ) {
				details.open = true;
				const h = body.scrollHeight;
				anim = body.animate( [ { height: '0px', opacity: 0 }, { height: h + 'px', opacity: 1 } ], { duration: 380, easing: ease } );
				anim.onfinish = () => {
					anim = null;
				};
			} else {
				const h = body.offsetHeight;
				anim = body.animate( [ { height: h + 'px', opacity: 1 }, { height: '0px', opacity: 0 } ], { duration: 260, easing: ease } );
				anim.onfinish = () => {
					details.open = false;
					anim = null;
				};
			}
		} );
	}
	$$( '.tl-svc' ).forEach( ( d ) => accordion( d, '.tl-svc__body' ) );
	$$( '.tl-qa' ).forEach( ( d ) => accordion( d, '.tl-qa__a' ) );

	/* ---------- Tabs (results cases, reviewer names) ---------- */
	function tabs( list ) {
		const section = list.closest( 'section' );
		const btns = $$( '[role="tab"]', list );
		const panels = btns.map( ( b ) => document.getElementById( b.getAttribute( 'aria-controls' ) ) );
		panels.forEach( ( p, i ) => {
			p.setAttribute( 'role', 'tabpanel' );
			p.setAttribute( 'aria-labelledby', btns[ i ].id );
			p.tabIndex = 0;
		} );
		list.hidden = false;
		section.classList.add( 'is-live' );
		function reveal( b ) {
			const lr = list.getBoundingClientRect();
			const br = b.getBoundingClientRect();
			const pad = parseFloat( getComputedStyle( list ).scrollPaddingLeft ) || 0;
			if ( br.left < lr.left + pad || br.right > lr.right ) {
				list.scrollTo( { left: list.scrollLeft + br.left - lr.left - pad, behavior: reduce.matches ? 'auto' : 'smooth' } );
			}
		}
		function select( i, focus ) {
			btns.forEach( ( b, j ) => {
				const on = i === j;
				b.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				b.tabIndex = on ? 0 : -1;
				panels[ j ].hidden = ! on;
				panels[ j ].classList.toggle( 'is-entering', on );
			} );
			if ( focus ) {
				btns[ i ].focus();
			}
			reveal( btns[ i ] );
		}
		btns.forEach( ( b, i ) => {
			b.addEventListener( 'click', () => select( i, false ) );
			b.addEventListener( 'keydown', ( e ) => {
				const n = btns.length;
				const to = { ArrowRight: ( i + 1 ) % n, ArrowLeft: ( i - 1 + n ) % n, Home: 0, End: n - 1 }[ e.key ];
				if ( to !== undefined ) {
					e.preventDefault();
					select( to, true );
				}
			} );
		} );
		const start = Math.max( 0, btns.findIndex( ( b ) => b.getAttribute( 'aria-selected' ) === 'true' ) );
		btns.forEach( ( b, j ) => {
			panels[ j ].hidden = j !== start;
		} );
	}
	$$( '[data-tl-tabs]' ).forEach( tabs );

	/* ---------- Before / after compare ---------- */
	$$( '.tl-case' ).forEach( ( c ) => {
		const fig = $( '.tl-compare', c );
		const range = $( '.tl-compare__range', c );
		const reading = $( '.tl-reading', c );
		const live = $( '[data-tl-reading]', c );
		const from = +c.dataset.from;
		const to = +c.dataset.to;
		fig.classList.add( 'is-live' );
		range.hidden = false;
		const set = () => {
			const pos = +range.value;
			const at = to + ( ( from - to ) * pos ) / 100;
			fig.style.setProperty( '--tl-pos', pos + '%' );
			reading.style.setProperty( '--tl-at', at.toFixed( 2 ) );
			live.textContent = fmt( T.reading || 'Shade %s', at.toFixed( 1 ) );
			range.setAttribute( 'aria-valuetext', fmt( T.range || '%d%% before', pos ) );
		};
		range.addEventListener( 'input', set );
		set();
	} );

	/* ---------- Sticky CTA and quick-quote sheet ---------- */
	const sticky = $( '[data-tl-sticky]' );
	const quick = $( '[data-tl-quick]' );
	if ( sticky ) {
		sticky.hidden = false;
		const after = document.getElementById( 'after-story' );
		const avoid = [ 'quote', 'book', 'footer' ].map( ( id ) => document.getElementById( id ) ).filter( Boolean );
		const check = () => {
			const vh = window.innerHeight;
			const past = after ? after.getBoundingClientRect().top < vh * 0.6 : window.scrollY > vh;
			const blocked = avoid.some( ( el ) => {
				const r = el.getBoundingClientRect();
				return r.top < vh - 40 && r.bottom > 80;
			} );
			const on = past && ! blocked && ! html.classList.contains( 'tl-menu-open' );
			if ( on !== sticky.classList.contains( 'is-shown' ) ) {
				sticky.classList.toggle( 'is-shown', on );
			}
		};
		let ticking = false;
		const onScroll = () => {
			if ( ! ticking ) {
				ticking = true;
				requestAnimationFrame( () => {
					ticking = false;
					check();
				} );
			}
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll );
		onScroll(); // First check on the next frame, not mid-load (it reads layout).
	}

	if ( quick && P ) {
		quick.hidden = false; // Closed state is pointer-events:none + visibility:hidden, so it can slide.
		const panel = $( '.tl-quick__panel', quick );
		const qform = $( '[data-tl-quick-form]', quick );
		const total = $( '[data-tl-quick-total]', quick );
		let opener = null;
		const qstate = () => ( {
			size: qform.querySelector( 'input[name="qsize"]:checked' ).value,
			type: qform.querySelector( 'input[name="qtype"]:checked' ).value,
			baths: 1,
			freq: 'once',
			addons: [],
		} );
		const qupdate = () => {
			const s = qstate();
			total.textContent = money( price( s.size, 1, s.type, 'once', [] ).total );
		};
		const focusables = () => $$( 'input:checked, button, a[href]', panel ).filter( ( el ) => el.offsetParent !== null );
		function openQuick( from ) {
			opener = from || document.activeElement;
			quick.classList.add( 'is-open' );
			html.classList.add( 'tl-menu-open' );
			sticky.classList.remove( 'is-shown' );
			const first = qform.querySelector( 'input:checked' );
			// Wait for visibility to flip before focusing.
			requestAnimationFrame( () => first.focus( { preventScroll: true } ) );
		}
		function closeQuick( returnFocus ) {
			if ( ! quick.classList.contains( 'is-open' ) ) {
				return;
			}
			quick.classList.remove( 'is-open' );
			html.classList.remove( 'tl-menu-open' );
			window.dispatchEvent( new Event( 'scroll' ) );
			if ( returnFocus && opener ) {
				if ( sticky.contains( opener ) ) {
					sticky.classList.add( 'is-shown' ); // Visible again before it takes focus.
				}
				opener.focus( { preventScroll: true } );
			}
		}
		$( '[data-tl-quick-open]', sticky ).addEventListener( 'click', ( e ) => openQuick( e.currentTarget ) );
		$$( '[data-tl-quick-close]', quick ).forEach( ( b ) => b.addEventListener( 'click', () => closeQuick( true ) ) );
		qform.addEventListener( 'change', qupdate );
		quick.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'Escape' ) {
				e.preventDefault();
				closeQuick( true );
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
		$( '[data-tl-quick-book]', quick ).addEventListener( 'click', () => {
			prefill( qstate() );
			closeQuick( false );
		} );
		$( '[data-tl-quick-more]', quick ).addEventListener( 'click', () => {
			const s = qstate();
			if ( calc ) {
				setCalc( { size: s.size, type: s.type } );
			}
			closeQuick( false );
		} );
		qupdate();
	}

	/* ---------- Reveal once (motion only) ---------- */
	// The observer's first report says where each block starts, without forcing a
	// layout per element: blocks already on screen are left alone, the rest are hidden
	// and fade in when they arrive.
	if ( ! reduce.matches && 'IntersectionObserver' in window ) {
		const seen = new WeakSet();
		const io = new IntersectionObserver( ( entries ) => {
			entries.forEach( ( en ) => {
				const el = en.target;
				if ( ! seen.has( el ) ) {
					seen.add( el );
					if ( en.boundingClientRect.top < window.innerHeight && en.boundingClientRect.bottom > 0 ) {
						io.unobserve( el ); // Already on screen: leave it alone.
					} else {
						el.classList.add( 'tl-rv' );
					}
					return;
				}
				if ( en.isIntersecting ) {
					el.classList.add( 'is-in' );
					io.unobserve( el );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.1 } );
		$$( '[data-reveal]' ).forEach( ( el ) => io.observe( el ) );
	}
}() );
