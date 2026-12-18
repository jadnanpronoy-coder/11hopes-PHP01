# Codespaces setup

Open the folder in GitHub Codespaces and run:

```bash
cp .env.example .env
php -S 0.0.0.0:8000 -t public public/index.php
```

Forward port 8000 as a browser preview. Ensure `storage/` is writable. The project uses no Composer dependencies for the core PHP site.
