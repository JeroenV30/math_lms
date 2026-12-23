## Eerst de routes volgen

Een schema kan twee dicht bij elkaar getekende weerstanden bevatten die elektrisch ver uit elkaar liggen. Volg daarom de aansluitingen vanaf de bron. Een **knooppunt** is hier een verzameling aansluitpunten die rechtstreeks door ideale draden aan elkaar verbonden zijn. Al die punten hebben in het model dezelfde potentiaal. Bij een draadkruising geeft een stip in het schema aan dat de draden met elkaar verbonden zijn. Zonder stip moet je de kruising volgen als twee afzonderlijke draden, zoals twee wegen die op verschillende hoogten kruisen.

:::question Een vergelijking op dezelfde spanning
In een simulatie staan $120\ \Omega$ en $240\ \Omega$ parallel. Je kunt beide onderdelen vervangen door één weerstand die bij dezelfde bronspanning dezelfde totale stroom vraagt. Bedenk of die ene weerstand groter dan, gelijk aan of kleiner dan $120\ \Omega$ moet zijn. Welke route blijft open als je de tak met $240\ \Omega$ wegdenkt?
:::

![Twee schakelschema's met de weerstanden achter elkaar en op gescheiden takken](/images/natuurkunde-en-chemie/m18-serie-parallel.svg "In serie passeert de stroom beide onderdelen. Parallel delen de takken hun twee aansluitpunten.")

## Serie: stroom gelijk, spanning verdeeld

Twee onderdelen staan in serie als ze direct achter elkaar op een route staan en tussen hun gedeelde aansluitingen geen derde tak is aangesloten. Elke coulomb die het eerste onderdeel passeert, telt bij dezelfde stationaire takstroom ook mee in het tweede onderdeel. Het potentiaalverschil over het paar is de som van de spanningsvallen. De energie die per coulomb aan de seriecombinatie wordt geleverd, wordt verdeeld over twee onderdelen.

Schrijf $U_1=IR_1$ en $U_2=IR_2$. Door optellen krijg je $U_\text{t}=I(R_1+R_2)$. De **vervangingsweerstand** is de weerstand van één ideaal onderdeel dat aan de buitenste aansluitpunten hetzelfde verband tussen stroom en spanning geeft. Voor serie volgt $R_\text{v}=R_1+R_2$. Bij positieve weerstanden is dat groter dan elk afzonderlijk onderdeel. Een grotere weerstand krijgt bij gelijke stroom een groter deel van de spanning.

:::example Spanning verdelen
Zet in een model $150\ \Omega$ en $450\ \Omega$ in serie aan $9{,}0\ \text{V}$. De totale weerstand is $600\ \Omega$. De bronstroom bedraagt $9{,}0\ \text{V}/600\ \Omega=0{,}015\ \text{A}$ en loopt door beide weerstanden.

$$
U_1=(0{,}015\ \text{A})(150\ \Omega)=2{,}25\ \text{V}
$$

$$
U_2=(0{,}015\ \text{A})(450\ \Omega)=6{,}75\ \text{V}
$$

De spanning over de tweede weerstand is driemaal die over de eerste, net als de verhouding van de weerstanden. De ongeronde waarden tellen op tot $9{,}0\ \text{V}$. Op twee significante cijfers kun je de afzonderlijke spanningen als $2{,}3\ \text{V}$ en $6{,}8\ \text{V}$ melden. Gebruik bij de somcontrole de ongeronde waarden.
:::

{{ exercises: 18-008, 18-009, 18-010 }}

## Parallel: spanning gelijk, stroom verdeeld

Parallelle takken hebben aan elk van hun uiteinden hetzelfde knooppunt. Ze overbruggen allebei hetzelfde potentiaalverschil. In de ene tak kan meer stroom lopen dan in de andere. Bij vaste spanning is de stroom groter door de tak met de kleinste weerstand. De bron levert de som van de takstromen. Schrijf $I_1=U/R_1$ en $I_2=U/R_2$. Uit $I_\text{t}=I_1+I_2$ volgt de vergelijking voor twee ohmse weerstanden:

$$
\frac{1}{R_\text{v}}
=\frac{1}{R_1}+\frac{1}{R_2}
$$

De som aan de rechterkant heeft eenheid per ohm. Neem het omgekeerde van die som om terug te keren naar ohm. Voor twee gelijke weerstanden is dat precies de helft van de afzonderlijke weerstand. Bij ongelijke waarden ligt de uitkomst onder de kleinste takweerstand. Eén tak alleen zou bij deze spanning minder stroom laten passeren dan beide takken samen.

:::example Van takstromen naar vervangingsweerstand
Bij $6{,}0\ \text{V}$ over twee parallelle weerstanden van $120\ \Omega$ en $240\ \Omega$ volgen de takstromen $0{,}050\ \text{A}$ en $0{,}025\ \text{A}$. De bron moet $0{,}075\ \text{A}$ leveren. Gevraagd is welke enkelvoudige weerstand bij dezelfde spanning die stroom zou laten lopen.

$$
R_\text{v}=\frac{6{,}0\ \text{V}}{0{,}075\ \text{A}}
=80\ \Omega
$$

De weerstand van $80\ \Omega$ ligt onder $120\ \Omega$. Dat komt overeen met je voorspelling als je redeneert vanuit de extra beschikbare route. Als je in plaats daarvan $360\ \Omega$ krijgt, hoort daar bij $6{,}0\ \text{V}$ een bronstroom bij die zelfs onder de stroom van elke afzonderlijke tak ligt. Dat resultaat zou de geometrie van het schema tegenspreken.
:::

{{ exercises: 18-011, 18-012, 18-013 }}

## De verbinding bepaalt wat er verandert

Je kunt de ideale bronspanning constant houden en alleen de aansluitwijze wijzigen. In serie loopt dezelfde stroom door allebei de weerstanden. Voor de grootheden per onderdeel moet je dan nog de afzonderlijke spanningen bepalen. Parallel staat elk onderdeel onder dezelfde bronspanning. Voor de grootheden per onderdeel moet je dan nog de afzonderlijke stromen bepalen. Gebruik de vervangingsweerstand om de bronstroom te vinden. Gebruik het oorspronkelijke schema om de nieuwe stroom te verdelen of de afzonderlijke spanningen te bepalen.

In een gemengde schakeling mag je een herkenbaar serie- of parallelblok terugbrengen tot één weerstand. Bewaar daarbij de twee aansluitpunten van het blok. Het vereenvoudigde netwerk helpt de stroom door het blok en de spanning over het blok uit te rekenen. Als je daarna in het blok wilt terugkijken, moet je die waarden aan de juiste takken toewijzen. Een vertakking op een tussenpunt kan een vermeend serieblok ongeldig maken. Het schema nasporen is dus de eerste stap van de berekening.
