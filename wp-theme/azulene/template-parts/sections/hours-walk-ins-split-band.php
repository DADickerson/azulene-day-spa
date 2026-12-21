<?php
/**
 * Section: Hours Walk Ins Split Band
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-grid-collapse uk-child-width-1-2@m uk-margin-remove" uk-grid>
	<div class="uk-background-secondary uk-text-contrast uk-padding-large uk-text-center">
		<span uk-icon="icon: clock; ratio: 1.8" class="uk-text-accent"></span>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-small-top"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
		<div class="uk-flex uk-flex-center uk-flex-wrap hours">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><?php dd_text( 'text' ); ?></div>
			<?php endwhile; ?>
		</div>
	</div>
	<div class="uk-background-accent uk-padding-large uk-text-center">
		<span uk-icon="icon: calendar; ratio: 1.8"></span>
		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-margin-small-top"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
		<?php the_sub_field( 'text' ); ?>
		<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
	</div>
</div>
