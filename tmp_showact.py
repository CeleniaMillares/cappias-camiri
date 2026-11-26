from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
start=s.index('<!-- Acciones exclusivas de la Directiva -->')
end=s.index('</td>', start)+5
print(s[start:end])
