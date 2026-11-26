from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_bytes()
# replace any confirm line containing Desactivar este producto
import re
s2=re.sub(
    rb'onsubmit="return confirm\(\'\{\{ \$prod->activo \? .*?Desactivar este producto\?.*?: .*?Activar este producto nuevamente\?.*? \}\}\'\);"',
    rb"onsubmit=\"return confirm('{{ \$prod->activo ? '\xc2\xbfDesactivar este producto? Ya no aparecer\xc3\xa1 en las ventas.' : '\xc2\xbfActivar este producto nuevamente?' }}');\"",
    s, flags=re.S)
if s2==s:
    print('no change')
else:
    p.write_bytes(s2)
    print('ok')
