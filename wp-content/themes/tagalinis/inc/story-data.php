<?php
/**
 * Data for the signature scroll story: "Apt 4R, cleaned room by room".
 *
 * One source for the PHP markup (text, static crops, plan) and the JS camera
 * (passed as JSON). Plan units: 30 units = 1 ft. The apartment, the visit, the
 * crew (Ana and Ramon) and the times are a fictional sample.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Story states, in order.
 *
 * @return array[]
 */
function tagalinis_story_states() {
	return array(
		array(
			'id'    => 'arrival',
			'rail'  => __( 'Keys', 'tagalinis' ),
			'time'  => '8:40 am',
			'title' => tagalinis_opt( 'hero_title', __( 'Your apartment, cleaned room by room.', 'tagalinis' ) ),
			'body'  => tagalinis_opt( 'hero_body', __( 'Leave the keys with your doorman or in a lockbox. Ana and Ramon sign them out, walk the plan with your notes, and start where the mess is worst.', 'tagalinis' ) ),
			'tasks' => array(),
			'cam'   => array( 50, 40, 1100, 680 ),
			'tilt'  => 1,
			'rot'   => -30,
			'zoom'  => 1.08,
			'crop'  => array( 40, 20, 1120, 740 ),
		),
		array(
			'id'    => 'kitchen',
			'rail'  => __( 'Kitchen', 'tagalinis' ),
			'time'  => '9:05 am',
			'title' => __( 'The kitchen goes first.', 'tagalinis' ),
			'body'  => __( 'Grease and crumbs travel. Finishing here first keeps them out of every room we clean after it.', 'tagalinis' ),
			'tasks' => array(
				array( __( 'Range hood and filter degreased', 'tagalinis' ), 770, 418 ),
				array( __( 'Burners, grates and knobs', 'tagalinis' ), 770, 494 ),
				array( __( 'Counters, backsplash and sink', 'tagalinis' ), 560, 562 ),
				array( __( 'Fridge and microwave fronts', 'tagalinis' ), 590, 400 ),
				array( __( 'Floor hand-mopped to the baseboards', 'tagalinis' ), 664, 600 ),
			),
			'cam'   => array( 500, 372, 320, 330 ),
			'tilt'  => 0,
			'layout' => 'list',
			'crop'  => array( 500, 372, 320, 330 ),
		),
		array(
			'id'    => 'bath',
			'rail'  => __( 'Bath', 'tagalinis' ),
			'time'  => '10:20 am',
			'title' => __( 'Grout, measured, not guessed.', 'tagalinis' ),
			'body'  => __( 'We check the grout against a five-step shade card before and after. This bathroom started at shade 4.', 'tagalinis' ),
			'tasks' => array(
				array( __( 'Tub and tile scrubbed, grout brushed', 'tagalinis' ), 650, 116 ),
				array( __( 'Toilet inside, outside, behind the base', 'tagalinis' ), 744, 227 ),
				array( __( 'Mirror, faucet and chrome', 'tagalinis' ), 561, 202 ),
				array( __( 'Floor wiped edge to edge', 'tagalinis' ), 676, 262 ),
			),
			'cam'   => array( 500, 66, 320, 250 ),
			'tilt'  => 0,
			'layout' => 'shade',
			'crop'  => array( 500, 56, 320, 264 ),
			'shade' => array( 4, 1 ),
		),
		array(
			'id'    => 'living',
			'rail'  => __( 'Living', 'tagalinis' ),
			'time'  => '11:15 am',
			'title' => __( 'Dust comes off top to bottom.', 'tagalinis' ),
			'body'  => __( 'Shelves before sills, sills before floors. Nothing we wipe falls onto something we already cleaned.', 'tagalinis' ),
			'tasks' => array(
				array( __( 'Shelves and radiator fins', 'tagalinis' ), 260, 93, "6'-0\"" ),
				array( __( 'Window sills and ledges', 'tagalinis' ), 88, 210, "2'-8\"" ),
				array( __( 'Sofa vacuumed under the cushions', 'tagalinis' ), 476, 385, "1'-4\"" ),
				array( __( 'Floors vacuumed, then mopped', 'tagalinis' ), 300, 600, "0'-0\"" ),
			),
			'cam'   => array( 50, 60, 490, 640 ),
			'tilt'  => 0,
			'layout' => 'stack',
			'crop'  => array( 50, 56, 490, 648 ),
		),
		array(
			'id'    => 'bedroom',
			'rail'  => __( 'Bedroom', 'tagalinis' ),
			'time'  => '12:00 pm',
			'title' => __( 'Fresh sheets, made the way you like.', 'tagalinis' ),
			'body'  => __( 'Leave clean linens and a note. We follow the note, not a script.', 'tagalinis' ),
			'note'  => __( 'Clean sheets are on the chair. Hospital corners please, and the extra pillow goes on the left.', 'tagalinis' ),
			'tasks' => array(
				array( __( 'Bed made with your clean linens', 'tagalinis' ), 970, 214 ),
				array( __( 'Nightstands, lamps and dresser dusted', 'tagalinis' ), 1035, 661 ),
				array( __( 'Closet floor and mirror', 'tagalinis' ), 870, 628 ),
				array( __( 'Trash out, a fresh bag in', 'tagalinis' ), 962, 562 ),
			),
			'cam'   => array( 790, 60, 360, 640 ),
			'tilt'  => 0,
			'layout' => 'note',
			'crop'  => array( 790, 56, 360, 648 ),
		),
		array(
			'id'    => 'home',
			'rail'  => __( 'Home', 'tagalinis' ),
			'time'  => '6:15 pm',
			'title' => __( '6:15 pm. You come home to this.', 'tagalinis' ),
			'body'  => __( 'Ana and Ramon left at 12:40. The keys are back with your doorman, and the signed checklist is in your inbox.', 'tagalinis' ),
			'tasks' => array(),
			'cam'   => array( 30, 30, 1140, 700 ),
			'tilt'  => 1,
			'rot'   => 26,
			'zoom'  => 1.04,
			'crop'  => array( 40, 20, 1120, 740 ),
		),
	);
}

/**
 * Plan geometry: walls and window sills as boxes [x, y, w, h, height factor].
 *
 * Height factor 1 is a full cut wall; 0.3 is a window sill.
 *
 * @return array
 */
function tagalinis_story_walls() {
	return array(
		// Exterior, left (street side, living-room windows at 150-270 and 450-570).
		array( 60, 60, 16, 90, 1 ),
		array( 60, 150, 16, 120, 0.3, 'sill' ),
		array( 60, 270, 16, 180, 1 ),
		array( 60, 450, 16, 120, 0.3, 'sill' ),
		array( 60, 570, 16, 130, 1 ),
		// Exterior, right (bedroom windows).
		array( 1124, 60, 16, 110, 1 ),
		array( 1124, 170, 16, 120, 0.3, 'sill' ),
		array( 1124, 290, 16, 150, 1 ),
		array( 1124, 440, 16, 120, 0.3, 'sill' ),
		array( 1124, 560, 16, 140, 1 ),
		// Exterior, top (airshaft window over the tub).
		array( 76, 60, 614, 16, 1 ),
		array( 690, 60, 60, 16, 0.3, 'sill' ),
		array( 750, 60, 374, 16, 1 ),
		// Exterior, bottom (front door 700-770).
		array( 76, 684, 624, 16, 1 ),
		array( 770, 684, 354, 16, 1 ),
		// Interior partitions.
		array( 520, 76, 10, 224, 1 ),
		array( 520, 380, 10, 304, 1 ),
		array( 800, 76, 10, 229, 1 ),
		array( 800, 375, 10, 309, 1 ),
		array( 530, 300, 70, 10, 1 ),
		array( 670, 300, 130, 10, 1 ),
		array( 530, 380, 70, 10, 1 ),
		array( 930, 566, 8, 118, 1 ),
	);
}

/**
 * Crew and resident positions per state (plan coordinates).
 *
 * @return array
 */
function tagalinis_story_people() {
	// Each state: the destination, optionally preceded by waypoints (doors) as [[x, y], ...].
	return array(
		'ana'   => array(
			array( 690, 640 ),
			array( 665, 500 ),
			array( 665, 540 ),
			array( array( 665, 345 ), array( 525, 340 ), array( 330, 470 ) ),
			array( 270, 560 ),
			array( 735, 760 ),
		),
		'ramon' => array(
			array( 735, 646 ),
			array( 640, 345 ),
			array( array( 636, 318 ), array( 660, 232 ) ),
			array( array( 636, 318 ), array( 700, 345 ) ),
			array( array( 805, 340 ), array( 985, 420 ) ),
			array( 735, 760 ),
		),
		'you'   => array( array( 735, 780 ), array( 735, 780 ), array( 735, 780 ), array( 735, 780 ), array( 735, 780 ), array( 728, 612 ) ),
	);
}

/**
 * Everything the JS camera needs, as one array for JSON.
 *
 * @return array
 */
function tagalinis_story_js_data() {
	$states = array();
	foreach ( tagalinis_story_states() as $state ) {
		$states[] = array(
			'id'   => $state['id'],
			'cam'  => $state['cam'],
			'tilt' => $state['tilt'],
			'rot'  => isset( $state['rot'] ) ? $state['rot'] : 0,
			'zoom' => isset( $state['zoom'] ) ? $state['zoom'] : 1,
		);
	}
	return array(
		'states' => $states,
		'walls'  => tagalinis_story_walls(),
		'people' => tagalinis_story_people(),
	);
}
