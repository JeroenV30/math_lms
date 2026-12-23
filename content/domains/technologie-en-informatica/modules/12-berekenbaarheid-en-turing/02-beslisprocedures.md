## Van een vraag naar een specificatie

Een bibliotheek laat kaartjes drukken met een code van zes cijfers. Om te controleren of een leerling zo’n code mag invoeren, kun je vragen of er precies zes cijfers staan. Om het bijbehorende boek te vinden stel je een andere vraag: welk boek hoort bij deze code? In het eerste geval verwacht je ja of nee. In het tweede geval wil je mogelijk een titel terug, of een melding dat de code aan geen enkel boek is toegekend. De opbouw van de procedure volgt uit de uitvoer die je afspreekt.

:::question Een regel kiezen
Voor een raster van tien bij tien vakjes wil je beslissen of er minstens één krul staat. Mag de procedure stoppen bij het eerste lege vak? En wanneer kun je met zekerheid zeggen dat het raster geen krul bevat?
:::

Een specificatie identificeert de verzameling geldige invoeren en legt voor ieder exemplaar vast welk antwoord correct is. Voor dit raster zijn alle honderd tekens bekend zodra je het raster inleest. Je mag stoppen bij de eerste krul. Om nee te antwoorden moet vaststaan dat alle mogelijke plaatsen gecontroleerd zijn. In een raster waarvan het aantal rijen en kolommen ieder eindig is, kun je vooraf een loopvolgorde maken en de procedure in alle gevallen afronden, ook als je de omvang pas bij de start leest. Je kunt verschillende manieren van langsgaan kiezen zonder de betekenis van ja en nee te veranderen.

:::example Beslistijd voor een raster
Neem een raster van 8 bij 9 vakjes en tel één inspectie per bezocht vak. Een controle die alle vakken één keer onderzoekt, gebruikt exact $8 \times 9 = 72$ inspecties. Een controle die bij de eerste krul stopt, gebruikt hoogstens 72 inspecties. Als de krul als eerste wordt gevonden, is één inspectie genoeg. Het worstcasescenario blijft 72, want een leeg raster dwingt de controle door de volledige lijst. De dimensies zijn aantallen vakken langs verschillende assen. Optellen zou alleen iets zeggen over de lengte van twee randen, niet over het aantal vakken in het raster.
:::

{{ exercises: 12-001, 12-002 }}

## Wanneer is een probleem beslisbaar?

Een beslisprobleem bestaat uit een klasse invoeren en een ja-neevraag over elke invoer. Het probleem heet **beslisbaar** als minstens één effectieve procedure bij iedere geldige invoer stopt met het correcte antwoord. Iemand die die procedure toont, hoeft geen optimale implementatie te leveren. Je kunt bijvoorbeeld uitputtend controleren op een eindig raster, ook als een andere controle gewoonlijk eerder klaar is. De eis is een correct antwoord na eindig veel werk per geldige invoer.

Een procedure voor alleen de positieve gevallen heeft minder verplichtingen. Stel dat een opdrachtenboek bestaat uit opeenvolgende pagina’s en dat een verzonnen machine steeds een volgende pagina kan lezen. Op sommige pagina’s staat een krul, en elders staan lege vakken. Doorgaan tot de eerste krul levert na eindig veel stappen ja op als er ergens een krul staat. Na elk gelezen deel kan het volgende vak nog een krul bevatten. Het zoeken naar een getuige en het uitsluiten van alle getuigen stellen hier verschillende eisen. Dit voorbeeld gebruikt een denkbeeldige oneindige stroom. Bij een gewone programmainvoer is de beschrijving eindig, maar de uitvoering die zij oproept kan een onbeperkt aantal stappen zetten.

:::example Eén scan, twee afspraken
Een nakijkprogramma krijgt een eindig schoolwerk met 17 pagina’s waarvan het de lengte weet. Het zoekt een vooraf afgesproken teken. Als het teken voor het eerst op pagina 6 staat en er per pagina één inspectie wordt geteld, eindigt de positieve scan na 6 inspecties. Als het teken nergens staat, leest de scan alle 17 pagina’s en geeft dan nee. De eindgrens staat los van de plaats van een eventuele treffer. Door de lengte te kennen kan de procedure voor een negatief geval een controleerbaar eindpunt aanwijzen.
:::

{{ exercises: 12-003, 12-004 }}

## Verschillende invoergroottes

Bij het raster kun je alle inspecties tellen zonder al een echte computer te kiezen. Schrijf $r$ voor het aantal rijen en $k$ voor het aantal kolommen. Het product $rk$ geeft de bovengrens in inspecties. Voor een vierkant waarvan zijde $n$ verdubbelt, wordt het maximale werk vier keer zo groot. Als één inspectie op een bepaald oefentoestel een vaste tijd kost, kun je ook een bovengrens in seconden berekenen. Dat vereist een extra aanname over de tijd per inspectie. Op een ander toestel kan de aanname verschillen, terwijl het model voor de telling hetzelfde blijft.

Een belangrijk verschil zit in het woord *iedere*. Een methode kan voor elk raster eindigen zonder dat er één vast aantal inspecties bestaat dat voor alle formaten tegelijk volstaat. De bovengrens mag afhangen van de invoer. Ook bij een heel omslachtige procedure kan die afhankelijkheid groot zijn. Een theoretische beslisser hoeft niet klaar te zijn binnen een menselijke levensduur. Als de invoer voor iedere afzonderlijke berekening een eindig maximum oplevert, is de eis van eindigen daarmee nog steeds te controleren.

{{ exercises: 12-005, 12-006 }}

## Een specificatie controleren

De docent die een rastercontrole beoordeelt kan een leeg raster, een vroege treffer en een treffer op het laatste vak aanbieden. Dat zijn proeven voor de uitvoering. Daarna kijkt de docent naar de regel die de lus aanstuurt. Als iedere stap een nog niet bekeken vak bereikt en er bij de start precies $rk$ vakken zijn, maakt de regel een uitspraak over alle mogelijke patronen van lege vakken en krullen. Vergelijk dat met een test die honderd succesvolle voorbeelden heeft. Daaruit volgt betrouwbaarheid voor de geteste invoeren. Voor alle andere patronen biedt de afleiding uit de lusregel een eigen soort zekerheid.

In een goed ontwerp leg je die twee vormen van zekerheid vast. Een test kan zichtbaar maken dat je in de uitvoering de laatste kolom hebt overgeslagen. Een bewijs kan aangeven welke nul- of eindvoorwaarde je moet controleren om ook ongeziene rasters af te dekken. In beide gevallen hoort de afspraak over de uitvoer erbij. Een programma dat altijd na zeventig vakken klaar is, maar dan zonder grond nee zegt, voldoet aan de tijdsgrens en faalt op juistheid.

{{ exercises: 12-007, 12-008 }}
