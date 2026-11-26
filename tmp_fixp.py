from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
s=s.replace("return confirm('{{ \$prod->activo ? '��Desactivar este producto? Ya no aparecerǭ en las ventas.' : '��Activar este producto nuevamente?' }}');", "return confirm('{{ \$prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?' }}');")
# try simpler
s=s.replace("¿¿Desactivar este producto? Ya no aparecerá en las ventas.","¿Desactivar este producto? Ya no aparecerá en las ventas.")
s=s.replace("¿¿Activar este producto nuevamente?","¿Activar este producto nuevamente?")
# direct replace of garbled
import re
s=re.sub(r"confirm\('\{\{ \\\$prod->activo \? '.*?Desactivar este producto\? Ya no aparecer.*?en las ventas\.' : '.*?Activar este producto nuevamente\?' \}\}'\);", "confirm('{{ \$prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?' }}');", s)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
