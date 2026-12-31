"""Controleert of het juiste antwoord bij keuzevragen te raden is aan zijn lengte.

  python scripts/choice_balance.py share [domein]             aandeel meerkeuze per toets
  python scripts/choice_balance.py report [domein]            percentages per module
  python scripts/choice_balance.py list <domein> [NN,NN]      vragen waar het goede antwoord het langst is
  python scripts/choice_balance.py apply <domein> <bestand>   foute alternatieven vervangen

Vervangbestand: { "09-T01": { "oude foute tekst": "nieuwe foute tekst" } }
Het juiste antwoord wordt nooit gewijzigd; feedback op een vervangen alternatief verhuist mee.
"""
import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent / 'content' / 'domains'
LIMIT = 0.40


def questions(data):
    return data if isinstance(data, list) else data.get('exercises') or data.get('questions') or []


def load(path):
    return questions(json.loads(path.read_text(encoding='utf-8')))


def normalize(text):
    return ' '.join(text.split()).lower()


def files(domain, modules=None):
    for folder in sorted((ROOT / domain / 'modules').iterdir()):
        if modules and folder.name[:2] not in modules:
            continue
        for name in ('exercises.json', 'quiz.json'):
            if (folder / name).exists():
                yield folder / name


def longest(item):
    correct = normalize(item['answer'])
    choices = [normalize(c) for c in item['choices']]
    return len(correct) > max(len(c) for c in choices if c != correct)


def share(domains):
    changes = affected = 0
    for domain in domains:
        for path in files(domain):
            if path.name != 'quiz.json':
                continue
            quiz = load(path)
            choices = sum(q['type'] == 'choice' for q in quiz)
            excess = max(0, choices - len(quiz) * 3 // 5)
            changes += excess
            affected += int(excess > 0)
            print(f'{domain} {path.parent.name}: {choices}/{len(quiz)} ({choices / max(1, len(quiz)):.0%}), boven streefwaarde: {excess}')
    print(f'{affected} toetsen boven de streefwaarde van 60%, samen {changes} vragen erboven.')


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
                    if normalize(choice) != normalize(item['answer']):
                        print(f'  fout ({len(choice)}): {choice}')


def span(text, item):
    """Begin en eind van de vraag in de JSON-tekst, waar "id" ook in het object staat."""
    start = re.search(r'"id"\s*:\s*' + re.escape(json.dumps(item['id'])), text).start()
    while True:
        start = text.rindex('{', 0, start)
        try:
            found, end = json.JSONDecoder().raw_decode(text, start)
        except json.JSONDecodeError:
            continue
        if found == item:
            return start, end


def update_question(part, item, swaps):
    if item['type'] != 'choice' or not isinstance(swaps, dict) or not swaps:
        raise ValueError('verwacht een keuzevraag en een lijst vervangingen')
    if any(old not in item['choices'] or normalize(old) == normalize(item['answer']) for old in swaps):
        raise ValueError('onbekende keuze of juist antwoord')
    if any(not isinstance(new, str) or not normalize(new) for new in swaps.values()):
        raise ValueError('leeg of ongeldig alternatief')

    choices = [swaps.get(c, c) for c in item['choices']]
    if len(set(map(normalize, choices))) != len(choices):
        raise ValueError('dubbel alternatief')

    # Behoud inspringing, regeleinden en ongewijzigde JSON-teksten. Vervang
    # per veld in één keer, zodat bij A → B en B → C de nieuwe B blijft staan.
    by_answer = {normalize(old): new for old, new in swaps.items()}

    def replace_token(match):
        old = json.loads(match['value'])
        new = by_answer.get(normalize(old))
        return match[0] if new is None else match['prefix'] + json.dumps(new, ensure_ascii=False)

    expected = {**item, 'choices': choices}
    if 'feedback' in item:
        expected['feedback'] = [
            {**rule, 'answer': by_answer.get(normalize(rule['answer']), rule['answer'])}
            for rule in item['feedback']
        ]
    for field, prefix in [('choices', ''), ('feedback', r'"answer"\s*:\s*')]:
        if not item.get(field):
            continue
        start = re.search(rf'"{field}"\s*:\s*', part).end()
        _, end = json.JSONDecoder().raw_decode(part, start)
        pattern = rf'(?P<prefix>{prefix})(?P<value>"(?:\\.|[^"\\])*")'
        part = part[:start] + re.sub(pattern, replace_token, part[start:end]) + part[end:]
    if json.loads(part) != expected:
        raise ValueError('onverwachte wijziging buiten de keuzes en feedbackantwoorden')
    return part


def replace(domain, source):
    todo = json.loads(Path(source).read_text(encoding='utf-8'))
    if not isinstance(todo, dict):
        sys.exit('Verwacht een JSON-object met vraag-id’s.')
    errors, pending, done = [], {}, 0
    for path in files(domain):
        original = text = path.read_bytes().decode('utf-8')
        for item in questions(json.loads(text)):
            if item['id'] not in todo:
                continue
            swaps = todo.pop(item['id'])
            start, end = span(text, item)
            try:
                part = update_question(text[start:end], item, swaps)
            except ValueError as error:
                errors.append(f"{item['id']}: {error}")
                continue
            if part != text[start:end]:
                text = text[:start] + part + text[end:]
                done += 1
        if text != original:
            pending[path] = text
    errors += [f'{key}: id niet gevonden' for key in todo]
    if errors:
        sys.exit('\n'.join([*errors, 'Geen bestanden aangepast.']))
    for path, text in pending.items():
        path.write_bytes(text.encode('utf-8'))
    print(f'{done} vragen aangepast')


if __name__ == '__main__':
    sys.stdout.reconfigure(encoding='utf-8')
    args = sys.argv[1:]
    if args[:1] == ['share']:
        share(args[1:] or sorted(p.name for p in ROOT.iterdir() if p.is_dir()))
    elif args[:1] == ['report']:
        report(args[1:] or sorted(p.name for p in ROOT.iterdir() if p.is_dir()))
    elif args[:1] == ['list'] and len(args) > 1:
        show(args[1], set(args[2].split(',')) if len(args) > 2 else None)
    elif args[:1] == ['apply'] and len(args) == 3:
        replace(args[1], args[2])
    else:
        sys.exit(__doc__)
