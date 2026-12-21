<?php
/**
 * Section: Hero Full Width Image Centered T
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-cover-container uk-flex uk-flex-middle uk-flex-center hero" uk-height-viewport="offset-top: true; min: 520">
	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
	<div class="uk-position-cover hero-shade"></div>

	<div class="uk-container uk-position-relative uk-text-center uk-light">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h5 class="uk-text-accent s4"><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h1 class="uk-text-contrast lh1"><?php dd_text( 'heading_2' ); ?></h1><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="font12 uk-width-2-3@m uk-align-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<p>
			<?php while ( have_rows( 'buttons' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="<?php dd_attr( 'css_class' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
			<?php endwhile; ?>
		</p>
	</div>
</div>
