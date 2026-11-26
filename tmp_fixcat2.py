from pathlib import Path
p=Path(r"app\Http\Controllers\Web\CategoriaController.php")
s=p.read_text(encoding="utf-8")
s=s.replace("Categor��a creada correctamente.","Categoría creada correctamente.")
s=s.replace("Categor��a desactivada.","Categoría desactivada.")
p.write_text(s, encoding="utf-8", newline="\n")
print("ok")
