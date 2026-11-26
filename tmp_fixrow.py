from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
s=s.replace('<td class="p-4 font-semibold text-gray-800">Bs. {{ number_format($prod->precio, 2) }}</td>',
            '<td class="px-3 py-2 align-middle font-semibold text-gray-800 dark:text-gray-100">Bs. {{ number_format($prod->precio, 2) }}</td>')
# fix confirm mojibake
import re
s=re.sub(r"onsubmit=\"return confirm\('\{\{ \$prod->activo \? .*? \}\}'\);\"",
         "onsubmit=\"return confirm('{{ $prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?' }}');\"",
         s)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
