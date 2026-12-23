## Wanneer een constante samenstelling dynamisch is

Neem in gedachte een vat waarin A kan overgaan in B en B weer kan teruggaan in A. De oplossing is goed gemengd en tijdens de meting blijven temperatuur en volume gelijk. Je brengt bij het begin alleen A in. Wanneer er B ontstaat, wordt de terugreactie mogelijk en neemt haar snelheid in dit eenvoudige model toe. Tegelijkertijd is er minder A over en neemt de heengaande snelheid af. Op een gegeven moment zijn de twee snelheden aan elkaar gelijk. Op macroscopische schaal blijft de samenstelling dan constant. Op de schaal van deeltjes blijven er omzettingen in beide richtingen plaatsvinden.

:::question Wat is precies gelijk?
Stel dat van iedere vier deeltjes één in vorm A en drie in vorm B voorkomt. Kan die verdeling een evenwicht zijn? Denk aan een geval waarin A per deeltje gemakkelijker in B wordt omgezet dan B in A.
:::

:::example Een vat met ongelijke concentraties
Neem een eenvoudig eerste-ordemodel voor elke richting met $k_\rightarrow=0{,}30\ \text{s}^{-1}$ en $k_\leftarrow=0{,}10\ \text{s}^{-1}$. Bij $[\mathrm{A}]=2{,}0\ \text{mmol/L}$ en $[\mathrm{B}]=6{,}0\ \text{mmol/L}$ is de vormingssnelheid van B gelijk aan $0{,}30\ \text{s}^{-1}\cdot 2{,}0\ \text{mmol/L}=0{,}60\ \text{mmol/(L·s)}$. Het B-verbruik bedraagt $0{,}10\ \text{s}^{-1}\cdot 6{,}0\ \text{mmol/L}=0{,}60\ \text{mmol/(L·s)}$. Netto is de concentratieverandering nul. De snelheidsconstante naar B is drie keer groter, zodat één deel A en drie delen B elkaar qua bruto snelheden in balans houden.
:::

{{ exercises: 15-014, 15-015 }}

## Een quotiënt voor de huidige samenstelling

Beschouw een gegeven omkeerbare reactie $a\mathrm{A}+b\mathrm{B}\rightleftharpoons c\mathrm{C}+d\mathrm{D}$. Het **reactiequotiënt** $Q$ voor een willekeurige samenstelling schrijft de producten van de geschreven reactie boven de streep en de reactanten eronder. De coëfficiënten bepalen de machten. Om de verhouding dimensieloos te maken gebruik je **activiteiten**, relatieve waarden ten opzichte van een standaardtoestand. In een voldoende verdunde oplossing benader je de activiteit van een opgeloste stof X met $x_\mathrm{X}=[\mathrm{X}]/c^\circ$, waarin $c^\circ=1\ \text{mol/L}$. Voor een ideaal gas benader je de activiteit met $p_\mathrm{X}/p^\circ$ met $p^\circ=1\ \text{bar}$. Dat zijn twee benaderingen voor verschillende fasen. Gebruik de bij het model genoemde grootheden. De nauwkeurigheid verslechtert als interacties tussen deeltjes belangrijk worden.

$$
Q=\frac{x_\mathrm{C}^{c}x_\mathrm{D}^{d}}{x_\mathrm{A}^{a}x_\mathrm{B}^{b}}
$$

Wanneer de reactie bij de genoemde temperatuur in evenwicht is, bereikt $Q$ de waarde $K$, de evenwichtsconstante. Schrijf je de vergelijking in omgekeerde richting, dan verwissel je teller en noemer en wordt de constante $1/K$. Als je alle coëfficiënten verdubbelt, wordt de constante $K^2$. Geef daarom altijd de richting en de schrijfwijze van de reactie die bij de constante hoort.

:::example Concentraties invullen met machten
Voor de modelreactie $2\mathrm{A}\rightleftharpoons\mathrm{B}$ meet je in een verdunde evenwichtsoplossing $[\mathrm{A}]=20{,}0\ \text{mmol/L}$ en $[\mathrm{B}]=2{,}00\ \text{mmol/L}$. Deel beide concentraties door $c^\circ=1\,000\ \text{mmol/L}$. De relatieve waarden zijn $0{,}0200$ en $0{,}00200$. Het quotiënt is $K=0{,}00200/(0{,}0200)^2=5{,}00$. De verhouding van de concentraties zelf is $0{,}100$. De twee uitkomsten verschillen doordat het reactiequotiënt de concentratie van A kwadrateert na normalisering. Invullen in $x_\mathrm{B}=Kx_\mathrm{A}^2$ levert opnieuw $x_\mathrm{B}=0{,}00200$ en controleert de rekensom.
:::

Bij een zuivere vaste stof of zuivere vloeistof die als aparte fase aanwezig blijft is de activiteit in deze modellen één. Zo'n factor verandert het quotiënt niet. Als de fase geheel verdwijnt, is de situatie anders en moet je nagaan welk evenwicht nog mogelijk is. Bij een oplossing van een stof in een vloeistof is de opgeloste stof geen aparte zuivere fase en telt haar activiteit wel mee.

{{ exercises: 15-016, 15-017, 15-018 }}

## Q voorspelt de richting van de netto-omzetting

Als $Q<K$ verloopt de nettoverandering in de geschreven richting. Voor een gesloten systeem met alleen deze reactie nemen de hoeveelheden product dan toe en die van de reactanten af. Hierdoor groeit $Q$ bij vaste temperatuur en volume naar $K$. Bij $Q>K$ krijg je de omgekeerde nettoreactie. Bij $Q=K$ is het verschil tussen de heen- en teruggaande snelheden nul. Het verschil tussen $Q$ en $K$ levert op zichzelf geen tijdschaal.

:::example Uit een verhouding de eindconcentraties berekenen
In het model $\mathrm{A}\rightleftharpoons\mathrm{B}$ met $K=3{,}0$ bedraagt de totale concentratie $8{,}0\ \text{mmol/L}$. De verhouding $Q=[\mathrm{B}]/[\mathrm{A}]$ is bij gelijke standaardeenheden al dimensieloos. Begint het vat op $4{,}0\ \text{mmol/L}$ A en $4{,}0\ \text{mmol/L}$ B, dan is $Q=1{,}0$. Omdat $1{,}0<3{,}0$ neemt de hoeveelheid B netto toe. In evenwicht is $[\mathrm{B}]=3{,}0[\mathrm{A}]$. Uit de stoffenbalans volgt $4{,}0[\mathrm{A}]=8{,}0\ \text{mmol/L}$. Dan is $[\mathrm{A}]=2{,}0\ \text{mmol/L}$ en $[\mathrm{B}]=6{,}0\ \text{mmol/L}$. De som is nog $8{,}0\ \text{mmol/L}$ en de verhouding is $3{,}0$. Beide controles horen bij de oplossing.
:::

{{ exercise: 15-019 }}

## Wat een stationaire fabriekstoestand anders maakt

Een open systeem kan een constante samenstelling behouden doordat materiaal continu binnenkomt en wegstroomt. In dat geval kunnen er netto reacties blijven verlopen, gecompenseerd door aanvoer en afvoer. Een constante concentratie heet dan een stationaire toestand. Een intact en afgesloten vat bij vaste temperatuur heeft geen zulke tegenstroom. In dat vat kun je het bestaan van een evenwicht onderzoeken door vanuit verschillende startsamenstellingen naar de verhoudingen aan het eind te kijken. Om een netto omzetting aan te tonen helpt het om behalve het vat ook de ingaande en uitgaande stromen te meten.
