<?php
/**
 * Template Name: Pricing
 */
get_header();
?>
<main>

<!-- 1. Hero -->
<section class="pricing-hero">
  <div class="container wrap">
    <span class="eyebrow">Pricing</span>
    <h1>Simple plans. <span class="hl">No surprises.</span></h1>
    <p class="lede">Every plan includes the full 11za platform. Meta's WhatsApp conversation charges are billed separately, at cost. Prices are in INR, plus GST.</p>
  </div>
</section>

<!-- 2. Plans -->
<section class="pricing-plans" id="plans-section">
  <div class="container wrap">
    <div class="plans" id="plans">

      <div class="plan">
        <div>
          <h3>Half Yearly</h3>
          <div class="dur">6 months</div>
        </div>
        <div class="price"><b>₹10,000</b><span>+ GST</span></div>
        <p class="eq">About ₹1,667 per month</p>
        <a class="btn btn-navy" href="<?php echo esc_url( add_query_arg( 'plan', 'halfyearly', home_url( '/signup-form/' ) ) ); ?>">Get started</a>
        <a class="plan-alt" href="https://cal.com/11za-demo/30min" target="_blank" rel="noopener">or book a demo</a>
      </div>

      <div class="plan best">
        <span class="tagp">MOST POPULAR</span>
        <div>
          <h3>Yearly</h3>
          <div class="dur">12 months</div>
        </div>
        <div class="price"><b>₹15,000</b><span>+ GST</span></div>
        <p class="eq">About ₹1,250 per month <span class="save">Save ₹5,000 vs two half-yearly plans</span></p>
        <a class="btn btn-green" href="<?php echo esc_url( add_query_arg( 'plan', 'yearly', home_url( '/signup-form/' ) ) ); ?>">Get started</a>
        <a class="plan-alt" href="https://cal.com/11za-demo/30min" target="_blank" rel="noopener">or book a demo</a>
      </div>

      <div class="plan">
        <div>
          <h3>Custom</h3>
          <div class="dur">Built around your workflow</div>
        </div>
        <div class="price"><b>₹50,000</b><span>+ GST</span></div>
        <p class="eq">Scoped with our team</p>
        <a class="btn btn-navy" href="https://cal.com/11za-demo/30min" target="_blank" rel="noopener">Talk to sales</a>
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
              </svg>Rich media &amp; interactive buttons
            </li>
          </ul>
        </div>

    <div class="addons">
      <span>Extra team member <b>₹2,000</b> + GST / year</span>
      <span>Team training (4 hrs) <b>₹2,500</b> + GST</span>
      <span>Conversation charges <b>as per Meta</b></span>
    </div>
    <p class="fine">Prices in INR, plus GST. Confirm current pricing with the 11za team.</p>
  </div>
</section>

<!-- 3. Meta charges -->
<section class="pricing-meta">
  <div class="container wrap">
    <div class="head center">
      <span class="eyebrow">WhatsApp message charges</span>
      <h2>What Meta charges is <span class="hl">separate</span></h2>
      <p class="lede">Your 11za plan covers the platform. WhatsApp's own message charges are set by Meta and billed at cost, so you only pay for what you send.</p>
    </div>
    <div class="meta-grid">
      <div class="meta-card">
        <small>Marketing messages</small>
        <b>₹1.00 <span>per message</span></b>
        <p>Offers, festival sales, new launches and cart reminders.</p>
      </div>
      <div class="meta-card">
        <small>Utility messages</small>
        <b>₹0.15 <span>per message</span></b>
        <p>Order updates, payment reminders and appointment confirmations.</p>
      </div>
      <div class="meta-card">
        <small>Service replies</small>
        <b>Free <span>within 24 hours</span></b>
        <p>Replies to customers inside 24 hours of their last message.</p>
      </div>
    </div>
    <p class="fine">Estimate only, GST extra. Meta's rates can change, so use the calculator for a quick estimate.</p>
    <div class="meta-cta">
      <a class="btn btn-green" href="<?php echo esc_url( home_url( '/#message-cost' ) ); ?>">Estimate my campaign cost →</a>
    </div>
  </div>
</section>

<!-- 5. Comparison -->
<section class="pricing-compare">
  <div class="container wrap">
    <div class="head center">
      <span class="eyebrow">Compare</span>
      <h2>Co-Existence vs Direct API</h2>
      <p class="lede">From managing chats on a single WhatsApp Business App to empowering your entire team with 11za.</p>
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

<!-- 6. FAQ -->
<section class="pricing-faq">
  <div class="container wrap">
    <div class="head center">
      <span class="eyebrow">Pricing FAQ</span>
      <h2>Questions about pricing</h2>
    </div>
    <div class="faq">
      <details>
        <summary>What does "+ GST" mean?</summary>
        <p>The prices shown are before tax. GST is added to the plan price on your invoice.</p>
      </details>
      <details>
        <summary>Is Meta's message cost included in the plan?</summary>
        <p>No. Meta charges for WhatsApp messages separately, and these are billed as per Meta's rates. The 11za plan covers the platform itself. Marketing messages are about ₹1.00 each and utility messages about ₹0.15 each, plus GST.</p>
      </details>
      <details>
        <summary>What is the difference between the plans?</summary>
        <p>Every plan includes the full 11za platform. Half Yearly and Yearly differ in length: the Yearly plan works out cheaper per month. Custom is built around your workflow, and our team confirms what it covers.</p>
      </details>
      <details>
        <summary>Can I add more team members?</summary>
        <p>Yes. An extra team member is ₹2,000 + GST per year.</p>
      </details>
      <details>
        <summary>Is training included?</summary>
        <p>A 4-hour team training session is available for ₹2,500 + GST.</p>
      </details>
      <details>
        <summary>How long does setup take?</summary>
        <p>Usually about 3 days*: Meta approval, team setup and a 4-hour training session.<br><small>*Depends on Meta's review and document verification. <a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>">Terms &amp; conditions</a> apply.</small></p>
      </details>
      <details>
        <summary>Can I keep my current business number?</summary>
        <p>Yes, in most cases. The number moves to the API, so it can no longer be used in the regular WhatsApp app. Our team walks you through the switch.</p>
      </details>
    </div>
  </div>
</section>

<!-- 7. CTA -->
<section class="pricing-cta">
  <div class="container wrap">
    <div class="final">
      <div style="position:relative;z-index:1">
        <h2>Not sure which plan fits? <em>Talk to us.</em></h2>
        <p>Book a 1-on-1 demo and we will recommend a plan for your team and your message volume.</p>
        <div class="hero-ctas" style="justify-content:flex-start">
          <a class="btn btn-green" href="https://cal.com/11za-demo/30min" target="_blank" rel="noopener">Book a 1-on-1 demo →</a>
          <a class="btn btn-line" href="https://wa.me/919726654060">Chat on WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>

</main>
<?php get_footer(); ?>
