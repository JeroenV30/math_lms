"""Eenmalige omzetting van de drie basiskleuren in de eigen SVG-figuren.

Controleer zonder argumenten. Gebruik --write om de omzetting toe te passen.
"""
import argparse
import json
import re
from pathlib import Path
from xml.etree import ElementTree

ROOT = Path(__file__).resolve().parents[1]
IMAGES = ROOT / "public" / "images"
COLORS = re.compile(r"#[\da-f]{6}\b", re.I)

# Ook als het vak een andere kleur heeft, blijft betekenisvol blauw blauw.
# Legenda's die de kleur in de SVG zelf benoemen herkennen we automatisch.
BLUE = {
    "aarde-en-ruimte": {"m07-opwelling", "m07-stabiele-lagen", "m16-hubble-diagram"},
    "art-of-war": {"m04-jingxing"},
    "biologie": {
        "m02-lipiden", "m05-replicatievork", "m11-schildklieras",
        "m12-dubbele-bloedsomloop", "m12-gaswisseling", "m14-drukstroom",
        "m14-waterspoor", "m15-fototropie",
    },
    "geschiedenis": {"m03-doggerland", "m10-cope", "m12-routes"},
    "kunst-en-cultuur": {"m16-toneelschema"},
    "kleuren": {"m01-drie-paletten"},
}


def recolor(source, domain, name, families, family):
    accent = families[family[domain]]
    if name in BLUE.get(domain, set()) or "blauw" in source.lower():
        accent = families["exact"]
    replacements = {"#1f2933": "#13241f", "#3b5bdb": accent, "#9c6b30": "#92620d"}
    return COLORS.sub(lambda m: replacements.get(m[0].lower(), m[0]), source)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--write", action="store_true")
    args = parser.parse_args()
    data = json.loads((ROOT / "content/domains.json").read_text(encoding="utf-8"))
    families = {item["id"]: item["color"].lower() for item in data["families"]}
    family = {item["id"]: item["family"] for item in data["domains"]}
    paths = sorted(IMAGES.rglob("*.svg"))
    changes = {}
    for path in paths:
        domain = "wiskunde" if path.parent.name == "diagrams" else path.parent.name
        source = path.read_bytes().decode("utf-8")
        result = recolor(source, domain, path.stem, families, family)
        ElementTree.fromstring(result)
        if source != result:
            changes[path] = result
    if args.write:
        for path, result in changes.items():
            path.write_bytes(result.encode("utf-8"))
    print(f"{len(paths)} SVG-bestanden geldig, {len(changes)} met kleurwijzigingen.")


if __name__ == "__main__":
    main()
