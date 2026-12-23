## Een publicatie uit Zürich

Op 27 januari 1926 ontving het tijdschrift *Annalen der Physik* een stuk van Erwin Schrödinger, destijds hoogleraar theoretische fysica aan de Universiteit Zürich. Het stuk heet *Quantisierung als Eigenwertproblem*, kwantisering als eigenwaardeprobleem. Je kunt de eerste aflevering nu lezen in [de gedigitaliseerde jaargang van het tijdschrift](https://doi.org/10.1002/andp.19263840404). Een facsimile van de eerste pagina staat bij [de Weense universiteitsbibliotheek](https://zbphysik.univie.ac.at/ausstellung/schroedinger/dokumenteOG/quantisierung1.htm). Schrödinger zocht een manier om te berekenen welke energieën een waterstofatoom kan hebben. Aan het begin van de publicatie zet hij een vraag over een atoom om in een vraag over toegestane oplossingen van een vergelijking.

:::question Een reeks metingen
Stel dat je vele identieke waterstofatomen voorbereidt. Hun afmetingen zijn te klein om een elektron in zijn beweging te volgen, maar in hun licht zie je scherpe lijnen. Welke eigenschap van de atomen kun je uit die lijnen afleiden? Welke informatie over het elektron krijg je er ook bij een perfect spectroscoop niet bij?
:::

Schrödingers artikel maakt een abstracte gedachte concreet. De precieze golflengten van het licht die een atoom kan uitzenden dragen informatie over **verschillen** tussen energieën. Een lijn is het gevolg van een overgang tussen twee toestanden. Uit één lijn ken je dus een energieverschil, terwijl beide energieën afzonderlijk nog onbekend kunnen zijn. Voor een hele reeks lijnen moet een theorie veel meer tegelijk kunnen verklaren. Dat is een sterkere toets dan één constante zo kiezen dat één lijn klopt.

## Eén stip, een hele verdeling

Bij een meting van de plaats van een elektron kan een detector op één plaats registreren dat het elektron is aangekomen. Herhaal je dezelfde voorbereiding en meting vele malen, dan vormen alle registraties samen een patroon. In module 24 zag je bij materiegolven waarom de klassieke voorstelling van een traject langs één spleet daarvoor tekortschiet. Deze module beschrijft het patroon wiskundig. De golffunctie geeft eerst amplitudes. Pas nadat je daaruit kansen hebt berekend, kun je een voorspelling vergelijken met de fractie registraties in een gebied.

:::example Van een lijn naar een verschil in energie
Neem als oefengegeven een emissielijn met golflengte $500\ \text{nm}$. Voor het foton gebruiken we $E_\gamma=hc/\lambda$. De golflengte is $5{,}00\times10^{-7}\ \text{m}$. Het product $hc$ is ongeveer $1{,}986\times10^{-25}\ \text{J·m}$. De meter valt in de deling weg en er blijft $3{,}97\times10^{-19}\ \text{J}$ over. Gedeeld door $1{,}602\times10^{-19}\ \text{J/eV}$ geeft dit ongeveer $2{,}48\ \text{eV}$. Dat is een typische orde van grootte voor zichtbaar licht. Het model verbindt de gemeten golflengte met het energieverlies bij de overgang. Voor deze schatting verwaarloos je de kleine terugstootenergie van het atoom.
:::

{{ exercises: 25-001, 25-002 }}

## Waarom kijken naar de kern?

Voor de chemie is het aantal protonen genoeg om het element te benoemen. In een kern kun je bovendien tellen hoeveel neutronen er zijn. Twee atomen met hetzelfde aantal protonen kunnen daardoor kernen met verschillende massa's en heel verschillend gedrag hebben. Om dat gedrag te verklaren heb je naast de samenstelling ook de energie en de mogelijke veranderingen van de kern nodig. In module 23 zag je dat een verandering van interne energie ook een verandering van rustmassa oplevert. Hier gebruik je die gedachte om af te leiden hoeveel energie nodig is om een kern uiteen te halen.

Op deze schaal verschijnt kans opnieuw. Bij radioactief verval kun je in een grote verzameling kernen meestal goed voorspellen hoeveel er na een vaste tijd overblijven. Voor één kern krijg je een kans om tot die tijd intact te blijven. Dat lijken twee heel verschillende uitspraken. Het verband wordt zichtbaar als je een groot aantal identiek voorbereide exemplaren gebruikt. Hoe groter het aantal onafhankelijke uitkomsten dat je bij elkaar neemt, des te kleiner doorgaans de schommeling ten opzichte van het gemiddelde.

:::example Een verdeling samenvatten
In een denkbeeldige simulatie overleeft elke kern één tijdstap met kans $0{,}50$. Van 80 kernen verwacht je na die stap gemiddeld 40 overlevenden. Van 800 verwacht je 400 overlevenden. De relatieve voorspelling is in beide gevallen $50\%$. In één uitvoering kunnen het er bijvoorbeeld 38 of 407 zijn. Deze cijfers zijn mogelijke uitkomsten, geen historische gegevens. De boven- en ondergrens van het aantal overlevenden zijn respectievelijk het beginaantal en nul. De voorspelde waarde ligt precies halverwege, zoals de gegeven kans doet verwachten.
:::

## Wat je gaat afleiden

Eerst bouw je een eenvoudig toestandsmodel op. Met een deeltje in een denkbeeldige doos zie je hoe de randvoorwaarden de mogelijke energiewaarden bepalen. Dezelfde berekening maakt het verschil zichtbaar tussen een amplitude, een kansdichtheid en een kans. Daarna onderzoek je waarom een nauwe plaatsverdeling een brede impulsverdeling vereist. Je houdt die spreiding uit elkaar van een onzeker instrument of een fout bij de voorbereiding.

Vervolgens reken je aan kernen. Je maakt een boekhouding van deeltjes en lading, zet een massaverschil om in energie en toetst een vervalmodel aan een gesimuleerde meetreeks. In iedere stap kijk je welke grootheid het model voorspelt en welke grootheid de waarneming werkelijk oplevert.

{{ goals }}

## Begrippen bij het lezen

Hetzelfde symbool kan in het ene model een andere rol hebben dan in het andere. Bij een nuclide is $A$ bijvoorbeeld een geheel getal, het massagetal. Bij radioactieve activiteit gebruiken we in deze module $\mathcal A$, met als eenheid de becquerel. Een golflengte schrijven we als $\lambda_\mathrm{g}$ wanneer er ook een vervalconstante in beeld is. Met eenheden achter je tussenstappen kun je vaak al ontdekken of je twee betekenissen door elkaar haalt.

{{ glossary }}
