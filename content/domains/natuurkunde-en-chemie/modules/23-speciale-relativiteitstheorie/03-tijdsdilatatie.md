## Twee spiegels als klok

Zet twee spiegels boven elkaar in een wagon. Een lichtpuls vertrekt bij de onderste spiegel en komt daar na een weerkaatsing aan de bovenste spiegel weer terug. Eén volledige retourreis is één tik. Neem aan dat beide spiegels vastzitten en dat tussen hen vacuüm heerst. In het wagonstelsel liggen vertrek en terugkeer op dezelfde plaats. Een klok bij de onderste spiegel kan beide gebeurtenissen registreren. De tijd op die ene klok is de **eigentijd** $\Delta\tau$ tussen vertrek en terugkeer langs de wereldlijn van de onderste spiegel.

:::question Een schuine lichtweg
De wagon schuift met constante snelheid naar rechts. Teken het vertrek, de weerkaatsing en de terugkeer zoals de baanploeg die plaatst. Hoe verandert het traject van de puls in haar meetnet? Als de puls daar dezelfde snelheid heeft, welke tijd is dan groter?
:::

![De wagonploeg tekent een verticale lichtweg en de baanploeg ziet een opgaande en neergaande schuine lichtweg met dezelfde spiegelafstand.](/images/natuurkunde-en-chemie/m23-lichtklok.svg "De baanploeg gebruikt voor één tik een langere lichtweg. Vertrek en terugkeer zijn dezelfde gebeurtenissen in beide tekeningen.")

De spiegelafstand $h$ staat loodrecht op de snelheid. Ze is in beide stelsels gelijk. In de wagon is de lichtweg dus $2h$ en is $\Delta\tau=2h/c$. Volgens de baanploeg verplaatst de wagon zich gedurende het eerste halve rondje over $v\Delta t/2$. In datzelfde tijdsinterval legt de puls de schuine afstand $c\Delta t/2$ af. Bij terugkeer is de onderste spiegel opnieuw opgeschoven. Voor de twee helften gelden gelijke driehoeken. Pythagoras op één helft geeft

$$
\left(\frac{c\Delta t}{2}\right)^2
= h^2+\left(\frac{v\Delta t}{2}\right)^2.
$$

Alle termen hebben de dimensie lengte in het kwadraat. Schuif de term met $v$ naar links, vermenigvuldig met vier en gebruik $2h=c\Delta\tau$. Dan volgt $(c^2-v^2)\Delta t^2=c^2\Delta\tau^2$. Neem de positieve wortel voor het tijdsverschil tussen vertrek en terugkeer. De verhouding van de tijden heet de **lorentzfactor** $\gamma$.

$$
\beta=\frac{v}{c},
\qquad
\gamma=\frac{1}{\sqrt{1-\beta^2}},
\qquad
\Delta t=\gamma\Delta\tau.
$$

$\beta$ en $\gamma$ zijn dimensieloos. Voor een voorwerp in rust ten opzichte van het meetnet geeft $v=0$ de factor één. Alle snelheden tussen nul en $c$ geven een factor groter dan één. Het teken van een snelheid langs de baan heeft door het kwadraat geen invloed op de grootte van de tijdsdilatatie.

In de simulatie duurt één tik in de wagon 2 ns. Het lab is het stelsel van de baanploeg. De stippellijn toont het hele lichtpad. Zet de schuif voor de tik op 100%. Voorspel de labtijd bij $0{,}60c$ en bij $0{,}80c$ en controleer je voorspelling. Welke afstand in de tekening blijft gelijk?

{{ widget: light-clock }}

{{ exercises: 23-010, 23-011 }}

## Van kloktik naar reistijd

:::example Een impuls tussen spiegels op 90 centimeter
Neem $h=0{,}900\ \text{m}$ en $v=0{,}600c$. Met $c\approx 0{,}300\ \text{m/ns}$ kost de retourreis in de wagon $1{,}80\ \text{m}/(0{,}300\ \text{m/ns})=6{,}00\ \text{ns}$. Bij $\beta=0{,}600$ is $\sqrt{1-\beta^2}=0{,}800$, dus $\gamma=1{,}250$. De baanploeg meet $1{,}250\times 6{,}00\ \text{ns}=7{,}50\ \text{ns}$ tussen vertrek en terugkeer.

Controleer de driehoek rechtstreeks. In $3{,}75\ \text{ns}$ beweegt de bovenste spiegel $0{,}180\ \text{m/ns}\times 3{,}75\ \text{ns}=0{,}675\ \text{m}$ mee. Pythagoras geeft met $h=0{,}900\ \text{m}$ een diagonale lengte van $1{,}125\ \text{m}$. Gedeeld door $3{,}75\ \text{ns}$ is dat $0{,}300\ \text{m/ns}$. De twee meetploegen vinden dus een andere duur voor de tik en dezelfde snelheid voor het licht.
:::

In het baanstelsel maakt de meetploeg gebruik van gesynchroniseerde klokken langs de baan. Vertrek en terugkeer vallen daar op verschillende plaatsen. Ze kan een videoregistratie gebruiken als uit de beelden de lichtlooptijd naar de camera wordt gereconstrueerd. Bij een camera die op één locatie blijft zijn tijdstempels in het beeld in het algemeen tijdstempels van ontvangst. Met een naderende lichtklok kunnen pulsjes sneller binnenkomen doordat het tweede pulsje minder afstand aflegt. Deze verschuiving in de aankomstfrequentie hoort bij het dopplereffect. Tijdsdilatatie vergelijkt de tijd tussen uitzendingen zoals gemeten in twee stelsels.

{{ exercises: 23-012, 23-013 }}

## Welke klok draagt de eigentijd?

Stel dat A de klok in de wagon volgt en B de roosterklokken op de baan leest. A brengt beide tikken op dezelfde positie onder. B koppelt aan elke tik een andere positie en geeft de verstreken tijd met twee roosterklokken. De eigentijd hoort in deze situatie bij A. Wissel je van meetvraag, dan wisselt ook de rol. Kies twee tikken op één vaste klok van de baan. Dan draagt die klok de eigentijd en zijn het de wagonklokken die bij twee verschillende plaatsen moeten aflezen. De twee tijdsdilatatievergelijkingen gaan over verschillende paren gebeurtenissen. Voor één gekozen paar is eerst de vraag langs welke klokbaan het paar lokaal geregistreerd kan worden.

:::example Vertrek en terugkeer naar dezelfde klok
Een denkbeeldige reiziger gaat vanuit een station vier jaar lang met snelheid $0{,}800c$ volgens de stationsklokken. Na een korte omkeerperiode reist die vier stationsjaren met dezelfde snelheid terug. In het model mogen we de duur van het omkeren verwaarlozen. De reiziger heeft per rechte etappe $\gamma=1/0{,}600=1{,}667$. De reizigersklok telt per etappe ongeveer $4{,}00\ \text{jaar}/1{,}667=2{,}40\ \text{jaar}$. Bij hereniging is de reiziger $4{,}80\ \text{jaar}$ ouder geworden en het station $8{,}00\ \text{jaar}$.

Je kunt vertrek en hereniging ter plaatse vergelijken. Verdeel het traject in rechte stukken om de tijden van de reiziger te berekenen. Tijdens het omkeren gebruikt die reiziger een ander meebewegend inertiaalstelsel voor de terugweg dan voor de heenweg. Daardoor geldt de formule voor een stelsel met één constante snelheid niet over de hele reis tegelijk. Het resultaat beschrijft het verschil tussen twee routes door de ruimtetijd.
:::

{{ exercises: 23-014, 23-015 }}

## Waarom het in het dagelijks leven klein blijft

Voor $|v|\ll c$ kun je $\gamma$ benaderen met $1+\beta^2/2$. De extra tijd per eenheid eigentijd is dus ongeveer $\beta^2/2$. Met $v=300\ \text{m/s}$ is $\beta$ ongeveer $10^{-6}$ en is het verschil per seconde ongeveer $5\times10^{-13}\ \text{s}$. Een uur bij die snelheid geeft ongeveer $1{,}8\ \text{ns}$ verschil als alleen het snelheidseffect meetelt. Als een stopwatch tienden van seconden laat zien is de voorspelling van het relativistische model waarneembaar noch relevant voor de uitkomst van je meting. Met zeer precieze klokken of veel grotere snelheden wordt dat verschil wel meetbaar.
