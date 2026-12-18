#!/usr/bin/env python3
"""Validate that project HTML files are parseable with Python's standard library."""
from pathlib import Path
from html.parser import HTMLParser
ROOT = Path(__file__).resolve().parents[1] / "website"
class Checker(HTMLParser):
    def error(self, message): raise RuntimeError(message)
files = sorted(ROOT.rglob("*.html"))
errors=[]
for path in files:
    try:
        parser=Checker(convert_charrefs=True)
        parser.feed(path.read_text(encoding="utf-8"))
        parser.close()
    except Exception as exc:
        errors.append(f"{path.relative_to(ROOT)}: {exc}")
print(f"Parsed {len(files)} HTML files.")
if errors:
    print("\n".join(errors)); raise SystemExit(1)
print("HTML parse validation passed.")
