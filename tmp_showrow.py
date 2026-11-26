from pathlib import Path, re as _re
import re
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
m=re.search(r"(<tr class=\"hover:bg-gray-50 dark:hover:bg-gray-700/50 transition\">.*?</tr>)", s, re.S)
print(m.group(1))
