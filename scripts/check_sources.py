"""Controleer openbare bronlinks uit lessen. Bewerk lesbestanden nooit automatisch."""
import argparse
import collections
import concurrent.futures
import http.client
import ipaddress
import json
import re
import socket
import time
from datetime import date
from pathlib import Path
from urllib import error, parse, request

ROOT = Path(__file__).resolve().parents[1]
LINK = re.compile(r'\]\((https?://(?:[^\s()]|\([^()\s]*\))+)(?=\s|\))|<(https?://[^>\s]+)>')


def sources(root):
    links = collections.defaultdict(list)
    for path in sorted(root.rglob('*.md')):
        for number, line in enumerate(path.read_text(encoding='utf-8').splitlines(), 1):
            for match in LINK.finditer(line):
                url = parse.urldefrag(match[1] or match[2]).url
                links[url].append(f'{path.relative_to(root).as_posix()}:{number}')
    return links


def public_url(url):
    parts = parse.urlsplit(url)
    if parts.scheme not in ('http', 'https') or not parts.hostname or parts.username is not None or parts.port not in (None, 80, 443):
        raise ValueError('Geen openbare webpagina')
    addresses = socket.getaddrinfo(parts.hostname, None, type=socket.SOCK_STREAM)
    if not addresses or any(not ipaddress.ip_address(a[4][0]).is_global for a in addresses):
        raise ValueError('Geen openbaar adres')


class PublicRedirects(request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        public_url(newurl)
        return super().redirect_request(req, fp, code, msg, headers, newurl)


def check(url, *, revalidate=False):
    try:
        public_url(url)
        opener = request.build_opener(PublicRedirects())
        headers = {'User-Agent': 'HetLeerhuis-LinkCheck/1.0'}
        if revalidate:
            headers['Cache-Control'] = 'no-cache'
        req = request.Request(url, headers=headers)
        with opener.open(req, timeout=12) as result:
            if parse.urlsplit(url).path.lower().endswith('.pdf') and result.headers.get_content_type() == 'text/html':
                return 'PDF opent als webpagina'
            if not result.read(1):
                return 'Leeg antwoord'
            return 'OK'
    except error.HTTPError as exc:
        exc.close()
        return f'HTTP {exc.code}'
    except (OSError, ValueError, http.client.HTTPException) as exc:
        return type(exc).__name__


def check_host(urls):
    # Eén verbinding tegelijk per bron, met rust tussen de verzoeken.
    findings = {}
    for url in urls:
        if findings:
            time.sleep(0.75)
        status = check(url)
        if status in ('HTTP 404', 'HTTP 410'):
            time.sleep(2)
            status = check(url)
        findings[url] = status
        if status == 'HTTP 429':
            break
    return findings


def recheck_missing(results):
    # Wacht tot de overige hosts klaar zijn. Respecteer ook latere limietmeldingen.
    limited = {parse.urlsplit(url).hostname for url, status in results.items() if status == 'HTTP 429'}
    if 'HTTP 404' in results.values():
        time.sleep(10)
    for url, status in results.items():
        if status != 'HTTP 404':
            continue
        host = parse.urlsplit(url).hostname
        if host in limited:
            results[url] = 'HTTP 404 (hercontrole overgeslagen na HTTP 429)'
            continue
        time.sleep(0.75)
        results[url] = check(url, revalidate=True)
        if results[url] == 'HTTP 429':
            limited.add(host)


def write_report(path, links, results, verified, today):
    missing, uncertain = [], []
    for url, locations in links.items():
        status = results.get(url, 'Niet getest na HTTP 429')
        if status == 'OK':
            continue
        category = missing if status in ('HTTP 404', 'HTTP 410') else uncertain
        if status == 'HTTP 404' and url in verified:
            checked = date.fromisoformat(verified[url])
            if 0 <= (today - checked).days < 90:
                category = uncertain
                status = f'HTTP 404 (extern bevestigd op {checked})'
                print(f'Waarschuwing: {status}  {url}')
        category.append(f'{status}  {url}\n    ' + '\n    '.join(locations))

    summary = f'{len(links)} links, {len(missing)} herhaaldelijk niet gevonden, {len(uncertain)} nader te controleren.'
    print(summary)
    path.write_text('\n'.join([summary, '\nNiet gevonden', *missing, '\nHandmatig controleren', *uncertain, '']), encoding='utf-8')
    return int(bool(missing))


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--list', action='store_true', help='Tel de links zonder internetverzoeken')
    parser.add_argument('--domain', choices=sorted(p.name for p in (ROOT / 'content/domains').iterdir() if p.is_dir()))
    parser.add_argument('--report', type=Path, default=Path('broncontrole.txt'))
    parser.add_argument('--verified', type=Path, help='JSON met elders gecontroleerde URL’s en controledatums')
    args = parser.parse_args()
    links = sources(ROOT / 'content/domains' / (args.domain or ''))
    groups = collections.defaultdict(list)
    for url in links:
        groups[parse.urlsplit(url).hostname].append(url)
    print(f'{len(links)} unieke links op {len(groups)} hosts')
    if args.list:
        return 0

    verified = json.loads(args.verified.read_text(encoding='utf-8')) if args.verified else {}
    with concurrent.futures.ThreadPoolExecutor(max_workers=6) as pool:
        results = {}
        for group in pool.map(check_host, sorted(groups.values(), key=len, reverse=True)):
            results.update(group)
    recheck_missing(results)
    return write_report(args.report, links, results, verified, date.today())


if __name__ == '__main__':
    raise SystemExit(main())
