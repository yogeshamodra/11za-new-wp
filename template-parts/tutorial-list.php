<?php
/**
 * Tutorial cards (Knowledge Center, Case Study, all tutorials). Uses the site's "story" card style.
 * Card image = the post's featured image, otherwise the YouTube thumbnail of its video (ACF field youtube_video_id).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$term    = is_tax( 'tutorial_category' ) ? get_queried_object() : null;
$title   = $term ? $term->name : 'Tutorials';
$eyebrow = $term ? 'Tutorials' : 'Learn with 11za';
// Page heading (H1) for the two category lists; other lists keep the name above.
$headings = array( 'knowledge-center' => '11ZA Knowledge Center: how-to guides', 'case-study' => '11ZA case studies' );
if ( $term && isset( $headings[ $term->slug ] ) ) {
	$title = $headings[ $term->slug ];
}
?>
<main>
  <section class="soft">
    <div class="container wrap">
      <div class="head center">
        <span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
        <h1><?php echo esc_html( $title ); ?></h1>
        <?php if ( $term && $term->description ) : ?><p class="lede"><?php echo esc_html( $term->description ); ?></p><?php endif; ?>
      </div>

      <?php if ( have_posts() ) : ?>
      <div class="stories">
        <?php
        while ( have_posts() ) :
          the_post();
          $vid  = function_exists( 'get_field' ) ? trim( (string) get_field( 'youtube_video_id' ) ) : '';
          $cats = get_the_terms( get_the_ID(), 'tutorial_category' );
          if ( $vid ) :
            // Card with the video player right in it; only the title links to the tutorial page.
            ?>
        <article class="story story-video">
          <div class="th">
            <?php /* Thumbnail + play button; the real YouTube player is only loaded when it is clicked (script at the bottom). */ ?>
            <button type="button" class="vplay" data-vid="<?php echo esc_attr( $vid ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" aria-label="<?php echo esc_attr( 'Play video: ' . get_the_title() ); ?>">
              <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title(), 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
              <?php else : ?>
                <img src="<?php echo esc_url( 'https://img.youtube.com/vi/' . rawurlencode( $vid ) . '/hqdefault.jpg' ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async" />
              <?php endif; ?>
              <span class="play"><svg width="22" height="22" viewBox="0 0 24 24" fill="#0D163F" aria-hidden="true"><path d="M8 5v14l11-7z" /></svg></span>
            </button>
          </div>
          <div class="bd">
            <?php if ( $cats && ! is_wp_error( $cats ) ) : ?><span><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
          </div>
        </article>
          <?php
          continue;
          endif;
          ?>
        <a class="story" href="<?php the_permalink(); ?>">
          <div class="th">
            <?php if ( has_post_thumbnail() ) : ?>
              <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title(), 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
            <?php elseif ( $vid ) : ?>
              <img src="<?php echo esc_url( 'https://img.youtube.com/vi/' . rawurlencode( $vid ) . '/hqdefault.jpg' ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async" />
            <?php endif; ?>
            <?php if ( $vid ) : ?>
            <span class="play"><svg width="22" height="22" viewBox="0 0 24 24" fill="#0D163F" stroke="#0D163F" stroke-width="0" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 5v14l11-7z" /></svg></span>
            <?php endif; ?>
          </div>
          <div class="bd">
            <?php if ( $cats && ! is_wp_error( $cats ) ) : ?><span><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
            <h3><?php the_title(); ?></h3>
            <?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
          </div>
        </a>
        <?php endwhile; ?>
      </div>
      <?php else : ?>
      <p class="lede" style="text-align:center">Nothing here yet. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the homepage</a></p>
      <?php endif; ?>
    </div>
  </section>
</main>
<script>
/* Click-to-load video: swap the thumbnail for the YouTube player (autoplay) only when the play button is clicked. */
document.addEventListener('click', function (e) {
  var b = e.target.closest ? e.target.closest('.vplay') : null;
  if (!b) { return; }
  var f = document.createElement('iframe');
  f.src = 'https://www.youtube.com/embed/' + encodeURIComponent(b.getAttribute('data-vid')) + '?autoplay=1&rel=0';
  f.title = b.getAttribute('data-title') || 'Video';
  f.allow = 'autoplay; accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen';
  f.referrerPolicy = 'strict-origin-when-cross-origin';
  f.setAttribute('allowfullscreen', '');
  b.parentNode.replaceChild(f, b);
});
</script>
