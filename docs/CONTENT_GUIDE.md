# Contentgids – Het Leerhuis

Alle cursusinhoud staat in `content/`. De applicatie leest deze bestanden; er staat
geen lesstof in controllers, Blade of JavaScript. Nieuwe lessen of oefeningen
toevoegen = bestanden aanpassen, niet programmeren.

Sla Markdown en JSON op als **UTF-8 zonder BOM**. Een BOM vóór het eerste
JSON-teken verhindert dat de applicatie de modulelijst leest. In Windows
PowerShell 5.1 voegt `Set-Content -Encoding UTF8` die bytes toe. Gebruik daar
`[System.IO.File]::WriteAllText($pad, $tekst, [System.Text.UTF8Encoding]::new($false))`
met een absoluut pad, of schrijf in Python met `encoding="utf-8"`.

Elk kennisdomein met een cursus heeft een eigen map `content/domains/<domein>/` met
precies dezelfde opbouw; de cursus is dan te vinden onder `/kennis/<domein>/…`.
Hieronder het voorbeeld van wiskunde.

```
content/
├── domains.json                # alle kennisdomeinen (kaart, kleuren, status) en tijdvakken van /tijdlijn
└── domains/wiskunde/
    ├── course.json             # delen, onderwerpen (topics) en cursusinfo
    ├── history/
    │   ├── timeline.json       # historische tijdlijn (/kennis/wiskunde/tijdlijn)
    │   └── people.json         # personen (/kennis/wiskunde/personen)
    └── modules/
    └── 01-wat-is-een-getal/
        ├── module.json         # metadata, leerdoelen, begrippen, lessen
        ├── 01-introductie.md   # lessen in Markdown (volgorde = module.json)
        ├── 02-theorie-a.md
        ├── ...
        ├── exercises.json      # oefeningen
        └── quiz.json           # hoofdstuktoets
```

Afbeeldingen staan in `public/images/{history,diagrams,timelines,<domein>}/` (portretten van wiskundigen in `public/images/wiskunde/`)
en worden in Markdown aangeroepen als `/images/diagrams/bestand.svg`.

---

## 1. Doelgroep en toon

Dit hoofdstuk geldt voor elk domein; de voorbeelden komen uit wiskunde. Wat per
domein verschilt (lesopbouw, oefentypen, bronnen), staat in `docs/domains/<domein>.md`.

- Volwassen (her)leerder die een vak vanaf de basis (opnieuw) opbouwt
  tot HBO/WO-niveau. **Niet kinderachtig**: denk "universitair leerboek ×
  moderne educatieve webapp".
- Nederlands, je-vorm, rustige korte zinnen, kleine stappen. Eerst begrijpen,
  dan de formule.
- Elke module koppelt de kennis aan het probleem of de vraag waaruit ze ontstond.
- Historische feiten moeten kloppen. Gebruik voorzichtige formuleringen
  ("ongeveer", "waarschijnlijk", "volgens de meeste onderzoekers") waar de
  wetenschap onzeker is. Geen verzonnen anekdotes.

## 2. module.json

```json
{
  "id": 1,
  "slug": "wat-is-een-getal",
  "title": "Wat is een getal?",
  "part": 1,
  "status": "available",
  "historical_period": "Prehistorie",
  "estimated_difficulty": 1,
  "estimated_minutes": 90,
  "prerequisites": [],
  "topics": ["counting", "number-line"],
  "core_question": "Wat betekent het eigenlijk dat acht appels en acht schapen allebei \"acht\" zijn?",
  "summary": "Eén of twee zinnen voor het cursusoverzicht.",
  "learning_goals": ["Je kunt ...", "Je begrijpt ..."],
  "glossary": [
    { "term": "Hoeveelheid", "definition": "Hoeveel dingen er zijn, los van wat die dingen zijn." }
  ],
  "formulas": [
    { "name": "Deling met rest", "latex": "a = q \\cdot b + r", "usage": "...", "origin": "..." }
  ],
  "lessons": [
    { "slug": "introductie", "title": "Acht schapen", "file": "01-introductie.md", "kind": "intro" }
  ],
  "timeline": ["ishango-been"],
  "people": ["brahmagupta"]
}
```

- `status`: `available` (inhoud klaar) of `planned` (alleen metadata).
- `kind` per les: `intro`, `theory`, `history`, `practice`, `summary`.
- `topics`: alleen sleutels uit `course.json → topics`.
- `timeline` / `people`: id's uit `history/*.json` van de cursus; bekijk ze met
  `php artisan content:ids <domein>`. Gebruik voor een persoon die al in een ander
  domein staat dezelfde id (bijv. `aristoteles`): daarmee koppelt de app de domeinen
  aan elkaar (profielen en "Verwant in andere domeinen" bij een module).
- `formulas` alleen waar het vak formules heeft.

### Vaste lesindeling (contentsjabloon)

| Bestand | Inhoud (sjabloon §37) |
|---|---|
| `01-introductie.md` | Historische opening (concreet probleem), "Waarom bestaat deze wiskunde?", `{{ goals }}`, `{{ glossary }}` |
| `02-theorie-a.md` | Theorie A, voorbeelden A, begeleide oefeningen A |
| `03-theorie-b.md` | Theorie B, voorbeelden B, oefeningen B |
| `04-historisch-intermezzo.md` | Verdieping over een persoon, bron of cultuur |
| `05-praktijk-en-uitdaging.md` | Praktijktoepassing, zelfstandig oefenen, één uitdaging |
| `06-samenvatting.md` | Samenvatting, wat je nu moet beheersen, verwijzing naar de toets |

Een module mag extra theorielessen hebben (`03b-theorie-c.md` enz.), zolang ze in
`lessons` staan.

## 3. Markdown

Gewone CommonMark/GFM (koppen, lijsten, tabellen, vet, afbeeldingen) plus:

### Formules (KaTeX)

- Inline: `$a^2 + b^2 = c^2$`
- Blok:
  ```
  $$
  37 \times 14 = 37 \times (10 + 4) = 370 + 148 = 518
  $$
  ```
- Decimale komma in KaTeX: `3{,}14`. Duizendtallen: `1\,000` of gewoon `1000`.
- **Gebruik `$` nooit voor geld.** Schrijf `€ 4,50`.

### Kaders

```
:::history Egypte, ca. 1650 v.Chr.
Negen broden moeten eerlijk worden verdeeld over tien arbeiders...
:::
```

Soorten: `history` (historisch kader), `definition`, `theory`, `example`
(uitgewerkt voorbeeld), `formula`, `tip`, `warning`, `practice`, `challenge`,
`summary`, `question` (denkvraag vóór de uitleg). De tekst na het type is de titel
(optioneel). Kaders kunnen niet genest worden.

### Afbeeldingen

`![Alt-tekst](/images/history/ishango.jpg "Bijschrift — bron, licentie")`

Teken eigen SVG’s met inkt `#13241F`, het accent van de vakfamilie uit `content/domains.json` en oker `#92620D`.
Behoud betekenisvolle kleuren bij bijvoorbeeld water of een legenda. Onderscheid reeksen ook met tekst, lijnstijlen of vormen.
Gebruik minimaal 14 px voor labels bij een viewBox van 600 breed en schaal de letters evenredig mee bij een bredere figuur.
Controleer de figuur op de mobiele weergave van 544 px binnen het schuifbare kader.

Een afbeelding met titel wordt een `<figure>` met bijschrift. Gebruik alleen eigen
SVG-diagrammen of afbeeldingen met een vrije licentie (publiek domein, CC0, CC BY,
CC BY-SA) en zet maker + licentie in het bijschrift. Registreer elke externe
afbeelding ook in `credits.json` in de moduledirectory (of `history/credits.json` van de cursus):

```json
{ "images": [ { "file": "/images/history/m01-ishango.jpg", "title": "...", "author": "...",
  "license": "CC BY-SA 4.0", "source": "https://commons.wikimedia.org/wiki/File:..." } ] }
```

Bestandsnamen krijgen een moduleprefix (`m01-...`) zodat modules elkaar niet
overschrijven. Houd afbeeldingen klein (max. ~1200 px breed, < 400 kB). Voor detailonderzoek
kun je naast het kleine lesbeeld het origineel lokaal opslaan. Link ernaar vanuit de
les en vermeld het pad als `original` naast `file` in dezelfde bronvermelding.

### Codevoorbeelden

Zet een codeblok tussen twee regels met drie backticks. Schrijf direct achter de
eerste drie de taal, bijvoorbeeld `python` voor een uitvoerbaar Python 3-voorbeeld
of `text` voor pseudocode. Laat elk Python-blok zelfstandig werken en houd de regels
kort. De Python-tests controleren de syntaxis van ieder blok zonder het uit te voeren.
Controleer de uitkomsten en randgevallen daarnaast zelf. Dollartekens en directieven
blijven in een codeblok letterlijk staan.

### Directieven (op een eigen regel)

| Directief | Resultaat |
|---|---|
| `{{ exercise: 01-004 }}` | Eén oefening |
| `{{ exercises: 01-001, 01-002, 01-003 }}` | Groep oefeningen |
| `{{ widget: naam param=waarde }}` | Interactieve visualisatie (zie §6) |
| `{{ goals }}` | Leerdoelen uit module.json |
| `{{ glossary }}` | Kernbegrippen uit module.json |
| `{{ quiz }}` | Knop naar de hoofdstuktoets |

## 4. exercises.json

```json
{
  "exercises": [
    {
      "id": "04-001",
      "type": "numeric",
      "mode": "guided",
      "difficulty": 1,
      "question": "Bereken $37 \\times 14$.",
      "answer": 518,
      "hints": ["Splits 14 in 10 en 4.", "Bereken eerst $37 \\times 10$."],
      "solution": ["$37 \\times 10 = 370$", "$37 \\times 4 = 148$", "$370 + 148 = 518$"],
      "feedback": [
        { "answer": 407, "message": "Je hebt 37 × 11 berekend. Controleer hoe je 14 hebt gesplitst." }
      ],
      "topics": ["multiplication", "mental-math"]
    }
  ]
}
```

- `id`: `MM-NNN` (module, volgnummer). Toetsvragen: `MM-T01`.
- `mode`: `guided` (hints direct zichtbaar als knop, hint wordt aangeboden na een
  fout), `independent` (hints pas na expliciete vraag), `challenge` (uitdaging).
- `difficulty`: 1 directe toepassing · 2 kleine denkstap · 3 combinatie van
  kennis · 4 complex probleem · 5 echte uitdaging.
- `question`, `hints`, `solution`, `feedback.message`: Markdown + KaTeX (inline).
- `feedback` (optioneel): veelgemaakte foute antwoorden met gerichte uitleg
  (foutenanalyse). Wordt vergeleken met dezelfde checker als het antwoord.
- `unit` (optioneel): eenheid achter het invoerveld, bv. `"cm"`, `"€"`, `"min"`.
- Optioneel `context`: korte Markdown boven de vraag (bv. een tabel).

### Antwoordtypen

| type | `answer` | Opties | Geaccepteerde invoer |
|---|---|---|---|
| `numeric` | geheel getal `518` | – | `518`, `1.000`, `1 000`, `-12`, `x = 4` |
| `decimal` | getal `3.1416` | `tolerance` (standaard 0,000001) | `3,1416`, `3.1416`, `€ 4,50` |
| `fraction` | string `"3/4"` | `require_simplified` (bool), `allow_decimal` (bool) | `3/4`, `6/8`, `1 1/2`, `2` |
| `expression` | string `"2x + 4"` | `form`: `"expanded"` (haakjes weggewerkt) of `"factored"` (als product) | `4 + 2x`, `2(x+2)`, `x^2`, `x²`, `3xy`, `√(x+1)`, `2sinx`, `e^x`, `y = 2x + 3` |
| `coordinate` | string `"(3; 7)"` | `tolerance` | `(3; 7)`, `(3, 7)`, `(3,5; -2)` |
| `interval` | string `"[2; 8⟩"` | `tolerance` | `[2; 8]`, `⟨2; 8]`, `<2, 8]`, `(2, 8)`, `[3; ∞⟩`, `2 ≤ x < 8`, `x > 3` |
| `multiple` | – (gebruik `parts`) | per deel de opties van zijn type | één invoerveld per deel |
| `text` | modelantwoord (string) | `min_length` (standaard 40) | open antwoord in een tekstvak; niet automatisch beoordeeld |
| `term` | één begrip of naam | `accept` (optionele lijst schrijfwijzen) | kort, automatisch beoordeeld invulantwoord |
| `choice` | tekst van het juiste alternatief | `choices` (lijst, minstens 2) | meerkeuze: één alternatief aanklikken; ook in toetsen |
| `order` | lijst items in de juiste volgorde (minstens 3) | – | ordenen: de items verschijnen geschud en worden met ↑/↓ verschoven; ook in toetsen |

Bij `multiple` staat in plaats van `answer` een lijst `parts`:

```json
"type": "multiple",
"parts": [
  { "label": "x", "answer": 7, "type": "numeric" },
  { "label": "y", "answer": 3, "type": "numeric" }
]
```

Bij `choice` (meerkeuze) staan de alternatieven in `choices`; `answer` is de tekst
van het juiste alternatief, zodat je de volgorde vrij kunt veranderen. Gebruik
`feedback` om bij een bekend fout alternatief uit te leggen waarom het niet klopt.
Goede afleiders zijn denkbare misvattingen. Een toets mag geen onbeoordeelde `text` bevatten.

Gebruik `term` als één begrip of naam van hooguit vier woorden het antwoord is.
Hoofdletters, accenten, extra spaties, koppeltekens en een lidwoord vooraan tellen
niet mee. De checker vergelijkt verder exact. Noteer andere geldige schrijfwijzen
in `accept` en vermijd dubbelen na normalisatie. Gebruik voor getallen `numeric`.

```json
{ "type": "term", "question": "Welk selectiemiddel gaf elke kandidaat dezelfde kans?", "answer": "loting", "accept": ["loten"] }
```

Zie de [richtlijnen voor toetsen](TOETSVRAGEN_BRIEF.md) voor de vraagverdeling en versiehistorie.

Voorbeeld van een meerkeuzevraag

```json
"type": "choice",
"question": "Welke bron is voor onderzoek naar het beleg van Leiden een primaire bron?",
"choices": ["Een brief uit 1574", "Een schoolboek uit 1950", "Een recente website"],
"answer": "Een brief uit 1574",
"feedback": [
  { "answer": "Een schoolboek uit 1950", "message": "Dat is een latere interpretatie: een secundaire bron voor 1574." }
]
```

Bij `order` (ordenen) is `answer` de lijst in de juiste volgorde. De leerling ziet
dezelfde items in een vaste, geschudde volgorde (nooit al de goede) en verschuift ze.
Alleen precies de goede volgorde telt als goed; bij een fout antwoord meldt de
oefening hoeveel items op de juiste plek staan. Zeg in de vraag altijd wat de
volgorde bepaalt ("de oudste eerst", "van oorzaak naar gevolg"). Een `feedback`-regel
heeft als `answer` een complete herschikking van dezelfde items. Houd items kort
(een regel) en onderscheidbaar: vier tot zes items werkt het best.

```json
"type": "order",
"question": "Zet deze gebeurtenissen in chronologische volgorde, de oudste eerst.",
"answer": ["Val van het West-Romeinse Rijk", "Kroning van Karel de Grote", "Stellingname van Luther"],
"feedback": [
  { "answer": ["Kroning van Karel de Grote", "Val van het West-Romeinse Rijk", "Stellingname van Luther"],
    "message": "Karel de Grote werd in 800 gekroond, ruim drie eeuwen na 476." }
]
```

Een `expression` wordt gecontroleerd door beide expressies op een reeks punten
uit te rekenen: elke gelijkwaardige schrijfwijze is goed, tenzij `form` iets
anders eist. Gebruik in de vraag letters als variabelen (x, y, a, …) en geen `e`
als variabele: `e` is het getal van Euler. Functies (`sqrt`/`√`, `sin`, `cos`,
`tan`, `ln`, `log` = ¹⁰log, `exp`, `abs`/`|…|`) worden ook vastgeschreven herkend:
`2sinx`, `3lnx`, `√x`. `feedback`-regels werken niet bij `multiple`.

`form` kijkt naar de opbouw van het antwoord, niet naar losse haakjes:

- `expanded`: geen som tussen haakjes die nog vermenigvuldigd, gemachtsverheven
  of afgetrokken wordt. `x^(2) + 1`, `sin(x + 1)` en `1/(x + 1)` zijn goed;
  `x(x + 2)`, `(x + 1)^2` en `3 − (x − 1)` niet.
- `factored`: de buitenste bewerking is een product of macht, eventueel met een
  minteken ervoor: `2(x + 3)`, `(x + 1)^2`, `−(x − 1)(x + 1)`.

Een `interval` mag ook als ongelijkheid worden ingevuld: `x > 2`, `x ≤ −1`,
`1 ≤ x < 3`, `x ∈ [2; 8]`. Schrijf het modelantwoord zelf in intervalnotatie.

Een `text`-vraag (interpretatie, conclusie formuleren) wordt niet automatisch
beoordeeld: een antwoord van voldoende lengte wordt opgeslagen, waarna het
modelantwoord (`solution`) verschijnt om zelf mee te vergelijken. Zet de
kernpunten in `answer` en de uitwerking in `solution`. Open vragen tellen niet
mee voor beheersing en horen niet in `quiz.json`.

## 5. quiz.json

```json
{
  "title": "Hoofdstuktoets – Wat is een getal?",
  "intro": "15 vragen. Je hebt 70% nodig om de module af te ronden, 85% voor 'beheerst'.",
  "questions": [ { "id": "01-T01", "type": "numeric", "...": "zelfde velden als oefeningen" } ]
}
```

Toetsvragen tonen tijdens de toets geen hints; de oplossing verschijnt na
inleveren. Ongeveer 15 vragen, oplopend in moeilijkheid, alle leerdoelen gedekt.

Alleen de eerste poging bestaat uit deze vragen. Een herkansing trekt een nieuwe
selectie uit de toetsvragen én de oefeningen van de module, zonder de vragen van
de vorige poging (`QuizService::questions`). Schrijf oefeningen daarom zo dat ze
los van de les te begrijpen zijn. Een oefening met "hierboven", "bovenstaande",
"vorige opgave", "in de widget", of die begint met "Dezelfde …", komt niet in een
herkansing (`Exercise::leansOnLesson`); "hieronder" mag als de vraag een eigen
`context` heeft. Een `text`-oefening komt er ook niet in. Voor toetsvragen is zo'n
verwijzing een fout in `content:validate`, en een toetsvraag mag niet letterlijk
gelijk zijn aan een oefening.

## 6. Widgets (interactieve visualisaties)

Alleen gebruiken waar ze begrip toevoegen.

| Widget | Parameters | Wat het doet |
|---|---|---|
| `tally` | `value` | Getal ⇄ turfstreepjes in groepjes van vijf |
| `number-line` | `min`, `max`, `value` | Sleep/klik een punt op de getallenlijn |
| `place-value` | `value` | Getal als duizendtallen/honderdtallen/tientallen/eenheden + uitsplitsing |
| `babylonian` | `value` | Getal in Babylonisch zestigtallig spijkerschrift |
| `roman` | `value` | Getal ⇄ Romeinse cijfers, met uitleg |
| `column-arithmetic` | `a`, `b`, `op` (`+` of `-`) | Kolomsgewijs optellen/aftrekken, stap voor stap met onthouden/lenen |
| `area-model` | `a`, `b` | Rechthoekmodel van vermenigvuldigen (splitsen in tientallen en eenheden) |
| `egyptian-multiplication` | `a`, `b` | Egyptische vermenigvuldiging door verdubbelen |
| `sharing` | `total`, `groups` | Eerlijk verdelen met rest |
| `sieve` | `max` | Zeef van Eratosthenes |
| `unit-ladder` | `quantity` (`length`, `weight`, `volume`) | Metriek trapje + omrekenen |
| `fraction` | `numerator`, `denominator`, `shape` (`bar`/`circle`), `compare` (bv. `6/8`) | Breuk als balk of cirkel; vereenvoudigd, kommagetal, procent; optioneel vergelijken |
| `percent-grid` | `value` | Honderdveld 10 × 10: procent ⇄ breuk ⇄ kommagetal |
| `ratio-table` | `a`, `b`, `labelA`, `labelB` (tekst met spaties tussen "…") | Verhoudingstabel die evenredig meerekent, met factor per kolom |
| `angle` | `value` | Hoek slepen op een gradenboog; soort hoek |
| `shape-area` | `shape` (`rectangle`, `triangle`, `parallelogram`, `circle`) | Oppervlakte en omtrek op een rooster, met formule |
| `pythagoras` | `a`, `b` | Rechthoekige driehoek met vierkanten op de zijden; c wordt berekend |
| `right-triangle` | `angle` (1–89 graden), `hypotenuse` (1–20) | Rechthoekige driehoek met schuifregelaars; aanliggende en overstaande zijde, sinus, cosinus en tangens |
| `boxplot` | `values` (getallen gescheiden door `;`) | Boxplot met minimum/maximumsnorren, kwartielen zonder de middelste observatie bij oneven n, populatie- en steekproefspreiding |
| `unit-circle` | `angle` (−360 tot 720 graden) | Georiënteerde hoek, radialen en getekende sinus/cosinus; tangens is ongedefinieerd bij verticale richtingen |
| `moon-phases` | `angle` (0 tot 360 graden, stappen van 5, standaard 60) | Maanbaan en verlichte schijf vanaf de aarde. De hoek neemt toe vanaf nieuwe maan ten opzichte van de zon. |
| `rate-comparison` | `times`, `a`, `b` (even lange reeksen met `;`, oplopende tijdstippen), `quantity`, `unit`, `timeunit` | Vergelijk gemiddelde snelheden tussen twee meetmomenten, met of zonder aftrek van de beginwaarden. |
| `position-control` | Geen | Verander de versterking K (0–2,2) en volg zes stappen van een ideale positieregeling vanaf 0 cm met een doel van 10 cm. |
| `cart-collision` | Geen | Varieer de massa van de tweede kar en vergelijk impuls en kinetische energie vóór en na een elastische of volledig inelastische botsing. |
| `ph-comparison` | Geen | Vergelijk de waterstofionactiviteit van twee monsters bij instelbare pH-waarden van 0 tot 14. |
| `resistor-network` | Geen | Schakel twee ideale weerstanden (100–1000 Ω) in serie of parallel aan een instelbare ideale spanningsbron (1–12 V). |
| `standing-wave` | Geen | Volg de som van twee tegengesteld lopende golven op een zelfgekozen plaats en tijd. Elke deelgolf heeft een amplitude van 1 cm. |
| `light-clock` | Geen | Vergelijk een tik van een lichtklok in het ruststelsel van de klok en in het lab. Snelheden van 0 tot 0,95 c, een volledige tik duurt in het klokstelsel 2 ns. |
| `seafloor` | Geen | Vergelijk de afstanden van even oude boorkernen tot een oceaanrug. Kies de twee flanksnelheden en de ouderdom. |
| `orbit-sectors` | Geen | Varieer de excentriciteit en de tijd per perk. Vergelijk bij gelijke oppervlakte de draaihoeken rond de zon. |
| `stellar-radius` | Geen | Kies de effectieve temperatuur en lichtkracht in zonne-eenheden. Het HR-diagram toont de bijbehorende straal en de lijn voor één zonnestraal. |
| `sample-count` | `chance` (0.25, 0.5 of 0.75) | Onderzoek de binomiale verdeling van een telling bij 4, 16 of 64 onafhankelijke waarnemingen. |
| `genotype-frequency` | Geen | Varieer de allelfrequentie en vergelijk de drie verwachte genotypefrequenties in het model van Hardy en Weinberg. |
| `thermostat` | Geen | Vergelijk bij verschillende buitentemperaturen het verloop van de kamertemperatuur met en zonder thermostaat. |
| `wood-carbon` | Geen | Vergelijk bij verschillende droge houtmassa’s en koolstofaandelen de massa’s hout en koolstofdioxide met evenveel koolstof. |
| `group-rates` | a, b (aantallen), na, nb (groepsgrootten), positieve gehele getallen | Vergelijk twee absolute aantallen en herleid ze tot dezelfde noemer per 1.000 of 10.000. |
| `species-diversity` | Geen | Verander de aantallen per soort en vergelijk de soortenrijkdom met de kans op twee verschillende soorten bij teruglegging. |
| `lorenz-curve` | Geen | Verander de verdeling van het totale inkomen over vijf huishoudens en lees de Lorenzcurve en de Gini-coëfficiënt af. |
| `district-seats` | Geen | Varieer de spreiding van stemmen bij gelijkblijvende landelijke aantallen en vergelijk twee zetelverdelingen. |
| `group-composition` | low, high en reference (0–100) | Vergelijk twee gewogen gemiddelden met dezelfde deelpercentages en een verschillend aandeel van deelgroep 2. Het aandeel in B is reference. |
| `market-shift` | intercept (10–100 maal slope), slope (1–100), beide geheel | Verschuif de vraag- en aanbodlijn en volg de evenwichtsprijs en de verhandelde hoeveelheid. |
| `response-bounds` | total (genodigden), returned (respondenten), yes (ja), gehele aantallen, minstens één antwoord | Verken bij een ja-neevraag hoe ontbrekende antwoorden het aandeel ja onder alle genodigden begrenzen. |
| `sound-pairs` | words (woorden met evenveel fonemen, bv. `words="kat k ɑ t\|lat l ɑ t"`) | Kies een woord en bepaal welke andere vormen op één klankpositie verschillen. Spaties scheiden de fonemen. |
| `revision` | text (brontekst tussen dubbele aanhalingstekens, maximaal 400 tekens) | Herschrijf een tekst en vergelijk beide versies. De markeringen tonen geschrapte en toegevoegde woorden en leestekens. |
| `binary-entropy` | Geen | Varieer de kansen van twee mogelijke berichten en lees de gemiddelde informatie per bericht af. |
| `inference-table` | Geen | Kies twee premissen en een conclusie. Onderzoek alle vier waarderingen van P en Q en herken tegenvoorbeelden. |
| `rule-test` | solution (uitleg van de regel na afloop) | Toets drietallen gehele getallen op strikt stijgende volgorde en vergelijk de uitkomsten met je voorspellingen. |
| `distribution` | equal (beide scores in A), first en second (scores in B), elk geheel van 0 tot 12 | Vergelijk per verdeling het totaal en de laagste individuele score. |
| `causal-routes` | Geen | Vergelijk een lamp met en zonder signaal bij gelijke instellingen van circuit en handschakelaar. |
| `heat-engine` | Geen | Vergelijk bij 1.000 kJ warmtetoevoer de gevraagde arbeid met de grens van Carnot tussen twee reservoirs. |
| `byte-view` | Geen | Schakel acht bits om en lees de waarde binair, decimaal, hexadecimaal en als ASCII-teken. |
| `search-steps` | Geen | Doorzoek een oplopende lijst lineair en binair en vergelijk per stap de bekeken getallen. |
| `pulse-groups` | Geen | Beluister twaalf gelijke pulsen met een accent om de twee, drie of vier pulsen. Het tempo is instelbaar. |
| `voice-entries` | Geen | Volg dezelfde melodie alleen, met een gelijktijdige octaafverdubbeling en met een tweede stem die twee tellen later inzet. |
| `swing-timing` | Geen | Vergelijk bij gelijk tempo drie tijdsverhoudingen tussen de aanslagen van een ritme. |
| `stage-view` | Geen | Kies een plaats in de zaal en verschuif een scherm om de zichtlijn naar het toneel te onderzoeken. |
| `city-block` | Geen | Vergelijk bij dezelfde vloeroppervlakte de bebouwde grond, de open ruimte en het aantal bouwlagen van drie ontwerpen. |
| `reading-order` | `events`, `order` | Lees een verhaal stap voor stap in vertelvolgorde of tijdsvolgorde. Zet de fragmenten chronologisch in `events`, gescheiden door verticale strepen (&#124;). Geef de vertelvolgorde met nummers vanaf 1, bijvoorbeeld `order=3;1;4;2`. |
| `full-adder` | Geen | Stel twee invoerbits en de inkomende overdracht in en lees sombit, uitgaande overdracht en decimale som af. |
| `threshold-table` | scores en labels, elk met puntkomma’s gescheiden. Gehele scores 0–100 en labels 0 of 1 | Varieer de beslisgrens en vergelijk fouten, precisie en recall. |
| `supply-gap` | demand en wind (MW), hours (uur), store (leverbare MWh) en limits (MW invoer), de laatste twee als drie getallen gescheiden door puntkomma’s | Vergelijk de vermogensbalans en het energietekort van drie varianten bij verschillende windsituaties. |
| `tape-steps` | Geen | Doorloop een bandmachine die naar het eerste lege vak gaat en er één stip schrijft. |
| `distance-scale` | `d` (afstanden groter dan 0 tot en met 2 Mpc), `v` (radiale snelheden van −300 tot 1200 km/s), reeksen gescheiden door `;` | Verander de afstandsschaal van een puntenwolk en volg de helling van de kleinste-kwadratenlijn door de oorsprong. |
| `seismic-map` | `a`, `b`, `c` (per station oost in km, noord in km en S-P-tijdsverschil in s, gescheiden door `;`), `factor` (km per seconde tijdsverschil) | Onderzoek hoe een derde station en de foutmarges het zoekgebied voor een ondiepe beving veranderen. |
| `climate-window` | `first` (eerste jaar), `values` (30–200 jaarlijkse temperatuurafwijkingen in °C, gescheiden door `;`) | Verschuif een tijdvak van 1, 10 of 30 jaar en vergelijk de gemiddelden. Noem de bron, referentieperiode en eenheid bij de grafiek. |
| `ionisation` | `pairs` (acht paren zoals `Li,5.39,Na,5.14` gescheiden door `;`, in groepsvolgorde) | Vergelijk de eerste ionisatie-energie in eV van de elementen in periode 2 en 3. |
| `stats` | `values` (bv. `"4; 6; 6; 7; 9"`) | Stippendiagram met gemiddelde, mediaan, modus en spreidingsbreedte; waarden toevoegen/verwijderen |
| `powers` | `base`, `max` | Tabel van machten met groeibalken |
| `coordinate-grid` | `size` (3–10), `points` (bv. `"(2;3) (-4;1)"`), `connect` | Assenstelsel; punten aanklikken, kwadranten, helling tussen twee punten |
| `function-plot` | `fn` (bv. `"a*x + b"`), optioneel `fn2`, `xmin`/`xmax`/`ymin`/`ymax`, startwaarden per parameter (`a=2`, en `amin`/`amax`/`astep`), `tangent=true` (+ `x0`), `area=true` (+ `lower`, `upper`), `roots=true`, `title` | Grafiek met schuifregelaar per parameter (elke letter behalve x en e); raaklijn met helling, oppervlakte onder de grafiek, nulpunten |
| `normal-distribution` | `mu`, `sigma`, `lower`, `upper`, optioneel `xmin`/`xmax` | Normale verdeling met schuifregelaars voor μ en σ; gekleurd gebied, z-scores en kans |
| `regression` | `points` (bv. `"(1;2) (2;3) (3;5)"`), `xmax`, `ymax` | Spreidingsdiagram met versleepbare punten, regressielijn, residuen, r en R² |
| `sampling` | `n` (2, 5, 10, 30 of 100), `seed` | Herhaald steekproeven trekken uit een scheve populatie; verdeling van gemiddelden, standaardfout, 95%-interval |
| `dice` | `dice` (1–3), `seed` | Dobbelsteenworpen simuleren: relatieve frequentie tegenover theoretische kans |

Alle widgets met een voorbeelddirectief zijn te zien op `/dev/widgets` (alleen lokaal).
`number-line` werkt ook met negatieve getallen (`min=-10`).

## 7. Tijdlijn en personen

`content/domains/<domein>/history/timeline.json`:

```json
{
  "events": [
    {
      "id": "ishango-been",
      "year_label": "ca. 20.000 v.Chr.",
      "sort_year": -20000,
      "era": "Prehistorie",
      "title": "Het Ishango-been",
      "summary": "Eén zin.",
      "description": "Markdown, 1–3 alinea's.",
      "place": "Ishango, Congo",
      "modules": [1],
      "people": [],
      "image": null
    }
  ]
}
```

`content/domains/<domein>/history/people.json`:

```json
{
  "people": [
    {
      "id": "euclides",
      "name": "Euclides",
      "full_name": "Euclides van Alexandrië",
      "lived": "ca. 325 – ca. 265 v.Chr.",
      "sort_year": -300,
      "region": "Alexandrië",
      "known_for": "Eén zin.",
      "bio": "Markdown, 2–4 alinea's.",
      "contributions": ["De Elementen", "..."],
      "modules": [11, 18],
      "timeline": ["euclides-elementen"],
      "image": null
    }
  ]
}
```

De validator waarschuwt als een tijdlijngebeurtenis naar een onbekende persoon of
module verwijst. `php artisan content:ids <domein>` toont alle geldige id's.

Een koppeling tussen een persoon en een gebeurtenis werkt binnen de cursus in beide
richtingen. Je kunt de persoon opnemen in `people` van de gebeurtenis of de gebeurtenis
in `timeline` van de persoon. Beide invullen geeft één link per pagina.

Een persoon of gebeurtenis die ook in een ander domein voorkomt, krijgt daar dezelfde
id. Personen worden zo aan elkaar gekoppeld ("Ook in andere domeinen"), en een gedeelde
gebeurtenis staat op de gezamenlijke tijdlijn (`/tijdlijn`) één keer, met beide domeinen.
De validator keurt af wat op een dubbeling lijkt: twee id's voor een persoon met
(bijna) dezelfde naam en overlappende levensjaren, of voor een gebeurtenis in hetzelfde
jaar met (bijna) dezelfde titel, en één id voor twee verschillende dingen.

Content-agents wijzigen deze gedeelde bestanden niet zelf: ze leveren nieuwe
gebeurtenissen, personen en onderwerpen aan in `additions.json` in hun
moduledirectory (`{ "events": [], "people": [], "topics": {} }`), en de
coördinator voegt die samen.
