## Van gebruiksprobleem naar ontwerpvraag

Een atelier gebruikt een kleine klimaatkast voor het bewaren van proefstukken. Het personeel opent de deur om stukken uit te nemen. Na sluiting blijft de kast soms lang koud. Een voorstel om een krachtiger verwarmertje te bestellen klinkt aannemelijk, maar de temperatuur kan net zo goed te laag blijven doordat de sensor bij de warme luchtuitlaat hangt. Voor een ontwerpbesluit wil je eerst vastleggen wat de kast tijdens normaal gebruik moet kunnen.

:::question Een verzoek dat nog openstaat
De beheerder vraagt of je de kast sneller warm kunt krijgen. Bedenk twee omstandigheden waaronder je de opwarmtijd zou meten. Waarom kunnen die twee proeven verschillende uitkomsten geven met precies dezelfde kast?
:::

Begin bij wie de taak uitvoert en wat voor die persoon telt. De laborant wil na een korte opening snel verder. De beheerder wil weten hoe vaak onderdelen vervangen moeten worden. Wie de kast schoonmaakt, moet de sensor of zijn kabel kunnen bereiken. Zulke belangen kunnen naast elkaar bestaan. In het ontwerpproces zet je ze om in een programma van eisen en wensen, en leg je vast wie beslist bij een botsing. Een meetbaar getal is pas af als de omstandigheden waaronder het geldt ook duidelijk zijn.

Een **functie-eis** beschrijft wat het systeem moet doen. Een **randvoorwaarde** beperkt waarbinnen de oplossing moet passen, bijvoorbeeld de beschikbare ruimte of het elektrische vermogen. Een **wens** telt mee wanneer meerdere varianten al aan de eisen voldoen. Het soort uitspraak heeft gevolgen voor je besluit. Een variant die een noodzakelijke prestatie mist, valt af of moet worden herontworpen. Een variant met een matige score op een wens kan nog passen als zij op belangrijkere wensen goed scoort.

## Van eis naar acceptatietest

Om een eis controleerbaar te maken benoem je een meetgrootheid, een grens en een proefopstelling. Temperatuur, tijd en plaats hebben elk een rol. Het maakt voor de uitslag uit of je bij de uitblaasopening meet of op de plaats van het proefstuk, en of je vlak na sluiten begint te tellen of vanaf het moment dat de deur opengaat. Leg ook vast wat je doet met een waarde precies op de grens. Bij een eis met het woord *hoogstens* is gelijkheid toegestaan.

:::example Hersteltijd van de klimaatkast
De proef geldt voor een lege testkast in een kamer van 20 °C. Begin met een temperatuur van 30 °C midden op het proefstukrek. Open de deur 20 s en sluit haar. De temperatuur op diezelfde meetplaats moet uiterlijk 180 s na sluiting minstens 29 °C zijn. In het meetbestand staat die eerste terugkeer op 156 s na sluiting. De tijdsmarge ten opzichte van de bovengrens is $180\ \text{s}-156\ \text{s}=24\ \text{s}$. De marge is positief, dus deze proef voldoet. Je kunt uit de proef afleiden wat er in de lege kast gebeurde bij deze deurcyclus. Bij een gevulde kast kan de luchtstroming anders zijn.
:::

Formuleer ook hoe je de tijd werkelijk vaststelt. Bij een meting om de vijf seconden kun je de drempelovergang ergens tussen twee waarnemingen plaatsen. Als de waarden bij 175 s en 180 s op verschillende kanten van de grens liggen, heb je een andere uitspraak dan bij een eerste voldoende waarde op 185 s. Vermeld de resolutie waarmee je rapporteert. Controleer of die fijn genoeg is voor de grens die je wilt toetsen.

{{ exercises: 03-003, 03-004, 03-005 }}

## Werkingsprincipes vergelijken

Voor de kast kun je eerst nagaan wat er tijdens een opening verandert. Koude lucht kan binnenkomen, warme lucht kan ontsnappen en het proefstuk zelf koelt mogelijk langzamer af dan de lucht. Je kunt de uitstroom beperken met een kleine toegangsklep. Je kunt ook warmte sneller aanvullen met een groter element of beter meten waar de temperatuur van belang is. Elke variant grijpt in op een ander deel van het probleem. De keuze wordt interessanter wanneer een ingreep die op één criterium helpt op een ander criterium kost.

Een **beslismatrix** maakt zulke afwegingen bespreekbaar. Zet varianten in rijen en criteria in kolommen. Geef per criterium een afgesproken score met dezelfde richting, bijvoorbeeld 1 voor ongunstig en 5 voor gunstig. Vermenigvuldig de score met het gewicht en tel de producten op. Een hogere uitkomst geeft betere aansluiting bij de gekozen voorkeuren. Als de gewichten veranderen, kan de rangorde ook veranderen. Onderzoek daarom juist bij een klein verschil welke geschatte score bepalend is.

:::example Twee uitvoerbare varianten
Een dubbelwandige kast en een kast met een extra luchtklep voldoen beide aan de functie-eis. Bij energiegebruik krijgt de dubbelwandige kast score 4 en de luchtklep 3. Bij onderhoud krijgen zij respectievelijk 2 en 5. Energiegebruik telt drie keer mee, onderhoud twee keer. De dubbelwandige kast krijgt $3\cdot 4+2\cdot 2=16$ punten. De luchtklep krijgt $3\cdot 3+2\cdot 5=19$ punten. De luchtklep staat bij deze voorkeuren voor. Geef je onderhoud nog maar gewicht 1, dan wordt het $14$ tegen $14$ punten. Het verschil steunde dus op het afgesproken belang van onderhoud.
:::

{{ exercises: 03-006, 03-007 }}

## Proeven die iets kunnen weerleggen

Begin goedkoop met een prototype of model en bewaar de lastigste voorwaarden voor een echte proef. Een kartonnen model van de toegang kan bijvoorbeeld laten zien of een gebruiker bij het rek kan komen. Voor de hersteltijd moet je de temperatuur over het verloop van een cyclus meten. Als een prototype een eis mist, kies je een aanpassing op grond van het meetverloop. Noteer welke eigenschap je verwacht te veranderen en herhaal de proef onder vergelijkbare omstandigheden.

Een enkele geslaagde proef kan een specifieke variant aannemelijk maken. Je krijgt meer zicht op de ontwerpruimte wanneer je ook de koudste afgesproken omgeving, een gevulde kast en een herhaalde deurcyclus onderzoekt. Maak vooraf duidelijk welke proeven vereist zijn. Dan kan degene die over het ontwerp beslist zien of de gemeten winst terugkomt waar ze nodig is.
