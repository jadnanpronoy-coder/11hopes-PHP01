# 11HOPES V5 — Interactive Brand Experience

## What changed
- Added a responsive top-corner language selector with English and 15 additional languages. Translation uses Google's Website Translator script when available; availability and translation quality depend on that external service.
- Added Developer and User login entry points with a shared accessible dialog. These are front-end UI previews only; no credentials are transmitted or stored. A secure authentication backend is required before production login.
- Added a profile dialog with local image preview. Selected profile images are not uploaded or persisted; connect authenticated storage to make profiles account-backed.
- Added an interactive lunar backdrop with zoom buttons, slider, trackpad/wheel and two-finger pinch support.
- Added a floating contact dock for the 11HOPES Facebook page, Messenger, WhatsApp, Instagram and email.
- Added subtle pointer-driven 3D logo movement and additional water-like ambient motion while respecting reduced-motion preferences.
- Expanded the founder narrative with the supplied Chandigarh University CSE, IIT Mandi Data Science Minor, interests, entrepreneurial work at Neerique and 11HOPES, and personal vision.
- Replaced the homepage founder portrait with the newly supplied graduation portrait; preserved the original uploaded image in `source-materials/original-images/`.
- Added Facebook and Instagram links to the homepage footer and retained the full legal/footer navigation.

## Important production boundaries
- Login is a presentation prototype, not an authentication system. Do not enter real credentials until a secure backend, password hashing, session management, CSRF protections, rate limiting and account recovery are implemented.
- Profile photo selection is a browser-local preview, not an upload or saved profile.
- Language switching depends on a third-party translation service and may be blocked by browser extensions, network policy or service availability.
- The moon is a CSS-rendered visual, not a physically accurate astronomical model.
- Social links are the public destinations supplied by the site owner; external platforms control their availability.

## Validation performed
- HTML parser validation across all project HTML files.
- Local file and fragment reference scan.
- Asset existence and empty-file scan.
- JavaScript syntax checks for project scripts.
- ZIP integrity test after packaging.
