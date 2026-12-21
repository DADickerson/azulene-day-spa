<?php
/**
 * Section: Welcome
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container uk-container-small uk-text-center">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-secondary section-title center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<?php if ( get_sub_field( 'text' ) ) : ?><p class="font12 lh5"><?php dd_text( 'text' ); ?></p><?php endif; ?>

	</div>

	<div class="uk-container uk-margin-large-top">
		<div class="uk-child-width-1-3@m uk-text-center highlights" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<div class="highlight-icon"><span uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></span></div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>
			</div>
			<?php endwhile; ?>
			<div>
				<div class="highlight-icon"><span uk-icon="icon: users; ratio: 1.6"></span></div>
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
				<?php the_sub_field( 'text_2' ); ?>
			</div>
		</div>
	</div>
</div>
