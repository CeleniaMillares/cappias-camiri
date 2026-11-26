from pathlib import Path
import re
base=Path(r"resources\views\admin")
pats=set()
for p in base.rglob('*.blade.php'):
    s=p.read_text(encoding='utf-8')
    for m in re.finditer(r'class="([^"]*(?:bg-green-600|bg-blue-600|bg-slate-700|bg-red-600)[^"]*inline-flex[^"]*)"', s):
        pats.add(m.group(1))
for x in sorted(pats):
    print(x)
