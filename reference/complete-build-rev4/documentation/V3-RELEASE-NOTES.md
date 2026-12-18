# 11HOPES V3 — Unified Website Release

## Release objective
V3 extends the V2 homepage refresh into a consistent presentation layer for the entire supplied website. It introduces one shared CSS design system and one shared, dependency-free JavaScript enhancement file, linked from all HTML pages and component fragments.

## What changed
- Shared premium visual layer: translucent sticky header, refined nav hover states, active-page treatment, luminous CTA sweep, focus-visible styling, selection color, card hover lift and responsive spacing.
- Navigation behavior: accessible open/close state, close on Escape, close after selecting a link, and close on outside click.
- Scroll behavior: compact scrolled header state using requestAnimationFrame and passive scroll listener.
- Motion: optional IntersectionObserver reveals and subtle pointer response on desktop.
- Accessibility: reduced-motion preference respected; keyboard focus indicators added; all motion is progressive enhancement.
- Footer: large editorial CTA added to every standalone content page that did not already have one; original footer content and links remain intact.
- Project organization: shared V3 assets are externalized into dedicated CSS and JS files; page content and original embedded media are retained.

## Files added
- `website/css/v3-design-system.css`
- `website/js/v3-interactions.js`

## Scope
V3 updates the shared interface layer across all supplied HTML pages. It does not invent missing backend services, APIs, products, legal terms, or new source imagery. The existing source-materials directory remains preserved.

## Validation
The release process checks HTML parseability, local href/src references, JavaScript syntax when Node.js is available, CSS brace balance, ZIP integrity, and required project files. A real browser/device visual QA session and production deployment are not claimed.
