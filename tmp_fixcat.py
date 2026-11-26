from pathlib import Path
p=Path(r"resources\views\admin\categorias\edit.blade.php")
s=p.read_text(encoding="utf-8")
s=s.replace("Editar Categor�a","Editar Categoría").replace("Categor�a","Categoría").replace("Descripci�n","Descripción")
p.write_text(s, encoding="utf-8", newline="\n")
print("ok")
