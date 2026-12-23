## De onderzoeksvraag en de opstelling

Kan één constante remkracht de metingen aan een kar op een bijna horizontale baan verklaren? Plaats een bewegingssensor aan het begin van de baan en gebruik een krachtsensor in het horizontale trektouw. Meet de massa van alles wat samen met de kar versnelt. Bouw zo op dat je het touw zo goed mogelijk evenwijdig aan de baan kunt houden. Analyseer alleen het tijdvak waarin de kar vrij rijdt, zonder een eindstop te raken. De massameting voor de voorbeeldreeks geeft $m=(0{,}500\pm0{,}005)\ \text{kg}$.

Je kiest rechts langs de baan als positief. Laat de kar in elke meetreeks naar rechts bewegen, zodat een remmende werking van de baan een negatieve component heeft. De krachtensensor geeft de positieve trekkracht $T$. Een fit van de snelheidsmetingen tegen de tijd geeft $a_x$. Als de snelheid-tijdgrafiek zichtbaar kromt, kan de helling tussen de meetmomenten veranderen. In dat geval beschrijft één fit hooguit de gemiddelde versnelling in het gekozen interval. Als je de gemiddelde kracht in een ander tijdvak neemt, vergelijk je mogelijk twee verschillende fasen van de beweging.

## De gegevens en twee concurrerende voorspellingen

De onderstaande voorbeeldmetingen zijn gesimuleerd en bedoeld om het model te toetsen. Voor elke trekkracht geldt een onzekerheidsmarge van $0{,}02\ \mathrm{N}$ en voor elke versnelling $0{,}04\ \text{m/s}^2$. Gebruik de marges als grenzen voor deze analyse.

| Rit | Trekkracht $T$ in $\mathrm{N}$ | Versnelling $a_x$ in $\text{m/s}^2$ |
| --- | ---: | ---: |
| A | 0,40 | 0,60 |
| B | 0,70 | 1,20 |
| C | 1,00 | 1,78 |

Model 1 neemt aan dat de trekkracht de enige relevante horizontale kracht is. Dan verwacht je $T=ma_x$. Model 2 gebruikt een constante tegenkracht met grootte $R$ zolang de kar naar rechts beweegt. Daarin geldt $T=ma_x+R$. Een grafiek van $T$ als functie van $a_x$ kan in beide modellen recht zijn. Het tweede model laat bij $a_x=0$ een positieve trekkracht toe. Een positieve afwijking vanaf de oorsprong kan in de opstelling ook komen door een iets oplopende baan of door een nulpuntverschuiving van de krachtsensor.

:::example Een onzekerheidsinterval voor rit A
Rit A geeft een nettokracht van $(0{,}500\ \text{kg})(0{,}60\ \text{m/s}^2)=0{,}300\ \mathrm{N}$. Voor het kleinste en grootste product neem je de uiteinden van de twee positieve meetintervallen. Zo krijg je $(0{,}495\ \text{kg})(0{,}56\ \text{m/s}^2)=0{,}2772\ \mathrm{N}$ en $(0{,}505\ \text{kg})(0{,}64\ \text{m/s}^2)=0{,}3232\ \mathrm{N}$. De trekkracht ligt tussen $0{,}38\ \mathrm{N}$ en $0{,}42\ \mathrm{N}$. Beide intervallen blijven uit elkaar. Model 1 komt dus voor deze rit niet overeen met de gegevens binnen de opgegeven marges.
:::

{{ exercises: 04-028, 04-029 }}

## Past één tegenkracht bij de drie ritten?

Gebruik voor model 2 per rit de uitkomst $R=T-ma_x$. Voor A is de centrale waarde $0{,}40\ \mathrm{N}-0{,}300\ \mathrm{N}=0{,}10\ \mathrm{N}$. De kleinste geschatte tegenkracht combineert de kleinste trekkracht met de grootste geschatte nettokracht. De grootste geschatte tegenkracht combineert de grootste trekkracht met de kleinste geschatte nettokracht. Voor A levert dat $0{,}0568\ \mathrm{N}$ tot $0{,}1428\ \mathrm{N}$, of ongeveer $0{,}06\ \mathrm{N}$ tot $0{,}14\ \mathrm{N}$.

:::example Controle over alle snelheidsmetingen
Voor B en C zijn de centrale schattingen van $R$ achtereenvolgens $0{,}70\ \mathrm{N}-0{,}600\ \mathrm{N}=0{,}10\ \mathrm{N}$ en $1{,}00\ \mathrm{N}-0{,}890\ \mathrm{N}=0{,}11\ \mathrm{N}$. Voor een strenge controle pak je eenzelfde massa van $0{,}500\ \text{kg}$ en één waarde $R=0{,}10\ \mathrm{N}$. Met de centrale waarden van $T$ voorspel je dan voor A, B en C respectievelijk $0{,}60\ \text{m/s}^2$, $1{,}20\ \text{m/s}^2$ en $1{,}80\ \text{m/s}^2$. Deze uitkomsten vallen alle binnen de opgegeven marges voor de versnellingen. Daarmee heb je een concrete combinatie van de gemeenschappelijke modelparameters die de hele reeks tegelijk kan beschrijven.
:::

Die overeenstemming zegt iets over de proef in dit versnellings- en snelheidsgebied. Zij zegt weinig over de wrijving als de kar bijna stilstaat of als de belasting sterk toeneemt. Bovendien komen zowel een gerichte component van de zwaartekracht als contactverliezen in dezelfde horizontale vergelijking terecht. Bij deze enkele bewegingsrichting vangen we zulke bijdragen samen in $R$ op.

{{ exercises: 04-030, 04-031 }}

## Een vervolgmeting met los touw

Geef de kar een duw en analyseer het deel van de snelheidsregistratie nadat je de kar hebt losgelaten. Zolang de kar naar rechts rolt, geeft model 2 bij $T=0\ \mathrm{N}$ een voorspelling $a_x=-R/m$. Met $R=0{,}10\ \mathrm{N}$ en $m=0{,}500\ \text{kg}$ komt de schatting uit op $-0{,}20\ \text{m/s}^2$. Een gesimuleerde controlemeting van $(-0{,}19\pm0{,}03)\ \text{m/s}^2$ past bij die voorspelling. Beschrijf in je conclusie het tijdvenster waarover je het gemiddelde bepaalde en de schaal van het verschil. Hier is het verschil $0{,}01\ \text{m/s}^2$, kleiner dan de opgegeven marge van de controlemeting.

:::challenge Splits de effecten van baanhelling en rolweerstand
Ontwerp twee uitrolmetingen op dezelfde baan, één in elke richting. Geef aan hoe je de beginsnelheden in grootte vergelijkbaar maakt, welke positieve as je voor beide ritten handhaaft en hoe je in de analyse de versnellingen combineert. Leg uit welke waarneming op een vaste hellingscomponent zou wijzen. Beschrijf hoe je de herhaalbaarheid van het resultaat vaststelt en in welk snelheidsinterval je het model zou testen.
:::

{{ exercises: 04-032, 04-033 }}
