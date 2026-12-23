## Twee ingangen en twee verschillende uitgangen

Bij het kolomsgewijs optellen van twee binaire getallen begint de berekening rechts. Op die eerste kolom staan twee bits om op te tellen. Het resultaat kan nul, één of twee zijn. Een enkele uitgang met de waarden 0 en 1 zou drie mogelijke resultaten moeten voorstellen. Daarom geef je het resultaat door met een sombit $S$ en een overdrachtsbit $C$. De overdracht telt in de eerstvolgende kolom mee, met tweemaal het gewicht van het sombit in de huidige kolom.

:::question Eén lamp voor het sombit
Je ziet één lamp die het sombit van een binaire optelling toont. De lamp is uit. Welke twee waarden kan het totaal van de ingangen hebben als er uitsluitend twee ingangssignalen zijn? Welke extra waarneming maakt de uitkomst eenduidig?
:::

Het sombit is de rest na deling door twee. De overdracht zegt of je een tweetal kunt vormen. In de tabel hieronder komt bij twee enen dus een 0 in de somkolom en een 1 bij de overdracht. Koppel je de kolommen aan de poorten uit de vorige lessen, dan herken je XOR en AND. Een schakeling die deze twee uitkomsten voor twee ingangen levert, heet een **halve opteller**.

| $A$ | $B$ | $C=A\land B$ | $S=A\oplus B$ |
|---|---|---|---|
| 0 | 0 | 0 | 0 |
| 0 | 1 | 0 | 1 |
| 1 | 0 | 0 | 1 |
| 1 | 1 | 1 | 0 |

:::example De halve opteller controleren
Verbind de twee ingangen zowel met een XOR als met een AND. Geef bij invoer $11$ het eerste resultaat de naam $S$ en het tweede resultaat de naam $C$. Je leest $S=0$ en $C=1$. Terugrekenen met het gewicht van de twee uitgangen geeft $2C+S=2\cdot1+0=2$. Dat stemt overeen met de gewone optelling $1+1=2$. In rij $10$ krijg je $C=0$ en $S=1$. Daar zie je waarom twee identieke poorten de rolverdeling niet kunnen overnemen: soms moet de ene uitgang hoog zijn en de andere laag.
:::

{{ exercises: 08-013, 08-014 }}

## De overdracht van rechts telt mee

In de tweede kolom van een meercijferige optelling kunnen drie bits bijdragen. Naast $A$ en $B$ telt er nu een inkomende overdracht $C_{\text{in}}$ mee. Een **volledige opteller** levert bij die drie ingangen opnieuw een sombit en een uitgaande overdracht $C_{\text{uit}}$. Het totaal $T$ is de gewone rekenkundige som $A+B+C_{\text{in}}$. Het resultaat voldoet aan $T=2C_{\text{uit}}+S$. Het symbool $+$ staat hier voor optellen met plaatswaarde, terwijl $\oplus$ voor de logische XOR-operatie staat.

| $A$ | $B$ | $C_{\text{in}}$ | $C_{\text{uit}}$ | $S$ |
|---|---|---|---|---|
| 0 | 0 | 0 | 0 | 0 |
| 0 | 0 | 1 | 0 | 1 |
| 0 | 1 | 0 | 0 | 1 |
| 0 | 1 | 1 | 1 | 0 |
| 1 | 0 | 0 | 0 | 1 |
| 1 | 0 | 1 | 1 | 0 |
| 1 | 1 | 0 | 1 | 0 |
| 1 | 1 | 1 | 1 | 1 |

Door drie bits met XOR te combineren, krijg je 1 bij één of drie enen. Dat is dezelfde regel als voor het restbit van een oneven totaal. Bij drie ingangen mag je XOR daarom lezen als “een oneven aantal enen”. De uitgaande overdracht is 1 zodra er ten minste twee enen zijn. Soms wordt zij een meerderheidsfunctie genoemd: minstens twee van de drie ingangen moeten 1 zijn.

:::example Een ontbrekende overdracht opsporen
Een proefschakeling krijgt $A=0$, $B=1$ en $C_{\text{in}}=1$. Als je de inkomende overdracht onterecht weglaat, tel je $0+1=1$ en voorspel je $(C_{\text{uit}},S)=(0,1)$. De volledige som is echter 2. Het uitgaande bitpaar is $(1,0)$. Controleer dit door hetzelfde eerste paar $01$ te laten staan en de inkomende overdracht naar 0 te zetten. Dan wordt de voorspelling $(0,1)$ wel juist. De twee proeven isoleren de rol van één ingang en veranderen beide uitvoerwaarden.
:::

{{ exercises: 08-015, 08-016 }}

## Twee halve optellers en één OR

De volledige opteller kun je bouwen zonder een nieuwe basisingangspoort te bedenken. De eerste halve opteller verwerkt $A$ en $B$. Hij levert tussensom $P$ en overdracht $G$. Voor de tweede halve opteller zijn $P$ en $C_{\text{in}}$ de ingangen. Die levert $S$ en een overdracht $H$. De twee overdrachtslijnen komen op een OR uit. Op het diagram zijn interne signalen bewust met andere letters gelabeld dan de uitgangen. Daardoor kun je afzonderlijk volgen op welke plaats elk tussenresultaat ontstaat.

![De eerste halve opteller geeft P aan de tweede halve opteller. Een OR voegt de overdrachten G en H samen. De tweede halve opteller levert S.](/images/technologie-en-informatica/m08-volledige-opteller.svg "De volledige opteller uit twee halve optellers en één OR-poort. Elke pijl geeft de richting van een signaal aan.")

De eerste stap is rekenkundig $A+B=2G+P$. De tweede geeft $P+C_{\text{in}}=2H+S$. Als $G=1$, dan waren $A$ en $B$ allebei 1 en is $P=0$. Daardoor kan $H$ alleen 0 zijn. Als $H=1$, dan is $P=1$ en waren $A$ en $B$ verschillend, dus $G=0$. De twee overdrachten kunnen nooit tegelijk 1 zijn. Daarom heeft de gewone som $G+H$ dezelfde waarden als hun logische OR. De totale optelling behoudt precies de bijdrage $2(G\lor H)$ aan de hogere kolom.

## Voorspel, test en verklaar

Begin voor de interactieve proef met $A=B=1$ en $C_{\text{in}}=0$. Voorspel op papier het uitgaande overdrachtsbit, het sombit en de decimale som. Bereken vervolgens wat er verandert als je uitsluitend de inkomende overdracht op 1 zet. Schrijf ook vooraf op welk van de twee interne overdrachtsbits in beide proeven 1 zou moeten zijn.

{{ widget: full-adder }}

Vergelijk je voorspellingen met de uitvoer. De decimale som stijgt van twee naar drie en de overdracht blijft dus 1. Het sombit gaat van 0 naar 1. De eerste halve opteller levert in beide proeven $G=1$ en $P=0$. De tweede halve opteller kan daarom in deze proeven geen overdracht maken. Zoek vervolgens een invoerstand met $G=0$ en $H=1$. Controleer dat je met twee enen als invoer dezelfde uitgaande overdracht kunt krijgen via een ander intern pad.

Bij een meercijferige optelling kan de uitvoer van de laagste kolom een effect hebben tot in de hoogste kolom. Stel dat twee opeenvolgende kolommen elk precies één 1 onder de twee gewone ingangen hebben. Dan gaat de inkomende overdracht door: bij 0 is het totaal 1 en bij 1 is het totaal 2. Als de ingang in de onderste kolom verandert, kan het systeem pas een juiste uitkomst voor de bovenste kolom tonen nadat de tussenliggende overdrachten doorgerekend zijn. De volgende les brengt zulke tijdsafspraken in verband met het bewaren van een resultaat.

{{ exercises: 08-017, 08-018 }}
