from pathlib import Path, re
# SOCIOS
p=Path(r"resources\views\admin\socios\index.blade.php")
s=p.read_text(encoding='utf-8')
s=re.sub(r'<a href="/admin/socios/crear" class="[^"]+">\s*<i class="fas fa-user-plus"></i> Inscribir Nuevo Socio\s*</a>',
         '<a href="/admin/socios/crear" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">\n        <i class="fas fa-user-plus"></i> Inscribir Nuevo Socio\n    </a>', s, count=1)
s=re.sub(r'''<td class="p-4">\s*<div class="flex items-center justify-end gap-2 flex-wrap">.*?</div>\s*</td>''',
r'''<td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        @if($socio->cuotasPendientes->isNotEmpty())
                            <div class="w-full text-xs bg-yellow-50 border border-yellow-200 rounded p-2 mb-1 dark:bg-yellow-900/20 dark:border-yellow-700 text-left">
                                <p class="font-semibold text-yellow-800 dark:text-yellow-300">Pago pendiente de verificar</p>
                                <p class="text-gray-700 dark:text-gray-300">Bs. {{ number_format($socio->totalPendiente, 2) }} — {{ implode(', ', $socio->conceptosPendientes) }}</p>
                                <p class="text-gray-500 dark:text-gray-400">Método(s): {{ $socio->cuotasPendientes->pluck('metodo')->unique()->implode(', ') ?: 'N/A' }}</p>
                            </div>
                            <form method="POST" action="/admin/socios/{{ $socio->id_socio }}/confirmar-pendientes" class="inline" onsubmit="return confirm('¿Confirmas todos los pagos pendientes por un total de Bs. {{ number_format($socio->totalPendiente, 2) }}?');">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2"><i class="fas fa-check-double"></i> Confirmar</button>
                            </form>
                        @endif
                        <a href="/admin/socios/{{ $socio->id_socio }}/pago-mensual" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2"><i class="fas fa-money-bill-wave"></i> Pagar Mes</a>
                        <a href="/admin/socios/{{ $socio->id_socio }}/historial" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2"><i class="fas fa-history"></i> Historial</a>
                    </div>
                </td>''', s, count=1, flags=re.DOTALL)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
