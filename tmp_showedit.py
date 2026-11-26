from pathlib import Path
p=Path(r"resources\views\admin\productos\index.blade.php")
t=p.read_text(encoding="utf-8")
i=t.index("Editar</a>")
# show the anchor
start=t.rfind("<a",0,i)
end=t.index("</a>",i)+4
print(t[start:end])
