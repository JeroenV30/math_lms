## Meetvraag en voorspelling

Volgt de afstand tussen lichte franjes bij een dubbelspleet de afstand tot het waarnemingsscherm, en welke golflengte past bij het patroon? Gebruik daarvoor de gesimuleerde meetgegevens in deze les. De afstand tussen de middelpunten van de spleten is $d=(0{,}250\pm0{,}010)\ \text{mm}$. De schermen staan op drie afstanden. Elke afstand $L$ heeft een onzekerheid van $0{,}005\ \text{m}$. De posities $x$ komen uit een denkbeeldige detectorafbeelding met een vaste lengteschaal, met een afleesgrens van $0{,}08\ \text{mm}$ per maximum.

De schermcoördinaat heeft een willekeurig nulpunt. Het centrale maximum ligt daardoor in de tabel steeds rond $x=0{,}30\ \text{mm}$. Stel als model $x_m=x_0+b\,m$. Binnen één opname is de helling $b$ de afstand tussen naburige heldere franjes. Als de spleetafstand en golflengte gelijk blijven, voorspelt het model voor kleine hoeken $b/L=\lambda/d$. Je kunt deze voorspelling testen zonder eerst te weten welke golflengte de simulatie oplevert.

| Afstand $L$ (m) | $x_{-2}$ (mm) | $x_{-1}$ (mm) | $x_0$ (mm) | $x_1$ (mm) | $x_2$ (mm) |
| ---: | ---: | ---: | ---: | ---: | ---: |
| 0,600 | −2,25 | −0,98 | 0,31 | 1,57 | 2,85 |
| 1,000 | −3,96 | −1,82 | 0,30 | 2,41 | 4,55 |
| 1,400 | −5,60 | −2,67 | 0,31 | 3,28 | 6,26 |

## De helling bepalen

Gebruik de uiterste waarden. Tussen orde $-2$ en orde $+2$ liggen vier tussenruimten. Een gemeenschappelijke verschuiving in het gekozen nulpunt valt weg in het verschil. Vier tussenruimten middelen bovendien kleine afwijkingen in de posities uit. Je zou ook een rechte door alle vijf punten kunnen passen. Controleer in dat geval of de middelpuntposities en de overige franjes weinig en zonder systematische trend van de rechte afwijken.

:::example Eén reeks verwerken
Voor $L=1{,}000\ \text{m}$ meet je tussen de uiterste maxima $4{,}55-(-3{,}96)=8{,}51\ \text{mm}$. Dat is $8{,}51\cdot10^{-3}\ \text{m}$. Delen door vier geeft $b=2{,}1275\ \text{mm}$. Neem als conservatieve afleesgrens op het verschil de som van beide grenzen, $0{,}16\ \text{mm}$. De grens op $b$ wordt dan $0{,}04\ \text{mm}$.

De geschatte verhouding $b/L$ is $2{,}1275\cdot10^{-3}$. Bereken ook de grenswaarden. Met $b$ aan de lage en $L$ aan de hoge kant krijg je $2{,}077\cdot10^{-3}$. In het andere uiterste krijg je $2{,}178\cdot10^{-3}$. De verhouding van de lengtes is dimensieloos. Het interval is een uiterste-waardenschatting uit de opgegeven grenzen.
:::

{{ exercises: 21-028, 21-029 }}

## De meetreeksen vergelijken

Bij $L=0{,}600\ \text{m}$ volgt voor $b$ een waarde van $1{,}275\ \text{mm}$. De verhouding $b/L$ ligt dan tussen ongeveer $2{,}041\cdot10^{-3}$ en $2{,}210\cdot10^{-3}$. Bij $L=1{,}400\ \text{m}$ geeft de methode $b=2{,}965\ \text{mm}$ en liggen de uiterste waarden van $b/L$ rond $2{,}082\cdot10^{-3}$ en $2{,}154\cdot10^{-3}$. De drie intervallen overlappen. Ook in de tabel zie je dat een grotere $L$ samenvalt met een grotere $b$. De gemeten verhoudingen zijn verenigbaar met één constante voor deze drie schermstanden. Het vergelijken van intervallen geeft hier een directe controle op de schaalregel. Met veel reeksen en een kansmodel voor de meetfouten kun je een statistische vergelijking uitvoeren.

Meet dichter bij een scherm of bij hogere orden, dan kan de kleine-hoekbenadering merkbaar afwijken. Hier is bij de buitenste franje $|y|/L$ ongeveer $0{,}0043$. De hoek van ongeveer $0{,}0043\ \text{rad}$ maakt de verschillen tussen sinus, tangens en de hoek in deze gegevens veel kleiner dan de afleesgrens. Een kleine afwijking van de rechte in dit bereik zou je dus eerst proberen te verklaren met afleesruis, een schaalfout of de uitlijning van het scherm.

{{ exercise: 21-030 }}

## Een golflengte met onzekerheid rapporteren

Voor de langste afstand vind je $\lambda\approx d\,b/L$. Zet $d$ om naar $2{,}50\cdot10^{-4}\ \text{m}$ en neem $b/L\approx2{,}118\cdot10^{-3}$. Dat geeft ongeveer $5{,}29\cdot10^{-7}\ \text{m}$, ofwel $529\ \text{nm}$. Gebruik voor een ondergrens de lage waarde van $d$ en de lage waarde van $b/L$. Voor de bovengrens neem je de twee hoge waarden. Het resultaat ligt tussen ongeveer $500\ \text{nm}$ en $560\ \text{nm}$. Voor deze simulatie kun je dus rapporteren $\lambda\approx(530\pm30)\ \text{nm}$ als conservatieve marge.

De onzekerheid van de spleetafstand bedraagt ongeveer vier procent en komt in de schatting voor iedere opname terug. Meer opnamen bij andere schermstanden kunnen je helpen om het verband tussen $b$ en $L$ beter te toetsen. Een schaalfout in $d$ blijft echter doorwerken. Het optisch schatten van $d$ uit een patroon bij een onafhankelijk bekende golflengte is een mogelijke kalibratie. Met één onbekend patroon en één schermopstelling bepaal je de verhouding $\lambda/d$ en kun je niet afzonderlijk beide grootheden vrij kiezen en vaststellen.

:::challenge Ontwerp een vergelijking met een tweede kleur
Je krijgt gesimuleerde detectorbeelden voor een tweede smalbandige kleur en dezelfde dubbelspleet. Formuleer een meetplan waarmee je kunt vaststellen welke van de twee kleuren de langste golflengte heeft. Leg vast wat gelijk blijft, hoe je de franjes selecteert en hoeveel verschil nodig is voordat je een conclusie trekt. Denk ook aan een fout in de beeldschaal die beide afbeeldingen op dezelfde manier beïnvloedt.
:::

{{ exercises: 21-031, 21-032 }}
