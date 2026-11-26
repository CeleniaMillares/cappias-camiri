from pathlib import Path
p = Path(r"resources\views\admin\productos\index.blade.php")
s = p.read_text(encoding='utf-8')

# 1. Add Estado header before Acciones header
old_head = '''                <th class="p-4">Stock</th>
                
                <!-- La columna de acciones solo existe para la Directiva -->
                @if($canDirectiva)
                <th class="p-4">Acciones</th>
                @endif'''
new_head = '''                <th class="p-4">Stock</th>
                <th class="p-4">Estado</th>
                
                <!-- La columna de acciones solo existe para la Directiva -->
                @if($canDirectiva)
                <th class="p-4">Acciones</th>
                @endif'''
assert old_head in s
s = s.replace(old_head, new_head)

# 2. Replace Stock cell (remove estado badge from it) and add Estado cell
old_stock = '''                <td class="p-4">
                    @if($prod->stock_actual <= $prod->stock_minimo)
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">
                            {{ $prod->stock_actual }} (Bajo)
                        </span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">
                            {{ $prod->stock_actual }}
                        </span>
                    @endif
                    <div class="mt-2">
                        @if($prod->activo)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">Activo</span>
                        @else
                            <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs font-bold border border-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">Inactivo</span>
                        @endif
                    </div>
                </td>'''
new_stock = '''                <td class="p-4">
                    @if($prod->stock_actual <= $prod->stock_minimo)
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">
                            {{ $prod->stock_actual }} (Bajo)
                        </span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">
                            {{ $prod->stock_actual }}
                        </span>
                    @endif
                </td>
                <td class="p-4">
                    @if($prod->activo)
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold border border-green-200">Activo</span>
                    @else
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold border border-red-200">Inactivo</span>
                    @endif
                </td>'''
assert old_stock in s
s = s.replace(old_stock, new_stock)

# 3. Update colspan
s = s.replace(
    '''<td colspan="{{ $canDirectiva ? '6' : '5' }}" class="p-8 text-center text-gray-500">''',
    '''<td colspan="{{ $canDirectiva ? '7' : '6' }}" class="p-8 text-center text-gray-500">'''
)

p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
