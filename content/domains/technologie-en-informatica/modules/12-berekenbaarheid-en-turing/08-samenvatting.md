## Van een leesbare beschrijving naar een beslissing

In het artikel op bladzijde 230 onderzocht Alan Turing wat een voorgeschreven reeks eenvoudige handelingen kan berekenen. Door die handelingen steeds op dezelfde manier te beschrijven, werd het mogelijk om de vraag naar hun grenzen exact te stellen. Dat is ook de volgorde waarmee je in deze module werkte. Je legde vast wat de invoer is, welke regels voor het vervolg gelden en onder welke omstandigheden een vraag echt beantwoord is. Voor een ja-neevraag is een beslistijd eindig per invoer en moet het antwoord kloppen. De eis gaat over alle geldige programma’s en invoeren zodra je die verzameling in het contract opneemt.

De historische lijn geeft je vier verschillende stappen om uit elkaar te houden. Hilbert en Ackermann formuleerden een algemene vraag voor de predicatenlogica. Gödel liet zien dat voldoende sterke, effectief gegeven formele rekenkundige theorieën onder de voorwaarden van zijn onvolledigheidsstellingen aan beperkingen onderworpen zijn. Church en Turing brachten effectieve berekening in stelling met formele modellen, waarop ze het negatieve antwoord voor het Entscheidungsproblem baseerden. Wang onderzocht hoe de instructies waarmee je een berekeningsmodel beschrijft eenvoudiger kunnen worden ingericht bij behoud van wat het kan berekenen.

## Wat je telt en wat die telling zegt

| Begrip of telling | Zo gebruik je het | Voorwaarde |
| --- | --- | --- |
| Regeltabel | Kies één rij met de huidige toestand en het gelezen teken. | De regels zijn deterministisch. |
| Configuratie | Leg toestand, koppositie en bandinhoud vast. | Neem alle gegevens op die het vervolg bepalen. |
| $n+1$ stappen | Tel de stappen voor het verlengen van een rij van $n$ stippen. | De kop start vooraan en schrijven plus stoppen telt als één overgang. |
| $B=rt$ stappen | Bereken budget $B$ uit snelheid $r$ in stappen per seconde en tijd $t$ in seconden. | Voor een vaste snelheid en een geheel budget. Rond bij een fractie omlaag. |
| $qva^v$ configuraties | Tel een bovengrens met $q$ actieve toestanden, $v$ vakjes en $a$ symbolen. | De band is vast begrensd en de regels voor eindigen staan vast. |
| Beslisprocedure | Geef bij elke geldige invoer in eindige tijd een correct ja of nee. | Formuleer de klasse van geldige invoeren. |

De berekeningen hebben verschillende rollen. Het aantal stappen van de stippenmachine volgt uit haar eigen regels. Het budget hangt af van de omgeving waarin je de stappen uitvoert. Het aantal configuraties volgt uit de omvang van het model. Zo’n aantal zegt nog niets over de exacte route van een bepaalde uitvoering. Het geeft aan hoeveel verschillende actieve situaties er maximaal kunnen voorkomen. Dat maximum maakt een redenering over herhaling mogelijk als er daarna nog steeds geen einde is opgetreden.

:::example Van een telling naar een uitspraak
Een machine heeft één actief regelblad, drie posities en een alfabet met twee tekens. Ze mag precies die drie posities gebruiken. Als de ene actieve toestand de enige mogelijke actieve waarde is, zijn er hoogstens $1 \times 3 \times 2^3 = 24$ actieve configuraties. Zie je na de start en 24 overgangen uitsluitend actieve configuraties, dan heb je er 25 genoteerd. Minstens één configuratie herhaalt zich. Als je daarnaast al ziet dat configuratie 2 ook bij stap 5 voorkomt, kun je de proef direct afronden. Het aantonen van die herhaling berust op vergelijking van de inhoud, de positie en de toestand.
:::

## Drie oordelen over een uitvoering

Een logboek dat een stop laat zien bevat een getuige voor het eindigen van die uitvoering. Een logboek dat alleen actieve configuraties laat zien, bewijst op zichzelf alleen dat de onderzochte stappen verstreken zijn zonder stop. Bij twee identieke complete configuraties kun je verder concluderen dat het deterministische proces zich blijft herhalen. Een enkel gelijk teken op de band of dezelfde toestand alleen ondersteunt die conclusie niet. Controleer in dat geval welke informatie nog kan veranderen. Met een theorie over het vervolg kun je ook eindeloos doorgaan bewijzen als alle kopposities verschillend zijn.

Denk voor de algemene stopvraag terug aan het hypothetische programma dat elk geldig paar altijd correct beantwoordt. Een tegenprogramma leest een programmabeschrijving en gebruikt haar zowel als object van het onderzoek als invoer. Het kiest een eindeloos vervolg als de voorspelling ja luidt en stopt als die nee luidt. Op de eigen beschrijving loopt de garantie van de veronderstelde beslisser stuk. Dat resultaat laat ruimte om voor afzonderlijke machines, of voor een beperkte familie, uit hun regels een conclusie af te leiden. Bij een begrensde opstelling kan het maximum aan configuraties genoeg informatie leveren om alle instanties van die beperkte familie af te handelen.

## Beheersing toepassen op een nieuw geval

Stel jezelf bij een onbekende casus eerst de vraag wat de gevraagde uitspraak precies is. Wil de vraagsteller een uitspraak binnen twaalf stappen, een zekerheid over één specifieke uitvoering, of een universele beslisser? Kijk vervolgens welke gegevens een volgende stap bepalen. Simuleer een paar modelstappen of noteer een klein spoor. Soms blijkt dan meteen dat je een randregel nodig hebt of een stopboodschap apart moet tellen. Schrijf bij een meetantwoord ook de eenheid en de geldende aanname over snelheid op. Leg bij een bewijs vast waarom het ook geldt voor alle instanties waarvoor je het gebruikt.

Je kunt de cursusvraag nu beantwoorden in termen van het model. Er bestaan welomschreven problemen waarvoor geen algemeen algoritme voor ieder geldig geval met het correcte antwoord terugkomt. Bij een beslisbaar probleem kan de hoeveelheid benodigde werk in de praktijk nog steeds reusachtig zijn. Schat daarvoor, als het contract dat toelaat, de kosten per stap en het aantal stappen apart. Zo kun je aangeven welk deel van een ontwerp door een ruimere begroting verandert en welke belofte een ander probleem of een kleinere invoerklasse vraagt.

## De hoofdstuktoets

Je rekent met aantallen stappen, vakjes en configuraties. Je leest de gegevens van ieder geval opnieuw, omdat de bandgrens, beginpositie of afspraak over Stop kan verschillen. Bij ordenvragen kies je tussen de volgorde van een uitvoering en de opbouw van een bewijs volgens de vraagstelling.

{{ quiz }}
