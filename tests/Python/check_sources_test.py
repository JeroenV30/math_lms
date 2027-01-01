"""De maandelijkse controle moet uitval onderscheiden van verdwenen bronnen."""
import tempfile
import unittest
from datetime import date, timedelta
from pathlib import Path
from unittest.mock import call, patch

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

    def test_final_pass_revalidates_404_and_respects_host_limits(self):
        results = {
            'https://a.org/1': 'HTTP 404', 'https://a.org/2': 'HTTP 429',
            'https://b.org/1': 'HTTP 404', 'https://b.org/2': 'HTTP 404',
            'https://c.org/1': 'HTTP 404', 'https://c.org/2': 'HTTP 410',
        }
        with patch.object(sources.time, 'sleep'), patch.object(
            sources, 'check', side_effect=['HTTP 429', 'OK']
        ) as check:
            sources.recheck_missing(results)
        self.assertEqual(check.call_args_list, [
            call('https://b.org/1', revalidate=True), call('https://c.org/1', revalidate=True),
        ])
        self.assertIn('overgeslagen', results['https://a.org/1'])
        self.assertIn('overgeslagen', results['https://b.org/2'])
        self.assertEqual(results['https://c.org/1'], 'OK')
        self.assertEqual(results['https://c.org/2'], 'HTTP 410')

    def test_only_recently_verified_exact_404_is_a_warning(self):
        url = 'https://example.org/les'
        today = date(2027, 1, 1)
        with tempfile.TemporaryDirectory() as tmp, patch('builtins.print'):
            path = Path(tmp) / 'rapport.txt'
            for status, age, verified_url, expected in [
                ('HTTP 404', 0, url, 0), ('HTTP 404', 89, url, 0),
                ('HTTP 404', 90, url, 1), ('HTTP 404', -1, url, 1),
                ('HTTP 404', 0, url + '2', 1), ('HTTP 410', 0, url, 1),
                ('HTTP 404', 0, None, 1),
            ]:
                with self.subTest(status=status, age=age, verified_url=verified_url):
                    verified = {verified_url: (today - timedelta(days=age)).isoformat()} if verified_url else {}
                    result = sources.write_report(path, {url: ['les.md:5']}, {url: status}, verified, today)
                    self.assertEqual(result, expected)
                    report = path.read_text(encoding='utf-8')
                    self.assertIn(url + '\n    les.md:5', report)
                    self.assertEqual('extern bevestigd' in report, expected == 0)
