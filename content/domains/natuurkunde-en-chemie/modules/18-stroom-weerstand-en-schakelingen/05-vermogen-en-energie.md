## Hoeveel energie per seconde?

In een simulatie zijn twee weerstanden elk op een eigen ideale bron aangesloten. In beide kringen loopt $25\ \text{mA}$. Over de ene weerstand staat $2\ \text{V}$ en over de andere $8\ \text{V}$. Per seconde passeert in beide gevallen evenveel lading. De energieoverdracht per coulomb is in de tweede kring viermaal zo groot. Daarmee is ook de energieoverdracht per seconde viermaal zo groot.

:::question Hetzelfde onderdeel in twee schema's
Twee ongelijke weerstanden staan eerst in serie en daarna parallel aan dezelfde ideale bron. In welke schakeling neemt de grootste weerstand een groter deel van het totale vermogen voor zijn rekening? Vertrek in elk geval vanuit de grootheid die bij beide weerstanden gelijk is.
:::

Het elektrisch vermogen $P$ is de snelheid van energieoverdracht. Voor vaste spanning en constante stroom volgt $P=UI$. Volt is joule per coulomb en ampère is coulomb per seconde. Hun product heeft dus de eenheid joule per seconde, oftewel watt. De richting waarin de energie gaat, kun je in een schakelschema volgen via de polariteit en de stroomrichting. Bij een passieve weerstand loopt de stroom het onderdeel in aan de kant met de hogere potentiaal. Het onderdeel ontvangt elektrisch vermogen en zet het in het ideale weerstandsmodel om in thermische energie. Bij een ideale bron die een weerstand voedt, verlaat de conventionele stroom de positieve klem. De bron levert vermogen aan haar omgeving.

:::example Eenheden die bij milliampère passen
Over een weerstand staat $4{,}0\ \text{V}$ en de stroom is $18\ \text{mA}$. Zet $I$ eerst om naar $0{,}018\ \text{A}$ en vermenigvuldig.

$$
P=(4{,}0\ \text{V})(0{,}018\ \text{A})
=0{,}072\ \text{W}
$$

Dat is $72\ \text{mW}$. Als korte controle kun je volt maal milliampère direct lezen als milliwatt. Voor $4{,}0\ \text{V}$ en $18\ \text{mA}$ vind je daarmee eveneens $72\ \text{mW}$.
:::

{{ exercises: 18-020, 18-021 }}

## Dezelfde weerstand onder andere voorwaarden

Voor een ohmse weerstand volgt uit $P=UI$ en $U=IR$ dat $P=I^2R$ en $P=U^2/R$. De twee vormen komen bij de juiste $U$ en $I$ altijd op hetzelfde getal uit. Ze leggen bij een vergelijking de nadruk op verschillende vaste omstandigheden. Bij gelijke stroom is het vermogen van de grotere weerstand hoger. Bij gelijke spanning voert de kleinere weerstand meer stroom en ontvangt die het grotere vermogen. Bij één gekozen weerstand en een verdubbeling van de spanning verviervoudigt het vermogen, voor zover de weerstand constant blijft.

:::example Dezelfde onderdelen, ander vermogen
Neem twee ideale weerstanden van $100\ \Omega$ en $300\ \Omega$ en een ideale bron van $6{,}0\ \text{V}$. In serie is de totale weerstand $400\ \Omega$. Door beide onderdelen loopt $0{,}015\ \text{A}$. De grotere weerstand krijgt bij deze stroom driemaal zoveel vermogen als de kleinere. Volgens $P=I^2R$ zijn de vermogens vóór afronding $22{,}5\ \text{mW}$ en $67{,}5\ \text{mW}$.

Parallel staat over elk onderdeel $6{,}0\ \text{V}$. De kleinere weerstand voert dan driemaal zoveel stroom en neemt driemaal zoveel vermogen op. Volgens $P=U^2/R$ zijn de vermogens $360\ \text{mW}$ en $120\ \text{mW}$. Controleer de sommen vanuit de bron. In serie levert die $(6{,}0\ \text{V})(15\ \text{mA})=90\ \text{mW}$. Parallel levert die $(6{,}0\ \text{V})(80\ \text{mA})=480\ \text{mW}$. Elke som komt overeen met de twee vermogens in die aansluiting.
:::

Bij een echte weerstand kan warmte naar de omringende lucht, de aansluitingen en een drager wegstromen. De temperatuur die uiteindelijk bereikt wordt, hangt daarvan af en van het vermogen. Het vermogen alleen vertelt hoeveel energie per seconde in het onderdeel wordt omgezet. Om de uiteindelijke temperatuur te voorspellen, heb je ook een model voor warmteafvoer nodig.

{{ exercises: 18-022, 18-023 }}

## Van vermogen naar verbruikte energie

Een component die constant vermogen opneemt, ontvangt in tijd $\Delta t$ een hoeveelheid energie $E=P\Delta t$. Voor vermogen in watt en tijd in seconden krijg je energie in joule. Kies je vermogen in watt en tijd in uren, dan krijg je wattuur. Beide eenheden drukken dezelfde grootheid uit. Omdat één uur $3\,600\ \text{s}$ duurt, is één wattuur gelijk aan $3\,600\ \text{J}$. De kilowattuur op een energiemeter is $3{,}6\ \text{MJ}$. In kleine schakelingen is milliwattuur soms een handiger vermenigvuldigingseenheid. Eén milliwattuur is $3{,}6\ \text{J}$.

:::example Een korte simulatie en een lange simulatie
Een gesimuleerd onderdeel neemt $30\ \text{mW}$ op. Hoeveel energie ontvangt het in vier minuten? Schrijf $P=0{,}030\ \text{W}$ en $\Delta t=240\ \text{s}$. Met $E=P\Delta t$ volgt $E=7{,}2\ \text{J}$. Als de simulatie acht minuten met hetzelfde vermogen draait, is de energie $14{,}4\ \text{J}$. Het vermogen blijft $30\ \text{mW}$. De verdubbeling van de looptijd maakt de totale energieoverdracht tweemaal zo groot.
:::

{{ exercise: 18-024 }}

## De klemspanning van een belaste bron

Een echte bron kan bij grotere geleverde stroom een lagere klemspanning hebben. Een eerste model gebruikt een ideale bron van spanning $\mathcal{E}$ in serie met een kleine inwendige weerstand $r$. De klemspanning bij geleverde stroom $I$ is dan $U_\text{k}=\mathcal{E}-Ir$. Bij nul stroom lees je in het model $\mathcal{E}$ af. Bij positieve stroom wordt $Ir$ een spanningsval binnen de bron. Het opgenomen vermogen van de belasting is $U_\text{k}I$ en het thermisch vermogen binnen de bron is $I^2r$.

Een simulatie van een bron met $6{,}0\ \text{V}$ onbelaste spanning en $10\ \Omega$ inwendige weerstand laat bij $50\ \text{mA}$ een interne spanningsval van $0{,}50\ \text{V}$ zien. Voor de belasting blijft $5{,}5\ \text{V}$ over. Dat werkpunt beschrijft de bron en belasting samen. Uit één belaste klemspanning kun je $\mathcal{E}$ en $r$ niet allebei afzonderlijk bepalen. Voeg een meting bij nul stroom toe, of vergelijk meerdere belastingen binnen het bereik waar de lineaire benadering bruikbaar is.

{{ exercise: 18-025 }}
