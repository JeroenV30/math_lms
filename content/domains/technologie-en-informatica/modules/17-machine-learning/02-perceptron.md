## Twee aanwijzingen, één beslissing

Bij de sorteerband berekent een eenvoudige camera twee kenmerken. De randscore neemt toe als er meer onderbrekingen langs de zijkant zichtbaar zijn. De lijnscore neemt toe als er een donkere streep over het oppervlak loopt. De ontwerper zet beide metingen op een vaste schaal. Sommige beschadigde latten scoren op beide kenmerken hoog, andere vooral op één. Een model dat de twee waarden optelt, kan de ene aanwijzing zwaarder meewegen dan de andere.

:::question Een positieve score met een negatieve bijdrage
Een leverancier gebruikt hout waarop gezonde knoesten vaak een donkere streep veroorzaken. Wat zou een gewicht onder nul betekenen voor deze meting? Kun je aan het teken van het gewicht zien of de streep wordt veroorzaakt door een gezonde knoest?
:::

Een moderne, eenvoudige vorm van een **perceptron** combineert de kenmerken met gewichten en voegt een constante toe. Die constante heet de *bias* of het intercept. Je kunt beide gewichten zien als omrekentabellen in één getal. Een meting vermenigvuldigd met haar gewicht geeft een bijdrage in scorepunten. Een gewicht van nul maakt het model ongevoelig voor dat kenmerk. Een negatief gewicht zorgt ervoor dat een hogere invoer de gezamenlijke score verlaagt, als de andere invoer gelijk blijft. Het model legt een verband tussen een meting en een beslissing. De oorzaak van de meting vraagt apart onderzoek.

:::formula De score en het label van een perceptron
Met kenmerken $x_1$ en $x_2$, gewichten $w_1$ en $w_2$ en bias $b$ is de score:

$$
s=w_1x_1+w_2x_2+b.
$$

We gebruiken de afspraak dat $s \ge 0$ voorspelling 1 oplevert en $s<0$ voorspelling 0. De symbolen 0 en 1 benoemen hier de twee klassen. De score mag negatief zijn en heeft geen vaste bovengrens.
:::

:::example Een lat aan de grens
Een lat heeft randscore 2 punten en lijnscore 3 punten. Per kenmerkpunt levert de rand 3 scorepunten op en de lijn 1 scorepunt. De bias is $-9$ scorepunten. We willen weten of de lat uit de stroom wordt gehaald.

De rand draagt $3 \times 2 = 6$ scorepunten bij en de lijn $1 \times 3 = 3$ scorepunten. De gezamenlijke score is $6+3-9=0$ scorepunten. Precies op nul voorspel je 1. De lat gaat dus naar de controlebak.

Als de randscore één punt lager uitvalt terwijl de lijnscore op 3 blijft, daalt de score met 3 scorepunten tot $-3$. Deze lat ligt dicht genoeg bij de grens om door een kleine meetafwijking in de andere bak te belanden. Een technicus kan dat gericht onderzoeken door dezelfde lat herhaald te meten.
:::

{{ exercises: 17-003, 17-004 }}

## De grens tekenen

Zet randscore op de horizontale as en lijnscore op de verticale as. Elke gemeten lat komt op één punt terecht. De grens tussen voorspelling 0 en voorspelling 1 bestaat uit de punten waarvoor de gewogen som precies nul is. In twee kenmerken vormt die vergelijking een rechte lijn zolang minstens één gewicht afwijkt van nul. De latten aan één kant krijgen voorspelling 1 en de latten aan de andere kant voorspelling 0. Welke kant bij welk label hoort, lees je af door één punt in te vullen.

Met de gewichten en bias uit het voorbeeld geldt op de grens $3x_1+x_2=9$. Een lat met randscore 1 heeft daar een lijnscore van 6 nodig. Bij randscore 2 is 3 genoeg. Het perceptron ruilt dus in dit voorbeeld één punt randscore uit tegen drie punten lijnscore. Deze ruilverhouding volgt uit het model. Ze kan geschikt zijn voor de getoonde foto's en toch slecht passen bij de constructie van houtschade.

Een verandering van de bias verschuift de grens evenwijdig, als de gewichten gelijk blijven. Als de bias van $-9$ naar $-6$ gaat, stijgt voor ieder punt de score met precies 3 scorepunten. Latten die al naar controle gingen, blijven daar naartoe gaan. Latten met een oorspronkelijke score van $-3$ tot vlak onder nul maken mogelijk diezelfde stap. Bij het wijzigen van een gewicht hangt het effect juist van de betreffende meting af. Dat onderscheid helpt bij het lezen van een wijziging in een getraind model.

{{ exercises: 17-005, 17-006 }}

## Waar lopen we tegenaan?

Neem een werkplaats met een meetstrook aan ieder uiteinde van een lat. Het foutsignaal moet aan als precies één uiteinde een markering heeft. Als beide uiteinden gelijk zijn, moet een andere handeling plaatsvinden. De vier mogelijke paren krijgen de volgende labels:

| Markering links | Markering rechts | Label foutsignaal |
|---:|---:|---:|
| 0 | 0 | 0 |
| 1 | 0 | 1 |
| 0 | 1 | 1 |
| 1 | 1 | 0 |

Dit patroon heet **exclusieve of**, vaak afgekort tot XOR. De hoekpunten met label 1 liggen schuin tegenover elkaar. Trek in gedachten een lijnstuk tussen die twee punten. Doe hetzelfde met de twee punten met label 0. De lijnstukken kruisen elkaar in hun midden. Als twee scores voor label 1 elk minstens nul zijn, is de score in hun midden ook minstens nul. Dat volgt omdat de score daar het gemiddelde is van de twee scores. Als beide scores op het andere lijnstuk onder nul liggen, moet datzelfde midden onder nul liggen. Eén berekening kan aan die twee eisen tegelijk onmogelijk voldoen. De voorbeelden zijn dus *niet lineair scheidbaar* in deze twee kenmerken.

{{ exercise: 17-007 }}

## De voorstelling van het probleem veranderen

De grens hangt af van de eigenschappen die je aan het model geeft. Wil je alleen herkennen of twee markeringen afwijken, dan kun je vooraf uitrekenen hoe groot het absolute verschil tussen links en rechts is. Die ene nieuwe eigenschap is nul voor gelijke paren en één voor ongelijke paren. Een drempel tussen nul en één volstaat dan. Een bekende ontwerpreferentie kun je dus rechtstreeks in een kenmerk verwerken.

Bij andere taken is minder duidelijk welke combinaties nuttig zijn. Het beeld van een beschadigde lat kan veranderen met het houttype, de zijde waarop de lat ligt en het licht. Een model met meerdere lagen kan zelf tussenwaarden leren berekenen die bruikbare combinaties van invoer vormen. Dat vergroot de families beslissingen die het model kan voorstellen. Het voegt tegelijk instellingen en rekenwerk toe. Hoe je de tussenwaarden opbouwt en de gewichten traint, komt in de volgende les aan bod.

{{ exercise: 17-008 }}
