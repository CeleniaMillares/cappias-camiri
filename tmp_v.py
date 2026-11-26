from pathlib import Path
# verify exact bytes are UTF-8 for ñ
p = Path(r"resources\views\admin\editar_usuario.blade.php")
for i,line in enumerate(p.read_text(encoding='utf-8').splitlines(),1):
    if 'Nueva Contrase' in line or 'Por seguridad, cambia tu propia contrase' in line:
        print(f'{i}: {line.strip()}')
        print('  bytes:', line.encode('utf-8').hex(' '))
