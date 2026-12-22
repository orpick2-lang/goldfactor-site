<?php
/** Local demo only: wp eval-file tools/demo.php <image-folder>. Creates pages, cities and sample homes. */
if ( ! defined( 'WP_CLI' ) || 'local' !== wp_get_environment_type() ) { exit( "Local sites only.\n" ); }
$page = function ( $title, $slug, $body = '' ) { $p = get_page_by_path( $slug ); return $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $body ) ); };
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $page( 'עמוד הבית', 'home' ) );
$page( 'דירוג בתי אבות', 'דירוג-בתי-אבות' );
$page( 'עמוד לדוגמה', 'sample', "<p>פסקה לבדיקת עמוד רגיל.</p><h2>כותרת משנה</h2><p>טקסט נוסף.</p>" );
foreach ( array( 'holon' => 'בית אבות בחולון', 'rishon-lezion' => 'בית אבות בראשון לציון', 'nursing-home' => 'בית אבות סיעודי', 'assisted-living' => 'דיור תומך', 'memory-care' => 'בתי אבות לתשושי נפש', 'center' => 'רשימת בתי אבות במרכז', 'shfela' => 'בתי אבות בשפלה', 'tel-aviv' => 'בתי אבות בתל אביב', 'sharon' => 'בתי אבות בשרון', 'north' => 'בתי אבות בצפון', 'haifa' => 'בתי אבות בחיפה והקריות', 'jerusalem' => 'בתי אבות בירושלים' ) as $s => $n ) { if ( ! term_exists( $s, 'seniorliving' ) ) { wp_insert_term( $n, 'seniorliving', array( 'slug' => $s ) ); } }
require_once ABSPATH . 'wp-admin/includes/image.php'; require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php';
$img = function ( $f ) use ( $args ) { $t = wp_tempnam( $f ); copy( "$args[0]/$f", $t ); return media_handle_sideload( array( 'name' => $f, 'tmp_name' => $t ), 0 ); };
foreach ( json_decode( file_get_contents( __DIR__ . '/demo-homes.json' ), true ) as $n => $h ) {
	if ( get_page_by_path( $h['slug'], OBJECT, 'nursing' ) ) { continue; }
	$id = wp_insert_post( array( 'post_type' => 'nursing', 'post_status' => 'publish', 'post_title' => $h['title'], 'post_name' => $h['slug'], 'menu_order' => $n ) );
	set_post_thumbnail( $id, $img( $h['img'] . '.jpg' ) );
	update_post_meta( $id, 'gf_city_label', $h['city'] );
	wp_set_object_terms( $id, array( 'holon', 'center', false !== strpos( $h['title'], 'דמנציה' ) ? 'memory-care' : ( 0 === strpos( $h['title'], 'דיור תומך' ) ? 'assisted-living' : 'nursing-home' ) ), 'seniorliving' );
	if ( 'lichak-azor' === $h['slug'] ) {
		$d = json_decode( file_get_contents( __DIR__ . '/demo-azor.json' ), true );
		wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $d['content'] ) ) );
		foreach ( $d['fields'] as $k => $v ) { update_post_meta( $id, "gf_$k", wp_slash( $v ) ); }
		update_post_meta( $id, 'gf_gallery', array_map( $img, array( 'azor.jpg', 'dagan.jpg', 'balev.jpg', 'rishonim.jpg', 'lux.jpg' ) ) );
	}
}
flush_rewrite_rules();
