from pathlib import Path
# show requested snippets
p=Path(r"app\Http\Controllers\Web\AdminController.php")
text=p.read_text(encoding='utf-8')
start=text.index('    public function editUsuario(string $id) {')
end=text.index('\n    public function updateUsuario(Request $request, string $id) {')
print(text[start:end])

p2=Path(r"resources\views\admin\usuarios.blade.php")
t=p2.read_text(encoding='utf-8')
s=t.index('<!-- Acciones -->')
e=t.index('</td>\n                </tr>\n                @empty')
print('---')
print(t[s:e+5])
