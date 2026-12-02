<?php
/**
 * Template Name: API Doc Page
 * Hero (page title, excerpt as the sub-line, "doc_eyebrow" custom field as the small label) + the endpoint
 * blocks written in the page editor (see the Pabbly API Documentation page for the markup).
 */
get_header();
while ( have_posts() ) :
	the_post();
	$eyebrow = get_post_meta( get_the_ID(), 'doc_eyebrow', true );
	$words   = explode( ' ', trim( get_the_title() ), 2 );
	?>
<main>

<section class="pr-hero pr-hub-hero">
  <div class="container wrap">
    <nav class="pr-crumbs" aria-label="Breadcrumb" style="justify-content:center"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span><?php the_title(); ?></nav>
    <?php if ( $eyebrow ) : ?><span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span><?php endif; ?>
    <h1><?php echo esc_html( $words[0] ); ?><?php echo isset( $words[1] ) ? ' <span class="hl">' . esc_html( $words[1] ) . '</span>' : ''; ?></h1>
    <?php if ( has_excerpt() ) : ?><p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
  </div>
</section>

<section class="api-main">
  <div class="container wrap api-wrap">
    <?php the_content(); ?>
  </div>
</section>

</main>
<?php
endwhile;
get_footer();
