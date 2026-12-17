<?php
/**
 * Default page template (used until each page gets its own template).
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$bw_slug = get_post_field( 'post_name', get_queried_object_id() );
$svc     = bw_service_content( $bw_slug );
$meta    = null;
foreach ( bw_services() as $bw_s ) {
	if ( $bw_s['slug'] === $bw_slug ) {
		$meta = $bw_s;
	}
}
if ( $svc && $meta ) {
	get_template_part( 'template-parts/service' );
	get_footer();
	return;
}
?>
<?php while ( have_posts() ) : the_post(); ?>
	<article <?php post_class( 'page-wrap' ); ?>>
		<header class="page-head">
			<div class="container container--narrow">
				<h1><?php the_title(); ?></h1>
			</div>
		</header>
		<div class="container container--narrow prose">
			<?php the_content(); ?>
		</div>
	</article>
<?php endwhile; ?>
<?php
get_footer();
