## Een telegraaf op een postzegel

Op een Amerikaanse postzegel van drie cent staan twee jaartallen, 1844 en 1944. Een rij draden loopt vanuit een paal op de voorgrond naar een tweede paal in de verte. Het Bureau of Engraving and Printing maakte de zegel in 1944 in de Verenigde Staten. Het Smithsonian National Postal Museum in Washington bewaart een exemplaar. Het afgebeelde ontwerp is digitaal te zien bij Wikimedia Commons.

![Een telegraafpaal met een rij draden naast de jaartallen 1844 en 1944.](/images/technologie-en-informatica/m13-telegraaf.jpg "Amerikaanse herdenkingspostzegel uit 1944. Bureau of Engraving and Printing, via Wikimedia Commons. Publiek domein.")

:::question Welke afspraken hebben twee telegrafisten nodig?
Stel dat iemand in Washington de eerste woorden van een bericht over een draad verstuurt. In Baltimore ziet een tweede persoon een reeks strepen met tussenruimten. Bedenk twee afspraken die zij zouden moeten delen om die strepen op dezelfde manier te lezen. Welke daarvan zou al nodig zijn voordat iemand een letter kan herkennen?
:::

De jaartallen zijn zichtbaar op de zegel. De aanleiding voor de herdenking haal je uit andere bronnen. Op 24 mei 1844 demonstreerden Samuel Morse en Alfred Vail de verbinding tussen Washington en Baltimore. In de Library of Congress ligt een papieren strook van het uitgaande bericht. De zegel herdenkt honderd jaar na die demonstratie de Amerikaanse telegrafie. Elektrische telegrafie kende ook eerdere proeven en systemen. Een herdenkingsbeeld vertelt dus welke gebeurtenis de uitgever belangrijk vond. Voor de werking van de verbinding heb je andere stukken nodig.

## Van streep naar bericht

Iets kan als signaal dienen als de ontvanger verschillen kan opmerken. Een streep die langer duurt dan een andere biedt zo'n verschil. Om die verschillen in een reeks te lezen, moet je ook de pauzes herkennen. Een korte pauze kan twee delen van één letter uit elkaar houden. Een langere pauze kan het einde van een letter aangeven. Dezelfde korte en lange strepen krijgen verschillende betekenissen als je de pauzes anders indeelt. Overeenstemming over de grenzen van symbolen gaat vooraf aan het opzoeken van hun betekenis.

Denk aan twee ruimten in een werkplaats. Met één druk op een knop kan iemand in de eerste ruimte een lamp in de tweede ruimte laten branden. De lamp laat zien dat er een signaal is aangekomen. Met afspraken kun je meer doen. Iemand spreekt af dat één flits gevolgd door een pauze een vraag is, en dat de tweede ruimte kan antwoorden via een eigen lamp. Wie op antwoord wacht moet weten wanneer het uitblijven ervan iets betekent. Een vooraf afgesproken wachttijd maakt het mogelijk om een volgende stap te kiezen.

Een **protocol** legt zulke afspraken vast voor deelnemers aan de communicatie. Het bepaalt hoe gegevens eruitzien, wanneer deelnemers ze mogen sturen en welke reactie bij een ontvangen bericht hoort. Een **codering** bepaalt hoe je bijvoorbeeld een letter, getal of keuze voorstelt. Een protocol gebruikt een codering als één onderdeel van de afspraken. Je zult bij elke les zien welk probleem de deelnemers proberen op te lossen en welke informatie zij ieder op hun eigen plek hebben.

## Een gesprek zonder gezamenlijke tafel

Als je met iemand aan tafel zit, merk je meestal meteen dat je tegelijk spreekt of dat je vraag wordt weggelachen. Apparaten hebben alleen de signalen die ze kunnen meten en de toestanden die ze eerder hebben opgeslagen. Twee apparaten kunnen van verschillende makers komen en elkaar voor het eerst tegenkomen. Ze hoeven elkaars binnenwerk niet te kennen als ze het eens zijn over de signalen en reacties die via hun verbinding zichtbaar zijn. Die afspraak maakt het mogelijk om één apparaat te vervangen terwijl het andere blijft werken.

:::example Eén lichtsignaal, twee mogelijke reacties
Een verzender wil alleen weten of een fictief ontvangstkastje een verzoek heeft geregistreerd. De afspraak is dat hij één korte puls verstuurt en maximaal 2 s wacht. Het kastje geeft bij registratie één lange puls terug. Bij geen antwoord probeert de verzender precies één keer opnieuw en meldt daarna een storing als ook deze poging onbeantwoord blijft.

De invoer van het kastje is de waargenomen korte puls. De registratie is een handeling binnen het kastje. De uitvoer is de lange puls. Omdat die terugkomt bij de zender, vormt hij terugkoppeling. Een lange puls die 1 s na verzending aankomt, bereikt de zender binnen de 2 s. Die zender kan de tweede poging overslaan. Aan de hand van de lange puls kan hij in dit model alleen besluiten dat de registratie volgens afspraak is gemeld. Om te weten of iemand het verzoek later uitvoert, zou hij een tweede soort bericht nodig hebben.
:::

{{ exercises: 13-001, 13-002 }}

## Afspraken op verschillende plaatsen

De vraag uit de demonstratie van 1844 laat zich uitbreiden naar een netwerk met meer dan twee eindpunten. Iemand kan een bericht versturen terwijl andere gebruikers dezelfde verbinding nodig hebben. Een kort verzoek en een grote gegevensoverdracht wedijveren dan om tijd op de lijn. Door het grote bericht te verdelen in **pakketten**, kunnen korte en lange overdrachten afwisselend een beurt krijgen. Een pakket heeft behalve een stukje van de inhoud ook gegevens nodig waarmee het netwerk en de ontvanger weten wat ze ermee moeten doen.

Verder onderweg is de informatie over het eerstvolgende station belangrijk. Aan het eind is de inhoud belangrijk voor een programma dat een taak wil uitvoeren. Een **lagenmodel** beschrijft die verschillende soorten werk en welke gegevens een laag aan de volgende doorgeeft. Je gebruikt het model om overeenstemming over één taak te ontwerpen, bijvoorbeeld waar een pakket wordt afgegeven. Een andere laag kan zich intussen bezighouden met de vraag welk stuk van het bericht opnieuw moet worden gestuurd als er iets verloren ging.

## Wat je gaat onderzoeken

Je ontleedt eerst één verbinding. Daarna reken je aan gedeeld vervoer, aan tijd op een verbinding en aan de omvang van de extra gegevens. Je volgt een pakket van verzender naar ontvanger en terug, en je ontwerpt op papier een eenvoudige regel voor verlies en herhaling. De achterliggende ontwerpvraag is hoeveel extra gegevens en wachttijd je nodig hebt om een bepaalde toezegging waar te maken. Een apparaat dat zijn nieuwste meting over enkele seconden toch vervangt, kan andere afspraken gebruiken dan een werkplaats die iedere gereedschapsreservering precies één keer wil boeken.

{{ goals }}

{{ glossary }}
