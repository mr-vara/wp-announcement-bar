(() => {
  const DEFAULT_KEY = 'wp_announcement_bar_dismissed';
  const DEFAULT_TTL_MS = 24 * 60 * 60 * 1000; // 24 hours.
  const HIDDEN_CLASS = 'wp-announcement-bar--hidden';

  const bar = document.querySelector('.wp-announcement-bar');
  if (!bar) return;

  const btn = bar.querySelector('.wp-announcement-bar__close');
  const key = (btn && btn.dataset.dismissKey) || DEFAULT_KEY;
  const ttl = (btn && parseInt(btn.dataset.dismissTtl, 10)) || DEFAULT_TTL_MS;

  // Returns the stored expiry timestamp when the dismissal is still valid, 0 otherwise.
  const getDismissedExpiry = () => {
    try {
      const raw = window.localStorage.getItem(key);
      if (raw === null) return 0;
      const expiry = parseInt(raw, 10);
      if (!Number.isNaN(expiry) && expiry > Date.now()) return expiry;
      window.localStorage.removeItem(key); // Expired or invalid: show the bar again.
    } catch (e) { /* Storage unavailable: fall back to showing the bar. */ }
    return 0;
  };

  if (getDismissedExpiry() > 0) {
    bar.classList.add(HIDDEN_CLASS);
    return;
  }

  if (btn) {
    btn.addEventListener('click', () => {
      bar.classList.add(HIDDEN_CLASS);
      try {
        window.localStorage.setItem(key, String(Date.now() + ttl));
      } catch (e) { /* Storage unavailable: bar stays hidden for this view only. */ }
    });
  }
})();
