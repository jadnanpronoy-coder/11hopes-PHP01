# Deployment Guide

## Site type
The supplied project is a static HTML/CSS/JavaScript website. No server-side runtime is required for the supplied pages.

## Before deployment
1. Run the three validation scripts in `scripts/`.
2. Review contact details, legal copy, external links and form destinations.
3. Confirm that any remote fonts or media are permitted and available.
4. Test the production build on mobile and desktop browsers.
5. Configure HTTPS and the preferred domain at the hosting provider.

## Static hosting
Upload the contents of the `website/` directory to the hosting provider's public web root. Preserve the `pages/`, `solutions/`, `assets/`, `css/` and `js/` paths.

## Important
The `backend/` folder is not an implemented service. Do not advertise payment processing, ERP APIs, authentication or database features as operational unless separately developed and tested.
