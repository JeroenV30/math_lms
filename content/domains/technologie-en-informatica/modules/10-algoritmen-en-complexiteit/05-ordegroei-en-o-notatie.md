## Wat meet je als de invoer groeit?

Een inventaris telt vandaag duizend items en kan na een samenvoeging van depots tien keer zo lang worden. Een tijdmeting op de huidige inventaris geeft één punt. Om een groter systeem te ontwerpen wil je weten hoe het aantal stappen toeneemt als het aantal items $n$ groeit. Daarvoor kies je een handeling die je kunt volgen, zoals een elementinspectie bij zoeken of een vergelijking van twee sleutels bij sorteren. Leg ook vast welke invoergevallen je bedoelt. Bij een maximum neem je per grootte het geval dat de meeste stappen vraagt. Een gemiddelde vraagt daarnaast om een afspraak over welke invoeren je verwacht en hoe vaak ze voorkomen.

:::question Een schaalproef
De ene taak kost ongeveer evenveel handelingen als er items zijn, de andere ongeveer evenveel als er paren zijn. Wat gebeurt er met elk aantal wanneer de inventaris twintig keer zo lang wordt? Hoe zou je die groei met steeds nieuwe metingen kunnen onderscheiden van een eenmalige vaste startkost?
:::

Voor $n\ge1$ stopt een lineaire zoekopdracht in het slechtste geval na $n$ bekeken elementen. Zelfs met de stopregel bij de eerste grotere waarde bestaat dat geval: zoek naar het laatste element of naar een waarde boven alle elementen. Bij binair zoeken vallen na een mislukte inspectie alle kandidaten aan de andere zijde van het midden weg én valt het midden weg. Bij $m$ kandidaten houdt het algoritme er hoogstens $\lfloor m/2\rfloor$ over.

:::example Van 1.024 waarden naar een beslisgrens
Begin met 1.024 kandidaten en een gesorteerde, direct toegankelijke lijst. In het uiterste geval zijn er na de eerste inspectie nog 512 kandidaten. Na tien inspecties blijft er hoogstens één over. Eén laatste inspectie beslist over die kandidaat. Het maximum is dus 11 bekeken waarden. De lineaire scan kan 1.024 waarden moeten bekijken. De verhouding van de maxima is ongeveer 93. Dat is een verhouding van aantallen. De verstreken tijd hangt ook af van het werk rond iedere inspectie.
:::

Voor precies $n$ elementen met $n\ge1$ kan de grootste overblijvende kant telkens worden gekozen. Een zoekdoel gelijk aan het laatste element volgt bij het naar beneden afgeronde midden steeds de rechterkant. Daaruit krijg je als maximum $1+\lfloor\log_2 n\rfloor$ inspecties. De logaritme telt hoeveel keer je door twee kunt delen totdat de macht van twee die past slechts 1 is. Voor $n=0$ is het maximum 0 en gebruik je de formule met de logaritme niet.

{{ exercises: 10-022, 10-023 }}

## Een bovengrens met een vaste factor

De groeivraag gaat over grote invoer. Twee processen kunnen aantallen $3n+10$ en $8n+200$ hebben. De tweede vraagt voor positieve $n$ meer handelingen, maar een verdubbeling van de lijst zorgt bij beide voor een toename die vrijwel een verdubbeling is zodra de vaste startkosten weinig gewicht hebben. We kunnen hun groei beide lineair begrenzen.

:::definition O-notatie
Schrijf $T(n)\in O(g(n))$ als er een vaste factor $c>0$ en een startgrootte $n_0$ bestaan waarvoor $T(n)\le c\,g(n)$ voor alle $n\ge n_0$. Je vermeldt daarbij welke hoeveelheid de functie $T$ telt. De letter O geeft een bovengrens voor de groei.
:::

Voor $T(n)=3n+10$ kun je $c=4$ kiezen vanaf $n=10$. Vanaf dat punt is de startkost van 10 hoogstens $n$. De bovengrens $4n$ geldt daarna ook voor elk nog groter getal. Zo laat je zien dat $T(n)\in O(n)$. Een grovere bovengrens $O(n^2)$ is hier eveneens geldig. Om een ontwerp te begrijpen is een scherpere passende grens meestal informatiever. De keuze van het slechtste geval staat los van de O-notatie. Je kunt eerst een maximumfunctie definiëren en daarna de groei ervan begrenzen. Je kunt ook eerst een andere kostfunctie vastleggen en daarop de notatie toepassen.

Bij logaritmen verandert een andere basis alleen een vaste vermenigvuldigingsfactor. Voor het exacte aantal halveringen blijft basis 2 van belang. Bij ordegroei schrijf je vaak $O(\log n)$, met de afspraak dat de basis een constante groter dan 1 is. Redeneren met orde geeft je geen universeel omslagpunt tussen twee ontwerpen. Daarvoor moet je de vaste factoren en startkosten in het relevante bereik kennen.

{{ exercises: 10-024, 10-025 }}

## Hoeveel vergelijkingen gaan er in een sortering?

Voor invoegsortering geeft de dalende invoer met verschillende sleutels $n(n-1)/2$ sleutelvergelijkingen. Als $n$ verdubbelt, wordt het aantal voor grote lijsten ongeveer vier keer zo groot. In een gunstig geval kan de reeks al geordend zijn en volstaat $n-1$. Als je de benodigde capaciteit voor een ongekende invoervolgorde plant, begrens je het maximum met $O(n^2)$.

Neem voor samenvoegsortering voorlopig $n=2^k$. Na $k$ splitsingen zijn er alleen losse waarden. In de omgekeerde richting zijn er dus $k$ lagen van samenvoegingen. De rijen in één laag omvatten samen $n$ elementen. Omdat iedere samenvoeging van $m$ elementen hoogstens $m-1$ vergelijkingen kost, kan een hele laag nooit meer dan $n$ sleutelvergelijkingen kosten. De bovengrens wordt $n\log_2 n$. Bij andere groottes blijft de boom van delen ongeveer even diep, met hoogstens $\lceil\log_2 n\rceil$ lagen. De bovengrens voor het aantal vergelijkingen behoort tot $O(n\log n)$.

{{ exercises: 10-026, 10-027 }}

## Van een berekening naar een uitvoerbaar plan

Soms groeit het aantal mogelijkheden sneller dan een voorraadlijst. Stel dat een ruimteplanner voor $n$ groepen alle combinaties van toestemming of afwijzing uitprobeert, met per kandidaat één modelmatige controle. Elke extra groep verdubbelt het aantal kandidaten. Bij 20 groepen zijn er $2^{20}=1\,048\,576$ mogelijkheden. Tien extra groepen maken de berekening 1.024 keer zo groot. Een apparaat dat tweemaal zoveel per seconde beoordeelt, wint in dit model slechts ruimte voor één extra groep.

Dat probleem betreft de gekozen procedure die werkelijk alle combinaties naloopt. Voor een concrete taak is de vraag welke structuur je kunt benutten. Als elk besluit onafhankelijk van de andere kan worden genomen en je opdracht alleen een individuele grens hanteert, kun je iedere groep eenmaal toetsen. Als ruimten worden gedeeld, kunnen beslissingen elkaar beïnvloeden. De beschrijving van de taak bepaalt of een eenvoudiger methode dezelfde garantie biedt. Een andere opdracht kan bijvoorbeeld om een bruikbare planning binnen een tijdgrens vragen in plaats van om een bewijs dat de planning optimaal is. Die keuze moet worden vastgelegd voordat je de resultaten vergelijkt.

{{ exercises: 10-028 }}
