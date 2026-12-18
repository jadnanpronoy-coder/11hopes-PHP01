# V3 Component & Interaction System

## Shared visual tokens
The V3 stylesheet defines a small set of brand tokens for violet, cyan, ink, glass panels, border color, shadow and easing. It intentionally layers over existing page-specific styles instead of replacing their layouts.

## Navigation
Existing `data-header`, `data-nav` and `data-nav-toggle` hooks are used. The V3 script manages expanded state, Escape handling, outside-click dismissal and close-on-navigation. CSS handles sticky glass treatment, hover underline, active link state and CTA sheen.

## Footer
A large `footer-spotlight` CTA is present on the homepage and is added to other standalone pages where absent. Existing footer grids remain in place.

## Motion and accessibility
Reveal effects are activated only after JavaScript initializes, so content remains visible without JavaScript. IntersectionObserver removes itself from elements after reveal. `prefers-reduced-motion` disables non-essential movement. Focus-visible outlines are provided for keyboard users.

## Maintenance
- Add new shared design tokens to `website/css/v3-design-system.css`.
- Add global behavior to `website/js/v3-interactions.js` only when it is safe across every page.
- Keep page-specific behavior in the relevant page or feature module.
- Avoid adding dependencies for simple UI behavior.
