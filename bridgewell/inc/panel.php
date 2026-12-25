<?php
/**
 * Bridgewell panel: a private dashboard at /panel/ for the owner.
 * Server-rendered, uses WordPress login and the same save handlers as the Bridgewell admin menu.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bw_panel_url( $view = '', $args = array() ) {
	$url = home_url( '/panel/' );
	if ( $view && 'overview' !== $view ) {
		$args = array_merge( array( 'v' => $view ), $args );
	}
	return $args ? add_query_arg( $args, $url ) : $url;
}

function bw_panel_can() {
	return is_user_logged_in() && current_user_can( 'manage_options' );
}

/* Bounce failed logins back to the panel instead of wp-login.php. */
add_action(
	'wp_login_failed',
	function () {
		$ref = wp_get_referer();
		if ( $ref && 0 === strpos( $ref, home_url( '/panel/' ) ) ) {
			wp_safe_redirect( add_query_arg( 'login', 'failed', bw_panel_url() ) );
			exit;
		}
	}
);

/* ---------- Actions ---------- */

function bw_panel_guard( $action ) {
	if ( ! bw_panel_can() ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( $action );
}

add_action(
	'admin_post_bw_panel_lead_save',
	function () {
		bw_panel_guard( 'bw_panel_lead_save' );
		$id = isset( $_POST['lead'] ) ? (int) $_POST['lead'] : 0;
		if ( $id && 'bw_lead' === get_post_type( $id ) ) {
			$st = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : 'New';
			if ( in_array( $st, array( 'New', 'Contacted', 'Quoted', 'Won', 'Lost' ), true ) ) {
				update_post_meta( $id, '_bw_status', $st );
			}
			update_post_meta( $id, '_bw_note', isset( $_POST['note'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['note'] ) ), 0, 2000 ) : '' );
		}
		wp_safe_redirect( bw_panel_url( 'lead', array( 'id' => $id, 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_bw_panel_lead_delete',
	function () {
		bw_panel_guard( 'bw_panel_lead_delete' );
		$id = isset( $_POST['lead'] ) ? (int) $_POST['lead'] : 0;
		if ( $id && 'bw_lead' === get_post_type( $id ) ) {
			wp_trash_post( $id );
		}
		wp_safe_redirect( bw_panel_url( 'leads', array( 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_bw_panel_availability',
	function () {
		bw_panel_guard( 'bw_panel_availability' );
		$o  = get_option( 'bw_site', array() );
		$o  = is_array( $o ) ? $o : array();
		$st = isset( $_POST['availability'] ) ? sanitize_key( wp_unslash( $_POST['availability'] ) ) : 'open';
		$o['availability'] = in_array( $st, array( 'open', 'busy', 'closed' ), true ) ? $st : 'open';
		update_option( 'bw_site', $o );
		wp_safe_redirect( bw_panel_url( '', array( 'saved' => 1 ) ) );
		exit;
	}
);

/* ---------- Data helpers ---------- */

function bw_panel_statuses() {
	return array( 'New', 'Contacted', 'Quoted', 'Won', 'Lost' );
}

function bw_panel_lead_query( $args = array() ) {
	return new WP_Query(
		array_merge(
			array(
				'post_type'      => 'bw_lead',
				'post_status'    => 'publish',
				'posts_per_page' => 20,
			),
			$args
		)
	);
}

function bw_panel_status_filter( $status ) {
	if ( 'New' === $status ) {
		return array(
			'relation' => 'OR',
			array( 'key' => '_bw_status', 'value' => 'New' ),
			array( 'key' => '_bw_status', 'compare' => 'NOT EXISTS' ),
		);
	}
	return array( array( 'key' => '_bw_status', 'value' => $status ) );
}

function bw_panel_counts() {
	$out = array();
	foreach ( bw_panel_statuses() as $s ) {
		$q       = bw_panel_lead_query( array( 'posts_per_page' => 1, 'fields' => 'ids', 'meta_query' => bw_panel_status_filter( $s ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$out[ $s ] = (int) $q->found_posts;
	}
	$out['All'] = array_sum( $out );
	return $out;
}

function bw_panel_label( $map, $key ) {
	return isset( $map[ $key ] ) ? $map[ $key ] : ( $key ? $key : '-' );
}

function bw_panel_badge( $status ) {
	$status = $status ? $status : 'New';
	return '<span class="badge badge--' . esc_attr( strtolower( $status ) ) . '">' . esc_html( $status ) . '</span>';
}

/* ---------- Screens ---------- */

function bw_panel_nav() {
	$cur   = isset( $_GET['v'] ) ? sanitize_key( wp_unslash( $_GET['v'] ) ) : 'overview'; // phpcs:ignore WordPress.Security.NonceVerification
	$cur   = ( 'lead' === $cur ) ? 'leads' : $cur;
	$cur   = ( 'post' === $cur ) ? 'posts' : $cur;
	$cur   = ( 'project' === $cur ) ? 'projects' : $cur;
	$items = array(
		'overview' => array( 'Overview', 'layout' ),
		'leads'    => array( 'Leads', 'mail' ),
		'posts'    => array( 'Posts', 'pencil' ),
		'projects' => array( 'Portfolio', 'layout' ),
		'pricing'  => array( 'Pricing', 'card' ),
		'chat'     => array( 'Chatbot answers', 'chat' ),
		'site'     => array( 'Site info', 'globe' ),
	);
	foreach ( $items as $k => $it ) {
		printf(
			'<a class="nav__link%s" href="%s">%s<span>%s</span></a>',
			$cur === $k ? ' is-current' : '',
			esc_url( bw_panel_url( $k ) ),
			bw_icon( $it[1], 20 ), // phpcs:ignore WordPress.Security.EscapeOutput
			esc_html( $it[0] )
		);
	}
}

function bw_panel_screen_overview() {
	$c   = bw_panel_counts();
	$new = bw_panel_lead_query( array( 'posts_per_page' => 6 ) );
	$av  = bw_availability();
	$week = bw_panel_lead_query( array( 'posts_per_page' => 1, 'fields' => 'ids', 'date_query' => array( array( 'after' => '7 days ago' ) ) ) );
	?>
	<div class="stats">
		<?php foreach ( bw_panel_statuses() as $s ) : ?>
			<a class="stat" href="<?php echo esc_url( bw_panel_url( 'leads', array( 'status' => $s ) ) ); ?>">
				<strong><?php echo (int) $c[ $s ]; ?></strong><span><?php echo esc_html( $s ); ?></span>
			</a>
		<?php endforeach; ?>
		<div class="stat stat--plain"><strong><?php echo (int) $week->found_posts; ?></strong><span>Received in the last 7 days</span></div>
	</div>

	<div class="grid2">
		<section class="card">
			<h2>Latest leads</h2>
			<?php if ( $new->have_posts() ) : ?>
				<table class="tbl">
					<tbody>
					<?php
					while ( $new->have_posts() ) :
						$new->the_post();
						$id = get_the_ID();
						?>
						<tr>
							<td><a href="<?php echo esc_url( bw_panel_url( 'lead', array( 'id' => $id ) ) ); ?>"><strong><?php echo esc_html( get_post_meta( $id, '_bw_name', true ) ); ?></strong></a><br><small><?php echo esc_html( bw_panel_label( bw_service_choices(), get_post_meta( $id, '_bw_service', true ) ) ); ?></small></td>
							<td><?php echo bw_panel_badge( get_post_meta( $id, '_bw_status', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
							<td class="muted"><?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?> ago</td>
						</tr>
					<?php endwhile; wp_reset_postdata(); ?>
					</tbody>
				</table>
				<p><a href="<?php echo esc_url( bw_panel_url( 'leads' ) ); ?>">See all leads</a></p>
			<?php else : ?>
				<p class="muted">No leads yet. They appear here when someone uses the quote form, the contact form or the chatbot.</p>
			<?php endif; ?>
		</section>

		<section class="card">
			<h2>Availability</h2>
			<p>Shown in the website footer. Now: <strong><?php echo esc_html( 'closed' === $av['status'] ? 'Hidden' : $av['text'] ); ?></strong></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="inline">
				<input type="hidden" name="action" value="bw_panel_availability">
				<?php wp_nonce_field( 'bw_panel_availability' ); ?>
				<select name="availability">
					<?php foreach ( array( 'open' => 'Taking new projects', 'busy' => 'Fully booked', 'closed' => 'Hide the line' ) as $k => $l ) : ?>
						<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $av['status'], $k ); ?>><?php echo esc_html( $l ); ?></option>
					<?php endforeach; ?>
				</select>
				<button type="submit" class="button button-primary">Update</button>
			</form>
			<h2 class="mt">Quick links</h2>
			<p class="links">
				<a href="<?php echo esc_url( bw_panel_url( 'projects' ) ); ?>">Edit portfolio</a>
				<a href="<?php echo esc_url( bw_panel_url( 'pricing' ) ); ?>">Change prices</a>
				<a href="<?php echo esc_url( bw_panel_url( 'chat' ) ); ?>">Edit chatbot answers</a>
				<a href="<?php echo esc_url( bw_panel_url( 'post' ) ); ?>">Write a blog post</a>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">View website</a>
			</p>
		</section>
	</div>
	<?php
}

function bw_panel_screen_leads() {
	$status = isset( $_GET['status'] ) ? sanitize_text_field( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$status = in_array( $status, bw_panel_statuses(), true ) ? $status : '';
	$search = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged  = isset( $_GET['pg'] ) ? max( 1, (int) $_GET['pg'] ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$args   = array( 'paged' => $paged );
	if ( $status ) {
		$args['meta_query'] = bw_panel_status_filter( $status ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( $search ) {
		$args['s'] = $search;
	}
	$q  = bw_panel_lead_query( $args );
	$c  = bw_panel_counts();
	$sv = bw_service_choices();
	$bd = bw_budget_options();
	?>
	<?php bw_panel_notice(); ?>
	<div class="bar">
		<nav class="tabs">
			<a class="<?php echo $status ? '' : 'is-current'; ?>" href="<?php echo esc_url( bw_panel_url( 'leads' ) ); ?>">All <em><?php echo (int) $c['All']; ?></em></a>
			<?php foreach ( bw_panel_statuses() as $s ) : ?>
				<a class="<?php echo $status === $s ? 'is-current' : ''; ?>" href="<?php echo esc_url( bw_panel_url( 'leads', array( 'status' => $s ) ) ); ?>"><?php echo esc_html( $s ); ?> <em><?php echo (int) $c[ $s ]; ?></em></a>
			<?php endforeach; ?>
		</nav>
		<form method="get" action="<?php echo esc_url( bw_panel_url() ); ?>" class="search">
			<input type="hidden" name="v" value="leads">
			<?php if ( $status ) : ?><input type="hidden" name="status" value="<?php echo esc_attr( $status ); ?>"><?php endif; ?>
			<label class="sr-only" for="q">Search leads</label>
			<input type="search" id="q" name="q" value="<?php echo esc_attr( $search ); ?>" placeholder="Search leads">
			<button type="submit" class="button">Search</button>
		</form>
	</div>

	<section class="card card--flush">
		<?php if ( $q->have_posts() ) : ?>
			<div class="scroll">
			<table class="tbl tbl--full">
				<thead><tr><th>Name</th><th>Wants</th><th>Budget</th><th>Status</th><th>Received</th></tr></thead>
				<tbody>
				<?php
				while ( $q->have_posts() ) :
					$q->the_post();
					$id = get_the_ID();
					?>
					<tr>
						<td><a href="<?php echo esc_url( bw_panel_url( 'lead', array( 'id' => $id ) ) ); ?>"><strong><?php echo esc_html( get_post_meta( $id, '_bw_name', true ) ); ?></strong></a><br><small><?php echo esc_html( get_post_meta( $id, '_bw_email', true ) ); ?></small></td>
						<td><?php echo esc_html( bw_panel_label( $sv, get_post_meta( $id, '_bw_service', true ) ) ); ?></td>
						<td><?php echo esc_html( bw_panel_label( $bd, get_post_meta( $id, '_bw_budget', true ) ) ); ?></td>
						<td><?php echo bw_panel_badge( get_post_meta( $id, '_bw_status', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
						<td class="muted"><?php echo esc_html( get_the_date( 'j M Y, g:i a' ) ); ?></td>
					</tr>
				<?php endwhile; wp_reset_postdata(); ?>
				</tbody>
			</table>
			</div>
		<?php else : ?>
			<p class="empty">No leads here yet.</p>
		<?php endif; ?>
	</section>
	<?php if ( $q->max_num_pages > 1 ) : ?>
		<p class="pager">
			<?php if ( $paged > 1 ) : ?><a class="button" href="<?php echo esc_url( bw_panel_url( 'leads', array_filter( array( 'status' => $status, 'q' => $search, 'pg' => $paged - 1 ) ) ) ); ?>">Previous</a><?php endif; ?>
			<span>Page <?php echo (int) $paged; ?> of <?php echo (int) $q->max_num_pages; ?></span>
			<?php if ( $paged < $q->max_num_pages ) : ?><a class="button" href="<?php echo esc_url( bw_panel_url( 'leads', array_filter( array( 'status' => $status, 'q' => $search, 'pg' => $paged + 1 ) ) ) ); ?>">Next</a><?php endif; ?>
		</p>
	<?php endif; ?>
	<?php
}

function bw_panel_screen_lead() {
	$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $id || 'bw_lead' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
		echo '<p class="empty">That lead was not found. <a href="' . esc_url( bw_panel_url( 'leads' ) ) . '">Back to leads</a></p>';
		return;
	}
	$m   = function ( $k ) use ( $id ) {
		return get_post_meta( $id, '_bw_' . $k, true );
	};
	$sv  = bw_service_choices();
	$bd  = bw_budget_options();
	$st  = $m( 'status' ) ? $m( 'status' ) : 'New';
	$wa  = preg_replace( '/\D+/', '', $m( 'whatsapp' ) );
	$sub = rawurlencode( 'Your enquiry to Bridgewell Digital' );
	?>
	<?php bw_panel_notice(); ?>
	<p><a href="<?php echo esc_url( bw_panel_url( 'leads' ) ); ?>">&larr; All leads</a></p>
	<div class="grid2 grid2--lead">
		<section class="card">
			<h2><?php echo esc_html( $m( 'name' ) ); ?> <?php echo bw_panel_badge( $st ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<dl class="facts">
				<dt>Email</dt><dd><a href="mailto:<?php echo esc_attr( $m( 'email' ) ); ?>?subject=<?php echo $sub; // phpcs:ignore WordPress.Security.EscapeOutput ?>"><?php echo esc_html( $m( 'email' ) ); ?></a></dd>
				<dt>WhatsApp</dt><dd><?php echo $wa ? '<a href="' . esc_url( 'https://wa.me/' . $wa ) . '" target="_blank" rel="noopener">' . esc_html( $m( 'whatsapp' ) ) . '</a>' : '-'; // phpcs:ignore WordPress.Security.EscapeOutput ?></dd>
				<dt>Wants</dt><dd><?php echo esc_html( bw_panel_label( $sv, $m( 'service' ) ) ); ?></dd>
				<dt>Budget</dt><dd><?php echo esc_html( bw_panel_label( $bd, $m( 'budget' ) ) ); ?></dd>
				<dt>Came from</dt><dd><?php echo esc_html( $m( 'form' ) ? ucfirst( $m( 'form' ) ) . ' form' : '-' ); ?></dd>
				<dt>Received</dt><dd><?php echo esc_html( get_the_date( 'j F Y, g:i a', $id ) ); ?></dd>
			</dl>
			<h3>Message</h3>
			<div class="msg"><?php echo nl2br( esc_html( $m( 'message' ) ) ); ?></div>
			<p class="actions">
				<a class="button button-primary" href="mailto:<?php echo esc_attr( $m( 'email' ) ); ?>?subject=<?php echo $sub; // phpcs:ignore WordPress.Security.EscapeOutput ?>">Reply by email</a>
				<?php if ( $wa ) : ?><a class="button" href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>" target="_blank" rel="noopener">Open WhatsApp</a><?php endif; ?>
			</p>
		</section>

		<section class="card">
			<h2>Follow up</h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="bw_panel_lead_save">
				<input type="hidden" name="lead" value="<?php echo (int) $id; ?>">
				<?php wp_nonce_field( 'bw_panel_lead_save' ); ?>
				<label for="status">Status</label>
				<select id="status" name="status">
					<?php foreach ( bw_panel_statuses() as $s ) : ?>
						<option <?php selected( $st, $s ); ?>><?php echo esc_html( $s ); ?></option>
					<?php endforeach; ?>
				</select>
				<label for="note">Private note</label>
				<textarea id="note" name="note" rows="6" maxlength="2000" placeholder="Quote sent, call time, anything to remember."><?php echo esc_textarea( $m( 'note' ) ); ?></textarea>
				<p><button type="submit" class="button button-primary">Save</button></p>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-confirm="Move this lead to the trash?">
				<input type="hidden" name="action" value="bw_panel_lead_delete">
				<input type="hidden" name="lead" value="<?php echo (int) $id; ?>">
				<?php wp_nonce_field( 'bw_panel_lead_delete' ); ?>
				<button type="submit" class="button button-danger">Delete lead</button>
			</form>
		</section>
	</div>
	<?php
}

function bw_panel_notice() {
	if ( isset( $_GET['saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice" role="status">Saved.</div>';
	}
}

/* ---------- Page shell ---------- */

function bw_panel_login_screen( $denied = false ) {
	$failed = isset( $_GET['login'] ) && 'failed' === $_GET['login']; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<main class="login">
		<div class="login__box">
			<img src="<?php echo esc_url( BW_URI . '/assets/img/logo-light.webp' ); ?>" alt="Bridgewell Digital" width="176" height="43">
			<h1>Panel sign in</h1>
			<?php if ( $denied ) : ?>
				<p class="notice notice--bad">This account cannot open the panel.</p>
				<p><a class="button" href="<?php echo esc_url( wp_logout_url( bw_panel_url() ) ); ?>">Sign out</a></p>
			<?php else : ?>
				<?php if ( $failed ) : ?><p class="notice notice--bad" role="alert">The username or password is not right.</p><?php endif; ?>
				<?php
				wp_login_form(
					array(
						'redirect'       => bw_panel_url(),
						'label_username' => 'Username or email',
						'label_log_in'   => 'Sign in',
						'remember'       => true,
					)
				);
				?>
				<p class="login__lost"><a href="<?php echo esc_url( wp_lostpassword_url( bw_panel_url() ) ); ?>">Forgot your password?</a></p>
			<?php endif; ?>
		</div>
	</main>
	<?php
}

function bw_panel_render() {
	nocache_headers();
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	header( 'X-Robots-Tag: noindex, nofollow' );
	$GLOBALS['bw_in_panel'] = true;

	$v      = isset( $_GET['v'] ) ? sanitize_key( wp_unslash( $_GET['v'] ) ) : 'overview'; // phpcs:ignore WordPress.Security.NonceVerification
	$titles = array(
		'overview' => 'Overview',
		'leads'    => 'Leads',
		'lead'     => 'Lead',
		'posts'    => 'Posts',
		'post'     => 'Write a post',
		'projects' => 'Portfolio',
		'project'  => 'Project',
		'pricing'  => 'Pricing',
		'chat'     => 'Chatbot answers',
		'site'     => 'Site info',
	);
	$v = isset( $titles[ $v ] ) ? $v : 'overview';
	$can = bw_panel_can();
	?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex,nofollow">
	<title>Bridgewell panel</title>
	<link rel="icon" href="<?php echo esc_url( BW_URI . '/assets/img/favicon-32.png' ); ?>">
	<link rel="stylesheet" href="<?php echo esc_url( BW_URI . '/assets/css/panel.css?v=' . BW_VERSION ); ?>">
	<?php if ( $can && 'post' === $v ) : ?>
		<script>window.ajaxurl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;</script>
		<?php wp_head(); ?>
		<link rel="stylesheet" href="<?php echo esc_url( BW_URI . '/assets/css/panel.css?v=' . BW_VERSION ); ?>">
	<?php endif; ?>
</head>
<body class="panel">
	<?php if ( ! is_user_logged_in() ) : ?>
		<?php bw_panel_login_screen(); ?>
	<?php elseif ( ! $can ) : ?>
		<?php bw_panel_login_screen( true ); ?>
	<?php else : ?>
		<div class="shell">
			<aside class="side" id="side">
				<a class="side__logo" href="<?php echo esc_url( bw_panel_url() ); ?>"><img src="<?php echo esc_url( BW_URI . '/assets/img/logo-dark.webp' ); ?>" alt="Bridgewell Digital" width="176" height="43"></a>
				<nav class="nav"><?php bw_panel_nav(); ?></nav>
				<div class="side__foot">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">View website</a>
					<a href="<?php echo esc_url( wp_logout_url( bw_panel_url() ) ); ?>">Sign out</a>
				</div>
			</aside>
			<div class="main">
				<header class="top">
					<button type="button" class="top__menu" data-panel-menu aria-controls="side" aria-expanded="false">Menu</button>
					<h1><?php echo esc_html( 'post' === $v && ! empty( $_GET['id'] ) ? 'Edit post' : $titles[ $v ] ); // phpcs:ignore WordPress.Security.NonceVerification ?></h1>
					<span class="top__user"><?php echo esc_html( wp_get_current_user()->display_name ); ?></span>
				</header>
				<main class="content bwa">
					<?php
					switch ( $v ) {
						case 'leads':
							bw_panel_screen_leads();
							break;
						case 'lead':
							bw_panel_screen_lead();
							break;
						case 'posts':
							bw_panel_screen_posts();
							break;
						case 'post':
							bw_panel_screen_post();
							break;
						case 'projects':
							bw_panel_screen_projects();
							break;
						case 'project':
							bw_panel_screen_project();
							break;
						case 'pricing':
							bw_screen_pricing( true );
							break;
						case 'chat':
							bw_screen_chat( true );
							break;
						case 'site':
							bw_screen_site( true );
							break;
						default:
							bw_panel_notice();
							bw_panel_screen_overview();
					}
					?>
				</main>
			</div>
		</div>
		<script src="<?php echo esc_url( BW_URI . '/assets/js/panel.js?v=' . BW_VERSION ); ?>" defer></script>
		<?php if ( 'post' === $v ) : ?>
			<?php wp_footer(); ?>
		<?php endif; ?>
	<?php endif; ?>
</body>
</html>
	<?php
	exit;
}

/* Keep the panel (and thank-you page) out of sitemaps and the site's own search. */
function bw_hidden_page_ids() {
	$ids = array();
	foreach ( array( 'panel', 'thank-you' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$ids[] = (int) $p->ID;
		}
	}
	return $ids;
}
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $post_type ) {
		if ( 'page' === $post_type ) {
			$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? $args['post__not_in'] : array(), bw_hidden_page_ids() );
		}
		return $args;
	},
	10,
	2
);
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() ) {
			$q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), bw_hidden_page_ids() ) );
		}
	}
);

/* The post editor loads WordPress's editor scripts, so keep the website's own CSS and JS out of that screen and hide the admin bar. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_page( 'panel' ) ) {
			return;
		}
		wp_dequeue_style( 'bridgewell' );
		wp_dequeue_script( 'bridgewell' );
		wp_dequeue_script( 'bridgewell-chat' );
		wp_enqueue_style( 'dashicons' );
		wp_enqueue_style( 'editor-buttons' );
		wp_enqueue_style( 'media-views' );
	},
	999
);
add_filter(
	'show_admin_bar',
	function ( $show ) {
		return is_page( 'panel' ) ? false : $show;
	}
);
