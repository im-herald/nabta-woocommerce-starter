#!/usr/bin/env python3
"""Compare woochat.zip (built artifact) against the woochat/ working tree.

Usage:
    python -I compare-woochat-zip.py [ZIP_PATH] [TREE_DIR]

Defaults:
    ZIP_PATH = F:/Dev/projects/WooCHAT-plugin/woochat.zip
    TREE_DIR = F:/Dev/projects/WooCHAT-plugin/woochat

Read-only: nothing is written anywhere. Reports:
    SAME      - same relative path, identical SHA-256
    DIFFERENT - same relative path, different content (with sizes + mtimes)
    MISSING   - present in the working tree, absent from the zip
    EXTRA     - present in the zip, absent from the working tree
plus the newest file mtime in the zip vs the newest mtime in the tree so the
caller can judge whether the zip is the newest build.
"""
import datetime as _dt
import hashlib
import os
import sys
import zipfile

DEFAULT_ZIP = "F:/Dev/projects/WooCHAT-plugin/woochat.zip"
DEFAULT_TREE = "F:/Dev/projects/WooCHAT-plugin/woochat"


def sha256_bytes(data):
    return hashlib.sha256(data).hexdigest()


def sha256_file(path):
    h = hashlib.sha256()
    with open(path, "rb") as fh:
        for chunk in iter(lambda: fh.read(1 << 16), b""):
            h.update(chunk)
    return h.hexdigest()


def normalise_zip_name(name, strip_root):
    name = name.replace("\\", "/")
    if strip_root and name.startswith(strip_root + "/"):
        name = name[len(strip_root) + 1:]
    return name


def main(argv):
    zip_path = argv[1] if len(argv) > 1 else DEFAULT_ZIP
    tree_dir = argv[2] if len(argv) > 2 else DEFAULT_TREE
    tree_dir = tree_dir.replace("\\", "/").rstrip("/")

    if not os.path.isfile(zip_path):
        print("ERROR: zip not found: " + zip_path)
        return 2
    if not os.path.isdir(tree_dir):
        print("ERROR: tree dir not found: " + tree_dir)
        return 2

    zf = zipfile.ZipFile(zip_path)
    infos = [i for i in zf.infolist() if not i.is_dir()]

    # Detect a single common root folder inside the zip (e.g. "woochat/").
    roots = set()
    for i in infos:
        parts = i.filename.replace("\\", "/").split("/")
        roots.add(parts[0] if len(parts) > 1 else "")
    strip_root = roots.pop() if len(roots) == 1 and "" not in roots else ""

    zip_entries = {}
    newest_zip = None
    for i in infos:
        rel = normalise_zip_name(i.filename, strip_root)
        data = zf.read(i)
        mtime = _dt.datetime(*i.date_time)
        zip_entries[rel] = {
            "sha": sha256_bytes(data),
            "size": len(data),
            "mtime": mtime,
        }
        if newest_zip is None or mtime > newest_zip[0]:
            newest_zip = (mtime, rel)

    tree_entries = {}
    newest_tree = None
    for dirpath, dirnames, filenames in os.walk(tree_dir):
        dirnames[:] = [d for d in dirnames if d not in (".git",)]
        for fn in filenames:
            full = os.path.join(dirpath, fn).replace("\\", "/")
            rel = full[len(tree_dir) + 1:]
            st = os.stat(full)
            mtime = _dt.datetime.fromtimestamp(st.st_mtime)
            tree_entries[rel] = {
                "sha": sha256_file(full),
                "size": st.st_size,
                "mtime": mtime,
            }
            if newest_tree is None or mtime > newest_tree[0]:
                newest_tree = (mtime, rel)

    same, different, missing, extra = [], [], [], []
    for rel in sorted(set(zip_entries) | set(tree_entries)):
        z = zip_entries.get(rel)
        t = tree_entries.get(rel)
        if z and t:
            if z["sha"] == t["sha"]:
                same.append(rel)
            else:
                different.append((rel, z, t))
        elif t and not z:
            missing.append(rel)
        else:
            extra.append(rel)

    print("ZIP : " + zip_path)
    print("TREE: " + tree_dir)
    print("zip root folder stripped: " + (strip_root or "(none)"))
    print("zip files: %d   tree files: %d" % (len(zip_entries), len(tree_entries)))
    print("")
    print("SAME (%d):" % len(same))
    for rel in same:
        print("  = " + rel)
    print("")
    print("DIFFERENT (%d):" % len(different))
    for rel, z, t in different:
        print("  ~ %s" % rel)
        print("      zip : %7d bytes  mtime %s" % (z["size"], z["mtime"].strftime("%Y-%m-%d %H:%M:%S")))
        print("      tree: %7d bytes  mtime %s" % (t["size"], t["mtime"].strftime("%Y-%m-%d %H:%M:%S")))
    print("")
    print("MISSING from zip (%d):" % len(missing))
    for rel in missing:
        print("  - " + rel)
    print("")
    print("EXTRA in zip (%d):" % len(extra))
    for rel in extra:
        print("  + " + rel)
    print("")
    zip_stat = os.stat(zip_path)
    print("zip archive mtime : " + _dt.datetime.fromtimestamp(zip_stat.st_mtime).strftime("%Y-%m-%d %H:%M:%S"))
    if newest_zip:
        print("newest entry in zip : %s  (%s)" % (newest_zip[0].strftime("%Y-%m-%d %H:%M:%S"), newest_zip[1]))
    if newest_tree:
        print("newest file in tree : %s  (%s)" % (newest_tree[0].strftime("%Y-%m-%d %H:%M:%S"), newest_tree[1]))
    verdict = "zip is NOT the newest build" if (different or missing) else "zip matches the working tree"
    print("VERDICT: " + verdict)
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv))
