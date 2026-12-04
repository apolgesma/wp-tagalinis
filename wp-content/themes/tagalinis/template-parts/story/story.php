<?php
/**
 * Signature scroll story (the homepage hero): one visit to Apt 4R, room by room.
 *
 * Without JS, or with reduced motion, this renders as a static sequence: the plan,
 * then each step with its own crop of the drawing. story.js upgrades it to a pinned,
 * scrubbed scene when motion is allowed.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_states = tagalinis_story_states();
$tl_count  = count( $tl_states );
$tl_tasks  = 0;
foreach ( $tl_states as $tl_state ) {
	$tl_tasks += count( $tl_state['tasks'] );
}
$tl_shades = array( '#EFEBE2', '#DCD3C2', '#C3B69C', '#A69574', '#7F6E50' );
?>
<section class="tl-story" id="story" aria-labelledby="tl-step-arrival-title" data-steps="<?php echo esc_attr( $tl_count ); ?>">
	<a class="tl-story__skip" href="#after-story"><?php esc_html_e( 'Skip the visit story', 'tagalinis' ); ?></a>

	<div class="tl-stage">
		<div class="tl-window" aria-hidden="true"></div>
		<div class="tl-frame" aria-hidden="true"></div>
		<div class="tl-sheetbg" aria-hidden="true"></div>

		<div class="tl-visual">
			<?php get_template_part( 'template-parts/story/plan' ); ?>
		</div>

		<div class="tl-copy">
			<?php
			foreach ( $tl_states as $tl_index => $tl_state ) :
				$tl_heading = 0 === $tl_index ? 'h1' : 'h2';
				$tl_num     = sprintf( '%02d', $tl_index );
				?>
				<article class="tl-step tl-step--<?php echo esc_attr( $tl_state['id'] ); ?><?php echo $tl_state['tasks'] ? ' tl-step--room' : ''; ?>" id="tl-step-<?php echo esc_attr( $tl_state['id'] ); ?>" data-step="<?php echo esc_attr( $tl_index ); ?>" aria-labelledby="tl-step-<?php echo esc_attr( $tl_state['id'] ); ?>-title">
					<p class="tl-step__meta">
						<span class="tl-step__num"><?php echo esc_html( $tl_num ); ?></span>
						<span class="tl-step__room"><?php echo esc_html( $tl_state['rail'] ); ?></span>
						<time class="tl-step__time"><?php echo esc_html( $tl_state['time'] ); ?></time>
					</p>
					<<?php echo $tl_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed h1/h2. ?> class="tl-step__title" id="tl-step-<?php echo esc_attr( $tl_state['id'] ); ?>-title"><?php echo tagalinis_split_words( $tl_state['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></<?php echo $tl_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<p class="tl-step__body"><?php echo esc_html( $tl_state['body'] ); ?></p>

					<?php
					$tl_layout = isset( $tl_state['layout'] ) ? $tl_state['layout'] : 'list';

					// Bath: the shade card leads; the tasks follow as a compact grid.
					if ( ! empty( $tl_state['shade'] ) ) :
						?>
						<figure class="tl-shade" style="--tl-from:<?php echo esc_attr( $tl_state['shade'][0] ); ?>;--tl-to:<?php echo esc_attr( $tl_state['shade'][1] ); ?>">
							<p class="tl-shade__head"><?php esc_html_e( 'Grout shade card', 'tagalinis' ); ?></p>
							<ol class="tl-shade__chips">
								<?php foreach ( $tl_shades as $tl_s => $tl_color ) : ?>
									<li class="tl-shade__chip" style="--tl-chip:<?php echo esc_attr( $tl_color ); ?>"><span><?php echo esc_html( $tl_s + 1 ); ?></span></li>
								<?php endforeach; ?>
							</ol>
							<span class="tl-shade__mark tl-shade__mark--before"><?php echo esc_html( sprintf( /* translators: %d: shade number */ __( 'Before %d', 'tagalinis' ), $tl_state['shade'][0] ) ); ?></span>
							<span class="tl-shade__mark tl-shade__mark--after"><?php echo esc_html( sprintf( /* translators: %d: shade number */ __( 'After %d', 'tagalinis' ), $tl_state['shade'][1] ) ); ?></span>
							<figcaption><?php esc_html_e( '1 is new grout, 5 has never been cleaned. Sample reading.', 'tagalinis' ); ?></figcaption>
						</figure>
					<?php endif; ?>

					<?php if ( ! empty( $tl_state['note'] ) ) : ?>
						<figure class="tl-notecard">
							<figcaption class="tl-notecard__head"><?php esc_html_e( 'Note left by 4R', 'tagalinis' ); ?> <span><?php esc_html_e( 'sample', 'tagalinis' ); ?></span></figcaption>
							<blockquote class="tl-notecard__text"><p><?php echo esc_html( $tl_state['note'] ); ?></p></blockquote>
						</figure>
					<?php endif; ?>

					<?php if ( $tl_state['tasks'] ) : ?>
						<ol class="tl-tasks tl-tasks--<?php echo esc_attr( $tl_layout ); ?>">
							<?php foreach ( $tl_state['tasks'] as $tl_i => $tl_task ) : ?>
								<li class="tl-task" data-key="<?php echo esc_attr( $tl_state['id'] . '-' . ( $tl_i + 1 ) ); ?>">
									<?php if ( isset( $tl_task[3] ) ) : ?>
										<span class="tl-task__h"><span class="screen-reader-text"><?php esc_html_e( 'Height:', 'tagalinis' ); ?> </span><?php echo esc_html( $tl_task[3] ); ?></span>
									<?php endif; ?>
									<span class="tl-task__key" aria-hidden="true"><?php echo esc_html( $tl_i + 1 ); ?></span>
									<span class="tl-task__text"><?php echo esc_html( $tl_task[0] ); ?></span>
									<svg class="tl-task__tick" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M2.5 8.5l3.5 3.5 7.5-8"/></svg>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>

					<?php if ( 0 === $tl_index ) : ?>
						<div class="tl-step__actions">
							<a class="tl-btn tl-btn--accent" href="#quote"><?php esc_html_e( 'Get a fixed quote', 'tagalinis' ); ?></a>
							<a class="tl-link" href="#tl-step-kitchen" data-tl-goto="1"><?php esc_html_e( 'Walk through a visit', 'tagalinis' ); ?> <span aria-hidden="true">↓</span></a>
						</div>
						<p class="tl-step__fine"><?php esc_html_e( 'Insured · Background-checked crew · Price fixed before we arrive', 'tagalinis' ); ?></p>
					<?php endif; ?>

					<?php if ( $tl_count - 1 === $tl_index ) : ?>
						<dl class="tl-sum">
							<div><dt><?php esc_html_e( 'Rooms', 'tagalinis' ); ?></dt><dd><?php echo esc_html( $tl_count - 2 ); ?></dd></div>
							<div><dt><?php esc_html_e( 'Tasks checked', 'tagalinis' ); ?></dt><dd><?php echo esc_html( $tl_tasks ); ?></dd></div>
							<div><dt><?php esc_html_e( 'On site', 'tagalinis' ); ?></dt><dd><?php esc_html_e( '4 h', 'tagalinis' ); ?></dd></div>
						</dl>
						<div class="tl-step__actions">
							<a class="tl-btn tl-btn--accent" href="#quote"><?php esc_html_e( 'Price my apartment', 'tagalinis' ); ?></a>
						</div>
						<p class="tl-step__fine"><?php esc_html_e( 'Sample visit. The apartment, crew and times are illustrations.', 'tagalinis' ); ?></p>
					<?php endif; ?>

					<?php if ( 0 !== $tl_index ) : ?>
						<?php
						$tl_c    = $tl_state['crop'];
						$tl_last = $tl_count - 1 === $tl_index;
						?>
						<figure class="tl-crop<?php echo $tl_last ? ' tl-crop--after' : ''; ?>">
							<svg viewBox="<?php echo esc_attr( implode( ' ', $tl_c ) ); ?>" width="<?php echo esc_attr( $tl_c[2] ); ?>" height="<?php echo esc_attr( $tl_c[3] ); ?>" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: room name */ __( 'Plan drawing: %s, cleaned', 'tagalinis' ), $tl_state['rail'] ) ); ?>" focusable="false"><use href="#tl-plan"/></svg>
							<figcaption><?php echo esc_html( sprintf( /* translators: %s: room name */ __( 'Illustration · %s, Apt 4R (sample)', 'tagalinis' ), $tl_state['rail'] ) ); ?></figcaption>
						</figure>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<nav class="tl-rail" aria-label="<?php esc_attr_e( 'Steps of the visit', 'tagalinis' ); ?>">
			<p class="tl-rail__now" aria-hidden="true">
				<span class="tl-rail__now-num">00</span>
				<span class="tl-rail__now-name"><?php echo esc_html( $tl_states[0]['rail'] ); ?></span>
				<span class="tl-rail__now-time"><?php echo esc_html( $tl_states[0]['time'] ); ?></span>
			</p>
			<ol class="tl-rail__list">
				<?php foreach ( $tl_states as $tl_index => $tl_state ) : ?>
					<li>
						<a class="tl-rail__link" href="#tl-step-<?php echo esc_attr( $tl_state['id'] ); ?>" data-tl-goto="<?php echo esc_attr( $tl_index ); ?>"<?php echo 0 === $tl_index ? ' aria-current="step"' : ''; ?>>
							<span class="tl-rail__num"><?php echo esc_html( sprintf( '%02d', $tl_index ) ); ?></span>
							<span class="tl-rail__name"><?php echo esc_html( $tl_state['rail'] ); ?></span>
							<span class="tl-rail__time"><?php echo esc_html( $tl_state['time'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>
			<span class="tl-rail__track" aria-hidden="true"><span class="tl-rail__fill"></span></span>
		</nav>

		<p class="tl-stage__label"><?php esc_html_e( 'Sheet A-1 · Illustration of a sample visit', 'tagalinis' ); ?></p>
	</div>

	<script type="application/json" id="tl-story-data"><?php echo wp_json_encode( tagalinis_story_js_data() ); ?></script>
</section>
<div id="after-story" tabindex="-1"></div>
