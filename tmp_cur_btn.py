from pathlib import Path, re
# CURSOS
p=Path(r"resources\views\admin\cursos\index.blade.php")
s=p.read_text(encoding='utf-8')
s=re.sub(r'<a href="/admin/cursos/crear" class="[^"]+">\s*<i class="fas fa-plus"></i> Nuevo Curso\s*</a>',
         '<a href="/admin/cursos/crear" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2">\n        <i class="fas fa-plus"></i> Nuevo Curso\n    </a>', s, count=1)
s=re.sub(r'''<td class="p-4">\s*<div class="flex items-center justify-end gap-2 flex-wrap">.*?</div>\s*</td>''',
r'''<td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        <a href="/admin/cursos/{{ $curso->id_curso }}/alumnos" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2"><i class="fas fa-users"></i> Alumnos</a>
                        @if($canDirectiva && $curso->horarios->isNotEmpty())
                        <a href="/admin/alumnos/inscribir?id_curso={{ urlencode($curso->id_curso) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2"><i class="fas fa-user-plus"></i> Inscribir</a>
                        @endif
                        @if($canDirectiva)
                        <a href="/admin/cursos/{{ $curso->id_curso }}/resumen" class="bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2"><i class="fas fa-chart-bar"></i> Resumen</a>
                        <a href="/admin/cursos/{{ $curso->id_curso }}/editar" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 inline-flex items-center gap-2"><i class="fas fa-edit"></i> Editar</a>
                        @if($curso->estado !== 'CERRADO')
                        <form method="POST" action="/admin/cursos/{{ $curso->id_curso }}/cerrar" class="inline" onsubmit="return confirm('¿Cerrar este curso? Ya no aparecerá para nuevas inscripciones.');">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 inline-flex items-center gap-2"><i class="fas fa-ban"></i> Cerrar</button>
                        </form>
                        @endif
                        @endif
                    </div>
                </td>''', s, count=1, flags=re.DOTALL)
p.write_text(s, encoding='utf-8', newline='\n')
print('ok')
