<?php
/**
 * Fallback template. The home page uses front-page.php.
 */
get_header();
?>
<section class="placeholder">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; else : ?>
		<h1><?php esc_html_e( 'Page not found', 'chaatco' ); ?></h1>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'chaatco' ); ?></a></p>
	<?php endif; ?>
</section>
<?php get_footer(); ?>
