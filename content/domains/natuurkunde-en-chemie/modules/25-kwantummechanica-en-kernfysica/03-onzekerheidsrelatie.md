## Wat betekent een brede verdeling?

Een sinus met één golflengte loopt in het ideale geval door zonder duidelijk midden. Je kunt de golflengte heel precies noemen, maar de sinus zelf wijst geen kleine zone aan waarin het deeltje waarschijnlijk is. Neem je golven met verschillende golflengten samen, dan kunnen ze elkaar op de ene plaats versterken en op een andere plaats verzwakken. Zo vorm je een golfpakket met een plaatsverdeling die wel een duidelijk midden kan hebben.

:::question Een smaller pakket
Je vergelijkt twee pakketten voor dezelfde soort deeltjes. In de ene voorbereiding registreert een ideale detector bijna alle treffers binnen een veel smallere zone dan in de andere. Wat verwacht je dan van de kleinste haalbare impulsbreedte van het smalle pakket?
:::

Het woord *onzekerheid* kan verschillende dingen betekenen. Als de schaal van een detector verkeerd is ingesteld, liggen veel of alle metingen systematisch verkeerd. Als de positiesensor korrelig meet, registreert hij elke plaats slechts tot op een bepaald interval. Je kunt in beide gevallen de detector verbeteren. In de kwantummechanica is er daarnaast de spreiding die overblijft als het apparaat ideaal is. Bereid steeds een exemplaar in dezelfde toestand en meet per exemplaar één grootheid. Dan vormen de gemeten plaatsen of impulsen een verdeling. De standaardafwijkingen van deze verdelingen noemen we hier $\Delta x$ en $\Delta p_x$.

## De grens van Heisenberg

Voor de positie en impulscomponent langs dezelfde richting geldt:

$$
\Delta x\,\Delta p_x\geq\frac{\hbar}{2},
\qquad \hbar=\frac{h}{2\pi}.
$$

De relatie koppelt de spreidingen in twee soorten herhaalde metingen aan dezelfde voorbereiding. Voor een klein $\Delta x$ kan de theoretische ondergrens van $\Delta p_x$ groot zijn. Er bestaat geen algemene regel dat beide spreidingen altijd precies op de grens uitkomen. Er zijn voorbereidingen die de grens halen en er zijn voorbereidingen met een product dat er ruim boven ligt. Let ook op de richting: een spreiding in de $x$-positie staat in deze uitdrukking tegenover de $x$-component van de impuls. De linker- en rechterkant hebben beide de eenheid $\text{J·s}$.

:::example Een ondergrens berekenen
In een ideaalmodel heeft een elektron in de $x$-richting een plaatsspreiding van $0{,}100\ \text{nm}$. In SI is dat $1{,}00\times10^{-10}\ \text{m}$. Met $\hbar\approx1{,}055\times10^{-34}\ \text{J·s}$ volgt:

$$
\Delta p_x\geq\frac{\hbar/2}{\Delta x}
  \approx5{,}28\times10^{-25}\ \text{kg·m/s}.
$$

De eenheid klopt, want $\text{J·s/m}=\text{kg·m/s}$. Dat is een kleine impuls op menselijke schaal. Voor een elektron met massa $9{,}11\times10^{-31}\ \text{kg}$ komt de ondergrens bij $\Delta p_x=m\Delta v_x$ overeen met ongeveer $5{,}8\times10^5\ \text{m/s}$. Deze grens ligt ruim onder de lichtsnelheid. Voor een toestand met snelheden van die orde is de niet-relativistische omrekening bruikbaar. De plaatsspreiding bepaalt hier de ondergrens. Om de werkelijke impulsspreiding te kennen heb je de toestand nodig.
:::

{{ exercises: 25-010, 25-011, 25-012 }}

## Een scherpere uitkomst en een nauwere voorbereiding

Het verschil tussen resolutie en toestand kun je testen met twee soorten simulaties. In de eerste geef je twee positiesensoren dezelfde, nauwkeurig bekende kansverdeling. Eén sensor rondt elke geregistreerde positie af op een fijn rooster. De andere gebruikt een grof rooster. De histogrammen kunnen er zichtbaar anders uitzien, terwijl de theoretische spreiding van de voorbereiding gelijk gebleven is. In de tweede simulatie houd je de sensor gelijk en maak je het golfpakket smaller. Dan veranderen de voorspellingen voor ideale plaatsmetingen en ook de ondergrens voor de impulsspreiding.

:::example Is een paar metingen verenigbaar?
Voor dezelfde veronderstelde toestand meldt een ideaal programma $\Delta x=2{,}0\ \text{nm}$ en $\Delta p_x=1{,}0\times10^{-26}\ \text{kg·m/s}$. Zet $2{,}0\ \text{nm}$ om in $2{,}0\times10^{-9}\ \text{m}$. Het product bedraagt $2{,}0\times10^{-35}\ \text{J·s}$, terwijl $\hbar/2$ ongeveer $5{,}27\times10^{-35}\ \text{J·s}$ is. Het product is minder dan de helft van de ondergrens. Met de aangegeven twee significante cijfers kun je dat verschil niet met afronding verklaren. Controleer of beide cijfers standaardafwijkingen in dezelfde toestand zijn en of de eenheden bij de uitvoer kloppen.
:::

Omgekeerd kan een product boven de ondergrens een noodzakelijke controle doorstaan zonder dat het hele model bewezen is. Veel verschillende verdelingen kunnen dezelfde standaardafwijking hebben. Om te weten of je bijvoorbeeld een symmetrische top hebt of twee gescheiden pieken, moet je meer van de verdeling meten. Zo houd je een toets van één verplichte eigenschap en een toets van de hele voorspelling uit elkaar.

{{ exercises: 25-013, 25-014 }}

## Dezelfde natuurkunde op gewone schaal

Denk aan een model waarin een korrel een massa van $1{,}0\ \text{mg}$ heeft. De omrekening naar kilogram geeft $1{,}0\times10^{-6}\ \text{kg}$. Geef haar voor de vergelijking dezelfde plaatsspreiding als het elektron uit het eerste voorbeeld. Omdat $\hbar$ en $\Delta x$ gelijk zijn, geeft de relatie dezelfde ondergrens voor de impuls. De ondergrens voor de snelheidsspreiding daalt dan tot ongeveer $5{,}3\times10^{-19}\ \text{m/s}$. Zo'n getal is in deze vergelijking verwaarloosbaar naast snelheidsverschillen die een alledaagse meting kan onderscheiden.

De vergelijking voorspelt hier uitsluitend een minimum. Een korrel in een werkelijk systeem kan door temperatuurverschillen of beweging van de omgeving een veel grotere gemeten spreiding hebben. In het voorbeeld bepaalt de schaal in welke beschrijving je de ondergrens moet meenemen. Het ontbreken van een zichtbaar kwantumeffect bij een korrel heft de relatie niet op.
