import re
import unittest
from pathlib import Path


DOMAINS = Path(__file__).resolve().parents[2] / "content" / "domains"
PYTHON = re.compile(r"^```python[ \t]*\n(.*?)^```[ \t]*$", re.MULTILINE | re.DOTALL)


class LessonCodeTest(unittest.TestCase):
    def test_python_examples_compile_separately(self):
        # Controleer o.a. inspringing. Voer geen code uit cursusbestanden uit.
        for path in DOMAINS.glob("*/modules/*/*.md"):
            source = path.read_text(encoding="utf-8")
            for block in PYTHON.finditer(source):
                line = source.count("\n", 0, block.start(1)) + 1
                with self.subTest(lesson=path.relative_to(DOMAINS), line=line):
                    compile(block.group(1), f"{path}:{line}", "exec", dont_inherit=True)
