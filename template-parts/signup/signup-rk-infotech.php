<?php
/** Signup form body: signup-rk-infotech (new design, same layout as the other partner pages). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
/*
 * RK Infotech Signup Form — (Meta Cloud API direct) version
 *
 * CHANGES vs old Tyntec version:
 *  1. solutionID: 851651536751222 -> 2301794216985187
 *  2. postMessage listener added -> waba_id + phone_number_id capture (sessionInfoVersion 3)
 *  3. sessionInfo (waba_id, phone_number_id, business_id) ab dataToSend me jata hai
 *  4. ES_CONFIG ek jagah define — future me solution/config change = 1 line
 *  5. BUG FIX: 11zaMetaform fetch response .json() se parse nahi ho raha tha,
 *     isliye res.Status hamesha undefined aata tha aur success message kabhi
 *     dikhta hi nahi tha. Ab .then(res => res.json()) add kiya hai.
 *  6. Endpoint: /11zaMetaform -> /11zaMetaform/cloud11zasignup
 *  7. appId add kiya dataToSend me
 *  8. Fallback message add kiya (backend fail ho to bhi user ko response dikhega)
 *  9. NEW: Plan Type dropdown add kiya (pehle 'monthly' hardcoded tha)
 *  Partner-specific fields (hiddenvalue, partnerName, type) same rakhe hain.
 */
?>
<main>
  

<section class="pr-sec ct-main">
  <div class="container wrap">
    <div class="ct-grid">

      <div class="ct-info">
        <div class="ct-card"><span class="ic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-6h6v6M8 11h.01M12 11h.01M16 11h.01"/></svg></span><div><b>Business legal name</b><span>Engees Communications Private Limited</span></div></div>
        <a class="ct-card" href="https://maps.app.goo.gl/f8hJeRpbU3h48Arh8" target="_blank" rel="noopener" aria-label="Open the 11za office location in Google Maps (opens in a new tab)"><span class="ic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg></span><div><b>Office</b><span>509 - Nemi Eminent, New City Light Rd, above MG Select Showroom, opp. St Thomas School, Surat, Gujarat - 395007</span><small>View on Google Maps</small></div><i aria-hidden="true">&rarr;</i></a>
        <a class="ct-card" href="tel:+919726654060"><span class="ic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span><div><b>Call us</b><span>(+91) 97266 54060</span><small>Mon - Sat, 10am - 7pm</small></div><i aria-hidden="true">&rarr;</i></a>
        <a class="ct-card" href="mailto:hello@11za.com"><span class="ic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></span><div><b>Email us</b><span>hello@11za.com</span><small>We reply within one working day</small></div><i aria-hidden="true">&rarr;</i></a>
      </div>

      <div class="ct-formcard">
        <div class="text-message"></div>
        <form class="ct-form signup-form" action="" method="post">
          <input type="hidden" id="rkinfotech" name="rkinfotech" value="rkinfotech">
          <div>
            <h2>Sign up with Facebook</h2>
            <p class="sub">We use these details to set up your WhatsApp Business Account.</p>
          </div>
          <label>Legal entity name
            <input type="text" name="lename" id="lename" autocomplete="organization" placeholder="Legal Entity Name" value="">
            <span class="text-danger d-none" id="lerror"></span>
          </label>
          <label>WABA name (display name)
            <input type="text" name="wabaname" id="wabaname" placeholder="WABA Name" value="">
            <span class="text-danger d-none" id="werror"></span>
          </label>
          <div class="row2">
            <label>Email ID
              <input type="email" name="email" id="email" autocomplete="email" placeholder="Email Id" value="">
              <span class="text-danger d-none" id="eerror"></span>
            </label>
            <label>Phone number with country code
              <input type="tel" class="numeric" name="telephone" id="telephone" autocomplete="tel" placeholder="91XXXXXXXXXX" value="">
              <span class="text-danger d-none" id="merror"></span>
            </label>
          </div>
          <label>Website URL
            <input type="text" name="url" id="url" autocomplete="url" placeholder="Website Url" value="">
            <span class="text-danger d-none" id="wuerror"></span>
          </label>
          <label>Select plan type
            <select name="plan_type" id="plan_type" class="wpcf7-form-control wpcf7-select wpcf7-validates-as-required">
                <option value="1" selected>1 Month</option>
                <option value="2">2 Months</option>
                <option value="3">3 Months</option>
                <option value="4">4 Months</option>
                <option value="5">5 Months</option>
                <option value="6">6 Months</option>
                <option value="7">7 Months</option>
                <option value="8">8 Months</option>
                <option value="9">9 Months</option>
                <option value="10">10 Months</option>
                <option value="11">11 Months</option>
                <option value="12">12 Months</option>
            </select>
            <span class="text-danger d-none" id="perror"></span>
          </label>
          <label>Address
            <textarea name="address" id="address" rows="3" autocomplete="street-address" placeholder="Address"></textarea>
            <span class="text-danger d-none" id="aerror"></span>
          </label>
          <label class="su-check"><input type="checkbox" name="terms" id="terms" value=""> <span>I agree to our <a href="#" target="_blank" rel="noopener">Terms and Conditions</a></span></label>
          <span class="text-danger d-none" id="terror"></span>
          <button class="btn btn-green su-fb fbLoginBtn" onclick="openWhatsAppSignupModal(event);"><svg width="20" height="20" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M13.5 22v-8.2h2.8l.4-3.3h-3.2V8.4c0-.9.3-1.6 1.7-1.6h1.7V3.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.4v3.3h2.8V22z"/></svg> Signup with Facebook</button>
          <!-- <p class="ct-note">A Facebook window opens so you can connect your WhatsApp Business Account. See our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</p> -->
        </form>
      </div>

    </div>
  </div>
</section>

</main>
