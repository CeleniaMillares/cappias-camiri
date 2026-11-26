from pathlib import Path
import re

base = Path(r"resources\views\admin")
# fix specific file
p = base / "editar_usuario.blade.php"
text = p.read_bytes().decode('utf-8', errors='replace')
repls = {
    'Nueva Contrase��a (Opcional):': 'Nueva Contraseña (Opcional):',
    "Usa 'Mi Perfil' para cambiar tu propia contrase��a": "Usa 'Mi Perfil' para cambiar tu propia contraseña",
    'Por seguridad, cambia tu propia contrase��a desde <span class="font-semibold">Mi Perfil</span>.': 'Por seguridad, cambia tu propia contraseña desde <span class="font-semibold">Mi Perfil</span>.',
    'Correo Electr��nico:': 'Correo Electrónico:',
    'Actualizar Usuario': 'Actualizar Usuario',
}
for a,b in repls.items():
    text=text.replace(a,b)
# generic fix common mojibake
text=text.replace('Contrase��a','Contraseña').replace('contrase��a','contraseña').replace('Electr��nico','Electrónico').replace('ǭ','í').replace('ǧ','ú').replace('Ǹ','é').replace('�s','á').replace('�%','Á').replace('�"','Ó').replace('�Y"�','').replace('�Y"','')
p.write_bytes(text.encode('utf-8'))
print('fixed')

# scan and fix other admin blade files
bad = []
for f in base.rglob('*.blade.php'):
    b = f.read_bytes()
    t = b.decode('utf-8', errors='replace')
    if '�' in t or 'Ã' in t:
        orig=t
        t=t.replace('Contrase��a','Contraseña').replace('contrase��a','contraseña')
        t=t.replace('Electr��nico','Electrónico').replace('electr��nico','electrónico')
        t=t.replace('Parǭmetros','Parámetros').replace('parǭmetro','parámetro').replace('parǭmetros','parámetros')
        t=t.replace('Gesti��n','Gestión').replace('gesti��n','gestión')
        t=t.replace('Categor��as','Categorías').replace('categor��a','categoría')
        t=t.replace('Auditor��a','Auditoría').replace('auditor��a','auditoría')
        t=t.replace('Inscripci��n','Inscripción').replace('inscripci��n','inscripción')
        t=t.replace('Direcci��n','Dirección').replace('direcci��n','dirección')
        t=t.replace('TelǸfono','Teléfono').replace('telǸfono','teléfono')
        t=t.replace('Estǭ','Está').replace('estǭ','está')
        t=t.replace('Mǭxima','Máxima').replace('mǭxima','máxima').replace('mǭximo','máximo')
        t=t.replace('m��nima','mínima').replace('m��nimo','mínimo')
        t=t.replace('ǧnica','única').replace('ǧnico','único').replace('ǧnicamente','únicamente')
        t=t.replace('Sesi��n','Sesión').replace('sesi��n','sesión')
        t=t.replace('Descripci��n','Descripción').replace('descripci��n','descripción')
        t=t.replace('Pǧblicos','Públicos').replace('pǧblica','pública').replace('Pǧblica','Pública')
        t=t.replace('Matr��cula','Matrícula').replace('matr��cula','matrícula')
        t=t.replace('vǭlidos','válidos').replace('vǭlido','válido')
        t=t.replace('Notificaci��n','Notificación').replace('notificaci��n','notificación')
        t=t.replace('le��das','leídas').replace('le��do','leído')
        t=t.replace('menǧ','menú').replace('Menǧ','Menú')
        t=t.replace('despuǸs','después')
        t=t.replace('tambiǸn','también')
        t=t.replace('artesan��as','artesanías').replace('Artesan��as','Artesanías')
        t=t.replace('Participaci��n','Participación').replace('participaci��n','participación')
        t=t.replace('verificaci��n','verificación')
        t=t.replace('Bǧsqueda','Búsqueda').replace('bǧsqueda','búsqueda')
        t=t.replace('m��s','más')
        t=t.replace('automǭticamente','automáticamente')
        t=t.replace('�','')
        if t!=orig:
            f.write_bytes(t.encode('utf-8'))
            bad.append(str(f))
print('changed', len(bad))
for x in bad[:20]: print(x)
