Een bal verlaat je hand omhoog. Op het hoogste punt staat hij heel even stil en daarna komt hij terug. Voor een compacte bal die een korte afstand aflegt, geeft een model met constante neerwaartse versnelling een eerste beschrijving van de hele vlucht tussen loslaten en terugvangen.

:::question Het hoogste punt
Welke van de grootheden plaats, snelheid en versnelling haalt op het hoogste punt noodzakelijk nul? Bedenk wat je kunt veranderen door het nulpunt van de verticale as te verleggen.
:::

## Een rechte lijn voor de snelheid

Neem de start van een deeltraject als $t=0$. Als $a$ constant is, geldt $v-v_0=at$ op elk moment van dit deeltraject. Dat geeft $v(t)=v_0+at$. In een $v,t$-grafiek is dit een rechte lijn. De netto verplaatsing is de som van een rechthoek met hoogte $v_0$ en een driehoek met eindhoogte $at$. De hoogten kunnen een minteken hebben. Zo kom je op de volgende plaatsformule.

$$
x(t)=x_0+v_0t+\tfrac12 at^2.
$$

Ook als de snelheid onderweg nul passeert, geeft deze vergelijking de **netto verplaatsing plus de beginplaats**. Voor de afgelegde weg heb je in dat geval een splitsing bij het keerpunt nodig. Dezelfde berekening kun je via de gemiddelde snelheid uitvoeren. Bij constante versnelling is de tijdsgemiddelde snelheid het gemiddelde van de begin- en eindsnelheid, ook wanneer die tegengestelde tekens hebben. De uitkomst volgt doordat de snelheden op tijdstippen even ver vóór en na het midden van het interval altijd het middengemiddelde opleveren.

:::example Snelheid en plaats van een meetkar
Een meetkar start bij $x_0=3{,}0\ \text{m}$ met $v_0=1{,}0\ \text{m/s}$. Hij versnelt constant met $a=0{,}50\ \text{m/s}^2$. Na $4{,}0\ \text{s}$ is $v=(1{,}0\ \text{m/s})+(0{,}50\ \text{m/s}^2)(4{,}0\ \text{s})=3{,}0\ \text{m/s}$. De gemiddelde snelheid is $2{,}0\ \text{m/s}$, dus de verplaatsing is $(2{,}0\ \text{m/s})(4{,}0\ \text{s})=8{,}0\ \text{m}$. De plaats is dan $11{,}0\ \text{m}$. De uitkomst ligt tussen de plaatsen die je zou krijgen als de kar de hele tijd met de begin- of eindsnelheid reed, respectievelijk $7{,}0$ en $15{,}0\ \text{m}$.
:::

{{ exercises: 03-013, 03-014 }}

## Reken tot aan de gebeurtenis

Soms weet je waar een beweging ophoudt maar nog niet wanneer. Markeer in zo'n geval de gebeurtenis als een voorwaarde in het model. Een bal die de grond bereikt, heeft daar bijvoorbeeld $y=0$ als je de oorsprong op de grond legt. Een voertuig op een keerpunt heeft $v=0$. Onder constante versnelling geeft een vergelijking in de tijd soms meer dan één oplossing. Een gelijke hoogte kan bij een worp op de heen- en terugweg voorkomen. Een negatieve tijd kan horen bij de voortzetting van de modelkromme vóór de gekozen start, buiten het interval waarin je het model voor de proef toepast.

:::example Het omslagpunt op een rechte baan
Een kar staat op $x_0=1{,}0\ \text{m}$, rijdt op het startmoment met $v_0=+4{,}0\ \text{m/s}$ en krijgt een constante versnelling van $-2{,}0\ \text{m/s}^2$. De snelheid wordt nul op $t=(4{,}0\ \text{m/s})/(2{,}0\ \text{m/s}^2)=2{,}0\ \text{s}$. Tot dan is de verplaatsing de driehoek boven de tijdas: $\tfrac12(2{,}0\ \text{s})(4{,}0\ \text{m/s})=+4{,}0\ \text{m}$. De kar keert op $x=5{,}0\ \text{m}$ als de versnelling daarna aanhoudt. Zou de aandrijving stoppen precies wanneer $v=0$, dan is het vervolg een nieuw deeltraject. De kinematica van het eerste traject geeft daarop op zichzelf geen antwoord.
:::

{{ exercises: 03-015, 03-016 }}

## Vrije val omhoog en omlaag

Een voorwerp is in vrije val wanneer alleen de zwaartekracht op het voorwerp werkt, of wanneer andere invloeden voor de gevraagde nauwkeurigheid verwaarloosbaar zijn. Dicht bij het aardoppervlak kun je voor korte vluchten $g\approx9{,}81\ \text{m/s}^2$ gebruiken. Met een omhoog gerichte $y$-as is $a_y=-g$. De letter $g$ duidt de grootte aan en is positief. Wie omlaag positief kiest, gebruikt $a_y=+g$ en moet ook beginplaats en beginsnelheid in dat stelsel invullen. De verticale versnelling wijst fysiek in beide beschrijvingen naar beneden.

:::example Uit de hand omhoog
Een compacte bal verlaat je hand met $v_{0y}=+4{,}9\ \text{m/s}$. Kies het loslaatpunt als $y_0=0$ en gebruik voor deze schatting $g=9{,}8\ \text{m/s}^2$. Bij de top is $v_y=0$ en dus $t=(4{,}9\ \text{m/s})/(9{,}8\ \text{m/s}^2)=0{,}50\ \text{s}$. De gemiddelde snelheid tot die tijd is $+2{,}45\ \text{m/s}$. De extra hoogte bedraagt $(2{,}45\ \text{m/s})(0{,}50\ \text{s})\approx1{,}2\ \text{m}$. Dat ligt ongeveer halverwege de verplaatsing bij constant aanhouden van de beginsnelheid en de verplaatsing bij stilstand. Op de top is $a_y$ nog steeds $-9{,}8\ \text{m/s}^2$. Kort vóór de top is $v_y$ positief en daalt het tempo. Kort erna is $v_y$ negatief en groeit het tempo.
:::

{{ exercises: 03-017, 03-018 }}

## Geef het model een eindpunt

Een valformule die een hoogte onder de vloer berekent, heeft het gebruikte tijdsinterval overschreden zodra het voorwerp de vloer in werkelijkheid raakt. De beweging bij het eerste contact vraagt een andere beschrijving. Als je valmodellen naast metingen legt, kijk je dus eerst naar het gedeelte van de tijdreeks waarop het model betrekking heeft. Dat geldt ook aan het begin. Je hand oefent tijdens het aanzetten van de worp een invloed uit. Begin de analyse bij het loslaten en behandel de snelheid dan als begingegeven.

Luchtweerstand kan het tekort van het vrije-valmodel zichtbaar maken. Een vel papier en een opgefrommeld papier van dezelfde massa kunnen in lucht verschillend vallen doordat hun vorm en oriëntatie verschillen. Het model zonder luchtweerstand voorspelt bij gelijke beginvoorwaarden dezelfde hoogte op elk tijdstip. Een systematisch verschil in aankomsttijd geeft aanleiding te onderzoeken welke verwaarloosde invloed meetelt. Ook bij een bal waar $g$ constant genomen kan worden, is een kleine luchtinvloed niet gerelateerd aan de variatie van $g$ met hoogte. Dat zijn afzonderlijke benaderingen die je elk op hun effect beoordeelt.
