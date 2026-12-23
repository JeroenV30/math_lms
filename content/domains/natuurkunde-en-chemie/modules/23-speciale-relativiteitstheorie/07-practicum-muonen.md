## De onderzoeksvraag

Verklaart tijdsdilatatie waarom zoveel snelle muonen onder aan een proeftraject aankomen? Om dat uit te zoeken vergelijk je de tellingen van Frisch en Smith met twee modelvoorspellingen. De onderzoekers publiceerden in 1963 het aantal geselecteerde muonen dat hun detector opving bij de top van Mount Washington en op bijna zeeniveau in Cambridge. Het ging om aparte meetreeksen op twee locaties. Een muon uit de eerste telling wordt dus niet als individueel deeltje verder gevolgd. Het verband tussen de reeksen vraagt aannames over de inkomende hoeveelheid muonen en over hoe de detector deeltjes van vergelijkbare snelheden selecteert.

Deze tabel bevat de gemiddelden en achtergrondschattingen uit het artikel. Beide tellingen zijn uitgedrukt als aantallen per uur. De achtergrond is een schatting van registraties die niet tot de bedoelde selectie behoren. Het artikel rapporteert de onzekerheid op de netto verhouding als $0{,}021$, hoofdzakelijk statistisch. Bij de achtergronden geven de onderzoekers aparte schattingen voor systematische onzekerheden.

| Plaats | Bruto (per uur) | Achtergrond (per uur) | Netto (per uur) |
|---|---:|---:|---:|
| Mount Washington | $563\pm10$ | $13\pm2$ | $550$ |
| Cambridge | $408\pm9$ | $11\pm2$ | $397$ |

De afgelegde afstand is in de berekening ongeveer $1907\ \text{m}$. Kort na selectie boven op de berg lag de snelheid tussen $0{,}9950c$ en $0{,}9954c$. Tijdens de reis verloren de muonen energie in de lucht. Bij hun latere analyse noemen de onderzoekers een gemiddelde snelheid van ongeveer $0{,}992c$. Voor een eigen eerste schatting gebruiken we deze snelheid en $c\approx 3{,}00\times10^{8}\ \text{m/s}$. Bereken eerst de reistijd volgens de aardse klokken met $t=d/v$. De uitkomst is ongeveer $6{,}4\ \mu\text{s}$. We werken in microseconden om de reistijd rechtstreeks te kunnen vergelijken met de gemiddelde levensduur van een rustend muon, $\tau_0\approx2{,}21\ \mu\text{s}$.

{{ exercises: 23-030 }}

## Van levensduur naar voorspelling

De levensduur van één muon is onvoorspelbaar. Voor een grote groep identieke muonen past een exponentieel model. Bij gelijke verstreken eigentijd $\Delta\tau$ is de verwachte overlevingsfractie

$$
p=\exp(-\Delta\tau/\tau_0).
$$

De exponent heeft geen eenheid doordat beide tijden in dezelfde eenheid staan. Bij $\Delta\tau=0$ geeft het model $p=1$. Na één gemiddelde levensduur blijft gemiddeld een fractie $1/\mathrm e\approx0{,}37$ over. De gemiddelde levensduur betekent dus niet dat de helft na die tijd over is. Voor dit model is de halveringstijd $\tau_0\ln 2$, ongeveer $1{,}53\ \mu\text{s}$. Nogmaals eenzelfde tijdinterval laat dezelfde *fractie* van het nieuwe aantal over. Het absolute aantal dat vervalt neemt dan af.

:::example De uitkomst als er geen tijdsdilatatie was
Stel in een vergelijkingsmodel dat ieder muon tussen de hoogten dezelfde $6{,}4\ \mu\text{s}$ telt als de aardse klokken. Dan is de exponent $-6{,}4\ \mu\text{s}/(2{,}21\ \mu\text{s})\approx-2{,}90$. De overlevingsfractie wordt ongeveer $0{,}055$. Met netto $550$ tellingen per uur bovenaan levert dat ongeveer $30$ tellingen per uur beneden op, onder gelijke selectie- en telvoorwaarden. Dat is een voorspelling van het gekozen model.

Bij tijdsdilatatie met een effectieve factor $\gamma=8{,}4$ hoort $\Delta\tau\approx6{,}4\ \mu\text{s}/8{,}4=0{,}76\ \mu\text{s}$. Daarmee is de overlevingsfractie $\exp(-0{,}76/2{,}21)\approx0{,}71$. Dat geeft ongeveer $390$ tellingen per uur bij dezelfde uitgangstelling. De tekencontrole is dat een kortere eigentijd een hogere overleving oplevert. De factor $8{,}4$ is de gepubliceerde modelschatting voor deze meetgeometrie. Als je in plaats daarvan $\gamma$ uit één gemiddelde snelheid haalt, gebruik je een vereenvoudiging. De factor varieert langs het traject en hangt ook af van de geselecteerde deeltjes.
:::

{{ exercises: 23-031, 23-032 }}

## De fractie en de onzekerheid

Voor de netto verhouding nemen we teller $397$ en noemer $550$, beide in tellingen per uur. De gemeenschappelijke eenheid valt weg. De gemeten fractie is $p_{\text{gemeten}}=397/550\approx0{,}722$. Het artikel vermeldt hierbij een statistische onzekerheid van ongeveer $0{,}021$. Bij vergelijking met de verwachting van $0{,}055$ zonder tijdsdilatatie zijn dat verschillende ordes van grootte voor de verwachte tellingen beneden. Je kunt snel zien of het verschil aan afronding te wijten zou kunnen zijn. Een verschuiving van $0{,}021$ brengt $0{,}722$ nog ver boven $0{,}055$. De voorspelling met $\gamma=8{,}4$ ligt met ongeveer $0{,}71$ dicht bij de waargenomen fractie. Die vergelijking is sterker wanneer je ook de modelonzekerheid bij $\gamma=8{,}4$ meeneemt.

:::example De schaal van de statistische onzekerheid
Veronderstel ter illustratie onafhankelijke statistische onzekerheden van $9$ en $10$ tellingen per uur bij de twee netto aantallen. De verhoudingen $9/397\approx0{,}023$ en $10/550\approx0{,}018$ zijn hun relatieve onzekerheden. Je kunt de twee kwadrateren, optellen en de wortel nemen. De gezamenlijke relatieve onzekerheid is dan ongeveer $0{,}029$. Vermenigvuldig met de netto verhouding. Dat levert $0{,}722\times0{,}029\approx0{,}021$. Het getal heeft geen eenheid, net als de fractie. Deze controle gaat alleen over de gekozen statistische bijdragen. Een veranderende gevoeligheid van de detector kan bijvoorbeeld de twee netto tellingen ongelijk beïnvloeden.
:::

{{ exercises: 23-033 }}

## Van gemeten fractie naar klokfactor

Als je uit $p$ wilt afleiden welke tijd de muonen hebben geteld, neem je de natuurlijke logaritme van de vergelijking voor $p$. De uitkomst is $\Delta\tau=-\tau_0\ln p$. Met $0{,}722$ geeft dit ongeveer $0{,}72\ \mu\text{s}$. De factor tussen $6{,}4\ \mu\text{s}$ en deze eigentijd is ongeveer $8{,}9$. Bij $p=0{,}701$ levert hetzelfde model ongeveer $8{,}2$ op voor de factor en bij $p=0{,}743$ ongeveer $9{,}7$. De grenzen zijn een gevoeligheidscheck waarbij je alleen de opgegeven statistische onzekerheid in $p$ gebruikt. Een verandering van de afstand, selectie of snelheid is er nog niet in verwerkt.

De auteurs rapporteerden $\gamma_{\text{gemeten}}=8{,}8\pm0{,}8$ en een effectieve modelvoorspelling van $8{,}4\pm2$. Je vindt met onze vereenvoudigde berekening dezelfde schaal. Het artikel geeft aan dat de nauwkeurigheid van de gemeten factor vermoedelijk beperkt werd door extra systematische effecten, waaronder drift van de elektronica. De modelonzekerheid hangt onder meer samen met het snelheidsverloop en de selectie van de gedetecteerde muonen. De data steunen dus tijdsdilatatie op deze schaal en onderscheiden de twee voorgestelde modellen. Voor een preciezere toets zou je ook die andere bijdragen in de vergelijking moeten brengen.

{{ exercises: 23-034 }}

## Een meetontwerp met beschikbare data

:::challenge Hoe maak je twee locaties vergelijkbaar?
Ontwerp een vervolgonderzoek op papier waarbij je alleen reeds verzamelde tellingen van een onderzoeksinstituut analyseert. Kies twee hoogten en beschrijf welke kolommen je bij de metingen nodig hebt om een overlevingsfractie en haar onzekerheid te schatten. Geef aan hoe je met op beide locaties dezelfde selectie en een aparte achtergrondschatting omgaat. Beschrijf hoe je onderzoekt of de opstelling in een reeks gevoeliger werd en waarom het helpt om meer dan één keer tussen de hoogten te wisselen. Benoem ook welke uitkomst, uitgedrukt als voorspelde fractie, jouw twee modellen voldoende ver uiteen laat liggen voor een zinvolle vergelijking.
:::

Bij de uitwerking kun je beginnen met tijdstempels, meetduren, geselecteerde aantallen, achtergrondruns en informatie over de snelheid per locatie. Tellingen vergelijken vraagt dezelfde eenheid en vergelijkbare selectie. Een kalibratiesignaal op vaste tijdstippen kan een trend in gevoeligheid zichtbaar maken. Een afwisseling van locaties helpt om een verandering in de loop van de dag of tussen meetdagen van een hoogte-effect te onderscheiden. Geef vooraf aan welke afwijking voor je instrument nog onderscheidbaar is. Daarmee maak je jouw conclusie ook controleerbaar als de uitkomst dicht bij een van beide verwachtingen valt.
