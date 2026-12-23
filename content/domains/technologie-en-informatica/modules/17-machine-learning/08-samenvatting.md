## Van voorbeelden naar een ontwerpbesluit

In een programma met een vaste regel beschrijf je de beslisvoorwaarde rechtstreeks. Bij begeleid leren geef je het trainingsproces voorbeelden met referentielabels en laat je een leerregel modelparameters aanpassen. Die werkwijze is aantrekkelijk wanneer een patroon met veel regels moet worden beschreven, zoals de combinatie van textuur, rand en vorm bij beschadigde latten. Als de norm al in één betrouwbare meting ligt besloten, kun je het bij een controleerbare vaste grens houden. Je vergelijkt beide aanpakken op prestaties en op het werk dat het systeem in gebruik vraagt.

Een perceptron zet invoer om in één score. Verhoog je het gewicht van een kenmerk met een positieve waarde, dan stijgt de score voor dat voorbeeld. Verander je alleen de bias, dan verschuift de score voor alle voorbeelden met hetzelfde bedrag. Hiermee kun je een richting voorspellen voordat je cijfers invult. Op een vlak verdeelt het model de metingen met één rechte grens. Bij het XOR-patroon liggen de twee klassen zo dat één rechte grens onvoldoende is. Een nieuwe kenmerkberekening of een netwerk met een niet-lineaire verborgen laag kan het patroon wel representeren.

Een groter netwerk biedt meer mogelijkheden om tussenwaarden uit de invoer te berekenen. Tijdens training verhoogt een reeks aanpassingen de geschiktheid voor een verliesfunctie op voorbeelden. Terugpropagatie berekent hoe veranderingen van parameters doorwerken in dat verlies. Afzonderlijke modellen kunnen dezelfde architectuur en dezelfde leerregel delen en toch iets anders leren uit de gegevens. Vraag daarbij steeds welke patronen tijdens gebruik nog gelden.

## De berekeningen naast elkaar

| Vraag | Berekening | Controle |
|---|---|---|
| Hoe komt een perceptron aan een score? | $s=w_1x_1+w_2x_2+b$ | Een hoger kenmerk bij een negatief gewicht geeft een lagere score. |
| Hoe past een perceptron één gewicht aan? | $\Delta w_i=\eta(y-\hat y)x_i$ | Bij een correcte voorspelling is de stap nul. |
| Hoeveel voorbeelden kregen het juiste label? | $(TP+TN)/N$ | Ook alle terecht negatieve gevallen tellen mee. |
| Welk deel van de controlebak is terecht gevuld? | $TP/(TP+FP)$ | Precisie is onbepaald als de controlebak leeg is. |
| Hoeveel van de echte positieven zijn gevonden? | $TP/(TP+FN)$ | Recall is onbepaald als de partij geen positieven bevat. |
| Hoeveel gevallen vragen controle? | $TP+FP$ | Druk de uitkomst uit in een aantal voorwerpen per partij of tijdvak. |

Hier staat $N$ voor het totale aantal onderzochte voorwerpen. De verhoudingen kun je als breuk of percentage rapporteren. Vermeld naast een percentage liefst ook de bijbehorende aantallen. Bij 2 juiste treffers uit 4 kan één extra fout het beeld snel veranderen. Als je 200 treffers uit 400 hebt, blijft dezelfde maat bij één extra fout vrijwel gelijk. De teller en noemer geven de lezer die informatie zonder extra aannames.

## Stel jezelf drie verschillende vragen over data

Met de trainingsset vraag je welke parameters de procedure kan vinden. Je gebruikt gegevens met bekende labels om te corrigeren. Met de validatieset vraag je welk model en welke instelling het meest geschikt zijn voor de vooraf beschreven taak. Je kunt tussen kandidaten kiezen en de gevolgen van een wijziging zoals een andere drempel zien. Met de testset vraag je welke prestaties de vastgelegde versie op ongebruikte gevallen laat zien. Als de test je ontwerpkeuze beïnvloedt, moet een volgende proef opnieuw onafhankelijk worden opgezet.

Probeer vóór het splitsen te benoemen wat een zelfstandig geval is. Als het volgende onbekende voorwerp één lat is, moeten verschillende foto's van dezelfde lat bij elkaar blijven. Als je wil weten hoe de band op een andere levering reageert, kan het nodig zijn hele leveringen apart te zetten. Controleer ook of iedere informatiebron op het beslismoment beschikbaar is. Een inspectiemerk dat pas ná de camerabeoordeling wordt aangebracht kan het juiste antwoord verraden tijdens training en toch ontbreken op de werkvloer.

Je kunt sterke prestaties op trainingsdata en zwakkere prestaties op validatiedata zien doordat een model toevallige verbanden volgt. Kijk vervolgens gericht naar veranderingen in de gegevens. Als een bepaald type hout pas op nieuwe loten voorkomt, is dat een andere aanwijzing dan wanneer dezelfde houtsoorten telkens evenredig aanwezig zijn, maar de scores dalen tijdens latere trainingsronden. In beide gevallen helpt alleen een proef die het bedoelde gebruik vertegenwoordigt. Een lang trainingslog en een hoog percentage geven op zichzelf daarover geen uitsluitsel.

## Je beoordeelt het hele sorteersysteem

Bij een praktijkkeuze lees je de matrix terug naar de gevolgen. Een fout-positief resultaat veroorzaakt controlewerk voor een gezond voorwerp. Een fout-negatief resultaat laat schade door. Met een lagere drempel kunnen beide aantallen veranderen. Nauwkeurigheid kan hoog blijven als schade zeldzaam is en het model veel gezonde voorwerpen goed inschat. Leg daarom vast welke combinatie van recall en controlelast nodig is. Kijk na de softwaretest ook hoe de camera, de verbinding met de aftakking en de menselijke inspectie samenwerken.

De geschiedenis van beeldherkenning geeft vragen die je naar nieuwe gevallen kunt meenemen. Het perceptron stelt een heldere vraag over beslisgrenzen. Fukushima's werk nodigt uit om de invloed van positie te meten. Het artikel over terugpropagatie geeft een verklaring voor aangeleerde tussenwaarden. De ImageNet-publicatie maakt zichtbaar hoe een toetsprotocol de betekenis van een prestatiecijfer bepaalt. Aan een onbekend model kun je daarom vragen welke variatie in de invoer opgenomen is, wat in de voorbeelden als gewenst gold en met welke concrete proef de prestatieclaim is gemeten.

## Hoofdstuktoets

Je krijgt nieuwe voorbeelden waarin je scores berekent, ontwerpstappen ordent en de uitkomsten van een proef uitlegt. Neem bij een sorteercasus eerst de positieve klasse over uit de opgave. Schrijf daarna op of je over alle voorwerpen, alle voorspelde positieven of alle echte positieven redeneert. Je kunt dat onderscheid gebruiken om uit je berekening ook de gevolgen voor de werkstroom af te leiden.

{{ quiz }}
