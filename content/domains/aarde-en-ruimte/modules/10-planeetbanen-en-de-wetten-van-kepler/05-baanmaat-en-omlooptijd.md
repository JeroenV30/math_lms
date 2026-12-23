## Twee verschillende planeten

Een grotere baan levert meer weg op die de planeet moet afleggen. Je kunt vermoeden dat zij er ook langer over doet. Hoeveel langer vraagt om een vergelijking van gemeten omlooptijden en uit de richtingen afgeleide baanmaten. Kepler vond een verband dat voor verschillende planeten tegelijk werkt. Het was in 1619 onderdeel van zijn boek *Harmonices mundi*. De derde wet gaat daarmee over een vergelijking tussen banen. De eerste twee wetten beschrijven de vorm van en beweging op één baan.

:::question Een baan tweemaal zo groot
Twee kleine planeten draaien rond dezelfde ster. De halve lange as van baan B is tweemaal zo groot als die van baan A. Welke verwachting zou je hebben als beide planeten met dezelfde snelheid op cirkelbanen liepen? Welke extra informatie heb je nodig als de snelheden verschillen?
:::

Schrijf $T$ voor de siderische periode en $a$ voor de halve lange as. Dan geeft Keplers derde wet rond dezelfde centrale massa, voor planeten waarvan de massa veel kleiner is dan die van de ster,

$$
T^2 \propto a^3.
$$

Dat lees je als: het kwadraat van de periode is evenredig met de derde macht van de halve lange as. De verhouding van de omlooptijden volgt door de derde macht van de verhouding van de baanmaten te nemen en daarna de vierkantswortel te nemen. Voor een verdubbeling van de baanmaat is het periodekwadraat acht keer zo groot. De periode zelf wordt $\sqrt{8}$ keer zo groot, dus ongeveer 2,83 keer.

## Van kalender naar lengtemaat

De **astronomische eenheid**, afgekort au, is precies 149.597.870.700 m. Dat is ongeveer 150 miljoen km. De maat komt ongeveer overeen met de halve lange as van de aardbaan. Neem je de aardbaan als referentie en meet je periodes in jaren en baanmaten in au, dan kun je voor een lichte planeet rond de zon grofweg schrijven

$$
(T/\text{jaar})^2 \approx (a/\text{au})^3.
$$

De gelijkstelling in die vorm volgt uit de keuze van eenheden en uit de benadering waarin de massa van de zon domineert. Met dagen en kilometers zou de omrekenfactor een andere waarde hebben. Vergelijk je banen om dezelfde ster via verhoudingen, dan kun je bijvoorbeeld dagen gebruiken voor beide omlooptijden of kilometers voor beide assen. De schaalfactor valt uit de breuk weg.

:::example Hoelang doet Mars over één ronde?
Neem $a\approx 1{,}524$ au. Dit is een afgeronde waarde uit NASA's Mars Fact Sheet. Gebruik de aarde als referentie rond dezelfde zon. De derde macht van 1,524 is ongeveer 3,54. De wortel van 3,54 is ongeveer 1,88. Mars heeft dus in dit model een periode van ongeveer 1,88 jaar. Met 365,26 dagen per jaar kom je uit rond 687 dagen.

Klopt dit? NASA geeft voor de siderische periode ongeveer 686,98 dagen. De schatting zit binnen een dag. De invoer is afgerond en de keplerbenadering laat de wisselwerking met andere planeten grotendeels buiten beschouwing. Met de afgeronde waarde 1,88 jaar kun je geen betrouwbare uitspraken over uren maken.
:::

{{ exercises: 10-017, 10-018, 10-019 }}

## Waarom een grotere baan langer duurt

Newton nam een kracht aan die voor twee gegeven massa's afneemt met het kwadraat van hun onderlinge afstand. Bij een cirkel om een veel zwaarder lichaam kun je zien waar de derde macht vandaan komt. De grootte van de versnelling naar het centrum die nodig is om in een cirkel te blijven is $v^2/a$. De zwaartekracht levert hier een versnelling $GM/a^2$. Als je beide aan elkaar gelijkstelt, krijg je $v^2=GM/a$. De snelheid neemt dus af als $a$ toeneemt.

Om één omloop te voltooien, legt de planeet een lengte $2\pi a$ af. Bij een grotere cirkel neemt die lengte toe, terwijl de snelheid afneemt. Kwadrateer de uitdrukking $T=2\pi a/v$ en vervang $v^2$ door $GM/a$. Het resultaat heeft $a^3$ boven de deelstreep. Dezelfde evenredigheid geldt voor ellipsen, al is deze korte afleiding uitsluitend voor een cirkel. In de volledige tweelichamenwet is $a$ de halve lange as van de relatieve baan van het ene lichaam ten opzichte van het andere, en staat de som van beide massa's in de noemer.

$$
T^2 = \frac{4\pi^2 a^3}{G(M+m)}.
$$

Hier is $G$ de gravitatieconstante, $M$ de massa van de ster en $m$ die van de planeet. Als de centrale massa viermaal zo groot wordt bij dezelfde baanmaat en bij een verwaarloosbaar kleine planeet, dan wordt $T^2$ viermaal zo klein. De omlooptijd halveert. Een snelle omloop bij een bekende afstand is dan een aanwijzing voor een hoge centrale massa.

{{ exercises: 10-020, 10-021 }}

## De grens van de eenvoudige baan

Een echte planeet beweegt onder de aantrekkingskracht van meer lichamen dan de zon. Ook de zon beweegt. Ze draait met de planeet om hun gemeenschappelijke zwaartepunt en ondervindt tegelijk de aantrekking van andere planeten. Bij veel toepassingen kun je de beweging gedurende een korte periode benaderen met één ellips die uit de huidige positie en snelheid volgt. Wil je jaren vooruit voorspellen, dan kunnen kleine verstoringen zich opstapelen en moet je de wisselwerking meenemen.

Bij metingen van een andere ster kan een periode volgen uit herhaalde passages waarbij het planeetschijfje vanuit ons gezichtspunt voor de ster langstrekt. Om van die periode naar een baanmaat te gaan heb je een schatting van de massa van de ster nodig. Als die onzeker is, moet de onzekerheid mee in het antwoord. Een nauwkeurige periode alleen volstaat voor een goede afstandsverhouding tussen lichte planeten rond dezelfde ster. Dat verschil tussen een relatieve en absolute maat is precies wat de wetten bij Kepler zo bruikbaar maakte.
