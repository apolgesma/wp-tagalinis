<?php
/**
 * Demo content and the single pricing source.
 *
 * Everything here is fictional sample content for a demo site: the business, the
 * people, the reviews, the prices and the figures. Services and reviews can be
 * replaced by real posts (see inc/cpt.php); these arrays are the fallbacks.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Business details (Customizer-backed).
 *
 * @return array
 */
function tagalinis_business() {
	return array(
		'name'   => get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'TagaLinis',
		'phone'  => tagalinis_opt( 'phone', '(212) 555-0148' ),
		'email'  => tagalinis_opt( 'email', 'hello@tagalinis.example' ),
		'base'   => tagalinis_opt( 'base', __( 'Woodside, Queens', 'tagalinis' ) ),
		'hours'  => tagalinis_opt( 'hours', __( 'Mon–Sat, 8 am – 6 pm', 'tagalinis' ) ),
		'areas'  => array(
			__( 'Manhattan, below 110th St', 'tagalinis' ),
			__( 'Western Queens', 'tagalinis' ),
			__( 'North Brooklyn', 'tagalinis' ),
		),
	);
}

/**
 * Pricing model (sample). Used by the price list, the calculator, the quick-quote
 * sheet and the form's whitelists, so all of them always agree.
 *
 * Price = round( ( size + extra baths ) × type ) × ( 1 − frequency discount ), rounded,
 *         plus add-ons. Time = ( size hours + 0.5 h per extra bath ) × type time factor,
 *         rounded to the half hour, for a crew of two.
 *
 * @return array
 */
function tagalinis_pricing() {
	return array(
		'sizes'   => array(
			'studio' => array( 'label' => __( 'Studio', 'tagalinis' ), 'short' => __( 'Studio', 'tagalinis' ), 'price' => 140, 'hours' => 2.5 ),
			'one'    => array( 'label' => __( '1 bedroom', 'tagalinis' ), 'short' => '1 BR', 'price' => 165, 'hours' => 3 ),
			'two'    => array( 'label' => __( '2 bedrooms', 'tagalinis' ), 'short' => '2 BR', 'price' => 205, 'hours' => 4 ),
			'three'  => array( 'label' => __( '3 bedrooms', 'tagalinis' ), 'short' => '3 BR', 'price' => 250, 'hours' => 5 ),
		),
		'bath'    => 30,
		'baths'   => array( 1, 2, 3 ),
		'types'   => array(
			'regular' => array( 'label' => __( 'Regular', 'tagalinis' ), 'mult' => 1, 'time' => 1 ),
			'deep'    => array( 'label' => __( 'Deep', 'tagalinis' ), 'mult' => 1.6, 'time' => 1.5 ),
			'move'    => array( 'label' => __( 'Move-in / move-out', 'tagalinis' ), 'mult' => 1.8, 'time' => 1.7 ),
		),
		'freq'    => array(
			'once'     => array( 'label' => __( 'One time', 'tagalinis' ), 'off' => 0 ),
			'monthly'  => array( 'label' => __( 'Monthly', 'tagalinis' ), 'off' => 0.05 ),
			'biweekly' => array( 'label' => __( 'Every 2 weeks', 'tagalinis' ), 'off' => 0.10 ),
			'weekly'   => array( 'label' => __( 'Weekly', 'tagalinis' ), 'off' => 0.15 ),
		),
		'addons'  => array(
			'oven'     => array( 'label' => __( 'Inside the oven', 'tagalinis' ), 'price' => 35 ),
			'fridge'   => array( 'label' => __( 'Inside the fridge', 'tagalinis' ), 'price' => 35 ),
			'windows'  => array( 'label' => __( 'Interior windows', 'tagalinis' ), 'price' => 40 ),
			'cabinets' => array( 'label' => __( 'Inside cabinets', 'tagalinis' ), 'price' => 45 ),
			'laundry'  => array( 'label' => __( 'Laundry, wash and fold', 'tagalinis' ), 'price' => 25 ),
		),
		'postreno' => 320,
	);
}

/**
 * Price of a clean, matching assets/js/sections.js exactly.
 *
 * @param string $size   Size key.
 * @param int    $baths  Bathrooms.
 * @param string $type   Type key.
 * @param string $freq   Frequency key.
 * @param array  $addons Add-on keys.
 * @return int
 */
function tagalinis_price( $size, $baths = 1, $type = 'regular', $freq = 'once', $addons = array() ) {
	$p    = tagalinis_pricing();
	$base = $p['sizes'][ $size ]['price'] + max( 0, (int) $baths - 1 ) * $p['bath'];
	// Integer maths (tenths and percent) so PHP and JS round the same halves the same way.
	$sub  = round( $base * (int) round( $p['types'][ $type ]['mult'] * 10 ) / 10 );
	$pct  = 'move' === $type ? 0 : (int) round( $p['freq'][ $freq ]['off'] * 100 );
	$sum  = round( $sub * ( 100 - $pct ) / 100 );
	foreach ( $addons as $a ) {
		$sum += isset( $p['addons'][ $a ] ) ? $p['addons'][ $a ]['price'] : 0;
	}
	return (int) $sum;
}

/**
 * Demo services (fallback when no Service posts exist).
 *
 * @return array[]
 */
function tagalinis_demo_services() {
	return array(
		array(
			'title'    => __( 'Regular clean', 'tagalinis' ),
			'line'     => __( 'The weekly or monthly reset, room by room in the same order every time.', 'tagalinis' ),
			'from'     => tagalinis_price( 'studio' ),
			'time'     => __( '2½–5 h', 'tagalinis' ),
			'good'     => __( 'Recurring visits, busy weeks, keeping a clean place clean.', 'tagalinis' ),
			'included' => array(
				__( 'Kitchen counters, sink and appliance fronts', 'tagalinis' ),
				__( 'Bathrooms scrubbed: tub, tile, toilet, mirror', 'tagalinis' ),
				__( 'Dusting every surface we can reach', 'tagalinis' ),
				__( 'Floors vacuumed, then mopped', 'tagalinis' ),
				__( 'Beds made with your linens', 'tagalinis' ),
				__( 'Trash and recycling out', 'tagalinis' ),
			),
		),
		array(
			'title'    => __( 'Deep clean', 'tagalinis' ),
			'line'     => __( 'Everything in a regular clean, plus the places a regular clean skips.', 'tagalinis' ),
			'from'     => tagalinis_price( 'studio', 1, 'deep' ),
			'time'     => __( '4–7½ h', 'tagalinis' ),
			'good'     => __( 'A first visit, the change of seasons, before guests arrive.', 'tagalinis' ),
			'included' => array(
				__( 'Grout brushed and measured on the shade card', 'tagalinis' ),
				__( 'Baseboards, door frames and switch plates', 'tagalinis' ),
				__( 'Inside the microwave, range hood degreased', 'tagalinis' ),
				__( 'Cabinet fronts and handles', 'tagalinis' ),
				__( 'Radiator fins and window sills', 'tagalinis' ),
				__( 'Light fixtures and ceiling corners', 'tagalinis' ),
			),
		),
		array(
			'title'    => __( 'Move-in / move-out', 'tagalinis' ),
			'line'     => __( 'An empty apartment, cleaned for the broker\'s walk-through or your first night.', 'tagalinis' ),
			'from'     => tagalinis_price( 'studio', 1, 'move' ),
			'time'     => __( '4–8½ h', 'tagalinis' ),
			'good'     => __( 'Getting a deposit back, or starting from zero in a new place.', 'tagalinis' ),
			'included' => array(
				__( 'Inside every cabinet, drawer and closet', 'tagalinis' ),
				__( 'Inside the oven and the fridge', 'tagalinis' ),
				__( 'Window sills and tracks', 'tagalinis' ),
				__( 'Walls spot-cleaned', 'tagalinis' ),
				__( 'Floors cleaned edge to edge', 'tagalinis' ),
				__( 'A signed checklist for your landlord', 'tagalinis' ),
			),
		),
		array(
			'title'    => __( 'Post-renovation dust', 'tagalinis' ),
			'line'     => __( 'Fine plaster dust settles for weeks. We take it out of the vents too.', 'tagalinis' ),
			'from'     => tagalinis_pricing()['postreno'],
			'time'     => __( 'Quoted on site', 'tagalinis' ),
			'good'     => __( 'After a gut job, a new kitchen, or a building\'s facade work.', 'tagalinis' ),
			'included' => array(
				__( 'HEPA vacuum on every surface, top down', 'tagalinis' ),
				__( 'Vents and returns opened and cleaned', 'tagalinis' ),
				__( 'Paint flecks and stickers off glass', 'tagalinis' ),
				__( 'Inside cabinets and drawers', 'tagalinis' ),
				__( 'Two passes on the floors', 'tagalinis' ),
				__( 'Priced after a short walk-through', 'tagalinis' ),
			),
			'quote'    => true,
		),
	);
}

/**
 * Demo reviews (fallback when no Review posts exist). Written for this demo.
 *
 * @return array[]
 */
function tagalinis_demo_reviews() {
	return array(
		array(
			'quote' => __( 'Ramon showed me the grout on the shade card before and after, like a paint chip. It was a 4. It has been a 1 or a 2 for six months now.', 'tagalinis' ),
			'name'  => 'Priya S.',
			'where' => __( '1 bedroom, Astoria · every 2 weeks', 'tagalinis' ),
		),
		array(
			'quote' => __( 'I work 7 to 7. The keys go to my doorman on Thursday morning, the checklist lands at lunch, and Thursday night is mine again.', 'tagalinis' ),
			'name'  => 'Daniel K.',
			'where' => __( '2 bedrooms, Upper West Side · weekly', 'tagalinis' ),
		),
		array(
			'quote' => __( 'Move-out clean on two days\' notice. The broker\'s walk-through took four minutes and I got my whole deposit back.', 'tagalinis' ),
			'name'  => 'Marisol R.',
			'where' => __( 'Studio, Greenpoint · move-out', 'tagalinis' ),
		),
		array(
			'quote' => __( 'Ana asked how we like the towels folded. Nine years in this city and nobody had ever asked us that.', 'tagalinis' ),
			'name'  => 'Hannah & Joe',
			'where' => __( '2 bedrooms, Jackson Heights · monthly', 'tagalinis' ),
		),
	);
}

/**
 * FAQ (sample answers).
 *
 * @return array[]
 */
function tagalinis_faqs() {
	return array(
		array(
			__( 'Do I need to be home?', 'tagalinis' ),
			__( 'No. Most clients leave keys with their doorman or in a lockbox. For walk-ups we can hold a key in a sealed, numbered envelope, logged every time it leaves the studio.', 'tagalinis' ),
		),
		array(
			__( 'How is the price fixed before you arrive?', 'tagalinis' ),
			__( 'From four things: the size of the apartment, the number of bathrooms, the type of clean and how often we come. Add-ons are priced separately. If the apartment matches what you told us, the price does not change on the day.', 'tagalinis' ),
		),
		array(
			__( 'What do you bring?', 'tagalinis' ),
			__( 'Everything: supplies, microfiber, a HEPA vacuum and a step stool. Tell us if you want fragrance-free products or your own supplies used, and we note it on your plan.', 'tagalinis' ),
		),
		array(
			__( 'What if a room is not right?', 'tagalinis' ),
			__( 'Tell us within 24 hours and we come back to re-clean that room at no charge. The signed checklist shows exactly what was done, so we can fix the right thing.', 'tagalinis' ),
		),
		array(
			__( 'Who are the cleaners?', 'tagalinis' ),
			__( 'Our own staff, not contractors from an app. The same two people come each time where we can arrange it, and they are insured and background-checked. (Sample answer: this is a fictional business.)', 'tagalinis' ),
		),
		array(
			__( 'Pets?', 'tagalinis' ),
			__( 'Welcome. Tell us their names and whether they should stay in a room. We will not let a cat out of the apartment, and we vacuum pet hair from upholstery in every regular clean.', 'tagalinis' ),
		),
		array(
			__( 'Can I cancel or move a visit?', 'tagalinis' ),
			__( 'Yes, free with 24 hours\' notice. Inside 24 hours we charge half the visit, because the crew\'s day is already planned around you.', 'tagalinis' ),
		),
	);
}

/**
 * Form option whitelists (shared by markup and server-side validation).
 *
 * @return array
 */
function tagalinis_form_options() {
	$p = tagalinis_pricing();
	return array(
		'size'   => wp_list_pluck( $p['sizes'], 'label' ),
		'type'   => wp_list_pluck( $p['types'], 'label' ),
		'freq'   => wp_list_pluck( $p['freq'], 'label' ),
		'addons' => wp_list_pluck( $p['addons'], 'label' ),
		'days'   => array(
			'mon' => __( 'Mon', 'tagalinis' ),
			'tue' => __( 'Tue', 'tagalinis' ),
			'wed' => __( 'Wed', 'tagalinis' ),
			'thu' => __( 'Thu', 'tagalinis' ),
			'fri' => __( 'Fri', 'tagalinis' ),
			'sat' => __( 'Sat', 'tagalinis' ),
		),
		'access' => array(
			'doorman' => __( 'Doorman', 'tagalinis' ),
			'lockbox' => __( 'Lockbox', 'tagalinis' ),
			'home'    => __( 'I will be home', 'tagalinis' ),
		),
	);
}

/**
 * Pricing plus the strings the calculator script writes, for the JSON block.
 *
 * @return array
 */
function tagalinis_pricing_js() {
	$data         = tagalinis_pricing();
	$data['i18n'] = array(
		/* translators: %d: number of bathrooms */
		'bath1'   => __( '%d bathroom', 'tagalinis' ),
		/* translators: %d: number of bathrooms */
		'bathN'   => __( '%d bathrooms', 'tagalinis' ),
		/* translators: %s: frequency, e.g. Weekly */
		'off'     => __( '%s discount', 'tagalinis' ),
		/* translators: %s: type of clean */
		'clean'   => __( '%s clean', 'tagalinis' ),
		/* translators: %s: hours, e.g. 4½ */
		'time'    => __( 'About %s h on site, with a crew of two.', 'tagalinis' ),
		/* translators: 1: size, 2: bathrooms, 3: type, 4: frequency, 5: price */
		'summary' => __( '%1$s, %2$s, %3$s, %4$s: %5$s', 'tagalinis' ),
		/* translators: %s: add-on list */
		'with'    => __( 'with %s', 'tagalinis' ),
		/* translators: %s: shade reading, e.g. 2.5 */
		'reading' => __( 'Shade %s where the line is', 'tagalinis' ),
		/* translators: %d: percent of the drawing showing the before state */
		'range'   => __( '%d%% before', 'tagalinis' ),
	);
	return $data;
}
