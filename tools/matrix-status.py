# Updates the Status column of FEATURE-MATRIX.md rows by id.
# Usage: python -X utf8 -I D:/local-sites/store-demo-1/tools/matrix-status.py <updates.json>
#   updates.json = {"F-HOME-01": "built", "F-GLOB-19": "in progress (favicon/OG pending)", ...}
import io, json, re, sys

PATH = r'D:/local-sites/store-demo-1/project/FEATURE-MATRIX.md'
updates = json.load(io.open(sys.argv[1], encoding='utf-8'))
lines = io.open(PATH, encoding='utf-8').read().split('\n')
changed = 0
for i, line in enumerate(lines):
    m = re.match(r'^\| (F-[A-Z]+-\d+) \|', line)
    if not m or m.group(1) not in updates:
        continue
    cells = line.split(' | ')
    if len(cells) < 5:
        continue
    cells[3] = updates[m.group(1)]
    lines[i] = ' | '.join(cells)
    changed += 1
io.open(PATH, 'w', encoding='utf-8').write('\n'.join(lines))
print('updated', changed, 'rows')
