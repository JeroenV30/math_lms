import json
import re
import unittest
from pathlib import Path


ROOT = Path(__file__).resolve().parents[2]
DOMAINS = ROOT / "content" / "domains"


class ImageCreditsTest(unittest.TestCase):
    def test_lesson_images_have_credits_in_their_module_or_course(self):
        for course in DOMAINS.iterdir():
            shared = self.credits(course / "history")
            for module in (course / "modules").glob("*/module.json"):
                files = shared | self.credits(module.parent)
                for lesson in module.parent.glob("*.md"):
                    markdown = lesson.read_text(encoding="utf-8")
                    for image in re.findall(r'!\[[^]]*\]\((/images/[^)\s"]+)', markdown):
                        # Eigen SVG-diagrammen hebben geen externe beeldbron.
                        if not image.lower().endswith(".svg"):
                            self.assertIn(image, files, f"{lesson.name}: voeg {image} toe aan credits.json")

    def credits(self, directory):
        path = directory / "credits.json"
        if not path.exists():
            return set()

        files = set()
        for image in json.loads(path.read_text(encoding="utf-8"))["images"]:
            with self.subTest(path=path.relative_to(ROOT), image=image.get("file")):
                for key in ("file", "title", "author", "license", "source"):
                    self.assertTrue(image.get(key, "").strip(), f"Ontbrekend veld: {key}")
                file = image["file"]
                self.assertTrue(file.startswith("/images/"))
                self.assertTrue((ROOT / "public" / file[1:]).is_file(), file)
                if "original" in image:
                    original = image["original"]
                    self.assertTrue(original.startswith("/images/"))
                    self.assertTrue((ROOT / "public" / original[1:]).is_file(), original)
                files.add(file)
        return files
