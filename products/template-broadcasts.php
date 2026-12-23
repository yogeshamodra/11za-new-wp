
  <?php
/**
 * Template Name: broadcasts-product
 */
get_header();
?>
  <main>
    <section class="pr-hero">
      <div class="container wrap">
        <nav class="pr-crumbs" aria-label="Breadcrumb">
          <span>Product</span><span aria-hidden="true">/</span>Broadcast campaigns
        </nav>
        <div class="pr-hero-grid">
          <div class="pr-hero-copy">
            <span class="eyebrow">Broadcast campaigns</span>
            <h1>
              Send offers to <span class="hl">every customer</span> on
              WhatsApp.
            </h1>
            <p class="lede">
              Send approved templates to thousands of customers, and see who
              received, read and replied.
            </p>
            <div class="hero-ctas">
              <a class="btn btn-green" href="https://cal.com/11za-demo/30min">Book a demo →</a>
              <a class="btn btn-line" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See pricing</a>
            </div>
          </div>
          <div class="pshot campaign-img">
            <img src="<?php echo za_asset( 'images/products/11za-hero-desktop-mobile-campaign.png' ); ?>"
              alt="11za broadcast campaign builder on desktop and the WhatsApp message on mobile" width="2200"
              height="1600" fetchpriority="high" />
          </div>
        </div>
      </div>
    </section>

    <section class="pr-sec">
      <div class="container wrap">
        <div class="head center">
          <span class="eyebrow">What changes</span>
          <h2>What changes for your team</h2>
        </div>
        <div class="pr-cards">
          <article class="pr-card">
            <span class="n">1</span>
            <h3>Reach customers where they reply</h3>
            <p>
              Offers, launches and reminders arrive on WhatsApp, the app your
              customers already check.
            </p>
          </article>
          <article class="pr-card">
            <span class="n">2</span>
            <h3>Know what happened</h3>
            <p>
              See delivered, read and replied for every campaign, not just
              'sent'.
            </p>
          </article>
          <article class="pr-card">
            <span class="n">3</span>
            <h3>Send at scale, safely</h3>
            <p>
              Direct API sending is built for volume, up to 80 messages a
              second, starting at 250 and growing with account health.
            </p>
          </article>
        </div>
      </div>
    </section>

    <section class="pr-sec pr-soft">
      <div class="container wrap">
        <div class="pr-rows wide-media">
          <div class="pr-row">
            <div class="pr-text">
              <span class="pr-tag">Bulk broadcast</span>
              <h3>Send approved templates to thousands</h3>
              <p>
                Build a campaign, pick your audience and send an approved
                template to everyone at once.
              </p>
              <ul>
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
                  </svg>Approved message templates
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Rich media and interactive buttons
                </li>
              </ul>
            </div>
            <div class="pshot campaign-img">
              <img src="<?php echo za_asset( 'images/products/11za-campaign-builder-desktop-mobile.png' ); ?>"
                alt="11za bulk broadcast campaign builder on desktop and mobile" width="2200" height="1600"
                loading="lazy" />
            </div>
          </div>
          <div class="pr-row flip">
            <div class="pr-text">
              <span class="pr-tag">Reports</span>
              <h3>Delivered, read, replied</h3>
              <p>
                Every campaign gets a report so your team can follow up with
                the people who replied.
              </p>
              <ul>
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
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Hand replies straight to the shared inbox
                </li>
              </ul>
            </div>
            <div class="pshot campaign-img">
              <img src="<?php echo za_asset( 'images/analytics.png' ); ?>" alt="Campaign report" loading="lazy"
                onerror="this.parentNode.classList.add('missing')" /><span class="pshot-ph">Screenshot needed:
                analytics.png</span>
            </div>
          </div>
          <div class="pr-row">
            <div class="pr-text">
              <span class="pr-tag">Costs</span>
              <h3>Know the cost before you send</h3>
              <p>
                Message charges depend on the category (marketing or utility)
                and your volume. Use the calculator on the pricing page to
                estimate a campaign.
              </p>
              <ul>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Marketing: offers, festival sales, launches, cart reminders
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Utility: order updates, payment reminders, confirmations
                </li>
                <li>
                  <svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Estimate your campaign on the pricing page
                </li>
              </ul>
            </div>
            <div class="pshot campaign-img">
              <img src="<?php echo za_asset( 'images/chatbot.png' ); ?>" alt="Message cost estimate" loading="lazy"
                onerror="this.parentNode.classList.add('missing')" /><span class="pshot-ph">Screenshot needed:
                chatbot.png</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pr-sec">
      <div class="container wrap">
        <div class="head center">
          <span class="eyebrow">Use cases</span>
          <h2>How businesses use it</h2>
        </div>
        <div class="pr-uc" data-tabs>
          <div class="pr-tabs" role="tablist" aria-label="Industry">
            <button type="button" role="tab" id="uc-t0" aria-controls="uc-p0" aria-selected="true" tabindex="0">
              D2C &amp; e-commerce</button><button type="button" role="tab" id="uc-t1" aria-controls="uc-p1"
              aria-selected="false" tabindex="-1">
              Education &amp; coaching</button><button type="button" role="tab" id="uc-t2" aria-controls="uc-p2"
              aria-selected="false" tabindex="-1">
              Jewellery &amp; retail</button><button type="button" role="tab" id="uc-t3" aria-controls="uc-p3"
              aria-selected="false" tabindex="-1">
              Clinics &amp; hospitals
            </button>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p0" aria-labelledby="uc-t0">
            <div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="20" r="1.5" />
                <circle cx="17" cy="20" r="1.5" />
                <path d="M3 4h2l2.4 11h10.2L20 8H6.2" />
              </svg><span class="lb">D2C &amp; e-commerce</span><div class="uc-mock"><div class="uc-hd"><span class="uc-av"><svg class="uc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="20" r="1.5" />
                <circle cx="17" cy="20" r="1.5" />
                <path d="M3 4h2l2.4 11h10.2L20 8H6.2" />
              </svg></span><b>Velqora Essentials</b><svg class="uc-tk" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div><div class="uc-body"><div class="uc-card"><div class="uc-ban"><small>New collection</small><strong>LIVE</strong></div><p>Hi Neha,<br><br>Our <b>Festive Collection</b> is here. Enjoy <b>20% off</b> this week.</p><em>Velqora Essentials</em></div><span class="uc-btn">Shop now</span><span class="uc-btn">Stop promotions</span></div></div></div>
            <div class="pr-uc-body">
              <h3>Sales and launches</h3>
              <p>
                Announce a sale or a new collection to your customer list in
                one campaign.
              </p>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p1" aria-labelledby="uc-t1" hidden>
            <div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 9l10-5 10 5-10 5z" />
                <path d="M6 11v5c3 2 9 2 12 0v-5" />
              </svg><span class="lb">Education &amp; coaching</span><div class="uc-mock"><div class="uc-hd"><span class="uc-av"><svg class="uc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 9l10-5 10 5-10 5z" />
                <path d="M6 11v5c3 2 9 2 12 0v-5" />
              </svg></span><b>Zenvora Learning Academy</b><svg class="uc-tk" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div><div class="uc-body"><div class="uc-card"><div class="uc-ban"><small>Fee reminder</small><strong>DUE</strong></div><p>Dear parent,<br><br>The <b>second term fee</b> for Aman is due on <b>10th</b>.</p><em>Zenvora Learning Academy</em></div><span class="uc-btn">Pay fees</span><span class="uc-btn">Contact office</span></div></div></div>
            <div class="pr-uc-body">
              <h3>Batch and fee reminders</h3>
              <p>
                Send admission updates and fee reminders to parents and
                students.
              </p>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p2" aria-labelledby="uc-t2" hidden>
            <div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 3h12l4 6-10 12L2 9z" />
                <path d="M2 9h20M12 21L8 9l4-6 4 6z" />
              </svg><span class="lb">Jewellery &amp; retail</span><div class="uc-mock"><div class="uc-hd"><span class="uc-av"><svg class="uc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 3h12l4 6-10 12L2 9z" />
                <path d="M2 9h20M12 21L8 9l4-6 4 6z" />
              </svg></span><b>Gold &amp; Co Jewellers</b><svg class="uc-tk" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div><div class="uc-body"><div class="uc-card"><div class="uc-ban"><small>Festive</small><strong>OFFERS</strong></div><p>Hi Meera,<br><br>Our new <b>Diwali catalogue</b> is ready. Making charges <b>waived</b> on selected designs.</p><em>Gold &amp; Co Jewellers</em></div><span class="uc-btn">View catalogue</span><span class="uc-btn">Book a visit</span></div></div></div>
            <div class="pr-uc-body">
              <h3>Catalogue broadcasts</h3>
              <p>
                Share new catalogues and festival offers with past customers.
              </p>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p3" aria-labelledby="uc-t3" hidden>
            <div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z" />
              </svg><span class="lb">Clinics &amp; hospitals</span><div class="uc-mock"><div class="uc-hd"><span class="uc-av"><svg class="uc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z" />
              </svg></span><b>Avenqor Hospital</b><svg class="uc-tk" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div><div class="uc-body"><div class="uc-card"><div class="uc-ban"><small>Appointment</small><strong>CONFIRMED</strong></div><p>Hi Riya,<br><br>Your appointment with <b>Dr. Shah</b> is on <b>Friday, 5:00 pm</b>.</p><em>Avenqor Hospital</em></div><span class="uc-btn">Confirm</span><span class="uc-btn">Reschedule</span></div></div></div>
            <div class="pr-uc-body">
              <h3>Appointment confirmations</h3>
              <p>
                Send confirmations and follow-up reminders as utility
                messages.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pr-sec">
      <div class="container wrap">
        <div class="head center">
          <span class="eyebrow">FAQ</span>
          <h2>Questions, answered.</h2>
        </div>
        <div class="faq">
          <details>
            <summary>Why do broadcasts need approved templates?</summary>
            <p>
              WhatsApp requires a Meta-approved template for any message your
              business starts. Once a template is approved, you can send it to
              your customer list.
            </p>
          </details>
          <details>
            <summary>How many messages can I send per second?</summary>
            <p>
              Up to 80 messages a second. Your account starts at 250 and the
              limit rises gradually depending on your account's health.
            </p>
          </details>
          <details>
            <summary>Who pays for WhatsApp message charges?</summary>
            <p>
              Meta bills WhatsApp conversation charges separately from your
              11za plan, at Meta's rates. The pricing page lists our plans and
              gives an estimate of campaign cost.
            </p>
          </details>
          <details>
            <summary>Will my number get blocked if I send bulk broadcasts?</summary>
            <p>
             Not by itself. Meta lowers your messaging limit if many people block or report you, so message only opted-in customers. 11za shows your account health.
            </p>
          </details>
          <details>
            <summary>Can I send WhatsApp broadcasts to customers who haven't saved my number?</summary>
            <p>
             Yes. With the WhatsApp Business API, you can message any opted-in customer, even if they haven't saved your number.
            </p>
          </details>
        </div>
      </div>
    </section>

    <section class="pr-sec pr-cta">
      <div class="container wrap">
        <div class="final">
          <div style="position: relative; z-index: 1">
            <h2>See Broadcast campaigns <em>on your own use case.</em></h2>
            <p>
              Book a 1-on-1 demo and we will show it with your business in
              mind.
            </p>
            <div class="hero-ctas" style="justify-content: center">
              <a class="btn btn-green" href="https://cal.com/11za-demo/30min">Book a 1-on-1 demo →</a>
              <a class="btn btn-line" href="https://wa.me/919726654060">Chat on WhatsApp</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php get_footer(); ?>