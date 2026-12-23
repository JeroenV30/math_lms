## Van reactieplek naar gesloten kring

Het schema van een galvanische cel toont twee halfcellen. Links staat hier een zinkelektrode met zinkionen in oplossing. Rechts staat een koperelektrode met koperionen in oplossing. Als de cel stroom levert, oxideert zink en wordt $\mathrm{Cu^{2+}}$ gereduceerd. Het metaal dat bij reductie ontstaat, kan zich op de koperelektrode afzetten. De zinkelektrode verliest materiaal. Het schema maakt zichtbaar welke veranderende voorraden je van elkaar kunt onderscheiden.

![Schematische Daniellcel. Elektronen bewegen van zink links via de belasting naar koper rechts. Anionen bewegen richting de zinkhalfcel en kationen richting de koperhalfcel.](/images/natuurkunde-en-chemie/m16-daniellcel.svg "De twee transportpaden in een galvanische cel. Eigen schema.")

:::question De brug onderbreken
Een cel levert stroom zolang de aansluitdraden en de ionverbinding tussen de halfcellen intact zijn. Voorspel wat een stroommeter aanwijst als de ionverbinding wegvalt, terwijl de draad aangesloten blijft. Wat verwacht je voor de ladingstoestand van de oplossingen direct na de onderbreking?
:::

In de buitenkring loopt de elektronenstroom van de zinkelektrode naar de koperelektrode. De conventionele stroomrichting is gedefinieerd als de bewegingsrichting van een positieve lading. In de draad wijst zij dus tegen de elektronenbeweging in. Binnen een oplossing kunnen positieve en negatieve ionen allebei bijdragen aan de conventionele stroom. Twee tegengestelde snelheidsrichtingen leveren daar dezelfde stroomrichting op wanneer ook het ladingsteken tegengesteld is.

:::example Waar moeten de ionen heen?
Elke mol zink die oxideert, levert een mol $\mathrm{Zn^{2+}}$ aan de oplossing bij de zinkelektrode. Het ladingsoverschot bij die elektrode wordt gecompenseerd door negatieve ionen die ernaartoe migreren en eventueel door positieve ionen die er vandaan bewegen. Aan de koperkant verdwijnen juist positieve koperionen uit de oplossing. Daar treedt de tegengestelde compensatie op. In een eenvoudig model met een zoutbrug schets je anionen naar de zinkkant en kationen naar de koperkant. Zonder de brug leidt een kleine ladingsscheiding al tot een veld dat de doorgaande stroom onderdrukt.
:::

{{ exercises: 16-009, 16-010 }}

## Namen volgen de reactie

De elektrode waar oxidatie plaatsvindt heet de **anode**. De **kathode** is de elektrode waar reductie plaatsvindt. Bij de galvanische Daniellcel is de anode de negatieve elektrode en de kathode de positieve. In deze stand duwt de cel netto elektronen de buitenkring in aan de negatieve kant, terwijl zij ze aan de positieve kant opneemt. Het verschil in elektrische potentiaal tussen beide aansluitingen kun je met een voltmeter bepalen.

Een elektrochemisch schema gebruikt soms verticale strepen. Een enkele streep markeert een fasegrens en een dubbele streep markeert in deze notatie de ionverbinding met minimale directe menging. Voor de cel met zink en koper kun je schrijven:

$$
\mathrm{Zn(s)\,|\,Zn^{2+}(aq)\,||\,Cu^{2+}(aq)\,|\,Cu(s)}
$$

De volgorde geeft hier de gekozen reactie aan: oxidatie links en reductie rechts. Zo'n schema beschrijft welke fasen betrokken zijn. Het geeft nog geen concentraties, temperatuur of afmetingen. Om een spanning te voorspellen, moet je de toestand van de halfcellen en de referentie voor de potentialen kennen.

:::example Van metaalverlies naar metaalwinst
In een ideale Daniellcel oxideert bij een ontlading $0{,}1308\ \text{g}$ zink. Neem $M(\mathrm{Zn})=65{,}4\ \text{g/mol}$ en $M(\mathrm{Cu})=63{,}5\ \text{g/mol}$. Deel de verdwenen zinkmassa door de molaire massa. Dat geeft $0{,}00200\ \text{mol}$ zink. Per mol zink gaan twee mol elektronen door de buitenkring. Afzetting van één mol koper vraagt diezelfde twee mol elektronen. Er ontstaat dus idealiter $0{,}00200\ \text{mol}$ koper, wat neerkomt op $0{,}127\ \text{g}$. De getallen liggen dicht bij elkaar doordat de molaire massa's dichtbij liggen. Het verschil volgt uit de stoichiometrie en massa's, ook bij volmaakt efficiënte ladingsoverdracht.
:::

{{ exercises: 16-011, 16-012, 16-013 }}

## Spanning meten bij verschillende belasting

Een voltmeter met hoge ingangsweerstand neemt weinig stroom af. Bij zo'n meting benader je de openklemspanning. Onder belasting wordt de klemspanning bepaald door zowel de thermodynamische drijvende kracht als verliezen en veranderingen in de toestand van de cel. In een eenvoudige reeks metingen bij kleine stromen kun je het verschil soms benaderen met $U=E-Ir$. Hier staat $U$ voor klemspanning, $E$ voor de openklemspanning in dezelfde toestand, $I$ voor stroomsterkte en $r$ voor een effectieve interne weerstand.

Het model beschrijft een gemeten daling met één getal. Het maakt geen uitsplitsing naar weerstand van het elektrolyt, vertraagde elektrodereacties en veranderingen in concentratie vlak bij het oppervlak. Bij hoge stroom of langere ontlading kan de spanning daarom krom dalen in plaats van recht. Vergelijk metingen snel genoeg dat de toestand van de cel ongeveer gelijk blijft, of neem veranderingen in tijd expliciet op in je analyse.

:::example Een lokaal spanningsverlies
Een cel heeft vlak voor belasting een openklemspanning van $1{,}090\ \text{V}$. Bij $25{,}0\ \text{mA}$ meet je kort na aansluiting $1{,}040\ \text{V}$. Gebruik $r=(E-U)/I$. Het verschil is $0{,}050\ \text{V}$ en de stroom in SI-eenheden is $0{,}0250\ \text{A}$. Het quotiënt is ongeveer $2{,}0\ \Omega$, want één ohm is één volt per ampère. Bij een nieuwe meting met $10{,}0\ \text{mA}$ zou het lokale model $20\ \text{mV}$ verlies voorspellen. De tweede meting kan laten zien of één constante $r$ het gedrag rond deze stromen benadert.
:::

{{ exercises: 16-014, 16-015 }}

## Spanning en capaciteit bij meerdere cellen

In een ideale serieschakeling van gelijke cellen dragen de openklemspanningen in dezelfde richting bij. Drie cellen van $1{,}10\ \text{V}$ leveren dan samen $3{,}30\ \text{V}$. Door elke cel loopt dezelfde stroom omdat er één weg door de keten is. Als de cellen dezelfde capaciteit hebben, kan elke cel evenveel lading doorlaten. De capaciteit in ampère-uur van de serie is dan gelijk aan die van één cel. De totale elektrische energie die de reeks kan leveren groeit wel mee met de totale spanning.

:::example Eén zwakke cel in een serie
Stel dat drie cellen in serie capaciteit hebben van respectievelijk $2{,}0$, $1{,}4$ en $2{,}0\ \text{Ah}$ onder dezelfde testcondities. Tot aan het eerste ontlaadeindpunt gaat door alle drie dezelfde lading. In het ideale model begrenst de middelste cel de bruikbare capaciteit tot $1{,}4\ \text{Ah}$. Bij $0{,}20\ \text{A}$ zou dat ongeveer zeven uur betekenen. Dat is een schatting onder een constante stroom en een capaciteit die geldt bij die stroom. Meer cellen in serie garanderen dus een hogere nominale spanning en vragen een aparte beoordeling van de bruikbare gebruiksduur.
:::
