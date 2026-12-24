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
        <nav class="pr-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/#product' ) ); ?>">Product</a><span
            aria-hidden="true">/</span>Integrations &amp; API</nav>
        <div class="pr-hero-grid hero-integ">
          <div class="pr-hero-copy">
            <span class="eyebrow">Integrations &amp; API</span>
            <h1>Connect 11za to <span class="hl">the tools you already use.</span></h1>
            <p class="lede">Connect your CRM, store and other software, and trigger WhatsApp messages from them.</p>
            <div class="hero-ctas">
              <a class="btn btn-green" href="https://cal.com/11za-demo/30min">Book a demo →</a>
              <a class="btn btn-line" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See pricing</a>
            </div>
          </div>
          <div class="integ-hub">
            <svg class="lines" viewBox="0 0 1000 520" preserveAspectRatio="none" aria-hidden="true">
              <!-- left 3 -->
              <g>
                <path class="ln" pathLength="100" d="M195 90 H300 L400 235 H440" />
                <path class="flow" pathLength="100" d="M195 90 H300 L400 235 H440" />
                <path class="ln" pathLength="100" d="M195 260 H440" />
                <path class="flow" pathLength="100" d="M195 260 H440" />
                <path class="ln" pathLength="100" d="M195 430 H300 L400 285 H440" />
                <path class="flow" pathLength="100" d="M195 430 H300 L400 285 H440" />
              </g>
              <!-- right 3 (mirrored) -->
              <g>
                <path class="ln" pathLength="100" d="M805 90 H700 L600 235 H560" />
                <path class="flow" pathLength="100" d="M805 90 H700 L600 235 H560" />
                <path class="ln" pathLength="100" d="M805 260 H560" />
                <path class="flow" pathLength="100" d="M805 260 H560" />
                <path class="ln" pathLength="100" d="M805 430 H700 L600 285 H560" />
                <path class="flow" pathLength="100" d="M805 430 H700 L600 285 H560" />
              </g>
              <!-- top and bottom -->
              <g>
                <path class="ln" pathLength="100" d="M500 115 V190" />
                <path class="flow" pathLength="100" d="M500 115 V190" />
                <path class="ln" pathLength="100" d="M500 405 V330" />
                <path class="flow" pathLength="100" d="M500 405 V330" />
              </g>
            </svg>

            <!-- left: 3 cards -->
            <div class="integ-card" style="left: 8.5%; top: 6.73%">
              <img loading="lazy" src="<?php echo za_asset( 'images/integrations/shiprocket.png' ); ?>" alt="Shiprocket" />
            </div>
            <div class="integ-card" style="left: 8.5%; top: 39.42%">
              <img loading="lazy" src="<?php echo za_asset( 'images/integrations/ic_tallyprime.png' ); ?>" alt="TallyPrime" />
            </div>
            <div class="integ-card" style="left: 8.5%; top: 72.12%">
              <img loading="lazy" src="<?php echo za_asset( 'images/integrations/calendly.png' ); ?>" alt="Calendly" />
            </div>

            <!-- top + bottom -->
            <div class="integ-card" style="left: 44.5%; top: 0.96%">
              <img loading="lazy" src="<?php echo za_asset( 'images/integrations/ic_woocommerc.png' ); ?>" alt="WooCommerce" />
            </div>
            <div class="integ-card" style="left: 44.5%; top: 77.88%">
              <img loading="lazy" src="<?php echo za_asset( 'images/integrations/razorpay.png' ); ?>" alt="Razorpay" />
            </div>

            <!-- centre: 11za (round) -->
            <div class="integ-card hub"><img src="<?php echo za_asset( 'images/11ZA_logo.png' ); ?>" alt="11za" style="width:70%"></div>

            <!-- right: 3 cards -->
            <div class="integ-card" style="left: 80.5%; top: 6.73%">
              <img loading="lazy" src="<?php echo za_asset( 'images/integrations/pabbly.png' ); ?>" alt="Pabbly" />
            </div>
            <div class="integ-card" style="left: 80.5%; top: 39.42%">
              <img loading="lazy" src="<?php echo za_asset( 'images/integrations/shopify.png' ); ?>" alt="Shopify" />
            </div>
            <div class="integ-card" style="left: 80.5%; top: 72.12%">
              <img loading="lazy" src="<?php echo za_asset( 'images/integrations/google-sheet.png' ); ?>" alt="Google Sheets" />
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pr-sec">
      <div class="container wrap">
        <div class="head center"><span class="eyebrow">What changes</span>
          <h2>What changes for your team</h2>
        </div>
        <div class="pr-cards">
          <article class="pr-card"><span class="n">1</span>
            <h3>One place for your tools</h3>
            <p>Leads and orders from your other software reach WhatsApp automatically.</p>
          </article>
          <article class="pr-card"><span class="n">2</span>
            <h3>No double entry</h3>
            <p>Trigger messages from your CRM or store instead of copying data by hand.</p>
          </article>
          <article class="pr-card"><span class="n">3</span>
            <h3>Build what you need</h3>
            <p>Use webhooks and the API for anything custom.</p>
          </article>
        </div>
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
      <ul class="logo-grid apps">
        <?php
        while ( $za_items->have_posts() ) :
          $za_items->the_post();
          if ( ! has_post_thumbnail() ) { continue; }
          $za_terms = get_the_terms( get_the_ID(), 'integration_category' );
          $za_terms = ( $za_terms && ! is_wp_error( $za_terms ) ) ? $za_terms : array();
          $za_slug  = $za_terms ? $za_terms[0]->slug : '';
          ?>
        <li data-cat="<?php echo esc_attr( $za_slug ); ?>">
          <div class="app-logo"><?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title() . ' logo', 'loading' => 'lazy' ) ); ?></div>
          <h3 class="app-name"><?php the_title(); ?></h3>
          <?php if ( has_excerpt() ) : ?><p class="app-desc"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
          <?php if ( $za_terms ) : ?><div class="app-tags"><?php foreach ( $za_terms as $za_t ) : ?><span><?php echo esc_html( $za_t->name ); ?></span><?php endforeach; ?></div><?php endif; ?>
        </li>
        <?php endwhile; wp_reset_postdata(); ?>
      </ul>
      <!-- <p class="fine center">Ask our team about your specific CRM or tool.</p> -->
        </div>
      </section>

<section class="pr-sec pr-soft">
      <div class="container wrap">
        <div class="pr-rows wide-media">
          <div class="pr-row">
            <div class="pr-text">
              <span class="pr-tag">Connect</span>
              <h3>CRM, Pabbly and webhooks</h3>
              <p>Send leads and events from your other tools into 11za, and trigger WhatsApp messages from them.</p>
              <ul>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>CRM and automation tools such as Pabbly</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Webhooks for custom triggers</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Facebook and IndiaMART leads to WhatsApp</li>
              </ul>
            </div>
            <div class="pshot fit"><img src="<?php echo za_asset( 'images/facebook-leads.png' ); ?>"
                alt="Facebook leads delivered to WhatsApp" loading="lazy"
                onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed:
                facebook-leads.png</span></div>
          </div>
          <div class="pr-row flip">
            <div class="pr-text">
              <span class="pr-tag">Stores &amp; payments</span>
              <h3>Shopify, WooCommerce, Razorpay</h3>
              <p>Order updates, carts and payment reminders from your store and payment tools.</p>
              <ul>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Shopify and WooCommerce</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Razorpay payments</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Shiprocket shipping updates</li>
              </ul>
            </div>
            <div class="pshot s4" role="img" aria-label="Shopify, WooCommerce, Razorpay and Shiprocket connected to 11za"><div class="s4-g"><span class="s4-i"><img src="<?php echo za_asset( 'images/11za_Integration_Logos/shopify.png' ); ?>" alt="Shopify" width="500" height="500" loading="lazy"><b>Shopify</b></span><span class="s4-i"><img src="<?php echo za_asset( 'images/11za_Integration_Logos/woocommerce.png' ); ?>" alt="WooCommerce" width="500" height="500" loading="lazy"><b>WooCommerce</b></span><span class="s4-i"><img src="<?php echo za_asset( 'images/11za_Integration_Logos/razorpay.png' ); ?>" alt="Razorpay" width="500" height="500" loading="lazy"><b>Razorpay</b></span><span class="s4-i"><img src="<?php echo za_asset( 'images/11za_Integration_Logos/shiprocket.png' ); ?>" alt="Shiprocket" width="500" height="500" loading="lazy"><b>Shiprocket</b></span><span class="s4-hub"><img src="<?php echo za_asset( 'images/11ZA_logo.png' ); ?>" alt="11za"></span></div></div>
          </div>
          <div class="pr-row">
            <div class="pr-text">
              <span class="pr-tag">API</span>
              <h3>Build with the 11za API</h3>
              <p>Developers can use the 11za API for custom needs. The documentation is public.</p>
              <ul>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg><a href="https://documenter.getpostman.com/view/18616888/2s93m1ZPvX" target="_blank" rel="noopener noreferrer">Public API documentation</a></li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Send messages and read events</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Works with your own software</li>
              </ul>
            </div>
            <div class="pshot api-vis"><div class="api-code"><div class="api-bar"><i></i><i></i><i></i><span>send-template.json</span></div><pre><span class="k">POST</span> /pabbly/sendTemplate
{
  <span class="s">"PhoneNumber"</span>: <span class="v">"919876543210"</span>,
  <span class="s">"Name"</span>: <span class="v">"Riya"</span>,
  <span class="s">"TemplateName"</span>: <span class="v">"order_update"</span>,
  <span class="s">"Language"</span>: <span class="v">"en"</span>,
  <span class="s">"BodyDynamicData"</span>: <span class="v">"#1042"</span>
}</pre><pre class="api-res"><span class="ok">200 OK</span> { <span class="s">"message"</span>: <span class="v">"Message Sent"</span> }</pre></div><div class="api-ph"><div class="api-ph-hd">Skyline Store</div><div class="api-ph-b"><p>Hi Riya, your order <b>#1042</b> is confirmed.<em>10:42 <span class="tk">&#10003;&#10003;</span></em></p></div></div><a class="api-link" href="https://documenter.getpostman.com/view/18616888/2s93m1ZPvX" target="_blank" rel="noopener">View API docs &rarr;</a></div>
          </div>
        </div>
      </div>
    </section>

    <section class="pr-sec">
      <div class="container wrap">
        <div class="head center"><span class="eyebrow">Use cases</span>
          <h2>How businesses use it</h2>
        </div>
        <div class="pr-uc" data-tabs>
          <div class="pr-tabs" role="tablist" aria-label="Industry"><button type="button" role="tab" id="uc-t0"
              aria-controls="uc-p0" aria-selected="true" tabindex="0">Real estate</button><button type="button"
              role="tab" id="uc-t1" aria-controls="uc-p1" aria-selected="false" tabindex="-1">D2C &amp;
              e-commerce</button><button type="button" role="tab" id="uc-t2" aria-controls="uc-p2" aria-selected="false"
              tabindex="-1">Manufacturing &amp; B2B</button><button type="button" role="tab" id="uc-t3"
              aria-controls="uc-p3" aria-selected="false" tabindex="-1">Education &amp; coaching</button></div>
          <div class="pr-panel" role="tabpanel" id="uc-p0" aria-labelledby="uc-t0">
            <div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none"
                stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z" />
              </svg><span class="lb">Real estate</span>
              <div class="int-flow" role="img" aria-label="Integration flow">
                <div class="if-src"><span class="if-n"><img src="<?php echo za_asset( 'images/11za_Integration_Logos/meta-leads.png' ); ?>"
                      alt="" loading="lazy"><b>Meta Lead Ads</b></span><span class="if-n"><img
                      src="<?php echo za_asset( 'images/11za_Integration_Logos/inbound-webhook.png' ); ?>" alt=""
                      loading="lazy"><b>Property portals</b></span></div><span class="if-c"
                  aria-hidden="true"><i></i></span><span class="if-hub"><img src="<?php echo za_asset( 'images/11ZA_logo.png' ); ?>"
                    alt="11za"></span><span class="if-c" aria-hidden="true"><i></i></span>
                <div class="if-out"><span class="if-o if-wa"><small><img src="<?php echo za_asset( 'images/wapp_iocn.svg' ); ?>" alt=""
                        width="14" height="14">Instant reply</small>Hi Riya, thanks for your interest in Skyline
                    Heights, 2 BHK.</span><span class="if-o"><small><img
                        src="<?php echo za_asset( 'images/11za_Integration_Logos/telecrm.png' ); ?>" alt="" width="14" height="14"></small>New lead added in TeleCRM</span></div>
              </div>
            </div>
            <div class="pr-uc-body">
              <h3>Leads to WhatsApp</h3>
              <p>Send new portal and ad leads to WhatsApp instantly, and sync every lead to your CRM.</p>
              <div class="uc-flow"><span class="uc-step"><b>1</b>Meta lead ad / portal lead</span><span
                  class="uc-step"><b>2</b>11za captures lead</span><span class="uc-step"><b>3</b>WhatsApp reply + CRM
                  sync</span><span class="uc-step"><b>4</b>Team member follows up</span></div>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p1" aria-labelledby="uc-t1" hidden>
            <div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none"
                stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="20" r="1.5" />
                <circle cx="17" cy="20" r="1.5" />
                <path d="M3 4h2l2.4 11h10.2L20 8H6.2" />
              </svg><span class="lb">D2C &amp; e-commerce</span>
              <div class="int-flow" role="img" aria-label="Integration flow">
                <div class="if-src"><span class="if-n"><img src="<?php echo za_asset( 'images/11za_Integration_Logos/shopify.png' ); ?>"
                      alt="" loading="lazy"><b>Shopify</b></span><span class="if-n"><img
                      src="<?php echo za_asset( 'images/11za_Integration_Logos/woocommerce.png' ); ?>" alt=""
                      loading="lazy"><b>WooCommerce</b></span></div><span class="if-c"
                  aria-hidden="true"><i></i></span><span class="if-hub"><img src="<?php echo za_asset( 'images/11ZA_logo.png' ); ?>"
                    alt="11za"></span><span class="if-c" aria-hidden="true"><i></i></span>
                <div class="if-out"><span class="if-o if-wa"><small><img src="<?php echo za_asset( 'images/wapp_iocn.svg' ); ?>" alt=""
                        width="14" height="14">Order confirmation</small>Hi Neha, your order #1042 is
                    confirmed.</span><span class="if-o"><small><img
                        src="<?php echo za_asset( 'images/11za_Integration_Logos/bluedart.jpg' ); ?>" alt="" width="14"
                        height="14"></small>Shipped with Blue Dart. Track your parcel.</span></div>
              </div>
            </div>
            <div class="pr-uc-body">
              <h3>Store automations</h3>
              <p>Order confirmations and shipping updates from your store, sent on WhatsApp.</p>
              <div class="uc-flow"><span class="uc-step"><b>1</b>Shopify / WooCommerce event</span><span
                  class="uc-step"><b>2</b>11za automation</span><span class="uc-step"><b>3</b>Order + shipping
                  WhatsApp</span><span class="uc-step"><b>4</b>Customer replies</span></div>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p2" aria-labelledby="uc-t2" hidden>
            <div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none"
                stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 21V10l6 4V10l6 4V6l6 3v12z" />
              </svg><span class="lb">Manufacturing &amp; B2B</span>
              <div class="int-flow" role="img" aria-label="Integration flow">
                <div class="if-src"><span class="if-n"><img src="<?php echo za_asset( 'images/11za_Integration_Logos/indiamart.png' ); ?>"
                      alt="" loading="lazy"><b>IndiaMART enquiry</b></span></div><span class="if-c"
                  aria-hidden="true"><i></i></span><span class="if-hub"><img src="<?php echo za_asset( 'images/11ZA_logo.png' ); ?>"
                    alt="11za"></span><span class="if-c" aria-hidden="true"><i></i></span>
                <div class="if-out"><span class="if-o if-wa"><small><img src="<?php echo za_asset( 'images/wapp_iocn.svg' ); ?>" alt=""
                        width="14" height="14">Instant reply</small>Thanks for your enquiry. Here is our product
                    catalogue (PDF).</span><span class="if-o"><small><img
                        src="<?php echo za_asset( 'images/11za_Integration_Logos/telecrm.png' ); ?>" alt="" width="14" height="14"></small>Enquiry added in TeleCRM</span></div>
              </div>
            </div>
            <div class="pr-uc-body">
              <h3>IndiaMART enquiries</h3>
              <p>Reply to IndiaMART enquiries immediately with your catalogue, and log the lead in your CRM.</p>
              <div class="uc-flow"><span class="uc-step"><b>1</b>IndiaMART enquiry</span><span
                  class="uc-step"><b>2</b>11za captures lead</span><span class="uc-step"><b>3</b>Catalogue on WhatsApp +
                  CRM</span><span class="uc-step"><b>4</b>Sales team assigned</span></div>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p3" aria-labelledby="uc-t3" hidden>
            <div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none"
                stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 9l10-5 10 5-10 5z" />
                <path d="M6 11v5c3 2 9 2 12 0v-5" />
              </svg><span class="lb">Education &amp; coaching</span>
              <div class="int-flow" role="img" aria-label="Integration flow">
                <div class="if-src"><span class="if-n"><img src="<?php echo za_asset( 'images/11za_Integration_Logos/pabbly.png' ); ?>"
                      alt="" loading="lazy"><b>Website form</b></span><span class="if-n"><img
                      src="<?php echo za_asset( 'images/11za_Integration_Logos/meta-leads.png' ); ?>" alt="" loading="lazy"><b>Ad
                      leads</b></span></div><span class="if-c" aria-hidden="true"><i></i></span><span
                  class="if-hub"><img src="<?php echo za_asset( 'images/11ZA_logo.png' ); ?>" alt="11za"></span><span class="if-c"
                  aria-hidden="true"><i></i></span>
                <div class="if-out"><span class="if-o if-wa"><small><img src="<?php echo za_asset( 'images/wapp_iocn.svg' ); ?>" alt=""
                        width="14" height="14">Course brochure</small>Hi Aman, here is the JEE course
                    brochure.</span><span class="if-o"><small>Counsellor assigned</small>Lead assigned to a
                    counsellor</span></div>
              </div>
            </div>
            <div class="pr-uc-body">
              <h3>Forms to WhatsApp</h3>
              <p>Send the course brochure on WhatsApp as soon as a form or ad lead comes in, and assign a counsellor.
              </p>
              <div class="uc-flow"><span class="uc-step"><b>1</b>Website form / ad lead</span><span
                  class="uc-step"><b>2</b>11za captures lead</span><span class="uc-step"><b>3</b>Brochure on
                  WhatsApp</span><span class="uc-step"><b>4</b>Counsellor chat</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pr-sec">
      <div class="container wrap">
        <div class="head center"><span class="eyebrow">FAQ</span>
          <h2>Questions, answered.</h2>
        </div>
        <div class="faq">
          <details>
            <summary>Is the 11za API documentation public?</summary>
            <p>Yes. The 11za API documentation is public. <a href="https://documenter.getpostman.com/view/18616888/2s93m1ZPvX" target="_blank" rel="noopener noreferrer">View API Documentation &rarr;</a></p>
          </details>
          <details>
            <summary>Can I connect my CRM to 11za?</summary>
            <p>Yes, through a ready integration, Pabbly, or webhooks and the 11za API. Book a demo and we'll
suggest the best setup.</p>
          </details>
          <details>
            <summary>Do I need a developer to set up integrations?</summary>
            <p>No. Shopify, WooCommerce, Razorpay and Shiprocket connect from your 11za dashboard. Only
custom API integrations need a developer.</p>
          </details>
        </div>
      </div>
    </section>

    <section class="pr-sec pr-cta">
      <div class="container wrap">
        <div class="final">
          <div style="position:relative;z-index:1">
            <h2>See Integrations &amp; API <em>on your own use case.</em></h2>
            <p>Book a 1-on-1 demo and we will show it with your business in mind.</p>
            <div class="hero-ctas" style="justify-content:flex-start">
              <a class="btn btn-green" href="https://cal.com/11za-demo/30min">Book a 1-on-1 demo
                →</a>
              <a class="btn btn-line" href="https://wa.me/919726654060">Chat on WhatsApp</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php get_footer(); ?>
