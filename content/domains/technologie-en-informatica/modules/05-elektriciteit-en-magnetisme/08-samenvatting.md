## Begin met de energieketen

De inductiering uit Faradays proef brengt twee gescheiden stroomkringen samen rond een ijzeren kern. Dat op de latere technische tekening twee stellen draadeinden zichtbaar zijn, helpt je de bouw begrijpen. De werking volgt uit het tijdsverloop van de waarneming. De tweede wikkeling reageert op de verandering die ontstaat bij het schakelen van de eerste kring. In een transformator keert die verandering telkens terug. In een generator zorgt relatieve beweging tussen het veld en de wikkelingen voor veranderende flux. In een motor benut je juist de kracht die een stroomvoerende geleider in een extern veld ondervindt.

Je kunt de apparaten onderscheiden aan de hand van hun gebruiksvraag. Een aandrijving moet voldoende koppel leveren om een last op het gewenste moment te bewegen. Een generator moet bij een beoogde bedrijfstoestand nuttig elektrisch vermogen kunnen leveren. Een transformator past een wisselende spanning aan, binnen een energiebalans en met stroomsterkten die bij de verhouding horen. Voor ieder apparaat benoem je de energiebron, het gewenste nuttige vermogen en het deel dat in verliezen eindigt. Daarna bepaal je welk elektrisch en magnetisch model voldoende is om een keuze te maken.

## Rekenregels met hun voorwaarden

| Vraag | Verband | Voorwaarde |
| --- | --- | --- |
| Hoeveel lading passeert per tijd? | $I=\Delta Q/\Delta t$ | Gemiddelde over het tijdsinterval |
| Welke stroom trekt een weerstand? | $U=IR$ | Ohmse weerstand bij gelijke omstandigheden |
| Welk vermogen neemt een last op? | $P=UI$ | Constante gelijkspanning en gelijkstroom |
| Hoeveel warmtevermogen ontstaat in een weerstand? | $P=I^2R$ | Constante stroom of effectieve stroom bij wisselstroom |
| Hoeveel energie wordt omgezet? | $E=Pt$ | Constant of passend gemiddeld vermogen |
| Welke kracht werkt op een actief draadstuk? | $F=BIL$ | Draadstuk loodrecht op een uniform uitwendig veld |
| Hoe groot is de flux door een vlak? | $\Phi=BA\cos\theta$ | Uniform veld, hoek met de loodlijn |
| Hoe groot is de gemiddelde opgewekte spanning? | $|\overline{U}_\text{ind}|=N|\Delta\Phi|/\Delta t$ | Gelijke fluxverandering per winding |
| Hoe veranderen de spanningen van een transformator? | $U_s/U_p=N_s/N_p$ | Ideale transformator met wisselende flux |
| Hoeveel invoer verschijnt als nuttige uitvoer? | $\eta=P_\text{nuttig}/P_\text{in}$ | Beide vermogens over dezelfde bedrijfstoestand |

De balans sluit als ingevoerd vermogen gelijk is aan nuttige uitvoer plus verliezen, zolang je een stationaire toestand of een passend gemiddelde zonder netto verandering in opgeslagen energie gebruikt. Elke berekening begint met de vraag welke grootheid echt vastligt. Bij vergelijking van transportvarianten houd je bijvoorbeeld het ontvangen vermogen gelijk. Bij vergelijking van twee weerstanden op een identieke ideale bron houd je de spanning gelijk. Zodra je dat onderscheid maakt, kun je ook uitleggen waarom een hogere weerstand soms met meer en soms met minder warmtevermogen samengaat.

## Controleer een uitkomst aan de hand van een tweede redenering

:::example Gelijke uitgang, andere leidingstroom
Een installatie ontvangt 48 W elektrisch vermogen bij 24 V. In het model is de leidingweerstand over de hele route samen 0,5 Ω en gaat het om een ohmse ontvangende belasting. De leidingstroom is 2 A. De warmteontwikkeling is dan 2 W. Leg nu vast dat de ontvangende installatie via een ideale transformator 48 W ontvangt terwijl de spanning aan het einde van de leiding 48 V wordt. De leidingstroom wordt 1 A en de warmteontwikkeling 0,5 W. Bij de eerste variant moet de lijn bij de bronkant 50 W opnemen, bij de tweede 48,5 W. De vermindering van het bronvermogen, 1,5 W, is precies het verschil in de berekende verliezen. De hogere spanning vraagt buiten het ideale model om een afzonderlijke beoordeling van apparatuur en isolatie.
:::

Eenheden en verhoudingen bieden een snelle controle. Een afgeleide stroom heeft de eenheid volt per ohm of watt per volt, beide ampère. Een vermogensverhouding moet dimensieloos zijn. Bij inductie geeft de eenheid weber per seconde volt. Verwacht je ongeveer de helft van de stroom, dan verwacht je ongeveer een kwart van het ohmse verlies, zolang de weerstand gelijk blijft. En als je berekende nuttige uitvoer bij een passief apparaat meer vermogen bevat dan de invoer, zoek je eerst naar een omgewisselde verhouding, een onjuiste waarde of een ontbrekende energiestroom.

## Van formule naar beargumenteerde keuze

Voor het ontwerppracticum heb je harde eisen geformuleerd en twee varianten voor dezelfde taak vergeleken. Het kiezen van dezelfde meetgrens maakte de vergelijking interpreteerbaar. Een zwakke marge maakt een extra meetpunt relevant. Een model dat het gewenste vermogen bij één toerental haalt, zegt nog weinig over bediening bij heel lage of hoge snelheid. Daarom formuleer je meetpunten die niet alleen waarschijnlijk een goede uitkomst geven. Je kiest ook gevallen waarin het model het meest gevoelig is voor aannames over verliezen, actieve regeling of belasting.

:::summary Zelfcontrole voor de toets
Je bent klaar om verder te gaan als je een kring kunt doorrekenen, kunt voorspellen hoe een veld of kracht verandert, en bij inductie kunt aanwijzen wat met de tijd verandert. Je kunt daarnaast voor een motor, generator en transformator het nuttige vermogen benoemen, uitleggen waarom een open kring stroom verhindert en een veranderende flux spanning kan opwekken en een ontwerpkeuze onderbouwen met een eis, een berekening en een testpunt.
:::

{{ quiz }}
