#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
python3 "$ROOT/scripts/validate-html.py"
python3 "$ROOT/scripts/check-links.py"
python3 "$ROOT/scripts/check-assets.py"
if command -v node >/dev/null 2>&1; then
  for js_file in "$ROOT"/website/js/*.js; do node --check "$js_file"; done
  echo "All JavaScript syntax checks passed."
else
  echo "Node.js not found; JavaScript syntax check skipped."
fi
echo "Validation complete. Package the project directory with your preferred ZIP utility."
