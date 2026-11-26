from pathlib import Path
# replace only header/create buttons (identified by their text in the same anchor)
old = 'inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors'
new = 'inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-colors'
targets = {
    Path(r'resources\views\admin\productos\index.blade.php'): ['Nuevo Producto'],
    Path(r'resources\views\admin\categorias\index.blade.php'): ['Nueva Categor'],
    Path(r'resources\views\admin\cursos\index.blade.php'): ['Nuevo Curso'],
    Path(r'resources\views\admin\ferias\index.blade.php'): ['Nueva Feria'],
    Path(r'resources\views\admin\usuarios.blade.php'): ['Nuevo Usuario'],
    Path(r'resources\views\admin\socios\index.blade.php'): ['Inscribir Nuevo Socio'],
    Path(r'resources\views\admin\ventas\index.blade.php'): ['Nueva Venta'],
}
for p, labels in targets.items():
    text = p.read_text(encoding='utf-8')
    for lbl in labels:
        # replace in anchor blocks containing label
        # simple: find line containing both old class prefix fragment? easier: replace old in line where next/this has label
        lines = text.splitlines()
        for i,l in enumerate(lines):
            if old in l and (lbl in l or (i+1 < len(lines) and lbl in lines[i+1]) or (i+2 < len(lines) and lbl in lines[i+2])):
                lines[i] = l.replace(old, new)
        text = '\n'.join(lines) + '\n'
    p.write_text(text, encoding='utf-8', newline='\n')
    print('ok', p.name)
