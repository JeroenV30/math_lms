## Onderzoeksvraag en meetreeks

Kun je met gesimuleerde tellingen onderscheiden of de halveringstijd van één populatie vier minuten of vijf minuten is? Vergelijk daarvoor twee modellen over een zo groot mogelijk deel van de meetreeks. Je krijgt ruwe tellingen voor vensters van telkens $10\ \text{s}$. De tijd in de tabel is het midden van ieder venster, gerekend vanaf het eerste venster. Een aparte achtergrondsessie van tien zulke vensters geeft in totaal 200 registraties. Voor dit onderzoek bestaat het experiment volledig uit gesimuleerde registraties.

| Tijd in min | Ruwe telling per venster | Achtergrond per venster | Netto |
| ---: | ---: | ---: | ---: |
| 0 | 1018 | 20 | 998 |
| 4 | 529 | 20 | 509 |
| 8 | 263 | 20 | 243 |
| 12 | 151 | 20 | 131 |
| 16 | 81 | 20 | 61 |
| 20 | 51 | 20 | 31 |
| 24 | 33 | 20 | 13 |

In het model blijft de detectiekans gedurende de reeks gelijk. Het tempo in een venster mag wat veranderen. Je meet namelijk over een tijdvak en rapporteert bij het midden ervan. Alle vensters hebben dezelfde lengte. Daardoor beïnvloedt het middelen over een venster de verhouding tussen de voorspelde venstertellingen van een exponentieel verband niet. Je hoeft dus de detectiekans of het exacte tempo in het midden niet te kennen om de afnamefactor te vergelijken.

![Tellingen en twee voorspellingen tegen de tijd](/images/natuurkunde-en-chemie/m25-practicum-verval.svg "Het vierminutenmodel ligt dichter bij de nettotellingen. De verticale streep bij ieder punt toont ongeveer één standaardonzekerheid.")

## Achtergrond en telonzekerheid

Voor de achtergrondverwachting gebruik je het gemiddelde van de aparte vensters. De beste schatting in het eenvoudige model is $200/10=20$ tellingen per venster. Veronderstel voor de telruis dat de tellingen onafhankelijk zijn en bij benadering een poissonverdeling volgen. Die heeft de eigenschap dat de variantie gelijk aan het gemiddelde is. Je gebruikt de wortel van de waargenomen telling als benadering voor één standaardonzekerheid. Een veel langere achtergrondsessie maakt de schatting van het gemiddelde stabieler. De achtergrondgebeurtenissen binnen elk afzonderlijk hoofdvenster blijven echter nog schommelen en dragen bij aan de variatie van de ruwe telling.

:::example Een nettoresultaat met onzekerheid
Bij $t=12\ \text{min}$ meet je in totaal $151$ registraties. Het gecorrigeerde aantal is $151-20=131$ per venster. De ruwe standaardonzekerheid is ongeveer $\sqrt{151}=12{,}29$ registraties. Voor het gemeten achtergrondtotaal is de standaardonzekerheid $\sqrt{200}\approx14{,}14$ registraties. Voor het geschatte achtergrondgemiddelde per venster deel je die waarde door tien, zodat $u_B\approx1{,}41$ registraties per venster. Voor dit losse punt zijn de ruwe telling en de aparte achtergrondschatting onafhankelijk, dus tel je hun varianties op:

$$
u_\mathrm{net}\approx\sqrt{151+1{,}41^2}\approx12{,}4.
$$

Rapporteer bijvoorbeeld $131\pm12$ registraties per venster. Omgerekend geeft dat $13{,}1\pm1{,}2$ registraties per seconde. De achtergrondschatting is voor alle punten dezelfde. Een fout daarin verschuift alle gecorrigeerde punten samen. Voor de onzekerheid van een fit over de hele reeks heeft dat gevolgen, ook al is de berekening hierboven voor één punt geldig.
:::

{{ exercises: 25-030, 25-031 }}

## Vergelijken met een voorspelling

Rond de eerste nettotelling af tot 1000 als representatieve start voor een eenvoudige vergelijking. Met $T_{1/2}=4\ \text{min}$ verwacht je netto ongeveer 500, 250 en 125 na respectievelijk 4, 8 en 12 minuten. Met $T_{1/2}=5\ \text{min}$ krijg je bij acht minuten ongeveer $1000\cdot 2^{-8/5}=330$ tellingen. De waarneming 243 ligt ongeveer 87 tellingen lager. Bij acht minuten is de standaardonzekerheid ongeveer $\sqrt{263+2}=16$ tellingen. De eerste nettotelling bepaalt de startwaarde slechts met een onzekerheid van ongeveer 32 tellingen. Bij vijf minuten als halveringstijd werkt daarvan bij acht minuten ongeveer een derde door in de voorspelling, dus ongeveer 11 tellingen. Samen zijn deze twee bijdragen van orde 20 tellingen. Dat is nog ruim kleiner dan het verschil dat het vijfminutenmodel geeft.

Bij vier minuten als halveringstijd wijken de voorspelling en de telling bij acht minuten zeven tellingen van elkaar af. Die afwijking valt binnen de grootteorde van de telruis. De rest van de reeks helpt om te zien dat dit geen toevalstreffer van één model op één punt is. Het einde van de reeks heeft een klein absoluut verschil tussen de modellen, maar ook een grotere relatieve onzekerheid. Bij $t=24\ \text{min}$ blijft netto 13 over met een standaardonzekerheid van ongeveer 6. Het onderscheid komt dus vooral uit de middelste meetpunten, waar de voorspelde curves al duidelijk uiteenlopen en de nettotelling nog redelijk groot is.

:::example Een halveringstijd tussen twee metingen schatten
Uit de punten bij 4 en 12 minuten krijg je de verhouding $131/509\approx0{,}2574$. Als het model klopt, is dit $2^{-8/T_{1/2}}$. De tijdseenheid is minuten en de breuk tussen de twee aantallen is dimensieloos. Met logaritmen volgt:

$$
T_{1/2}=\frac{8\ \text{min}\cdot\ln 2}{-\ln(131/509)}
\approx4{,}08\ \text{min}.
$$

Dat is ongeveer $245\ \text{s}$. De verhouding ligt dicht bij een kwart, wat je na twee halveringen zou verwachten. De uitkomst is een puntschatting die afhangt van twee toevallig gekozen tellingen. De berekening bepaalt nog geen betrouwbaarheidsinterval voor de halveringstijd. De volledige reeks kan meer informatie geven dan deze twee punten.
:::

{{ exercises: 25-032, 25-033 }}

## Je conclusie en een nieuwe simulatie

Deze gegevens passen bij ongeveer vier minuten onder het model van één exponentiële component, een vaste detectiekans en een constante achtergrond. Met vijf minuten voorspelt hetzelfde model voor een reeks meetpunten aanmerkelijk hogere aantallen. De conclusie gaat over deze twee modellen en de gesimuleerde gegevens. Voor een nauwkeurige schatting met onzekerheidsinterval zou je de hele reeks kunnen passen met een gemeenschappelijke achtergrond. Meerdere onafhankelijk gesimuleerde reeksen kunnen laten zien hoe sterk de schatting van vier minuten van reeks tot reeks fluctueert.

:::challenge Plan een vergelijking bij zwakkere signalen
Ontwerp een simulatie waarin je opnieuw vier en vijf minuten wilt onderscheiden, maar de verwachte starttelling na achtergrondcorrectie vier keer lager is. Houd de achtergrond per venster gelijk. Kies of je meer tijdstippen, langere telvensters of herhaalde onafhankelijke reeksen wilt gebruiken. Leg uit wat er gebeurt met de telruis ten opzichte van het signaal en welke uitkomsten je met elkaar vergelijkt. Het ontwerp blijft een simulatie met een opgegeven kansverdeling.
:::

{{ exercises: 25-034 }}
