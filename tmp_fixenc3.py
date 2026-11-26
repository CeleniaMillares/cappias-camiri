from pathlib import Path
# force-correct the specific strings by reconstructing with unicode escapes
p=Path(r"app\Http\Controllers\Web\AdminController.php")
s=p.read_text(encoding='utf-8')
# replace any variant of contrase...a,
import re
s=re.sub(r"Para editar tus propios datos o contrase.a, utiliza tu perfil\.", "Para editar tus propios datos o contraseña, utiliza tu perfil.", s)
p.write_text(s, encoding='utf-8', newline='\n')

p2=Path(r"resources\views\admin\usuarios.blade.php")
s2=p2.read_text(encoding='utf-8')
s2=re.sub(r"return confirm\('.Seguro que deseas desactivar a este usuario\?'\);", "return confirm('¿Seguro que deseas desactivar a este usuario?');", s2)
p2.write_text(s2, encoding='utf-8', newline='\n')
for pth in [p,p2]:
    t=pth.read_text(encoding='utf-8')
    for i,l in enumerate(t.splitlines(),1):
        if 'contraseña, utiliza tu perfil' in l or '¿Seguro que deseas desactivar' in l:
            print(pth.name, i, 'OK')
