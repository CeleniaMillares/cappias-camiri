from pathlib import Path
p = Path(r"resources\views\admin\usuarios.blade.php")
s = p.read_text(encoding='utf-8')
old = '''                    <!-- Acciones -->
                    <td class="p-4">
                        <div class="flex justify-center gap-3">
                            <!-- Bot��n Editar -->
                            <a href="/admin/usuarios/{{ $user->id_usuario }}/editar" class="inline-flex items-center justify-center rounded-lg bg-blue-600 p-2 text-white shadow-sm transition-colors duration-200 hover:bg-blue-700 dark:hover:bg-blue-500" title="Editar" aria-label="Editar usuario">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <!-- Bot��n Desactivar (Solo si no es el mismo usuario logueado) -->
                            @if(Auth::user()->id_usuario !== $user->id_usuario && $user->activo)
                            <form method="POST" action="/admin/usuarios/{{ $user->id_usuario }}" onsubmit="return confirm('��Seguro que deseas desactivar a este usuario?');" class="inline">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-red-600 p-2 text-white shadow-sm transition-colors duration-200 hover:bg-red-700" title="Desactivar" aria-label="Desactivar usuario">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>'''
new = '''                    <!-- Acciones -->
                    <td class="p-4">
                        <div class="flex justify-center gap-3">
                            @if(Auth::user()->id_usuario === $user->id_usuario)
                                <a href="/admin/mi-perfil" class="inline-flex items-center justify-center gap-2 rounded-lg bg-cappias-green px-3 py-2 text-white text-xs font-semibold shadow-sm transition-colors duration-200 hover:bg-cappias-green-dark" title="Mi Perfil" aria-label="Ir a mi perfil">
                                    <i class="fas fa-user-circle"></i> Mi Perfil
                                </a>
                            @else
                                <a href="/admin/usuarios/{{ $user->id_usuario }}/editar" class="inline-flex items-center justify-center rounded-lg bg-blue-600 p-2 text-white shadow-sm transition-colors duration-200 hover:bg-blue-700 dark:hover:bg-blue-500" title="Editar" aria-label="Editar usuario">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                @if($user->activo)
                                <form method="POST" action="/admin/usuarios/{{ $user->id_usuario }}" onsubmit="return confirm('¿Seguro que deseas desactivar a este usuario?');" class="inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-red-600 p-2 text-white shadow-sm transition-colors duration-200 hover:bg-red-700" title="Desactivar" aria-label="Desactivar usuario">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </form>
                                @endif
                            @endif
                        </div>
                    </td>'''
if old not in s:
    print('not found')
else:
    p.write_text(s.replace(old, new), encoding='utf-8', newline='\n')
    print('ok')
