<?php
/**
 * "Based in Dhaka" map: dotted world, live local times, and how our day lines up with yours.
 * No client countries are claimed. It only shows time zones.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$project = function ( $lon, $lat ) {
	return array(
		round( ( $lon + 170 ) / 360 * 1000, 1 ),
		round( ( 78 - $lat ) / 135 * 375, 1 ),
	);
};
$home   = $project( 90.4, 23.8 );
$cities = array(
	array( 'London', 'Europe/London', -0.1, 51.5, 'l' ),
	array( 'New York', 'America/New_York', -74.0, 40.7, 'r' ),
	array( 'Dubai', 'Asia/Dubai', 55.3, 25.2, 'l' ),
	array( 'Sydney', 'Australia/Sydney', 151.2, -33.9, 'r' ),
);
$hours = bw_site_opt( 'working_hours', '' );
?>
<section class="section reach" id="reach" aria-labelledby="reach-title">
	<div class="container">
		<div class="section__head reach__head">
			<h2 id="reach-title">Based in Dhaka. Working with you, wherever you are.</h2>
			<p class="section__lead">We work remotely, across time zones. Here is what the clock looks like right now.</p>
		</div>

		<div class="reach__map" data-reveal>
			<div class="reach__canvas">
			<img class="reach__dots" src="<?php echo esc_url( BW_URI . '/assets/img/world-dots.svg' ); ?>" alt="" width="1000" height="375" loading="lazy" decoding="async">
			<svg class="reach__svg" viewBox="0 0 1000 375" aria-hidden="true">
				<defs><linearGradient id="reachg" x1="0" x2="1"><stop offset="0" stop-color="#1d5cff"/><stop offset="1" stop-color="#00d2ff"/></linearGradient></defs>
				<?php foreach ( $cities as $i => $c ) : ?>
					<?php
					$p  = $project( $c[2], $c[3] );
					$mx = ( $p[0] + $home[0] ) / 2;
					$my = min( $p[1], $home[1] ) - 40 - abs( $p[0] - $home[0] ) * 0.16;
					?>
					<path class="reach__arc" style="--i:<?php echo (int) $i; ?>" d="M<?php echo esc_attr( $home[0] . ' ' . $home[1] ); ?> Q <?php echo esc_attr( round( $mx, 1 ) . ' ' . round( $my, 1 ) . ' ' . $p[0] . ' ' . $p[1] ); ?>" pathLength="1"/>
					<circle class="reach__pt" cx="<?php echo esc_attr( $p[0] ); ?>" cy="<?php echo esc_attr( $p[1] ); ?>" r="4.5"/>
				<?php endforeach; ?>
				<circle class="reach__ring" cx="<?php echo esc_attr( $home[0] ); ?>" cy="<?php echo esc_attr( $home[1] ); ?>" r="9"/>
				<circle class="reach__home" cx="<?php echo esc_attr( $home[0] ); ?>" cy="<?php echo esc_attr( $home[1] ); ?>" r="6.5"/>
			</svg>
			</div>

			<div class="reach__chips">
			<?php foreach ( $cities as $c ) : ?>
				<?php $p = $project( $c[2], $c[3] ); ?>
				<div class="chip chip--<?php echo esc_attr( $c[4] ); ?>" style="left:<?php echo esc_attr( round( $p[0] / 10, 2 ) ); ?>%;top:<?php echo esc_attr( round( $p[1] / 3.75, 2 ) ); ?>%">
					<span class="chip__city"><?php echo esc_html( $c[0] ); ?></span>
					<span class="chip__time" data-tz="<?php echo esc_attr( $c[1] ); ?>">&nbsp;</span>
				</div>
			<?php endforeach; ?>
			<div class="chip chip--home" style="left:<?php echo esc_attr( round( $home[0] / 10, 2 ) ); ?>%;top:<?php echo esc_attr( round( $home[1] / 3.75, 2 ) ); ?>%">
				<span class="chip__city">Dhaka &middot; us</span>
				<span class="chip__time" data-tz="Asia/Dhaka">&nbsp;</span>
			</div>
			</div>
		</div>

		<p class="reach__you" data-you aria-live="polite">
			<?php echo $hours ? esc_html( 'We are online ' . $hours . ', Dhaka time (UTC+6).' ) : 'Dhaka is UTC+6.'; ?>
		</p>
	</div>
</section>
