## Lading bij een knooppunt

Stel je een aftakking voor met drie aangesloten takken. Van links stroomt per seconde $12\ \text{mC}$ het knooppunt in. Naar rechts stroomt $5\ \text{mC}$ per seconde eruit. Als er verder niets gebeurt, zou iedere seconde $7\ \text{mC}$ op het knooppunt achterblijven. In een stationair model loopt die lading per seconde door de derde tak weg. Anders zou de toenemende lading in de omgeving van het knooppunt de elektrische toestand veranderen.

:::question Een pijl teruglezen
Voor een onbekende stroom teken je een pijl uit het knooppunt. De vergelijking geeft als oplossing $-3\ \text{mA}$. Wat betekenen het minteken en het getal afzonderlijk? Zou je de pijl vooraf in de andere richting mogen tekenen om de uitkomst positief te krijgen?
:::

De **knooppuntregel van Kirchhoff** zegt dat de som van de stromen naar het knooppunt in stationaire toestand gelijk is aan de som van de stromen eruit. Je mag alle stroom die binnenkomt positief schrijven en alle stroom die weggaat negatief, zolang je die afspraak bij het knooppunt consequent gebruikt. De som met tekens is dan nul. Een minteken bij een onbekende betekent dat de werkelijke stroom in de tegengestelde richting van de gekozen pijl loopt. De vergelijking behandelt die richting op dezelfde manier als een coördinaat die negatief blijkt te zijn.

:::example Een ontbrekende takstroom
Er gaat $7\ \text{mA}$ een knooppunt in. Er gaat $11\ \text{mA}$ via een tweede tak weg. Teken een pijl $I_3$ uit het knooppunt langs de derde tak. De vergelijking luidt $7\ \text{mA}-11\ \text{mA}-I_3=0$. Daaruit volgt $I_3=-4\ \text{mA}$. De derde tak voert dus $4\ \text{mA}$ aan. Controleer de balans met de werkelijke richtingen. De twee ingaande stromen bedragen samen $11\ \text{mA}$, gelijk aan de uitgaande stroom.
:::

{{ exercises: 18-014, 18-015 }}

## Potentiaal langs een lus

Kies een beginpunt en loop in gedachten door een stationaire kring terug naar dat punt. Tel steeds de verandering in elektrische potentiaal op. De eerste en de laatste potentiaal zijn dezelfde, dus de som van de verschillen is nul. Dat is de **lusregel van Kirchhoff** voor het gelijkstroommodel dat we hier gebruiken. Bij een ideale bron betekent van min naar plus lopen een toename van de potentiaal. Bij een weerstand betekent meelopen met de stroom een daling. Keer je je route om, dan krijgen alle termen het omgekeerde teken. De twee vergelijkingen zeggen dan hetzelfde.

:::example Eén bron en twee spanningsvallen
Een ideale bron van $10\ \text{V}$ is in serie geschakeld met weerstanden van $100\ \Omega$ en $400\ \Omega$. Loop vanaf de negatieve klem door de bron en vervolgens met de stroom door beide weerstanden. Bij de bron stijgt de potentiaal met $10\ \text{V}$. De andere twee termen zijn $-I(100\ \Omega)$ en $-I(400\ \Omega)$. Samen moeten die drie termen nul geven.

$$
I=\frac{10\ \text{V}}{500\ \Omega}
=0{,}020\ \text{A}
$$

De dalingen bedragen $2{,}0\ \text{V}$ en $8{,}0\ \text{V}$. In de gekozen richting is de luscontrole $+10-2{,}0-8{,}0=0$ in volt. Tegen de gekozen rondgang in komt er $-10+8{,}0+2{,}0=0$ te staan. Het onderdeelgedrag en de fysieke stroom zijn in beide gevallen gelijk.
:::

{{ exercises: 18-016, 18-017 }}

## Twee bronnen en een gedeeld knooppunt

De regels zijn ook bruikbaar als je geen paar meer kunt vinden dat alleen serie of parallel staat. Kies één knooppunt als referentie van $0\ \text{V}$. Elke takstroom door een weerstand is dan het potentiaalverschil van zijn twee uiteinden gedeeld door zijn weerstand, met een teken dat afhangt van de gekozen richting. Één onbekende knooppuntpotentiaal bepaalt zo meerdere takstromen tegelijk. De knooppuntregel geeft aan welke waarde die potentiaal moet hebben.

:::example Een knooppunt tussen twee bronnen
Een ideaal netwerk heeft drie vaste potentiaalniveaus ten opzichte van dezelfde referentie. Links is $6\ \text{V}$ ingesteld via een bron, rechts $3\ \text{V}$ via een tweede bron en onder het knooppunt ligt de referentie van $0\ \text{V}$. Vanuit elk niveau loopt één weerstand van $300\ \Omega$ naar een gemeenschappelijk knooppunt met onbekende potentiaal $V_\text{k}$. Kies alle pijlen naar het knooppunt. De drie getekende stromen zijn $(6\ \text{V}-V_\text{k})/(300\ \Omega)$, $(3\ \text{V}-V_\text{k})/(300\ \Omega)$ en $(0\ \text{V}-V_\text{k})/(300\ \Omega)$.

Omdat alle noemers gelijk zijn, volgt uit de som van de stromen dat $9\ \text{V}-3V_\text{k}=0$. Het knooppunt ligt op $3\ \text{V}$. Vanaf links komt $10\ \text{mA}$ aan en naar de referentie loopt $10\ \text{mA}$ weg. Rechts zijn de potentialen aan beide uiteinden gelijk en loopt er geen stroom. De nulstroom volgt uit de oplossing en werd niet aangenomen bij het opstellen van de vergelijking.
:::

{{ exercises: 18-018, 18-019 }}

## Een oplossing controleren

Bekijk bij elk resultaat eerst de stroomrichting, daarna de orde van grootte. Bij een weerstand zonder eigen bron moet de conventionele stroom van hogere naar lagere potentiaal lopen. Deel je in gedachten een typische spanning van enkele volt door enkele honderden ohm, dan verwacht je milliampères tot enkele tientallen milliampères. De precieze waarde moet daarnaast voldoen aan de ladingbalans en aan de spanningsbalans. Een controlelus die je niet bij het oplossen gebruikte, kan een tekenfout aan het licht brengen.

Het model veronderstelt ideale draden, vaste componenten en een stationaire toestand. Een veranderende magnetische flux kan later om een uitgebreidere beschrijving van spanningen rond een lus vragen. Ook vlak na het sluiten van een schakelaar moet een echte kring zich nog instellen. Voor de gelijkstroomnetwerken in deze module houden we de toestand vast en gebruiken we de regels om de onderlinge consistentie van stromen en potentialen te bewaken.
