from pathlib import Path, re
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
# replace create button
s=re.sub(r'<a href="/admin/productos/crear" class="[^"]+">\s*<i class="fas fa-plus"></i> Nuevo Producto\s*</a>',
         '<a href="/admin/productos/crear" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">\n        <i class="fas fa-plus"></i> Nuevo Producto\n    </a>', s, count=1)
# replace actions cell
s=re.sub(r'''<td class="p-4">\s*<div class="flex items-center justify-end gap-2 flex-wrap">.*?<button type="button" data-stock-open.*?</button>.*?<a href="/admin/productos/\{\{ \$prod->id_producto \}\}/editar"[^>]*>.*?</a>.*?<form method="POST" action="/admin/productos/\{\{ \$prod->id_producto \}\}"[^>]*>.*?</form>\s*</div>\s*</td>''',
r'''<td class="p-4">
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
                </td>''', s, count=1, flags=re.DOTALL)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
