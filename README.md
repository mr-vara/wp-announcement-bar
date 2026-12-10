# WP Announcement Bar

A lightweight WordPress plugin that displays a customizable site-wide announcement and maintenance banner (`wp_body_open`), with an Admin settings page (**Settings → Announcement Bar**) and a public REST status endpoint (`GET /wp-json/announcement-bar/v1/status`).

## Local development

```bash
composer install
composer test
composer lint
```

## Software Factory integration

- **Checks:** `.factory/checks.yml` (PHP 8.3 syntax lint + PHPUnit)
- **AI Review:** `.factory/review.md`
- **Merge Policy:** `.factory/merge-policy.yml`
- **Post-Release Verification:** `.factory/smoke.yml` (`product: wordpress-plugin` — downloads the published R2 `.zip`, installs & activates it in a WordPress Playground sandbox, verifies the live banner, and captures a screenshot)
