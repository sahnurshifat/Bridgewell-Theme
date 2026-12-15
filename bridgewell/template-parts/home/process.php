<?php
/**
 * Homepage "how we work" section.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$steps = array(
	array( 'Talk', 'We start with a call or a WhatsApp chat. You tell us what you need, and we ask the right questions.' ),
	array( 'Plan', 'You get a clear scope, timeline and price in writing before any work begins.' ),
	array( 'Build', 'We design and build, and share progress along the way so there are no surprises.' ),
	array( 'Launch and support', 'We launch, test everything, and stay around after go-live to help.' ),
);
?>
<section class="section section--dark" id="process">
	<div class="container">
		<div class="section__head">
			<p class="eyebrow eyebrow--light">How we work</p>
			<h2>Simple, clear, and no surprises.</h2>
		</div>

		<ol class="steps">
			<?php foreach ( $steps as $i => $step ) : ?>
				<li class="step">
					<span class="step__num" aria-hidden="true"><?php echo esc_html( (string) ( $i + 1 ) ); ?></span>
					<h3 class="step__title"><?php echo esc_html( $step[0] ); ?></h3>
					<p class="step__text"><?php echo esc_html( $step[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
