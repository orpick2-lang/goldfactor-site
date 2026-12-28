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

function gf_menu_is_here( $url ) {
	return '#' !== $url && untrailingslashit( set_url_scheme( $url ) ) === untrailingslashit( set_url_scheme( home_url( add_query_arg( array() ) ) ) );
}

function gf_menu_link( $i, $class = '', $inner = '' ) {
	return sprintf( '<a%s href="%s"%s%s>%s</a>', $class ? ' class="' . esc_attr( $class ) . '"' : '', esc_url( $i['url'] ), gf_menu_is_here( $i['url'] ) ? ' aria-current="page"' : '', $i['target'] ? ' target="_blank" rel="noopener"' : '', $inner ? $inner : esc_html( $i['title'] ) );
}

/** Is the open page somewhere under this item? */
function gf_menu_has_here( $i ) {
	foreach ( $i['kids'] as $k ) {
		if ( gf_menu_is_here( $k['url'] ) || gf_menu_has_here( $k ) ) {
			return true;
		}
	}
	return false;
}

/** The small drawing beside a link. It comes inside main.css (.mi-name), so an opening panel has nothing to fetch. */
function gf_menu_icon( $title ) {
	$own = array( 'מחיר' => 'coins', 'מדדי' => 'scales', 'Lux|פרימיום' => 'gem', 'תומך' => 'hand', 'סיעודיים$' => 'medical', 'לתשושי' => 'mind', 'אודותינו' => 'house', 'מריה' => 'woman', 'ממליצות' => 'heart', 'שאלות' => 'ask', 'הסמכ' => 'shield', 'פודקאסט' => 'talk', 'תו איכות' => 'gem', 'מודל דרור' => 'compass', 'מרכז המידע' => 'book', 'היכרות' => 'new', 'קוד' => 'paper', 'תיק' => 'bag', 'מעבר לבית אבות סיעודי' => 'move' );
	foreach ( $own as $k => $v ) {
		if ( preg_match( "~$k~u", $title ) ) {
			return $v;
		}
	}
	return gf_topic( $title );
}
/** One small file per photo, twice the size it is shown at. main.js fetches it before the panel is opened. */
function gf_menu_photo( $id ) {
	$i = wp_get_attachment_image_src( $id, 'gf-menu' );
	if ( ! $i || empty( $i[3] ) ) { // Not cut yet: the nearest size that exists.
		$i = wp_get_attachment_image_src( $id, 'medium' );
	}
	return $i ? sprintf( '<img src="%s" width="%d" height="%d" alt="" loading="lazy" decoding="async">', esc_url( $i[0] ), $i[1], $i[2] ) : '';
}
function gf_menu_rich( $l ) {
	$svc = null;
	foreach ( gf_rows( 'services', (int) get_option( 'page_on_front' ) ) as $s ) {
		if ( untrailingslashit( rawurldecode( gf_url( $s['url'] ) ) ) === untrailingslashit( rawurldecode( $l['url'] ) ) ) {
			$svc = $s;
		}
	}
	$pic = $svc && $svc['image'] ? '<span class="mi-p">' . gf_menu_photo( (int) $svc['image'] ) . '</span>'
		: '<i class="mi mi-' . sanitize_html_class( gf_menu_icon( $l['title'] ) ) . '"></i>';
	return gf_menu_link( $l, $svc ? 'm-svc' : 'm-row', $pic . '<span>' . esc_html( $l['title'] ) . '</span>' );
}
/** "בתי אבות בחיפה": the part that repeats is quieter, so the place stands out. */
function gf_menu_place( $l ) {
	return gf_menu_link( $l, 'm-place' );
}

/** The page behind a menu heading, under its own full title: "בתי אבות מומלצים של גולד פקטור". */
function gf_menu_page_name( $i ) {
	$id = url_to_postid( $i['url'] );
	$t  = $id ? trim( wp_strip_all_tags( (string) gf( 'h1', $id ) ) ) : '';
	return $t ? $t : $i['title'];
}

function gf_menu_desktop() {
	$n = 0;
	foreach ( gf_menu_tree( 'primary' ) as $i ) {
		if ( ! $i['kids'] ) {
			echo '<li>' . gf_menu_link( $i, 'nav-a' ) . '</li>'; // phpcs:ignore
			continue;
		}
		$id   = 'mega-' . ( ++$n );
		$cols = gf_menu_columns( $i['kids'] );
		$tag = $i['url'] && '#' !== $i['url'] ? array( 'a href="' . esc_url( $i['url'] ) . '"', 'a' ) : array( 'button type="button"', 'button' ); // A heading with a page of its own is a link to it.
		printf( '<li><%s class="nav-a%s" aria-expanded="false" aria-controls="%s">%s%s</%s><div class="mega" id="%s" hidden><div class="mega-in"><div class="mega-main%s">', $tag[0], gf_menu_has_here( $i ) || gf_menu_is_here( $i['url'] ) ? ' here' : '', esc_attr( $id ), esc_html( $i['title'] ), gf_icon( 'chev' ), $tag[1], esc_attr( $id ), 1 === count( $cols ) ? ' one' : '' ); // phpcs:ignore
		if ( $i['url'] && '#' !== $i['url'] ) {
			echo gf_menu_link( array( 'kids' => array() ) + $i, 'mega-top', '<i class="mi mi-gem"></i><span>' . esc_html( gf_menu_page_name( $i ) ) . '</span>' . gf_icon( 'prev' ) ); // phpcs:ignore
		}
		foreach ( $cols as $c ) {
			$many = count( $c[1] ) > 8 && 1 < count( $cols );
			printf( '<div class="mega-col%s">%s<ul>', $many ? ' many' : '', $c[0] ? '<strong>' . esc_html( $c[0] ) . '</strong>' : '' ); // phpcs:ignore
			foreach ( $c[1] as $l ) {
				$place = preg_match( '~^בתי אבות [בה]~u', $l['title'] ) && ! preg_match( '~סיעוד|עם קוד~u', $l['title'] );
				echo '<li>' . ( $place ? gf_menu_place( $l ) : gf_menu_rich( $l ) ) . '</li>'; // phpcs:ignore
			}
			echo '</ul></div>';
		}
		echo '</div>';
		gf_menu_aside();
		echo '</div></div></li>';
	}
}

/** The dark side of every panel: the first question of Pillow and the phone. */
function gf_menu_aside() {
	$u = gf_url( gf( 'cta_url' ) );
	?>
	<div class="mega-side"><p>אני מתעניין עבור</p>
		<?php foreach ( array( 'relative' => array( 'עבור אדם קרוב', 'pair' ), 'myself' => array( 'עבורי', 'man' ) ) as $k => $w ) : ?>
			<a class="ms-o" href="<?php echo esc_url( "$u#for=$k" ); ?>"><i class="mi mi-<?php echo esc_attr( $w[1] ); ?>"></i><span><?php echo esc_html( $w[0] ); ?></span><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></a>
		<?php endforeach; ?>
		<a class="ms-t" href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?><span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></a>
	</div>
	<?php
}

/** Phones: every group slides in as a screen of its own. */
function gf_menu_mobile() {
	foreach ( gf_menu_tree( 'primary' ) as $i ) {
		if ( ! $i['kids'] ) {
			echo gf_menu_link( $i, 'm-top' ); // phpcs:ignore
			continue;
		}
		echo '<details><summary class="m-top' . ( gf_menu_has_here( $i ) ? ' here' : '' ) . '">' . esc_html( $i['title'] ) . gf_icon( 'prev' ) . '</summary><div class="m-sub"><button type="button" class="m-back">' . gf_icon( 'next' ) . esc_html( $i['title'] ) . '</button><div class="m-list">'; // phpcs:ignore
		if ( $i['url'] && '#' !== $i['url'] ) {
			echo gf_menu_link( $i, 'mega-top', '<i class="mi mi-gem"></i><span>' . esc_html( gf_menu_page_name( $i ) ) . '</span>' . gf_icon( 'prev' ) ); // phpcs:ignore
		}
		foreach ( gf_menu_columns( $i['kids'] ) as $c ) {
			$places = preg_match( '~ערים|אזור|איזור~u', $c[0] );
			echo ( $c[0] ? '<strong>' . esc_html( $c[0] ) . '</strong>' : '' ) . '<div class="' . ( $places ? 'm-places' : 'm-rows' ) . '">'; // phpcs:ignore
			foreach ( $c[1] as $l ) {
				echo $places ? gf_menu_place( $l ) : gf_menu_rich( $l ); // phpcs:ignore
			}
			echo '</div>';
		}
		echo '</div></div></details>';
	}
}

function gf_menu_plain( $location ) {
	foreach ( gf_menu_tree( $location ) as $i ) {
		echo '<li>' . gf_menu_link( $i ) . '</li>'; // phpcs:ignore
	}
}
