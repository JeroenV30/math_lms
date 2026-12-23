## Ontwerpcasus: een reservoir bij een pomp

Een museum wil op een werktafel laten zien hoe een kleine waterkringloop zichzelf aanvult. Een transparant reservoir levert water aan een uitloop en krijgt water terug via een toevoerpomp. De begeleider kan het uitloopdebiet tijdens de demonstratie verstellen. Een te laag peil onderbreekt de demonstratie. Bij een te hoog peil nadert het water de rand van het reservoir. Je ontwerpt op papier en test eerst met een rekenmodel. De onderdelen, debieten en testmarges zijn fictieve ontwerpgegevens.

:::question Hetzelfde aanvoerdebiet bij elke proef
Iemand kiest een toevoerpomp met een vaste stand en stelt die één keer af tot het waterpeil gelijk blijft. Beschrijf welke aanname over de uitloop dat ontwerp maakt. Hoe kun je op papier nagaan wat er gebeurt als bezoekers de uitloop anders instellen?
:::

Neem een reservoir met een horizontale doorsnede van 250 cm². Het nominale peil is 12 cm. Bij de demonstratie moet het peil tussen 10 cm en 14 cm blijven, inclusief de grenzen. Start beide acceptatieproeven op 12 cm. De uitloop heeft in de ene proef een constant debiet van 1 L/min en in de andere een constant debiet van 2 L/min. Eén proef duurt 3 min. De hoogte wordt om de 15 s geregistreerd. Voor dit papieren ontwerp eis je ook dat het peil tussen de meetmomenten binnen de band blijft. Een bruikbare variant kan daarnaast op geprinte instructies en op kosten worden vergeleken. Hanteer toegankelijke plaatsing voor onderhoud als aparte wens.

## Van liter per minuut naar hoogteverschil

In deze bak geeft iedere centimeter verandering een verandering van $250\ \text{cm}^3$, dus 0,25 L. Het verschil tussen toevoer en afvoer bepaalt het netto debiet. Definieer $Q_\text{net}=Q_\text{in}-Q_\text{uit}$. Bij debieten in L/min en een stapduur $\Delta t$ in minuten is de verandering van het volume $\Delta V=Q_\text{net}\Delta t$ in liter. Deel door de benodigde liters per centimeter om van die volumeverandering naar een hoogteverschil te gaan. Bij constante debieten verandert de hoogte gedurende elke stap gelijkmatig. Begin- en eindhoogten van die stap volstaan dan om de uitersten in die stap te bepalen.

:::example Bereken de eerste stap met de pomp aan
De pomp levert in de aan-stand 3 L/min en de uitloop voert 2 L/min af. In 15 s, dus 0,25 min, komt er netto $(3-2)\ \text{L/min}\cdot 0{,}25\ \text{min}=0{,}25\ \text{L}$ bij. Bij 0,25 L per centimeter stijgt de hoogte met $0{,}25\ \text{L}/(0{,}25\ \text{L/cm})=1\ \text{cm}$. Vanaf 12 cm eindigt deze stap op 13 cm. De richting klopt omdat er meer water in gaat dan eruit.
:::

{{ exercises: 03-026, 03-027 }}

## Variant A, B of C

Bij **variant A** draait de pomp op 1,5 L/min gedurende de hele demonstratie. Bij de uitloopstand van 2 L/min verliest de bak netto 0,5 L/min. Dat is een daling van 2 cm/min. Vanaf 12 cm bereikt de bak na 1 min de ondergrens. Meteen daarna voldoet hij niet meer. Met 1 L/min uitloop is het netto debiet positief en passeert hij na 1 min de bovengrens. De variant valt af op een functie-eis.

Bij **variant B** heb je een peilmeter en een aan-uitpomp. Aan betekent 3 L/min, uit betekent 0 L/min. Op de meetmomenten schakelt de pomp bij een peil van hoogstens 12 cm aan en bij minstens 13 cm uit. Daartussen blijft de stand dezelfde. De schakeling past direct op het meetmoment de stand voor de volgende 15 s aan. Bij **variant C** meet je eveneens het peil, maar kiest een regelaar iedere 15 s het toevoerdebiet. Bij 12 cm vraagt hij 1,5 L/min. Per centimeter tekort verhoogt hij de vraag met 0,5 L/min. Per centimeter overschot verlaagt hij die met 0,5 L/min. De pomp levert steeds de gevraagde waarde voor zover die tussen 0 en 3 L/min ligt. Buiten die grenzen levert ze de dichtstbijzijnde grenswaarde.

Je kunt de varianten met een tabel van tijd, beginhoogte, gekozen toevoer, netto debiet en eindhoogte testen. Vul voor elke stap de stand in die geldt vanaf de beginhoogte, en gebruik de nieuwe hoogte pas bij de beslissing in de volgende rij. Twaalf stappen van 15 s geven samen 3 min. Bereken voor variant B zelf de herhaalde reeks van hoogten. Met een uitloop van 2 L/min geeft de aan-stand per stap $+1\ \text{cm}$ en de uit-stand $-2\ \text{cm}$. Vanaf 12 cm volgt eerst 13 cm en vervolgens 11 cm. De eerstvolgende stap begint op 11 cm met de pomp aan en brengt het peil terug naar 12 cm. De herschaling van volume naar centimeters maakt het eenvoudig om dezelfde tabel vervolgens voor 1 L/min te vullen.

Variant C begint met een netto debiet van $-0{,}5\ \text{L/min}$ bij de grotere uitloop, zodat het peil in de eerste stap een halve centimeter daalt. De volgende opdracht wordt $1{,}75\ \text{L/min}$, dus de daling wordt in de tweede stap een kwart centimeter. Stel het evenwicht vast door te bedenken bij welke hoogte de toevoer precies 2 L/min wordt. Dan weet je waar de afnemende dalingen naartoe voeren als de vraag binnen het pompbereik blijft.

{{ exercises: 03-028, 03-029, 03-030 }}

## Keuze onder twee soorten onzekerheid

Bij variant B liggen de peilen in de twee nominale proeven samen tussen 11 cm en 14 cm. Variant C beweegt vanaf 12 cm naar 11 cm bij de grotere uitloop en naar 13 cm bij de kleinere uitloop, zonder die evenwichtswaarden in twaalf stappen te passeren. Beide varianten halen onder de modelaannames de gestelde grenswaarden. De tweede geeft in deze proeven een kleinere uitslag. Kijk nu naar de wensen en onderzoek wat het kost om de variant met het betere modelresultaat te onderhouden.

:::example De voorkeur laat zich controleren
Variant B krijgt voor onderhoud score 5 en voor een kleine peiluitslag score 2. Variant C krijgt respectievelijk 3 en 5. Met gewichten 2 voor onderhoud en 3 voor uitslag scoort B $2\cdot 5+3\cdot 2=16$ punten en C $2\cdot 3+3\cdot 5=21$ punten. De beheerder die weinig middelen heeft voor onderhoud kan dat criterium zwaarder laten wegen. Bij gewichten 5 en 3 komt B op 31 en C op 30 punten. Het kleine verschil vraagt om controle van de scores. Voor de onderhoudsscore kun je bijvoorbeeld nagaan hoeveel handelingen een vervanging van de peilmeter of pomp vraagt.
:::

Instrumenten hebben ook een effect op de proef zelf. Bij variant B ligt 14 cm precies op de bovengrens. Een meetwaarde die te laag uitvalt kan de pomp langer laten doorlopen. Bij een prototypesessie kun je met een onafhankelijke peilmeting controleren of de sensor op verschillende hoogten klopt, en of het gemeten moment van schakelen overeenkomt met de opdracht. Wijs aan wie een afwijking mag herstellen en op welk moment de demonstratie wordt stilgezet. Zo leg je de verantwoordelijkheden van begeleider en onderhoudspersoneel vast.

## Zelf een toetsbare verbetering uitwerken

:::challenge Een sensor die een centimeter te laag meet
Neem variant B en een uitloop van 1 L/min. De sensor onderschat het peil steeds met 1 cm. Voorspel aan de hand van de eerste twee stappen of de eis overeind blijft. Bedenk vervolgens een grenswijziging die de eerste acceptatieproef weer laat slagen met deze afwijking. Controleer je voorstel ook met de uitloop op 2 L/min en met een sensor zonder afwijking. Leg uit welke fout je met kalibratie kunt verhelpen en welke onzekerheid je daarna nog in de acceptatietest moet afdekken.
:::

Maak een ontwerpbesluit van een halve pagina. Benoem de variant, vermeld welke proef en reeksen de keuze dragen, geef aan hoeveel marge je bij de grenzen hebt en licht toe wat de uitkomst zou doen veranderen. Bewaar bij een volgende iteratie dezelfde modellering van het reservoir, tenzij je juist die aanname wilt onderzoeken. Op die manier kun je een verbetering koppelen aan de verandering die je zelf hebt aangebracht.

{{ exercises: 03-031, 03-032 }}
