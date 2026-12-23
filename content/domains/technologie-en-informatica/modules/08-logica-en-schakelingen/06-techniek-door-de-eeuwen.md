## Boole rekent met klassen

In 1847 publiceerde George Boole *The Mathematical Analysis of Logic*. In 1854 volgde *An Investigation of the Laws of Thought*. Boole gaf toen wiskunde aan Queen’s College in Cork. Zijn eigen exemplaar van het tweede boek, met aantekeningen, bevindt zich in de bibliotheek van University College Cork. Je vindt er een andere aanleiding voor logische algebra dan in een schakelschema: Boole onderzocht hoe je uitspraken en gevolgtrekkingen symbolisch kunt behandelen.

Neem een klasse $x$, bijvoorbeeld de verzameling van alle lampen in een testruimte, en een klasse $y$, bijvoorbeeld alle objecten die op een meetkanaal zijn aangesloten. Met een product $xy$ kon je uitdrukken dat je de objecten uit beide klassen selecteert. Als je tweemaal op dezelfde eigenschap selecteert, blijft de klasse dezelfde. Daar past $x^2=x$ bij. Dat lijkt vreemd wanneer je het symbool $x$ als een willekeurig getal opvat. Bij een selectie vertelt de herhaling je juist iets over de betekenis van de bewerking.

De moderne poortnotatie in deze module past in een latere traditie van algebraïsche logica. Boole gebruikte bijvoorbeeld een optelling van klassen met voorwaarden die je niet zonder meer als de inclusieve OR van alle moderne poorttabellen kunt lezen. De overeenkomst zit in het symbolisch scheiden van de structuur van een redenering en de inhoud van de uitspraken. Het is historisch nauwkeuriger om de afzonderlijke bewerkingen in een origineel boek te vergelijken dan om elke moderne notatie aan Boole toe te schrijven.

## Relaisbouw in Japan

Een relais gebruikt een elektrisch stuursignaal om contacten van stand te laten veranderen. De contacten kunnen op hun beurt stroompaden in een ander deel van een schakeling openen en sluiten. Als zulke onderdelen in een telefooncentrale of afstandsbediening moeten samenwerken, loopt de complexiteit snel op. Je wilt dan kunnen voorspellen wat alle contactstanden samen opleveren, en uit de vereisten afleiden hoe je een netwerk kunt opbouwen.

Bij Nippon Electric Company (NEC) in Japan onderzocht Akira Nakashima in de jaren dertig systematische methoden voor relaisnetwerken. De Japanse bibliografie vermeldt een reeks publicaties vanaf 1934. In september 1935 besprak hij in Tokio onder meer het ontwerp van netwerken en regels die overeenkomen met de wetten van De Morgan. In 1936 publiceerden Nakashima en Masao Hanzawa een algebraïsche ontwerpmethode voor schakelnetwerken. Het computermuseum van de Information Processing Society of Japan geeft toegang tot reproducties van hun artikelen. Het museum gebruikt voor Nakashima ook de spelling Nakajima.

De Japanse publicaties laten zien hoe een vraag uit het ontwerpwerk tot algebra kon leiden. Je kunt de gewenste bereikbaarheid tussen aansluitpunten in symbolen schrijven, equivalente beschrijvingen vergelijken en de gekozen vorm weer in contacten vertalen. De schakeling is zo door te rekenen voordat alles is opgebouwd. Bij een gesprek over wie schakellogica ontwikkelde, verschuift de vraag daardoor van één uitvinder naar de aantoonbare bijdragen van verschillende onderzoekers, met verschillende publicatieplaatsen en lezers.

## Shannons keuze van 0 en 1

Shannons werk over relais is te dateren aan de hand van meerdere momenten. De tekst bij zijn MIT-afstudeerwerk is gedateerd op 10 augustus 1937. De vakpublicatie vermeldt een voordracht in Washington in juni 1938 en verscheen in december van dat jaar. Wie een jaartal bij het werk zet, kan dus aangeven of het gaat om de gedateerde tekst of de gepubliceerde bijdrage. In het artikel beschreef Shannon eigenschappen van schakelingen en ook de omgekeerde ontwerprichting: begin bij gewenst gedrag en zoek een passend contactennetwerk. Hij verbond zijn algebra expliciet met de symbolische logica van uitspraken.

Voor zijn variabele *hindrance* betekende 1 dat het pad open was en 0 dat het gesloten was. Daarom combineerde hij bij twee contacten in serie de belemmeringen volgens een OR-regel. Eén open contact onderbreekt immers het hele pad. Voor parallelle takken ontstaat pas een belemmering wanneer beide takken open zijn. Dat is een AND-regel voor de belemmeringen. In ons doorgangsmodel verwisselen AND en OR bij die twee beschrijvingen. In beide modellen blijven de contacten op dezelfde plaats staan. Met een definitie per variabele blijft de vertaling controleerbaar.

:::example De notatie van een historische bron testen
Neem twee contacten in serie, links open en rechts dicht. In het doorgangsmodel geef je de contacten de waarden 0 en 1. De AND is 0, dus er is geen doorgang. In Shannons belemmeringsmodel geef je ze de waarden 1 en 0. De OR is 1, dus er is een belemmering. Beide berekeningen voorspellen dat het volledige pad open is. Controleer dit bij twee gesloten contacten: de doorgang wordt 1 en de belemmering 0. De letterlijke bits in de modellen zijn tegengesteld doordat de variabelen elk een andere eigenschap meten.
:::

## De tijd krijgt een plaats in het model

Er zijn schakelingen waarbij de volgorde van gebeurtenissen mee bepaalt welke uitkomst volgt. Het Britse octrooi GB148582 van William Henry Eccles en Frank Wilfred Jordan, aangevraagd in 1918 en gepubliceerd in 1920, laat met elektronenbuizen en terugkoppeling een vroege bistabiele schakeling zien. De terugkoppeling kan een gestarte verandering in stand houden. Daardoor kan een korte prikkel een blijvende verandering teweegbrengen zolang het circuit gevoed wordt. De context van het octrooi was telegrafie en telefonie. Het huidige gebruik van bistabiele elementen om bits te bewaren geeft een andere functie aan een verwant werkingsprincipe.

Later onderzocht Toshio Ohashi in Japan relaismodellen waarin de beweging van contacten tijd kost. Het IPSJ Computer Museum beschrijft hoe Mochinori Goto vertraging verder in de logische algebra opnam. Zulke modellen helpen verklaren waarom één tabel voor het stabiele gedrag van een schakeling soms te weinig informatie geeft. Voor ontwerpers van een telefooncentrale telt bijvoorbeeld ook wanneer een volgend relais het bijgewerkte signaal bereikt. Wie een regeling onderhoudt, moet weten of een afwijking zit in de logische verbindingen of in de tijd die de onderdelen nodig hebben.

Je kunt de verschillende bronnen op hun eigen vraag lezen. Boole wilde logische bewerkingen systematisch gebruiken. Bij Nakashima, Hanzawa en Shannon staat het ontwerpen en analyseren van contactennetwerken centraal. Bij elektronisch geheugen is de mogelijkheid twee stabiele toestanden te onderscheiden van belang. De bewerking die je terugziet in al deze gevallen is abstractie: je kiest welke eigenschappen van de fysieke of wiskundige situatie nodig zijn voor de vraag die je wilt beantwoorden.

{{ exercises: 08-025, 08-026, 08-027 }}

## Bronnen

- University College Cork beschrijft Booles werk, eerste drukken en persoonlijke exemplaar. [Professor George Boole](https://www.ucc.ie/en/heritage/history/people/ucc-staff/professor-george-boole/)
- De *Stanford Encyclopedia of Philosophy* bespreekt onder meer de bewerkingen in Booles boeken van 1847 en 1854. [George Boole](https://plato.stanford.edu/entries/boole/)
- Het artikel van Shannon bevat onder meer zijn definities van open en gesloten paden. [Facsimile bij MIT](https://tubes.mit.edu/6S917/_static/2025/resources/shannon38.pdf) en [publicatiegegevens bij IEEE](https://ieeexplore.ieee.org/abstract/document/6431064/authors)
- De vroege datering staat op het ondertekeningsblad van Shannons MIT-tekst. [Digitale kopie bij de University of Virginia](https://www.cs.virginia.edu/~robins/Shannon_MS_Thesis.pdf)
- De Japanse publicaties en toepassingen zijn beschreven in [*History of Research on Switching Theory in Japan*](https://www.jstage.jst.go.jp/article/ieejfms/124/8/124_8_720/_article) en bij het [IPSJ Computer Museum](https://museum.ipsj.or.jp/en/computer/dawn/0002.html).
- Het octrooi van Eccles en Jordan bevat de beschrijving van de terugkoppeling en de datering. [GB148582A](https://patents.google.com/patent/GB148582A/en)
