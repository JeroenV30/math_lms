## Langzame vervorming, snelle verschuiving

Als twee platen langs elkaar bewegen, kunnen de onregelmatige oppervlakken van een breuk op delen aan elkaar blijven haken. Daar kan de plaatbeweging op korte termijn worden opgevangen door kleine veranderingen in de vorm van het gesteente rondom de breuk. Die vervorming kan deels elastisch zijn. De situatie verandert zodra een stuk van de breuk begint door te schuiven en de verschuiving zich over het breukvlak uitbreidt. Een deel van de eerder opgeslagen elastische energie wordt dan uitgezonden als seismische golven. Andere delen komen bijvoorbeeld in warmte en vervorming rond de breuk terecht.

:::question Een scheefgetrokken lijn
Teken twee rechthoeken met een gedeelde rand. Teken een lijn die dwars over de rand loopt. Stel je voor dat de buitenkanten van de rechthoeken langzaam tegengesteld bewegen, terwijl de gedeelde rand een tijd vastzit. Hoe verandert de lijn vóór een verschuiving en wat blijft er na de verschuiving zichtbaar?
:::

De lijn dient als herkenningspunt voor materiaal aan beide kanten. Voor de breukbeweging zou ze in de buurt van de vastzittende rand zijn verbogen. Na de breukbeweging kan een deel van die vervorming terugveren, terwijl de uiteinden van de twee lijnstukken aan de breuk blijvend naast elkaar komen te liggen. Het verschil tussen vervorming in een brede zone en een plotselinge sprong aan de breuk is meetbaar. Meetpunten op afstand van de breuk zijn daardoor minstens zo belangrijk als een inspectie van de breuk zelf.

{{ exercises: 06-003 }}

## Een vroeg en een laat begin

De plaats onder de grond waar de breuk begint door te schuiven heet het *hypocentrum*. Het punt recht erboven aan het oppervlak is het *epicentrum*. Het hypocentrum markeert een begin. Bij een grote aardbeving kan de verschuiving zich daarna over tientallen of honderden kilometers breukvlak verspreiden. De sterkste beweging aan het oppervlak kan daardoor op enige afstand van het epicentrum optreden.

Een seismometer registreert grondbeweging in de tijd. In een seismogram kun je vaak eerst de aankomst van P-golven onderscheiden. Daarbij wordt gesteente afwisselend samengedrukt en uitgerekt in de richting waarin de golf loopt. S-golven brengen gesteente dwars op hun bewegingsrichting in beweging. In hetzelfde vaste gesteente lopen P-golven sneller dan S-golven. Het is het eerste herkenbare begin van elke golfgroep dat je probeert af te lezen. De hoogste piek kan later vallen en een latere fase van die golfgroep of een ander type golf zijn.

![Schematisch seismogram met P-aankomst op 4 seconden en S-aankomst op 7 seconden](/images/aarde-en-ruimte/m06-seismogram.svg "Een geïdealiseerde registratie met een lineaire tijdas. De hoogte van de uitslag is schematisch.")

De horizontale as van een registratie vertelt wanneer beweging bij het station meetbaar werd. De verticale uitslag gaat over de geregistreerde beweging en is gevoelig voor ondergrond, instrument en de manier waarop de trilling de sensor bereikt. Voor een afstandsschatting ga je eerst naar de horizontale as. Wie de twee aankomstmarkeringen ieder 1 s naar rechts verplaatst doordat de tijdas een andere start krijgt, behoudt precies hetzelfde interval. Die eigenschap maakt het mogelijk een afstand af te leiden zonder vooraf het begintijdstip van de aardbeving te kennen.

{{ exercises: 06-004, 06-005 }}

## Van tijdsverschil naar afstand

Stel als model dat beide golven over hetzelfde rechte pad van lengte $d$ lopen, elk met een constante snelheid. De reistijd van de P-golf is dan $d/v_P$, die van de S-golf is $d/v_S$. Op een stationsklok is iedere aankomsttijd de som van de begintijd van de beving en de bijbehorende reistijd. Trek je de aankomsten van elkaar af, dan verdwijnt de onbekende begintijd precies. Er blijft over hoeveel later de langzame golf aankomt dan de snelle.

$$
\Delta t = d\left(\frac{1}{v_S}-\frac{1}{v_P}\right)
$$

De factor tussen haakjes heeft als eenheid s/km. Hij geeft aan hoeveel seconden verschil er per kilometer bij komen. Omdat de S-golf langzamer is, is $1/v_S$ groter dan $1/v_P$. De factor is dus positief en het aankomstverschil neemt in dit model toe bij een langere afstand. Delen door de factor levert weer kilometers op.

:::example Twaalf seconden tussen twee aankomsten
Een station leest 12 s tussen de eerste P- en S-aankomst, met een geschatte afleesonzekerheid van ongeveer 1 s. Voor dit lokale rekenmodel gebruik je $v_P=6\ \mathrm{km/s}$ en $v_S=3{,}6\ \mathrm{km/s}$.

Per kilometer is de S-golf $1/3{,}6$ s onderweg en de P-golf $1/6$ s. Het verschil is $1/9$ s per kilometer. De geschatte weg is 12 × 9 km, dus 108 km. Als alleen het gekozen tijdsverschil 1 s groter of kleiner uitvalt, verschuift de schatting ongeveer 9 km. Een afstand in de orde van honderd kilometer past bij een verschil van een tiental seconden en een tiende seconde per kilometer.

Klopt dit? De orde is aannemelijk bij regionale reistijdverschillen. In echte reistijdtabellen verandert de helling met afstand en diepte. Een golfpad kan door snellere lagen op diepte lopen en een gekromde baan volgen. Het tijdsverschil blijft bruikbaar, maar de omzetfactor 9 km/s hoort alleen bij deze oefenaannamen.
:::

{{ exercises: 06-006 }}

## Waarom je stations kiest op verschillende plaatsen

Een afstand uit één station levert een verzameling mogelijke posities op. In een vlakke benadering waarin de diepte klein is ten opzichte van de gemeten weglengte teken je die verzameling als een cirkel op een kaart. Twee cirkels kunnen elkaar op twee plaatsen snijden. Een derde station helpt bepalen welke daarvan klopt. In het algemeen zoek je in drie dimensies naar een hypocentrum en toets je ook een kandidaat-begintijd. Dat vraagt reistijdmodellen en metingen van meer dan één soort.

Praktische afstandsschattingen vallen nooit allemaal precies samen. Een station kan de eerste kleine beweging missen. De aangenomen snelheid kan afwijken van de werkelijke snelheid langs een pad. Daarom gebruik je op de kaart liever cirkelbanden: voor elk station een kleine en een grote straal met daartussen het bereik dat bij de afleesfout past. Als er geen overlap is, kun je onderzoeken bij welk station de spanning tussen model en gegevens ontstaat. Met een groep dicht bij elkaar gelegen stations lijken de cirkels in het brongebied sterk op elkaar. Stations uit verschillende richtingen geven vaker grenzen die elkaar onder een duidelijke hoek kruisen.

{{ exercises: 06-007 }}
