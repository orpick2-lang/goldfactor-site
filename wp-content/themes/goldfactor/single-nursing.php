<?php
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$pid     = get_the_ID();
$short  = gf( 'short_name', $pid, get_the_title() );
$years  = gf_lines( gf( 'years', $pid ) );
$fund   = gf_lines( gf( 'funding', $pid ) );
$suits  = gf_lines( gf( 'suits', $pid ) );
$place  = array_filter( array( gf( 'city_label', $pid ), gf( 'address', $pid ) ) );
$pics   = gf_rows( 'gallery', $pid );
$terms  = get_the_terms( $pid, 'seniorliving' );
$terms  = $terms && ! is_wp_error( $terms ) ? $terms : array();
$gf_more   = gf_related( $pid );
$revs   = shortcode_exists( 'site_reviews' ) && ! gf( 'no_reviews', $pid );
?>
<?php $melt = has_post_thumbnail() && ! in_array( $pid, array( 114178, 114275 ), true ); // the two whose picture is a logo keep the frame ?>
<section class="ihead home-head<?php echo $melt ? ' melt' : ''; ?>"><div class="wrap cols mid">
	<div class="c-text">
		<?php gf_crumbs(); ?>
		<h1><?php the_title(); ?></h1>
		<?php $seal = gf_seal( $pid, 'medium', '96px' ); if ( $seal || gf( 'badge_text', $pid ) ) : ?><div class="home-seal"><?php echo $seal; // phpcs:ignore ?><p><?php echo esc_html( gf_proof( gf( 'badge_text', $pid ) ) ); ?></p></div><?php endif; ?>
		<div class="btns"><?php echo gf_btn( gf( 'advice_btn' ), '#form' ); // phpcs:ignore ?>
			<a class="btn btn-ghost" href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?><span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></a></div>
	</div>
	<?php
	$pic = get_the_post_thumbnail( $pid, 'large', array( 'class' => 'home-pic', 'alt' => get_the_title(), 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => $melt ? '(max-width: 980px) 170vw, 64vw' : '(max-width: 980px) 100vw, 640px' ) );
	echo $melt ? '<div class="melt-p">' . $pic . '</div>' : $pic; // phpcs:ignore
	?>
</div></section>
<nav class="jump home-jump" aria-label="בעמוד הזה"><div class="wrap">
	<a href="#about">אודות</a>
	<?php if ( $pics ) : ?><a href="#gallery">תמונות</a><?php endif; ?>
	<?php if ( $revs ) : ?><a href="#reviews">חוות דעת</a><?php endif; ?>
	<a href="#form"><?php echo esc_html( gf( 'fi_btn' ) ); ?></a>
</div></nav>
<section class="sec" id="about"><div class="wrap cols home-main">
	<div class="wide">
		<h2 class="h2-s"><?php echo esc_html( gf( 'rate_title', $pid, 'דירוג גולד פקטור - ' . $short ) ); ?></h2>
		<?php if ( $years ) : ?><ul class="years"><?php foreach ( $years as $y ) { echo '<li>' . gf_icon( 'hex' ) . esc_html( $y ) . '</li>'; } // phpcs:ignore ?></ul><?php endif; ?>
		<div class="rich" data-clamp-box><?php the_content(); ?></div>
	</div>
	<aside class="facts">
		<h2 class="h3">אודות <?php echo esc_html( $short ); ?></h2>
		<?php if ( gf( 'near', $pid ) ) : ?><p>בית זה מתאים למחפשי בית אבות באזור: <?php echo esc_html( gf( 'near', $pid ) ); ?></p><?php endif; ?>
		<dl>
		<?php
		foreach ( array( 'למי זה מתאים?' => $suits, 'מיקום' => $place, 'אמצעי מימון' => $fund ) as $label => $vals ) {
			if ( $vals ) {
				echo '<div><dt>' . esc_html( $label ) . '</dt>';
				foreach ( $vals as $v ) {
					echo '<dd>' . esc_html( $v ) . '</dd>';
				}
				echo '</div>';
			}
		}
		if ( $terms ) {
			echo '<div><dt>קטגוריות</dt><dd class="tags">';
			foreach ( $terms as $t ) {
				echo '<a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
			}
			echo '</dd></div>';
		}
		?>
		</dl>
	</aside>
</div></section>
<?php if ( $pics ) : ?>
<section class="sec notop" id="gallery"><div class="wrap"><h2><?php echo esc_html( gf( 'gal_title', $pid, 'קצת מהאווירה של הבית' ) ); ?></h2><div class="gal">
	<?php foreach ( $pics as $p ) : ?>
		<a href="<?php echo esc_url( wp_get_attachment_image_url( $p, 'full' ) ); ?>" data-pic><?php echo gf_img( $p, 'medium_large', array( 'alt' => get_the_title(), 'sizes' => '(max-width: 980px) 78vw, 420px' ) ); // phpcs:ignore ?></a>
	<?php endforeach; ?>
</div></div></section>
<?php endif; ?>
<?php gf_form( 'fi', array( 'id' => 'form', 'class' => 'sand', 'title' => 'האם ' . get_the_title() . ' מתאים עבורכם אישית?' ) ); ?>
<?php if ( $revs ) : ?>
<section class="sec mist" id="reviews"><div class="wrap"><h2><?php echo esc_html( gf( 'rev_title', $pid, 'חוות דעת דיירים ובני משפחה של ' . $short ) ); ?></h2>
	<?php echo do_shortcode( '[site_reviews_summary assigned_posts="post_id" hide="bars,if_empty"]' ) . do_shortcode( '[site_reviews assigned_posts="post_id" display="9" pagination="true" hide="title,author,avatar,assigned_links"]' ); // phpcs:ignore ?>
</div></section>
<?php endif; ?>
<?php get_template_part( 'parts/inner-end', null, array( 'late' => true ) ); ?>
<?php if ( $gf_more ) : ?>
<section class="sec mist"><div class="wrap"><h2>בתי אבות נוספים באזור שעשויים לעניין אותך</h2><div class="cards three">
	<?php foreach ( $gf_more as $m ) { get_template_part( 'parts/card', null, array( 'id' => $m->ID, 'tag' => 'h3' ) ); } ?>
</div></div></section>
<?php endif;
get_footer();
