## Een plaat met vakjes

Op deze foto van het Amerikaanse Census Bureau zie je een beweegbare arm met een kleine ronde handgreep. Het uiteinde van de arm wijst naar een van de vele vakjes op de plaat. Wikimedia Commons bewaart een digitale kopie van de foto uit het begin van de twintigste eeuw. De precieze opnamelocatie en de naam van de fotograaf staan er niet bij.

![Een beweegbare arm met een handgreep boven een plaat vol kleine vakjes.](/images/technologie-en-informatica/m16-ponsmachine.jpg "Ponsmachine met pantograaf, begin twintigste eeuw. U.S. Census Bureau, via Wikimedia Commons. Publiek domein.")

:::question Waar zit de betekenis?
Stel dat je één kaart uit de machine terugvindt, vol kleine gaten. Wat moet je nog weten om uit die kaart een telling te kunnen maken? Bedenk ook iets wat je zelfs met een perfect leesbare kaart nog steeds niet kunt vaststellen.
:::

Op de foto herken je de arm en het raster. De werking van het apparaat leid je af uit de documentatie over de volkstelling. De bediener koos een plaats in een sjabloon. De arm bracht die keuze over naar de kaart en de pons maakte daar een gat. Een andere machine las de gaten en verhoogde de bijbehorende tellers. Het Amerikaanse Census Office nam Holleriths systeem in gebruik bij de volkstelling van 1890. De foto toont het latere gebruik van een pantograaf. Het jaartal 1890 hoort bij de ingebruikname van het telsysteem en de foto dateert van het begin van de twintigste eeuw.

Beeld en documentatie vullen elkaar aan. De foto laat zien hoe een bediener het apparaat kon bereiken en bewegen. De documentatie vertelt welke stap het apparaat vervulde. Om een kaart uit een specifieke telling te lezen zou je ook precies moeten weten welke betekenis elk vakje had. Met die legenda kun je vaststellen wat op de kaart is gecodeerd. Of de registratie de werkelijkheid goed weergaf, hangt ook af van wie is bereikt, welke definities zijn gebruikt en of de gegevens juist zijn overgenomen.

## Van waarneming naar registratie

Stel je een fictief meetnet met waterbakken bij proefvelden voor. Een peilstok geeft 18 aan. Voor je het getal gebruikt, wil je weten welke bak is gemeten, wanneer dat gebeurde en of de schaal in millimeters, centimeters of een eigen schaalverdeling loopt. Dat bepaalt zelfs welke grootheid je rapporteert. Waterpeil in een bak is iets anders dan de neerslag die sinds de vorige controle is opgevangen. Het water van de vorige dag kan nog in de bak zitten.

Een **gegeven** is hier een vastgelegde waarde, eventueel samen met andere waarden in een rij. **Metadata** vertellen hoe je de waarden moet lezen en gebruiken. Bij een meting horen bijvoorbeeld een eenheid, een meetmethode en een afspraak over het tijdstip. Sommige metadata gelden voor een heel bestand, andere voor een bepaald veld of één rij. Een eenheid voor de hele kolom kan in een gegevenswoordenboek staan. Een afwijkende meetmethode voor één proefvak moet je op een passend niveau bijhouden.

:::example Een leesbaar getal doorgeven
Een meetploeg houdt per bak het waterpeil om 08.00 uur bij. Ze wil twee peilen vergelijken. De eerste ploeg noteert 18 cm en de tweede 210 mm. Omdat beide ploegen met hetzelfde nulpunt en op hetzelfde tijdstip hebben gemeten, kunnen we vergelijken na omzetting naar één eenheid. Met 10 mm per centimeter wordt 18 cm gelijk aan 180 mm. Het verschil is 30 mm. Dit is ongeveer drie centimeter, een aannemelijk verschil tussen 18 en 21 cm. Als een ploeg de afstand van de rand tot het wateroppervlak had genoteerd, was de eenhedenomzetting op zichzelf onvoldoende geweest. Bij die andere meetmethode loopt de schaalrichting omgekeerd.
:::

{{ exercises: 16-001, 16-002 }}

## Vragen die een ontwerp sturen

De kernvraag van deze module is hoe je ruwe gegevens omzet in betrouwbare kennis. Een eerste vervolgvraag is praktisch. Wil je één peil terugvinden of wil je metingen per locatie en per week vergelijken? Wil je weten hoe vaak er gemeten had moeten worden of alleen hoe vaak er een getal is ingevuld? Zulke vragen bepalen wat je als rij bewaart. Voor de eerste vraag volstaan geregistreerde peilen met vindbare locaties en tijden. Voor de dekkingsvraag heb je ook een plan nodig met de verwachte meetmomenten.

In een goed ontwerp kun je het meetnet uitbreiden zonder iedere rapportage opnieuw uit te vinden. Je legt bijvoorbeeld de vaste kenmerken van bakken apart vast en koppelt de metingen aan een bakcode. Als een bak een andere naam krijgt, kun je de naam centraal aanpassen. Als de bak fysiek wordt verplaatst, moet je eerst beslissen welke locatie bij oude metingen hoort. Een eigenschap die voor een rapport door de tijd heen betekenis heeft, vraagt om een geschiedenis of om een nieuwe meetpuntcode vanaf de wijziging.

## Wat je leert ontwerpen en controleren

De volgende lessen volgen het traject van vraag naar opslag, van opslag naar zoekopdracht en van uitkomst naar interpretatie. Je ontwerpt tabellen aan de hand van de eenheid van waarneming, kiest sleutels en voorspelt de uitkomst van SQLite-query's. Je onderzoekt vervolgens wanneer een keurige tabel of een exact uitgerekend percentage toch tot een voorbarige conclusie kan leiden. Aan het eind ontwerp je zelf een kleine registratie voor herhaalde metingen.

{{ goals }}

{{ glossary }}
