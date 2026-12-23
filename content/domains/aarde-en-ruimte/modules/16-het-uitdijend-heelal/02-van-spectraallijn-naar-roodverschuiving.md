## Een patroon herken je aan meer dan één lijn

:::question De lijn die je dacht te herkennen
In het spectrum van een sterrenstelsel staat een heldere streep op een golflengte waar je geen streep verwacht. Hoe zou je onderscheid maken tussen een bekende lijn die verschoven is en een andere lijn die toevallig op die plaats ligt?
:::

In het laboratorium kun je vaststellen op welke golflengten een gas licht uitzendt of absorbeert. Het resultaat is een patroon. In een astronomisch spectrum kan het overeenkomstige patroon op een iets andere plaats liggen. Je zoekt naar meerdere herkenbare lijnen en toetst of ze allemaal met dezelfde factor zijn verplaatst. De temperatuur, samenstelling en dichtheid van het gas beïnvloeden welke lijnen duidelijk zichtbaar zijn. Daarom kan het ene stelsel een rijk spectrum laten zien terwijl bij een ander slechts enkele lijnen bruikbaar zijn.

De golflengte meet je vaak in nanometer, een miljardste meter. Sommige lijnen zie je als lichte pieken, andere als donkere dalen. Voor de verschuiving vergelijk je de centra van overeenkomstige lijnen. In een snee door een opname, loodrecht op de spectraallijnen, kan zo'n centrum uit meerdere pixels worden bepaald. Het spectrograafbeeld moet daarvoor eerst geijkt zijn. Een bekende referentie geeft de omzetting van plaats op de detector naar golflengte. Gebruik bij een nauwkeurige vergelijking consequent golflengten in lucht of in vacuüm.

## Een verhouding met een teken

Noem de golflengte in rust $\lambda_0$ en de ontvangen golflengte $\lambda_\mathrm{obs}$. De roodverschuiving $z$ is de toename gedeeld door de oorspronkelijke golflengte:

$$
z=\frac{\lambda_\mathrm{obs}-\lambda_0}{\lambda_0}.
$$

Zowel de teller als de noemer heeft een lengte-eenheid. Die valt weg als je deelt, zodat $z$ een verhouding zonder eenheid is. Bij $z=0{,}01$ bedraagt de toename 1 procent. Een lijn van 400 nm verschuift dan 4 nm, een lijn van 600 nm verschuift 6 nm. Het gemeenschappelijke zit in de fractie. Als je in deze twee lijnen beide keren 4 nm meet, moet je de identificatie of de ijking herzien.

Een positieve waarde heet roodverschuiving omdat de golflengte groter wordt, in de richting van rood of daar voorbij. Een negatieve waarde heet blauwverschuiving. De termen zijn ook gebruikelijk bij waarnemingen buiten het zichtbare gebied. Een verschuiving kan dus groot en relevant zijn zonder dat het stelsel door een telescoop zichtbaar rood lijkt.

![Twee spectra met overeenkomstige lijnen op 400 en 600 nm en op 440 en 660 nm](/images/aarde-en-ruimte/m16-spectra.svg "Modelvoorbeeld op een lineaire as. Beide golflengten nemen met tien procent toe. De kortste golflengte neemt 40 nm toe, de langste 60 nm.")

:::example Een kleine verschuiving uitrekenen
Gebruik een oefenlijn met rustgolflengte 500,0 nm. Op de geijkte opname ligt haar centrum bij 501,5 nm, met ongeveer 0,1 nm onzekerheid. Het gemeten verschil is 1,5 nm. De rustgolflengte nemen we als bekend aan. Deling door 500,0 nm geeft $z=0{,}0030$. De onzekerheid in $z$ is ongeveer 0,0002 door de onzekerheid van het lijncentrum.

Klopt dit? Een verschil van 1,5 op 500 is drie duizendste. Een tweede lijn met rustgolflengte 600 nm zou daarom rond 601,8 nm moeten liggen, afgezien van de meetonzekerheid. Zo controleer je de orde van grootte met een afzonderlijk lijnpaar.
:::

{{ exercises: 16-004, 16-005, 16-006 }}

## Van kleine verschuiving naar radiale snelheid

Bij een bewegende lichtbron is de ontvangen golflengte anders dan de golflengte in het ruststelsel van de bron. In de eenvoudige benadering voor lage snelheid geldt $v \approx cz$. Hier is $c$ de lichtsnelheid, voor ons ongeveer 300.000 km/s, en $v$ heeft een teken. Bij een negatieve waarde beweegt de bron in de richting van de waarnemer als de verschuiving door beweging wordt verklaard. De benadering geldt wanneer de snelheid klein is ten opzichte van $c$. Voor kleine kosmologische roodverschuivingen volstaat dezelfde omzetting om de afstand-snelheidsrelatie in de buurt te onderzoeken.

Een radiale snelheid is afhankelijk van de gekozen waarnemer. De aarde draait en beweegt rond de zon. Die beweging levert, afhankelijk van de meetrichting en het tijdstip, een extra bijdrage aan de gemeten verschuiving. Bij precieze metingen geef je daarom aan naar welk referentiestelsel je corrigeert. Zo kunnen waarnemingen uit verschillende nachten met elkaar worden vergeleken.

:::example Een radiale snelheid en haar precisie
Neem $z=0{,}0030$ met ongeveer 0,0002 meetonzekerheid. Met de kleine-verschuivingsbenadering vermenigvuldig je 300.000 km/s met 0,0030. Dat geeft ongeveer 900 km/s. De onzekerheid door de meting van de lijn komt in dezelfde benadering overeen met ongeveer 60 km/s. Die schatting betreft alleen de verschuiving. Er kan daarnaast een werkelijke plaatselijke beweging zijn.

Klopt dit? 0,3 procent van de lichtsnelheid is iets minder dan duizend km/s. Een exacte relativistische omzetting voor een gewone dopplerbeweging zou hier minder verschil maken dan de genoemde meetonzekerheid. Voor grote roodverschuivingen verandert de interpretatie ingrijpender.
:::

{{ exercise: 16-007 }}

## Wat roodverschuiving alleen openlaat

Een lijnpatroon geeft je een golflengteverhouding. Het vertelt op zichzelf niet welk fysisch proces die heeft veroorzaakt. Plaatselijke beweging, verschillen in zwaartekrachtspotentiaal en uitdijing kunnen in beginsel allemaal bijdragen. In deze module zoek je vooral naar de systematische bijdrage van uitdijing over veel sterrenstelsels. Van een lokale afwijking in een lijn kun je geen kosmische geschiedenis maken. De volgende stap is een vergelijking tussen stelsels met verschillende, onafhankelijk geschatte afstanden. Daarmee stel je vast of de waargenomen verschuiving gemiddeld verandert met de afstand.
