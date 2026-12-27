<?php
/**
 * Template Name: Franchise
 */

get_header();

$franchise_models = chaatco_get_franchise_models();
$franchise_cities = chaatco_get_franchise_cities();
$benefits         = chaatco_get_franchise_benefits();
$steps            = chaatco_get_franchise_steps();
$faqs             = chaatco_get_franchise_faqs();
?>

<section class="fp-hero" aria-labelledby="fp-title">
	<div class="fp-hero__inner">
		<div class="fp-hero__copy" data-reveal>
			<p class="hx-eyebrow"><?php esc_html_e( 'Franchise opportunity', 'chaatco' ); ?></p>
			<h1 id="fp-title" class="fp-title"><span><?php esc_html_e( 'Take this concept', 'chaatco' ); ?></span><span><?php esc_html_e( 'to your city.', 'chaatco' ); ?></span></h1>
			<p class="fp-pitch"><?php esc_html_e( 'Explore a fictional café concept rooted in bhel, pani puri, misal and fresh desi chaat.', 'chaatco' ); ?></p>

			<div class="fp-invest" aria-label="<?php esc_attr_e( 'Starting investment', 'chaatco' ); ?>">
				<strong><?php esc_html_e( 'Sample: ₹5 lakh', 'chaatco' ); ?></strong>
				<span><?php esc_html_e( 'Starting investment', 'chaatco' ); ?></span>
			</div>

			<ul class="fp-ticks">
				<li><?php echo chaatco_icon( 'check', 20 ); ?> <?php esc_html_e( 'No chef required', 'chaatco' ); ?></li>
				<li><?php echo chaatco_icon( 'check', 20 ); ?> <?php esc_html_e( 'One-packet recipes', 'chaatco' ); ?></li>
				<li><?php echo chaatco_icon( 'check', 20 ); ?> <?php esc_html_e( 'Launch support', 'chaatco' ); ?></li>
			</ul>
		</div>

		<aside id="enquire" class="fp-formcard" data-reveal style="--d:.15s" aria-label="<?php esc_attr_e( 'Request a callback', 'chaatco' ); ?>">
			<?php get_template_part( 'template-parts/franchise-form' ); ?>
		</aside>
	</div>
</section>

<div class="zigzag zigzag--cream"></div>

<section class="fp-section fp-why">
	<div class="wrap">
		<div class="fp-head" data-reveal>
			<p class="eyebrow eyebrow--line eyebrow--maroon"><?php esc_html_e( 'Why this concept', 'chaatco' ); ?></p>
			<h2><?php esc_html_e( 'Built so your kitchen runs without a chef.', 'chaatco' ); ?></h2>
		</div>
		<div class="fp-why__grid">
			<?php foreach ( $benefits as $i => $b ) : ?>
				<div class="fp-why__card" data-reveal style="--d:<?php echo esc_attr( $i * 0.1 ); ?>s">
					<span class="why-icon why-icon--solid"><?php echo chaatco_icon( $b['icon'], 26 ); ?></span>
					<h3><?php echo esc_html( $b['title'] ); ?></h3>
					<p><?php echo esc_html( $b['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<div class="zigzag zigzag--maroon"></div>
<section class="franchise franchise--page" id="models">
	<span class="franchise-ghost" aria-hidden="true">CHAAT &amp; CO.</span>
	<div class="franchise-inner">
		<div class="franchise-head" data-reveal>
			<div>
				<p class="eyebrow eyebrow--line"><?php esc_html_e( 'Choose your format', 'chaatco' ); ?></p>
				<h2><?php esc_html_e( 'Three ways to partner', 'chaatco' ); ?> <em><?php esc_html_e( 'with this concept.', 'chaatco' ); ?></em></h2>
			</div>
			<p class="franchise-intro"><?php esc_html_e( 'From a compact quick-service counter to a full dine-in café or a retail-led product partnership.', 'chaatco' ); ?></p>
		</div>
		<div class="model-grid">
			<?php foreach ( $franchise_models as $i => $model ) : ?>
				<?php get_template_part( 'template-parts/model-card', null, array( 'model' => $model, 'delay' => $i * 0.12 ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="fp-section fp-steps">
	<div class="wrap">
		<div class="fp-head" data-reveal>
			<p class="eyebrow eyebrow--line eyebrow--maroon"><?php esc_html_e( 'How it works', 'chaatco' ); ?></p>
			<h2><?php esc_html_e( 'Illustrative demo timeline', 'chaatco' ); ?></h2>
		</div>
		<ol class="process-list process-list--light" data-reveal>
			<?php foreach ( $steps as $n => $step ) : ?>
				<li>
					<span class="process-num"><?php echo esc_html( $n + 1 ); ?></span>
					<h3><?php echo esc_html( $step['title'] ); ?></h3>
					<p><?php echo esc_html( $step['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="fp-cities">
	<div class="wrap" data-reveal>
		<p class="eyebrow eyebrow--line"><?php esc_html_e( 'Sample cities', 'chaatco' ); ?></p>
		<h2><?php esc_html_e( 'Illustrative locations across Maharashtra and beyond.', 'chaatco' ); ?></h2>
		<ul class="city-chips">
			<?php foreach ( $franchise_cities as $city ) : ?>
				<li><?php echo chaatco_icon( 'pin', 16 ); ?> <?php echo esc_html( $city ); ?></li>
			<?php endforeach; ?>
			<li class="city-chips__more"><?php esc_html_e( 'Your city?', 'chaatco' ); ?></li>
		</ul>
	</div>
</section>

<section class="fp-section fp-faq">
	<div class="wrap wrap--narrow">
		<div class="fp-head" data-reveal>
			<p class="eyebrow eyebrow--line eyebrow--maroon"><?php esc_html_e( 'Good to know', 'chaatco' ); ?></p>
			<h2><?php esc_html_e( 'Questions, answered.', 'chaatco' ); ?></h2>
		</div>
		<div class="faq-list" data-reveal>
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<details class="faq"<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $faq['q'] ); ?></summary>
					<p><?php echo esc_html( $faq['a'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="fp-final">
	<div class="wrap fp-final__inner" data-reveal>
		<div>
			<h2><?php esc_html_e( 'Interested in the Chaat and Co concept?', 'chaatco' ); ?></h2>
			<p><?php esc_html_e( 'Try the demo form. No personal information is sent or stored.', 'chaatco' ); ?></p>
		</div>
		<a class="btn-pill btn-pill--gold" href="#enquire"><?php esc_html_e( 'Request a callback', 'chaatco' ); ?> <?php echo chaatco_icon( 'arrow', 18 ); ?></a>
	</div>
</section>

<?php get_footer(); ?>
