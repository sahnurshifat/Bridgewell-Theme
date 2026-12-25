<?php
/**
 * Bridgewell panel: blog posts (list, write, edit, publish, delete) and optional SEO fields.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Handlers ---------- */

add_action(
	'admin_post_bw_panel_post_save',
	function () {
		bw_panel_guard( 'bw_panel_post_save' );
		$in = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification
		$id = isset( $in['post_id'] ) ? (int) $in['post_id'] : 0;
		if ( $id && 'post' !== get_post_type( $id ) ) {
			wp_die( 'Not found.' );
		}

		$title   = isset( $in['title'] ) ? sanitize_text_field( $in['title'] ) : '';
		$wants   = ( isset( $in['save'] ) && 'publish' === $in['save'] ) ? 'publish' : 'draft';
		$content = isset( $in['content'] ) ? wp_kses_post( $in['content'] ) : '';
		if ( '' === $title ) {
			$title = 'Untitled';
		}

		$data = array(
			'post_type'    => 'post',
			'post_title'   => mb_substr( $title, 0, 200 ),
			'post_name'    => isset( $in['slug'] ) ? sanitize_title( $in['slug'] ) : '',
			'post_excerpt' => isset( $in['excerpt'] ) ? mb_substr( sanitize_textarea_field( $in['excerpt'] ), 0, 400 ) : '',
			'post_content' => $content,
			'post_status'  => $wants,
		);

		// Optional publish date. A future date schedules the post.
		if ( ! empty( $in['date'] ) ) {
			$ts = strtotime( $in['date'] );
			if ( $ts ) {
				$data['post_date']     = gmdate( 'Y-m-d H:i:s', $ts );
				$data['post_date_gmt'] = get_gmt_from_date( $data['post_date'] );
				if ( 'publish' === $wants && $ts > time() ) {
					$data['post_status'] = 'future';
				}
			}
		}

		if ( $id ) {
			$data['ID'] = $id;
			$res        = wp_update_post( $data, true );
		} else {
			$data['post_author'] = get_current_user_id();
			$res                 = wp_insert_post( $data, true );
		}
		if ( is_wp_error( $res ) || ! $res ) {
			wp_safe_redirect( bw_panel_url( 'posts', array( 'error' => 1 ) ) );
			exit;
		}
		$id = (int) $res;

		// Categories.
		$cats = isset( $in['cats'] ) && is_array( $in['cats'] ) ? array_map( 'intval', $in['cats'] ) : array();
		if ( ! empty( $in['new_cat'] ) ) {
			$name = mb_substr( sanitize_text_field( $in['new_cat'] ), 0, 60 );
			$term = term_exists( $name, 'category' );
			if ( ! $term ) {
				$term = wp_insert_term( $name, 'category' );
			}
			if ( ! is_wp_error( $term ) ) {
				$cats[] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
			}
		}
		wp_set_post_categories( $id, $cats ? $cats : array( (int) get_option( 'default_category' ) ) );

		// SEO fields (used only when no SEO plugin is active).
		update_post_meta( $id, '_bw_seo_title', isset( $in['seo_title'] ) ? mb_substr( sanitize_text_field( $in['seo_title'] ), 0, 70 ) : '' );
		update_post_meta( $id, '_bw_seo_desc', isset( $in['seo_desc'] ) ? mb_substr( sanitize_text_field( $in['seo_desc'] ), 0, 170 ) : '' );

		// Featured image.
		if ( ! empty( $in['remove_image'] ) ) {
			delete_post_thumbnail( $id );
		}
		if ( ! empty( $_FILES['image']['name'] ) && empty( $_FILES['image']['error'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$type = wp_check_filetype( sanitize_file_name( $_FILES['image']['name'] ) ); // phpcs:ignore
			if ( $type['ext'] && in_array( $type['ext'], array( 'jpg', 'jpeg', 'png', 'webp', 'gif' ), true ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
				$att = media_handle_upload( 'image', $id );
				if ( ! is_wp_error( $att ) ) {
					set_post_thumbnail( $id, $att );
				}
			}
		}

		wp_safe_redirect( bw_panel_url( 'post', array( 'id' => $id, 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_bw_panel_post_delete',
	function () {
		bw_panel_guard( 'bw_panel_post_delete' );
		$id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
		if ( $id && 'post' === get_post_type( $id ) ) {
			wp_trash_post( $id );
		}
		wp_safe_redirect( bw_panel_url( 'posts', array( 'saved' => 1 ) ) );
		exit;
	}
);

/* ---------- Screens ---------- */

function bw_panel_post_badge( $status ) {
	$map = array(
		'publish' => array( 'Published', 'won' ),
		'draft'   => array( 'Draft', 'lost' ),
		'future'  => array( 'Scheduled', 'quoted' ),
		'pending' => array( 'Pending', 'quoted' ),
		'private' => array( 'Private', 'lost' ),
	);
	$d = isset( $map[ $status ] ) ? $map[ $status ] : array( ucfirst( $status ), 'lost' );
	return '<span class="badge badge--' . esc_attr( $d[1] ) . '">' . esc_html( $d[0] ) . '</span>';
}

function bw_panel_screen_posts() {
	$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$status = in_array( $status, array( 'publish', 'draft', 'future' ), true ) ? $status : '';
	$search = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged  = isset( $_GET['pg'] ) ? max( 1, (int) $_GET['pg'] ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$q      = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => $status ? $status : array( 'publish', 'draft', 'future', 'pending', 'private' ),
			'posts_per_page' => 20,
			'paged'          => $paged,
			's'              => $search,
		)
	);
	$n = wp_count_posts( 'post' );
	?>
	<?php bw_panel_notice(); ?>
	<?php if ( isset( $_GET['error'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
		<div class="notice notice--bad" role="alert">The post could not be saved. Please try again.</div>
	<?php endif; ?>
	<div class="bar">
		<nav class="tabs">
			<a class="<?php echo $status ? '' : 'is-current'; ?>" href="<?php echo esc_url( bw_panel_url( 'posts' ) ); ?>">All</a>
			<a class="<?php echo 'publish' === $status ? 'is-current' : ''; ?>" href="<?php echo esc_url( bw_panel_url( 'posts', array( 'status' => 'publish' ) ) ); ?>">Published <em><?php echo (int) $n->publish; ?></em></a>
			<a class="<?php echo 'draft' === $status ? 'is-current' : ''; ?>" href="<?php echo esc_url( bw_panel_url( 'posts', array( 'status' => 'draft' ) ) ); ?>">Drafts <em><?php echo (int) $n->draft; ?></em></a>
			<?php if ( (int) $n->future ) : ?>
				<a class="<?php echo 'future' === $status ? 'is-current' : ''; ?>" href="<?php echo esc_url( bw_panel_url( 'posts', array( 'status' => 'future' ) ) ); ?>">Scheduled <em><?php echo (int) $n->future; ?></em></a>
			<?php endif; ?>
		</nav>
		<div class="bar__right">
			<form method="get" action="<?php echo esc_url( bw_panel_url() ); ?>" class="search">
				<input type="hidden" name="v" value="posts">
				<label class="sr-only" for="q">Search posts</label>
				<input type="search" id="q" name="q" value="<?php echo esc_attr( $search ); ?>" placeholder="Search posts">
				<button type="submit" class="button">Search</button>
			</form>
			<a class="button button-primary" href="<?php echo esc_url( bw_panel_url( 'post' ) ); ?>">Write a post</a>
		</div>
	</div>

	<section class="card card--flush">
		<?php if ( $q->have_posts() ) : ?>
			<div class="scroll">
			<table class="tbl tbl--full">
				<thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th></th></tr></thead>
				<tbody>
				<?php
				while ( $q->have_posts() ) :
					$q->the_post();
					$id   = get_the_ID();
					$cats = wp_get_post_categories( $id, array( 'fields' => 'names' ) );
					?>
					<tr>
						<td><a href="<?php echo esc_url( bw_panel_url( 'post', array( 'id' => $id ) ) ); ?>"><strong><?php the_title(); ?></strong></a></td>
						<td class="muted"><?php echo esc_html( implode( ', ', $cats ) ); ?></td>
						<td><?php echo bw_panel_post_badge( get_post_status( $id ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
						<td class="muted"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></td>
						<td class="nowrap"><a href="<?php echo esc_url( bw_panel_url( 'post', array( 'id' => $id ) ) ); ?>">Edit</a> &middot; <a href="<?php echo esc_url( 'publish' === get_post_status( $id ) ? get_permalink( $id ) : get_preview_post_link( $id ) ); ?>" target="_blank" rel="noopener"><?php echo 'publish' === get_post_status( $id ) ? 'View' : 'Preview'; ?></a></td>
					</tr>
				<?php endwhile; wp_reset_postdata(); ?>
				</tbody>
			</table>
			</div>
		<?php else : ?>
			<p class="empty">No posts yet. <a href="<?php echo esc_url( bw_panel_url( 'post' ) ); ?>">Write your first one.</a></p>
		<?php endif; ?>
	</section>
	<?php if ( $q->max_num_pages > 1 ) : ?>
		<p class="pager">
			<?php if ( $paged > 1 ) : ?><a class="button" href="<?php echo esc_url( bw_panel_url( 'posts', array_filter( array( 'status' => $status, 'q' => $search, 'pg' => $paged - 1 ) ) ) ); ?>">Previous</a><?php endif; ?>
			<span>Page <?php echo (int) $paged; ?> of <?php echo (int) $q->max_num_pages; ?></span>
			<?php if ( $paged < $q->max_num_pages ) : ?><a class="button" href="<?php echo esc_url( bw_panel_url( 'posts', array_filter( array( 'status' => $status, 'q' => $search, 'pg' => $paged + 1 ) ) ) ); ?>">Next</a><?php endif; ?>
		</p>
	<?php endif; ?>
	<?php
}

function bw_panel_screen_post() {
	$id   = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$post = $id ? get_post( $id ) : null;
	if ( $id && ( ! $post || 'post' !== $post->post_type || 'trash' === $post->post_status ) ) {
		echo '<p class="empty">That post was not found. <a href="' . esc_url( bw_panel_url( 'posts' ) ) . '">Back to posts</a></p>';
		return;
	}
	$status = $post ? $post->post_status : 'draft';
	$sel    = $post ? wp_get_post_categories( $id ) : array();
	$cats   = get_categories( array( 'hide_empty' => false ) );
	$thumb  = $post ? get_the_post_thumbnail( $id, 'medium' ) : '';
	$m      = function ( $k ) use ( $id ) {
		return $id ? get_post_meta( $id, $k, true ) : '';
	};
	?>
	<?php bw_panel_notice(); ?>
	<p><a href="<?php echo esc_url( bw_panel_url( 'posts' ) ); ?>">&larr; All posts</a></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" class="editor">
		<input type="hidden" name="action" value="bw_panel_post_save">
		<input type="hidden" name="post_id" value="<?php echo (int) $id; ?>">
		<?php wp_nonce_field( 'bw_panel_post_save' ); ?>

		<div class="editor__main">
			<div class="card">
				<label for="title">Title</label>
				<input type="text" id="title" name="title" value="<?php echo esc_attr( $post ? $post->post_title : '' ); ?>" maxlength="200" required>
				<label for="slug">Web address ending (slug)</label>
				<input type="text" id="slug" name="slug" value="<?php echo esc_attr( $post ? $post->post_name : '' ); ?>" placeholder="made from the title if empty" maxlength="120">
				<label for="excerpt">Short summary (shown in the blog list and under the title)</label>
				<textarea id="excerpt" name="excerpt" rows="3" maxlength="400"><?php echo esc_textarea( $post ? $post->post_excerpt : '' ); ?></textarea>
			</div>
			<div class="card">
				<label for="bw_content">Content</label>
				<?php
				wp_editor(
					$post ? $post->post_content : '',
					'bw_content',
					array(
						'textarea_name' => 'content',
						'media_buttons' => true,
						'textarea_rows' => 18,
						'teeny'         => false,
						'quicktags'     => true,
						'tinymce'       => array(
							'toolbar1' => 'formatselect,bold,italic,underline,bullist,numlist,blockquote,link,unlink,alignleft,aligncenter,alignright,removeformat,undo,redo',
							'toolbar2' => '',
						),
					)
				);
				?>
				<p class="hint">Use "Heading 2" for section titles. Add images with the Add Media button.</p>
			</div>
			<div class="card">
				<h2>Search appearance (optional)</h2>
				<label for="seo_title">Title shown on Google</label>
				<input type="text" id="seo_title" name="seo_title" value="<?php echo esc_attr( $m( '_bw_seo_title' ) ); ?>" maxlength="70" placeholder="Uses the post title if empty">
				<label for="seo_desc">Description shown on Google</label>
				<textarea id="seo_desc" name="seo_desc" rows="2" maxlength="170" placeholder="Uses the short summary if empty"><?php echo esc_textarea( $m( '_bw_seo_desc' ) ); ?></textarea>
			</div>
		</div>

		<aside class="editor__side">
			<div class="card">
				<h2>Publish</h2>
				<p>Status: <?php echo bw_panel_post_badge( $status ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<label for="date">Date and time (optional)</label>
				<input type="datetime-local" id="date" name="date" value="<?php echo $post && 'draft' !== $status ? esc_attr( get_the_date( 'Y-m-d\TH:i', $id ) ) : ''; ?>">
				<p class="hint">Leave empty to use now. A future date schedules the post.</p>
				<div class="actions">
					<button type="submit" name="save" value="publish" class="button button-primary"><?php echo 'publish' === $status ? 'Update' : 'Publish'; ?></button>
					<button type="submit" name="save" value="draft" class="button">Save as draft</button>
				</div>
				<?php if ( $post ) : ?>
					<p class="hint"><a href="<?php echo esc_url( 'publish' === $status ? get_permalink( $id ) : get_preview_post_link( $id ) ); ?>" target="_blank" rel="noopener"><?php echo 'publish' === $status ? 'View post' : 'Preview'; ?></a></p>
				<?php endif; ?>
			</div>
			<div class="card">
				<h2>Category</h2>
				<?php foreach ( $cats as $c ) : ?>
					<label class="check"><input type="checkbox" name="cats[]" value="<?php echo (int) $c->term_id; ?>" <?php checked( in_array( $c->term_id, $sel, true ) ); ?>> <?php echo esc_html( $c->name ); ?></label>
				<?php endforeach; ?>
				<label for="new_cat">Add a new category</label>
				<input type="text" id="new_cat" name="new_cat" maxlength="60" placeholder="e.g. Guides">
			</div>
			<div class="card">
				<h2>Featured image</h2>
				<?php if ( $thumb ) : ?>
					<div class="thumb"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<label class="check"><input type="checkbox" name="remove_image" value="1"> Remove this image</label>
				<?php endif; ?>
				<label for="image"><?php echo $thumb ? 'Replace image' : 'Upload image'; ?></label>
				<input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
				<p class="hint">JPG, PNG or WebP. Wide images (1600 x 900) look best.</p>
			</div>
		</aside>
	</form>
	<?php if ( $post ) : ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-confirm="Move this post to the trash?" class="editor__delete">
			<input type="hidden" name="action" value="bw_panel_post_delete">
			<input type="hidden" name="post_id" value="<?php echo (int) $id; ?>">
			<?php wp_nonce_field( 'bw_panel_post_delete' ); ?>
			<button type="submit" class="button button-danger">Delete post</button>
		</form>
	<?php endif; ?>
	<?php
}

/* ---------- SEO fields on the website (skipped when an SEO plugin is active) ---------- */

function bw_seo_plugin_active() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' );
}

add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( is_singular( 'post' ) && ! bw_seo_plugin_active() ) {
			$t = get_post_meta( get_the_ID(), '_bw_seo_title', true );
			if ( $t ) {
				$parts['title'] = $t;
			}
		}
		return $parts;
	}
);

add_action(
	'wp_head',
	function () {
		if ( ! is_singular( 'post' ) || bw_seo_plugin_active() ) {
			return;
		}
		$d = get_post_meta( get_the_ID(), '_bw_seo_desc', true );
		if ( ! $d ) {
			$d = wp_strip_all_tags( get_the_excerpt() );
		}
		if ( $d ) {
			echo '<meta name="description" content="' . esc_attr( mb_substr( $d, 0, 170 ) ) . '">' . "\n";
		}
	},
	1
);
