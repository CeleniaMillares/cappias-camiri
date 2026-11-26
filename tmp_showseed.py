from pathlib import Path
p=Path(r"database\seeders\ProductoSeeder.php")
s=p.read_text(encoding='utf-8')
start=s.index("Producto::create([")
end=s.index("]);", start)+3
print(s[start:end])
