# Side-by-side / overlay composites of a reference image and a screenshot for honest visual comparison.
# Usage:
#   python -X utf8 -I D:/local-sites/store-demo-1/tools/browser/compare.py <reference> <screenshot> <out.png> [--crop x,y,w,h] [--refcrop x,y,w,h] [--width 900] [--label "..."]
# Produces: <out>.png (side by side, same height) and <out>-overlay.png (50% blend of the two, resized to the same box).
# No similarity score is computed on purpose: differences are reported by a human/agent reading the composite.
import sys, io, os
from PIL import Image, ImageDraw, ImageFont

def parse_box(s):
    x, y, w, h = [int(v) for v in s.split(',')]
    return (x, y, x + w, y + h)

def main(argv):
    if len(argv) < 3:
        print(__doc__); return 2
    ref_p, shot_p, out_p = argv[0], argv[1], argv[2]
    opts = {'crop': None, 'refcrop': None, 'width': 900, 'label': ''}
    i = 3
    while i < len(argv):
        a = argv[i]
        if a == '--crop': opts['crop'] = parse_box(argv[i + 1]); i += 2
        elif a == '--refcrop': opts['refcrop'] = parse_box(argv[i + 1]); i += 2
        elif a == '--width': opts['width'] = int(argv[i + 1]); i += 2
        elif a == '--label': opts['label'] = argv[i + 1]; i += 2
        else: i += 1
    ref = Image.open(ref_p).convert('RGB')
    shot = Image.open(shot_p).convert('RGB')
    if opts['refcrop']: ref = ref.crop(opts['refcrop'])
    if opts['crop']: shot = shot.crop(opts['crop'])
    W = opts['width']
    def fit(im):
        r = W / im.size[0]
        return im.resize((W, max(1, int(im.size[1] * r))), Image.LANCZOS)
    ref_f, shot_f = fit(ref), fit(shot)
    pad, head = 24, 44
    H = max(ref_f.size[1], shot_f.size[1])
    canvas = Image.new('RGB', (W * 2 + pad * 3, H + head + pad * 2), (235, 238, 242))
    d = ImageDraw.Draw(canvas)
    try:
        font = ImageFont.truetype('arial.ttf', 20)
    except Exception:
        font = ImageFont.load_default()
    d.text((pad, 12), 'REFERENCE: ' + os.path.basename(ref_p), fill=(20, 24, 31), font=font)
    d.text((W + pad * 2, 12), 'BUILD: ' + os.path.basename(shot_p) + ('  ' + opts['label'] if opts['label'] else ''), fill=(20, 24, 31), font=font)
    canvas.paste(ref_f, (pad, head))
    canvas.paste(shot_f, (W + pad * 2, head))
    os.makedirs(os.path.dirname(out_p) or '.', exist_ok=True)
    canvas.save(out_p)
    # Overlay: resize both to the reference box and blend.
    box = ref_f.size
    overlay = Image.blend(ref_f, shot_f.resize(box, Image.LANCZOS), 0.5)
    overlay.save(os.path.splitext(out_p)[0] + '-overlay.png')
    print('wrote', out_p, 'and', os.path.splitext(out_p)[0] + '-overlay.png', 'ref', ref.size, 'shot', shot.size)
    return 0

if __name__ == '__main__':
    sys.exit(main(sys.argv[1:]))
