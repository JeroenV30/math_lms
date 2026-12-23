Een meetreeks van waterige monsters met verschillende zuurgraad kan concentraties bevatten die over vele machten van tien lopen. Een factor tien lager in hydroniumactiviteit wordt op de pH-schaal weergegeven als één stap omhoog. Bij het lezen van een pH-verschil heb je daarom een andere intuïtie nodig dan bij een verschil in massa, volume of temperatuur.

## De logaritme van een verhouding

:::question Twee monsters onder dezelfde omstandigheden
Monster A heeft pH 3 en B heeft pH 6. Welke hydroniumactiviteit is groter en met welke factor? Schrijf eerst beide waarden als machten van tien.
:::

De formele definitie is $\mathrm{pH}=-\log_{10}a(\mathrm{H^+})$, met $a$ de dimensieloze activiteit van waterstofionen in oplossing. Activiteit houdt rekening met de manier waarop de oplossing het chemische gedrag van een ion beïnvloedt. In een eenvoudige verdunde waterige oplossing benaderen we de activiteit door de hydroniumconcentratie te delen door $c^\circ=1\ \mathrm{mol/L}$. We nemen dan de logaritme van een getal zonder eenheid:

$$
\mathrm{pH}\approx-\log_{10}\!\left(\frac{[\mathrm{H_3O^+}]}{c^\circ}\right).
$$

De logaritme vraagt om de macht waartoe 10 moet worden verheven om het ingesloten getal te krijgen. Voor $10^{-4}$ is die exponent $-4$, waarna het minteken in de definitie pH 4 oplevert. Als de activiteit verder daalt, wordt de exponent negatiever en de pH hoger. Het antwoord op de beginvraag volgt ook rechtstreeks uit $\mathrm{pH}_B-\mathrm{pH}_A=\log_{10}(a_A/a_B)$. Een verschil van 3 betekent een verhouding van $10^3=1000$ in activiteit.

:::example Vooruit en terug rekenen
Een verdund modelmonster bevat $2{,}5\times10^{-4}\ \mathrm{mol/L}$ hydronium. Deel door $1\ \mathrm{mol/L}$ en bereken $-\log_{10}(2{,}5\times10^{-4})=3{,}60$ na afronding. De concentratie ligt tussen $10^{-3}$ en $10^{-4}\ \mathrm{mol/L}$, dus de pH moet tussen 3 en 4 liggen. In de omgekeerde richting geeft pH $3{,}60$ de activiteit $10^{-3{,}60}=2{,}51\times10^{-4}$. De bijbehorende concentratieschatting is $2{,}5\times10^{-4}\ \mathrm{mol/L}$, oftewel $0{,}25\ \mathrm{mmol/L}$. Rond pas af nadat je de macht van tien hebt berekend.
:::

Zet beide monsters op pH 6. Verhoog de pH van B eerst met een halve en dan met nog een halve stap. Met welke factor verandert de activiteit telkens? De langste balk vult steeds de schaal. Bij een groot pH-verschil kan de andere balk smaller zijn dan een beeldpunt.

{{ widget: ph-comparison }}

{{ exercises: 14-016, 14-017 }}

## Neutraal hangt samen met water

In vloeibaar water kan een watermolecuul een proton overdragen op een ander watermolecuul. Daardoor zijn er in zuiver water altijd kleine, gelijke hoeveelheden hydronium en hydroxide aanwezig. In het verdunde rekenmodel is bij $25\ ^\circ\mathrm{C}$ het concentratieproduct ongeveer

$$
[\mathrm{H_3O^+}][\mathrm{OH^-}]
\approx 1{,}0\times10^{-14}\ (\mathrm{mol/L})^2.
$$

De formele evenwichtsconstante wordt met dimensieloze activiteiten geschreven. Met de concentratiebenadering en de opgegeven eenheid kun je het product rechtstreeks gebruiken om een concentratie uit de andere te berekenen. Door in het model beide concentraties gelijk te stellen vind je voor neutraal water de wortel van het product, dus ongeveer $1{,}0\times10^{-7}\ \mathrm{mol/L}$ voor elk ion bij $25\ ^\circ\mathrm{C}$. De pH is dan ongeveer 7,00. Bij een andere temperatuur verschuift het evenwicht en kan de neutrale pH een andere waarde hebben.

In een zure oplossing overheerst hydronium. In een basische oplossing overheerst hydroxide. De concentratie van het ion dat minder voorkomt volgt uit het waterproduct. Je kunt ook rekenen met $\mathrm{pOH}\approx-\log_{10}([\mathrm{OH^-}]/c^\circ)$. Optellen van pH en pOH komt neer op het nemen van de negatieve logaritme van het genormaliseerde product. Bij $25\ ^\circ\mathrm{C}$ geeft dat ongeveer 14,00. In verdund waterig milieu kun je zo via hydroxide naar pH omrekenen.

:::example Een basische oplossing
Voor een verdund waterig monster bij $25\ ^\circ\mathrm{C}$ is $[\mathrm{OH^-}]=0{,}20\ \mathrm{mmol/L}=2{,}0\times10^{-4}\ \mathrm{mol/L}$. Delen door $c^\circ$ geeft pOH $3{,}70$. De pH is dan $14{,}00-3{,}70=10{,}30$. Als controle volgt via delen door de hydroxideconcentratie een hydroniumconcentratie van $5{,}0\times10^{-11}\ \mathrm{mol/L}$. Die is kleiner dan in neutraal water bij deze temperatuur. Beide routes geven dus dezelfde classificatie.
:::

{{ exercises: 14-018, 14-019 }}

## Hoe een meter aan zijn getal komt

Een pH-meter meet een potentiaalverschil tussen een pH-gevoelige elektrode en een referentie-elektrode. Uit dat spanningsverschil leidt het instrument via kalibratie de pH af. Bij kalibratie maak je de koppeling tussen gemeten signalen en de bekende waarden van referentieoplossingen. Twee waarden die het verwachte meetgebied begrenzen helpen vast te stellen welk signaal bij elk uiteinde hoort en hoe groot een signaalverandering per pH-stap is. De temperatuur doet ertoe voor het elektrodesignaal en voor de waarde van de referentieoplossing.

Een kleurindicator reageert op de pH doordat de protoneringstoestand en daarmee de kleur veranderen. Het zichtbare omslaggebied beslaat gewoonlijk een interval. Hoe breed dat interval effectief is hangt onder meer af van het gebruikte middel en de beoordeling van de kleur. Een gekleurd of troebel monster kan lastig te vergelijken zijn met een kleurkaart. Een indicator kan toch goed werken wanneer een ruwe indeling volstaat. Om twee bijna gelijke waarden te onderscheiden, kan een gekalibreerde meter geschikter zijn.

:::example De cijfers van een meting
Een instrument geeft voor monsters A en B pH 5,22 en 5,29. Neem voor elk monster een begrenzende onzekerheid van $0{,}08$ in pH aan. De intervallen zijn 5,14–5,30 en 5,21–5,37. Ze overlappen. Met alleen deze grenzen kun je de volgorde niet vaststellen, want de toegestane waarden kunnen gelijk zijn of in omgekeerde volgorde liggen. Als dezelfde instrumentafwijking beide metingen gelijk verschuift, kan een andere onzekerheidsanalyse van het verschil wel meer zeggen. Daarvoor heb je gegevens nodig over welke foutbijdragen worden gedeeld.
:::

{{ exercises: 14-020, 14-021 }}

## De grens van een concentratieschatting

Bij hogere ionenconcentraties verandert de lokale omgeving van geladen deeltjes merkbaar. De activiteit van een ion kan dan afwijken van de numerieke waarde van de genormaliseerde concentratie. Een nauwkeurig kalibratieresultaat en een concentratieberekening kunnen daardoor elk een andere grootheid vertegenwoordigen. Vermeld bij het vergelijken het gebruikte rekenmodel. Schrijf als de opgave daarom vraagt bijvoorbeeld op dat de activiteit is benaderd door de concentratie gedeeld door de standaardconcentratie.

Ook aan de andere kant van het concentratiegebied liggen grenzen. Bij steeds verder verdunnen van een zuur wordt de bijdrage van water relatief belangrijker. Het model waarin alle hydronium uit het zuur komt, zou uiteindelijk een pH boven de neutrale waarde voorspellen. De waterbalans geeft aan waarom die uitkomst ongeschikt is voor een oplossing waarin je alleen dit zuur met zuiver water verdunt. En 0 tot 14 is een gangbaar schaalbereik voor veel waterige monsters. De definitie als logaritme van een activiteit heeft op zichzelf geen harde grenzen bij 0 en 14.
