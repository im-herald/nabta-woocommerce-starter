import sys, os, glob, json
sys.path.insert(0, r"C:\Users\<user>\AppData\Local\Temp\claude\D--local-sites\1f3113b0-2339-4784-aa01-f14542600842\scratchpad\pylib")
from fontTools.ttLib import TTFont
from fontTools.pens.boundsPen import BoundsPen

LAB = r"D:\local-sites\store-demo-1\tools\fonts-lab"
core = list(range(0x621, 0x63B)) + list(range(0x641, 0x64B))  # hamza..ghain, feh..yeh (Arabic alphabet incl. hamza forms, teh marbuta, alef maksura)
harakat = list(range(0x64B, 0x653)) + [0x670]  # fathatan..sukun, superscript alef
loan = {0x67E: "peh", 0x686: "tcheh", 0x6A4: "veh", 0x6AF: "gaf", 0x6A9: "keheh", 0x6CC: "farsi-yeh", 0x6BE: "heh-doachashmee"}
misc = {0x640: "tatweel", 0x60C: "comma", 0x61B: "semicolon", 0x61F: "question", 0x66A: "percent", 0x66B: "decimal-sep", 0x66C: "thousands-sep", 0x6D4: "full-stop", 0xFDFC: "rial", 0x200C: "ZWNJ", 0x200D: "ZWJ", 0x200F: "RLM", 0x200E: "LRM", 0x061C: "ALM", 0x00A0: "NBSP"}

def ext(font):
    gs = font.getGlyphSet()
    cmap = font.getBestCmap()
    ymax = -10**9; ymin = 10**9; top = None; bot = None
    for cp, gn in cmap.items():
        if not (0x600 <= cp <= 0x6FF or 0xFB50 <= cp <= 0xFEFF): continue
        try:
            p = BoundsPen(gs); gs[gn].draw(p); b = p.bounds
        except Exception:
            continue
        if b is None: continue
        if b[3] > ymax: ymax, top = b[3], "U+%04X" % cp
        if b[1] < ymin: ymin, bot = b[1], "U+%04X" % cp
    return ymax, top, ymin, bot

seen_family = set()
print("file|coreMissing(70)|harakatMissing(9)|loan|misc-missing|ZW/NBSP|arabYmax(glyph)|arabYmin(glyph)|hheaAsc/Desc|clipTop?|clipBottom?|lamalef-glyph")
for p in sorted(glob.glob(os.path.join(LAB, "*", "*.ttf"))):
    fam = os.path.basename(os.path.dirname(p))
    # one file per family is enough for coverage (statics share cmap); take first
    if fam in seen_family: continue
    seen_family.add(fam)
    f = TTFont(p, lazy=False)
    cmap = f.getBestCmap()
    cm = ["U+%04X" % c for c in core if c not in cmap]
    hm = ["U+%04X" % c for c in harakat if c not in cmap]
    lo = ",".join(("Y" if c in cmap else "-") + n[0:3] for c, n in loan.items())
    mm = [n for c, n in misc.items() if c not in cmap and c < 0x2000 and c != 0x00A0]
    zw = "".join("Y" if c in cmap else "-" for c in (0x200C, 0x200D, 0x200E, 0x200F, 0x61C, 0xA0))
    ymax, top, ymin, bot = ext(f)
    ha = f["hhea"].ascent; hd = f["hhea"].descent; upem = f["head"].unitsPerEm
    lamalef = "Y" if (0xFEFB in cmap or 0xFEF7 in cmap) else "ligature-only"
    print("|".join(str(x) for x in [os.path.relpath(p, LAB).replace("\\", "/"), ",".join(cm) or "none", ",".join(hm) or "none", lo, ",".join(mm) or "none", zw, "%d (%s) = %.2f em" % (ymax, top, ymax / upem), "%d (%s) = %.2f em" % (ymin, bot, ymin / upem), "%d/%d" % (ha, hd), "YES by %d" % (ymax - ha) if ymax > ha else "no", "YES by %d" % (hd - ymin) if ymin < hd else "no", lamalef]))
