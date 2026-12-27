<?php
defined( 'ABSPATH' ) || exit;
$care  = gf_choices( 'care' );
$areas = gf_choices( 'areas' );
if ( gf( 'finder_hide', $args['id'] ) || ! $care || ! $areas ) {
	return;
}
?>
<div class="finder">
	<form action="<?php echo esc_url( gf_url( gf( 'rating_url' ) ) ); ?>" method="get" data-homes="<?php echo esc_attr( wp_json_encode( gf_choice_counts() ) ); ?>">
		<fieldset><legend><?php echo esc_html( gf( 'care_q' ) ); ?></legend><div class="chips">
			<?php foreach ( $care as $c ) : ?>
				<label><input type="radio" name="care" value="<?php echo esc_attr( $c['slug'] ); ?>"><span><?php echo esc_html( $c['label'] ); ?></span></label>
			<?php endforeach; ?>
		</div></fieldset>
		<p><label for="area"><?php echo esc_html( gf( 'area_q' ) ); ?></label><select id="area" name="area"><option value="">כל האזורים</option>
			<?php foreach ( $areas as $a ) : ?>
				<option value="<?php echo esc_attr( $a['slug'] ); ?>"><?php echo esc_html( $a['label'] ); ?></option>
			<?php endforeach; ?>
		</select></p>
		<button class="btn btn-gold" type="submit"><span class="f-go"><?php echo esc_html( gf( 'find_btn' ) ); ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg></span><small hidden></small></button>
		<span class="sr" role="status"></span>
	</form>
</div>
