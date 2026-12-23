import re
import unittest
from pathlib import Path
from xml.etree import ElementTree


IMAGES = Path(__file__).resolve().parents[2] / "public" / "images"


class DiagramTest(unittest.TestCase):
    def test_arrowheads_on_separate_paths(self):
        # SVG tekent marker-end alleen op het laatste punt van een path.
        # Losse pijlen in één path verliezen daardoor hun eerdere pijlpunten.
        for file in IMAGES.rglob("*.svg"):
            with self.subTest(file=file.relative_to(IMAGES)):
                svg = ElementTree.parse(file)
                for path in svg.iter("{http://www.w3.org/2000/svg}path"):
                    if path.get("marker-end", "none") == "none":
                        continue
                    d = path.get("d", "")
                    self.assertLessEqual(
                        len(re.findall("[Mm]", d)), 1,
                        f"Gebruik een eigen path per pijl met marker-end: {d[:90]}",
                    )
