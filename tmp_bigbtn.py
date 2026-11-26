from pathlib import Path
# Header/create buttons: make larger than row action buttons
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
    s = p.read_text(encoding='utf-8')
    lines = s.splitlines()
    changed = False
    for i,l in enumerate(lines):
        if old in l and any(lbl in l for lbl in labels):
            lines[i] = l.replace(old, new)
            changed = True
    if changed:
        p.write_text('\n'.join(lines)+'\n', encoding='utf-8', newline='\n')
        print('ok', p)
    else:
        print('skip', p)
