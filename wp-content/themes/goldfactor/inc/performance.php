<?php
defined( 'ABSPATH' ) || exit;

/* Emoji script, embeds, generator tags: not used on this site. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
} );

/** Pages drawn only from our fields. */
function gf_is_lean() {
	if ( is_front_page() || is_page_template( 'template-rating.php' ) || is_tax( 'seniorliving' ) ) {
		return true;
	}
	return is_singular( 'nursing' ) && ! gf_is_elementor( get_queried_object_id() ) && ! has_blocks( get_queried_object_id() );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! gf_is_lean() ) {
		return;
	}
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles', 'elementor-frontend', 'elementor-icons', 'elementor-common', 'e-animations' ) as $h ) {
		wp_dequeue_style( $h );
	}
}, 100 );

/* New uploads: smaller sizes are created as WebP. The original stays as it was uploaded. */
add_filter( 'image_editor_output_format', function ( $f ) {
	if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		$f['image/jpeg'] = 'image/webp';
		$f['image/png']  = 'image/webp';
	}
	return $f;
} );

/* YouTube embeds inside old page content: load near the screen only. */
add_filter( 'the_content', function ( $html ) {
	return preg_replace( '~<iframe(?![^>]*\bloading=)([^>]*(?:youtube|youtu\.be)[^>]*)>~i', '<iframe loading="lazy"$1>', $html );
}, 20 );

add_filter( 'wp_editor_set_quality', function ( $q, $mime ) {
	return 'image/webp' === $mime ? 86 : $q;
}, 10, 2 );
