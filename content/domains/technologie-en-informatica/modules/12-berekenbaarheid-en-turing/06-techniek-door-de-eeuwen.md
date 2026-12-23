## Hilbert en Ackermann vragen om een vaste procedure

In 1928 verscheen *Grundzüge der theoretischen Logik* van de Duitse wiskundigen David Hilbert en Wilhelm Ackermann. Zij formuleerden daarin het *Entscheidungsproblem* voor de predicatenlogica. In moderne woorden zoeken zij een eindige werkwijze die, voor elke aangeboden formule uit die logica, beslist of ze in alle interpretaties geldig is. Bij een zin die zegt dat ieder object een bepaalde eigenschap heeft of die eigenschap mist, doet het er niet toe welke objecten en welke eigenschap je kiest. De vorm draagt de geldigheid. Andere formules vereisen meer werk om te weten of dat voor alle interpretaties geldt.

De vraag past in een bredere poging om precies te formuleren hoe bewijsvoering werkt. Een formeel systeem geeft aan welke tekens zijn toegestaan, welke regels de vorm van een formule bepalen, welke uitgangspunten je mag gebruiken en hoe geldige afleidingen worden opgebouwd. Je kunt dan vragen of een aangevoerd bewijs inderdaad aan de regels voldoet. Hilbert en Ackermann wilden een methode voor een andere stap: beslissen of er überhaupt een bewijs van het gevraagde type kan zijn. Bij de betrokken predicatenlogica kon de vraag in termen van geldigheid of formele bewijsbaarheid worden gesteld. Gödels volledigheidsresultaat voor die logica, gepubliceerd in 1930, onderbouwde de gelijkwaardigheid van de twee formuleringen.

:::question Een bewijs zoeken
Stel dat elke gevonden afleiding in een regelboek kan worden gecontroleerd. Waaruit zou je mogen afleiden dat er voor een bepaalde formule helemaal geen geldige afleiding in dat regelboek bestaat?
:::

## Gödel onderzoekt de grenzen van rekenkundige theorieën

Kurt Gödel publiceerde in 1931 zijn artikel over formeel onbeslisbare uitspraken. Het woord *onbeslisbaar* verwijst daar naar onafhankelijkheid van een uitspraak binnen een formele theorie. Onder passende voorwaarden heeft een voldoende sterk, effectief geaxiomatiseerd rekenkundig systeem zinnen die het zelf noch kan bewijzen noch kan weerleggen. Het is mogelijk dat een uitbreiding van de theorie zo’n zin wel kan bewijzen. Voor een voldoende sterke uitbreiding ontstaat vervolgens weer een uitkomst met dezelfde soort beperking. Het resultaat verandert de vraag die je bij elk stelsel moet stellen: wat kan precies met de afgesproken uitgangspunten en regels worden afgeleid?

Gödels volledigheidsresultaat uit 1930 en zijn onvolledigheidsresultaten uit 1931 hebben verschillende objecten. Het eerste gaat over wat uit de algemene regels van de predicatenlogica volgt. Het tweede gaat over theorieën met specifieke uitgangspunten en voldoende middelen om te rekenen. Vergelijk een spelregelboek en een concrete verzameling puzzels die je er mee kunt opstellen. Hoe precies het regelboek ook bepaalt welke zetten geldig zijn, dat alleen levert nog geen belofte op dat hij voor iedere puzzel zowel een oplossing als een weg naar uitsluitsel beschrijft. Bij Gödel zijn de precieze eigenschappen van de gekozen rekenkundige theorie onmisbaar voor de stelling.

:::example Twee verschillende vragen naast elkaar
Neem een formeel systeem en één zin daarbinnen. Vraag eerst of de regels een bewijs van de zin of van zijn ontkenning toelaten. Vraag vervolgens of iemand een procedure kan maken die bij elke invoer uit een hele klasse stopt met het correcte ja of nee. De eerste vraag richt zich op de mogelijkheden binnen een vast stelsel. De tweede gaat over de mogelijkheden van alle effectieve procedures voor een bepaald probleem. In deze module gebruik je de tweede vraag voor het stopprobleem. De historische samenhang zit in het expliciet maken van wat een regel of procedure mag doen.
:::

## Church en Turing kiezen verschillende modellen

Alonzo Church werkte met lambdacalculus. Uitdrukkingen daarin stellen onder meer functies en toepassing van functies op argumenten voor. De berekening volgt regels die de uitdrukking stap voor stap herschrijven. Church gebruikte in 1936 een precieze karakterisering van effectief berekenen om te laten zien dat het Entscheidungsproblem geen beslisprocedure heeft. Hij legde het negatieve antwoord vast in *A Note on the Entscheidungsproblem*. Het criterium voor een effectieve handeling kwam daarmee zelf in het onderzoek te liggen. Eerder sprak men over een vaste werkwijze, nu kon men de mogelijkheden van een concreet model analyseren.

Alan Turing gebruikte in dezelfde periode een abstracte machine met een band. Het ontwerp sloot aan bij de eenvoudige handelingen van iemand die een berekening regel voor regel op papier uitvoert. Het kader maakte het ook mogelijk een machine haar eigen of andermans beschrijving te laten lezen. Turing heeft een technisch verwant resultaat bewezen met een vraag over het afdrukgedrag van zijn machines en gebruikte dat om het Entscheidungsproblem te behandelen. De algemene stopvraag zoals je die in deze module formuleert is een moderne standaardillustratie van dezelfde soort grens. De vorm van de vraag in het oorspronkelijke artikel kun je dus nauwkeuriger beschrijven dan met de bewering dat het moderne tegenprogramma er letterlijk zo in staat.

De formele modellen van Church en Turing blijken dezelfde klasse berekenbare functies te karakteriseren. Die formele gelijkwaardigheid kan worden bewezen. De **Church–Turingthese** gaat een stap verder en verbindt die klasse met het informele idee van alles wat door een effectieve werkwijze berekend kan worden. Je gebruikt historische en inhoudelijke redenen om die verbinding te aanvaarden, zoals de overeenstemming tussen de modellen en de analyse van de menselijke rekenhandelingen. Aangezien één kant van de these een informeel begrip is, heeft zij een andere status dan de bewezen gelijkwaardigheid van twee formele modellen.

## Hao Wang maakt de elementaire opdrachten eenvoudiger

Hao Wang, in 1921 geboren in Jinan in China, studeerde wiskunde aan de National Southwestern Associated University en filosofie aan de Qinghua-universiteit. In januari 1957 publiceerde hij in het *Journal of the ACM* een variant op de theorie van Turing. Wang onderzocht hoe je de basisopdrachten van het model kon scheiden. Bandbeweging naar links of rechts, een leeg vak markeren en onder een voorwaarde naar een opdracht springen zijn in zijn beschrijving afzonderlijke instructietypen. Een docent die de vier typen naast een Turingtabel legt, ziet onmiddellijk een verschil. In onze tabel kan één overgang tegelijk schrijven, bewegen en van toestand veranderen.

De vergelijking stelt een ontwerpvraag die losstaat van snelheid op een echte computer. Welke onderdelen moet een model als basis aanbieden en welke functies kun je opbouwen uit de gekozen onderdelen? Wang beschreef een heel ander instructieformaat met behoud van de klasse van berekenbare functies. Daardoor kan hetzelfde gedrag in zijn model meer elementaire opdrachten vergen dan in een ander model. Het resultaat geeft een historisch voorbeeld van de veranderlijkheid van stapdefinities en van de stabiliteit van berekenbaarheid als je tussen gelijkwaardige modellen wisselt. Het onderzoek verbond Wangs vorming in China met het internationale werk aan logica en rekenmachines na de oorlog.

## Bronnen

- David Hilbert en Wilhelm Ackermann, *Grundzüge der theoretischen Logik* (1928), met uitleg van de vraag en bronpassages in [The Rise and Fall of the Entscheidungsproblem](https://plato.stanford.edu/entries/church-turing/decision-problem.html).
- [Gödel’s Incompleteness Theorems, Stanford Encyclopedia of Philosophy](https://plato.stanford.edu/entries/goedel-incompleteness/).
- [Alonzo Church, Stanford Encyclopedia of Philosophy](https://plato.stanford.edu/entries/church/), met verwijzingen naar Churchs beide publicaties uit 1936.
- Alan Turing, [On Computable Numbers, with an Application to the Entscheidungsproblem](https://doi.org/10.1112/plms/s2-42.1.230), manuscript ontvangen in 1936, jaargang uitgebracht onder 1937.
- [The Church–Turing Thesis, Stanford Encyclopedia of Philosophy](https://plato.stanford.edu/entries/church-turing/).
- Hao Wang, [A Variant to Turing’s Theory of Computing Machines, Journal of the ACM](https://doi.org/10.1145/320856.320867), jaargang 4, nummer 1, januari 1957, p. 63–92.
- Charles Parsons, [In Memoriam: Hao Wang, 1921–1995](https://doi.org/10.1017/S1079898600007964).
