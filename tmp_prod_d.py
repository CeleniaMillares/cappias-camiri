from pathlib import Path
p=Path(r"app\Http\Controllers\Web\ProductoController.php")
s=p.read_text(encoding='utf-8')
old="""    // 6. Desactivar producto (Borrado l��gico) (NUEVO)
    public function destroy($id) {
        $producto = Producto::findOrFail($id);
        $producto->update(['activo' => false]); // No lo borramos de la BD, solo lo ocultamos
        
        return redirect('/admin/productos')->with('success', 'Producto desactivado. Ya no aparecerǭ en las ventas.');
    }"""
new="""    // 6. Desactivar/activar producto (sin borrado físico)
    public function destroy($id) {
        $producto = Producto::findOrFail($id);
        $nuevoEstado = ! $producto->activo;
        $producto->update(['activo' => $nuevoEstado]);

        $mensaje = $nuevoEstado
            ? 'Producto activado correctamente.'
            : 'Producto desactivado. Ya no aparecerá en las ventas.';

        return redirect('/admin/productos')->with('success', $mensaje);
    }"""
if old not in s:
    # fallback by regex
    import re
    pat=r"    // 6\. Desactivar producto.*?public function destroy\(\$id\) \{.*?return redirect\('/admin/productos'\)->with\('success', .*?\);\s*\}"
    m=re.search(pat,s,re.DOTALL)
    if not m:
        print('no')
    else:
        p.write_text(s[:m.start()]+new+s[m.end():], encoding='utf-8', newline='\n')
        print('ok-regex')
else:
    p.write_text(s.replace(old,new), encoding='utf-8', newline='\n')
    print('ok')
