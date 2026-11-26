from pathlib import Path, re
import sys

def w(p,s):
    Path(p).write_text(s, encoding='utf-8', newline='\n')

# PRODUCTOS
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
s=s.replace(
'''    <a href="/admin/productos/crear" class="bg-cappias-green text-white px-4 py-2 rounded-lg hover:bg-cappias-green-dark transition shadow-sm flex items-center gap-2">
        <i class="fas fa-plus"></i> Nuevo Producto
    </a>''',
'''    <a href="/admin/productos/crear" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">
        <i class="fas fa-plus"></i> Nuevo Producto
    </a>''',1)
old_actions=r'''                <!-- Acciones exclusivas de la Directiva -->
                @if($canDirectiva)
                <td class="p-4">
                    <div class="flex items-center justify-end gap-2 flex-wrap">
                        <button type="button" data-stock-open data-product-id="{{ $prod->id_producto }}" data-product-name="{{ $prod->nombre }}" data-product-stock="{{ $prod->stock_actual }}" class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium transition bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-900 dark:text-green-200">
                            <i class="fas fa-plus mr-1" aria-hidden="true"></i>Stock
                        </button>
                        <a href="/admin/productos/{{ $prod->id_producto }}/editar" class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium transition bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-200"><i class="fas fa-pen mr-1" aria-hidden="true"></i>Editar</a>
                        <form method="POST" action="/admin/productos/{{ $prod->id_producto }}" class="inline" onsubmit="return confirm('��Desactivar este producto? Ya no aparecerǭ en las ventas.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium transition bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900 dark:text-red-200"><i class="fas fa-ban mr-1" aria-hidden="true"></i>Desactivar</button>
                        </form>
                    </div>
                </td>
                @endif'''
new_actions=r'''                <!-- Acciones exclusivas de la Directiva -->
                @if($canDirectiva)
                <td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-stock-open data-product-id="{{ $prod->id_producto }}" data-product-name="{{ $prod->nombre }}" data-product-stock="{{ $prod->stock_actual }}" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">
                            <i class="fas fa-plus"></i> Stock
                        </button>
                        <a href="/admin/productos/{{ $prod->id_producto }}/editar" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 inline-flex items-center gap-2">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <form method="POST" action="/admin/productos/{{ $prod->id_producto }}" class="inline" onsubmit="return confirm('¿Desactivar este producto? Ya no aparecerá en las ventas.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 inline-flex items-center gap-2">
                                <i class="fas fa-ban"></i> Desactivar
                            </button>
                        </form>
                    </div>
                </td>
                @endif'''
if old_actions not in s:
    print('prod not found')
else:
    w(p,s.replace(old_actions,new_actions))
    print('prod ok')
