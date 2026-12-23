## Een energiebalans heeft twee mogelijke richtingen

Zet twee grote voorwerpen met verschillende temperaturen tegen elkaar, geïsoleerd van de rest van de omgeving. In een korte eerste periode gaat energie van het warme voorwerp naar het koude. Voor de eerste hoofdwet zou het teken van beide energiestromen ook omgekeerd kunnen worden: het totale bedrag blijft gelijk. Om uit te leggen waarom die omgekeerde richting niet spontaan optreedt, heb je een andere toestandsgrootheid nodig.

:::question Een machine met één warm reservoir
Een ontwerper beweert dat een machine na elke omloop terugkeert in haar begintoestand. Ze zou per omloop $500\ \text{J}$ aan één warm reservoir onttrekken en precies $500\ \text{J}$ arbeid leveren. Klopt de energiebalans? Welke meting aan de omgeving zou je toch nodig hebben voordat je deze claim aanvaardt?
:::

Entropie $S$ vergelijkt toestanden op een manier die de richting van spontane processen uitdrukt. Haar eenheid is joule per kelvin. De totale entropie van een geïsoleerd geheel kan toenemen of in de omkeerbare grens constant blijven. Een deel van dat geheel kan entropie verliezen, bijvoorbeeld een voorwerp dat warmte afgeeft. Bereken daarom steeds de som van de entropieveranderingen van de onderdelen die onderling energie uitwisselen.

Wanneer een groot reservoir bij constante temperatuur $T$ langzaam en omkeerbaar een hoeveelheid warmte $Q_{\text{res}}$ opneemt, is de entropietoename $\Delta S=Q_{\text{res}}/T$. Dezelfde verandering geldt tussen dezelfde begintoestand en eindtoestand van het reservoir, ook als het totale proces met iets anders onomkeerbaar verliep. Voor een systeem waarvan de temperatuur merkbaar varieert, mag je de totale warmte niet blindelings door één temperatuur delen. In het algemeen bereken je de entropieverandering via een omkeerbaar referentiepad met kleine bijdragen $\delta Q_{\text{rev}}/T$.

:::example Warmte door een temperatuurverschil
Twee grote reservoirs worden op temperatuur gehouden door hun grote thermische massa. Het warme reservoir heeft $T_{\text{h}}=400\ \text{K}$ en het koude $T_{\text{k}}=300\ \text{K}$. In de onderzochte tijd gaat $Q=120\ \text{J}$ van warm naar koud en verder vindt geen energieoverdracht plaats.

$$
\Delta S_{\text{h}}=\frac{-120\ \text{J}}{400\ \text{K}}=-0{,}300\ \text{J/K},\qquad
\Delta S_{\text{k}}=\frac{+120\ \text{J}}{300\ \text{K}}=+0{,}400\ \text{J/K}.
$$

$$
\Delta S_{\text{totaal}}=+0{,}100\ \text{J/K}.
$$

De energiestromen tellen op tot nul joule. De entropiesom is positief omdat dezelfde energie bij koud een grotere entropietoename geeft dan de afname bij warm. Als de overdracht zonder andere veranderingen zou omkeren, zouden beide termen van teken wisselen en zou de som negatief zijn. Juist dat verbiedt de tweede hoofdwet.
:::

{{ exercises: 08-022, 08-023 }}

## Van entropie naar omkeerbaarheid

Open in gedachten een tussenschot tussen een met gas gevulde helft en een lege helft van een stijf geïsoleerd vat. De begin- en eindtoestand van het gas kunnen dezelfde temperatuur hebben. Het gas kan na het openen de volledige ruimte innemen. Voor het grote aantal moleculen zijn er veel meer mogelijke verdelingen waarbij de beide helften ongeveer even vol zijn dan verdelingen waarbij alle moleculen links zitten.

Bij vier onafhankelijk geplaatste deeltjes in twee gelijke helften is de kans op allemaal links bij een evenwichtige verdeling $(1/2)^4=1/16$. Met honderd deeltjes wordt die kans $(1/2)^{100}$, van de orde $10^{-30}$. In een macroscopisch vat is het aantal nog veel groter. Dit gedachtevoorbeeld helpt begrijpen waarom een macroscopische terugkeer uit zichzelf uitblijft. Entropie is kwantitatief: bij even waarschijnlijke microtoestanden kun je haar schrijven als $S=k_{\text{B}}\ln\Omega$, waarin $\Omega$ het aantal microtoestanden is dat past bij de gekozen macroscopische beschrijving.

Een omkeerbaar modelproces laat zich door een oneindig kleine wijziging in de aandrijving omkeren zonder dat er netto entropie ontstaat. Een gas heel geleidelijk laten uitzetten is op zichzelf onvoldoende: als een zuiger merkbaar schuurt of warmte over een eindig temperatuurverschil stroomt, is het proces nog steeds onomkeerbaar. Het model helpt daardoor bepalen welke aanpassingen theoretisch effect hebben, zelfs als volledige omkeerbaarheid alleen als grensgeval bestaat.

{{ exercises: 08-024 }}

## Een kringproces tussen warm en koud

Een warmtemachine is een systeem waarin de werkstof na elke cyclus terugkeert naar de begintoestand. Een werkstof als een gas kan onderweg warmer worden, afkoelen, uitzetten en samentrekken. Over een hele omloop is $\Delta U=0$. Schrijf $Q_{\text{h}}>0$ voor de hoeveelheid warmte die de machine opneemt uit het warme reservoir en $Q_{\text{k}}>0$ voor de grootte van de warmteafgifte aan het koude reservoir. De netto uitgaande arbeid is dan $W_{\text{net}}=Q_{\text{h}}-Q_{\text{k}}$, met rendement $\eta=W_{\text{net}}/Q_{\text{h}}$.

In een druk-volumediagram zie je hoe de machine netto arbeid kan leveren. Uitzetting bij relatief hoge druk kan meer arbeid opleveren dan terugkeer naar het beginvolume bij lagere druk kost. Het oppervlak binnen de omloop geeft de netto geleverde arbeid voor processen die als een reeks evenwichtstoestanden zijn beschreven.

:::example Een motorbalans toetsen
Per cyclus neemt een proefmachine $900\ \text{J}$ op en staat zij $630\ \text{J}$ af. Onder de aanname dat de werkstof terugkeert in dezelfde toestand is

$$
W_{\text{net}}=900\ \text{J}-630\ \text{J}=270\ \text{J},\qquad
\eta=\frac{270\ \text{J}}{900\ \text{J}}=0{,}300.
$$

De arbeid is $30{,}0\%$ van de toegevoerde warmte. De percentages voor netto arbeid en afgegeven warmte tellen samen op tot honderd procent. Deze balans zegt nog niets over de haalbaarheid bij bepaalde temperaturen. Daarvoor heb je de beide reservoirtemperaturen nodig.
:::

{{ exercises: 08-025 }}

## De bovengrens van Carnot

De werkstof keert bij een volledige cyclus terug naar haar oorspronkelijke entropie. Als de machine alleen met twee reservoirs warmte wisselt, volgt uit de tweede hoofdwet

$$
\Delta S_{\text{reservoirs}}=-\frac{Q_{\text{h}}}{T_{\text{h}}}
+\frac{Q_{\text{k}}}{T_{\text{k}}}\ge0.
$$

Daarom moet $Q_{\text{k}}/Q_{\text{h}}\ge T_{\text{k}}/T_{\text{h}}$. Invullen in de uitdrukking voor $\eta$ geeft

$$
\eta\le\eta_{\text{Carnot}}=1-\frac{T_{\text{k}}}{T_{\text{h}}}.
$$

In de ideale Carnotcyclus verloopt de warmte-uitwisseling over twee omkeerbare isotherme stukken en veranderen de temperaturen langs twee omkeerbare adiabatische stukken. Dan is de entropiesom nul en geldt de bovengrens als gelijkheid. Wordt het temperatuurverschil kleiner, dan daalt het maximaal haalbare rendement. Zelfs een wrijvingsvrije machine moet warmte afgeven zolang het koude reservoir een positieve temperatuur heeft.

:::example De claim tegen de bovengrens houden
Een machine zou bij $T_{\text{h}}=450\ \text{K}$ en $T_{\text{k}}=300\ \text{K}$ per cyclus $600\ \text{J}$ opnemen en $240\ \text{J}$ arbeid produceren. De opgegeven energieën staan in joule en de temperaturen in kelvin. Het geclaimde rendement is $240/600=0{,}40$. De grens is $1-300/450=0{,}333\ldots$. De maximaal haalbare arbeid per cyclus is dus ongeveer $(600\ \text{J})(0{,}333)=200\ \text{J}$. De claim overschrijdt de grens met ongeveer $40\ \text{J}$. Binnen het tweereservoirmodel kan dit verschil alleen om herziening van de ingevoerde waarden of de systeembeschrijving vragen.
:::

{{ exercises: 08-026, 08-027 }}
