from pathlib import Path, re
p=Path(r"resources\views\admin\ferias\index.blade.php")
s=p.read_text(encoding='utf-8')
s=re.sub(r'<a href="/admin/ferias/crear" class="[^"]+">\s*<i class="fas fa-plus"></i> Nueva Feria\s*</a>',
         '<a href="/admin/ferias/crear" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">\n        <i class="fas fa-plus"></i> Nueva Feria\n    </a>', s, count=1)
new_td = r'''<td class="p-4">
                    @if($isSocio)
                        @php($participacion = $feria->socios->first())
                        @php($plazoVencido = $feria->fecha_limite_confirmacion && now()->startOfDay()->gt(\Carbon\Carbon::parse($feria->fecha_limite_confirmacion)->startOfDay()))
                        @if($participacion)
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $participacion->pivot->estado === 'CONFIRMADO' ? 'bg-green-100 text-green-700' : ($participacion->pivot->estado === 'RECHAZADO' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">{{ $participacion->pivot->estado }}</span>
                        @elseif($feria->estado !== 'ACTIVA' || $plazoVencido)
                            <span class="text-xs text-gray-500">Plazo vencido</span>
                        @else
                            <form method="POST" action="/perfil/socio/feria/{{ $feria->id_feria }}">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2"><i class="fas fa-hand-paper"></i> Solicitar participación</button>
                            </form>
                        @endif
                    @else
                        <div class="flex flex-wrap gap-2">
                            <a href="/admin/ferias/{{ $feria->id_feria }}/resumen" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2"><i class="fas fa-chart-pie"></i> Resumen</a>
                            <a href="/admin/ferias/{{ $feria->id_feria }}/participantes" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2"><i class="fas fa-users"></i> Socios</a>
                            <a href="/admin/ferias/{{ $feria->id_feria }}/editar" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 inline-flex items-center gap-2"><i class="fas fa-edit"></i> Editar</a>
                            <form method="POST" action="/admin/ferias/{{ $feria->id_feria }}" onsubmit="return confirm('¿Estás seguro de eliminar esta feria?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 inline-flex items-center gap-2"><i class="fas fa-trash"></i> Eliminar</button>
                            </form>
                        </div>
                    @endif
                </td>'''
s=re.sub(r'''<td class="p-4">\s*@if\(\$isSocio\).*?</td>''', lambda m: new_td, s, count=1, flags=re.DOTALL)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
