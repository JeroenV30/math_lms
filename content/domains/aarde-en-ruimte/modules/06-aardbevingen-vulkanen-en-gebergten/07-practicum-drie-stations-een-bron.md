## Leg vast wat je gaat toetsen

Je ontvangt aankomsttijden van drie denkbeeldige stations in een klein meetnet. Op je werkblad leg je vast welke bronpositie met alle drie de meetwaarden strookt. Je hebt een stuk ruitjespapier en eventueel een passer nodig. Je kunt ook alleen met de coördinaten en een rekenmachine werken. Dit practicum onderzoekt het leggen van een verband tussen kaart en reistijd. Alle tijden en plaatsen zijn gekozen om de berekening controleerbaar te maken.

Neem de oorsprong van de kaart bij station A. De eerste coördinaat geeft kilometers naar het oosten aan, de tweede kilometers naar het noorden. Zet naast elk station de twee aankomsttijden in seconden na 12.00 uur. De tijden komen van gesynchroniseerde stationsklokken. Je krijgt geen beginuur van de beving. Onderstreep vóór je rekent welk gegeven je uit ieder paar tijdstippen nodig hebt.

| Station | Oost (km) | Noord (km) | P-aankomst (s) | S-aankomst (s) |
|---|---:|---:|---:|---:|
| A | 0 | 0 | 33 | 43 |
| B | 80 | 0 | 33 | 43 |
| C | 40 | 70 | 31 | 39 |

Je begint met een bron op geringe diepte, die je op deze kaart als een punt in het vlak behandelt. Gebruik een P-snelheid van 5 km/s en een S-snelheid van 2,5 km/s. De snelheden gelden in het hele oefengebied. Iedere extra kilometer voegt bij deze waarden 0,2 s toe aan het tijdsverschil, want voor P kost een kilometer 0,2 s en voor S 0,4 s. De handige rekenfactor is daarom 5 km afstand per seconde verschil. Op je werkblad noteer je ook het voorbehoud dat een echte aardbeving een diepte heeft en dat snelheid per laag verandert.

{{ exercises: 06-029 }}

## Maak de kaart en vergelijk twee oplossingen

Kies bijvoorbeeld 1 cm voor 10 km. Verplaats zo nodig de oorsprong op je blad, zodat je ook een stuk kaart ten zuiden van A en B kunt tekenen. Bepaal de tijdsverschillen en teken rond A en B cirkels met de bijbehorende stralen. De snijpunten liggen op de middelloodlijn van AB. Je kunt doen alsof de cirkels exact zijn en later de marge toevoegen. Meet het noorden en oosten van beide plaatsen af op je tekening.

:::example Berekenen zonder passer
Uit 43 − 33 s volgt voor A en B elk 50 km afstand. De gelijke afstand tot A en B plaatst de twee kandidaten op 40 km oost. Daar is de horizontale afstand tot A 40 km. De noordelijke component vind je met de stelling van Pythagoras.

$$
50^2-40^2 = 900
$$

De afstand in noordelijke of zuidelijke richting is dus 30 km. De kandidaten zijn 40 km oost en 30 km noord, of 40 km oost en 30 km zuid. Ze hebben dezelfde oostcoördinaat als C. De noord-zuidafstand tot C is dan respectievelijk 40 km of 100 km. Uit 39 − 31 s volgt dat C een modelafstand van 40 km heeft. Dat past bij de noordelijke kandidaat.

Klopt dit? De uitkomst bij C kan direct met een andere observatie worden gecontroleerd. De P-reistijd vanaf de gekozen bron naar A is 10 s en naar C is die 8 s. Terugrekenen vanaf de P-aankomsten geeft voor beide stations een begintijd van 23 s na 12.00 uur. De interne controle past bij het kaartmodel. Bij echte gegevens kan de geschatte begintijd per station iets verschillen door fouten in de aankomsttijden of het snelheidsmodel.
:::

Maak je eerste en tweede kaartlezing expliciet in één zin. Na A en B zijn twee locaties verdedigbaar. Na C krijgt de plaats in het noorden de voorkeur, onder de genoteerde aannamen. Zo blijft zichtbaar welk meetresultaat welke mogelijkheid uitsluit.

{{ exercises: 06-030, 06-031 }}

## Geef de marge weer

Neem nu aan dat ieder geschat aankomstverschil binnen 1 s onzeker is. Voor A en B wordt de afstand elk 45 tot 55 km. De dunne cirkels veranderen dus in banden. De band van C ligt tussen 35 en 45 km van het station. Arceer het gebied waar alle drie de banden elkaar overlappen. Geef het een omschrijving en beschrijf of je precieze kaartpunt nog even zeker is als bij exacte tijden.

Leg je kaart naast het model. Schakel eerst station C in en controleer welk snijpunt op de derde cirkel ligt. Toon vervolgens de foutmarges. Voorspel bij welke marge voor C het zuidelijke snijpunt van de twee dunne cirkels in de groene band valt. Controleer je voorspelling met de schuif.

{{ widget: seismic-map a=0;0;10 b=80;0;10 c=40;70;8 factor=5 }}

Bij grotere foutmarges kunnen zelfs besluiten op het niveau van noord of zuid onzeker worden. Dat probeer je na te gaan door per station de grenzen afzonderlijk te veranderen. Houd de marges van A en B op 1 s en verbreed de band van C. Let op welk deel van het aanvankelijke mogelijke gebied je als eerste weer toelating geeft. Meet voor je oordeel niet alleen de afstand tussen de middelpunten van de banden. De uiterste randen en hun snijhoeken bepalen welk gebied verenigbaar blijft met alle drie de stations.

{{ exercises: 06-032 }}

## Onderzoek een afwijkende aflezing

:::challenge Een vervangende bepaling bij C
Stel dat een tweede analist voor C een S-aankomst van 45 s leest en voor P dezelfde 31 s. Behoud de twee tijden van A en B en de marge van 1 s per aankomstverschil. Bereken de nieuwe band van C. Kun je binnen deze marges een gemeenschappelijke oplossing aanwijzen? Geef een vervolgmeting die onderscheid kan helpen maken tussen een verkeerd gekozen golfaankomst en een fout in de aanname van gelijke snelheden.
:::

Het vervangende verschil is 14 s. De nieuwe afstand ligt dus tussen 65 en 75 km. Je kunt op papier zien dat die band tussen de twee gebieden doorloopt die A en B toelaten. Als extra controle kun je de afstand tot C vanuit die gebieden schatten. Voor het noordelijke gebied ligt de bron duidelijk dichterbij dan 65 km en voor het zuidelijke gebied duidelijk verderaf dan 75 km. Een S-aankomst kan verkeerd zijn aangewezen wanneer het signaal zwak is en een latere piek erop lijkt. Een andere oorzaak is dat het pad naar C werkelijk golven met andere gemiddelde snelheden doorloopt dan het gekozen model aanneemt.

Toets de aflezing door meerdere componenten van het signaal bij C te vergelijken en een tweede analist de eerste plausibele aankomst te laten aanwijzen zonder de kaartvoorspelling te tonen. Toets het snelheidsmodel door signalen te vergelijken van andere, goed geplaatste bronnen die grotendeels dezelfde regio doorkruisen. Herhaalde restverschillen op vergelijkbare paden maken een afwijkende snelheid aannemelijker. Daarmee is duidelijk wat de vervolgmeting moet opleveren en welke uitleg daardoor aan gewicht wint.

{{ exercises: 06-033 }}

## Stel je eigen onderzoeksvraag

Beperk je vraag tot één verandering die je op je kaart kunt testen. Vraag bijvoorbeeld waar een vierde station het grootste verschil in voorspelde aankomsttijden tussen de twee oorspronkelijke kandidaten zou meten. Kies een kandidaatplaats en leg vast welke aankomstverschillen je verwacht als de bron bij elk van de oude kandidaten ligt. Een station recht ten oosten van de lijn door A en B, op dezelfde noordcoördinaat als A en B, ligt op gelijke afstand van beide kandidaten. Een station ten noorden van die lijn kan meer onderscheid maken.

Werk het antwoord uit als onderzoeksnotitie met de meetbare grootheid, de modelaanname, je vooruitberekende uitkomst en een criterium voor verworpen voorspellingen. Als de twee voorspelde tijdsintervallen minder dan de afleesfout uiteenlopen, moet je de stationslocatie of meetprecisie verbeteren voor deze vraag. Als de voorspellingen ruim buiten elkaars marge vallen, kan een extra station verschil maken. Beschrijf ten slotte wat de conclusie nog zou kunnen veranderen, bijvoorbeeld een afwijkend snelheidspad tussen bron en station.

{{ exercises: 06-034 }}
