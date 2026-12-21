<?php
/**
 * FAQ page (page slug "faq"). Questions live in inc/faq-content.php.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$groups  = bw_faq_groups();
$schema  = array();
foreach ( $groups as $items ) {
	foreach ( $items as $qa ) {
		$schema[] = array(
			'@type'          => 'Question',
			'name'           => $qa[0],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $qa[1],
			),
		);
	}
}
?>
<article class="page-wrap">
	<header class="pg-head">
		<div class="container">
			<h1>Questions we get asked.</h1>
			<p>Cannot find yours? Message us on <a href="<?php echo esc_url( bw_contact()['whatsapp_url'] ); ?>">WhatsApp</a> or use the <a href="<?php echo esc_url( bw_url( 'contact' ) ); ?>">contact page</a>.</p>
		</div>
	</header>
	<section class="section">
		<div class="container svc-split">
			<div></div>
			<div>
				<?php foreach ( $groups as $title => $items ) : ?>
					<div class="faq-group">
						<h2><?php echo esc_html( $title ); ?></h2>
						<div class="faq">
							<?php foreach ( $items as $qa ) : ?>
								<details><summary><?php echo esc_html( $qa[0] ); ?></summary><p><?php echo esc_html( $qa[1] ); ?></p></details>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></script>
	<?php get_template_part( 'template-parts/home/cta' ); ?>
</article>
<?php get_footer(); ?>
