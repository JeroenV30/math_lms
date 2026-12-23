## Wat maakt een botsing effectief?

Bij een reactie in een oplossing bewegen opgeloste deeltjes en treden voortdurend ontmoetingen op. Een ontmoeting kan kortstondig zijn en zonder omzetting eindigen. Voor een reactie moeten de deeltjes op een geschikte manier bij elkaar komen en moet langs het reactiepad een energiedrempel worden overwonnen. Het **botsingsmodel** verklaart zo waarom een hogere concentratie vaak samenhangt met een grotere beginsnelheid. In een groter aantal ontmoetingen per seconde zitten onder gelijke omstandigheden meer ontmoetingen die tot een reactie leiden.

:::question Een verandering op moleculair niveau
Een koppel deeltjes kan in contact komen met te weinig energie om te reageren. Welke eigenschap van de botsingen verandert er als je bij dezelfde temperatuur de concentratie verhoogt? Welke eigenschap verandert er als je bij dezelfde concentratie de temperatuur verhoogt?
:::

Wanneer de temperatuur stijgt, verandert de verdeling van de energieën. Een groter deel van de botsingen kan de **activeringsenergie** overschrijden. Het aandeel effectieve ontmoetingen kan flink toenemen, zelfs als de gemiddelde botsingsenergie maar weinig verandert. Bij een reactie tussen een vaste stof en een oplossing telt de bereikbare oppervlakte mee. Door een vaste stof te verdelen over kleinere stukjes komt meer oppervlak met de oplossing in contact. Als het transport door de vloeistof traag is, kan het effect van roeren de meting domineren. Een snelheidsverschil vraagt dus om controle van zowel de reactieomstandigheden als de aanvoer van deeltjes.

{{ exercise: 15-009 }}

## De wetten van de begintijd

Een **snelheidswet** beschrijft hoe een snelheid van concentraties afhangt binnen bepaalde omstandigheden. Voor een reactie met twee reactanten kan een bruikbaar model zijn

$$
v_0=k[\mathrm{A}]_0^{m}[\mathrm{B}]_0^{n}.
$$

De subscript $0$ geeft de waarde bij de start aan. De exponent $m$ heet de reactieorde in A, $n$ die in B, en hun som is de totale orde. De snelheidsconstante $k$ hoort bij een bepaalde temperatuur en reactieomgeving, inclusief eventuele katalyse. Bij een enkelvoudige elementaire reactiestap kun je de machten uit het aantal deelnemende deeltjes afleiden. Bij een totale reactievergelijking met meerdere stappen bepaal je de machten uit gegevens. De stoichiometrie schrijft voor hoeveel A en B worden verbruikt per omzetting. De snelheidswet beschrijft hoe het aantal omzettingen per seconde reageert op andere beginconcentraties.

| Modelproef | $[\mathrm{A}]_0$ (mmol/L) | $[\mathrm{B}]_0$ (mmol/L) | $v_0$ (mmol/(L·s)) |
| --- | ---: | ---: | ---: |
| 1 | 2,00 | 3,00 | 0,180 |
| 2 | 4,00 | 3,00 | 0,360 |
| 3 | 2,00 | 6,00 | 0,720 |

:::example Een reactieorde bepalen
De bovenstaande modeldata horen bij drie proeven met dezelfde temperatuur. In proef 2 is alleen A verdubbeld. De verhouding tussen de snelheden is $0{,}360/0{,}180=2{,}00$, dus $2^m=2$, wat $m=1$ geeft. In proef 3 is alleen B verdubbeld ten opzichte van proef 1. De verhouding is $0{,}720/0{,}180=4{,}00$. Omdat $2^2=4$ volgt $n=2$. Voor de totale orde tel je de exponenten op en vind je $3$.

Gebruik nu proef 1 om de snelheidsconstante te bepalen. De concentratiefactor is $[\mathrm{A}]_0[\mathrm{B}]_0^2$. De getalswaarde daarvan is $2{,}00\times3{,}00^2=18{,}0$, met als eenheid $(\mathrm{mmol/L})^3$. Deel de beginsnelheid van $0{,}180\ \text{mmol/(L·s)}$ door deze factor. De getalswaarde van $k$ wordt $0{,}180/18{,}0=0{,}0100$. Er blijven twee machten van de concentratie in de noemer staan. Je vindt dus $k=0{,}0100\ \mathrm{L^2/(mmol^2\cdot s)}$.

De eenheid van $k$ vermenigvuldigd met de derde macht van een concentratie geeft weer concentratie per seconde. Met een vierde meetreeks waarbij beide concentraties wijzigen kun je de wet toetsen met informatie die bij de afleiding nog niet is gebruikt.
:::

{{ exercises: 15-010, 15-011, 15-012 }}

## Een katalysator verandert het reactiepad

Een **katalysator** kan tijdelijk met een reactant binden, waarna volgende stappen product opleveren en de katalysator teruggevormd wordt. Het totaal van de verschillende stappen geeft dezelfde netto-omzetting. De alternatieve route kan een lagere effectieve energiebarrière hebben. In het diagram hieronder zijn begin- en eindtoestand gelijk voor de twee paden. De hoogten van de paden zijn illustratief. Een echte katalytische route kan meerdere toppen en dalen hebben doordat de omzetting uit meerdere stappen bestaat.

![Energiediagram met gedeelde begin- en eindenergie en een lagere barrière op de route met katalysator.](/images/natuurkunde-en-chemie/m15-activeringsenergie.svg "Schematisch energieprofiel. De horizontale as beschrijft de voortgang van het reactiepad en is geen tijdas.")

:::example Wat meet een vergelijking met en zonder katalysator?
In een fictief model is bij dezelfde beginconcentraties de beginhelling van een productgrafiek $0{,}18\ \text{mmol/(L·s)}$ zonder katalysator en $0{,}72\ \text{mmol/(L·s)}$ met katalysator. Het quotiënt is $4{,}0$. Dit is een factor voor deze gegevens en begincondities. Het effect na langere tijd bepaal je met een andere meting. In een omkeerbaar systeem leidt een katalysator bij gelijke temperatuur tot een snellere nadering van hetzelfde evenwicht. Als het product na één minuut verschillend is, kunnen beide systemen nog vóór hun eindtoestand zijn.
:::

{{ exercise: 15-013 }}

## Temperatuur in een kwantitatief model

Een vaak bruikbare beschrijving is de Arrheniusvergelijking. Ze koppelt de waarde van $k$ aan de absolute temperatuur $T$.

$$
k=F\exp\!\left(-\frac{E_\mathrm{a}}{RT}\right)
$$

Hier is $E_\mathrm{a}$ de activeringsenergie per mol, $R\approx8{,}314\ \text{J/(mol·K)}$ de gasconstante en $F$ een voorfactor met dezelfde eenheid als $k$. Omdat $RT$ ook een energie per mol is, heeft de exponent geen eenheid. Bij hogere $T$ wordt de exponent voor positieve $E_\mathrm{a}$ minder negatief en groeit $k$ binnen het model. Gebruik kelvin. De waarde $25\,^\circ\text{C}$ betekent $298{,}15\ \text{K}$, zodat je de schaal vanaf het absolute nulpunt gebruikt. Een vergelijking van twee snelheden bij twee temperaturen hoeft alleen via $k$ te verlopen als de overige factoren in de snelheidswet gelijk zijn. Ook kan een verandering van temperatuur het overheersende reactiemechanisme wijzigen. Een Arrheniusfit over een klein bereik is daarom vooral een uitspraak over dat bereik.
