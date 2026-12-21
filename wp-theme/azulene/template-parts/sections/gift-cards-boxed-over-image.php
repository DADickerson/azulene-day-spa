<?php
/**
 * Section: Gift Cards Boxed Over Image
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-cover-container gift">
	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="object-position:left center" uk-cover><?php endif; ?>
	<div class="uk-container uk-position-relative">
		<div class="gift-box uk-width-1-2@m uk-margin-auto-left">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h5 class="uk-text-accent-dark s3"><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
			<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-secondary"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
			<?php the_sub_field( 'text' ); ?>
			<p class="uk-margin-remove-bottom"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
		</div>
	</div>
</div>
