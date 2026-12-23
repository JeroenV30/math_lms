## Lokaal lezen en schrijven

Een mens die een lange berekening op papier uitvoert, houdt maar een klein deel van het schrijfwerk tegelijk in het oog. Hij kan onder een cijfer een teken zetten, een plaats naar rechts kijken en onthouden met welk onderdeel van de bewerking hij bezig is. Een Turingmachine maakt van die handelingen een expliciet model. De band bestaat uit opeenvolgende vakken. Elk vak bevat één teken uit een eindig alfabet. Een lees- en schrijfkop staat op één vak. Een toestand bepaalt samen met het gelezen teken wat er vervolgens moet gebeuren.

:::question Een blad als geheugen
Op de band staan de tekens ● ● ● □, en de kop staat bij het eerste teken. De machine kent alleen het teken dat de kop leest. Welke verandering aan het programma zou nodig zijn om de machine te laten handelen zodra zij bij het eerste lege vak komt?
:::

![De kop leest één bandvak, terwijl de toestand en het gelezen teken samen de regel bepalen.](/images/technologie-en-informatica/m12-band-en-regel.svg "De vijf getekende vakken zijn een uitsnede van de band. De regeltabel bepaalt per stap het geschreven teken, de beweging en de nieuwe toestand.")

Voor deze module stel je je een band voor die in beide richtingen verderloopt. De invoer is een eindig blok. Daarbuiten zijn de vakjes aanvankelijk blanco, voorgesteld door □. Tijdens elke eindige uitvoering is slechts een eindig aantal vakjes bezocht. Je mag de tekening dus aanvullen zodra de kop het getekende deel verlaat. De band legt geen vooraf gekozen capaciteitsgrens op aan het model. Met een computerversie of een vel papier kun je elk getoond stukje nabootsen, zolang je ruimte hebt.

{{ exercises: 12-009 }}

## Een kleine machine opstellen

Bouw een machine die het einde van een rij stippen zoekt en precies één stip toevoegt. Zij start in toestand Zoek op het eerste vak van de rij. Bij een rij van lengte nul staat de kop op een leeg vak. Voor de volgende tabel zijn ● en □ alle gebruikte tekens. De beweging Rechts gaat één cel verder, Blijf laat de kop staan en Stop geeft aan dat er geen volgende stap wordt uitgevoerd. Blijf en een aparte stoptoestand zijn conventies van dit leermodel.

| Toestand | Gelezen | Schrijf | Beweeg | Naar toestand |
| --- | --- | --- | --- | --- |
| Zoek | ● | ● | Rechts | Zoek |
| Zoek | □ | ● | Blijf | Stop |

Op iedere regel staan de gevolgen van één overgang. Eerst kijk je welke toestand actief is en welk teken onder de kop ligt. Daarna lees je de bijbehorende rij van de tabel. Het opschrijven van hetzelfde teken geldt als schrijven zonder zichtbare wijziging. De machine mag het vak naast de kop pas in een volgende stap lezen. Aan het eind van een overgang zijn het teken, de koppositie en de toestand bijgewerkt. Ook de overgang naar Stop telt in ons model als één stap.

:::example Drie stippen met één verlengen
Begin met drie stippen in vak 0, 1 en 2. Vak 3 en de volgende vakken zijn leeg. De kop staat op vak 0, in toestand Zoek. De haken wijzen in de tabel steeds het vak onder de kop aan.

| Na stap | Uitsnede van vak 0 tot en met 4 | Toestand | Wat zojuist gebeurde |
| --- | --- | --- | --- |
| 0 | [●] ● ● □ □ | Zoek | De start is ingesteld. |
| 1 | ● [●] ● □ □ | Zoek | De kop ging naar vak 1. |
| 2 | ● ● [●] □ □ | Zoek | De kop ging naar vak 2. |
| 3 | ● ● ● [□] □ | Zoek | De kop bereikte het lege vak 3. |
| 4 | ● ● ● [●] □ | Stop | De machine schreef de vierde stip en stopt. |

De machine gebruikt eerst drie overgangen om drie stippen te passeren. Daarna gebruikt ze één overgang om te schrijven en te stoppen. De uitkomst is vier stippen in vier stappen. De twee aantallen vallen bij deze machine samen, maar hebben verschillende betekenissen. Bij een machine die een stip kan wissen, kan het aantal tekens afnemen terwijl de stappenteller doorgaat.
:::

Kies een lege beginband. Voorspel waar de kop na de eerste stap staat en hoeveel stippen er dan zijn. Herhaal de proef met zes stippen. Ga na het stoppen één stap terug. Welk verschil tussen de twee laatste standen van de band kun je aan de positie van de kop alleen niet zien?

{{ widget: tape-steps }}

{{ exercises: 12-010, 12-011, 12-012 }}

## Een argument voor elke geldige rij

De tabel lijkt klein, maar eenzelfde rij uit de regeltabel wordt voor iedere stip opnieuw gebruikt. Bij $n$ aaneengesloten stippen en een leeg vak erna heeft de kop na $i$ zoekstappen precies $i$ stippen gepasseerd. Dat geldt bij de start voor $i=0$. Als het klopt bij $i<n$, leest de kop nog een stip. De tabel laat de kop dan een plaats naar rechts gaan, zodat er na de stap één stip meer gepasseerd is. Na $n$ stappen leest de kop het eerste lege vak. Er volgt één overgang naar Stop. De telling is daarmee $n+1$ stappen, ook als $n$ nul is.

De aanname over het beginpunt maakt uit. Begint de kop op de tweede stip, dan passeert ze één stip minder. De afleiding levert dan een antwoord voor dat gewijzigde startpunt, maar geeft geen vrijbrief om de beginsituatie weg te laten. Ook het teken direct na de rij telt. Zou daar een punt staan dat volgens de specificatie bij een ander woord hoort, dan zou de machine verder schuiven en op een andere plaats schrijven. Dit kleine voorbeeld maakt zichtbaar waarom een programmaomschrijving, invoer en beginconfiguratie bij elkaar horen.

{{ exercises: 12-013, 12-014 }}

## De hele configuratie vasthouden

De toestand Zoek verschijnt in het voorbeeld vier keer, als je de start meetelt. Toch zijn de vier situaties verschillend. De kop is telkens op een andere plaats en ziet uiteindelijk een ander teken. Daarom heet de volledige combinatie van toestand, koppositie en complete bandinhoud een **configuratie**. Je hoeft op papier niet ieder leeg vak te tekenen, zolang je wel opschrijft welke vakken je leeg veronderstelt en de posities herkenbaar houdt.

Wanneer twee complete configuraties exact gelijk zijn bij een deterministische machine, kiest de tabel in beide gevallen dezelfde overgang. Alle daarna volgende configuraties zullen ook in dezelfde volgorde verschijnen. Zie je later dezelfde toestand bij een andere bandinhoud of een andere koppositie, dan gaat die redenering niet op. Bij een stappenlog is het dus verstandig om naast de toestand de plaats en een vast coördinatenstelsel vast te leggen. Verderop gebruik je die observatie om sommige eindeloze uitvoeringen te herkennen.

{{ exercises: 12-015, 12-016 }}
