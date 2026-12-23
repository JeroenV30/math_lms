"""Voeg de additions.json van modules samen in de gedeelde bestanden van een cursus.

Content-agents wijzigen course.json en history/*.json niet zelf; ze leveren nieuwe
tijdlijngebeurtenissen, personen en onderwerpen aan in <moduledir>/additions.json.
Dit script voegt die samen en verwijdert daarna de additions.json.

    python scripts/merge_additions.py geschiedenis            # samenvoegen
    python scripts/merge_additions.py geschiedenis --dry-run  # alleen tonen
    python scripts/merge_additions.py geschiedenis --modules 02 03  # alleen deze batch

Bij een bestaand id blijft de tekst behouden. Verwijzingen naar modules, personen
en tijdlijngebeurtenissen uit de nieuwe bijdrage worden toegevoegd zonder dubbels.

Daarna krijgt elke gebeurtenis en persoon waarnaar een module.json verwijst (timeline,
people) die module in haar lijst `modules`, ook als er geen additions.json was.
"""

import argparse
import json
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent / 'content' / 'domains'


def load(path: Path, default):
    return json.loads(path.read_text(encoding='utf-8')) if path.exists() else default


def save(path: Path, data) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(json.dumps(data, ensure_ascii=False, indent=2) + '\n', encoding='utf-8', newline='\n')


def merge_items(existing: list, new: list, kind: str, source: str) -> int:
    by_id = {item['id']: item for item in existing}
    added = 0
    for item in new:
        current = by_id.get(item['id'])
        if current is None:
            existing.append(item)
            by_id[item['id']] = item
            added += 1
            continue
        updated = False
        for field in ('modules', 'timeline' if kind == 'persoon' else 'people'):
            links = current.get(field, [])
            extra = [v for v in dict.fromkeys(item.get(field, [])) if v not in links]
            if not extra:
                continue
            current[field] = sorted(links + extra) if field == 'modules' else links + extra
            print(f'  {kind} {item["id"]}: {field} aangevuld met {extra} ({source})')
            updated = True
        if not updated:
            print(f'  {kind} {item["id"]} bestaat al, overgeslagen ({source})')
    return added


def link_modules(modules: list, items: list, field: str, kind: str) -> bool:
    """Zet elke module die naar een item verwijst in de lijst `modules` van dat item."""
    by_id = {item['id']: item for item in items}
    changed = False
    for module in modules:
        for item_id in module.get(field, []):
            item = by_id.get(item_id)
            if item is not None and module['id'] not in item.setdefault('modules', []):
                item['modules'] = sorted(item['modules'] + [module['id']])
                print(f'  {kind} {item_id}: module {module["id"]} toegevoegd')
                changed = True
    return changed


def main(argv=None) -> int:
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument('domain', metavar='domein')
    parser.add_argument('--dry-run', action='store_true', help='Toon de wijzigingen zonder op te slaan.')
    parser.add_argument('--modules', nargs='+', type=int, metavar='nummer',
                        help='Verwerk alleen de toevoegingen en verwijzingen van deze modules.')
    args = parser.parse_args(argv)
    domain = args.domain
    course_dir = ROOT / domain
    if not (course_dir / 'course.json').exists():
        print(f'Onbekend domein: {domain}')
        return 1

    course = load(course_dir / 'course.json', {})
    timeline_path = course_dir / 'history' / 'timeline.json'
    people_path = course_dir / 'history' / 'people.json'
    people_key = 'people'

    timeline = load(timeline_path, {'events': []})
    people = load(people_path, {people_key: []})
    files = sorted(course_dir.glob('modules/*/additions.json'))
    modules = {p.parent: load(p, {}) for p in sorted(course_dir.glob('modules/*/module.json'))}
    if args.modules:
        selected = set(args.modules)
        modules = {folder: m for folder, m in modules.items() if m.get('id') in selected}
        missing = selected - {m['id'] for m in modules.values()}
        if missing:
            print(f'Onbekende modules in {domain}: {sorted(missing)}')
            return 1
        files = [p for p in files if p.parent in modules]

    for path in files:
        source = path.parent.name
        data = load(path, {})
        events = merge_items(timeline['events'], data.get('events', []), 'gebeurtenis', source)
        persons = merge_items(people[people_key], data.get('people', []), 'persoon', source)
        topics = 0
        for key, label in data.get('topics', {}).items():
            if key not in course.setdefault('topics', {}):
                course['topics'][key] = label
                topics += 1
        print(f'{source}: {events} gebeurtenissen, {persons} personen, {topics} onderwerpen')

    batch = list(modules.values())
    linked = link_modules(batch, timeline['events'], 'timeline', 'gebeurtenis')
    linked = link_modules(batch, people[people_key], 'people', 'persoon') or linked

    if not files and not linked:
        print('Geen additions.json gevonden, en alle verwijzingen kloppen al.')
        return 0

    if args.dry_run:
        print('(dry run: niets opgeslagen)')
        return 0

    timeline['events'].sort(key=lambda e: e.get('sort_year', 0))
    people[people_key].sort(key=lambda p: p.get('sort_year', 0))
    save(course_dir / 'course.json', course)
    save(timeline_path, timeline)
    save(people_path, people)
    for path in files:
        path.unlink()
    return 0


if __name__ == '__main__':
    sys.exit(main())
