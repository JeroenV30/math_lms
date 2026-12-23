"""De verdeling van antwoordlengtes en het veilig vervangen van afleiders."""

import json
import tempfile
import unittest
from contextlib import redirect_stdout
from io import StringIO
from pathlib import Path
from unittest.mock import patch

from scripts import choice_balance as balance


class ChoiceBalanceTest(unittest.TestCase):
    def test_correct_answer_is_not_too_often_the_longest(self):
        for domain in balance.ROOT.iterdir():
            if not (domain / 'modules').is_dir():
                continue
            modules = {}
            for path in balance.files(domain.name):
                modules.setdefault(path.parent, []).extend(
                    balance.longest(item) for item in balance.load(path) if item['type'] == 'choice'
                )
            for folder, results in modules.items():
                with self.subTest(module=folder):
                    self.assertLessEqual(sum(results), len(results) * balance.LIMIT)


class ReplaceTest(unittest.TestCase):
    def setUp(self):
        tmp = tempfile.TemporaryDirectory()
        self.addCleanup(tmp.cleanup)
        root = Path(tmp.name)
        patched = patch.object(balance, 'ROOT', root)
        patched.start()
        self.addCleanup(patched.stop)
        self.source = root / 'swaps.json'
        folder = root / 'vak/modules/01-les'
        folder.mkdir(parents=True)
        self.path = folder / 'exercises.json'
        self.quiz = folder / 'quiz.json'
        item = {
            'id': '01-001', 'type': 'choice', 'question': 'A', 'answer': 'Goed zo',
            'choices': ['A', 'B', 'Goed zo'],
            'feedback': [{'answer': 'a', 'message': 'A'}, {'answer': 'B', 'message': 'B'}],
        }
        data = {'exercises': [{'id': '01-002', 'type': 'numeric', 'question': '01-001'}, item]}
        self.path.write_bytes(json.dumps(data, indent=2).replace('\n', '\r\n').encode())
        self.quiz.write_text(json.dumps([{**item, 'id': '01-T01'}]), encoding='utf-8')

    def apply(self, swaps):
        self.source.write_text(json.dumps(swaps), encoding='utf-8')
        with redirect_stdout(StringIO()):
            balance.replace('vak', self.source)

    def test_swaps_are_simultaneous_and_preserve_unrelated_text(self):
        new = 'Een "citaat" en één \\ teken'
        with patch.object(Path, 'write_bytes', autospec=True, side_effect=Path.write_bytes) as write:
            self.apply({'01-001': {'A': 'B', 'B': new}})
            self.assertEqual([call.args[0] for call in write.call_args_list], [self.path])
        item = balance.load(self.path)[1]
        self.assertEqual(item['choices'], ['B', new, 'Goed zo'])
        self.assertEqual(item['feedback'], [{'answer': 'B', 'message': 'A'}, {'answer': new, 'message': 'B'}])
        self.assertEqual(item['question'], 'A')
        self.assertIn(b'\r\n', self.path.read_bytes())

    def test_invalid_batch_leaves_every_file_intact(self):
        before = self.path.read_bytes(), self.quiz.read_bytes()
        for key, swaps in [
            ('onbekend', {'A': 'C'}), ('01-002', {'A': 'C'}), ('01-T01', {'Goed zo': 'C'}),
            ('01-T01', {'A': 'Goed\t ZO'}), ('01-T01', {'A': ' '}), ('01-T01', {'X': 'Y'}),
        ]:
            with self.subTest(key=key, swaps=swaps):
                with self.assertRaisesRegex(SystemExit, 'Geen bestanden aangepast'):
                    self.apply({'01-001': {'A': 'C'}, key: swaps})
                self.assertEqual(before, (self.path.read_bytes(), self.quiz.read_bytes()))
