## Twee grafieken van één vulproef

Een pomp levert volgens een eenvoudig model elke seconde $20\ \text{g}$ water. Het lege vat op de balans heeft een massa van $200\ \text{g}$. Je kunt de totale massa bijhouden of eerst met het lege vat op de balans de tarra instellen. In dat laatste geval trekt de balans de massa van het vat van elke aflezing af.

:::question Een proef die twee keer zo lang duurt
Na vijf seconden levert de pomp volgens dit model $100\ \text{g}$ water in totaal. Je laat haar nog eens vijf seconden lopen. Welke aflezing verdubbelt bij die verdubbeling van de tijd? Hoe lopen de twee grafieken ten opzichte van elkaar?
:::

Bij de eerste werkwijze gaat de aflezing van $300\ \text{g}$ naar $400\ \text{g}$. Bij de tweede gaat ze van $100\ \text{g}$ naar $200\ \text{g}$. In beide gevallen komt er evenveel bij. Teken je beide lijnen in hetzelfde assenstelsel, dan ligt de lijn van de totale massa overal $200\ \text{g}$ hoger. Dat is precies het deel van de aflezing dat je met de tarraknop weghaalt.

## Wat de helling uitdrukt

Bij een **lineair verband** levert elke gelijke stap in de invoer dezelfde verandering in de uitkomst op. De grafiek op lineaire schalen is een rechte lijn. Je beschrijft de lijn met $y = ax + b$. Het getal met eenheid dat je voor $a$ invult, geeft aan hoeveel de uitkomst verandert per eenheid van de invoer. Dit is de **helling**. Het teken vertelt of de uitkomst toe- of afneemt.

:::example Van een lijn naar de massastroom
Neem op de modellijn voor de totale massa de punten bij $2\ \text{s}$ en $7\ \text{s}$. Je leest respectievelijk $240\ \text{g}$ en $340\ \text{g}$ af. Dit zijn waarden op de gekozen lijn. Een afzonderlijke meting mag daar enkele grammen van afwijken.

De Griekse letter $\Delta$ betekent hier dat je een verschil neemt, steeds de latere waarde min de eerdere. De massatoename is $\Delta m = 0{,}340\ \text{kg} - 0{,}240\ \text{kg} = 0{,}100\ \text{kg}$. De tijdstap is $\Delta t = 7\ \text{s} - 2\ \text{s} = 5\ \text{s}$. Daarmee vind je de massastroom

$$
a = \frac{\Delta m}{\Delta t} = \frac{0{,}100\ \text{kg}}{5\ \text{s}} = 0{,}020\ \text{kg/s}.
$$

In vijf seconden krijg je dus vijf keer $20\ \text{g}$ erbij. Daarmee kom je van $240\ \text{g}$ precies op de verwachte $340\ \text{g}$ uit.
:::

De eenheid van de helling is de verticale eenheid gedeeld door de horizontale. Alleen aan de hoek van de lijn kun je de massastroom niet aflezen. Als je de tijdas twee keer zo lang tekent met hetzelfde tijdsbereik, loopt de lijn vlakker. Je vindt nog steeds dezelfde hoeveelheid water per seconde.

{{ exercises: 02-006, 02-007 }}

## Wanneer is de verhouding constant?

Vul je $x=0$ in, dan blijft van $y=ax+b$ alleen $b$ over. Dit is de hoogte van het **snijpunt met de verticale as**. De eenheid van $b$ is die van $y$. In de vulproef verklaart het vat waarom de lijn bij $0{,}200\ \text{kg}$ begint. Kies je een ander nulpunt voor de tijd, bijvoorbeeld het moment waarop je de eerste volle seconde hebt gefilmd, dan zit er op dat nieuwe tijdstip nul al water in het vat. Ook dat zie je terug in $b$.

Een **recht evenredig verband** heeft de vorm $y=ax$. De lijn loopt door de oorsprong en voor elke $x\ne 0$ geldt $y/x=a$. Voor de massa van het opgevangen water krijg je na vijf seconden $100\ \text{g}/(5\ \text{s})=20\ \text{g/s}$. Na tien seconden vind je $200\ \text{g}/(10\ \text{s})=20\ \text{g/s}$. Deel je de totale massa door de tijd, dan krijg je achtereenvolgens $60$ en $40\ \text{g/s}$. Je zou ten onrechte besluiten dat de pomp steeds langzamer werkt.

Een enkel punt in de oorsprong is als bewijs onvoldoende. Ook een grafiek die na het begin steeds steiler loopt, kan daar beginnen. Controleer daarom zowel het beginpunt als de verhouding op verschillende plaatsen in het meetgebied. Houd daarbij rekening met de meetonzekerheid.

{{ exercise: 02-008 }}

## Met een bekende massa een sensor kalibreren

Stel dat je alleen de elektrische spanning $U$ van een krachtopnemer kunt aflezen. Je wilt er op een vaste plaats massa's mee bepalen. Je legt bekende massa's op de opnemer en noteert de spanning. Zo leg je het verband vast tussen de aanwijzing van het instrument en de grootheid die je wilt meten. Dit heet **kalibreren**.

:::example Van spanning terug naar massa
In deze oefendata geeft de opnemer zonder belasting $0{,}10\ \text{V}$ en bij $0{,}50\ \text{kg}$ een spanning van $1{,}10\ \text{V}$. Zet de massa horizontaal en de spanning verticaal. Neem voorlopig aan dat het verband lineair is. De helling is $(1{,}10\ \text{V} - 0{,}10\ \text{V})/(0{,}50\ \text{kg}) = 2{,}0\ \text{V/kg}$.

Bij een onbekende massa lees je $0{,}70\ \text{V}$ af. Trek eerst de spanning bij een lege opnemer af. Het deel dat je aan de belasting toeschrijft is $0{,}60\ \text{V}$. Nu kun je de massa berekenen.

$$
m = \frac{0{,}60\ \text{V}}{2{,}0\ \text{V/kg}} = 0{,}30\ \text{kg}.
$$

De volt valt weg. De uitkomst ligt iets boven de helft van de bekende massa, zoals je verwacht bij een spanning iets boven het midden tussen de twee aflezingen.
:::

Twee verschillende massa's geven je genoeg informatie om een rechte lijn te tekenen. Hoe controleer je de aanname dat de opnemer ook tussen die twee punten lineair reageert? Leg er bijvoorbeeld een bekende massa van $0{,}25\ \text{kg}$ op. Je verwacht $0{,}60\ \text{V}$. Door die voorspelling met een nieuwe aflezing te vergelijken, kun je beoordelen of je de lijn ook halverwege mag gebruiken.

{{ exercises: 02-009, 02-010 }}
