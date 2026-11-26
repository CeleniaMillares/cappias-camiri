from pathlib import Path
targets = {
    Path(r'resources\views\admin\productos\index.blade.php'): 'Nuevo Producto',
    Path(r'resources\views\admin\categorias\index.blade.php'): 'Nueva Categor',
    Path(r'resources\views\admin\cursos\index.blade.php'): 'Nuevo Curso',
    Path(r'resources\views\admin\ferias\index.blade.php'): 'Nueva Feria',
    Path(r'resources\views\admin\usuarios.blade.php'): 'Nuevo Usuario',
    Path(r'resources\views\admin\socios\index.blade.php'): 'Inscribir Nuevo Socio',
    Path(r'resources\views\admin\ventas\index.blade.php'): 'Nueva Venta',
}
for p,lbl in targets.items():
    for line in p.read_text(encoding='utf-8').splitlines():
        if lbl in line and '<a' in line:
            print(line.strip())
            break
