<?php
/**
 * 14 — Book: the request form, contact details and a schematic coverage map.
 *
 * In WordPress the form posts to admin-post.php (see inc/form.php) and works without
 * JavaScript. In the static preview it sends nothing and says so.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;

$tl_biz    = tagalinis_business();
$tl_tel    = preg_replace( '/[^0-9+]/', '', '+1' . $tl_biz['phone'] );
$tl_opt    = tagalinis_form_options();
$tl_state  = tagalinis_request_state();
$tl_err    = $tl_state['errors'];
$tl_val    = wp_parse_args(
	$tl_state['values'],
	array(
		'name'   => '',
		'email'  => '',
		'phone'  => '',
		'zip'    => '',
		'type'   => '',
		'date'   => '',
		'size'   => '',
		'baths'  => '',
		'freq'   => '',
		'days'   => array(),
		'addons' => array(),
		'access' => '',
		'notes'  => '',
		'quote'  => '',
	)
);
$tl_static = tagalinis_is_static();
$tl_more   = (bool) array_filter( array( $tl_val['size'], $tl_val['baths'], $tl_val['freq'], $tl_val['days'], $tl_val['addons'], $tl_val['access'], $tl_val['notes'] ) ) || isset( $tl_err['notes'] );

$tl_labels = array(
	'name'  => __( 'Your name', 'tagalinis' ),
	'email' => __( 'Email', 'tagalinis' ),
	'phone' => __( 'Mobile', 'tagalinis' ),
	'zip'   => __( 'ZIP code of the apartment', 'tagalinis' ),
	'type'  => __( 'Type of clean', 'tagalinis' ),
	'date'  => __( 'Preferred date', 'tagalinis' ),
	'notes' => __( 'Anything we should know', 'tagalinis' ),
);

/**
 * Error attributes for a field.
 *
 * @param string $key  Field key.
 * @param array  $errs Errors.
 * @param string $hint Extra describedby id.
 */
$tl_aria = function ( $key, $errs, $hint = '' ) {
	$ids = trim( $hint . ' tl-e-' . $key );
	echo ' aria-describedby="' . esc_attr( $ids ) . '"';
	if ( isset( $errs[ $key ] ) ) {
		echo ' aria-invalid="true"';
	}
};
$tl_msg  = function ( $key, $errs ) {
	printf( '<p class="tl-field__err" id="tl-e-%1$s"%2$s>%3$s</p>', esc_attr( $key ), isset( $errs[ $key ] ) ? '' : ' hidden', isset( $errs[ $key ] ) ? esc_html( $errs[ $key ] ) : '' );
};
?>
<section class="tl-book" id="book" aria-labelledby="tl-book-title">
	<div class="tl-book__head">
		<p class="tl-secnum">14</p>
		<h2 class="tl-book__title" id="tl-book-title"><?php esc_html_e( 'Book a clean.', 'tagalinis' ); ?></h2>
		<p class="tl-book__lede"><?php esc_html_e( 'Send a request and we text you within two working hours to confirm the day, the price and how we get in.', 'tagalinis' ); ?></p>
	</div>

	<div class="tl-book__grid">
		<div class="tl-book__formwrap">
			<?php if ( 'sent' === $tl_state['status'] ) : ?>
				<div class="tl-form-done" role="status" tabindex="-1" data-tl-done>
					<p class="tl-form-done__title"><?php esc_html_e( 'Request received.', 'tagalinis' ); ?></p>
					<p><?php esc_html_e( 'We will text you within two working hours. Nothing is booked until you confirm.', 'tagalinis' ); ?></p>
				</div>
			<?php endif; ?>
			<?php if ( 'failed' === $tl_state['status'] ) : ?>
				<div class="tl-form-alert" role="alert">
					<p><?php echo esc_html( sprintf( /* translators: %s: phone number */ __( 'Your request could not be sent just now. Your details are still below: try again, or call %s.', 'tagalinis' ), $tl_biz['phone'] ) ); ?></p>
				</div>
			<?php endif; ?>

			<form class="tl-form" id="tl-form" method="post" action="<?php echo esc_url( $tl_static ? '#book' : admin_url( 'admin-post.php' ) ); ?>" data-tl-form<?php echo $tl_static ? ' data-demo' : ''; ?>>
				<?php if ( $tl_static ) : ?>
					<p class="tl-form__demo"><?php esc_html_e( 'Static preview: this form checks your entries but nothing is sent or stored.', 'tagalinis' ); ?></p>
				<?php else : ?>
					<input type="hidden" name="action" value="tagalinis_request">
					<?php wp_nonce_field( 'tagalinis_request', '_tl_nonce' ); ?>
				<?php endif; ?>

				<div class="tl-form__summary" data-tl-summary tabindex="-1" role="alert"<?php echo $tl_err ? '' : ' hidden'; ?>>
					<?php if ( $tl_err ) : ?>
						<p class="tl-form__summary-title"><?php echo esc_html( tagalinis_form_messages()['summary'] ); ?></p>
						<ul>
							<?php foreach ( $tl_err as $tl_k => $tl_e ) : ?>
								<li><?php if ( isset( $tl_labels[ $tl_k ] ) ) : ?><a href="#tl-f-<?php echo esc_attr( $tl_k ); ?>"><?php echo esc_html( $tl_e ); ?></a><?php else : ?><?php echo esc_html( $tl_e ); ?><?php endif; ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<p class="tl-form__req"><?php esc_html_e( 'Fields marked * are required.', 'tagalinis' ); ?></p>

				<div class="tl-form__row">
					<div class="tl-field">
						<label for="tl-f-name"><?php echo esc_html( $tl_labels['name'] ); ?> <span aria-hidden="true">*</span></label>
						<input id="tl-f-name" name="tl_name" type="text" autocomplete="name" required minlength="2" maxlength="80" value="<?php echo esc_attr( $tl_val['name'] ); ?>"<?php $tl_aria( 'name', $tl_err ); ?>>
						<?php $tl_msg( 'name', $tl_err ); ?>
					</div>
					<div class="tl-field">
						<label for="tl-f-email"><?php echo esc_html( $tl_labels['email'] ); ?> <span aria-hidden="true">*</span></label>
						<input id="tl-f-email" name="tl_email" type="email" autocomplete="email" required maxlength="120" value="<?php echo esc_attr( $tl_val['email'] ); ?>"<?php $tl_aria( 'email', $tl_err ); ?>>
						<?php $tl_msg( 'email', $tl_err ); ?>
					</div>
				</div>
				<div class="tl-form__row">
					<div class="tl-field">
						<label for="tl-f-phone"><?php echo esc_html( $tl_labels['phone'] ); ?> <span class="tl-field__opt"><?php esc_html_e( 'optional, for the confirmation text', 'tagalinis' ); ?></span></label>
						<input id="tl-f-phone" name="tl_phone" type="tel" autocomplete="tel-national" inputmode="tel" maxlength="20" value="<?php echo esc_attr( $tl_val['phone'] ); ?>"<?php $tl_aria( 'phone', $tl_err ); ?>>
						<?php $tl_msg( 'phone', $tl_err ); ?>
					</div>
					<div class="tl-field tl-field--short">
						<label for="tl-f-zip"><?php echo esc_html( $tl_labels['zip'] ); ?> <span aria-hidden="true">*</span></label>
						<input id="tl-f-zip" name="tl_zip" type="text" autocomplete="postal-code" inputmode="numeric" required pattern="[0-9]{5}" maxlength="5" value="<?php echo esc_attr( $tl_val['zip'] ); ?>"<?php $tl_aria( 'zip', $tl_err, 'tl-h-zip' ); ?>>
						<p class="tl-field__hint" id="tl-h-zip"><?php esc_html_e( 'We cover Manhattan below 110th, western Queens and north Brooklyn.', 'tagalinis' ); ?></p>
						<?php $tl_msg( 'zip', $tl_err ); ?>
					</div>
				</div>

				<fieldset class="tl-field tl-field--set" id="tl-f-type" tabindex="-1"<?php $tl_aria( 'type', $tl_err ); ?>>
					<legend><?php echo esc_html( $tl_labels['type'] ); ?> <span aria-hidden="true">*</span></legend>
					<div class="tl-pills">
						<?php foreach ( $tl_opt['type'] as $tl_k => $tl_l ) : ?>
							<label class="tl-pill"><input type="radio" name="tl_type" value="<?php echo esc_attr( $tl_k ); ?>" required<?php checked( $tl_val['type'], $tl_k ); ?>><span><?php echo esc_html( $tl_l ); ?></span></label>
						<?php endforeach; ?>
					</div>
					<?php $tl_msg( 'type', $tl_err ); ?>
				</fieldset>

				<div class="tl-form__row">
					<div class="tl-field tl-field--short">
						<label for="tl-f-date"><?php echo esc_html( $tl_labels['date'] ); ?> <span class="tl-field__opt"><?php esc_html_e( 'optional', 'tagalinis' ); ?></span></label>
						<input id="tl-f-date" name="tl_date" type="date" value="<?php echo esc_attr( $tl_val['date'] ); ?>" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>"<?php $tl_aria( 'date', $tl_err ); ?>>
						<?php $tl_msg( 'date', $tl_err ); ?>
					</div>
					<div class="tl-field tl-quotefield" data-tl-quotefield<?php echo $tl_val['quote'] ? '' : ' hidden'; ?>>
						<p class="tl-quotefield__label"><?php esc_html_e( 'Your quote', 'tagalinis' ); ?></p>
						<p class="tl-quotefield__value" data-tl-quotetext><?php echo esc_html( $tl_val['quote'] ); ?></p>
						<input type="hidden" name="tl_quote" value="<?php echo esc_attr( $tl_val['quote'] ); ?>" data-tl-quoteinput>
					</div>
				</div>

				<details class="tl-more"<?php echo $tl_more ? ' open' : ''; ?>>
					<summary><?php esc_html_e( 'More about your home', 'tagalinis' ); ?> <span class="tl-field__opt"><?php esc_html_e( 'optional, saves a phone call', 'tagalinis' ); ?></span></summary>
					<div class="tl-more__body">
						<div class="tl-form__row tl-form__row--3">
							<div class="tl-field">
								<label for="tl-f-size"><?php esc_html_e( 'Size', 'tagalinis' ); ?></label>
								<select id="tl-f-size" name="tl_size">
									<option value=""><?php esc_html_e( 'Choose', 'tagalinis' ); ?></option>
									<?php foreach ( $tl_opt['size'] as $tl_k => $tl_l ) : ?>
										<option value="<?php echo esc_attr( $tl_k ); ?>"<?php selected( $tl_val['size'], $tl_k ); ?>><?php echo esc_html( $tl_l ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="tl-field">
								<label for="tl-f-baths"><?php esc_html_e( 'Bathrooms', 'tagalinis' ); ?></label>
								<select id="tl-f-baths" name="tl_baths">
									<option value=""><?php esc_html_e( 'Choose', 'tagalinis' ); ?></option>
									<?php foreach ( array( '1', '2', '3' ) as $tl_b ) : ?>
										<option value="<?php echo esc_attr( $tl_b ); ?>"<?php selected( $tl_val['baths'], $tl_b ); ?>><?php echo esc_html( $tl_b ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="tl-field">
								<label for="tl-f-freq"><?php esc_html_e( 'How often', 'tagalinis' ); ?></label>
								<select id="tl-f-freq" name="tl_freq">
									<option value=""><?php esc_html_e( 'Choose', 'tagalinis' ); ?></option>
									<?php foreach ( $tl_opt['freq'] as $tl_k => $tl_l ) : ?>
										<option value="<?php echo esc_attr( $tl_k ); ?>"<?php selected( $tl_val['freq'], $tl_k ); ?>><?php echo esc_html( $tl_l ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<fieldset class="tl-field tl-field--set">
							<legend><?php esc_html_e( 'Days that usually work', 'tagalinis' ); ?></legend>
							<div class="tl-scrollrow">
								<div class="tl-pills tl-pills--days">
									<?php foreach ( $tl_opt['days'] as $tl_k => $tl_l ) : ?>
										<label class="tl-pill"><input type="checkbox" name="tl_days[]" value="<?php echo esc_attr( $tl_k ); ?>"<?php checked( in_array( $tl_k, (array) $tl_val['days'], true ) ); ?>><span><?php echo esc_html( $tl_l ); ?></span></label>
									<?php endforeach; ?>
								</div>
							</div>
						</fieldset>

						<fieldset class="tl-field tl-field--set">
							<legend><?php esc_html_e( 'Add-ons', 'tagalinis' ); ?></legend>
							<div class="tl-pills">
								<?php foreach ( $tl_opt['addons'] as $tl_k => $tl_l ) : ?>
									<label class="tl-pill"><input type="checkbox" name="tl_addons[]" value="<?php echo esc_attr( $tl_k ); ?>"<?php checked( in_array( $tl_k, (array) $tl_val['addons'], true ) ); ?>><span><?php echo esc_html( $tl_l ); ?></span></label>
								<?php endforeach; ?>
							</div>
						</fieldset>

						<fieldset class="tl-field tl-field--set">
							<legend><?php esc_html_e( 'How do we get in?', 'tagalinis' ); ?></legend>
							<div class="tl-pills">
								<?php foreach ( $tl_opt['access'] as $tl_k => $tl_l ) : ?>
									<label class="tl-pill"><input type="radio" name="tl_access" value="<?php echo esc_attr( $tl_k ); ?>"<?php checked( $tl_val['access'], $tl_k ); ?>><span><?php echo esc_html( $tl_l ); ?></span></label>
								<?php endforeach; ?>
							</div>
						</fieldset>

						<div class="tl-field">
							<label for="tl-f-notes"><?php echo esc_html( $tl_labels['notes'] ); ?></label>
							<textarea id="tl-f-notes" name="tl_notes" rows="4" maxlength="600"<?php $tl_aria( 'notes', $tl_err, 'tl-h-notes' ); ?>><?php echo esc_textarea( $tl_val['notes'] ); ?></textarea>
							<p class="tl-field__hint" id="tl-h-notes"><?php esc_html_e( 'Pets, allergies, the walk-up, the radiator that drips. Up to 600 characters.', 'tagalinis' ); ?></p>
							<?php $tl_msg( 'notes', $tl_err ); ?>
						</div>
					</div>
				</details>

				<div class="tl-hp" aria-hidden="true">
					<label for="tl-f-company"><?php esc_html_e( 'Company (leave empty)', 'tagalinis' ); ?></label>
					<input id="tl-f-company" name="tl_company" type="text" tabindex="-1" autocomplete="off">
				</div>

				<div class="tl-form__send">
					<button class="tl-btn tl-btn--accent" type="submit"><?php esc_html_e( 'Send booking request', 'tagalinis' ); ?></button>
					<p class="tl-form__fine"><?php esc_html_e( 'No payment now. We only use your details to arrange this visit.', 'tagalinis' ); ?></p>
				</div>
				<div class="tl-form__demo-done" data-tl-demo-done role="status" tabindex="-1" hidden>
					<p class="tl-form-done__title"><?php esc_html_e( 'Your entries look right.', 'tagalinis' ); ?></p>
					<p><?php esc_html_e( 'Demo only: nothing was sent or stored. On the live WordPress theme this sends the request by email.', 'tagalinis' ); ?></p>
				</div>
				<script type="application/json" id="tl-form-msgs"><?php echo wp_json_encode( tagalinis_form_messages() ); ?></script>
			</form>
		</div>

		<aside class="tl-contact" aria-label="<?php esc_attr_e( 'Contact and service area', 'tagalinis' ); ?>">
			<dl class="tl-contact__list">
				<div><dt><?php esc_html_e( 'Call or text', 'tagalinis' ); ?></dt><dd><a href="tel:<?php echo esc_attr( $tl_tel ); ?>"><?php echo esc_html( $tl_biz['phone'] ); ?></a></dd></div>
				<div><dt><?php esc_html_e( 'Email', 'tagalinis' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( $tl_biz['email'] ); ?>"><?php echo esc_html( $tl_biz['email'] ); ?></a></dd></div>
				<div><dt><?php esc_html_e( 'Hours', 'tagalinis' ); ?></dt><dd><?php echo esc_html( $tl_biz['hours'] ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Studio', 'tagalinis' ); ?></dt><dd><?php echo esc_html( sprintf( /* translators: %s: neighbourhood */ __( '%s. Supplies and keys only, no walk-ins.', 'tagalinis' ), $tl_biz['base'] ) ); ?></dd></div>
			</dl>

			<figure class="tl-map">
				<?php get_template_part( 'template-parts/sections/map' ); ?>
				<figcaption>
					<ul class="tl-map__areas">
						<?php foreach ( $tl_biz['areas'] as $tl_a ) : ?>
							<li><?php echo esc_html( $tl_a ); ?></li>
						<?php endforeach; ?>
					</ul>
					<span class="tl-map__note"><?php esc_html_e( 'Schematic, not to scale · sample service area', 'tagalinis' ); ?></span>
				</figcaption>
			</figure>
		</aside>
	</div>
</section>
