/* Play/pause for the sample call on solution pages (one clip plays at a time). */
(function () {
  var clips = document.querySelectorAll('.re-aic-clip');
  if (!clips.length) return;
  function fmt(s) { s = Math.floor(s); return Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2); }
  clips.forEach(function (c) {
    var a = c.querySelector('audio'), b = c.querySelector('.re-aic-btn'),
        st = c.querySelector('.re-aic-st'), tm = c.querySelector('.re-aic-time'), dur = c.getAttribute('data-dur');
    b.addEventListener('click', function () {
      if (!a.paused) { a.pause(); return; }
      document.querySelectorAll('audio').forEach(function (o) { if (o !== a) o.pause(); });
      a.play().catch(function () {});
    });
    a.addEventListener('play', function () { c.classList.add('playing'); st.textContent = 'Playing…'; });
    a.addEventListener('pause', function () { c.classList.remove('playing'); st.textContent = 'Tap to play'; });
    a.addEventListener('ended', function () { tm.textContent = dur; });
    a.addEventListener('loadedmetadata', function () { if (isFinite(a.duration)) { dur = fmt(a.duration); tm.textContent = dur; } });
    a.addEventListener('timeupdate', function () { if (a.duration) tm.textContent = fmt(a.currentTime) + ' / ' + dur; });
    a.addEventListener('error', function () { st.textContent = 'Sample coming soon'; b.disabled = true; });
  });
})();
