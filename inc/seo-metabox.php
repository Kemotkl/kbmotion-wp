<?php
defined( 'ABSPATH' ) || exit;

/* Audit T14: simple SEO box (title + meta description) on pages, posts, products and trainers. */
function kbm_seo_box_types() {
	return array( 'page', 'post', 'product', 'kbm_trainer' );
}

add_action( 'add_meta_boxes', function () {
	if ( kbm_has_seo_plugin() ) {
		return;
	}
	foreach ( kbm_seo_box_types() as $type ) {
		add_meta_box( 'kbm-seo', 'SEO: tytuł i opis w Google', 'kbm_seo_box_render', $type, 'normal', 'high' );
	}
} );

function kbm_seo_box_render( $post ) {
	wp_nonce_field( 'kbm_seo_box', 'kbm_seo_nonce' );
	$title = (string) get_post_meta( $post->ID, '_kbm_title', true );
	$desc  = (string) get_post_meta( $post->ID, '_kbm_desc', true );
	$desc  = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $desc ) ) );
	?>
	<p><label for="kbm-seo-title"><strong>Tytuł strony (title)</strong></label><br>
	<input type="text" id="kbm-seo-title" name="kbm_seo_title" value="<?php echo esc_attr( $title ); ?>" class="widefat" maxlength="120" placeholder="<?php echo esc_attr( get_the_title( $post ) . ' | KB Motion' ); ?>" data-kbm-max="60">
	<span class="description"><span class="kbm-seo-count">0</span> znaków. Zalecane 50–60. Puste pole = tytuł strony + „| KB Motion”.</span></p>
	<p><label for="kbm-seo-desc"><strong>Opis w wynikach wyszukiwania (meta description)</strong></label><br>
	<textarea id="kbm-seo-desc" name="kbm_seo_desc" class="widefat" rows="3" maxlength="320" data-kbm-max="155"><?php echo esc_textarea( $desc ); ?></textarea>
	<span class="description"><span class="kbm-seo-count">0</span> znaków. Zalecane 120–155.</span></p>
	<script>
	document.querySelectorAll('#kbm-seo [data-kbm-max]').forEach(function (el) {
		var out = el.parentNode.querySelector('.kbm-seo-count');
		var max = +el.getAttribute('data-kbm-max');
		var upd = function () { out.textContent = el.value.length; out.style.color = el.value.length > max ? '#b32d2e' : ''; };
		el.addEventListener('input', upd); upd();
	});
	</script>
	<?php
}

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['kbm_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kbm_seo_nonce'] ) ), 'kbm_seo_box' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$title = sanitize_text_field( wp_unslash( $_POST['kbm_seo_title'] ?? '' ) );
	$desc  = sanitize_textarea_field( wp_unslash( $_POST['kbm_seo_desc'] ?? '' ) );
	$desc  = trim( preg_replace( '/\s+/', ' ', $desc ) );
	$old_t = (string) get_post_meta( $post_id, '_kbm_title', true );
	$old_d = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) get_post_meta( $post_id, '_kbm_desc', true ) ) ) );
	if ( $title === $old_t && $desc === $old_d ) {
		return; // untouched: keep code defaults (and their future updates).
	}
	update_post_meta( $post_id, '_kbm_title', $title );
	update_post_meta( $post_id, '_kbm_desc', $desc );
	update_post_meta( $post_id, '_kbm_seo_locked', 1 );
} );
