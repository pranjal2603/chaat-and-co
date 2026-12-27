<?php
/**
 * Reusable data arrays for franchise content.
 * This is the data layer before converting to custom post types.
 */

function chaatco_get_franchise_models() {
	return array(
		array(
			'slug'       => 'chaatco-bhel-express',
			'num'        => '01',
			'icon'       => 'store',
			'name'       => 'Bhel Express',
			'investment' => 'Sample: from ₹5 lakh',
			'badge'      => 'Quick-start format',
			'featured'   => true,
			'format'     => 'Compact quick-service format',
			'support'    => 'Launch support, brand guidance, and setup direction',
			'cta'        => 'Ask for pricing',
			'details'    => 'Ideal for smaller spaces and quicker setup.',
			'desc'       => 'A compact, quick-service format for high-footfall neighbourhoods.',
			'points'     => array( 'No-chef operation', 'All-in-one flavour packets', 'Quick team training' ),
		),
		array(
			'slug'       => 'bhel-misal-cafe',
			'num'        => '02',
			'icon'       => 'cafe',
			'name'       => 'Bhel & Misal Café',
			'investment' => 'Sample: price on enquiry',
			'badge'      => '',
			'featured'   => false,
			'format'     => 'Fuller dine-in experience',
			'support'    => 'Brand onboarding, product setup, and launch direction',
			'cta'        => 'Ask for pricing',
			'details'    => 'Built for a more complete sit-down footprint.',
			'desc'       => 'A fuller dine-in experience featuring our complete signature range.',
			'points'     => array( 'One-packet recipes', 'No trained chef needed', 'Launch support' ),
		),
		array(
			'slug'       => 'product-partner',
			'num'        => '03',
			'icon'       => 'bag',
			'name'       => 'Product Partner',
			'investment' => 'Sample: tailored investment',
			'badge'      => '',
			'featured'   => false,
			'format'     => 'Retail masalas and chutneys',
			'support'    => 'Product guidance and onboarding support',
			'cta'        => 'Ask for pricing',
			'details'    => 'A retail-led model for wider product distribution.',
			'desc'       => 'Retail masalas, chutneys and mixes in your local market.',
			'points'     => array( 'Complete ready kits', 'Simple preparation', 'Retail guidance' ),
		),
	);
}

function chaatco_get_franchise_cities() {
	return array(
		'Pune',
		'Mumbai',
		'Navi Mumbai',
		'Thane',
		'Nashik',
		'Nagpur',
		'Aurangabad',
		'Kolhapur',
	);
}

function chaatco_get_franchise_benefits() {
	return array(
		array( 'icon' => 'packet', 'title' => 'One-packet recipes',  'text' => 'Every measured flavour lives inside one complete recipe packet.' ),
		array( 'icon' => 'chef',   'title' => 'No chef needed',      'text' => 'Simple preparation that your own team learns quickly.' ),
		array( 'icon' => 'rocket', 'title' => 'Launch support',      'text' => 'Brand onboarding, product setup and launch direction.' ),
		array( 'icon' => 'shield', 'title' => 'Consistent taste',    'text' => 'A familiar flavour direction imagined for every café moment.' ),
	);
}

function chaatco_get_franchise_steps() {
	return array(
		array( 'title' => 'Explore',          'text' => 'Try the demo enquiry form.' ),
		array( 'title' => 'Sample discussion', 'text' => 'Illustrative city, space and budget prompts.' ),
		array( 'title' => 'Sample format',     'text' => 'Review Express, Café or Product Partner concepts.' ),
		array( 'title' => 'Illustrative timeline', 'text' => 'No launch date or real setup is offered.' ),
	);
}

function chaatco_get_franchise_faqs() {
	return array(
		array(
			'q' => 'Do I need cooking experience or a chef?',
			'a' => 'No. Every dish is built around a complete one-packet recipe, so no trained chef is needed.',
		),
		array(
			'q' => 'What is the starting investment?',
			'a' => 'Sample only: Bhel Express starts from ₹5 lakh. The other demo formats have illustrative prices with no offer.',
		),
		array(
			'q' => 'What support do I get?',
			'a' => 'Brand onboarding, product setup, launch direction and quick team training, depending on the format you choose.',
		),
		array(
			'q' => 'Which cities are open?',
			'a' => 'These are sample city names: Pune, Mumbai, Navi Mumbai, Thane, Nashik, Nagpur, Aurangabad and Kolhapur. No territory is actually open.',
		),
		array(
			'q' => 'How do I apply?',
			'a' => 'Use the demo form on this page. It shows a success message and does not send or store personal information.',
		),
	);
}

/**
 * Contact details for the floating call / WhatsApp buttons.
 * Leave a value empty and that button is simply not shown.
 */
function chaatco_get_contact() {
	return array(
		'email'    => '',
		'phone'    => '',
		'whatsapp' => '',
	);
}
