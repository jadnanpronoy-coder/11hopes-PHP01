# 11HOPES Website Build

This project contains the custom 11HOPES website source in `website/`.

## Cloudflare Pages
- Framework preset: None
- Build command: leave blank
- Build output directory: `/`
- Root directory: `website` (if the repository root is this project folder)
- If you copy the contents of `website/` directly into the repository root, use `/` as the root directory.

Before production, follow `website/SETUP-GUIDE.md` and run the SQL files in `website/supabase/` in your own Supabase project. Never commit a service-role key or database password.
