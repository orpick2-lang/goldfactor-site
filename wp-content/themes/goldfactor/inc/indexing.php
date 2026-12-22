<?php
/**
 * Search engines may see the site only on its real address.
 * Any other address (local, staging, a sub-folder copy) is closed: no crawling, no indexing, no sitemap.
 * Nothing to switch on at launch, so the live site can't stay blocked by mistake.
 */
defined( 'ABSPATH' ) || exit;

function gf_is_live() {
	$home = wp_parse_url( home_url( '/' ) );
	return in_array( strtolower( $home['host'] ?? '' ), array( 'goldfactor.co.il', 'www.goldfactor.co.il' ), true )
		&& empty( $home['port'] )
		&& '/' === ( $home['path'] ?? '/' )
		&& 'production' === wp_get_environment_type();
}

add_action( 'after_setup_theme', function () {
	if ( gf_is_live() ) {
		return;
	}
	$closed = 'noindex, nofollow, noarchive, nosnippet, noimageindex';
	add_action( 'send_headers', function () use ( $closed ) {
		header( "X-Robots-Tag: $closed", true );
	} );
	add_filter( 'wp_robots', function () {
		return array( 'noindex' => true, 'nofollow' => true, 'noarchive' => true, 'nosnippet' => true, 'noimageindex' => true );
	}, 999 );
	add_filter( 'wpseo_robots', function () use ( $closed ) {
		return $closed;
	}, 999 );
	add_filter( 'robots_txt', function () {
		return "User-agent: *\nDisallow: /\n";
	}, 999 );
	add_filter( 'wp_sitemaps_enabled', '__return_false', 999 );
	add_filter( 'wpseo_sitemap_index', '__return_empty_string', 999 );
	add_action( 'admin_notices', function () {
		echo '<div class="notice notice-info"><p>עותק עבודה: האתר בכתובת הזאת חסום למנועי חיפוש. בדומיין goldfactor.co.il החסימה לא פועלת.</p></div>';
	} );
} );
