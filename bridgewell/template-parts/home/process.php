<?php
/**
 * Homepage process: four steps on one line.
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
	array( 'Launch', 'We launch, test everything, and stay around after go-live to help.' ),
);
?>
<section class="proc" id="process">
	<div class="container">
		<div class="proc__card">
			<div class="proc__head">
				<h2>Simple, clear, and no surprises.</h2>
				<span class="proc__bar" aria-hidden="true"></span>
			</div>
			<ol class="trk" data-trk>
				<span class="trk__spark" aria-hidden="true"></span>
				<?php foreach ( $steps as $i => $step ) : ?>
					<li class="trk__step" style="--k:<?php echo (int) $i; ?>">
						<span class="trk__dot" aria-hidden="true"><?php echo esc_html( (string) ( $i + 1 ) ); ?></span>
						<h3 class="trk__title"><?php echo esc_html( $step[0] ); ?></h3>
						<p class="trk__text"><?php echo esc_html( $step[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
