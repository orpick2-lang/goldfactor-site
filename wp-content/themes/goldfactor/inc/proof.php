<?php
/** One wording everywhere: "אמנת השירות של גולד פקטור". Older texts say "אמנת שירות גולד פקטור". */
defined( 'ABSPATH' ) || exit;

function gf_proof( $t ) {
	if ( is_string( $t ) ) { // The client's wording: the list grew, so no number is named.
		$t = str_replace( 'בפגישת ייעוץ נתמקד בחמישה תחומים מרכזיים', 'בפגישת הייעוץ נתמקד במספר תחומים מרכזיים', $t );
		$t = preg_replace( '~(?<!\p{L})לחץ(?:/י)?((?:\s|&nbsp;|<[^<>]*>)+)כאן(?!\p{L})~u', 'לחצו$1כאן', $t ); // Always in the plural.
		$t = str_replace( 'רשת בטחון', 'רשת ביטחון', $t );
		if ( strpos( $t, 'reauth=1' ) ) { // A sign-in address that was once pasted as the link to Pillow.
			$t = preg_replace( '~href="[^"]*/pillow\?[^"]*reauth=1[^"]*"~', 'href="' . esc_url( home_url( '/pillow-booking/' ) ) . '"', $t );
		}
	}
	if ( ! is_string( $t ) || false === strpos( $t, 'אמנת שירות' ) ) {
		return $t;
	}
	return preg_replace(
		array( '~אמנת שירות(?: של)? גולד פקטור~u', '~>אמנת שירות<~u', '~תו איכות(</a>)? ואמנת שירות~u' ),
		array( 'אמנת השירות של גולד פקטור', '>אמנת השירות<', 'תו האיכות$1 ואמנת השירות' ),
		$t
	);
}
function gf_proof_deep( $v ) {
	return is_array( $v ) ? array_map( 'gf_proof_deep', $v ) : gf_proof( $v );
}
add_filter( 'gf_field', 'gf_proof_deep', 90 );
foreach ( array( 'term_description', 'seniorliving_description', 'widget_text', 'wp_nav_menu_items' ) as $gf_f ) {
	add_filter( $gf_f, 'gf_proof', 1 );
}
add_filter( 'the_content', 'gf_proof', 1 );
add_filter( 'the_content', 'gf_proof', 60 ); // words that a picture or a block adds
add_filter( 'wp_insert_post_data', function ( $d ) {
	if ( in_array( $d['post_type'], array( 'page', 'post', 'nursing' ), true ) ) {
		$d['post_content'] = wp_slash( gf_proof( wp_unslash( $d['post_content'] ) ) );
	}
	return $d;
}, 120 );
add_filter( 'wp_get_attachment_image_attributes', function ( $a ) {
	$a['alt'] = gf_proof( isset( $a['alt'] ) ? $a['alt'] : '' );
	return $a;
} );
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $gf_f ) {
	add_filter( $gf_f, 'gf_proof' );
}

/** Proofreading of the articles: seed/proof.json holds the corrections of each article, and the rules below hold for all of them. */
function gf_proof_words( $t ) {
	static $r = null;
	if ( null === $r ) {
		$r = array();
		foreach ( array(
			'חווית' => 'חוויית', 'חוית' => 'חוויית', 'התכנות' => 'היתכנות', 'בטחון' => 'ביטחון', 'שרותי' => 'שירותי', 'שרותים' => 'שירותים', 'הכרות' => 'היכרות', 'מימדים' => 'ממדים', 'סוגייה' => 'סוגיה',
			'קוגנטיבי' => 'קוגניטיבי', 'קוגנטיבית' => 'קוגניטיבית', 'עקרי' => 'עיקרי', 'שיעמום' => 'שעמום', 'זיקנה' => 'זקנה', 'ותיקים' => 'ותיקים', 'היתה' => 'הייתה', 'יפוי' => 'ייפוי', 'אפוטרופסים' => 'אפוטרופוסים',
			'אוכלוסיה' => 'אוכלוסייה', 'ציפיה' => 'ציפייה', 'שתיה' => 'שתייה', 'לעתים' => 'לעיתים', 'להנות' => 'ליהנות', 'להכנס' => 'להיכנס', 'להעזר' => 'להיעזר', 'לדוגמא' => 'לדוגמה', 'דוגמא' => 'דוגמה',
			'פרוייקט' => 'פרויקט', 'הדרדרות' => 'הידרדרות', 'מטיבה' => 'מיטיבה', 'פודקסט' => 'פודקאסט', 'עצמינו' => 'עצמנו', 'כסא' => 'כיסא', 'הינו' => 'הוא', 'הינה' => 'היא', 'לקרא' => 'לקרוא', 'תיעדוף' => 'תעדוף', 'תפישה' => 'תפיסה', 'שיתן' => 'שייתן', 'דלריום' => 'דליריום', 'מסויימת' => 'מסוימת', 'מצויינות' => 'מצוינות', 'עקריים' => 'עיקריים', 'חוויתו' => 'חווייתו', 'תהנו' => 'תיהנו', 'מזרון' => 'מזרן', 'שישאר' => 'שיישאר', 'בינכם' => 'ביניכם',
		) as $a => $b ) {
			$r[ '~(?<![\p{L}"\'])([והבלשמכ]{0,4})' . $a . '(?![\p{L}"])~u' ] = '$1' . $b;
		}
		unset( $r['~(?<![\p{L}"\'])([והבלשמכ]{0,4})ותיקים(?![\p{L}"])~u'] );
		$r += array(
			'~(?<=[\p{L}\d"\')%])(?:\s|&nbsp;)+([,;:!?]|\.(?!\.))(?=\s|&nbsp;|$|["\')])~u' => '$1', // no space before a mark
			'~(?<=[א-ת"\')])(?:\s|&nbsp;)+,(?=[א-ת"])~u' => ', ',
			'~(?<=[א-ת"\')]),(?=[א-ת])~u' => ', ',
			'~(?<=[א-ת])([!?])(?=[א-ת])~u' => '$1 ',
			'~\((?:\s|&nbsp;)+(?=\S)~u' => '(',
			'~(?<=[א-ת\d"])(?:\s|&nbsp;)+\)~u' => ')',
		);
	}
	return preg_replace( array_keys( $r ), array_values( $r ), $t );
}
function gf_proof_post( $html, $id, &$missed = null ) {
	static $all = null;
	if ( null === $all ) {
		$all = json_decode( (string) @file_get_contents( GF_DIR . '/seed/proof.json' ), true ); // phpcs:ignore
	}
	$id = isset( $all['texts'][ $id ] ) ? $id : $id + 100000; // the numbers in the file are of the working copy
	$like = function ( $w ) { // the same words, whatever the quotes, dashes and spaces
		$q = strtr( preg_quote( $w, '~' ), array( '"' => '(?:["“”״]|&quot;|&#8220;|&#8221;)', "'" => "['’׳]", '\\-' => '[-–]', '–' => '[-–]' ) );
		return '~' . preg_replace( '~\s+~u', '(?:\s|&nbsp;|\x{200b})+', $q ) . '~u';
	};
	foreach ( isset( $all['texts'][ $id ] ) ? $all['texts'][ $id ] : array() as $p ) {
		if ( false !== strpos( $p[1], $p[0] ) && preg_match( $like( $p[1] ), $html ) ) {
			continue; // already in
		}
		$h = preg_replace( $like( $p[0] ), strtr( $p[1], array( '\\' => '\\\\', '$' => '\$' ) ), $html, -1, $n );
		if ( null !== $h ) {
			$html = $h;
		}
		if ( ! $n && is_array( $missed ) ) {
			$missed[] = $p[0];
		}
	}
	$html = preg_replace( '~<style\b.*?</style>~s', '', $html );
	return implode( '', array_map( function ( $x ) {
		return '' === $x || '<' === $x[0] || '[' === $x[0] || preg_match( '~^\s*https?://~', $x ) ? $x : gf_proof_words( $x );
	}, preg_split( '~(<!--.*?-->|<[^>]*>|\[[a-z_]+[^\]]*\])~s', $html, -1, PREG_SPLIT_DELIM_CAPTURE ) ) );
}
function gf_proof_title( $id, $t ) {
	$all = json_decode( (string) @file_get_contents( GF_DIR . '/seed/proof.json' ), true ); // phpcs:ignore
	$id  = isset( $all['titles'][ $id ] ) ? $id : $id + 100000;
	return isset( $all['titles'][ $id ] ) ? $all['titles'][ $id ] : gf_proof_words( $t );
}
/** On the old site the words of an episode stood in its excerpt. Here they are part of the article: the opening, the film, and the rest. */
function gf_episode( $html, $id ) {
	static $all = null;
	if ( null === $all ) {
		$all = json_decode( (string) @file_get_contents( GF_DIR . '/seed/episodes.json' ), true ); // phpcs:ignore
	}
	$e = isset( $all[ $id ] ) ? $all[ $id ] : ( isset( $all[ $id + 100000 ] ) ? $all[ $id + 100000 ] : null );
	return ! $e || strpos( $html, 'gx-ep' ) ? $html : $e[0] . "\n\n" . trim( $html ) . ( $e[1] ? "\n\n" . $e[1] : '' );
}
/** Runs over all the articles (after the conversion, or again at any time: a correction that is already in does nothing). */
function gf_proof_all( $ids = array() ) {
	global $wpdb;
	$out = array();
	foreach ( get_posts( array( 'numberposts' => -1, 'post_status' => 'any' ) + ( $ids ? array( 'include' => $ids, 'post_type' => array( 'post', 'page' ) ) : array() ) ) as $p ) {
		$src  = (int) get_post_meta( $p->ID, '_gf_source_id', true ) ? (int) get_post_meta( $p->ID, '_gf_source_id', true ) : $p->ID;
		$miss = array();
		$c    = gf_episode( gf_proof_post( $p->post_content, $src, $miss ), $src );
		$t    = gf_proof_title( $src, $p->post_title );
		foreach ( array( 'gf_h1', 'gf_sub', 'gf_lead' ) as $k ) {
			$v = (string) get_post_meta( $p->ID, $k, true );
			if ( '' !== $v ) {
				$w = gf_proof_post( 'gf_h1' === $k && isset( $p->post_title ) && wp_strip_all_tags( $v ) === $p->post_title ? $t : $v, $src );
				$w !== $v && update_post_meta( $p->ID, $k, wp_slash( $w ) );
			}
		}
		if ( $c !== $p->post_content || $t !== $p->post_title ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $c, 'post_title' => $t ), array( 'ID' => $p->ID ) );
			clean_post_cache( $p->ID );
		}
		$out[ $p->ID ] = $miss;
	}
	return $out;
}
add_filter( 'the_title', function ( $t ) {
	return is_admin() ? $t : str_replace( 'רשת בטחון', 'רשת ביטחון', (string) $t );
} );
