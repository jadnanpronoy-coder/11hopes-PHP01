#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
find "$ROOT" -path "$ROOT/reference" -prune -o -name '*.php' -type f -print0 | xargs -0 -n1 php -l
find "$ROOT/public/js" -name "*.js" -type f -print0 | xargs -0 -n1 node --check
python3 "$ROOT/scripts/validate-project.py"
echo "Validation complete."
