## Lading die een doorsnede passeert

In een metaaldraad zijn er mobiele elektronen. Zonder aangelegd elektrisch veld bewegen ze microscopisch in allerlei richtingen. Over een voldoende lange tijd passeert dan evenveel negatieve lading naar links als naar rechts. De netto stroom is nul. Met een aangelegd veld komt er een gemiddelde drift boven op die beweging. De drift van elektronen is tegengesteld aan de richting waarin een positieve lading door hetzelfde veld zou worden versneld. De **conventionele stroomrichting** is de richting van positief ladingstransport. In een metaaldraad wijst een stroompijl dus tegengesteld aan de elektronendrift.

:::question Stroom voor en na een weerstand
Een bron, twee stukken draad en één weerstand vormen samen een gesloten kring. De weerstand neemt bij een vaste spanning energie op. Verwacht je dat per seconde minder coulomb uit de weerstand stroomt dan erin gaat? Welke meetbare verandering zou zo'n verschil veroorzaken als het lang aanhield?
:::

Neem een denkbeeldige doorsnede dwars door de draad. Als daar in tijd $\Delta t$ netto lading $\Delta Q$ passeert, is de gemiddelde stroom $I=\Delta Q/\Delta t$. Voor constante stroom levert elk even lang tijdsinterval dezelfde passerende lading op. We gebruiken vaak milliampère. Eén milliampère is een duizendste ampère. Een stroom van $4\ \text{mA}$ vertegenwoordigt in één seconde vier millicoulomb, ongeacht of de doorsnede in een stuk draad vóór of na de weerstand is gekozen. Op lange termijn zou een verschil in stroom vragen om blijvende ophoping of verlies van lading in het tussenliggende onderdeel. Dat past niet bij een stationaire toestand.

:::example Van lading naar stroomsterkte
In een model passeert in $3{,}0\ \text{s}$ een nettolading van $45\ \text{mC}$ door een doorsnede in de gekozen positieve richting. Deel de passerende lading door de verstreken tijd.

$$
I=\frac{0{,}045\ \text{C}}{3{,}0\ \text{s}}
=0{,}015\ \text{A}
$$

De stroom is $15\ \text{mA}$. Je kunt de orde van grootte ook aflezen in de oorspronkelijke eenheden. Millicoulomb per seconde betekent milliampère. Driemaal $15\ \text{mC}$ is weer $45\ \text{mC}$.
:::

{{ exercises: 18-001, 18-002 }}

## Weerstand als evenredigheidsconstante

Een ideale ohmse weerstand heeft bij een verdubbeling van de spanning ook een verdubbeling van de stroom. Houd je bijvoorbeeld bij $2\ \text{V}$ een stroom van $10\ \text{mA}$ over, dan loopt bij $4\ \text{V}$ door datzelfde onderdeel $20\ \text{mA}$. Het quotiënt $U/I$ blijft gelijk. In Nederland is $U$ de gebruikelijke letter voor spanning. In Engelstalige bronnen zie je vaak $V$ als grootheidssymbool, naast $\text{V}$ als eenheidssymbool voor de volt.

:::formula Wet van Ohm
Voor een ohms onderdeel met constante weerstand $R$ geldt $U=IR$. Met spanning in volt en stroom in ampère volgt $R$ in ohm, met symbool $\Omega$. Controleer vóór het invullen of de spanning **over** en de stroom **door** hetzelfde onderdeel zijn opgegeven.
:::

Meet je $I$ op de horizontale as en $U$ op de verticale as, dan is de helling $R$. Verwissel je de assen, dan volgt de helling $1/R$. Een steiler stijgende grafiek kan dus bij een grotere óf een kleinere weerstand horen. Lees eerst de assen. Een constante helling geeft aan dat gelijke extra stappen van de ene grootheid gelijke extra stappen van de andere geven. Voor een ohms verband moet de rechte bovendien door de oorsprong gaan. Een verschoven rechte kan wijzen op een instrumentoffset. Met alleen een paar positieve meetpunten dicht bij elkaar blijft het gedrag rond nul onzeker.

:::example Van spanning naar voorspelde stroom
Een ideale weerstand heeft waarde $330\ \Omega$. De spanning over de weerstand is $6{,}6\ \text{V}$. Deel de spanning door de weerstand.

$$
I=\frac{6{,}6\ \text{V}}{330\ \Omega}
=0{,}020\ \text{A}
$$

De voorspelde stroom is $20\ \text{mA}$. Het is zinvol dat een spanning van een paar volt bij een paar honderd ohm leidt tot enkele honderdsten ampère. Volt per ohm is ampère. De uitkomst geldt voor het model met precies deze weerstand en spanning.
:::

{{ exercises: 18-003, 18-004, 18-005 }}

## Wanneer de verhouding verschuift

De verhouding $U/I$ kun je bij elke instelling met een stroom verschillend van nul berekenen. Dat ene getal vertelt nog niet hoe het onderdeel bij een andere instelling reageert. In een gloeidraad kan bij grotere stroom de temperatuur stijgen. Voor veel metalen neemt bij hogere temperatuur ook de elektrische weerstand toe. De stroom groeit dan minder snel mee met de spanning dan voor een ideale weerstand met constante waarde. De eerste voorspelling die je wilt toetsen is daarom of de verhoudingen bij verschillende instellingen onderling overeenkomen binnen de meetonzekerheid.

Bij een bekende ohmse weerstand kun je het verband gebruiken om een nog ongemeten grootheid te voorspellen. Bij een onbekend onderdeel is diezelfde berekening een proef van het model. Een warmtedoorgang naar de omgeving kan veranderen door luchtstroming of door warmtecontact met ander materiaal. Als je een verband tussen spanning en stroom wilt onderzoeken, registreer dan ook de relevante omstandigheden. In een rekenmodel vermeld je welke omstandigheden geacht worden constant te blijven.

{{ exercise: 18-006 }}

## Twee verschillende meetinstrumenten

Een ideale voltmeter meet het potentiaalverschil tussen twee knooppunten en trekt geen stroom. In een schema tak je de meter af aan beide aansluitingen van het onderdeel. Een ideale ampèremeter laat de te meten takstroom door zich heen lopen en veroorzaakt daarbij geen spanningsval. In een simulatie zet je hem daarom op de route waarvan je de stroom wilt weten. Een echte voltmeter heeft een grote, eindige ingangsweerstand. Een echte ampèremeter heeft een kleine, positieve weerstand. Beide meters kunnen de kring waarop ze zijn aangesloten enigszins veranderen. Vooral bij een zwakke stroom of een grote bronweerstand kan het verschil tussen een ideale aflezing en een echte aflezing belangrijk worden.

{{ exercise: 18-007 }}
