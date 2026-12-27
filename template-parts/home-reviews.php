
<?php
/**
 * Homepage customer reviews section.
 * Displays approved reviews and a customer submission form.
 */

$reviews = chaatco_get_reviews();

$eyebrow = chaatco_section_text( 'reviews_eyebrow' );
$title = chaatco_section_text( 'reviews_title' );
$title_em = chaatco_section_text( 'reviews_title_em' );
$intro = chaatco_section_text( 'reviews_intro' );

$site_name = get_bloginfo( 'name' );
if ( '' !== $site_name ) {
	$eyebrow = str_ireplace( $site_name, 'Chaat & Co.', $eyebrow );
	$title = str_ireplace( $site_name, 'Chaat & Co.', $title );
	$title_em = str_ireplace( $site_name, 'Chaat & Co.', $title_em );
}

if ( 'Customer reviews' === $eyebrow ) {
	$eyebrow = 'A NOTE FROM THE TABLE';
}

if ( 'Loved by our' === $title ) {
	$title = 'Good food,';
}

if ( 'customers.' === $title_em ) {
	$title_em = 'good company.';
}

if ( '' !== $site_name && false !== stripos( $intro, $site_name ) ) {
	$intro = 'A little love for Indian street-food favourites and moments shared around the table.';
}

$review_status = isset( $_GET['review_status'] )
	? sanitize_key( wp_unslash( $_GET['review_status'] ) )
	: '';

?>

<section class="sr-section" id="customer-reviews">

	<div class="sr-container">

		<!-- SECTION HEADING -->

		<div class="sr-heading">

			<p class="sr-eyebrow">
				<?php echo esc_html( $eyebrow ); ?>
			</p>

			<h2>
				<?php echo esc_html( $title ); ?>
				<em><?php echo esc_html( $title_em ); ?></em>
			</h2>

			<p class="sr-intro">
				<?php echo esc_html( $intro ); ?>
			</p>
			<p class="sr-intro"><strong>Sample reviews — fictional demo content.</strong></p>

		</div>


		<!-- SUBMISSION MESSAGE -->

		<?php if ( 'submitted' === $review_status ) : ?>

            <div class="sr-notice sr-notice-success" id="reviewSuccessNotice" role="status">
                <strong>Thank you for sharing your experience!</strong>
            </div>


		<?php elseif ( 'error' === $review_status ) : ?>

			<div class="sr-notice sr-notice-error" role="alert">
				We couldn't submit your review. Please check the details and try again.
			</div>

		<?php endif; ?>


		<!-- APPROVED REVIEW CARDS -->

		<?php if ( ! empty( $reviews ) ) : ?>

			<div class="sr-grid">

				<?php foreach ( $reviews as $review ) : ?>

					<article class="sr-card">

						<div class="sr-stars" aria-label="<?php echo esc_attr( $review['rating'] ); ?> out of 5 stars">

							<?php
							echo esc_html(
								str_repeat( '★', (int) $review['rating'] )
							);

							echo esc_html(
								str_repeat( '☆', 5 - (int) $review['rating'] )
							);
							?>

						</div>

						<span class="sr-quote-mark" aria-hidden="true">“</span>

						<p class="sr-review-text">
							<?php echo esc_html( $review['text'] ); ?>
						</p>

						<div class="sr-review-author">

							<span class="sr-avatar" aria-hidden="true">
								<?php
								echo esc_html(
									strtoupper(
										substr( $review['name'], 0, 1 )
									)
								);
								?>
							</span>

							<div>
								<strong>
									<?php echo esc_html( $review['name'] ); ?>
								</strong>

								<?php if ( ! empty( $review['who'] ) ) : ?>
									<span>
										<?php echo esc_html( $review['who'] ); ?>
									</span>
								<?php endif; ?>
							</div>

						</div>

					</article>

				<?php endforeach; ?>

			</div>

		<?php else : ?>

			<div class="sr-empty">
				<p>Be among the first to share your thoughts about the Chaat &amp; Co. concept.</p>
			</div>

		<?php endif; ?>


		<!-- WRITE A REVIEW FORM -->

		
<!-- WRITE A REVIEW FORM -->
<div class="sr-form-layout" id="write-a-review">

    <!-- LEFT: INTRODUCTION -->
    <div class="sr-form-copy">
        <p class="sr-eyebrow">A NOTE FROM YOU</p>

        <h3>
            What makes a great
            <em>street-food moment?</em>
        </h3>

        <p>
            Share a favourite Indian street-food memory or what you would
            love to see in the Chaat &amp; Co. concept. Your note helps shape
            this fictional restaurant experience.
        </p>

        <span class="sr-form-decoration">CHAAT &amp; CO.</span>
    </div>

    <!-- RIGHT: REVIEW FORM -->
    <div class="sr-form-panel">

        <form
            class="sr-form"
            action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
            method="post"
        >

            <input type="hidden" name="action" value="chaatco_submit_review">

            <?php
            wp_nonce_field(
                'chaatco_submit_review',
                'chaatco_review_nonce'
            );
            ?>

            <div class="sr-honeypot" aria-hidden="true">
                <label for="sr-website">Leave this field empty</label>
                <input
                    type="text"
                    id="sr-website"
                    name="chaatco_website"
                    tabindex="-1"
                    autocomplete="off"
                >
            </div>

            <div class="sr-form-row">

                <div class="sr-field">
                    <label for="sr-name">Your name *</label>
                    <input
                        type="text"
                        id="sr-name"
                        name="chaatco_customer_name"
                        maxlength="80"
                        placeholder="Enter your name"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="sr-field">
                    <label for="sr-city">City (optional)</label>
                    <input
                        type="text"
                        id="sr-city"
                        name="chaatco_customer_city"
                        maxlength="100"
                        placeholder="Your city (optional)"
                        autocomplete="address-level2"
                    >
                </div>

            </div>

            <div class="sr-field">
                <label for="sr-rating">Rate the concept *</label>
                <select id="sr-rating" name="chaatco_customer_rating" required>
                    <option value="">Select your rating</option>
                    <option value="5">★★★★★ — Excellent</option>
                    <option value="4">★★★★ — Very good</option>
                    <option value="3">★★★ — Good</option>
                    <option value="2">★★ — Fair</option>
                    <option value="1">★ — Needs improvement</option>
                </select>
            </div>

            <div class="sr-field">
                <label for="sr-review">Your thoughts *</label>
                <textarea
                    id="sr-review"
                    name="chaatco_customer_review"
                    rows="4"
                    minlength="10"
                    maxlength="1500"
                    placeholder="Share your thoughts about the concept..."
                    required
                ></textarea>
            </div>

            <p class="sr-form-note">
                Reviews are checked before they appear.
            </p>

            <button type="submit" class="sr-submit">
                Share your thoughts <span aria-hidden="true">→</span>
            </button>

        </form>

    </div>

</div>


	</div>

</section>
