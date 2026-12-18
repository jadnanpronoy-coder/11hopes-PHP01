from pathlib import Path
from html.parser import HTMLParser
import json, sys
root=Path(__file__).resolve().parents[1]
errors=[]
services=json.loads((root/'app/data/services.json').read_text())
if len(services)!=11: errors.append(f'Expected 11 services, found {len(services)}')
class Checker(HTMLParser):
    def __init__(self, path): super().__init__(); self.path=path; self.main_depth=0
    def handle_starttag(self, tag, attrs):
        attrs=dict(attrs)
        if tag=='main':
            self.main_depth+=1
            if self.main_depth>1: errors.append(f'Nested main element remains in {self.path.name}')
        if tag=='img':
            src=attrs.get('src','')
            if src.startswith('/assets/') and not (root/'public'/src.lstrip('/')).exists(): errors.append(f'Missing image {src} in {self.path.name}')
        if tag=='a':
            href=attrs.get('href','')
            if href and not href.startswith(('http://','https://','mailto:','tel:','#','javascript:','/')): errors.append(f'Unmapped relative link {href} in {self.path.name}')
    def handle_endtag(self, tag):
        if tag=='main': self.main_depth=max(0,self.main_depth-1)
for page in (root/'app/content').glob('*.html'):
    try: Checker(page).feed(page.read_text(errors='ignore'))
    except Exception as exc: errors.append(f'HTML parser error in {page.name}: {exc}')
for css in (root/'public/css').rglob('*.css'):
    text=css.read_text(errors='ignore')
    if text.count('{')!=text.count('}'): errors.append(f'Unbalanced CSS braces in {css.relative_to(root)}')
for p in ['public/robots.txt','public/sitemap.xml','public/.htaccess','README.md','docs/SOURCE-INVENTORY.md','docs/QA-REPORT.md']:
    if not (root/p).is_file(): errors.append(f'Missing required file: {p}')
if errors:
    print('\n'.join('ERROR: '+e for e in errors)); sys.exit(1)
print(f'PASS: {len(services)} service definitions; {len(list((root/"app/content").glob("*.html")))} content fragments; assets, links, CSS structure and core docs checked.')
