
<?php
/**
 * Home page: one long page.
 * Section order:
 * Home > About us > Our journey > Our products (+ reviews) > Franchise > FAQ
 */
get_header();

$img = get_template_directory_uri() . '/assets/img';

$dishes = array(
	array( 'mr' => 'भेळ',      'en' => 'Bhel',      'img' => 'dish-bhel.webp' ),
	array( 'mr' => 'पाणीपुरी', 'en' => 'Pani Puri', 'img' => 'dish-pani-puri.webp' ),
	array( 'mr' => 'मिसळ',     'en' => 'Misal',     'img' => 'dish-misal.webp' ),
);

$models   = chaatco_get_franchise_models();
$benefits = chaatco_get_franchise_benefits();
$steps    = chaatco_get_franchise_steps();
$cities   = array( 'Details to be developed' );
?>

<!-- ============ 1. HOME: HERO ============ -->
<section class="hx" id="home">
	<div class="hx-inner">

		<div class="hx-text">

			<a class="hx-badge" href="<?php echo esc_url( chaatco_franchise_url() ); ?>">
				Curious about the concept? Explore franchise opportunities &rarr;
			</a>

			<p class="hx-eyebrow">INDIAN STREET FOOD · A MODERN CAFÉ EXPERIENCE</p>

			<h1 class="hx-title">
				<span>Chaat and Co</span>
				<span>Desi chaat, made fresh</span>
			</h1>

			<p class="hx-tagline">Big street-food flavour. A fresh café vibe.</p>

			<p class="hx-copy">
				Imagine the colour, crunch and comfort of Indian street food
				in a welcoming, contemporary café setting. Chaat &amp; Co. is
				a fictional restaurant concept made for good food and good company.
			</p>

			<div class="hx-actions">
				<a class="hx-btn hx-btn--gold" href="<?php echo esc_url( chaatco_franchise_url() ); ?>">
					Discover the concept <span aria-hidden="true">→</span>
				</a>

				<a class="hx-link" href="#dishes">Explore the experience ↗</a>
			</div>

			<ul class="hx-stats">
				<li>
					<strong>Street</strong>
					<span>food inspiration</span>
				</li>

				<li>
					<strong>Café</strong>
					<span>easygoing energy</span>
				</li>

				<li>
					<strong>Good</strong>
					<span>times together</span>
				</li>
			</ul>

		</div>

		<div class="hx-visual">

			<svg class="hx-stamp" viewBox="0 0 120 120" aria-hidden="true">
				<defs>
					<path id="hxStampPath" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/>
				</defs>

				<circle cx="60" cy="60" r="58" fill="#8a0f3a"/>

				<g class="hx-stamp-ring">
					<circle cx="60" cy="60" r="55" fill="none" stroke="#fff" stroke-width="1.2" stroke-dasharray="3 4"/>

					<text font-size="9.5" font-weight="700" fill="#fff">
						<textPath href="#hxStampPath" textLength="268" lengthAdjust="spacing">
							CHAAT &amp; CO. • STREET FOOD • CAFÉ MOMENTS •
						</textPath>
					</text>
				</g>

				<text x="60" y="68" text-anchor="middle" font-size="21" fill="#fff" font-family="Yatra One">
					C&amp;Co.
				</text>
			</svg>

			<div class="hx-arch">
				<span class="hx-gem"></span>

				<div class="hx-logo">
					<img src="<?php echo esc_url( $img ); ?>/dish-pani-puri.webp" alt="Indian street-food inspiration for Chaat &amp; Co." width="110" height="139">
				</div>

				<p class="hx-caption">Street food, with a fresh twist</p>
			</div>

			<figure class="hx-photo hx-photo--l">
				<img src="<?php echo esc_url( $img ); ?>/dish-bhel.webp" alt="Bhel, an Indian street-food favourite" width="160" height="160">
				<figcaption>भेळ</figcaption>
			</figure>

			<figure class="hx-photo hx-photo--r">
				<img src="<?php echo esc_url( $img ); ?>/dish-misal.webp" alt="Misal, served as a street-food favourite" width="160" height="160">
				<figcaption>मिसळ</figcaption>
			</figure>

			<div class="hx-city">
				<svg viewBox="0 0 24 24" fill="none" stroke="#c4161c" stroke-width="2" aria-hidden="true">
					<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/>
					<circle cx="12" cy="10" r="2.5"/>
				</svg>

				<div>
					<strong>Let’s imagine what’s next.</strong>
					<small>Franchise concept details are not yet established.</small>
				</div>
			</div>

		</div>

	</div>
</section>

<div class="zigzag zigzag--cream"></div>

<!-- ============ DISH STRIP ============ -->
<section class="dish-strip" id="dishes">

	<?php foreach ( $dishes as $dish ) : ?>

		<div class="dish">

			<img
				src="<?php echo esc_url( $img . '/' . $dish['img'] ); ?>"
				alt="<?php echo esc_attr( $dish['en'] ); ?>"
				width="86"
				height="86"
			>

			<span class="dish-name">
				<strong><?php echo esc_html( $dish['mr'] ); ?></strong>
				<small><?php echo esc_html( $dish['en'] ); ?></small>
			</span>

		</div>

	<?php endforeach; ?>

</section>

<!-- ============ AMBER BAND ============ -->
<section class="band" aria-label="Highlights">

	<span class="band-badge">A FRESH TAKE ON STREET FOOD</span>

	<div class="marquee">

		<div class="marquee-track">

			<?php for ( $i = 0; $i < 2; $i++ ) : ?>

				<span class="marquee-group"<?php echo $i ? ' aria-hidden="true"' : ''; ?>>

					<strong>Street-food favourites, reimagined for café moments.</strong>

					<em>
						Bold flavours, colourful plates and a welcoming place
						to slow down, share and savour.
					</em>

				</span>

			<?php endfor; ?>

		</div>

	</div>

</section>

<!-- ============ 2. ABOUT US ============ -->
<section class="about" id="about">

	<div class="wrap ab-story__grid">

		<div class="ab-story">

			<p class="section-eyebrow">THE CHAAT &amp; CO. CONCEPT</p>

			<h2>
				India’s street-food spirit,
				<em>with a modern café vibe.</em>
			</h2>

			<p class="about__body">
				Chaat and Co began as a fictional café idea in 2020: a bright meeting
				place for crisp bhel, lively chaat and fresh pani puri. The story imagines
				traditional recipes served with a modern café welcome, without representing
				a real restaurant or operation.
			</p>

			<div class="ab-chapters">

				<article class="ab-chapter">
					<span class="ab-chapter__number">01</span>

					<div>
						<h3>Inspired by the street</h3>

						<p>
							Colourful chaat, crisp textures and familiar
							flavours spark the idea for a fresh food experience.
						</p>
					</div>
				</article>

				<article class="ab-chapter">
					<span class="ab-chapter__number">02</span>

					<div>
						<h3>Tradition meets today</h3>

						<p>
							Classic Indian street-food inspiration meets
							a relaxed, contemporary café atmosphere.
						</p>
					</div>
				</article>

				<article class="ab-chapter">
					<span class="ab-chapter__number">03</span>

					<div>
						<h3>Made for moments together</h3>

						<p>
							A welcoming concept for food lovers to gather,
							try familiar favourites and discover new cravings.
						</p>
					</div>
				</article>

			</div>

			<div class="ab-story__footer">
				<span class="ab-story__since">OUR STORY BEGAN IN 2020</span>
				<span class="ab-story__line"></span>
				<span class="ab-story__signature">Chaat and Co · Desi chaat, made fresh</span>
			</div>

		</div>

		<!-- ABOUT BACKGROUND IMAGE -->
		<div class="ab-visual">

			<img
				src="<?php echo esc_url( $img . '/dish-bhel.webp' ); ?>"
				alt="Bhel inspired by Indian street-food favourites"
				class="ab-visual__image"
				loading="lazy"
			>

		</div>

	</div>

</section>

<!-- ============ VISION / VIBE / MISSION ============ -->
<div class="zigzag zigzag--blue"></div>

<section class="ab-pillars">

	<div class="wrap">

		<div class="ab-pillars__heading">
			<p class="section-eyebrow">WHAT WE STAND FOR</p>

			<h2>
				More than just <em>good taste.</em>
			</h2>
		</div>

		<div class="ab-pillars__grid">

			<article class="ab-pillar">
				<span class="ab-pillar__number">01</span>
				<p class="ab-pillar__label">OUR VISION</p>
				<h3>Celebrating India’s street-food spirit.</h3>

				<p>
					Imagine familiar Indian street-food favourites in
					a contemporary café setting.
				</p>
			</article>

			<article class="ab-pillar">
				<span class="ab-pillar__number">02</span>
				<p class="ab-pillar__label">OUR VIBE</p>
				<h3>Easygoing, energetic and welcoming.</h3>

				<p>
					The concept is designed around the joy of sharing
					good food and good company.
				</p>
			</article>

			<article class="ab-pillar">
				<span class="ab-pillar__number">03</span>
				<p class="ab-pillar__label">OUR MISSION</p>
				<h3>A fresh café experience.</h3>

				<p>
					Pair street-food inspiration with a modern,
					comfortable place to enjoy it.
				</p>
			</article>

		</div>

	</div>

</section>

<div class="zigzag zigzag--cream"></div>

<!-- ============ OUR PROMISES ============ -->
<section class="fp-section ab-values">

	<div class="wrap">

		<div class="fp-head" data-reveal>
			<p class="eyebrow eyebrow--line eyebrow--maroon">Our promise</p>
			<h2>A concept with flavour, colour and character.</h2>
		</div>

		<div class="ab-promises">

			<?php

			$promises = array(
				array(
					'packet',
					'Street-food favourites',
					'Inspired by the streets',
					'A fictional menu concept drawing on the colour and variety of Indian street food.'
				),
				array(
					'cafe',
					'Modern café energy',
					'A fresh setting',
					'An inviting café atmosphere is part of the Chaat & Co. concept.'
				),
				array(
					'shield',
					'Made to share',
					'Good food, good company',
					'A welcoming idea for relaxed meals and shared street-food favourites.'
				),
				array(
					'pin',
					'Concept in development',
					'Possibilities to explore',
					'Menu, locations and franchise details have not been established.'
				),
			);

			foreach ( $promises as $i => $p ) :
			?>

				<div
					class="ab-promise"
					data-reveal
					style="--d:<?php echo esc_attr( $i * 0.1 ); ?>s"
				>

					<span class="ab-promise__icon">
						<?php echo chaatco_icon( $p[0], 24 ); ?>
					</span>

					<span class="ab-promise__mr">
						<?php echo esc_html( $p[1] ); ?>
					</span>

					<h3><?php echo esc_html( $p[2] ); ?></h3>

					<p><?php echo esc_html( $p[3] ); ?></p>

				</div>

			<?php endforeach; ?>

		</div>

	</div>

</section>

<!-- ============ 3. OUR JOURNEY ============ -->
<section class="journey-section" id="journey">

	<div class="journey-header">
		<div>
			<span class="journey-eyebrow">OUR CONCEPT ROADMAP</span>
			<h2>The <span>Vision</span></h2>
		</div>

		<p>
			A creative roadmap for bringing Indian street-food inspiration
			into a contemporary café experience—not a record of real milestones.
		</p>
	</div>

	<div class="journey-scroll">

		<div class="journey-track">

			<!-- Concept phase 01 -->
			<article class="journey-item">
				<div class="journey-marker">
					<span>01</span>
				</div>

				<div class="journey-content">
					<img
						src="<?php echo esc_url( $img . '/journey-01.svg' ); ?>"
						alt="Original placeholder illustration for the concept's street-food inspiration"
						loading="lazy"
					>

					<h3>Start with the streets</h3>

					<p>
						Look to India’s vibrant street-food culture
						for colour, crunch and inspiration.
					</p>
				</div>
			</article>

			<!-- Concept phase 02 -->
			<article class="journey-item">
				<div class="journey-marker">
					<span>02</span>
				</div>

				<div class="journey-content">
					<img
						src="<?php echo esc_url( $img . '/journey-02.svg' ); ?>"
						alt="Original placeholder illustration for familiar flavour ideas"
						loading="lazy"
					>

					<h3>Celebrate familiar flavours</h3>

					<p>
						Imagine a menu direction shaped by much-loved
						Indian snacks and shared plates.
					</p>
				</div>
			</article>

			<!-- Concept phase 03 -->
			<article class="journey-item">
				<div class="journey-marker">
					<span>03</span>
				</div>

				<div class="journey-content">
					<img
						src="<?php echo esc_url( $img . '/journey-03.svg' ); ?>"
						alt="Original placeholder illustration for a contemporary café atmosphere"
						loading="lazy"
					>

					<h3>Bring a café feeling</h3>

					<p>
						Pair lively street-food energy with a relaxed,
						contemporary café atmosphere.
					</p>
				</div>
			</article>

			<!-- Concept phase 04 -->
			<article class="journey-item">
				<div class="journey-marker">
					<span>04</span>
				</div>

				<div class="journey-content">
					<img
						src="<?php echo esc_url( $img . '/journey-04.svg' ); ?>"
						alt="Original placeholder illustration for the gathering experience"
						loading="lazy"
					>

					<h3>Make room to gather</h3>

					<p>
						Shape a welcoming place for catching up,
						sharing a bite and enjoying the moment.
					</p>
				</div>
			</article>

			<!-- Concept phase 05 -->
			<article class="journey-item">
				<div class="journey-marker">
					<span>05</span>
				</div>

				<div class="journey-content">
					<img
						src="<?php echo esc_url( $img . '/journey-05.svg' ); ?>"
						alt="Original placeholder illustration for future concept possibilities"
						loading="lazy"
					>

					<h3>Explore future possibilities</h3>

					<p>
						Consider how the concept might grow;
						locations and availability are not established.
					</p>
				</div>
			</article>

			<!-- Concept phase 06 -->
			<article class="journey-item">
				<div class="journey-marker">
					<span>06</span>
				</div>

				<div class="journey-content">
					<img
						src="<?php echo esc_url( $img . '/journey-06.svg' ); ?>"
						alt="Original placeholder illustration for the concept vision"
						loading="lazy"
					>

					<h3>Build the details</h3>

					<p>
						Menu, operations and any future franchise
						opportunity would need to be developed.
					</p>
				</div>
			</article>

		</div>

	</div>

	<div class="journey-scroll-hint">
		<span>SCROLL TO EXPLORE</span>
		<span class="journey-scroll-arrow">→</span>
	</div>

</section>

<!-- ============ 4. OUR PRODUCTS ============ -->
<?php

$homepage_products = get_posts( array(
	'post_type'      => 'chaatco_product',
	'post_status'    => 'publish',
	'posts_per_page' => 3,
	'orderby'        => array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	),
) );

?>

<section class="sp-section" id="products">

	<div class="sp-container">

		<div class="sp-heading" data-reveal>

			<div>
				<p class="sp-eyebrow">A TASTE OF THE CONCEPT</p>

				<h2>
					Made with tradition.
					<em>Remembered for taste.</em>
				</h2>
			</div>

			<p class="sp-intro">
				Explore the products currently in the catalogue, inspired
				by the colour and character of Indian street food.
			</p>

		</div>

		<div class="sp-grid">

			<?php if ( $homepage_products ) : ?>

				<?php foreach ( $homepage_products as $product ) : ?>

					<?php

					$image = get_the_post_thumbnail_url( $product->ID, 'large' );
					if ( ! $image ) {
						$demo_image = get_post_meta( $product->ID, '_chaatco_demo_image', true );
						$image = $demo_image
							? get_template_directory_uri() . '/assets/img/' . rawurlencode( basename( $demo_image ) )
							: '';
					}

					$description = get_post_meta(
						$product->ID,
						'_chaatco_desc',
						true
					);

					$pack = get_post_meta(
						$product->ID,
						'_chaatco_pack',
						true
					);

					$badge = get_post_meta(
						$product->ID,
						'_chaatco_badge',
						true
					);

					?>

					<article class="sp-card">

						<div class="sp-card-image">

							<?php if ( $badge ) : ?>
								<span class="sp-card-badge">
									<?php echo esc_html( $badge ); ?>
								</span>
							<?php endif; ?>

							<?php if ( $image ) : ?>

								<img
									src="<?php echo esc_url( $image ); ?>"
									alt="<?php echo esc_attr( get_the_title( $product ) ); ?>"
									loading="lazy"
								>

							<?php else : ?>

								<div class="sp-no-image">
									<span>Chaat &amp; Co.</span>
								</div>

							<?php endif; ?>

						</div>

						<div class="sp-card-content">

							<h3>
								<?php echo esc_html( get_the_title( $product ) ); ?>
							</h3>

							<p class="sp-card-description">
								<?php
								echo esc_html(
									$description
										? $description
										: wp_trim_words(
											get_post_field( 'post_content', $product->ID ),
											18
										)
								);
								?>
							</p>

							<?php if ( $pack ) : ?>
								<span class="sp-card-pack">
									<?php echo esc_html( $pack ); ?>
								</span>
							<?php endif; ?>

						</div>

					</article>

				<?php endforeach; ?>

			<?php else : ?>

				<p class="sp-empty">
					Concept menu highlights are coming soon.
				</p>

			<?php endif; ?>

		</div>

		<!-- VIEW ALL PRODUCTS -->
		<div class="sp-footer" data-reveal>

			<a
				class="sp-view-all"
				href="<?php echo esc_url( chaatco_products_url() ); ?>"
			>
				<span>View All Products</span>
				<span class="sp-arrow" aria-hidden="true">→</span>
			</a>

		</div>

	</div>

</section>



<!-- ============ 5. FRANCHISE ============ -->
<div class="zigzag zigzag--maroon"></div>

<section class="franchise" id="franchise">

	<span class="franchise-ghost" aria-hidden="true">Chaat &amp; Co.</span>

	<div class="franchise-inner">

		<div class="franchise-head" data-reveal>

			<div>
				<p class="eyebrow eyebrow--line">
					A fictional franchise concept
				</p>

				<h2>
					Bring the street-food spirit <em>to a modern café.</em>
				</h2>
			</div>

			<div class="franchise-head__side">

				<p class="franchise-intro">
					Chaat &amp; Co. imagines Indian street-food favourites
					in a welcoming café setting. Franchise terms, operating
					details and availability have not been established.
				</p>

				<a class="btn-pill btn-pill--gold" href="<?php echo esc_url( chaatco_franchise_url() ); ?>">
					Explore franchise possibilities <?php echo chaatco_icon( 'arrow', 18 ); ?>
				</a>

			</div>

		</div>

		<ul class="franchise-stats" data-reveal>

			<li>
				<strong>Street food</strong>
				<span>Creative inspiration</span>
			</li>

			<li>
				<strong>Modern café</strong>
				<span>Imagined setting</span>
			</li>

			<li>
				<strong>In development</strong>
				<span>Concept details to be shaped</span>
			</li>

			<li>
				<strong><?php echo esc_html( count( $models ) ); ?></strong>
				<span>Concept directions</span>
			</li>

		</ul>

		<div class="model-grid">

			<?php foreach ( $models as $i => $model ) : ?>

				<?php
				$model['name']       = sprintf( 'Concept Format %02d', $i + 1 );
				$model['investment'] = 'Details not established';
				$model['desc']       = 'A fictional direction for exploring the Chaat & Co. restaurant concept.';
				$model['points']     = array(
					'Concept only',
					'Terms and operations not established',
					'No current offer or availability',
				);
				$model['badge']      = '';
				$model['cta']        = 'Express interest';

				get_template_part(
					'template-parts/model-card',
					null,
					array(
						'model' => $model,
						'delay' => $i * 0.12,
					)
				);
				?>

			<?php endforeach; ?>

		</div>

		<?php
		$benefit_copy = array(
			array(
				'title' => 'Street-food inspiration',
				'text'  => 'A concept celebrating the colour and variety of Indian street food.',
			),
			array(
				'title' => 'A modern café feel',
				'text'  => 'An imagined setting that is relaxed, lively and welcoming.',
			),
			array(
				'title' => 'Good food, shared',
				'text'  => 'A creative direction for casual meals and moments together.',
			),
			array(
				'title' => 'Details to be shaped',
				'text'  => 'Menu, operations and any future terms have not been established.',
			),
		);
		?>

		<div class="why-strip" data-reveal>

			<?php foreach ( $benefits as $benefit_index => $b ) : ?>

				<div class="why-item">

					<span class="why-icon">
						<?php echo chaatco_icon( $b['icon'], 24 ); ?>
					</span>

					<div>
						<h3><?php echo esc_html( isset( $benefit_copy[ $benefit_index ] ) ? $benefit_copy[ $benefit_index ]['title'] : 'Concept detail' ); ?></h3>
						<p><?php echo esc_html( isset( $benefit_copy[ $benefit_index ] ) ? $benefit_copy[ $benefit_index ]['text'] : 'Details have not been established.' ); ?></p>
					</div>

				</div>

			<?php endforeach; ?>

		</div>

		<?php
		$step_copy = array(
			array(
				'title' => 'Share your interest',
				'text'  => 'Tell us what interests you about the Chaat & Co. concept.',
			),
			array(
				'title' => 'Explore the idea',
				'text'  => 'Discuss the restaurant concept; no menu or operating details are final.',
			),
			array(
				'title' => 'Shape the details',
				'text'  => 'Any format, requirements and terms would need to be developed.',
			),
			array(
				'title' => 'Consider next steps',
				'text'  => 'There is no current offer, location or commitment at this concept stage.',
			),
		);
		?>

		<div class="process" data-reveal>

			<p class="eyebrow eyebrow--line">How it works</p>

			<ol class="process-list">

				<?php foreach ( $steps as $n => $step ) : ?>

					<li>

						<span class="process-num">
							<?php echo esc_html( $n + 1 ); ?>
						</span>

						<h3><?php echo esc_html( isset( $step_copy[ $n ] ) ? $step_copy[ $n ]['title'] : 'Explore the concept' ); ?></h3>

						<p><?php echo esc_html( isset( $step_copy[ $n ] ) ? $step_copy[ $n ]['text'] : 'Details have not been established.' ); ?></p>

					</li>

				<?php endforeach; ?>

			</ol>

		</div>

		<div class="franchise-cta" data-reveal>

			<div>
				<h3>Curious about the concept?</h3>

				<p>
					Share your interest. Franchise terms, locations and
					availability have not been established.
				</p>
			</div>

			<div class="franchise-cta__actions">

				<a class="btn-pill btn-pill--gold" href="<?php echo esc_url( chaatco_enquire_url() ); ?>">
					Express interest <?php echo chaatco_icon( 'arrow', 18 ); ?>
				</a>

				<a class="btn-pill btn-pill--ghost" href="<?php echo esc_url( chaatco_franchise_url() ); ?>">
					See all formats
				</a>

			</div>

		</div>

		<div class="expanding">

			<span>FRANCHISE DETAILS</span>

			<?php foreach ( $cities as $city ) : ?>
				<strong><?php echo esc_html( $city ); ?></strong>
			<?php endforeach; ?>

		</div>

	</div>

</section>

<!-- ============ 4B. REVIEWS ============ -->
<?php get_template_part( 'template-parts/home-reviews' ); ?>

<!-- ============ 6. FAQ ============ -->
<section class="faq-section" id="faq">

	<div class="faq-inner">

		<div class="faq-heading">
			<span class="faq-eyebrow">GOT QUESTIONS?</span>
			<p>Everything you need to know about Chaat & Co.</p>
		</div>

		<div class="faq-list">

			<details class="faq-item">
				<summary>What is Chaat & Co.?</summary>
				<div class="faq-answer">
					<p>Chaat &amp; Co. is a fictional restaurant concept imagining Indian street-food favourites in a lively, contemporary café setting.</p>
				</div>
			</details>

			<details class="faq-item">
				<summary>Is Chaat &amp; Co. a real restaurant?</summary>
				<div class="faq-answer">
					<p>No. Chaat and Co is a fictional portfolio concept, with no real restaurant, location or operating business.</p>
				</div>
			</details>

			<details class="faq-item">
				<summary>What might be on the menu?</summary>
				<div class="faq-answer">
					<p>The fictional menu imagines bhel, pani puri and tangy chaat made around fresh, colourful flavours. It is still in concept stage.</p>
				</div>
			</details>

			<details class="faq-item">
				<summary>Can I explore a franchise opportunity?</summary>
				<div class="faq-answer">
					<p>You can use the enquiry form to express interest in the concept. Franchise terms and availability have not been established.</p>
				</div>
			</details>

			<details class="faq-item">
				<summary>What is the investment required for a franchise?</summary>
				<div class="faq-answer">
					<p>All prices remain part of the demo story. No investment offer or real franchise opportunity exists.</p>
				</div>
			</details>

			<details class="faq-item">
				<summary>Is there a franchise setup timeline?</summary>
				<div class="faq-answer">
					<p>The fictional timelines are not commitments. There are no current setup requirements or launch dates.</p>
				</div>
			</details>

			<details class="faq-item">
				<summary>How can I share my interest?</summary>
				<div class="faq-answer">
					<p>Use the enquiry form to share your interest. Contact details and response arrangements are not currently specified.</p>
				</div>
			</details>

		</div>

	</div>

</section>

<!-- FRANCHISE POPUP -->
<div class="franchise-popup" id="franchisePopup" aria-hidden="true">

    <div class="franchise-popup__overlay"></div>

    <div class="franchise-popup__box" role="dialog" aria-modal="true" aria-labelledby="franchisePopupTitle">

        <button class="franchise-popup__close" type="button" aria-label="Close popup">
            &times;
        </button>

        <div class="franchise-popup__content">

            <span class="franchise-popup__eyebrow">
                THE CHAAT AND CO STORY
            </span>

            <h2 id="franchisePopupTitle">
                Desi chaat, <em>made fresh.</em>
            </h2>

            <p class="franchise-popup__description">
                Meet the fictional 2020 café concept behind Chaat and Co.
                Concept details and availability are illustrative.
            </p>

            <div class="franchise-popup__details">

                <div>
                    <strong>Indian street food</strong>
                    <span>Our creative inspiration</span>
                </div>

                <div>
                    <strong>Modern café</strong>
                    <span>Our imagined setting</span>
                </div>

            </div>

            <a href="<?php echo esc_url( home_url( '/#franchise' ) ); ?>"
               class="franchise-popup__cta">
                Explore Franchise Opportunities <span>→</span>
            </a>

            <button class="franchise-popup__later" type="button">
                Maybe Later
            </button>

        </div>

    </div>

</div>

<?php get_footer(); ?>
