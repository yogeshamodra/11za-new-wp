<?php
/**
 * Template Name: analytics-product
 */
get_header();
?>

  <main>

    <section class="pr-hero">
      <div class="container wrap">
        <nav class="pr-crumbs" aria-label="Breadcrumb"><span>Product</span><span
            aria-hidden="true">/</span>Analytics &amp; reports</nav>
        <div class="pr-hero-grid">
          <div class="pr-hero-copy">
            <span class="eyebrow">Analytics &amp; reports</span>
            <h1>See who replied, who followed up, <span class="hl">and who bought.</span></h1>
            <p class="lede">Team performance, campaign results and response times in one dashboard.</p>
            <div class="hero-ctas">
              <a class="btn btn-green" href="https://cal.com/11za-demo/30min">Book a demo →</a>
              <a class="btn btn-line" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See pricing</a>
            </div>
          </div>
          <div class="pshot"><video src="<?php echo za_asset( 'video/analitics.mp4' ); ?>" autoplay muted loop playsinline
              preload="metadata" aria-label="11za analytics dashboard"></video></div>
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
            <h3>Know your response times</h3>
            <p>See how quickly each team member replies and how much work each has.</p>
          </article>
          <article class="pr-card"><span class="n">2</span>
            <h3>See campaign results</h3>
            <p>Delivered, read and replied for every broadcast.</p>
          </article>
          <article class="pr-card"><span class="n">3</span>
            <h3>Share reports</h3>
            <p>Export reports for reviews with your team or management.</p>
          </article>
        </div>
      </div>
    </section>



    <section class="pr-sec pr-soft">
      <div class="container wrap">
        <div class="pr-rows wide-media">
          <div class="pr-row">
            <div class="pr-text">
              <span class="pr-tag">Team</span>
              <h3>Team member response times and workload</h3>
              <p>Spot who is overloaded and where replies are slow.</p>
              <ul>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Team member response times and workload</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Chat assignment and ownership</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Team performance in one dashboard</li>
              </ul>
            </div>
            <div class="pshot campaign-img"><img src="<?php echo za_asset( 'images/analytics.png' ); ?>" alt="Analytics dashboard" loading="lazy"
                onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed:
                analytics.png</span></div>
          </div>
          <div class="pr-row flip">
            <div class="pr-text">
              <span class="pr-tag">Campaigns</span>
              <h3>Broadcast delivered, read and replied</h3>
              <p>Understand which campaigns work, and follow up with the people who replied.</p>
              <ul>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Delivered, read and replied</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Campaign results</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Follow up from the shared inbox</li>
              </ul>
            </div>
            <div class="pshot campaign-img"><video src="<?php echo za_asset( 'video/broadcast.mp4' ); ?>" autoplay muted loop playsinline
                preload="metadata" aria-label="Campaign report"></video></div>
          </div>
          <div class="pr-row">
            <div class="pr-text">
              <span class="pr-tag">Exports</span>
              <h3>Reports ready for reviews</h3>
              <p>Export your data when you need it for a review meeting.</p>
              <ul>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Export reports for reviews</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>Account health indicators (Red, Yellow, Green)</li>
                <li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72"
                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12.5l4.5 4.5L19 7.5"></path>
                  </svg>One place for the numbers</li>
              </ul>
            </div>
            <div class="pshot campaign-img"><img src="<?php echo za_asset( 'images/products/11za-analytics-usecase-clinics-hospitals.png' ); ?>" alt="Appointment report with reminders sent, confirmed, no-shows and pending replies" loading="lazy"
                onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed:
                team-roles.png</span></div>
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
              tabindex="-1">Education &amp; coaching</button><button type="button" role="tab" id="uc-t3"
              aria-controls="uc-p3" aria-selected="false" tabindex="-1">Clinics &amp; hospitals</button></div>
          <div class="pr-panel" role="tabpanel" id="uc-p0" aria-labelledby="uc-t0">
            <div class="pr-uc-img an-wrap">
              <div class="an-view" role="img" aria-label="Sample analytics: Lead response time">
                <div class="an-h"><b>Lead response time</b><span>Last 7 days</span></div>
                <div class="an-k">
                  <div><b>1m 12s</b><span>Avg first reply</span></div>
                  <div><b>94%</b><span>Answered</span></div>
                  <div><b>18</b><span>Missed</span></div>
                </div>
                <div class="an-bars">
                  <div class="an-r"><span>
                      < 1 min</span>
                        <div class="an-b"><i style="width:72%"></i></div><b>118</b></div>
                  <div class="an-r"><span>1–5 min</span>
                    <div class="an-b"><i style="width:48%"></i></div><b>64</b>
                  </div>
                  <div class="an-r"><span>5–30 min</span>
                    <div class="an-b"><i style="width:20%"></i></div><b>27</b>
                  </div>
                  <div class="an-r"><span>> 30 min</span>
                    <div class="an-b"><i style="width:8%" class="warn"></i></div><b>18</b>
                  </div>
                </div><small>Sample data for illustration</small>
              </div>
            </div>
            <div class="pr-uc-body">
              <h3>Lead follow-up</h3>
              <p>See which leads were answered fast and which were missed.</p>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p1" aria-labelledby="uc-t1" hidden>
            <div class="pr-uc-img an-wrap">
              <div class="an-view" role="img" aria-label="Sample analytics: Campaign results">
                <div class="an-h"><b>Campaign results</b><span>Last 3 broadcasts</span></div>
                <div class="an-k">
                  <div><b>96%</b><span>Delivered</span></div>
                  <div><b>71%</b><span>Read</span></div>
                  <div><b>18%</b><span>Replied</span></div>
                </div>
                <div class="an-bars">
                  <div class="an-r"><span>Festive sale</span>
                    <div class="an-b"><i style="width:92%"></i></div><b>94% read</b>
                  </div>
                  <div class="an-r"><span>New arrivals</span>
                    <div class="an-b"><i style="width:78%"></i></div><b>76% read</b>
                  </div>
                  <div class="an-r"><span>Cart reminder</span>
                    <div class="an-b"><i style="width:64%"></i></div><b>62% read</b>
                  </div>
                </div><small>Sample data for illustration</small>
              </div>
            </div>
            <div class="pr-uc-body">
              <h3>Campaign results</h3>
              <p>Compare broadcast results across campaigns.</p>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p2" aria-labelledby="uc-t2" hidden>
            <div class="pr-uc-img an-wrap">
              <div class="an-view" role="img" aria-label="Sample analytics: Counsellor workload">
                <div class="an-h"><b>Counsellor workload</b><span>Open enquiries today</span></div>
                <div class="an-k">
                  <div><b>86</b><span>Open chats</span></div>
                  <div><b>5</b><span>Counsellors</span></div>
                  <div><b>17</b><span>Avg each</span></div>
                </div>
                <div class="an-bars">
                  <div class="an-r"><span>Anita</span>
                    <div class="an-b"><i style="width:70%"></i></div><b>21</b>
                  </div>
                  <div class="an-r"><span>Rohit</span>
                    <div class="an-b"><i style="width:58%"></i></div><b>17</b>
                  </div>
                  <div class="an-r"><span>Meera</span>
                    <div class="an-b"><i style="width:52%"></i></div><b>15</b>
                  </div>
                  <div class="an-r"><span>Karan</span>
                    <div class="an-b"><i style="width:40%"></i></div><b>12</b>
                  </div>
                  <div class="an-r"><span>Sana</span>
                    <div class="an-b"><i style="width:74%" class="warn"></i></div><b>21</b>
                  </div>
                </div><small>Sample data for illustration</small>
              </div>
            </div>
            <div class="pr-uc-body">
              <h3>Counsellor workload</h3>
              <p>Balance enquiries across your counsellors.</p>
            </div>
          </div>
          <div class="pr-panel" role="tabpanel" id="uc-p3" aria-labelledby="uc-t3" hidden>
            <div class="pr-uc-img an-wrap">
              <div class="an-view" role="img" aria-label="Sample analytics: Reply times by hour">
                <div class="an-h"><b>Reply times by hour</b><span>Front desk, today</span></div>
                <div class="an-k">
                  <div><b>48s</b><span>Avg first reply</span></div>
                  <div><b>132</b><span>Chats handled</span></div>
                  <div><b>3</b><span>Waiting >5 min</span></div>
                </div>
                <div class="an-bars">
                  <div class="an-r"><span>9–11 AM</span>
                    <div class="an-b"><i style="width:35%"></i></div><b>38s</b>
                  </div>
                  <div class="an-r"><span>11–1 PM</span>
                    <div class="an-b"><i style="width:70%" class="warn"></i></div><b>1m 04s</b>
                  </div>
                  <div class="an-r"><span>1–3 PM</span>
                    <div class="an-b"><i style="width:45%"></i></div><b>44s</b>
                  </div>
                  <div class="an-r"><span>3–5 PM</span>
                    <div class="an-b"><i style="width:30%"></i></div><b>31s</b>
                  </div>
                </div><small>Sample data for illustration</small>
              </div>
            </div>
            <div class="pr-uc-body">
              <h3>Response times</h3>
              <p>Keep reply times short at the front desk.</p>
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
            <summary>What can I track in 11za Analytics?</summary>
            <p>Team member response times, reply-pending chats, unresponsive customers, undelivered
messages and broadcast results, filtered by team member and date.</p>
          </details>
          <details>
            <summary>Can I export reports?</summary>
            <p>Yes. Click any metric card to export the customer list behind that number.</p>
          </details>
          <details>
            <summary>How do I find chats that are waiting too long for a reply?</summary>
            <p>Check the Reply Pending card, filter by team member, then follow up or reassign in one click.
            </p>
          </details>
        </div>
      </div>
    </section>

    <section class="pr-sec pr-cta">
      <div class="container wrap">
        <div class="final">
          <div style="position:relative;z-index:1">
            <h2>See Analytics &amp; reports <em>on your own use case.</em></h2>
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