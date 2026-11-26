from pathlib import Path
p=Path(r"app\Http\Controllers\Web\PerfilController.php")
s=p.read_text(encoding='utf-8')
add = r"""

    public function admin()
    {
        return view('admin.mi_perfil', ['user' => Auth::user()]);
    }

    public function updateAdmin(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'correo' => 'required|email|unique:usuarios,correo,' . $user->id_usuario . ',id_usuario|ends_with:@gmail.com',
            'contrasena_actual' => ['nullable', 'required_with:contrasena_nueva', 'string'],
            'contrasena_nueva' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        $validated = $request->validate($rules);

        $data = [
            'nombre' => $validated['nombre'],
            'correo' => $validated['correo'],
        ];

        if ($request->filled('contrasena_nueva')) {
            if (! Hash::check($request->input('contrasena_actual', ''), $user->contrasena_hash)) {
                return back()->withErrors(['contrasena_actual' => 'La contraseña actual no es correcta.'])->withInput();
            }
            $data['contrasena_hash'] = Hash::make($validated['contrasena_nueva']);
        }

        $user->update($data);

        return back()->with('success', 'Perfil actualizado correctamente.');
    }
"""
idx=s.rfind('}')
p.write_text(s[:idx]+add+s[idx:], encoding='utf-8', newline='\n')
print('ok')
