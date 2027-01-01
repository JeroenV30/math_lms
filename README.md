# Het Leerhuis

Een lokaal draaiende, interactieve leeromgeving met twee ingangen.

- **Kennis door de Eeuwen**: tien kennisdomeinen, van wiskunde en natuurkunde tot
  geschiedenis, filosofie en kunst. Elk domein is een eigen cursus die van een
  toegankelijk begin opbouwt tot het niveau van een eerste studiejaar, met de
  geschiedenis van het denken als leidraad. Alle tien kennisdomeinen zijn volledig uitgewerkt.
- **Toepassingen**: tien korte cursussen in de groepen SubCode en Persoonlijk.
  De groep Persoonlijk kun je verbergen in de instellingen.

Gebouwd volgens `build_plan.docx`.

**Kern:** begrijpen → toepassen → fouten maken → uitleg krijgen → opnieuw proberen → beheersen.

## Mijn Leerhuis

Na je eerste leeractiviteit kies je op de startpagina een programma van 15, 30 of 60 minuten. **Mijn Leerhuis** (`/mijn-leerhuis`) toont je zichtbare cursussen, fouten, herhalingen en bewaarde lessen. De tijd per onderdeel is een schatting. Het programma combineert openstaande fouten, geplande herhaling en verder lezen. Stel in **Instellingen** desgewenst een weekdoel in. Iedere nieuw afgeronde les telt één keer, vanaf maandag.

- **Verder leren** opent je laatst bezochte ongelezen les, de eerstvolgende ongelezen les of de toets. Een bezoek telt na 20 zichtbare seconden, bij een ingeleverde oefening of bij het afronden van de les.
- **Fouten oefenen** staat ook onder Oefenen en bij de toetsuitslag. Bekijk je vorige poging, filter op onderwerp of lees de bijbehorende les terug. Zodra je de vraag goed beantwoordt, verdwijnt ze bij het vernieuwen uit de lijst. Je oorspronkelijke toetsscore blijft staan.
- Open **Notitie en bladwijzer** onder een lestitel en kies **Opslaan**. Via `/mijn-leerhuis/bewaard` kun je je teksten en bladwijzers terugvinden. Alles staat lokaal in dezelfde leeromgeving. Iedereen met toegang tot dit profiel kan de notities lezen.
- Zoek via `/zoeken` in alle zichtbare cursussen of binnen een domein. Filter op domein en soort resultaat en blader per twintig treffers door de lijst.

## Stand van zaken

Elk domein heeft een moduleplan; uitgewerkte modules hebben lessen, oefeningen en een toets.

| Domein | Modules uitgewerkt | Lessen | Oefeningen | Toetsvragen | Tijdlijn | Personen |
|---|---|---|---|---|---|---|
| Wiskunde | 42 van 42 | 330 | 1.746 | 630 | 60 | 23 |
| Geschiedenis | 23 van 23 | 184 | 772 | 345 | 359 | 221 |
| Natuurkunde & chemie | 25 van 25 | 200 | 838 | 375 | 86 | 71 |
| Biologie | 21 van 21 | 168 | 693 | 315 | 99 | 80 |
| Aarde & ruimte | 17 van 17 | 136 | 566 | 255 | 72 | 57 |
| Mens & maatschappij | 18 van 18 | 144 | 602 | 270 | 73 | 48 |
| Taal & communicatie | 20 van 20 | 160 | 668 | 300 | 70 | 50 |
| Filosofie | 18 van 18 | 144 | 591 | 270 | 58 | 57 |
| Technologie & informatica | 18 van 18 | 144 | 605 | 270 | 72 | 42 |
| Kunst & cultuur | 20 van 20 | 160 | 668 | 300 | 82 | 48 |

Alle 222 modules van de kennisdomeinen zijn beschikbaar. Samen bevatten ze 1.770 lessen, 7.749 oefeningen en 3.330 toetsvragen.
Het [bouwplan voor de kennisdomeinen](docs/BOUWPLAN.md) beschrijft de volgorde en de afgeronde onderdelen.

### Toepassingen

| Groep | Cursus | Modules | Lessen |
|---|---|---:|---:|
| SubCode | Economie | 4 | 20 |
| SubCode | Bedrijven | 4 | 20 |
| SubCode | WBSO | 4 | 20 |
| SubCode | Innovatie | 4 | 20 |
| Persoonlijk | Beleggen | 4 | 20 |
| Persoonlijk | Gezonde voeding | 4 | 20 |
| Persoonlijk | Filmhistorie | 4 | 20 |
| Persoonlijk | De Tweede Wereldoorlog | 4 | 20 |
| Persoonlijk | The Art of War | 7 | 37 |
| Persoonlijk | Kleur & kleding | 1 | 5 |

### Rekenen & Wiskunde

| Onderdeel | Inhoud | Diepgang |
|---|---|---|
| Deel I – Fundamenten (modules 1–6) | 43 lessen, 216 oefeningen, 90 toetsvragen | uitgebreid |
| Deel II – Breuken, verhoudingen en meten (modules 7–12) | 47 lessen, 258 oefeningen, 90 toetsvragen | uitgebreid |
| Deel III – Van rekenen naar algebra (modules 13–18) | 48 lessen, 263 oefeningen, 90 toetsvragen | uitgebreid |
| Deel IV – Functies, driehoeken en kans (modules 19–24) | 48 lessen, 266 oefeningen, 90 toetsvragen | uitgebreid |
| Deel V – Groei, verandering en analyse (modules 25–30) | 48 lessen, 244 oefeningen, 90 toetsvragen | uitgebreid |
| Deel VI – Toegepaste wiskunde (modules 31–35) | 40 lessen, 190 oefeningen, 75 toetsvragen | uitgebreid |
| Deel VII – Statistiek (modules 36–42) | 56 lessen, 309 oefeningen, 105 toetsvragen | uitgebreid |
| Historische tijdlijn | 60 gebeurtenissen | |
| Oefenengine | numeric, decimal, fraction, expression, coordinate, interval, multiple, text, choice, order (+ foutenanalyse) | |
| Voortgang, beheersing, spaced repetition | werkend; herhalingsinterval groeit mee, back-up via Instellingen | |

Alle 42 modules zijn beschikbaar en uitgebreid: samen 330 lessen, 1.746 oefeningen
en 630 toetsvragen (ruim 2,5 miljoen tekens lesstof). *Uitgebreid* betekent het
volle niveau uit het bouwplan: ca. tien boekpagina's per module, veel uitgewerkte
voorbeelden en foutenanalyse. Open interpretatievragen worden opgeslagen voor vergelijking met
modelantwoorden; ze tellen niet mee voor automatische beheersing. Het
eindonderzoek bevat een echte lokale dataset, een uitgewerkt onderzoek en een
rubric voor zelfbeoordeling van je eigen rapport.

## Installatie

Vereist: PHP 8.4.1+ (met pdo_sqlite), Composer, Node 20+.

```bash
composer install
cp .env.example .env        # DB_CONNECTION=sqlite staat al goed
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve           # http://127.0.0.1:8000
```

Tijdens ontwikkelen in een tweede terminal `npm run dev` voor live herladen.

### Starten met een dubbelklik (Windows)

Na de installatie kun je dubbelklikken op [`start.bat`](start.bat). Het bestand
bouwt de vormgeving en scripts als de bronbestanden nieuwer zijn of de build onvolledig is, start de lokale server en opent de applicatie
automatisch in je browser. Het kiest de eerste vrije poort vanaf 8000 (tot en
met 8099). Als poort 8000 bezet is, opent het bijvoorbeeld
<http://127.0.0.1:8001>. Het gekozen adres staat ook in het servervenster.
Laat het servervenster open zolang je de applicatie gebruikt; sluit het om de
server te stoppen. Je kunt ook een snelkoppeling naar `start.bat` op je
bureaublad zetten.

> De ingebouwde PHP-server verwerkt op Windows één verzoek tegelijk. Voor
> dagelijks gebruik is dat prima; bij heel snel klikken kan een pagina even
> blijven hangen. Herstart dan `php artisan serve`.

## Architectuur

Content en applicatielogica zijn volledig gescheiden (bouwplan §4):

- **Laag A – content** (`content/`): Markdown en JSON. Zie
  [`docs/CONTENT_GUIDE.md`](docs/CONTENT_GUIDE.md) voor het exacte formaat;
  `php artisan content:ids <domein>` toont de tijdlijn- en persoon-id's.
- **Laag B – applicatie** (`app/`, `resources/`, `routes/`): Laravel leest en
  presenteert de content.
- **Laag C – gebruikersgegevens** (SQLite) bewaart pogingen, voortgang,
  beheersing, notities, bladwijzers en instellingen.

```
ContentService ──► LessonRenderer / MarkdownRenderer ──► lessen, kaders, KaTeX, widgets
       │
       ▼
ExerciseService ──► AnswerCheckerFactory ──► tien antwoordtypen, inclusief meerdere invoervelden
       │
       ├──► exercise_attempts
       ├──► MasteryService (topic_mastery: +3 goed, +1 met hint, −5 fout; toets +5/−5;
       │                    interval ×2 per geslaagde herhaling, tot een half jaar)
       └──► ProgressService (module_progress: afgerond ≥ 70%, beheerst ≥ 85%)
                    │
                    ▼
             ReviewService (maximaal drie vragen per gepland onderwerp en tien per sessie)
```

Instelbare regels (drempels, beheersingspunten, herhalingsintervallen en -groei) staan in
[`config/course.php`](config/course.php).

Herhaling: elk onderwerp heeft een ondergrens voor het interval die uit de
beheersing volgt (4 uur tot 30 dagen). Gaat een herhaling op tijd en zonder hulp
goed, dan verdubbelt het interval (tot 180 dagen); een fout antwoord zet het
terug. Eerder oefenen schuift de herhaling op, maar laat het interval niet groeien.

## Toetsen en voortgang

Elke gelezen les en elke gehaalde toets tellen één keer voor de voortgang van de cursus.
Tijdens een toets bewaart je browser een concept op dit adres. Bij een verlopen sessie
kun je de toets opnieuw openen. Na inleveren vervalt alleen het bijbehorende concept.
Een verlopen toetsversie levert geen tweede poging op.

Een overgeslagen vraag telt mee in het totaal van de toets en levert geen punten op.
Alleen ingevulde antwoorden tellen voor fouten en beheersing. De verandering per onderwerp
is begrensd op 20 punten per toets. Elke hoofdstuktoets en eerste herkansing bevat
maximaal 60% meerkeuze. De herkansing gebruikt andere vragen dan de vorige poging.
Bij [omzetting van vragen](docs/TOETSVRAGEN_BRIEF.md) blijven eerdere uitslagen
naar de oorspronkelijke vragen verwijzen.

### Oude bezoeken

Met `php artisan progress:prune-visits` bekijk je aantallen losse bezoeken.
De opdracht verandert standaard niets. Ook een onafgeronde leessessie kan een los bezoek
zijn. Maak vooraf een back-up. Controleer de selectie met `--before=JJJJ-MM-DD` met de
datum van ingebruikname als grens. Alleen met die datum én `--force` worden de geselecteerde
bezoeken zonder gelezen lessen, notities, opgaven of toetsen verwijderd.

## Back-up

Alle leerdata staat in `database/database.sqlite`. Via **Instellingen** download je
een back-up (JSON) en zet je die terug; daar kun je ook de voortgang van één
domein wissen. `start.bat` voert nieuwe databasemigraties automatisch uit; start je
zonder `start.bat`, draai dan na een update `php artisan migrate`.

Back-ups vanaf versie 2 bevatten ook de notities en bladwijzers. Terugzetten van zo’n back-up vervangt deze gegevens. Een oudere back-up terugzetten of de voortgang wissen laat je huidige notities en bladwijzers staan.

## Broncontrole

GitHub Actions draait **Broncontrole** op de eerste dag van de maand. Je kunt deze workflow ook handmatig starten. Het rapport `broncontrole.txt` vermeldt de lesbestanden en regelnummers. De controle probeert een HTTP 404 of 410 na twee seconden opnieuw. Bij een aanhoudende 404 volgt na de volledige scan nog een poging met `Cache-Control: no-cache`. Na een HTTP 429 stoppen alle verzoeken aan die host. Tijdelijke uitval, toegangsbeperkingen en een pdf die als webpagina opent vragen om handmatige controle. De controle wijzigt geen lesstof.

Een herhaalde HTTP 404 of 410 laat de workflow mislukken. Soms geeft alleen GitHub een 404. Controleer dan buiten GitHub of de pagina bereikbaar is en de juiste inhoud toont. Leg pas daarna de exacte URL zonder fragment en de controledatum vast in `scripts/verified_sources.json`. Met `--verified scripts/verified_sources.json` blijft de workflow die URL testen en verschijnt een 404 gedurende 90 dagen als waarschuwing in de samenvatting en het rapport. Daarna telt de fout automatisch weer mee. Een 410 blijft een fout. Lokaal geldt standaard geen uitzondering.

Lokaal tel je met `python scripts/check_sources.py --list` de unieke externe links in de Markdown-lessen. Gebruik bijvoorbeeld `python scripts/check_sources.py --domain kleuren` voor een kleine controle of laat de domeinkeuze weg voor alle cursussen.

## Content toevoegen

1. Vul `content/domains/<domein>/modules/NN-slug/module.json` aan en zet `status` op `available`.
2. Schrijf de lessen in Markdown (kaders `:::history`, formules `$…$`,
   directieven `{{ exercise: NN-001 }}`, `{{ widget: … }}`).
3. Zet oefeningen in `exercises.json` en de toets in `quiz.json`.
4. Controleer met:

```bash
php artisan content:validate
```

## Tests

GitHub Actions draait bij elke push alle onderstaande controles
([`.github/workflows/ci.yml`](.github/workflows/ci.yml)). Lokaal:

```bash
php artisan content:validate
php artisan test
node scripts/check-katex.mjs
npm run build
npx playwright install chromium
npm run test:browser
```

De browsertests gebruiken poort 8123 en een eigen database onder
`storage/framework/testing/`. Ze controleren ook toetsenbordbediening en voeren
axe uit in beide thema’s. Controle met een schermlezer blijft apart nodig.

Voor de interactieve visualisaties (PowerShell):

```powershell
$javascriptTests = @(Get-ChildItem tests/JavaScript -Filter '*.test.mjs' | ForEach-Object { $_.FullName })
node --test @javascriptTests
```

Voor de referentieanalyse van het eindonderzoek (optioneel, Python 3):

```text
python tests/Python/research_analysis_test.py
python content/domains/wiskunde/modules/42-eindonderzoek/analyse.py
```

De analyse gebruikt alleen de Python-standaardbibliotheek en leest de bestaande
CSV. De datasetbron, CC0-licentie, jaarselectie en vertaalde kolommen zijn
vastgelegd in `content/domains/wiskunde/modules/42-eindonderzoek/dataset.json`.

De engine-tests draaien op een kleine vaste testcursus (`tests/Fixtures/content`);
`ContentIntegrityTest` valideert de echte content.

## Routes

`/` startpagina · `/kaart` kaart van kennis · `/toepassingen` toepassingen ·
`/kennis/{domein}` dashboard (of opzet van een domein in voorbereiding) ·
`/kennis/{domein}/cursus` · `…/cursus/{module}` · `…/cursus/{module}/les/{les}` · `…/cursus/{module}/toets` ·
`/kennis/{domein}/oefenen` · `…/herhalen` · `…/voortgang` · `…/tijdlijn` · `…/personen` · `…/begrippen` ·
`…/formules` · `…/zoeken` · `/tijdlijn` (alle domeinen) · `/zoeken` (alle domeinen) · `/instellingen`. Oude adressen (`/course/…`, `/practice` …) verwijzen door naar wiskunde.

## Bewust niet in versie 1

Accounts, cloud, AI-tutor, badges, rankings, CMS, docentomgeving en API
(bouwplan §47). De database is zo opgezet dat later een `user_id` kan worden
toegevoegd.

## Kennisdomeinen

Links in de applicatie staat een navigatiebalk met de domeinen (in te klappen
tot monogrammen). De startpagina verwijst naar de kaart en de toepassingen.
De domeinen staan in `content/domains.json`
(naam, kernwoorden, kleur, status en voorziene opbouw).

Elk domein is een eigen cursus in `content/domains/{domein}/` met dezelfde
structuur (course.json, modules/, history/) en dezelfde engine: lessen,
oefeningen, toetsen, beheersing en herhaling, met voortgang per cursus. Alle
pagina's van een domein staan onder `/kennis/{domein}/…`. Het cursusoverzicht
toont de onderdelen en de voortgang per module.

De domeinen zijn met elkaar verbonden (`ConnectionService`). Een persoon die in
meer domeinen voorkomt (zelfde id in `history/people.json`, bijv. Aristoteles),
verwijst naar het profiel in de andere domeinen. Een module toont modules uit
andere domeinen waarin dezelfde personen terugkomen. `/tijdlijn` zet de
gebeurtenissen van alle domeinen op één tijdlijn, ingedeeld in de tijdvakken uit
`content/domains.json` → `periods`.

Per cursus regelt `course.json` ook de teksten die per vak verschillen: `labels`
(bijv. *Wiskundigen*, *Historici*) en `pages` (koppen van tijdlijn, personen,
cursusoverzicht …). Het menu toont alleen de onderdelen die een cursus heeft.

![Kaart van menselijke kennis](docs/kennisdomeinen.jpg)
