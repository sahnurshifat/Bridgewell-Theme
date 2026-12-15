<?php
/**
 * 404 page.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="notfound">
	<div class="container container--narrow">
		<p class="notfound__num" aria-hidden="true">404</p>
		<h1>This page took a wrong turn.</h1>
		<p>The page you were looking for has moved or never existed. Here are some good places to start instead.</p>
		<p class="notfound__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the homepage</a>
			<a class="btn btn--text" href="<?php echo esc_url( bw_url( 'contact' ) ); ?>">Contact us</a>
		</p>
	</div>
</section>
<?php
get_footer();
