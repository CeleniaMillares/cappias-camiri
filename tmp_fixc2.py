from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
lines=p.read_text(encoding='utf-8').splitlines()
for i,l in enumerate(lines):
    if 'onsubmit="return confirm(' in l and 'Desactivar este producto' in l:
        lines[i]="                        <form method=\"POST\" action=\"/admin/productos/{{ $prod->id_producto }}\" class=\"inline\" onsubmit=\"return confirm('{{ $prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?' }}');\">"
        print('ok',i+1)
        break
p.write_text('\n'.join(lines)+'\n', encoding='utf-8', newline='\n')
