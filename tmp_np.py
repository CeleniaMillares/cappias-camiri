from pathlib import Path
p=Path(r'resources\views\admin\productos\index.blade.php')
for i,l in enumerate(p.read_text(encoding='utf-8').splitlines(),1):
    if 'Nuevo Producto' in l:
        for j in range(max(1,i-2), i+3):
            print(j, p.read_text(encoding="utf-8").splitlines()[j-1])
        break
