<?php
/**
 * Template Name: Legal Page
 * For Privacy Policy, Terms & Conditions etc. The page title is the heading, the excerpt is the sub-line,
 * and the page content (block/classic editor) is the body.
 */
get_header();
while ( have_posts() ) :
	the_post();
	?>
<main>

<section class="pr-hero pr-hub-hero">
  <div class="container wrap">
    <nav class="pr-crumbs" aria-label="Breadcrumb" style="justify-content:center"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span><?php the_title(); ?></nav>
    <span class="eyebrow">Legal</span>
    <h1><?php echo za_hl_title( get_the_title() ); ?></h1>
    <?php if ( has_excerpt() ) : ?><p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
  </div>
</section>

<section class="pr-sec">
  <div class="container wrap lg-wrap">
    <article class="lg-body">
      <?php the_content(); ?>
    </article>
  </div>
</section>

</main>
<?php
endwhile;
get_footer();
