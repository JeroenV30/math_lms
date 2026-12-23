Een inspectierobot rijdt over een vloer met vierkante tegels. Hij vertrekt langs een tegelrij, draait op een kruising negentig graden naar links en vervolgt zijn route. De opzichter wil de plek weten waar de robot eindigt, terwijl een collega schat hoeveel wielomwentelingen de route vraagt. Voor de eerste vraag kun je de twee rechte delen samen beschrijven met één pijl. Voor de tweede telt elk deel langs de baan mee.

:::question Een bocht bij vast tempo
De robot houdt tijdens een ruime bocht hetzelfde tempo. Is zijn snelheid voor en na de bocht gelijk? Welke meting aan de opeenvolgende plaatsen helpt je om dat te beslissen?
:::

## Twee assen en één verplaatsing

Op de vloer kies je een $x$- en een $y$-as loodrecht op elkaar. Laat $x$ bijvoorbeeld naar het oosten groeien en $y$ naar het noorden. De plaatsvector $\vec r=(x,y)$ wijst dan van de oorsprong naar de robot. De verplaatsingsvector $\Delta\vec r=(\Delta x,\Delta y)$ wijst van de beginplaats naar de eindplaats. Je krijgt de componenten door begin- en eindcoördinaat per as van elkaar af te trekken. Een asrichting draait bij deze berekening niet mee met de robot.

Met de stelling van Pythagoras volgt de grootte $|\Delta\vec r|=\sqrt{(\Delta x)^2+(\Delta y)^2}$. De twee componenten moeten daarbij dezelfde eenheid hebben. Ze kunnen een verschillend teken hebben. Het kwadrateren zorgt ervoor dat een component met minteken evenveel bijdraagt aan de grootte als een positieve component met dezelfde absolute waarde. Voor de richting van de pijl blijven de tekens essentieel. Bij $\Delta x<0$ en $\Delta y>0$ wijst hij bijvoorbeeld naar het noordwestelijke kwadrant.

:::example Een route op twee assen
Een robot rijdt vanuit $(2,1)\ \text{m}$ eerst $3\ \text{m}$ naar het oosten en vervolgens $4\ \text{m}$ naar het noorden. De eindplaats is $(5,5)\ \text{m}$. Het plaatsverschil is dus $(5-2,5-1)\ \text{m}=(3,4)\ \text{m}$. De lengte van de pijl is $\sqrt{(3\ \text{m})^2+(4\ \text{m})^2}=5\ \text{m}$. De afgelegde weg langs de tegelrijen bedraagt $7\ \text{m}$. De rechte verbinding is korter dan de route met bocht en langer dan elk van de afzonderlijke componenten. Beide vergelijkingen geven een controle op de grootte.
:::

{{ exercises: 03-019, 03-020 }}

## Veranderingen per as optellen

Je kunt verplaatsingsvectoren bij elkaar optellen door de componenten langs elke as afzonderlijk op te tellen. Teken je ze, dan kun je de tweede pijl bij de punt van de eerste laten beginnen. De som gaat vanuit het begin van de eerste naar het einde van de tweede. De lengte van de som kun je daarna uitrekenen. Twee bewegingen in tegengestelde richting langs één as kunnen elkaar in die component geheel of gedeeltelijk opheffen. Hun bijdrage aan de afgelegde weg blijft wel meetellen.

Delen door de verstreken tijd levert de gemiddelde snelheidsvector $\bar{\vec v}=\Delta\vec r/\Delta t$. De grootheden $\bar v_x$ en $\bar v_y$ hebben beide de eenheid $\text{m/s}$. De grootte van deze vector is de lengte van de verplaatsing per seconde. Voor een route met een omweg is het gemiddelde tempo groter, omdat de langere afgelegde weg door dezelfde verstreken tijd wordt gedeeld. Een robot die een gesloten lus rijdt, heeft een gemiddelde snelheidsvector met beide componenten nul.

![Baan met twee rechte trajecten en een diagonale verplaatsingspijl](/images/natuurkunde-en-chemie/m03-robotroute.svg "De robot rijdt langs twee tegelrijen. De gestippelde diagonaal verbindt begin- en eindplaats.")

:::example De gemiddelde snelheid op de tegelvloer
Voor de getekende route van $(2,1)\ \text{m}$ naar $(5,5)\ \text{m}$ veronderstellen we een totale tijd van $10{,}0\ \text{s}$. De gemiddelde snelheidsvector is $(3,4)\ \text{m}/(10{,}0\ \text{s})=(0{,}30,0{,}40)\ \text{m/s}$. Haar grootte is $5\ \text{m}/(10{,}0\ \text{s})=0{,}50\ \text{m/s}$. Het gemiddelde tempo is $7\ \text{m}/(10{,}0\ \text{s})=0{,}70\ \text{m/s}$. De vector wijst vanaf de beginplaats schuin naar het noordoosten. Het werkelijke spoor in deze opgave ligt langs de assen.
:::

{{ exercises: 03-021, 03-022 }}

## Versnelling bij een verandering van richting

Bij een bocht kan het tempo constant blijven terwijl de snelheidsvector draait. Meet je op verschillende momenten de snelheidscomponenten, dan zie je minstens één component veranderen. Een naar het oosten gerichte snelheid bij het begin van de bocht heeft bijvoorbeeld een positieve $x$-component met $v_y=0$. Als de robot na de bocht naar het noorden rijdt, is $v_x=0$ en is $v_y$ positief. De gemiddelde versnelling heeft daarom een negatieve $x$-component en een positieve $y$-component. Die uitkomst beschrijft de verandering van de pijl, waarbij je de eindsnelheid en beginsnelheid vanuit dezelfde oorsprong kunt tekenen.

:::example Versnelling over een bocht
De robot gaat in $2{,}0\ \text{s}$ van $(2{,}0,0)\ \text{m/s}$ naar $(0,2{,}0)\ \text{m/s}$. De snelheidsverandering is $(-2{,}0,+2{,}0)\ \text{m/s}$. Delen door de tijdsduur geeft $\bar{\vec a}=(-1{,}0,+1{,}0)\ \text{m/s}^2$. De grootten van de begin- en eindsnelheid zijn beide $2{,}0\ \text{m/s}$. De meetwaarden maken het aannemelijk dat de richting is veranderd, ook al vertellen de eindpunten op zichzelf niet of het tempo gedurende de bocht constant is gebleven.
:::

{{ exercises: 03-023, 03-024 }}

## Dezelfde klok voor beide componenten

Bij een korte horizontale worp kun je zonder merkbare luchtweerstand de horizontale snelheid constant nemen en de verticale versnelling op $-g$ zetten. Een bal die de rand van een tafel horizontaal verlaat, heeft op dat moment $v_{0y}=0$. Zijn hoogte daalt dus in hetzelfde model als de hoogte van een bal die op dat moment vanaf dezelfde hoogte zonder verticale beginsnelheid wordt losgelaten. De horizontale beweging verandert waar hij de vloer raakt. Voor beide componenten gebruik je dezelfde tijd sinds het loslaten.

:::example Van tafelrand naar vloer
Een lichte meetopstelling laat een compacte bal horizontaal vertrekken met $v_{0x}=2{,}0\ \text{m/s}$ op $1{,}25\ \text{m}$ boven de vloer. Gebruik voor dit rekenmodel $g=10{,}0\ \text{m/s}^2$. Met $y=0$ op de vloer volgt uit $0=1{,}25\ \text{m}-\tfrac12(10{,}0\ \text{m/s}^2)t^2$ dat $t^2=0{,}250\ \text{s}^2$ en dus $t=0{,}500\ \text{s}$ na vertrek. De horizontale verplaatsing is $(2{,}0\ \text{m/s})(0{,}500\ \text{s})=1{,}0\ \text{m}$. Een halve seconde is plausibel, want bij dezelfde versnelling zou één seconde val vanuit rust al vijf meter hoogteverschil vragen. Voor een echte proef vergelijk je de voorspelling met de plaats van het eerste vloercontact.
:::

{{ exercises: 03-025 }}

Wanneer je twee componenten gebruikt, kun je per as een model kiezen en de voorspelde coördinaten op hetzelfde tijdstip combineren. Bij merkbare luchtweerstand kunnen de componenten van de versnelling afhangen van de snelheid als geheel. Dan is de eenvoudige combinatie van één constante snelheid en één constante versnelling een benadering met een beperkte geldigheid. In een meetreeks zie je dat bijvoorbeeld wanneer het horizontale plaatsverschil per gelijk tijdsinterval merkbaar kleiner wordt.
