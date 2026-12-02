<?php
/**
 * Template Name: Integrations
 * Logo grid reads the Integrations post type (featured image = logo, category = filter).
 */
get_header();
?>
<main>

<section class="pr-hero">
  <div class="container wrap">
    <nav class="pr-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/#product' ) ); ?>">Product</a><span aria-hidden="true">/</span>Integrations &amp; API</nav>
    <div class="pr-hero-grid">
      <div class="pr-hero-copy">
        <span class="eyebrow">Integrations &amp; API</span>
        <h1>Connect 11za to <span class="hl">the tools you already use.</span></h1>
        <p class="lede">Connect your CRM, store and other software, and trigger WhatsApp messages from them.</p>
        <div class="hero-ctas">
          <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Book a demo →</a>
          <a class="btn btn-line" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See pricing</a>
        </div>
      </div>
      <div class="pshot logo"><img src="<?php echo za_asset( 'images/integrations/pabbly.png' ); ?>" alt="11za integrations" loading="lazy" onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed: pabbly.png</span></div>
    </div>
  </div>
</section>

<section class="pr-sec">
  <div class="container wrap">
    <div class="head center"><span class="eyebrow">What changes</span><h2>What changes for your team</h2></div>
    <div class="pr-cards"><article class="pr-card"><span class="n">1</span><h3>One place for your tools</h3><p>Leads and orders from your other software reach WhatsApp automatically.</p></article><article class="pr-card"><span class="n">2</span><h3>No double entry</h3><p>Trigger messages from your CRM or store instead of copying data by hand.</p></article><article class="pr-card"><span class="n">3</span><h3>Build what you need</h3><p>Use webhooks and the API for anything custom.</p></article></div>
  </div>
</section>

<section class="pr-sec pr-extra">
        <div class="container wrap">
          <div class="head center"><span class="eyebrow">Works with</span><h2>Popular integrations</h2></div>
          
      <?php
      $za_cats  = get_terms( array( 'taxonomy' => 'integration_category', 'hide_empty' => true ) );
      $za_items = new WP_Query( array( 'post_type' => 'integration', 'posts_per_page' => -1, 'no_found_rows' => true, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
      ?>
      <div class="int-filter" data-filter role="group" aria-label="Filter integrations by type">
        <button type="button" data-cat="all" aria-pressed="true">All</button>
        <?php if ( ! is_wp_error( $za_cats ) ) : foreach ( $za_cats as $za_cat ) : ?>
        <button type="button" data-cat="<?php echo esc_attr( $za_cat->slug ); ?>" aria-pressed="false"><?php echo esc_html( $za_cat->name ); ?></button>
        <?php endforeach; endif; ?>
      </div>
      <ul class="logo-grid">
        <?php
        while ( $za_items->have_posts() ) :
          $za_items->the_post();
          if ( ! has_post_thumbnail() ) { continue; }
          $za_terms = get_the_terms( get_the_ID(), 'integration_category' );
          $za_slug  = ( $za_terms && ! is_wp_error( $za_terms ) ) ? $za_terms[0]->slug : '';
          ?>
        <li data-cat="<?php echo esc_attr( $za_slug ); ?>"><?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title(), 'loading' => 'lazy' ) ); ?></li>
        <?php endwhile; wp_reset_postdata(); ?>
      </ul>
      <!-- <p class="fine center">Ask our team about your specific CRM or tool.</p> -->
        </div>
      </section>

<section class="pr-sec pr-soft">
  <div class="container wrap">
    <div class="pr-rows">
      <div class="pr-row">
        <div class="pr-text">
          <span class="pr-tag">Connect</span>
          <h3>CRM, Pabbly and webhooks</h3>
          <p>Send leads and events from your other tools into 11za, and trigger WhatsApp messages from them.</p>
          <ul><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>CRM and automation tools such as Pabbly</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Webhooks for custom triggers</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Facebook and IndiaMART leads to WhatsApp</li></ul>
        </div>
        <div class="pshot fit"><img src="<?php echo za_asset( 'images/facebook-leads.png' ); ?>" alt="Facebook leads delivered to WhatsApp" loading="lazy" onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed: facebook-leads.png</span></div>
      </div>
      <div class="pr-row flip">
        <div class="pr-text">
          <span class="pr-tag">Stores &amp; payments</span>
          <h3>Shopify, WooCommerce, Razorpay</h3>
          <p>Order updates, carts and payment reminders from your store and payment tools.</p>
          <ul><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Shopify and WooCommerce</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Razorpay payments</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Shiprocket shipping updates</li></ul>
        </div>
        <div class="pshot logo"><img src="<?php echo za_asset( 'images/integrations/razorpay.png' ); ?>" alt="Razorpay" loading="lazy" onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed: razorpay.png</span></div>
      </div>
      <div class="pr-row">
        <div class="pr-text">
          <span class="pr-tag">API</span>
          <h3>Build with the 11za API</h3>
          <p>Developers can use the 11za API for custom needs. The documentation is public.</p>
          <ul><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Public API documentation</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Send messages and read events</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Works with your own software</li></ul>
        </div>
        <div class="pshot logo"><img src="<?php echo za_asset( 'images/integrations/google-sheet.png' ); ?>" alt="Google Sheets" loading="lazy" onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed: google-sheet.png</span></div>
      </div></div>
  </div>
</section>

<section class="pr-sec">
  <div class="container wrap">
    <div class="head center"><span class="eyebrow">Use cases</span><h2>How businesses use it</h2></div>
    <div class="pr-uc" data-tabs>
      <div class="pr-tabs" role="tablist" aria-label="Industry"><button type="button" role="tab" id="uc-t0" aria-controls="uc-p0" aria-selected="true" tabindex="0">Real estate</button><button type="button" role="tab" id="uc-t1" aria-controls="uc-p1" aria-selected="false" tabindex="-1">D2C &amp; e-commerce</button><button type="button" role="tab" id="uc-t2" aria-controls="uc-p2" aria-selected="false" tabindex="-1">Manufacturing &amp; B2B</button><button type="button" role="tab" id="uc-t3" aria-controls="uc-p3" aria-selected="false" tabindex="-1">Education &amp; coaching</button></div>
      <div class="pr-panel" role="tabpanel" id="uc-p0" aria-labelledby="uc-t0"><div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg><span class="lb">Real estate</span><img src="<?php echo za_asset( 'images/usecases/real-estate.png' ); ?>" alt="Real estate use case" loading="lazy" onerror="this.remove()"></div><div class="pr-uc-body"><h3>Leads to WhatsApp</h3><p>Send new portal and ad leads to WhatsApp instantly.</p></div></div><div class="pr-panel" role="tabpanel" id="uc-p1" aria-labelledby="uc-t1" hidden><div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M3 4h2l2.4 11h10.2L20 8H6.2"/></svg><span class="lb">D2C &amp; e-commerce</span><img src="<?php echo za_asset( 'images/usecases/d2c-ecommerce.png' ); ?>" alt="D2C and e-commerce use case" loading="lazy" onerror="this.remove()"></div><div class="pr-uc-body"><h3>Store automations</h3><p>Order and cart messages from your store.</p></div></div><div class="pr-panel" role="tabpanel" id="uc-p2" aria-labelledby="uc-t2" hidden><div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V10l6 4V10l6 4V6l6 3v12z"/></svg><span class="lb">Manufacturing &amp; B2B</span><img src="<?php echo za_asset( 'images/usecases/manufacturing-b2b.png' ); ?>" alt="Manufacturing and B2B use case" loading="lazy" onerror="this.remove()"></div><div class="pr-uc-body"><h3>IndiaMART enquiries</h3><p>Reply to marketplace enquiries immediately.</p></div></div><div class="pr-panel" role="tabpanel" id="uc-p3" aria-labelledby="uc-t3" hidden><div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg><span class="lb">Education &amp; coaching</span><img src="<?php echo za_asset( 'images/usecases/education.png' ); ?>" alt="Education and coaching use case" loading="lazy" onerror="this.remove()"></div><div class="pr-uc-body"><h3>Forms to WhatsApp</h3><p>Follow up on admission forms on WhatsApp.</p></div></div>
    </div>
  </div>
</section>

<section class="pr-sec">
  <div class="container wrap">
    <div class="head center"><span class="eyebrow">FAQ</span><h2>Questions, answered.</h2></div>
    <div class="faq"><details><summary>Is there API documentation?</summary><p>Yes. The 11za API documentation is public. See the link in the footer.</p></details><details><summary>Can you connect my CRM?</summary><p>Many CRMs connect through tools such as Pabbly or webhooks. Book a demo and our team will confirm the best way for your CRM.</p></details><details><summary>How long does setup take?</summary><p>Usually about 3 days: Meta approval, team setup and a 4-hour training session.</p></details></div>
  </div>
</section>

<section class="pr-sec pr-cta">
  <div class="container wrap">
    <div class="final">
      <div style="position:relative;z-index:1">
        <h2>See Integrations &amp; API <em>on your own use case.</em></h2>
        <p>Book a 1-on-1 demo and we will show it with your business in mind.</p>
        <div class="hero-ctas" style="justify-content:flex-start">
          <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Book a 1-on-1 demo →</a>
          <a class="btn btn-line" href="https://wa.me/919726654060">Chat on WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
