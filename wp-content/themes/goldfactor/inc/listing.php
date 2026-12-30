<?php
defined( 'ABSPATH' ) || exit;

/** Filter choices whose category exists on the site. */
function gf_choices( $key ) {
	static $c = array();
	if ( ! isset( $c[ $key ] ) ) {
		$c[ $key ] = array_values( array_filter( gf_rows( $key ), function ( $r ) {
			return ! empty( $r['slug'] ) && term_exists( $r['slug'], 'seniorliving' );
		} ) );
	}
	return $c[ $key ];
}

/** The visitor's current choice, limited to known values. */
function gf_picked() {
	$slugs = function ( $k ) { return wp_list_pluck( gf_choices( $k ), 'slug' ); };
	$care  = isset( $_GET['care'] ) && is_string( $_GET['care'] ) ? sanitize_title( wp_unslash( $_GET['care'] ) ) : ''; // phpcs:ignore
	$area  = isset( $_GET['area'] ) ? array_map( 'sanitize_title', array_filter( (array) wp_unslash( $_GET['area'] ), 'is_string' ) ) : array(); // phpcs:ignore
	return array(
		'care' => in_array( $care, $slugs( 'care' ), true ) ? $care : '',
		'area' => array_values( array_intersect( $area, $slugs( 'areas' ) ) ),
	);
}

function gf_is_filtered() {
	return isset( $_GET['care'] ) || isset( $_GET['area'] ); // phpcs:ignore
}

function gf_rating_query() {
	$p   = gf_picked();
	$tax = array( 'relation' => 'AND' );
	if ( $p['care'] ) {
		$tax[] = array( 'taxonomy' => 'seniorliving', 'field' => 'slug', 'terms' => $p['care'] );
	}
	if ( $p['area'] ) {
		$tax[] = array( 'taxonomy' => 'seniorliving', 'field' => 'slug', 'terms' => $p['area'], 'operator' => 'IN' );
	}
	return new WP_Query( array(
		'post_type'      => 'nursing',
		'post_status'    => 'publish',
		'posts_per_page' => 12, // Full rows of three and of two.
		'paged'          => max( 1, (int) get_query_var( 'paged' ) ),
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'tax_query'      => count( $tax ) > 1 ? $tax : array(), // phpcs:ignore
	) );
}

/** One choice only: go to the category's own page, the address Google already knows. */
add_action( 'template_redirect', function () {
	if ( ! is_page_template( 'template-rating.php' ) || ! gf_is_filtered() || get_query_var( 'paged' ) ) {
		return;
	}
	$p    = gf_picked();
	$only = array_merge( $p['care'] ? array( $p['care'] ) : array(), $p['area'] );
	if ( 1 === count( $only ) ) {
		$link = get_term_link( $only[0], 'seniorliving' );
		if ( ! is_wp_error( $link ) ) {
			wp_safe_redirect( $link, 302 );
			exit;
		}
	}
} );

/** Filtered lists stay out of Google, with or without Yoast. */
add_filter( 'wp_robots', function ( $r ) {
	if ( gf_is_filtered() ) {
		unset( $r['index'] );
		$r['noindex'] = true;
		$r['follow']  = true;
	}
	return $r;
}, 20 );
add_filter( 'wpseo_robots', function ( $r ) {
	return gf_is_filtered() ? 'noindex, follow' : $r;
} );

/** All homes of a city on one page, as today. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_tax( 'seniorliving' ) ) {
		$q->set( 'posts_per_page', 60 );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
} );

function gf_related( $post_id, $n = 3 ) {
	$own = array_filter( array_map( 'intval', explode( ',', (string) gf( 'also', $post_id ) ) ) );
	$own = $own ? get_posts( array( 'post_type' => 'nursing', 'post__in' => $own, 'orderby' => 'post__in', 'numberposts' => $n ) ) : array();
	if ( $own ) {
		return $own;
	}
	$terms = wp_get_post_terms( $post_id, 'seniorliving', array( 'fields' => 'ids' ) );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}
	return get_posts( array( 'post_type' => 'nursing', 'numberposts' => $n, 'post__not_in' => array( $post_id ), 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'tax_query' => array( array( 'taxonomy' => 'seniorliving', 'terms' => $terms ) ) ) ); // phpcs:ignore
}

/** Every home with the categories it stands in, parents included: id => slugs. In the order of the lists. */
function gf_home_terms() {
	$out = get_transient( 'gf_home_terms' );
	if ( is_array( $out ) ) {
		return $out;
	}
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'nursing', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) ) as $id ) {
		$out[ $id ] = array();
		$terms      = get_the_terms( $id, 'seniorliving' );
		foreach ( $terms && ! is_wp_error( $terms ) ? $terms : array() as $t ) {
			$out[ $id ][] = $t->slug;
			foreach ( get_ancestors( $t->term_id, 'seniorliving', 'taxonomy' ) as $up ) {
				$out[ $id ][] = get_term( $up )->slug;
			}
		}
		$out[ $id ] = array_values( array_unique( $out[ $id ] ) );
	}
	set_transient( 'gf_home_terms', $out, DAY_IN_SECONDS );
	return $out;
}

/** How many homes stand behind every option, given what is already chosen. */
function gf_facets( $base, $care, $area ) {
	$n = array_fill_keys( array_merge( wp_list_pluck( gf_choices( 'care' ), 'slug' ), wp_list_pluck( gf_choices( 'areas' ), 'slug' ) ), 0 );
	foreach ( gf_home_terms() as $have ) {
		if ( $base && ! in_array( $base, $have, true ) ) {
			continue;
		}
		if ( ! $area || array_intersect( $area, $have ) ) {
			foreach ( gf_choices( 'care' ) as $c ) {
				$n[ $c['slug'] ] += (int) in_array( $c['slug'], $have, true );
			}
		}
		if ( ! $care || in_array( $care, $have, true ) ) {
			foreach ( gf_choices( 'areas' ) as $a ) {
				$n[ $a['slug'] ] += (int) in_array( $a['slug'], $have, true );
			}
		}
	}
	return $n;
}

/** All the cards at once, for the live filter. Asked for once, after the page has loaded. */
add_action( 'template_redirect', function () {
	if ( ! isset( $_GET['gf-homes'] ) ) { // phpcs:ignore
		return;
	}
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=600' );
	header( 'Content-Type: text/html; charset=utf-8' );
	$h = get_transient( 'gf_homes_html' );
	if ( ! is_string( $h ) ) {
		$h = '<meta name="robots" content="noindex, nofollow">';
		$rating = url_to_postid( gf_url( gf( 'rating_url' ) ) ); // The titles of the pages, for a list that changed in place.
		if ( $rating ) {
			$h .= '<p data-page="" data-n="' . esc_attr( get_the_title( $rating ) ) . '" data-h="' . esc_attr( gf( 'h1', $rating, get_the_title( $rating ) ) ) . '"></p>';
		}
		foreach ( array_merge( gf_choices( 'care' ), gf_choices( 'areas' ) ) as $c ) {
			$t  = get_term_by( 'slug', $c['slug'], 'seniorliving' );
			$h .= '<p data-page="' . esc_attr( $c['slug'] ) . '" data-n="' . esc_attr( gf_proof( $t->name ) ) . '" data-h="' . esc_attr( gf( 'h1', 'term:' . $t->term_id, $t->name ) ) . '"></p>';
		}
		foreach ( gf_home_terms() as $id => $have ) {
			ob_start();
			get_template_part( 'parts/card', null, array( 'id' => $id ) );
			$h .= '<div data-t="' . esc_attr( implode( ' ', $have ) ) . '">' . preg_replace( '~\s*\n\s*~', '', ob_get_clean() ) . "</div>\n";
		}
		set_transient( 'gf_homes_html', $h, DAY_IN_SECONDS );
	}
	echo $h; // phpcs:ignore
	exit;
}, 0 );

function gf_count( $n ) {
	$n = (int) $n;
	echo '<div class="found"><p class="count" role="status">' . ( 1 === $n ? 'בית אבות אחד' : '<b>' . esc_html( number_format_i18n( $n ) ) . '</b> בתי אבות' ) . '</p></div>';
}

/** Care types of one home: its own list, otherwise the care categories it belongs to. */
function gf_care_of( $post_id ) {
	$own = gf_lines( gf( 'suits', $post_id ) );
	if ( $own ) {
		return $own;
	}
	$terms = get_the_terms( $post_id, 'seniorliving' );
	$have  = $terms && ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
	$out   = array();
	foreach ( gf_choices( 'care' ) as $c ) {
		if ( in_array( $c['slug'], $have, true ) ) {
			$out[] = $c['label'];
		}
	}
	return $out;
}

/** Where a home is: its own label, otherwise the area it is listed under. */
function gf_place_of( $post_id ) {
	$own = trim( (string) gf( 'city_label', $post_id ) );
	if ( '' !== $own ) {
		return $own;
	}
	$terms = get_the_terms( $post_id, 'seniorliving' );
	$have  = $terms && ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
	foreach ( gf_choices( 'areas' ) as $a ) {
		if ( in_array( $a['slug'], $have, true ) ) {
			return $a['label'];
		}
	}
	$city = array(); // Listed under one city only.
	foreach ( $have ? $terms : array() as $t ) {
		if ( preg_match( '/^(בית|בתי) אבות ב/u', $t->name ) && ! in_array( $t->slug, wp_list_pluck( gf_choices( 'care' ), 'slug' ), true ) ) {
			$city[] = $t->name;
		}
	}
	return 1 === count( $city ) && false === stripos( $city[0], 'lux' ) ? $city[0] : '';
}

/** How many homes stand behind every choice of the home page search: "care|area" => number. */
function gf_choice_counts() {
	$out = get_transient( 'gf_choice_counts' );
	if ( is_array( $out ) ) {
		return $out;
	}
	$ids = function ( $slug ) {
		return get_posts( array(
			'post_type'     => 'nursing',
			'post_status'   => 'publish',
			'numberposts'   => -1,
			'fields'        => 'ids',
			'no_found_rows' => true,
			'tax_query'     => $slug ? array( array( 'taxonomy' => 'seniorliving', 'field' => 'slug', 'terms' => $slug ) ) : array(), // phpcs:ignore
		) );
	};
	$all  = $ids( '' );
	$care = array( '' => $all );
	$area = array( '' => $all );
	foreach ( gf_choices( 'care' ) as $c ) {
		$care[ $c['slug'] ] = $ids( $c['slug'] );
	}
	foreach ( gf_choices( 'areas' ) as $a ) {
		$area[ $a['slug'] ] = $ids( $a['slug'] );
	}
	$out = array();
	foreach ( $care as $c => $x ) {
		foreach ( $area as $a => $y ) {
			$out[ $c . '|' . $a ] = count( array_intersect( $x, $y ) );
		}
	}
	set_transient( 'gf_choice_counts', $out, DAY_IN_SECONDS );
	return $out;
}
foreach ( array( 'save_post_nursing', 'deleted_post', 'trashed_post', 'set_object_terms', 'edited_seniorliving', 'save_post_page' ) as $gf_h ) {
	add_action( $gf_h, function () {
		delete_transient( 'gf_choice_counts' );
		delete_transient( 'gf_home_terms' );
		delete_transient( 'gf_homes_html' );
	} );
}
