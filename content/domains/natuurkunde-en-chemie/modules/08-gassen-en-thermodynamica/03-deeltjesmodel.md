## Een kracht opgebouwd uit botsingen

Op de wand van een gevulde ballon komen tijdens één drukmeting zeer veel deeltjes aan. De sensor registreert daardoor een vrijwel constante gemiddelde kracht.

:::question Dezelfde temperatuur, andere deeltjes
Twee even grote afgesloten vaten bevatten elk evenveel deeltjes. In het ene zit helium, in het andere argon. De vaten hebben dezelfde temperatuur. Welk gas oefent volgens het idealegasmodel de grootste druk uit? Wat verwacht je voor de snelheid van een typisch deeltje?
:::

In het model beweegt een deeltje tussen botsingen met constante snelheid. Bij een elastische botsing tegen een vlakke, vaste wand keert de snelheidscomponent loodrecht op het oppervlak om. De grootte van die component blijft gelijk. De componenten in het vlak van de wand veranderen bij de geïdealiseerde botsing niet. Als het deeltje met $v_x$ naar de wand vliegt, verandert zijn impulscomponent van $mv_x$ naar $-mv_x$. De wand ontvangt een tegengestelde impulsverandering met grootte $2m|v_x|$. De gemiddelde kracht is vervolgens de totale overgedragen impuls per tijd.

:::example Eén deeltje in een modeldoos
Neem een modeldeeltje met $m=5{,}0\times10^{-26}\ \text{kg}$ en een snelheidscomponent $v_x=400\ \text{m/s}$. De evenwijdige tegenoverliggende wanden liggen $0{,}20\ \text{m}$ uit elkaar. We verwaarlozen botsingen met andere deeltjes. Welke gemiddelde kracht oefent dit deeltje uit op één van die twee wanden?

De impuls per botsing is $2m|v_x|=4{,}0\times10^{-23}\ \text{kg·m/s}$. Tussen twee treffers op dezelfde wand reist het deeltje in de $x$-richting heen en weer. De tijd is $2(0{,}20\ \text{m})/(400\ \text{m/s})=1{,}0\times10^{-3}\ \text{s}$. De gemiddelde kracht bedraagt dus

$$
F=\frac{4{,}0\times10^{-23}\ \text{kg·m/s}}{1{,}0\times10^{-3}\ \text{s}}=4{,}0\times10^{-20}\ \text{N}.
$$

De kracht is uiterst klein, passend bij de geringe massa. Een macroscopische druk vergt een groot aantal van zulke gebeurtenissen. Voor echte lucht gebruiken we de verdeling van snelheidscomponenten; het ene gekozen deeltje beschrijft alleen het botsingsmechanisme.
:::

{{ exercises: 08-008, 08-009 }}

## Van een modeldoos naar een gaswet

Voor een doos met lengte $L$ loodrecht op het meetvlak draagt één modeldeeltje gemiddeld $mv_x^2/L$ bij aan de kracht op die wand. De factor $v_x$ komt tweemaal voor: één keer bepaalt hij de impuls per botsing, de tweede keer bepaalt hij hoe vaak er een botsing plaatsvindt. Tel je de bijdragen van $N$ deeltjes en deel je door de oppervlakte $A$, dan krijg je $p=Nm\langle v_x^2\rangle/V$, want $LA=V$.

In een rustend gas in evenwicht is er geen voorkeursrichting voor de deeltjesbeweging. De gemiddelde kwadraten van de drie componenten zijn dan gelijk. Elk is een derde van het gemiddelde van $v^2=v_x^2+v_y^2+v_z^2$. Dit geeft de verbinding

$$
pV=\frac{1}{3}Nm\langle v^2\rangle
=\frac{2}{3}N\langle E_{\text{kin,trans}}\rangle.
$$

De hoekhaken betekenen dat je gemiddelde waarden neemt over de deeltjes. De gemiddelde snelheid als vector kan nul zijn terwijl de gemiddelde waarde van het snelheidskwadraat groot is. Alle willekeurige richtingen heffen elkaar in het eerste gemiddelde op. Kwadrateren vóór het middelen houdt juist de bewegingsbijdrage van alle deeltjes vast. Voor een gas dat als geheel stroomt, is de thermische beweging de beweging ten opzichte van het lokale gasgemiddelde.

{{ exercises: 08-010, 08-011 }}

## Temperatuur geeft een gemiddelde energie

Je kunt de gaswet schrijven als $pV=Nk_{\text{B}}T$. Hier is $k_{\text{B}}\approx1{,}381\times10^{-23}\ \text{J/K}$ de constante van Boltzmann. Omdat $N=nN_{\text{A}}$ met de constante van Avogadro $N_{\text{A}}$, geldt $R=N_{\text{A}}k_{\text{B}}$. Combineer je de twee uitdrukkingen voor $pV$, dan volgt $\langle E_{\text{kin,trans}}\rangle=\tfrac{3}{2}k_{\text{B}}T$. Bij dezelfde temperatuur hebben heliumatomen en argonatomen dus dezelfde gemiddelde translatie-energie. Helium heeft per atoom een kleinere massa en moet gemiddeld een groter snelheidskwadraat hebben om op die energie uit te komen. In beide vaten is $N/V$ gelijk, en daarmee ook $p$.

De karakteristieke snelheid $v_{\text{rms}}=\sqrt{\langle v^2\rangle}$ heet de kwadratisch gemiddelde snelheid. Je leidt haar rechtstreeks uit $T$ en de molecuulmassa af. Het is een maat voor de hele verdeling van snelheden.

:::example Twee atoomsoorten vergelijken
Voor een modelvergelijking gebruiken we bij $T=300\ \text{K}$ een heliumatoommassa $m_{\text{He}}\approx6{,}64\times10^{-27}\ \text{kg}$ en een argonatoommassa $m_{\text{Ar}}\approx6{,}63\times10^{-26}\ \text{kg}$. De massa's en temperatuur zijn al in SI. De karakteristieke snelheid volgt uit $m\langle v^2\rangle=3k_{\text{B}}T$. Voor helium vind je

$$
v_{\text{rms,He}}=
\sqrt{\frac{3(1{,}381\times10^{-23}\ \text{J/K})(300\ \text{K})}{6{,}64\times10^{-27}\ \text{kg}}}
\approx1{,}37\times10^3\ \text{m/s}.
$$

Onder de wortel staat $\text{J/kg}=\text{m}^2/\text{s}^2$. Voor argon verandert alleen de massa. De snelheidsverhouding is

$$
\frac{v_{\text{rms,He}}}{v_{\text{rms,Ar}}}
=\sqrt{\frac{6{,}63\times10^{-26}\ \text{kg}}{6{,}64\times10^{-27}\ \text{kg}}}\approx3{,}16.
$$

Daaruit volgt $v_{\text{rms,Ar}}\approx433\ \text{m/s}$. Een factor tien in massa geeft een factor ongeveer drie in snelheid. De ordegrootte van honderden tot ruim duizend meter per seconde zegt iets over individuele beweging. Een heliumballon als geheel beweegt veel trager doordat de atoomsnelheden grotendeels willekeurig zijn gericht.
:::

{{ exercises: 08-012, 08-013 }}

## Interne energie en wat een thermometer mist

Voor een ideaal, eenatomig gas telt de interne energie $U$ in dit model uitsluitend de willekeurige translatie van de atomen op. Als het gas in rust is en de hoeveelheid gesloten blijft, is $U=\tfrac{3}{2}nRT$. Verwarm je dat gas met $20\ \text{K}$, dan volgt de energietoename uit het aantal mol en de temperatuurverandering. Het volume mag onderweg veranderen. Bij dezelfde begin- en eindtemperatuur verschilt de verandering van $U$ niet tussen een stijf vat en een zuiger.

Voor meeratomige moleculen kunnen rotatie en vibratie bijdragen aan de interne energie. Twee ideale gassen met evenveel moleculen en dezelfde temperatuur hebben dezelfde gemiddelde translatie-energie per deeltje, terwijl de totale interne energie kan verschillen doordat de soorten andere interne bewegingsvormen hebben. Bij een reëel gas kan bovendien de onderlinge potentiële energie veranderen wanneer je de deeltjes dichter op elkaar brengt. Gebruik de eenatomige formule daarom pas nadat het type gas en de modelaannamen zijn vastgesteld.

:::example Opwarming bij constant volume
In een stijf vat zit $0{,}500\ \text{mol}$ van een ideaal eenatomig gas. Het gas warmt op van $300\ \text{K}$ naar $320\ \text{K}$. Hoeveel verandert $U$? Hier is $\Delta T=+20\ \text{K}$ en we gebruiken $U_2-U_1=\tfrac32 nR(T_2-T_1)$:

$$
\Delta U=\tfrac32(0{,}500\ \text{mol})(8{,}314\ \text{J/(mol·K)})(20\ \text{K})
\approx+1{,}25\times10^2\ \text{J}.
$$

De mol en kelvin vallen weg. Per mol per kelvin heb je ongeveer $12{,}5\ \text{J}$ nodig, en het product van hoeveelheid stof en temperatuurverschil is $10\ \text{mol·K}$. Dat geeft dezelfde orde van grootte. De positieve waarde past bij een toename van de gemiddelde atoomenergie.
:::

{{ exercises: 08-014 }}
