<?php
/** The long text at the foot of a category: old wrappers off, one topic at a time, same words. */
defined( 'ABSPATH' ) || exit;

function gf_term_blocks( $html ) {
	$html = preg_replace( '~\[embed\]\s*(\S+?)\s*(?:\[/embed\]|(?=</)|(?=\s))~', '<p>$1</p>', $html );
	$html = gf_bare_videos( $html );
	$d    = new DOMDocument();
	libxml_use_internal_errors( true );
	$d->loadHTML( '<?xml encoding="utf-8"?><div id="gf-root">' . $html . '</div>' );
	libxml_clear_errors();
	$x = new DOMXPath( $d );
	foreach ( iterator_to_array( $x->query( '//*[@id="gf-root"]//*' ) ) as $n ) {
		if ( $n->hasAttribute( 'data-yt' ) || $x->query( 'ancestor::*[@data-yt]', $n )->length ) {
			continue;
		}
		foreach ( iterator_to_array( $n->attributes ) as $a ) {
			if ( ! in_array( $a->name, array( 'href', 'id', 'src', 'alt', 'target', 'rel', 'colspan', 'rowspan', 'scope', 'width', 'height', 'allowfullscreen', 'title' ), true ) && ! ( 'class' === $a->name && preg_match( '~callout|btn~', $a->value ) ) ) {
				$n->removeAttribute( $a->name );
			}
		}
	}
	$inline = array( '#text', 'a', 'strong', 'b', 'em', 'i', 'br', 'u' );
	$out    = array();
	$buf    = '';
	$flush  = function () use ( &$buf, &$out ) {
		if ( '' !== trim( wp_strip_all_tags( $buf ) ) ) {
			$out[] = array( 'p', '<p>' . trim( $buf ) . '</p>', '' );
		}
		$buf = '';
	};
	$walk = function ( $node ) use ( &$walk, &$out, &$buf, $flush, $d, $inline ) {
		foreach ( $node->childNodes as $n ) {
			$t = strtolower( $n->nodeName );
			if ( in_array( $t, array( 'section', 'div', 'span', 'article' ), true ) && ! ( $n->hasAttribute( 'class' ) && false !== strpos( $n->getAttribute( 'class' ), 'callout' ) ) ) {
				$walk( $n );
				if ( 'span' !== $t ) {
					$flush();
				}
				continue;
			}
			$h = preg_replace( '~</?(?:span|colgroup|col)\b[^>]*>~i', '', $d->saveHTML( $n ) );
			if ( in_array( $t, $inline, true ) && ! ( $n instanceof DOMElement && $n->hasAttribute( 'data-yt' ) ) ) {
				$buf .= $h;
				continue;
			}
			$flush();
			if ( preg_match( '~^h[1-6]$~', $t ) ) {
				$l = trim( preg_replace( '~\s+~u', ' ', strip_tags( $h, '<a>' ) ) ); // A heading may be a link.
				$h = trim( html_entity_decode( strip_tags( $l ), ENT_QUOTES, 'UTF-8' ) );
				if ( '' !== $h ) {
					$out[] = array( $t, $h, $n->getAttribute( 'id' ), $l );
				}
			} elseif ( '' !== trim( str_replace( "\xc2\xa0", ' ', wp_strip_all_tags( $h ) ) ) || preg_match( '~<(img|iframe|a)\b~', $h ) ) {
				// Words that open or close a block with a line break only.
				$h = preg_replace( array( '~(<(?:p|li|b|strong)>)(?:\s|<br\s*/?>)+~i', '~(?:\s|<br\s*/?>)+(</(?:p|li)>)~i' ), '$1', $h );
				$out[] = array( $t, $h, '' );
			}
		}
	};
	$walk( $d->getElementById( 'gf-root' ) );
	$flush();
	return $out;
}

/** A closing link that is a sentence of its own gets a line of its own. */
function gf_term_p( $h ) {
	if ( ! preg_match( '~^(<p>)(.*?)(<a [^>]*>)((?:(?!</a>).)+)</a>\s*([.\s]*)</p>$~us', $h, $m ) ) {
		return $h;
	}
	$own = mb_strlen( wp_strip_all_tags( $m[4] ) ) > 34 && ( '' === trim( wp_strip_all_tags( $m[2] ) ) || preg_match( '~[.?!:]\s*$~u', wp_strip_all_tags( $m[2] ) ) ) && substr_count( $m[2], '<strong' ) === substr_count( $m[2], '</strong' );
	return $own ? ( '' === trim( $m[2] ) ? '' : '<p>' . trim( $m[2] ) . '</p>' ) . '<p class="tb-go">' . $m[3] . '<span>' . trim( $m[4] ) . trim( $m[5] ) . '</span>' . gf_icon( 'prev' ) . '</a></p>' : $h;
}

function gf_term_ic( $t ) {
	return '<img class="tb-ic" src="' . esc_url( GF_URI . '/assets/img/ic/' . gf_topic( $t ) . '.svg' ) . '" alt="" width="72" height="72" loading="lazy">';
}

function gf_term_body( $html ) {
	$b = gf_term_blocks( $html );
	if ( ! $b ) {
		return '';
	}
	$c   = array_count_values( array_column( $b, 0 ) );
	$n2  = isset( $c['h2'] ) ? $c['h2'] : 0;
	$lvl = $n2 >= 3 ? 'h2' : 'h3';
	$head = '';
	if ( isset( $b[0] ) && 'h2' === $b[0][0] ) {
		$head = $b[0];
		array_shift( $b );
	}
	$intro = array();
	$tops  = array();
	foreach ( $b as $k ) {
		if ( $k[0] === $lvl || 'h2' === $k[0] ) {
			$tops[] = array( 't' => $k[1], 'h' => $k[3], 'id' => $k[2], 'l' => $k[0], 'b' => array() );
		} elseif ( $tops ) {
			$tops[ count( $tops ) - 1 ]['b'][] = $k;
		} else {
			$intro[] = $k;
		}
	}
	$put = function ( $rows ) {
		$o = '';
		foreach ( $rows as $k ) {
			$o .= preg_match( '~^h[1-6]$~', $k[0] ) ? '<' . $k[0] . '>' . $k[3] . '</' . $k[0] . '>' : ( 'p' === $k[0] ? gf_term_p( $k[1] ) : ( 'table' === $k[0] ? '<div class="tb-table">' . $k[1] . '</div>' : $k[1] ) );
		}
		return $o;
	};

	/* No topics: every paragraph is a card. */
	if ( ! $tops ) {
		$ps = array();
		foreach ( $intro as $k ) {
			$only = 'p' === $k[0] && preg_match( '~^<p>\s*<a [^>]*>(?:(?!</a>).)+</a>[.\s]*</p>$~us', $k[1] );
			if ( $only && $ps ) {
				$ps[ count( $ps ) - 1 ] .= gf_term_p( $k[1] );
			} else {
				$ps[] = 'p' === $k[0] ? gf_term_p( $k[1] ) : $k[1];
			}
		}
		$first = $head || count( $ps ) > 3 || 1 === count( $ps ) ? array_shift( $ps ) : '';
		if ( $head && 2 === count( $ps ) + 1 ) {
			array_unshift( $ps, $first );
			$first = '';
		}
		$o = '';
		if ( $head || $first ) {
			$o .= '<div class="tb-top">' . ( $head ? '<h2>' . $head[3] . '</h2>' : '' ) . $first . '</div>';
		}
		if ( $ps ) {
			$o .= '<div class="tb-cards">';
			foreach ( $ps as $p ) {
				$o .= '<div class="tb-c">' . gf_term_ic( wp_strip_all_tags( false !== strpos( $p, 'tb-go' ) ? substr( $p, strpos( $p, 'tb-go' ) ) : $p ) ) . $p . '</div>';
			}
			$o .= '</div>';
		}
		return '<section class="read tb"><div class="wrap">' . $o . '</div></section>';
	}

	$toc = array();
	$o   = $head || $intro ? '<div class="tb-top">' . ( $head ? '<h2' . ( $head[2] ? ' id="' . esc_attr( $head[2] ) . '"' : '' ) . '>' . $head[3] . '</h2>' : '' ) . $put( $intro ) . '</div>' : '';
	foreach ( $tops as $i => $t ) {
		$id    = $t['id'] ? $t['id'] : 't-' . ( $i + 1 );
		$toc[] = '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( $t['t'] ) . '</a></li>';
		$in    = '';
		if ( false !== strpos( $t['t'], 'שאלות נפוצות' ) && in_array( 'h3', array_column( $t['b'], 0 ), true ) ) {
			$open = false;
			foreach ( $t['b'] as $k ) {
				if ( 'h3' === $k[0] ) {
					$in  .= ( $open ? '</details>' : '' ) . '<details><summary><h3>' . $k[3] . '</h3></summary>';
					$open = true;
				} else {
					$in .= $put( array( $k ) );
				}
			}
			$in .= $open ? '</details>' : '';
		} else {
			$in = $put( $t['b'] );
		}
		$o .= '<div class="tb-t" id="' . esc_attr( $id ) . '"><span class="tb-i">' . gf_term_ic( $t['t'] ) . '</span><div class="tb-b"><' . $t['l'] . '>' . $t['h'] . '</' . $t['l'] . '>' . $in . '</div></div>';
	}
	$long = count( $toc ) > 3;
	return '<section class="read sheet tb tb-long' . ( $long ? ' has-toc' : '' ) . '"><div class="wrap">' . ( $long ? '<nav class="toc" aria-label="תוכן עניינים"><details open data-mobile-closed><summary>תוכן עניינים' . gf_icon( 'chev' ) . '</summary><ol>' . implode( '', $toc ) . '</ol></details></nav>' : '' ) . '<div class="prose">' . $o . '</div></div></section>';
}
