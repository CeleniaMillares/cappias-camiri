from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
# replace the confirm line with clean text
old_start='<form method="POST" action="/admin/productos/{{ $prod->id_producto }}" class="inline" onsubmit="return confirm({{ json_encode($prod->activo ? '
old_end=') }});">'
for line in s.splitlines():
    if 'json_encode($prod->activo ?' in line and 'Desactivar este producto' in line:
        new_line="                        <form method=\"POST\" action=\"/admin/productos/{{ $prod->id_producto }}\" class=\"inline\" onsubmit=\"return confirm({{ json_encode($prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?') }});\">"
        s=s.replace(line, new_line)
        p.write_text(s, encoding='utf-8', newline='\n')
        print('ok')
        break
else:
    print('no')
