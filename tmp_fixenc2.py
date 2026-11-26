from pathlib import Path
# fix encoding in inserted strings
p=Path(r"app\Http\Controllers\Web\AdminController.php")
s=p.read_text(encoding='utf-8')
s=s.replace('Para editar tus propios datos o contrase�a, utiliza tu perfil.', 'Para editar tus propios datos o contraseña, utiliza tu perfil.')
p.write_text(s, encoding='utf-8', newline='\n')
p2=Path(r"resources\views\admin\usuarios.blade.php")
s2=p2.read_text(encoding='utf-8')
s2=s2.replace("return confirm('�Seguro que deseas desactivar a este usuario?');", "return confirm('¿Seguro que deseas desactivar a este usuario?');")
p2.write_text(s2, encoding='utf-8', newline='\n')
print('ok')
