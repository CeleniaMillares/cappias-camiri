from pathlib import Path, re
# USUARIOS
p=Path(r"resources\views\admin\usuarios.blade.php")
s=p.read_text(encoding='utf-8')
s=re.sub(r'<a href="/admin/usuarios/promover" class="[^"]+">\s*<i class="fas fa-arrow-up"></i> Designar Cargo Socio\s*</a>',
         '<a href="/admin/usuarios/promover" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2">\n            <i class="fas fa-arrow-up"></i> Designar Cargo Socio\n        </a>', s, count=1)
s=re.sub(r'<a href="/admin/usuarios/crear" class="[^"]+">\s*<i class="fas fa-plus"></i> Nuevo Usuario\s*</a>',
         '<a href="/admin/usuarios/crear" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">\n            <i class="fas fa-plus"></i> Nuevo Usuario\n        </a>', s, count=1)
s=re.sub(r'''<td class="p-4">\s*<div class="flex justify-center gap-3">.*?</div>\s*</td>''',
r'''<td class="p-4">
                        <div class="flex flex-wrap gap-2 justify-center">
                            @if(Auth::user()->id_usuario === $user->id_usuario)
                                <a href="/admin/mi-perfil" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2">
                                    <i class="fas fa-user-circle"></i> Mi Perfil
                                </a>
                            @else
                                <a href="/admin/usuarios/{{ $user->id_usuario }}/editar" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 inline-flex items-center gap-2">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                @if($user->activo)
                                <form method="POST" action="/admin/usuarios/{{ $user->id_usuario }}" onsubmit="return confirm('¿Seguro que deseas desactivar a este usuario?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 inline-flex items-center gap-2">
                                        <i class="fas fa-ban"></i> Desactivar
                                    </button>
                                </form>
                                @endif
                            @endif
                        </div>
                    </td>''', s, count=1, flags=re.DOTALL)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
