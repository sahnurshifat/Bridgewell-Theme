<?php
/**
 * Portfolio page (applies automatically to the page with the slug "portfolio").
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$projects = bw_projects();
?>
<section class="pf">
	<div class="container">
		<h1 class="pf__title">Things we have built.</h1>
		<p class="pf__lead">Six demo builds that show how we think and what we make. They are our own concept work, so there are no client names and no borrowed logos. Pick one from the stack.</p>

		<div class="pf__layout" data-desk>
			<ol class="pf__index" aria-label="Projects">
				<?php foreach ( $projects as $i => $p ) : ?>
					<li><button type="button" class="pf__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" data-i="<?php echo (int) $i; ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"><?php echo esc_html( $p['name'] ); ?></button></li>
				<?php endforeach; ?>
			</ol>

			<div class="desk" aria-live="polite">
				<?php foreach ( $projects as $i => $p ) : ?>
					<figure class="win<?php echo ! empty( $p['phone'] ) ? ' win--phone' : ''; ?>" data-i="<?php echo (int) $i; ?>" style="--c:<?php echo esc_attr( $p['color'] ); ?>">
						<div class="win__bar" aria-hidden="true"><span></span><span></span><span></span><em><?php echo esc_html( $p['name'] ); ?></em></div>
						<div class="win__shot">
							<img src="<?php echo esc_url( $p['img'] ); ?>" alt="<?php echo esc_attr( $p['name'] . ': ' . $p['kind'] ); ?>" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>" decoding="async">
						</div>
						<?php if ( ! empty( $p['img_phone'] ) && empty( $p['phone'] ) ) : ?>
							<div class="win__phone"><img src="<?php echo esc_url( $p['img_phone'] ); ?>" alt="<?php echo esc_attr( $p['name'] . ' on a phone' ); ?>" loading="lazy" decoding="async"></div>
						<?php endif; ?>
					</figure>
				<?php endforeach; ?>
			</div>

			<div class="pf__notes">
				<?php foreach ( $projects as $i => $p ) : ?>
					<article class="note<?php echo 0 === $i ? ' is-active' : ''; ?>" data-i="<?php echo (int) $i; ?>">
						<p class="note__kind"><?php echo esc_html( $p['kind'] ); ?><?php echo ! empty( $p['demo'] ) ? ' &middot; demo build' : ''; ?></p>
						<h2 class="note__name"><?php echo esc_html( $p['name'] ); ?></h2>
						<p><?php echo esc_html( $p['text'] ); ?></p>
						<p class="note__tech">Built with: <?php echo esc_html( $p['tech'] ); ?></p>
						<?php if ( $p['url'] ) : ?><a class="btn btn--primary btn--sm" href="<?php echo esc_url( $p['url'] ); ?>" target="_blank" rel="noopener">Open <?php echo ! empty( $p['demo'] ) ? 'the demo' : 'the project'; ?> <?php echo bw_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/home/cta' ); ?>
<?php
get_footer();
