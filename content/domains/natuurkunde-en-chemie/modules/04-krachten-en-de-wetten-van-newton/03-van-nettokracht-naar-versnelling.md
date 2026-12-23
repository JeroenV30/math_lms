:::question Dezelfde sensor, een zwaardere kar
Een lege kar en een beladen kar staan elk op een horizontale baan. Aan beide wordt volgens de sensor even hard getrokken. Onder welke voorwaarde mag je rechtstreeks uit de verhouding tussen de twee massa's voorspellen welke kar de grootste versnelling krijgt?
:::

## De tweede wet in het laboratorium

In de kinematica berekende je uit een verandering van snelheid een versnelling. De tweede wet geeft een verband tussen die versnelling en de resulterende uitwendige kracht. Voor een voorwerp of een gekozen systeem van constante massa geldt, bekeken vanuit een inertiaalstelsel,

$$
\sum \vec F_\text{uitwendig}=m\vec a.
$$

Hier is $\vec a$ de versnelling van het massamiddelpunt. Is de som van de krachten tweemaal zo groot en blijven massa en richting gelijk, dan wordt de versnelling tweemaal zo groot. Verandert alleen de massa en blijft de krachtensom gelijk, dan is de versnelling omgekeerd evenredig met die massa. Je kunt beide verbanden apart toetsen. Eerst laat je de massa vast en varieer je de resulterende kracht. In een tweede proef houd je de resulterende kracht gelijk en maak je de kar zwaarder.

Een horizontale trekkracht van $2\ \mathrm{N}$ geeft pas een krachtensom van $2\ \mathrm{N}$ als de overige horizontale krachten samen nul zijn. Wordt de val van de snelheid zonder trek bij een bepaalde belasting groter, dan moet je rekening houden met een grotere tegenkracht. De sensor aan het trektouw meet immers één wisselwerking. Zeker bij lichte karren kan enkele tienden van een newton verschil maken.

:::example Van gram en millinewton naar de SI
Een kar van $750\ \text{g}$ ondervindt horizontaal een nettokracht van $450\ \text{mN}$ naar rechts. De verticale krachtensom is nul. Je schrijft $m=0{,}750\ \text{kg}$ en $F_x=0{,}450\ \mathrm{N}$. Met rechts positief is $a_x=F_x/m=(0{,}450\ \mathrm{N})/(0{,}750\ \text{kg})=0{,}600\ \text{m/s}^2$. De eenheid klopt, want $\mathrm{N}/\text{kg}=\text{m/s}^2$. Een versnelling kleiner dan $1\ \text{m/s}^2$ is aannemelijk: de kracht is minder dan één newton per kilogram.
:::

{{ exercises: 04-007, 04-008 }}

## Massa, zwaartekracht en steun

De massa $m$ geeft aan hoeveel nettokracht nodig is om een gegeven versnelling te veroorzaken. De aarde trekt bij haar oppervlak een voorwerp aan met een zwaartekracht waarvan de grootte ongeveer $mg$ is. Hier is $g$ de plaatselijke valversnelling. Voor veel aardse opgaven gebruik je $g=9{,}81\ \text{m/s}^2$ of een uitdrukkelijk gegeven benadering. Als je in een vrije val de luchtweerstand verwaarloost, is $mg$ de grootte van de nettokracht. Delen door $m$ levert dan $g$ op, onafhankelijk van de gekozen massa. Een grotere massa gaat in dat geval samen met een proportioneel grotere kracht.

Op een weegschaal kun je dezelfde massa hebben tijdens een stilstand of tijdens een versnelling. De schaal reageert op de contactkracht, die verandert met de beweging. We noemen de zwaartekracht $\vec F_\mathrm{z}$ en de loodrechte steun op het voorwerp $\vec N$. In dit verband gebruiken we *schijnbaar gewicht* voor de grootte van de kracht die de schaal registreert. Een schaal die kilogrammen toont, deelt de gemeten kracht door een kalibratiewaarde voor $g$. Om een opgave over gewicht te begrijpen, kijk je welke kracht feitelijk wordt bedoeld en welke kant die op wijst.

:::example Een persoon op een liftweegschaal
Een persoon van $60{,}0\ \text{kg}$ beweegt met een lift omlaag terwijl de lift afremt. De versnelling is $0{,}50\ \text{m/s}^2$ omhoog. Neem omhoog positief en $g=9{,}81\ \text{m/s}^2$. Dan is $N-mg=ma_y$ en dus
$$
N=(60{,}0\ \text{kg})(9{,}81+0{,}50)\ \text{m/s}^2
=618{,}6\ \mathrm{N}\approx619\ \mathrm{N}.
$$
De steun is ongeveer $30\ \mathrm{N}$ groter dan bij stilstand. Daardoor is de krachtensom omhoog, precies de richting waarin de neerwaartse snelheid moet veranderen om kleiner te worden.
:::

{{ exercises: 04-009, 04-010 }}

## Eerst versnelling, dan snelheid

De richting van de nettokracht geeft de richting van de versnelling aan. Bij rechtlijnige beweging kan die kracht met de snelheid mee wijzen of ertegenin. Als het voorwerp naar rechts rijdt en de krachtensom naar links wijst, wordt de snelheid naar rechts kleiner. Blijft de kracht ook na het moment van stilstand van richting en grootte gelijk, dan zal het voorwerp vervolgens naar links versnellen. Het hangt van de opstelling af of die kracht na de stilstand inderdaad kan aanhouden. Wrijving door glijden kan bijvoorbeeld veranderen zodra het glijden ophoudt.

:::example De snelheid na een korte remfase
Een kar van $2{,}00\ \text{kg}$ gaat aanvankelijk met $1{,}50\ \text{m/s}$ naar rechts. Gedurende $0{,}40\ \text{s}$ werkt een constante nettokracht van $2{,}00\ \mathrm{N}$ naar links. Met rechts positief is $a_x=-2{,}00\ \mathrm{N}/(2{,}00\ \text{kg})=-1{,}00\ \text{m/s}^2$. De snelheidsverandering is $(-1{,}00\ \text{m/s}^2)(0{,}40\ \text{s})=-0{,}40\ \text{m/s}$. De eindsnelheid is $1{,}10\ \text{m/s}$ naar rechts. Zo'n remkracht zou pas na $1{,}50\ \text{s}$ stilstand veroorzaken als zij zo lang onveranderd blijft. Dat geeft een onafhankelijke controle op de rijrichting aan het einde van de korte fase.
:::

{{ exercises: 04-011, 04-012 }}

## Een eenvoudige grafische toets

Met een reeks metingen van kracht en versnelling kun je de tweede wet toetsen via een grafiek. Zet je de nettokracht langs de verticale as en de versnelling langs de horizontale as, dan heeft de helling de eenheid $\mathrm{N}/(\text{m/s}^2)=\text{kg}$. De helling is de dynamische schatting van de massa. Vergelijk die met een onafhankelijke massabepaling. Zet je juist de kracht op de horizontale as, dan is de verwachte helling $1/m$. De getalwaarde van een helling krijgt betekenis via de grootheden en eenheden langs beide assen.

Als je de trekkracht gebruikt in plaats van de nettokracht, kan de grafiek bij nul versnelling een trekkracht groter dan nul geven. Er is dan mogelijk een tegenkracht nodig om een constante snelheid te handhaven. Een nulpuntfout van de krachtsensor kan een vergelijkbaar effect hebben. Een onafhankelijke nulmeting van die sensor en een proef waarbij de kar bij losgelaten touw uitrolt, helpen om die twee verklaringen te onderscheiden.
