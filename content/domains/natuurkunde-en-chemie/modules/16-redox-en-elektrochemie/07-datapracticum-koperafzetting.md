## Onderzoeksvraag en gegevens

Kun je met een massameting onderscheiden of een model voor volledige omzetting van elektrische lading opgaat? Voor dit datapracticum krijg je een fictief meetrapport over industriële koperafzetting. Dezelfde afzetting wordt op twee manieren beschreven. Uit de stroom en duur voorspel je een massa. Uit een balans volgt onafhankelijk een waargenomen massatoename. Je onderzoekt of de resultaten op basis van hun onzekerheidsgrenzen verenigbaar zijn en welke oorzaken voor een afwijking nog openblijven.

De tabel stelt vijf meetpunten uit afzonderlijke, gelijk bedoelde proeven voor. Het tijdstip nul geeft het nulpunt van de gedefinieerde massatoename. Bij de overige rijen was de nominale stroom $I=0{,}300\ \text{A}$ en neem je voor alle proeven een stroomgrens van $\pm0{,}005\ \text{A}$. De afzetduur is per rij bekend binnen $\pm2\ \text{s}$. De opgegeven massagrens van $\pm2\ \text{mg}$ geldt voor de gerapporteerde massatoename als geheel. Gebruik $M(\mathrm{Cu})=63{,}55\ \text{g/mol}$ en $F=96\,485\ \text{C/mol}$. De afronding van deze constanten is bij de gebruikte meetgrenzen verwaarloosbaar.

| Afzetduur $t$ in s | Nominale lading $q$ in C | Waargenomen massatoename $m$ in mg |
|---:|---:|---:|
| 0 | 0 | 0 |
| 300 | 90 | 28 |
| 600 | 180 | 57 |
| 900 | 270 | 84 |
| 1200 | 360 | 112 |

:::question Beslisregel vooraf
Stel dat de verschillen bij korte proeven kleiner zijn dan de onzekerheid op een meting. Waarom kan een langere proef dan helpen bij het onderscheiden van twee hellingen? Bedenk ook welke maat voor meetonzekerheid bij toenemende lading zelf groter wordt.
:::

## Een theoretische helling tekenen

Het ideale model zegt dat elke mol koper twee mol elektronen vraagt. De ideale toename per coulomb is daarom $M/(2F)$. Zet de molaire massa eerst om naar $63\,550\ \text{mg/mol}$. Deel door $192\,970\ \text{C/mol}$. Zo vind je ongeveer $0{,}3293\ \text{mg/C}$. Voor het punt bij $360\ \text{C}$ verwacht het ideale model dus $118{,}6\ \text{mg}$. De lading staat horizontaal. De helling heeft eenheid milligram per coulomb en zegt hoeveel massa met elke extra coulomb correspondeert.

![Grafiek van massatoename in milligram tegen vervoerde lading in coulomb. De meetpunten met verticale onzekerheidsbalken liggen onder de theoretische rechte lijn, vooral aan het einde van de reeks.](/images/natuurkunde-en-chemie/m16-koperafzetting.svg "De ideale voorspelling bij 100% omzetting en de fictieve metingen. De balken tonen de onzekerheidsgrens in massa. Eigen diagram.")

:::example Een korte proef vergelijken
Bij $t=300\ \text{s}$ hoort nominaal $q=90\ \text{C}$. Het ideale model voorspelt dan $29{,}6\ \text{mg}$ koper. De waargenomen waarde van $28\ \text{mg}$ heeft een interval van $26$ tot $30\ \text{mg}$. Al zonder de grens in lading mee te nemen past het ideale getal bij dit individuele meetpunt. Voor de reeks zoek je ook naar de richting van de afwijkingen. Een consistent lagere helling levert een patroon op dat bij één los meetpunt verborgen blijft.
:::

{{ exercises: 16-030, 16-031 }}

## Twee intervallen voor dezelfde afzetting

Neem het eindpunt bij $1200\ \text{s}$. Voor een conservatieve vergelijking behandel je de opgegeven grenzen als toegestane minima en maxima. De kleinste lading volgt door de kleinste stroom en de kortste tijd te combineren. Dat is $0{,}295\ \text{A}$ maal $1198\ \text{s}$, dus ongeveer $353{,}4\ \text{C}$. De bovengrens volgt uit $0{,}305\ \text{A}$ en $1202\ \text{s}$, dus ongeveer $366{,}6\ \text{C}$. Omdat in het model de massa toeneemt met lading, mag je de beide ladingsextremen rechtstreeks omzetten naar voorspelde massa-extremen.

:::example Grenzen en een rendementsinterval
Voor $q$ tussen $353{,}4$ en $366{,}6\ \text{C}$ komt het model uit tussen $116{,}4$ en $120{,}7\ \text{mg}$. De balans levert $112\pm2\ \text{mg}$, dus $110$ tot $114\ \text{mg}$. Deze bereiken overlappen elkaar niet. Onder de gemaakte aannames is volledige terugwinning van de theoretische massa daarom onverenigbaar met dit meetpunt. Een centrale schatting voor de teruggewonnen fractie is $112/118{,}6=0{,}944$. Een ondergrens volgt uit $110/120{,}7\approx0{,}91$ en een bovengrens uit $114/116{,}4\approx0{,}98$. Die band geeft de uitersten onder de aangenomen grenzen. Het is geen statistisch betrouwbaarheidsinterval met een vooraf ingestelde dekkingskans.
:::

{{ exercises: 16-032, 16-033 }}

## Wat de meetreeks kan dragen

Op de grafiek liggen de vier waarden dicht bij een rechte lijn door de oorsprong, met een helling van ongeveer $0{,}31\ \text{mg/C}$ als je die op basis van het eerste en laatste punt schat. Het getal geeft aan dat de hoeveelheid teruggevonden koper in deze reeks ongeveer evenredig is met de gemeten lading. Het wijst ook op een lagere opbrengst per coulomb dan de $0{,}3293\ \text{mg/C}$ uit het ideale model.

Vanwege de meetopzet laat een lagere opbrengst verschillende verklaringen toe. Een concurrerende reactie kan een deel van de stroom opnemen. Gevormd koper kan vóór het wegen verloren gaan. Ook kan het model voor de meetfout onvolledig zijn, bijvoorbeeld bij een gedeelde kalibratiefout in de stroommeting. Meer meetpunten met dezelfde kalibratie verkleinen een gemeenschappelijke afwijking niet vanzelf. Herhaling met een onafhankelijke stroommeting en een massabalans over de volledige proef zou andere informatie toevoegen dan meer punten op dezelfde lijn.

{{ exercises: 16-034 }}

## Een nieuwe meting ontwerpen

:::challenge Waarom ontbreekt er massa?
Ontwerp een vervolgonderzoek op papier waarmee je kunt onderscheiden tussen verlies van gevormd materiaal bij de weging en een lager aandeel van de koperreactie tijdens de omzetting. Kies naast de massa op de elektrode een onafhankelijke grootheid. Leg vast wat gelijk blijft, hoe groot de herhaling moet zijn om meer te leren dan het eerste experiment en welke uitkomst bij iedere verklaring past. Je hoeft geen opstelling te bouwen of stoffen te gebruiken.
:::

Een manier om dit te doen is een onafhankelijke inventaris van opgeloste koperionen vóór en na het transport te gebruiken. Vergelijk de daaruit afgeleide omzetting met zowel de lading als de teruggevonden metaalmassa. Een afname van opgelost koper die overeenkomt met de lading, terwijl de vaste hoeveelheid op de elektrode lager uitvalt, steunt de verklaring dat een deel van het gevormde koper elders terechtkwam. Een kleinere afname van opgelost koper, die past bij de teruggevonden massa, steunt een lagere omzetting van koperionen. De redenering geldt als andere bronnen en verliezen van opgelost koper zijn uitgesloten binnen de onzekerheid. Bij hogere meetruis kan geen van beide voorspellingen van de andere worden onderscheiden.

{{ exercises: 16-035 }}
