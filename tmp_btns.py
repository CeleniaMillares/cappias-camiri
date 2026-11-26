from pathlib import Path
old = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-semibold text-sm transition-colors'
new = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-md font-semibold text-xs transition-colors'
base = Path(r'resources\views\admin')
count = 0
for p in base.rglob('*.blade.php'):
    s = p.read_text(encoding='utf-8')
    if old in s:
        p.write_text(s.replace(old, new), encoding='utf-8', newline='\n')
        count += 1
print(count)
