<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'gf-card', 720, 405, true );
	register_nav_menus( array(
		'primary'      => 'תפריט ראשי',
		'footer_pages' => 'פוטר: דפים חשובים',
		'footer_about' => 'פוטר: גולד פקטור',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$css = GF_DIR . '/assets/css/main.css';
	$js  = GF_DIR . '/assets/js/main.js';
	wp_enqueue_style( 'goldfactor', GF_URI . '/assets/css/main.css', array(), (string) filemtime( $css ) );
	if ( is_front_page() ) {
		wp_enqueue_style( 'goldfactor-home', GF_URI . '/assets/css/home.css', array( 'goldfactor' ), (string) filemtime( GF_DIR . '/assets/css/home.css' ) );
		wp_enqueue_script( 'goldfactor-scene', GF_URI . '/assets/js/scene.js', array(), (string) filemtime( GF_DIR . '/assets/js/scene.js' ), array( 'strategy' => 'defer', 'in_footer' => false ) );
	}
	if ( ! is_front_page() ) {
		wp_enqueue_style( 'goldfactor-inner', GF_URI . '/assets/css/inner.css', array( 'goldfactor' ), (string) filemtime( GF_DIR . '/assets/css/inner.css' ) );
		if ( is_singular() || is_home() || is_archive() ) {
			wp_enqueue_style( 'goldfactor-pages', GF_URI . '/assets/css/pages.css', array( 'goldfactor-inner' ), (string) filemtime( GF_DIR . '/assets/css/pages.css' ) );
		}
	}
	if ( is_page( 'pillow-booking' ) ) {
		wp_enqueue_style( 'goldfactor-pillow', GF_URI . '/assets/css/pillow.css', array( 'goldfactor' ), (string) filemtime( GF_DIR . '/assets/css/pillow.css' ) );
		wp_enqueue_script( 'goldfactor-pillow', GF_URI . '/assets/js/pillow.js', array(), (string) filemtime( GF_DIR . '/assets/js/pillow.js' ), array( 'strategy' => 'defer', 'in_footer' => false ) );
		return;
	}
	wp_enqueue_style( 'goldfactor-phone', GF_URI . '/assets/css/phone.css', array( 'goldfactor' ), (string) filemtime( GF_DIR . '/assets/css/phone.css' ), '(max-width:980px)' );
	wp_enqueue_script( 'goldfactor', GF_URI . '/assets/js/main.js', array(), (string) filemtime( $js ), array( 'strategy' => 'defer', 'in_footer' => false ) );
} );

add_action( 'wp_head', function () {
	echo '<script>document.documentElement.classList.add("js");document.documentElement.dataset.lead=' . wp_json_encode( rest_url( 'goldfactor/v1/lead' ) ) . '</script>' . "\n";
	echo '<link rel="preload" href="' . esc_url( GF_URI . '/assets/fonts/assistant-hebrew-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}, 1 );
