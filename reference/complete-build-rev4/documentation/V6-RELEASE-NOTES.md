# 11HOPES Website V6 — implementation notes

## Implemented in this V6 package
- Homepage header simplified to Home, About Us (mega menu), and Solutions; removed standalone Products, Portfolio, Brand and Contact header links.
- About Us mega menu links to Contact Us, Products, Portfolio, Brand, About 11HOPES/Our Impact, and Founder.
- Header consultation CTA opens a project/consultation form.
- Consultation form offers the next seven Bangladesh calendar dates and 30-minute slots from 09:00 to 21:00 Bangladesh time. Past slots today are excluded. Submission opens WhatsApp with the form details prefilled for the visitor to send.
- Live US Eastern and Bangladesh clocks in the header.
- About/Solutions menus have click-to-open behavior; mobile menu receives a toggle behavior.
- Existing 16-language selector and Google Website Translator integration retained (English plus 15 other languages). Translation depends on Google's third-party service/network availability.
- Existing login role choices (User/Developer) and local profile-photo preview retained.

## Important integration boundary — not represented as complete
This package is a static website. No server, database, authentication provider, storage service, email delivery service, calendar availability API, or booking backend credentials were included. Therefore:
- Login is a visual/front-end placeholder and does not authenticate or create accounts.
- User/developer profiles are not persisted; profile image preview is local only.
- Consultation times are selectable request preferences, not confirmed calendar availability. WhatsApp opens with a prefilled message; the user must send it.
- Founder contact form workflow has not been connected to a verified recipient/backend.
- Google translation is external and cannot guarantee translation quality or instant availability for every dynamically rendered string.

Before production launch, connect a secure auth service, database/storage, server-side validation, calendar booking/availability, and verified notification destinations. Never collect real passwords in the current static preview.
