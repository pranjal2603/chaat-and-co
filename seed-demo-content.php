<?php

if ( ! class_exists( 'WP_CLI' ) ) {
	exit( "Run this file with WP-CLI eval-file.\n" );
}

if ( ! post_type_exists( 'chaatco_product' ) || ! post_type_exists( 'chaatco_review' ) ) {
	WP_CLI::error( 'The active theme must register the Chaat and Co product and review post types.' );
}

function chaatco_seed_demo_post( $post_type, $slug, $title, $content, $meta ) {
	$matches = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => $post_type,
			'post_status'    => 'any',
			'numberposts'    => 1,
			'suppress_filters' => true,
		)
	);

	$post_data = array(
		'post_type'    => $post_type,
		'post_status'  => 'publish',
		'post_author'  => 2,
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
	);

	if ( $matches ) {
		$post_data['ID'] = $matches[0]->ID;
		$post_id         = wp_update_post( $post_data, true );
	} else {
		$post_id = wp_insert_post( $post_data, true );
	}

	if ( is_wp_error( $post_id ) ) {
		WP_CLI::error( $post_id->get_error_message() );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	WP_CLI::log(
		sprintf(
			'%s %s "%s" (#%d)',
			$matches ? 'Updated' : 'Created',
			$post_type,
			$title,
			$post_id
		)
	);
}

$products = array(
	array(
		'demo-bombay-bhel-crunch',
		'Bombay Bhel Crunch',
		'A fictional bhel-inspired snack mix imagined for a bright, crunchy chaat break.',
		'Sample pack - 180 g',
		'demo-bombay-bhel.svg',
	),
	array(
		'demo-pani-puri-pop-kit',
		'Pani Puri Pop Kit',
		'A playful pani puri serving idea with a tangy, herb-forward flavour direction.',
		'Sample kit - 12 puris',
		'demo-pani-puri-pop.svg',
	),
	array(
		'demo-misal-morning-masala',
		'Misal Morning Masala',
		'A fictional warming spice blend concept inspired by a lively misal breakfast.',
		'Sample pack - 100 g',
		'demo-misal-morning.svg',
	),
	array(
		'demo-tamarind-tango-chutney',
		'Tamarind Tango Chutney',
		'A sweet-sour tamarind chutney idea imagined for drizzling over fresh chaat.',
		'Sample bottle - 200 ml',
		'demo-tamarind-tango.svg',
	),
	array(
		'demo-sev-puri-snap-kit',
		'Sev Puri Snap Kit',
		'A colourful sev puri kit concept built around crisp textures and bright chutney notes.',
		'Sample kit - 8 puris',
		'demo-sev-puri-snap.svg',
	),
	array(
		'demo-kaccha-mango-sprinkle',
		'Kaccha Mango Chaat Sprinkle',
		'A fictional tangy mango sprinkle concept for fruit, bhel and other snack plates.',
		'Sample shaker - 75 g',
		'demo-mango-masala.svg',
	),
);

foreach ( $products as $product ) {
	chaatco_seed_demo_post(
		'chaatco_product',
		$product[0],
		$product[1],
		$product[2],
		array(
			'_chaatco_desc'       => $product[2],
			'_chaatco_pack'       => $product[3],
			'_chaatco_badge'      => 'SAMPLE DATA',
			'_chaatco_demo_image' => $product[4],
		)
	);
}

$reviews = array(
	array(
		'demo-sample-review-01',
		'Sample Guest 01',
		'Fictional sample review: A bright, crunchy snack concept for a cheerful tea-time break.',
		5,
	),
	array(
		'demo-sample-review-02',
		'Sample Guest 02',
		'Fictional sample review: Tangy flavours and colourful ideas make this demo menu feel fun.',
		5,
	),
	array(
		'demo-sample-review-03',
		'Sample Guest 03',
		'Fictional sample review: A playful range concept that brings a little chaat-inspired zing.',
		4,
	),
);

foreach ( $reviews as $review ) {
	chaatco_seed_demo_post(
		'chaatco_review',
		$review[0],
		$review[1],
		$review[2],
		array(
			'_chaatco_review_text'   => $review[2],
			'_chaatco_reviewer_meta' => 'Fictional sample reviewer',
			'_chaatco_rating'        => $review[3],
		)
	);
}
