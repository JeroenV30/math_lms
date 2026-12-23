## Wat een router beslist

Een bibliotheek stuurt via een datanetwerk een digitale uitleenlijst naar een wijkvestiging. Onderweg passeert de informatie meerdere netwerken. De bibliotheekdienst hoeft de kabels en tussenstations op die route niet allemaal vooraf te kennen. Ze geeft gegevens aan de netwerksoftware, die ze in stukken verstuurt. Ieder IP-pakket krijgt een bestemmingsadres mee. Routers kijken naar die bestemming en kiezen lokaal een volgende stap. Zo kan een pakket door een netwerk van netwerken reizen op basis van een reeks beslissingen die op verschillende plekken worden genomen.

:::question Een kaart met vertraging
In een diagram leidt de route via router A over twee verbindingen naar de bestemming. Via router B moet een pakket drie verbindingen passeren. Welke gegevens heb je nodig om te voorspellen op welke route het eerste pakket eerder aankomt?
:::

Een router kijkt in een doorstuurtabel. Die koppelt groepen bestemmingsadressen aan een uitgang of een volgende router. Denk aan de routeaanduiding op een distributiecentrum voor alle post voor een bepaalde regio. De aanwijzing hoeft geen regel voor iedere voordeur te bevatten. Hoe groter de verzameling individuele adressen, hoe belangrijker zulke groepering wordt. Een volgende router kan de groep bij aankomst verder opsplitsen. In het leermodel zijn de kosten en verbindingen bekend. Op het internet zijn er verschillende beheerders, die op grond van technische en zakelijke afspraken bepalen welk verkeer zij langs welke verbindingen doorgeven.

Stel dat in één doorstuurtabel zowel een brede adresgroep als een specifiekere deelgroep past. De specifiekere passende groep krijgt voorrang. Zo kan binnen een grotere bestemming een kleinere verzameling via een andere uitgang worden gestuurd. In de voorbeelden is `192.0.2.0/24` een blok voor documentatie. Het getal na de schuine streep zegt hoeveel voorste bits van het adres de groep vastleggen. Bij een IPv4-adres zijn er in totaal 32 bits. Bij een /24-blok blijven er acht bits vrij. Je kunt daarmee $2^8 = 256$ verschillende adreswaarden beschrijven. Dat is een telling van mogelijke waarden binnen een blok, gegeven de gemeenschappelijke voorste bits.

## Kosten kiezen en optellen

Veronderstel een model waarin iedere verbinding een vaste tijd heeft voor één pakket en de verbindingen na elkaar gebruikt worden. Zo'n model laat je voor één pakket de tijden langs het pad optellen. Twee verbindingen van ieder 9 ms geven samen 18 ms. Drie verbindingen van ieder 4 ms geven samen 12 ms. Het pad met minder stappen is hier trager. Deze vergelijking draait om de maat die bij de beslissing hoort. Als de prijs per verbinding doorslaggevend is, moet de grafiek prijzen bevatten. De conclusie over tijd kun je dan alleen trekken met aanvullende gegevens.

:::example Vergelijking met een omweg
Een pakket kan van de bibliotheek naar de wijkvestiging via twee paden. Geef de directe verbinding 13 ms en de verbindingen van de omweg 3 ms, 5 ms en 4 ms. Er zijn geen wachtrijen en de getallen bevatten per verbinding de hele tijd voor dit pakket. De directe verbinding kost 13 ms. Voor de omweg tel je $3 + 5 + 4$ ms op. Dat geeft 12 ms. De totale tijd ligt boven het grootste onderdeel van 5 ms en onder drie onderdelen van elk 5 ms. De omweg wint met 1 ms. Voeg op de omweg 2 ms wachttijd toe en de conclusie keert om. Met kleine verschillen in het model is de keuze gevoelig voor drukte.
:::

{{ exercises: 14-001, 14-002, 14-003 }}

## Een verandering onderweg

Routering en doorsturen spelen zich op verschillende tijdschalen af. Doorsturen gebeurt voor ieder pakket dat een router ontvangt. Routering levert de gegevens waarmee die lokale keuze wordt gemaakt. Als een verbinding uitvalt, kunnen routers ontdekken dat de eerdere route niet meer bruikbaar is en informatie uitwisselen om hun keuzes bij te werken. Tot die update is verwerkt, kunnen pakketten vertraging oplopen of verloren gaan. Een schema met een tweede pad biedt dus een alternatief. Om dat alternatief effectief te gebruiken heb je ook een manier nodig om het verlies van de eerste verbinding te verwerken.

Bij het lezen van een routekaart is het nuttig onderscheid te maken tussen wat een enkel pakket overkomt en wat je over een reeks pakketten kunt zeggen. De pakketnummers staan in het model in volgorde van vertrek. Een pakket dat eerder vertrekt kan later aankomen als een volgend pakket intussen een korter pad krijgt. Dat kan gebeuren door een andere routekeuze, maar ook doordat de wachtrij bij een gedeelde verbinding verandert. De ontvangende software kan de oorspronkelijke volgorde dus niet veilig afleiden uit de volgorde van aankomst alleen.

{{ exercises: 14-004, 14-005 }}

## TCP ordent de bytes

IP laat een netwerkpakket naar zijn bestemming doorsturen met *best effort*. De netwerken proberen het af te leveren, terwijl pakketten onderweg vertraagd, verloren of in een andere volgorde afgeleverd kunnen worden. Voor toepassingen die een complete reeks bytes nodig hebben, kan daarboven een transportprotocol worden gebruikt zoals TCP. TCP nummert posities in de stroom, verwerkt bevestigingen en verstuurt ontbrekende gegevens zo nodig opnieuw. Aan ontvangende kant krijgt de toepassing een geordende bytestroom zolang de verbinding werkt. Als de communicatie niet kan worden voortgezet, kan de verbinding mislukken.

TCP-segmenten en IP-pakketten zijn namen voor verschillende lagen. TCP voegt informatie toe om de bytestroom te beheren. IP draagt het resultaat in een pakket naar de bestemming. Onder IP vervoert een lokaal netwerk het pakket over de eerstvolgende verbinding. De router zoekt gewoonlijk de route uit met gegevens van de netwerklaag, terwijl de TCP-software aan de uiteinden de positie van de bytes bijhoudt. Dat voorkomt dat iedere router voor iedere toepassing de hele inhoud van een gesprek moet ordenen.

:::example Een ontbrekend stuk
Drie TCP-segmenten uit een fictieve stroom dragen in het model elk 100 bytes. Hun startposities zijn 0, 100 en 200. Eerst arriveert het stuk vanaf 0. Daarna komt dat vanaf 200 aan. Er zijn 200 verschillende bytes ontvangen. Toch is de ononderbroken reeks vanaf het begin voorlopig slechts 100 bytes lang. De bytes 100 tot en met 199 ontbreken. Zodra dat stuk na herverzending binnenkomt, kan de software de reeks tot en met byte 299 beschikbaar stellen. Controleer het resultaat door de drie intervallen in positievolgorde te leggen. Samen vormen ze één reeks zonder gaten van 300 bytes.
:::

Een webverbinding kan bij verschillende HTTP-versies op verschillende manieren worden vervoerd. HTTP/1.1 en HTTP/2 gebruiken doorgaans TCP. Bij HTTP/3 gebruikt HTTP het transportprotocol QUIC, dat zelf via UDP-datagrammen wordt gedragen. In de rekenvoorbeelden kies je steeds één model met benoemde aannames.

{{ exercises: 14-006, 14-007, 14-008 }}
