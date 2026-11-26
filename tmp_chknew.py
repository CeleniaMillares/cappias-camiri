from pathlib import Path
targets=[
 Path(r'resources\views\admin\productos\index.blade.php'),
 Path(r'resources\views\admin\categorias\index.blade.php'),
 Path(r'resources\views\admin\cursos\index.blade.php'),
 Path(r'resources\views\admin\ferias\index.blade.php'),
 Path(r'resources\views\admin\usuarios.blade.php'),
 Path(r'resources\views\admin\socios\index.blade.php'),
 Path(r'resources\views\admin\ventas\index.blade.php'),
]
for p in targets:
    for line in p.read_text(encoding='utf-8').splitlines():
        if 'Nuevo ' in line or 'Nueva ' in line or 'Inscribir Nuevo Socio' in line:
            # print anchor line above if needed
            pass
    # print the anchor line containing the label
    lines=p.read_text(encoding='utf-8').splitlines()
    for i,l in enumerate(lines):
        if any(x in l for x in ['Nuevo Producto','Nueva Categor','Nuevo Curso','Nueva Feria','Nuevo Usuario','Inscribir Nuevo Socio','Nueva Venta']):
            if '<i' in l:
                print(lines[i-1].strip())
            else:
                print(l.strip())
            break
