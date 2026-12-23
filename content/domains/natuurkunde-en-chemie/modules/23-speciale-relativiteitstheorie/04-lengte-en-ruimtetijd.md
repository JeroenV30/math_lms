## Twee uiteinden op één tijdstip

Om een stilstaande meetlat op te meten kun je het ene uiteinde markeren en enige tijd later het andere. Beide uiteinden blijven op hun plaats. Een voorbijrijdend voorwerp vraagt om een andere procedure. Als je zijn achterste en voorste uiteinde op verschillende tijdstippen markeert, meet je ook een deel van de verplaatsing tussen de markeringen. Daarom registreer je de posities in je stelsel op hetzelfde tijdstip. Een net van gesynchroniseerde klokken kan de gelijktijdige aflezingen leveren.

:::question De lengte van een wagon
Twee detectoren aan de baan leggen de posities van de uiteinden van een wagon vast. Hun klokken zijn in het baanstelsel gesynchroniseerd. De registraties hebben daar precies dezelfde tijdstempel. Zou een waarnemer die de wagon in zijn eigen stelsel opmeet deze twee registraties voor zijn lengtemeting mogen gebruiken? Wat moet hij eerst uitzoeken?
:::

De afstand tussen de uiteinden die je meet in het stelsel waarin het voorwerp stilstaat heet de **eigenlengte** $L_0$. Ligt een voorwerp evenwijdig aan zijn beweging, dan meet het andere stelsel bij gelijktijdige registraties een lengte $L=L_0/\gamma$. Dit heet **lengtecontractie**. Aan deze meting komt geen samendrukking of materiaalvervorming te pas. De meetploegen gebruiken andere gelijktijdige gebeurtenissen om te bepalen waar de uiteinden zijn. Afmetingen loodrecht op de bewegingsrichting veranderen in dit model niet. Daarom konden we in de vorige les in beide stelsels dezelfde verticale spiegelafstand gebruiken.

:::example Een modelvoertuig van veertig meter
Een modelvoertuig met een eigenlengte $L_0=40{,}0\ \text{m}$ beweegt met $0{,}800c$ ten opzichte van een meetbaan. Met $\sqrt{1-0{,}800^2}=0{,}600$ krijgt de baanploeg $L=40{,}0\ \text{m}\times0{,}600=24{,}0\ \text{m}$. De factor heeft geen eenheid en de uitkomst is kleiner dan de eigenlengte.
:::

{{ exercises: 23-016, 23-017 }}

## Van de ene coördinaat naar de andere

Noem het baanstelsel $S$. Het wagonstelsel $S'$ beweegt met snelheid $v$ langs de positieve $x$-as. Spreek af dat de oorsprongen samenvallen als de klokken bij beide oorsprongen nul aangeven. Uit de postulaten volgen de **lorentztransformaties**. Voor verschillen tussen twee gebeurtenissen langs die as hebben ze de vorm

$$
\Delta x'=\gamma(\Delta x-v\Delta t),
$$

$$
\Delta t'=\gamma\left(\Delta t-\frac{v\Delta x}{c^2}\right).
$$

Het eerste verband bevat de bekende verplaatsing $v\Delta t$ van de wagon ten opzichte van de baan en daarnaast de vermenigvuldiging met $\gamma$. In het tweede verband krijg je tijden terug. De eenheid van $v\Delta x/c^2$ is $(\text{m/s})\text{m}/(\text{m}^2/\text{s}^2)=\text{s}$. De tijdcoördinaat verandert dus ook met de plaats van de gebeurtenis. Om terug te rekenen naar $S$ gebruik je dezelfde vorm met $-v$ en wissel je de rollen van de gestreepte en ongestreepte coördinaten. Deze formules veronderstellen één constante $v$ tussen de stelsels.

Stel dat de baanploeg tegelijkertijd het achterste en voorste uiteinde van de wagon vastlegt. Dan is $\Delta t=0$ en $\Delta x=L$. Voor de wagonploeg wordt het plaatsverschil $\Delta x'=\gamma L$. De uiteinden staan voor die ploeg stil, dus is dit haar eigenlengte $L_0$, ook al hebben de gebeurtenissen in haar stelsel verschillende tijden. Daaruit volgt $L=L_0/\gamma$. Voor twee gebeurtenissen op één klok in de wagon geldt daarentegen $\Delta x'=0$. In de baanploeg geldt dan $\Delta x=v\Delta t$, waardoor de tijdtransformatie $\Delta t'=\Delta t/\gamma$ oplevert. De twee bekende meetregels volgen met verschillende voorwaarden uit hetzelfde verband.

:::example Twee flitsen die in de baan tegelijk optreden
In $S$ flitst A bij $x=0\ \text{m}$ en B bij $x=30{,}0\ \text{m}$, beide op $t=0\ \text{ns}$. De wagon gaat in positieve richting met $v=0{,}600c$. Reken B min A. Dan is $\Delta x=30{,}0\ \text{m}$, $\Delta t=0\ \text{ns}$ en $\gamma=1{,}250$. De term $v\Delta x/c^2$ is

$$
0{,}600\cdot\frac{30{,}0\ \text{m}}{0{,}300\ \text{m/ns}}
=60{,}0\ \text{ns}.
$$

De wagonploeg meet $\Delta t'=1{,}250(0-60{,}0)\ \text{ns}=-75{,}0\ \text{ns}$. Het teken zegt dat in $S'$ de gebeurtenis B vóór A valt. Als de wagon in de andere richting rijdt, keert dit teken om. Dat is een toets op de redenering, geen wijziging van de flitsen zelf.
:::

{{ exercises: 23-018, 23-019 }}

## Een tekening van gebeurtenissen

In een diagram met $x$ horizontaal en $ct$ verticaal hebben beide assen de eenheid meter. Met gelijke schaal op de assen loopt een lichtsignaal vanuit de oorsprong langs een lijn van $45^\circ$. De baan die een object door het diagram trekt heet zijn **wereldlijn**. Een stationaire klok bij de oorsprong heeft een verticale wereldlijn. De wereldlijn van de wagonklok is schuin. Haar helling hangt af van $v$ en ligt binnen de hoeken die de lichtlijnen begrenzen. De horizontale lijnen verbinden punten met dezelfde tijd in $S$. In $S'$ verbinden lichthellende tijdsneden andere punten, zoals volgt uit $\Delta t'=0$ of $c\Delta t=(v/c)\Delta x$.

![Ruimtetijddiagram met de horizontale as x in meter, de verticale as ct in meter, twee lichtlijnen door de oorsprong, de wereldlijn van de wagonklok en een lijn van gelijktijdigheid in de wagon.](/images/natuurkunde-en-chemie/m23-ruimtetijd.svg "A en B liggen horizontaal naast elkaar en zijn in het baanstelsel gelijktijdig. De schuine lijn door A geeft gebeurtenissen die in het wagonstelsel gelijktijdig zijn met A.")

Je kunt een grootheid maken die onder de overgang tussen beide stelsels wél dezelfde waarde houdt. Voor deze eendimensionale beweging schrijven we het **ruimtetijdinterval** als $I=(c\Delta t)^2-(\Delta x)^2$. Substitutie van de lorentztransformaties geeft dezelfde $I$ in beide stelsels. Als $I>0$, kan een klok met constante snelheid door beide gebeurtenissen gaan. Dan is $I=(c\Delta\tau)^2$. Als $I=0$, kan een lichtpuls de gebeurtenissen verbinden. Als $I<0$, is de afstand tussen de gebeurtenissen groter dan licht in de beschikbare tijd kan overbruggen. Je kunt voor zo'n paar een stelsel vinden waarin de gebeurtenissen gelijktijdig zijn.

{{ exercises: 23-020 }}

## Een verhaal met een tunnel

Denk aan een modelwagon die in het baanstelsel door lengtecontractie korter is dan een tunnel waarvan beide uiteinden met sensoren zijn uitgerust. Op één tijdstip in het baanstelsel bevinden de twee uiteinden van de wagon zich net binnen de tunnel. Vanuit het wagonstelsel is de tunnel juist verkort. Hoe kunnen de baanploeg en de wagonploeg registraties afspreken die met beide metingen verenigbaar zijn?

De meetploegen moeten eerst dezelfde twee lokale gebeurtenissen vergelijken. Kies in het baanstelsel twee gelijktijdige registraties bij de tunnelingang en de tunneluitgang. De wagonploeg koppelt aan die registraties verschillende tijden. Daardoor kan ze in haar stelsel op ieder tijdstip een korte tunnel meten, ook al koppelt ze in twee afzonderlijke metingen een nabij wagoneinde aan iedere tunnelsensor. Het bruikbare onderscheid loopt tussen de actuele lengte van twee voorwerpen en een verzameling tijdstempels die in een ander stelsel tegelijk zijn. Een foto hoeft geen van de twee lengtes rechtstreeks te geven. De uiteenlopende lichtlooptijden van beide voorwerpuiteinden naar de camera beïnvloeden wat op hetzelfde moment in de camera binnenkomt.

{{ exercises: 23-021 }}
