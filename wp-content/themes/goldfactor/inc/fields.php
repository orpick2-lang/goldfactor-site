<?php
/** Small field engine: draws the edit screens from inc/fields-config.php and saves them. No plugin needed. */
defined( 'ABSPATH' ) || exit;

function gf_groups_on( $where ) {
	return array_filter( gf_groups(), function ( $g ) use ( $where ) {
		return $g['on'] === $where;
	} );
}

function gf_post_where( $post ) {
	if ( ! $post ) {
		return '';
	}
	if ( 'page' === $post->post_type && 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
		return 'front';
	}
	if ( 'nursing' === $post->post_type ) {
		return 'nursing';
	}
	if ( 'page' === $post->post_type && 'template-rating.php' === get_page_template_slug( $post ) ) {
		return 'rating';
	}
	if ( in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		return 'page';
	}
	return '';
}

/* ---------- drawing ---------- */
function gf_draw_field( $f, $name, $id, $value ) {
	$t = $f['type'];
	echo '<div class="gf-f gf-f-' . esc_attr( $t ) . '">';
	if ( 'checkbox' === $t ) {
		printf( '<label><input type="checkbox" name="%s" value="1" %s> %s</label>', esc_attr( $name ), checked( $value, '1', false ), esc_html( $f['label'] ) );
	} else {
		if ( $f['label'] ) {
			printf( '<label for="%s" class="gf-l">%s</label>', esc_attr( $id ), esc_html( $f['label'] ) );
		}
		switch ( $t ) {
			case 'textarea':
				printf( '<textarea id="%s" name="%s" rows="%d">%s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) ( $f['rows'] ?? 3 ), esc_textarea( (string) $value ) );
				break;
			case 'rich':
				wp_editor( (string) $value, preg_replace( '/[^a-z0-9_]/', '_', strtolower( $id ) ), array( 'textarea_name' => $name, 'textarea_rows' => 8, 'media_buttons' => false, 'teeny' => true ) );
				break;
			case 'select':
				printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
				foreach ( $f['options'] as $k => $l ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( (string) $value, (string) $k, false ), esc_html( $l ) );
				}
				echo '</select>';
				break;
			case 'image':
			case 'file':
				$prev = '';
				if ( $value ) {
					$prev = 'image' === $t ? wp_get_attachment_image( (int) $value, 'thumbnail' ) : esc_html( basename( (string) get_attached_file( (int) $value ) ) );
				}
				printf( '<div class="gf-media" data-kind="%s"><input type="hidden" name="%s" value="%s"><span class="gf-prev">%s</span><button type="button" class="button gf-pick">בחירה</button> <button type="button" class="button-link gf-clear">הסרה</button></div>', esc_attr( $t ), esc_attr( $name ), esc_attr( (string) $value ), $prev ); // phpcs:ignore
				break;
			case 'gallery':
				$ids = is_array( $value ) ? array_map( 'intval', $value ) : array();
				printf( '<div class="gf-gallery"><input type="hidden" name="%s" value="%s"><span class="gf-prev">%s</span><button type="button" class="button gf-pick-many">בחירת תמונות</button> <button type="button" class="button-link gf-clear">הסרת הכול</button></div>', esc_attr( $name ), esc_attr( implode( ',', $ids ) ), implode( '', array_map( function ( $i ) { return wp_get_attachment_image( $i, 'thumbnail' ); }, $ids ) ) ); // phpcs:ignore
				break;
			case 'repeater':
				$rows = is_array( $value ) ? $value : array();
				printf( '<div class="gf-rep" data-row="%s"><div class="gf-rows">', esc_attr( $f['row'] ) );
				foreach ( array_values( $rows ) as $i => $row ) {
					gf_draw_row( $f, $name, $id, $i, $row );
				}
				echo '</div><template>';
				gf_draw_row( $f, $name, $id, '__i__', array() );
				echo '</template><button type="button" class="button gf-add">+ הוספה</button></div>';
				break;
			default:
				printf( '<input type="%s" id="%s" name="%s" value="%s">', 'number' === $t ? 'number' : 'text', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
		}
	}
	if ( ! empty( $f['help'] ) ) {
		echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
	}
	echo '</div>';
}

function gf_draw_row( $f, $name, $id, $i, $row ) {
	$head = isset( $row[ $f['row'] ] ) && is_string( $row[ $f['row'] ] ) ? wp_html_excerpt( $row[ $f['row'] ], 70, '…' ) : '';
	echo '<details class="gf-row"' . ( '__i__' === $i ? ' open' : '' ) . '><summary><span class="gf-drag" aria-hidden="true">⠿</span><span class="gf-head">' . esc_html( $head ? $head : 'חדש' ) . '</span><button type="button" class="button-link gf-up" aria-label="למעלה">▲</button><button type="button" class="button-link gf-down" aria-label="למטה">▼</button><button type="button" class="button-link button-link-delete gf-del">מחיקה</button></summary><div class="gf-body">';
	foreach ( $f['sub'] as $k => $sf ) {
		gf_draw_field( $sf, "{$name}[$i][$k]", "{$id}_{$i}_$k", $row[ $k ] ?? '' );
	}
	echo '</div></details>';
}

function gf_draw_group( $g, $ctx ) {
	foreach ( $g['fields'] as $k => $f ) {
		gf_draw_field( $f, "gf[$k]", "gf_$k", gf_raw( $k, $ctx ) );
	}
}

/** Stored value, without the front-end filter. */
function gf_raw( $k, $ctx ) {
	if ( null === $ctx ) {
		$o = get_option( 'gf_options', array() );
		return $o[ $k ] ?? '';
	}
	if ( is_string( $ctx ) ) {
		return get_term_meta( (int) substr( $ctx, 5 ), "gf_$k", true );
	}
	return get_post_meta( $ctx, "gf_$k", true );
}

/* ---------- cleaning ---------- */
function gf_clean( $f, $v ) {
	switch ( $f['type'] ) {
		case 'checkbox':
			return $v ? '1' : '';
		case 'textarea':
			return sanitize_textarea_field( (string) $v );
		case 'rich':
			return wp_kses_post( (string) $v );
		case 'number':
			return '' === $v ? '' : (string) (float) $v;
		case 'image':
		case 'file':
			return absint( $v ) ? absint( $v ) : '';
		case 'gallery':
			$ids = is_array( $v ) ? $v : explode( ',', (string) $v );
			return array_values( array_filter( array_map( 'absint', $ids ) ) );
		case 'select':
			return isset( $f['options'][ (string) $v ] ) ? (string) $v : '';
		case 'repeater':
			$out = array();
			foreach ( is_array( $v ) ? $v : array() as $row ) {
				$r = array();
				foreach ( $f['sub'] as $k => $sf ) {
					$r[ $k ] = gf_clean( $sf, $row[ $k ] ?? '' );
				}
				if ( array_filter( $r ) ) {
					$out[] = $r;
				}
			}
			return $out;
		default:
			return sanitize_text_field( (string) $v );
	}
}

function gf_posted( $where ) {
	$in  = isset( $_POST['gf'] ) && is_array( $_POST['gf'] ) ? wp_unslash( $_POST['gf'] ) : array(); // phpcs:ignore -- nonce checked by callers, cleaned below
	$out = array();
	foreach ( gf_groups_on( $where ) as $g ) {
		foreach ( $g['fields'] as $k => $f ) {
			$out[ $k ] = gf_clean( $f, $in[ $k ] ?? '' );
		}
	}
	return $out;
}

/* ---------- posts ---------- */
add_action( 'add_meta_boxes', function ( $type, $post ) {
	if ( ! $post instanceof WP_Post ) {
		return;
	}
	$where = gf_post_where( $post );
	if ( ! $where ) {
		return;
	}
	$n = 0;
	foreach ( gf_groups_on( $where ) as $id => $g ) {
		$first = 0 === $n++;
		add_meta_box( "gf_$id", $g['title'], function ( $p ) use ( $g, $first, $where ) {
			if ( $first ) {
				wp_nonce_field( 'gf_save', 'gf_nonce' );
				echo '<input type="hidden" name="gf_where" value="' . esc_attr( $where ) . '">';
			}
			gf_draw_group( $g, $p->ID );
		}, $type, 'normal', 'high' );
	}
}, 10, 2 );

add_action( 'save_post', function ( $id, $post ) {
	if ( ! isset( $_POST['gf_nonce'], $_POST['gf_where'] ) || ! wp_verify_nonce( sanitize_key( $_POST['gf_nonce'] ), 'gf_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	$where = gf_post_where( $post );
	if ( ! $where || $where !== sanitize_key( $_POST['gf_where'] ) ) {
		return;
	}
	foreach ( gf_posted( $where ) as $k => $v ) {
		update_post_meta( $id, "gf_$k", wp_slash( $v ) );
	}
}, 10, 2 );

/** Field screens use the simple editor, so all fields are visible on one page. */
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	if ( in_array( gf_post_where( $post ), array( 'front', 'rating', 'nursing' ), true ) ) {
		return false; // Everything on these screens is a field.
	}
	return $use;
}, 10, 2 );
add_action( 'add_meta_boxes_page', function ( $post ) {
	if ( 'front' === gf_post_where( $post ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );
add_action( 'load-post.php', function () {
	$p = isset( $_GET['post'] ) ? get_post( absint( $_GET['post'] ) ) : null; // phpcs:ignore
	if ( $p && 'front' === gf_post_where( $p ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );

/* ---------- cities / care types ---------- */
add_action( 'seniorliving_edit_form', function ( $term ) {
	foreach ( gf_groups_on( 'term' ) as $g ) {
		echo '<div class="gf-panel"><h2>' . esc_html( $g['title'] ) . '</h2>';
		wp_nonce_field( 'gf_save', 'gf_nonce' );
		gf_draw_group( $g, 'term:' . $term->term_id );
		echo '</div>';
	}
} );
add_action( 'edited_seniorliving', function ( $id ) {
	if ( ! isset( $_POST['gf_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['gf_nonce'] ), 'gf_save' ) || ! current_user_can( 'edit_term', $id ) ) {
		return;
	}
	foreach ( gf_posted( 'term' ) as $k => $v ) {
		update_term_meta( $id, "gf_$k", wp_slash( $v ) );
	}
} );

/* ---------- site options ---------- */
add_action( 'admin_menu', function () {
	add_menu_page( 'הגדרות האתר', 'הגדרות האתר', 'manage_options', 'gf-options', 'gf_options_page', 'dashicons-admin-customizer', 3 );
} );

function gf_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['gf_nonce'] ) && check_admin_referer( 'gf_save', 'gf_nonce' ) ) {
		update_option( 'gf_options', array_merge( get_option( 'gf_options', array() ), gf_posted( 'options' ) ) );
		echo '<div class="notice notice-success"><p>ההגדרות נשמרו.</p></div>';
	}
	echo '<div class="wrap"><h1>הגדרות האתר</h1><form method="post">';
	wp_nonce_field( 'gf_save', 'gf_nonce' );
	foreach ( gf_groups_on( 'options' ) as $g ) {
		echo '<div class="gf-panel"><h2>' . esc_html( $g['title'] ) . '</h2>';
		gf_draw_group( $g, null );
		echo '</div>';
	}
	submit_button( 'שמירה' );
	echo '</form></div>';
}

add_action( 'admin_enqueue_scripts', function () {
	$s = get_current_screen();
	if ( ! $s || ! ( in_array( $s->base, array( 'post', 'term' ), true ) || 'toplevel_page_gf-options' === $s->base ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'gf-admin', GF_URI . '/assets/css/admin.css', array(), GF_VER );
	wp_enqueue_script( 'gf-admin', GF_URI . '/assets/js/admin.js', array( 'jquery', 'jquery-ui-sortable' ), GF_VER, true );
} );
