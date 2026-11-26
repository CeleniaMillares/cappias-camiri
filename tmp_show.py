from pathlib import Path
import re
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
# extract thead+one estado cell+stock cell for display
thead = re.search(r"<thead.*?</thead>", s, re.S).group(0)
# show relevant headers
for line in thead.splitlines():
    if 'Stock' in line or 'Estado' in line or 'Acciones' in line:
        print(line)
print('---')
# show tbody stock+estado cells
m = re.search(r"(<td class=\"p-4\">\s*@if\(\$prod->stock_actual <= \$prod->stock_minimo\).*?</td>\s*<td class=\"p-4\">\s*@if\(\$prod->activo\).*?</td>)", s, re.S)
print(m.group(1))
