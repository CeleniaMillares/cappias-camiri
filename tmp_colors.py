from pathlib import Path
files = [
 'resources/views/admin/productos/index.blade.php',
 'resources/views/admin/categorias/index.blade.php',
 'resources/views/admin/cursos/index.blade.php',
 'resources/views/admin/ferias/index.blade.php',
 'resources/views/admin/usuarios.blade.php',
 'resources/views/admin/socios/index.blade.php',
 'resources/views/admin/ventas/index.blade.php',
]
for p in files:
    text=Path(p).read_text(encoding='utf-8')
    for line in text.splitlines():
        if any(k in line for k in ['Nuevo Producto','Nueva Categor','Nuevo Curso','Nueva Feria','Nuevo Usuario','Inscribir Nuevo Socio','Nueva Venta']) and '<a ' in line:
            print('---',p)
            print(line.strip())
            break
