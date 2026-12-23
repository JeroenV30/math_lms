## Paden als model voor logica

Bij een bedienpaneel moeten twee aparte meldingen tegelijk aanwezig zijn voor een lamp oplicht. Hoe vertaal je die uitspraak in een werkend schema? Stel je eerst ideale contacten voor. Een gesloten contact geleidt en een open contact onderbreekt. Achter elkaar geplaatste contacten geven alleen samen doorgang. Als beide als aparte tak tussen dezelfde twee aansluitpunten lopen, is één gesloten tak genoeg. We spreken dan van schakeling in serie en parallel. Met de afspraak 1 = gesloten of doorgang kunnen we deze verbindingen lezen als AND en OR.

:::question Dezelfde voorwaarden langs een andere route
Op een paneel staat: test toegestaan én links of rechts gekozen. De tekst laat de plaats van de haakjes open. Bedenk een situatie waarin de lamp zich verschillend gedraagt bij de lezingen “toegestaan én (links of rechts)” en “(toegestaan én links) of rechts”. Teken beide ontwerpen met elk drie contacten.
:::

In het eerste ontwerp zit het toestemmingscontact vóór een vertakking. De ingang voor links stuurt het ene contact in de vertakking, rechts het andere. Alle mogelijke stroompaden gaan eerst door het toestemmingscontact. In de tweede lezing zit alleen het linker contact in serie met het toestemmingscontact. De rechter tak omzeilt het toestemmingscontact. Bij rechts gekozen en toestemming uit zijn beide ontwerpen daarom van elkaar te onderscheiden. De betekenis van “en” en “of” is dezelfde gebleven. De haakjes bepalen welke onderdelen samenwerken.

:::example Test twee uitwerkingen van een bedieningsregel
Neem drie signalen $T$ voor toestemming, $L$ voor links en $R$ voor rechts. De eis is dat zonder toestemming beide bedieningen stil blijven. Vergelijk $Y=T\land (L\lor R)$ met $Z=(T\land L)\lor R$. Kies $T=0$, $L=0$, $R=1$. Voor $Y$ bereken je eerst $L\lor R=1$, daarna $Y=0\land 1=0$. Voor $Z$ is $T\land L=0$ en daaropvolgend $Z=0\lor 1=1$. Daarmee sluit je de tweede variant uit.

Een test met $T=1$ en beide bedieningssignalen op 1 laat bij beide ontwerpen een lamp branden. Dat is een nuttige functietest, maar geen onderscheidende proef. De test zonder toestemming en met rechts gekozen geeft meer informatie over het ontwerpverschil. In een project kunnen monteurs zo gericht een bedradingsfout zoeken zonder eerst ieder contact los door te meten.
:::

{{ exercises: 08-007, 08-008 }}

## Een equivalent ontwerp vinden

Beschouw twee apparaten die elk alleen met toestemming mogen starten. Je wilt op een meetpunt één signaal hebben zodra minstens één apparaat een startverzoek mag uitvoeren. Ofwel er is toestemming én apparaat A vraagt om start, ofwel er is toestemming én apparaat B vraagt om start. In dit ideaalmodel mag je de gedeelde toestemming buiten de twee takken brengen. Dat geeft $T\land(A\lor B)$ als equivalent van $(T\land A)\lor(T\land B)$.

De gelijkwaardigheid is voor iedere invoer af te leiden door eerst naar $T$ te kijken. Bij $T=0$ is in de lange vorm elke tak 0. In de korte vorm wordt het hele resultaat 0. Bij $T=1$ komt in beide beschrijvingen $A\lor B$ tevoorschijn. Dit argument test alle acht rijen zonder ze één voor één te schrijven. Het hangt wel af van de eis dat beide takken door hetzelfde signaal $T$ gestuurd worden. Met twee toestemmingssignalen zouden de takken een verschillende uitkomst kunnen geven.

:::example Minder contacten tellen
We bouwen een van beide varianten als ideaal contactennetwerk. In de lange vorm heeft elke tak twee contacten en telt het schema in totaal $2+2=4$ contacten. Voor de korte vorm zit één toestemmingscontact vóór twee parallelle contacten. De telling is dan $1+2=3$ contacten. Je gebruikt dus 1 contact minder, terwijl de twee schema’s voor iedere stand hetzelfde antwoord op de doorgangsvraag geven.

De besparing volgt uit het aantal getekende contacten in dit model. Daarmee ken je nog geen prijs of betrouwbaarheid van een echt apparaat. De gedeelde schakelaar moet de gezamenlijke functie kunnen dragen, en fysieke eigenschappen hangen af van de onderdelen. Een eisenlijst houdt deze vragen apart. Zo kan een elektrisch ontwerper de logica eerst vereenvoudigen en daarna nagaan of de gekozen onderdelen de vereiste belasting aankunnen.
:::

{{ exercises: 08-009, 08-010 }}

## Omkeren van een samengestelde regel

Je kunt een regel ook beschrijven vanuit de gevallen die door een controle komen. Stel dat een proef alleen doorgaat als geen van twee blokkades actief is. Je kunt beide signalen afzonderlijk omkeren en met AND combineren. Een andere bouwvorm maakt eerst een signaal “er is een blokkade” met OR en keert dat resultaat om. Beide geven 1 als $A=B=0$ en leveren 0 zodra een ingang hoog is. In symbolen is $\lnot(A\lor B)$ gelijk aan $\lnot A\land\lnot B$. Deze regel behoort tot de wetten van De Morgan.

Voor de ontkenning van een AND geldt een tweede regel: $\lnot(A\land B)$ is gelijk aan $\lnot A\lor\lnot B$. De uitleg zit in de eis dat beide voorwaarden gelden. Om te ontkennen dat beide gelden is het voldoende dat minstens één voorwaarde wegvalt. Wanneer een poort onmiddellijk AND plus omkering uitvoert, heet zij NAND. De omgekeerde OR heet NOR. Zulke poorten kunnen op papier ook als twee blokken verschijnen. Welk blok je in een schema tekent, hangt onder andere af van de gekozen bibliotheek van bouwstenen.

:::example Twee regels uit elkaar houden
Een scherm moet een melding geven zodra een van twee bevestigingen ontbreekt. Definieer $A$ en $B$ als de twee ontvangen bevestigingen. Vergelijk de zin “de twee bevestigingen zijn binnen” met de gevraagde melding. Wil je het eerste signaal omkeren, dan voer je eerst $A\land B$ uit. De melding is $\lnot(A\land B)$. In een ontwerp met omgekeerde ingangen wordt dat $\lnot A\lor\lnot B$.

Kies als controle $A=0$, $B=1$. Er ontbreekt één bevestiging, dus de melding moet 1 zijn. Met een AND tussen de omgekeerde ingangen zou de melding juist 0 zijn. Die andere formule behandelt alleen het geval waarin beide bevestigingen ontbreken. Een test met twee ontbrekende bevestigingen zou de verwisseling van AND en OR in dit voorbeeld niet opsporen.
:::

## Poorten gebruiken als bouwblokken

In een schakelschema lopen signalen van uitgangen naar ingangen. Je kunt een uitgang naar meer dan één volgend blok leiden, binnen wat de fysieke bouwsteen kan aansturen. In het logische model krijgt ieder volgend blok dezelfde waarde. Dat verschilt van een contact dat als serie-element deel uitmaakt van één kring. Je kunt een logische poort zien als een component met een afspraak over haar ingangssignalen. De waarheidstabel bepaalt welk bit het onderdeel produceert. De precieze uitvoering kan daarachter verborgen blijven zolang aansluitingen, niveaus en timing aan hun specificaties voldoen.

Die abstractie maakt vergelijken mogelijk. Twee schema’s hebben dezelfde combinatorische functie als ze bij iedere invoer tot dezelfde uitvoer komen. Het tijdsverloop kan wel verschillen: een lange keten van poorten heeft meerdere afhankelijke stappen, terwijl onafhankelijke takken parallel kunnen veranderen. Bij een schakeling die aangaat zodra een grens bereikt is, onderzoek je dus eerst de tabel voor het uiteindelijke antwoord. Pas daarna beoordeel je hoeveel verwerkingstijd de ontvangende schakeling beschikbaar stelt.

{{ exercises: 08-011, 08-012 }}
