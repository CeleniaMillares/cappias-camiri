from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
# replace the onsubmit line regardless of exact mojibake
import re
s=re.sub(
    r'<form method="POST" action="/admin/productos/\{\{ \$prod->id_producto \}\}" class="inline" onsubmit="return confirm\(.*?\);">',
    "<form method=\"POST\" action=\"/admin/productos/{{ $prod->id_producto }}\" class=\"inline\" onsubmit=\"return confirm('{{ $prod->activo ? \\'¿Desactivar este producto? Ya no aparecerá en las ventas.\\' : \\'¿Activar este producto nuevamente?\\' }}');\">",
    s, count=1)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
