<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero_full_width_image_centered_t' => array( 'label' => 'Hero Full Width Image Centered T', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Celebration Pointe · Gainesville' ),
			dd_f( 'textarea', 'heading_2', 'Heading 2', 'AZULENEDay Spa II' ),
			dd_f( 'textarea', 'text', 'Text', 'One of the largest and most elegant spas in North…' ),
			dd_f( 'repeater', 'buttons', 'Buttons', array(
				dd_f( 'link', 'link', 'Link', 'Book a Visit' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-button uk-button-accent' ),
			) ),
		) ),
		'hours_walk_ins_split_band' => array( 'label' => 'Hours Walk Ins Split Band', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Open 7 days a week' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'textarea', 'text', 'Text', 'Mon–Sat 10am – 8pm' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Appointments or walk-ins' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'Call (352) 792-6626' ),
		) ),
		'welcome' => array( 'label' => 'Welcome', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Let the pampering begin' ),
			dd_f( 'textarea', 'text', 'Text', 'Have you had a stressful week? Do you have a wedd…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: home; ratio: 1.6' ),
				dd_f( 'text', 'heading', 'Heading', 'One of the largest spas around' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'An experienced team' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'services_tabs' => array( 'label' => 'Services Tabs', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'What we offer' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Tons of Services' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Nails' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Spa & Body' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Nails' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'item', 'Item', 'Manicures' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Spa & Body' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'item', 'Item', 'Day spa packages' ),
				) ),
			) ),
		) ),
		'description_image_left' => array( 'label' => 'Description Image Left', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Our standard' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Super clean' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'item', 'Item', 'Instruments medically sterilized and disinfected …' ),
			) ),
		) ),
		'gallery_slider' => array( 'label' => 'Gallery Slider', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Inside the Spa' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
		) ),
		'gift_cards_boxed_over_image' => array( 'label' => 'Gift Cards Boxed Over Image', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Gift Cards' ),
			dd_f( 'textarea', 'heading_2', 'Heading 2', 'Give the Gift of Pampering' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'Buy Now' ),
		) ),
		'contact_info_left_map_right' => array( 'label' => 'Contact Info Left Map Right', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Contact Us' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Address' ),
				dd_f( 'text', 'text_2', 'Text 2', '3201 SW 45th St #30, Gainesville, FL 32608' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'Phone' ),
				dd_f( 'link', 'link', 'Link', '(352) 792-6626' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'clock' ),
				dd_f( 'text', 'text', 'Text', 'Hours' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Mon–Sat 10am–8pm · Sun noon–6pm' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'facebook' ),
			) ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'text', 'embed_url', 'Embed Url' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'textarea', 'text', 'Text', 'Celebration PointeAzulene Day Spa II' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Shops' ),
		) ),
		dd_f( 'link', 'link', 'Link', 'Visit Us' ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'textarea', 'text', 'Text', 'Celebration PointeGainesville, FL' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'twitter' ),
		) ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'youtube' ),
		) ),
		dd_f( 'repeater', 'items_3', 'Items 3', array(
			dd_f( 'text', 'heading', 'Heading', 'Explore' ),
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'link', 'link', 'Link', 'Shops' ),
			) ),
		) ),
		dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'textarea', 'text_3', 'Text 3', 'Celebration PointeAzulene Day Spa II' ),
		dd_f( 'repeater', 'items_4', 'Items 4', array(
			dd_f( 'link', 'link', 'Link', 'Shops' ),
		) ),
		dd_f( 'repeater', 'items_5', 'Items 5', array(
			dd_f( 'link', 'link', 'Link', 'Visit Azulene' ),
		) ),
	);
}
