## Dezelfde invoer, een andere uitvoer

Bij een testpaneel laat een controleur een meting uitvoeren. Een lamp geeft het resultaat. De controleur moet tijd hebben om het lampje te lezen terwijl het meetpunt alweer verandert. Stel dat bij de eerste proef een goed resultaat verschijnt en bij de tweede een afkeur. Na afloop is het meetsignaal in beide gevallen terug op 0. Het paneel moet toch kunnen laten zien welke uitkomst bij de meest recente proef hoorde. Dat is een andere ontwerpeis dan een lamp die aan een combinatorische opteller hangt en met de actuele waarden blijft veranderen.

:::question Wanneer moet de lamp kunnen veranderen?
Stel dat je de meetsensor rechtstreeks aan de lamp koppelt en de operator die op een willekeurig moment leest. Hoe kun je twee proeven bedenken die uiteindelijk in dezelfde stand van de sensor eindigen, maar verschillende correcte lampstanden vragen? Geef bij beide proeven aan wanneer je het resultaat wilt overnemen.
:::

Een combinatorische functie met deze sensor als enige invoer zou in beide eindtoestanden dezelfde uitkomst geven. Om de twee proeven uit elkaar te houden heeft de schakeling een interne toestand nodig. Je kunt die toestand voorstellen als een extra bit $Q$. Bij elk moment waarop de schakeling moet reageren, vraag je hoe de actuele invoer en de huidige waarde van $Q$ samen de volgende waarde bepalen. Zo’n beschrijving heet sequentiële logica.

:::example Een toestandsregel lezen
Een oefenpaneel houdt een bit bij dat onthoudt of een proef ooit is geslaagd sinds het paneel gestart is. We nemen $Q=0$ aan bij de start en berekenen de volgende toestand op ieder meetmoment als $Q_{\text{nieuw}}=Q\lor M$. De meting $M$ is 1 bij slagen. Stel dat de reeks metingen $0,1,0$ is. Na de eerste meting blijft de waarde 0. Na de tweede wordt ze 1. Na de derde blijft ze 1 doordat $1\lor0=1$.

Controleer waarom je hier de huidige waarde van $Q$ moet kennen. Bij de eerste en derde meting is $M=0$. De gewenste uitkomsten verschillen doordat het resultaat van de tweede meting nog doorwerkt. Dit paneel beantwoordt de vraag of ooit een proef is geslaagd. Voor het onthouden van uitsluitend de laatste proef geldt een andere toestandsregel.
:::

{{ exercises: 08-019, 08-020 }}

## Terugkoppeling kan een bit bewaren

Een element dat een bit bewaart, kan daarvoor terugkoppeling gebruiken. Denk aan twee NOR-poorten waarvan de uitgang telkens naar een ingang van de andere loopt. De twee overige ingangen zijn externe commando’s. Staan beide commando’s op 0, dan werkt elke NOR als een omkeerder van de teruggekoppelde waarde. De uitgangen kunnen stabiel op $Q=1$ en $\bar Q=0$ staan. Ze kunnen ook stabiel op $Q=0$ en $\bar Q=1$ staan. Beide paren voldoen aan dezelfde poortregels met dezelfde externe invoer. Welk paar geldt, hangt af van wat eerder met het circuit is gebeurd.

Zo’n bouwvorm heet een SR-latch. Kies de benaming zo dat de eerste poort $Q=\lnot(R\lor\bar Q)$ vormt en de tweede $\bar Q=\lnot(S\lor Q)$. Een puls op $S$ bij $R=0$ dwingt $\bar Q$ naar 0 en daarmee $Q$ naar 1. Een puls op $R$ bij $S=0$ dwingt $Q$ naar 0. Zodra beide externe ingangen weer 0 zijn, blijft de ingestelde stand bewaard zolang de schakeling gevoed wordt.

Als beide commando’s tegelijk 1 zijn, dwingen ze beide uitgangen naar 0. Daarmee vervalt tijdens die combinatie de afspraak dat de uitgangen tegengesteld zijn. Wanneer beide commando’s vervolgens tegelijk wegvallen, kan de uiteindelijke stand afhangen van kleine vertragingen. Een ontwerp dat op één bepaalde uitkomst rekent, moet die invoersituatie vermijden. Dit voorbeeld laat ook zien waarom je niet aan alle terugkoppeling automatisch één bruikbare toestand kunt toekennen. Je moet de poortregels én de toegestane stuursignalen onderzoeken.

## Een flipflop schrijft op een klokflank

Een **D-flipflop** heeft een gegevensingang $D$, een klokingang en een uitgang $Q$. Voor het type dat op een stijgende klokflank reageert, bepaalt de overgang van de klok van 0 naar 1 wanneer de gegevens worden overgenomen. In het ideale model geldt op die flank $Q_{\text{nieuw}}=D$. Tussen zulke flanken houdt $Q$ zijn waarde. Een latch kan bij een bepaald **niveau** van een stuursignaal zichtbaar met de ingang mee veranderen. Bij een flankgestuurde flipflop heb je daarentegen één vast schrijfgebeuren per actieve overgang.

:::example Het tijdverloop volgen
Neem een D-flipflop die op een stijgende flank vastlegt en start met $Q=0$. De klok is aanvankelijk laag. Vlak voor de eerste stijgende flank is $D=1$ en blijven de signalen voldoende lang stabiel. Daarna staat $Q$ op 1. Terwijl de klok hoog blijft, gaat $D$ terug naar 0. Dat geeft geen nieuwe schrijfgebeurtenis, dus $Q$ blijft 1. Ook als de klok daalt, blijft de uitgang staan. Op de volgende stijgende flank is $D=0$, zodat $Q$ dan naar 0 gaat.

Controleer je redenering door eerst alle stijgende flanken op een tijdbalk te markeren. Lees $D$ op die gemarkeerde momenten en teken $Q$ horizontaal door tot de volgende markering. Daarmee scheid je de gegevens van het moment waarop ze worden vastgelegd. Als je in plaats daarvan elke overgang van $D$ zou volgen, kopieer je het gedrag van een draad en verlies je de bewaarfunctie.
:::

{{ exercises: 08-021, 08-022 }}

## Een tijdsbudget tussen registers

Een **register** bewaart meerdere bits naast elkaar. Een register van acht bits kan bijvoorbeeld acht flipflops gebruiken die op een gedeelde klok reageren. Een groep signalen wordt zo gezamenlijk vastgelegd. Als het resultaat van een opteller in een register terechtkomt, kan een volgend onderdeel de uitkomst blijven lezen terwijl de opteller al nieuwe ingangen verwerkt. Het register geeft de ontwerper een expliciete grens tussen twee stappen.

Een echte D-flipflop heeft tijd nodig om zijn uitgang na een klokflank geldig te maken. De gegevens bij de volgende D-flipflop moeten al kort vóór de volgende actieve flank stabiel zijn. Die aanlooptijd heet de *setup-tijd*. Ook net na de flank geldt een minimale tijd waarin de ingang stabiel moet blijven, de *hold-tijd*. De maximale doorlooptijd tussen twee registers bepaalt mede hoe dicht de schrijfmomenten bij elkaar mogen liggen. De snelste verandering op het pad doet ertoe voor de hold-voorwaarde. Een berekening van het maximale pad levert dus een controle van de setup-voorwaarde op. Voor het minimumvenster na de flank is een afzonderlijke controle nodig.

:::example De klokperiode begrenzen
Een register levert na maximaal 2 ns geldige uitgangen. Het langste pad door de opteller duurt maximaal 9 ns en het ontvangende register vraagt minstens 1 ns aanlooptijd. Neem aan dat beide klokingangen gelijktijdige flanken zien en dat de hold-voorwaarde apart is gecontroleerd. De data moeten maximaal $2+9=11$ ns na het vertrek geldig zijn. Tel daar 1 ns bij voor het ontvangende register. De nominale ondergrens voor de klokperiode is $2+9+1=12$ ns.

Met een ingestelde periode van 15 ns blijft er volgens dit model 3 ns ruimte over. Met 10 ns kan de volgende flank optreden terwijl de data nog onderweg zijn. De tabel van de opteller verandert daarbij nergens. Het probleem is het te vroege leesmoment. Deze vergelijking helpt bepalen of je het rekenpad moet verkorten, een langere periode kunt kiezen of het werk over meer klokstappen wilt verdelen.
:::

{{ exercises: 08-023, 08-024 }}
