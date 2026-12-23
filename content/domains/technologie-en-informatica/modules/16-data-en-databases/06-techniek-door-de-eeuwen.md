## De kaart als tussenstap

Aan het einde van de negentiende eeuw zocht het Amerikaanse Census Office een manier om een grote hoeveelheid ingevulde formulieren te verwerken. Het houden van een volkstelling en het uitwerken van de antwoorden zijn verschillende taken. Eerst moest informatie worden verzameld. Daarna moesten registraties worden gecodeerd en omgezet in tabellen. De gekozen categorieën bepaalden welke uitkomsten de dienst kon maken. Een apparaat dat sneller telde, loste vooral het laatste deel van die keten op.

Herman Hollerith ontwikkelde een systeem waarin gegevens op kaarten werden geponst. Hij kreeg in 1889 een Amerikaans octrooi voor zijn tabuleersysteem. Hij kreeg na een proef met verschillende methoden het contract voor verwerking van de Amerikaanse volkstelling van 1890. Een bediener koos een plaats in een sjabloon en bracht met een pons een gat op de overeenkomstige plaats in de kaart aan. Op een leesstation kon een pen op zo'n plaats door de kaart bewegen en een elektrisch contact maken. De contacten activeerden tellers die de uitkomst op wijzerplaten zichtbaar maakten. Voor een volgende bewerking konden stapels kaarten opnieuw worden gelezen of gesorteerd.

De papieren kaart koppelde het invulwerk los van de telling. Een kaart kon naar een andere werkplek, bewaard en opnieuw gelezen worden. Het systeem vroeg om instructies voor de plaats van de gaten, om bediening en om controle op transcriptiefouten. Ook kon je alleen registraties gebruiken die de veldwerkers en bedieners al in het gekozen formaat hadden vastgelegd. De capaciteit van het telsysteem bepaalt welke verwerkingen betaalbaar zijn. De definities en de waarnemingen bepalen welke betekenissen de cijfers kunnen dragen.

## India en het ontwerp van steekproefgegevens

In India onderzocht de statisticus Prasanta Chandra Mahalanobis hoe omvangrijk veldwerk toch uitvoerbaar kon zijn zonder voor elke onderzoeksvraag alle eenheden te meten. Hij stond in 1931 aan de basis van het Indian Statistical Institute in Kolkata. Zijn werk aan grootschalige steekproeven droeg bij aan de National Sample Survey, die in 1950 begon. Het instituut bewaart het eerste algemene verslag. De titel geeft de periode van de eerste ronde aan, oktober 1950 tot en met maart 1951. De documentatie noemt 1952 als jaar van het verslag.

De bijdrage van zulke onderzoeken begint vóór de opslag van gegevens. De ontwerpvraag is welke delen van het land en welke eenheden in het onderzoek worden meegenomen, met welke procedure en met welk gevolg voor schattingen. Een grotere steekproef uit een beperkt toegankelijk deel van het land geeft meer informatie over dat deel. Wil je iets zeggen over een ruimere populatie, dan moet je ook de selectieprocedure en de dekking kennen. Een nationale uitkomst vraagt daarom naast tellen om afspraken over definities, selectie, gewichten en het werken met resultaten uit verschillende deelgebieden.

Een denkbeeldige analogie maakt het probleem concreet. Je krijgt van twee regio's beide honderd waarnemingen. De ene regio telt tweemaal zoveel meeteenheden als de andere. Bij een eenvoudige samenvoeging van de twee tabellen hebben de regio's elk de helft van de rijen. Een landelijke schatting voor alle meeteenheden kan andere gewichten vereisen, afhankelijk van hoe de waarnemingen zijn getrokken. Wil je over jaren opnieuw rekenen met andere regionale grenzen of definities, dan moet je de oorspronkelijke keuzes met de gegevens bewaren. Het digitale formaat van vandaag verandert die ontwerpeis niet.

## Codd en de inrichting van gegevensbanken

In 1970 publiceerde Edgar F. Codd, werkzaam bij IBM in San Jose, zijn artikel *A Relational Model of Data for Large Shared Data Banks*. Hij beschreef systemen waarin gegevens in boom- of netwerkstructuren georganiseerd waren en stelde een model op basis van wiskundige relaties voor. Een programma dat een bestaand opslagpad stap voor stap moet volgen, kan bij een gewijzigde inrichting aangepast moeten worden. Codd bracht de vraag naar voren welke bewerkingen gebruikers nodig hebben, ongeacht de fysieke manier waarop de gegevens werden opgeslagen.

Een voorbeeld uit het meetnet helpt bij die gedachte. Vraagt een rapport om alle geldige waarden bij een bak, dan kan het rapport specificeren welke kolom de bak identificeert en welke grenswaarde het gebruikt. De software mag ondertussen een andere manier kiezen om de rijen te vinden. Een bijkomend effect van het model is dat je herhaling en inconsistentie systematisch kunt bespreken. Bij een herhaalde baknaam hangen de peilwaarden van de poging af en de vaste naam van de bak. Door die twee soorten feiten passend te structureren hoeven wijzigingen minder vaak op meerdere plekken te worden uitgevoerd.

De stap van model naar werkende gegevensbank vergde verder onderzoek. IBM noemt System R, begonnen in 1973, als een project om het relationele model in een praktisch systeem te beproeven. Binnen het project droegen onder anderen Donald Chamberlin en Raymond Boyce bij aan de ontwikkeling van SQL. Een taal was één onderdeel. Het systeem moest ook kunnen bepalen hoe het een opvraagbewerking uitvoerde. Een grote tabel doorzoeken en een gevonden code telkens opnieuw opzoeken kunnen op verschillende manieren tot hetzelfde resultaat komen, met verschillende kosten. De gebruiker die de gewenste rijen beschrijft kan zulke uitvoeringskeuzes aan de database overlaten.

## Drie verschillende middelen in één gegevensketen

Een ponskaart en een relationele tabel zijn allebei middelen om informatie in een herbruikbare vorm te bewaren. Hun gebruiksomstandigheden verschillen. Een kaart is tastbaar, fysiek te sorteren en geschikt voor een proces met specifieke apparatuur. De plaats van elk gat moet vooraf zijn afgesproken. Een relationele gegevensbank maakt veranderende vragen over verschillende tabellen mogelijk. De kolommen, tabellen en regels maken expliciet welke waarden een opvraagbewerking kan combineren. Dat levert vrijheid voor analyses op als de structuur en definities goed zijn vastgelegd.

Een steekproefontwerp lost een ander probleem op. Het bepaalt hoe gegevens over een grote verzameling tot stand komen wanneer waarnemen tijd en middelen kost. De volkstelling bij Hollerith en het steekproefonderzoek bij Mahalanobis stellen verschillende eisen aan de dekking. Codd helpt bij het modelleren van grote hoeveelheden gegevens van beide soorten. Het verplaatsen van gegevens tussen kaarten, bestanden en databases verandert vooral de mogelijkheden voor verwerking. De betekenis van categorieën, de juistheid van metingen en de kwaliteit van de gevolgtrekking blijven verbonden met het oorspronkelijke proces.

:::example Een historische uitkomst hergebruiken
Stel dat je twee historische tabellen over meetlocaties vergelijkt. Bij het ene project liggen formulieren, codekaarten en de regels voor tabulatie in het archief. Bij het andere staat een digitaal bestand met protocollen en steekproefinformatie. Je begint in beide gevallen met hetzelfde soort vragen. Wat werd per rij geregistreerd, welke meeteenheden kwamen in aanmerking en hoe belandde een gebeurtenis in het eindcijfer? Daarna controleer je of de uitsplitsingen hetzelfde betekenen. Het medium bepaalt hoe je de informatie terugvindt. De antwoorden bepalen of twee resultaten vergelijkbaar zijn.
:::

{{ exercises: 16-029 }}

## Bronnen

- [Wikimedia Commons, foto van de pantograaf en herkomst](https://commons.wikimedia.org/wiki/File:Census_pantograph_punch.jpg)
- [U.S. Census Bureau, Holleriths systeem en zijn rol bij de Amerikaanse volkstelling van 1890](https://www.census.gov/about/history/bureau-history/census-innovations/technology/hollerith-machine.html)
- [U.S. Census Bureau, Holleriths octrooi uit 1889](https://cdn.www.census.gov/about/history/stories/monthly/2016/january-2016.html)
- [U.S. Census Bureau, biografie van Herman Hollerith](https://cdn.www.census.gov/library/photos/1880/herman-hollerith.html)
- [Indian Statistical Institute, Mahalanobis en grootschalig steekproefonderzoek](https://isru.isical.ac.in/static/about/our_founder)
- [Indian Statistical Institute, verslag van de eerste National Sample Survey](https://dspace.isical.ac.in/items/10f2837d-7aec-4683-bfcb-b5947a7ab1c2)
- [IBM Research, Codds artikel over het relationele model, juni 1970](https://research.ibm.com/publications/a-relational-model-of-data-for-large-shared-data-banks)
- [IBM, Codd en het System R-project](https://www.ibm.com/history/edgar-codd)
- [SQLite, selecties en koppelingen](https://www.sqlite.org/lang_select.html)
- [SQLite, aggregatiefuncties en onbekende waarden](https://www.sqlite.org/lang_aggfunc.html)
- [SQLite, controle van vreemde sleutels](https://www.sqlite.org/foreignkeys.html)
