<?php
/** Side filter. $args: care (slug), area (slugs) */
defined( 'ABSPATH' ) || exit;
$care  = gf_choices( 'care' );
$areas = gf_choices( 'areas' );
if ( ! $care && ! $areas ) {
	return;
}
$url = gf_url( gf( 'rating_url' ) );
?>
<form class="side" action="<?php echo esc_url( $url ); ?>" method="get">
	<details open data-mobile-closed>
		<summary><?php echo esc_html( gf( 'care_q' ) ) . gf_icon( 'chev' ); // phpcs:ignore ?></summary>
		<div role="radiogroup" aria-label="<?php echo esc_attr( gf( 'care_q' ) ); ?>">
			<?php foreach ( $care as $c ) : ?>
				<label><input type="radio" name="care" value="<?php echo esc_attr( $c['slug'] ); ?>" <?php checked( $args['care'], $c['slug'] ); ?>><?php echo esc_html( $c['label'] ); ?></label>
			<?php endforeach; ?>
		</div>
		<fieldset><legend><?php echo esc_html( gf( 'area_q' ) ); ?></legend>
			<?php foreach ( $areas as $a ) : ?>
				<label><input type="checkbox" name="area[]" value="<?php echo esc_attr( $a['slug'] ); ?>" <?php checked( in_array( $a['slug'], $args['area'], true ) ); ?>><?php echo esc_html( $a['label'] ); ?></label>
			<?php endforeach; ?>
		</fieldset>
		<div class="side-b"><button class="btn btn-main" type="submit"><?php echo esc_html( gf( 'find_btn' ) ); ?></button><a class="btn btn-line" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( gf( 'reset_btn' ) ); ?></a></div>
	</details>
</form>
