<?php
/**
 * Template Name: WhatsApp Link Generator
 */
get_header();
?>
<main>
<section class="tl-hero"><div class="container wrap">
  <nav class="tl-crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( "/" ) ); ?>">Home</a><span>/</span><span aria-current="page">WhatsApp link generator</span></nav>
  <div class="head"><span class="eyebrow">Free tool</span><h1>Free WhatsApp link generator</h1><p class="lede">Create a wa.me click-to-chat link with a pre-filled message. Put it on your website, Instagram bio, ads or email and customers open a chat with you in one tap.</p></div>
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
    
  </form>
</div>
<div class="tl-card tl-out"><span class="eyebrow">Your link</span>
  <output id="lgLink" class="tl-link" aria-live="polite">Enter a number to see your link</output>
  <div class="tl-btns"><button class="btn btn-green" type="button" id="lgCopy" disabled>Copy link</button><a class="btn btn-line" id="lgTest" href="#" target="_blank" rel="noopener" aria-disabled="true">Test on WhatsApp ↗</a></div>
  <details class="tl-more"><summary>Get a ready-made “Chat on WhatsApp” button (HTML)</summary>
    <pre id="lgHtml" tabindex="0">Your button code appears here.</pre><button class="btn btn-line" type="button" id="lgCopyHtml" disabled>Copy HTML</button></details>
</div></div>
</div></section>
<section class="soft"><div class="container wrap"><div class="head"><span class="eyebrow">How to use it</span><h2>Three steps, under a minute.</h2></div>
<ol class="tl-steps"><li><span class="n">1</span><div><h3>Enter your number</h3><p>Pick your country and type your WhatsApp number. The tool adds the country code and removes spaces, zeros and symbols for you.</p></div></li><li><span class="n">2</span><div><h3>Add a message (optional)</h3><p>A pre-filled message tells you where the customer came from, like “Hi, I saw your Diwali offer.”</p></div></li><li><span class="n">3</span><div><h3>Copy and share</h3><p>Paste the link in your Instagram bio, Google profile, website button, ads or email signature. Tap “Test” to check it first.</p></div></li></ol></div></section><section><div class="container wrap"><div class="tl-upgrade"><div><span class="eyebrow">Do this at scale</span><h2>A link is the start. Your team needs one inbox behind it.</h2><p>When many customers tap your link, one phone cannot keep up. With 11za, every chat lands in a shared team inbox on the official WhatsApp Business API, with auto-replies, assignment and full history.</p></div>
<div class="acts"><a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo">See 11za in a demo →</a><a class="btn btn-line" href="<?php echo esc_url( home_url( "/signup/" ) ); ?>">Try 11za free</a></div></div></div></section><section class="soft"><div class="container wrap"><div class="head"><span class="eyebrow">Related tools</span><h2>More free WhatsApp tools.</h2></div>
</div></section>
<section id="faq"><div class="container wrap"><div class="head center"><span class="eyebrow">FAQ</span><h2>Questions, answered.</h2></div>
<div class="faq"><details><summary>What is a WhatsApp click-to-chat link?</summary><p>It is a link in the format wa.me/&lt;number&gt; that opens a WhatsApp chat with that number when someone taps it. You can add ?text= to pre-fill the first message.</p></details>
<details><summary>How do I write the number in a wa.me link?</summary><p>Use the full number in international format with no plus sign, spaces, dashes or leading zeros. For an Indian number 98765 43210 the link is wa.me/919876543210.</p></details>
<details><summary>Is this WhatsApp link generator free?</summary><p>Yes. It is free, needs no sign-up and runs in your browser. Your number and message are not sent to our servers.</p></details>
<details><summary>Does the link work with the WhatsApp Business API?</summary><p>Yes. A wa.me link opens a chat with any WhatsApp number, including a WhatsApp Business app number and a number on the official WhatsApp Business API.</p></details>
<details><summary>Can I put the link in an Instagram bio or Google profile?</summary><p>Yes. Paste it as your website or contact link, or use it as the destination of a website button or ad link.</p></details>
<details><summary>How do I reply to many customers who use my link?</summary><p>A single phone gets crowded quickly. 11za puts the same number on a shared team inbox so several agents reply, assign chats and see history.</p></details></div></div></section>
<div class="container wrap"><div class="tl-final"><h2>Put your whole business on <em>1 WhatsApp number.</em></h2>
<p>See 11za with your own use case in a 1-on-1 demo. Call or WhatsApp <b>+91 97266 54060</b> · Mon – Sat, 10 am – 7 pm.</p>
<div class="acts"><a class="btn btn-green" href="https://cal.id/11za/11za-personalized-product-demo">Book a 1-on-1 demo →</a><a class="btn btn-line" href="https://wa.me/919726654060">Chat on WhatsApp</a></div></div></div>
</main>
<?php get_footer(); ?>
