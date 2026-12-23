## Materiaal verplaatsen zonder gewicht toe te voegen

Leg je een lat plat tussen twee steunpunten, dan buigt ze makkelijk door als je in het midden duwt. Draai je dezelfde lat op haar smalle kant, dan wordt ze veel stijver in de richting waarin je duwt. Massa, lengte en materiaal zijn gelijk gebleven. Veranderd is waar het materiaal ten opzichte van de hoogte van de balk ligt. Dat maakt het experiment geschikt om vorm en materiaal afzonderlijk te onderzoeken.

:::question Een lat op haar kant
Je vergelijkt twee standen van dezelfde lat. Welke vezels aan het oppervlak worden langer als je in het midden omlaag drukt? Kun je uitleggen waarom een verschuiving van materiaal van het midden naar de uiterste kanten veel verschil maakt?
:::

Voor een balk op twee scharnierende steunpunten met een neerwaartse puntlast in het midden buigt het middendeel door. In het gebruikelijke model is het bovenste deel van de dwarsdoorsnede daar korter geworden, het onderste langer. Ertussen ligt een lijn in de doorsnede waar de lengte in dit model gelijk blijft, de **neutrale lijn**. Bij een homogene rechthoekige balk zonder extra axiale kracht ligt zij halverwege de hoogte.

![Rechthoekige balk op twee steunen, met druk boven, trek onder en de neutrale lijn in het midden](/images/technologie-en-informatica/m02-buiging.svg "Bij een middenlast op twee eenvoudige opleggingen ontstaat boven in de balk druk en onder trek. De vervorming is voor de leesbaarheid sterk uitvergroot.")

Bij een ingeklemde plank die je aan de vrije punt omlaag trekt is het buigteken nabij de muur omgekeerd. De bovenkant komt daar op trek en de onderkant op druk. Bepaal de trekzijde dus uit de kromming en de aansluitingen van het geval. Dat is bijvoorbeeld belangrijk bij gewapend beton: de plaats van de trekzone is nodig om te begrijpen wat de wapening doet.

## Het buigend moment vertelt waar je kijkt

Een kracht die op afstand van een doorsnede aangrijpt kan de balk daar doen buigen. Snijd je bij een uitkragende plank een stukje denkbeeldig weg en bestudeer je het losse uiteinde, dan moet het weggedachte stuk een dwarskracht en een moment via de snede overdragen. Zonder dat moment zou het deel rond de snede draaien door de belasting aan het uiteinde. De grootte $M$ van dat buigend moment is bij één puntlast de kracht maal haar loodrechte afstand tot de snede.

:::example Kracht aan het uiteinde van een console
Een horizontale balk steekt 0,50 m uit een wand. Aan het uiteinde hangt een vaste last met een gewicht van 80 N. Je verwaarloost het eigengewicht van de balk en zoekt het buigend moment vlak bij de aansluiting. Het valt in dit model samen met de grootte van het moment van de last om die snede. Dat geeft $M=80\ \text{N}\cdot 0{,}50\ \text{m}=40\ \text{N}\,\text{m}$.

Halverwege is de afstand tot de last 0,25 m en is het moment 20 N m. Zo controleer je de richting van de uitkomst: hoe verder van de last richting inklemming, hoe meer moment het materiaal en de aansluiting moeten overdragen. In de wand moeten de ankers met genoeg onderlinge afstand en voldoende draagvermogen dit effect opvangen.
:::

{{ exercises: 02-016, 02-017 }}

## Buigstijfheid en de doorsnede

Een balk kan sterker terugduwen tegen kromming wanneer het materiaal langs de randen van de doorsnede ver van de neutrale lijn ligt. Bij dezelfde kromming veranderen de lengten van die buitenste vezels het meest. Ze gaan daardoor meer trek en druk dragen. Die krachten werken ook op grotere onderlinge afstand, zodat ze samen een groter buigend moment kunnen leveren. Een eenvoudige manier om die twee effecten te beschrijven is het **oppervlaktetraagheidsmoment** $I$. Het telt bijdragen van de oppervlakte mee die zwaarder wegen naarmate ze verder van de neutrale lijn liggen, met het kwadraat van de afstand als gewicht.

Voor een rechthoekige doorsnede is $I=bh^3/12$ rond de horizontale as halverwege de hoogte, met breedte $b$ en hoogte $h$. De eenheid kan dus $\text{mm}^4$ zijn. De buigstijfheid van een homogene balk is $EI$. Bij verder gelijke omstandigheden, zoals hetzelfde materiaal, dezelfde last en dezelfde overspanning, zal de balk met het grotere $I$ in het lineaire model minder doorbuigen.

:::example Eén proeflat, twee standen
Een rechthoekige lat heeft een doorsnede van 10 mm bij 30 mm. Plat is ze 30 mm breed en 10 mm hoog. Dan geeft de formule $I=30\cdot10^3/12=2\,500\ \text{mm}^4$. Op de kant is ze 10 mm breed en 30 mm hoog, met $I=10\cdot30^3/12=22\,500\ \text{mm}^4$.

De verhouding is negen. Voor twee stabiele opstellingen in hetzelfde lineaire balkmodel is de doorbuiging op de kant dus een negende van de doorbuiging in de platte stand. De massa blijft gelijk. De uitkomst past bij de proef met de vingers: materiaal op grotere hoogte boven en onder de neutrale lijn draagt sterker bij. In een proef moet de slanke lat op haar kant ook zijdelings op haar plek blijven.
:::

{{ exercises: 02-018, 02-019 }}

## Hoeveel zakt het midden?

Ontwerpers gebruiken een doorbuigingsberekening wanneer een oplegging of een onderdeel maar weinig mag meebewegen. Voor een rechte balk met overal dezelfde buigstijfheid, twee eenvoudige opleggingen en één kleine, centrale puntlast geeft het lineair-elastische balkmodel

$$
\delta=\frac{FL^3}{48EI}.
$$

Hier is $\delta$ de positieve grootte van de doorbuiging onder de last en $L$ de afstand tussen de twee steunpunten. Dit model verwaarloost vervorming door afschuiving en gaat uit van kleine vervormingen. De factor 48 hoort bij de gekozen wijze van ondersteunen en belasten. Met dezelfde materialen en een inklemming of meerdere lasten krijg je een andere relatie tussen kracht en beweging.

:::example Dezelfde ligger op grotere afstand tussen de steunen
Een schaalbalk zakt in het midden 0,5 mm bij een gegeven last en een overspanning van 200 mm. Een proef met verder gelijke omstandigheden wordt uitgevoerd bij 400 mm tussen dezelfde soorten steunpunten. De formule geeft een verhouding van $(400/200)^3=8$, dus naar verwachting 4 mm doorbuiging.

De stijging is sterker dan de verandering van de lengte. Daarom krijgt verplaatsing van een tussensteun veel aandacht tijdens ontwerp. Elke vergelijking met de nameting houdt de aangenomen belastingsvorm en de verhouding tussen doorbuiging en overspanning in gedachten.
:::

{{ exercises: 02-020, 02-021 }}

## Holle profielen, ribben en vakwerk

Een holle ligger of I-profiel benut materiaalscheiding. Bij een I-profiel zitten de brede flenzen ver boven en onder de neutrale lijn. Het lijf, de relatief dunne verticale plaat, houdt de flenzen op afstand en draagt een belangrijk deel van de dwarskracht. Een vakwerkligger doet iets verwants op een grotere schaal. Als lasten bij de knopen worden aangebracht en de knopen bij benadering vrij kunnen draaien, dragen de staven in het model vooral druk of trek langs hun eigen as.

Het weglaten van materiaal vlak bij de neutrale lijn van een balk kan massa besparen. Hoe ver je kunt gaan wordt begrensd door andere eisen. Een dun flensdeel kan plaatselijk knikken en een verbinding tussen onderdelen kan onvoldoende stijf zijn. Een hol profiel kan voldoende buigstijfheid hebben en toch lastig van buitenaf te inspecteren zijn. Die gevolgen bepalen samen met de berekende doorbuiging welke doorsnede je werkelijk kunt gebruiken.
