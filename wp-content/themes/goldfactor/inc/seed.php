<?php
/**
 * First-time fill: puts the current site's texts into the new fields.
 * Fills empty fields only, never overwrites something that was already entered.
 */
defined( 'ABSPATH' ) || exit;

/** Demo picture => the original file in the site's media library. */
function gf_seed_originals() {
	return array(
		'care.jpg'   => '6t.jpg',
		'pillow.png' => 'pillow.png',
		'maria.jpg'  => 'maria.jpg',
		'trophy.jpg' => 'gold-factor-trophy-2027-617x1024.png',
		'gilboa.jpg' => 'גולד-פקטור-בית-גלבוע-גבעתיים-2024-8-1024x576.jpg',
		'sarid.jpg'  => 'בית-אבות-בית-הבריאות-קיבוץ-שריד-גולד-פקטור-2024-2-1024x575.jpg',
		'info-code.png'    => 'גולד-פקטור-מיצוי-זכויות-קוד.png',
		'info-compare.jpg' => 'שאלון-השוואת-בתי-אבות-סיעודיים-גולד-פקטור-e1638313271682.jpg',
		'info-podcast.jpg' => 'resized_image_1000x563.jpg',
		'share.png'        => 'sdfgsadgdsadgfsd-removebg-preview.png',
		'meon.jpg'   => 'בית-אבות-מעון-הרופא-בחיפה-14-2.jpg',
	);
}

function gf_seed_find( $file ) {
	global $wpdb;
	$base = preg_replace( '/(-\d+x\d+|-scaled)?\.\w+$/', '', $file );
	$ids  = $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id DESC LIMIT 20", '%' . $wpdb->esc_like( $base ) . '%' ) ); // phpcs:ignore
	foreach ( $ids as $id ) {
		$have = preg_replace( '/(-\d+x\d+|-scaled)?\.\w+$/', '', wp_basename( get_post_meta( $id, '_wp_attached_file', true ) ) );
		if ( $have === $base ) {
			return (int) $id;
		}
	}
	return 0;
}

function gf_seed_upload( $file, $alt ) {
	static $done = array();
	if ( isset( $done[ $file ] ) ) {
		return $done[ $file ];
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$tmp = wp_tempnam( $file );
	copy( GF_DIR . '/seed/images/' . $file, $tmp );
	$id = media_handle_sideload( array( 'name' => "gf-demo-$file", 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		return '';
	}
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	$map = GF_DIR . '/seed/depth/' . pathinfo( $file, PATHINFO_FILENAME ) . '.webp';
	if ( file_exists( $map ) ) {
		$tmp = wp_tempnam( 'depth' );
		copy( $map, $tmp );
		$d = media_handle_sideload( array( 'name' => 'gf-depth-' . basename( $map ), 'tmp_name' => $tmp ), 0 );
		if ( ! is_wp_error( $d ) ) {
			update_post_meta( $id, '_gf_depth', $d );
		}
	}
	return $done[ $file ] = $id;
}

/** Turns "@file.jpg|alt" into an attachment id. */
function gf_seed_images( $v, $demo, &$log ) {
	if ( is_array( $v ) ) {
		foreach ( $v as $k => $x ) {
			$v[ $k ] = gf_seed_images( $x, $demo, $log );
		}
		return $v;
	}
	if ( ! is_string( $v ) || '' === $v || '@' !== $v[0] ) {
		return $v;
	}
	list( $file, $alt ) = array_pad( explode( '|', substr( $v, 1 ), 2 ), 2, '' );
	$orig = gf_seed_originals();
	$id   = isset( $orig[ $file ] ) ? gf_seed_find( $orig[ $file ] ) : 0;
	if ( $id ) {
		return $id;
	}
	if ( file_exists( GF_DIR . '/seed/images/' . $file ) && $demo || preg_match( '~^(s|svc|hero)-~', $file ) ) {
		$log[] = "תמונה זמנית, כדאי להחליף: $file";
		return gf_seed_upload( $file, $alt );
	}
	$log[] = "תמונה לא נמצאה בספריית המדיה: $file";
	return '';
}

function gf_seed_menu( $location, $name, $items, &$log ) {
	$loc = get_nav_menu_locations();
	if ( ! empty( $loc[ $location ] ) && wp_get_nav_menu_object( $loc[ $location ] ) ) {
		return;
	}
	$menu = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu ) ) {
		$log[] = "תפריט לא נוצר: $name";
		return;
	}
	$add = function ( $list, $parent ) use ( &$add, $menu ) {
		foreach ( $list as $i ) {
			$id = wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $i['title'], 'menu-item-url' => gf_url( $i['url'] ), 'menu-item-parent-id' => $parent, 'menu-item-type' => 'custom', 'menu-item-status' => 'publish' ) );
			if ( ! empty( $i['kids'] ) && ! is_wp_error( $id ) ) {
				$add( $i['kids'], $id );
			}
		}
	};
	$add( $items, 0 );
	$loc[ $location ] = $menu;
	set_theme_mod( 'nav_menu_locations', $loc );
}

/** @return string[] things worth a look */
function gf_seed_run( $demo = false ) {
	$log  = array();
	$data = json_decode( (string) file_get_contents( GF_DIR . '/seed/content.json' ), true ); // phpcs:ignore

	$opt = get_option( 'gf_options', array() );
	foreach ( $data['options'] as $k => $v ) {
		if ( empty( $opt[ $k ] ) ) {
			$opt[ $k ] = gf_seed_images( $v, $demo, $log );
		}
	}
	update_option( 'gf_options', $opt );

	$put = function ( $type, $id, $fields ) use ( $demo, &$log ) {
		foreach ( $fields as $k => $v ) {
			if ( '' === get_metadata( $type, $id, "gf_$k", true ) ) {
				update_metadata( $type, $id, "gf_$k", wp_slash( gf_seed_images( $v, $demo, $log ) ) );
			}
		}
	};
	$front = (int) get_option( 'page_on_front' );
	if ( $front ) {
		$put( 'post', $front, $data['home'] );
	} else {
		$log[] = 'לא הוגדר עמוד בית קבוע (הגדרות > קריאה).';
	}
	$rating = get_page_by_path( trim( $data['options']['rating_url'], '/' ) );
	if ( $rating ) {
		$put( 'post', $rating->ID, $data['rating'] );
		update_post_meta( $rating->ID, '_wp_page_template', 'template-rating.php' );
	} else {
		$log[] = 'עמוד הדירוג לא נמצא.';
	}
	$holon = get_term_by( 'slug', 'holon', 'seniorliving' );
	if ( $holon ) {
		$put( 'term', $holon->term_id, $data['holon'] );
	}
	gf_seed_menu( 'primary', 'גולד פקטור - ראשי', $data['menus']['primary'], $log );
	gf_seed_menu( 'footer_pages', 'גולד פקטור - דפים חשובים', $data['menus']['footer_pages'], $log );
	gf_seed_menu( 'footer_about', 'גולד פקטור - אודות', $data['menus']['footer_about'], $log );
	return array_values( array_unique( $log ) );
}

add_action( 'admin_menu', function () {
	add_submenu_page( 'gf-options', 'מילוי ראשוני', 'מילוי ראשוני', 'manage_options', 'gf-seed', function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="wrap"><h1>מילוי ראשוני</h1>';
		if ( isset( $_POST['gf_seed'] ) && check_admin_referer( 'gf_seed' ) ) {
			$log = gf_seed_run();
			echo '<div class="notice notice-success"><p>השדות הריקים מולאו.</p></div>';
			if ( $log ) {
				echo '<ul class="ul-disc"><li>' . implode( '</li><li>', array_map( 'esc_html', $log ) ) . '</li></ul>'; // phpcs:ignore
			}
		}
		echo '<p>ממלא את השדות החדשים בטקסטים שהיו באתר. שדה שכבר יש בו תוכן לא משתנה.</p><form method="post">';
		wp_nonce_field( 'gf_seed' );
		echo '<p><button class="button button-primary" name="gf_seed" value="1">מילוי השדות הריקים</button></p></form></div>';
	} );
}, 11 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'goldfactor seed', function ( $a, $flags ) {
		foreach ( gf_seed_run( ! empty( $flags['demo'] ) ) as $l ) {
			WP_CLI::log( $l );
		}
		WP_CLI::success( 'Seeded.' );
	} );
}
