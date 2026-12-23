## Een programma aan de muur

Op deze foto uit februari 1946 staan Betty Jean Jennings en Frances Bilas bij ENIAC in de Moore School of Electrical Engineering van de University of Pennsylvania in Philadelphia. De fotograaf van het Amerikaanse leger is onbekend. De foto komt uit de ARL Technical Library en is digitaal te raadplegen via Wikimedia Commons. Op de foto zie je twee mensen bij hoge panelen met knoppen en kabels. Welke handeling zij precies uitvoeren, kun je daaruit alleen afleiden als je weet hoe de machine werkte. De archiefbeschrijving identificeert de opname als een voorbereiding van de demonstratie van ENIAC.

![Twee vrouwen bij de hoge panelen met schakelaars en kabels van ENIAC.](/images/technologie-en-informatica/m09-eniac.jpg "Voorbereiding van de ENIAC-demonstratie in februari 1946. Onbekende fotograaf van het Amerikaanse leger, ARL Technical Library, via Wikimedia Commons. Publiek domein.")

:::question Waar zit de opdracht?
Stel dat de machine op de foto zorgvuldig is ingesteld voor een reeks berekeningen. Morgen wil je dezelfde getallen op een andere manier verwerken. Welke onderdelen van de machine zou je kunnen hergebruiken? En welke aanwijzing op de foto doet je vermoeden dat je werk hebt voordat de berekening kan beginnen?
:::

## Een rekenmachine hergebruiken

ENIAC bevatte elektronische eenheden die berekeningen konden uitvoeren. Om ze in een bepaalde volgorde te laten samenwerken, zetten de programmeurs onder meer schakelaars en maakten ze kabelverbindingen. Voor een volgende opgave kon een deel van hun werk opnieuw: de rekenonderdelen bleven beschikbaar, terwijl hun onderlinge aansturing veranderde. Daarvoor moest je weten welke eenheid een gegeven kon bewaren, wanneer een resultaat klaar was en welk signaal een volgende bewerking in gang zette. De foto maakt het voorstelbaar hoeveel menselijke voorbereiding achter een automatische berekening kon schuilgaan. In hoofdstuk 06 volg je hoe ENIAC enkele jaren later op een andere manier instructies ging lezen.

Een andere manier om dezelfde rekenonderdelen te hergebruiken is een **opgeslagen programma**. Leg de instructies die de machine moet uitvoeren vast als patronen die de machine kan lezen uit geheugen. Je kunt dan een ander programma beschikbaar maken door andere patronen te laden. Een instructie vertelt de machine bijvoorbeeld twee waarden op te tellen of elders in het programma verder te gaan. De computer heeft voorzieningen nodig om de volgende instructie te vinden, de betekenis van het patroon te bepalen en de juiste onderdelen aan te sturen. De overgang naar een opgeslagen programma maakt het wisselen van toepassing eenvoudiger en verschuift een deel van de complexiteit naar processor, geheugen en software.

:::example Twee taken op één opteller
Je beschikt over een machine met een opteller en plek voor drie waarden, op adres 10, 11 en 12. Een adres is een aanduiding voor een plek in het geheugen. Voor taak A moet je de waarden van 10 en 11 optellen en de som op adres 12 bewaren. Voor taak B moet je de waarde van 10 tweemaal gebruiken en de uitkomst opnieuw op adres 12 bewaren.

Werk beide taken uit met de waarden 7 en 4. In taak A krijgt de opteller eerst 7 en 4, dus op adres 12 komt 11 te staan. In taak B krijgt de opteller 7 en 7, dus verschijnt daar 14. Dat de uitkomsten verschillen, volgt uit de gekozen bronadressen. De machine heeft in beide gevallen één optelling verricht en dezelfde eindplek gebruikt. Als je de keuze van de bronadressen in instructies vastlegt, kan dezelfde hardware beide taken aan.
:::

{{ exercises: 09-001 }}

## Een kleine handeling door een groot systeem

Druk in een teksteditor eenmaal op de lettertoets A. Op het scherm verschijnt bijvoorbeeld een kleine a. De toets heeft een plaats op het toetsenbord en die plaats is te onderscheiden van de betekenis die software eraan geeft. Bij een andere toetsenbordindeling kan dezelfde fysieke positie een ander teken opleveren. Als je Shift ingedrukt houdt, kan dezelfde lettertoets een hoofdletter opleveren. Als het venster geen tekstinvoer verwacht, kan de toets juist een sneltoets activeren. Je kunt dus met drie experimenten bepalen op welke plaatsen tussen toets en scherm een beslissing wordt genomen.

Volg de letter eerst vanuit de functie van de onderdelen. Het toetsenbord levert invoer. Het actieve programma werkt zijn document bij. Het beeldscherm geeft terugkoppeling door de nieuwe toestand zichtbaar te maken. Tussen die functies delen programma's dezelfde hardware. Het besturingssysteem helpt bijvoorbeeld om invoer aan de juiste toepassing te leveren en verdeelt processortijd en geheugen. De processor voert steeds machine-instructies uit, voor de editor én voor delen van het besturingssysteem. Het geheugen draagt de instructies en de gegevens waaraan die instructies werken. Een bestand op de SSD heeft weer een andere rol: het kan een eerder opgeslagen versie van de tekst bewaren.

Die keten is te onderzoeken vanuit uitval. Als de cursor knippert maar alleen één toets weigert, onderzoek je iets anders dan wanneer meerdere toetsen bij precies één editor onbedoeld sneltoetsen activeren. Als invoer na een korte pauze als hele woorden verschijnt, is er ergens tijdelijke opslag of wachttijd geweest. Voor zo'n diagnose kijk je eerst waar het gedrag begint af te wijken. Pas daarna kies je welke laag je wilt meten. De waarneming dat een letter te laat verschijnt roept bijvoorbeeld een tijdvraag op. De computer moet een reeks handelingen afmaken, en verschillende onderdelen bepalen hoe lang dat duurt.

## De onderzoeksvraag

In deze module ontleed je wat er gebeurt tussen een toetsaanslag en een zichtbare letter. Je oefent eerst met een kleine processor die je met de hand kunt volgen. Daarna vergelijk je de opslaglagen, analyseer je de taakverdeling tussen programma's en het besturingssysteem en volg je een toetsaanslag langs de grenzen tussen de lagen. In het practicum kies je voor een eenvoudige invoerterminal maatregelen bij een te lange reactietijd. In dat ontwerp tellen zowel het gemiddelde als een lange uitschieter en is een opgeslagen tekst een afzonderlijke eis.

{{ goals }}

{{ glossary }}
