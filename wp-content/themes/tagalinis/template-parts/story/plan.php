<?php
/**
 * The floor plan of Apt 4R (fictional), drawn as an architect's cleaning plan.
 *
 * Plan units: 30 = 1 ft. Without JS the SVG is a plain static plan (viewBox).
 * With JS, story.js removes the viewBox and projects #tl-world with a camera
 * matrix, and draws the walls as extruded boxes in .tl-walls-live.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_states = tagalinis_story_states();
$tl_walls  = tagalinis_story_walls();

// Erase areas per room: [x, y, w, h, row step].
$tl_scrub = array(
	'kitchen' => array( 530, 390, 270, 294, 58 ),
	'bath'    => array( 530, 76, 270, 224, 56 ),
	'living'  => array( 76, 76, 444, 608, 76 ),
	'bedroom' => array( 810, 76, 314, 608, 76 ),
);
?>
<svg class="tl-svg" id="tl-svg" viewBox="40 20 1120 740" preserveAspectRatio="xMidYMid meet" role="img" aria-labelledby="tl-svg-title tl-svg-desc" focusable="false">
	<title id="tl-svg-title"><?php esc_html_e( 'Floor plan of Apt 4R, a sample one-bedroom walk-up', 'tagalinis' ); ?></title>
	<desc id="tl-svg-desc"><?php esc_html_e( 'Illustration in the style of an architect\'s plan: kitchen, bathroom, living room and bedroom, with numbered cleaning tasks. A fictional apartment, not a real home.', 'tagalinis' ); ?></desc>
	<defs>
		<pattern id="tl-p-wood" width="120" height="20" patternUnits="userSpaceOnUse">
			<path class="tl-pat-wood" d="M0 .5H120M0 10.5H120M34 0V10M94 10V20"/>
		</pattern>
		<pattern id="tl-p-tile-k" width="28" height="28" patternUnits="userSpaceOnUse">
			<path class="tl-pat-tile" d="M0 .5H28M.5 0V28"/>
		</pattern>
		<pattern id="tl-p-tile-b" width="14" height="14" patternUnits="userSpaceOnUse">
			<path class="tl-pat-tile" d="M0 .5H14M.5 0V14"/>
		</pattern>
		<pattern id="tl-p-grout" width="14" height="14" patternUnits="userSpaceOnUse">
			<path class="tl-pat-grout" d="M0 .75H14M.75 0V14"/>
		</pattern>
		<pattern id="tl-p-hatch" width="6" height="6" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
			<path class="tl-pat-grime" d="M0 3H6"/>
		</pattern>
		<pattern id="tl-p-xhatch" width="6" height="6" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
			<path class="tl-pat-grime" d="M0 3H6M3 0V6"/>
		</pattern>
		<pattern id="tl-p-stipple" width="22" height="22" patternUnits="userSpaceOnUse">
			<g class="tl-pat-dot">
				<circle cx="3" cy="4" r="1"/><circle cx="12" cy="2" r=".8"/><circle cx="18" cy="9" r="1.1"/><circle cx="7" cy="12" r=".8"/>
				<circle cx="15" cy="16" r="1"/><circle cx="2" cy="19" r=".9"/><circle cx="20" cy="20" r=".7"/><circle cx="10" cy="20" r=".6"/>
			</g>
		</pattern>
		<?php foreach ( $tl_scrub as $tl_room => $tl_r ) : ?>
			<mask id="tl-mask-<?php echo esc_attr( $tl_room ); ?>" maskUnits="userSpaceOnUse" x="<?php echo esc_attr( $tl_r[0] - 40 ); ?>" y="<?php echo esc_attr( $tl_r[1] - 40 ); ?>" width="<?php echo esc_attr( $tl_r[2] + 80 ); ?>" height="<?php echo esc_attr( $tl_r[3] + 80 ); ?>">
				<rect x="<?php echo esc_attr( $tl_r[0] - 40 ); ?>" y="<?php echo esc_attr( $tl_r[1] - 40 ); ?>" width="<?php echo esc_attr( $tl_r[2] + 80 ); ?>" height="<?php echo esc_attr( $tl_r[3] + 80 ); ?>" fill="#fff"/>
				<path class="tl-scrub" data-room="<?php echo esc_attr( $tl_room ); ?>" d="<?php echo esc_attr( tagalinis_zigzag( $tl_r[0] - 10, $tl_r[1], $tl_r[2] + 20, $tl_r[3], $tl_r[4] ) ); ?>" pathLength="1" fill="none" stroke="#000" stroke-width="<?php echo esc_attr( round( $tl_r[4] * 1.7 ) ); ?>" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="1 1" stroke-dashoffset="1"/>
			</mask>
		<?php endforeach; ?>
	</defs>

	<g id="tl-world" class="tl-world">
		<g id="tl-plan">
			<!-- Floors -->
			<g class="tl-floor">
				<rect class="tl-floor__base" x="60" y="60" width="1080" height="640"/>
				<rect x="76" y="76" width="444" height="608" fill="url(#tl-p-wood)"/>
				<rect x="810" y="76" width="314" height="608" fill="url(#tl-p-wood)"/>
				<rect x="530" y="310" width="270" height="70" fill="url(#tl-p-wood)"/>
				<rect x="530" y="390" width="270" height="294" fill="url(#tl-p-tile-k)"/>
				<rect x="530" y="76" width="270" height="224" fill="url(#tl-p-tile-b)"/>
				<!-- door thresholds -->
				<path class="tl-l tl-l--fine" d="M520 300V380M800 305V375M600 300H670M700 684H770"/>
			</g>

			<!-- Evening light: drawn as flat concentric pools, hidden until 6:15 pm -->
			<g class="tl-eve" id="tl-eve">
				<g class="tl-eve__pool"><circle cx="470" cy="560" r="120"/><circle cx="470" cy="560" r="80"/><circle cx="470" cy="560" r="44"/></g>
				<g class="tl-eve__pool"><circle cx="859" cy="99" r="96"/><circle cx="859" cy="99" r="58"/></g>
				<g class="tl-eve__pool"><circle cx="1081" cy="99" r="96"/><circle cx="1081" cy="99" r="58"/></g>
				<g class="tl-eve__pool"><circle cx="665" cy="520" r="110"/><circle cx="665" cy="520" r="66"/></g>
				<g class="tl-eve__pool"><circle cx="665" cy="345" r="60"/></g>
			</g>

			<!-- Kitchen -->
			<g class="tl-fix tl-fix--kitchen">
				<rect class="tl-f tl-l" x="532" y="392" width="66" height="62"/>
				<path class="tl-l tl-l--fine" d="M532 392L598 454M598 392L532 454"/>
				<text class="tl-tag" x="565" y="427" text-anchor="middle">REF</text>
				<rect class="tl-f tl-l" x="530" y="454" width="60" height="230"/>
				<rect class="tl-f tl-l" x="538" y="522" width="44" height="36" rx="5"/>
				<rect class="tl-f tl-l" x="538" y="562" width="44" height="36" rx="5"/>
				<circle class="tl-l" cx="560" cy="540" r="3"/><circle class="tl-l" cx="560" cy="580" r="3"/>
				<path class="tl-l tl-l--dash" d="M534 606H586V664H534Z"/>
				<text class="tl-tag" x="560" y="639" text-anchor="middle">DW</text>
				<rect class="tl-f tl-l" x="740" y="390" width="60" height="212"/>
				<rect class="tl-f tl-l" x="744" y="430" width="52" height="82"/>
				<g class="tl-l">
					<circle cx="757" cy="450" r="10"/><circle cx="783" cy="450" r="10"/><circle cx="757" cy="490" r="12"/><circle cx="783" cy="490" r="9"/>
					<circle cx="757" cy="450" r="4"/><circle cx="783" cy="450" r="4"/><circle cx="757" cy="490" r="5"/><circle cx="783" cy="490" r="3.5"/>
				</g>
				<path class="tl-l tl-l--dash tl-l--blue" d="M736 424H800V518H736ZM600 392H740M590 456V684"/>
				<rect class="tl-f tl-l" x="752" y="540" width="38" height="44" rx="4"/>
				<text class="tl-tag" x="771" y="566" text-anchor="middle">MW</text>
				<text class="tl-room" x="665" y="420" text-anchor="middle">KITCHEN</text>
				<text class="tl-dim" x="665" y="433" text-anchor="middle">9'-0" × 9'-10"</text>
				<!-- Front door: closed until 6:15 pm -->
				<path class="tl-l tl-l--dash" d="M700 684A70 70 0 0 1 770 614"/>
				<g class="tl-door" id="tl-door-front"><rect class="tl-f tl-l tl-l--2" x="702" y="680" width="68" height="4"/></g>
				<text class="tl-tag" x="735" y="716" text-anchor="middle">ENTRY · 4TH FL</text>
			</g>

			<!-- Bath -->
			<g class="tl-fix tl-fix--bath">
				<rect class="tl-f tl-l" x="536" y="82" width="228" height="68"/>
				<rect class="tl-f tl-l" x="544" y="90" width="212" height="52" rx="22"/>
				<circle class="tl-l" cx="732" cy="116" r="4"/>
				<rect class="tl-f tl-l" x="536" y="168" width="50" height="68"/>
				<ellipse class="tl-f tl-l" cx="561" cy="202" rx="15" ry="22"/>
				<path class="tl-l tl-l--dash tl-l--blue" d="M532 166V238"/>
				<rect class="tl-f tl-l" x="768" y="202" width="28" height="50" rx="3"/>
				<ellipse class="tl-f tl-l" cx="746" cy="227" rx="22" ry="17"/>
				<ellipse class="tl-l tl-l--fine" cx="744" cy="227" rx="14" ry="10"/>
				<rect class="tl-l tl-l--fine" x="612" y="168" width="70" height="40" rx="3"/>
				<path class="tl-l tl-l--fine" d="M616 168V162M624 168V162M632 168V162M640 168V162M648 168V162M656 168V162M664 168V162M672 168V162M680 168V162"/>
				<!-- Bath door -->
				<path class="tl-l tl-l--dash" d="M670 300A70 70 0 0 0 600 230"/>
				<path class="tl-l tl-l--2" d="M600 300V232"/>
				<text class="tl-room" x="665" y="282" text-anchor="middle">BATH</text>
				<text class="tl-dim" x="665" y="295" text-anchor="middle">9'-0" × 7'-6"</text>
			</g>

			<!-- Hall -->
			<g class="tl-fix tl-fix--hall">
				<rect class="tl-l tl-l--fine" x="560" y="327" width="210" height="36"/>
				<path class="tl-l tl-l--fine" d="M556 331V359M774 331V359"/>
			</g>

			<!-- Living -->
			<g class="tl-fix tl-fix--living">
				<rect class="tl-f tl-l tl-l--fine" x="150" y="250" width="262" height="282"/>
				<rect class="tl-l tl-l--fine" x="160" y="260" width="242" height="262"/>
				<rect class="tl-f tl-l" x="130" y="78" width="262" height="30"/>
				<path class="tl-l tl-l--fine" d="M150 80V106M156 80V106M163 80V106M171 80V106M196 80V106M202 80V106M210 80V106M240 80V106M248 80V106M253 80V106M290 80V106M296 80V106M305 80V106M312 80V106M350 80V106M356 80V106M362 80V106"/>
				<rect class="tl-f tl-l" x="78" y="292" width="30" height="140"/>
				<path class="tl-l tl-l--2" d="M104 304V420"/>
				<g class="tl-l tl-l--fine">
					<rect x="78" y="164" width="14" height="92"/><path d="M78 172H92M78 180H92M78 188H92M78 196H92M78 204H92M78 212H92M78 220H92M78 228H92M78 236H92M78 244H92"/>
					<rect x="78" y="464" width="14" height="92"/><path d="M78 472H92M78 480H92M78 488H92M78 496H92M78 504H92M78 512H92M78 520H92M78 528H92M78 536H92M78 544H92"/>
				</g>
				<rect class="tl-f tl-l" x="436" y="250" width="78" height="270" rx="6"/>
				<path class="tl-l" d="M494 256V514M436 272H494M436 498H494M436 348H494M436 422H494"/>
				<rect class="tl-f tl-l" x="296" y="326" width="76" height="124" rx="10"/>
				<circle class="tl-l tl-l--fine" cx="334" cy="360" r="9"/>
				<rect class="tl-f tl-l" x="218" y="128" width="64" height="62" rx="10"/>
				<path class="tl-l" d="M218 140H282M226 128V190M274 128V190"/>
				<circle class="tl-f tl-l" cx="190" cy="610" r="42"/>
				<rect class="tl-f tl-l" x="176" y="548" width="28" height="12" rx="4"/>
				<rect class="tl-f tl-l" x="242" y="596" width="12" height="28" rx="4"/>
				<rect class="tl-f tl-l" x="176" y="660" width="28" height="12" rx="4"/>
				<circle class="tl-f tl-l" cx="470" cy="560" r="14"/><circle class="tl-l tl-l--fine" cx="470" cy="560" r="5"/>
				<g class="tl-l tl-l--fine">
					<circle cx="478" cy="122" r="24"/>
					<path d="M478 122L462 104M478 122L498 108M478 122L492 142M478 122L460 138M478 122L478 98"/>
				</g>
				<text class="tl-room" x="300" y="226" text-anchor="middle">LIVING</text>
				<text class="tl-dim" x="300" y="239" text-anchor="middle">14'-10" × 20'-3"</text>
			</g>

			<!-- Bedroom -->
			<g class="tl-fix tl-fix--bedroom">
				<rect class="tl-f tl-l tl-l--fine" x="862" y="246" width="216" height="128"/>
				<rect class="tl-f tl-l" x="842" y="80" width="34" height="38"/>
				<circle class="tl-l" cx="859" cy="99" r="10"/>
				<rect class="tl-f tl-l" x="1064" y="80" width="34" height="38"/>
				<circle class="tl-l" cx="1081" cy="99" r="10"/>
				<rect class="tl-f tl-l tl-l--2" x="880" y="78" width="180" height="222"/>
				<rect class="tl-f tl-l" x="960" y="640" width="150" height="42"/>
				<path class="tl-l tl-l--fine" d="M1010 640V682M1060 640V682M985 661H990M1035 661H1040M1085 661H1090"/>
				<rect class="tl-f tl-l" x="1040" y="468" width="52" height="52" rx="8"/>
				<path class="tl-l" d="M1040 480H1092"/>
				<g class="tl-l tl-l--fine">
					<rect x="1108" y="184" width="14" height="92"/><path d="M1108 192H1122M1108 200H1122M1108 208H1122M1108 216H1122M1108 224H1122M1108 232H1122M1108 240H1122M1108 248H1122M1108 256H1122M1108 264H1122"/>
				</g>
				<circle class="tl-f tl-l" cx="962" cy="562" r="20"/>
				<!-- Closet with sliding doors -->
				<rect class="tl-f tl-l" x="812" y="566" width="62" height="6"/>
				<rect class="tl-f tl-l" x="868" y="572" width="62" height="6"/>
				<path class="tl-l tl-l--dash tl-l--blue" d="M818 628H924"/>
				<path class="tl-l tl-l--fine" d="M830 614V642M842 614V642M852 614V642M866 614V642M884 614V642M896 614V642M910 614V642"/>
				<text class="tl-room" x="967" y="430" text-anchor="middle">BEDROOM</text>
				<text class="tl-dim" x="967" y="443" text-anchor="middle">10'-6" × 20'-3"</text>
				<!-- Bedroom door -->
				<path class="tl-l tl-l--dash" d="M810 305A70 70 0 0 1 880 375"/>
				<path class="tl-l tl-l--2" d="M810 375H878"/>
			</g>

			<!-- Window glazing lines -->
			<path class="tl-l tl-l--blue" d="M66 150V270M70 150V270M66 450V570M70 450V570M1130 170V290M1134 170V290M1130 440V560M1134 440V560M690 66H750M690 70H750"/>

			<!-- Grime: erased room by room through the scrub masks -->
			<g class="tl-grime-all">
				<g class="tl-grime" data-room="kitchen" mask="url(#tl-mask-kitchen)">
					<rect x="744" y="430" width="52" height="82" fill="url(#tl-p-xhatch)"/>
					<rect x="736" y="424" width="64" height="94" fill="none" class="tl-grime-line"/>
					<path fill="url(#tl-p-hatch)" d="M530 470h60v40h-60zM530 606h60v50h-60zM740 520h60v60h-60z"/>
					<path class="tl-smudge" d="M640 520c14-12 40-8 46 6s-10 30-30 28-30-22-16-34z"/>
					<path class="tl-smudge" d="M690 610c10-8 30-6 32 6s-12 20-26 18-16-16-6-24z"/>
					<path class="tl-smudge" d="M612 438c8-6 24-4 26 4s-6 16-18 14-14-12-8-18z"/>
					<g class="tl-crumbs"><circle cx="616" cy="470" r="2"/><circle cx="628" cy="482" r="1.6"/><circle cx="604" cy="490" r="1.8"/><circle cx="700" cy="560" r="1.6"/><circle cx="712" cy="548" r="2"/><circle cx="650" cy="640" r="1.8"/><circle cx="624" cy="660" r="1.4"/><circle cx="708" cy="470" r="1.6"/></g>
				</g>
				<g class="tl-grime" data-room="bath" mask="url(#tl-mask-bath)">
					<rect x="530" y="150" width="270" height="150" fill="url(#tl-p-grout)"/>
					<rect x="544" y="90" width="212" height="52" rx="22" fill="url(#tl-p-hatch)"/>
					<rect x="548" y="94" width="204" height="44" rx="20" fill="none" class="tl-grime-line"/>
					<path class="tl-smudge" d="M548 190c6-4 18-2 18 6s-8 12-14 10-8-12-4-16z"/>
					<ellipse cx="746" cy="227" rx="14" ry="10" fill="url(#tl-p-xhatch)"/>
				</g>
				<g class="tl-grime" data-room="living" mask="url(#tl-mask-living)">
					<rect x="130" y="78" width="262" height="30" fill="url(#tl-p-stipple)"/>
					<rect x="78" y="164" width="14" height="92" fill="url(#tl-p-hatch)"/>
					<rect x="78" y="464" width="14" height="92" fill="url(#tl-p-hatch)"/>
					<rect x="150" y="250" width="262" height="282" fill="url(#tl-p-stipple)"/>
					<rect x="436" y="250" width="78" height="270" fill="url(#tl-p-stipple)"/>
					<g class="tl-grime-line">
						<path d="M420 560c6-8 18-6 16 2s-14 8-14 0 10-10 14-2"/>
						<path d="M126 470c6-8 18-6 16 2s-14 8-14 0 10-10 14-2"/>
						<path d="M250 660c6-8 18-6 16 2s-14 8-14 0 10-10 14-2"/>
						<path d="M120 320c5-6 14-4 12 2s-10 6-10 0 8-8 10-2"/>
					</g>
					<path class="tl-smudge" d="M318 360c8-4 18 0 16 8s-14 8-18 2 0-8 2-10z"/>
				</g>
				<g class="tl-grime" data-room="bedroom" mask="url(#tl-mask-bedroom)">
					<!-- unmade bed -->
					<path class="tl-f tl-l" d="M886 128c30-14 60 6 90-4s54-10 78 4l2 168H884z"/>
					<path class="tl-l tl-l--fine" d="M900 150c24 10 40-6 66 4s40 20 70 4M896 196c30 16 52-10 84 4s38 10 66-6M904 246c28-10 48 12 80 0s34-6 52 6"/>
					<rect class="tl-f tl-l" x="894" y="86" width="70" height="34" rx="12" transform="rotate(-9 929 103)"/>
					<rect class="tl-f tl-l" x="982" y="92" width="68" height="32" rx="12" transform="rotate(14 1016 108)"/>
					<!-- clothes and dust -->
					<path class="tl-f tl-l" d="M902 470l20-12 14 8 16-6 10 16-14 6 4 22-26 4-6-20-16 2z"/>
					<path class="tl-f tl-l" d="M1000 520c8-4 16 0 22 6l-4 6c-6-4-12-6-18-4z"/>
					<rect x="960" y="640" width="150" height="42" fill="url(#tl-p-stipple)"/>
					<rect x="842" y="80" width="34" height="38" fill="url(#tl-p-stipple)"/>
					<rect x="1064" y="80" width="34" height="38" fill="url(#tl-p-stipple)"/>
					<g class="tl-grime-line">
						<path d="M840 520c6-8 18-6 16 2s-14 8-14 0 10-10 14-2"/>
						<path d="M1090 600c6-8 18-6 16 2s-14 8-14 0 10-10 14-2"/>
					</g>
					<g class="tl-crumbs"><circle cx="950" cy="552" r="3"/><circle cx="972" cy="570" r="2.4"/><circle cx="958" cy="574" r="2"/></g>
				</g>
			</g>

			<!-- Made bed: drawn in as the bedroom is cleaned -->
			<g class="tl-made" id="tl-made">
				<rect class="tl-f tl-l" x="884" y="128" width="172" height="168"/>
				<path class="tl-l" d="M884 150H1056M884 156H1056"/>
				<path class="tl-l tl-l--fine" d="M1056 296L1034 296L1056 272"/>
				<rect class="tl-f tl-l" x="894" y="88" width="74" height="34" rx="12"/>
				<rect class="tl-f tl-l" x="972" y="88" width="74" height="34" rx="12"/>
			</g>

			<!-- Keynotes in plan space: shown in the static (no-JS / reduced-motion) crops -->
			<g class="tl-keys-plan">
				<?php
				foreach ( $tl_states as $tl_state ) :
					foreach ( $tl_state['tasks'] as $tl_i => $tl_task ) :
						?>
						<g transform="translate(<?php echo esc_attr( $tl_task[1] . ' ' . $tl_task[2] ); ?>)">
							<circle r="9"/><text y="3.6" text-anchor="middle"><?php echo esc_html( $tl_i + 1 ); ?></text>
						</g>
						<?php
					endforeach;
				endforeach;
				?>
			</g>

			<!-- Drawing furniture: dimensions, north arrow, scale, title -->
			<g class="tl-sheet">
				<path class="tl-l tl-l--blue tl-l--fine" d="M60 40H1140M60 34V46M1140 34V46M525 34V46M805 34V46M40 60V700M34 60H46M34 700H46"/>
				<text class="tl-dim" x="292" y="34" text-anchor="middle">15'-6"</text>
				<text class="tl-dim" x="665" y="34" text-anchor="middle">9'-4"</text>
				<text class="tl-dim" x="972" y="34" text-anchor="middle">11'-2"</text>
				<text class="tl-dim" transform="translate(32 380) rotate(-90)" text-anchor="middle">21'-4"</text>
				<g class="tl-l tl-l--blue" transform="translate(1110 735)">
					<circle r="12"/><path d="M0 -12L5 6L0 2L-5 6Z" class="tl-sheet__north"/>
				</g>
				<text class="tl-tag" x="1110" y="760" text-anchor="middle">N</text>
				<g transform="translate(910 728)">
					<path class="tl-l tl-l--blue" d="M0 0H150M0 -5V5M30 -3V3M60 -3V3M90 -3V3M120 -3V3M150 -5V5"/>
					<rect class="tl-sheet__bar" x="0" y="-2" width="30" height="4"/><rect class="tl-sheet__bar" x="60" y="-2" width="30" height="4"/><rect class="tl-sheet__bar" x="120" y="-2" width="30" height="4"/>
					<text class="tl-tag" x="0" y="18" text-anchor="middle">0</text>
					<text class="tl-tag" x="150" y="18" text-anchor="middle">5 FT</text>
				</g>
				<text class="tl-title-block" x="60" y="732">A-1 · APT 4R · CLEANING PLAN</text>
				<text class="tl-tag" x="60" y="748"><?php esc_html_e( 'ILLUSTRATION OF A SAMPLE VISIT · FICTIONAL APARTMENT', 'tagalinis' ); ?></text>
			</g>

			<!-- Static walls (no-JS and reduced motion); the live view draws extruded walls instead -->
			<g class="tl-walls-static">
				<?php foreach ( $tl_walls as $tl_w ) : ?>
					<rect class="<?php echo esc_attr( isset( $tl_w[5] ) ? 'is-' . $tl_w[5] : 'is-wall' ); ?>" x="<?php echo esc_attr( $tl_w[0] ); ?>" y="<?php echo esc_attr( $tl_w[1] ); ?>" width="<?php echo esc_attr( $tl_w[2] ); ?>" height="<?php echo esc_attr( $tl_w[3] ); ?>"/>
				<?php endforeach; ?>
			</g>
		</g>

		<!-- People, seen from above: Ana and Ramon (crew, illustration), and you -->
		<g class="tl-people">
			<!-- Drawn facing up (-y); story.js turns them toward where they walk. -->
			<g class="tl-person tl-person--crew" id="tl-ana" transform="translate(690 640)">
				<ellipse class="tl-person__shadow" cx="3" cy="4" rx="19" ry="13"/>
				<path class="tl-person__tool" d="M14 -4V-34"/>
				<rect class="tl-person__mop" x="4" y="-41" width="20" height="7" rx="2"/>
				<ellipse class="tl-person__arm" cx="-14" cy="-4" rx="4.2" ry="8"/>
				<ellipse class="tl-person__arm" cx="13" cy="-7" rx="4.2" ry="8" transform="rotate(-12 13 -7)"/>
				<path class="tl-person__body" d="M-17 1C-17-7-10-10 0-10S17-7 17 1 10 10 0 10-17 9-17 1Z"/>
				<path class="tl-person__seam" d="M-9 -7Q0 -3 9 -7"/>
				<circle class="tl-person__head" cy="-1" r="7.5"/>
				<circle class="tl-person__head" cy="7" r="3"/>
			</g>
			<g class="tl-person tl-person--crew" id="tl-ramon" transform="translate(735 646)">
				<ellipse class="tl-person__shadow" cx="3" cy="4" rx="19" ry="13"/>
				<rect class="tl-person__kit" x="-33" y="-8" width="15" height="12" rx="2"/>
				<path class="tl-person__handle" d="M-29 -2H-22"/>
				<ellipse class="tl-person__arm" cx="-15" cy="-2" rx="4.2" ry="8" transform="rotate(14 -15 -2)"/>
				<ellipse class="tl-person__arm" cx="14" cy="-4" rx="4.2" ry="8"/>
				<path class="tl-person__body" d="M-17 1C-17-7-10-10 0-10S17-7 17 1 10 10 0 10-17 9-17 1Z"/>
				<path class="tl-person__seam" d="M-9 -7Q0 -3 9 -7"/>
				<circle class="tl-person__head" cy="-1" r="7.5"/>
				<path class="tl-person__cap" d="M-7 -6Q0 -16 7 -6Z"/>
			</g>
			<g class="tl-person tl-person--you" id="tl-you" transform="translate(735 780)">
				<ellipse class="tl-person__shadow" cx="3" cy="4" rx="19" ry="13"/>
				<ellipse class="tl-person__arm" cx="-14" cy="-3" rx="4.2" ry="8"/>
				<ellipse class="tl-person__arm" cx="14" cy="-3" rx="4.2" ry="8"/>
				<path class="tl-person__body" d="M-17 1C-17-7-10-10 0-10S17-7 17 1 10 10 0 10-17 9-17 1Z"/>
				<rect class="tl-person__kit" x="11" y="-4" width="11" height="15" rx="2.5"/>
				<path class="tl-person__handle" d="M12 -3L6 -9"/>
				<circle class="tl-person__head" cy="-1" r="7.5"/>
			</g>
		</g>
	</g>

	<g class="tl-walls-live" aria-hidden="true"></g>

	<!-- Screen-space overlay: keynotes and name tags stay upright and the same size at any zoom -->
	<g class="tl-overlay" aria-hidden="true">
		<?php foreach ( $tl_states as $tl_index => $tl_state ) : ?>
			<g class="tl-notes" data-step="<?php echo esc_attr( $tl_index ); ?>">
				<?php foreach ( $tl_state['tasks'] as $tl_i => $tl_task ) : ?>
					<g class="tl-note" data-x="<?php echo esc_attr( $tl_task[1] ); ?>" data-y="<?php echo esc_attr( $tl_task[2] ); ?>" data-key="<?php echo esc_attr( $tl_state['id'] . '-' . ( $tl_i + 1 ) ); ?>">
						<g class="tl-note__i"><circle r="12"/><text y="4.5" text-anchor="middle"><?php echo esc_html( $tl_i + 1 ); ?></text></g>
					</g>
				<?php endforeach; ?>
			</g>
		<?php endforeach; ?>
		<g class="tl-label tl-label--keys" data-x="735" data-y="700">
			<g class="tl-label__i">
				<path class="tl-label__leader" d="M0 0V34"/>
				<g transform="translate(0 34)">
					<rect x="-166" y="0" width="172" height="26" rx="13"/>
					<path class="tl-label__key" d="M-152 13a5 5 0 1 0 10 0a5 5 0 1 0-10 0M-142 13H-130M-134 13V17M-130 13V17"/>
					<text x="-120" y="17.5"><?php esc_html_e( 'Keys signed out', 'tagalinis' ); ?></text>
				</g>
			</g>
		</g>
		<g class="tl-label tl-label--name" data-follow="ana"><g class="tl-label__i"><text x="27" y="-16">ANA</text></g></g>
		<g class="tl-label tl-label--name" data-follow="ramon"><g class="tl-label__i"><text x="27" y="-16">RAMON</text></g></g>
		<g class="tl-label tl-label--name tl-label--you" data-follow="you"><g class="tl-label__i"><text x="20" y="-14"><?php esc_html_e( 'YOU, 6:15 PM', 'tagalinis' ); ?></text></g></g>
	</g>
</svg>
