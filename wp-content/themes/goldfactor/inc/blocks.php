<?php
/** What ordinary block content needs from the theme: light videos, forms, article lists, clean output. */
defined( 'ABSPATH' ) || exit;

add_shortcode( 'gf_form', function ( $a ) {
	static $n = 0;
	$n++;
	$a = shortcode_atts( array( 'title' => '', 'lead' => '', 'button' => '' ), $a );
	$b = array( 'id' => 1 === $n ? 'form' : "form-$n", 'class' => 'mist' );
	foreach ( array( 'title' => 'title', 'lead' => 'lead', 'button' => 'btn' ) as $k => $v ) {
		if ( $a[ $k ] ) {
			$b[ $v ] = html_entity_decode( $a[ $k ], ENT_QUOTES, 'UTF-8' );
		}
	}
	ob_start();
	gf_form( 'fi', $b );
	return preg_replace( '~\s*\n\s*~', ' ', ob_get_clean() );
} );

/** [gf_posts cat="133,1"]: articles, newest first. */
add_shortcode( 'gf_posts', function ( $a ) {
	$a = shortcode_atts( array( 'cat' => '', 'n' => 300 ), $a );
	$q = get_posts( array( 'post_type' => 'post', 'numberposts' => (int) $a['n'], 'category' => $a['cat'] ) );
	ob_start();
	if ( count( $q ) > 45 ) { // A whole library: with topics and a search of its own.
		get_template_part( 'parts/hub', null, array( 'posts' => $q ) );
		return preg_replace( '~\s*\n\s*~', ' ', ob_get_clean() );
	}
	echo '<div class="cards three">';
	foreach ( $q as $p ) {
		get_template_part( 'parts/card', null, array( 'id' => $p->ID, 'tag' => 'h3', 'play' => '42' === $a['cat'] ) ); // 42: the podcast
	}
	echo '</div>';
	return preg_replace( '~\s*\n\s*~', ' ', ob_get_clean() );
} );

/** A YouTube block draws our own light player, with its caption. */
add_filter( 'render_block_core/embed', function ( $html, $b ) {
	$u = isset( $b['attrs']['url'] ) ? $b['attrs']['url'] : '';
	if ( ! gf_yt_id( $u ) ) {
		return $html;
	}
	$cap = preg_match( '~<figcaption[^>]*>(.*?)</figcaption>~s', $b['innerHTML'], $m ) ? $m[1] : '';
	$pics = gf_film_pics();
	$pic  = isset( $pics[ gf_yt_id( $u ) ] ) ? $pics[ gf_yt_id( $u ) ] : 0;
	return '<figure class="gx-vid' . ( $pic ? ' upright' : '' ) . '">' . gf_video( $u, $pic, $cap ? wp_strip_all_tags( $cap ) : get_the_title(), 'wide16' ) . ( $cap ? '<figcaption>' . wp_kses_post( $cap ) . '</figcaption>' : '' ) . '</figure>';
}, 10, 2 );

/** A group of cards with the class gx-slide is a row that slides, with arrows. YouTube links in it open on the page. */
add_filter( 'render_block_core/group', function ( $html, $b ) {
	if ( empty( $b['attrs']['className'] ) || ! preg_match( '~\bgx-slide\b~', $b['attrs']['className'] ) ) {
		return $html;
	}
	$html = preg_replace_callback( '~<a ([^>]*href="([^"]*youtube\.com/watch[^"]*)")~', function ( $m ) {
		return '<a data-pop data-yt="' . esc_attr( gf_yt_id( $m[2] ) ) . '" ' . $m[1];
	}, $html );
	return '<div class="slide" data-slide>' . preg_replace( '~^\s*<div ~', '<div tabindex="0" ', $html, 1 ) . '<button class="s-go" type="button" data-go="-1" aria-label="הקודם">' . gf_icon( 'next' ) . '</button><button class="s-go" type="button" data-go="1" aria-label="הבא">' . gf_icon( 'prev' ) . '</button><div class="s-dots" aria-hidden="true"></div></div>';
}, 10, 2 );

/** A table with the class gx-chart (name | percent) is drawn as bars. The numbers are edited in the table itself. */
function gf_chart( $html ) {
	preg_match_all( '~<tr>\s*<td[^>]*>(.*?)</td>\s*<td[^>]*>(.*?)</td>~s', $html, $m, PREG_SET_ORDER );
	$cap = preg_match( '~<figcaption[^>]*>(.*?)</figcaption>~s', $html, $c ) ? $c[1] : '';
	$v   = array_map( function ( $r ) { return (float) preg_replace( '~[^\d.]~', '', wp_strip_all_tags( $r[2] ) ); }, $m );
	$top = $v ? max( max( $v ), 1 ) : 1;
	$o   = '<figure class="chart"><table>' . ( $cap ? '<caption>' . wp_kses_post( $cap ) . '</caption>' : '' ) . '<tbody>';
	foreach ( $m as $i => $r ) {
		$name = wp_strip_all_tags( $r[1] );
		$name = preg_replace( '~^[\d,-]+~', '<bdi dir="ltr">$0</bdi>', esc_html( $name ) );
		$o   .= sprintf( '<tr%s style="--v:%s;--i:%d"><th scope="row">%s</th><td><i></i><b>%s</b></td></tr>', $v[ $i ] === (float) $top ? ' class="top"' : '', round( $v[ $i ] / $top, 4 ), $i, $name, esc_html( wp_strip_all_tags( $r[2] ) ) );
	}
	return $o . '</tbody></table></figure>';
}

/** Wide tables scroll inside their own frame. */
add_filter( 'render_block_core/table', function ( $html ) {
	if ( false !== strpos( $html, 'gx-chart' ) ) {
		return gf_chart( $html );
	}
	return str_replace( '<figure class="wp-block-table', '<figure tabindex="0" class="tbl wp-block-table', $html );
} );

/* No generated layout classes and styles: the theme's stylesheet does it all. */
remove_filter( 'render_block', 'wp_render_layout_support_flag', 10 );
remove_filter( 'render_block', 'wp_restore_group_inner_container', 10 );
remove_filter( 'render_block_core/group', 'wp_restore_group_inner_container', 10 );
add_filter( 'should_load_separate_core_block_assets', '__return_false' );
add_filter( 'should_load_block_assets_on_demand', '__return_false' );

/** Pages made of our own blocks need none of WordPress's block styles. */
function gf_is_converted( $id ) {
	return $id && get_post_meta( $id, '_gf_converted', true );
}

/** A vector picture has one file for every size. */
add_filter( 'wp_calculate_image_srcset', function ( $s, $size, $src ) {
	return preg_match( '~\.svg$~i', $src ) ? false : $s;
}, 10, 3 );

/** The editor shows the page close to how it looks on the site. */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
} );

/** The brand's mark was uploaded as small, coarse pictures. Wherever one of them stands in a text, the drawn mark is shown. */
add_filter( 'render_block_core/image', function ( $html ) {
	if ( ! preg_match( '~src="[^"]*(?:cropped-Favicon-NEW|/435)(?:-\d+x\d+)?\.png"~', $html ) ) {
		return $html;
	}
	$alt = preg_match( '~ alt="([^"]*)"~', $html, $m ) ? $m[1] : '';
	return '<figure class="wp-block-image gx-emb gx-mark"><img src="' . esc_url( GF_URI . '/assets/img/logo-mark.svg' ) . '" alt="' . $alt . '" width="240" height="272" loading="lazy" decoding="async"></figure>';
} );

/** A line that holds nothing but a link to a FlippingBook catalogue (cld.bz) becomes the catalogue itself, to leaf through on the page. */
add_filter( 'render_block_core/paragraph', function ( $html ) {
	if ( ! preg_match( '~^\s*<p[^>]*>\s*<a [^>]*href="(https://[\w.-]*cld\.bz/[\w/-]+)"[^>]*>([^<]+)</a>\s*</p>\s*$~u', $html, $m ) ) {
		return $html;
	}
	return '<figure class="gx-book"><div><iframe src="' . esc_url( $m[1] ) . '" title="' . esc_attr( wp_strip_all_tags( $m[2] ) ) . '" loading="lazy" allow="fullscreen; clipboard-write" allowfullscreen></iframe></div><figcaption><a href="' . esc_url( $m[1] ) . '" target="_blank" rel="noopener">' . $m[2] . '</a></figcaption></figure>';
} );

/** Leader dots between a line and its price: phones put the price on a line of its own. */
add_filter( 'the_content', function ( $c ) { return preg_replace( '~\s*(?:…\s*|\.{3,}\s*){2,}\.*|\s*\.{7,}\s*~u', '<span class="dots">$0</span>', $c ); }, 40 );

/** The old filter plugin's results shortcode (page /nursing/): every home, in our own cards. */
add_action( 'init', function () {
	if ( shortcode_exists( 'meta_data_filter_results' ) ) {
		return;
	}
	add_shortcode( 'meta_data_filter_results', function () {
		ob_start();
		echo '<div class="cards three">';
		foreach ( get_posts( array( 'post_type' => 'nursing', 'numberposts' => 60 ) ) as $p ) {
			get_template_part( 'parts/card', null, array( 'id' => $p->ID ) );
		}
		echo '</div>';
		return preg_replace( '~\s*\n\s*~', ' ', ob_get_clean() );
	} );
}, 20 );
