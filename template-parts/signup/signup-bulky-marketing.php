<?php
/** Signup form body: signup-bulky-marketing (from the static site). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<main>

<section class="pr-hero pr-hub-hero">
  <div class="container wrap">
    <nav class="pr-crumbs" aria-label="Breadcrumb" style="justify-content:center"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>Sign up</nav>
    <span class="eyebrow">Get started · Bulky Marketing</span>
    <h1>Create your <span class="hl">WhatsApp Business API</span> account</h1>
    <p class="lede">Fill in your business details, then continue with Facebook to connect your WhatsApp Business Account.</p>
  </div>
</section>

<section class="pr-sec ct-main">
  <div class="container wrap">
    <div class="ct-grid" style="grid-template-columns:minmax(0,640px);justify-content:center">

      <div class="ct-formcard">
        <div class="text-message"></div>
        <form class="ct-form signup-form" action="" method="post">
          <input type="hidden" id="bulkyMarketing" name="bulkyMarketing" value="bulkyMarketing">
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
          <label>Address
            <textarea name="address" id="address" rows="3" autocomplete="street-address" placeholder="Address"></textarea>
            <span class="text-danger d-none" id="aerror"></span>
          </label>
          <label class="su-check"><input type="checkbox" name="terms" id="terms" value=""> <span>I agree to our <a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>" target="_blank" rel="noopener">Terms and Conditions</a></span></label>
          <span class="text-danger d-none" id="terror"></span>
          <button class="btn btn-green su-fb fbLoginBtn" onclick="openWhatsAppSignupModal(event);"><svg width="20" height="20" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M13.5 22v-8.2h2.8l.4-3.3h-3.2V8.4c0-.9.3-1.6 1.7-1.6h1.7V3.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.4v3.3h2.8V22z"/></svg> Signup with Facebook</button>
          <p class="ct-note">A Facebook window opens so you can connect your WhatsApp Business Account. See our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</p>
        </form>
      </div>

    </div>
  </div>
</section>

</main>
