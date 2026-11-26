from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
old='''                        <form method="POST" action="/admin/productos/{{ $prod->id_producto }}" class="inline" onsubmit="return confirm('¿Desactivar este producto? Ya no aparecerá en las ventas.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-semibold text-sm transition-colors bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white">
                                <i class="fas fa-ban"></i> Desactivar
                            </button>
                        </form>'''
new='''                        <form method="POST" action="/admin/productos/{{ $prod->id_producto }}" class="inline" onsubmit="return confirm('{{ $prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?' }}');">
                            @csrf
                            @method('DELETE')
                            @if($prod->activo)
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-semibold text-sm transition-colors bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white">
                                    <i class="fas fa-ban"></i> Desactivar
                                </button>
                            @else
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-semibold text-sm transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
                                    <i class="fas fa-check-circle"></i> Activar
                                </button>
                            @endif
                        </form>'''
if old in s:
    p.write_text(s.replace(old,new), encoding='utf-8', newline='\n')
    print('ok')
else:
    print('no')
