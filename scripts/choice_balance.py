"""Controleert of het juiste antwoord bij keuzevragen te raden is aan zijn lengte.

  python scripts/choice_balance.py report [domein]            percentages per module
  python scripts/choice_balance.py list <domein> [NN,NN]      vragen waar het goede antwoord het langst is
  python scripts/choice_balance.py apply <domein> <bestand>   foute alternatieven vervangen

Vervangbestand: { "09-T01": { "oude foute tekst": "nieuwe foute tekst" } }
Het juiste antwoord wordt nooit gewijzigd; feedback op een vervangen alternatief verhuist mee.
"""
import json
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent / 'content' / 'domains'
LIMIT = 0.40


def load(path):
    data = json.loads(path.read_text(encoding='utf-8'))
    return data if isinstance(data, list) else data.get('exercises') or data.get('questions') or []


def files(domain, modules=None):
    for folder in sorted((ROOT / domain / 'modules').iterdir()):
        if modules and folder.name[:2] not in modules:
            continue
        for name in ('exercises.json', 'quiz.json'):
            if (folder / name).exists():
                yield folder / name


def longest(item):
    others = [len(c) for c in item['choices'] if c != item['answer']]
    return len(item['answer']) > max(others)


def report(domains):
    for domain in domains:
        stats = {}
        for path in files(domain):
            for item in load(path):
                if item['type'] == 'choice':
                    stat = stats.setdefault(path.parent.name[:2], [0, 0])
                    stat[0] += 1
                    stat[1] += longest(item)
        total, long = (sum(s[i] for s in stats.values()) for i in (0, 1))
        if total:
            detail = ' '.join(f"{m}:{l}/{n}{'!' if l / n > LIMIT else ''}" for m, (n, l) in stats.items())
            print(f'{domain}: goed antwoord het langst bij {long}/{total} ({long / total:.0%})\n  {detail}')


def show(domain, modules):
    for path in files(domain, modules):
        for item in load(path):
            if item['type'] == 'choice' and longest(item):
                if item.get('context'):
                    print(f"[{item['context'][:400]}]")
                print(f"{item['id']} {item['question']}\n  GOED ({len(item['answer'])}): {item['answer']}")
                for choice in item['choices']:
                    if choice != item['answer']:
                        print(f'  fout ({len(choice)}): {choice}')


def span(text, item):
    """Begin en eind van de vraag in de JSON-tekst, waar "id" ook in het object staat."""
    start = text.index(json.dumps(item['id']))
    while True:
        start = text.rindex('{', 0, start)
        try:
            found, end = json.JSONDecoder().raw_decode(text, start)
        except json.JSONDecodeError:
            continue
        if found == item:
            return start, end


def replace(domain, source):
    todo = json.loads(Path(source).read_text(encoding='utf-8'))
    errors, done = [], 0
    for path in files(domain):
        text = path.read_bytes().decode('utf-8')
        items = load(path)
        for index, item in enumerate(items):
            swaps = todo.pop(item['id'], None) if item['id'] in todo else None
            if not swaps:
                continue
            choices = [swaps.get(c, c) for c in item['choices']]
            missing = [old for old in swaps if old not in item['choices']]
            if item['type'] != 'choice' or missing or item['answer'] in swaps or len({c.strip().lower() for c in choices}) != len(choices):
                errors.append(f"{item['id']}: onbekende tekst, juist antwoord of dubbel alternatief {missing}")
                continue
            start, end = span(text, item)
            part = text[start:end]
            for old, new in swaps.items():
                part = part.replace(json.dumps(old, ensure_ascii=False), json.dumps(new, ensure_ascii=False))
            text = text[:start] + part + text[end:]
            after = json.loads(text)
            after = after if isinstance(after, list) else after.get('exercises') or after.get('questions')
            if after[index]['choices'] != choices or after[index]['answer'] != item['answer']:
                sys.exit(f"{item['id']}: vervangen mislukt, {path} niet opgeslagen")
            done += 1
        path.write_bytes(text.encode('utf-8'))
    errors += [f'{key}: id niet gevonden' for key in todo]
    print(f'{done} vragen aangepast', *errors, sep='\n')


if __name__ == '__main__':
    sys.stdout.reconfigure(encoding='utf-8')
    args = sys.argv[1:]
    if args[:1] == ['report']:
        report(args[1:] or sorted(p.name for p in ROOT.iterdir() if p.is_dir()))
    elif args[:1] == ['list'] and len(args) > 1:
        show(args[1], set(args[2].split(',')) if len(args) > 2 else None)
    elif args[:1] == ['apply'] and len(args) == 3:
        replace(args[1], args[2])
    else:
        sys.exit(__doc__)
