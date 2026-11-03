import sys, os, json, glob
sys.path.insert(0, r"C:\Users\<user>\AppData\Local\Temp\claude\D--local-sites\1f3113b0-2339-4784-aa01-f14542600842\scratchpad\pylib")
from fontTools.ttLib import TTFont
from fontTools.pens.boundsPen import BoundsPen

LAB = r"D:\local-sites\store-demo-1\tools\fonts-lab"
OUT_JSON = os.path.join(LAB, "inspect.json")
OUT_MD = os.path.join(LAB, "inspect.md")

def rng(cmap, a, b):
    return sum(1 for c in range(a, b + 1) if c in cmap)

def have(cmap, codes):
    return "".join("Y" if c in cmap else "-" for c in codes)

def glyph_bounds(font, gs, name):
    try:
        pen = BoundsPen(gs)
        gs[name].draw(pen)
        return pen.bounds
    except Exception:
        return None

def ymax_of(font, gs, cmap, cp):
    if cp not in cmap:
        return None
    b = glyph_bounds(font, gs, cmap[cp])
    return None if b is None else b[3]

def features(font, tag):
    if tag not in font:
        return []
    t = font[tag].table
    if not t.FeatureList:
        return []
    return sorted(set(fr.FeatureTag for fr in t.FeatureList.FeatureRecord))

def feature_scripts(font, tag, feat):
    out = set()
    if tag not in font:
        return out
    t = font[tag].table
    if not t.ScriptList or not t.FeatureList:
        return out
    frs = t.FeatureList.FeatureRecord
    for sr in t.ScriptList.ScriptRecord:
        langs = []
        if sr.Script.DefaultLangSys:
            langs.append(sr.Script.DefaultLangSys)
        langs += [l.LangSys for l in sr.Script.LangSysRecord]
        for ls in langs:
            for idx in ls.FeatureIndex:
                if frs[idx].FeatureTag == feat:
                    out.add(sr.ScriptTag)
    return out

def inspect(path):
    f = TTFont(path, lazy=False)
    r = {"file": os.path.relpath(path, LAB).replace("\\", "/"), "bytes": os.path.getsize(path)}
    name = f["name"]
    r["family"] = name.getDebugName(16) or name.getDebugName(1)
    r["version"] = (name.getDebugName(5) or "").strip()
    r["upem"] = f["head"].unitsPerEm
    r["glyphs"] = len(f.getGlyphOrder())
    os2 = f["OS/2"]
    r["xHeight"] = getattr(os2, "sxHeight", None)
    r["capHeight"] = getattr(os2, "sCapHeight", None)
    r["weightClass"] = os2.usWeightClass
    r["typoAsc"] = os2.sTypoAscender; r["typoDesc"] = os2.sTypoDescender; r["typoLineGap"] = os2.sTypoLineGap
    r["hheaAsc"] = f["hhea"].ascent; r["hheaDesc"] = f["hhea"].descent
    r["winAsc"] = os2.usWinAscent; r["winDesc"] = os2.usWinDescent
    r["useTypoMetrics"] = bool(os2.fsSelection & (1 << 7))
    r["variable"] = "fvar" in f
    if "fvar" in f:
        r["axes"] = [{"tag": a.axisTag, "min": a.minValue, "def": a.defaultValue, "max": a.maxValue} for a in f["fvar"].axes]
        r["instances"] = [name.getDebugName(i.subfamilyNameID) for i in f["fvar"].instances]
    cmap = f.getBestCmap()
    r["cov_basicLatin_0020_007E"] = "%d/95" % rng(cmap, 0x20, 0x7E)
    r["cov_latin1_00A0_00FF"] = "%d/96" % rng(cmap, 0xA0, 0xFF)
    r["cov_latinExtA_0100_017F"] = "%d/128" % rng(cmap, 0x100, 0x17F)
    r["cov_arabic_0600_06FF"] = "%d/256" % rng(cmap, 0x600, 0x6FF)
    r["cov_arabicSupp_0750_077F"] = "%d/48" % rng(cmap, 0x750, 0x77F)
    r["cov_presFormsB_FE70_FEFF"] = "%d/144" % rng(cmap, 0xFE70, 0xFEFF)
    r["westernDigits"] = have(cmap, range(0x30, 0x3A))
    r["arabicIndicDigits_0660"] = have(cmap, range(0x660, 0x66A))
    r["extArabicIndicDigits_06F0"] = have(cmap, range(0x6F0, 0x6FA))
    r["arabicSeparators_066B_066C"] = have(cmap, [0x66B, 0x66C])
    r["arabicPunct_060C_061B_061F"] = have(cmap, [0x60C, 0x61B, 0x61F])
    # symbols common in product names/prices: ™ ® ° × – — ' ' " " … • ′ ″ € £ ₹ + / - %
    r["symbols_TM_R_deg_x_endash_emdash_quotes_ellipsis_bullet"] = have(cmap, [0x2122, 0xAE, 0xB0, 0xD7, 0x2013, 0x2014, 0x2018, 0x2019, 0x201C, 0x201D, 0x2026, 0x2022])
    r["currency_EUR_GBP_YEN_EGP_rial"] = have(cmap, [0x20AC, 0xA3, 0xA5, 0x20A4, 0xFDFC])
    gs = f.getGlyphSet()
    upem = float(r["upem"])
    # Latin proxies measured from outlines (default instance)
    xh = ymax_of(f, gs, cmap, ord("x")); ch = ymax_of(f, gs, cmap, ord("H")); zero = ymax_of(f, gs, cmap, ord("0")); one = ymax_of(f, gs, cmap, ord("1"))
    r["measured_x_yMax"] = xh; r["measured_H_yMax"] = ch; r["measured_0_yMax"] = zero
    r["ratio_xHeight"] = round(xh / upem, 3) if xh else None
    r["ratio_capHeight"] = round(ch / upem, 3) if ch else None
    r["ratio_digitHeight"] = round(zero / upem, 3) if zero else None
    r["digits_lining_default"] = (abs(zero - ch) <= upem * 0.03) if (zero and ch) else None
    # Arabic proxies: isolated beh tooth (U+0628) and seen (U+0633) yMax, alef (U+0627) yMax, descender of jeem (U+062C) yMin
    beh = ymax_of(f, gs, cmap, 0x628); seen = ymax_of(f, gs, cmap, 0x633); alef = ymax_of(f, gs, cmap, 0x627)
    r["ratio_arabic_tooth_beh"] = round(beh / upem, 3) if beh else None
    r["ratio_arabic_seen"] = round(seen / upem, 3) if seen else None
    r["ratio_alef_height"] = round(alef / upem, 3) if alef else None
    bj = glyph_bounds(f, gs, cmap[0x62C]) if 0x62C in cmap else None
    r["ratio_jeem_descender"] = round(bj[1] / upem, 3) if bj else None
    # digit widths (default instance)
    hm = f["hmtx"].metrics
    wd = [hm[cmap[c]][0] for c in range(0x30, 0x3A) if c in cmap]
    ad = [hm[cmap[c]][0] for c in range(0x660, 0x66A) if c in cmap]
    r["westernDigitWidths"] = wd
    r["westernDigits_tabularByDefault"] = (len(set(wd)) == 1) if wd else None
    r["arabicIndicDigitWidths"] = ad
    r["arabicIndicDigits_tabularByDefault"] = (len(set(ad)) == 1) if ad else None
    r["avgCharWidth"] = os2.xAvgCharWidth
    r["GSUB"] = features(f, "GSUB")
    r["GPOS"] = features(f, "GPOS")
    r["tnum_scripts"] = sorted(feature_scripts(f, "GPOS", "tnum") | feature_scripts(f, "GSUB", "tnum"))
    r["lnum_scripts"] = sorted(feature_scripts(f, "GPOS", "lnum") | feature_scripts(f, "GSUB", "lnum"))
    r["onum_scripts"] = sorted(feature_scripts(f, "GSUB", "onum"))
    r["pnum_scripts"] = sorted(feature_scripts(f, "GPOS", "pnum") | feature_scripts(f, "GSUB", "pnum"))
    r["locl_scripts"] = sorted(feature_scripts(f, "GSUB", "locl"))
    scripts = set()
    for tag in ("GSUB", "GPOS"):
        if tag in f and f[tag].table.ScriptList:
            scripts |= {sr.ScriptTag for sr in f[tag].table.ScriptList.ScriptRecord}
    r["scripts"] = sorted(scripts)
    r["hasKern"] = "kern" in r["GPOS"]; r["hasMark"] = "mark" in r["GPOS"]; r["hasMkmk"] = "mkmk" in r["GPOS"]; r["hasCurs"] = "curs" in r["GPOS"]
    r["copyright"] = (name.getDebugName(0) or "")[:160]
    r["license_desc"] = (name.getDebugName(13) or "")[:120]
    r["license_url"] = name.getDebugName(14) or ""
    r["designer_nameID9"] = name.getDebugName(9) or ""
    r["manufacturer_nameID8"] = name.getDebugName(8) or ""
    return r

rows = []
for p in sorted(glob.glob(os.path.join(LAB, "*", "*.ttf"))):
    try:
        rows.append(inspect(p))
        print("ok ", p)
    except Exception as e:
        rows.append({"file": p, "error": repr(e)})
        print("ERR", p, e)

with open(OUT_JSON, "w", encoding="utf-8") as fh:
    json.dump(rows, fh, ensure_ascii=False, indent=1)

cols = ["file", "bytes", "version", "glyphs", "upem", "variable", "axes", "instances", "ratio_xHeight", "ratio_capHeight", "ratio_digitHeight", "digits_lining_default", "ratio_arabic_tooth_beh", "ratio_alef_height", "ratio_jeem_descender", "cov_basicLatin_0020_007E", "cov_latin1_00A0_00FF", "cov_latinExtA_0100_017F", "cov_arabic_0600_06FF", "cov_arabicSupp_0750_077F", "westernDigits", "arabicIndicDigits_0660", "extArabicIndicDigits_06F0", "arabicSeparators_066B_066C", "symbols_TM_R_deg_x_endash_emdash_quotes_ellipsis_bullet", "westernDigits_tabularByDefault", "westernDigitWidths", "arabicIndicDigits_tabularByDefault", "tnum_scripts", "lnum_scripts", "onum_scripts", "pnum_scripts", "locl_scripts", "scripts", "GSUB", "GPOS", "typoAsc", "typoDesc", "typoLineGap", "hheaAsc", "hheaDesc", "useTypoMetrics", "copyright", "license_url", "manufacturer_nameID8", "designer_nameID9"]
with open(OUT_MD, "w", encoding="utf-8") as fh:
    for r in rows:
        fh.write("## %s\n\n" % r.get("file"))
        for c in cols:
            if c in r:
                fh.write("- %s: %s\n" % (c, json.dumps(r[c], ensure_ascii=False)))
        fh.write("\n")
print("wrote", OUT_JSON, OUT_MD)
