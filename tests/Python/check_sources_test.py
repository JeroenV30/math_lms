"""De maandelijkse controle moet uitval onderscheiden van verdwenen bronnen."""
import tempfile
import unittest
from pathlib import Path
from unittest.mock import patch

from scripts import check_sources as sources


class CheckSourcesTest(unittest.TestCase):
    def test_links_keep_all_locations_and_ignore_fragments(self):
        with tempfile.TemporaryDirectory() as tmp:
            root = Path(tmp)
            (root / 'les.md').write_text(
                '[A](https://example.org/a_(b)#p1)\n[B](https://example.org/a_(b)#p2 "Titel")\n'
                '<https://example.org/c>\n[Lokaal](/kennis/les)', encoding='utf-8')
            self.assertEqual(sources.sources(root), {
                'https://example.org/a_(b)': ['les.md:1', 'les.md:2'],
                'https://example.org/c': ['les.md:3'],
            })

    def test_retry_and_rate_limit(self):
        with patch.object(sources.time, 'sleep'), patch.object(sources, 'check', side_effect=[
            'HTTP 404', 'OK', 'HTTP 410', 'HTTP 410', 'HTTP 429',
        ]):
            self.assertEqual(sources.check_host(['a', 'b', 'c', 'd']), {
                'a': 'OK', 'b': 'HTTP 410', 'c': 'HTTP 429',
            })

    def test_only_public_web_links(self):
        for url in ('file:///not-a-source', 'http://127.0.0.1/', 'https://[::1]/', 'https://name@example.org/'):
            with self.subTest(url=url), self.assertRaises(ValueError):
                sources.public_url(url)
