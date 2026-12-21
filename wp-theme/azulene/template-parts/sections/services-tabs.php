<?php
/**
 * Section: Services Tabs
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="services" class="uk-section uk-section-muted">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-3@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h5 class="uk-text-accent-dark s3"><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-secondary lh1 section-title"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>

				<ul class="uk-tab-left service-tabs uk-margin-medium-top" uk-tab="connect: #service-panels; animation: uk-animation-fade">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?><li class="uk-active"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</div>

			<div class="uk-width-expand@m">
				<ul id="service-panels" class="uk-switcher">
					<?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li class="uk-active">
						<div class="uk-grid-small uk-flex-middle" uk-grid>
							<div class="uk-width-1-2@s"><?php if ( get_sub_field( 'image' ) ) : ?><img class="panel-img" src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="object-position:left center"><?php endif; ?></div>
							<div class="uk-width-1-2@s">
								<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
								<ul class="uk-list check-list">
									<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
									<?php endwhile; ?>
								</ul>
							</div>
						</div>
					</li><?php endwhile; ?>
					<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<li>
						<div class="uk-grid-small uk-flex-middle" uk-grid>
							<div class="uk-width-1-2@s"><?php if ( get_sub_field( 'image' ) ) : ?><img class="panel-img" src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div>
							<div class="uk-width-1-2@s">
								<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
								<ul class="uk-list check-list">
									<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
									<?php endwhile; ?>
								</ul>
							</div>
						</div>
					</li>
					<?php endwhile; ?>
				</ul>
			</div>
		</div>

	</div>
</div>
