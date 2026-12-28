<?php
/**
 * Moves an Elementor page to ordinary WordPress blocks: same words, same order, the new design.
 * The Elementor data itself is not touched, so a page can always be converted again.
 * Transition only: delete this file once Elementor is removed.
 */
defined( 'ABSPATH' ) || exit;

class GF_Convert {
	public $log = array();
	public $schema = array();
	private $title = '';
	private $depth = 0;
	private $read = false;
	private $dark = false;

	/* ---------- small helpers ---------- */
	private static function tx( $h ) {
		return trim( preg_replace( '~[\s\x{00A0}\x{200B}\x{FEFF}]+~u', ' ', html_entity_decode( wp_strip_all_tags( preg_replace( '~<br\s*/?>|</p>~i', ' ', (string) $h ) ), ENT_QUOTES, 'UTF-8' ) ) );
	}
	private static function link( $u ) {
		$u = trim( is_array( $u ) ? ( isset( $u['url'] ) ? (string) $u['url'] : '' ) : (string) $u );
		$u = preg_replace( '~(?:\x{200B}|\x{FEFF}|%E2%80%8B)+$~iu', '', $u );
		return preg_replace( '~^https?://(www\.)?goldfactor\.co\.il(?=/|$|#)~i', untrailingslashit( home_url() ), $u );
	}
	private static function node( $t, $a = array() ) {
		return array( 't' => $t ) + $a;
	}
	private function img( $i, $cap = '', $href = '' ) {
		$id  = isset( $i['id'] ) ? (int) apply_filters( 'gf_convert_id', (int) $i['id'] ) : 0;
		$url = isset( $i['url'] ) ? self::link( $i['url'] ) : '';
		if ( $id && 'attachment' !== get_post_type( $id ) ) {
			$id = 0;
		}
		if ( ( ! $url && ! $id ) || preg_match( '~/placeholder(-\d+x\d+)?\.png~', $url ) ) {
			return null;
		}
		if ( ! $id ) {
			$id = $this->find( $url );
		}
		$alt = ! empty( $i['alt'] ) ? $i['alt'] : ( $id ? (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) : '' );
		$meta = $id ? wp_get_attachment_metadata( $id ) : array();
		$ico  = preg_match( '~\.svg($|\?)~i', $url ) || ( ! empty( $meta['width'] ) && $meta['width'] <= 200 && $meta['height'] <= 200 ) || preg_match( '~/(G|google-icon[\w-]*|whatsapp|facebook)\.(png|jpg)$~', $url );
		// Seals, logos and cut-outs are shown whole; photographs fill their frame.
		$fit = ! $ico && preg_match( '~\.(png|webp)$~i', $url ) && ! empty( $meta['height'] ) && $meta['width'] / $meta['height'] < 1.2;
		return self::node( 'img', array( 'fit' => $fit, 'ico' => $ico, 'id' => $id, 'url' => $id ? wp_get_attachment_image_url( $id, 'large' ) : $url, 'alt' => $alt, 'cap' => $cap, 'href' => self::link( $href ) ) );
	}
	private function find( $url ) {
		static $map = null;
		if ( null === $map ) {
			global $wpdb;
			$map = array();
			foreach ( $wpdb->get_results( "SELECT post_id, meta_value FROM $wpdb->postmeta WHERE meta_key = '_wp_attached_file'" ) as $r ) { // phpcs:ignore
				$map[ $r->meta_value ] = (int) $r->post_id;
			}
		}
		if ( ! preg_match( '~/wp-content/uploads/(.+)$~', rawurldecode( $url ), $m ) ) {
			return 0;
		}
		foreach ( array( $m[1], preg_replace( '~-\d+x\d+(?=\.\w+$)~', '', $m[1] ), preg_replace( '~(-\d+x\d+)?(?=\.\w+$)~', '-scaled', $m[1], 1 ) ) as $f ) {
			if ( isset( $map[ $f ] ) ) {
				return $map[ $f ];
			}
		}
		return 0;
	}

	/** Inline html: links, bold, line breaks. Colours, sizes and editor leftovers go away. */
	private static function inline( $h ) {
		$h = preg_replace_callback( '~<(/?)(\w+)([^>]*)>~', function ( $m ) {
			$t = strtolower( $m[2] );
			$t = isset( array( 'b' => 'strong', 'i' => 'em' )[ $t ] ) ? array( 'b' => 'strong', 'i' => 'em' )[ $t ] : $t;
			if ( ! in_array( $t, array( 'a', 'strong', 'em', 'br', 'sup', 'sub', 'u', 'bdi' ), true ) ) {
				return in_array( $t, array( 'p', 'div', 'li' ), true ) && $m[1] ? ' ' : '';
			}
			if ( 'br' === $t ) {
				return '<br>';
			}
			if ( $m[1] ) {
				return "</$t>";
			}
			if ( 'a' === $t ) {
				if ( ! preg_match( '~href=(["\'])(.*?)\1~i', $m[3], $x ) ) {
					return '<a>';
				}
				$u = self::link( html_entity_decode( $x[2], ENT_QUOTES, 'UTF-8' ) );
				$b = preg_match( '~target=["\']?_blank~i', $m[3] ) ? ' target="_blank" rel="noopener"' : '';
				return '<a href="' . esc_url( $u ) . '"' . $b . '>';
			}
			return 'bdi' === $t && preg_match( '~dir=["\']ltr~', $m[3] ) ? '<bdi dir="ltr">' : "<$t>";
		}, (string) $h );
		$h = preg_replace( '~<a>(.*?)</a>~is', '$1', $h );
		$h = preg_replace( '~<(strong|em|u|sup|sub)>\s*</\1>~', '', $h );
		$h = preg_replace( '~</strong>(\s*)<strong>~', '$1', $h );
		$h = trim( preg_replace( '~\s+~u', ' ', $h ) );
		return trim( preg_replace( array( '~^(\s*<br>)+|(<br>\s*)+$~', '~(<br>\s*){2,}~' ), array( '', '<br><br>' ), $h ) );
	}

	private static function dom( $html ) {
		$d = new DOMDocument();
		libxml_use_internal_errors( true );
		$d->loadHTML( '<?xml encoding="utf-8"?><html><body>' . $html . '</body></html>', LIBXML_NONET );
		libxml_clear_errors();
		return $d->getElementsByTagName( 'body' )->item( 0 );
	}
	private static function inner( $n ) {
		$o = '';
		foreach ( $n->childNodes as $c ) {
			$o .= $n->ownerDocument->saveHTML( $c );
		}
		return $o;
	}
	private static function cls( $n ) {
		return $n->getAttribute( 'class' );
	}

	/* ---------- free html => nodes ---------- */
	public function html( $h, $text = false ) {
		if ( preg_match( '~const html\s*=\s*`([\s\S]*?)`;~', $h, $m ) ) {
			$h = $m[1]; // A page drawn by a script: its markup is a plain template.
		}
		if ( preg_match_all( '~<script[^>]*ld\+json[^>]*>([\s\S]*?)</script>~i', $h, $m ) ) {
			foreach ( $m[1] as $x ) {
				$j = json_decode( trim( $x ), true );
				if ( $j ) {
					$this->schema[] = $j;
				}
			}
		}
		$pics = array();
		if ( preg_match_all( '~<script[^>]*octet-stream[^>]*id="([^"]+)"[^>]*>([\s\S]*?)</script>~', $h, $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $x ) {
				$pics[ $x[1] ] = 'data:image/avif;base64,' . preg_replace( '~\s~', '', $x[2] );
			}
		}
		$h = preg_replace_callback( '~<article([^>]*data-(embedded-photo|photo-url)="([^"]+)"[^>]*)>([\s\S]*?)</article>~', function ( $m ) use ( $pics ) {
			$u   = 'photo-url' === $m[2] ? $m[3] : ( isset( $pics[ $m[3] ] ) ? $pics[ $m[3] ] : '' );
			$alt = preg_match( '~data-photo-alt="([^"]*)~', $m[1], $a ) ? $a[1] : '';
			return "<article$m[1]>$m[4]" . ( $u ? '<img src="' . $u . '" alt="' . $alt . '">' : '' ) . '</article>';
		}, $h );
		$h = preg_replace( '~<(style|script|noscript|svg|dialog|title|template)\b[\s\S]*?</\1>|<!--[\s\S]*?-->|<(link|meta)\b[^>]*>~i', '', $h );
		if ( $text ) {
			$h = preg_replace( '~\[/?(caption|embed)[^\]]*\]~', '', $h );
			$h = wpautop( $h );
		}
		return trim( $h ) === '' ? array() : $this->kids( self::dom( $h ) );
	}
	private function kids( $n ) {
		$out  = array();
		$run  = '';
		$end  = function () use ( &$out, &$run ) {
			if ( '' !== self::tx( $run ) ) {
				$out[] = self::node( 'p', array( 'h' => self::inline( $run ) ) );
			}
			$run = '';
		};
		foreach ( $n->childNodes as $c ) {
			if ( XML_ELEMENT_NODE !== $c->nodeType || in_array( $c->nodeName, array( 'strong', 'b', 'em', 'i', 'u', 'br', 'sup', 'sub', 'bdi', 'wbr', 'small', 'time', 'font', 'mark' ), true )
				|| ( in_array( $c->nodeName, array( 'span', 'a' ), true ) && ! preg_match( '~number~', self::cls( $c ) ) && ! $this->blocky( $c ) && ! ( 'a' === $c->nodeName && $this->is_button( $c ) ) ) ) {
				$run .= XML_COMMENT_NODE === $c->nodeType ? '' : $n->ownerDocument->saveHTML( $c );
				continue;
			}
			$end();
			foreach ( $this->el( $c ) as $x ) {
				$out[] = $x;
			}
		}
		$end();
		return $out;
	}
	private function blocky( $n ) {
		foreach ( array( 'p', 'div', 'h1', 'h2', 'h3', 'h4', 'img', 'iframe', 'ul', 'video', 'section', 'table' ) as $t ) {
			if ( $n->getElementsByTagName( $t )->length ) {
				return true;
			}
		}
		return false;
	}
	private function is_button( $a ) {
		return preg_match( '~btn|button|cta|__call|-link\b~', self::cls( $a ) ) && ! preg_match( '~text-link~', self::cls( $a ) ) && $a->getAttribute( 'href' );
	}
	private function el( $n ) {
		$t = $n->nodeName;
		$c = self::cls( $n );
		if ( 'button' === $t || 'nav' === $t || 'input' === $t || preg_match( '~modal|lightbox|skip-link|toc\b~', $c ) ) {
			return array();
		}
		if ( preg_match( '~^h([1-6])$~', $t, $m ) ) {
			$o = array();
			foreach ( $n->getElementsByTagName( 'img' ) as $i ) {
				$o[] = $this->img_el( $i );
			}
			$h = self::inline( self::inner( $n ) );
			if ( '' !== self::tx( $h ) ) {
				$o[] = self::node( 'h', array( 'l' => (int) $m[1], 'h' => $h, 'id' => $n->getAttribute( 'id' ) ) );
			}
			return array_filter( $o );
		}
		if ( 'img' === $t ) {
			return array_filter( array( $this->img_el( $n ) ) );
		}
		if ( 'iframe' === $t ) {
			$s = $n->getAttribute( 'src' );
			if ( gf_yt_id( $s ) ) {
				return array( self::node( 'vid', array( 'url' => 'https://www.youtube.com/watch?v=' . gf_yt_id( $s ), 'cap' => '' ) ) );
			}
			return $s ? array( self::node( 'raw', array( 'h' => '<iframe src="' . esc_url( $s ) . '" title="' . esc_attr( $n->getAttribute( 'title' ) ?: $this->title ) . '" loading="lazy" allowfullscreen></iframe>' ) ) ) : array();
		}
		if ( 'video' === $t ) {
			$s = $n->getAttribute( 'src' );
			if ( ! $s && $n->getElementsByTagName( 'source' )->length ) {
				$s = $n->getElementsByTagName( 'source' )->item( 0 )->getAttribute( 'src' );
			}
			return $s ? array( self::node( 'mp4', array( 'url' => self::link( $s ) ) ) ) : array();
		}
		if ( 'details' === $t ) {
			$q = '';
			$b = array();
			foreach ( $n->childNodes as $k ) {
				if ( 'summary' === $k->nodeName ) {
					$q = self::inline( self::inner( $k ) );
					$k->nodeValue = '';
				}
			}
			$b = $this->kids( $n );
			return $q ? array( self::node( 'acc', array( 'items' => array( array( $q, $b ) ) ) ) ) : $b;
		}
		if ( 'table' === $t ) {
			return array( self::node( 'table', array( 'h' => self::inner( $n ) ) ) );
		}
		if ( 'ul' === $t || 'ol' === $t ) {
			if ( $this->has( $n, array( 'div', 'h3', 'h4', 'article' ) ) ) {
				return $this->group( $n );
			}
			$li = $this->lis( $n );
			$r  = $li ? array( self::node( 'list', array( 'o' => 'ol' === $t, 'items' => $li ) ) ) : array();
			foreach ( $n->getElementsByTagName( 'img' ) as $i ) {
				$r[] = $this->img_el( $i );
			}
			return array_filter( $r );
		}
		if ( 'blockquote' === $t ) {
			return array( self::node( 'quote', array( 'b' => $this->kids( $n ), 'n' => '', 's' => 0 ) ) );
		}
		if ( 'figure' === $t ) {
			$cap = '';
			$k   = array();
			foreach ( $n->childNodes as $x ) {
				if ( 'figcaption' === $x->nodeName ) {
					$cap = self::inline( self::inner( $x ) );
				} elseif ( XML_ELEMENT_NODE === $x->nodeType ) {
					$k = array_merge( $k, $this->el( $x ) );
				}
			}
			if ( $cap && $k && 'img' === $k[0]['t'] ) {
				$k[0]['cap'] = $cap;
			} elseif ( $cap ) {
				$k[] = self::node( 'p', array( 'h' => $cap ) );
			}
			return $k;
		}
		if ( 'a' === $t ) {
			$u = self::link( $n->getAttribute( 'href' ) );
			if ( $this->is_button( $n ) && ! $n->getElementsByTagName( 'img' )->length ) {
				return array( self::node( 'btn', array( 'items' => array( array( self::tx( self::inner( $n ) ), $u ) ) ) ) );
			}
			$k = $this->kids( $n );
			foreach ( $k as &$x ) {
				if ( 'img' === $x['t'] && ! $x['href'] ) {
					$x['href'] = $u;
				} elseif ( 'h' === $x['t'] || 'p' === $x['t'] ) {
					$x['h'] = '<a href="' . esc_url( $u ) . '">' . preg_replace( '~</?a\b[^>]*>~', '', $x['h'] ) . '</a>';
				}
			}
			return $k;
		}
		if ( preg_match( '~number~', $c ) && ! $this->blocky( $n ) && '' !== self::tx( self::inner( $n ) ) && mb_strlen( self::tx( self::inner( $n ) ) ) < 14 ) {
			return array( self::node( 'p', array( 'h' => self::inline( self::inner( $n ) ), 'fig' => true ) ) );
		}
		if ( 'p' === $t ) {
			if ( ! $this->blocky( $n ) ) {
				$h = self::inline( self::inner( $n ) );
				$l = $n->getElementsByTagName( 'a' );
				if ( 1 === $l->length && $this->is_button( $l->item( 0 ) ) && self::tx( $h ) === self::tx( self::inner( $l->item( 0 ) ) ) ) {
					return $this->el( $l->item( 0 ) );
				}
				return '' === self::tx( $h ) ? array() : array( self::node( 'p', array( 'h' => $h ) ) );
			}
			return $this->kids( $n );
		}
		return $this->group( $n );
	}
	private function has( $n, $tags ) {
		foreach ( $tags as $t ) {
			if ( $n->getElementsByTagName( $t )->length ) {
				return true;
			}
		}
		return false;
	}
	private function lis( $n ) {
		$o = array();
		foreach ( $n->childNodes as $c ) {
			if ( XML_ELEMENT_NODE !== $c->nodeType ) {
				continue;
			}
			$h   = '';
			$sub = array();
			foreach ( $c->childNodes as $x ) {
				if ( 'ul' === $x->nodeName || 'ol' === $x->nodeName ) {
					$sub = array_merge( $sub, $this->lis( $x ) );
				} else {
					$h .= $n->ownerDocument->saveHTML( $x );
				}
			}
			$h = self::inline( preg_replace( '~</p>\s*<p[^>]*>~', '<br>', $h ) );
			if ( '' !== self::tx( $h ) || $sub ) {
				$o[] = array( $h, $sub );
			}
		}
		return $o;
	}
	private function img_el( $i ) {
		$u = $i->getAttribute( 'src' );
		return 0 === strpos( $u, 'data:' ) && 0 !== strpos( $u, 'data:image/avif' ) ? null : $this->img( array( 'url' => $u, 'alt' => $i->getAttribute( 'alt' ) ) );
	}
	/** A box: siblings that share a class are a row of cards; a picture next to text is a split; the rest flows. */
	private function group( $n ) {
		$k = array();
		foreach ( $n->childNodes as $c ) {
			if ( XML_ELEMENT_NODE === $c->nodeType && ! in_array( $c->nodeName, array( 'button', 'br', 'i' ), true ) ) {
				$k[] = $c;
			}
		}
		$id = $n->getAttribute( 'id' );
		if ( count( $k ) > 1 ) {
			$same = true;
			$c0   = strtok( self::cls( $k[0] ) . ' ', ' ' );
			foreach ( $k as $x ) {
				$same = $same && $x->nodeName === $k[0]->nodeName && strtok( self::cls( $x ) . ' ', ' ' ) === $c0;
			}
			$boxes = in_array( $k[0]->nodeName, array( 'div', 'article', 'li', 'a', 'figure' ), true );
			if ( $same && $boxes && ( $c0 || 'article' === $k[0]->nodeName ) && ! preg_match( '~row|line|wrap|section~', $c0 ) ) {
				$cells = array();
				foreach ( $k as $x ) {
					$q = $this->el( $x );
					if ( $q ) {
						$cells[] = $q;
					}
				}
				if ( $cells && 'acc' === $cells[0][0]['t'] ) {
					return array_merge( ...$cells );
				}
				return $cells ? array( self::node( 'grid', array( 'cells' => $cells, 'id' => $id ) ) ) : array();
			}
			if ( 2 === count( $k ) && ( 'figure' === $k[0]->nodeName xor 'figure' === $k[1]->nodeName ) ) {
				return array( self::node( 'cols', array( 'cells' => array( $this->el( $k[0] ), $this->el( $k[1] ) ), 'id' => $id ) ) );
			}
		}
		$r = $this->kids( $n );
		if ( 'section' === $n->nodeName && $r ) {
			return array( self::node( 'sec', array( 'b' => $r, 'id' => $id ) ) );
		}
		return $r;
	}

	/* ---------- Elementor => nodes ---------- */
	private function walk( $els ) {
		$o = array();
		foreach ( (array) $els as $e ) {
			$s = isset( $e['settings'] ) && is_array( $e['settings'] ) ? $e['settings'] : array();
			if ( ! empty( $s['hide_desktop'] ) && false === strpos( (string) wp_json_encode( $e ), '"eael-testimonial"' ) ) {
				continue; // The phone copy of a block that is already here. (Hidden reviews are the source of the reviews wall, so they stay.)
			}
			if ( 'widget' === $e['elType'] ) {
				$r = $this->widget( $e, $s );
			} else {
				$cells = array();
				foreach ( isset( $e['elements'] ) ? $e['elements'] : array() as $c ) {
					$x = $this->walk( array( $c ) );
					if ( $x ) {
						$cells[] = array( $x, $c );
					}
				}
				$row = 'section' === $e['elType'] || ( isset( $s['flex_direction'] ) && 0 === strpos( $s['flex_direction'], 'row' ) ) || ( isset( $s['container_type'] ) && 'grid' === $s['container_type'] );
				$r   = array();
				if ( $row && count( $cells ) > 1 ) {
					$btn = true;
					foreach ( $cells as $c ) {
						$btn = $btn && 1 === count( $c[0] ) && 'btn' === $c[0][0]['t'];
					}
					if ( $btn ) {
						$all = array();
						foreach ( $cells as $c ) {
							$all = array_merge( $all, $c[0][0]['items'] );
						}
						$r = array( self::node( 'btn', array( 'items' => $all ) ) );
					} else {
						$v = wp_list_pluck( $cells, 0 );
						$r = array( self::node( 2 === count( $v ) ? 'cols' : 'grid', array( 'cells' => $v ) ) );
					}
				} else {
					foreach ( $cells as $c ) {
						$r = array_merge( $r, $c[0] );
					}
				}
				if ( ! empty( $s['_element_id'] ) && $r ) {
					$r = array( self::node( 'sec', array( 'b' => $r, 'id' => $s['_element_id'] ) ) );
				}
			}
			$o = array_merge( $o, array_values( array_filter( $r ) ) );
		}
		return $o;
	}
	private function btn( $text, $u, $s = array() ) {
		$dyn = isset( $s['__dynamic__']['link'] ) ? urldecode( $s['__dynamic__']['link'] ) : '';
		$u   = self::link( $u );
		if ( $dyn && preg_match( '~"popup":"?(\d+)~', $dyn, $m ) ) {
			$u = $this->popup( (int) $m[1] );
		} elseif ( preg_match( '~^#?.*elementor-action.*settings(?:%3D|=)([\w%+/=]+)~i', $u, $m ) ) {
			$j = json_decode( base64_decode( rawurldecode( $m[1] ) ), true ); // phpcs:ignore
			$u = $this->popup( isset( $j['id'] ) ? (int) $j['id'] : 0 );
		}
		$text = self::tx( $text );
		return $text ? self::node( 'btn', array( 'items' => array( array( $text, $u ? $u : '#form' ) ) ) ) : null;
	}
	/** What a pop-up held: a video opens as a video, anything else leads to the form on the page. */
	private function popup( $id ) {
		$d = $this->tpl( $id );
		return preg_match( '~"youtube_url":"([^"]+)"~', (string) $d, $m ) ? stripslashes( $m[1] ) : '#form';
	}
	private function tpl( $id ) {
		return get_post_meta( (int) apply_filters( 'gf_convert_id', (int) $id ), '_elementor_data', true );
	}
	private function box( $title, $tag, $desc, $img, $link, $btn = '' ) {
		$b = array();
		$u = self::link( $link );
		if ( $img ) {
			$img['href'] = $u;
			$b[]         = $img;
		}
		if ( '' !== self::tx( $title ) ) {
			$h   = self::inline( nl2br( trim( $title ) ) );
			$b[] = self::node( 'h', array( 'l' => (int) preg_replace( '~\D~', '', $tag ) ?: 3, 'h' => $u && ! $btn ? '<a href="' . esc_url( $u ) . '">' . preg_replace( '~</?a\b[^>]*>~', '', $h ) . '</a>' : $h ) );
		}
		if ( '' !== self::tx( $desc ) ) {
			$b = array_merge( $b, $this->html( $desc, true ) );
		}
		if ( $btn ) {
			$b[] = $this->btn( $btn, $u );
		}
		return $b ? array( self::node( 'box', array( 'b' => array_values( array_filter( $b ) ), 'flat' => ! $img && '' === self::tx( $desc ) ) ) ) : array();
	}
	private function icon( $s, $k = 'selected_icon' ) {
		return isset( $s[ $k ]['value'] ) && is_array( $s[ $k ]['value'] ) ? $this->img( $s[ $k ]['value'] ) : null;
	}
	private function widget( $e, $s ) {
		$g = function ( $k ) use ( $s ) {
			return isset( $s[ $k ] ) ? $s[ $k ] : '';
		};
		$t = $e['widgetType'];
		if ( 'global' === $t ) {
			$t = isset( $s['carousel'] ) ? 'image-carousel' : ( isset( $s['editor'] ) ? 'text-editor' : ( isset( $s['form_fields'] ) ? 'form' : $t ) );
		}
		switch ( $t ) {
			case 'breadcrumbs': case 'ee-breadcrumbs': case 'table-of-contents': case 'share-buttons': case 'divider': case 'spacer': case 'theme-site-logo': case 'nav-menu': case 'post-info': case 'post-navigation': case 'theme-post-featured-image': case 'lottie': case 'facebook-page':
				if ( 'table-of-contents' === $t ) {
					$this->read = true;
				}
				return array();
			case 'menu-anchor':
				return array( self::node( 'anchor', array( 'id' => $g( 'anchor' ) ) ) );
			case 'theme-page-title': case 'theme-post-title':
				return array( self::node( 'h', array( 'l' => 1, 'h' => esc_html( $this->title ), 'id' => '' ) ) );
			case 'theme-post-excerpt':
				return has_excerpt() ? array( self::node( 'p', array( 'h' => esc_html( get_the_excerpt() ) ) ) ) : array();
			case 'heading':
				$h = self::inline( nl2br( trim( $g( 'title' ) ) ) );
				if ( isset( $s['__dynamic__']['title'] ) && false !== strpos( $s['__dynamic__']['title'], 'post-title' ) ) {
					$h = esc_html( $this->title );
				}
				if ( '' === self::tx( $h ) ) {
					return array();
				}
				$u = self::link( $g( 'link' ) );
				if ( $u ) {
					$h = '<a href="' . esc_url( $u ) . '">' . preg_replace( '~</?a\b[^>]*>~', '', $h ) . '</a>';
				}
				$l = $g( 'header_size' ) ? $g( 'header_size' ) : 'h2';
				return array( 'h' === $l[0] ? self::node( 'h', array( 'l' => (int) $l[1], 'h' => $h, 'id' => '' ) ) : self::node( 'p', array( 'h' => $h, 'big' => true ) ) );
			case 'text-editor':
				return $this->html( $g( 'editor' ), true );
			case 'html':
				return $this->html( $g( 'html' ) );
			case 'shortcode':
				if ( preg_match( '~elementor-template id="(\d+)"~', $g( 'shortcode' ), $m ) ) {
					return $this->tpl_nodes( (int) $m[1] );
				}
				if ( preg_match( '~mp4="([^"]+)"~', $g( 'shortcode' ), $m ) ) {
					return array( self::node( 'mp4', array( 'url' => self::link( $m[1] ) ) ) );
				}
				$this->log[] = 'shortcode ' . $g( 'shortcode' );
				return array();
			case 'template':
				return $this->tpl_nodes( (int) $g( 'template_id' ) );
			case 'image':
				$u = 'custom' === $g( 'link_to' ) ? $g( 'link' ) : '';
				if ( $u && false !== strpos( self::link( $u ), 'api.whatsapp' ) ) {
					return array(); // WhatsApp has its own fixed button on every page.
				}
				return array( $this->img( (array) $g( 'image' ), self::inline( $g( 'caption' ) ), $u ) );
			case 'icon':
				$u = self::link( $g( 'link' ) );
				return gf_yt_id( $u ) ? array( self::node( 'vid', array( 'url' => $u, 'cap' => '' ) ) ) : array();
			case 'video':
				if ( 'hosted' === $g( 'video_type' ) ) {
					$h = (array) ( $g( 'hosted_url' ) ? $g( 'hosted_url' ) : $g( 'external_url' ) );
					return empty( $h['url'] ) ? array() : array( self::node( 'mp4', array( 'url' => self::link( $h['url'] ) ) ) );
				}
				$y = gf_yt_id( $g( 'youtube_url' ) );
				return $y ? array( self::node( 'vid', array( 'url' => "https://www.youtube.com/watch?v=$y", 'cap' => '' ) ) ) : array();
			case 'video-playlist':
				$c = array();
				foreach ( (array) $g( 'tabs' ) as $v ) {
					if ( gf_yt_id( isset( $v['youtube_url'] ) ? $v['youtube_url'] : '' ) ) {
						$c[] = array( self::node( 'vid', array( 'url' => 'https://www.youtube.com/watch?v=' . gf_yt_id( $v['youtube_url'] ), 'cap' => esc_html( trim( $v['title'] ) ) ) ) );
					}
				}
				return array( $g( 'playlist_title' ) ? self::node( 'h', array( 'l' => 3, 'h' => esc_html( $g( 'playlist_title' ) ), 'id' => '' ) ) : null, $c ? self::node( 'grid', array( 'cells' => $c ) ) : null );
			case 'button':
				return array( $this->btn( $g( 'text' ), $g( 'link' ), $s ) );
			case 'icon-box':
				return $this->box( $g( 'title_text' ), $g( 'title_size' ) ? $g( 'title_size' ) : 'h3', $g( 'description_text' ), $this->icon( $s ), $g( 'link' ) );
			case 'image-box':
				return $this->box( $g( 'title_text' ), $g( 'title_size' ) ? $g( 'title_size' ) : 'h3', $g( 'description_text' ), $this->img( (array) $g( 'image' ) ), $g( 'link' ) );
			case 'call-to-action':
				$i = $this->img( (array) $g( 'graphic_image' ) );
				return $this->box( $g( 'title' ), $g( 'title_tag' ) ? $g( 'title_tag' ) : 'h3', $g( 'description' ), $i ? $i : $this->img( (array) $g( 'bg_image' ) ), $g( 'link' ), $g( 'button' ) );
			case 'flip-box':
				$i = 'image' === $g( 'graphic_element' ) ? $this->img( (array) $g( 'image' ) ) : ( $this->img( (array) $g( 'background_a_image' ) ) ?: $this->icon( $s ) );
				$b = trim( $g( 'title_text_b' ) ) && $g( 'title_text_b' ) !== $g( 'title_text_a' ) ? '<strong>' . $g( 'title_text_b' ) . '</strong>' . "\n\n" : '';
				$r = $this->box( $g( 'title_text_a' ), 'h3', $g( 'description_text_a' ) . "\n\n" . $b . ( $g( 'description_text_b' ) !== $g( 'description_text_a' ) ? $g( 'description_text_b' ) : '' ), $i, $g( 'link' ), $g( 'button_text' ) );
				return $r;
			case 'icon-list':
				$li = array();
				foreach ( (array) $g( 'icon_list' ) as $x ) {
					$h = self::inline( $x['text'] );
					$u = isset( $x['link'] ) ? self::link( $x['link'] ) : '';
					if ( '' !== self::tx( $h ) ) {
						$li[] = array( $u ? '<a href="' . esc_url( $u ) . '">' . $h . '</a>' : $h, array() );
					}
				}
				return $li ? array( self::node( 'list', array( 'o' => false, 'items' => $li ) ) ) : array();
			case 'eael-adv-accordion':
				$a = array();
				foreach ( (array) $g( 'eael_adv_accordion_tab' ) as $x ) {
					$a[] = array( self::inline( $x['eael_adv_accordion_tab_title'] ), $this->html( $x['eael_adv_accordion_tab_content'], true ) );
				}
				if ( 'yes' === $g( 'eael_adv_accordion_faq_schema_show' ) ) {
					$q = array();
					foreach ( (array) $g( 'eael_adv_accordion_tab' ) as $x ) {
						$q[] = array( '@type' => 'Question', 'name' => self::tx( $x['eael_adv_accordion_tab_title'] ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( $x['eael_adv_accordion_tab_content'] ) ) );
					}
					$this->schema[] = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $q );
				}
				return array( self::node( 'acc', array( 'items' => $a ) ) );
			case 'toggle': case 'accordion':
				$a = array();
				foreach ( (array) $g( 'tabs' ) as $x ) {
					$a[] = array( self::inline( $x['tab_title'] ), $this->html( $x['tab_content'], true ) );
				}
				return array( self::node( 'acc', array( 'items' => $a ) ) );
			case 'jet-timeline': case 'jet-horizontal-timeline':
				$c = array();
				foreach ( (array) $g( 'cards_list' ) as $x ) {
					$b   = array();
					$b[] = isset( $x['item_image'] ) ? $this->img( (array) $x['item_image'] ) : null;
					$b[] = ! empty( $x['item_point_text'] ) ? self::node( 'p', array( 'h' => esc_html( ! empty( $x['item_meta'] ) ? $x['item_meta'] : $x['item_point_text'] ), 'num' => true ) ) : null;
					if ( ! empty( $x['item_title'] ) ) {
						$b[] = self::node( 'h', array( 'l' => 3, 'h' => self::inline( $x['item_title'] ), 'id' => '' ) );
					}
					$c[] = array( self::node( 'box', array( 'b' => array_values( array_filter( array_merge( $b, $this->html( isset( $x['item_desc'] ) ? $x['item_desc'] : '', true ) ) ) ) ) ) );
				}
				return array( self::node( 'grid', array( 'cells' => $c ) ) );
			case 'eael-testimonial': case 'testimonial':
				$e2 = 'testimonial' === $t;
				$b  = $this->html( $g( $e2 ? 'testimonial_content' : 'eael_testimonial_description' ), true );
				$n  = trim( $g( $e2 ? 'testimonial_name' : 'eael_testimonial_name' ) );
				$j  = trim( $g( $e2 ? 'testimonial_job' : 'eael_testimonial_company_title' ) );
				$i  = $e2 ? $this->img( (array) $g( 'testimonial_image' ) ) : null;
				if ( ! $b && ! $e2 ) {
					$p = $this->img( (array) $g( 'image' ) );
					return $p ? array( self::node( 'quote', array( 'b' => array( $p ), 'n' => trim( "$n, $j", ', ' ), 's' => 5 ) ) ) : array();
				}
				if ( ! $b ) {
					return $n ? $this->box( $n, 'h3', $j, $i, '' ) : array();
				}
				$j = preg_match( '~^(Codetic|Manager)$~', $j ) ? '' : $j;
				$p = $e2 ? null : $this->img( (array) $g( 'image' ) );
				if ( $p && ! preg_match( '~\.svg$|google|logo~i', $p['url'] ) ) {
					$b[] = $p;
				}
				return array( self::node( 'quote', array( 'b' => $b, 'n' => trim( $n . ( $j ? ', ' . $j : '' ), ', ' ), 's' => 5 ) ) );
			case 'reviews': case 'testimonial-carousel':
				$c = array();
				foreach ( (array) $g( 'slides' ) as $x ) {
					$c[] = array( self::node( 'quote', array( 'b' => $this->html( $x['content'], true ), 'n' => esc_html( trim( $x['name'] . ', ' . $x['title'], ', ' ) ), 's' => 5 ) ) );
				}
				return array( self::node( 'grid', array( 'cells' => $c ) ) );
			case 'star-rating':
				return array( self::node( 'stars', array( 'n' => (float) ( $g( 'rating' ) ? $g( 'rating' ) : 5 ) ) ) );
			case 'gallery': case 'image-carousel': case 'image-gallery':
				$i = array();
				foreach ( (array) ( $g( 'gallery' ) ? $g( 'gallery' ) : ( $g( 'carousel' ) ? $g( 'carousel' ) : $g( 'wp_gallery' ) ) ) as $x ) {
					$i[] = $this->img( (array) $x );
				}
				$i = array_values( array_filter( $i, function ( $x ) { return $x && ! preg_match( '~חוות-דעת|testimonal|המלצ|2024/0[12]/(?:Screenshot_(?:[689]|1\d)|x3|לאתר-1\d)[.-]~u', rawurldecode( $x['url'] ) ); } ) );
				return count( $i ) > 1 || ( $i && 1 === count( (array) $g( 'gallery' ) ) ) ? array( self::node( 'gal', array( 'items' => $i ) ) ) : array();
			case 'nested-carousel':
				$c = array();
				foreach ( isset( $e['elements'] ) ? $e['elements'] : array() as $x ) {
					$w = $this->walk( array( $x ) );
					if ( $w ) {
						$c[] = $w;
					}
				}
				return $c ? array( self::node( 'grid', array( 'cells' => $c ) ) ) : array();
			case 'nested-accordion':
				$a = array();
				foreach ( (array) $g( 'items' ) as $k => $x ) {
					$a[] = array( self::inline( $x['item_title'] ), isset( $e['elements'][ $k ] ) ? $this->walk( array( $e['elements'][ $k ] ) ) : array() );
				}
				return array( self::node( 'acc', array( 'items' => $a ) ) );
			case 'counter':
				return array( self::node( 'p', array( 'h' => esc_html( trim( $g( 'prefix' ) . $g( 'ending_number' ) . $g( 'suffix' ) ) ), 'big' => true ) ) );
			case 'animated-headline':
				$h = trim( $g( 'before_text' ) . ' ' . $g( 'highlighted_text' ) . ' ' . $g( 'after_text' ) );
				return $h ? array( self::node( 'h', array( 'l' => (int) substr( $g( 'tag' ) ? $g( 'tag' ) : 'h3', 1 ), 'h' => esc_html( preg_replace( '~\s+~u', ' ', $h ) ), 'id' => '' ) ) ) : array();
			case 'social-icons':
				$b     = array();
				$names = array( 'youtube' => 'YouTube', 'spotify' => 'Spotify', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok', 'whatsapp' => 'WhatsApp', 'apple' => 'Apple Podcasts', 'podcast' => 'Podcast', 'google' => 'Google' );
				foreach ( (array) $g( 'social_icon_list' ) as $x ) {
					foreach ( $names as $k => $v ) {
						if ( ! empty( $x['link']['url'] ) && false !== strpos( wp_json_encode( $x['social_icon'] ), $k ) ) {
							$b[] = array( $v, $x['link']['url'] );
							break;
						}
					}
				}
				return $b ? array( self::node( 'btn', array( 'items' => $b ) ) ) : array();
			case 'form':
				return array( self::node( 'form', array( 'btn' => $g( 'button_text' ) ) ) );
			case 'posts': case 'archive-posts': case 'loop-grid':
				$ids = array();
				foreach ( (array) $g( 'posts_include_term_ids' ) as $i ) {
					$ids[] = (int) apply_filters( 'gf_convert_term', (int) $i );
				}
				return array( self::node( 'posts', array( 'cat' => implode( ',', array_filter( $ids ) ) ) ) );
		}
		$this->log[] = "widget $t";
		return array();
	}
	private function tpl_nodes( $id ) {
		$d = json_decode( (string) $this->tpl( $id ), true );
		if ( ! $d || $this->depth > 3 ) {
			$this->log[] = "template $id";
			return array();
		}
		$this->depth++;
		$r = $this->walk( $d );
		$this->depth--;
		return $r;
	}

	/* ---------- arranging ---------- */
	private static function text_of( $ns ) {
		$o = '';
		array_walk_recursive( $ns, function ( $v, $k ) use ( &$o ) {
			if ( 'h' === $k && is_string( $v ) ) {
				$o .= ' ' . self::tx( $v );
			}
		} );
		return $o;
	}
	private static function only( $ns, $types ) {
		foreach ( $ns as $n ) {
			if ( ! in_array( $n['t'], $types, true ) ) {
				return false;
			}
		}
		return (bool) $ns;
	}
	/** Flat list of sections, each one a list of nodes. */
	private function sections( $top ) {
		$out = array();
		foreach ( $top as $e ) {
			$ns  = $this->walk( array( $e ) );
			$cur = array( 'id' => '', 'b' => array() );
			$put = function () use ( &$out, &$cur ) {
				if ( $cur['b'] ) {
					$out[] = $cur;
				}
				$cur = array( 'id' => '', 'b' => array() );
			};
			$add = function ( $ns ) use ( &$add, &$cur, $put ) {
				foreach ( $ns as $n ) {
					if ( 'sec' === $n['t'] ) {
						$put();
						$cur['id'] = isset( $n['id'] ) ? $n['id'] : '';
						$add( $n['b'] );
						$put();
					} elseif ( 'anchor' === $n['t'] ) {
						$cur['id'] = $n['id'];
						$cur['b'][] = $n;
					} else {
						$cur['b'][] = $n;
					}
				}
			};
			$add( $ns );
			$put();
			$k = count( $out ) - 1;
			if ( $k >= 0 && 'stars' === $out[ $k ]['b'][0]['t'] ) {
				$out[ $k ]['b'] = $this->starred( $out[ $k ]['b'] );
			}
		}
		// A lone title belongs to what follows it.
		$m = array();
		foreach ( $out as $s ) {
			$last = count( $m ) - 1;
			if ( 1 === count( $s['b'] ) && 'box' === $s['b'][0]['t'] && self::only( $s['b'][0]['b'], array( 'h', 'p' ) ) ) {
				$s['b'] = $s['b'][0]['b']; // One card alone is simply a title with a few words.
				$s['b'][0]['l'] = isset( $s['b'][0]['l'] ) ? 2 : 0;
			}
			if ( $last >= 0 && self::only( $m[ $last ]['b'], array( 'h', 'p' ) ) && 'h' === $m[ $last ]['b'][0]['t'] && mb_strlen( self::text_of( $m[ $last ]['b'] ) ) < 320 && self::only( $s['b'], array( 'grid', 'cols' ) ) && $this->boxes( $s['b'][0] ) ) {
				$m[ $last ]['b'] = array_merge( $m[ $last ]['b'], $s['b'] );
				continue;
			}
			if ( $last >= 0 && $this->is_title( $m[ $last ]['b'] ) && ! $this->is_title( $s['b'] ) ) {
				$m[ $last ]['b'] = array_merge( $m[ $last ]['b'], $s['b'] );
				$m[ $last ]['id'] = $m[ $last ]['id'] ? $m[ $last ]['id'] : $s['id'];
			} elseif ( $last >= 0 && self::only( $s['b'], array( 'grid', 'cols' ) ) && ! $s['id'] && self::only( array_slice( $m[ $last ]['b'], -1 ), array( 'grid' ) ) ) {
				$m[ $last ]['b'] = array_merge( $m[ $last ]['b'], $s['b'] );
			} elseif ( $last >= 0 && self::only( $s['b'], array( 'grid', 'quote' ) ) && $this->ends_wall( $m[ $last ]['b'] ) && $this->ends_wall( $s['b'] ) ) {
				$m[ $last ]['b'] = array_merge( $m[ $last ]['b'], $s['b'] );
			} elseif ( $last >= 0 && self::only( $s['b'], array( 'btn' ) ) ) {
				$m[ $last ]['b'] = array_merge( $m[ $last ]['b'], $s['b'] );
			} else {
				$m[] = $s;
			}
		}
		return $m;
	}
	private function ends_wall( $b ) {
		$n = end( $b );
		return $n && ( 'quote' === $n['t'] || ( 'grid' === $n['t'] && $this->wall( $n ) ) );
	}
	private function is_title( $b ) {
		foreach ( $b as $n ) {
			if ( 'anchor' === $n['t'] || 'h' === $n['t'] || ( 'p' === $n['t'] && ! empty( $n['big'] ) ) || ( 'box' === $n['t'] && ! empty( $n['flat'] ) ) || ( 'box' === $n['t'] && self::only( $n['b'], array( 'img', 'h' ) ) ) ) {
				continue;
			}
			return false;
		}
		return true;
	}
	/** Takes the page title, opening words, buttons and picture out of the first section. */
	private function head( &$secs ) {
		$h = array( 'h1' => '', 'sub' => '', 'lead' => array(), 'btns' => array(), 'img' => 0 );
		foreach ( array_slice( array_keys( $secs ), 0, 4 ) as $k ) {
			$flat = self::flat( $secs[ $k ]['b'] );
			foreach ( $flat as $i => $n ) {
				if ( 'h' === $n['t'] && 1 === $n['l'] ) {
					$h['h1'] = str_replace( '<br><br>', '<br>', $n['h'] );
					unset( $flat[ $i ] );
					break;
				}
			}
			if ( ! $h['h1'] ) {
				continue;
			}
			$rest = array();
			$stop = false;
			foreach ( $flat as $n ) {
				$words = isset( $n['h'] ) && is_string( $n['h'] ) ? mb_strlen( self::tx( $n['h'] ) ) : 0;
				$used  = mb_strlen( self::tx( implode( ' ', $h['lead'] ) ) );
				if ( ! $stop && ! $h['img'] && 'img' === $n['t'] && ( $n['id'] || $n['url'] ) && empty( $n['ico'] ) ) {
					$h['img'] = $n['id'] ? $n['id'] : $n['url'];
				} elseif ( ! $stop && 'h' === $n['t'] && ( 1 === $n['l'] || ( ! $h['sub'] && ! $h['lead'] ) ) ) {
					$h['sub'] = trim( $h['sub'] . ' ' . $n['h'] );
				} elseif ( ! $stop && 'p' === $n['t'] && ( empty( $n['id'] ) ) && $used + $words < 620 ) {
					$h['lead'][] = $n['h'];
				} elseif ( ! $stop && 'btn' === $n['t'] ) {
					$h['btns'] = array_merge( $h['btns'], $n['items'] );
				} elseif ( 'anchor' !== $n['t'] ) {
					if ( ! in_array( $n['t'], array( 'form', 'vid', 'mp4', 'img' ), true ) ) {
						$stop = true;
					}
					$rest[] = $n;
				}
			}
			if ( $rest ) {
				$secs[ $k ]['b'] = $rest;
			} else {
				unset( $secs[ $k ] );
			}
			$secs = array_values( $secs );
			foreach ( $h['lead'] as $x => $l ) {
				if ( preg_match( '~^נכתב על ידי~u', self::tx( $l ) ) ) {
					$h['author'] = $l;
					$h['face']   = $h['img'];
					$h['img']    = 0;
					unset( $h['lead'][ $x ] );
				}
			}
			$h['lead'] = array_values( $h['lead'] );
			return $h;
		}
		$h['h1'] = esc_html( $this->title );
		// Landing pages used to carry their own small header: a name, a logo and a button.
		$flat = $secs ? self::flat( array_map( function ( $n ) { return 'grid' === $n['t'] ? array( 't' => 'cols' ) + $n : $n; }, $secs[0]['b'] ) ) : array();
		if ( count( $flat ) > 1 && self::only( $flat, array( 'h', 'p', 'img', 'btn', 'anchor' ) ) && mb_strlen( self::text_of( $flat ) ) < 60 && in_array( 'btn', wp_list_pluck( $flat, 't' ), true ) ) {
			foreach ( $flat as $n ) {
				if ( 'btn' === $n['t'] ) {
					$h['btns'] = array_merge( $h['btns'], $n['items'] );
				} elseif ( 'h' === $n['t'] || 'p' === $n['t'] ) {
					$h['sub'] = trim( $h['sub'] . ' ' . $n['h'] );
				}
			}
			array_shift( $secs );
		}
		return $h;
	}
	private static function flat( $ns ) {
		$text = false;
		foreach ( $ns as $n ) {
			if ( 'cols' === $n['t'] ) {
				$text = true;
			}
		}
		if ( ! $text ) {
			return $ns;
		}
		$o = array();
		foreach ( $ns as $n ) {
			if ( 'cols' === $n['t'] ) {
				foreach ( $n['cells'] as $c ) {
					$o = array_merge( $o, self::flat( $c ) );
				}
			} else {
				$o[] = $n;
			}
		}
		return $o;
	}

	/* ---------- nodes => blocks ---------- */
	private static function b( $name, $attrs, $html ) {
		$a = $attrs ? ' ' . serialize_block_attributes( $attrs ) : '';
		return "<!-- wp:$name$a -->\n$html\n<!-- /wp:$name -->\n\n";
	}
	private static function grp( $class, $inner, $tag = 'div', $id = '' ) {
		$a = array( 'className' => $class );
		if ( 'div' !== $tag ) {
			$a = array( 'tagName' => $tag ) + $a;
		}
		$i = $id ? ' id="' . esc_attr( $id ) . '"' : '';
		return self::b( 'group', $a, "<$tag$i class=\"wp-block-group $class\">" . trim( $inner ) . "</$tag>" );
	}
	private function out( $ns ) {
		$o = '';
		foreach ( $ns as $n ) {
			$o .= $this->one( $n );
		}
		return $o;
	}
	private function one( $n ) {
		switch ( $n['t'] ) {
			case 'p':
				if ( strpos( $n['h'], '<br><br>' ) ) {
					$o = '';
					foreach ( explode( '<br><br>', $n['h'] ) as $x ) {
						$o .= '' === self::tx( $x ) ? '' : $this->one( array( 'h' => force_balance_tags( trim( $x ) ) ) + $n );
					}
					if ( substr_count( $n['h'], '<strong>' ) === substr_count( $o, '<strong>' ) && false === strpos( $o, '<br></br>' ) ) {
						return $o;
					}
					$n['h'] = str_replace( '<br><br>', '<br>', $n['h'] );
				}
				if ( ! empty( $n['big'] ) && mb_strlen( self::tx( $n['h'] ) ) > 200 ) {
					$n['big'] = false;
					if ( preg_match( '~^<a [^>]*>((?!</a>).)*</a>$~su', $n['h'] ) ) {
						return self::b( 'paragraph', array( 'className' => 'gx-quiet' ), "<p class=\"gx-quiet\">{$n['h']}</p>" );
					}
				}
				if ( preg_match( '~^\d{1,2}$~', self::tx( $n['h'] ) ) ) {
					$n['num'] = true;
				}
				$c = ! empty( $n['fig'] ) ? 'gx-fig' : ( ! empty( $n['big'] ) && empty( $n['num'] ) ? 'gx-big' : ( ! empty( $n['num'] ) ? 'gx-num' : '' ) );
				return self::b( 'paragraph', $c ? array( 'className' => $c ) : array(), '<p' . ( $c ? " class=\"$c\"" : '' ) . ">{$n['h']}</p>" );
			case 'h':
				$l = max( 2, min( 6, $n['l'] ) );
				$n['h'] = str_replace( '<br><br>', '<br>', $n['h'] );
				$i = ! empty( $n['id'] ) ? ' id="' . esc_attr( $n['id'] ) . '"' : '';
				$a = 2 === $l ? array() : array( 'level' => $l );
				$k = '';
				if ( mb_strlen( self::tx( $n['h'] ) ) > 95 ) {
					$a['className'] = 'gx-long';
					$k              = ' gx-long';
				}
				return self::b( 'heading', $a, "<h$l class=\"wp-block-heading$k\"$i>{$n['h']}</h$l>" );
			case 'img':
				$ico = ! empty( $n['ico'] );
				$a   = array( 'id' => $n['id'], 'sizeSlug' => 'large', 'linkDestination' => $n['href'] ? 'custom' : 'none' );
				if ( ! $n['id'] ) {
					unset( $a['id'] );
				}
				$fit = ! $ico && ! empty( $n['fit'] );
				if ( $ico || $fit ) {
					$a['className'] = $ico ? 'gx-ico' : 'gx-fit';
				}
				$i = '<img src="' . ( 0 === strpos( $n['url'], 'data:' ) ? $n['url'] : esc_url( $n['url'] ) ) . '" alt="' . esc_attr( $n['alt'] ) . '"' . ( $n['id'] ? ' class="wp-image-' . $n['id'] . '"' : '' ) . '/>';
				if ( $n['href'] ) {
					$i = '<a href="' . esc_url( $n['href'] ) . '">' . $i . '</a>';
				}
				return self::b( 'image', $a, '<figure class="wp-block-image size-large' . ( $ico ? ' gx-ico' : ( $fit ? ' gx-fit' : '' ) ) . "\">$i" . ( $n['cap'] ? '<figcaption class="wp-element-caption">' . $n['cap'] . '</figcaption>' : '' ) . '</figure>' );
			case 'vid':
				return self::b( 'embed', array( 'url' => $n['url'], 'type' => 'video', 'providerNameSlug' => 'youtube', 'responsive' => true ), "<figure class=\"wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube\"><div class=\"wp-block-embed__wrapper\">\n{$n['url']}\n</div>" . ( $n['cap'] ? '<figcaption class="wp-element-caption">' . $n['cap'] . '</figcaption>' : '' ) . '</figure>' );
			case 'mp4':
				return self::b( 'video', array(), '<figure class="wp-block-video"><video controls preload="metadata" src="' . esc_url( $n['url'] ) . '" playsinline></video></figure>' );
			case 'btn':
				$o = '';
				foreach ( $n['items'] as $i ) {
					$ext = preg_match( '~^https?://~', $i[1] ) && 0 !== strpos( $i[1], home_url() ) ? ' target="_blank" rel="noopener"' : '';
					$o  .= self::b( 'button', array(), '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $i[1] ) . "\"$ext>" . esc_html( $i[0] ) . '</a></div>' );
				}
				return self::b( 'buttons', array(), '<div class="wp-block-buttons">' . trim( $o ) . '</div>' );
			case 'list':
				return $this->ls( $n['items'], $n['o'] );
			case 'acc':
				$o = '';
				foreach ( $n['items'] as $i ) {
					$o .= self::b( 'details', array(), "<details class=\"wp-block-details\"><summary>{$i[0]}</summary>" . trim( $this->out( $i[1] ) ) . '</details>' );
				}
				return $o;
			case 'table':
				return $this->table( $n['h'] );
			case 'quote':
				$st = $n['s'] ? self::b( 'paragraph', array( 'className' => 'gx-stars' ), '<p class="gx-stars">' . str_repeat( '★', (int) $n['s'] ) . '</p>' ) : '';
				return self::b( 'quote', array(), '<blockquote class="wp-block-quote">' . trim( $st . $this->out( $n['b'] ) ) . ( $n['n'] ? "<cite>{$n['n']}</cite>" : '' ) . '</blockquote>' );
			case 'stars':
				return self::b( 'paragraph', array( 'className' => 'gx-stars' ), '<p class="gx-stars">' . str_repeat( '★', (int) round( $n['n'] ) ) . '</p>' );
			case 'gal':
				$o = '';
				foreach ( $n['items'] as $i ) {
					$o .= $this->one( $i );
				}
				return self::grp( 'gx-gal', $o );
			case 'title':
				return self::grp( 'gx-title', $this->out( $n['b'] ) );
			case 'box':
				return self::grp( 'gx-card', $this->out( $n['b'] ) );
			case 'raw':
				return self::b( 'html', array(), $n['h'] );
			case 'posts':
				return self::b( 'shortcode', array(), '[gf_posts cat="' . esc_attr( $n['cat'] ) . '"]' );
			case 'form':
				return self::b( 'shortcode', array(), '[gf_form' . ( ! empty( $n['title'] ) ? ' title="' . esc_attr( $n['title'] ) . '"' : '' ) . ( ! empty( $n['lead'] ) ? ' lead="' . esc_attr( $n['lead'] ) . '"' : '' ) . ( $n['btn'] ? ' button="' . esc_attr( $n['btn'] ) . '"' : '' ) . ']' );
			case 'cols':
				return $this->cols( $n['cells'] );
			case 'grid':
				return $this->grid( $n['cells'] );
			case 'sec':
				return $this->out( $n['b'] );
		}
		return '';
	}
	private function ls( $items, $ord ) {
		$t = $ord ? 'ol' : 'ul';
		$o = '';
		foreach ( $items as $i ) {
			$o .= self::b( 'list-item', array(), "<li>{$i[0]}" . ( $i[1] ? trim( $this->ls( $i[1], false ) ) : '' ) . '</li>' );
		}
		return self::b( 'list', $ord ? array( 'ordered' => true ) : array(), "<$t class=\"wp-block-list\">" . trim( $o ) . "</$t>" );
	}
	private function table( $h ) {
		$rows = array();
		foreach ( self::dom( "<table>$h</table>" )->getElementsByTagName( 'tr' ) as $r ) {
			$c = array();
			foreach ( $r->childNodes as $x ) {
				if ( 'td' === $x->nodeName || 'th' === $x->nodeName ) {
					$v   = preg_replace( '~</(p|li|h\d|div)>\s*<(p|li|h\d|div)[^>]*>~', '<br>', self::inner( $x ) );
					$c[] = array( $x->nodeName, self::inline( $v ), (int) $x->getAttribute( 'colspan' ) );
				}
			}
			if ( $c && '' !== self::tx( implode( ' ', wp_list_pluck( $c, 1 ) ) ) ) {
				$rows[] = $c;
			}
		}
		if ( ! $rows ) {
			return '';
		}
		$tr   = function ( $r, $t ) {
			$o = '';
			foreach ( $r as $c ) {
				$o .= "<$t" . ( $c[2] > 1 ? ' colspan="' . $c[2] . '"' : '' ) . ">{$c[1]}</$t>";
			}
			return "<tr>$o</tr>";
		};
		$head = '<thead>' . $tr( array_shift( $rows ), 'th' ) . '</thead>';
		$o    = '';
		foreach ( $rows as $r ) {
			$o .= $tr( $r, 'td' );
		}
		return self::b( 'table', array( 'hasFixedLayout' => false ), "<figure class=\"wp-block-table\"><table>$head<tbody>$o</tbody></table></figure>" );
	}
	private function cols( $cells ) {
		$boxes = true;
		$media = 0;
		foreach ( $cells as $c ) {
			$boxes = $boxes && self::only( $c, array( 'box', 'quote' ) );
			$media += self::only( $c, array( 'img', 'vid', 'mp4' ) ) ? 1 : 0;
		}
		$short = true;
		foreach ( $cells as $c ) {
			$short = $short && self::only( $c, array( 'p' ) ) && mb_strlen( self::text_of( $c ) ) < 420;
		}
		if ( $boxes || $short ) {
			return $this->grid( $cells );
		}
		if ( count( $cells ) === $media ) {
			return $this->grid( $cells );
		}
		$o = '';
		foreach ( $cells as $c ) {
			$pic = self::only( $c, array( 'img', 'vid', 'mp4' ) );
			$cl  = $pic ? 'gx-media' : '';
			$o  .= self::b( 'column', $pic ? array( 'className' => $cl ) : array(), '<div class="wp-block-column' . ( $pic ? " $cl" : '' ) . '">' . trim( $this->out( $c ) ) . '</div>' );
		}
		return self::b( 'columns', array( 'className' => 'gx-split' ), '<div class="wp-block-columns gx-split">' . trim( $o ) . '</div>' );
	}
	/** name + date + stars + words + photo = one review. */
	private function review( $c ) {
		$q = $w = array();
		$n = '';
		foreach ( $c as $x ) {
			if ( 'quote' === $x['t'] && ! $x['n'] ) {
				$q = array_merge( $q, $x['b'] );
			} elseif ( 'img' === $x['t'] ) {
				$w[] = $x;
			} elseif ( in_array( $x['t'], array( 'h', 'p' ), true ) && mb_strlen( self::tx( $x['h'] ) ) < 40 ) {
				$n .= preg_match( '~^[★\s]+$~u', self::tx( $x['h'] ) ) ? '' : ', ' . self::tx( $x['h'] );
			} else {
				return $c;
			}
		}
		$star = false !== strpos( self::text_of( $c ), '★★★' );
		return $q || ( $w && $star ) ? array( self::node( 'quote', array( 'b' => array_merge( $q, $w ), 'n' => esc_html( trim( $n, ', ' ) ), 's' => 5 ) ) ) : $c;
	}
	private function grid( $cells ) {
		$o     = '';
		$kind  = 'cards';
		$list  = array();
		$plain = true;
		foreach ( $cells as $c ) { // A column that stacks several cards is just more cards.
			$c = $this->review( $c );
			if ( count( $c ) > 1 && self::only( $c, array( 'box' ) ) ) {
				foreach ( $c as $x ) {
					$list[] = array( $x );
				}
			} else {
				$list[] = $c;
			}
		}
		$media = $quote = $img = 0;
		$len   = 0;
		foreach ( $list as $c ) {
			$media += self::only( $c, array( 'vid', 'mp4' ) ) ? 1 : 0;
			$quote += self::only( $c, array( 'quote', 'stars' ) ) ? 1 : 0;
			$img   += self::only( $c, array( 'img' ) ) ? 1 : 0;
			$len    = max( $len, mb_strlen( self::text_of( $c ) ) );
		}
		$n    = count( $list );
		$btns = array();
		foreach ( $list as $c ) {
			$btns = self::only( $c, array( 'btn' ) ) && is_array( $btns ) ? array_merge( $btns, ...wp_list_pluck( $c, 'items' ) ) : null;
		}
		if ( $btns ) {
			return $this->one( self::node( 'btn', array( 'items' => $btns ) ) );
		}
		if ( $img === $n ) {
			return self::grp( 'gx-gal', implode( '', array_map( array( $this, 'out' ), $list ) ) );
		}
		if ( $media === $n ) {
			$kind = 'vids';
		} elseif ( $quote === $n ) {
			$kind = 'quotes';
		}
		$faces = 0;
		foreach ( $list as $c ) {
			$x      = 1 === count( $c ) && 'box' === $c[0]['t'] ? $c[0]['b'] : array();
			$name   = self::tx( self::text_of( $x ) );
			$faces += 2 === count( $x ) && 'img' === $x[0]['t'] && preg_match( '~\.(jpe?g|png|webp)$~i', $x[0]['url'] ) && 'p' === $x[1]['t'] && preg_match( '~^\S+ \S+( \S+)?$~u', $name ) && mb_strlen( $name ) < 22 ? 1 : 0;
		}
		if ( $n > 2 && $faces === $n ) {
			$kind = 'people';
		}
		$ask = $tick = 0;
		foreach ( $list as $c ) {
			$x    = 1 === count( $c ) && 'box' === $c[0]['t'] ? $c[0]['b'] : $c;
			$say  = self::tx( self::text_of( $x ) );
			$ask += preg_match( '~\?$~u', $say ) && mb_strlen( $say ) < 240 ? 1 : 0;
			$tx   = array_values( array_filter( $x, function ( $y ) { return 'img' !== $y['t'] || empty( $y['ico'] ); } ) );
			$tick += 1 === count( $tx ) && in_array( $tx[0]['t'], array( 'h', 'p' ), true ) && empty( $tx[0]['num'] ) && false === strpos( $tx[0]['h'], '<a ' ) && mb_strlen( $say ) < 170 ? 1 : 0;
		}
		if ( 'cards' === $kind && $n > 2 && $ask >= $n * .8 ) {
			$kind = 'asks';
		} elseif ( 'cards' === $kind && $n > 2 && $tick === $n ) {
			$kind = 'ticks';
		}
		if ( 'asks' === $kind || 'ticks' === $kind ) {
			foreach ( $list as $k => $c ) {
				$x = 1 === count( $c ) && 'box' === $c[0]['t'] ? $c[0]['b'] : $c;
				$list[ $k ] = array_values( array_filter( $x, function ( $y ) { return 'img' !== $y['t']; } ) );
			}
		}
		foreach ( $list as $c ) {
			if ( 1 === count( $c ) && in_array( $c[0]['t'], array( 'box', 'vid', 'quote', 'mp4' ), true ) ) {
				$o .= $this->one( $c[0] );
			} else {
				$o .= self::grp( 'gx-card', $this->out( $c ) );
			}
		}
		$cols = 'quotes' === $kind || 'vids' === $kind ? 3 : ( 0 === $n % 3 || $n > 4 ? 3 : 2 );
		if ( 4 === $n && $len < 90 ) {
			$cols = 4;
		}
		if ( 'asks' === $kind || 'ticks' === $kind ) {
			$cols = 2;
		}
		if ( $len > 420 && 'cards' === $kind ) {
			$cols = 2;
		}
		return self::grp( "gx-grid gx-$kind gx-$cols", $o );
	}
	/** A form inside a column gets the full width, after its neighbours. */
	private function lift( $b ) {
		$o = array();
		foreach ( $b as $n ) {
			$f = array();
			if ( in_array( $n['t'], array( 'cols', 'grid' ), true ) ) {
				$cells = array();
				foreach ( $n['cells'] as $c ) {
					$keep = array();
					foreach ( $this->lift( $c ) as $x ) {
						if ( 'form' === $x['t'] ) {
							$f[] = $x;
						} else {
							$keep[] = $x;
						}
					}
					if ( $keep ) {
						$cells[] = $keep;
					}
				}
				if ( $f ) {
					$o = array_merge( $o, count( $cells ) > 1 ? array( array( 'cells' => $cells ) + $n ) : ( $cells ? $cells[0] : array() ), $f );
					continue;
				}
			}
			$o[] = $n;
		}
		return $o;
	}
	/** "title, a few words, form" becomes one form with its own title. */
	private function forms( $b ) {
		foreach ( $b as $i => $n ) {
			if ( in_array( $n['t'], array( 'cols', 'grid' ), true ) ) {
				foreach ( $n['cells'] as $k => $c ) {
					$b[ $i ]['cells'][ $k ] = $this->forms( $c );
				}
			}
			if ( 'form' !== $n['t'] ) {
				continue;
			}
			$tt = '';
			$ld = array();
			for ( $j = $i - 1; $j >= 0; $j-- ) {
				if ( ! isset( $b[ $j ] ) ) {
					continue;
				}
				$x = $b[ $j ];
				if ( 'h' === $x['t'] || ( 'p' === $x['t'] && ! empty( $x['big'] ) && ! $tt ) ) {
					$tt = self::tx( $x['h'] );
					unset( $b[ $j ] );
					break;
				}
				if ( 'p' === $x['t'] && count( $ld ) < 2 ) {
					array_unshift( $ld, self::tx( $x['h'] ) );
					unset( $b[ $j ] );
					continue;
				}
				break;
			}
			if ( mb_strlen( $tt ) > 90 ) {
				array_unshift( $ld, $tt );
				$tt = '';
			}
			$b[ $i ]['title'] = $tt;
			$b[ $i ]['lead']  = implode( ' ', $ld );
		}
		return array_values( $b );
	}

	/** Free html as blocks. */
	public function markup( $html ) {
		return trim( $this->out( $this->html( $html, true ) ) );
	}

	public function run( $id ) {
		$p           = get_post( $id );
		$this->title = $p->post_title;
		$this->read  = 'post' === $p->post_type;
		$d           = json_decode( (string) get_post_meta( $id, '_elementor_data', true ), true );
		if ( ! $d ) {
			return null;
		}
		$secs = $this->sections( $d );
		$head = $this->head( $secs );
		$all  = array_merge( array(), ...wp_list_pluck( $secs, 'b' ) );
		if ( ! $this->read && self::only( $all, array( 'p', 'h', 'list', 'anchor', 'table' ) ) && $all ) {
			$this->read = true;
		}
		$films = 0;
		foreach ( $all as $n ) {
			$films += 'cols' === $n['t'] && in_array( 'vid', wp_list_pluck( array_merge( ...$n['cells'] ), 't' ), true ) ? 1 : 0;
		}
		if ( 'page' === $p->post_type && $films > 4 ) {
			$this->read = false; // A list of episodes, not a text to read.
		}
		$body = '';
		$alt  = 0;
		foreach ( $secs as $s ) {
			$s['b'] = $this->lift( $this->forms( $s['b'] ) );
			$s['b'] = array_values( array_filter( $s['b'], function ( $n ) { return 'anchor' !== $n['t']; } ) );
			if ( ! $s['b'] ) {
				continue;
			}
			if ( $this->read ) {
				$body .= $this->out( $s['b'] );
				continue;
			}
			// A form always stands on its own.
			$run = array();
			foreach ( array_merge( $s['b'], array( null ) ) as $n ) {
				if ( null !== $n && 'form' !== $n['t'] ) {
					$run[] = $n;
					continue;
				}
				if ( $run ) {
					$body .= $this->section( $run, $s['id'], $alt );
					$s['id'] = '';
					$run = array();
				}
				if ( $n ) {
					$body .= $this->one( $n );
				}
			}
		}
		$many = substr_count( $body, '<!-- wp:quote' ) > 40 && substr_count( $body, '<section' ) < 5;
		return array( 'head' => $head, 'body' => trim( $body ), 'layout' => $many ? 'praise' : ( $this->read ? 'read' : 'flow' ), 'log' => $this->log, 'schema' => $this->schema );
	}
	/** stars, words, a picture and a name written one under the other: a review. */
	private function starred( $b ) {
		$seen = false;
		$w = array();
		$n = array();
		foreach ( self::flat( array_slice( $b, 1 ) ) as $x ) {
			if ( ! in_array( $x['t'], array( 'p', 'h', 'img', 'list', 'box' ), true ) ) {
				return $b;
			}
			foreach ( 'box' === $x['t'] ? $x['b'] : array( $x ) as $y ) {
				if ( 'img' === $y['t'] && ! empty( $y['ico'] ) ) {
					$seen = true; // The logo of the site the review came from.
					continue;
				}
				if ( in_array( $y['t'], array( 'p', 'h' ), true ) && $w && mb_strlen( self::tx( $y['h'] ) ) < 90 && ( 'h' === $y['t'] || $n || $seen || ! empty( $y['big'] ) ) ) {
					$n[] = self::tx( $y['h'] );
				} else {
					$w[] = $y;
				}
			}
		}
		return $w ? array( self::node( 'quote', array( 'b' => $w, 'n' => esc_html( implode( ', ', $n ) ), 's' => (int) round( $b[0]['n'] ) ) ) ) : $b;
	}
	private function boxes( $n ) {
		if ( ! in_array( $n['t'], array( 'grid', 'cols' ), true ) ) {
			return false;
		}
		foreach ( $n['cells'] as $c ) {
			if ( ! self::only( $c, array( 'box' ) ) || self::only( $c[0]['b'], array( 'img' ) ) ) {
				return false;
			}
		}
		return true;
	}
	private function wall( $g ) {
		foreach ( $g['cells'] as $c ) {
			$c = $this->review( $c );
			if ( ! self::only( $c, array( 'quote' ) ) ) {
				return false;
			}
		}
		return true;
	}
	/** Small arrangements: numbered steps become cards, a picture sits beside its words, an icon beside its title. */
	private function tidy( $b ) {
		$num = array();
		foreach ( $b as $i => $n ) {
			if ( 'h' === $n['t'] && preg_match( '~^\d{1,2}$~', self::tx( $n['h'] ) ) ) {
				$num[] = $i;
			}
		}
		if ( count( $num ) > 2 ) {
			$cells = array();
			$end   = count( $b );
			for ( $j = end( $num ) + 1; $j < count( $b ); $j++ ) {
				if ( 'h' === $b[ $j ]['t'] && $b[ $j ]['l'] <= 2 || ! in_array( $b[ $j ]['t'], array( 'h', 'p', 'list', 'img' ), true ) ) {
					$end = $j;
					break;
				}
			}
			foreach ( $num as $k => $i ) {
				$to      = isset( $num[ $k + 1 ] ) ? $num[ $k + 1 ] : $end;
				$cells[] = array_merge( array( self::node( 'p', array( 'h' => self::tx( $b[ $i ]['h'] ), 'num' => true ) ) ), array_slice( $b, $i + 1, $to - $i - 1 ) );
			}
			$b = array_merge( array_slice( $b, 0, $num[0] ), array( self::node( 'grid', array( 'cells' => $cells ) ) ), array_slice( $b, $end ) );
		}
		// Rows of cards that follow each other are one row; pictures and films stand beside their words.
		$o = array();
		foreach ( $b as $n ) {
			$k = count( $o ) - 1;
			if ( $this->boxes( $n ) && $k >= 0 && $this->boxes( $o[ $k ] ) ) {
				$o[ $k ] = self::node( 'grid', array( 'cells' => array_merge( $o[ $k ]['cells'], $n['cells'] ) ) );
			} else {
				$o[] = $n;
			}
		}
		$b     = $o;
		$media = $words = array();
		$only  = true;
		foreach ( $b as $n ) {
			if ( in_array( $n['t'], array( 'vid', 'mp4' ), true ) || ( 'img' === $n['t'] && empty( $n['ico'] ) ) ) {
				$media[] = $n;
			} elseif ( 'box' === $n['t'] && self::only( $n['b'], array( 'img', 'h' ) ) ) {
				foreach ( $n['b'] as $x ) {
					if ( 'h' === $x['t'] ) {
						$x['l'] = 2;
						$words[] = $x;
					}
				}
			} else {
				$only    = $only && in_array( $n['t'], array( 'h', 'p', 'btn', 'list', 'img' ), true );
				$words[] = $n;
			}
		}
		if ( $media && $words && $only && count( $b ) > 1 ) {
			$b = 1 === count( $media ) ? array( self::node( 'cols', array( 'cells' => array( $words, $media ) ) ) )
				: array_merge( $words, array( self::node( 'grid', array( 'cells' => array_map( function ( $m ) { return array( $m ); }, $media ) ) ) ) );
		}
		$o = array();
		foreach ( $b as $n ) {
			$k = count( $o ) - 1;
			if ( 'grid' === $n['t'] && $k >= 0 && 'grid' === $o[ $k ]['t'] && $this->wall( $n ) && $this->wall( $o[ $k ] ) ) {
				$o[ $k ]['cells'] = array_merge( $o[ $k ]['cells'], $n['cells'] );
			} elseif ( 'box' === $n['t'] && $k >= 0 && 'box' === $o[ $k ]['t'] && ! self::only( $n['b'], array( 'img', 'h' ) ) === ! self::only( $o[ $k ]['b'], array( 'img', 'h' ) ) ) {
				$o[ $k ] = self::node( 'grid', array( 'row' => true, 'cells' => array( array( $o[ $k ] ), array( $n ) ) ) );
			} elseif ( 'box' === $n['t'] && $k >= 0 && ! empty( $o[ $k ]['row'] ) ) {
				$o[ $k ]['cells'][] = array( $n );
			} elseif ( 'quote' === $n['t'] && $k >= 0 && 'grid' === $o[ $k ]['t'] && $this->wall( $o[ $k ] ) ) {
				$o[ $k ]['cells'][] = array( $n );
			} elseif ( 'quote' === $n['t'] && $k >= 0 && 'quote' === $o[ $k ]['t'] ) {
				$o[ $k ] = self::node( 'grid', array( 'cells' => array( array( $o[ $k ] ), array( $n ) ) ) );
			} else {
				$o[] = $n;
			}
		}
		$b = $o;
		$o = array();
		foreach ( $b as $i => $n ) {
			$next = isset( $b[ $i + 1 ] ) ? $b[ $i + 1 ]['t'] : '';
			if ( 'box' === $n['t'] && 2 === count( $n['b'] ) && self::only( $n['b'], array( 'img', 'h' ) ) && in_array( $next, array( 'grid', 'cols' ), true ) ) {
				$n['b'][1]['l'] = 2;
				$n['t']         = 'title';
			}
			$o[] = $n;
		}
		$b = array();
		foreach ( $o as $i => $n ) { // A title whose pictures are gone.
			$next = isset( $o[ $i + 1 ] ) ? $o[ $i + 1 ]['t'] : '';
			if ( 'h' === $n['t'] && preg_match( '~^(חוות דעת|ביקורות)~u', self::tx( $n['h'] ) ) && in_array( $next, array( '', 'btn', 'h' ), true ) ) {
				continue;
			}
			$b[] = $n;
		}
		if ( count( $b ) > 2 && 'img' === $b[0]['t'] && empty( $b[0]['ico'] ) && self::only( array_slice( $b, 1 ), array( 'h', 'p', 'btn', 'list' ) ) ) {
			$b = array( self::node( 'cols', array( 'cells' => array( array_slice( $b, 1 ), array( $b[0] ) ) ) ) );
		}
		return $b;
	}
	private function section( $b, $id, &$alt ) {
		$b     = $this->tidy( $b );
		$types = wp_list_pluck( $b, 't' );
		$txt   = mb_strlen( self::text_of( $b ) );
		$c     = 'gx';
		if ( self::only( $b, array( 'p', 'h', 'list', 'btn', 'stars' ) ) ) {
			$c .= $txt < 420 ? ' gx-say' : ' gx-text';
		} elseif ( self::only( $b, array( 'cols' ) ) ) {
			$c .= ' gx-duo';
		}
		$alt++;
		$tone = array( '', 'gx-mist', '', 'gx-dark' );
		$tn   = $tone[ $alt % 4 ];
		if ( 'gx-dark' === $tn && ( $txt > 1500 || in_array( 'table', $types, true ) || in_array( 'acc', $types, true ) || in_array( 'gal', $types, true ) || in_array( 'raw', $types, true ) ) ) {
			$tn = 'gx-mist';
		}
		$html = $this->out( $b );
		if ( preg_match( '~gx-(asks|vids)~', $html ) && $txt < 1500 ) {
			$tn = 'gx-dark';
		} elseif ( false !== strpos( $c, 'gx-say' ) && in_array( 'btn', $types, true ) ) {
			$tn = 'gx-dark gx-band';
		}
		$force = 0 === strpos( $tn, 'gx-dark' ) && ( preg_match( '~gx-(asks|vids)~', $html ) || false !== strpos( $tn, 'band' ) );
		if ( 0 === strpos( $tn, 'gx-dark' ) && $this->dark && ! $force ) {
			$tn = '';
		}
		$this->dark = 0 === strpos( $tn, 'gx-dark' );
		return self::grp( trim( "$c $tn" ), $html, 'section', $id );
	}
}

/** Saves the text and leaves the "last changed" date as it was: the words did not change. */
function gf_convert_save( $id, $body ) {
	$p    = get_post( $id );
	$keep = function ( $d ) use ( $p ) {
		$d['post_modified']     = $p->post_modified;
		$d['post_modified_gmt'] = $p->post_modified_gmt;
		return $d;
	};
	add_filter( 'wp_insert_post_data', $keep, 99 );
	wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $body ) ) );
	remove_filter( 'wp_insert_post_data', $keep, 99 );
}

/** Old cartoons => drawn emblems, by the words that stand next to them. */
function gf_convert_emblems( $html ) {
	$html = preg_replace( '~<!-- wp:image [^>]*-->\s*<figure[^>]*><img[^>]*(?:decor-left|decor-2|decor)\.svg[^>]*>.*?<!-- /wp:image -->\s*~su', '', $html );
	return preg_replace_callback( '~<!-- wp:image (?:(?!-->).)*-->\s*<figure[^>]*>(?:<a [^>]*>)?<img src="([^"]+)" alt="([^"]*)"[^>]*>(?:(?!<!-- /wp:image).)*<!-- /wp:image -->~su', function ( $m ) use ( $html ) {
		if ( ! gf_dull_pic( $m[1][0] ) || preg_match( '~Favicon~', $m[1][0] ) ) {
			return $m[0][0];
		}
		if ( preg_match( '~מיצוי-זכויות~u', rawurldecode( $m[1][0] ) ) ) {
			return ''; // The page's own head carries the emblem now.
		}
		$next = substr( $html, $m[0][1] + strlen( $m[0][0] ), 2600 );
		$near = preg_match( '~<(h[2-4]|p)\b[^>]*>(.*?)</\1>~su', $next, $x ) ? wp_strip_all_tags( $x[2] ) : '';
		$ic   = gf_topic( $near ? $near : $m[2][0] );
		return '<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gx-emb"} -->' . "\n" . '<figure class="wp-block-image size-full gx-emb"><img src="' . esc_url( GF_URI . "/assets/img/ic/$ic.svg" ) . '" alt="' . $m[2][0] . '"/></figure>' . "\n<!-- /wp:image -->";
	}, $html, -1, $n, PREG_OFFSET_CAPTURE );
}

/** Maria Katz's page: names for its areas, and the press slider with its four pictures (they were inside the old code). */
function gf_convert_bio( $html ) {
	$names = array( 'מה עשיתי ב-17' => 'bio-17', 'מהשטח, לאקדמיה' => 'bio-do', 'LUX CARE [-–]' => 'bio-lux gx-dark', 'מדריך ופודקאסט' => 'bio-doors', 'מריה כץ בתקשורת' => 'bio-media', 'מה זה גולד פקטור' => 'bio-gf', 'איך אני יודעת' => 'bio-res', 'מה כולל הליווי' => 'bio-side' );
	$parts = preg_split( '~(?=<!-- wp:group \{"tagName":"section")~', $html );
	foreach ( $parts as &$p ) {
		foreach ( $names as $k => $c ) {
			if ( preg_match( "~<h2[^>]*>[^<]*$k~u", $p ) ) {
				$c = false !== strpos( $c, 'gx-dark' ) ? $c : $c;
				$p = preg_replace( '~"className":"gx( gx-mist| gx-text)*~', '"className":"gx ' . $c, $p, 1 );
				$p = preg_replace( '~class="wp-block-group gx( gx-mist| gx-text)*~', 'class="wp-block-group gx ' . $c, $p, 1 );
			}
		}
	}
	unset( $p );
	$html = implode( '', $parts );
	$html = preg_replace( '~<!-- wp:paragraph -->\s*<p>(<strong>העיקרון שמוביל)~u', "<!-- wp:paragraph {\"className\":\"gx-creed\"} -->\n<p class=\"gx-creed\">$1", $html );
	$alts = array( 1 => 'אישה מבוגרת עם הליכון ולצדה אשת צוות במסדרון של מסגרת סיעודית', 'מריה כץ מתראיינת בתוכנית הדו״ח היומי ברשת 13', 'מריה כץ באולפן לילה TALK ברשת 13', 'אברהם אלון, דייר בדיור מוגן, בתצלום מתוך כתבת ynet', 'מריה כץ מתראיינת בתוכנית פותחים יום ברשת 13', 'מריה כץ ליד המיקרופון באולפן רדיו תל אביב' );
	$at   = strpos( $html, 'id="maria-media"' );
	$rest = substr( $html, $at );
	$n    = 0;
	$rest = preg_replace( '~gx-grid gx-cards gx-2~', 'gx-grid gx-cards gx-slide', $rest, 2 );
	$end  = strpos( $rest, '</section>' );
	$ord  = 6 === substr_count( substr( $rest, 0, $end ), '<div class="wp-block-group gx-card">' ) ? array( 1 => 1, 2, 3, 5, 6, 4 ) : array( 1 => 1, 2, 3, 4 ); // two interviews joined in December 2026, before the last one
	$i    = 0;
	$in   = preg_replace_callback( '~(<div class="wp-block-group gx-card">)~', function ( $m ) use ( &$i, $alts, $ord ) {
		$i++;
		$n = isset( $ord[ $i ] ) ? $ord[ $i ] : 0;
		return isset( $alts[ $n ] ) ? $m[1] . "<!-- wp:image {\"sizeSlug\":\"full\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-full\"><img src=\"" . esc_url( GF_URI . "/assets/img/maria-media-$n.webp" ) . '" alt="' . esc_attr( $alts[ $n ] ) . "\"/></figure>\n<!-- /wp:image -->\n\n" : $m[1];
	}, substr( $rest, 0, $end ) );
	$in   = preg_replace( '~<!-- wp:paragraph -->\s*<p>(תמונת אילוסטרציה|צילום:[^<]*)</p>~u', "<!-- wp:paragraph {\"className\":\"gx-credit\"} -->\n<p class=\"gx-credit\">$1</p>", $in );
	return substr( $html, 0, $at ) . $in . substr( $rest, $end );
}

/** The price charts were pictures. The same numbers, as tables that draw themselves (class gx-chart). */
function gf_convert_charts( $html ) {
	$sets = array(
		'פילוח-מחירים-בחדר-עם-שותפה' => array(
			'ארצי'       => array( '18,000-16,000' => 12, '20,000-18,000' => 41, '22,000-21,000' => 22, '25,000-23,000' => 20, '27,000-25,000' => 5 ),
			'אזור השפלה' => array( '18,000-16,000' => 13, '20,500-18,500' => 38, '22,500-21,000' => 38, '25,000-23,000' => 13, '27,000-25,000' => 0 ),
		),
		'פילוח-מחירים-בחדר-פרטי'     => array(
			'ארצי' => array( '19,000-21,500' => 3, '22,000-23,500' => 14, '24,500-18,500' => 24, '26,000-27,500' => 5, '28,000-29,500' => 10, '30,000 ומעלה' => 26 ),
		),
	);
	foreach ( $sets as $file => $charts ) {
		$html = preg_replace_callback( '~<!-- wp:image (?:(?!-->).)*-->\s*<figure[^>]*><img src="[^"]*' . $file . '[^>]*>(?:<figcaption[^>]*>(.*?)</figcaption>)?</figure>\s*<!-- /wp:image -->(\s*<!-- wp:paragraph -->\s*<p><a[^>]*>[^<]*</a></p>\s*<!-- /wp:paragraph -->)?~su', function ( $m ) use ( $charts ) {
			$o = "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . $m[1] . "</h3>\n<!-- /wp:heading -->";
			foreach ( $charts as $t => $rows ) {
				$o .= "\n\n<!-- wp:table {\"hasFixedLayout\":false,\"className\":\"gx-chart\"} -->\n<figure class=\"wp-block-table gx-chart\"><table><tbody>";
				foreach ( $rows as $k => $v ) {
					$o .= "<tr><td>$k</td><td>$v%</td></tr>";
				}
				$o .= "</tbody></table><figcaption class=\"wp-element-caption\">$t</figcaption></figure>\n<!-- /wp:table -->";
			}
			return $o;
		}, $html );
	}
	return $html;
}

/** The wide picture at the top of the old page. Pages of the service catalogue borrow the one of the matching service. */
function gf_convert_scene( $id ) {
	$own = function ( $id ) {
		$e = get_post_meta( $id, '_elementor_data', true );
		$e = is_array( $e ) ? $e : json_decode( (string) $e, true );
		foreach ( array_slice( (array) $e, 0, 1 ) as $s ) {
			$g = function ( $k ) use ( $s ) {
				$i = isset( $s['settings'][ $k ]['id'] ) ? (int) apply_filters( 'gf_convert_id', (int) $s['settings'][ $k ]['id'] ) : 0;
				$m = $i ? wp_get_attachment_metadata( $i ) : array();
				return $i && ! empty( $m['width'] ) ? array( $i, $m['width'], $m['height'] ) : array( 0, 0, 1 );
			};
			$w = $g( 'background_image' );
			$n = $g( 'background_image_mobile' );
			if ( $w[1] >= 1400 && $w[1] > $w[2] * 1.5 && ! preg_match( '~לאתר-01|bg\.~u', rawurldecode( (string) wp_get_attachment_url( $w[0] ) ) ) ) {
				$face = $n[2] > $n[1] && ! preg_match( '~222-scaled~', (string) wp_get_attachment_url( $n[0] ) );
				return array( $w[0], $face ? $n[0] : 0 );
			}
		}
		return array( 0, 0 );
	};
	$r = $own( $id );
	if ( $r[0] ) {
		return $r;
	}
	$t   = get_the_title( $id );
	$map = array( 'תוכנית מגירה' => 'תכנית-מגירה-לשינוי-סביבת-דיור', 'ביקור בית|הערכה סוציאלית|אופטימיזציה של סביבת' => 'אופטימיזציה-לסביבת-דיור-מומלצת', 'נחיתה רכה' => 'הכנה-לקליטה-בבית-אבות', 'רשת ב' => 'רשת-בטחון', 'הפרימיום|חתימת הסכם|מסלול תשלום' => 'premium', 'היתכנות|קבלת החלטה|בהתאמה אישית' => 'חווית-המעבר-המושלמת-royl-care', 'קטלוג שירותי' => 'רשת-בטחון' );
	foreach ( $map as $k => $path ) {
		if ( preg_match( "~$k~u", $t ) && preg_match( '~קטלוג|נחיתה רכה|הפרימיום~u', $t ) ) {
			foreach ( get_posts( array( 'post_type' => 'page', 'numberposts' => -1, 'fields' => 'ids' ) ) as $p ) {
				if ( trim( rawurldecode( (string) wp_parse_url( get_permalink( $p ), PHP_URL_PATH ) ), '/' ) === $path ) {
					return $own( $p );
				}
			}
		}
	}
	return $r;
}

/** Converts one entry and saves it. @return array|null */
function gf_convert( $id ) {
	$c = new GF_Convert();
	$r = $c->run( $id );
	if ( ! $r ) {
		return null;
	}
	$body = gf_convert_charts( gf_convert_emblems( $r['body'] ) );
	$bio  = false !== strpos( $body, 'id="maria-media"' );
	gf_convert_save( $id, $bio ? gf_convert_bio( $body ) : $body );
	update_post_meta( $id, 'gf_skin', $bio ? 'bio' : '' );
	$h = $r['head'];
	if ( $h['img'] && gf_dull_pic( is_numeric( $h['img'] ) ? wp_get_attachment_url( $h['img'] ) : $h['img'] ) ) {
		$h['img'] = 0;
	}
	list( $scene, $scene_m ) = gf_convert_scene( $id );
	if ( $bio && is_numeric( $h['img'] ) ) { // Her own picture melts into the head.
		$scene = (int) $h['img'];
	}
	// The podcast page keeps the silent film of its head.
	if ( false !== strpos( $body, '[gf_posts cat="42"]' ) && preg_match( '~"background_video_link":"([^"]+)","background_video_start":"?(\d+)"?,"background_video_end":"?(\d+)~', (string) get_post_meta( $id, '_elementor_data', true ), $m ) ) {
		update_post_meta( $id, 'gf_film', str_replace( '\\/', '/', $m[1] ) );
		update_post_meta( $id, 'gf_film_from', $m[2] );
		update_post_meta( $id, 'gf_film_to', $m[3] );
	}
	update_post_meta( $id, 'gf_scene', $scene );
	update_post_meta( $id, 'gf_scene_m', $scene_m );
	if ( 'contact' !== get_post_meta( $id, 'gf_layout', true ) ) {
		update_post_meta( $id, 'gf_layout', $r['layout'] );
	}
	update_post_meta( $id, 'gf_h1', wp_slash( $h['h1'] ) );
	update_post_meta( $id, 'gf_sub', wp_slash( $h['sub'] ) );
	update_post_meta( $id, 'gf_lead', wp_slash( implode( "\n\n", $h['lead'] ) ) );
	update_post_meta( $id, 'gf_head_image', $h['img'] );
	update_post_meta( $id, 'gf_author', isset( $h['author'] ) ? wp_slash( $h['author'] ) : '' );
	update_post_meta( $id, 'gf_author_image', isset( $h['face'] ) ? $h['face'] : '' );
	update_post_meta( $id, 'gf_head_btns', wp_slash( array_map( function ( $b ) { return array( 'label' => $b[0], 'url' => $b[1] ); }, $h['btns'] ) ) );
	if ( $r['schema'] ) {
		$j = 1 === count( $r['schema'] ) ? $r['schema'][0] : array( '@context' => 'https://schema.org', '@graph' => $r['schema'] );
		update_post_meta( $id, 'gf_schema', wp_slash( wp_json_encode( $j, JSON_UNESCAPED_UNICODE ) ) );
	}
	if ( 'post' === get_post_type( $id ) || get_post_meta( $id, 'gf_film', true ) ) {
		gf_proof_all( array( $id ) );
	}
	update_post_meta( $id, '_gf_converted', time() );
	return $r;
}

/** Nursing home: the old ACF fields => the theme's fields. Fills empty fields only. */
function gf_convert_home( $id ) {
	$m   = function ( $k ) use ( $id ) { return trim( (string) get_post_meta( $id, $k, true ) ); };
	$txt = function ( $k ) use ( $m ) { return trim( preg_replace( '~\s+~u', ' ', wp_strip_all_tags( html_entity_decode( $m( $k ), ENT_QUOTES, 'UTF-8' ) ) ) ); };
	$put = function ( $k, $v ) use ( $id ) {
		if ( $v && ! get_post_meta( $id, "gf_$k", true ) ) {
			update_post_meta( $id, "gf_$k", wp_slash( $v ) );
		}
	};
	$short = preg_replace( '~^אודות\s+~u', '', $txt( 'title_3' ) );
	$put( 'short_name', $short );
	$put( 'rate_title', $txt( 'title_2' ) );
	$put( 'gal_title', $txt( 'title_4' ) );
	$put( 'rev_title', $txt( 'title_5' ) );
	$img  = (string) wp_get_attachment_url( (int) apply_filters( 'gf_convert_id', (int) $m( 'image_cert' ) ) );
	$cert = $txt( 'subtitle_cert' );
	$lux  = false !== strpos( rawurldecode( $img ), 'לוגו-דירוג' ) || preg_match( '~lux care~i', $cert );
	$put( 'badge', $lux ? 'lux' : ( $cert ? 'charter' : '' ) );
	$put( 'seal', (int) apply_filters( 'gf_convert_id', (int) $m( 'image_cert' ) ) );
	$put( 'badge_text', gf_proof( $cert ) );
	$years = array();
	if ( 'Gold Factor' === $m( 'gold_factor_or_certificate' ) ) {
		for ( $i = 0; $i < 6; $i++ ) {
			if ( '1' === $m( "select_gold_factor_{$i}_gold_factor_2022" ) ) {
				$years[] = $txt( "select_gold_factor_{$i}_text_gold_factor_copy" );
			}
		}
	}
	if ( ! $years ) {
		for ( $i = 0; $i < (int) $m( 'rating' ); $i++ ) {
			$years[] = $txt( "rating_{$i}_text" );
		}
	}
	$put( 'years', implode( "\n", array_filter( $years ) ) );
	$fund = array();
	for ( $i = 0; $i < (int) $m( 'means_of_financing' ); $i++ ) {
		if ( '1' === $m( "means_of_financing_{$i}_show_fin" ) ) {
			$fund[] = $txt( "means_of_financing_{$i}_text" );
		}
	}
	$put( 'funding', implode( "\n", array_filter( $fund ) ) );
	$put( 'city_label', $txt( 'text_adr' ) );
	$put( 'address', $txt( 'text_adr_2' ) );
	$put( 'near', preg_replace( '~^בית זה מתאים למחפשי בית אבות באזור:\s*~u', '', $txt( 'subtitle_3' ) ) );
	$who = get_the_terms( $id, 'who_tax' );
	$put( 'suits', $who && ! is_wp_error( $who ) ? implode( "\n", wp_list_pluck( $who, 'name' ) ) : '' );
	$pics = array();
	for ( $i = 0; $i < 40; $i++ ) {
		$p = (int) apply_filters( 'gf_convert_id', (int) $m( "slider_{$i}_slide" ) );
		if ( $p && 'attachment' === get_post_type( $p ) && $i < (int) $m( 'slider' ) ) {
			$pics[] = $p;
		}
	}
	$put( 'gallery', $pics );
	$also = maybe_unserialize( get_post_meta( $id, 'additional_homes', true ) );
	$put( 'also', implode( ', ', array_map( function ( $i ) { return (int) apply_filters( 'gf_convert_id', (int) $i ); }, is_array( $also ) ? $also : array() ) ) );
	$put( 'no_reviews', '0' === $m( 'show_section_rev' ) ? '1' : '' );
	if ( ! trim( wp_strip_all_tags( get_post_field( 'post_content', $id ) ) ) ) {
		$c    = new GF_Convert();
		$body = $c->markup( $m( 'text_2' ) . "\n\n" . $m( 'text_about' ) );
		if ( $body ) {
			gf_convert_save( $id, $body );
		}
	}
	update_post_meta( $id, '_gf_converted', time() );
}

/** City or care-type page: the old term fields. */
function gf_convert_term( $id ) {
	foreach ( array( 'subtitle' => 'intro', 'video_url' => 'v_url', 'video_button_text' => 'v_label' ) as $old => $new ) {
		$v = trim( (string) get_term_meta( $id, $old, true ) );
		if ( $v && ! get_term_meta( $id, "gf_$new", true ) ) {
			update_term_meta( $id, "gf_$new", wp_slash( wp_strip_all_tags( preg_replace( '~<br\s*/?>~', "\n", $v ) ) ) );
		}
	}
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'goldfactor convert', function ( $a ) {
		$ids = $a ? array_map( 'intval', $a ) : get_posts( array( 'post_type' => array( 'page', 'post', 'nursing' ), 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) );
		$n   = 0;
		foreach ( $ids as $id ) {
			if ( 'nursing' === get_post_type( $id ) ) {
				gf_convert_home( $id );
				$n++;
				continue;
			}
			if ( (int) get_option( 'page_on_front' ) === $id || 'builder' !== get_post_meta( $id, '_elementor_edit_mode', true ) ) {
				continue;
			}
			$r = gf_convert( $id );
			$n += $r ? 1 : 0;
			foreach ( array_unique( $r ? $r['log'] : array( 'ריק' ) ) as $l ) {
				WP_CLI::log( "$id " . get_the_title( $id ) . ": $l" );
			}
		}
		foreach ( get_terms( array( 'taxonomy' => 'seniorliving', 'hide_empty' => false, 'fields' => 'ids' ) ) as $t ) {
			gf_convert_term( $t );
		}
		WP_CLI::success( "$n converted" );
	} );
}
