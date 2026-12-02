<?php
/**
 * Single Tutorial (case study / knowledge center) with the YouTube video from the ACF field "youtube_video_id".
 */
get_header();
?>
<main class="container wrap" style="padding-block:64px;max-width:900px;">
	<?php
	while ( have_posts() ) :
		the_post();

		// ACF field: youtube_video_id (just the ID, e.g. rAi-WeN00Cc).
		$video_id = trim( (string) ( function_exists( 'get_field' ) ? get_field( 'youtube_video_id' ) : get_post_meta( get_the_ID(), 'youtube_video_id', true ) ) );
		$cats     = get_the_terms( get_the_ID(), 'tutorial_category' );
		?>
		<article <?php post_class(); ?>>
			<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
				<a class="eyebrow" href="<?php echo esc_url( get_term_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
			<?php endif; ?>

			<h1><?php the_title(); ?></h1>

			<?php if ( $video_id ) : ?>
				<div style="position:relative;aspect-ratio:16/9;margin:24px 0;border-radius:16px;overflow:hidden;">
					<iframe
						src="https://www.youtube.com/embed/<?php echo esc_attr( $video_id ); ?>"
						title="<?php echo esc_attr( get_the_title() ); ?>"
						style="position:absolute;inset:0;width:100%;height:100%;border:0;"
						loading="lazy"
						allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
						allowfullscreen></iframe>
				</div>
			<?php elseif ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'large' ); ?>
			<?php endif; ?>

			<div><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
