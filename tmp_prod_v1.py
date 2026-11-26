from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
old='''                <td class="p-4">
                    @if($prod->stock_actual <= $prod->stock_minimo)
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">
                            {{ $prod->stock_actual }} (Bajo)
                        </span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">
                            {{ $prod->stock_actual }}
                        </span>
                    @endif
                </td>'''
new='''                <td class="p-4">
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
if old in s:
    p.write_text(s.replace(old,new), encoding='utf-8', newline='\n')
    print('ok')
else:
    print('no')
