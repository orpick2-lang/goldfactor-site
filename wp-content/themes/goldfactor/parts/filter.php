<?php
/**
 * The choice above a list of homes: kind of care and area, with the number of homes behind every option.
 * With script the list changes at once; without it the form is sent as usual. $args: care (slug), area (slugs)
 */
defined( 'ABSPATH' ) || exit;
$care  = gf_choices( 'care' );
$areas = gf_choices( 'areas' );
if ( ! $care && ! $areas ) {
	return;
}
$url   = gf_url( gf( 'rating_url' ) );
$slugs = array_merge( wp_list_pluck( $care, 'slug' ), wp_list_pluck( $areas, 'slug' ) );
$term  = is_tax( 'seniorliving' ) ? get_queried_object() : null;
$base  = $term && ! in_array( $term->slug, $slugs, true ) ? $term : null; // A city, for example: it has no option of its own.
$pick  = array(
	'care' => in_array( $args['care'], wp_list_pluck( $care, 'slug' ), true ) ? $args['care'] : '',
	'area' => array_values( array_intersect( $args['area'], wp_list_pluck( $areas, 'slug' ) ) ),
);
$n     = gf_facets( $base ? $base->slug : '', $pick['care'], $pick['area'] );
$pics  = array( 'assisted-living' => 'walk', 'nursing-home' => 'hand', 'memory-care' => 'mind' );
$num   = function ( $slug ) use ( $n ) { return '<small class="fl-n">' . (int) $n[ $slug ] . '</small>'; };
$dis   = function ( $slug, $on ) use ( $n ) { return ! $n[ $slug ] && ! $on ? ' disabled' : ''; };
?>
<form class="fl" action="<?php echo esc_url( $url ); ?>" method="get" data-homes="<?php echo esc_url( add_query_arg( 'gf-homes', '1', home_url( '/' ) ) ); ?>"<?php echo $base ? ' data-base="' . esc_attr( $base->slug ) . '" data-base-l="' . esc_attr( gf_proof( $base->name ) ) . '"' : ''; ?>>
	<details open data-mobile-closed>
		<summary><span class="fl-s">סינון בתי אבות</span><?php echo gf_icon( 'chev' ); // phpcs:ignore ?></summary>
		<div class="fl-in">
			<fieldset class="fl-care"><legend><?php echo esc_html( gf( 'care_q' ) ); ?></legend><div>
			<?php foreach ( $care as $c ) : $on = $pick['care'] === $c['slug']; ?>
				<label><input type="radio" name="care" value="<?php echo esc_attr( $c['slug'] ); ?>"<?php echo ( $on ? ' checked' : '' ) . $dis( $c['slug'], $on ); // phpcs:ignore ?>><?php if ( isset( $pics[ $c['slug'] ] ) ) : ?><img src="<?php echo esc_url( GF_URI . '/assets/img/ic/' . $pics[ $c['slug'] ] . '.svg' ); ?>" alt="" width="46" height="46"><?php endif; ?><span><?php echo esc_html( $c['label'] ); ?></span><?php echo $num( $c['slug'] ); // phpcs:ignore ?></label>
			<?php endforeach; ?></div></fieldset>
			<fieldset class="fl-area"><legend><?php echo esc_html( gf( 'area_q' ) ); ?></legend><div>
			<?php foreach ( $areas as $a ) : $on = in_array( $a['slug'], $pick['area'], true ); ?>
				<label><input type="checkbox" name="area[]" value="<?php echo esc_attr( $a['slug'] ); ?>"<?php echo ( $on ? ' checked' : '' ) . $dis( $a['slug'], $on ); // phpcs:ignore ?>><span><?php echo esc_html( $a['label'] ); ?></span><?php echo $num( $a['slug'] ); // phpcs:ignore ?></label>
			<?php endforeach; ?></div></fieldset>
		</div>
		<div class="fl-b"><button class="btn btn-main" type="submit"><?php echo esc_html( gf( 'find_btn' ) ); ?></button><a class="btn btn-line fl-x" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( gf( 'reset_btn' ) ); ?></a></div>
	</details>
</form>
