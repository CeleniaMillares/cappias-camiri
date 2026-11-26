from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
t=p.read_text(encoding="utf-8")
# find line with Editar
for line in t.splitlines():
    if "> Editar" in line and "bg-blue-600" in line:
        print(line.strip())
        break
