# V6 completion checklist

## Completed
- [x] Simplified homepage navigation and About Us mega menu.
- [x] Retained Solutions navigation.
- [x] Header language selector with 16 choices (Google translation integration).
- [x] US Eastern and Bangladesh live clocks.
- [x] Consultation/project form with next-seven-day date range and half-hour Bangladesh-time choices, 09:00–21:00.
- [x] WhatsApp prefilled message handoff for consultation form.
- [x] Responsive CSS refinements and mobile navigation toggle.
- [x] JavaScript syntax, HTML parsing, local-link and asset validation.

## Not completed — requires external services or additional implementation
- [ ] Secure user and developer authentication, registration, password reset, sessions and authorization.
- [ ] Persistent user/developer profiles and server-side profile-photo uploads.
- [ ] Real-time calendar availability, conflict prevention, booking confirmation and timezone-safe calendar integration.
- [ ] Founder-specific contact form and verified WhatsApp recipient workflow.
- [ ] Backend/email delivery for all contact forms and verified mail/phone destinations across every page.
- [ ] Production-quality human-reviewed translations for all 16 languages (current translation uses Google's third-party automatic translation).
- [ ] Apply and QA the new shared navigation consistently across every standalone HTML page and all 11 solution pages.
- [ ] Browser/device accessibility, security and end-to-end QA on the production hosting environment.

## Handoff instructions
Start with `website/index.html`. V6 additions are `website/js/v6-upgrades.js` and `website/css/v6-upgrades.css`. See `V6-RELEASE-NOTES.md` for integration boundaries. Do not describe authentication, profile persistence, or calendar booking as production-ready until the unchecked items are implemented and tested.
