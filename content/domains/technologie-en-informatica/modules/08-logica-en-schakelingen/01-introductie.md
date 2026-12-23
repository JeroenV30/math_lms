## Een tekening met een rekenregel

In het artikel [*A Symbolic Analysis of Relay and Switching Circuits*](https://tubes.mit.edu/6S917/_static/2025/resources/shannon38.pdf) uit 1938 staan elektrische schakelschema’s naast algebraïsche vergelijkingen. De auteur, Claude E. Shannon, werkte aan het Massachusetts Institute of Technology (MIT) in Cambridge, Massachusetts. Hij presenteerde het werk in juni 1938 op een bijeenkomst van het American Institute of Electrical Engineers in Washington, D.C. Het artikel verscheen in december van dat jaar. MIT stelt de publicatie digitaal beschikbaar.

In figuren 2 en 3 zie je contacten die achter elkaar staan en contacten die afzonderlijke takken vormen. Je kunt op papier volgen waar twee aansluitpunten door een gesloten elektrisch pad verbonden zijn. Shannon stelt diezelfde situatie in symbolen voor. Je kunt daarmee ook over schakelingen redeneren zonder elke denkstap opnieuw te tekenen. De regel die je toepast, hangt af van wat de symbolen betekenen. Shannon redeneerde vanuit de vraag of een pad de doorgang belemmert. In deze module kiezen we 1 voor een gesloten pad. Bij brononderzoek is zo’n afspraak van belang, want een overeenkomstige tekening kan met een andere afspraak tot een anders uitziende vergelijking leiden.

:::question Van tekening naar voorspelling
Een lamp is via een voeding aangesloten op twee schakelaars achter elkaar. De eerste is dicht, de tweede staat open. Stel je voor dat je naast de tweede schakelaar een nieuw pad legt met een derde, gesloten schakelaar. Brandt de lamp nu? Welke drie gegevens moet je in het algemeen weten om het gedrag te voorspellen, en welk gegeven maakt in deze ene situatie de doorslag?
:::

## Van schakelaars naar voorwaarden

In het gedachte-experiment kan een stroompad alleen beginnen als de eerste schakelaar dicht is. Verderop is één beschikbare tak voldoende. De gesloten derde schakelaar maakt dus een doorgaand pad mogelijk. De toestand van de tweede schakelaar heeft bij deze stand geen invloed op de lamp. Als de derde schakelaar open was, zou juist de tweede schakelaar de uitkomst bepalen. Eén goede voorspelling beantwoordt daarom nog geen vraag over de algemene werking. Daarvoor moet je alle mogelijkheden overzien.

:::example Een lamp met een extra bedienpunt
Bij een demonstratietafel kan een technicus een testlamp bedienen vanuit de werkplaats of vanaf de balie. Met één extra schakelaar bij de voeding kan de technicus de hele demonstratie uitschakelen. We noemen de toestemmingsschakelaar $T$ en de twee bedienpunten $W$ en $B$. Een 1 betekent hier dat een contact dicht is. De eis leest als: de lamp gaat aan als toestemming geldt én minstens één bedienpunt actief is.

In het ideale model met $T=1$, $W=0$ en $B=1$ heeft het pad via de balie doorgang. Nu verander je alleen $T$ in 0. De aftakking bij de balie geleidt op zichzelf nog steeds, maar de volledige kring is open. Daarmee controleer je de onafhankelijkheid van de eisen. De twee bedienpunten zijn onderling uitwisselbaar en de toestemming heeft in beide gevallen voorrang.
:::

## Twee betekenissen van dezelfde 1

Als een lamp 1 als uitvoer geeft, lees je dat als een keuze tussen twee toestanden. Een binair getal geeft dezelfde symbolen ook plaatswaarde. In $10_2$ hoort bij de meest linkse 1 de waarde twee. Dit onderscheid is onmisbaar wanneer je twee bits optelt. Neem twee ingangen met elk waarde 1. De vraag of er ten minste één ingang hoog is, heeft antwoord 1. De vraag hoe groot de som is, heeft antwoord twee. Die twee past in één binaire kolom alleen als je informatie over een hogere kolom uitstuurt.

De ontwerper moet dus eerst vastleggen wat elke draad betekent. Met twee uitvoerdraden kun je bij een optelling de eenheden en de tweetallen apart doorgeven. Met één uitvoerdraad kun je ook beslissen of een telling al minstens twee bereikt. Beide apparaten kunnen intern veel van dezelfde onderdelen gebruiken. Het verschil begint al bij de formulering van de eis en de betekenis die je aan de uitkomst geeft. Het maakt ook uit wie erop moet vertrouwen. Iemand die alleen ziet dat een waarschuwingsgrens bereikt is, weet nog niet hoeveel gevallen er precies geteld zijn. Voor een operator kan dat een bruikbare samenvatting zijn. Voor iemand die de telling achteraf wil controleren zijn aanvullende gegevens nodig.

## Wat bepaalt de uitkomst?

Sommige eisen hebben genoeg aan de actuele ingangen. Twee drukknoppen en een toestemmingsschakelaar bepalen bijvoorbeeld welke toestand de lamp uiteindelijk bereikt. Andere eisen verwijzen naar een vorige gebeurtenis. Een paneel kan de uitkomst van een controle moeten blijven tonen, ook nadat de controleur de knop heeft losgelaten. Daarvoor heb je behalve een logische schakelregel ook een manier nodig om een toestand te bewaren. Een flipflop is een bouwsteen die één bit kan vasthouden en op een vastgelegd moment kan bijwerken.

Bij elk ontwerp in deze module kun je daarom dezelfde twee vragen stellen. Welke informatie krijgt het blok binnen, en welke informatie moet het doorgeven of bewaren? Als het antwoord afhangt van het moment waarop je kijkt, voeg je daar een tijdvraag aan toe. Een modelschema laat het gestabiliseerde gedrag zien. Een echte schakeling heeft tijd nodig om nieuwe ingangen te verwerken. Het verschil wordt belangrijk wanneer een volgend onderdeel de uitvoer op een bepaald moment leest.

{{ goals }}

{{ glossary }}
