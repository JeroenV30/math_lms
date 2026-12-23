:::question De drempel van een helling
Een blok ligt op een plank. Til één uiteinde langzaam op. Het blok blijft eerst liggen, bereikt een grens en begint dan te glijden. Welke kracht langs de plank verandert al terwijl het blok nog stil ligt? Welke waarneming zou je gebruiken om de maximale statische wrijving van dit materiaalpaar te schatten?
:::

## Statische wrijving past zich aan

Duw een doos op een horizontale vloer steeds iets harder. Zolang de doos in rust blijft, is de resulterende horizontale kracht nul. De vloer levert een even grote tegenkracht. Bij een grotere duw is dus ook de statische wrijving groter. Met $f_\mathrm{s}$ als grootte van de statische wrijving en $N$ als grootte van de normaalkracht schrijft het eenvoudige droge-wrijvingsmodel

$$
0\leq f_\mathrm{s}\leq \mu_\mathrm{s}N.
$$

De dimensieloze coëfficiënt $\mu_\mathrm{s}$ hangt in dit model af van de oppervlakken en hun toestand. Alleen bij de grens aan het glijden geldt $f_\mathrm{s}=\mu_\mathrm{s}N$. Je berekent eerst de wrijving die nodig is om geen relatieve beweging te hebben. Vervolgens vergelijk je die benodigde waarde met de beschikbare maximale waarde. Zonder duw of andere tangentiële invloed kan de benodigde wrijving nul zijn.

:::example Een kist die nog blijft staan
Een kist van $10{,}0\ \text{kg}$ staat op een horizontale vloer. Neem $g=9{,}81\ \text{m/s}^2$ en $\mu_\mathrm{s}=0{,}30$. De verticale balans geeft $N=(10{,}0\ \text{kg})(9{,}81\ \text{m/s}^2)=98{,}1\ \mathrm{N}$. De grens is $0{,}30(98{,}1\ \mathrm{N})\approx29\ \mathrm{N}$. Bij een horizontale duw van $20\ \mathrm{N}$ kan de vloer $20\ \mathrm{N}$ terug leveren. Die waarde ligt onder de grens. De kist kan dus in rust blijven met een krachtensom van $0\ \mathrm{N}$.
:::

{{ exercises: 04-019, 04-020 }}

## Glijden en de richting van wrijving

Wanneer dezelfde oppervlakken over elkaar schuiven, teken je een glijwrijvingskracht langs het contactvlak, tegengesteld aan de relatieve snelheid op die plek. Voor een doos die over een vaste vloer schuift is dat tegengesteld aan haar snelheid ten opzichte van de vloer. Als een transportband onder een traag bewegend pakket naar voren draait, kan de band het pakket juist vooruit versnellen. Het contact bepaalt de richting van wrijving.

Met $\mu_\mathrm{k}$ als coëfficiënt voor glijden is de grootte in het eenvoudige model $f_\mathrm{k}=\mu_\mathrm{k}N$. Het is een empirische benadering. Vergelijkingen tussen materialen hangen af van onder meer vocht, vuil, slijtage en de toestand van de contactvlakken. Bij metingen die sterk verschillen met snelheid of druk heeft één vaste coëfficiënt maar beperkte voorspellende waarde. Een doos met wielen vraagt bovendien om een model voor rollen en lagers. Een gemeten remkracht kan wel in de krachtensom worden opgenomen.

:::example Dezelfde kist terwijl ze schuift
Neem opnieuw een massa van $10{,}0\ \text{kg}$ op een horizontale vloer, ditmaal met $\mu_\mathrm{k}=0{,}20$ en een duw van $32\ \mathrm{N}$ in de richting waarin de kist al glijdt. De glijwrijving is $0{,}20(98{,}1\ \mathrm{N})=19{,}62\ \mathrm{N}$. In de glijrichting is $F_x=32\ \mathrm{N}-19{,}62\ \mathrm{N}=12{,}38\ \mathrm{N}$ vóór afronding. Delen door $10{,}0\ \text{kg}$ geeft afgerond ongeveer $1{,}2\ \text{m/s}^2$. De versnelling ligt onder de $3{,}2\ \text{m/s}^2$ die je zonder glijwrijving zou verwachten.
:::

{{ exercises: 04-021, 04-022 }}

## Assen langs en loodrecht op het vlak

Kies bij een vlakke helling de $x$-as langs het vlak omlaag en de $y$-as loodrecht van het vlak af. Het blok blijft aan het vlak, zodat de versnelling langs $y$ nul is. Teken $\vec F_\mathrm{z}$ verticaal omlaag. De hellingshoek $\theta$ is ook de hoek tussen de verticaal omlaag en de negatieve $y$-as. Uit de rechthoekige driehoek volgt dat de zwaartekracht langs de helling $mg\sin\theta$ bijdraagt, en loodrecht op de helling $-mg\cos\theta$. Je kunt de keuze controleren voor een horizontaal vlak. Dan is de component langs het vlak nul en de loodrechte component gelijk aan het volle $mg$ met een minteken.

![Helling met een blok, een zwaartekrachtpijl omlaag en een normaalpijl loodrecht van het oppervlak.](/images/natuurkunde-en-chemie/m04-helling.svg "Op een helling ligt de positieve x-richting langs het vlak omlaag. Het blok dreigt omlaag te schuiven en de wrijving wijst langs het vlak omhoog.")

Werken er loodrecht op het vlak alleen de zwaartekracht en steun, dan is $N=mg\cos\theta$. Bij statisch evenwicht is dus $mg\sin\theta\leq\mu_\mathrm{s}mg\cos\theta$. Voor een hoek tussen $0^\circ$ en $90^\circ$ en alleen deze krachten begint de overgang volgens het model rond $\tan\theta=\mu_\mathrm{s}$. De massa mag wegvallen doordat zowel de benodigde wrijving als de maximale wrijving in dit geval evenredig met $m$ is. Als je een extra kracht loodrecht op het vlak aanbrengt, moet je de afleiding opnieuw doen.

:::example Versnelling op een helling
Een blok glijdt omlaag over een helling van $30{,}0^\circ$ met $\mu_\mathrm{k}=0{,}25$. Gebruik $g=9{,}81\ \text{m/s}^2$. De versnelling is
$$
a_x=g(\sin\theta-\mu_\mathrm{k}\cos\theta)
=(9{,}81\ \text{m/s}^2)(0{,}500-0{,}25\cdot0{,}866)
\approx2{,}8\ \text{m/s}^2.
$$
Het positieve teken betekent een versnelling omlaag langs de helling. Het getal is kleiner dan de ongeveer $4{,}9\ \text{m/s}^2$ bij dezelfde hoek zonder wrijving. Een blok dat in dit model eerst omhoog glijdt, heeft tijdens dat glijden wrijving omlaag langs het vlak en daardoor een grotere neerwaartse versnelling.
:::

{{ exercises: 04-023, 04-024, 04-025 }}

## Wanneer de waarneming om een ander model vraagt

De eerste merkbare beweging op een plank gebruik je als benadering voor het overschrijden van de drempel. Een trilling tijdens het optillen kan de beweging voortijdig inzetten. Een hoekmeter heeft een beperkte resolutie en het blok kan op een andere plek van de plank makkelijker loskomen. Herhaal de proef op verschillende posities en noteer de spreiding. Als het blok dan telkens rond dezelfde hoek begint te glijden, heb je een schatting van $\mu_\mathrm{s}$ met een geldigheidsgebied voor die combinatie van oppervlakken.

De glijcoëfficiënt vraagt om een andere meting. Op een helling waar het blok al glijdt, kun je $\theta$ en $a_x$ bepalen en daarna uit de tweede wet de coëfficiënt afleiden. Je kunt ook naar een hoek zoeken waarbij een reeds glijdend blok ongeveer constant van snelheid blijft. In dat grensgeval geldt $a_x=0$ en volgt $\mu_\mathrm{k}\approx\tan\theta$. Leg bij de conclusie vast of je het begin van de beweging of juist het glijden hebt gemeten.
