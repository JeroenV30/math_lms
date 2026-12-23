"""Controleer dat parallel geschreven modules gescheiden blijven bij het samenvoegen."""

import json
import tempfile
import unittest
from contextlib import redirect_stdout
from io import StringIO
from pathlib import Path
from unittest.mock import patch

from scripts import merge_additions as merge


class MergeAdditionsTest(unittest.TestCase):
    def setUp(self):
        tmp = tempfile.TemporaryDirectory()
        self.addCleanup(tmp.cleanup)
        root = Path(tmp.name)
        patched = patch.object(merge, 'ROOT', root)
        patched.start()
        self.addCleanup(patched.stop)
        self.course = root / 'vak'
        merge.save(self.course / 'course.json', {'topics': {}})
        merge.save(self.course / 'history/people.json', {'people': [{'id': 'a'}]})
        for n in (1, 2):
            folder = self.course / f'modules/{n:02d}-les'
            merge.save(folder / 'module.json', {'id': n, 'people': ['a'], 'timeline': [f'e{n}']})
            merge.save(folder / 'additions.json', {'events': [{'id': f'e{n}'}], 'topics': {f't{n}': 'Onderwerp'}})

    def run_merge(self, *args):
        with redirect_stdout(StringIO()):
            return merge.main(['vak', *args])

    def test_selectie_beperkt_ook_terugverwijzingen(self):
        self.assertEqual(self.run_merge('--modules', '02'), 0)
        self.assertTrue((self.course / 'modules/01-les/additions.json').exists())
        self.assertFalse((self.course / 'modules/02-les/additions.json').exists())
        self.assertEqual(merge.load(self.course / 'course.json', {})['topics'], {'t2': 'Onderwerp'})
        self.assertEqual(merge.load(self.course / 'history/timeline.json', {})['events'], [{'id': 'e2', 'modules': [2]}])
        people = self.course / 'history/people.json'
        self.assertEqual(merge.load(people, {})['people'][0]['modules'], [2])
        self.assertEqual(self.run_merge(), 0)
        self.assertEqual(merge.load(people, {})['people'][0]['modules'], [1, 2])
        self.assertFalse(list(self.course.glob('modules/*/additions.json')))

    def test_tweede_module_verrijkt_bestaande_koppelingen_zonder_tekst_te_vervangen(self):
        people = self.course / 'history/people.json'
        timeline = self.course / 'history/timeline.json'
        merge.save(people, {'people': [{'id': 'a', 'bio': 'Eerste tekst', 'timeline': ['e1']}]})
        merge.save(timeline, {'events': [{'id': 'e1', 'people': ['a']}]})
        merge.save(self.course / 'modules/02-les/additions.json', {
            'people': [{'id': 'a', 'bio': 'Nieuwe tekst', 'timeline': ['e1', 'e2', 'e2']},
                       {'id': 'b', 'timeline': ['e1']}],
            'events': [{'id': 'e1', 'people': ['b', 'a']}, {'id': 'e2', 'people': ['a']}],
        })
        self.assertEqual(self.run_merge('--modules', '02'), 0)
        person = merge.load(people, {})['people'][0]
        self.assertEqual(person['timeline'], ['e1', 'e2'])
        self.assertEqual(person['bio'], 'Eerste tekst')
        self.assertEqual(merge.load(timeline, {})['events'][0]['people'], ['a', 'b'])

    def test_dry_run_en_onbekend_nummer_veranderen_niets(self):
        def snapshot():
            return {p: p.read_bytes() for p in self.course.rglob('*.json')}
        before = snapshot()
        self.assertEqual(self.run_merge('--dry-run', '--modules', '1', '2'), 0)
        self.assertEqual(snapshot(), before)
        self.assertEqual(self.run_merge('--modules', '1', '3'), 1)
        self.assertEqual(snapshot(), before)
