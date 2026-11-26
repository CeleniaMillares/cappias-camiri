from pathlib import Path

# Fix editar_usuario.blade.php with correct UTF-8 strings
p = Path(r"resources\views\admin\editar_usuario.blade.php")
t = p.read_text(encoding='utf-8', errors='replace')
t = t.replace('Nueva Contrase�a (Opcional):', 'Nueva Contraseña (Opcional):')
t = t.replace('Por seguridad, cambia tu propia contrase�a desde', 'Por seguridad, cambia tu propia contraseña desde')
t = t.replace("Usa 'Mi Perfil' para cambiar tu propia contrase�a", "Usa 'Mi Perfil' para cambiar tu propia contraseña")
t = t.replace('Correo Electr�nico:', 'Correo Electrónico:')
# catch any remaining
t = t.replace('Contrase�a','Contraseña').replace('contrase�a','contraseña').replace('Electr�nico','Electrónico')
p.write_text(t, encoding='utf-8', newline='\n')

p2 = Path(r"resources\views\admin\parametros.blade.php")
t2 = p2.read_text(encoding='utf-8', errors='replace')
t2 = t2.replace('Par�metros del Sistema','Parámetros del Sistema')
t2 = t2.replace('Parǭmetros del Sistema','Parámetros del Sistema')
p2.write_text(t2, encoding='utf-8', newline='\n')

# show corrected lines
for p in [Path(r"resources\views\admin\editar_usuario.blade.php")]:
    for i,line in enumerate(p.read_text(encoding='utf-8').splitlines(),1):
        if 'Nueva Contrase' in line or 'Por seguridad, cambia tu propia contrase' in line:
            print(f'{i}: {line.strip()}')
