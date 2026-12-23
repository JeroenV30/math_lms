## Buffalo, 1957 en 1958

Rosenblatts rapport uit januari 1957 stelt een vraag die psychologen en ingenieurs verschillend konden lezen. Voor de psycholoog ging het om het verband tussen waarneming, leren en geheugen. Voor de ingenieur lag er een concretere proef op tafel. Kun je een systeem bouwen waarin het aanbieden van voorbeelden de toekomstige reacties verandert? In de appendix laat hij met getallen zien hoe een patroon groepen rekeneenheden aanspreekt en hoe de versterking per groep uiteindelijk een van twee reacties bevoordeelt. In november 1958 werkte hij zijn ideeën verder uit in een artikel in *Psychological Review*. Het werk aan het Cornell Aeronautical Laboratory liep met steun van het Amerikaanse Office of Naval Research. [Rapport uit 1957](https://bpb-us-e2.wpmucdn.com/websites.umass.edu/dist/a/27637/files/2016/03/rosenblatt-1957.pdf#page=2) en [publicatie uit 1958](https://pubmed.ncbi.nlm.nih.gov/13602029/).

Het moderne perceptron uit deze module maakt één gewogen som en levert via een drempel één label. Het historische onderzoek omvatte meer varianten en vragen. Het bevatte bijvoorbeeld ideeën over hoe waarnemingen via tussenliggende associaties tot reacties leidden. De vorm die je hier hebt leren narekenen is bruikbaar om een precieze grens aan te wijzen aan één lineaire beslislaag. Dat zegt iets anders dan een oordeel over iedere machine die door voorbeelden verandert.

:::history Lezen wat een bron kan dragen
Een technische beschrijving geeft informatie over de voorgenomen architectuur en de vraag die de onderzoeker wilde beantwoorden. Een rij uitkomsten in een appendix kan een redenering illustreren. Een openbare demonstratie laat zien dat een opstelling een gekozen taak onder getoonde omstandigheden kon uitvoeren. Voor de bewering dat het werkt bij onbekende invoer, heb je een proef nodig die de onbekende situaties en de uitkomsten vastlegt. Deze verschillende soorten bewijs geven ook verschillende betekenissen aan woorden als herkennen en leren. [Cornell University over Rosenblatts onderzoek en demonstraties](https://psychology.cornell.edu/news/professors-perceptron-paved-way-ai-60-years-too-soon).
:::

{{ exercise: 17-028 }}

## Tokio, 1980

Bij de Japanse omroep NHK onderzocht Kunihiko Fukushima de verwerking van visuele patronen. Zijn artikel uit 1980 over het **neocognitron** verscheen in *Biological Cybernetics*. In dit model uit de onderzoekslaboratoria van NHK in Tokio organiseerde hij rekeneenheden in lagen met verschillende taken. Sommige eenheden reageerden selectief op patronen binnen een lokaal deel van het beeld. Andere verzamelden reacties op naburige plekken. Daardoor kon een later deel van het netwerk op een patroon blijven reageren als het binnen het invoerveld was verschoven. De publicatie beschrijft simulaties op een digitale computer. [Fukushima's publicatie](https://doi.org/10.1007/BF00344251) en [biografie van The Franklin Institute](https://fi.edu/en/awards/laureates/kunihiko-fukushima).

Stel je een raster voor met een kort verticaal streepje. Als het streepje één vak naar rechts schuift, verandert iedere betrokken pixelwaarde op haar oorspronkelijke plek. Een detector die op twee naast elkaar liggende zones dezelfde soort structuur kan vinden, kan die lokale informatie wel doorgeven. Een volgende eenheid die de twee antwoorden samenneemt, hoeft dan alleen te weten dat de structuur ergens in dit deel van het beeld voorkomt. De plaats raakt daarmee grover bekend. Dat is een afweging. Bij het herkennen van het geheel kan het nuttig zijn exacte verschuivingen te negeren. Voor een robot die precies op de barst moet wijzen is juist gedetailleerde positie-informatie nodig. Bij een modern beeldmodel kun je zulke eigenschappen terugvinden terwijl de leermethode en de beschikbare rekenkracht sterk verschillen van die van Fukushima.

De historische bijdrage is daarmee concreet. Het ontwerp bracht een idee uit het onderzoek naar zien over naar een berekenbare architectuur voor beeldherkenning. Dezelfde vraag laat zich rechtstreeks vertalen naar een sorteertest. Maak twee beelden van hetzelfde oppervlak, verschuif de lat een vast aantal pixels in het opnameveld en meet of de klassering gelijk blijft. Beschrijf het bereik waarover je test. Een stabiel antwoord bij kleine verschuivingen zegt weinig over een lat die deels buiten beeld valt.

{{ exercise: 17-029 }}

## In lagen trainen, 1986

David Rumelhart, Geoffrey Hinton en Ronald Williams beschreven in 1986 in *Nature* hoe je verbindingen in een netwerk herhaald kunt bijstellen zodat de gewenste en berekende uitvoer dichter bij elkaar komen. Hun artikel maakte met een procedure voor terugpropagatie zichtbaar hoe verborgen eenheden onder invloed van training bruikbare tussenvoorstellingen konden ontwikkelen. De kwalificatie *bruikbaar* slaat hier op de taak die de onderzoekers het model gaven. Een menselijke naam voor iedere eenheid is voor die werking overbodig. De onderzoekers lieten zien hoe een netwerk tussenwaarden kon gebruiken en veranderen zonder dat iemand iedere tussenwaarde afzonderlijk een doelwaarde gaf. [Artikel van Rumelhart, Hinton en Williams](https://doi.org/10.1038/323533a0).

Fukushima's architectuur en de methode uit het artikel uit 1986 beantwoorden verschillende ontwerpvragen. Architectuur bepaalt welke onderdelen waarden uitwisselen en welke berekeningen mogelijk zijn. Een trainingsmethode bepaalt hoe je de beschikbare instellingen aanpast. Die twee ontwerpbeslissingen komen samen in een experiment. Met dezelfde architectuur en een andere trainingsmethode kun je iets anders leren. Met dezelfde methode en een andere architectuur kan een oplossing opeens wel of juist niet binnen het bereik van het model liggen.

## De maatstaf als onderdeel van het resultaat, 2012

In 2012 publiceerden Alex Krizhevsky, Ilya Sutskever en Geoffrey Hinton hun onderzoek naar een groot convolutioneel netwerk voor **ImageNet**. De onderzoekers benutten grafische processoren voor de vele vergelijkbare berekeningen. Ze beschreven resultaten op een wedstrijdtaak voor beeldclassificatie. Dat was een samenspel van modelarchitectuur, gelabelde foto's, rekenmiddelen en een manier om resultaten tussen teams te vergelijken. De rekenmiddelen hadden ook invloed op welke varianten de onderzoekers binnen een werkbare tijd konden proberen. [Artikel in de NeurIPS-proceedings](https://papers.neurips.cc/paper_files/paper/2012/hash/c399862d3b9d6b76c8436e924a68c45b-Abstract.html).

De prestatie hangt mede af van de vraag die de wedstrijd stelde. Bij top-5-evaluatie telt een beeld als goed geclassificeerd als de referentieklasse tussen de eerste vijf suggesties staat. Dat kan een goede keuze zijn voor een zoeksysteem waarin iemand meerdere voorstellen kan bekijken. Voor een aftakking met twee fysieke bakken wil je de daadwerkelijke beslissing evalueren. Het verschil tussen beide proeven verklaart waarom je een fraai resultaat uit een historische bron niet zomaar kunt overzetten naar een nieuwe toepassing.

De rode draad loopt via de inrichting van taken. Rosenblatt vroeg hoe aangeleerde verbindingen reacties veranderen. Fukushima liet een model verschillende plekken in een raster samen verwerken. Rumelhart, Hinton en Williams beschreven hoe een verlies door meerdere lagen heen informatie kan geven over aan te passen instellingen. De ImageNet-publicatie laat zien welke rol een gezamenlijke proef en beschikbare rekencapaciteit spelen. Met deze geschiedenis kun je de sorteerband preciezer uitvragen. Welke beginwaarden ziet het systeem? Welke variatie blijft herkenbaar? Waar komt het referentielabel vandaan en welke beslissing telt?

## Bronnen

- Frank Rosenblatt, *The Perceptron*, rapport nr. 85-460-1, Cornell Aeronautical Laboratory, januari 1957. [Digitale kopie](https://bpb-us-e2.wpmucdn.com/websites.umass.edu/dist/a/27637/files/2016/03/rosenblatt-1957.pdf).
- Frank Rosenblatt, artikel in *Psychological Review*, november 1958. [Bibliografische gegevens bij PubMed](https://pubmed.ncbi.nlm.nih.gov/13602029/).
- Cornell University, reconstructie van Rosenblatts onderzoek en demonstraties. [Cornell Chronicle](https://psychology.cornell.edu/news/professors-perceptron-paved-way-ai-60-years-too-soon).
- Kunihiko Fukushima, artikel over het neocognitron in *Biological Cybernetics*, april 1980. [Springer Nature](https://doi.org/10.1007/BF00344251).
- The Franklin Institute, biografisch overzicht van Kunihiko Fukushima. [Laureatenpagina](https://fi.edu/en/awards/laureates/kunihiko-fukushima).
- David E. Rumelhart, Geoffrey E. Hinton en Ronald J. Williams, artikel over terugpropagatie, 1986. [Nature](https://doi.org/10.1038/323533a0).
- Alex Krizhevsky, Ilya Sutskever en Geoffrey E. Hinton, artikel over ImageNet-classificatie met een convolutioneel netwerk, 2012. [NeurIPS](https://papers.neurips.cc/paper_files/paper/2012/hash/c399862d3b9d6b76c8436e924a68c45b-Abstract.html).
