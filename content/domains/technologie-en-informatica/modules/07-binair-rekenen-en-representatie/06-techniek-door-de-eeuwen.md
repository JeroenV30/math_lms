## Twee soorten lijn in China

De Chinese *Yijing*, het Boek der Veranderingen, werkt met figuren van zes lijnen. Elke lijn is doorgetrokken of onderbroken. Zo kun je met zes posities samen 64 verschillende patronen vormen. Die figuren kregen een rol in een Chinese tekst- en commentaartraditie waarin men veranderingen en situaties duidde. Elk patroon kan voor een moderne lezer ook worden vertaald in zes bits. Dat is een wiskundige vergelijking. Voor een historische uitleg moet je daarnaast kijken welke betekenis de figuren in hun eigen traditie hadden.

De jezuïet Joachim Bouvet bracht tijdens zijn verblijf in China een rangschikking van zulke figuren onder de aandacht van Gottfried Wilhelm Leibniz. Leibniz zag overeenkomst met zijn eigen rangschikking van binaire getallen en besprak die in zijn tekst over binair rekenen. Zijn artikel gaat dus zowel over rekenregels als over zijn lezing van een Chinese bron. De samenhang die hij uit de patronen afleidde, is direct te toetsen door de afzonderlijke lijnen naast binaire cijfers te zetten. De geschiedenis van de Chinese tekens vraagt om een andere soort toets, met teksten en hun gebruik als bewijs.

:::question Een overeenkomst beoordelen
Als je met een vaste vertaling ieder figuur met zes lijnen een apart nummer kan geven, wat kun je dan concluderen over het aantal figuren? Welk ander bewijs zou je zoeken om te concluderen dat lezers van de figuren er optellingen mee uitvoerden?
:::

Ook buiten China werden zulke reeksen met twee mogelijkheden onderzocht. De Sanskriettraditie over versmaten die aan Piṅgala wordt verbonden, beschrijft hoe je patronen van lichte en zware lettergrepen systematisch kunt opsommen. Bij toevoeging van een positie krijgt ieder oud patroon twee vervolgpatronen. Zo zie je de verdubbeling die ook bepaalt hoeveel bitpatronen je bij een gegeven lengte kunt maken. De precieze datering van Piṅgala en de verhouding tussen de overgeleverde tekst en latere uitleg zijn onzeker. De overgeleverde combinatoriek maakt in elk geval duidelijk hoe een vraag over dichtvormen tot een methode leidt die je kunt vergelijken met het ordenen van bitreeksen.

## Rekenen met 0 en 1

Leibniz gebruikte twee cijfers om met hele getallen te rekenen in een positiestelsel. Zijn *Explication de l’arithmétique binaire* staat in de jaargang 1703 van de Parijse academie, die in 1705 werd gedrukt. Hij legt uit waarom twee in dat stelsel als 10 wordt geschreven en waarom tweemaal twee als 100 verschijnt. Daarachter zit het inzicht dat je elk positief geheel getal kunt samenstellen uit verschillende machten van twee. Zo gebruikt dertien een groep van acht, een groep van vier en een losse eenheid.

Aan de hand van zijn artikel zie je ook een ruil die voor de moderne ontwerper herkenbaar is. Zodra je een cijferplaats met slechts twee mogelijkheden beschrijft, volstaat een bijzonder kleine tafel voor de afzonderlijke cijferbewerkingen. Voor grotere getallen heb je wel meer posities nodig. Op papier is dat een verschil in leesbaarheid en schrijflengte. Bij moderne opslag gaat het bovendien om keuzes in hardware, waarin men twee goed te onderscheiden signaalgebieden kan afspreken en via eenvoudige schakelingen kan verwerken. Dat latere gebruik verklaart waarom de getalnotatie bruikbaar werd in computers. De tekst zelf beschrijft de rekenkunde en de door Leibniz gemaakte vergelijking met de figuren die hij via Bouvet leerde kennen.

## Informatie en betrouwbaarheid

In juli en oktober 1948 verscheen Claude Shannons *A Mathematical Theory of Communication* in *The Bell System Technical Journal*. Shannon beschreef communicatie als een systeem waarin een bron een bericht kiest, een zender het omzet in een signaal en een ontvanger uit dat signaal een bericht reconstrueert. Tijdens de overdracht kan ruis het signaal veranderen. Binnen dit model kon hij onderzoeken hoeveel informatie een bron gemiddeld produceert en welke beperkingen het kanaal oplegt. Een bron met veel herhaling vraagt voor dezelfde hoeveelheid gerapporteerde tekens gemiddeld minder informatie dan een bron waarvan ieder volgend teken even moeilijk te voorspellen is.

Richard Hamming publiceerde in 1950 in hetzelfde tijdschrift een artikel over codes voor foutdetectie en foutcorrectie. Voor een ontvanger is de verzameling van geldige woorden van belang. Liggen de geldige patronen ver genoeg uiteen, dan kun je bepaalde veranderingen lokaliseren door te bepalen welk geldig patroon het dichtst bij het ontvangen woord ligt. De drievoudige herhaling uit de vorige theorieles is een klein model van die manier van denken. Hammings werk zocht naar codes die controle en herstel met minder toegevoegde bits mogelijk maken. De keuze hoeveel bescherming nodig is, blijft afhangen van het foutmodel en de gevolgen van een verkeerde uitkomst.

## Gedeelde tabellen

Het document dat deze module opende, laat een ander soort vooruitgang zien. Een computernetwerk kon tekst alleen zonder misverstand uitwisselen als verzender en ontvanger hun interpretatie afspraken. RFC 20 stelde in 1969 standaard-ASCII voor en nam een bestaande tabel over. De tabel biedt 128 posities. Daarmee dekt ze haar beoogde basisgebruik, terwijl veel schrifttekens uit andere talen er geen eigen positie in hebben. Bij uitwisseling met meerdere lokale tekentabellen kon dezelfde byte daardoor heel verschillende letters opleveren.

De latere Unicode-aanpak gebruikt voor veel meer tekens vaste codepunten. UTF-8 legt vast hoe je die codepunten met bytes uitwisselt en behoudt de ASCII-waarden voor de eerste 128 posities. Het IETF-document RFC 3629 uit 2003 legt deze codering vast. Die vorm van compatibiliteit verlaagt de kosten van overstappen voor bestanden die al uitsluitend ASCII gebruiken. Tegelijk blijft het voor ontwerpers nodig duidelijk te maken welke tekens een bediening ondersteunt, welke lengtemaat een invoerveld gebruikt en welke afspraken bij uitwisseling gelden.

## Bronnen

- [Gottfried Wilhelm Leibniz, *Explication de l’arithmétique binaire*, oorspronkelijke jaargang en transcriptie](https://fr.wikisource.org/wiki/Leibniz-en.francais-Gerhardt.Math.1a7.djvu/Num%C3%A9ration.binaire).
- [Gottfried Wilhelm Leibniz Bibliothek, academische editie van de correspondentie uit 1702–1705](https://www.gwlb.de/leibniz/digitale-ressourcen/repositorium-des-leibniz-archivs/laa-bd-iii-9).
- [*Mathematics for Poets*, reader van de University of Hyderabad over combinatoriek in de Sanskriettraditie](https://sanskrit.uohyd.ac.in/Algorithms_in_Ancient_India/Material/mathforpoets.pdf).
- [Claude Shannon, *A Mathematical Theory of Communication*, exemplaar bij het Computer History Museum](https://www.computerhistory.org/chess/doc-431614f68e1be/).
- [Richard Hamming, *Error Detecting and Error Correcting Codes*, Bell System Technical Journal, 1950](https://doi.org/10.1002/j.1538-7305.1950.tb00463.x).
- [RFC 20, voorstel voor de uitwisseling van ASCII, 1969](https://www.rfc-editor.org/rfc/rfc20).
- [RFC 3629, definitie van UTF-8, 2003](https://www.rfc-editor.org/rfc/rfc3629).
- [W3C, PNG-specificatie voor verliesloze rasterbeelden](https://www.w3.org/TR/REC-png-multi.html).
- [Library of Congress, beschrijving van lineaire PCM](https://www.loc.gov/preservation/digital/formats/fdd/fdd000011.shtml).
