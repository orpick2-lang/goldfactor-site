<?php
/**
 * Titles, descriptions and share tags.
 * Yoast SEO prints them, exactly as on the current site. If Yoast is ever switched off, the same saved values are printed from here,
 * so no page loses its title, description, canonical address or share picture.
 */
defined( 'ABSPATH' ) || exit;

function gf_yoast_on() {
	return defined( 'WPSEO_VERSION' );
}

/** The patterns that are set in Yoast on the site. */
function gf_seo_patterns() {
	return apply_filters( 'gf_seo_patterns', array(
		'title'   => '%%title%% %%sep%% %%sitename%%',
		'page'    => 'קבלו פרטים על %%title%%. גולד פקטור היא לא עוד חברת ייעוץ לבתי אבות. אנחנו המקום שבו משפחות מוצאות את הדרך לשמור על הורים מאושרים, בטוחים ועצמאיים',
		'nursing' => 'הכנסו לפרטים וצפיה בדירוג גולד פקטור של %%title%%. לבחור בית חדש ליקרים לכם, זו משימה לא קלה, יחד, נמצא עבורכם את הפתרון המתאים ביותר!',
		'post'    => 'הכנסו לקריאת הפוסט %%title%% באתר גולד פקטור המעודד מצויינות בחוויות השירות והטיפול המוענקים בבתי האבות בישראל',
		'term'    => 'הכנסו למציאת בית אבות בקטגוריית %%title%%. גולד פקטור - ליווי וייעוץ מומחים להתאמת פתרונות דיור מומלצים',
	) );
}

function gf_seo_fill( $s, $title, $excerpt = '' ) {
	$p = (int) get_query_var( 'paged' );
	$s = strtr( (string) $s, array( '%%title%%' => $title, '%%term_title%%' => $title, '%%sep%%' => '|', '%%sitename%%' => get_bloginfo( 'name' ), '%%page%%' => $p > 1 ? "עמוד $p" : '', '%%excerpt%%' => $excerpt ) );
	return trim( preg_replace( '~\s+~u', ' ', wp_strip_all_tags( html_entity_decode( $s, ENT_QUOTES, 'UTF-8' ) ) ) );
}

/** Everything about the current page. */
function gf_seo() {
	static $r = null;
	if ( null !== $r ) {
		return $r;
	}
	$pat = gf_seo_patterns();
	$r   = array( 'title' => '', 'desc' => '', 'type' => 'article', 'url' => '', 'image' => 0, 'robots' => '' );
	$id  = is_singular() || is_home() ? (int) get_queried_object_id() : 0;
	if ( $id ) {
		$m = function ( $k ) use ( $id ) { return (string) get_post_meta( $id, "_yoast_wpseo_$k", true ); };
		$t = get_post_field( 'post_title', $id );
		$x = get_post_type( $id );
		$e = has_excerpt( $id ) ? get_the_excerpt( $id ) : '';
		$r['title']    = gf_seo_fill( $m( 'title' ) ? $m( 'title' ) : $pat['title'], $t );
		$r['desc']     = gf_seo_fill( $m( 'metadesc' ) ? $m( 'metadesc' ) : ( isset( $pat[ $x ] ) ? $pat[ $x ] : '' ), $t, $e );
		$r['og_title'] = gf_seo_fill( $m( 'opengraph-title' ), $t );
		$r['og_desc']  = gf_seo_fill( $m( 'opengraph-description' ), $t, $e );
		$r['tw_title'] = gf_seo_fill( $m( 'twitter-title' ), $t );
		$r['tw_desc']  = gf_seo_fill( $m( 'twitter-description' ), $t, $e );
		$r['tw_image'] = $m( 'twitter-image' );
		$r['url']      = $m( 'canonical' ) ? $m( 'canonical' ) : ( (int) get_option( 'page_on_front' ) === $id ? home_url( '/' ) : trailingslashit( get_permalink( $id ) ) );
		$r['type']     = is_front_page() ? 'website' : 'article';
		$r['image']    = $m( 'opengraph-image-id' ) ? (int) apply_filters( 'gf_convert_id', (int) $m( 'opengraph-image-id' ) ) : (int) get_post_thumbnail_id( $id );
		$r['noindex']  = '1' === $m( 'meta-robots-noindex' );
		$r['nofollow'] = '1' === $m( 'meta-robots-nofollow' );
		$r['mod']      = get_post_modified_time( 'c', true, $id );
		$r['pub']      = 'post' === $x ? get_post_time( 'c', true, $id ) : '';
		$r['author']   = 'post' === $x ? ( get_post_meta( $id, '_gf_author', true ) ?: get_the_author_meta( 'display_name', get_post_field( 'post_author', $id ) ) ) : '';
		$r['read']     = (int) $m( 'estimated-reading-time-minutes' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$t          = get_queried_object();
		$all        = get_option( 'wpseo_taxonomy_meta', array() );
		$y          = isset( $all[ $t->taxonomy ][ $t->term_id ] ) ? $all[ $t->taxonomy ][ $t->term_id ] : array();
		$g          = function ( $k ) use ( $y, $t ) { return gf_seo_fill( isset( $y[ "wpseo_$k" ] ) ? $y[ "wpseo_$k" ] : '', $t->name ); };
		$r['title'] = $g( 'title' ) ? $g( 'title' ) : gf_seo_fill( $pat['title'], $t->name );
		$r['desc']  = $g( 'desc' ) ? $g( 'desc' ) : gf_seo_fill( $pat['term'], $t->name );
		$r['og_title'] = $g( 'opengraph-title' );
		$r['og_desc']  = $g( 'opengraph-description' );
		$r['tw_title'] = $g( 'twitter-title' );
		$r['tw_desc']  = $g( 'twitter-description' );
		$r['image']    = isset( $y['wpseo_opengraph-image-id'] ) ? (int) $y['wpseo_opengraph-image-id'] : (int) gf( 'share_term' );
		$r['url']      = get_term_link( $t );
	}
	return $r;
}

/** Share picture: the size the site uses today, up to 1000 pixels. */
function gf_seo_image( $id ) {
	$m = $id ? wp_get_attachment_metadata( $id ) : array();
	$u = $id ? wp_get_attachment_url( $id ) : '';
	if ( ! $u || empty( $m['width'] ) ) {
		return $u ? array( $u, 0, 0, get_post_mime_type( $id ) ) : array();
	}
	$b = array( $u, (int) $m['width'], (int) $m['height'], get_post_mime_type( $id ) );
	if ( $m['width'] > 1000 || $m['height'] > 1000 ) {
		foreach ( isset( $m['sizes'] ) ? $m['sizes'] : array() as $s ) {
			if ( 1000 === max( (int) $s['width'], (int) $s['height'] ) && abs( $s['width'] / $s['height'] - $m['width'] / $m['height'] ) < .02 ) {
				$b = array( dirname( $u ) . '/' . $s['file'], (int) $s['width'], (int) $s['height'], $s['mime-type'] );
			}
		}
	}
	return $b;
}

add_filter( 'pre_get_document_title', function ( $t ) {
	if ( gf_yoast_on() || is_404() || is_search() ) {
		return $t;
	}
	$s = gf_seo();
	return $s['title'] ? $s['title'] : $t;
}, 20 );

add_filter( 'wp_robots', function ( $r ) {
	if ( gf_yoast_on() ) {
		return $r;
	}
	$s = gf_seo();
	if ( ! empty( $s['noindex'] ) ) {
		return array( 'noindex' => true ) + ( empty( $s['nofollow'] ) ? array( 'follow' => true ) : array( 'nofollow' => true ) );
	}
	return array( 'index' => true, 'follow' => true, 'max-image-preview' => 'large', 'max-snippet' => '-1', 'max-video-preview' => '-1' ) + $r;
}, 15 );

add_action( 'wp', function () {
	if ( ! gf_yoast_on() && ( is_singular() || is_home() || is_tax() ) ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

add_action( 'wp_head', function () {
	foreach ( gf_lines( gf( 'verify' ) ) as $c ) {
		printf( "<meta name=\"google-site-verification\" content=\"%s\">\n", esc_attr( $c ) );
	}
	if ( gf_yoast_on() ) {
		return;
	}
	$s = gf_seo();
	if ( ! $s['title'] ) {
		return;
	}
	$out = function ( $attr, $k, $v ) {
		if ( '' !== (string) $v ) {
			printf( "<meta %s=\"%s\" content=\"%s\">\n", $attr, esc_attr( $k ), esc_attr( gf_proof( $v ) ) ); // phpcs:ignore
		}
	};
	$e = function ( $k ) use ( $s ) { return isset( $s[ $k ] ) ? $s[ $k ] : ''; };
	$out( 'name', 'description', $s['desc'] );
	if ( empty( $s['noindex'] ) ) {
		echo '<link rel="canonical" href="' . esc_url( $s['url'] ) . '">' . "\n";
	}
	$out( 'property', 'og:locale', 'he_IL' );
	$out( 'property', 'og:type', $s['type'] );
	$out( 'property', 'og:title', $e( 'og_title' ) ? $e( 'og_title' ) : $s['title'] );
	$out( 'property', 'og:description', $e( 'og_desc' ) ? $e( 'og_desc' ) : $s['desc'] );
	$out( 'property', 'og:url', $s['url'] );
	$out( 'property', 'og:site_name', get_bloginfo( 'name' ) );
	if ( $e( 'mod' ) && ! is_home() ) {
		$out( 'property', 'article:publisher', gf( 'fb_page' ) );
		$out( 'property', 'article:published_time', $e( 'pub' ) );
		$out( 'property', 'article:modified_time', $e( 'mod' ) );
	}
	$i = gf_seo_image( $s['image'] ? $s['image'] : (int) gf( 'share_image' ) );
	if ( $i ) {
		$out( 'property', 'og:image', $i[0] );
		$out( 'property', 'og:image:width', $i[1] ? $i[1] : '' );
		$out( 'property', 'og:image:height', $i[2] ? $i[2] : '' );
		$out( 'property', 'og:image:type', $i[3] );
	}
	$out( 'name', 'author', $e( 'author' ) );
	$out( 'name', 'twitter:card', 'summary_large_image' );
	$out( 'name', 'twitter:title', $e( 'tw_title' ) );
	$out( 'name', 'twitter:description', $e( 'tw_desc' ) );
	$out( 'name', 'twitter:image', $e( 'tw_image' ) );
	$lab = array();
	if ( $e( 'author' ) ) {
		$lab[] = array( 'נכתב על יד', $e( 'author' ) );
	}
	if ( $e( 'read' ) ) {
		$lab[] = array( 'זמן קריאה מוערך', 1 === $e( 'read' ) ? 'דקה1' : $e( 'read' ) . ' דקות' );
	}
	foreach ( $lab as $n => $l ) {
		$out( 'name', 'twitter:label' . ( $n + 1 ), $l[0] );
		$out( 'name', 'twitter:data' . ( $n + 1 ), $l[1] );
	}
}, 3 );

/** Structured data that used to sit inside a page (questions and answers). */
add_action( 'wp_head', function () {
	$j = is_singular() ? get_post_meta( get_queried_object_id(), 'gf_schema', true ) : '';
	$d = $j ? json_decode( $j, true ) : null;
	if ( $d ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $d, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n"; // phpcs:ignore
	}
}, 30 );

/** Article categories open the information centre, as today. */
add_action( 'template_redirect', function () {
	$p = (int) get_option( 'page_for_posts' );
	if ( is_category() && $p ) {
		wp_safe_redirect( get_permalink( $p ), 301 );
		exit;
	}
} );
