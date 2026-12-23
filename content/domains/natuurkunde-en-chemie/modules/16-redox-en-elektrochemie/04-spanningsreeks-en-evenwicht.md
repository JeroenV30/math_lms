## Een gemeenschappelijk nulpunt

Een voltmeter registreert een verschil tussen twee aansluitingen. Voor één losse elektrode is een spanning zonder tweede elektrode onbepaald. Om tabelwaarden te kunnen vergelijken, gebruikt men één referentie: de standaardwaterstofelektrode, waarvan de standaardpotentiaal per afspraak $0\ \text{V}$ is. Een tabel met **standaardreductiepotentialen** geeft voor ieder redoxpaar de halfreactie in reductierichting, met de potentiaal ten opzichte van dezelfde referentie.

:::question Hetzelfde metaal voorspellen
Twee koperelektroden raken elk een oplossing met $\mathrm{Cu^{2+}}$. De standaardreductiepotentialen zijn identiek. Kun je daaruit afleiden dat er onder alle omstandigheden nul volt tussen de elektroden staat? Bedenk welke toestandsvariabele kan verschillen, ook als je hetzelfde metaal en hetzelfde soort ion kiest.
:::

Een standaardpotentiaal geldt bij standaardactiviteiten en een opgegeven temperatuur. In de voorbeelden is die temperatuur $25\ ^\circ\text{C}$, dicht bij $298{,}15\ \text{K}$. Zuivere vaste stoffen hebben in de tabelconventie activiteit één. Voor oplossingen gebruik je bij voldoende ideale omstandigheden de concentratie gedeeld door de standaardconcentratie $c^\circ=1\ \text{mol/L}$. Daarbij is de activiteit dimensieloos. De standaardtoestand is een referentie, ook als een werkelijke oplossing met $1\ \text{mol/L}$ zich niet ideaal gedraagt.

| Halfreactie in reductierichting | $E^\circ$ in V bij $25\ ^\circ\text{C}$ |
|---|---:|
| $\mathrm{Zn^{2+}+2e^- \rightarrow Zn}$ | $-0{,}763$ |
| $\mathrm{2H^++2e^- \rightarrow H_2}$ | $0{,}000$ |
| $\mathrm{Cu^{2+}+2e^- \rightarrow Cu}$ | $+0{,}340$ |
| $\mathrm{Ag^++e^- \rightarrow Ag}$ | $+0{,}800$ |

De meer positieve standaardpotentiaal wijst op een gunstigere reductie ten opzichte van de andere tabelreactie, als de twee onder standaardomstandigheden worden gekoppeld. De standaardcelspanning bereken je als $E^\circ_\mathrm{kat}-E^\circ_\mathrm{an}$, waarbij beide waarden uit de tabel in reductierichting komen. De tweede term aftrekken verwerkt dat de halfreactie aan de anode omgekeerd verloopt.

:::example De spanningsschatting van Daniell
Voor reductie van koperionen gekoppeld aan oxidatie van zink neem je $E^\circ_\mathrm{kat}=+0{,}340\ \text{V}$ en $E^\circ_\mathrm{an}=-0{,}763\ \text{V}$. Invullen geeft $0{,}340\ \text{V}-(-0{,}763\ \text{V})=1{,}103\ \text{V}$. De positieve uitkomst ondersteunt de gekozen reactierichting onder standaardvoorwaarden. Draai je de totale vergelijking om, dan verandert de spanning van teken.
:::

{{ exercises: 16-016, 16-017 }}

## Elektrische arbeid en vrije energie

Een volt is een joule per coulomb. In een omkeerbaar werkende cel kan iedere coulomb de elektrische arbeid $E$ joule per coulomb leveren. Voor één mol van de totale reactie hoort daar $nF$ coulomb bij, met $n$ het aantal uitgewisselde elektronen per omzetting volgens de vergelijking en $F$ de constante van Faraday. Bij constante temperatuur en druk is de vrije-energieverandering per mol reactie $\Delta_\mathrm{r}G=-nFE$.

De uitkomst heeft de eenheid $\text{J/mol}$, af te lezen uit $\text{C/mol}$ maal $\text{J/C}$. Het minteken verbindt een positieve beschikbare celspanning met een afname van vrije energie. Het is belangrijk vast te leggen wat één mol reactie betekent. Verdubbel je de gehele reactievergelijking, dan veranderen de per mol reactie opgegeven omzetting en vrije-energieverandering. De potentiaal blijft gelijk, omdat beide grootheden arbeid en lading met dezelfde factor groeien.

:::example Twee keer zoveel zilver per mol reactie
Koppel $\mathrm{Ag^+/Ag}$ aan $\mathrm{Cu^{2+}/Cu}$ bij standaardtoestand. De celspanning is $0{,}800-0{,}340=0{,}460\ \text{V}$. De kleinste gehele vergelijking verbruikt op één Cu twee $\mathrm{Ag^+}$, dus $n=2$. Met $F=96\,485\ \text{C/mol}$ is $nF=192\,970\ \text{C/mol}$ reactie. Het product met $0{,}460\ \text{J/C}$ en het minteken geeft $\Delta_\mathrm{r}G^\circ\approx-88{,}8\ \text{kJ/mol}$ reactie. Per mol omgezet zilverion is de grootte half zo groot. De spanning blijft bij beide manieren van tellen $0{,}460\ \text{V}$.
:::

{{ exercises: 16-018, 16-019 }}

## Van concentratie naar spanning

Voor omstandigheden buiten standaardtoestand hangt de drijvende kracht af van de verhouding tussen producten en reactanten. In de reactievergelijking van Daniell staat zinkion als product, koperion als reactant, en beide metalen zijn zuivere vaste stoffen. Voor de gekozen richting is het reactiequotiënt daarom $Q_\mathrm{r}=a(\mathrm{Zn^{2+}})/a(\mathrm{Cu^{2+}})$, met $a$ de activiteit. De verhouding heeft geen eenheid. De Nernstvergelijking bij $25\ ^\circ\text{C}$ luidt:

$$
E=E^\circ-\frac{0{,}05916\ \text{V}}{n}\log_{10}Q_\mathrm{r}
$$

De factor ontstaat uit $RT\ln(10)/F$. Bij een andere temperatuur verandert die factor. Bij veel product ten opzichte van reactant is $Q_\mathrm{r}$ groter dan één, de logaritme positief en de spanning kleiner dan $E^\circ$. Verwissel je product en reactant, dan verandert de richting van de correctie. De formules gebruiken $Q_\mathrm{r}$ voor het reactiequotiënt. Voor elektrische lading gebruiken we in de volgende les apart het symbool $q$.

:::example Een factor honderd in activiteiten
Neem bij $25\ ^\circ\text{C}$ voor de Daniellcel als model $Q_\mathrm{r}=100$, bijvoorbeeld door een verhouding van verdunde concentraties. Twee elektronen worden uitgewisseld per reactie. De logaritme van honderd is twee, zodat de correctie $0{,}05916\ \text{V}$ bedraagt. Uit $E^\circ=1{,}103\ \text{V}$ volgt $E\approx1{,}044\ \text{V}$. Een factor honderd in concentratieverhouding levert in dit model enkele tientallen millivolt verschil, passend bij de logaritmische afhankelijkheid.
:::

{{ exercises: 16-020, 16-021 }}

## Evenwicht is een grens, geen snelheidsmeting

Stel dat in de Daniellcel de hoeveelheid zinkionen toeneemt en die van koperionen afneemt. Dan groeit het reactiequotiënt. Als de nettoreactie evenwicht bereikt, is $\Delta_\mathrm{r}G=0$, geldt $Q_\mathrm{r}=K$ en wordt de reversibele celspanning nul. De vergelijking geeft een criterium voor richting: is $Q_\mathrm{r}$ groter dan $K$, dan is de opgeschreven voorwaartse richting thermodynamisch ongunstig.

:::example Twee gelijke elektroden, twee verschillende oplossingen
Twee koperelektroden zitten elk in een oplossing van hetzelfde koperion. Neem een ideale verhouding van tien tussen de hoogste en laagste activiteit. De reductiepotentiaal is het hoogst aan de kant met de hoogste koperionactiviteit. Voor de totale reactie van deze concentratiecel wordt koper aan die kant aan de oplossing onttrokken en aan de verdunde kant toegevoegd. Dan is $Q_\mathrm{r}=0{,}10$, terwijl $E^\circ=0$ en $n=2$. Nernst geeft $E\approx0{,}0296\ \text{V}$. Het verschil in concentratie kan de cel dus laten werken, ook met twee gelijke elektrodestoffen.
:::

Een grote positieve celspanning geeft informatie over de beschikbare arbeid, terwijl het bereiken van een bruikbare stroom nog afhangt van reactietraagheid en transport. Een beschermende oxidelaag op een metaal kan bijvoorbeeld directe omzetting sterk vertragen. Ook een gemeten klemspanning van bijna nul bij zware belasting is op zichzelf onvoldoende bewijs voor evenwicht. Meting bij open kring, samenstelling en het verloop in de tijd helpen om die situaties uiteen te houden.

{{ exercises: 16-022, 16-023 }}
