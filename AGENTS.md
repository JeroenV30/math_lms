# Het Leerhuis

Leeromgeving met kennisdomeinen (sectie *Kennis door de Eeuwen*) en toepassingen (`content/domains.json`); alle tien kennisdomeinen (222 modules, zie `docs/BOUWPLAN.md`) en tien toepassingen zijn uitgewerkt.

De startpagina (`/`) biedt twee ingangen, de secties in `domains.json`: de kaart van kennis (`/kaart`, sectie `kennis`)
en de toepassingen (`/toepassingen`): korte praktische cursussen in de groepen SubCode (Economie, Bedrijven, WBSO, Innovatie)
en Persoonlijk (Beleggen, Gezonde voeding, Filmhistorie, De Tweede Wereldoorlog, The Art of War, Kleur & kleding; te verbergen in de instellingen).
Filmhistorie en WO2 zijn geschiedeniscursussen: wél tijdlijn en personen, met id's die gelijk zijn aan Geschiedenis.
The Art of War (`art-of-war`) is een boekcursus: Sunzi's tekst hoofdstuk voor hoofdstuk, met tekstpractica en een beperkte tijdlijn. Een toepassing is technisch een gewoon domein
(`section`/`group` in domains.json, cursus in `content/domains/<id>/`, pagina's onder `/kennis/<id>`).
Contentagents voor een toepassing krijgen ook `docs/domains/toepassingen.md` (kortere modules, peiljaar bij bedragen).

Laravel 13 (PHP 8.4+) + SQLite + Blade/Alpine/Tailwind 4/KaTeX. Lokale leeromgeving volgens `build_plan.docx`.

Dit bestand is de enige bron met projectinstructies; `CLAUDE.md` importeert het. Pas dus alleen `AGENTS.md` aan.

- Lesstof hoort in `content/` (Markdown/JSON), nooit in controllers, Blade of JS. Formaat: `docs/CONTENT_GUIDE.md`.
- Na contentwijzigingen: `php artisan content:validate`, `php artisan test` en `node scripts/check-katex.mjs` (rendert alle formules met KaTeX, zonder browser).
  `content:validate` doet ook een taalcontrole (`app/Services/LanguageChecker.php`): dubbele woorden, losse HTML-entiteiten,
  spatie vóór een leesteken, ontbrekende spatie na een zin, dubbele spaties en oneven aanhalingstekens.
  En een dubbelingencontrole (`app/Services/DuplicateChecker.php`): dezelfde persoon of gebeurtenis onder twee id's
  (ook tussen domeinen: daar hoort het dezelfde id te zijn), één id voor twee verschillende dingen, identieke
  vragen, dubbele begrippen/leerdoelen/verwijzingen in een module.json en letterlijk herhaalde alinea's.
  Toetsvragen moeten los leesbaar zijn (geen "Dezelfde …", "hierboven", "vorige vraag"; `Exercise::leansOnLesson`).
  Dezelfde controles (plus JS- en Python-tests) draaien in GitHub Actions bij elke push (`.github/workflows/ci.yml`).
- Antwoordtypen: numeric, decimal, fraction, expression, coordinate, interval, multiple, text, term, choice, order (zie docs/CONTENT_GUIDE.md §4). Checkers in app/Services/AnswerCheckers, geregistreerd in AnswerCheckerFactory.
- Keuzevragen: de app schudt de alternatieven (`Exercise::shuffledChoices`), dus verwijs in uitleg nooit naar "de eerste optie". Het goede
  antwoord mag niet steeds het langste zijn: `python scripts/choice_balance.py report <domein>` (hooguit 40% per module; werkwijze in `docs/KEUZEVRAGEN_BRIEF.md`).
- Gebruik voor toetsen 60% meerkeuze als streefwaarde, met inhoudelijke uitzonderingen volgens `docs/TOETSVRAGEN_BRIEF.md`. Controleer met `python scripts/choice_balance.py share <domein>`.
- Na wijzigingen in de interface draai je `npm run build` en `npm run test:browser` met Chromium. Alleen de hoofdsessie voert de browsertests uit.
- Een nieuwe databasemigratie wordt bij `start.bat` automatisch uitgevoerd; anders `php artisan migrate`.
- Widgets: Alpine-componenten in `resources/js/visualisations/`, views in `resources/views/widgets/`. Binnen `<svg>` geen `<template x-for>` gebruiken (werkt niet); genereer de SVG-inhoud als string met `x-html`, en bind `viewBox` als `:view-box.camel`.
- Regels voor beheersing, toetsdrempels en herhaling staan in `config/course.php`.
- Gebruikersteksten in het Nederlands, je-vorm; toon: universitair leerboek, niet kinderachtig.

## Werkwijze bij contentbouw met agents (usage-zuinig — vaste regel)

- **Model per taak:** modules schrijven/uitbreiden met agents op `model: "sonnet"`; eenvoudige
  zoek- of controletaken op `model: "haiku"` (feitencontrole en SVG-fixes via het agenttype
  `content-check`, `.claude/agents/content-check.md`); Opus (de hoofdsessie) alleen voor coördinatie,
  applicatiecode en eindcontrole.
- **Compacte opdracht:** geef agents `docs/CONTENT_AGENT_BRIEF.md`, `docs/domains/<domein>.md` plus een korte modulespecifieke
  beschrijving. Laat ze geen complete andere modules lezen.
- **Geen browser in agents:** geen screenshots of Playwright; de hoofdsessie test één keer per batch
  centraal (render-scan van alle lessen + browsercontrole van gewijzigde lessen).
- **Begrensd onderzoek:** hooguit ~8 gerichte webzoekopdrachten per module.
- **Parallel:** maximaal 3–4 agents tegelijk; bij een limiet een gestopte agent niet hervatten maar
  een nieuwe Sonnet-agent het resterende werk laten afmaken (bestaande bestanden blijven staan).
- **Afronden:** per batch eerst `python scripts/merge_additions.py <domein>` (voegt de `additions.json`
  van agents samen in course.json en history/), dan per module `content:validate` + `php artisan test`,
  dan commit en push.
