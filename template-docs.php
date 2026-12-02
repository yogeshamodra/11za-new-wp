<?php
/**
 * Template Name: Docs Page
 * For documentation-style pages (API / webhook docs). Write the content in the editor
 * (headings, text, tables, code); the styles live in assets/css/docs.css.
 */
get_header();
while ( have_posts() ) :
	the_post();
	?>
<main class="za-docs-page">
  <div class="container wrap">
    <h1 class="za-docs-h1"><?php the_title(); ?></h1>
    <div class="za-docs">
      <?php the_content(); ?>
    </div>
  </div>
</main>
<?php
endwhile;
get_footer();
