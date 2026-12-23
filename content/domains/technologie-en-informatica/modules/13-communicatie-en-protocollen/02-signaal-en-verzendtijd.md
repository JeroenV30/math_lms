## Wanneer begint het volgende teken?

Twee fictieve apparaten seinen met lampen. De afspraak is dat een korte flits `0` betekent en een lange flits `1`. De verzender moet weten hoelang hij de lamp aanhoudt. De ontvanger moet een grens kiezen om kort van lang te onderscheiden. Zonder pauze zou het einde van een flits samenvallen met het begin van de volgende. Het ontwerp heeft daarom tevens een herkenbare overgang nodig. Voor dit lesmodel houden beide apparaten voor ieder bit een eigen tijdvak vrij.

:::question De tien seconden van de ontvanger
Een lamp staat tien seconden aan. De verbinding moet zowel één lang signaal als meer dan één kort signaal kunnen overbrengen. Welke meting behalve de totale tijd dat de lamp aanstaat zou de ontvanger kunnen doen om die gevallen uit elkaar te houden?
:::

Een **bericht** is wat de bron naar een bestemming wil overbrengen. Een zender vertaalt dat bericht in een signaal dat het **kanaal** kan vervoeren. Dat kanaal kan een draad, een glasvezel of de ruimte tussen twee lampen en hun sensoren zijn. De ontvanger meet het binnenkomende signaal en zet het om in een reeks tekens. Hij moet op basis van die reeks vervolgens bepalen welk bericht de bron heeft gekozen. In deze keten blijven de keuzes van de bron gelijk als je een andere lamp of draad kiest. De representatie in het signaal kan dan wel veranderen.

Die indeling helpt bij een probleem zoeken. Brandt de lamp zodra ze stroom krijgt, maar meet de sensor niets, dan kijk je naar de overdracht en waarneming. Meet de sensor een reeks flitsen die steeds dezelfde bitreeks oplevert en komt bij de bestemming toch een onbegrijpelijke tekst aan, dan kijk je ook naar de omzetting van bits in tekst. Het kan bijvoorbeeld blijken dat één kant verwacht dat de eerste vier bits één getal voorstellen en dat de andere kant ze als vier losse keuzes verstuurt. De verzending kan daarbij fysiek prima werken.

## Meten hoeveel bits de lijn op gaan

Om twee transmissies te vergelijken, kun je meten hoeveel tijd een verbinding nodig heeft om een bekend aantal bits te verzenden. Hier spreken we af dat het aantal verzonden bits per seconde constant is. We noemen dat de **bitsnelheid** $R$. Houd $R$ in bit/s en de lengte $L$ in bit. De verzendtijd is dan $t_{\text{v}}=L/R$. Het woord verzendtijd slaat hier op de tijd die de zender gebruikt om de hele reeks op de verbinding te zetten. De formule past bij een vaste bitsnelheid en aaneengesloten gebruik van de verbinding.

Soms zijn lengtes gegeven in bytes. Eén byte telt acht bits. Schrijf de eenheden volledig uit bij het omrekenen, bijvoorbeeld $24\ \text{byte}\times 8\ \text{bit/byte}=192\ \text{bit}$. In deze module betekent een snelheid van 1 kbit/s precies 1.000 bit/s. Als het gegeven in byte/s staat, moet je ook de snelheid omzetten. Een uitkomst in seconden volgt wanneer de teller alleen bits bevat en in de noemer bit per seconde staat.

:::example Een reeks van 96 bytes verzenden
Een meetkastje stuurt aaneengesloten een reeks van 96 byte over een lijn met 2.400 bit/s. De lengte bevat alle bits die het kastje voor deze reeks daadwerkelijk verstuurt. We zoeken de verzendtijd. Eerst rekenen we om naar 768 bit, want zowel de lengte als de snelheid moeten op bits zijn gebaseerd. Vervolgens delen we: $768\ \text{bit}/(2400\ \text{bit/s})=0{,}32\ \text{s}$.

Een derde seconde zou 800 bit kosten. We zitten iets onder dat aantal en verwachten dus iets minder dan een derde seconde. De uitkomst zegt wanneer de zender klaar is met het uitzenden van de laatste bit. De ontvanger kan die bit krijgen zodra het signaal ook zijn reis door de lijn heeft afgelegd.
:::

{{ exercises: 13-003, 13-004 }}

## Onderweg en bij de ontvanger

Voor een signaal dat door een lijn reist, kun je apart rekenen met de afstand $d$ en de voortplantingssnelheid $v$. Die levert de looptijd $t_{\text{l}}=d/v$. De eerste bit kan al onderweg zijn terwijl de laatste nog niet is uitgezonden. Bij een afstand met 30 ms looptijd en een verzendtijd van 100 ms komt de eerste bit in een ideaal model na ongeveer 30 ms aan. De positie van de staart van het signaal schuift evenveel op. Voor het einde van het pakket reken je dus 130 ms na de start.

Een hogere bitsnelheid verkort de tijd tussen het begin en het einde van de uitzending. Een kortere lijn verkort de tijd die ieder stuk signaal onderweg is. Je kunt beide varianten begrenzen. Als een lijn 30 ms looptijd heeft, haalt een hogere bitsnelheid op zichzelf de volledige ontvangst nooit binnen 20 ms. Voor een lange overdracht op een korte lijn kan de tijd om alle bits uit te zenden juist verreweg de grootste bijdrage leveren.

{{ exercises: 13-005, 13-006 }}

## Een grens aan het model

Het rekenmodel houdt processen uit elkaar die bij een echte meting samen zichtbaar worden. Als twee zenders dezelfde invoerpoort willen gebruiken, kan er eerst een wachtrij ontstaan. Een ontvanger kan na aankomst bovendien tijd nodig hebben om gegevens te lezen en te verwerken. Begin met een tijdlijn waarop je vastlegt waar je de klok start en welk moment je als einde neemt. Je kunt daardoor twee ontwerpvarianten vergelijken op een tijd die in beide gevallen hetzelfde betekent.

Ook een signaal dat op tijd aankomt kan verkeerd worden waargenomen. Dat gebeurt bijvoorbeeld als storend licht de sensor laat denken dat een korte flits langer duurde. Claude Shannon scheidde in zijn communicatiemodel de bron, de omzetting in een signaal, het kanaal en de terugvertaling. Een kanaal kan ruis toevoegen. De vraag hoeveel informatie onder zulke omstandigheden betrouwbaar kan worden overgebracht hangt af van het kanaal en de gekozen overdracht. Een opgegeven bitsnelheid vertelt hoeveel bits er per seconde worden uitgezonden in ons model. Voor een toezegging over bruikbare informatie moet je ook de gevolgen van storingen en de kosten van herstel bekijken.

{{ exercise: 13-007 }}
