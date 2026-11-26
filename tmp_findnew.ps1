$files = @(
 'resources\views\admin\productos\index.blade.php',
 'resources\views\admin\categorias\index.blade.php',
 'resources\views\admin\cursos\index.blade.php',
 'resources\views\admin\ferias\index.blade.php',
 'resources\views\admin\usuarios.blade.php',
 'resources\views\admin\socios\index.blade.php',
 'resources\views\admin\ventas\index.blade.php',
 'resources\views\admin\pagos_socios\index.blade.php'
)
foreach($f in $files){ 
  if(Test-Path $f){ 
    Select-String -Path $f -Pattern 'Nuevo|Nueva' | ForEach-Object { "$f`:$($_.LineNumber): $($_.Line.Trim())" }
  }
}
