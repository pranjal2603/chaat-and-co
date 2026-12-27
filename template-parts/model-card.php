<?php
/**
 * One franchise model card. Expects $args['model'] and optional $args['delay'].
 */
$m        = $args['model'];
$delay    = isset( $args['delay'] ) ? (float) $args['delay'] : 0;
$featured = ! empty( $m['featured'] );
?>
<div class="model-cell" data-reveal style="--d:<?php echo esc_attr( $delay ); ?>s">
	<article class="model-card<?php echo $featured ? ' model-card--featured' : ''; ?>">
		<?php if ( $featured && ! empty( $m['badge'] ) ) : ?>
			<span class="model-ribbon"><?php echo esc_html( $m['badge'] ); ?></span>
		<?php endif; ?>
		<div class="model-top">
			<span class="model-icon"><?php echo chaatco_icon( $m['icon'], 28 ); ?></span>
			<span class="model-num"><?php echo esc_html( $m['num'] ); ?></span>
		</div>
		<h3><?php echo esc_html( $m['name'] ); ?></h3>
		<span class="model-tag"><?php echo esc_html( $m['investment'] ); ?></span>
		<p class="model-desc"><?php echo esc_html( $m['desc'] ); ?></p>
		<ul class="model-points">
			<?php foreach ( $m['points'] as $point ) : ?>
				<li><?php echo esc_html( $point ); ?></li>
			<?php endforeach; ?>
		</ul>
		<div class="model-actions">
			<a class="model-link" href="<?php echo esc_url( chaatco_franchise_url( $m['slug'] ) ); ?>"><?php esc_html_e( 'Explore this format', 'chaatco' ); ?> <?php echo chaatco_icon( 'arrow', 18 ); ?></a>
			<a class="model-link model-link--alt" href="<?php echo esc_url( chaatco_enquire_url() ); ?>"><?php echo esc_html( $m['cta'] ); ?> <?php echo chaatco_icon( 'arrow', 18 ); ?></a>
		</div>
	</article>
</div>
