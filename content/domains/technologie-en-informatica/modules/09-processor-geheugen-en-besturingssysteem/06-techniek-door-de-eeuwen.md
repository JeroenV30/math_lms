## ENIAC en het werk van de programmeurs

ENIAC werd tijdens de Tweede Wereldoorlog ontwikkeld aan de University of Pennsylvania. De Amerikaanse landmacht liet grote hoeveelheden berekeningen uitvoeren voor tabellen over de baan van projectielen. John Mauchly en J. Presper Eckert ontwierpen met een team een elektronische rekenmachine die voor uiteenlopende numerieke opgaven ingesteld kon worden. De machine maakte snelheid tijdens de berekening mogelijk, terwijl een nieuwe taak veel menselijke voorbereiding kon vergen. Apparaten voor optellen, vermenigvuldigen en andere functies werden via signalen met elkaar gecoördineerd. Voor de gewenste volgorde moest het programmateam uitwerken welke eenheid welke invoer kreeg en welk signaal een volgende bewerking startte.

Betty Jean Jennings, later Jean Bartik, en Frances Bilas, later Frances Spence, behoorden tot de programmeurs. Beiden hadden wiskunde gestudeerd. Bilas had op dezelfde school al gewerkt met de Differential Analyzer, een andere soort rekenmachine. Het beeld van mensen die aan schakelaars draaien toont één onderdeel van hun werk. Het omzetten van een berekening in uitvoerbare stappen was een voorwaarde om die schakelaars bruikbaar in te stellen. Daar hoorden ook het analyseren van een fout en het aanpassen van de opzet bij. De uitkomst was afhankelijk van de kennis van rekenwerk, apparaten en hun onderlinge verbindingen.

## Van instellen naar lezen

In 1945 circuleerde de *First Draft of a Report on the EDVAC* onder de naam van wiskundige John von Neumann. Het verslag beschreef hoe een elektronische computer onder meer data en instructies in geheugen kon bewaren. Het kwam voort uit werk en discussies rond het EDVAC-ontwerp. De gangbare naam **Von Neumann-architectuur** verwijst naar die invloedrijke beschrijving. Bij het beoordelen van persoonlijk auteurschap van de onderliggende ideeën moet je onderscheid maken tussen het rapport en de samenwerking waaruit het ontwerp groeide.

ENIAC zelf veranderde. Na een ombouw haalde de machine in april 1948 gecodeerde opdrachten op uit functietabellen die met schakelaars werden ingesteld. Die manier van programmeren betekent dat een gecodeerde reeks tijdens de berekening afgelezen werd. Het is een ander geheugenprincipe dan opdrachten bewaren op plekken die de machine ook tijdens de uitvoering kon overschrijven. De Manchester Baby liet op 21 juni 1948 zien dat de uitvoering uit elektronisch lees- en schrijfgeheugen mogelijk was. Het experimentele apparaat van de University of Manchester was juist gebouwd om een geheugentechniek te beproeven. Tom Kilburns programma zocht een grootste echte deler, een voldoende kleine proef om in het beperkte geheugen te passen. Wie een van de twee projecten een prioriteit toeschrijft, moet benoemen wat de machine met de opgeslagen instructies kon doen.

{{ exercises: 09-029 }}

## Computers delen

Besturingssystemen beantwoorden vragen die ontstonden toen computers meer toepassingen en gebruikers kregen. Bij tijdverdeling kunnen verschillende mensen interactief werken, terwijl de machine haar tijd over hun processen verdeelt. Ze ervaren de reactie op een opdracht terwijl dezelfde hardware andere opdrachten uitvoert. Het alternatief van één gebruiker per duur systeem kan organisatorisch eenvoudig zijn, maar laat de machine wachten wanneer iemand de volgende handeling bedenkt. Tijdverdeling vergt extra software, regels voor verdeling en voorzieningen voor gegevens en geheugen. De gebruiker kreeg er tijdige terugkoppeling en beter te hergebruiken software voor terug.

In 1969 begon de ontwikkeling van Unix bij Bell Labs. Dennis Ritchie beschreef achteraf de behoefte aan een prettig interactief programmeersysteem en legde uit hoe ideeën uit eerdere gedeelde systemen een rol speelden. Een hiërarchisch bestandssysteem en voorzieningen voor het starten en beheren van processen waren wezenlijke onderdelen ervan. De manier waarop programma's en bestanden op elkaar konden aansluiten was ook een ontwerpkeuze: kleine hulpprogramma's bleven bruikbaar in verschillende ketens. In een hedendaagse computer levert gedeeld gebruik nog steeds een afweging op. Een achtergrondtaak kan alle overgebleven tijd benutten zolang andere processen steeds snel genoeg hun beurt krijgen.

## Parallel rekenen met PARAM 8000

Aan het einde van de jaren tachtig begon het Indiase Centre for Development of Advanced Computing (C-DAC) aan een eigen programma voor krachtige computers. Het project leidde tot de PARAM 8000, die in 1991 werd gepresenteerd. Door rekentaken over meerdere samenwerkende processors te verdelen kon het systeem een grote hoeveelheid numeriek werk tegelijk aanpakken. C-DAC documenteert een exemplaar dat in het kader van Indo-Russische wetenschappelijke samenwerking in Moskou werd geïnstalleerd in 1991–1992. De bijdrage omvatte systeemsoftware en werk aan de bruikbaarheid van de installatie, naast de keuze en verbinding van rekenonderdelen.

Dit ontwerp laat zien dat het succes van een parallelle machine afhangt van het probleem en van de plaats van de gegevens. Als delen van een berekening zelfstandig verlopen, kunnen processors tegelijk vorderen. Als bij iedere stap resultaten moeten worden overgedragen, kunnen de verbindingen en de coördinatie het beoogde voordeel verkleinen. Het onderscheid tussen doorvoer en reactietijd blijft daarbij van belang. De rekenmachine die met veel processors een reeks grote simulaties kan afhandelen levert daarmee nog geen bewijs dat een enkel bericht onmiddellijk bij zijn gebruiker komt. In beide gevallen wil je weten welke stap op een andere moet wachten.

## Bronnen

- [Wikimedia Commons, de foto van Jennings en Bilas met herkomst en licentie](https://commons.wikimedia.org/wiki/File:Two_women_operating_ENIAC_%28full_resolution%29.jpg)
- [Computer History Museum, ENIAC en het programmeer- en testwerk](https://www.computerhistory.org/revolution/birth-of-the-computer/4/78)
- [Computer History Museum, chronologie van vroege computers en het EDVAC-rapport](https://www.computerhistory.org/timeline/computers/)
- [Computer History Museum, de ombouw van ENIAC en de vergelijking met Manchester](https://computerhistory.org/blog/programming-the-eniac-an-example-of-why-computer-history-is-hard/)
- [University of Manchester, de Manchester Baby en de eerste geslaagde uitvoering](https://www.curation.cs.manchester.ac.uk/computer50/www.computer50.org/mark1/index.html)
- [Dennis M. Ritchie, The Evolution of the Unix Time-sharing System](https://pdos.csail.mit.edu/6.828/2009/readings/ritchie79evolution.html)
- [C-DAC, installatie van PARAM 8000 in Moskou en parallelle systeemsoftware](https://www.cdac.in/index.aspx?id=moscow)
- [C-DAC, Indiase supercomputers en presentatie van PARAM 8000](https://topsc.cdacb.in/)
- [University of Wisconsin–Madison, Operating Systems: Three Easy Pieces](https://pages.cs.wisc.edu/~remzi/OSTEP/)
