from pathlib import Path, re
# CATEGORIAS
p=Path(r"resources\views\admin\categorias\index.blade.php")
s=p.read_text(encoding='utf-8')
s=s.replace('Gestión de Categorías','Gestión de Categorías').replace('Administra las categorías de los productos artesanales.','Administra las categorías de los productos artesanales.')
s=re.sub(r'<a href="/admin/categorias/crear" class="[^"]+">\s*<i class="fas fa-plus"></i> Nueva Categoría\s*</a>',
         '<a href="/admin/categorias/crear" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">\n        <i class="fas fa-plus"></i> Nueva Categoría\n    </a>', s, count=1)
s=re.sub(r'''<td class="p-4 flex gap-3 items-center">.*?</td>''',
r'''<td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        <a href="/admin/categorias/{{ $cat->id_categoria }}/editar" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 inline-flex items-center gap-2">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        @if($cat->activo)
                            <form method="POST" action="/admin/categorias/{{ $cat->id_categoria }}" onsubmit="return confirm('¿Desactivar esta categoría y todos sus productos activos?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 inline-flex items-center gap-2">
                                    <i class="fas fa-ban"></i> Desactivar
                                </button>
                            </form>
                        @else
                            <form method="POST" action="/admin/categorias/{{ $cat->id_categoria }}" onsubmit="return confirm('¿Activar esta categoría nuevamente?');" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="nombre" value="{{ $cat->nombre }}">
                                <input type="hidden" name="descripcion" value="{{ $cat->descripcion }}">
                                <input type="hidden" name="activo" value="1">
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">
                                    <i class="fas fa-check-circle"></i> Activar
                                </button>
                            </form>
                        @endif
                    </div>
                </td>''', s, count=1, flags=re.DOTALL)
# fix mojibake in visible text
repls={'Gesti�n de Categor�as':'Gestión de Categorías','Categor�as':'Categorías','categor�as':'categorías','Descripci�n':'Descripción','descripci�n':'descripción','todav�a':'todavía','est�':'está'}
for a,b in repls.items(): s=s.replace(a,b)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
