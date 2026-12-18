# 11HOPES Website — Build & Launch Guide

## Included in this build
- Responsive design layer and fixed London/Bangladesh clock strip (seconds included).
- Native language selector limited to the agreed ten locales; initial English/Bengali UI dictionary.
- Supabase Auth integration: email/password, Google OAuth, email verification, password reset, session handling.
- Automatic profile creation through an Auth database trigger.
- User profile editing and developer application workflow.
- Admin-only developer approval/rejection RPC using `app_metadata.role=admin`.
- Contact/consultation enquiry persistence and a form-specific WhatsApp message. Ordinary WhatsApp links use the general prefilled message.
- Database schema and RLS policies in `supabase/`.

## Required owner setup (cannot be completed from a static ZIP)
1. Create a Supabase project owned by 11HOPES.
2. In SQL Editor, run `supabase/001_initial_schema.sql`.
3. Create a PRIVATE Storage bucket named `profile-avatars` if profile image uploads are enabled; then run `supabase/002_profile_storage.sql`.
4. In Authentication > URL Configuration, set Site URL to `https://11hopes.com` and add `https://11hopes.com/pages/login.html` plus your Cloudflare Pages preview URL(s) to Redirect URLs. Configure a production SMTP provider for reliable verification and password-reset emails; the default test mail service is not a production mail system.
5. In Authentication > Providers, enable Email and Google. Configure Google OAuth credentials in Google Cloud Console and the callback URL shown by Supabase. Require email confirmation.
6. Put the project's URL and anon/publishable key into `js/supabase-config.js`. This browser key is public by design; never put a `service_role` key or database password in website files. RLS is mandatory.
7. Create the owner account using the registration page. From Supabase Dashboard > Authentication > Users, open that account and set **app_metadata** to `{"role":"admin"}`. Never set this in user-editable metadata. Sign out and back in.
8. Deploy the `website/` directory as the Cloudflare Pages project root. Set a production domain and HTTPS.
9. Set Cloudflare Pages root directory to `website` when the repository root is `11HOPES-FULL-PROJECT`; if you place the website contents directly at repository root, use `/`. No build command is needed and the output directory is `/`. The `_headers` file supplies baseline security headers.
10. Test signup, verification link, password reset, Google OAuth, profile trigger/edit, developer application, admin review, contact submission and WhatsApp handoff.

## Security notes
- Supabase client uses the public anon/publishable key only. Privileged approval is protected by a Postgres function checking JWT `app_metadata.role`.
- Do not expose service-role credentials in client JavaScript.
- Before production, add CAPTCHA/Turnstile and/or a server-side rate-limited Edge Function for anonymous enquiry submission. Add a retention policy and privacy notice for submitted personal data.
- A WhatsApp link cannot send a message silently. The website saves the enquiry first, opens WhatsApp with the structured message, and the visitor must press Send.
- Profile photo bucket is private; generate signed URLs from an authenticated context before enabling avatar display.

## Language coverage status
The ten locale modules are present and the native switcher is wired. The initial dictionary covers common platform UI. The remaining eight locales are scaffolds, and full page-by-page Bengali/English translation plus the other eight translations remains a content task before the acceptance criterion “entire website” can be signed off.

## Final verification
The archive is a source build, not a live deployment. Live authentication, email delivery, Google OAuth, database writes and administrator review cannot be verified until the project owner supplies and configures the Supabase project and Google OAuth credentials.
