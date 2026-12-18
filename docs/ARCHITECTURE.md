# PHP application architecture

- `public/index.php` — front controller, clean URL routing, inquiry POST endpoint and admin access gate.
- `app/bootstrap.php` — session setup, security headers, CSRF, configuration helpers and storage adapters.
- `app/views/layout.php` — shared navigation, language switch, footer, SEO metadata, page shell and reusable inquiry form.
- `app/views/admin*.php` — private admin login, content editor and inquiry dashboard.
- `app/content/` — extracted source page-body fragments; source originals are retained separately.
- `app/data/services.json` — service detail metadata for the eleven service routes.
- `app/data/page-meta.json` — page title and description source metadata.
- `public/assets/` — preserved working copies of the supplied images and logos.
- `public/css/` and `public/js/` — original REV4 frontend assets plus the PHP application's shared presentation and interaction layer; `supabase-config.php` safely emits configured public browser credentials.
- `public/i18n/bn.json` — maintainable English-to-Bengali phrase dictionary for translated interface and source content.
- `database/schema.sql` — SQLite inquiry schema. PDO_SQLite is preferred when available; a locked JSON fallback supports minimal PHP installations.
- `storage/` — private writable persistence location, outside the public document root.
- `reference/` — full supplied source archives extracted and retained.

The custom CMS editor stores allowlisted text settings in private JSON storage; service scope layout and page structure remain code-managed. The PHP website and the supplied Cloudflare Pages static site are separate deployable targets. Traditional PHP execution is not available on Cloudflare Pages static hosting.
