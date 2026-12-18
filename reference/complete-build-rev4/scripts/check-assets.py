#!/usr/bin/env python3
"""Inventory website assets and report empty files and exact duplicate content."""
from pathlib import Path
from collections import defaultdict
import hashlib
ROOT=Path(__file__).resolve().parents[1]/"website"/"assets"
if not ROOT.exists():
    print("No website/assets directory found."); raise SystemExit(0)
groups=defaultdict(list); empty=[]
files=[p for p in ROOT.rglob("*") if p.is_file()]
for p in files:
    data=p.read_bytes()
    if not data: empty.append(p)
    groups[hashlib.sha256(data).hexdigest()].append(p)
duplicates=[items for items in groups.values() if len(items)>1]
print(f"Asset files: {len(files)}")
print(f"Empty files: {len(empty)}")
for p in empty: print("EMPTY:",p.relative_to(ROOT))
print(f"Exact duplicate groups: {len(duplicates)}")
for group in duplicates:
    print("DUPLICATE:",", ".join(str(p.relative_to(ROOT)) for p in group))
if empty: raise SystemExit(1)
