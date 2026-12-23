## Begin bij de taak

Een terugkoppeling kiezen begint bij een resultaat dat je kunt toetsen. In een klimaatkast is de hersteltijd na een opening bijvoorbeeld pas betekenisvol met een vaste meetplaats, een begintoestand, een deurcyclus en een grens. Door zo te formuleren kun je later twee opstellingen met dezelfde proef vergelijken. Geef in de uitslag aan hoeveel marge er tot de grens was en welke meetresolutie je gebruikte.

Er kan meer dan één passend werkingsprincipe zijn. Een geïsoleerde kast en een kast met een toegangsklep pakken het warmteverlies op een andere plaats aan. Een variant met een motortimer is eenvoudig wanneer de omstandigheden voldoende constant zijn. Een regelaar die een gemeten uitkomst gebruikt kan op veranderingen reageren. Een ontwerpbesluit volgt uit wat een variant onder afgesproken omstandigheden presteert, wat de gebruikers van de oplossing verwachten en wat een organisatie aan onderhoud kan dragen.

## Volg de oorzaak tot ze bij de uitgang terugkomt

Zet doel, meetwaarde, regelaar, actuator en uitgang in een schema. Teken een verstoring daar waar ze fysiek ingrijpt. Een extra belasting beïnvloedt bijvoorbeeld de beweging van een band. Een voorwerp dat een sensor blokkeert verandert vooral het zicht van de regelaar op die beweging. Vanuit het schema kun je aangeven welk meetpunt tussen die oorzaken kan helpen onderscheiden. Alleen een meetwaarde die bij de beslissing gebruikt wordt maakt deel uit van de regelkring.

Neem voor het berekenen van de fout de gewenste waarde min de meting. Het teken vertelt aan welke kant van het doel je meting ligt. Controleer of de fysieke ingreep de fout tegenwerkt. Dat is negatieve terugkoppeling. Een korte correctie met de goede richting kan alsnog worden gevolgd door overschrijding of slingering. De grootte en timing van de reactie bepalen mede of de fout kleiner wordt. In de Wattregelaar lopen meten en sturen via armen en stangen. Bij een elektronische versie kan dezelfde taak over afzonderlijke onderdelen verdeeld zijn.

:::example Een laatste controle van de keten
Een rolkar moet bij een meetstreep op 40 cm komen. De sensor geeft 43 cm. Met $K=0{,}4$ in het ideale positiemodel is de fout $-3\ \text{cm}$ en vraagt de regelaar om een verplaatsing van $-1{,}2\ \text{cm}$. De gemeten volgende positie zou 41,8 cm zijn met een fout van $-1{,}8\ \text{cm}$. De fout houdt hetzelfde teken en wordt in grootte 0,6 keer zo groot. Dat komt overeen met de factor $1-K$. Kun je in een echte proef alleen de opdracht lezen, dan ontbreekt de laatste waarneming nog. De uitgangsmeting laat zien of de uitvoering inderdaad de richting en grootte van het model volgt.
:::

## Houd de grootheden en afspraken bij de hand

De tabel vat de vergelijkingen samen die je bij de oefenreeksen tegenkomt. Controleer bij het rekenen steeds of twee waarden in dezelfde eenheid staan voor je ze optelt of van elkaar aftrekt. Een grens of uitkomst van een score telt pas als je kunt zeggen welke voorwaarde of afspraak erbij hoort.

| Grootheid | Rekenregel of afspraak | Wat je ermee toetst |
| --- | --- | --- |
| Regelfout | $e_n=r-x_n$ | Ligt de gemeten positie onder, op of boven de doelpositie? |
| Ideale verplaatsing | $\Delta x_n=Ke_n$ en $x_{n+1}=x_n+\Delta x_n$ | Hoe ver en in welke richting corrigeert de wagen in deze stap? |
| Foutfactor | $e_{n+1}=(1-K)e_n$ | Wisselt de fout van teken en wordt de grootte kleiner? |
| Uitdoving in het positiemodel | $0<K<2$ | Verdwijnt een aanwezige afwijking bij gelijke instellingen? |
| Bandbreedte | Bovengrens min ondergrens | Hoe groot is het verschil tussen de gekozen schakelpunten? |
| Volumeverschil | $\Delta V=(Q_\text{in}-Q_\text{uit})\Delta t$ | Hoeveel volume komt erbij in een stap met constante debieten? |
| Gewogen score | Tel per variant de producten van gewicht en score op. | Welke uitvoerbare variant sluit aan bij de gekozen voorkeuren? |

De foutreeks in het model is eenvoudig omdat de actuator iedere gevraagde verplaatsing direct en volledig afrondt. Een echte installatie kan zijn slag of vermogen begrenzen. Bij de thermostaat verwacht je bovendien dat de temperatuur bewust in een band beweegt. Daar beschrijf je de maxima, minima en schakelmomenten. Een betere specificatie gebruikt voor elk werkingsprincipe de grootheden waarin je het werkelijke resultaat kunt volgen.

## Kijk door de ogen van de gebruiker en beheerder

De gebruiker merkt dat de snelheid, temperatuur of hoogte buiten een bruikbaar bereik komt. Voor de onderhoudsmedewerker telt of de sensor bereikbaar is, hoe vaak het regelsysteem schakelt en welke test bij een vervanging nodig is. Het ontwerp brengt zulke vragen samen. Je kunt aan een gebruiker vragen welke overschrijding een taak onderbreekt. Aan een beheerder kun je vragen hoe snel die een fout kan vaststellen. Beiden leveren zo gegevens die bij de afweging passen.

Wanneer een prototype de grens maar net haalt, zoek dan uit welk verschil in meetwaarde of omstandigheden die conclusie kan omkeren. De uitslag van één rij in een tabel kan dan aanleiding zijn voor een gerichte nieuwe proef. De werkvolgorde blijft herkenbaar van eisen en varianten naar model, proef en aanpassing. Door een meetwaarde met een eerder vastgelegde eis te vergelijken kun je een besluit ook aan iemand uitleggen die het systeem niet zelf heeft gebouwd.

## Voorbereiden op de toets

Oefen het onderscheid tussen een eis, een wens en een gekozen oplossing. Geef bij een nieuw voorbeeld aan welke uitgang wordt gemeten en wie de teruggekoppelde waarde gebruikt. Je hoort een temperatuurreeks met twee schakelgrenzen te kunnen doorlopen met behoud van de vorige stand in het tussengebied. Reken een positiestap met teken uit en gebruik de foutfactor om het patroon van volgende stappen te voorspellen. Stel je ten slotte voor welke proef je nodig hebt wanneer een ontwerp aan de grens van wat toelaatbaar is lijkt te zitten.

{{ quiz }}
