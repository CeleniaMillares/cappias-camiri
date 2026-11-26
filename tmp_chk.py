from pathlib import Path
# quick sanity: ensure update does not touch activo
p=Path(r"app\Http\Controllers\Web\CategoriaController.php")
print('activo' in p.read_text(encoding="utf-8").split('public function update')[1].split('public function destroy')[0])
