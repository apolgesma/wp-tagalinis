<?php
/**
 * 09 — Why us: a room-by-room band of plan sheets, then a spec sheet of real figures.
 *
 * The sheets reuse the story's plan (<use href="#tl-plan">) with the grime off.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_states = tagalinis_story_states();
$tl_rooms  = array_slice( $tl_states, 1, 4 );

$tl_specs = array(
	array( '2', __( 'people on every visit', 'tagalinis' ), __( 'One takes the kitchen and living room, the other the bath and bedroom. Nobody rushes a room to make the next appointment.', 'tagalinis' ) ),
	array( '38', __( 'points on the checklist', 'tagalinis' ), __( 'The same list in the same order every time, signed off room by room and sent to you before we leave. The visit at the top of this page shows 17 of them.', 'tagalinis' ) ),
	array( '24 h', __( 'to ask for a re-clean', 'tagalinis' ), __( 'If a room is not right, tell us the same day or the next. We come back for that room at no charge.', 'tagalinis' ) ),
	array( '$0', __( 'for key handling', 'tagalinis' ), __( 'Doorman, lockbox or a sealed, numbered envelope kept at the studio. Logged each time it leaves.', 'tagalinis' ) ),
	array( '1', __( 'fixed price, agreed before', 'tagalinis' ), __( 'Size, bathrooms, type and how often. If the apartment matches, the price does not move on the day.', 'tagalinis' ) ),
);
?>
<section class="tl-why" id="why" aria-labelledby="tl-why-title">
	<div class="tl-why__head">
		<p class="tl-secnum">09</p>
		<h2 class="tl-why__title" id="tl-why-title"><?php esc_html_e( 'A plan for every room, followed every time.', 'tagalinis' ); ?></h2>
	</div>

	<div class="tl-band" tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Room sheets from a sample visit', 'tagalinis' ); ?>">
		<ol class="tl-band__list">
			<?php foreach ( $tl_rooms as $tl_i => $tl_room ) : ?>
				<?php $tl_c = $tl_room['crop']; ?>
				<li class="tl-band__sheet">
					<svg viewBox="<?php echo esc_attr( implode( ' ', $tl_c ) ); ?>" width="<?php echo esc_attr( $tl_c[2] ); ?>" height="<?php echo esc_attr( $tl_c[3] ); ?>" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: room */ __( 'Plan drawing: %s', 'tagalinis' ), $tl_room['rail'] ) ); ?>" focusable="false"><use href="#tl-plan"/></svg>
					<p class="tl-band__label"><span>A-<?php echo esc_html( 101 + $tl_i ); ?></span> <?php echo esc_html( $tl_room['rail'] ); ?> <em><?php echo esc_html( sprintf( /* translators: %d: number of checklist items */ _n( '%d check', '%d checks', count( $tl_room['tasks'] ), 'tagalinis' ), count( $tl_room['tasks'] ) ) ); ?></em></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<p class="tl-band__cap"><?php esc_html_e( 'Illustration · sheets from the sample visit to Apt 4R above', 'tagalinis' ); ?></p>
	</div>

	<dl class="tl-spec">
		<?php foreach ( $tl_specs as $tl_spec ) : ?>
			<div class="tl-spec__row" data-reveal>
				<dt><span class="tl-spec__fig"><?php echo esc_html( $tl_spec[0] ); ?></span> <span class="tl-spec__what"><?php echo esc_html( $tl_spec[1] ); ?></span></dt>
				<dd><?php echo esc_html( $tl_spec[2] ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
	<p class="tl-why__fine"><?php tagalinis_sample_tag( __( 'Sample policies', 'tagalinis' ) ); ?> <?php esc_html_e( 'A fictional business: these are the promises it would make, not a record of real visits.', 'tagalinis' ); ?></p>
</section>
