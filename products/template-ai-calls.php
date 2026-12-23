<?php
/**
 * Template Name: ai-call-template
 */
get_header();
?>

<main>

<section class="pr-hero">
  <div class="container wrap">
    <nav class="pr-crumbs" aria-label="Breadcrumb"><span>Product</span><span aria-hidden="true">/</span>AI Calls</nav>
    <div class="pr-hero-grid">
      <div class="pr-hero-copy">
        <span class="eyebrow">AI Calls <span class="new">NEW</span></span>
        <h1>Every new lead gets a call. <span class="hl">Even at 11 PM.</span></h1>
        <p class="lede">11za's AI voice agent calls new leads within seconds, asks your qualifying questions, books the visit or demo, and drops a summary into your shared inbox.</p>
        <div class="hero-ctas">
          <a class="btn btn-green" href="https://cal.com/11za-demo/30min">Get early access →</a>
          <a class="btn btn-line" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See pricing</a>
        </div>
      </div>
      <div class="voice-card" id="voiceCard">
        <div class="vc-top">
          <span class="vc-live"><i></i>Live sample</span>
          <span class="vc-time"><span id="vcCur">0:00</span> / <span id="vcDur">--:--</span></span>
        </div>
        <div class="vc-main">
          <button class="vc-play" id="vcPlay" type="button" aria-label="Play voice sample">
            <svg class="i-play" width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>
            <svg class="i-pause" width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4.5" height="14" rx="1.2"/><rect x="13.5" y="5" width="4.5" height="14" rx="1.2"/></svg>
          </button>
          <div class="vc-wave" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        </div>
        <div class="vc-bar" id="vcBar" role="slider" aria-label="Seek" tabindex="0"><div id="vcFill"></div></div>
        <div class="vc-copy">
          <b>Hear the 11za AI voice agent</b>
          <span>A real sample of how it talks to a new lead.</span>
        </div>
        <audio id="vcAudio" preload="none">
          <source src="<?php echo za_asset( 'audio/ai-voice-demo.wav' ); ?>" type="audio/wav">
        </audio>
      </div>
    </div>
  </div>
</section>

<section class="pr-sec">
  <div class="container wrap">
    <div class="head center"><span class="eyebrow">What changes</span><h2>What changes for your team</h2></div>
    <div class="pr-cards"><article class="pr-card"><span class="n">1</span><h3>No lead waits</h3><p>The call starts within seconds, while interest is still high.</p></article><article class="pr-card"><span class="n">2</span><h3>Your questions, asked every time</h3><p>Budget, timeline, location and need are asked on every call.</p></article><article class="pr-card"><span class="n">3</span><h3>Your team picks up from a summary</h3><p>Each call ends with a summary in the shared inbox.</p></article></div>
  </div>
</section>

<section class="pr-sec pr-extra">
        <div class="container wrap">
          <div class="head center"><span class="eyebrow">How it works</span><h2>From new lead to booked visit</h2></div>
          
      <ol class="steps5">
        <li><b>Lead comes in</b><span>From ads, forms, IndiaMART or your website</span></li>
        <li><b>AI calls in seconds</b><span>While interest is still high</span></li>
        <li><b>Qualifies with your questions</b><span>Budget, timeline, location, need</span></li>
        <li><b>Books the visit or demo</b><span>And sends the WhatsApp confirmation</span></li>
        <li><b>Summary lands in your inbox</b><span>Your team picks up from there</span></li>
      </ol>
        </div>
      </section>

<section class="pr-sec pr-soft">
  <div class="container wrap">
    <div class="pr-rows wide-media">
      <div class="pr-row">
        <div class="pr-text">
          <span class="pr-tag">Natural conversation</span>
          <h3>Natural AI conversation, 24 / 7</h3>
          <p>Talks to leads the way a good sales assistant would, at any hour.</p>
          <ul><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Natural AI conversation</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Lead qualification</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Works around the clock</li></ul>
        </div>
        <div class="pshot campaign-img"><img src="<?php echo za_asset( 'images/ai-voice-agent.png' ); ?>" alt="AI voice agent" loading="lazy" onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed: ai-voice-agent.png</span></div>
      </div>
      <div class="pr-row flip">
        <div class="pr-text">
          <span class="pr-tag">Booking</span>
          <h3>Appointment booking and confirmation</h3>
          <p>Books the visit or demo, then sends the confirmation on WhatsApp.</p>
          <ul><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Appointment booking</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>WhatsApp confirmation</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Fits real estate, education and other high-lead businesses</li></ul>
        </div>
        <div class="pshot campaign-img sq"><img src="<?php echo za_asset( 'images/products/ai-booking.png' ); ?>" alt="WhatsApp booking confirmation with date, time and Book Demo and Reschedule buttons" width="1264" height="1264" loading="lazy" onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed: ai-booking.png</span></div>
      </div>
      <div class="pr-row">
        <div class="pr-text">
          <span class="pr-tag">Summary</span>
          <h3>A call summary your team can use</h3>
          <p>Every call is logged with a summary in the shared inbox, so the next step is clear.</p>
          <ul><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Call summary in the inbox</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Hand over to the right salesperson</li><li><svg class="ck" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#09AF72" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>Follow up on WhatsApp</li></ul>
        </div>
        <div class="pshot campaign-img"><img src="<?php echo za_asset( 'images/products/11za-ai-call-summary-inbox.png' ); ?>" alt="AI call summary in the 11za shared inbox on desktop and mobile" width="2200" height="1600" loading="lazy" onerror="this.parentNode.classList.add('missing')"><span class="pshot-ph">Screenshot needed: AI call summary</span></div>
      </div></div>
  </div>
</section>

<section class="pr-sec">
  <div class="container wrap">
    <div class="head center"><span class="eyebrow">Use cases</span><h2>How businesses use it</h2></div>
    <div class="pr-uc" data-tabs>
      <div class="pr-tabs" role="tablist" aria-label="Industry"><button type="button" role="tab" id="uc-t0" aria-controls="uc-p0" aria-selected="true" tabindex="0">Real estate</button><button type="button" role="tab" id="uc-t1" aria-controls="uc-p1" aria-selected="false" tabindex="-1">Education &amp; coaching</button><button type="button" role="tab" id="uc-t2" aria-controls="uc-p2" aria-selected="false" tabindex="-1">Clinics &amp; hospitals</button><button type="button" role="tab" id="uc-t3" aria-controls="uc-p3" aria-selected="false" tabindex="-1">D2C &amp; e-commerce</button></div>
      <div class="pr-panel" role="tabpanel" id="uc-p0" aria-labelledby="uc-t0"><div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg><span class="lb">Real estate</span><div class="uc-mock uc-call"><div class="uc-hd uc-dark"><span class="uc-av"><svg class="uc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg></span><b>Qorvexa Estates</b><span class="uc-live">AI voice agent · 01:48</span></div><div class="uc-body"><p class="uc-b in"><small>AI agent</small>Hello Riya, you enquired about a 2 BHK. What budget and area suits you?</p><p class="uc-b out"><small>Lead</small>Around 80 lakhs, near Vesu.</p><p class="uc-b in"><small>AI agent</small>Great. Shall I book a site visit for Saturday, 11 am?</p><div class="uc-out">Site visit booked · Sat 11:00 AM</div><p class="uc-b in uc-wa"><small>WhatsApp confirmation</small>Hi Riya, your site visit at Qorvexa Estates is confirmed for Saturday, 11:00 AM.</p></div></div></div><div class="pr-uc-body"><h3>Site visits</h3><p>Qualify budget, location and BHK, then book the site visit.</p>
<ol class="uc-flow" aria-label="Flow"><li><b>1</b>AI call</li><span class="uc-arr" aria-hidden="true">&rarr;</span><li><b>2</b>Site visit booked</li><span class="uc-arr" aria-hidden="true">&rarr;</span><li><b>3</b>WhatsApp confirmation</li></ol>
<div class="uc-clip" data-dur="2:47"><button type="button" class="uc-play" aria-label="Play Real estate voice sample"><svg class="i-play" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg><svg class="i-pause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4.5" height="14" rx="1.2"/><rect x="13.5" y="5" width="4.5" height="14" rx="1.2"/></svg></button><span class="uc-lbl"><b>Hear a sample Real estate call</b><span class="uc-st">Tap to play</span></span><span class="uc-wave" aria-hidden="true"><i style="height:18%"></i><i style="height:54%"></i><i style="height:64%"></i><i style="height:39%"></i><i style="height:91%"></i><i style="height:41%"></i><i style="height:35%"></i><i style="height:51%"></i><i style="height:47%"></i><i style="height:77%"></i><i style="height:31%"></i><i style="height:65%"></i><i style="height:19%"></i><i style="height:53%"></i><i style="height:67%"></i><i style="height:38%"></i><i style="height:92%"></i><i style="height:39%"></i><i style="height:35%"></i><i style="height:54%"></i><i style="height:45%"></i><i style="height:79%"></i><i style="height:29%"></i><i style="height:65%"></i><i style="height:21%"></i><i style="height:52%"></i><i style="height:70%"></i><i style="height:36%"></i><i style="height:94%"></i><i style="height:36%"></i><i style="height:34%"></i><i style="height:56%"></i><i style="height:44%"></i><i style="height:81%"></i><i style="height:27%"></i><i style="height:65%"></i><i style="height:22%"></i><i style="height:51%"></i><i style="height:72%"></i><i style="height:35%"></i><i style="height:94%"></i><i style="height:39%"></i><i style="height:34%"></i><i style="height:59%"></i></span><span class="uc-time">2:47</span><audio preload="none" src="<?php echo za_asset( 'audio/ai-voice-real-estate.mp3' ); ?>"></audio></div>
<blockquote class="uc-tr"><p><b>AI:</b> Which area are you looking in, and what budget?</p><p><b>Lead:</b> Vesu, around 80 lakhs, 2 BHK.</p><p><b>AI:</b> Shall I book a site visit for Saturday, 11 AM?</p></blockquote></div></div><div class="pr-panel" role="tabpanel" id="uc-p1" aria-labelledby="uc-t1" hidden><div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg><span class="lb">Education &amp; coaching</span><div class="uc-mock uc-call"><div class="uc-hd uc-dark"><span class="uc-av"><svg class="uc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg></span><b>Zenvora Learning Academy</b><span class="uc-live">AI voice agent · 01:22</span></div><div class="uc-body"><p class="uc-b in"><small>AI agent</small>Hi Aman, thanks for your interest in the JEE batch. Can I book a free demo class?</p><p class="uc-b out"><small>Lead</small>Yes, this weekend.</p><p class="uc-b in"><small>AI agent</small>Booked for Sunday, 10 am.</p><div class="uc-out">Demo class booked · Sun 10:00 AM</div><p class="uc-b in uc-wa"><small>WhatsApp confirmation</small>Hi Aman, your JEE demo class is booked for Sunday, 10:00 AM.</p></div></div></div><div class="pr-uc-body"><h3>Demo classes &amp; counselling</h3><p>Ask course and batch timing, then book a counselling call or demo class.</p>
<ol class="uc-flow" aria-label="Flow"><li><b>1</b>AI call</li><span class="uc-arr" aria-hidden="true">&rarr;</span><li><b>2</b>Demo class booked</li><span class="uc-arr" aria-hidden="true">&rarr;</span><li><b>3</b>WhatsApp confirmation</li></ol>
<div class="uc-clip" data-dur="0:34"><button type="button" class="uc-play" aria-label="Play Education and coaching voice sample"><svg class="i-play" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg><svg class="i-pause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4.5" height="14" rx="1.2"/><rect x="13.5" y="5" width="4.5" height="14" rx="1.2"/></svg></button><span class="uc-lbl"><b>Hear a sample Education &amp; coaching call</b><span class="uc-st">Tap to play</span></span><span class="uc-wave" aria-hidden="true"><i style="height:18%"></i><i style="height:54%"></i><i style="height:64%"></i><i style="height:39%"></i><i style="height:91%"></i><i style="height:41%"></i><i style="height:35%"></i><i style="height:51%"></i><i style="height:47%"></i><i style="height:77%"></i><i style="height:31%"></i><i style="height:65%"></i><i style="height:19%"></i><i style="height:53%"></i><i style="height:67%"></i><i style="height:38%"></i><i style="height:92%"></i><i style="height:39%"></i><i style="height:35%"></i><i style="height:54%"></i><i style="height:45%"></i><i style="height:79%"></i><i style="height:29%"></i><i style="height:65%"></i><i style="height:21%"></i><i style="height:52%"></i><i style="height:70%"></i><i style="height:36%"></i><i style="height:94%"></i><i style="height:36%"></i><i style="height:34%"></i><i style="height:56%"></i><i style="height:44%"></i><i style="height:81%"></i><i style="height:27%"></i><i style="height:65%"></i><i style="height:22%"></i><i style="height:51%"></i><i style="height:72%"></i><i style="height:35%"></i><i style="height:94%"></i><i style="height:39%"></i><i style="height:34%"></i><i style="height:59%"></i></span><span class="uc-time">0:34</span><audio preload="none" src="<?php echo za_asset( 'audio/ai-voice-education.wav' ); ?>"></audio></div>
<blockquote class="uc-tr"><p><b>AI:</b> Which course are you interested in, and which batch timing suits you?</p><p><b>Lead:</b> JEE, evening batch.</p><p><b>AI:</b> I have booked your demo class for Sunday, 10 AM.</p></blockquote></div></div><div class="pr-panel" role="tabpanel" id="uc-p2" aria-labelledby="uc-t2" hidden><div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z"/></svg><span class="lb">Clinics &amp; hospitals</span><div class="uc-mock uc-call"><div class="uc-hd uc-dark"><span class="uc-av"><svg class="uc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z"/></svg></span><b>Sakhiya Skin Clinic</b><span class="uc-live">AI voice agent · 01:05</span></div><div class="uc-body"><p class="uc-b in"><small>AI agent</small>Hello, how can I help you today?</p><p class="uc-b out"><small>Lead</small>I need a skin consultation.</p><p class="uc-b in"><small>AI agent</small>Dr. Shah is free tomorrow at 5 pm. Shall I book it?</p><div class="uc-out">Appointment booked · Tomorrow 5:00 PM</div><p class="uc-b in uc-wa"><small>WhatsApp confirmation</small>Your appointment with Dr. Shah is confirmed for tomorrow, 5:00 PM. We will remind you before your visit.</p></div></div></div><div class="pr-uc-body"><h3>Appointments &amp; reminders</h3><p>Confirm doctor, date and time, book the appointment and send a reminder.</p>
<ol class="uc-flow" aria-label="Flow"><li><b>1</b>AI call</li><span class="uc-arr" aria-hidden="true">&rarr;</span><li><b>2</b>Appointment booked</li><span class="uc-arr" aria-hidden="true">&rarr;</span><li><b>3</b>WhatsApp confirmation</li></ol>
<div class="uc-clip" data-dur="5:02"><button type="button" class="uc-play" aria-label="Play Clinics and hospitals voice sample"><svg class="i-play" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg><svg class="i-pause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4.5" height="14" rx="1.2"/><rect x="13.5" y="5" width="4.5" height="14" rx="1.2"/></svg></button><span class="uc-lbl"><b>Hear a sample Clinics &amp; hospitals call</b><span class="uc-st">Tap to play</span></span><span class="uc-wave" aria-hidden="true"><i style="height:18%"></i><i style="height:54%"></i><i style="height:64%"></i><i style="height:39%"></i><i style="height:91%"></i><i style="height:41%"></i><i style="height:35%"></i><i style="height:51%"></i><i style="height:47%"></i><i style="height:77%"></i><i style="height:31%"></i><i style="height:65%"></i><i style="height:19%"></i><i style="height:53%"></i><i style="height:67%"></i><i style="height:38%"></i><i style="height:92%"></i><i style="height:39%"></i><i style="height:35%"></i><i style="height:54%"></i><i style="height:45%"></i><i style="height:79%"></i><i style="height:29%"></i><i style="height:65%"></i><i style="height:21%"></i><i style="height:52%"></i><i style="height:70%"></i><i style="height:36%"></i><i style="height:94%"></i><i style="height:36%"></i><i style="height:34%"></i><i style="height:56%"></i><i style="height:44%"></i><i style="height:81%"></i><i style="height:27%"></i><i style="height:65%"></i><i style="height:22%"></i><i style="height:51%"></i><i style="height:72%"></i><i style="height:35%"></i><i style="height:94%"></i><i style="height:39%"></i><i style="height:34%"></i><i style="height:59%"></i></span><span class="uc-time">5:02</span><audio preload="none" src="<?php echo za_asset( 'audio/Sakhiya%20Skin%20Clinic.wav' ); ?>"></audio></div>
<blockquote class="uc-tr"><p><b>AI:</b> Confirming Dr. Shah, tomorrow at 5 PM. Is that right?</p><p><b>Lead:</b> Yes, please.</p><p><b>AI:</b> Booked. You will get a WhatsApp reminder before your visit.</p></blockquote></div></div><div class="pr-panel" role="tabpanel" id="uc-p3" aria-labelledby="uc-t3" hidden><div class="pr-uc-img"><svg class="ic" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M3 4h2l2.4 11h10.2L20 8H6.2"/></svg><span class="lb">D2C &amp; e-commerce</span><div class="uc-mock uc-call"><div class="uc-hd uc-dark"><span class="uc-av"><svg class="uc-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0A8A66" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M3 4h2l2.4 11h10.2L20 8H6.2"/></svg></span><b>Velqora Essentials</b><span class="uc-live">AI voice agent · 00:58</span></div><div class="uc-body"><p class="uc-b in"><small>AI agent</small>Hi Neha, confirming your COD order of Rs. 1,499. Is the address correct?</p><p class="uc-b out"><small>Lead</small>Yes, deliver to Adajan.</p><p class="uc-b in"><small>AI agent</small>Thanks. Your order is confirmed and ships today.</p><div class="uc-out">COD order confirmed · Ships today</div><p class="uc-b in uc-wa"><small>WhatsApp confirmation</small>Hi Neha, your COD order is confirmed. Track it here once it ships.</p></div></div></div><div class="pr-uc-body"><h3>COD confirmation &amp; cart recovery</h3><p>Confirm COD orders and addresses to cut RTO, or call to recover abandoned carts.</p>
<ol class="uc-flow" aria-label="Flow"><li><b>1</b>AI call</li><span class="uc-arr" aria-hidden="true">&rarr;</span><li><b>2</b>COD order confirmed</li><span class="uc-arr" aria-hidden="true">&rarr;</span><li><b>3</b>WhatsApp confirmation</li></ol>
<div class="uc-clip" data-dur="0:31"><button type="button" class="uc-play" aria-label="Play D2C and e-commerce voice sample"><svg class="i-play" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg><svg class="i-pause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4.5" height="14" rx="1.2"/><rect x="13.5" y="5" width="4.5" height="14" rx="1.2"/></svg></button><span class="uc-lbl"><b>Hear a sample D2C &amp; e-commerce call</b><span class="uc-st">Tap to play</span></span><span class="uc-wave" aria-hidden="true"><i style="height:18%"></i><i style="height:54%"></i><i style="height:64%"></i><i style="height:39%"></i><i style="height:91%"></i><i style="height:41%"></i><i style="height:35%"></i><i style="height:51%"></i><i style="height:47%"></i><i style="height:77%"></i><i style="height:31%"></i><i style="height:65%"></i><i style="height:19%"></i><i style="height:53%"></i><i style="height:67%"></i><i style="height:38%"></i><i style="height:92%"></i><i style="height:39%"></i><i style="height:35%"></i><i style="height:54%"></i><i style="height:45%"></i><i style="height:79%"></i><i style="height:29%"></i><i style="height:65%"></i><i style="height:21%"></i><i style="height:52%"></i><i style="height:70%"></i><i style="height:36%"></i><i style="height:94%"></i><i style="height:36%"></i><i style="height:34%"></i><i style="height:56%"></i><i style="height:44%"></i><i style="height:81%"></i><i style="height:27%"></i><i style="height:65%"></i><i style="height:22%"></i><i style="height:51%"></i><i style="height:72%"></i><i style="height:35%"></i><i style="height:94%"></i><i style="height:39%"></i><i style="height:34%"></i><i style="height:59%"></i></span><span class="uc-time">0:31</span><audio preload="none" src="<?php echo za_asset( 'audio/ai-voice-d2c-ecommerce.wav' ); ?>"></audio></div>
<blockquote class="uc-tr"><p><b>AI:</b> Hi Neha, confirming your COD order of Rs. 1,499. Is the address correct?</p><p><b>Lead:</b> Yes, deliver to Adajan.</p><p><b>AI:</b> Thank you, your order is confirmed and will ship today.</p></blockquote></div></div>
    </div>
  </div>
</section>

<section class="pr-sec">
  <div class="container wrap">
    <div class="head center"><span class="eyebrow">FAQ</span><h2>Questions, answered.</h2></div>
    <div class="faq"><details><summary>What does the AI voice agent do on a call?</summary><p>It calls a new lead within seconds, asks the qualifying questions you set, and books a visit or demo when the lead is ready. Your team does not have to dial first.</p></details><details><summary>What do we get once the call ends?</summary><p>A summary of the call is added to your shared inbox. If a visit or demo was booked, the lead also gets a WhatsApp confirmation, and your team continues from the summary.</p></details><details><summary>Is AI Calls available to everyone yet?</summary><p>Not yet. AI Calls is new and in early access. Book a demo and our team will confirm availability and details for your business.</p></details></div>
  </div>
</section>

<section class="pr-sec pr-cta">
  <div class="container wrap">
    <div class="final">
      <div style="position:relative;z-index:1">
        <h2>See AI Calls <em>on your own use case.</em></h2>
        <p>Book a 1-on-1 demo and we will show it with your business in mind.</p>
        <div class="hero-ctas" style="justify-content:flex-start">
          <a class="btn btn-green" href="https://cal.com/11za-demo/30min">Get early access →</a>
          <a class="btn btn-line" href="https://wa.me/919726654060">Chat on WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>