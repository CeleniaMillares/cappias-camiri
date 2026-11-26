from pathlib import Path
old='bg-gray-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 inline-flex items-center gap-2'
new='bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 inline-flex items-center gap-2'
base=Path(r"resources\views\admin")
count=0
for p in base.rglob('*.blade.php'):
    s=p.read_text(encoding='utf-8')
    if old in s:
        p.write_text(s.replace(old,new), encoding='utf-8', newline='\n')
        print(p)
        count+=s.count(new)-0
print('files changed',count)
