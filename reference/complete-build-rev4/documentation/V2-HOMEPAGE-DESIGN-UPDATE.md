# 11HOPES V2 — Homepage Interface Update

## Design direction
A premium dark technology interface using the existing violet/cyan brand accents, glass surfaces, restrained gradients and editorial spacing. Existing copy, original embedded logo artwork and supplied media are retained.

## Navigation
- Sticky glass header with blur, translucent layered background and luminous divider.
- Stronger logo hover response.
- Individual nav items with gradient surface, animated underline and subtle lift/tilt.
- Primary CTA with a moving highlight sweep.
- Desktop pointer response is limited to a few pixels to avoid layout instability.
- Mobile navigation continues to use the existing responsive menu and gains close-on-link, outside-click and Escape-key behavior.
- Header gains a compact scrolled state.

## Homepage motion
- Gentle entrance motion for hero content.
- Small CTA hover lift.
- Optional reveal transitions for existing content cards using IntersectionObserver.
- All non-essential motion is disabled or minimized under `prefers-reduced-motion`.

## Footer
- Added a large editorial call-to-action panel above the existing footer columns.
- Expanded visual treatment with a subtle grid, ambient violet/cyan lighting and clearer column hierarchy.
- Existing solution, company and contact links are preserved.

## Scope and QA
The V2 styling is scoped to the homepage (`website/index.html`). Other pages remain unchanged to preserve their existing design and content. The homepage HTML was parsed, 58 local links were checked with no missing targets, and the added JavaScript passed Node syntax validation. A live browser/device visual test and production deployment were not performed.
