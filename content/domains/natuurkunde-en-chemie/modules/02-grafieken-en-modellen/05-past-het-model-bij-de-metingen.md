## De afstand tussen punt en lijn

Voor een kogel in een hellende goot heb je vooraf het model $s=kt^2$ gekozen, met $k=0{,}100\ \text{m/s}^2$. Je laat de kogel vanuit rust los en bepaalt op vaste tijdstippen hoe ver hij is gerold. De tabel bevat **oefendata** voor een nieuwe proef. De tijdstippen liggen zo nauwkeurig vast dat we de onzekerheid in de tijd hier mogen verwaarlozen. Voor elke afgelezen afstand gebruiken we een foutgrens van $0{,}3\ \text{cm}$ naar beide kanten.

| Tijd (s) | Afgelezen afstand (cm) | Modelafstand (cm) |
|---:|---:|---:|
| 0,50 | 2,6 | 2,5 |
| 1,00 | 9,8 | 10,0 |
| 1,50 | 22,6 | 22,5 |
| 2,00 | 39,6 | 40,0 |
| 2,50 | 61,3 | 62,5 |
| 3,00 | 87,6 | 90,0 |

:::question Veel of weinig verschil?
De laatste aflezing wijkt minder dan drie procent af van de voorspelling. Zou je op grond van dat percentage zeggen dat het model voldoet? Bedenk wat je antwoord zou zijn als je de afstand alleen tot op vijf centimeter kon bepalen.
:::

Op de schaal van de hele goot lijkt een verschil van enkele centimeters klein. Voor iemand die de plaats van een sensor op een paar millimeter nauwkeurig wil kiezen, kan datzelfde verschil de proef laten mislukken. Om het model te beoordelen heb je dus een maat voor de afwijking nodig én een reden om een bepaalde afwijking aanvaardbaar te vinden.

Het **residu** $r$ bij een tijdstip is de gemeten waarde min de voorspelling op dat tijdstip. In een grafiek met de afstand op de verticale as meet je het verschil verticaal. Een punt boven de modelkromme krijgt een positief residu. Ligt het punt eronder, dan is het residu negatief en heeft het model de afstand overschat.

:::example Na twee seconden
De berekening in meters geeft $s_\text{model}=0{,}100\ \text{m/s}^2\cdot(2{,}00\ \text{s})^2=0{,}400\ \text{m}$. De aflezing is $39{,}6\ \text{cm}=0{,}396\ \text{m}$. Trek de afstanden in dezelfde eenheid van elkaar af.

$$
r=0{,}396\ \text{m}-0{,}400\ \text{m}=-0{,}004\ \text{m}.
$$

De kogel ligt dus vier millimeter achter op de voorspelling. Ter controle kun je in de tabel direct het verschil van $-0{,}4\ \text{cm}$ aflezen.
:::

{{ exercises: 02-017, 02-018 }}

## Wat de reeks vertelt

Lees de residuen in volgorde van de tijd. In centimeters vind je $+0{,}1$, $-0{,}2$, $+0{,}1$, $-0{,}4$, $-1{,}2$ en $-2{,}4$. Zet je deze getallen uit tegen de tijd, dan krijg je een **residugrafiek**. De horizontale lijn bij nul stelt volledige overeenstemming voor. Kies nu verticaal bijvoorbeeld een halve centimeter per schaaldeel. Kleine afwijkingen die in de afstandsgrafiek nauwelijks opvielen, komen zo in beeld.

![De eerste drie residuen liggen tussen min en plus 0,3 cm. De volgende drie liggen steeds verder onder de band.](/images/natuurkunde-en-chemie/m02-residuen.svg "Residuen van de zes aflezingen. De blauwe band geeft de afgesproken foutgrens rond nul aan.")

Bij de eerste drie punten wisselt het teken en blijft de grootte binnen de afgesproken foutgrens. Bij de laatste drie punten overschat het model de afstand steeds meer. Na drie seconden is het verschil zelfs acht keer de foutgrens. Een gemiddelde over de hele rit zou verhullen wanneer het patroon begint. Positieve en negatieve residuen kunnen elkaar in een gemiddelde bovendien opheffen.

:::example Welke voorspelling past nog?
De aflezing bij $1{,}50\ \text{s}$ geeft een interval van $22{,}3$ tot $22{,}9\ \text{cm}$. De voorspelde $22{,}5\ \text{cm}$ valt daarin. Bij $2{,}00\ \text{s}$ loopt het interval van $39{,}3$ tot $39{,}9\ \text{cm}$. De voorspelde $40{,}0\ \text{cm}$ valt er net buiten. Je hebt een reden om juist tussen die twee tijdstippen extra opnamen te onderzoeken.
:::

We toetsen hier één vaste voorspelling aan een aangenomen uiterste meetfout. Een opgegeven standaardonzekerheid heeft een andere betekenis. Dan kan ook bij een goed model een meetwaarde meer dan één standaardonzekerheid afwijken. En als je $k$ zelf uit een eerdere meting hebt geschat, moet je nagaan hoeveel de voorspelling kan verschuiven door onzekerheid in die schatting.

{{ exercises: 02-019 }}

## Tussen de metingen en daarbuiten

Je wilt weten waar de kogel na $1{,}25\ \text{s}$ is. Dat tijdstip ligt tussen twee metingen. Een schatting binnen het bestreken gebied heet **interpolatie**. Welke schatting je krijgt, hangt af van de vorm van het model dat je tussen de punten gebruikt.

:::example Een koorde of een kromme?
Halverwege de twee aflezingen bij $1{,}00$ en $1{,}50\ \text{s}$ geeft de rechte verbindingslijn de afstand $(9{,}8+22{,}6)\ \text{cm}/2=16{,}2\ \text{cm}$. Die berekening veronderstelt een gelijke toename in beide helften van het tijdvak.

Het kwadratische model geeft $0{,}100\ \text{m/s}^2\cdot(1{,}25\ \text{s})^2=0{,}15625\ \text{m}$, afgerond $15{,}6\ \text{cm}$. Dat ligt zoals verwacht tussen de twee aflezingen. Een kogel die steeds sneller gaat legt in de eerste helft minder afstand af. De lagere schatting past daarbij.
:::

Een voorspelling voor vier seconden heet **extrapolatie**. Je gaat voorbij het laatste meetpunt. De formule geeft nog steeds keurig $1{,}60\ \text{m}$, maar de afwijkingen liepen al vóór het einde van de reeks op. Misschien is de kogel dan zelfs het einde van de helling gepasseerd. Een formule kent de lengte van de goot alleen als je die beperking zelf in het model opneemt.

{{ exercises: 02-020, 02-021 }}

## De grens van je conclusie

Beschrijf het **geldigheidsgebied** met de omstandigheden, het onderzochte bereik en de vereiste nauwkeurigheid. Voor deze kogel en goot strookt het model op de drie geteste tijdstippen van $0{,}50$ tot en met $1{,}50\ \text{s}$ met de aflezingen binnen drie millimeter. Op de drie latere tijdstippen voldoet het aan dat criterium niet. Het exacte moment waarop de afwijking te groot wordt, kun je uit deze reeks nog niet afleiden.

Ook de oorzaak blijft open. De goot kan onderaan vlakker zijn, of de schaal kan in het laatste deel van het camerabeeld vertekend zijn. Leg bijvoorbeeld een meetlat met bekende tussenafstanden stil in de goot en lees hem op verschillende plaatsen in het beeld af. Zo controleer je de camera zonder dat de beweging van de kogel meespeelt. Blijkt de schaal overal juist, dan heb je één verklaring minder en kun je gericht de helling onderzoeken.

{{ exercise: 02-022 }}
