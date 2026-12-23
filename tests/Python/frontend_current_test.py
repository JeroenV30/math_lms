"""Start alleen met een volledige en actuele Vite-build."""
import json
import os
import shutil
import subprocess
import tempfile
import unittest
from pathlib import Path


class FrontendCurrentTest(unittest.TestCase):
    def test_missing_and_changed_assets(self):
        with tempfile.TemporaryDirectory() as tmp:
            root = Path(tmp)
            (root / 'scripts').mkdir()
            (root / 'resources').mkdir()
            script = root / 'scripts/frontend-current.php'
            shutil.copyfile(Path(__file__).resolve().parents[2] / 'scripts/frontend-current.php', script)

            def status():
                return subprocess.run(['php', str(script)], cwd=root, check=False).returncode

            self.assertEqual(status(), 1)
            build = root / 'public/build'
            build.mkdir(parents=True)
            (build / 'fonts-manifest.json').write_text('{}')
            (build / 'app.js').touch()
            (build / 'app.css').touch()
            manifest = build / 'manifest.json'
            manifest.write_text(json.dumps({
                'resources/js/app.js': {'file': 'app.js'},
                'resources/css/app.css': {'file': 'app.css', 'assets': ['font.woff']},
            }))
            built = manifest.stat().st_mtime + 10
            os.utime(manifest, (built, built))
            self.assertEqual(status(), 1)
            (build / 'font.woff').touch()
            self.assertEqual(status(), 0)
            template = root / 'resources/les.blade.php'
            template.touch()
            os.utime(template, (built + 5, built + 5))
            self.assertEqual(status(), 1)
