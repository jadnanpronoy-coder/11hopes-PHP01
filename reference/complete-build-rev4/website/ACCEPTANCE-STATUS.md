# 11HOPES Acceptance Status — 18 December 2026

## Implemented in source
- [x] Email/password registration and sign-in integration wired to Supabase Auth.
- [x] Google OAuth sign-in integration wired; requires Google Cloud + Supabase provider configuration.
- [x] Email verification and password-reset flows wired.
- [x] Automatic profile creation SQL trigger.
- [x] User profile read/update flow.
- [x] Developer application flow with pending state.
- [x] Admin-only approve/reject RPC guarded by JWT app_metadata role.
- [x] RLS policies for profiles, developer applications and enquiries.
- [x] WhatsApp general message for ordinary buttons; form-specific structured message after DB save.
- [x] London and Bangladesh clocks with seconds in a top utility strip.
- [x] Contact and consultation enquiry database insert flow.
- [x] Existing 11 service detail pages retain their scope content and service-specific contact links.
- [x] Responsive platform layer and reduced-motion handling.
- [x] Ten locale identifiers registered; Arabic and Urdu RTL metadata.

## Owner setup required before live acceptance
- [ ] Create and configure the Supabase project; run both SQL scripts.
- [ ] Add Supabase URL and public anon/publishable key to `js/supabase-config.js`.
- [ ] Enable email confirmations and configure production SMTP.
- [ ] Configure Google OAuth credentials and allowed redirect URLs.
- [ ] Set the owner account's `app_metadata.role` to `admin` in Supabase Dashboard.
- [ ] Create the private profile-avatars bucket if avatar storage is enabled.
- [ ] Deploy to Cloudflare Pages and test on the production domain.
- [ ] Add Turnstile/CAPTCHA or a rate-limited server-side submission endpoint before accepting public traffic.

## Not yet signed off
- Full page-by-page Bengali and English translation is not complete; the current native dictionary covers shared UI labels and navigation. The other eight locale modules are registered scaffolds, not finished translations.
- Browser/device visual QA and live end-to-end tests cannot be completed until the site is deployed and connected to the owner's backend/OAuth credentials.
- Performance scores/Core Web Vitals have not been measured on the production deployment.
