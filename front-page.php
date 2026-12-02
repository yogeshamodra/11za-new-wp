<?php
/**
 * Homepage.
 */
get_header();
?>
<main>
    <section class="hero" id="product">
      <video class="hero-bg" src="<?php echo za_asset('video/hero-video.mp4'); ?>" autoplay muted loop playsinline preload="auto"
        aria-hidden="true" tabindex="-1"></video>
      <div class="container wrap">
        <span class="badge"><img src="<?php echo za_asset('images/whatsapp.png'); ?>" alt="WhatsApp" width="24" height="24" />Official
          WhatsApp Business API
          <img src="<?php echo za_asset('images/meta.png'); ?>" alt="" width="24" height="24" /></span>
        <h1>
          1 WhatsApp number that
          <span class="rot" aria-live="polite"><span id="rotText">puts your whole team on one inbox.</span><span
              class="caret" aria-hidden="true"></span></span>
        </h1>
        <p class="lede">
          Sales, support and marketing on one official WhatsApp Business
          number. Shared inbox, broadcasts, chatbots, Shopify automations and
          now AI calls. 1 Company – 1 Chat.
        </p>
        <div class="hero-ctas">
          <a class="btn btn-navy" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Book a 1-on-1 demo →</a>
          <a class="btn btn-line" href="#pricing">See pricing</a>
        </div>

        <div class="tour">
          <div class="tabs" role="tablist" aria-label="Product tour" id="tabs">
            <button class="tab" role="tab" type="button" id="tb0" aria-controls="slides" aria-selected="true"
              tabindex="0">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"></path>
              </svg>Team inbox<span class="bar" style=""></span></button><button class="tab" role="tab" type="button"
              id="tb1" aria-controls="slides" aria-selected="false" tabindex="-1">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 11v2a1 1 0 0 0 1 1h3l5 4V6L7 10H4a1 1 0 0 0-1 1z"></path>
                <path d="M16 9a4 4 0 0 1 0 6"></path>
                <path d="M19 6a8 8 0 0 1 0 12"></path>
              </svg>Broadcasts<span class="bar" style=""></span></button><button class="tab" role="tab" type="button"
              id="tb2" aria-controls="slides" aria-selected="false" tabindex="-1">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="4" y="8" width="16" height="12" rx="3"></rect>
                <path d="M12 4v4M9 13h.01M15 13h.01M9 17h6"></path>
              </svg>Chatbots<span class="bar" style=""></span></button><button class="tab" role="tab" type="button"
              id="tb3" aria-controls="slides" aria-selected="false" tabindex="-1">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>
              </svg>Analytics<span class="bar" style=""></span>
            </button>
          </div>
          <div class="stage">
            <div class="float f1">
              <i><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2.4"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M13 2L4 14h7l-1 8 9-12h-7z" />
                </svg></i>
              <div>
                <span id="fA">Replied in 4 seconds</span><small id="fA2">Auto-reply · new lead</small>
              </div>
            </div>
            <div class="browser">
              <div class="bbar">
                <i></i><i></i><i></i><span id="burl">app.11za.in/inbox</span>
              </div>
              <div class="slides" id="slides">
                <div class="shot on" data-shot="inbox">
                  <div class="ph" aria-hidden="true">
                    <div class="sb">
                      <i></i><i></i><i></i><i></i><i></i><i></i>
                    </div>
                    <div class="ls">
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                    </div>
                    <div class="cv">
                      <i></i><i class="b"></i><i></i><i class="b"></i>
                    </div>
                  </div>
                  <div class="lab">
                    Shared team inbox<small>Drop <code>inbox.png</code> in assets/images · 1600 ×
                      1000</small>
                  </div>
                  <video src="<?php echo za_asset('video/inbox.mp4'); ?>" muted="" loop="" playsinline="" preload="auto"
                    aria-label="11za Team inbox demo"></video>
                </div>
                <div class="shot" data-shot="broadcasts">
                  <div class="ph" aria-hidden="true">
                    <div class="sb">
                      <i></i><i></i><i></i><i></i><i></i><i></i>
                    </div>
                    <div class="ls">
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                    </div>
                    <div class="cv">
                      <i></i><i class="b"></i><i></i><i class="b"></i>
                    </div>
                  </div>
                  <div class="lab">
                    Broadcast campaigns<small>Drop <code>broadcasts.png</code> in assets/screenshots
                      · 1600 × 1000</small>
                  </div>
                  <video src="<?php echo za_asset('video/broadcast.mp4'); ?>" muted="" loop="" playsinline="" preload="metadata"
                    aria-label="11za Broadcasts demo"></video>
                </div>
                <div class="shot" data-shot="chatbot">
                  <div class="ph" aria-hidden="true">
                    <div class="sb">
                      <i></i><i></i><i></i><i></i><i></i><i></i>
                    </div>
                    <div class="ls">
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                    </div>
                    <div class="cv">
                      <i></i><i class="b"></i><i></i><i class="b"></i>
                    </div>
                  </div>
                  <div class="lab">
                    Chatbot &amp; flow builder<small>Drop <code>chatbot.png</code> in assets/images · 1600 ×
                      1000</small>
                  </div>
                  <video src="<?php echo za_asset('video/chatbot.webm'); ?>" muted="" loop="" playsinline="" preload="metadata"
                    aria-label="11za Chatbots demo"></video>
                </div>
                <div class="shot" data-shot="analytics">
                  <div class="ph" aria-hidden="true">
                    <div class="sb">
                      <i></i><i></i><i></i><i></i><i></i><i></i>
                    </div>
                    <div class="ls">
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                      <div>
                        <b></b><span><i></i><i></i></span>
                      </div>
                    </div>
                    <div class="cv">
                      <i></i><i class="b"></i><i></i><i class="b"></i>
                    </div>
                  </div>
                  <div class="lab">
                    Analytics dashboard<small>Drop <code>analytics.png</code> in assets/images · 1600
                      × 1000</small>
                  </div>
                  <video src="<?php echo za_asset('video/analitics.mp4'); ?>" muted="" loop="" playsinline="" preload="metadata"
                    aria-label="11za Analytics demo"></video>
                </div>
              </div>
            </div>
            <div class="chatpop" aria-hidden="true" id="pop"></div>
            <div class="float f2">
              <i><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2.2"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="9" cy="8" r="3.5" />
                  <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6" />
                  <circle cx="17.5" cy="9" r="2.5" />
                </svg></i>
              <div>
                <span id="fB">Assigned to Priya</span><small id="fB2">Sales team</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <div class="proof">
      <div class="container wrap">
        <p class="k d-flex align-items-center justify-content-center gap-2">
          <img src="<?php echo za_asset('images/wapp_iocn.svg'); ?>" />Blue-tick verified on
          WhatsApp with 11za<img class="w-30 sm-hidden" src="<?php echo za_asset('images/ic_badge.svg'); ?>" alt="" />
        </p>
      </div>
      <div class="container wrap">
        <div class="logo-slider" id="logos">
          <?php
          $za_ticks = new WP_Query( array( 'post_type' => 'blue_tick', 'posts_per_page' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC' ), 'no_found_rows' => true ) );
          while ( $za_ticks->have_posts() ) : $za_ticks->the_post();
            if ( ! has_post_thumbnail() ) { continue; }
          ?>
          <div class="logo-slide">
            <?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title(), 'width' => 113, 'height' => 113, 'loading' => 'lazy' ) ); ?>
          </div>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
      <div class="container wrap">
        <div class="stats">
          <div class="stat">
            <b data-count="3050" data-suffix="+">3050+</b><span>Businesses on 11za</span>
          </div>
          <div class="stat">
            <b data-count="10" data-suffix="M+">10M+</b><span>Messages every month</span>
          </div>
          <div class="stat">
            <b data-count="50" data-suffix="+">50+</b><span>Partners connected</span>
          </div>
          <div class="stat">
            <b>24 × 7</b><span>Auto-replies, every day</span>
          </div>
        </div>
      </div>
    </div>

    <section id="problems">
      <div class="container wrap">
        <div class="head">
          <span class="eyebrow">The problem</span>
          <h2>
            WhatsApp on ten phones is a
            <span style="color: var(--red)">black box.</span>
          </h2>
          <p class="lede">
            Most Indian businesses already sell on WhatsApp. But when chats
            live on staff phones, owners can't see, measure or keep them.
          </p>
        </div>
        <div class="probs" id="probs">
          <div class="prob">
            <span class="n">PROBLEM 01</span>
            <div class="vis">
              <span style="font-weight: 800; color: #e5484d; font-size: 1.6rem">10 phones</span>
            </div>
            <h3>Chats on personal phones</h3>
            <p>
              Leads sit on each salesperson's phone. When someone leaves, the
              customers leave with them.
            </p>
          </div>
          <div class="prob">
            <span class="n">PROBLEM 02</span>
            <div class="vis">
              <span style="font-weight: 800; color: #e5484d; font-size: 1.6rem">9 PM → 11 AM</span>
            </div>
            <h3>Slow or missed replies</h3>
            <p>
              Enquiries at 9 PM get answered next morning. By then the buyer
              has called someone else.
            </p>
          </div>
          <div class="prob">
            <span class="n">PROBLEM 03</span>
            <div class="vis">
              <span style="font-weight: 800; color: #e5484d; font-size: 1.6rem">×50 / day</span>
            </div>
            <h3>Manual follow-ups</h3>
            <p>
              Brochures, price lists and reminders sent one by one, by hand,
              every day.
            </p>
          </div>
          <div class="prob">
            <span class="n">PROBLEM 04</span>
            <div class="vis">
              <span style="display: flex; gap: 6px"><i style="
                      width: 14px;
                      height: 14px;
                      border-radius: 50%;
                      background: #e5484d;
                      display: block;
                    "></i><i style="
                      width: 14px;
                      height: 14px;
                      border-radius: 50%;
                      background: #e5484d;
                      display: block;
                    "></i><i style="
                      width: 14px;
                      height: 14px;
                      border-radius: 50%;
                      background: #e5484d;
                      display: block;
                    "></i><i style="
                      width: 14px;
                      height: 14px;
                      border-radius: 50%;
                      background: #e5484d;
                      display: block;
                    "></i><i style="
                      width: 14px;
                      height: 14px;
                      border-radius: 50%;
                      background: #e5484d;
                      display: block;
                    "></i><i style="
                      width: 14px;
                      height: 14px;
                      border-radius: 50%;
                      background: #e5484d;
                      display: block;
                    "></i></span>
            </div>
            <h3>Zero visibility</h3>
            <p>
              Owners can't see who replied, who followed up, or which campaign
              brought sales.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="soft" id="pillars">
      <div class="container wrap">
        <div class="head center">
          <span class="eyebrow">The fix</span>
          <h2>
            Everything your team does on WhatsApp,
            <span class="hl">in one place.</span>
          </h2>
        </div>
        <div id="pillarList">
          <div class="pillar">
            <div>
              <span class="tag"><i><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"></path>
                  </svg></i>Sell</span>
              <h3>Reply to every lead in seconds.</h3>
              <p>
                Auto-replies, catalogues and lead routing make sure no enquiry
                waits, day or night.
              </p>
              <ul>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Auto-reply to every new enquiry
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Share catalogues and price lists in chat
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Auto-assign leads to the right salesperson
                </li>
              </ul>
            </div>
            <div class="frame">
              <div class="shot" data-shot="inbox">
                <div class="ph" aria-hidden="true">
                  <div class="sb">
                    <i></i><i></i><i></i><i></i><i></i><i></i>
                  </div>
                  <div class="ls">
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                  </div>
                  <div class="cv">
                    <i></i><i class="b"></i><i></i><i class="b"></i>
                  </div>
                </div>
                <div class="lab">
                  Shared team inbox<small>Drop <code>inbox.png</code> in assets/images · 1600 ×
                    1000</small>
                </div>
                <img src="<?php echo za_asset('images/inbox.png'); ?>" alt="11za Shared team inbox" loading="lazy" decoding="async" />
              </div>
            </div>
          </div>
          <div class="pillar flip">
            <div>
              <span class="tag"><i><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="8" r="3.5"></circle>
                    <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"></path>
                    <circle cx="17.5" cy="9" r="2.5"></circle>
                    <path d="M17 14.2c2.6.3 4.5 2.4 4.5 5.3"></path>
                  </svg></i>Support</span>
              <h3>Many Team members. One number. Full history.</h3>
              <p>
                Your whole team works from one shared inbox with roles, notes
                and permissions. Nobody leaves with your chats.
              </p>
              <ul>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Shared team inbox with tags and notes
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Roles, permissions and private notes
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>One customer, multiple Team Members
                </li>
              </ul>
            </div>
            <div class="frame">
              <div class="shot" data-shot="team-roles">
                <div class="ph" aria-hidden="true">
                  <div class="sb">
                    <i></i><i></i><i></i><i></i><i></i><i></i>
                  </div>
                  <div class="ls">
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                  </div>
                  <div class="cv">
                    <i></i><i class="b"></i><i></i><i class="b"></i>
                  </div>
                </div>
                <div class="lab">
                  Team roles &amp; permissions<small>Drop <code>team-roles.png</code> in assets/images · 1600
                    × 1000</small>
                </div>
                <img src="<?php echo za_asset('images/team-roles.png'); ?>" alt="11za Team roles &amp; permissions" loading="lazy"
                  decoding="async" />
              </div>
            </div>
          </div>
          <div class="pillar">
            <div>
              <span class="tag"><i><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="4" y="8" width="16" height="12" rx="3"></rect>
                    <path d="M12 4v4M9 13h.01M15 13h.01M9 17h6"></path>
                  </svg></i>Automate</span>
              <h3>Let chatbots and broadcasts do the repeat work.</h3>
              <p>
                Build flows without code, send approved templates to
                thousands, and trigger messages from Shopify or your CRM.
              </p>
              <ul>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>No-code chatbot and flow builder
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Bulk broadcasts with read reports
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Order, delivery and payment updates
                </li>
              </ul>
            </div>
            <div class="frame">
              <div class="shot" data-shot="chatbot">
                <div class="ph" aria-hidden="true">
                  <div class="sb">
                    <i></i><i></i><i></i><i></i><i></i><i></i>
                  </div>
                  <div class="ls">
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                  </div>
                  <div class="cv">
                    <i></i><i class="b"></i><i></i><i class="b"></i>
                  </div>
                </div>
                <div class="lab">
                  Chatbot &amp; flow builder<small>Drop <code>chatbot.png</code> in assets/images · 1600 ×
                    1000</small>
                </div>
                <img src="<?php echo za_asset('images/chatbot.png'); ?>" alt="11za Chatbot &amp; flow builder" loading="lazy"
                  decoding="async" />
              </div>
            </div>
          </div>
          <div class="pillar flip">
            <div>
              <span class="tag"><i><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>
                  </svg></i>Analyse</span>
              <h3>See who replied, who followed up, and who bought.</h3>
              <p>
                Team performance, campaign results and response times in one
                dashboard.
              </p>
              <ul>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Agent response times and workload
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Broadcast delivered, read and replied
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Export reports for reviews
                </li>
              </ul>
            </div>
            <div class="frame">
              <div class="shot" data-shot="analytics">
                <div class="ph" aria-hidden="true">
                  <div class="sb">
                    <i></i><i></i><i></i><i></i><i></i><i></i>
                  </div>
                  <div class="ls">
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                    <div>
                      <b></b><span><i></i><i></i></span>
                    </div>
                  </div>
                  <div class="cv">
                    <i></i><i class="b"></i><i></i><i class="b"></i>
                  </div>
                </div>
                <div class="lab">
                  Analytics dashboard<small>Drop <code>analytics.png</code> in assets/images · 1600 ×
                    1000</small>
                </div>
                <img src="<?php echo za_asset('images/analytics.png'); ?>" alt="11za Analytics dashboard" loading="lazy" decoding="async" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="ai-band" id="ai-calls">
      <div class="container wrap ai-grid">
        <div>
          <span class="eyebrow">AI Calls <span class="new">NEW</span></span>
          <h2 style="margin-top: 14px">
            Every new lead gets a call.
            <span style="color: var(--green)">Even at 11 PM.</span>
          </h2>
          <p class="lede" style="margin-top: 16px">
            11za's AI voice agent calls new leads within seconds, asks your
            qualifying questions, books the visit or demo, and drops a summary
            into your shared inbox.
          </p>
          <div class="flow" id="flow">
            <div class="fl">
              <i><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M13 2L4 14h7l-1 8 9-12h-7z"></path>
                </svg></i>
              <div>
                <b>Lead comes in</b><span>From ads, forms, IndiaMART or your website</span>
              </div>
            </div>
            <div class="fl">
              <i><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path
                    d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.8 2z">
                  </path>
                </svg></i>
              <div>
                <b>AI calls in seconds</b><span>While interest is still high</span>
              </div>
            </div>
            <div class="fl">
              <i><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 4h14v16H5z"></path>
                  <path d="M9 9h6M9 13h6M9 17h3"></path>
                </svg></i>
              <div>
                <b>Qualifies with your questions</b><span>Budget, timeline, location, need</span>
              </div>
            </div>
            <div class="fl">
              <i><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                  <path d="M3 10h18M8 3v4M16 3v4"></path>
                </svg></i>
              <div>
                <b>Books the visit or demo</b><span>And sends the WhatsApp confirmation</span>
              </div>
            </div>
            <div class="fl">
              <i><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"></path>
                </svg></i>
              <div>
                <b>Summary lands in your inbox</b><span>Your team picks up from there</span>
              </div>
            </div>
          </div>
          <div style="margin-top: 28px">
            <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Get early access →</a>
          </div>
        </div>
        <div class="call ai-demo-card" aria-label="11za AI voice demo">
          <div class="ai-demo-header">
            <span class="live"><i></i> AI VOICE AGENT</span>
            <span class="demo-tag">LIVE DEMO</span>
          </div>

          <div class="agent-visual">
            <div class="agent-glow"></div>

            <img src="<?php echo za_asset('images/ai-voice-agent.png'); ?>" alt="11za AI Voice Agent" class="agent-image" />

            <span class="agent-status"> <i></i> Ready to talk </span>
          </div>

          <div class="agent-info">
            <h3>Meet your AI Voice Agent</h3>
            <p>Natural conversations. Instant lead qualification. 24/7.</p>
          </div>

          <div class="voice-player">
            <div class="voice-player-top">
              <span id="voiceStatus">Listen to AI demo</span>
              <span id="voiceTime">00:00</span>
            </div>

            <div class="wave" id="wave">
              <i></i><i></i><i></i><i></i><i></i> <i></i><i></i><i></i><i></i><i></i>
              <i></i><i></i><i></i><i></i><i></i> <i></i><i></i><i></i><i></i><i></i>
              <i></i><i></i><i></i><i></i><i></i>
            </div>

            <div class="voice-controls">
              <button class="btn btn-green" id="toggleCall">
                ▶ Play AI Voice
              </button>
            </div>
          </div>

          <div class="agent-features">
            <span>✓ Natural AI conversation</span>
            <span>✓ Lead qualification</span>
            <span>✓ Appointment booking</span>
            <span>✓ Call summary</span>
          </div>
        </div>
      </div>
    </section>
    <section id="industries">
      <div class="container wrap">
        <div class="head">
          <span class="eyebrow">Solutions</span>
          <h2>Built for <span class="hl">how your industry sells.</span></h2>
          <p class="lede">
            Ready-made flows, templates and automations for each business
            type. Pick yours.
          </p>
        </div>
        <div class="inds" id="inds">
          <a class="ind" href="#"><span class="ic"><svg width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"></path>
              </svg></span>
            <h3>Real estate</h3>
            <q>“Lead aaya raat 9 baje. Reply gaya subah 11 baje.”</q>
            <p>Instant brochures, site-visit booking, AI calls</p>
            <span class="go">See real solution →</span>
          </a><a class="ind" href="#"><span class="ic"><svg width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="20" r="1.5"></circle>
                <circle cx="17" cy="20" r="1.5"></circle>
                <path d="M3 4h2l2.4 11h10.2L20 8H6.2"></path>
              </svg></span>
            <h3>D2C &amp; e-commerce</h3>
            <q>“Cart bhara. Checkout nahi kiya.”</q>
            <p>Cart recovery, COD to prepaid, order updates</p>
            <span class="go">See d2c solution →</span>
          </a><a class="ind" href="#"><span class="ic"><svg width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M2 9l10-5 10 5-10 5z"></path>
                <path d="M6 11v5c3 2 9 2 12 0v-5"></path>
              </svg></span>
            <h3>Education &amp; coaching</h3>
            <q>“200+ enquiries. Counsellors sirf 3.”</q>
            <p>Fee answers, demo-class booking, parent broadcasts</p>
            <span class="go">See education solution →</span>
          </a><a class="ind" href="#"><span class="ic"><svg width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z"></path>
              </svg></span>
            <h3>Clinics &amp; hospitals</h3>
            <q>“Reception ka phone band hi nahi hota.”</q>
            <p>Appointment bot, reminders, reports on chat</p>
            <span class="go">See clinics solution →</span>
          </a><a class="ind" href="#"><span class="ic"><svg width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M3 21V10l6 4V10l6 4V6l6 3v12z"></path>
              </svg></span>
            <h3>Manufacturing &amp; B2B</h3>
            <q>“IndiaMART lead aaya. Reply gaya 2 din baad.”</q>
            <p>Instant catalogue, lead routing, dealer updates</p>
            <span class="go">See manufacturing solution →</span>
          </a><a class="ind" href="#"><span class="ic"><svg width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M2 16l20-8-6 12-3-5z"></path>
                <path d="M13 15l-4 3"></path>
              </svg></span>
            <h3>Travel &amp; tours</h3>
            <q>“Same itinerary PDF. Paanchvi baar bheja.”</q>
            <p>Itineraries, payment reminders, trip updates</p>
            <span class="go">See travel solution →</span>
          </a><a class="ind" href="#"><span class="ic"><svg width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M7 3v8a2 2 0 0 0 4 0V3M9 11v10M17 3c-2 2-3 5-3 8h3v10"></path>
              </svg></span>
            <h3>Restaurants &amp; cafés</h3>
            <q>“Friday raat. Phone baj raha hai.”</q>
            <p>Table booking, offers, review requests</p>
            <span class="go">See restaurants solution →</span>
          </a><a class="ind" href="#"><span class="ic"><svg width="22" height="22"
                viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M6 3h12l4 6-10 12L2 9z"></path>
                <path d="M2 9h20M12 21L8 9l4-6 4 6z"></path>
              </svg></span>
            <h3>Jewellery &amp; retail</h3>
            <q>“Photos ek-ek ko forward?”</q>
            <p>Catalogue broadcasts, gold-rate updates</p>
            <span class="go">See jewellery solution →</span>
          </a>
        </div>
      </div>
    </section>

    <section class="soft" id="shopify">
      <div class="container wrap">
        <div class="head">
          <span class="eyebrow">For Shopify & WooCommerce stores</span>
          <h2>
            Six messages that <span class="hl">sell while you sleep.</span>
          </h2>
        </div>
        <div class="auto" id="auto">
          <div class="au">
            <span class="s">STEP 1 · ORDER PLACED</span><b>Order confirmation</b>
            <p>With a View Order button</p>
          </div>
          <div class="au">
            <span class="s">STEP 2 · COD ORDER</span><b>COD confirmation</b>
            <p>Confirm before you ship</p>
          </div>
          <div class="au">
            <span class="s">STEP 3 · COD ORDER</span><b>COD to prepaid</b>
            <p>Coupon + checkout link</p>
          </div>
          <div class="au">
            <span class="s">STEP 4 · CHECKOUT LEFT</span><b>Cart recovery</b>
            <p>Coupon + link back to cart</p>
          </div>
          <div class="au">
            <span class="s">STEP 5 · SHIPPED</span><b>Delivery updates</b>
            <p>Tracking link on WhatsApp</p>
          </div>
          <div class="au">
            <span class="s">STEP 6 · DELIVERED</span><b>Feedback &amp; reviews</b>
            <p>Thank-you + review request</p>
          </div>
        </div>
      </div>
    </section>

    <section id="compare">
      <div class="container wrap">
        <div class="head center">
          <span class="eyebrow">Compare</span>
          <h2>Co-Existence vs Direct API</h2>
          <p class="lede">
            From managing chats on a single WhatsApp Business App to
            empowering your entire team with 11za.
          </p>
        </div>
        <div class="cmp">
          <table id="cmpT">
            <thead>
              <tr>
                <th scope="col">FEATURES</th>
                <th scope="col">CO-EXISTENCE</th>
                <th scope="col" class="us">11za (official API)</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>WhatsApp Access</td>
                <td>
                  <span class="x">Use WhatsApp Business App and API together</span>
                </td>
                <td class="us">
                  <span class="y"><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none"
                      stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true">
                      <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>Operates entirely through the 11za platform</span>
                </td>
              </tr>
              <tr>
                <td>Team Access</td>
                <td>
                  <span class="x">Continue using WhatsApp Business mobile app and
                    11za</span>
                </td>
                <td class="us">
                  <span class="y"><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none"
                      stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true">
                      <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>Dedicated 11za mobile app access</span>
                </td>
              </tr>
              <tr>
                <td>Messaging Speed</td>
                <td><span class="x">Up to 20 messages/second</span></td>
                <td class="us">
                  <span class="y"><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none"
                      stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true">
                      <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>Up to 80 messages/second, starting at 250 and gradually
                    increasing based on account health</span>
                </td>
              </tr>
              <tr>
                <td>Account Health</td>
                <td>
                  <span class="x">Frequent broadcasts may lead to temporary restrictions
                    for 24–48 hours</span>
                </td>
                <td class="us">
                  <span class="y"><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none"
                      stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true">
                      <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>Dedicated account health monitoring with Meta Red, Yellow
                    and Green indicators</span>
                </td>
              </tr>
              <tr>
                <td>Chat Management</td>
                <td>
                  <span class="x">Personal and API chats appear together in WhatsApp
                    Business App</span>
                </td>
                <td class="us">
                  <span class="y"><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none"
                      stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true">
                      <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>Centralized chat management with custom tags, labels, and
                    status tracking</span>
                </td>
              </tr>
              <tr>
                <td>Chat Assignment</td>
                <td>
                  <span class="x">Difficult to assign and manage chats among team
                    members</span>
                </td>
                <td class="us">
                  <span class="y"><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none"
                      stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true">
                      <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>Chat assignment and ownership available</span>
                </td>
              </tr>
              <tr>
                <td>User Management</td>
                <td><span class="x">Limited user role management</span></td>
                <td class="us">
                  <span class="y"><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none"
                      stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true">
                      <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>Multiple user roles and permissions</span>
                </td>
              </tr>
              <tr>
                <td>High-Volume Messaging</td>
                <td>
                  <span class="x">Difficult to manage high-volume customer inquiries</span>
                </td>
                <td class="us">
                  <span class="y"><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none"
                      stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true">
                      <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>Designed for high-volume conversations</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="soft" id="calculator">
      <div class="container wrap">
        <div class="head">
          <span class="eyebrow">Lost-lead calculator</span>
          <h2>
            What are slow replies
            <span style="color: var(--red)">costing you?</span>
          </h2>
          <p class="lede">
            Move the sliders to match your business. This is an estimate to
            start the conversation, not a promise.
          </p>
        </div>
        <div class="calc">
          <form class="inputs" id="calcForm" onsubmit="return false;">
            <div class="field">
              <label for="cLeads">WhatsApp enquiries per month
                <output id="oLeads">600</output></label><input type="range" id="cLeads" min="50" max="5000" step="50"
                value="600" />
            </div>
            <div class="field">
              <label for="cMiss">Replied late or not at all
                <output id="oMiss">35%</output></label><input type="range" id="cMiss" min="5" max="80" step="5"
                value="35" />
            </div>
            <div class="field">
              <label for="cConv">Enquiries that usually become customers
                <output id="oConv">8%</output></label><input type="range" id="cConv" min="1" max="30" step="1"
                value="8" />
            </div>
            <div class="field">
              <label for="cVal">Average sale value (₹)</label><input type="number" id="cVal" min="100" step="100"
                value="25000" inputmode="numeric" />
            </div>
          </form>
          <div class="result" aria-live="polite">
            <span class="eyebrow" style="color: var(--green)">Revenue at risk every month</span>
            <div class="big" id="rBig">₹4,20,000</div>
            <div class="mrow">
              <span>Enquiries waiting too long</span><b id="rLate">210</b>
            </div>
            <div class="mrow">
              <span>Customers you could be missing</span><b id="rCust">16.8</b>
            </div>
            <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener"
              style="justify-self: start; position: relative; z-index: 1">Show me how 11za fixes this →</a>
            <small>Estimate: enquiries × late share × conversion rate × sale
              value.</small>
          </div>
        </div>
      </div>
    </section>

    <section id="onboarding">
      <div class="container wrap">
        <div class="head">
          <span class="eyebrow">Getting started</span>
          <h2>
            Live on the official API <span class="hl">in about 3 days.</span>
          </h2>
          <p class="lede">
            Our team does the setup with you, from Meta approval to training
            your staff.
          </p>
        </div>
        <div class="steps" id="steps">
          <div class="step">
            <span class="d">DAY 1</span>
            <h3>Kick-off &amp; Meta approval</h3>
            <p>
              We set up your WhatsApp Business API account and connect your
              number.
            </p>
          </div>
          <div class="step">
            <span class="d">DAY 2</span>
            <h3>Team &amp; tools</h3>
            <p>
              Add team members with roles, connect Shopify or your CRM, import
              customers.
            </p>
          </div>
          <div class="step">
            <span class="d">DAY 3</span>
            <h3>Training &amp; go live</h3>
            <p>
              4-hour team training, first chatbot and broadcast templates go
              live.
            </p>
          </div>
          <div class="step">
            <span class="d">ONGOING</span>
            <h3>Dedicated support</h3>
            <p>
              On-call support group and help with your blue-tick application.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="soft" id="stories">
      <div class="container wrap">
        <div class="head">
          <span class="eyebrow">Case studies</span>
          <h2>How businesses use 11za.</h2>
        </div>
        <div class="stories" id="storyList">
          <?php
          $za_cases = new WP_Query( array(
            'post_type'      => 'tutorial',
            'posts_per_page' => 3,
            'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
            'no_found_rows'  => true,
            'tax_query'      => array( array( 'taxonomy' => 'tutorial_category', 'field' => 'slug', 'terms' => 'case-study' ) ),
          ) );
          while ( $za_cases->have_posts() ) : $za_cases->the_post();
            $vid      = function_exists( 'get_field' ) ? get_field( 'youtube_video_id' ) : get_post_meta( get_the_ID(), 'youtube_video_id', true );
            $link     = $vid ? 'https://youtu.be/' . rawurlencode( trim( $vid ) ) : get_permalink();
            $industry = get_post_meta( get_the_ID(), 'industry', true );
          ?>
          <a class="story" href="<?php echo esc_url( $link ); ?>"<?php echo $vid ? ' target="_blank" rel="noopener"' : ''; ?>>
            <div class="th">
              <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'alt' => get_the_title() . ' case study', 'loading' => 'lazy', 'decoding' => 'async' ) ); } ?>
              <?php if ( $vid ) : ?>
              <span class="play"><svg width="22" height="22" viewBox="0 0 24 24" fill="#0D163F" stroke="#0D163F"
                  stroke-width="0" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M8 5v14l11-7z" />
                </svg></span>
              <?php endif; ?>
            </div>
            <div class="bd">
              <?php if ( $industry ) : ?><span><?php echo esc_html( $industry ); ?></span><?php endif; ?>
              <h3><?php the_title(); ?></h3>
              <p><?php echo esc_html( get_the_excerpt() ); ?></p>
            </div>
          </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
    </section>

    <section id="pricing">
      <div class="container wrap">
        <div class="head center">
          <span class="eyebrow">Pricing</span>
          <h2>Simple plans. <span class="hl">No surprises.</span></h2>
          <p class="lede">
            Every plan includes the full 11za platform. Meta's WhatsApp
            conversation charges are billed separately, at cost.
          </p>
        </div>
        <div class="plans" id="plans">
          <div class="plan">
            <div>
              <h3>Half Yearly</h3>
              <div class="dur">6 months</div>
            </div>
            <div class="price"><b>₹10,000</b><span>+ GST</span></div>
            <a class="btn btn-navy" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Get started</a>
          </div>
          <div class="plan best">
            <span class="tagp">MOST POPULAR</span>
            <div>
              <h3>Yearly</h3>
              <div class="dur">12 months</div>
            </div>
            <div class="price"><b>₹15,000</b><span>+ GST</span></div>
            <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Get started</a>
          </div>
          <div class="plan">
            <div>
              <h3>Custom</h3>
              <div class="dur">Built around your workflow</div>
            </div>
            <div class="price"><b>₹50,000</b><span>+ GST</span></div>
            <a class="btn btn-navy" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Talk to sales</a>
          </div>
        </div>
        <div class="incl" id="incl">
          <h3>Included in every plan</h3>
          <ul>
            <li>
              <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12.5l4.5 4.5L19 7.5"></path>
              </svg>Realtime chat &amp; shared inbox
            </li>
            <li>
              <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12.5l4.5 4.5L19 7.5"></path>
              </svg>Teams, roles &amp; permissions
            </li>
            <li>
              <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12.5l4.5 4.5L19 7.5"></path>
              </svg>Bulk broadcast messages
            </li>
            <li>
              <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12.5l4.5 4.5L19 7.5"></path>
              </svg>Auto-assign conversations
            </li>
            <li>
              <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12.5l4.5 4.5L19 7.5"></path>
              </svg>Chatbots &amp; auto-replies
            </li>
            <li>
              <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12.5l4.5 4.5L19 7.5"></path>
              </svg>Rich media &amp; files manager
            </li>
            <li>
              <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12.5l4.5 4.5L19 7.5"></path>
              </svg>Interactive button messages
            </li>
          </ul>
        </div>
        <div class="addons">
          <span>Extra team member <b>₹2,000</b> + GST / year</span><span>Team training (4 hrs) <b>₹2,500</b> +
            GST</span><span>Conversation charges <b>as per Meta</b></span>
        </div>
        <p class="fine">
          Prices in INR, plus GST. Confirm current pricing with the 11za team.
        </p>
      </div>
    </section>

    <section class="soft" id="message-cost">
      <div class="container wrap">
        <div class="head">
          <span class="eyebrow">Message cost calculator</span>
          <h2>
            How much will your <span class="hl">WhatsApp campaign cost?</span>
          </h2>
          <p class="lede">
            Enter how many people you want to message and pick the message
            type. The cost updates as you type.
          </p>
        </div>
        <div class="mc">
          <form class="inputs" id="mcForm" onsubmit="return false;">
            <div class="field">
              <label for="mcPeople">Number of people to send to</label>
              <input type="number" id="mcPeople" min="0" step="1" value="5000" inputmode="numeric"
                aria-describedby="mcPeopleHint" />
              <div class="qk" id="mcQuick" aria-label="Quick picks">
                <button type="button" data-v="1000">1,000</button><button type="button" data-v="5000"
                  aria-pressed="true">
                  5,000</button><button type="button" data-v="10000">10,000</button><button type="button"
                  data-v="50000">50,000</button><button type="button" data-v="100000">1 lakh</button>
              </div>
              <span id="mcPeopleHint" class="sr" style="
                    position: absolute;
                    width: 1px;
                    height: 1px;
                    overflow: hidden;
                    clip: rect(0 0 0 0);
                  ">Whole numbers only</span>
            </div>
            <fieldset class="cats">
              <legend>Message category</legend>
              <div class="cat">
                <input type="radio" name="mcCat" id="mcMkt" value="marketing" checked /><label for="mcMkt"><b>Marketing
                    <span>₹1.00</span></b><small>Offers, festival sales, new launches, cart
                    reminders</small></label>
              </div>
              <div class="cat">
                <input type="radio" name="mcCat" id="mcUtil" value="utility" /><label for="mcUtil"><b>Utility
                    <span>₹0.15</span></b><small>Order updates, payment reminders, appointment
                    confirmations</small></label>
              </div>
            </fieldset>
            <div class="field">
              <label for="mcTimes">Messages per person per month</label>
              <div class="stepper">
                <button type="button" id="mcMinus" aria-label="One less message">
                  −</button><input type="number" id="mcTimes" min="1" max="60" step="1" value="1" inputmode="numeric"
                  readonly /><button type="button" id="mcPlus" aria-label="One more message">
                  +
                </button>
              </div>
            </div>
          </form>
          <div class="mres" aria-live="polite">
            <span class="eyebrow" style="color: var(--green); position: relative; z-index: 1">Estimated cost per
              month</span>
            <div class="big" id="mcTotal">₹5,000</div>
            <div class="sub" id="mcLine">
              5,000 people × 1 marketing message × ₹1.00
            </div>
            <div class="mrow">
              <span>Total messages</span><b id="mcMsgs">5,000</b>
            </div>
            <div class="mrow">
              <span>Cost per message</span><b id="mcRate">₹1.00</b>
            </div>
            <div class="mrow">
              <span>Yearly at this pace</span><b id="mcYear">₹60,000</b>
            </div>
            <div class="alt" id="mcAlt">
              The same send as Utility messages would cost ₹750.
            </div>
            <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener"
              style="justify-self: start; position: relative; z-index: 1">Plan my campaign with 11za →</a>
            <small>Estimate only, GST extra. Message charges are separate from
              your 11za plan. Rates: Marketing ₹1.00 and Utility ₹0.15 per
              message.</small>
          </div>
        </div>
      </div>
    </section>

    <div class="proof" style="border-top: 1px solid var(--line)">
      <div class="container wrap">
        <p class="k">
          Integrate with your favorite tools, 50+ integrations available
        </p>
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
          <img src="<?php echo za_asset('images/integrations/shiprocket.png'); ?>" alt="Shiprocket" />
        </div>
        <div class="integ-card" style="left: 8.5%; top: 39.42%">
          <img src="<?php echo za_asset('images/integrations/ic_tallyprime.png'); ?>" alt="TallyPrime" />
        </div>
        <div class="integ-card" style="left: 8.5%; top: 72.12%">
          <img src="<?php echo za_asset('images/integrations/calendly.png'); ?>" alt="Calendly" />
        </div>

        <!-- top + bottom -->
        <div class="integ-card" style="left: 44.5%; top: 0.96%">
          <img src="<?php echo za_asset('images/integrations/ic_woocommerc.png'); ?>" alt="WooCommerce" />
        </div>
        <div class="integ-card" style="left: 44.5%; top: 77.88%">
          <img src="<?php echo za_asset('images/integrations/razorpay.png'); ?>" alt="Razorpay" />
        </div>

        <!-- centre: 11za (round) -->
        <div class="integ-card hub"><span data-logo></span></div>

        <!-- right: 3 cards -->
        <div class="integ-card" style="left: 80.5%; top: 6.73%">
          <img src="<?php echo za_asset('images/integrations/pabbly.png'); ?>" alt="Pabbly" />
        </div>
        <div class="integ-card" style="left: 80.5%; top: 39.42%">
          <img src="<?php echo za_asset('images/integrations/shopify.png'); ?>" alt="Shopify" />
        </div>
        <div class="integ-card" style="left: 80.5%; top: 72.12%">
          <img src="<?php echo za_asset('images/integrations/google-sheet.png'); ?>" alt="Google Sheets" />
        </div>
      </div>
    </div>

    <section id="faq">
      <div class="container wrap">
        <div class="head center">
          <span class="eyebrow">FAQ</span>
          <h2>Questions, answered.</h2>
        </div>
        <div class="faq" id="faqList">
          <details>
            <summary>What is the WhatsApp Business API?</summary>
            <p>
              Meta's official WhatsApp for businesses. Unlike the free
              WhatsApp Business app, many team members can use one number, you
              can send broadcasts at scale, run chatbots and connect your
              other software.
            </p>
          </details>
          <details>
            <summary>Can I keep my current business number?</summary>
            <p>
              Yes, in most cases. The number moves to the API, so it can no
              longer be used in the regular WhatsApp app. Our team walks you
              through the switch.
            </p>
          </details>
          <details>
            <summary>What are WhatsApp conversation charges?</summary>
            <p>
              Meta charges per conversation, split into business-initiated and
              user-initiated conversations. These are separate from the 11za
              plan and billed as per Meta's rates.
            </p>
          </details>
          <details>
            <summary>How long does setup take?</summary>
            <p>
              Usually about 3 days: Meta approval, team setup and a 4-hour
              training session.
            </p>
          </details>
          <details>
            <summary>Is there a mobile app?</summary>
            <p>
              Yes. The 11za app is available on Android and iPhone, so your
              team can reply on the go.
            </p>
          </details>
          <details>
            <summary>What are AI Calls?</summary>
            <p>
              A new 11za feature: an AI voice agent that calls new leads
              within seconds, asks your qualifying questions, books visits or
              demos and logs a summary in your inbox.
            </p>
          </details>
        </div>
      </div>
    </section>

    <div class="container wrap">
      <div class="final">
        <div style="position: relative; z-index: 1">
          <h2>Put your whole business on <em>1 WhatsApp number.</em></h2>
          <p>
            See 11za with your own use case in a 1-on-1 demo. Manage chats on
            the go with the 11za app for Android and iPhone.
          </p>
          <div class="contact">
            <span>Call or WhatsApp <b>+91 97266 54060</b> · Email
              <b>hello@11za.com</b></span><span>Mon – Sat · 10 am – 7 pm</span>
          </div>
          <div class="acts">
            <a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo" target="_blank" rel="noopener">Book a 1-on-1 demo →</a><a
              class="btn btn-line" href="https://wa.me/919726654060">Chat on WhatsApp</a>
          </div>
        </div>
        <div class="phone" id="phoneShot">
          <div class="shot" data-shot="mobile-app">
            <img src="<?php echo za_asset('images/mobile-app.png'); ?>" alt="11za mobile app" loading="lazy" decoding="async" />
          </div>
        </div>
      </div>
    </div>
  </main>
<?php get_footer(); ?>
