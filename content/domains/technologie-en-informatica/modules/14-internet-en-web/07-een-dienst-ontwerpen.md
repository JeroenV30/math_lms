## Eerst bepalen wat zichtbaar moet zijn

Een fictief buurthuis wil de dagelijkse openingstijden en actuele wijzigingen aanbieden via `https://buurthuis.example/agenda`. Een bezoeker bij de ingang moet kunnen zien of de activiteit in de geplande zaal begint. De beheerder wil ook een plattegrond aanbieden. De plattegrond neemt meer ruimte in, maar de zaal en tijd kunnen op zichzelf al in tekst worden getoond. Ontwerp op papier voor een nieuwe bezoeker zonder opgeslagen antwoord. Gebruik als harde eisen dat de zaal en tijd binnen 500 ms zichtbaar zijn bij 1 Mbit/s nuttige doorvoer en dat een gepubliceerde zaalwijziging uiterlijk binnen 60 s zichtbaar is bij een nieuw bezoek. In dit model verandert de domeinnaam of bestemming niet gedurende een zaalwijziging.

Neem aan dat de naamstap en het wachten op de start van het eerste antwoord samen 140 ms kosten. Ieder volgend antwoord in een keten voegt in het model 80 ms vaste wachttijd toe. Neem overige verwerking, verbindingsoverhead buiten die wachttijden en verkeer van andere gebruikers op de verbinding voor deze oefening niet mee. Teken het pad langs lezer, resolver, router en server. Noteer bij ieder onderdeel wat de invoer is en wat het resultaat is. Het resultaat van de naamstap is een adres. Het resultaat van een HTTP-stap kan een bron voor de pagina zijn. Dit onderscheid helpt straks bij de keuze waar je de voortgang van een bezoek gaat meten.

## Drie uitvoerbare varianten

In variant A levert de server het overzicht en de plattegrond samen in één antwoord van 75 kB. In het model wordt de tekst pas bruikbaar wanneer het antwoord compleet is. Variant B levert de tekstagenda als een zelfstandige pagina van 20 kB. Wie daarna de plattegrond opent, krijgt een tweede antwoord van 55 kB. Variant C stuurt als eerste een sjabloon van 10 kB. Daarna vraagt de browser de actuele gegevens op in een tweede antwoord van 12 kB. Ook daar kan de plattegrond afzonderlijk worden aangeboden. Elke variant vereist onderhoud. A bundelt de plaat en tekst in één document. B vraagt dat de zelfstandige tekst bruikbaar blijft. C voegt een gegevensbron toe en vereist een afspraak over de vorm van die gegevens.

:::example Varianten vergelijken
Gebruik 1 Mbit/s en reken voor elke variant tot zaal en tijd beschikbaar zijn. Variant A vervoert 600 kbit aan inhoud. Dat kost 600 ms, plus 140 ms vaste wachttijd. In variant B komt eerst 160 kbit aan, dus het totaal is 300 ms. Voor variant C zijn het 176 kbit in twee afhankelijke antwoorden. Tel 176 ms, 140 ms en 80 ms bij elkaar op. Dat geeft 396 ms. In deze vergelijking halen B en C de grens van 500 ms. A heeft 740 ms nodig. Controleer of zowel hoofdiroutes als omwegen in de berekening overeenkomen met de beschrijving. Bij B hoort de kaart bij een handeling na het tonen van de zaal. Bij C moeten het sjabloon en de gegevens allebei binnen zijn.
:::

Maak nu een tabel met kolommen voor de drie varianten. Zet in de rijen eerst de harde eisen en daarna de wensen. Een wens kan zijn dat de plattegrond snel zichtbaar wordt voor bezoekers die hem nodig hebben. Een andere wens kan zijn dat medewerkers bronnen met zo weinig mogelijk dubbele invoer kunnen bijwerken. Welke afweging je ook maakt, geef een hoge score voor een wens pas betekenis nadat je hebt getoetst of de variant aan de eisen voldoet. Als bezoekers de kaart verplicht moeten gebruiken om de route te vinden, ligt de prestatie-eis anders. Dan moet je ook de tijd berekenen tot die kaart beschikbaar is.

## Actuele tekst en bruikbare terugkoppeling

Veronderstel nu dat variant B de tekstagenda maximaal 45 s laat hergebruiken nadat een browser die vers heeft ontvangen. In het model is er één cache en vraagt een browser na het verlopen van dit venster direct om een nieuw antwoord bij een nieuw bezoek. Maak op papier een tijdlijn waarop de browser net vóór een wijziging een versie opslaat. Die bezoeker kan de oude versie bijna 45 s blijven zien bij een nieuw bezoek. Tel daar de bovengrens voor het opnieuw laden bij op als je de eis helemaal tot de zichtbare pagina wilt volgen. Ronding op hele seconden laat hier voldoende verschil met de grens van 60 s. Bij negen minuten hergebruik zou het ontwerp deze eis missen, ook wanneer het antwoord in 300 ms aankomt.

Test je gekozen ontwerp onder vier modelgevallen. Teken een algemeen pad voor een nieuw bezoek. Geef daarna aan welke stappen je anders invult bij een bezoek met een geldige naam in de cache, een omleiding van het roosterdocument en een zichtbaar antwoord dat bijna verouderd is. Bereken in elk geval de tijd tot de tekst en schrijf erbij welke invoer je gevarieerd hebt. Als je in een geval tegelijk het aantal bytes, de naamstap en de doorvoer aanpast, kun je moeilijk vaststellen welke wijziging de uitkomst bepaalt. Maak je testmatrix daarom eerst klein en verander telkens één voorwaarde die bij een eis hoort.

{{ exercises: 14-029, 14-030, 14-031 }}

## Uitdaging met langzamere toegang

:::challenge Houd de tekst bruikbaar bij lagere doorvoer
Het buurthuis wil de zaal en tijd ook bij 0,4 Mbit/s nuttige doorvoer binnen 500 ms tonen. Werk met de fictieve dienst `buurthuis.example` en neem 140 ms vaste wachttijd vóór de gegevens van het eerste antwoord. Bepaal de grootste gehele omvang in kB die dit eerste antwoord in het model mag hebben. Teken vervolgens één variant die aan de eis voldoet en één variant die een tweede afhankelijk antwoord nodig heeft. Neem voor elk tweede antwoord 80 ms vaste wachttijd. Reken voor beide uit hoeveel ruimte voor gegevens overblijft en vermeld welke inhoud je in de eerste en eventuele tweede stap plaatst. Laat zien hoe je de tekst maximaal 60 s oud houdt voor nieuwe bezoeken.
:::

Voor de zelfstandige variant blijft 360 ms over om bytes te sturen. Bij 0,4 Mbit/s zijn dat 0,144 Mbit of 18 kB. Voor twee antwoorden samen is het budget voor transport 280 ms. Dat geeft 0,112 Mbit of 14 kB. In de eerste variant kun je bijvoorbeeld 16 kB zelfstandige tekst leveren en 45 s hergebruik toestaan onder de beschreven cacheaannames. Dan kost het eerste bezoek 460 ms. In de tweede kan een lezer eerst 5 kB sjabloon en daarna 9 kB zaalgegevens ontvangen. Dan eindigt de keten precies op de grens. Bij een iets lagere doorvoer haalt de tweede variant de eis al niet meer. Zo komt in je schets ook de ontwerpruimte voor onzekerheid naar voren.

{{ exercises: 14-032, 14-033 }}
