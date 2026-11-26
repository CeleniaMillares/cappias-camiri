from pathlib import Path
# usuarios index is resources/views/admin/usuarios.blade.php
for p in ['resources/views/admin/usuarios.blade.php','resources/views/admin/inscripciones/index.blade.php','resources/views/admin/backups/index.blade.php','resources/views/admin/reportes/index.blade.php']:
    pp=Path(p)
    print(pp.exists(), p)
