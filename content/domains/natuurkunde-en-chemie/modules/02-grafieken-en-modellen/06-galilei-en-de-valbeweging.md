## Een proef in een gesprek

In het gesprek van de derde dag van Galilei's *Discorsi* vraagt Simplicio hoe je kunt weten of een vallend voorwerp zich werkelijk gedraagt zoals de wiskundige redenering voorspelt. Salviati antwoordt met de beschrijving van een proef. Dat is een goed moment om de tekst zelf te lezen. Zoek in de [Engelse vertaling van de derde dag](https://en.wikisource.org/wiki/Dialogues_Concerning_Two_New_Sciences/Third_Day) naar de passage over de bronzen kogel op de gedrukte bladzijden 178 en 179.

:::question Een klok op de weegschaal
Salviati vertelt dat hij na iedere afdaling een hoeveelheid water woog. Wat moet je van de waterstroom weten om vast te stellen dat de ene afdaling twee keer zo lang duurde als de andere? Heb je daarvoor de tijd in seconden nodig?
:::

Eerst de baan. In een lange houten balk was een rechte groef gemaakt, die met glad perkament was bekleed. Door een uiteinde van de balk op te tillen kreeg de onderzoeker een flauwe helling. Langs die helling nam de snelheid van de kogel geleidelijk toe. Zo kon hij over een afstand die in de werkruimte paste een veel langere tijd meten dan bij een verticale val over diezelfde afstand.

Dat gemak heeft een prijs. Een kogel die door een goot rolt, draait ook om zijn as. De hellingshoek en de wijze waarop de kogel rolt hebben invloed op de tijd die de afdaling kost. Je kunt dus niet zomaar de gemeten tijd over een meter goot gebruiken als valtijd over een meter recht naar beneden. Wat je wél kunt onderzoeken, is hoe de tijd verandert als je op één vaste helling een langer of korter traject kiest en telkens vanuit rust begint.

## Tijd meten met water

Tijdens de beweging ving de onderzoeker een dunne straal water uit een hoog geplaatst vat op in een glas. Na afloop bepaalde hij met een balans hoeveel water hij had opgevangen. In moderne termen gebruik je hier een **werklijn**. Als er per seconde een vaste massa $q$ aan water uitstroomt, is de opgevangen watermassa $m=q t$. De massa van het lege glas moet daar al van af zijn.

:::example Twee wegingen, één tijdverhouding
Neem als oefengegevens een leeg glas van $30\ \text{g}$ en twee wegingen met water van $42\ \text{g}$ en $54\ \text{g}$. De watermassa's zijn dan $12\ \text{g}=0{,}012\ \text{kg}$ en $24\ \text{g}=0{,}024\ \text{kg}$.

Bij dezelfde uitstroom per seconde is de verhouding van de tijden

$$
\frac{t_2}{t_1}=\frac{m_2/q}{m_1/q}
=\frac{0{,}024\ \text{kg}}{0{,}012\ \text{kg}}=2.
$$

De eenheden vallen weg. De tweede meting duurde twee keer zo lang. De waarde van $q$ hoef je daarvoor niet te kennen. Deel je de twee totale massa's door elkaar, dan krijg je slechts ongeveer $1{,}29$. Je ziet meteen waarom dit te weinig is. Zelfs bij een opvangtijd van nul zou je nog steeds het glas wegen.
:::

Wat gebeurt er als het waterniveau tijdens een lange meetreeks daalt en de straal daardoor zwakker wordt? Een even lange afdaling levert later minder water op. Je kunt dat onderzoeken door tussendoor steeds hetzelfde traject te herhalen. Neemt de opgevangen massa daarbij stelselmatig af, dan moet je eerst uitzoeken of de klok zelf veranderd is. Dit is een voorstel voor een controle die je nu zou kunnen doen.

{{ exercise: 02-023 }}

## Waarom een kwart van de baan?

Salviati meldt dat de kogel voor het eerste kwart van de baan de helft van de volledige tijd nodig had. Met de modellen uit de openingsles kun je nagaan waarom juist die vergelijking veel vertelt. Noem de totale lengte $L$ en de tijd voor de hele baan $T$. Na de helft van die tijd zou een kogel met constante snelheid al op de helft van de baan zijn. Als de snelheid vanaf nul gelijkmatig toeneemt, is de gemiddelde snelheid in de eerste helft van de tijd maar half zo groot als het gemiddelde over de hele rit. Een halve tijd met een halve gemiddelde snelheid levert een kwart van de afstand op.

Je kunt de voorspelling ook aflezen in de grafiek. De horizontale as geeft het verstreken deel van de tijd $x=t/T$ en de verticale as het afgelegde deel van de baan $y=s/L$. Beide zijn verhoudingen zonder eenheid. De kromme stelt $y=x^2$ voor. Met de schuif stel je de hoogte $a$ van een horizontale lijn in. Zet die eerst op $0{,}25$ en zoek waar de lijn de kromme snijdt. Voorspel dan welk deel van de baan de kogel na driekwart van de **tijd** heeft afgelegd. Schuif de lijn naar de berekende hoogte en controleer het snijpunt.

{{ widget: function-plot fn="x^2" fn2="a" xmin=-0.07 xmax=1.05 ymin=-0.07 ymax=1.06 a=0.25 amin=0 amax=1 astep=0.01 title="Welk deel van de tijd hoort bij welk deel van de baan?" }}

Bij $x=0{,}75$ vind je $y=0{,}75^2=0{,}5625$. Met stapjes van een honderdste op de schuif kom je daar het dichtst bij met $0{,}56$. De kogel heeft dan iets meer dan de helft van de baan afgelegd. Om op driekwart van de **afstand** uit te komen, zet je juist de horizontale lijn op $0{,}75$. Het snijpunt ligt dan bij $x=\sqrt{0{,}75}\approx 0{,}87$.

{{ exercise: 02-024 }}

## Wat de bron je laat controleren

In de *Discorsi* volgt de bespreking van de metingen op een meetkundige redenering. De aanname is dat een bewegend lichaam vanuit rust in gelijke tijden evenveel snelheid erbij krijgt. Daaruit leidt Galilei een verhouding tussen afgelegde wegen en de kwadraten van de tijden af. De formule $s=k t^2$ en de grafiek die je zojuist gebruikte zijn moderne manieren om dat verband weer te geven.

Salviati vertelt dat hij ook andere delen van de baan heeft vergeleken en de proef vaak heeft herhaald. De passage geeft de lezer een uitkomst in verhoudingen. Een tabel met de watermassa van iedere afzonderlijke afdaling ontbreekt. Daardoor kun je zelf de voorspelde verhouding narekenen en de meetmethode beoordelen. Hoe groot de spreiding van de wegingen was en of de afwijkingen tijdens de reeks van teken veranderden, kun je uit die passage niet reconstrueren.

Daar ligt ook de grens van wat je met de openingsvraag kunt besluiten. Een goede overeenkomst op de goot steunt de beschrijving van die beweging binnen de nauwkeurigheid van de proef. Om te onderzoeken of dezelfde vorm van het verband ook bij verticale val geldt, heb je een reden nodig om die stap te maken en nieuwe waarnemingen om haar te toetsen. Daarbij mag de waarde van $k$ veranderen. De vraag of de tijd in het kwadraat voorkomt, blijft dezelfde.

## Bronnen

- [Galileo Galilei, *Discorsi e dimostrazioni matematiche*, Leiden, 1638](https://www.e-rara.ch/zut/content/titleinfo/1232604). Gedigitaliseerd exemplaar van de ETH-Bibliothek Zürich, Rar 5498.
- [*Dialogues Concerning Two New Sciences*, derde dag](https://en.wikisource.org/wiki/Dialogues_Concerning_Two_New_Sciences/Third_Day). Engelse vertaling door Henry Crew en Alfonso de Salvio. Zie de bespreking na de tweede stelling over versnelde beweging.
- [ETH-Bibliothek, *The Dialogue and kinematics*](https://library.ethz.ch/en/collections-and-archives/platforms/virtual-exhibitions/galileo-galilei/galileos-works/the-dialogue-and-kinematics.html). Toelichting op de meetkundige beschrijving van beweging in de *Discorsi*.
- [NIST/SEMATECH, *Graphical Residual Analysis — Initial Model*](https://www.itl.nist.gov/div898/handbook/pmd/section6/pmd614.htm). Een hedendaagse kalibratie waarbij de residuen een kromming zichtbaar maken die je in de oorspronkelijke grafiek nauwelijks ziet.
