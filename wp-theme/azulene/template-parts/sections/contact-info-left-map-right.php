<?php
/**
 * Section: Contact Info Left Map Right
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="contact" class="uk-section uk-section-default">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-2-5@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-secondary section-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

				<ul class="uk-list uk-list-divider contact-list">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?><li><span uk-icon="location"></span> <strong><?php dd_text( 'text' ); ?></strong><br /><?php dd_text( 'text_2' ); ?></li><?php endwhile; ?>
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li><span uk-icon="receiver"></span> <strong><?php dd_text( 'text' ); ?></strong><br /><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
					<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<li><span uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></span> <strong><?php dd_text( 'text' ); ?></strong><br /><?php dd_text( 'text_2' ); ?></li>
					<?php endwhile; ?>
				</ul>

				<ul class="uk-iconnav uk-margin-top">
					<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<li><a href="<?php dd_url( 'link_url' ); ?>" class="uk-icon-button uk-text-secondary" uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></a></li>
					<?php endwhile; ?>
				</ul>

				<?php the_sub_field( 'text' ); ?>
			</div>

			<div class="uk-width-expand@m">
				<iframe class="map" src="<?php dd_url( 'embed_url' ); ?>" width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map to Celebration Pointe"></iframe>
			</div>
		</div>

	</div>
</div>
