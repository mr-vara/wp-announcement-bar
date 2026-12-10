(() => {
  const key = 'wp_announcement_bar_dismissed';
  const bar = document.querySelector('.wp-announcement-bar');
  if (!bar) return;
  try {
    if (window.sessionStorage.getItem(key) === '1') {
      bar.remove();
      return;
    }
  } catch (e) { /* storage unavailable */ }
  const btn = bar.querySelector('.wp-announcement-bar__dismiss');
  if (btn) {
    btn.addEventListener('click', () => {
      bar.remove();
      try { window.sessionStorage.setItem(key, '1'); } catch (e) { /* ignore */ }
    });
  }
})();
