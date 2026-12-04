<?php
/**
 * Template Name: WhatsApp QR Code Generator
 */
get_header();
?>
<main>
<section class="tl-hero"><div class="container wrap">
  <nav class="tl-crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( "/" ) ); ?>">Home</a><span>/</span><span aria-current="page">WhatsApp QR code</span></nav>
  <div class="head"><span class="eyebrow">Free tool</span><h1>Free WhatsApp QR code generator</h1><p class="lede">Turn your WhatsApp number into a QR code. Customers scan it with their phone camera and a chat with you opens, with your message already typed.</p></div>
  <div class="tl-tool">
<div class="tl-card">
  <form class="tl-form" id="lgForm" onsubmit="return false;" novalidate>
    <div class="tl-row">
      <div class="tl-f cc"><label for="lgCc">Country</label><select id="lgCc" aria-label="Country code"></select></div>
      <div class="tl-f"><label for="lgNum">WhatsApp number</label><input id="lgNum" type="tel" inputmode="numeric" autocomplete="tel-national" placeholder="98765 43210" /></div>
    </div>
    <div class="tl-f"><label for="lgMsg">Pre-filled message <small>(optional)</small></label>
      <textarea id="lgMsg" rows="3" maxlength="500" placeholder="Hi! I saw your ad and want to know more."></textarea></div>
    <p class="tl-err" id="lgErr" role="alert" hidden>Enter a valid number, 6 to 14 digits, without the country code.</p>
    <div class="tl-row opts">
  <div class="tl-f"><label for="qrSize">Download size</label><select id="qrSize"><option value="256">256 px (small)</option><option value="512" selected>512 px (web)</option><option value="1024">1024 px (print)</option></select></div>
  <div class="tl-f"><label for="qrFg">QR colour</label><input id="qrFg" type="color" value="#0D163F" /></div>
</div>
  </form>
</div>
<div class="tl-card tl-out qrbox"><span class="eyebrow">Your QR code</span>
  <div class="qr-frame" id="qrOut" aria-live="polite"><p class="qr-empty">Enter a number to generate your QR code</p></div>
  <output id="lgLink" class="tl-link small"></output>
  <div class="tl-btns"><button class="btn btn-green" type="button" id="qrPng" disabled>Download PNG</button><button class="btn btn-line" type="button" id="qrSvg" disabled>Download SVG</button></div>
</div></div>
</div></section>
<section class="soft"><div class="container wrap"><div class="head"><span class="eyebrow">How to use it</span><h2>Three steps, under a minute.</h2></div>
<ol class="tl-steps"><li><span class="n">1</span><div><h3>Enter your number and message</h3><p>Choose your country, type your WhatsApp number and, if you want, a first message such as “Hi, I want the menu.”</p></div></li><li><span class="n">2</span><div><h3>Check the QR code</h3><p>It updates as you type. Scan it with your phone camera to test that the chat opens.</p></div></li><li><span class="n">3</span><div><h3>Download and print</h3><p>Use PNG for websites and social posts, SVG for print. Add it to shop counters, packaging, flyers, invoices and hoardings.</p></div></li></ol></div></section><section><div class="container wrap"><div class="tl-upgrade"><div><span class="eyebrow">Do this at scale</span><h2>Scans turn into chats. Make sure every chat gets answered.</h2><p>11za gives your team a shared inbox on one official WhatsApp number, with auto-replies, chatbots and reports on who replied and who did not.</p></div>
<div class="acts"><a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo">See 11za in a demo →</a><a class="btn btn-line" href="<?php echo esc_url( home_url( "/signup/" ) ); ?>">Try 11za free</a></div></div></div></section><section class="soft"><div class="container wrap"><div class="head"><span class="eyebrow">Related tools</span><h2>More free WhatsApp tools.</h2></div>
</div></section>
<section id="faq"><div class="container wrap"><div class="head center"><span class="eyebrow">FAQ</span><h2>Questions, answered.</h2></div>
<div class="faq"><details><summary>How does a WhatsApp QR code work?</summary><p>The QR code stores a wa.me link. When someone scans it with their phone camera, WhatsApp opens a chat with your number and your pre-filled message.</p></details>
<details><summary>Is the WhatsApp QR code generator free?</summary><p>Yes. It is free, needs no sign-up, and the QR code is created in your browser. Your details are not uploaded.</p></details>
<details><summary>Does the QR code expire?</summary><p>No. It is a plain link, so it keeps working as long as the WhatsApp number is active. If you change the number or message, create a new code.</p></details>
<details><summary>What size should I print the QR code?</summary><p>Use at least 2 cm by 2 cm for close scans, larger for posters and hoardings. Download the SVG for sharp printing at any size.</p></details>
<details><summary>Can I use the QR code with the WhatsApp Business API?</summary><p>Yes. It works with a WhatsApp Business app number and with a number on the official WhatsApp Business API.</p></details>
<details><summary>Can I track how many people scanned it?</summary><p>This free tool does not track scans. With 11za, you can see new chats, who replied and who bought in analytics.</p></details></div></div></section>
<div class="container wrap"><div class="tl-final"><h2>Put your whole business on <em>1 WhatsApp number.</em></h2>
<p>See 11za with your own use case in a 1-on-1 demo. Call or WhatsApp <b>+91 97266 54060</b> · Mon – Sat, 10 am – 7 pm.</p>
<div class="acts"><a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo">Book a 1-on-1 demo →</a><a class="btn btn-line" href="https://wa.me/919726654060">Chat on WhatsApp</a></div></div></div>
</main>
<?php get_footer(); ?>
