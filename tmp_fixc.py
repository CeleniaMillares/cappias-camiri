from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
# replace the whole confirm line
import re
s2=re.sub(r"onsubmit=\"return confirm\('\{\{ \$prod->activo \? .*? \}\}'\);\"", "onsubmit=\"return confirm('{{ $prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?' }}');\"", s)
if s2==s:
    # fallback direct
    s2=s.replace("�Desactivar este producto? Ya no aparecer� en las ventas.","¿Desactivar este producto? Ya no aparecerá en las ventas.").replace("�Activar este producto nuevamente?","¿Activar este producto nuevamente?")
p.write_text(s2, encoding='utf-8', newline='\n')
print('changed', s!=s2)
