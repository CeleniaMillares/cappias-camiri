from pathlib import Path
p=Path(r"resources\views\Layouts\app.blade.php")
s=p.read_text(encoding='utf-8')
old="""            @if($canDirectiva)
            <p class="text-[10px] text-white/60 uppercase font-bold px-3 mb-2 mt-6 tracking-wider">Operaciones</p>
            <a href="/admin/mi-perfil" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/mi-perfil') ? 'bg-cappias-green text-white font-semibold shadow-md' : 'text-white/90 hover:bg-cappias-blue-light hover:text-white' }}">
                <i class="fas fa-user-circle w-5 text-center"></i> Mi Perfil
            </a>"""
new="""            @if($canDirectiva)
            <p class="text-[10px] text-white/60 uppercase font-bold px-3 mb-2 mt-6 tracking-wider">Operaciones</p>
            @if(!$canAdmin)
            <a href="/admin/mi-perfil" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/mi-perfil') ? 'bg-cappias-green text-white font-semibold shadow-md' : 'text-white/90 hover:bg-cappias-blue-light hover:text-white' }}">
                <i class="fas fa-user-circle w-5 text-center"></i> Mi Perfil
            </a>
            @endif"""
if old in s:
    p.write_text(s.replace(old,new), encoding='utf-8', newline='\n')
    print('ok')
else:
    print('no')
