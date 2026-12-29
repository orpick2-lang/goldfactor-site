<?php
defined( 'ABSPATH' ) || exit;

/** Read a field. $ctx: null = site options, 'term:ID' = term, int = post. */
function gf( $name, $ctx = null, $default = '' ) {
	if ( null === $ctx ) {
		$all = get_option( 'gf_options', array() );
		$v   = isset( $all[ $name ] ) ? $all[ $name ] : '';
	} elseif ( is_string( $ctx ) && 0 === strpos( $ctx, 'term:' ) ) {
		$v = get_term_meta( (int) substr( $ctx, 5 ), "gf_$name", true );
	} else {
		$v = get_post_meta( (int) $ctx, "gf_$name", true );
	}
	$v = ( '' === $v || null === $v || array() === $v ) ? $default : $v;
	/** Lets the migration read values from the fields that exist on the old site. */
	return apply_filters( 'gf_field', $v, $name, $ctx );
}

/** Rows of a repeater field, always an array. */
function gf_rows( $name, $ctx = null ) {
	$v = gf( $name, $ctx, array() );
	return is_array( $v ) ? $v : array();
}

/** One entry per line. */
function gf_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ), 'strlen' ) );
}

/** Site-relative links keep working on staging and on the live domain. */
function gf_url( $u ) {
	$u = trim( (string) $u );
	if ( '' === $u ) {
		return '';
	}
	// The questionnaire has its own page now; the sender details (ap, m ...) stay in the address.
	$u = preg_replace( '~^/pillow/?(?=\?|$)~', '/pillow-booking/', $u );
	if ( strpos( $u, 'reauth=1' ) && strpos( $u, '/pillow?' ) ) { // A sign-in address that was once pasted into two buttons.
		$u = '/pillow-booking/';
	}
	return ( '/' === $u[0] && '/' !== substr( $u, 1, 1 ) ) ? home_url( $u ) : $u;
}

function gf_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/** Rich text from the editor. */
function gf_rich( $html ) {
	return wp_kses_post( wpautop( (string) $html ) );
}

/** The channel on YouTube or the show on Spotify: their own mark (assets/img/app-*.svg, from the simple-icons set). */
function gf_app( $url ) {
	if ( preg_match( '~youtube\.com/(?:channel/|@|c/|playlist)~', (string) $url ) ) {
		return 'youtube';
	}
	return false !== strpos( (string) $url, 'open.spotify.com' ) ? 'spotify' : '';
}

function gf_btn( $label, $url, $kind = 'main', $attrs = '' ) {
	if ( ! $label || ! $url ) {
		return '';
	}
	$app = gf_app( $url );
	if ( $app ) {
		$svg = preg_replace( array( '~ role="img"~', '~<title>.*?</title>~' ), array( ' aria-hidden="true"', '' ), (string) file_get_contents( GF_DIR . "/assets/img/app-$app.svg" ) ); // phpcs:ignore
		return sprintf( '<a class="btn btn-app is-%s" href="%s" target="_blank" rel="noopener" %s>%s<span>%s</span></a>', $app, esc_url( $url ), $attrs, $svg, esc_html( $label ) );
	}
	return sprintf( '<a class="btn btn-%s" href="%s" %s>%s</a>', esc_attr( $kind ), esc_url( gf_url( $url ) ), $attrs, esc_html( $label ) );
}

function gf_img( $id, $size = 'large', $attr = array() ) {
	$id = (int) $id;
	if ( ! $id ) {
		return '';
	}
	return wp_get_attachment_image( $id, $size, false, $attr );
}

/** data-depth attribute, when the picture has a depth map (stored with the picture itself, so a replaced picture simply has none). */
function gf_depth( $id ) {
	$d = $id ? (int) get_post_meta( (int) $id, '_gf_depth', true ) : 0;
	$u = $d ? wp_get_attachment_url( $d ) : '';
	return $u ? ' data-depth="' . esc_url( $u ) . '"' : '';
}

function gf_yt_id( $v ) {
	$v = trim( (string) $v );
	if ( preg_match( '~(?:youtu\.be/|v=|embed/|shorts/)([\w-]{11})~', $v, $m ) ) {
		return $m[1];
	}
	return preg_match( '~^[\w-]{11}$~', $v ) ? $v : '';
}

/** A picture with a play button. The YouTube player loads only after a click. */
function gf_video( $video, $img_id, $title, $class = '' ) {
	$id = gf_yt_id( $video );
	if ( ! $id ) {
		return '';
	}
	$img = 'fam-main' === $class ? gf_img( $img_id, 'full', array( 'alt' => '', 'sizes' => '(max-width: 980px) 92vw, 960px' ) ) : gf_img( $img_id, 'medium_large', array( 'alt' => '', 'sizes' => '(max-width: 980px) 82vw, 560px' ) );
	if ( ! $img ) {
		$img = '<img src="https://i.ytimg.com/vi/' . esc_attr( $id ) . '/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" decoding="async">';
	}
	return sprintf(
		'<a class="yt %s" href="https://www.youtube.com/watch?v=%s" data-yt="%s" data-pop aria-label="%s">%s<span class="play">%s</span></a>',
		esc_attr( $class ), esc_attr( $id ), esc_attr( $id ), esc_attr( $title ), $img, gf_icon( 'play' )
	);
}

/** The YouTube id of the film on one of our own pages (a podcast episode), from its text. */
function gf_page_yt( $url ) {
	$id = url_to_postid( gf_url( $url ) );
	if ( ! $id ) { // An address of the page's own (inc/permalinks.php).
		$u  = trim( (string) wp_parse_url( gf_url( $url ), PHP_URL_PATH ), '/' );
		$at = $u ? get_posts( array( 'post_type' => array( 'post', 'page' ), 'numberposts' => 1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => 'custom_permalink', 'value' => array( $u, "$u/", rawurldecode( $u ), rawurldecode( $u ) . '/' ), 'compare' => 'IN' ) ) ) ) : array();
		$id = $at ? $at[0] : 0;
	}
	$p  = $id ? get_post( $id ) : null;
	return $p && preg_match( '~(?:youtu\.be/|v=|embed/)([\w-]{11})~', $p->post_content, $m ) ? $m[1] : '';
}

function gf_yt_pic( $id, $sizes ) {
	$b = 'https://i.ytimg.com/vi/' . $id;
	return sprintf( '<img src="%1$s/maxresdefault.jpg" srcset="%1$s/mqdefault.jpg 320w, %1$s/maxresdefault.jpg 1280w" sizes="%2$s" onerror="this.onerror=null;this.removeAttribute(\'srcset\');this.src=\'%1$s/hqdefault.jpg\'" alt="" width="1280" height="720" loading="lazy" decoding="async">', esc_attr( $b ), esc_attr( $sizes ) );
}

function gf_icon( $n ) {
	$i = array(
		'play'  => '<svg width="18" height="20" viewBox="0 0 18 20" fill="currentColor" aria-hidden="true"><path d="M3 1.500l13.500 8.500L3 18.500z"/></svg>',
		'pause' => '<svg width="18" height="18" viewBox="0 0 18 18" fill="currentColor" aria-hidden="true"><path class="i-pause" d="M4 2h3.5v14H4zM10.500 2H14v14h-3.500z"/><path class="i-play" d="M4 2l12 7-12 7z"/></svg>',
		'next'  => '<svg width="14" height="22" viewBox="0 0 14 22" fill="none" stroke="currentColor" stroke-width="2.500" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l8 8-8 8"/></svg>',
		'prev'  => '<svg width="14" height="22" viewBox="0 0 14 22" fill="none" stroke="currentColor" stroke-width="2.500" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 3l-8 8 8 8"/></svg>',
		'chev'  => '<svg class="chev" width="12" height="8" viewBox="0 0 12 8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M1 1.500l5 5 5-5"/></svg>',
		'menu'  => '<svg width="30" height="30" viewBox="0 0 30 30" fill="none" stroke="currentColor" stroke-width="2.500" stroke-linecap="round" aria-hidden="true"><path d="M4 8h22M4 15h22M4 22h22"/></svg>',
		'phone' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h4l2 5-2.500 1.800a12 12 0 0 0 5.700 5.700L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>',
		'wa'    => '<svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>',
		'hex'   => '<svg class="hex" width="22" height="24" viewBox="0 0 20 22" aria-hidden="true"><path d="M10 1l9 5v10l-9 5-9-5V6z" fill="#505763" stroke="#C89A45" stroke-width="2"/></svg>',
		'star'  => '<svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1l2.700 5.900 6.300.700-4.700 4.300 1.300 6.300L10 15l-5.600 3.200 1.300-6.300L1 7.600l6.300-.7z"/></svg>',
	);
	return isset( $i[ $n ] ) ? $i[ $n ] : '';
}

/** Is this entry still edited with Elementor? */
function gf_is_elementor( $post_id ) {
	return $post_id && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) && did_action( 'elementor/loaded' );
}

/** Breadcrumbs: Yoast's when they are switched on, otherwise the same trail as on the current site. */
function gf_crumbs() {
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		$y = yoast_breadcrumb( '', '', false );
		if ( $y ) {
			echo '<nav class="crumbs" aria-label="מיקום באתר">' . wp_kses_post( $y ) . '</nav>';
			return;
		}
	}
	$t = array( '<a href="' . esc_url( home_url( '/' ) ) . '">עמוד הבית</a>' );
	if ( is_singular( 'nursing' ) ) {
		$terms = get_the_terms( get_the_ID(), 'seniorliving' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$main = (int) apply_filters( 'gf_convert_term', (int) get_post_meta( get_the_ID(), '_yoast_wpseo_primary_seniorliving', true ) );
			usort( $terms, function ( $a, $b ) use ( $main ) { return ( $b->term_id === $main ) - ( $a->term_id === $main ); } );
			$t[] = '<a href="' . esc_url( get_term_link( $terms[0] ) ) . '">' . esc_html( $terms[0]->name ) . '</a>';
		}
	}
	$t[] = '<span aria-current="page">' . esc_html( is_tax() || is_category() || is_tag() ? single_term_title( '', false ) : ( is_singular() || is_home() ? get_the_title( get_queried_object_id() ) : '' ) ) . '</span>';
	echo '<nav class="crumbs" aria-label="מיקום באתר">' . implode( ' / ', $t ) . '</nav>'; // phpcs:ignore
}

/** A YouTube address alone in a paragraph becomes a light player (nothing loads from YouTube until it is clicked). */
function gf_bare_videos( $html ) {
	return preg_replace_callback( '~<p>\s*(?:<a[^>]*>)?\s*(https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?|shorts/|embed/)|youtu\.be/)[^\s<]+)\s*(?:</a>)?\s*</p>~i', function ( $m ) {
		return gf_yt_id( $m[1] ) ? gf_video( $m[1], 0, get_the_title(), 'wide16' ) : $m[0];
	}, (string) $html );
}
add_filter( 'the_content', function ( $c ) { return preg_replace( '~^\s*(https?://\S*(?:youtube\.com|youtu\.be)/\S+)\s*$~mi', '<p>$1</p>', $c ); }, 7 );
add_filter( 'the_content', 'gf_bare_videos', 12 );

/** Quality seal or service charter of a home. */
function gf_seal( $pid, $size = 'medium', $sizes = '88px' ) {
	$id = (int) gf( 'seal', $pid );
	if ( $id ) {
		return wp_get_attachment_image( $id, $size, false, array( 'class' => 'hm-seal', 'alt' => 'תו איכות Gold Factor', 'sizes' => $sizes ) );
	}
	$f = array( 'charter' => 'mark-charter', 'quality' => 'mark-seal', 'lux' => 'mark-seal' );
	$b = gf( 'badge', $pid );
	return isset( $f[ $b ] ) ? '<span class="hm-seal">' . file_get_contents( GF_DIR . '/assets/img/' . $f[ $b ] . '.svg' ) . '</span>' : ''; // phpcs:ignore
}

/** The home page's row for this service page, if it is one. */
function gf_service( $pid ) {
	$norm = function ( $u ) { return trim( rawurldecode( (string) wp_parse_url( $u, PHP_URL_PATH ) ), '/' ); };
	$me   = $norm( get_permalink( $pid ) );
	foreach ( gf_rows( 'services', (int) get_option( 'page_on_front' ) ) as $s ) {
		if ( $norm( $s['url'] ) === $me ) {
			return $s;
		}
	}
	return array();
}

/** The service pages, and Lux care, which is one of them but not on the list of the home page. */
function gf_is_service( $pid ) {
	return (bool) gf_service( $pid ) || false !== strpos( (string) get_permalink( $pid ), '/premium' );
}

/** Upright film pictures that are set on the home page, by YouTube id. */
function gf_film_pics() {
	static $r = null;
	if ( null === $r ) {
		$r = array();
		foreach ( gf_rows( 'fam_videos', (int) get_option( 'page_on_front' ) ) as $v ) {
			$r[ gf_yt_id( $v['video'] ) ] = (int) $v['image'];
		}
	}
	return $r;
}

/** A Pillow drawing on a 32 grid. */
function gf_pillow_mark() {
	return '<svg class="p-hex" viewBox="0 0 120 136" fill="none" aria-hidden="true"><path class="p-t" d="M60 4 114 35v66L60 132 6 101V35Z"/><path class="p-v" pathLength="100" d="M60 4 114 35v66L60 132 6 101V35Z"/></svg>';
}

/** Drawn emblem that suits a title. Used where an old cartoon or a plain logo card stood. */
function gf_topic( $t ) {
	$map = array(
		'ask'    => 'שאלות ותשובות', 'phone' => 'Pillow|מותאמים בצורה אישית',
		'gem'    => 'מלונא|פרימיום|יוקר|מדד הזהב|חווי|תרבות|הסטנדרט הגבוה',
		'mind'   => 'דמנציה|תשוש|אלצהיימר|שעמום', 'paper' => 'מגישים|מסמכ|תיק |נוהל|פיקוח|אפוטרופ|הצהרה|סל שירות|הגופים',
		'month'  => 'כמה זמן|תקופת|יום הקבלה|בבוקר', 'coins' => 'קוד|מימון|פיננס|מחיר|עלות|עלויות|קצבת|תשלום|השתתפות|תמורה|כלכל|משלמים',
		'guide'  => 'המדריך|מדריך',
		'people' => 'יחס צוות|זוג|הורים|הורה|משפח', 'medical' => 'מורכב|רפוא|פליאט|פצעי|נפילות|גריאטר|טיפול|מטפל',
		'bell' => 'שירות', 'scales' => 'השווא|ההבדל|דילמ|או בית',
		'shield' => 'מלחמה|מגן|להגן|ביטחון|בטחון|לעשן', 'pin' => 'ביקור|סיור|אזור', 'cup' => 'אוכל|מתכונ', 'move' => 'הסתגל|קליט|מעבר|נחיתה|פרידה|לעבור',
		'screen' => 'טכנולוג', 'talk' => 'פודקאסט|ראיון|שיחה|מארח|פרק|פורום|קוראים דרור', 'heart' => 'מתנות', 'city' => 'דיור מוגן|פתרונות', 'map' => 'מידע',
	);
	foreach ( $map as $k => $r ) {
		if ( preg_match( "~$r~u", $t ) ) {
			return $k;
		}
	}
	return 'house';
}

/** Old cartoons and plain logo cards: they are not shown as the picture of a page. */
function gf_dull_pic( $file ) {
	return (bool) preg_match( '~PillowBookingIcon|PillowQuestions|PillowWhatsapp|PillowSocial|GF-Icon|GF-drawer|GF-service|icon[34]\.png|Icon[12]\.png|Old-woman\.svg|GFicons_|מרכז-רב-דורי-לייעוץ|מרכז-מידע|מיצוי-זכויות-קוד|שאלון-השוואת|Grandma-and|Favicon~u', rawurldecode( basename( (string) $file ) ) );
}

/** The picture of an entry, or 0 when it is a cartoon or a logo card. */
function gf_pic_id( $pid ) {
	$t = (int) get_post_thumbnail_id( $pid );
	return $t && ! gf_dull_pic( (string) get_post_meta( $t, '_wp_attached_file', true ) . ' ' . wp_get_attachment_url( $t ) ) ? $t : 0;
}
function gf_topic_of( $pid ) {
	return gf( 'icon', $pid ) ? sanitize_key( gf( 'icon', $pid ) ) : gf_topic( get_the_title( $pid ) );
}

/** The emblem at the top of lists of homes and of pages without a picture. */
function gf_emblem() {
	return '<div class="seal" aria-hidden="true"><img src="' . esc_url( GF_URI . '/assets/img/rosette.svg' ) . '" alt="" width="500" height="500"><div class="seal-e">' . file_get_contents( GF_DIR . '/assets/img/emblem.svg' ) . '</div></div>'; // phpcs:ignore
}

/** The mark of a social network, chosen by the address of the link. */
function gf_social_icon( $url ) {
	$i = array(
		'facebook' => array( 'fb', '<path d="M13.700 22v-8.200h2.800l.450-3.400H13.700V8.250c0-.980.270-1.650 1.680-1.650H17.100V3.560A23 23 0 0 0 14.600 3.430c-2.480 0-4.180 1.510-4.180 4.290v2.680H7.600v3.400h2.820V22z"/>' ),
		'youtu'    => array( 'yt', '<path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>' ),
		'spotify'  => array( 'sp', '<path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/>' ),
	);
	foreach ( $i as $k => $v ) {
		if ( false !== strpos( $url, $k ) ) {
			return '<span class="so so-' . $v[0] . '"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $v[1] . '</svg></span>';
		}
	}
	return '';
}
