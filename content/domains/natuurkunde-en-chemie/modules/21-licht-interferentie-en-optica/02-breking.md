## Een grensvlak en zijn normaal

Kijk schuin naar een rietje dat deels onder water staat. Het ondergedompelde deel lijkt bij het wateroppervlak versprongen. Je oog ontvangt licht dat vanuit het rietje door het wateroppervlak naar de lucht is gegaan. Als je zijn laatste richting vanuit de lucht als een rechte lijn terugtekent, lokaliseer je het onderwaterdeel hoger dan zijn werkelijke positie. Dit is een concreet probleem van richting en waargenomen plaats.

:::question Welke hoek hoort bij het licht?
Je schetst een horizontaal wateroppervlak en een invallende straal die bijna langs het oppervlak loopt. Is de invalshoek in de wet van Snellius dan klein of groot? Teken ook wat er gebeurt met deze hoek als je de straal naar recht boven het oppervlak draait.
:::

Teken door het invalspunt de **normaal**, de lijn loodrecht op het oppervlak. De invalshoek $\theta_1$ is de hoek tussen de invallende straal en de normaal aan de invallende kant. De brekingshoek $\theta_2$ meet je ook vanaf de normaal, nu aan de andere kant. Bij terugkaatsing blijft de lichtstraal in het oorspronkelijke medium. De hoek met de normaal is even groot als de invalshoek. De geometrie van een spiegelbeeld volgt daaruit. Terugverlengde gereflecteerde stralen lijken bij een vlakke spiegel uit een punt achter de spiegel te komen.

![Een invallende straal splitst aan een wateroppervlak in een teruggekaatste en een gebroken straal, met hoeken gemeten vanaf de normaal.](/images/natuurkunde-en-chemie/m21-breking.svg "Inval, reflectie en breking aan een vlak oppervlak. De hoek in het water is kleiner dan de invalshoek vanuit de lucht.")

De brekingsindex $n$ vergelijkt de voortplantingssnelheid $v$ van de fase van het licht in een medium met de snelheid $c$ in vacuüm. Voor berekeningen gebruiken we $c \approx 3{,}00\cdot 10^8\ \text{m/s}$. De index volgt uit $n=c/v$ en heeft dus geen eenheid. Voor lucht gebruiken we hier $n\approx 1{,}00$. Water heeft voor zichtbaar licht een index van ongeveer $1{,}33$. Voor een glas moet je de index opzoeken of meten. Glazen verschillen in samenstelling en de index hangt ook af van de golflengte.

{{ exercises: 21-001, 21-002 }}

## Waarom een straal van richting verandert

Denk aan twee opeenvolgende fronten van een vlakke golf. Elk front verbindt posities met dezelfde fase. Bij schuine inval bereikt het ene uiteinde van een front het grensvlak eerder dan het andere. De voortplanting gaat vanaf dat moment bij het eerste uiteinde in het nieuwe medium verder. Als de snelheid daar lager is, legt het eerste uiteinde in dezelfde tijd minder afstand af. De oriëntatie van het front draait. De gebroken straal staat in een homogeen, isotroop medium loodrecht op het front en draait mee.

De golftoppen snijden het grensvlak op plekken die in beide media overeenkomen. Voor een stationair vlak grensvlak en één frequentie blijft die frequentie behouden. De golflengte verandert wel, want $v=\lambda f$. Als de snelheid daalt, worden de fronten dichter op elkaar gepakt. De afstand tussen opeenvolgende snijpunten langs het grensvlak blijft gelijk. Uit de driehoek bij één front is die afstand $\lambda_1/\sin\theta_1$ aan de invallende kant en $\lambda_2/\sin\theta_2$ aan de andere kant. Gelijkstellen en $\lambda=v/f$ gebruiken geeft de **wet van Snellius**.

$$
n_1\sin\theta_1=n_2\sin\theta_2
$$

Als $n_2$ groter is dan $n_1$, is $\sin\theta_2$ kleiner. Voor hoeken tussen $0^\circ$ en $90^\circ$ hoort daar een kleinere hoek bij. Een loodrecht invallende straal houdt zijn richting, ook als zijn golflengte verandert. De wet van Snellius geeft richtingen. Om te berekenen welk deel van de intensiteit wordt doorgelaten en welk deel reflecteert, heb je aanvullende informatie nodig, zoals polarisatie.

:::example Van lucht naar water
Neem een straal uit lucht die onder een invalshoek van $40{,}0^\circ$ op water valt. Gebruik $n_1=1{,}00$ en $n_2=1{,}33$. De sinus van de brekingshoek is

$$
\sin\theta_2=\frac{1{,}00}{1{,}33}\sin 40{,}0^\circ.
$$

Dat geeft $\sin\theta_2\approx 0{,}4833$. De inverse sinus in graden geeft $\theta_2\approx 28{,}9^\circ$. De index is dimensieloos, dus de waarde voor de sinus heeft ook geen eenheid. De brekingshoek ligt dichter bij de normaal, zoals verwacht voor licht dat een medium met een hogere index binnengaat.
:::

Schrijf bij een meetreeks elke gebruikte hoek eenduidig op. Als de hoekschijf een hoek vanaf het grensvlak toont, moet je die met $90^\circ$ aanvullen. Een waarde die een rekenmachine in radialen geeft kun je omzetten naar graden, maar je kunt de machine ook op graden instellen voordat je de sinus neemt. Controleer met een makkelijke referentie: $\sin 30^\circ=0{,}5$.

{{ exercises: 21-003, 21-004 }}

## Totale interne reflectie

Beschouw nu de omgekeerde overgang, van water naar lucht. Bij een schuine inval is de brekingshoek groter dan de invalshoek. Bij het verhogen van de invalshoek bereik je een grens waarbij de berekende straal langs het oppervlak loopt, met $\theta_2=90^\circ$. De bijbehorende invalshoek heet de **grenshoek** $\theta_c$.

$$
\sin\theta_c=\frac{n_2}{n_1}
\qquad (n_1>n_2)
$$

Bij grotere invalshoeken zou de sinus van de brekingshoek boven de één moeten liggen. Een voortplantende gebroken straal in het tweede medium ontbreekt dan. In het ideale geval van transparante media wordt het licht volledig gereflecteerd. Het golfmodel kent nog wel een snel afnemend veld vlak buiten het grensvlak. Die bijzonderheid wordt relevant als een derde materiaal dicht bij het oppervlak wordt gebracht. In een gewone stralentekening laat je dit veld weg.

:::example Een grenshoek bepalen
Licht bereikt een glas-luchtgrens van binnen het glas. Neem $n_\text{glas}=1{,}50$ en $n_\text{lucht}=1{,}00$. Op de grens geldt

$$
\sin\theta_c=\frac{1{,}00}{1{,}50}\approx 0{,}6667.
$$

Daaruit volgt $\theta_c\approx 41{,}8^\circ$. Een straal die vanuit het glas onder $45{,}0^\circ$ ten opzichte van de normaal invalt, ondergaat in dit model totale interne reflectie. Dezelfde straal onder $35{,}0^\circ$ kan wel een voortplantende bijdrage in de lucht geven. De richting van de overgang is essentieel: reken je van lucht naar glas, dan zou de uitdrukking voor de grenshoek een sinuswaarde groter dan één geven.
:::

Ook in een glasvezel is de richting van de overgang bepalend. De kern heeft een iets hogere index dan de mantel. In een eenvoudig stralenbeeld kunnen lichtstralen die onder geschikte hoeken in de kern lopen herhaaldelijk aan die overgang gereflecteerd worden. De invalshoek daar wordt gemeten tegen de lokale normaal aan de zijkant van de kern. Die hoek is dus iets anders dan de hoek waaronder het licht de voorkant van de vezel binnenkomt.

{{ exercises: 21-005, 21-006 }}

## Een index uit een meetreeks

Stel dat je verschillende invalshoeken in lucht kiest en voor elke invalshoek de brekingshoek in een transparant blok meet. Je kunt voor iedere combinatie de verhouding van de sinussen uitrekenen. Met een grafiek van $\sin\theta_1$ verticaal tegen $\sin\theta_2$ horizontaal kun je nagaan of de punten redelijk op een rechte door de oorsprong vallen. De helling is dan $n_2/n_1$. Met de assen omgewisseld krijg je het omgekeerde. Het aanbrengen van grootheden en eenheden bij de assen is dus ook bij een dimensieloze grafiek zinvol.

:::example Een opgegeven index toetsen
Een transparant blok heeft een specificatie $n=1{,}50$. Voor een vaste invalshoek in lucht van $45{,}0^\circ$ vind je een brekingshoek van $(28{,}4\pm0{,}5)^\circ$. Het model voorspelt met $\sin\theta_2=\sin 45{,}0^\circ/1{,}50$ een hoek van ongeveer $28{,}1^\circ$.

Het gemeten interval loopt van $27{,}9^\circ$ tot $28{,}9^\circ$. De voorspelling ligt binnen dat interval en is dus verenigbaar met deze meting. Daarmee is nog geen precieze waarde voor de index vastgesteld. Een kleine fout in de invalshoek of bij het vastleggen van de normaal kan meer hoeken op vergelijkbare wijze verschuiven. Door meerdere hoeken te kiezen en de ligging van de normaal onafhankelijk te controleren kun je afleesruis en een gemeenschappelijke uitlijnfout beter onderscheiden.
:::

In de les over lenzen gebruik je dit idee bij twee gebogen oppervlakken. Je tekent dan op elke trefplek een andere lokale normaal. In het dunne-lensmodel worden de effecten van die twee overgangen vervangen door één richtingsverandering. Die vereenvoudiging maakt een precieze vraag mogelijk: waar komt het beeld te liggen wanneer je het voorwerp verplaatst?
