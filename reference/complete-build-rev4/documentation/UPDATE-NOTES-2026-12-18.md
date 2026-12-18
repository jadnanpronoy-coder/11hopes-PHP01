# 11HOPES website update notes — 18 Dec 2026

- Replaced legacy public contact email references with 11hopes.bd@gmail.com throughout website HTML/JS.
- Added a dedicated responsive account access page at `website/pages/login.html` with User/Developer modes, sign-in/create-account UI, and profile placeholder.
- Added tailored service-fit / delivery-scope sections to all 11 solution pages. These are illustrative scopes, not published prices or claims of live products.
- Added responsive layout refinements and reduced-motion support.

## Authentication limitation
The supplied project is a static HTML/CSS/JS site and `backend/README.md` confirms no implemented backend. The account page is therefore a front-end preview only. It does not create real accounts, authenticate identities, store passwords, or provide secure sessions. Before production login, connect a secure authentication provider/backend, database, email verification, password reset, role-based access control, and server-side authorization. Do not collect real passwords on the preview page.

## Contact links
Email links use `mailto:11hopes.bd@gmail.com`; this opens the visitor's configured email application. Phone links use `tel:` and messaging links remain as supplied.
