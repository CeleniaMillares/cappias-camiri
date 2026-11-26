from pathlib import Path
# show requested snippets
for path, needle in [
 (r"resources\views\admin\productos\index.blade.php", 'data-stock-open'),
 (r"resources\views\admin\categorias\index.blade.php", 'Editar'),
]:
    p=Path(path)
    lines=p.read_text(encoding='utf-8').splitlines()
    for i,l in enumerate(lines):
        if needle in l and ('bg-green-600' in l or 'bg-gray-900' in l or 'bg-red-600' in l or 'bg-slate-700' in l):
            start=max(0,i-1); end=min(len(lines),i+4)
            print('---',path)
            for j in range(start,end): print(f"{j+1}: {lines[j]}")
            break
# print action blocks
for path in [r"resources\views\admin\productos\index.blade.php", r"resources\views\admin\categorias\index.blade.php"]:
    t=Path(path).read_text(encoding='utf-8')
    a=t.index('<div class="flex flex-wrap gap-2">')
    # print until closing td for that cell
    b=t.index('</td>', a)
    print('\n===',path)
    print(t[a:b+5])
