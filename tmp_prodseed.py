from pathlib import Path
p = Path(r"database\seeders\ProductoSeeder.php")
s = p.read_text(encoding='utf-8')
old = '''                    Producto::create([
                        'id_usuario_socio' => $socio->id_usuario,
                        'id_categoria' => $categoria->id_categoria,
                        'nombre' => $nombre,
                        'precio' => $precio,
                        'stock_actual' => random_int(10, 50),
                        'stock_minimo' => 5,
                        'activo' => true,
                    ]);'''
new = '''                    Producto::create([
                        'id_usuario_socio' => $socio->id_usuario,
                        'id_categoria' => $categoria->id_categoria,
                        'nombre' => $nombre,
                        'precio' => $precio,
                        'stock_actual' => random_int(10, 50),
                        'stock_minimo' => 5,
                        'activo' => fake()->boolean(80),
                    ]);'''
assert old in s
p.write_text(s.replace(old, new), encoding='utf-8', newline='\n')
print('ok')
