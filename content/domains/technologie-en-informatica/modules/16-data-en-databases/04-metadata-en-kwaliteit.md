## Een geldige cel kan een verkeerd gegeven zijn

Een team meet peilen in millimeters en een ander team gebruikt centimeters. In hun bestanden heet het veld in beide gevallen 'peil'. Beide kolommen bevatten gehele getallen tussen 0 en 100. Als je zonder omzetting een gemiddelde berekent, tellen de centimeters tien keer te licht mee. Een controle die alleen vraagt of iedere waarde een getal tussen 0 en 100 is, ziet het probleem niet. De waarden voldoen aan de vorm en het afgesproken bereik. Hun oorsprong maakt ze onderling onvergelijkbaar.

:::question Is nul een goed invulgetal?
Een peilschaal loopt van 0 mm tot 200 mm. Is de peilstok eenmaal onleesbaar, dan kun je gemakkelijk 0 invullen zodat de registratie compleet lijkt. Wat gebeurt er met het laagste peil, het gemiddelde en het aantal bruikbare waarnemingen?
:::

Datakwaliteit hangt af van het beoogde gebruik. Een verzameling waarnemingen kun je bruikbaar vinden om de aanwezigheid van water te signaleren, terwijl diezelfde gegevens te grof zijn voor een vergelijking per millimeter. **Geldigheid** gaat over toegelaten waarden volgens een regel. **Juistheid** gaat over overeenstemming met wat is gemeten of met een onafhankelijke bron. **Volledigheid** kan gaan over bekende cellen in geregistreerde rijen of over de aanwezigheid van alle verwachte rijen. **Consistentie** vraagt dat afgesproken definities en verwijzingen bij elkaar passen. Een bestand kan op één dimensie uitstekend zijn en bij een andere tekortschieten.

Vooraf specificeer je welke regels het systeem meteen kan handhaven en welke aanwijzingen vervolgonderzoek vragen. Een onbekende bakcode kan een harde fout zijn. Een peil van 180 mm kan binnen het bereik vallen en bij één locatie toch ongebruikelijk zijn. Laat het als controlepunt zichtbaar bij de oorspronkelijke invoer. Vraag de meetploeg of er zware regen was, de bak verplaatst is of de meetwaarde uit een andere eenheid komt. Zo kan een opvallend maar werkelijk hoog peil in het bestand blijven.

:::example Omzetten met behoud van herkomst
Een CSV-bestand levert 9 cm bij een proefbak. De rapportagetabel rekent in hele millimeters. De werkinstructie voor dit bestand specificeert centimeters op dezelfde schaal met hetzelfde nulpunt. Vermenigvuldig daarom 9 cm met 10 mm per centimeter en schrijf 90 mm in de rapportagekolom. Bewaar ook het originele getal, de originele eenheid en een verwijzing naar de import. Bij een bovengrens van 150 mm valt 90 mm binnen bereik. Dat bevestigt de plausibiliteit van de omgezette waarde. Voor de vraag of de bak werkelijk op 90 mm stond is een broncontrole nodig.
:::

{{ exercises: 16-017, 16-018, 16-019 }}

## Een gegevenswoordenboek als afspraak

Met een gegevenswoordenboek beschrijf je per tabel wat één rij is en per kolom wat de waarden voorstellen. Geef bij een peil aan vanaf welk nulpunt je meet, welke eenheid je gebruikt en welke afronding geldt. Beschrijf bij een meetdatum de tijdzone en of het starttijdstip, eindtijdstip of geplande tijdstip wordt opgeslagen. Leg bij statuscodes vast welke categorieën bestaan, wie ze toekent en wat bijvoorbeeld het verschil is tussen geen poging, poging mislukt en poging geannuleerd. Deze afspraken maken het mogelijk dezelfde vraag in een volgende periode op dezelfde manier te beantwoorden.

Leg ook de herkomst van de selectie vast. Een export met het label 'week 14' moet het jaar en de periodegrenzen aangeven. Bij een dagelijks bestand kan een rij aan de grens in twee perioden terechtkomen als beide grenzen inclusief zijn. Een eenduidige afspraak is een beginwaarde mee te nemen en de afgesproken eindwaarde buiten te laten. Vanaf de eindwaarde begint de volgende periode. De definitie en tijdzone zijn bij die afspraak onderdeel van het resultaat.

## Richt twee volledigheidscontroles in

Een registratie kan rijen bevatten waarin het peil ontbreekt. Daarnaast kan de registratie een complete rij missen. Stel dat je 20 pogingen plande, 18 pogingrijen aantreft en in 15 van die rijen een peil ziet. De kans dat een geregistreerde poging in deze reeks een bekend peil heeft, beschrijf je als 15 van 18. Het deel van alle geplande pogingen waarvoor een peil bekend is, is 15 van 20. Met alleen de pogingentabel kun je de tweede noemer niet bepalen. Het plan is een onafhankelijke bron van verwachte rijen.

:::example Een ontbrekend peil zichtbaar houden
Een controleur verwacht 24 metingen. Er zijn 24 pogingrijen en 18 daarvan hebben een bruikbare waarde. Omdat alle verwachte rijen aanwezig zijn, delen de twee volledigheidsmaten dezelfde noemer. Deel 18 bruikbare peilen door 24 en vermenigvuldig met 100. De dekking is 75%. Er ontbreken 6 peilen, een kwart van het verwachte totaal. Er kan op iedere locatie precies één peil ontbreken of de zes gaten kunnen op één locatie liggen. De dekking is in beide gevallen 75%, maar de uitsplitsing wijst op heel andere risico's voor vergelijkingen tussen locaties.
:::

In de SQLite-oefendatabase kun je de eerste volledigheidsvraag voor de vier geregistreerde pogingen in één zoekopdracht beantwoorden. Het decimale getal `100.0` zet de berekening op een reële schaal. Door de noemer met `NULLIF` bij nul naar onbekend om te zetten blijft ook de betekenis bij een lege invoer herkenbaar.

```sql
SELECT COUNT(*) AS geregistreerd,
       COUNT(peil_mm) AS bekend,
       100.0 * COUNT(peil_mm) / NULLIF(COUNT(*), 0)
           AS aandeel_bekend_pct
FROM pogingen;
```

Het resultaat is 4 geregistreerde pogingen, 3 bekende peilen en 75% bruikbaar volgens de regel dat een bekende waarde meetelt. Deze query kan geen lege dagen in een planning aanwijzen. Voor een dekkingsrapport per dag koppel je de tabel met geplande pogingen aan de pogingrijen en tel je hoeveel geplande pogingen een bekende waarde hebben. Eerst test je een dag waarop alles lukt. Daarna test je een bekende mislukking en een dag waarop helemaal geen pogingrij is ontvangen. Elke uitkomst moet terug te voeren zijn op een expliciete verwachting.

{{ exercises: 16-020, 16-021 }}

## Corrigeren met terugkoppeling

Een praktisch kwaliteitsproces begint bij het binnenkomen van een bestand en eindigt wanneer de volgende invoer verbetert. Regels voor toegestane codes en waarden geven snelle signalen. Een controleoverzicht toont ook aantallen per bron en periode, zodat je opvallende veranderingen ziet. Bij een verbetering van de eenheid noteer je welke bronversie je gebruikt, welke rijen zijn omgezet en hoe je de omzetting hebt getest. Daarna voer je de rapportage opnieuw uit en kijk je of verschillen overeenkomen met wat je door die verandering verwacht.

Eenzelfde import kan per ongeluk twee keer worden aangeboden. De oorspronkelijke rijcode en herkenbare brongegevens maken het mogelijk om de herhaling te herkennen. Een automatisch regeltje dat alle rijen met dezelfde bak en peil verwijdert, zou ook legitieme herhaalde metingen kunnen wissen. Als twee rijen op één echte poging teruggaan, herstel je de registratie van die poging. Als het om twee onafhankelijke pogingen gaat, behoud je beide. Bewaar de ruwe aanlevering zodat die keuze achteraf verklaard en zo nodig herzien kan worden.

{{ exercises: 16-022 }}
