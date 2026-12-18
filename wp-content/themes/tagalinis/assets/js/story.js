/**
 * TagaLinis: signature scroll story.
 *
 * One scrubbed GSAP timeline drives everything (camera, walls, cleaning, text, rail),
 * so the current step is always derived from the timeline's own progress.
 *
 * Camera: an orthographic projection of the plan. The floor is a 2D affine matrix
 * applied to #tl-world, so the vector drawing stays crisp at any zoom. Walls are
 * recomputed as extruded boxes in screen space each frame. The grain overlay sits on
 * the stage, outside the camera, and never scales.
 */
( function () {
	'use strict';

	const root = document.querySelector( '.tl-story' );
	if ( ! root ) {
		return;
	}
	const html = document.documentElement;
	if ( ! window.gsap || ! window.ScrollTrigger ) {
		html.classList.remove( 'tl-on' );
		return;
	}
	const gsap = window.gsap;
	const ScrollTrigger = window.ScrollTrigger;
	gsap.registerPlugin( ScrollTrigger );
	if ( window.ScrollToPlugin ) {
		gsap.registerPlugin( window.ScrollToPlugin );
	}
	ScrollTrigger.config( { ignoreMobileResize: true } );

	const data = JSON.parse( document.getElementById( 'tl-story-data' ).textContent );
	const STATES = data.states;
	const N = STATES.length - 1;
	const SVGNS = 'http://www.w3.org/2000/svg';
	const DEG = Math.PI / 180;
	const TILT = 54; // degrees of tilt in the axonometric views
	const WALL = 80; // plan units for a full cut wall

	const stage = root.querySelector( '.tl-stage' );
	const svg = root.querySelector( '.tl-svg' );
	const world = svg.querySelector( '#tl-world' );
	const wallsG = svg.querySelector( '.tl-walls-live' );
	const frameEl = root.querySelector( '.tl-frame' );
	const windowEl = root.querySelector( '.tl-window' );
	const sheetBg = root.querySelector( '.tl-sheetbg' );
	const visual = root.querySelector( '.tl-visual' );
	const rail = root.querySelector( '.tl-rail' );
	const sheetG = svg.querySelector( '.tl-sheet' );
	const copy = root.querySelector( '.tl-copy' );
	const steps = Array.from( root.querySelectorAll( '.tl-step' ) );
	const railLinks = Array.from( root.querySelectorAll( '.tl-rail__link' ) );
	const railFill = root.querySelector( '.tl-rail__fill' );
	const nowNum = root.querySelector( '.tl-rail__now-num' );
	const nowName = root.querySelector( '.tl-rail__now-name' );
	const nowTime = root.querySelector( '.tl-rail__now-time' );
	const viewBox = svg.getAttribute( 'viewBox' );

	const q = ( el, sel ) => Array.from( el.querySelectorAll( sel ) );
	const make = ( tag, cls ) => {
		const el = document.createElementNS( SVGNS, tag );
		if ( cls ) {
			el.setAttribute( 'class', cls );
		}
		return el;
	};

	function build( mobile ) {
		html.classList.add( 'tl-on' );

		/* ---------- Camera state ---------- */
		const s0 = STATES[ 0 ];
		const cam = { x: s0.cam[ 0 ], y: s0.cam[ 1 ], w: s0.cam[ 2 ], h: s0.cam[ 3 ], tilt: s0.tilt, rot: s0.rot, dolly: 1, wall: 1, sheet: 0, eve: 0, made: 0, zoom: s0.zoom || 1 };
		// Day to 6:15 pm, interpolated here so every frame is an exact mix.
		const bgMix = gsap.utils.interpolate( '#eef2ee', '#c9d2ce' );
		const glassMix = gsap.utils.interpolate( '#e1eef0', '#26364a' );
		let lastEve = -1;
		let lastMade = -1;
		const people = {};
		const personEls = {};
		const personInit = {};
		// A state's person entry is [x, y] or a path [[x, y], ...] ending at the destination.
		const pathOf = ( k, i ) => {
			const e = data.people[ k ][ i ];
			return Array.isArray( e[ 0 ] ) ? e : [ e ];
		};
		Object.keys( data.people ).forEach( ( k ) => {
			const p = pathOf( k, 0 ).slice( -1 )[ 0 ];
			people[ k ] = { x: p[ 0 ], y: p[ 1 ], o: 'you' === k ? 0 : 1, a: 0, px: p[ 0 ], py: p[ 1 ] };
			personEls[ k ] = svg.querySelector( '#tl-' + k );
			personInit[ k ] = personEls[ k ].getAttribute( 'transform' );
		} );

		svg.removeAttribute( 'viewBox' );

		const walls = data.walls.map( ( w ) => {
			const g = make( 'g', 'tl-wl' + ( 'sill' === w[ 5 ] ? ' is-sill' : '' ) );
			const a = make( 'path', 'tl-wl-a' );
			const b = make( 'path', 'tl-wl-b' );
			const t = make( 'path', 'tl-wl-top' );
			g.append( a, b, t );
			wallsG.appendChild( g );
			return { x: w[ 0 ], y: w[ 1 ], w: w[ 2 ], h: w[ 3 ], k: w[ 4 ], g, a, b, t, depth: 0 };
		} );

		const anchored = q( svg, '.tl-overlay [data-x]' ).map( ( el ) => ( {
			el,
			x: parseFloat( el.dataset.x ),
			y: parseFloat( el.dataset.y ),
		} ) );
		const followers = q( svg, '.tl-overlay [data-follow]' ).map( ( el ) => ( { el, who: el.dataset.follow } ) );

		/* ---------- Projection ---------- */
		let F = { x: 0, y: 0, w: 1, h: 1 };
		const M = { a: 1, b: 0, c: 0, d: 1, e: 0, f: 0, lift: 0, sb: 0, cb: 1 };
		// Mobile: per-step sheet heights, the stage size and the top of the plan viewport.
		let sheetH = steps.map( () => 0 );
		const MV = { w: 0, h: 0, top: 0, pad: 14 };

		function measure() {
			const s = stage.getBoundingClientRect();
			if ( mobile ) {
				const cs = getComputedStyle( copy );
				const padY = parseFloat( cs.paddingTop ) + parseFloat( cs.paddingBottom );
				sheetH = steps.map( ( el ) => Math.ceil( el.offsetHeight + padY ) );
				MV.w = s.width;
				MV.h = s.height;
				MV.top = rail.getBoundingClientRect().bottom - s.top;
				return;
			}
			const f = frameEl.getBoundingClientRect();
			const w = windowEl.getBoundingClientRect();
			const r = rail.getBoundingClientRect();
			const hh = document.querySelector( '.tl-header' ) ? document.querySelector( '.tl-header' ).offsetHeight : 0;
			const left = w.left - s.left;
			const railTop = r.top - s.top;
			// Room details sit inside the viewport; the axonometric overviews get the whole
			// right side of the stage and may bleed off its edge.
			DV.room = { x: f.left - s.left, y: f.top - s.top, w: Math.max( 1, f.width ), h: Math.max( 1, f.height ) };
			DV.over = { x: left + 8, y: hh + 18, w: Math.max( 1, s.width - left - 32 ), h: Math.max( 1, railTop - hh - 40 ) };
			DV.clipRoom = [ w.top - s.top, s.right - w.right, s.bottom - w.bottom, left ];
			DV.clipOver = [ hh, 0, s.height - railTop + 12, left ];
			lastClip = '';
		}

		const DV = { room: null, over: null, clipRoom: [ 0, 0, 0, 0 ], clipOver: [ 0, 0, 0, 0 ] };
		let lastClip = '';
		const mix = ( a, b, t ) => a + ( b - a ) * t;
		function desktopFrame() {
			const t = cam.tilt;
			F = {
				x: mix( DV.room.x, DV.over.x, t ),
				y: mix( DV.room.y, DV.over.y, t ),
				w: mix( DV.room.w, DV.over.w, t ),
				h: mix( DV.room.h, DV.over.h, t ),
			};
			const clip = 'inset(' + DV.clipRoom.map( ( v, k ) => mix( v, DV.clipOver[ k ], t ).toFixed( 1 ) + 'px' ).join( ' ' ) + ')';
			if ( clip !== lastClip ) {
				visual.style.clipPath = clip;
				lastClip = clip;
			}
		}

		function mobileFrame() {
			const sheet = Math.round( cam.sheet );
			F = { x: MV.pad, y: MV.top + MV.pad, w: MV.w - 2 * MV.pad, h: Math.max( 40, MV.h - MV.top - sheet - 2 * MV.pad ) };
			sheetBg.style.height = sheet + 'px';
			visual.style.clipPath = 'inset(' + MV.top + 'px 0 ' + sheet + 'px 0)';
		}

		function computeMatrix() {
			const A = cam.tilt * TILT * DEG;
			const B = cam.rot * DEG;
			const cb = Math.cos( B );
			const sb = Math.sin( B );
			const ca = Math.cos( A );
			const sa = Math.sin( A );
			const xs = [ cam.x, cam.x + cam.w ];
			const ys = [ cam.y, cam.y + cam.h ];
			let minX = Infinity;
			let maxX = -Infinity;
			let minY = Infinity;
			let maxY = -Infinity;
			xs.forEach( ( x ) => ys.forEach( ( y ) => {
				const px = x * cb - y * sb;
				const py = ( x * sb + y * cb ) * ca;
				minX = Math.min( minX, px );
				maxX = Math.max( maxX, px );
				minY = Math.min( minY, py );
				maxY = Math.max( maxY, py );
			} ) );
			minY -= sa * WALL * cam.wall; // room for the wall tops
			const z = Math.min( F.w / ( maxX - minX ), F.h / ( maxY - minY ) ) * cam.dolly * ( mobile ? 1 : cam.zoom ); // the overview bleed is a desktop composition
			M.a = z * cb;
			M.b = z * sb * ca;
			M.c = -z * sb;
			M.d = z * cb * ca;
			M.e = F.x + F.w / 2 - z * ( minX + maxX ) / 2;
			M.f = F.y + F.h / 2 - z * ( minY + maxY ) / 2;
			M.lift = z * sa;
			M.sb = sb;
			M.cb = cb;
		}

		const P = ( x, y, hgt ) => [ M.a * x + M.c * y + M.e, M.b * x + M.d * y + M.f - M.lift * hgt ];
		const quad = ( p ) => 'M' + p.map( ( v ) => v[ 0 ].toFixed( 1 ) + ' ' + v[ 1 ].toFixed( 1 ) ).join( 'L' ) + 'Z';

		let lastOrder = '';
		function renderWalls() {
			const sides = M.lift > 0.02;
			walls.forEach( ( w ) => {
				const H = w.k * WALL * cam.wall;
				const x0 = w.x;
				const y0 = w.y;
				const x1 = w.x + w.w;
				const y1 = w.y + w.h;
				const t00 = P( x0, y0, H );
				const t10 = P( x1, y0, H );
				const t11 = P( x1, y1, H );
				const t01 = P( x0, y1, H );
				w.t.setAttribute( 'd', quad( [ t00, t10, t11, t01 ] ) );
				let dA = '';
				let dB = '';
				if ( sides && H > 0.5 ) {
					const b00 = P( x0, y0, 0 );
					const b10 = P( x1, y0, 0 );
					const b11 = P( x1, y1, 0 );
					const b01 = P( x0, y1, 0 );
					// [normal x, normal y, face]
					const faces = [
						[ 0, 1, [ b01, b11, t11, t01 ] ],
						[ 0, -1, [ b00, b10, t10, t00 ] ],
						[ 1, 0, [ b10, b11, t11, t10 ] ],
						[ -1, 0, [ b00, b01, t01, t00 ] ],
					];
					faces.forEach( ( f ) => {
						const ry = f[ 0 ] * M.sb + f[ 1 ] * M.cb; // faces the viewer?
						if ( ry <= 0.001 ) {
							return;
						}
						const rx = f[ 0 ] * M.cb - f[ 1 ] * M.sb;
						if ( rx > 0 ) {
							dA += quad( f[ 2 ] );
						} else {
							dB += quad( f[ 2 ] );
						}
					} );
				}
				w.a.setAttribute( 'd', dA );
				w.b.setAttribute( 'd', dB );
				const cx = x0 + w.w / 2;
				const cy = y0 + w.h / 2;
				w.depth = M.b * cx + M.d * cy;
			} );
			if ( sides ) {
				const sorted = walls.slice().sort( ( p, r ) => p.depth - r.depth );
				const order = sorted.map( ( w ) => walls.indexOf( w ) ).join( ',' );
				if ( order !== lastOrder ) {
					sorted.forEach( ( w ) => wallsG.appendChild( w.g ) );
					lastOrder = order;
				}
			}
		}

		function render() {
			if ( mobile ) {
				mobileFrame();
			} else if ( DV.room ) {
				desktopFrame();
			}
			computeMatrix();
			world.setAttribute( 'transform', 'matrix(' + [ M.a, M.b, M.c, M.d, M.e, M.f ].map( ( v ) => v.toFixed( 5 ) ).join( ' ' ) + ')' );
			renderWalls();
			// Viewport border shows when the camera is flat (room details); sheet notes only in the overviews.
			windowEl.style.opacity = ( 1 - cam.tilt ).toFixed( 3 );
			if ( cam.eve !== lastEve ) {
				// Only touch the stage's custom properties when the evening mix changes.
				lastEve = cam.eve;
				stage.style.setProperty( '--tl-stage-bg', bgMix( cam.eve ) );
				stage.style.setProperty( '--tl-glass', glassMix( cam.eve ) );
				// Through the stage's custom properties, so <use> copies of the plan elsewhere keep their own.
				stage.style.setProperty( '--tl-eve-o', Math.max( 0, cam.eve * 1.6 - 0.6 ).toFixed( 3 ) );
			}
			if ( cam.made !== lastMade ) {
				lastMade = cam.made;
				stage.style.setProperty( '--tl-made-o', cam.made.toFixed( 3 ) );
			}
			sheetG.style.opacity = Math.max( 0, cam.tilt * 1.4 - 0.4 ).toFixed( 3 );
			anchored.forEach( ( n ) => {
				const p = P( n.x, n.y, 0 );
				n.el.setAttribute( 'transform', 'translate(' + p[ 0 ].toFixed( 1 ) + ' ' + p[ 1 ].toFixed( 1 ) + ')' );
			} );
			Object.keys( people ).forEach( ( k ) => {
				const p = people[ k ];
				const dx = p.x - p.px;
				const dy = p.y - p.py;
				if ( dx * dx + dy * dy > 0.25 ) {
					p.a = ( Math.atan2( dy, dx ) * 180 ) / Math.PI + 90; // drawn facing up (-y)
					p.px = p.x;
					p.py = p.y;
				}
				personEls[ k ].setAttribute( 'transform', 'translate(' + p.x.toFixed( 1 ) + ' ' + p.y.toFixed( 1 ) + ') rotate(' + p.a.toFixed( 1 ) + ')' );
				personEls[ k ].style.opacity = p.o;
			} );
			followers.forEach( ( f ) => {
				const p = people[ f.who ];
				const s = P( p.x, p.y, 0 );
				f.el.setAttribute( 'transform', 'translate(' + s[ 0 ].toFixed( 1 ) + ' ' + s[ 1 ].toFixed( 1 ) + ')' );
				f.el.style.opacity = p.o * f.vis;
			} );
		}
		followers.forEach( ( f ) => {
			f.vis = 'you' === f.who ? 1 : 0;
		} );

		/* ---------- Initial states ---------- */
		const words = ( s ) => q( s, '.tl-w__i' );
		const rest = ( s ) => q( s, '.tl-step__meta, .tl-step__body, .tl-shade, .tl-notecard, .tl-tasks, .tl-step__actions, .tl-step__fine, .tl-sum' );
		const notesFor = ( i ) => q( svg, '.tl-notes[data-step="' + i + '"] .tl-note__i' );
		const nameTags = { ana: followers.find( ( f ) => 'ana' === f.who ), ramon: followers.find( ( f ) => 'ramon' === f.who ) };

		gsap.set( steps.slice( 1 ), { autoAlpha: 0 } );
		steps.slice( 1 ).forEach( ( s ) => {
			gsap.set( words( s ), { yPercent: 112 } );
			gsap.set( rest( s ), { autoAlpha: 0, y: 14 } );
		} );
		gsap.set( q( root, '.tl-task__tick path' ), { strokeDashoffset: 20 } );
		gsap.set( q( svg, '.tl-note__i' ), { autoAlpha: 0, scale: 0.4, transformOrigin: '50% 50%' } );

		const shade = root.querySelector( '.tl-shade' );
		const afterMark = shade && shade.querySelector( '.tl-shade__mark--after' );
		const shadeDist = () => {
			const chips = q( shade, '.tl-shade__chip' );
			const from = parseInt( getComputedStyle( shade ).getPropertyValue( '--tl-from' ), 10 ) || 4;
			const to = parseInt( getComputedStyle( shade ).getPropertyValue( '--tl-to' ), 10 ) || 1;
			return chips[ from - 1 ].offsetLeft - chips[ to - 1 ].offsetLeft;
		};

		measure();
		cam.sheet = sheetH[ 0 ];

		/* ---------- The timeline: state i rests at time i ---------- */
		const tl = gsap.timeline( { defaults: { ease: 'none' }, paused: true } );
		tl.set( {}, {}, N ); // exact length N

		for ( let i = 1; i <= N; i++ ) {
			const t0 = i - 1;
			const from = steps[ i - 1 ];
			const to = steps[ i ];
			const S = STATES[ i ];
			const P0 = STATES[ i - 1 ];
			const roomToRoom = 0 === S.tilt && 0 === P0.tilt;

			// Text out, swap exactly at the midpoint (where the rail and snap also flip), text in.
			tl.to( rest( from ), { autoAlpha: 0, y: -12, duration: 0.22, stagger: 0.02, ease: 'power1.in' }, t0 + 0.08 );
			tl.to( words( from ), { yPercent: -112, duration: 0.3, stagger: 0.012, ease: 'power2.in' }, t0 + 0.12 );
			tl.set( from, { autoAlpha: 0 }, t0 + 0.5 );
			tl.set( to, { autoAlpha: 1 }, t0 + 0.5 );
			tl.to( words( to ), { yPercent: 0, duration: 0.32, stagger: 0.014, ease: 'power3.out' }, t0 + 0.5 );
			tl.to( rest( to ), { autoAlpha: 1, y: 0, duration: 0.26, stagger: 0.035, ease: 'power2.out' }, t0 + 0.56 );

			// Camera move; a slight pull-back between neighbouring rooms reads as a dolly.
			// The camera lands (by t0 + .56) before the cleaning starts (t0 + .54 onwards).
			tl.to( cam, { x: S.cam[ 0 ], y: S.cam[ 1 ], w: S.cam[ 2 ], h: S.cam[ 3 ], tilt: S.tilt, rot: S.rot, zoom: S.zoom || 1, duration: 0.5, ease: 'power2.inOut' }, t0 + 0.06 );
			if ( roomToRoom ) {
				tl.to( cam, { dolly: 0.84, duration: 0.25, ease: 'sine.out' }, t0 + 0.06 );
				tl.to( cam, { dolly: 1, duration: 0.25, ease: 'sine.inOut' }, t0 + 0.31 );
			}

			// Mobile: the bottom sheet resizes to the next step's text.
			if ( mobile ) {
				tl.fromTo( cam, { sheet: () => sheetH[ i - 1 ] }, { sheet: () => sheetH[ i ], duration: 0.36, ease: 'power2.inOut', immediateRender: false }, t0 + 0.32 );
			}

			// Previous keynotes leave.
			tl.to( notesFor( i - 1 ), { autoAlpha: 0, scale: 0.5, duration: 0.14 }, t0 + 0.06 );

			// People walk.
			Object.keys( people ).forEach( ( k ) => {
				const path = pathOf( k, i );
				const leg = 0.5 / path.length;
				path.forEach( ( pt, j ) => {
					tl.to( people[ k ], { x: pt[ 0 ], y: pt[ 1 ], duration: leg, ease: 1 === path.length ? 'power1.inOut' : 'none' }, t0 + 0.08 + j * leg );
				} );
			} );

			// Clean the room: the scrub path erases the grime; ticks and keynotes land in step.
			const scrub = svg.querySelector( '.tl-scrub[data-room="' + S.id + '"]' );
			if ( scrub ) {
				tl.to( scrub, { strokeDashoffset: 0, duration: 0.42 }, t0 + 0.54 );
			}
			const ticks = q( to, '.tl-task__tick path' );
			const notes = notesFor( i );
			ticks.forEach( ( tick, k ) => {
				const at = t0 + 0.58 + ( k * 0.36 ) / Math.max( 1, ticks.length );
				tl.to( tick, { strokeDashoffset: 0, duration: 0.07 }, at );
				if ( notes[ k ] ) {
					tl.to( notes[ k ], { autoAlpha: 1, scale: 1, duration: 0.08, ease: 'back.out(2)' }, at - 0.02 );
				}
			} );
		}

		// Arrival: the key tag leaves once we head inside.
		const keyTag = svg.querySelector( '.tl-label--keys .tl-label__i' );
		tl.to( keyTag, { autoAlpha: 0, y: 8, duration: 0.15 }, 0.06 );

		// Name tags: Ana in the kitchen and living room, Ramon in the bath and bedroom.
		const tagOn = ( who, i ) => {
			tl.to( nameTags[ who ], { vis: 1, duration: 0.12 }, i - 1 + 0.55 );
			tl.to( nameTags[ who ], { vis: 0, duration: 0.12 }, i + 0.06 );
		};
		tagOn( 'ana', 1 );
		tagOn( 'ramon', 2 );
		tagOn( 'ana', 3 );
		tagOn( 'ramon', 4 );

		// Bath: the shade-card marker slides from 4 to 1 as the grout clears.
		if ( afterMark ) {
			tl.fromTo( afterMark, { x: () => shadeDist() }, { x: 0, duration: 0.42 }, 1 + 0.54 );
		}

		// Bedroom: the bed is made.
		tl.to( cam, { made: 1, duration: 0.22 }, 3 + 0.72 );

		// 6:15 pm: crew gone, lamps on, door opens, you walk in.
		const tH = N - 1;
		tl.to( [ people.ana, people.ramon ], { o: 0, duration: 0.14 }, tH + 0.04 );
		tl.to( cam, { eve: 1, duration: 0.6, ease: 'power1.inOut' }, tH + 0.2 );
		tl.to( svg.querySelector( '#tl-door-front' ), { rotation: -90, svgOrigin: '770 682', duration: 0.24, ease: 'power2.inOut' }, tH + 0.5 );
		tl.fromTo( people.you, { x: 735, y: 780 }, { x: data.people.you[ N ][ 0 ], y: data.people.you[ N ][ 1 ], duration: 0.36, ease: 'power1.out', immediateRender: false }, tH + 0.62 );
		tl.to( people.you, { o: 1, duration: 0.12 }, tH + 0.6 );

		/* ---------- Rail, derived from the timeline's progress ---------- */
		let current = -1;
		function setActive( idx ) {
			if ( idx === current ) {
				return;
			}
			current = idx;
			railLinks.forEach( ( a, k ) => {
				if ( k === idx ) {
					a.setAttribute( 'aria-current', 'step' );
				} else {
					a.removeAttribute( 'aria-current' );
				}
				a.classList.toggle( 'is-past', k < idx );
			} );
			const link = railLinks[ idx ];
			nowNum.textContent = link.querySelector( '.tl-rail__num' ).textContent;
			nowName.textContent = link.querySelector( '.tl-rail__name' ).textContent;
			nowTime.textContent = link.querySelector( '.tl-rail__time' ).textContent;
			root.dataset.step = STATES[ idx ].id;
		}

		function onUpdate() {
			render();
			const p = tl.progress();
			if ( railFill ) {
				railFill.style.transform = 'scaleX(' + p.toFixed( 4 ) + ')';
			}
			setActive( Math.round( p * N ) );
		}
		tl.eventCallback( 'onUpdate', onUpdate );

		/* ---------- Scroll: pin, scrub, snap to the nearest state (no inertia) ---------- */
		const stepVh = mobile ? 0.8 : 0.95;
		const st = ScrollTrigger.create( {
			trigger: root,
			start: 'top top',
			end: () => '+=' + Math.round( window.innerHeight * stepVh * N ),
			pin: true,
			anticipatePin: 1,
			scrub: 0.6,
			animation: tl,
			invalidateOnRefresh: true,
			snap: {
				snapTo: ( v ) => Math.round( v * N ) / N,
				inertia: false,
				delay: 0.1,
				duration: { min: 0.45, max: 1.0 },
				ease: 'power1.inOut',
			},
		} );

		function onRefresh() {
			measure();
			if ( mobile ) {
				// Re-seat the sheet on the nearest state; the tweens re-read heights on invalidate.
				cam.sheet = sheetH[ Math.round( tl.progress() * N ) ];
			}
			render();
		}
		ScrollTrigger.addEventListener( 'refresh', onRefresh );
		render();
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( () => ScrollTrigger.refresh() );
		}

		function goTo( i ) {
			i = Math.max( 0, Math.min( N, i ) );
			const y = st.start + ( ( st.end - st.start ) * i ) / N;
			const dist = Math.abs( i - Math.round( tl.progress() * N ) );
			if ( window.ScrollToPlugin ) {
				gsap.to( window, { scrollTo: { y, autoKill: true }, duration: Math.min( 1.4, 0.45 + 0.2 * dist ), ease: 'power2.inOut', overwrite: true } );
			} else {
				window.scrollTo( 0, y );
			}
		}

		function onGoto( e ) {
			const a = e.target.closest( '[data-tl-goto]' );
			if ( ! a || ! root.contains( a ) ) {
				return;
			}
			e.preventDefault();
			goTo( parseInt( a.dataset.tlGoto, 10 ) );
		}
		function onRailKey( e ) {
			const a = e.target.closest( '.tl-rail__link' );
			if ( ! a ) {
				return;
			}
			const map = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
			let next = null;
			if ( e.key in map ) {
				next = current + map[ e.key ];
			} else if ( 'Home' === e.key ) {
				next = 0;
			} else if ( 'End' === e.key ) {
				next = N;
			}
			if ( null === next ) {
				return;
			}
			e.preventDefault();
			next = Math.max( 0, Math.min( N, next ) );
			railLinks[ next ].focus( { preventScroll: true } );
			goTo( next );
		}
		// Hovering a task lights its keynote on the plan.
		function onHover( e ) {
			const item = e.target.closest( '.tl-task' );
			q( root, '.is-hot' ).forEach( ( el ) => el.classList.remove( 'is-hot' ) );
			if ( item && 'mouseover' === e.type ) {
				item.classList.add( 'is-hot' );
				const note = svg.querySelector( '.tl-note[data-key="' + item.dataset.key + '"]' );
				if ( note ) {
					note.classList.add( 'is-hot' );
				}
			}
		}
		root.addEventListener( 'click', onGoto );
		root.addEventListener( 'keydown', onRailKey );
		copy.addEventListener( 'mouseover', onHover );
		copy.addEventListener( 'mouseleave', onHover );

		// Intro: on a fresh load at the top, the walls rise and the drawing settles in.
		if ( window.scrollY < 4 ) {
			cam.wall = 0;
			gsap.to( cam, { wall: 1, duration: 1.4, ease: 'power3.out', delay: 0.2, onUpdate: render } );
			gsap.from( q( svg, '.tl-fix, .tl-grime-all, .tl-sheet, .tl-people' ), { opacity: 0, duration: 0.8, stagger: 0.07, delay: 0.1 } );
			gsap.from( words( steps[ 0 ] ), { yPercent: 112, duration: 0.9, stagger: 0.04, ease: 'power3.out', delay: 0.1 } );
			gsap.from( keyTag, { autoAlpha: 0, y: 10, duration: 0.5, delay: 1.1 } );
		}

		root.classList.add( 'tl-live' );
		onUpdate();
		// Anchor jumps that waited for the story (main.js) go once the pin is measured:
		// a refresh restores the scroll position, so it would cancel a jump started sooner.
		const announce = () => {
			ScrollTrigger.removeEventListener( 'refresh', announce );
			document.dispatchEvent( new CustomEvent( 'tagalinis:story-live' ) );
		};
		ScrollTrigger.addEventListener( 'refresh', announce );

		return () => {
			root.removeEventListener( 'click', onGoto );
			root.removeEventListener( 'keydown', onRailKey );
			copy.removeEventListener( 'mouseover', onHover );
			copy.removeEventListener( 'mouseleave', onHover );
			ScrollTrigger.removeEventListener( 'refresh', onRefresh );
			ScrollTrigger.removeEventListener( 'refresh', announce );
			root.classList.remove( 'tl-live' );
			delete root.dataset.step;
			wallsG.textContent = '';
			windowEl.style.opacity = '';
			sheetG.style.opacity = '';
			world.removeAttribute( 'transform' );
			svg.setAttribute( 'viewBox', viewBox );
			Object.keys( personEls ).forEach( ( k ) => {
				personEls[ k ].setAttribute( 'transform', personInit[ k ] );
				personEls[ k ].style.opacity = '';
			} );
			anchored.concat( followers ).forEach( ( n ) => {
				n.el.removeAttribute( 'transform' );
				n.el.style.opacity = '';
			} );
			sheetBg.style.height = '';
			stage.style.removeProperty( '--tl-stage-bg' );
			stage.style.removeProperty( '--tl-glass' );
			stage.style.removeProperty( '--tl-eve-o' );
			stage.style.removeProperty( '--tl-made-o' );
			visual.style.clipPath = '';
			if ( railFill ) {
				railFill.style.transform = '';
			}
		};
	}

	const mm = gsap.matchMedia();
	mm.add(
		{
			motion: '(prefers-reduced-motion: no-preference)',
			reduce: '(prefers-reduced-motion: reduce)',
			mobile: '(max-width: 767px)',
		},
		( ctx ) => {
			if ( ! ctx.conditions.motion ) {
				html.classList.remove( 'tl-on' );
				return undefined;
			}
			return build( ctx.conditions.mobile );
		}
	);
}() );
