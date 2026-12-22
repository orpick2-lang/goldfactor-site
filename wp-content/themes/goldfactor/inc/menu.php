<?php
defined( 'ABSPATH' ) || exit;

/** Menu as a tree: top items > (groups) > links. */
function gf_menu_tree( $location ) {
	$loc = get_nav_menu_locations();
	if ( empty( $loc[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $loc[ $location ] );
	$by    = array();
	foreach ( $items ? $items : array() as $i ) {
		$by[ (int) $i->menu_item_parent ][] = $i;
	}
	$walk = function ( $parent ) use ( &$walk, $by ) {
		$out = array();
		foreach ( $by[ $parent ] ?? array() as $i ) {
			$out[] = array( 'title' => $i->title, 'url' => $i->url, 'target' => $i->target, 'kids' => $walk( (int) $i->ID ) );
		}
		return $out;
	};
	return $walk( 0 );
}

/** Splits a panel into titled columns. Links with no group get a column of their own. */
function gf_menu_columns( $kids ) {
	$cols  = array();
	$loose = array();
	foreach ( $kids as $k ) {
		if ( $k['kids'] ) {
			$cols[] = array( $k['title'], $k['kids'] );
		} else {
			$loose[] = $k;
		}
	}
	if ( $loose ) {
		array_unshift( $cols, array( '', $loose ) );
	}
	return $cols;
}

function gf_menu_link( $i, $class = '' ) {
	$cur = untrailingslashit( set_url_scheme( $i['url'] ) ) === untrailingslashit( set_url_scheme( home_url( add_query_arg( array() ) ) ) );
	return sprintf( '<a%s href="%s"%s%s>%s</a>', $class ? ' class="' . esc_attr( $class ) . '"' : '', esc_url( $i['url'] ), $cur ? ' aria-current="page"' : '', $i['target'] ? ' target="_blank" rel="noopener"' : '', esc_html( $i['title'] ) );
}

function gf_menu_desktop() {
	$n = 0;
	foreach ( gf_menu_tree( 'primary' ) as $i ) {
		if ( ! $i['kids'] ) {
			echo '<li>' . gf_menu_link( $i, 'nav-a' ) . '</li>'; // phpcs:ignore
			continue;
		}
		$id = 'mega-' . ( ++$n );
		printf( '<li><button type="button" class="nav-a" aria-expanded="false" aria-controls="%s">%s%s</button><div class="mega" id="%s" hidden><div class="wrap mega-in">', esc_attr( $id ), esc_html( $i['title'] ), gf_icon( 'chev' ), esc_attr( $id ) ); // phpcs:ignore
		$cols = gf_menu_columns( $i['kids'] );
		if ( $i['url'] && '#' !== $i['url'] ) {
			echo '<div class="mega-all">' . gf_menu_link( array( 'kids' => array() ) + $i ) . '</div>'; // phpcs:ignore
		}
		foreach ( $cols as $c ) {
			printf( '<div class="mega-col%s">', count( $c[1] ) > 8 || 1 === count( $cols ) ? ' many' : '' );
			if ( $c[0] ) {
				echo '<strong>' . esc_html( $c[0] ) . '</strong>';
			}
			echo '<ul>';
			foreach ( $c[1] as $l ) {
				echo '<li>' . gf_menu_link( $l ) . '</li>'; // phpcs:ignore
			}
			echo '</ul></div>';
		}
		echo '</div></div></li>';
	}
}

function gf_menu_mobile() {
	foreach ( gf_menu_tree( 'primary' ) as $i ) {
		if ( ! $i['kids'] ) {
			echo gf_menu_link( $i, 'm-top' ); // phpcs:ignore
			continue;
		}
		echo '<details><summary class="m-top">' . esc_html( $i['title'] ) . gf_icon( 'chev' ) . '</summary><div class="m-sub">'; // phpcs:ignore
		if ( $i['url'] && '#' !== $i['url'] ) {
			echo gf_menu_link( $i ); // phpcs:ignore
		}
		foreach ( gf_menu_columns( $i['kids'] ) as $c ) {
			if ( $c[0] ) {
				echo '<strong>' . esc_html( $c[0] ) . '</strong>';
			}
			foreach ( $c[1] as $l ) {
				echo gf_menu_link( $l ); // phpcs:ignore
			}
		}
		echo '</div></details>';
	}
}

function gf_menu_plain( $location ) {
	foreach ( gf_menu_tree( $location ) as $i ) {
		echo '<li>' . gf_menu_link( $i ) . '</li>'; // phpcs:ignore
	}
}
