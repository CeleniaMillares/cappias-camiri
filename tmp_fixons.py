from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
import re
new = '''                        <form method="POST" action="/admin/productos/{{ $prod->id_producto }}" class="inline" onsubmit="return confirm({{ json_encode($prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?') }});">'''
s2=re.sub(r'<form method="POST" action="/admin/productos/\{\{ \$prod->id_producto \}\}" class="inline" onsubmit="return confirm\(.*?\);">', new, s, count=1)
if s2==s:
    print('no')
else:
    p.write_text(s2, encoding='utf-8', newline='\n')
    print('ok')
