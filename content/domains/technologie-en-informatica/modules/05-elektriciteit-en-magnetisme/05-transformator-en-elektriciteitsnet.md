## Twee wikkelingen en een gedeeld veld

Stel dat een elektrische machine een hogere spanning produceert dan de aangesloten apparatuur nodig heeft. Er is een manier nodig om het spanningsniveau te veranderen en nuttig vermogen aan de last te blijven leveren. Een transformator gebruikt twee wikkelingen die magnetisch zijn gekoppeld. De primaire wikkeling is de ingang, de secundaire de uitgang. Een kern helpt de magnetische flux van de ene wikkeling ook door de andere te leiden. Bij een gewone transformator met twee gescheiden wikkelingen kruisen de ladingen van de eerste kring daarbij de isolatie tussen de wikkelingen niet.

:::question Een batterij als voedingsbron
Een ideale spoelproef begint met een geopende schakelaar tussen een batterij en de primaire wikkeling. Waarom verwacht je bij het sluiten een tijdelijke spanning in de secundaire wikkeling en in de stabiele toestand daarna geen aanhoudende secundaire spanning?
:::

Dit is dezelfde natuurkundige vraag als bij Faradays ring. Een wisselspanning aan de ingang laat de flux in de kern veranderen en daardoor ontstaat ook in de secundaire wikkeling steeds inductiespanning. Bij een batterij kunnen het aansluiten en losmaken tijdelijke veranderingen geven. Als de primaire stroom daarna stabiel is, verandert de flux niet verder. Een gewone transformator werkt daarom voor continue omzetting met een wisselend signaal. Een systeem met een batterij kan er wel gebruik van maken als een apart circuit eerst een wisselende aandrijving maakt.

## Hoe de verhouding tot stand komt

Bij een ideale transformator delen de wikkelingen dezelfde veranderende flux per winding en verwaarloos je verliezen. Twee windingen hebben bij dezelfde fluxverandering dubbel zoveel geïnduceerde spanning als één winding. Met aantallen windingen $N_p$ en $N_s$ en spanningen $U_p$ en $U_s$ is de verhouding $U_s/U_p=N_s/N_p$. Voor de spanningen gebruik je op beide plaatsen dezelfde maat. In een sinusvormig wisselspanningsmodel zijn dat gewoonlijk effectieve waarden. Een effectieve stroom drukt uit welke gelijkstroom in een zuivere weerstand hetzelfde gemiddelde warmtevermogen zou veroorzaken.

Een ideale transformator levert evenveel gemiddeld vermogen aan de last als hij opneemt. Voor een ohmse belasting in het sinusmodel kun je met effectieve waarden schrijven dat $U_p I_p=U_s I_s$. Dit product geeft in deze situatie het werkelijk overgedragen gemiddelde vermogen. Met een belasting die de stroom uit fase brengt met de spanning moet ook de faseverschuiving worden meegenomen. Bij de ideale transformator daalt de beschikbare stroom als je bij hetzelfde vermogen de spanning verhoogt. In een echte transformator moet extra vermogen de verliezen in onder meer de wikkelingen en kern dekken.

:::example Een spanning verlagen
Een ideale transformator krijgt 24 V effectieve wisselspanning over zijn 600 primaire windingen. De secundaire telt 150 windingen. De secundaire spanning is $150/600$ maal 24 V, dus 6 V. Een aangesloten ohmse last neemt bij deze spanning 2 A effectieve stroom op. Haar vermogen is 12 W. De primaire moet eveneens 12 W ontvangen en trekt dus 0,5 A bij 24 V. De spanning daalt met factor vier en de stroom in de secundaire is viermaal de primaire stroom. Het ontwerp voldoet aan de energiebalans van het verliesloze model. Voor de werkelijke waarde onder belasting moet je de interne verliezen en wikkelweerstand kennen.
:::

{{ exercises: 05-026, 05-027 }}

## Een hogere spanning voor vervoer

Bij een lange leiding wil je een gegeven vermogen overdragen. In een eenvoudig model komt aan de ontvangkant een ohmse belasting voor, aangesloten op een transformator waarmee je het gewenste spanningsniveau herstelt. Voor hetzelfde vermogen aan het eind van de leiding betekent een hogere spanning aan die ontvangkant een kleinere stroom door de kabel. Het leidingverlies is $P_\text{verlies}=I^2R_\text{lijn}$, waarin $R_\text{lijn}$ alle weerstand in het stroompad voorstelt. Maak je de spanning tienmaal zo hoog bij gelijk ontvangen vermogen en gelijke totale weerstand, dan wordt de stroom tienmaal zo klein en het leidingverlies honderdmaal zo klein.

![Blokschema van generator via twee transformatoren en een lange leiding naar een verbruiker.](/images/technologie-en-informatica/m05-elektriciteitstransport.svg "Een hogere spanning en kleinere stroom beperken in het rekenmodel de opwarming van de lange leiding.")

:::example Berekenen aan dezelfde leiding
Een last krijgt aan het eind van een modelleiding 600 W geleverd. Vergelijk 30 V en 120 V als ontvangstspanning bij een totale leidingweerstand van 0,40 Ω. Bij 30 V is de stroom 20 A, bij 120 V 5 A. De verliesvermogens zijn $20^2$ maal 0,40 W en $5^2$ maal 0,40 W, dus 160 W en 10 W. De factor zestien volgt uit een viermaal kleinere stroom. Aan het begin van de leiding is in het tweede geval 610 W nodig. De leiding heeft daar een spanningsval van 2 V, zodat de bronkant 122 V moet leveren. De berekening onderscheidt daarmee de opgegeven spanning aan de ontvangstkant van de spanning aan het begin van de leiding.
:::

{{ exercises: 05-028, 05-029 }}

## De grens van de winst

Voor dezelfde leiding en eenzelfde over te dragen vermogen verlaagt een hogere transportspanning de warmteontwikkeling. Hogere spanning stelt tegelijk zwaardere eisen aan isolatie, afstanden, beveiliging en onderhoud. Een dikkere geleider kan bij gelijke lengte en hetzelfde materiaal de weerstand verlagen. Daar kunnen meer materiaalkosten en zwaardere constructies tegenover staan. Bij korte verbindingen kan de winst in de leiding onvoldoende zijn om extra omzetters te rechtvaardigen. Bij sommige zeer lange verbindingen, zoals lange onderzeese verbindingen, is transport met hoogspanningsgelijkstroom aantrekkelijk met omzetting aan beide uiteinden. De afweging betreft dan een heel systeem van kabel en stations, met ook beperkingen van het wisselstroommodel dat hier als eerste model dient.

Wie de netkosten draagt en hoe de baten verdeeld zijn, hangt eveneens samen met het ontwerp. Een kabeltracé heeft gevolgen voor grondeigenaren en omwonenden. Afnemers hebben behoefte aan een geschikte spanning en betrouwbare levering. De netwerkbeheerder moet onderdelen kunnen onderhouden en rekening houden met uitval, groei van de vraag en teruglevering. De berekening van het warmteverlies geeft één controleerbare maat. Pas met een gedeelde systeembalans kun je haar naast kosten, betrouwbaarheid en ruimtelijke gevolgen leggen.

{{ exercise: 05-030 }}
