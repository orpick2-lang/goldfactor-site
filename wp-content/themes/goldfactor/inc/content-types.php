<?php
defined( 'ABSPATH' ) || exit;

/**
 * On the live site "nursing" and "seniorliving" already exist (registered by a plugin).
 * They are registered here only if nobody else did, with the same addresses.
 */
add_action( 'init', function () {
	if ( ! post_type_exists( 'nursing' ) ) {
		register_post_type( 'nursing', array(
			'labels'       => array( 'name' => 'בתי אבות', 'singular_name' => 'בית אבות', 'add_new_item' => 'הוספת בית אבות', 'edit_item' => 'עריכת בית אבות', 'search_items' => 'חיפוש בתי אבות', 'not_found' => 'לא נמצאו בתי אבות' ),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-building',
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'nursing', 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ),
		) );
	}
	if ( ! taxonomy_exists( 'seniorliving' ) ) {
		register_taxonomy( 'seniorliving', 'nursing', array(
			'labels'            => array( 'name' => 'ערים וסוגי טיפול', 'singular_name' => 'עיר / סוג טיפול', 'add_new_item' => 'הוספת עיר או סוג טיפול', 'edit_item' => 'עריכת עמוד', 'search_items' => 'חיפוש' ),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'seniorliving', 'with_front' => false ),
		) );
	}
	register_post_type( 'gf_lead', array(
		'labels'          => array( 'name' => 'פניות', 'singular_name' => 'פנייה', 'edit_item' => 'פנייה', 'not_found' => 'אין פניות' ),
		'public'          => false,
		'show_ui'         => true,
		'show_in_rest'    => false,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow', 'edit_posts' => 'manage_options', 'edit_others_posts' => 'manage_options', 'read_private_posts' => 'manage_options', 'delete_posts' => 'manage_options', 'delete_others_posts' => 'manage_options', 'delete_private_posts' => 'manage_options', 'edit_private_posts' => 'manage_options' ),
		'map_meta_cap'    => true,
	) );
}, 99 );

add_action( 'after_switch_theme', function () {
	update_option( 'gf_flush', 1 );
} );
add_action( 'init', function () {
	if ( get_option( 'gf_flush' ) ) {
		delete_option( 'gf_flush' );
		flush_rewrite_rules( false );
	}
}, 100 );
