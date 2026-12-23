## Hoe groei door eerdere groei afneemt

Een toename van het aantal broedvogels kan betekenen dat nieuwkomers langer naar een vrije plek zoeken. Als de dichtheid van geschikte nestholten gelijk blijft, zijn er bij meer broedparen doorgaans minder vrije holten per nieuw paar. Een onderzoeker kan registreren hoeveel territoria bezet zijn, hoeveel geschikte holten beschikbaar blijven en hoeveel territoria in het voorjaar een eerste broedpoging opleveren. Zo komt de voorgestelde rem in beeld via waarneembare stappen. Het is een toetsbare verklaring voor een vertraagde toename, terwijl een reeks aantallen vooral laat zien dát de toename vertraagt.

:::question De grootste jaarlijkse aanwas
Een populatie koloniseert een gebied en nadert na verloop van tijd een stabiele omvang. Zou de grootste absolute aanwas optreden aan het begin, vlak voor de stabiele fase, of ergens daartussenin? Betrek bij je voorspelling zowel het aantal voortplantende dieren als het effect van de drukte.
:::

In het eenvoudigste logistische model neemt de nettogroei per individu rechtlijnig af met $N$. Je kunt de groeisnelheid schrijven als een product van drie factoren. De eerste is de groeiparameter $r$ bij zeer lage dichtheid, met als eenheid bijvoorbeeld per jaar. De tweede is het aantal $N$. De derde is $1-N/K$, een dimensieloze correctie voor de rem als de populatie de draagkracht $K$ nadert.

$$
\frac{dN}{dt}=rN\left(1-\frac{N}{K}\right)
$$

Links staat de snelheid waarmee $N$ op dat moment verandert. Bij jaarlijkse data lees je geen ogenblikkelijke snelheid rechtstreeks af. Je kunt wel de verandering tijdens een jaar delen door de lengte van het interval en die gemiddelde snelheid naast de modelvoorspelling leggen. Bij een snel veranderend aantal kan het verschil tussen de snelheid aan het begin van het jaar en het jaargemiddelde groot zijn.

{{ exercises: 19-020 }}

## De helling en de hoogte van de grafiek

![Twee groeicurven bij hetzelfde lage startaantal, met een exponentiële lijn die doorstijgt en een logistische lijn die nadert tot K](/images/biologie/m19-groeicurven.svg "Modelcurven bij dezelfde startomvang en dezelfde groeiparameter bij lage dichtheid. De gestreepte lijn ligt op de draagkracht van het logistische model.")

De verticale as geeft een aantal weer. Hoe steil een kromme loopt geeft iets anders aan, namelijk hoe snel het aantal verandert. De exponentiële lijn en de logistische lijn liggen dicht bij elkaar wanneer $N$ veel kleiner is dan $K$. Dan is de correctie $1-N/K$ bijna één. Naarmate $N$ toeneemt, groeit het aantal mogelijke bijdragers aan het saldo, terwijl de bijdrage per dier afneemt. In dit model is het product het grootst bij $N=K/2$.

:::example Een snelheid bij verschillende aantallen
Neem $K=200$ dieren en $r=0{,}4$ per jaar. Bij $N=50$ heeft de correctie de waarde $0{,}75$. De groeisnelheid is dan $0{,}4\times 50\times 0{,}75=15$ dieren per jaar. Bij $N=100$ daalt de correctie naar $0{,}5$ en stijgt de snelheid naar 20 dieren per jaar. Bij $N=150$ is de correctie nog $0{,}25$ en is de snelheid weer 15 dieren per jaar. De hogere aantallen gaan hier dus samen met minder groei per dier, terwijl de totale snelheid eerst stijgt en vervolgens daalt.
:::

De symmetrie in het voorbeeld volgt uit de formule. Je kunt de groei schrijven als $r/K$ maal het product van $N$ en $K-N$. Verwissel 50 en 150 en dat product blijft gelijk. De grootste waarde krijg je als de twee factoren even groot zijn. In het veld hoef je die symmetrie niet terug te zien. Als voedselgebrek pas boven een drempel optreedt of wanneer een slechte winter juist de kleinste groepen sterk treft, wijkt de remfunctie af van de gekozen rechte lijn.

{{ exercises: 19-021, 19-022 }}

## Rond de draagkracht

Bij $N=K$ is de correctie nul. Dat betekent in het model dat de aanwas en het verlies samen geen nettoverandering opleveren. Broedgevallen, sterfte en verplaatsingen kunnen nog steeds optreden. Bij $N>K$ is de correctie negatief en voorspelt het model afname. Een aantal boven de draagkracht kan dus in het model voorkomen, bijvoorbeeld als de draagkracht plots daalt terwijl de populatie bij die verandering aanvankelijk even groot blijft.

:::example Minder geschikte ruimte
Een duinvallei herbergt 150 konijnen. Na langdurige overstroming valt een deel van het voedsel- en rustgebied weg. Stel dat een model daarvoor eerst $K=180$ en daarna $K=120$ gebruikt. Op het moment van de verandering hoeft het aantal nog niet te zijn gedaald. Wel is $N/K$ direct groter dan één en voorspelt de groeiregel afname. Het voorbeeld bewijst niet dat het nieuwe evenwicht in de echte vallei precies 120 dieren bedraagt. Daarvoor moet je de nieuwe omstandigheden en het verloop van de balansposten meten.
:::

{{ exercises: 19-023 }}

## Draagkracht vraagt een voorwaarde

Dezelfde oppervlakte kan in verschillende jaren een andere hoeveelheid bruikbaar voedsel of een ander aanbod van schuilplaatsen bevatten. Draagkracht verwijst daarom naar de draagkracht voor een bepaalde populatie onder bepaalde omstandigheden. Een hoog aantal na een gunstig voorjaar levert op zichzelf geen schatting van een blijvend evenwicht. Als het volgende seizoen slechter is, kan dezelfde stand gevolgd worden door een scherp verlies. Een vlakke grafiek over twee maanden en een stabiel verloop over een reeks van jaren geven evenmin hetzelfde bewijs.

Een verandering in het aantal beschikbare holen kan via concurrentie het broedsucces beïnvloeden. Een extreme storm kan tegelijk zorgen voor plotseling verlies, waarbij het risico weinig met de dichtheid samenhangt. Zulke oorzaken kunnen naast elkaar werken. Voor de beoordeling van het logistische model kijk je daarom naar de richting van de groeireactie bij verschillende dichtheden én naar veranderingen in de omgeving. Een vlakke lijn vertelt dat het nettoresultaat gering was. Onderliggende metingen laten zien hoe die uitkomst tot stand kwam.

{{ exercises: 19-024 }}
