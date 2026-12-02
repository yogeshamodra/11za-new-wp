/* About page: header shadow + count-up stats. */
const hdr=document.getElementById('top');
addEventListener('scroll',()=>hdr.classList.toggle('scrolled',scrollY>20),{passive:true});

/* count-up stats */
(function(){
  const els=document.querySelectorAll('[data-count]');
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(reduce||!('IntersectionObserver' in window)) return;
  const io=new IntersectionObserver(es=>es.forEach(e=>{
    if(!e.isIntersecting) return;
    const el=e.target; io.unobserve(el);
    const end=+el.dataset.count, suf=el.dataset.suffix||'', t0=performance.now();
    const step=t=>{const p=Math.min(1,(t-t0)/1400); el.textContent=Math.round(end*(1-Math.pow(1-p,3))).toLocaleString('en-IN')+suf; if(p<1) requestAnimationFrame(step);};
    requestAnimationFrame(step);
  }),{threshold:.4});
  els.forEach(el=>{el.textContent='0'+(el.dataset.suffix||''); io.observe(el);});
})();

/* team cards: fade/slide in one after another */
(function(){var m=document.querySelectorAll(".ab-team .member");if(!m.length)return;
if(!("IntersectionObserver" in window)||matchMedia("(prefers-reduced-motion: reduce)").matches)return;
m.forEach(function(el,i){el.classList.add("m-pre");el.style.transitionDelay=(i*120)+"ms";});
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.remove("m-pre");io.unobserve(e.target);}});},{threshold:.2});
m.forEach(function(el){io.observe(el);});})();

/* founder card: reveal on scroll */
(function(){var f=document.querySelector(".ab-founder");if(!f)return;
if(!("IntersectionObserver" in window)||matchMedia("(prefers-reduced-motion: reduce)").matches)return;
f.classList.add("fo-pre");
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){f.classList.remove("fo-pre");io.disconnect();}});},{threshold:.25});
io.observe(f);})();
