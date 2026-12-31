# Toetsvragen beoordelen en omzetten

Gebruik bij de eerste toets én de eerste herkansing hooguit 60% meerkeuze.
Bewaar voldoende zelfstandig leesbare oefeningen voor de herkansing. Onderscheid dit aandeel van de
grens van 40% voor het langste juiste alternatief onder alle keuzevragen.

1. Bekijk leerdoel, onderwerp, niveau en de vereiste denkstap. Behoud casussen en bronnen.
2. Kies `term` voor een afgebakend begrip, `numeric` voor een berekening, `multiple`
   voor meerdere waarden en `order` voor een ondubbelzinnige volgorde.
3. Behoud meerkeuze bij bronkritiek, het wegen van argumenten of verklaringen als
   de andere vraagvormen het leerdoel zouden versmallen. Onderbouw de afleiders.
4. Geef een gewijzigde vraag een nieuw vrij id. Bewaar het oorspronkelijke object
   onder zijn oude id in `question-archive.json` in dezelfde module. Werk lesverwijzingen bij.
   Het archief dient voor oudere uitslagen, fouten en back-ups en blijft buiten de selectie.
5. Controleer zowel de eerste toets als de herkansing. Gebruik `python scripts/choice_balance.py share <domein>`
   en `python scripts/choice_balance.py report <domein>`. Controleer ook een fout antwoord,
   de uitleg en de redelijkerwijs te verwachten varianten van een goed antwoord.

## Proef vóór de brede omzetting

| Module | Voor | Na | Reden |
|---|---:|---:|---|
| Geschiedenis 06 | 12/15 | 10/15 | Polis en loting zijn invulvragen. De overige tien vragen laten je interpretaties, oorzaken en bronnen tegen elkaar afwegen. |
| Biologie 01 | 10/15 | 9/15 | Bereken de resolutie van de microscoop zelf in nanometer. |
| Economie 04 | 7/10 | 6/10 | Haal de afkorting WBSO zelf op. Oefen in de les ook met de naam van het Europese programma. |

## Inhoudelijke evaluatie en omzetting van 31 december 2026

Bij de proef in Biologie is de eenheid vooraf gegeven. Zo beoordeel je de berekening
zonder de schrijfwijze van de eenheid mee te wegen. Bij Economie accepteert de les
zowel *Horizon Europe* als *Horizon Europa*. Bij Geschiedenis bleef na de proef
één meerkeuzevraag te veel over. Bij de herlezing van het fragment van Perikles bleek
dat de vraag naar de afbakening van ‘allen’ een precies antwoord toelaat. De bron
blijft staan. De nieuwe vraag vraagt naar de burgers en de uitleg licht de uitsluiting
van andere groepen toe. Daarmee komt Geschiedenis 06 op 9 van 15.

Bij casussen over interpretaties blijven de keuzemogelijkheden nuttig wanneer je
redenen tegen elkaar moet afwegen. Bij korte antwoorden is een gerichte vraag nodig.
Zo vraagt de toets over codons naar het aantal nucleotiden en de toets over
argumentatie naar de functie van een uitspraak in het gegeven betoog.
Bij woordgroepen staat waar nodig welke woorden je moet overnemen.
Controleer bij nieuwe formuleringen ook of de oude uitleg en hints nog passen.

| Cursus | Toetsvragen omgezet na de proef | Oefeningen omgezet voor herkansingen |
|---|---:|---:|
| Kunst & cultuur | 79 | 38 |
| Taal & communicatie | 75 | 8 |
| Filosofie | 72 | 27 |
| Geschiedenis | 67 | 0 |
| Mens & maatschappij | 28 | 0 |
| Biologie | 25 | 0 |
| The Art of War | 22 | 9 |
| Filmhistorie | 10 | 6 |
| De Tweede Wereldoorlog | 8 | 0 |
| WBSO | 4 | 1 |
| Kleur & kleding | 4 | 4 |
| Bedrijven | 3 | 1 |
| Innovatie | 2 | 1 |
| Gezonde voeding | 1 | 0 |
| **Totaal** | **400** | **95** |

De 495 omzettingen omvatten 465 begripsvragen, 27 getalvragen, twee vragen met
meerdere velden en één volgordevraag. De oorspronkelijke vragen staan integraal in
het archief. De 95 nieuwe oefeningen zijn in 57 lessen opgenomen. De aantallen
vragen per toets en per module zijn gelijk gebleven.

## Regressiecontroles

- `ContentIntegrityTest` controleert voor alle gepubliceerde modules de 60%-grens en
  of oude ids in het archief leesbaar blijven en buiten de actieve selectie vallen.
- `StudyTest` simuleert per module een afgeronde eerste poging. De herkansing moet even
  groot zijn, andere ids gebruiken en eveneens binnen de grens blijven.
- `scripts/choice_balance.py report` controleert de lengte van de alternatieven in
  alle actieve meerkeuzevragen van de module, inclusief oefeningen.
- De browserproef controleert een fout antwoord, de uitgewerkte oplossing, een
  toegestane variant, het herstel van een concept en de waarschuwing bij inleveren.

## Schermlezerproef

Op 31 december 2026 is de spraakweergave van NVDA 2026.2 in het Nederlands
handmatig beoordeeld in Chromium op Windows met een afzonderlijke testdatabase.
Playwright bediende de pagina’s. De controle betrof deze stappen.

1. In *Economie → Wie verstrekt wat* las NVDA bij het invulveld van oefening
   04-013 ook de vraag over het Europese kaderprogramma voor.
2. In *Geschiedenis → De Griekse wereld* las NVDA het vraagnummer en de volledige
   vraag over de polis voor. Na het invullen van alleen die vraag kondigde NVDA bij
   inleveren de dialoog aan met de ontbrekende vragen 2 tot en met 15, de
   consequentie voor de score en de terugknop.
3. Na Enter op de terugknop kwam de focus bij de eerste open vraag. NVDA meldde de
   lijst van vier items, de opdracht om van oud naar jong te ordenen en de knop om
   de hervormingen van Kleisthenes omlaag te verplaatsen.

Playwright controleert de focus op de feedback na een goed antwoord. Het voorlezen
van die feedback kon in de spraakweergave niet afzonderlijk worden bevestigd.
De steekproef geeft geen volledige WCAG-beoordeling.
