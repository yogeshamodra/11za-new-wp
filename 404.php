<?php
/**
 * 404 page.
 */
get_header();
?>
<main>
<section class="nf-hero">
  <div class="container wrap">
    <div class="nf-code" aria-hidden="true">4<span class="nf-bubble"><svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M9 10h.01M15 10h.01M9.5 14.5c.7-.7 1.5-1 2.5-1s1.8.3 2.5 1"/></svg></span>4</div>
    <span class="eyebrow">Page not found</span>
    <h1>This chat <span class="hl">went unread.</span></h1>
    <p class="lede">The page you are looking for has moved, been renamed, or never existed. Let's get you back to something useful.</p>
    <div class="nf-btns">
      <a class="btn btn-green" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to homepage</a>
      <a class="btn btn-line" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See pricing</a>
      <a class="btn btn-line" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact us</a>
    </div>
    <p class="nf-help">Need a hand? Chat with us on <a href="https://wa.me/919726654060" target="_blank" rel="noopener">WhatsApp</a>.</p>
  </div>
</section>
</main>
<?php get_footer(); ?>
