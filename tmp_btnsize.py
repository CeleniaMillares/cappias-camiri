from pathlib import Path
base = Path(r"resources\views\admin")
old = "inline-flex items-center gap-1 px-2.5 py-1 rounded-md font-semibold text-xs transition-colors"
new = "inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors"
changed = []
for p in base.rglob("*.blade.php"):
    if "alumnos" in p.parts:  # keep alumnos as-is
        continue
    s = p.read_text(encoding="utf-8")
    if old in s:
        p.write_text(s.replace(old, new), encoding="utf-8", newline="\n")
        changed.append(str(p.relative_to(base)))
print(len(changed))
for c in changed: print(c)
