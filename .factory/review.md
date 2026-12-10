# WordPress Plugin Review Checklist

- Verify all HTML output is properly escaped (`esc_html`, `esc_attr`, `esc_url`).
- Verify admin pages check `current_user_can('manage_options')` and use WordPress Settings API nonces.
- Verify REST endpoints define explicit `permission_callback` and do not leak sensitive data.
- Verify new or changed behaviour is covered by PHPUnit tests under `tests/`.
