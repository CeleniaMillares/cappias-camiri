from pathlib import Path
base=Path(r"resources\views\admin")
base_btn='inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-semibold text-sm transition-colors'
map={
 'bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 inline-flex items-center gap-2': base_btn+' bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900',
 'bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 inline-flex items-center gap-2': base_btn+' bg-blue-600 hover:bg-blue-700 text-white dark:bg-blue-500 dark:hover:bg-blue-400 dark:text-white',
 'bg-slate-700 text-white px-4 py-2 rounded-lg font-semibold hover:bg-slate-600 inline-flex items-center gap-2': base_btn+' bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white',
 'bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 inline-flex items-center gap-2': base_btn+' bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white',
}
for p in base.rglob('*.blade.php'):
    s=p.read_text(encoding='utf-8')
    o=s
    for a,b in map.items():
        s=s.replace(a,b)
    # also handle any lingering slate-800 variant already present
    s=s.replace('bg-slate-700 hover:bg-slate-600 text-white dark:bg-slate-600 dark:hover:bg-slate-500','bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500')
    if s!=o:
        p.write_text(s, encoding='utf-8', newline='\n')
        print('upd',p)
