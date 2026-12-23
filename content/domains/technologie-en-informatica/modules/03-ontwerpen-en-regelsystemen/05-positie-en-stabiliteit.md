## Van gemeten positie naar verplaatsing

Een kleine wagen schuift over een liniaal naar een vast merkteken. Je wilt dat de wagen bij het merkteken tot rust komt. Het idee voor de regeling is om bij iedere meting een verplaatsing te vragen die evenredig is met de afstand tot het doel. Staat de wagen links van het doel, dan wordt de verplaatsing positief. Staat hij rechts, dan wordt die negatief. Zo kan dezelfde regel de wagen van beide kanten benaderen.

:::question Een flinke correctie
Het doel ligt op 10 cm en de wagen start op 0 cm. Je laat hem bij iedere stap anderhalf keer de gemeten fout afleggen. Voorspel aan welke kant van het doel hij na één en na twee stappen staat. Verwacht je dat de afwijking groter of kleiner wordt?
:::

Schrijf $r$ voor de vaste doelpositie en $x_n$ voor de positie na $n$ correcties. De fout bij het begin van de volgende correctie is $e_n=r-x_n$. De opdracht voor die stap is een verplaatsing $\Delta x_n=K e_n$. De nieuwe positie is dan $x_{n+1}=x_n+\Delta x_n$. De **versterking** $K$ vergelijkt hier twee lengtes in dezelfde eenheid en is dus een getal zonder eenheid. Een waarde 0,5 laat de wagen de helft van de resterende afstand afleggen. Een waarde 1,5 vraagt om de hele afstand en nog een helft extra.

We nemen een ideale sensor en een actuator die de gevraagde verplaatsing volledig uitvoert vóór de volgende meting. Er is geen vertraging, snelheidsgrens, eindstop of nieuwe verstoring tijdens de correctie. De stap is een rekeneenheid in een reeks. Zonder een afgesproken tijdsduur per stap kun je er geen snelheid in centimeter per seconde uit afleiden.

:::example Een verplaatsing met teken
De wagen begint op 0 cm en het doel ligt op 10 cm. Neem $K=1{,}5$. De beginfout is $10\ \text{cm}-0\ \text{cm}=10\ \text{cm}$. De eerste verplaatsing is $1{,}5\cdot 10\ \text{cm}=15\ \text{cm}$. De wagen komt op 15 cm, dus de tweede stap begint met een fout van $10\ \text{cm}-15\ \text{cm}=-5\ \text{cm}$. De tweede verplaatsing is $1{,}5\cdot (-5\ \text{cm})=-7{,}5\ \text{cm}$. De eindpositie wordt $15\ \text{cm}-7{,}5\ \text{cm}=7{,}5\ \text{cm}$. De wagen wisselt van kant. De afstand tot het doel daalt van 5 cm na de eerste stap tot 2,5 cm na de tweede.
:::

{{ exercises: 03-018, 03-019, 03-020 }}

## Waarom sommige slingeringen uitdoven

Aan het begin van de volgende correctie is de fout $r-x_{n+1}$. Trek de zojuist uitgevoerde verplaatsing met teken af van de oude fout. Omdat de verplaatsing gelijk is aan $K$ maal de oude fout, volgt

$$
e_{n+1}=e_n-Ke_n=(1-K)e_n.
$$

De factor $1-K$ bepaalt het patroon. Tussen 0 en 1 ligt die factor tussen 0 en 1 en behouden niet-nulle fouten hun teken. Bij $K=1$ verdwijnt de fout in één stap. Tussen 1 en 2 is de factor negatief met een grootte kleiner dan 1. De wagen springt dus telkens over het doel, terwijl de afstand steeds kleiner wordt. Dat heet een **gedempte oscillatie**. Bij $K=2$ is de factor $-1$. Een fout die aanvankelijk aanwezig is wisselt dan wel van teken, maar houdt dezelfde grootte. Boven 2 is de factor kleiner dan $-1$ en groeit de grootte van de fout na iedere correctie. Bij $K=0$ blijft de uitgang onveranderd.

In dit model gebruikt de stabiliteitsvraag een concreet criterium. Keert de wagen na een niet-nulle afwijking, bij een vast doel en zonder verdere verstoring, uiteindelijk terug naar dat doel? Dat gebeurt als $|1-K|<1$, dus voor $0<K<2$. Bij de twee grenswaarden is de fout begrensd, maar een aanwezige afwijking dooft niet uit. Met een echte wagen wil je daarnaast weten of hij snel genoeg herstelt en of hij onderweg binnen zijn afmetingen en snelheidsgrenzen blijft.

## Voorspel, probeer uit en verklaar

De visualisatie laat steeds zes correcties zien, met startpositie 0 cm en doel 10 cm. De eerste schuif verandert $K$ tussen 0 en 2,2, in stappen van 0,1. De tweede schuif licht een stap uit. Noteer vóór je schuift voor $K=0{,}5$, $K=1{,}5$, $K=2$ en $K=2{,}2$ hoe het teken en de grootte van de fout vanaf de tweede stap veranderen. Voorspel ook bij welke van deze waarden de wagen na zes stappen het dichtst bij de doelpositie staat.

{{ widget: position-control }}

Bekijk daarna de uitgelichte stappen één voor één. Gebruik de beginpositie en het doel om de getoonde fout met teken te controleren. Vermenigvuldig die fout met $K$ en tel de verplaatsing op bij de beginpositie. Controleer bij $K=1{,}5$ of de tweede eindpositie gelijk is aan 7,5 cm, zoals in het voorbeeld. Verschuif dan alleen de versterking naar $K=0{,}5$ en vergelijk de foutgrootten na stap 2 en na stap 6. De getoonde fout van de uitgelichte stap hoort bij de beginpositie. Voor de fout na stap 2 of 6 trek je de eindpositie van die stap af van het doel van 10 cm. In beide gevallen wordt de foutgrootte per stap gehalveerd. De grotere versterking brengt de wagen na elke stap naar de andere kant van het doel.

Kies ten slotte $K=2$ en daarna $K=2{,}2$. Verklaar het verschil tussen een gelijke en een toenemende afstand tot het doel met de factoren $-1$ en $-1{,}2$. De grafiek past boven $K=2$ de verticale schaal aan. Lees bij het vergelijken dus de getallen op de as of de weergegeven posities. Zo kun je nagaan hoeveel groter de fout echt wordt, ook als het lijnbeeld bij een nieuwe instelling dezelfde hoogte lijkt te houden.

{{ exercises: 03-021, 03-022, 03-023 }}

## Wat verandert in een echte aandrijving?

Een echte meting kan vertraagd zijn. De motor kan nog bewegen terwijl de sensor de positie doorgeeft. Als een motor maar een begrensde afstand per stap kan afleggen, wordt een grote berekende verplaatsing afgekapt. De verhouding tussen oude en nieuwe fout is dan niet meer in alle stappen $1-K$. Tijdens het ontwerpen kun je eerst het ideale model gebruiken om teken en schaal van de correctie te onderzoeken, en daarna één begrenzing of tijdsvertraging toevoegen om te zien wat die verandert.

Denk aan een slagboom die slechts een korte afstand per stap mag bewegen. Een grote correctie wordt aanvankelijk begrensd. Dicht bij het doel past een berekende correctie misschien weer binnen de grens, maar juist daar kunnen kleine meetafwijkingen tot een onrustig patroon leiden. Een proef moet ook dat deel van het traject volgen. Leg vast wat de aanvaardbare maximale uitslag is en hoeveel tijd je voor herstel geeft. Een gunstig getal voor de versterking onder ideale aannames is daarmee het vertrekpunt voor de proef.
