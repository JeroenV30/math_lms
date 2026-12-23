## Wat meet je in een trekproef?

Een proefstrip zit tussen twee klemmen. Je zet een stijgende trekkracht op de strip en meet hoe ver twee merkpunten uit elkaar gaan. De oorspronkelijke afstand tussen die punten heet de meetlengte $L_0$. Tijdens de proef volg je twee sporen tegelijk. Je krachtmeter vertelt je hoeveel kracht de proefmachine doorgeeft. Je lengtemeter vertelt je hoe het middendeel van het proefstuk daarop reageert. De machine registreert ook de verplaatsing van de klemmen, maar die kan groter zijn dan de verlenging van het middendeel wanneer ook de machine of de grip vervormt.

:::question Welke strip rekt meer?
Een strip van 200 mm en een van 400 mm worden elk 1 mm langer. De meetpunten omvatten steeds de hele opgegeven lengte. Welke wijziging is relatief het grootst? Zou je antwoord hetzelfde zijn wanneer beide strips uit hetzelfde materiaal komen?
:::

Om een lengteverandering tussen proefstukken te vergelijken, deel je de verlenging $\Delta L$ door de oorspronkelijke meetlengte. Dat is de **rek** $\varepsilon=\Delta L/L_0$. De eenheid valt bij de deling weg zolang je beide lengtes in dezelfde eenheid uitdrukt. Schrijf je $\varepsilon=0{,}005$ als percentage, dan krijg je $0{,}5\%$. Verlenging en rek beantwoorden elk een andere vraag. Voor een montage met een vrije ruimte van 1 mm telt de absolute beweging. Voor vergelijking van materiaalgedrag telt het deel van de oorspronkelijke lengte dat erbij komt.

:::example Het middendeel van een proefstrip
De meetpunten staan eerst 250 mm uit elkaar. Bij belasting meet je 250,5 mm. Je trekt de beginwaarde af en vindt $\Delta L=0{,}5\ \text{mm}$. De relatieve verandering is $0{,}5\ \text{mm}/250\ \text{mm}=0{,}002$, dus $0{,}2\%$.

Reken ter controle terug naar lengte. Twee duizendsten van 250 mm is 0,5 mm, precies de afgelezen verandering. Zou een gelijkmatig vervormende zone tweemaal zo lang zijn bij dezelfde rek, dan levert die samen 1 mm verlenging op. Zo kun je een lokaal gemeten rek gebruiken om een totale verplaatsing te schatten zodra de rek bekend is over de hele lengte.
:::

{{ exercise: 02-010 }}

## Het elastische gebied en de elasticiteitsmodulus

Zet je de gemeten normaalspanning verticaal uit tegen de rek horizontaal, dan krijg je een spanning-rekdiagram. In het begin van de proef volgt de grafiek voor veel materialen ongeveer een rechte lijn. De helling van die lijn is de **elasticiteitsmodulus** $E$. Daar geldt $\sigma=E\varepsilon$. Een steile lijn betekent dat er veel extra spanning nodig is voor een kleine extra rek. Een grote $E$ wijst in deze proef dus op een stijf materiaal. Omdat rek dimensieloos is, heeft $E$ dezelfde eenheid als spanning. Voor stijve constructiematerialen wordt de modulus vaak in GPa gegeven.

![Schematische spanning-rekcurve met een rechte beginhelling en een ontlastingslijn](/images/technologie-en-informatica/m02-spanning-rek.svg "De helling in het eerste, rechte stuk geeft de elasticiteitsmodulus. De gestreepte lijn toont een voorbeeld van ontlasten na plastische vervorming.")

De formule geeft je een nauwkeurig antwoord binnen een belaste zone die in goede benadering lineair elastisch is. Elastisch betekent dat de vervorming verdwijnt als je de proef helemaal ontlast. Lineair voegt daaraan toe dat de rek evenredig is met de spanning. Er bestaan ook materialen die sterk terugveren en toch een kromme lijn geven. Een rubberband kan bijvoorbeeld meer en minder makkelijk meegeven naarmate hij verder is uitgerekt. Voor zulke materialen moet je een uitgebreider verband meten.

:::example Van kracht naar millimeters verplaatsing
Een stalen staaf van 2 000 mm lang heeft een constante doorsnede van 100 vierkante millimeter. Ze draagt in het model een centrale trekkracht van 10 000 N en blijft lineair elastisch. Neem $E=200\ \text{GPa}=200\,000\ \text{MPa}$. De spanning is dan $10\,000\ \text{N}/100\ \text{mm}^2=100\ \text{MPa}$. Delen door $E$ geeft $\varepsilon=0{,}0005$, dus $\Delta L=0{,}0005\cdot2\,000\ \text{mm}=1\ \text{mm}$.

Een kleine fractie van een lengte van enkele meters leidt hier tot een beweging die je met een geschikte meter goed kunt zien. Controleer ook de richting van het ontwerpgevolg. Een langere staaf met dezelfde doorsnede, hetzelfde materiaal en dezelfde kracht rekt evenveel per millimeter en wordt daardoor in totaal meer verlengd.
:::

{{ exercises: 02-011, 02-012 }}

## Van blijvende rek tot breuk

Verhoog je de belasting ver genoeg, dan bereiken veel metalen een gebied waarin een deel van de vervorming blijvend wordt. Je haalt bij zo'n proef de kracht weer weg en ziet dat de meetpunten verder uit elkaar staan dan eerst. Dit gedrag heet **plastische vervorming**. Het begin ervan heet vloeien. Waar de overgang geleidelijk verloopt, spreken proefnormen een meetbare grens af, bijvoorbeeld de spanning die bij ontlasten 0,2 procent blijvende rek oplevert. Aan een enkele scherpe knik in een getekende curve kun je zo'n grens dus alleen aflezen wanneer de proefdefinitie die interpretatie toelaat.

Na vloeien kan de spanning die in de nominale grafiek staat nog toenemen. In een voldoende vervormbaar metaal kan het proefstuk daarna plaatselijk dunner worden. Die insnoering gaat dikwijls vooraf aan breuk. De nominale spanning is gedurende de hele proef gebaseerd op de oorspronkelijke doorsnede. De plaatselijke spanning in de dunner wordende zone kan toenemen terwijl de gemeten totale kracht daalt. Een nominale grafiek blijft bruikbaar als beschrijving van de proef, zolang je de definitie bewaart bij je interpretatie.

Een bros materiaal kan bij een kleine vervorming scheuren. Een taai materiaal kan meer energie per volume opnemen voordat het breekt. De oppervlakte onder een nominale spanning-rekcurve tot aan breuk geeft daarvoor onder passende proefcondities een maat. Elasticiteitsmodulus, grens voor blijvende vervorming en de energie tot breuk beschrijven zo drie verschillende aspecten van materiaalgedrag.

{{ exercise: 02-013 }}

## Materiaalstijfheid en stijfheid van het onderdeel

De modulus hoort bij het materiaal onder de gespecificeerde omstandigheden. De **axiale stijfheid** van een staaf vertelt hoeveel meer trekkracht je nodig hebt voor een extra millimeter verlenging. Voor een rechte uniforme, lineair elastische staaf is die $k=EA/L_0$. Een grotere doorsnede geeft meer materiaal om de belasting te delen. Een langere staaf geeft de vervorming over meer lengte ruimte om op te tellen. Daarom kun je ook met één materiaal staven bouwen die verschillend stijf zijn.

:::example Een kortere trekverbinding
Een trekelement heeft bij een krachttoename van 600 N een verplaatsingstoename van 0,6 mm. Veronderstel lineair gedrag en dat de hele verplaatsing in het element zit. Dan is $k=600\ \text{N}/0{,}6\ \text{mm}=1\,000\ \text{N}/\text{mm}$. Maak je een nieuw element van de halve lengte, met gelijke doorsnede en hetzelfde materiaal, dan verdubbelt $k$ naar $2\,000\ \text{N}/\text{mm}$. Bij dezelfde 600 N zou je 0,3 mm extra verlenging meten.

Welke uitvoering aanspreekt, hangt ook van de beschikbare afstand tussen de bevestigingen af. Als die vastligt, kun je in het model dezelfde stijfheidswinst halen met een dubbele doorsnede. Vergelijk bij een proef de uitkomst met de gemeten beweging van de klemmen: rek in andere onderdelen zou de gemeten winst verkleinen.
:::

{{ exercises: 02-014, 02-015 }}
