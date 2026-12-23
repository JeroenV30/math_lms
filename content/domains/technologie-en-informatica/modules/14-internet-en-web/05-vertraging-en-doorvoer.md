## Hoe lang duurt een bezoek?

Wanneer je een pagina opent, kan eerst een korte stilte volgen en daarna een bestand gestadig binnenstromen. De wachttijd en de grootte van de stroom hebben verschillende oorzaken. Een kleine pagina kan veel tijd verliezen als er veel stappen aan voorafgaan of als antwoorden lang onderweg zijn. Een grote pagina kan daarentegen snel beginnen en het gegevenstempo lang benutten. In beide gevallen wil je kunnen aanwijzen welk deel van de tijd je kunt beïnvloeden.

:::question Waar begint de winst?
Een webpagina bestaat alleen uit een kleine tekst. Het duurt veel langer voordat de eerste gegevens aankomen dan om alle tekst daarna op te halen. Iemand stelt voor de tekst verder te verkleinen. Welke andere kostenposten wil je eerst kennen voordat je die keuze maakt?
:::

In dit diagram volg je drie rollen. De resolver levert een antwoord op een naamvraag. De browser gebruikt dat antwoord om de bestemming van het volgende gesprek te vinden. De webserver geeft informatie terug volgens HTTP. In het diagram ontbreekt de verbinding als aparte stap om de twee gesprekken beter te kunnen onderscheiden. Elk van de pijlen kan in werkelijkheid meerdere pakketten nodig hebben. Routers en TCP of een ander transportprotocol ondersteunen de gesprekken, terwijl de inhoud per gesprek verschilt.

![Stroomdiagram waarin de browser eerst afspraken met de DNS-resolver gebruikt voor het adres en daarna met de webserver voor de inhoud.](/images/technologie-en-informatica/m14-browserverzoek.svg "Naam opzoeken en webinhoud vragen zijn twee afzonderlijke gesprekken. Pijlen tonen de volgorde in dit leermodel.")

## Van kilobytes naar seconden

Wanneer een model een hoeveelheid in bytes geeft en een doorvoer in bit per seconde, moet je eerst de eenheden verenigen. Eén byte telt acht bits. In deze module betekent een kB duizend bytes en is een Mbit één miljoen bits. Bij een doorvoer van 4 Mbit/s komen in een kwart seconde één miljoen bits binnen. Dat zijn 125.000 bytes. Het is dus mogelijk dat een bestand van 125 kB in een kwart seconde wordt vervoerd, gegeven een constante nuttige doorvoer van 4 Mbit/s. Het woord *nuttige* geeft hier aan dat het tempo voor de gegevens telt die in de gevraagde hoeveelheid zitten. Kosten voor extra adres- en transportvelden zijn bij dit tempo al buiten de teller gehouden.

:::formula Tijd voor de gegevens
Bij een constante nuttige doorvoer $R$ in bit/s en een gegevensomvang $S$ in bytes is de overdrachtstijd $t = 8S/R$ in seconden. Vaste wachttijden, werk op de server en eventueel extra verkeer moet je apart verwerken volgens het gekozen model.
:::

:::example Een handleiding als bestand
Een handleiding is 150 kB groot. De verbinding levert een constante nuttige doorvoer van 6 Mbit/s vanaf het begin van de gegevens. De hoeveelheid is 150.000 bytes. Vermenigvuldigen met acht geeft 1,2 Mbit. Delen door 6 Mbit/s geeft 0,2 s. In één seconde zou de verbinding 750 kB kunnen leveren. Omdat 150 kB daar een vijfde van is, klopt de orde van grootte. Verdubbel je de bestandsgrootte met gelijkblijvende doorvoer, dan verdubbelt deze overdrachtstijd.
:::

{{ exercises: 14-023, 14-024 }}

## De langzaamste schakel en de rondreistijd

Stel dat een server voor een lange stroom achtereenvolgens drie verbindingen gebruikt, met nuttige capaciteiten van 10 Mbit/s, 4 Mbit/s en 8 Mbit/s. De snelste eerste verbinding kan gegevens eerder bij de tweede aanleveren dan die ze verder kan sturen. Dan kunnen er pakketten gaan wachten. In een model waarin die verbindingen tegelijk aan opeenvolgende pakketten werken, begrenst de kleinste capaciteit het langdurige tempo op 4 Mbit/s. De aanlooptijd en wachtrijen kunnen de gemeten doorvoer verder drukken. Deze regel voor de lange stroom verschilt van de optelregel voor de reistijd van één enkel pakket dat de verbindingen na elkaar gebruikt.

De *rondreistijd* of RTT is de tijd voor een signaal heen en een antwoord terug volgens een gedefinieerde meting. In een eenvoudig pad zonder verwerking of wachtrijen kun je de tijden voor beide richtingen bij elkaar optellen. Is de tijd heen 35 ms en terug 45 ms, dan is de RTT 80 ms. Je hoeft dus niet aan te nemen dat een antwoord via precies dezelfde route reist. De RTT is van belang bij gesprekken met een reeks afhankelijke stappen, bijvoorbeeld wanneer een client een antwoord moet krijgen voor hij de volgende vraag kan stellen.

:::example Een begroting van wachttijd
Een planbord vraagt een bestand van 45 kB op. Kies als model een DNS-stap van 25 ms, een verdere vaste wachttijd tot de gegevens beginnen van 75 ms en een nuttige doorvoer van 4 Mbit/s. De vaste delen staan achter elkaar. De omvang is 0,36 Mbit, dus de overdracht duurt 0,09 s of 90 ms. De totale tijd is $25 + 75 + 90$ ms, ofwel 190 ms. Heeft de browser de naam al opgenomen in een geldige cache en reken je voor die lokale stap 0 ms, dan resteert 165 ms. De tijdwinst is precies de oorspronkelijke kost van de naamstap. Controleer bij een echte meting altijd waar de stopwatch begint en stopt voordat je die vergelijking toepast.
:::

{{ exercises: 14-025, 14-026 }}

## Een leesbare schatting maken

Een eenvoudige tijdsbegroting gebruik je om twee ontwerpen onder dezelfde omstandigheden te vergelijken. Als je in één variant een opgeslagen verbinding gebruikt en in de andere een nieuwe verbinding veronderstelt, meet je zowel het ontwerpverschil als het verschil in beginsituatie. Zet bij iedere berekening of de caches leeg zijn, welke verzoeken elkaar afwachten en welk tempo je voor het nuttige transport aanneemt. De formule is vooral waardevol als je de verschillende onderdelen één voor één kunt veranderen en de gevolgen kunt uitleggen.

Bij een verzoek en antwoord op een al werkende verbinding kan het wachten op het begin van het antwoord in het leermodel ongeveer één RTT bedragen als het werk op de server verwaarloosbaar is. Bij twee verzoeken in een keten telt elk zo'n wachttijd mee, naast het vervoeren van de inhoud. Met onafhankelijk opvraagbare bestanden kan een browser een deel van het wachten laten samenvallen. In een ontwerp waarin de inhoud nodig is om het volgende adres te ontdekken, kun je die wachttijd minder gemakkelijk overlappen. Het middelen van tijden over alle bestanden verbergt zulke oorzakelijke verschillen. Een schets met een pijl van een vereiste stap naar een gevolg maakt duidelijk waarom ze optellen.

Tenslotte kan het voor een bezoeker meer uitmaken hoe langzaam het op een druk moment gaat dan wat het daggemiddelde is. Een uitwerking met een gunstige en een ongunstige maar haalbare doorvoer laat zien hoe gevoelig de keuze is. Bereken in beide situaties de tijd tot de informatie die daadwerkelijk nodig is. Met een grens voor die tijd krijg je een beslissing die je later kunt toetsen aan observaties of aan nieuwe aannames in het model.

{{ exercises: 14-027, 14-028 }}
