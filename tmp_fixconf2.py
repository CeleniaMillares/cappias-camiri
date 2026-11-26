from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
# replace confirm with clean string
old_line=None
for line in s.splitlines():
    if 'Desactivar este producto' in line and 'onsubmit' in line:
        old_line=line
        break
if old_line:
    new_line="                        <form method=\"POST\" action=\"/admin/productos/{{ $prod->id_producto }}\" class=\"inline\" onsubmit=\"return confirm('{{ $prod->activo ? \\'¿Desactivar este producto? Ya no aparecerá en las ventas.\\' : \\'¿Activar este producto nuevamente?\\' }}');\">"
    s=s.replace(old_line,new_line)
    p.write_text(s, encoding='utf-8', newline='\n')
    print('ok')
else:
    print('not found')
