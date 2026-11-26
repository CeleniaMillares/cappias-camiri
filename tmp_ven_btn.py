from pathlib import Path, re
# VENTAS
p=Path(r"resources\views\admin\ventas\index.blade.php")
s=p.read_text(encoding='utf-8')
s=re.sub(r'<a href="/admin/ventas/crear" class="[^"]+">\s*<i class="fas fa-plus"></i> Nueva Venta\s*</a>',
         '<a href="/admin/ventas/crear" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">\n        <i class="fas fa-plus"></i> Nueva Venta\n    </a>', s, count=1)
s=re.sub(r'''<td class="p-4">\s*<div class="flex items-center justify-end gap-2 flex-wrap">.*?</div>\s*</td>''',
r'''<td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        <a href="/admin/ventas/{{ $venta->id_venta }}/recibo" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2"><i class="fas fa-file-pdf"></i> Recibo</a>
                        @if($canDirectiva)
                            @foreach($venta->pagos->where('estado', 'PENDIENTE') as $pago)
                                @if($pago->comprobante_url)
                                    <a href="{{ asset('storage/' . $pago->comprobante_url) }}" target="_blank" rel="noopener noreferrer" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2"><i class="fas fa-image"></i> Comprobante</a>
                                @endif
                            @endforeach
                            @if($venta->estado === 'PENDIENTE_PAGO')
                                <form method="POST" action="/admin/ventas/{{ $venta->id_venta }}/confirmar-pago" class="inline" onsubmit="return confirm('¿Confirmas que el pago ya se realizó?');">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2"><i class="fas fa-check-circle"></i> Confirmar</button>
                                </form>
                            @endif
                        @endif
                    </div>
                </td>''', s, count=1, flags=re.DOTALL)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
