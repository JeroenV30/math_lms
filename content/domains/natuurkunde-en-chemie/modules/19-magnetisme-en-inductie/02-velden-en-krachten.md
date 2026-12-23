## Een stroom heeft een richtingspatroon

Een kompas zonder andere nabije magneet draait met zijn noordpunt ongeveer naar het magnetische noorden. Vlak bij een rechte stroomdraad voegt zich bij het aardveld een nieuw veld. Laat je in gedachten een reeks kompassen in een vlak loodrecht op een lange draad zien, dan wijzen ze onder invloed van alleen het draadveld langs cirkels om de draad. Elke naald geeft de richting van $\vec B$ op haar eigen plek aan. Buiten de getekende cirkels is het veld eveneens aanwezig. De lijnen laten een patroon zien dat tussen de lijnen doorloopt.

:::question Een draad van boven gezien
Je kijkt van boven op de doorsnede van een verticale draad. De conventionele stroom komt op je af. Hoe wijst het draadveld rechts van de draad? Wat verandert als je het kompas naar links van de draad verplaatst? Gebruik desgewenst eerst een pijl voor elk van je twee voorspellingen.
:::

Richt bij de **rechterhandregel voor een draad** je duim langs de conventionele stroom. Je gekromde vingers geven de richting langs de veldlijnen. Een stroom naar je toe wordt in een doorsnede getekend als een punt. Denk aan de punt van een pijl. Het veld loopt dan tegen de klok in. Rechts naast de doorsnede wijst het omhoog op de bladzijde, links omlaag. Voor een stroom van je af teken je een kruisje, zoals de veren achter op een wegvliegende pijl.

Bij een lang, dun en recht stuk draad met een constante stroom $I$ heeft het veld in lucht op loodrechte afstand $r$ bij benadering grootte $B=\mu_0 I/(2\pi r)$. Voor de berekeningen hier volstaat $\mu_0/(2\pi)\approx 2{,}0\times10^{-7}\ \mathrm{T\cdot m/A}$. Bij verdubbeling van de afstand halveert het veld van de draad. De geometrie verklaart deze verhouding. Over een cirkel om de draad is $B$ overal even groot. Het product van $B$ met de omtrek $2\pi r$ hangt volgens de magnetostatische wet van Ampère af van de omsloten stroom. In een echt circuit moet die stroom terugkeren. De benadering werkt in de buurt van een lang recht segment wanneer uiteinden en teruggeleider voldoende ver weg liggen.

:::example Een zwak veld naast een draad
De stroom door een lang recht modelsegment is $2{,}5\ \mathrm{A}$. Een sensor staat op $5{,}0\ \mathrm{cm}=0{,}050\ \mathrm{m}$ van de draadas. De verhouding $I/r$ is $50\ \mathrm{A/m}$. Daarmee is $B$ ongeveer $1{,}0\times10^{-5}\ \mathrm{T}$, of $10\ \mathrm{\mu T}$. In de vermenigvuldiging vallen ampère en meter weg. Het resultaat is een klein veld dat je van een achtergrondveld moet onderscheiden. Op $10{,}0\ \mathrm{cm}$ zou de draad ongeveer de helft bijdragen. Een verschilmeting met omgekeerde stroom helpt om de constante achtergrond van de draadbijdrage te scheiden.
:::

{{ exercises: 19-001, 19-002 }}

## De magnetische kracht op een lading

Neem een positief geladen testdeeltje dat een bekende snelheid $\vec v$ heeft in een veld $\vec B$. De magnetische kracht is $q\,\vec v\times\vec B$. Dit kruisproduct levert een kracht loodrecht op beide vectoren. De rechterhandregel voor het kruisproduct geeft de richting die geldt bij positieve lading. Je kunt je wijsvinger langs $\vec v$ en je middelvinger langs $\vec B$ richten. Je duim wijst dan langs $\vec v\times\vec B$. Bij een negatieve lading draai je die uitkomst om. De grootte van de kracht is altijd positief of nul.

$$
F_{\mathrm{m}}=|q|vB\sin\theta
$$

De hoek $\theta$ ligt tussen de snelheid en het veld. Bij beweging langs het veld of recht ertegenin is $\sin\theta=0$. Bij loodrechte beweging bereikt de kracht voor gegeven $q$, $v$ en $B$ haar maximale grootte. De formule beschrijft het magnetische deel van de Lorentzkracht. Als er ook een elektrisch veld $\vec E$ aanwezig is, komt de elektrische term $q\vec E$ erbij. Een stilstaand deeltje kan daardoor een elektrische kracht voelen in een situatie waarin de magnetische kracht nul is.

:::example Van picocoulomb tot nanonewton
Een positief geladen modeldeeltje heeft $q=4{,}0\ \mathrm{pC}=4{,}0\times10^{-12}\ \mathrm C$. Het beweegt met $2{,}0\times10^4\ \mathrm{m/s}$ loodrecht op een veld van $0{,}15\ \mathrm T$. Eerst geeft $qv=8{,}0\times10^{-8}\ \mathrm{A\cdot m}$, want $\mathrm C=\mathrm{A\cdot s}$. Vermenigvuldigen met $B$ geeft $1{,}2\times10^{-8}\ \mathrm N=12\ \mathrm{nN}$. Hier gebruik je $\mathrm T=\mathrm{N/(A\cdot m)}$. Bij halvering van de veldsterkte zou het resultaat $6{,}0\ \mathrm{nN}$ zijn. Beide uitkomsten gelden op het moment dat de gegeven snelheid en richting optreden.
:::

{{ exercises: 19-003, 19-004 }}

## Afbuigen zonder sneller te worden

Op ieder tijdstip is de magnetische kracht loodrecht op de snelheid van een vrij deeltje. Tijdens een heel kleine verplaatsing is de verplaatsingsrichting vrijwel die van de snelheid. De magnetische kracht doet daarom geen arbeid op het deeltje. In een homogeen veld en zonder andere krachten verandert de kinetische energie niet. Bij een beginbeweging loodrecht op het veld ontstaat een cirkel. Begin je onder een schuine hoek, dan blijft ook een snelheidscomponent langs het veld behouden en krijg je een schroeflijn. Een elektrisch veld kan de kinetische energie wel veranderen.

Voor een cirkelbaan combineer je $F_{\mathrm m}=|q|vB$ met de benodigde middelpuntzoekende kracht $mv^2/r$. Na het wegdelen van één factor $v$ volgt $r=mv/(|q|B)$. Een zwaarder deeltje buigt bij dezelfde snelheid en lading minder sterk af. Een grotere veldsterkte maakt de baan juist krapper. De richting van de kromming vertelt, bij bekende bewegings- en veldrichting, welk ladingsteken het deeltje heeft. Uit alleen de baanstraal bepaal je de verhouding van impuls tot ladingsgrootte. Voor een afzonderlijke massa heb je aanvullende gegevens nodig.

:::example Een cirkelbaan op centimeterschaal
Een vereenvoudigd meetmodel geeft $m=2{,}0\times10^{-26}\ \mathrm{kg}$, $v=8{,}0\times10^4\ \mathrm{m/s}$ en $|q|=3{,}2\times10^{-19}\ \mathrm C$. Het veld loodrecht op de snelheid is $0{,}25\ \mathrm T$. De impuls is $1{,}6\times10^{-21}\ \mathrm{kg\cdot m/s}$. De factor $|q|B$ is $8{,}0\times10^{-20}\ \mathrm{kg/s}$. Hun verhouding is $0{,}020\ \mathrm m$, dus $2{,}0\ \mathrm{cm}$. De meter blijft over na delen. De straal wordt groter bij een grotere impuls, zoals je verwacht voor een baan die bij dezelfde kracht minder snel van richting verandert.
:::

{{ exercises: 19-005, 19-006 }}

## Van een lading naar een draad

Een stukje draad in een extern magneetveld bevat ladingsdragers met een gemiddelde drift. Voor een recht stuk met lengte $\ell$ in een homogeen veld krijg je uit de optelsom van de krachten de grootte $F=I\ell B\sin\theta$. De hoek ligt nu tussen de conventionele stroomrichting en $\vec B$. Als de dragers elektronen zijn, keert hun negatieve lading de richting van hun driftbijdrage om. De kracht op de draad volgt daardoor de conventionele stroomrichting in de rechterhandregel, ook als het geleidingsmechanisme uit bewegende elektronen bestaat.

Bekijk twee lange evenwijdige draden. Iedere draad maakt op de plaats van de andere een veld. Laat beide conventionele stromen langs dezelfde kant lopen. De veldrichting van de ene draad en de stroomrichting van de andere leveren samen een kracht naar de eerste draad. Na omkering van één stroom wijst die kracht naar buiten. Dit patroon geeft de aantrekkingskracht of afstoting tussen de geleiders. Hetzelfde principe geeft tegengestelde krachten op de parallelle zijden van een stroomlus in een passend extern veld. De krachten kunnen samen een draaimoment geven. Dat is het mechanische vertrekpunt van een elektromotor.

Bij een krachtmeting op een draad wil je weten welk stuk in het veld staat. Als de rechte draad verder doorloopt buiten de magneet, kun je de totale draadlengte alleen gebruiken wanneer het veld over die hele lengte dezelfde waarde en richting heeft. In een echt veld is de randzone geleidelijk. Een meting buiten het midden van de poolopening kan daarom afwijken van de eenvoudigste berekening. Ook de stromen in toevoerdraden en mechanische krachten op bevestigingen verdienen aandacht wanneer het verwachte effect klein is.

{{ exercise: 19-007 }}
