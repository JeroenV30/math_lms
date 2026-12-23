Bij calorimetrie gebruik je een temperatuurverandering om een onbekende energiehoeveelheid of materiaaleigenschap te vinden. Een goed geïsoleerde beker met deksel, een thermometer en een balans volstaan voor een eerste mengproef. In de werktuigbouw en materiaalkunde meet je met preciezere calorimeters volgens hetzelfde beginsel.

:::question Een scheef gemiddelde
Je mengt in een lichte, goed geïsoleerde beker drie delen koud water met één deel warm water. Ligt de eindtemperatuur dichter bij koud, dichter bij warm of precies in het midden? Maak van je antwoord een voorspelling die je na het mengen zou kunnen toetsen.
:::

## Een grens om de beker

Trek een denkbeeldige grens om de vloeistof en het vat. Binnen die grens kan de warme portie energie aan de koude portie afstaan en kan het vat ook opwarmen. Neem eerst een ideaal geval waarin de omgeving niets uitwisselt, het vat geen merkbare bijdrage levert en alle vloeistof in dezelfde fase blijft. Voor elk deel schrijf je $C_i(T_{\mathrm f}-T_{i})$. De som van die veranderingen is nul. De warme portie levert een negatieve term, de koude een positieve. Het teken volgt uit eindtemperatuur min begintemperatuur voor elk afzonderlijk deel.

Voor twee porties water met gelijke soortelijke warmtecapaciteit valt $c$ uit de balans weg. De eindtemperatuur is dan het naar massa gewogen gemiddelde van de begintemperaturen. Bij verschillende materialen weeg je met hun warmtecapaciteiten. Een klein stuk metaal kan bij een hoog temperatuurverschil toch weinig energie bijdragen, omdat beide factoren $m$ en $c$ klein kunnen zijn vergeleken met die van het water. Het gewogen gemiddelde ligt tussen de kleinste en grootste begintemperatuur, zolang alle warmtecapaciteiten positief zijn en er geen andere energieterm nodig is.

:::example Een mengtemperatuur voorspellen
Meng $0{,}300\ \text{kg}$ water op $20{,}0\ ^\circ\text{C}$ met $0{,}100\ \text{kg}$ water op $60{,}0\ ^\circ\text{C}$. De begintemperaturen liggen ruim binnen de vloeibare fase. Bij verwaarloosbare bekerbijdrage en uitwisseling volgt $0{,}100\ \text{kg}\,(60{,}0\ ^\circ\text{C}-t_{\mathrm f}) = 0{,}300\ \text{kg}\,(t_{\mathrm f}-20{,}0\ ^\circ\text{C})$, met de verschillen in kelvin. De warme portie bestrijkt bij afkoeling drie keer het temperatuurtraject van de koude portie. De koude portie stijgt daarom een kwart van het totale verschil van $40{,}0\ \text{K}$. Dat geeft $t_{\mathrm f}=30{,}0\ ^\circ\text{C}$, zonder tussentijds af te ronden. Controleer dat de uitkomst tussen $20{,}0\ ^\circ\text{C}$ en $60{,}0\ ^\circ\text{C}$ ligt, aan de koude kant zoals verwacht.
:::

{{ exercises: 07-016, 07-017 }}

## De calorimeter kalibreren

In een echte beker kan het materiaal van de wand een paar procent van de warmte opnemen. Een praktische manier om dat mee te rekenen is de effectieve warmtecapaciteit van de opstelling bepalen met een proef waarvan je de overige grootheden kent. Laat de beker eerst met het koude water in evenwicht komen. Voeg een gewogen hoeveelheid warm water toe, meng en registreer de temperatuur snel. De warme portie staat energie af. Het koude water neemt een berekenbaar deel op. Het verschil tussen beide hoeveelheden deel je door de temperatuurstijging van de beker om zijn warmtecapaciteit te krijgen.

:::example Het vat krijgt een eigen term
Een beker met $0{,}100\ \text{kg}$ water begint op $20{,}0\ ^\circ\text{C}$. Je voegt $0{,}100\ \text{kg}$ water van $40{,}0\ ^\circ\text{C}$ toe. De eindtemperatuur blijkt $29{,}5\ ^\circ\text{C}$. Gebruik $c=4180\ \text{J/(kg·K)}$ en verwaarloos uitwisseling met de kamer. Het warme water staat $0{,}100\ \text{kg}\cdot 4180\ \text{J/(kg·K)}\cdot 10{,}5\ \text{K}=4389\ \text{J}$ af. Het koude water neemt met een stijging van $9{,}5\ \text{K}$ in totaal $3971\ \text{J}$ op. Voor het vat blijft $418\ \text{J}$ over. De warmtecapaciteit van de beker is dan $418\ \text{J}/(9{,}5\ \text{K})\approx44\ \text{J/K}$. Die grootteorde is ruim kleiner dan die van de koude portie, $418\ \text{J/K}$, zoals de kleine correctie op de ideale mengtemperatuur al suggereert. Het cijfer is alleen te interpreteren samen met de afleesprecisie en de aanname over warmteverlies.
:::

Als er tijdens het mengen energie naar de kamer stroomt, schrijft deze berekening die energie ten onrechte volledig aan de beker toe. Je afgeleide bekerwaarde wordt dan te groot. Voor een herhaalbare kalibratie houd je deksel, sensorpositie en meettijd gelijk en onderzoek je het effect van extra isolatie. Een gewogen hoeveelheid bij de juiste temperatuur betekent ook dat je de temperatuur meet vlak vóór de vloeistof de beker ingaat. Bij langzaam overgieten kan zij intussen merkbaar veranderen.

{{ exercises: 07-018, 07-019 }}

## Een onbekend materiaal onderzoeken

Een toepassing is de bepaling van de soortelijke warmtecapaciteit van een metalen monster. Breng het monster in een warmwaterbad op een gemeten temperatuur. Verplaats het naar de beker met koel water en bepaal de nieuwe evenwichtstemperatuur. Als er geen water uit het warme bad aan het monster blijft hangen en verlies tijdens de overdracht gering is, kun je de energieafgifte van het metaal gelijkstellen aan de energietoename van beker en water samen.

:::example Metaal en water in één balans
Neem $0{,}200\ \text{kg}$ metaal op $80{,}0\ ^\circ\text{C}$ en $0{,}100\ \text{kg}$ water op $20{,}0\ ^\circ\text{C}$. De beker met warmtecapaciteit $40\ \text{J/K}$ begint ook op $20{,}0\ ^\circ\text{C}$. Na het mengen vind je $30{,}0\ ^\circ\text{C}$. De koude kant neemt $(418\ \text{J/K}+40\ \text{J/K})\cdot10{,}0\ \text{K}=4580\ \text{J}$ op. Het metaal koelt $50{,}0\ \text{K}$ af. Voor de soortelijke warmtecapaciteit volgt $4580\ \text{J}/(0{,}200\ \text{kg}\cdot 50{,}0\ \text{K})=458\ \text{J/(kg·K)}$. Op basis van de gegeven nauwkeurigheid is ongeveer $460\ \text{J/(kg·K)}$ passend. Dat is ongeveer een negende van de waarde voor vloeibaar water. Een materiaalidentificatie vraagt ook onzekerheden en een onafhankelijke eigenschap, bijvoorbeeld dichtheid.
:::

{{ exercises: 07-020 }}

## Een afwijking verklaren

Als warm water onderweg afkoelt, daalt de begintemperatuur die in de balans thuishoort. Als het mengsel pas na een halve minuut gemeten wordt, kan de gemeten eindtemperatuur al lager zijn dan de temperatuur direct na volledig mengen. Die effecten kunnen beide een te lage mengtemperatuur opleveren. Ze zijn met aparte controles te onderzoeken. Meet bijvoorbeeld de temperatuur vlak bij de ingang van de beker, en volg in een tweede proef het verdere temperatuurverloop nadat de vloeistof gemengd is. Voor langzaam en betrekkelijk gelijkmatig verlies over een kort interval kun je de afkoelcurve bekijken en terugschatten naar het moment van mengen. Je controleert die aanname bij herhaling en verandert één factor tegelijk.

Een gemeten temperatuur buiten het verwachte bereik vraagt aandacht voor het waarnemingsmodel. Denk aan een sonde die de warme bekerwand raakt of aan aflezing terwijl de sensor zelf nog warmer is dan het mengsel. Sluit ook een extra warmtebron uit. Een gewogen gemiddelde blijft een toetsbare voorspelling onder zijn veronderstellingen, zelfs wanneer de praktijk een extra energieterm vraagt.

{{ exercises: 07-021 }}
