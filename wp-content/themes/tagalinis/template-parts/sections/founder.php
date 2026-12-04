<?php
/**
 * 10 — About: the founder's letter. The quiet, single centred column.
 *
 * Tess Dizon is a fictional founder; the portrait is an elevation drawing.
 *
 * @package TagaLinis
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="tl-founder" id="about" aria-labelledby="tl-founder-title">
	<div class="tl-founder__col">
		<p class="tl-secnum">10</p>

		<figure class="tl-portrait">
			<svg viewBox="0 0 260 300" role="img" aria-label="<?php esc_attr_e( 'Illustration: Tess Dizon standing in a doorway, drawn as an architectural elevation', 'tagalinis' ); ?>" focusable="false">
				<g class="tl-portrait__arch">
					<path d="M40 286V30H176V286"/>
					<path d="M52 286V42H164V286" class="tl-portrait__thin"/>
					<path d="M10 286H250"/>
					<path d="M164 42L214 66V286" class="tl-portrait__thin"/>
					<circle cx="205" cy="170" r="3"/>
				</g>
				<g class="tl-portrait__fig">
					<circle cx="108" cy="92" r="17"/>
					<path d="M92 86c2-14 28-16 33 0" class="tl-portrait__hair"/>
					<path d="M122 84c6 6 7 16 3 22" class="tl-portrait__hair"/>
					<path d="M86 136c0-16 10-24 22-24s22 8 22 24l4 56h-52z"/>
					<path d="M90 192l-2 92M126 192l2 92M100 192v92M116 192v92"/>
					<path d="M86 140l-12 50M130 140l14 32 14-8"/>
					<rect x="148" y="150" width="20" height="26" rx="2" class="tl-portrait__thin"/>
				</g>
				<g class="tl-portrait__dim">
					<path d="M24 75V286M20 75H28M20 286H28"/>
					<text x="18" y="185" transform="rotate(-90 18 185)" text-anchor="middle">5′ 3″</text>
				</g>
			</svg>
			<figcaption><?php esc_html_e( 'Illustration · Tess Dizon (fictional founder), at the studio door in Woodside', 'tagalinis' ); ?></figcaption>
		</figure>

		<h2 class="tl-founder__title" id="tl-founder-title"><?php esc_html_e( 'Taga-linis means “the one who cleans.”', 'tagalinis' ); ?></h2>

		<div class="tl-founder__letter">
			<p><?php esc_html_e( 'My mother said it about herself with a kind of pride, in Tagalog, when people asked what she did in New York. She cleaned apartments on the Upper West Side for twenty-two years, and she kept a notebook for each one: which shelf the good glasses went on, which radiator dripped, which cat hid under the bed.', 'tagalinis' ); ?></p>
			<p><?php esc_html_e( 'That notebook is the floor plan you scrolled through at the top of this page. Every apartment we clean gets one. It is why the same two people can walk into your home on a Thursday and already know where the vacuum goes.', 'tagalinis' ); ?></p>
			<p><?php esc_html_e( 'We are a small studio in Woodside. We pay our crews by the hour, not by the job, so nobody has a reason to hurry. If you have questions before you book, the phone number at the top rings on my desk.', 'tagalinis' ); ?></p>
		</div>

		<div class="tl-founder__sign">
			<svg class="tl-founder__sig" viewBox="0 0 220 70" aria-hidden="true" focusable="false"><path d="M8 44c12-22 22-30 26-26 4 5-12 34-10 36 3 2 18-28 22-26 3 2-4 16-1 17 4 1 11-12 15-11 3 1-2 9 1 10 5 1 14-16 19-16M78 30c10 2 28-2 40-6M98 18c-4 14-6 28-4 38M118 40c4-3 8-6 12-5 3 2-6 10-3 11 4 1 9-8 13-7 3 1-1 7 2 7 6 0 12-10 18-12 6-1 2 10 6 10 6 0 14-12 26-14"/></svg>
			<p class="tl-founder__name"><?php esc_html_e( 'Tess Dizon, founder', 'tagalinis' ); ?></p>
			<?php tagalinis_sample_tag( __( 'Sample founder story', 'tagalinis' ) ); ?>
		</div>
	</div>
</section>
