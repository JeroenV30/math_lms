## Onderzoeksvraag en meetplan

Je wilt onderzoeken of het product van absolute druk en het totale gasvolume constant blijft bij twee of meer standen van een zuiger. Je gebruikt lucht in een afgesloten doseerspuit zonder naald, gekoppeld aan een absolute druksensor. De hoeveelheid gas blijft alleen constant als de verbinding niet lekt. Het volume van de spuit is bovendien maar een deel van het gasvolume wanneer ook de sensoraansluiting met lucht is gevuld.

:::question Welke waarde krijgt de x-as?
De spuit wijst $10{,}0\ \text{mL}$ aan en de aansluiting bevat nog $1{,}0\ \text{mL}$ lucht. Als de spuit daarna $5{,}0\ \text{mL}$ aanwijst, is dan het totale gasvolume gehalveerd? Bedenk hoe een fout in de volumecorrectie juist aan het kleine uiteinde van het meetbereik zichtbaar kan worden.
:::

Om een benadering van constante temperatuur te krijgen laat je de afgesloten opstelling na elke kleine verplaatsing van de zuiger weer met de kamer in evenwicht komen. Gebruik voor alle aflezingen dezelfde afspraak, bijvoorbeeld pas lezen als twee metingen over een afgesproken tijdsinterval binnen de resolutie van het instrument liggen en de kamertemperatuur stabiel is. Drukstabiliteit alleen sluit een langzaam lek niet uit. Controleer daarom of de druk ook bij een langere wachttijd en na terugkeer naar de uitgangsstand reproduceerbaar is.

Neem het extra aansluitvolume $V_{\text{a}}=(1{,}0\pm0{,}1)\ \text{mL}$ op in het meetplan. Dat volume wordt hier als bekend beschouwd uit een afzonderlijke kalibratie. In een echte proef zou je moeten vastleggen hoe je het hebt bepaald, welke aansluiting je hebt gebruikt en of het interne sensorvolume in die schatting zit. Gebruik uitsluitend drukwaarden binnen het bereik van je sensor en opstelling.

## Meetreeks analyseren

De volgende tabel bevat gesimuleerde aflezingen voor dit practicum. Zij zijn opgesteld voor een kamer rond $293\ \text{K}$ en een luchtdruk van ongeveer $100\ \text{kPa}$. Elke aflezing van de spuit heeft geschatte absolute onzekerheid $0{,}2\ \text{mL}$. Elke absolute drukwaarde heeft geschatte onzekerheid $1\ \text{kPa}$. Deze marges gebruiken we als grenzen voor een eenvoudige intervalberekening.

| Stand | Spuitvolume (mL) | Absolute druk (kPa) |
|---|---:|---:|
| A | 20,0 | 100 |
| B | 17,0 | 117 |
| C | 14,0 | 140 |
| D | 11,0 | 176 |

De onafhankelijke variabele is het ingestelde spuitvolume, na correctie voor de aansluiting. De gemeten afhankelijke variabele is de absolute druk. Bij constante temperatuur en constante hoeveelheid stof is $pV$ volgens het model gelijk aan $nRT$. Voordat je een curve tekent, kun je een eenvoudige toets doen: bereken voor elke stand het product en kijk of de mogelijke productintervallen een gemeenschappelijke waarde hebben.

:::example Stand B omrekenen en interpreteren
Bij B is $V=(17{,}0+1{,}0)\ \text{mL}=18{,}0\ \text{mL}=18{,}0\times10^{-6}\ \text{m}^3$. Met $p=1{,}17\times10^5\ \text{Pa}$ krijg je

$$
pV=(1{,}17\times10^5\ \text{Pa})(18{,}0\times10^{-6}\ \text{m}^3)=2{,}106\ \text{J}.
$$

Het product heeft de dimensie energie, want $\text{Pa·m}^3=\text{N·m}=\text{J}$. Dat betekent nog niet dat $2{,}106\ \text{J}$ de aan de zuiger geleverde arbeid is. Het getal betreft één toestand. Arbeid bereken je over een proces tussen twee toestanden. Bij stand A volgt op dezelfde manier $100\ \text{kPa}\times21{,}0\ \text{mL}=2{,}100\ \text{J}$. Het verschil van $0{,}006\ \text{J}$ lijkt klein vergeleken met beide waarden. Hoe klein ten opzichte van de meetmarge volgt in de volgende stap.
:::

{{ exercises: 08-030 }}

## Werken met meetintervallen

Gebruik als conservatieve marge voor het totale gasvolume de som van beide absolute volumemarges. Dan heeft elke gecorrigeerde volumewaarde een interval met een halve breedte van $0{,}3\ \text{mL}$. Voor stand B is $V$ tussen $17{,}7$ en $18{,}3\ \text{mL}$. De druk ligt tussen $116$ en $118\ \text{kPa}$. Beide grootheden zijn positief, dus het kleinste mogelijke product volgt uit de twee ondergrenzen en het grootste uit de twee bovengrenzen.

:::example Is één product verenigbaar met alle vier standen?
Voor stand B reken je met $1\ \text{kPa·mL}=0{,}001\ \text{J}$. De ondergrens is $116\times17{,}7\times0{,}001=2{,}0532$ joule en de bovengrens is $118\times18{,}3\times0{,}001=2{,}1594$ joule. De ongeronde grenzen voor A zijn $2{,}0493$ en $2{,}1513$ joule. Voor C zijn ze $2{,}0433$ en $2{,}1573$ joule en voor D $2{,}0475$ en $2{,}1771$ joule.

De grootste ondergrens is die van B. De kleinste bovengrens is die van A. Er is dus overlap van ongeveer $2{,}05$ tot $2{,}15\ \text{J}$. Dat interval is groot vergeleken met het verschil van $0{,}006\ \text{J}$ tussen de middelste waarden voor A en B. Een product rond $2{,}10\ \text{J}$ is met de afzonderlijke marges verenigbaar. Het is geen bewijs dat alle meetfouten onafhankelijk zijn. Dezelfde onzekere volumecorrectie werkt door in alle standen.
:::

De gekoppelde fout vraagt om een aanvullende controle als je strakker wilt toetsen. Probeer bijvoorbeeld één gekozen extra volume te gebruiken voor de hele tabel. De nominale correctie van $1{,}0\ \text{mL}$ is hier al voldoende: de bij $pV=2{,}100\ \text{J}$ voorspelde drukken zijn $100{,}0$, $116{,}7$, $140{,}0$ en $175{,}0\ \text{kPa}$. Alle vier vallen bij afrondingsvrije vergelijking binnen of op de opgegeven drukintervallen. Deze test gebruikt één correctie in plaats van voor elk meetpunt een andere.

{{ exercises: 08-031 }}

## Welke waarneming maakt een verklaring aannemelijk?

Zonder extra volume had je bij A voor $pV$ een waarde van $2{,}00\ \text{J}$ gevonden en bij D $1{,}936\ \text{J}$. De relatieve correctie is bij kleine spuitvolumes groter. Een drukafwijking die sterk samenhangt met het einde van het meetbereik kan daardoor ook een geometrische oorzaak hebben. Een vertraagde drukverandering bij constant volume wijst eerder naar een verandering in temperatuur of hoeveelheid stof. Kijk dan of het gedrag afhangt van de snelheid van samendrukken en of terugkeer naar de beginstand de begindruk herstelt.

:::challenge Ontwerp een proef die twee oorzaken onderscheidt
Ontwerp een vervolgmeting waarin je probeert te scheiden tussen opwarming tijdens snelle compressie en een langzaam lek. Kies welke grootheden je om de paar seconden registreert en werk uit welke grafiek je voor beide verklaringen verwacht. Leg vast wat je na terugkeer naar het beginvolume en na voldoende wachten opnieuw meet. Vermeld hoe je de gevoeligheid van de druk- en temperatuurmeting gebruikt om te beslissen wanneer het verschil zichtbaar is.
:::

De meetreeks is in het onderzochte drukgebied verenigbaar met een constant product. Het extra volume telt steeds mee en de relatieve volumeonzekerheid loopt op bij kleinere gasvolumes.

{{ exercises: 08-032, 08-033 }}
