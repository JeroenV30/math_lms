In januari 1957 zette Frank Rosenblatt in Buffalo, New York, zijn naam onder technisch rapport nr. 85-460-1 van het Cornell Aeronautical Laboratory. In een appendix staan zes roosters met kruisjes en rondjes. Voor elk rooster telt Rosenblatt bijdragen op voor twee mogelijke reacties. Daarna draait hij de koppeling tussen roosters en reacties om en telt opnieuw. Dezelfde zes patronen kunnen daardoor de tegenovergestelde antwoorden oproepen. De [digitale kopie van het rapport](https://bpb-us-e2.wpmucdn.com/websites.umass.edu/dist/a/27637/files/2016/03/rosenblatt-1957.pdf#page=2) laat dit uitgewerkte model zien. Het rapport bevat een voorstel en rekenvoorbeelden. Voor gemeten prestaties van de later gebouwde machine heb je andere bronnen nodig.

:::question Een onbekend rooster
Stel dat de machine op alle zes voorgelegde roosters het gewenste antwoord geeft. Vervolgens laat je een zevende rooster zien dat op twee oude roosters lijkt. Beide oude roosters kregen een ander label. Welke proef zou je opzetten om te onderzoeken of de machine iets bruikbaars heeft geleerd?
:::

## Een regel voor een sorteermachine

Een werkplaats wil houten latten terugleggen in twee bakken. Latten langer dan 30 cm gaan naar de voorraad voor grote onderdelen. Hier ligt het besliscriterium vast. Als de lengtemeter betrouwbaar is, volstaat een programma dat de gemeten waarde vergelijkt met 30 cm. Een ingenieur kan de uitkomst bij 29,9 cm, 30,0 cm en 30,1 cm uit de geschreven regel afleiden. Die gevallen horen bij de eerste test, omdat fouten bij de grens ook in eenvoudige software voorkomen.

Dezelfde werkplaats wil beschadigde latten apart leggen. Een barst, een splinter en een rafelige rand kunnen er op een foto verschillend uitzien. Een donkere plek kan ook een gezonde knoest of een schaduw zijn. Je kunt alsnog regels schrijven voor ieder bekend schadebeeld. Na verloop van tijd groeit zo'n verzameling regels en komt het voor dat twee regels elkaar tegenspreken. Een andere aanpak begint bij foto's waarop medewerkers aangeven of de betreffende lat volgens hun afspraken apart moet.

Bij *machine learning* leg je een manier vast waarop een computer uit voorbeelden een model afleidt. De ontwerper kiest bijvoorbeeld dat het model een gewogen som van twee waarden gebruikt. Training zoekt vervolgens een bruikbare combinatie van gewichten. Wie de waarden later invult, kan de berekening stap voor stap uitvoeren. De beslissing is dus nog steeds in een programma vastgelegd. De voorbeelden hebben mede bepaald hoe dat programma beslist.

{{ exercise: 17-001 }}

## Wanneer is een voorbeeld informatief?

Voor een beslissing over een lat heb je meetwaarden en een referentie nodig. Een *kenmerk* is een getal of een andere gecodeerde eigenschap die het model als invoer krijgt. Voor foto's kun je beginnen met de lengte van een donkere lijn of het aantal zichtbare onderbrekingen langs een rand. Je kunt ook pixels rechtstreeks aan een beeldmodel geven. Het *label* is hier het oordeel van de controleur volgens een werkafspraak. Bij *begeleid leren* krijgt het trainingsproces de voorbeelden met hun labels. Het probeert een verband te leggen tussen wat de camera ziet en hoe de werkplaats de latten wil indelen.

Dat verband kan ook een omweg nemen. Stel dat bijna alle foto's van beschadigde latten op een werkbank met een rode ondergrond zijn gemaakt. Dan kan rood het trainingsoordeel uitstekend voorspellen, zelfs wanneer de foto's weinig zichtbare schade tonen. Bij de sorteerband komt ook gezond hout op een rode ondergrond terecht. Het model krijgt dezelfde kleur te zien, terwijl de betekenis van die kleur in de nieuwe situatie is veranderd. Dit verschil kan bestaan terwijl alle oorspronkelijke labels zorgvuldig zijn gezet.

:::example Een snelle proef met de rode werkbank
Je verdenkt het model ervan dat het van de achtergrond gebruikmaakt. Je houdt twaalf eerder ongebruikte latten apart, zes zonder en zes met schade. Van iedere lat maak je onder dezelfde verlichting twee foto's. Je verandert alleen de achtergrond. Leg vooraf vast dat je telt bij hoeveel latten de voorspelling omslaat.

Bij vier van de twaalf latten verandert de beslissing. Dat is een derde van de latten in deze proef. De schade zelf bleef gelijk. De uitkomst geeft aanleiding om te onderzoeken hoe je de opname of het model van de achtergrond minder afhankelijk kunt maken. Voor de normale dagelijkse foutkans heb je daarnaast een proef met een representatieve aanvoer nodig.
:::

{{ exercise: 17-002 }}

## Van score naar werkplaatsbesluit

Een sorteersysteem omvat meer dan het model. Een camera levert op vaste momenten een foto. Het model geeft een score voor schade. Een beslisregel vertaalt die score naar een actie en een medewerker kijkt naar latten die apart zijn gelegd. Later kun je controleren of de medewerker vaak onnodig wordt onderbroken en of beschadigd hout in de voorraad belandt. Daarvoor heb je ook steekproeven nodig uit de voorraadbak. Alleen de afgezonderde latten bekijken vertelt je weinig over wat de machine heeft gemist.

Hoe gevoelig je de machine instelt, hangt af van het doel. Wanneer een beschadigde lat een maatwerkorder kan vertragen, wil je vooral weinig beschadiging missen. Gaat veel gezond hout onterecht naar controle, dan betaalt de werkplaats in tijd en ruimte. De kosten van beide fouten liggen bij verschillende mensen en kunnen van dag tot dag verschillen. Een score en een drempel maken het mogelijk die keuze expliciet te maken en achteraf te toetsen.

## Wat je leert ontwerpen

In deze module begin je met een perceptron dat twee metingen combineert. Je rekent door wat er gebeurt na een verkeerd antwoord en onderzoekt waarom één rechte grens sommige problemen niet kan oplossen. Daarna scheid je de gegevens waarmee je leert, de gegevens waarmee je keuzes maakt en de gegevens waarmee je de eindversie beoordeelt. In het practicum kies je zelf een werkwijze voor een fictieve sorteerband en onderbouw je je beslissing met aantallen, capaciteit en een proefopzet.

{{ goals }}

{{ glossary }}
