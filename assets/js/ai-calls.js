/* AI Calls page: hero voice player and use-case sample clips. */
(function(){
  var a=document.getElementById('vcAudio'),card=document.getElementById('voiceCard'),
      btn=document.getElementById('vcPlay'),fill=document.getElementById('vcFill'),
      bar=document.getElementById('vcBar'),cur=document.getElementById('vcCur'),dur=document.getElementById('vcDur');
  if(!a)return;
  function f(s){s=Math.floor(s||0);return Math.floor(s/60)+':'+('0'+s%60).slice(-2);}
  btn.addEventListener('click',function(){a.paused?a.play():a.pause();});
  a.addEventListener('play',function(){card.classList.add('playing');btn.setAttribute('aria-label','Pause voice sample');});
  a.addEventListener('pause',function(){card.classList.remove('playing');btn.setAttribute('aria-label','Play voice sample');});
  a.addEventListener('ended',function(){card.classList.remove('playing');fill.style.width='0';cur.textContent='0:00';});
  a.addEventListener('loadedmetadata',function(){dur.textContent=f(a.duration);});
  a.addEventListener('timeupdate',function(){
    cur.textContent=f(a.currentTime);
    if(a.duration)fill.style.width=(a.currentTime/a.duration*100)+'%';
  });
  bar.addEventListener('click',function(e){
    if(!a.duration)return;
    var r=bar.getBoundingClientRect();a.currentTime=a.duration*((e.clientX-r.left)/r.width);
  });
  bar.addEventListener('keydown',function(e){
    if(!a.duration)return;
    if(e.key==='ArrowRight')a.currentTime=Math.min(a.duration,a.currentTime+5);
    if(e.key==='ArrowLeft')a.currentTime=Math.max(0,a.currentTime-5);
  });
  a.load();
})();
(function(){
  var clips=document.querySelectorAll('.uc-clip');
  clips.forEach(function(c){
    var a=c.querySelector('audio'),b=c.querySelector('.uc-play'),w=c.querySelector('.uc-wave'),tm=c.querySelector('.uc-time'),dur=tm.textContent,st=c.querySelector('.uc-st');var bs=w.children;function setP(r){var n=Math.round(r*bs.length);for(var i=0;i<bs.length;i++)bs[i].classList.toggle('on',i<n);}function fmt(s){s=Math.round(s);return Math.floor(s/60)+':'+('0'+s%60).slice(-2);}
    b.addEventListener('click',function(){
      if(!a.paused){a.pause();return;}
      document.querySelectorAll('audio').forEach(function(o){if(o!==a)o.pause();});
      a.play().catch(function(){});
    });
    a.addEventListener('play',function(){c.classList.add('playing');st.textContent='Playing…';});
    a.addEventListener('pause',function(){c.classList.remove('playing');st.textContent='Tap to play';});
    a.addEventListener('ended',function(){setP(0);tm.textContent=dur;});
    a.addEventListener('loadedmetadata',function(){if(isFinite(a.duration))dur=fmt(a.duration);tm.textContent=dur;});
    a.addEventListener('timeupdate',function(){if(a.duration){setP(a.currentTime/a.duration);tm.textContent=fmt(a.currentTime)+' / '+dur;}});
    a.addEventListener('error',function(){c.classList.add('na');st.textContent='Sample coming soon';b.disabled=true;});
  });
  var main=document.getElementById('vcAudio');
  if(main)main.addEventListener('play',function(){clips.forEach(function(c){c.querySelector('audio').pause();});});
})();
