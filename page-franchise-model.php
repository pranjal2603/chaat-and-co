<?php
/**
 * Template Name: Franchise Model
 *
 * Use for the child pages of the franchise section (Express format, etc).
 * The page slug picks the model from inc/data.php:
 * chaatco-bhel-express, bhel-misal-cafe, product-partner.
 */

get_header();

$models = chaatco_get_franchise_models();
$slug   = get_post_field( 'post_name', get_queried_object_id() );
$model  = $models[0];
foreach ( $models as $candidate ) {
	if ( $candidate['slug'] === $slug ) {
		$model = $candidate;
	}
}
$others = array_values( array_filter( $models, function ( $m ) use ( $model ) {
	return $m['slug'] !== $model['slug'];
} ) );
?>

<section class="fp-hero fp-hero--model" aria-labelledby="fp-title">
	<div class="fp-hero__inner">
		<div class="fp-hero__copy" data-reveal>
			<p class="fp-crumbs"><a href="<?php echo esc_url( chaatco_franchise_url() ); ?>"><?php esc_html_e( 'Franchise', 'chaatco' ); ?></a> <span aria-hidden="true">/</span> <?php echo esc_html( $model['name'] ); ?></p>
			<span class="fp-hero__icon"><?php echo chaatco_icon( $model['icon'], 34 ); ?></span>
			<h1 id="fp-title" class="fp-title fp-title--model"><?php echo esc_html( $model['name'] ); ?></h1>
			<p class="fp-pitch"><?php echo esc_html( $model['desc'] ); ?> <?php echo esc_html( $model['details'] ); ?></p>
			<div class="fp-invest">
				<strong><?php echo esc_html( $model['investment'] ); ?></strong>
				<span><?php echo esc_html( $model['format'] ); ?></span>
			</div>
			<ul class="fp-ticks">
				<?php foreach ( $model['points'] as $point ) : ?>
					<li><?php echo chaatco_icon( 'check', 20 ); ?> <?php echo esc_html( $point ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<aside id="enquire" class="fp-formcard" data-reveal style="--d:.15s" aria-label="<?php esc_attr_e( 'Request a callback', 'chaatco' ); ?>">
			<?php get_template_part( 'template-parts/franchise-form', null, array( 'model' => $model ) ); ?>
		</aside>
	</div>
</section>

<div class="zigzag zigzag--cream"></div>

<section class="fp-section">
	<div class="wrap">
		<div class="fp-head" data-reveal>
			<p class="eyebrow eyebrow--line eyebrow--maroon"><?php esc_html_e( 'At a glance', 'chaatco' ); ?></p>
			<h2><?php esc_html_e( 'What this format gives you.', 'chaatco' ); ?></h2>
		</div>
		<div class="glance">
			<div class="glance__tile" data-reveal>
				<span class="glance__label"><?php esc_html_e( 'Investment', 'chaatco' ); ?></span>
				<strong><?php echo esc_html( $model['investment'] ); ?></strong>
			</div>
			<div class="glance__tile" data-reveal style="--d:.1s">
				<span class="glance__label"><?php esc_html_e( 'Format', 'chaatco' ); ?></span>
				<strong><?php echo esc_html( $model['format'] ); ?></strong>
			</div>
			<div class="glance__tile" data-reveal style="--d:.2s">
				<span class="glance__label"><?php esc_html_e( 'Support', 'chaatco' ); ?></span>
				<strong><?php echo esc_html( $model['support'] ); ?></strong>
			</div>
		</div>
	</div>
</section>

<div class="zigzag zigzag--maroon"></div>
<section class="franchise franchise--page">
	<span class="franchise-ghost" aria-hidden="true">CHAAT &amp; CO.</span>
	<div class="franchise-inner">
		<div class="franchise-head" data-reveal>
			<div>
				<p class="eyebrow eyebrow--line"><?php esc_html_e( 'Other formats', 'chaatco' ); ?></p>
				<h2><?php esc_html_e( 'Compare the other', 'chaatco' ); ?> <em><?php esc_html_e( 'ways to partner.', 'chaatco' ); ?></em></h2>
			</div>
		</div>
		<div class="model-grid model-grid--two">
			<?php foreach ( $others as $i => $other ) : ?>
				<?php $other['featured'] = false; ?>
				<?php get_template_part( 'template-parts/model-card', null, array( 'model' => $other, 'delay' => $i * 0.12 ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="fp-final">
	<div class="wrap fp-final__inner" data-reveal>
		<div>
			<h2><?php esc_html_e( 'Interested in this format?', 'chaatco' ); ?></h2>
			<p><?php esc_html_e( 'Try the demo form. No personal information is sent or stored.', 'chaatco' ); ?></p>
		</div>
		<a class="btn-pill btn-pill--gold" href="#enquire"><?php esc_html_e( 'Request a callback', 'chaatco' ); ?> <?php echo chaatco_icon( 'arrow', 18 ); ?></a>
	</div>
</section>

<?php get_footer(); ?>
