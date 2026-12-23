## Eerst de opdracht, dan de route

Een algoritme begint met een duidelijke invoerafspraak en een uitvoercriterium. Voor de lengte van gelijke koordstukken betekent dit dat de invoer in gehele positieve centimeters komt en dat de uitvoer zo groot mogelijk is onder de eis dat beide lengtes deelbaar zijn. Bij zoeken kan de uitkomst een ja of nee zijn, een plek in de lijst of een volledige gegevenskaart. Bij sorteren spreek je een sleutel af en bepaal je of de onderlinge volgorde bij gelijke sleutels van belang is. Met zulke afspraken kun je alternatieven eerlijk vergelijken.

Voer elke stap uit op de actuele toestand. Benoem wat daarbij behouden blijft en welke maat steeds dichter bij de stopvoorwaarde komt. Bij het algoritme van Euclides blijven de gemeenschappelijke delers behouden terwijl de tweede lengte afneemt. Bij binair zoeken blijft een eventuele treffer binnen het interval terwijl het interval krimpt. In beide gevallen kun je extra zekerheid krijgen door de overgang naar de kleinste gevallen met de hand te volgen.

:::summary Twee vragen bij controle
Leg voor elk zoek- of sorteerontwerp uit waarom de uitvoer voldoet én waarom het proces voor de afgesproken invoer eindigt. Controleer aan de hand van voorbeelden ook of je uitvoer alles bevat wat het gebruikersprobleem verlangt.
:::

## De gereedschappen naast elkaar

| Gereedschap | Wat stuurt de stap? | Welke voorwaarde of maat telt? |
|---|---|---|
| Euclides | Vervang het paar door tweede lengte en rest | De deler moet positief zijn tijdens het delen. Stop bij rest nul. |
| Lineair zoeken | Bekijk het volgende element | Stop bij een treffer of een lege restlijst. In een oplopende lijst kan ook de eerste grotere waarde voldoende zijn. |
| Binair zoeken | Vergelijk met het naar beneden afgeronde midden | Vereist hier geordende, direct toegankelijke gegevens. Tel in het uiterste geval $1+\lfloor\log_2 n\rfloor$ inspecties bij $n\ge1$. |
| Invoegsortering | Maak het geordende deel één element groter | Tel bij een strikt dalende invoer $n(n-1)/2$ sleutelvergelijkingen. |
| Samenvoegsortering | Deel op en voeg geordende delen samen | Schrijf voor machten van twee de bovengrens $n\log_2 n$ vergelijkingen op. |
| O-notatie | Vergelijk een kostfunctie boven een drempel | Zoek een vaste factor maal de groeifunctie die overal daarna boven de kosten ligt. |

De bovengrens bij binair zoeken komt van de halvering. De kosten van een niveau bij samenvoegen tellen op over alle dossiers op dat niveau. Die twee tellingen bevatten allebei een logaritme, maar met een verschillend gevolg. Bij zoeken voer je één beslissing per stap uit. Bij samenvoegsortering heeft iedere laag een hoeveelheid werk die met de lengte van de hele invoer kan meegroeien.

## Een keuze verantwoorden

Keer terug naar een register waarvan de ontvangstvolgorde nodig is voor administratief gebruik. Een ongeordende lijst volstaat voor een scan. Voor binair zoeken ligt een afzonderlijke geordende lijst met verwijzingen voor de hand. Baseer de keuze op de totale kosten binnen de werkperiode waarover je beslist. Bepaal hoeveel opbouw- of onderhoudswerk er is, hoe vaak je zoekt en welk soort aanvragen gewoonlijk binnenkomt. Als een zoekresultaat snel en actueel moet zijn, test je juist een verzoek vlak na een wijziging. Een kleine proef met alleen vroege treffers toont weinig over zo’n grensgeval.

Kijk ook welk niveau van zekerheid nodig is. Met vijf kaarten kun je de posities en grenzen exact uitschrijven. Voor een register van miljoenen kaarten kun je het kostenmodel gebruiken om een voorspelling te doen. Toets die voorspelling vervolgens met invoer die lijkt op het werkelijke gebruik. Zet bij je uitkomst of het om een bovengrens of een meting gaat. Dat maakt het makkelijker om een goede keuze opnieuw te beoordelen wanneer er meer kaarten of aanvragen komen.

:::example De interpretatie bij een grote lijst
Neem een oplopende lijst van 4.096 posities met directe toegang. Een lineaire zoekopdracht kan 4.096 waarden moeten inspecteren. Binair zoeken bekijkt er hoogstens 13, want na twaalf halveringen kan nog één kandidaat over zijn. Deze getallen vergelijken de maximale aantallen bekeken waarden. Als de 4.096 kaarten eerst ongeordend binnenkomen, voeg je de voorbereiding toe voordat je antwoord geeft op de vraag welke methode het minste totale werk vraagt.
:::

## Wat je kunt aantonen

Je kunt nu een procedure in woorden of pseudocode formuleren, haar op een afgesproken invoer uitvoeren en haar met een invariant controleren. Je kunt uitleggen waarom een eerste grotere waarde soms een afwezigheidsbewijs is en waarom het midden in oplopende gegevens het zoekinterval kan verkleinen. Je kunt sorteren door invoegen of samenvoegen en het verschil in hoeveelheid werk verbinden aan de invoervolgorde. Bij een vergelijking van groeigrenzen kun je de bewerkingen die je telt benoemen en op basis daarvan de uitvoerbaarheid van een plan bespreken.

De toets vraagt zowel om concrete aantallen als om beslissingen voor nieuwe situaties. Lees bij iedere opgave wat één handeling betekent en welke vormen van invoer zijn toegelaten. Bij antwoorden over voorbereiding en zoektijd hoort ook de periode waarin beide plaatsvinden. Een berekening op basis van een maximum kan geschikt zijn voor capaciteitsplanning, terwijl een onderzoek naar verwachte duur gegevens over gebruikersverzoeken nodig heeft.

{{ quiz }}
