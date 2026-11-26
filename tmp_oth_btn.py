from pathlib import Path, re
# INSCRIPCIONES + PAGOS SOCIOS + BACKUPS quick pass
for path, pat, rep in [
(r"resources\views\admin\inscripciones\index.blade.php",
 r'''<td class="p-4">\s*<div class="flex items-center justify-end gap-2 flex-wrap">.*?</div>\s*</td>''',
 r'''<td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        <a href="/admin/inscripciones/{{ $ins->id_inscripcion }}/recibo" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2"><i class="fas fa-file-pdf"></i> Recibo</a>
                        @if($ins->estado == 'PENDIENTE_PAGO')
                            <form method="POST" action="/admin/inscripciones/{{ $ins->id_inscripcion }}/confirmar" class="inline" onsubmit="return confirm('¿Confirmas que el pago ya fue recibido? Se calculará la comisión del 20%.');">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2"><i class="fas fa-check-circle"></i> Confirmar</button>
                            </form>
                        @endif
                    </div>
                </td>'''),
]:
    p=Path(path); s=p.read_text(encoding='utf-8')
    s2=re.sub(pat, lambda m: rep, s, count=1, flags=re.DOTALL)
    p.write_text(s2, encoding='utf-8', newline='\n')
    print(path, 'ok' if s!=s2 else 'same')

# pagos socios
p=Path(r"resources\views\admin\pagos_socios\index.blade.php")
s=p.read_text(encoding='utf-8')
s=re.sub(r'<a href="/admin/pagos-socios/crear/\{\{ \$item\[\'socio\'\]->id_usuario \}\}" class="[^"]+">\s*<i class="fas fa-hand-holding-usd mr-1"></i> Pagar\s*</a>',
         '<a href="/admin/pagos-socios/crear/{{ $item[\'socio\']->id_usuario }}" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2"><i class="fas fa-hand-holding-usd"></i> Pagar</a>', s)
s=re.sub(r'''<div class="flex flex-col gap-2 items-center">.*?<a href="/admin/pagos-socios/\{\{ \$pago->id_pago_socio \}\}/recibo"[^>]*>.*?</a>.*?@if\(\$pago->estado === 'PAGADA'\).*?</form>\s*@endif\s*</div>''',
r'''<div class="flex flex-wrap gap-2 justify-center">
                                <a href="/admin/pagos-socios/{{ $pago->id_pago_socio }}/recibo" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2">
                                    <i class="fas fa-file-pdf"></i> Recibo
                                </a>
                                @if($pago->estado === 'PAGADA')
                                    <form method="POST" action="/admin/pagos-socios/{{ $pago->id_pago_socio }}/anular" onsubmit="return confirm('¿Confirmas anular este pago? El saldo volverá a estar pendiente.');" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 inline-flex items-center gap-2">
                                            <i class="fas fa-ban"></i> Anular
                                        </button>
                                    </form>
                                @endif
                            </div>''', s, count=1, flags=re.DOTALL)
p.write_text(s, encoding='utf-8', newline='\n')
print('pagos ok')
