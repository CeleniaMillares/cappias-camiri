from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
s=p.read_text(encoding='utf-8')
start=s.index('<tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">')
end=s.index('</tr>', start)+5
print(s[start:end])
