#!/usr/bin/env python3
"""Check local href/src references and local HTML fragments."""
from pathlib import Path
from html.parser import HTMLParser
from urllib.parse import urlparse, unquote, urlsplit
ROOT=Path(__file__).resolve().parents[1]/"website"
class Refs(HTMLParser):
    def __init__(self):
        super().__init__(); self.refs=[]
    def handle_starttag(self,tag,attrs):
        attrs=dict(attrs)
        for key in ("href","src","poster"):
            value=attrs.get(key)
            if value: self.refs.append((tag,key,value))
missing=[]; checked=0; fragment_checks=0
html_cache={}
def parse(path):
    if path not in html_cache:
        from html.parser import HTMLParser
        class IDs(HTMLParser):
            def __init__(self): super().__init__(); self.ids=set()
            def handle_starttag(self,tag,attrs):
                a=dict(attrs)
                if a.get("id"): self.ids.add(a["id"])
                if tag=="a" and a.get("name"): self.ids.add(a["name"])
        parser=IDs(); parser.feed(path.read_text(encoding="utf-8")); html_cache[path]=parser.ids
    return html_cache[path]
for file in ROOT.rglob("*.html"):
    parser=Refs(); parser.feed(file.read_text(encoding="utf-8"))
    for tag,key,value in parser.refs:
        value=value.strip()
        if value.startswith(("//","data:","http:","https:","mailto:","tel:","javascript:")): continue
        url=urlsplit(value); path=unquote(url.path)
        if path:
            target=(file.parent/path).resolve()
            if target.is_dir(): target=target/"index.html"
            checked+=1
            if not target.exists(): missing.append((file.relative_to(ROOT),key,value)); continue
        else: target=file
        if url.fragment and target.suffix.lower()==".html" and target.exists():
            fragment_checks+=1
            if unquote(url.fragment) not in parse(target):
                missing.append((file.relative_to(ROOT),"fragment",value))
print(f"Checked {checked} local file references and {fragment_checks} local fragments.")
if missing:
    for item in missing: print("MISSING:",*item)
    raise SystemExit(1)
print("All local references and fragments resolve.")
