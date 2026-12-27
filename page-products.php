
<?php
/**
 * Template: Products page
 * Displays the complete published product catalogue.
 */

get_header();

/*
 * Products section settings.
 */
$section_settings = get_option( 'chaatco_section_text', array() );
$product_settings = isset( $section_settings['products'] )
	? $section_settings['products']
	: array();

$eyebrow = ! empty( $product_settings['eyebrow'] )
	? $product_settings['eyebrow']
	: 'PRODUCT COLLECTION';

$title = ! empty( $product_settings['title'] )
	? $product_settings['title']
	: 'Fresh ideas,';

$title_em = ! empty( $product_settings['title_em'] )
	? $product_settings['title_em']
	: 'served in a fictional collection.';

$intro = ! empty( $product_settings['intro'] )
	? $product_settings['intro']
	: 'Explore original demo pack concepts inspired by familiar Indian street-food flavours.';

/*
 * Retrieve all published products.
 */
$products_query = new WP_Query( array(
	'post_type'      => 'chaatco_product',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	),
) );
?>

<section class="sp-section sp-catalogue" id="all-products">

	<div class="sp-container">

		<div class="sp-heading sp-catalogue-heading">

			<div>
				<p class="sp-eyebrow">
					<?php echo esc_html( $eyebrow ); ?>
				</p>

				<h1>
					<?php echo esc_html( $title ); ?>
					<em><?php echo esc_html( $title_em ); ?></em>
				</h1>
			</div>

			<p class="sp-intro">
				<?php echo esc_html( $intro ); ?>
			</p>

		</div>

		<div class="sp-grid sp-catalogue-grid">

			<?php if ( $products_query->have_posts() ) : ?>

				<?php while ( $products_query->have_posts() ) : ?>

					<?php
					$products_query->the_post();

					$product_id = get_the_ID();

					$image = get_the_post_thumbnail_url(
						$product_id,
						'large'
					);
					if ( ! $image ) {
						$demo_image = get_post_meta( $product_id, '_chaatco_demo_image', true );
						$image = $demo_image
							? get_template_directory_uri() . '/assets/img/' . rawurlencode( basename( $demo_image ) )
							: '';
					}

					$description = get_post_meta(
						$product_id,
						'_chaatco_desc',
						true
					);

					if ( ! $description ) {
						$description = get_the_content();
					}

					$description = wp_strip_all_tags(
						apply_filters( 'the_content', $description )
					);

					$pack = get_post_meta(
						$product_id,
						'_chaatco_pack',
						true
					);

					$badge = get_post_meta(
						$product_id,
						'_chaatco_badge',
						true
					);
					?>

					<article class="sp-card sp-catalogue-card">

						<div class="sp-card-image">

							<?php if ( $badge ) : ?>
								<span class="sp-card-badge">
									<?php echo esc_html( $badge ); ?>
								</span>
							<?php endif; ?>

							<?php if ( $image ) : ?>

								<img
									src="<?php echo esc_url( $image ); ?>"
									alt="<?php echo esc_attr( get_the_title() ); ?>"
									loading="lazy"
								>

							<?php else : ?>
								<div class="sp-no-image">
									<span>CHAAT</span>
								</div>

							<?php endif; ?>

						</div>

						<div class="sp-card-content">

							<h2><?php echo esc_html( get_the_title() ); ?></h2>

							<?php if ( $pack ) : ?>
								<span class="sp-card-pack">
									<?php echo esc_html( $pack ); ?>
								</span>
							<?php endif; ?>

							<span class="sp-card-view">
								View Product <span aria-hidden="true">↗</span>
							</span>

						</div>

						<button
							type="button"
							class="sp-product-trigger"
							aria-label="<?php echo esc_attr( 'View details for ' . get_the_title() ); ?>"
							data-title="<?php echo esc_attr( get_the_title() ); ?>"
							data-description="<?php echo esc_attr( $description ); ?>"
							data-pack="<?php echo esc_attr( $pack ); ?>"
							data-badge="<?php echo esc_attr( $badge ); ?>"
							data-image="<?php echo esc_url( $image ? $image : '' ); ?>"
						></button>

					</article>

				<?php endwhile; ?>

				<?php wp_reset_postdata(); ?>

			<?php else : ?>

				<div class="sp-empty">
					<p>Our products are being prepared. Check back soon!</p>
				</div>

			<?php endif; ?>

		</div>

		<div class="sp-catalogue-bottom">

			<p>
				देसी चव · Desi flavour, imagined since 2020
			</p>

			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sp-catalogue-back">
				← Back to Home
			</a>

		</div>

	</div>

</section>


<!-- PRODUCT DETAIL MODAL -->
<div class="sp-product-modal" id="spProductModal" aria-hidden="true">

	<div class="sp-product-modal-backdrop"></div>

	<div
		class="sp-product-modal-card"
		role="dialog"
		aria-modal="true"
		aria-labelledby="spModalTitle"
		tabindex="-1"
	>

		<button
			type="button"
			class="sp-product-modal-close"
			aria-label="Close product details"
		>
			&times;
		</button>

		<div class="sp-product-modal-image-wrap">
			<img id="spModalImage" src="" alt="">
			<div class="sp-modal-no-image" id="spModalNoImage">
				CHAAT
			</div>
		</div>

		<div class="sp-product-modal-content">

			<p class="sp-modal-eyebrow">PRODUCT COLLECTION</p>

			<span class="sp-modal-badge" id="spModalBadge"></span>

			<h2 id="spModalTitle"></h2>

			<p class="sp-modal-description" id="spModalDescription"></p>

			<div class="sp-modal-pack-wrap" id="spModalPackWrap">
				<span class="sp-modal-label">Available Pack Sizes</span>
				<p id="spModalPack"></p>
			</div>

			<div class="sp-modal-footer">
				<span>देसी चव</span>
				<span>Fictional demo pack · Since 2020</span>
			</div>

		</div>

	</div>

</div>

<?php get_footer(); ?>
