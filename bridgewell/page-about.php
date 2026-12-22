<?php
/**
 * About page (page slug "about").
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$founder = bw_founder();
$text    = get_theme_mod( 'bw_about_text', bw_default_about_text() );
?>
<article class="page-wrap">
	<header class="pg-head">
		<div class="container">
			<h1>A good website should feel like a handshake.</h1>
			<p>Bridgewell Digital is a small studio in Dhaka, Bangladesh. We build websites, brands and online growth for businesses around the world.</p>
		</div>
	</header>

	<section class="section">
		<div class="container story">
			<div class="story__photo"><?php echo bw_founder_photo( 'story__img' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="story__body">
				<h2>Who we are</h2>
				<p><?php echo esc_html( $text ); ?></p>
				<p class="about__sign"><span class="about__name"><?php echo esc_html( $founder['name'] ); ?></span> <span class="about__role">&middot; <?php echo esc_html( $founder['title'] ); ?>, Bridgewell Digital</span></p>
			</div>
		</div>
	</section>

	<section class="section section--tint">
		<div class="container story">
			<h2>How we work</h2>
			<ul class="promises">
				<li><strong>You talk to the people doing the work.</strong><span>No account managers in between. Questions go straight to us.</span></li>
				<li><strong>You see the plan and the price first.</strong><span>We write down what you get, when, and what it costs before anything starts.</span></li>
				<li><strong>Plain English, honest advice.</strong><span>If something you ask for will not help your business, we say so and suggest what will.</span></li>
				<li><strong>It is yours.</strong><span>When the project is paid for, the files, design and content belong to you.</span></li>
				<li><strong>We finish properly.</strong><span>We test on real phones and tablets, and a project is done when you are proud to put your name on it.</span></li>
			</ul>
		</div>
	</section>

	<section class="section">
		<div class="container story">
			<h2>What we do</h2>
			<ul class="offer">
				<?php foreach ( bw_services() as $s ) : ?>
					<li><a href="<?php echo esc_url( bw_url( 'services/' . $s['slug'] ) ); ?>"><?php echo bw_service_icon( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $s['title'] ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<?php get_template_part( 'template-parts/home/cta' ); ?>
</article>
<?php get_footer(); ?>
