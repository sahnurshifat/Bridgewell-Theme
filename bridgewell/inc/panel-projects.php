<?php
/**
 * Bridgewell panel: Portfolio projects (add, edit, reorder, delete).
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bw_panel_projects_raw() {
	$saved = get_option( 'bw_projects', array() );
	return ( is_array( $saved ) && $saved ) ? array_values( $saved ) : bw_projects_default();
}

/* ---------- Handlers ---------- */

add_action(
	'admin_post_bw_panel_project_save',
	function () {
		bw_panel_guard( 'bw_panel_project_save' );
		$in   = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification
		$list = bw_panel_projects_raw();
		$old  = isset( $in['slug'] ) ? sanitize_title( $in['slug'] ) : '';
		$idx  = -1;
		foreach ( $list as $i => $p ) {
			if ( $old && $p['slug'] === $old ) {
				$idx = $i;
			}
		}
		$name = isset( $in['name'] ) ? mb_substr( sanitize_text_field( $in['name'] ), 0, 40 ) : '';
		if ( '' === $name ) {
			wp_safe_redirect( bw_panel_url( 'projects', array( 'error' => 1 ) ) );
			exit;
		}
		if ( $idx < 0 ) {
			if ( count( $list ) >= 12 ) {
				wp_safe_redirect( bw_panel_url( 'projects', array( 'error' => 2 ) ) );
				exit;
			}
			$slug  = sanitize_title( $name );
			$taken = wp_list_pluck( $list, 'slug' );
			$base  = $slug ? $slug : 'project';
			$slug  = $base;
			for ( $n = 2; in_array( $slug, $taken, true ); $n++ ) {
				$slug = $base . '-' . $n;
			}
			$item = array( 'slug' => $slug, 'image' => 0 );
		} else {
			$item = $list[ $idx ];
		}

		$color = isset( $in['color'] ) ? sanitize_text_field( $in['color'] ) : '';
		$url   = isset( $in['url'] ) ? esc_url_raw( $in['url'], array( 'https', 'http' ) ) : '';

		$item['name']  = $name;
		$item['kind']  = isset( $in['kind'] ) ? mb_substr( sanitize_text_field( $in['kind'] ), 0, 60 ) : '';
		$item['url']   = $url;
		$item['color'] = preg_match( '/^#[0-9a-fA-F]{6}$/', $color ) ? $color : '#123B91';
		$item['phone'] = ! empty( $in['phone'] );
		$item['demo']  = ! empty( $in['demo'] );
		$item['text']  = isset( $in['text'] ) ? mb_substr( sanitize_textarea_field( $in['text'] ), 0, 500 ) : '';
		$item['tech']  = isset( $in['tech'] ) ? mb_substr( sanitize_text_field( $in['tech'] ), 0, 120 ) : '';

		if ( ! empty( $in['remove_image'] ) ) {
			$item['image'] = 0;
		}
		if ( ! empty( $_FILES['image']['name'] ) && empty( $_FILES['image']['error'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$type = wp_check_filetype( sanitize_file_name( $_FILES['image']['name'] ) ); // phpcs:ignore
			if ( $type['ext'] && in_array( $type['ext'], array( 'jpg', 'jpeg', 'png', 'webp' ), true ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
				$att = media_handle_upload( 'image', 0 );
				if ( ! is_wp_error( $att ) ) {
					$item['image'] = (int) $att;
				}
			}
		}

		if ( ! empty( $in['remove_image_phone'] ) ) {
			$item['image_phone'] = 0;
		}
		if ( ! empty( $_FILES['image_phone']['name'] ) && empty( $_FILES['image_phone']['error'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$type = wp_check_filetype( sanitize_file_name( $_FILES['image_phone']['name'] ) ); // phpcs:ignore
			if ( $type['ext'] && in_array( $type['ext'], array( 'jpg', 'jpeg', 'png', 'webp' ), true ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
				$att = media_handle_upload( 'image_phone', 0 );
				if ( ! is_wp_error( $att ) ) {
					$item['image_phone'] = (int) $att;
				}
			}
		}

		if ( $idx < 0 ) {
			$list[] = $item;
		} else {
			$list[ $idx ] = $item;
		}
		update_option( 'bw_projects', array_values( $list ) );
		wp_safe_redirect( bw_panel_url( 'projects', array( 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_bw_panel_project_delete',
	function () {
		bw_panel_guard( 'bw_panel_project_delete' );
		$slug = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
		$list = array_values(
			array_filter(
				bw_panel_projects_raw(),
				function ( $p ) use ( $slug ) {
					return $p['slug'] !== $slug;
				}
			)
		);
		if ( $list ) {
			update_option( 'bw_projects', $list );
		} else {
			delete_option( 'bw_projects' ); // Empty list falls back to the built-in demos, so keep at least one.
		}
		wp_safe_redirect( bw_panel_url( 'projects', array( 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_bw_panel_project_move',
	function () {
		bw_panel_guard( 'bw_panel_project_move' );
		$slug = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
		$dir  = ( isset( $_POST['dir'] ) && 'up' === $_POST['dir'] ) ? -1 : 1;
		$list = bw_panel_projects_raw();
		foreach ( $list as $i => $p ) {
			$j = $i + $dir;
			if ( $p['slug'] === $slug && isset( $list[ $j ] ) ) {
				$tmp        = $list[ $j ];
				$list[ $j ] = $list[ $i ];
				$list[ $i ] = $tmp;
				break;
			}
		}
		update_option( 'bw_projects', array_values( $list ) );
		wp_safe_redirect( bw_panel_url( 'projects', array( 'saved' => 1 ) ) );
		exit;
	}
);

/* ---------- Screens ---------- */

function bw_panel_screen_projects() {
	$list = bw_projects();
	?>
	<?php bw_panel_notice(); ?>
	<?php if ( isset( $_GET['error'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
		<div class="notice notice--bad" role="alert"><?php echo '2' === $_GET['error'] ? 'You can show up to 12 projects.' : 'A project needs a name.'; // phpcs:ignore WordPress.Security.NonceVerification ?></div>
	<?php endif; ?>
	<div class="bar">
		<p class="muted">These appear on the Portfolio page, in this order.</p>
		<a class="button button-primary" href="<?php echo esc_url( bw_panel_url( 'project' ) ); ?>">Add a project</a>
	</div>
	<section class="card card--flush">
		<div class="scroll">
		<table class="tbl tbl--full">
			<thead><tr><th></th><th>Project</th><th>Type</th><th>Order</th><th></th></tr></thead>
			<tbody>
			<?php foreach ( $list as $i => $p ) : ?>
				<tr>
					<td class="thumbcell"><img src="<?php echo esc_url( $p['img'] ); ?>" alt="" width="72" height="48" loading="lazy"></td>
					<td><a href="<?php echo esc_url( bw_panel_url( 'project', array( 'slug' => $p['slug'] ) ) ); ?>"><strong><?php echo esc_html( $p['name'] ); ?></strong></a><br><small><?php echo ! empty( $p['demo'] ) ? 'Demo build' : 'Project'; ?></small></td>
					<td class="muted"><?php echo esc_html( $p['kind'] ); ?></td>
					<td class="nowrap">
						<?php foreach ( array( 'up' => '&uarr;', 'down' => '&darr;' ) as $dir => $arrow ) : ?>
							<?php if ( ( 'up' === $dir && $i > 0 ) || ( 'down' === $dir && $i < count( $list ) - 1 ) ) : ?>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="mini">
									<input type="hidden" name="action" value="bw_panel_project_move">
									<input type="hidden" name="slug" value="<?php echo esc_attr( $p['slug'] ); ?>">
									<input type="hidden" name="dir" value="<?php echo esc_attr( $dir ); ?>">
									<?php wp_nonce_field( 'bw_panel_project_move' ); ?>
									<button type="submit" class="button" aria-label="Move <?php echo esc_attr( $p['name'] . ' ' . $dir ); ?>"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
								</form>
							<?php endif; ?>
						<?php endforeach; ?>
					</td>
					<td class="nowrap"><a href="<?php echo esc_url( bw_panel_url( 'project', array( 'slug' => $p['slug'] ) ) ); ?>">Edit</a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		</div>
	</section>
	<?php
}

function bw_panel_screen_project() {
	$slug = isset( $_GET['slug'] ) ? sanitize_title( wp_unslash( $_GET['slug'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$cur  = null;
	foreach ( bw_projects() as $p ) {
		if ( $slug && $p['slug'] === $slug ) {
			$cur = $p;
		}
	}
	if ( $slug && ! $cur ) {
		echo '<p class="empty">That project was not found. <a href="' . esc_url( bw_panel_url( 'projects' ) ) . '">Back to projects</a></p>';
		return;
	}
	$g = function ( $k, $d = '' ) use ( $cur ) {
		return $cur && isset( $cur[ $k ] ) ? $cur[ $k ] : $d;
	};
	?>
	<p><a href="<?php echo esc_url( bw_panel_url( 'projects' ) ); ?>">&larr; All projects</a></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" class="editor">
		<input type="hidden" name="action" value="bw_panel_project_save">
		<input type="hidden" name="slug" value="<?php echo esc_attr( $slug ); ?>">
		<?php wp_nonce_field( 'bw_panel_project_save' ); ?>
		<div class="editor__main">
			<div class="card">
				<div class="row">
					<div><label for="name">Project name</label><input type="text" id="name" name="name" value="<?php echo esc_attr( $g( 'name' ) ); ?>" maxlength="40" required></div>
					<div><label for="kind">Type (for example Online shop)</label><input type="text" id="kind" name="kind" value="<?php echo esc_attr( $g( 'kind' ) ); ?>" maxlength="60"></div>
				</div>
				<label for="url">Link to the live project or demo</label>
				<input type="url" id="url" name="url" value="<?php echo esc_attr( $g( 'url' ) ); ?>" placeholder="https://">
				<label for="text">What it is (two or three sentences)</label>
				<textarea id="text" name="text" rows="4" maxlength="500"><?php echo esc_textarea( $g( 'text' ) ); ?></textarea>
				<label for="tech">Built with</label>
				<input type="text" id="tech" name="tech" value="<?php echo esc_attr( $g( 'tech' ) ); ?>" maxlength="120" placeholder="HTML, CSS, JavaScript">
			</div>
		</div>
		<aside class="editor__side">
			<div class="card">
				<h2>Save</h2>
				<div class="actions"><button type="submit" class="button button-primary">Save project</button></div>
			</div>
			<div class="card">
				<h2>Screenshot</h2>
				<?php if ( $cur ) : ?><div class="thumb"><img src="<?php echo esc_url( $cur['img'] ); ?>" alt=""></div><?php endif; ?>
				<?php if ( $cur && ! empty( $cur['image'] ) ) : ?>
					<label class="check"><input type="checkbox" name="remove_image" value="1"> Remove uploaded image</label>
				<?php endif; ?>
				<label for="image"><?php echo $cur ? 'Replace screenshot' : 'Upload screenshot'; ?></label>
				<input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
				<p class="hint">A browser screenshot, about 1600 x 1000. JPG, PNG or WebP.</p>
			</div>
			<div class="card">
				<h2>Phone screenshot (optional)</h2>
				<?php if ( $cur && ! empty( $cur['img_phone'] ) ) : ?>
					<div class="thumb"><img src="<?php echo esc_url( $cur['img_phone'] ); ?>" alt="" style="max-width:120px"></div>
					<label class="check"><input type="checkbox" name="remove_image_phone" value="1"> Remove phone image</label>
				<?php endif; ?>
				<label for="image_phone">Upload phone screenshot</label>
				<input type="file" id="image_phone" name="image_phone" accept="image/jpeg,image/png,image/webp">
				<p class="hint">If added, a small phone shows on top of the browser window on the Portfolio page. Use a tall screenshot, about 390 x 844.</p>
			</div>
			<div class="card">
				<h2>Options</h2>
				<label class="check"><input type="checkbox" name="demo" value="1" <?php checked( $cur ? ! empty( $cur['demo'] ) : true ); ?>> This is a demo build, not client work</label>
				<label class="check"><input type="checkbox" name="phone" value="1" <?php checked( ! empty( $cur['phone'] ) ); ?>> Show in a phone frame</label>
				<label for="color">Accent colour</label>
				<input type="text" id="color" name="color" value="<?php echo esc_attr( $g( 'color', '#123B91' ) ); ?>" maxlength="7" placeholder="#123B91">
			</div>
		</aside>
	</form>
	<?php if ( $cur ) : ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-confirm="Remove this project from the Portfolio page?" class="editor__delete">
			<input type="hidden" name="action" value="bw_panel_project_delete">
			<input type="hidden" name="slug" value="<?php echo esc_attr( $slug ); ?>">
			<?php wp_nonce_field( 'bw_panel_project_delete' ); ?>
			<button type="submit" class="button button-danger">Remove project</button>
		</form>
	<?php endif; ?>
	<?php
}
