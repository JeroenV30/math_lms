## Kies een grens en een meetperiode

Een proefmachine heeft een hete plaat, een gekoelde plaat en een draaiende uitgaande as. Bij het aanzetten blijft de as nog stilstaan. De hete plaat staat al energie af en het metaal van de proefmachine wordt warmer. Later draait de as regelmatig en komen de temperaturen aan het begin van twee opeenvolgende cycli vrijwel overeen. Een berekening op basis van één minuut opwarmtijd geeft een andere uitkomst dan een berekening over één minuut tijdens die gelijkmatige werking.

:::question Waar blijft de invoer?
Tijdens het opwarmen gaat er 500 J warmte een machine in. Er komt 200 J als warmte uit en de stilstaande as levert geen arbeid. Wat moet er binnen de systeemgrens veranderen als er verder geen energie over die grens gaat? Zou je voor die minuut dezelfde balans mogen gebruiken als voor een volledige cyclus?
:::

Trek voor het rekenmodel de systeemgrens rond de machine, zonder de warmtebron, de koeling en de aangedreven last. Kies een model waarin geen massa door de grens gaat. Een motor kan bijvoorbeeld een vaste hoeveelheid werkgas gebruiken dat met de omgeving warmte en arbeid uitwisselt. Bij een installatie waar stoom of koelwater door de grens stroomt, tel je ook de energie van de passerende stof mee of kies je een grens die de betreffende kring omsluit.

![De warmte uit het hete reservoir gaat de machine in. Arbeid gaat naar de last, afgevoerde warmte naar het koude reservoir.](/images/technologie-en-informatica/m04-warmtemachine-energiestromen.svg "Energieoverdrachten rond een cyclische warmtemachine. De reservoirs en de mechanische last liggen buiten de systeemgrens.")

## De eerste hoofdwet als boekhouding

Voor ons gesloten systeem verandert de inwendige energie $U$ met de netto aangevoerde warmte en arbeid, zolang beweging en hoogte van het systeem als geheel gelijk blijven. Gebruik $Q$ voor netto warmte naar binnen en $W$ voor netto arbeid naar buiten. Als het systeem bij een deelstap warmte afgeeft, draagt die overdracht negatief bij aan $Q$. Als je arbeid op het systeem verricht, draagt die arbeid negatief bij aan $W$. De eerste hoofdwet legt het verband vast.

$$
\Delta U = Q - W
$$

Een stijging van de inwendige energie betekent dat het verschil wordt opgeslagen binnen de gekozen grens. De vorm van die opslag hangt af van de toestand van het systeem. Bij een opwarmend gas kan de temperatuur stijgen. Bij een vloeistof die verdampt kan een groot deel van de energie met de faseverandering samenhangen. Aan de energiebalans zie je hoeveel inwendige energie erbij komt. Voor de temperatuur of fase heb je aanvullende gegevens over de stof nodig.

:::example Een opwarming en een terugslag
Een opgesloten werkgas ontvangt 90 J warmte tijdens een deelstap en drijft een zuiger aan met 35 J arbeid. Beide overdrachten zijn gemeten aan dezelfde grens. De nettowarmte naar binnen is 90 J en de nettoarbeid naar buiten is 35 J. Dan stijgt de inwendige energie met $90-35=55$ J. Tijdens een andere deelstap ontvangt het gas 20 J arbeid doordat een vliegwiel de zuiger terugduwt. Voor die deelstap is $W=-20\ \text{J}$. Als er tegelijk 10 J warmte naar de buitenkant gaat, is $Q=-10\ \text{J}$. Dan volgt $\Delta U=10\ \text{J}$. Dat resultaat is positief doordat er in totaal meer energie naar binnen dan naar buiten ging.
:::

{{ exercises: 04-007, 04-008 }}

## Van een deelstap naar de hele cyclus

Een cyclus eindigt in dezelfde toestand als waarin hij begon. Daardoor is de verandering van de inwendige energie over die volledige cyclus nul, ook wanneer de energie tussendoor is gestegen en gedaald. De warmte die bij de hete kant binnenkomt noemen we $Q_h$ en de warmte die aan de koude kant wordt afgestaan $Q_c$. Beide symbolen geven vanaf hier positieve hoeveelheden aan. De letters verwijzen naar de hete en de koude kant. De netto warmtestroom naar binnen is dus $Q_h-Q_c$. Daarbij past de volgende opstelling voor de netto geleverde arbeid per cyclus.

$$
W_{\text{net}} = Q_h - Q_c
$$

Een machine kan tijdens haar arbeidsslag een grote hoeveelheid arbeid leveren en voor de terugslag een deel daarvan opnemen. De netto arbeid is het bedrag dat over de volle herhaling naar de gebruiker gaat. Zijn er afzonderlijke aandrijvingen of hulpinstallaties buiten de gekozen grens, dan controleer je wat hun energieverbruik betekent voor het uiteindelijke resultaat. Een berekening aan de as van de motor alleen en een berekening aan de grens van een volledig pompstation hebben bijvoorbeeld verschillende doeleinden.

:::example Warmte en arbeid per omwenteling
Een machine ontvangt 480 J warmte per cyclus en geeft 330 J af aan het gekoelde deel. De toestand van de machine is na elke cyclus dezelfde. Daarom moet de netto mechanische uitvoer het verschil zijn. Trek 330 J van 480 J af en je vindt 150 J netto arbeid per cyclus. Een tussentijdse meting van het vliegwiel komt op 190 J geleverde arbeid en 40 J opgenomen arbeid. Ook dat verschil is 150 J. De twee meetroutes moeten binnen hun meetonzekerheid overeenkomen.
:::

{{ exercises: 04-009, 04-010 }}

## Rendement en vermogen beantwoorden andere vragen

Het warmterendement $\eta$ geeft aan welk deel van de toegevoerde warmte als netto arbeid beschikbaar komt. Deel daarom de netto arbeid door de warmte van de hete kant. Gebruik daarbij dezelfde cyclus en dezelfde energie-eenheid voor teller en noemer.

$$
\eta = \frac{W_{\text{net}}}{Q_h}
$$

In het voorbeeld met 480 J toevoer en 150 J uitvoer is de verhouding ongeveer 0,313, ofwel 31,3 %. Het rendement vertelt welk deel van de invoer je als netto arbeid ontvangt. Vermogen $P$ vertelt hoe snel je arbeid ontvangt. Deel voor gemiddeld vermogen de arbeid door de duur. Levert deze machine twintig cycli in tien seconden, dan levert ze in totaal 3000 J en is het gemiddelde vermogen 300 W. Een tweede machine kan hetzelfde vermogen leveren met kleinere porties arbeid en meer cycli per seconde. Voor de brandstofvraag heb je vervolgens opnieuw de rendementen nodig.

Bij een installatie die afgevoerde warmte benut voor verwarming horen twee verschillende vragen. Welk deel van de toegevoerde warmte krijg je als netto arbeid? En hoeveel energie lever je samen met de bruikbare warmte aan een afnemer? De tweede vraag heeft een andere teller. Het blijft belangrijk de temperatuur en beschikbaarheid van de afgevoerde warmte mee te nemen. Een gebouw kan die uitvoer alleen benutten wanneer zij warm genoeg is en er op dat moment vraag naar is.

{{ exercises: 04-011, 04-012 }}

## Controleer een balans voordat je haar gebruikt

Leg je gemeten energieën naast elkaar en bereken welk verschil overblijft. Verdwijnt dat verschil wanneer je een kleiner tijdvenster gebruikt? Dan kan het toeval zijn dat je in een deelcyclus hebt gemeten. Blijft de machine nog opwarmen, dan moet je energieopslag opnemen. Kan warmte langs een onbemeten metalen steun naar de omgeving wegstromen, dan ontbreekt die overdracht. Een verkeerde waarde kan ook ontstaan doordat een sensor te laat reageert of vermogen en energie zijn verwisseld.

Een sluitende eerste-hoofdwetsbalans is een noodzakelijke controle. De wet vertelt echter niet of een voorgestelde richting van warmtetransport vanzelf optreedt, en evenmin of alle invoer in een cyclus als arbeid kan worden uitgevoerd. Een leverancier zou op papier 500 J aan warmte kunnen laten instromen en 500 J aan arbeid laten uitgaan. Bij een onveranderde toestand is de som dan correct. Om het voorstel fysisch te beoordelen moet je weten waar de warmte vandaan komt en welk ander effect het proces heeft.
