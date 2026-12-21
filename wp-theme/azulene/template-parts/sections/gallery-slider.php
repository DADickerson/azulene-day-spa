<?php
/**
 * Section: Gallery Slider
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-secondary">
	<div class="uk-container" uk-slider="sets: true">

		<div class="uk-flex-middle uk-margin-medium-bottom" uk-grid>
			<div class="uk-width-expand">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="section-title uk-margin-remove-bottom"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			</div>
			<div class="uk-width-auto slider-arrows">
				<a href="<?php dd_url( 'link_url' ); ?>" uk-slidenav-previous uk-slider-item="previous" class="uk-icon-button"></a>
				<a href="<?php dd_url( 'link_url_2' ); ?>" uk-slidenav-next uk-slider-item="next" class="uk-icon-button uk-margin-small-left"></a>
			</div>
		</div>

		<div class="uk-slider-container">
			<ul class="uk-slider-items uk-child-width-1-2 uk-child-width-1-3@m uk-grid-small gallery" uk-lightbox="animation: fade">
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a></li>
				<?php endwhile; ?>
			</ul>
			<ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin-medium-top"></ul>
		</div>

	</div>
</div>
