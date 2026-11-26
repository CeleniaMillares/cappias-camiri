from pathlib import Path
p=Path(r"app\Http\Controllers\Web\CategoriaController.php")
s=p.read_text(encoding="utf-8")
old='''    public function update(Request $request, $id) {
        $categoria = Categoria::findOrFail($id);
        
        $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'regex:/^[\\pL\\s\\-]+$/u', 'unique:categorias,nombre,' . $id . ',id_categoria'],
            'descripcion' => 'nullable|string|max:255',
        ]);

        $categoria->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect('/admin/categorias')->with('success', 'Categoría actualizada correctamente.');
    }
        });

        return redirect('/admin/categorias')->with('success', 'Categoría actualizada correctamente.');
    }'''
new='''    public function update(Request $request, $id) {
        $categoria = Categoria::findOrFail($id);
        
        $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'regex:/^[\\pL\\s\\-]+$/u', 'unique:categorias,nombre,' . $id . ',id_categoria'],
            'descripcion' => 'nullable|string|max:255',
        ]);

        $categoria->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect('/admin/categorias')->with('success', 'Categoría actualizada correctamente.');
    }'''
if old not in s:
    print('not found')
else:
    p.write_text(s.replace(old,new), encoding='utf-8', newline='\n')
    print('ok')
