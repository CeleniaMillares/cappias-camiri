from pathlib import Path, re
base=Path(r"resources\views\admin")
# strengthen table dark classes
for p in base.rglob('*.blade.php'):
    s=p.read_text(encoding='utf-8'); o=s
    # table containers
    s=s.replace('bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden','bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden')
    s=s.replace('bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto','bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-x-auto')
    s=s.replace('<table class="w-full text-left text-sm text-gray-600">','<table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">')
    s=s.replace('<table class="min-w-full w-full text-left text-sm text-gray-600">','<table class="min-w-full w-full text-left text-sm text-gray-600 dark:text-gray-200">')
    s=s.replace('<thead class="bg-gray-50 text-gray-700 uppercase font-semibold">','<thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">')
    s=s.replace('<tbody class="divide-y divide-gray-100">','<tbody class="divide-y divide-gray-100 dark:divide-gray-700">')
    s=s.replace('<tr class="hover:bg-gray-50 transition">','<tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">')
    # common border separators
    s=s.replace('border-b border-gray-100','border-b border-gray-100 dark:border-gray-700')
    s=s.replace('border-t border-gray-100','border-t border-gray-100 dark:border-gray-700')
    if s!=o:
        p.write_text(s, encoding='utf-8', newline='\n')
        print('upd',p)
