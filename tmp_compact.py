from pathlib import Path
import re

p = Path(r"resources\views\admin\productos\index.blade.php")
s = p.read_text(encoding="utf-8")

# Replace all p-4 in th/td tags (table cells)
s = s.replace('<th class="p-4">', '<th class="px-3 py-2">')
s = s.replace('<td class="p-4">', '<td class="px-3 py-2 align-middle">')
# empty state td has p-8 - leave

# Product/image cell - replace the whole first td in foreach
old_product = """                <td class="px-3 py-2 align-middle">
                    @if($prod->fotografia_url)
                        <img src="{{ asset('storage/' . $prod->fotografia_url) }}" alt="{{ $prod->nombre }}" class="w-16 h-16 object-cover rounded mb-2" loading="lazy" decoding="async" width="64" height="64">
                    @endif
                    <p class="font-bold text-gray-800">{{ $prod->nombre }}</p>
                    @if($prod->materiales || $prod->tecnica)
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $prod->materiales ?? '' }} {{ $prod->tecnica ? '- ' . $prod->tecnica : '' }}
                        </p>
                    @endif
                </td>"""
new_product = """                <td class="px-3 py-2 align-middle">
                    <div class="flex items-center gap-3">
                        <div class="shrink-0 text-center">
                            @if($prod->fotografia_url)
                                <img src="{{ asset('storage/' . $prod->fotografia_url) }}" alt="{{ $prod->nombre }}" class="w-14 h-14 object-cover rounded-lg border border-gray-200 dark:border-gray-600 mx-auto" loading="lazy" decoding="async" width="56" height="56">
                            @else
                                <div class="w-14 h-14 rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400 mx-auto">
                                    <i class="fas fa-image text-lg"></i>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-gray-800 dark:text-gray-100 truncate">{{ $prod->nombre }}</p>
                            @if($prod->materiales || $prod->tecnica)
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">
                                    {{ $prod->materiales ?? '' }}{{ $prod->tecnica ? ' - ' . $prod->tecnica : '' }}
                                </p>
                            @endif
                        </div>
                    </div>
                </td>"""
if old_product not in s:
    raise SystemExit('old_product not found')
s = s.replace(old_product, new_product)

# Stock badges - keep but can be slightly compact; request only specified Estado. Make them consistent text-xs px-2 py-0.5 rounded-full
s = s.replace(
    '''                    @if($prod->stock_actual <= $prod->stock_minimo)
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">
                            {{ $prod->stock_actual }} (Bajo)
                        </span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">
                            {{ $prod->stock_actual }}
                        </span>
                    @endif''',
    '''                    @if($prod->stock_actual <= $prod->stock_minimo)
                        <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-bold border border-red-200">
                            {{ $prod->stock_actual }} (Bajo)
                        </span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-bold border border-green-200">
                            {{ $prod->stock_actual }}
                        </span>
                    @endif'''
)

# Estado badges - as requested
s = s.replace(
    '''                    @if($prod->activo)
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold border border-green-200">Activo</span>
                    @else
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold border border-red-200">Inactivo</span>
                    @endif''',
    '''                    @if($prod->activo)
                        <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded-full text-xs font-bold border border-green-200">Activo</span>
                    @else
                        <span class="bg-red-100 text-red-800 px-2 py-0.5 rounded-full text-xs font-bold border border-red-200">Inactivo</span>
                    @endif'''
)

p.write_text(s, encoding="utf-8", newline="\n")
print("ok")
