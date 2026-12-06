<?php
/**
 * Site header: <head>, optional announcement ticker (home only) and the main navigation.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( is_front_page() ) : ?>
<div class="ticker" aria-label="Announcement">
    <div class="track" id="tickTrack">
      <span><span class="new">NEW</span> AI Calls are here: an AI voice agent
        that calls every new lead within seconds.
        <a href="#ai-calls">See how →</a></span><span>Official WhatsApp Business API · Meta Business Partner ·
        Recognised
        by Startup India</span><span>Shopify &amp; WooCommerce: cart recovery, COD to prepaid, order
        updates <a href="#shopify">Explore →</a></span><span><span class="new">NEW</span> AI Calls are here: an AI voice
        agent
        that calls every new lead within seconds.
        <a href="#ai-calls">See how →</a></span><span>Official WhatsApp Business API · Meta Business Partner ·
        Recognised
        by Startup India</span><span>Shopify &amp; WooCommerce: cart recovery, COD to prepaid, order
        updates <a href="#shopify">Explore →</a></span>
    </div>
  </div>
<?php endif; ?>
<?php if ( ! za_signup_bare() ) : ?>
<header class="top" id="top">
    <div class="container wrap nav">
      <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="11za home"><span class="logo"><img class="logo-img full" src="<?php echo za_asset( 'images/11ZA_logo.png' ); ?>" alt="11za" width="1508" height="692"></span></a>
      <nav class="links" aria-label="Main">
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new ZA_Header_Walker(),
            'fallback_cb'    => false,
            'depth'          => 2,
          )
        );
        ?>
      </nav>
      <div class="nav-cta">
        <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Book a demo</a>
      </div>
      <details class="menu">
        <summary aria-label="Open menu">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0D163F" stroke-width="2"
            stroke-linecap="round" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16" />
          </svg>
        </summary>
        <div class="mpanel">
          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'primary', // same menu as the desktop header
              'container'      => false,
              'items_wrap'     => '%3$s',
              'walker'         => new ZA_Mobile_Walker(),
              'fallback_cb'    => false,
              'depth'          => 2,
            )
          );
          ?>
          <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Book a demo</a>
        </div>
      </details>
    </div>
  </header>
<?php endif; ?>
