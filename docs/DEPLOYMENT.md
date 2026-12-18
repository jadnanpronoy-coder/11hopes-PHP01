# Deployment and environment notes

## A. PHP application (Codespaces / PHP hosting)

1. Use PHP 8.2 or newer.
2. Set the web document root to `public/`.
3. Enable URL rewriting (`public/.htaccess`) on Apache, or route all non-file requests to `public/index.php` in the selected web server.
4. Copy `.env.example` to `.env` and configure the environment values.
5. Make `storage/` writable by the PHP worker and keep it outside the public document root.
6. Enable PDO_SQLite for the SQLite persistence path where possible. Without it, the app uses a locked JSON file for the inquiry MVP.
7. Configure a production mail transport; PHP `mail()` is only an optional host-dependent notification attempt.
8. Configure an admin username and a password hash generated with `password_hash()`. The dashboard is disabled until the hash is supplied.
9. Enforce HTTPS, backups, server logging, rate limiting / CAPTCHA and a personal-data retention policy.

## B. Cloudflare Pages

The supplied Cloudflare Pages package is a static HTML/CSS/JS website. Cloudflare Pages static hosting does not execute PHP. The PHP application must run on a PHP-capable origin. If Cloudflare is used in front of the PHP app, configure an origin/reverse-proxy arrangement supported by the chosen Cloudflare product. Alternatively, build and maintain a separate Workers/Pages Functions backend; do not upload this PHP app to static Pages and assume it will run.

## C. Supabase account integration

The supplied Supabase SQL and browser module remain preserved. Configure the Supabase URL and public anon/publishable key only after the owner creates the project and applies the SQL scripts. Never place a service-role key in browser code. Email SMTP, Google OAuth, redirect URLs, admin metadata, RLS and storage buckets require owner configuration and separate production testing.
