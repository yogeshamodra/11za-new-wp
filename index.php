<?php
/**
 * Fallback template for pages and posts that don't use one of the custom templates.
 */
get_header();
?>
<main class="container wrap" style="padding-block:64px;">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php elseif ( is_404() ) : ?>
		<h1>Page not found</h1>
		<p>Sorry, we could not find that page. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the homepage</a></p>
	<?php else : ?>
		<h1>Nothing here yet</h1>
		<p>There is no content in this section yet. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the homepage</a></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
