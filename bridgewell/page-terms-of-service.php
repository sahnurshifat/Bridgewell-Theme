<?php
/**
 * Legal page (page slug "terms-of-service"). Text lives in inc/legal-content.php.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$doc = bw_legal_content( 'terms-of-service' );
?>
<article class="page-wrap">
	<header class="pg-head">
		<div class="container container--narrow">
			<h1><?php echo esc_html( $doc['title'] ); ?></h1>
		</div>
	</header>
	<div class="container container--narrow legal">
		<p class="legal__meta">Last updated: <?php echo esc_html( bw_legal_updated() ); ?></p>
		<?php foreach ( $doc['sections'] as $sec ) : ?>
			<h2><?php echo esc_html( $sec[0] ); ?></h2>
			<?php foreach ( $sec[1] as $part ) : ?>
				<?php if ( is_array( $part ) ) : ?>
					<ul><?php foreach ( $part as $li ) : ?><li><?php echo esc_html( $li ); ?></li><?php endforeach; ?></ul>
				<?php else : ?>
					<p><?php echo esc_html( $part ); ?></p>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div>
</article>
<?php get_footer(); ?>
