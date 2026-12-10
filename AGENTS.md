# Agent Guidelines — WP Announcement Bar

- Target **PHP 8.1+** (sandbox runs PHP 8.3). Keep zero external runtime dependencies.
- Always escape HTML output (`esc_html`, `esc_attr`, `esc_url` with safe fallbacks for unit tests).
- Never trust raw user input in `Settings::sanitize()`; validate URL schemes (`http`/`https` only) and allowlisted styles.
- Every bug fix or feature must include PHPUnit tests under `tests/`. For bugs, prove the test fails before the fix and passes after.
- Keep `wp-announcement-bar.php` and `includes/` cleanly separated so unit tests run fast without needing a MySQL server.
