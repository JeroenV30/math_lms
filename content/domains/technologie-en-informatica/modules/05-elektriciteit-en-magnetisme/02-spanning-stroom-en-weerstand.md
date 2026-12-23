## De kring als eerste model

Een ontwerper krijgt een bron en een kleine verbruiker. De bron kan een bepaald spanningsverschil aanhouden. De vraag is hoeveel stroom de verbruiker trekt en of de bron en bedrading daarvoor geschikt zijn. Begin met een model waarin de bron ideaal is, de aansluitdraden geen weerstand hebben en de verbruiker zich gedraagt als een weerstand. In dit model bepaal je de stroom uit het spanningsverschil over de weerstand en de eigenschap van die weerstand.

:::question Een open schakelaar
In een eenvoudig model staat een batterij via een schakelaar en een weerstand in serie. De schakelaar staat open. Waar kan een spanning staan, ook al is de stroom door de weerstand nul?
:::

Spanning $U$ is een verschil van elektrisch potentiaal tussen twee plaatsen. Eén volt betekent één joule per coulomb aan energieverschil. In het model met geopende schakelaar staat de bronspanning over de opening. Door de onderbreking is er geen aanhoudende ladingstroom in die tak en valt er over de weerstand geen spanning. Sluit je de schakelaar, dan valt in het model de volle bronspanning over de weerstand. Je moet bij een spanningswaarde altijd kunnen aanwijzen tussen welke twee punten die waarde geldt.

Stroomsterkte $I$ drukt uit hoeveel netto elektrische lading per seconde door een doorsnede gaat. Voor een gemiddelde stroom geldt $I=\Delta Q/\Delta t$, met lading in coulomb en tijd in seconden. Eén ampère is één coulomb per seconde. In een onvertakte kring met een constante stroom gaat per seconde door elke doorsnede evenveel lading. Het is elektrische energie die de verbruiker omzet. Zou er bij de ene klem voortdurend meer lading binnenkomen dan er bij de andere uitgaat, dan zou de verbruiker steeds verder opladen en de toestand veranderen.

{{ exercises: 05-003, 05-004 }}

## De wet van Ohm en haar bereik

Bij een ohmse weerstand en gelijkblijvende omstandigheden is de stroom recht evenredig met de spanning. Deze verhouding noem je de **wet van Ohm**. De constante $R$ staat voor weerstand in ohm. Voor een meting met twee keer de spanning vind je twee keer de stroom. Je kunt de relatie schrijven als $U=IR$. Bij vaste spanning betekent een grotere weerstand dus een kleinere stroom. Het verband kan gelden in een bepaald bereik. Een gloeidraad warmt bijvoorbeeld op als er stroom loopt. Daarmee verandert zijn weerstand ten opzichte van de waarde die je koud zou meten.

Veel ontwerpfouten ontstaan doordat iemand ongemerkt wisselt tussen twee modellen. In het ene model verander je de weerstand en houd je de spanning vast. In het andere model verander je de weerstand en houd je de stroom vast. Bij een ideale spanningsbron daalt de stroom als de weerstand stijgt. In een systeem dat de stroom actief constant houdt, moet de spanning dan juist stijgen. Je weet pas in welke richting de belasting van de bron verandert wanneer je hebt vastgesteld welke grootheid het systeem aanhoudt.

:::example Hoeveel stroom vraagt de belasting?
Een ideale bron van 6 V voedt in een papieren model één ohmse belasting van 12 Ω. Draden hebben in dit model geen weerstand. De volledige bronspanning staat dus over de belasting. Om de stroom te vinden, schrijf je de wet van Ohm als $I=U/R$. Je deelt 6 V door 12 Ω en krijgt 0,5 A. Een bron met dezelfde spanning zou bij een belasting van 6 Ω 1 A leveren. Dat bevestigt de richting van de berekening. Halveer je de weerstand, dan verdubbelt de stroom. Een modelvariant die maximaal 0,6 A kan leveren, voldoet voor 12 Ω en komt tekort voor 6 Ω.
:::

{{ exercises: 05-005, 05-006 }}

## Vermogen en warmte

De spanning geeft aan hoeveel energie per coulomb overgaat. De stroom geeft aan hoeveel coulomb per seconde passeert. Hun product is daarom energie per seconde. Voor een gelijkspanningsbelasting schrijf je $P=UI$. Volt maal ampère geeft watt. Blijven beide constant gedurende een tijd $t$, dan is de omgezette energie $E=Pt$. De uitkomst staat in joule als het vermogen in watt en de tijd in seconden zijn uitgedrukt.

Voor een ohmse weerstand volgt uit de wet van Ohm dat het elektrisch vermogen in de weerstand $I^2R$ is. Deze uitdrukking is handig als je bijvoorbeeld de stroom en de weerstand van een voedingskabel kent. In dit element wordt het vermogen warmte. Verdubbel je de stroom bij gelijkblijvende weerstand, dan wordt het warmtevermogen vier keer zo groot. Bij een ideale spanningsbron en uitsluitend een ohmse last kun je ook $U^2/R$ gebruiken. In dat geval daalt het warmtevermogen als je de weerstand vergroot. Vergelijkingen tussen twee ontwerpen zijn pas informatief als je erbij zegt wat je constant houdt.

:::example Een draad telt weer mee
In een rekenmodel heeft een belasting 8 Ω weerstand en heeft het gezamenlijke heen- en retourpad 2 Ω weerstand. De bron geeft 10 V. Doordat de onderdelen in serie staan, loopt door beide dezelfde stroom en tellen de spanningsvallen op. De totale weerstand is dus 10 Ω en de stroom is 1 A. Het leidingverlies is $(1\ \text{A})^2$ maal 2 Ω, dus 2 W. De last neemt 8 W op en de bron levert 10 W. De som van belasting en verlies sluit de vermogensbalans. Een voorspelling die 10 W aan de last toeschrijft, kent hetzelfde deel van het vermogen ten onrechte twee bestemmingen toe.
:::

{{ exercises: 05-007, 05-008, 05-009 }}

## Serie, parallel en het meetpunt

In serie kies je een vaste volgorde van onderdelen in één stroompad. Dan verdeelt de bronspanning zich over de onderdelen en is de stroom door elk onderdeel gelijk. Bij parallelle takken zijn de beginpunten met elkaar verbonden en ook de eindpunten met elkaar verbonden. Daarmee staat over elke tak dezelfde spanning. Bij het vertakkingspunt telt de stroom die uit de ene tak komt op bij die uit de andere. De stroom in de gemeenschappelijke bedrading kan groter zijn dan die in ieder apparaat afzonderlijk.

Voor een goed model kies je meetpunten die bij de eis horen. Als de eis luidt dat een lamp minimaal 5 V moet ontvangen, tel je de spanningsval over de voedingskabel vanuit de bron mee en toets je de voorspelling aan de klemmen van de lamp. Een meting aan de onbelaste bron kan laten zien wat de bron zonder afname aanbiedt. Dezelfde bron kan bij stroomafname een lagere klemspanning geven. Eerst het scenario vastleggen, daarna meten of rekenen, maakt helder welke uitkomst werkelijk relevant is.

{{ exercises: 05-010, 05-011 }}
