# Generates the theme screenshot (from the latest homepage capture) and a site icon from the brand wordmark glyph.
# Usage: python -X utf8 -I D:/local-sites/store-demo-1/tools/make-theme-assets.py [--primary #1446a0] [--glyph ن]
import sys, io, os
from PIL import Image, ImageDraw, ImageFont

ROOT = r'D:/local-sites/store-demo-1'
THEME = ROOT + '/app/public/wp-content/themes/nabta'
primary = '#1446a0'
glyph = 'ن'
args = sys.argv[1:]
for i, a in enumerate(args):
    if a == '--primary': primary = args[i + 1]
    if a == '--glyph': glyph = args[i + 1]

# 1. screenshot.png (1200x900) from the homepage capture
src = ROOT + '/tools/browser/out/home-desktop.png'
if os.path.exists(src):
    im = Image.open(src).convert('RGB')
    w = im.size[0]
    crop = im.crop((0, 0, w, int(w * 0.75)))
    crop.resize((1200, 900), Image.LANCZOS).save(THEME + '/screenshot.png', optimize=True)
    print('screenshot.png written from', src)
else:
    print('no homepage capture found; screenshot skipped')

# 2. site icon: rounded square in the primary colour with the first letter of the store name
size = 512
icon = Image.new('RGBA', (size, size), (0, 0, 0, 0))
d = ImageDraw.Draw(icon)
r = 112
d.rounded_rectangle((0, 0, size - 1, size - 1), radius=r, fill=primary)
font_path = ROOT + '/tools/fonts-lab/alexandria/Alexandria[wght].ttf'
try:
    font = ImageFont.truetype(font_path, 330)
    try:
        font.set_variation_by_axes([800])
    except Exception:
        pass
except Exception:
    font = ImageFont.load_default()
bbox = d.textbbox((0, 0), glyph, font=font, anchor='lt')
tw, th = bbox[2] - bbox[0], bbox[3] - bbox[1]
d.text(((size - tw) / 2 - bbox[0], (size - th) / 2 - bbox[1] - 10), glyph, font=font, fill='#ffffff', anchor='lt')
out = THEME + '/assets/img/site-icon.png'
os.makedirs(os.path.dirname(out), exist_ok=True)
icon.save(out, optimize=True)
icon.resize((32, 32), Image.LANCZOS).save(THEME + '/assets/img/favicon-32.png', optimize=True)
print('site icon written', out)
