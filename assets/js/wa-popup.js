/* Shared WhatsApp chat popup + floating button. Included on every page. */
(function () {
  var cs = document.currentScript;
  var base = cs && cs.src ? cs.src.split('?')[0].split('#')[0].replace('js/wa-popup.js', '') : 'assets/';
  var CSS = ".wa-pop{position:fixed;right:calc(18px + env(safe-area-inset-right,0px));bottom:calc(158px + env(safe-area-inset-bottom,0px));z-index:51;width:340px;max-width:calc(100vw - 36px);background:#fff;border-radius:16px;box-shadow:0 12px 40px rgba(0,0,0,.28);overflow:hidden;opacity:0;visibility:hidden;transform:translateY(14px);transform-origin:bottom right;transition:opacity .25s,transform .25s,visibility .25s}\n  .wa-pop.open{opacity:1;visibility:visible;transform:none}\n  .wa-pop-head{background:#075E54;color:#fff;padding:16px 18px;display:flex;align-items:center;gap:12px}\n  .wa-pop-av{width:42px;height:42px;border-radius:50%;background:#fff;color:#075E54;display:flex;align-items:center;justify-content:center;flex:none}\n  .wa-pop-av img{width:28px;height:28px;object-fit:contain}\n  .wa-pop-head b{display:block;font-size:17px;line-height:1.2}\n  .wa-pop-head small{font-size:12px;font-weight:600}\n  .wa-pop-x{margin-left:auto;display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;text-decoration:none}\n  .wa-pop-x:hover{background:rgba(255,255,255,.18)}\n  .wa-pop-close{display:flex;align-items:center;justify-content:center;width:36px;height:36px;border:0;border-radius:50%;background:none;cursor:pointer;padding:0}\n  .wa-pop-close:hover{background:rgba(255,255,255,.18)}\n  .wa-pop-body{background:#E8DFD3 radial-gradient(rgba(0,0,0,.05) 1px,transparent 1px) 0 0/14px 14px;padding:16px 14px 70px}\n  .wa-pop-msg{background:#fff;border-radius:10px;border-top-left-radius:2px;padding:10px 14px;max-width:90%;box-shadow:0 1px 2px rgba(0,0,0,.12);color:#222;font-size:15px;line-height:1.4}\n  .wa-pop-msg+.wa-pop-msg{margin-top:10px}\n  .wa-pop-msg.wa-pop-me{background:#D9FDD3;border-radius:10px;border-top-right-radius:2px;margin-left:auto}\n  .wa-pop-tick{color:#53BDEB;font-size:12px;margin-left:8px;letter-spacing:-3px}\n  .wa-pop-msg b{display:block;color:#777;font-size:14px;margin-bottom:4px}\n  .wa-pop-foot{padding:16px 18px 10px;text-align:center;background:#fff}\n  .wa-pop-btn{display:block;background:#09AF72;color:#fff;font-weight:700;font-size:17px;padding:10px;border-radius:10px;text-decoration:none}\n  .wa-pop-btn:hover{background:#08A06A}\n  .wa-pop-by{margin-top:10px;font-size:12px;color:#666}\n  .wa-pop-by i{color:#09AF72;font-weight:700}";
  var HTML = "<div class=\"wa-pop\" id=\"waPop\" role=\"dialog\" aria-label=\"Chat with 11ZA\">\n  <div class=\"wa-pop-head\">\n    <div class=\"wa-pop-av\"><img src=\"__B__images/11ZA_logo.png\" alt=\"11ZA\" width=\"28\" height=\"28\"></div>\n    <div><b>11ZA</b><small>online</small></div>\n    <a class=\"wa-pop-x wa-pop-call\" href=\"tel:+919726654060\" aria-label=\"Call 11ZA\"><svg width=\"22\" height=\"22\" viewBox=\"0 0 24 24\" fill=\"#fff\" aria-hidden=\"true\"><path d=\"M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z\"/></svg></a>\n    <button type=\"button\" class=\"wa-pop-close\" id=\"waPopX\" aria-label=\"Close\"><svg width=\"20\" height=\"20\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"#fff\" stroke-width=\"2.4\" stroke-linecap=\"round\" aria-hidden=\"true\"><path d=\"M6 6l12 12M18 6L6 18\"/></svg></button>\n  </div>\n  <div class=\"wa-pop-body\">\n    <div class=\"wa-pop-msg wa-pop-me\">I want to book demo with 11ZA<span class=\"wa-pop-tick\">&#10003;&#10003;</span></div>\n    <div class=\"wa-pop-msg\"><b>11ZA</b>Yes! Click the button below and chat with us.</div>\n  </div>\n  <div class=\"wa-pop-foot\">\n    <a class=\"wa-pop-btn\" target=\"_blank\" rel=\"noopener\" href=\"https://wa.me/919726654060?text=Hey%2C%20I%20want%20to%20book%20demo%20with%2011ZA\">Start chat</a>\n    <div class=\"wa-pop-by\">&#9889; by <i>11ZA</i></div>\n  </div>\n</div>";

  function init() {
    if (document.getElementById('waPop')) return;
    var st = document.createElement('style');
    st.textContent = CSS;
    document.head.appendChild(st);
    var wrap = document.createElement('div');
    wrap.innerHTML = HTML.split('__B__').join(base);
    document.body.appendChild(wrap.firstChild);

    var pop = document.getElementById('waPop');
    var btn = document.querySelector('.wa-float');
    if (!btn) {
      btn = document.createElement('a');
      btn.className = 'wa-float';
      btn.href = 'https://wa.me/919726654060';
      btn.setAttribute('aria-label', 'Chat with 11ZA on WhatsApp');
      document.body.appendChild(btn);
    }
    btn.innerHTML = '<img src="' + base + 'images/whatsapp.png" alt="" width="40" height="40" style="width:100%;height:100%;border-radius:50%;display:block">';

    // The full chat box opens ONLY when the visitor clicks the button.
    var bub = null;
    function hideBubble() { if (bub) { bub.classList.remove('open'); } }
    function markSeen() { try { sessionStorage.setItem('waBubbleSeen', '1'); } catch (err) {} }
    btn.addEventListener('click', function (e) { e.preventDefault(); hideBubble(); markSeen(); pop.classList.toggle('open'); });
    document.getElementById('waPopX').addEventListener('click', function () { pop.classList.remove('open'); });

    // Optional gentle prompt: a small bubble next to the button after 30s
    // (hidden for the session once dismissed or after the chat is opened).
    var seen = false;
    try { seen = sessionStorage.getItem('waBubbleSeen') === '1'; } catch (err) {}
    if (!seen) {
      var bst = document.createElement('style');
      bst.textContent = '.wa-bub{position:fixed;right:calc(86px + env(safe-area-inset-right,0px));bottom:calc(96px + env(safe-area-inset-bottom,0px));z-index:50;display:flex;align-items:center;gap:8px;background:#fff;color:#0B1B3A;font:600 14px/1.3 sans-serif;padding:10px 12px 10px 16px;border-radius:14px;box-shadow:0 8px 24px rgba(0,0,0,.2);max-width:calc(100vw - 110px);opacity:0;visibility:hidden;transform:translateY(8px);transition:opacity .25s,transform .25s,visibility .25s}.wa-bub.open{opacity:1;visibility:visible;transform:none}.wa-bub span{cursor:pointer}.wa-bub button{border:0;background:none;font-size:20px;line-height:1;cursor:pointer;color:#6b7a90;padding:0 4px}';
      document.head.appendChild(bst);
      setTimeout(function () {
        if (pop.classList.contains('open')) return;
        bub = document.createElement('div');
        bub.className = 'wa-bub';
        bub.innerHTML = '<span>Need help? Chat with us on WhatsApp</span><button type="button" aria-label="Dismiss">&times;</button>';
        document.body.appendChild(bub);
        setTimeout(function () { bub.classList.add('open'); }, 50);
        bub.querySelector('span').addEventListener('click', function () { btn.click(); });
        bub.querySelector('button').addEventListener('click', function () {
          hideBubble();
          try { sessionStorage.setItem('waBubbleSeen', '1'); } catch (err) {}
        });
      }, 30000);
    }
  }
  if (document.readyState === 'complete') init();
  else window.addEventListener('load', init);
})();
