## Absolute druk en overdruk

Een drukmeter aan een fietsband geeft vaak overdruk aan. Een losgekoppelde meter staat in de buitenlucht en wijst nul aan, ook al botsen er moleculen tegen zijn meetvlak. De nul ligt dan bij de plaatselijke buitenluchtdruk. Een meter voor absolute druk heeft vacuüm als nulpunt. Voor een gaswet moet je weten waar het nulpunt van de meting ligt.

:::question Twee waarden voor één band
Een bandmeter wijst een overdruk van $200\ \text{kPa}$ aan terwijl de buitenluchtdruk $100\ \text{kPa}$ is. Wat zou een absolute druksensor in die band aanwijzen? Welke waarde heb je nodig voor een voorspelling van de druk bij opwarming?
:::

Druk $p$ is de normale kracht per oppervlakte. Een kracht van $1\ \text{N}$ gelijk verdeeld over $1\ \text{m}^2$ geeft $1\ \text{Pa}$. Omdat binnen- en buitenlucht op verschillende kanten van een wand duwen, bepaalt het drukverschil de netto kracht door de lucht op die wand. De beweging van de binnenlucht zelf hangt samen met de absolute druk binnen.

:::example Van meterstand naar kracht
Een zuiger scheidt een gas van buitenlucht met $p_{\text{buiten}}=100\ \text{kPa}$. De absolute druk binnen is $p_{\text{binnen}}=125\ \text{kPa}$ en de doorsnede is $A=4{,}0\ \text{cm}^2$. Hoe groot is de resulterende kracht van de lucht op de zuiger?

De druk binnen levert meer kracht op dan de druk buiten. De netto kracht wijst naar buiten. Het verschil is $\Delta p=25\ \text{kPa}=2{,}5\times10^4\ \text{Pa}$ en $A=4{,}0\times10^{-4}\ \text{m}^2$. Dus

$$
F=(\Delta p)A=(2{,}5\times10^4\ \text{N/m}^2)(4{,}0\times10^{-4}\ \text{m}^2)=10\ \text{N}.
$$

De oppervlakte-eenheden vallen weg. Die kracht is van de orde van het gewicht van een kilogram en kan bij een kleine zuiger al duidelijk voelbaar zijn. Wrijving en het eigen gewicht van de zuiger zijn afzonderlijke bijdragen aan de totale kracht.
:::

{{ exercises: 08-001, 08-002 }}

## De toestandsvergelijking

Vul een stijve cilinder met lucht en sluit haar. Het volume $V$ volgt uit de binnenmaten, $p$ uit de sensor en $T$ uit een thermometer zodra de lucht voldoende tijd heeft gehad om met de wand in thermisch evenwicht te komen. Voor de hoeveelheid stof gebruiken we $n$, uitgedrukt in mol. Eén mol komt overeen met ongeveer $6{,}022\times10^{23}$ gespecificeerde deeltjes. Geef bij een gas dus aan of je bijvoorbeeld zuurstofmoleculen of heliumatomen telt. De massa per mol verschilt per stof.

Het idealegasmodel verbindt de vier gemeten of afgeleide grootheden:

$$
pV=nRT,\qquad R\approx8{,}314\ \text{J/(mol·K)}.
$$

De temperatuur $T$ in deze formule is absoluut. Voor een temperatuur van bijvoorbeeld $20{,}00\ ^\circ\text{C}$ geldt $T=293{,}15\ \text{K}$. Een temperatuurverschil heeft in kelvin en in graden Celsius dezelfde getalswaarde. Een temperatuurverhouding is iets anders. Twintig graden Celsius is op de absolute schaal veel minder dan twee keer zo warm als tien graden Celsius. Het getal nul op de Celsiusschaal ligt immers bij $273{,}15\ \text{K}$.

:::example Gas in een fles
Een afgesloten fles bevat droog gas met absolute druk $p=100\ \text{kPa}$, volume $V=2{,}00\ \text{L}$ en temperatuur $T=298\ \text{K}$. Hoeveel mol gas zit er volgens het model in?

Gebruik $p=1{,}00\times10^5\ \text{Pa}$ en $V=2{,}00\times10^{-3}\ \text{m}^3$. Beide factoren zijn in SI nodig als je $R$ in joule per mol per kelvin gebruikt:

$$
pV=(1{,}00\times10^5\ \text{Pa})(2{,}00\times10^{-3}\ \text{m}^3)=2{,}00\times10^2\ \text{J}.
$$

$$
n=\frac{pV}{RT}=\frac{2{,}00\times10^2\ \text{J}}{(8{,}314\ \text{J/(mol·K)})(298\ \text{K})}=0{,}0807\ \text{mol}.
$$

De joules en kelvins vallen weg en de resterende eenheid is mol. Als vuistregel neemt één mol bij kamertemperatuur en ongeveer $100\ \text{kPa}$ rond $25\ \text{L}$ in. Twee liter zou dan ongeveer een twaalfde mol bevatten, in overeenstemming met de berekening.
:::

{{ exercises: 08-003, 08-004 }}

## Eén vergelijking, verschillende experimenten

Wanneer er onderweg geen gas door de wand of de afsluiting gaat, blijft $n$ constant. Deel dan in zowel begin- als eindtoestand de gaswet door $T$. Je krijgt $p_1V_1/T_1=p_2V_2/T_2$. Welke verhouding je werkelijk meet, hangt af van wat de opstelling constant houdt. Bij langzaam comprimeren met warmte-uitwisseling op vaste temperatuur is $pV$ constant. Bij verwarming in een gesloten, stijve fles is $p/T$ constant. Bij een lichte, wrijvingsarme zuiger met constante belasting kan de druk bijna gelijk blijven. Dan is $V/T$ constant.

Bij vaste temperatuur is een grafiek van absolute druk tegen volume een dalende kromme. Verdubbelen van het volume halveert de druk. Zet je dezelfde druk uit tegen $1/V$, dan krijg je in het model een rechte lijn door de oorsprong. Meet je overdruk, dan verschuift de lijn bij een stabiele buitenluchtdruk verticaal.

:::example Dezelfde fles op een warmere plek
Een gesloten stijve fles heeft bij $17\ ^\circ\text{C}$ een absolute druk van $101{,}0\ \text{kPa}$. Na opwarming tot $47\ ^\circ\text{C}$ laat je het gas weer inwendig in evenwicht komen. Welke druk verwacht je? De vast gekozen hoeveelheid stof en het vaste volume laten $p_2=p_1 T_2/T_1$ toe.

$$
T_1=290{,}15\ \text{K},\qquad T_2=320{,}15\ \text{K}.
$$

$$
p_2=(101{,}0\ \text{kPa})\frac{320{,}15\ \text{K}}{290{,}15\ \text{K}}
\approx111{,}4\ \text{kPa}.
$$

De verhouding is dimensieloos, zodat de druk hier in kilopascal mocht blijven. Een stijging van ongeveer tien procent is aannemelijk: $30\ \text{K}$ is ongeveer een tiende van de uitgangstemperatuur in kelvin. De cijfers achter de komma in de omzetting voorkomen tussentijdse afronding. Ze geven de thermometer geen hogere meetresolutie.
:::

{{ exercises: 08-005, 08-006 }}

## Waar het model begint af te wijken

Het idealegasmodel werkt goed wanneer de afstand tussen deeltjes groot is ten opzichte van hun afmetingen en hun onderlinge aantrekking bij de onderzochte toestanden weinig invloed heeft. Bij hoge dichtheid is het beschikbare volume voor beweging merkbaar kleiner dan het vatvolume. Bij lagere temperaturen kunnen aantrekkingskrachten meer uitmaken, en bij condensatie verdwijnt bovendien een deel van de onderzochte stof uit de gasfase. Een geëxtrapoleerde lijn uit een druk-temperatuurgrafiek is dan geen betrouwbare voorspelling voor de werkelijke stof.

Een bruikbaar hulpmiddel voor vergelijking is de dimensieloze verhouding $Z=pV/(nRT)$. Voor een ideaal gas is $Z=1$. Stel dat een meting $Z=0{,}98$ oplevert met een onzekerheid van $0{,}04$. Dan valt één binnen het interval van de meting. Bij dezelfde waarde met onzekerheid $0{,}005$ is er reden om door te zoeken. Ook dan geeft één waarde de oorzaak nog niet prijs. Een nieuwe meting bij lagere dichtheid is te vergelijken met een ijkcontrole van de druksensor. Als het effect met de dichtheid verandert en de ijking stabiel blijkt, wordt een modeleffect aannemelijker.

{{ exercises: 08-007 }}
