# Splits tall PNGs into <=1800 px segments for visual review. Usage:
#   python -X utf8 -I crop.py <out-dir> <src-dir-or-file> [more files...]   (writes <out-dir>/<name>-pN.png; files <=1800 px are skipped)
import sys, os
from PIL import Image

MAXH = 1800

def crop(src, out_dir):
    im = Image.open(src)
    w, h = im.size
    base = os.path.splitext(os.path.basename(src))[0]
    if h <= MAXH:
        return [src]
    parts = []
    n = 0
    y = 0
    while y < h:
        seg = im.crop((0, y, w, min(h, y + MAXH)))
        n += 1
        p = os.path.join(out_dir, f'{base}-p{n}.png')
        seg.save(p)
        parts.append(p)
        y += MAXH
    return parts

def main(argv):
    out_dir = argv[0]
    os.makedirs(out_dir, exist_ok=True)
    files = []
    for a in argv[1:]:
        if os.path.isdir(a):
            files += [os.path.join(a, f) for f in sorted(os.listdir(a)) if f.lower().endswith('.png')]
        else:
            files.append(a)
    for f in files:
        try:
            parts = crop(f, out_dir)
            im = Image.open(f)
            print(f'{os.path.basename(f)} {im.size[0]}x{im.size[1]} -> {len(parts)} part(s)')
        except Exception as e:
            print('ERR', f, e)

if __name__ == '__main__':
    main(sys.argv[1:])
