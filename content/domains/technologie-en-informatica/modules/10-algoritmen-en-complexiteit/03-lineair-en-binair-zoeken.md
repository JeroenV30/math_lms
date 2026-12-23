## Eén getal tussen vele

Een beheerder van een fietsenstalling krijgt een lijst met nummers van de bezette plekken. De vraag van een medewerker is of plek 51 in de lijst staat. Staat de lijst in volgorde van aankomst, dan kan het nummer op elke positie voorkomen. De eerste kaart controleren, daarna de tweede en zo verder levert een bruikbare procedure. Bij een treffer stopt ze. Als alle kaarten op zijn, geeft ze ‘afwezig’ terug. Dit is lineair zoeken. Het is ook bruikbaar wanneer kaarten tijdens het inlezen met één tegelijk beschikbaar komen.

:::question Een halve lijst uitsluiten
Stel dat de nummers oplopend staan en je ziet rond het midden 60. Aan welke kant kan 51 nog staan? Welke aanname over de lijst gebruik je om de andere kant uit te sluiten?
:::

Wanneer de lijst geordend is, mag de scan stoppen zodra ze een groter nummer tegenkomt dan ze zoekt. Een latere plek heeft een nummer dat minstens zo groot is. Die voorwaarde bespaart stappen bij een afwezig doel dat dicht bij het begin zou staan. Bij een late treffer moet de scan nog altijd bijna elke kaart bekijken. Neem bij het tellen de kaart mee waarop de stopbeslissing valt: die waarde heb je nodig gehad om de beslissing te nemen.

:::example De eerste grotere waarde
Bekijk de lijst 4, 17, 32, 60, 73, 91. Met een oplopende scan voor 51 bekijk je eerst 4, dan 17, dan 32 en dan 60. Na 4 bekeken elementen weet je dat 51 ontbreekt. Als de lijst willekeurig geordend was, zou de positie van 60 geen bewijs leveren over de nog ongeziene waarden.
:::

{{ exercises: 10-008, 10-009 }}

## Het midden inspecteren

Bij binair zoeken houd je het eerste en laatste indexnummer van het nog mogelijke interval bij. We nummeren posities vanaf 1. Je kiest het midden met $\lfloor(l+h)/2\rfloor$, waarbij $l$ de lage en $h$ de hoge index is. De vloerhaken betekenen dat je naar beneden afrondt. Het doel en de waarde op de middenpositie zijn even groot, het doel is kleiner of het doel is groter. Bij gelijkheid kan de procedure stoppen. Bij ‘kleiner’ wordt de nieuwe bovengrens de middenpositie min 1. Bij ‘groter’ wordt de nieuwe ondergrens de middenpositie plus 1. Beide varianten laten het al bekeken midden weg.

De invariant in dit geval luidt dat een eventueel aanwezige treffer binnen het actuele interval ligt. Iedere grensaanpassing volgt uit de oplopende volgorde. Als de lage index uiteindelijk groter is dan de hoge, is het interval leeg. Bij een lege invoer begin je al met een leeg interval en bekijk je geen enkel element. Wanneer waarden dubbel voorkomen en de opdracht om een willekeurige treffer vraagt, is gelijkheid voldoende. Voor de eerste positie van zo’n reeks moet je na het vinden van een treffer ook de mogelijke eerdere posities meenemen. Dat is een andere uitvoerafspraak.

:::example Het midden ligt tussen twee kaarten
De nummers zijn 6, 12, 31, 44, 58 en 79. Je zoekt 58. Tussen positie 1 en 6 kies je positie 3, met waarde 31. Dan blijven de posities 4 tot en met 6 over. Hun midden is positie 5, waar 58 staat. De procedure heeft 2 elementen bekeken. Let op de eenheid: dit zijn bekeken waarden. De boekhouding van de grenzen en de rekenstap voor het midden tellen in dit model niet als extra elementinspectie.
:::

{{ exercises: 10-010, 10-011 }}

## Voorspellen en uitproberen

De visualisatie gebruikt een vaste oplopende lijst van 15 waarden. Begin met doel 49. Bekijk de lijst en schrijf eerst op hoeveel waarden de lineaire variant volgens jou bezoekt. Noteer vervolgens de vier waarden waarvan je denkt dat de binaire variant ze inspecteert. Druk steeds op ‘Volgende stap’ en vergelijk per stap de nieuwe teller met je voorspelling. Ga met ‘Terug’ een stap terug en benoem bij de binaire variant welke grens toen nog anders lag. Gebruik ‘Opnieuw’ om weer vanaf de beginsituatie te kijken.

{{ widget: search-steps }}

Verander het doel vervolgens in 27, een getal dat ontbreekt. Voorspel bij welke waarde de lineaire variant stopt. Schrijf ook vooraf het interval op dat volgens jou overblijft vlak vóór de laatste binaire inspectie. Voer het experiment uit en vergelijk de eindmeldingen. Herhaal de proef met doel 2 om te onderzoeken of binair zoeken in deze lijst bij ieder gevonden doel minder waarden bekijkt.

:::example De uitkomsten duiden
Voor 49 kijkt de lineaire procedure naar alle 15 waarden. De binaire variant bekijkt 23, 39, 46 en 49. Voor het ontbrekende doel 27 stopt de oplopende scan bij 28, de tiende waarde. Binair zoeken bekijkt achtereenvolgens 23, 39, 28 en 26. Na 26 ligt de nieuwe ondergrens op positie 10 terwijl de bovengrens 9 is. Voor 2 stopt de scan bij de eerste waarde. Binair zoeken kijkt daarvoor eerst naar 23, 10 en 5. Dan pas bereikt het 2. Het proces dat over veel gevallen een lage bovengrens heeft, hoeft voor een gekozen invoer niet de kortste route te nemen.
:::

{{ exercises: 10-012, 10-013 }}

## De gegevens kiezen mee

De middenregel werkt alleen zolang je weet dat de relevante waarden geordend zijn. Je kunt willekeurige gegevens eerst sorteren, maar voor één zoekvraag kan een scan minder kosten. Een inventaris die steeds voor nieuwe vragen wordt geraadpleegd, kan het voorbereidende werk over veel zoekvragen verdelen. Als de oorspronkelijke volgorde een functie heeft, bijvoorbeeld omdat die de aankomst aangeeft, kun je in een aparte geordende lijst naar de oorspronkelijke plaatsen verwijzen. Dan kost de ontwerpkeuze ook extra opslag en onderhoud.

De telling per bekeken element gaat ervan uit dat zo’n element in een vergelijkbare hoeveelheid werk toegankelijk is. Bij genummerde plaatsen in het geheugen kun je direct naar het midden. Bij een stroom gegevens die je alleen in aankomstvolgorde ontvangt, moet je het midden eerst zien te bereiken. Wanneer elke verplaatsing onderweg al een handeling kost, beschrijft het kleine aantal doelvergelijkingen dus maar een deel van het werk. Leg bij een zoekontwerp beide voorwaarden vast: welke volgorde je gebruikt en hoe je de gekozen posities bereikt.

{{ exercises: 10-014 }}
