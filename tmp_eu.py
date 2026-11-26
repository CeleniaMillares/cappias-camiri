from pathlib import Path

# AdminController editUsuario
p = Path(r"app\Http\Controllers\Web\AdminController.php")
s = p.read_text(encoding='utf-8')
old = '''    public function editUsuario(string $id) {
        $usuario = Usuario::with('roles')->findOrFail($id);
        return view('admin.editar_usuario', compact('usuario'));
    }'''
new = '''    public function editUsuario(string $id) {
        if ((int) $id === (int) auth()->id()) {
            return redirect('/admin/mi-perfil')->with('success', 'Para editar tus propios datos o contraseña, utiliza tu perfil.');
        }

        $usuario = Usuario::with('roles')->findOrFail($id);
        return view('admin.editar_usuario', compact('usuario'));
    }'''
assert old in s
p.write_text(s.replace(old, new), encoding='utf-8', newline='\n')
print('ok')
