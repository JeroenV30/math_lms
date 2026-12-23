## Waarom een baan een val is

Teken een bolvormige aarde met een punt net boven het oppervlak. Lanceer in gedachten vanaf dat punt een voorwerp horizontaal en laat luchtweerstand buiten het model. Zonder zwaartekracht zou het voorwerp langs de raaklijn bewegen. Door zwaartekracht buigt het naar de aarde. Het oppervlak buigt vanuit diezelfde raaklijn eveneens naar beneden. Bij voldoende kleine horizontale snelheid raakt het voorwerp de aarde. Bij precies de juiste horizontale snelheid en een verwaarloosbare lanceringstijd wijkt het traject even snel van de raaklijn af als een cirkel op de gekozen hoogte. Het voorwerp blijft dan op dezelfde afstand van het aardcentrum.

:::question
Stel dat de zwaartekracht op baanhoogte precies verdwijnt zodra je een raketmotor uitzet. Welke baan zou een satelliet dan volgen? Welk onderdeel van het beeld verandert als de zwaartekracht blijft werken?
:::

De snelheid en de hoogte moeten op één bepaald moment bij elkaar passen om hier een cirkel van te maken. Het voorwerp mag op dat moment ook geen snelheid naar binnen of naar buiten hebben. Als de beginvoorwaarden afwijken kan een gebonden baan een ellips worden, voor zover ze door geen oppervlak wordt onderbroken. In een echte satellietbaan kunnen daarnaast onder meer geringe luchtweerstand, afwijkingen van bolsymmetrie en aantrekking door andere hemellichamen meetbaar zijn. Het cirkelmodel doet doelbewust uitspraken voor het eenvoudigste geval.

## Baansnelheid en omlooptijd

Neem een bolsymmetrische aarde met massa $M$, straal $R$ en een satelliet op hoogte $h$. De baanstraal is $r=R+h$. Alleen zwaartekracht levert in het model de radiale resultante. Deel de gelijkheid tussen gravitatiekracht en vereiste radiale kracht door de satellietmassa $m$.

$$
\frac{GMm}{r^2}=m\frac{v^2}{r}
\quad\Longrightarrow\quad
v=\sqrt{\frac{GM}{r}}.
$$

De satellietmassa valt weg. De aarde trekt harder aan een zwaardere satelliet, maar er is naar verhouding ook meer kracht nodig om zijn snelheidsvector op dezelfde wijze te veranderen. Dit geldt wanneer de beweging van de aarde door de satelliet verwaarloosbaar is. Gebruik vervolgens $T=2\pi r/v$.

$$
T=2\pi\sqrt{\frac{r^3}{GM}},
\qquad
\frac{T^2}{r^3}=\frac{4\pi^2}{GM}.
$$

De kortere cirkelbaan heeft een hogere baansnelheid en een kortere omtrek. Dat maakt haar omlooptijd kleiner. Het omgekeerde geldt voor een grotere baan. De verhouding tussen omlooptijd en baanstraal kun je dus al controleren voordat je getallen invult.

:::example Op vierhonderd kilometer hoogte
Kies $R=6\,370\ \mathrm{km}$ en $GM=3{,}986\times10^{14}\ \mathrm{m^3/s^2}$ voor een aards rekenmodel. Op $h=400\ \mathrm{km}$ is $r=(6\,370+400)\ \mathrm{km}=6{,}770\times10^6\ \mathrm{m}$. De snelheid is

$$
v=\sqrt{\frac{3{,}986\times10^{14}\ \mathrm{m^3/s^2}}{6{,}770\times10^6\ \mathrm{m}}}
=7{,}67\times10^3\ \mathrm{m/s}.
$$

De wortel trekt $\mathrm{m^2/s^2}$ terug tot $\mathrm{m/s}$. De omlooptijd is $2\pi(6{,}770\times10^6\ \mathrm{m})/(7{,}673\ldots\times10^3\ \mathrm{m/s})=5{,}54\times10^3\ \mathrm{s}$, dus ongeveer $92{,}4\ \mathrm{min}$. De voorspelde valversnelling op dezelfde hoogte is $8{,}70\ \mathrm{m/s^2}$. De grootte blijft van dezelfde orde als aan het oppervlak. De satelliet en zijn inhoud veranderen samen van richting. Een losgelaten voorwerp in de satelliet blijft aan het begin bijna op dezelfde plek omdat het vrijwel dezelfde beginbeweging en valversnelling heeft.
:::

{{ exercises: 05-022, 05-023, 05-024 }}

## Met een klok een straal schatten

De omlooptijd is een toegankelijke grootheid als je positiebepalingen op meerdere tijdstippen hebt. Je kunt het cirkelmodel omkeren en er de benodigde straal mee schatten. In het voorbeeld van een geostationaire satelliet moet de omlooptijd gelijk zijn aan de draaiing van de aarde ten opzichte van de verre sterren. Daarvoor is een sterrendag van ongeveer $86\,164\ \mathrm{s}$ een praktische benadering. De baan moet bovendien cirkelvormig zijn, boven de evenaar liggen en in dezelfde zin lopen als de aardrotatie. Pas die combinatie houdt de satelliet boven dezelfde plaats op de evenaar. Een schuine baan kan wel dezelfde omlooptijd hebben, terwijl de richting vanaf een grondantenne over de dag verandert.

:::example Een omlooptijd van een sterrendag
Met dezelfde waarde van $GM$ geeft $r^3=GM T^2/(4\pi^2)$

$$
r^3=\frac{(3{,}986\times10^{14}\ \mathrm{m^3/s^2})(86\,164\ \mathrm{s})^2}{4\pi^2}
\approx7{,}496\times10^{22}\ \mathrm{m^3}.
$$

De derdemachtswortel is ongeveer $4{,}216\times10^7\ \mathrm{m}$. Voor de hoogte trek je de aardstraal af. In dit model is dat circa $35\,800\ \mathrm{km}$. De aarde heeft een omtrek van ongeveer $40\,000\ \mathrm{km}$. Een baan met een straal van circa $42\,200\ \mathrm{km}$ heeft een omtrek van ruim $260\,000\ \mathrm{km}$. Met een snelheid van ongeveer $3{,}1\ \mathrm{km/s}$ vraagt zo'n afstand ongeveer een dag.
:::

{{ exercises: 05-025, 05-026 }}

## Waar de cirkel ophoudt

Voor een ellips is $r$ tijdens één omloop veranderlijk. De snelheidsvector is nog altijd raaklijnig aan de baan. De richting naar het aantrekkende lichaam staat echter alleen in de twee uiterste punten loodrecht op die raaklijn. Tijdens een deel van de baan heeft de zwaartekracht dus een component die de snelheidsgrootte doet toenemen, en tijdens een ander deel doet zij die afnemen. De cirkelformule voor $v$ geldt op een gegeven afstand alleen wanneer de baan daar een cirkel om die bron is. Een omlooptijd kun je voor een ideale ellips wel aan één lengtemaat koppelen. Dan gebruik je de halve lange as $a$, de helft van de langste middellijn van de ellips, in de plaats van $r$ in de derde wet van Kepler. Voor een cirkel vallen die lengtematen samen.

{{ exercises: 05-027 }}
