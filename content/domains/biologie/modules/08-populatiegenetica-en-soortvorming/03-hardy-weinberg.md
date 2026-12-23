## Een neutrale referentie

Hardy bekeek in zijn brief wat een populatie zou doen als de partners voor de onderzochte locus als het ware willekeurig samenkwamen en de genotypen even vruchtbaar waren. De gedachte kun je testen met een begintabel die ver van evenwicht ligt. Stel dat een modelpopulatie voor de helft $AA$ en voor de helft $aa$ is. Er zijn dus bij aanvang geen heterozygoten. Toch komen $A$ en $a$ elk in de helft van de allelkopieën voor.

:::question Een nieuwe verdeling bij dezelfde frequentie?
Stel dat in dit model twee geslachtscellen willekeurig combineren, met telkens 50% kans op $A$. Verwacht je in de nieuwe generatie nog steeds nul heterozygoten? Wat gebeurt er met het aandeel $A$?
:::

Als twee onafhankelijke bijdragen samenvallen, vermenigvuldig je hun kansen. Een $AA$-combinatie vereist tweemaal $A$ en heeft kans $0{,}5^2=0{,}25$. Voor $aa$ geldt hetzelfde. Een heterozygoot kan via twee routes ontstaan. De eerste bijdrage is $A$ en de tweede $a$, of de volgorde is omgekeerd. Elke route heeft kans $0{,}25$. Samen geven ze $0{,}50$. De verdeling over de drie genotypen verandert dus van 50%, 0%, 50% naar een verwachte 25%, 50%, 25%. Het aandeel $A$ blijft $0{,}25+0{,}50/2=0{,}50$. De combinaties veranderen doordat de kopieën opnieuw samenkomen.

## De drie verwachte verhoudingen

Algemeen geef je $A$ frequentie $p$ en $a$ frequentie $q$. In de eenvoudige afleiding zijn die frequenties voor beide ouderlijke bijdragen gelijk en combineren allelen onafhankelijk. De kans op $AA$ is dan $p^2$, die op $Aa$ is $2pq$ en die op $aa$ is $q^2$. De drie kansen tellen op tot één, want $(p+q)^2=1$. Bij honderd nakomelingen vermenigvuldig je elke verwachte frequentie met honderd om een verwacht aantal te krijgen. Verwachte aantallen zijn referentiewaarden en kunnen gebroken getallen zijn. Een veldtelling bestaat uit hele aantallen.

:::example Van een gegeven allelfrequentie naar aantallen
Neem $p=0{,}70$ en dus $q=0{,}30$. Voor $AA$ geeft het model $0{,}70^2=0{,}49$. Voor $aa$ is de uitkomst $0{,}30^2=0{,}09$. De twee routes naar $Aa$ hebben elk kans $0{,}21$, samen $0{,}42$.

Bij 200 jonge dieren zijn de verwachte aantallen 98 $AA$, 84 $Aa$ en 18 $aa$. Tel je de drie groepen op, dan kom je weer op 200 individuen. In de verwachte genotypetabel vind je $2\cdot98+84=280$ kopieën van $A$ op 400 kopieën. De allelfrequentie blijft $0{,}70$, zoals het nulmodel voorspelt.
:::

De verhouding tussen de drie genotypen hangt af van $p$. Bij gelijke allelfrequenties is de heterozygote groep maximaal en verwacht je 50% $Aa$. Als een van beide allelen heel zeldzaam wordt, worden combinaties met twee verschillende allelen ook zeldzaam. Een verhouding van drie dieren met het dominante fenotype op één dier met het recessieve fenotype krijg je met volledige dominantie alleen bij specifieke beginfrequenties. Met $p=0{,}70$ verwacht je volgens het voorbeeld juist 91% dieren met ten minste één $A$.

{{ exercises: 08-007, 08-008, 08-009 }}

Stel de schuif in op 70% en zoek de drie percentages uit het voorbeeld terug. Voorspel nu wat er met elke groep gebeurt als je de frequentie van $A$ verlaagt naar 30%. Controleer je voorspelling in de grafiek.

{{ widget: genotype-frequency }}

Bij 30% wisselen $AA$ en $aa$ van plaats. Het aandeel $Aa$ komt weer uit op 42%. Dat volgt uit de symmetrie van $2pq$ bij het verwisselen van $p$ en $q$. Als je alleen weet dat 42% van de dieren heterozygoot is, kun je in dit model dus nog niet zeggen welk allel het meest voorkomt.

## Welke aannames doen welk werk?

Hardy-Weinberg beschrijft zowel verwachte verhoudingen na willekeurige combinatie als het behouden van die verhoudingen onder idealiserende voorwaarden. Voor de eenmalige berekening gebruik je de gegeven allelfrequenties in de geslachtscellen. Voor behoud over generaties heb je daarnaast nodig dat er geen verandering ontstaat door natuurlijke selectie, mutatie of genenstroom en dat drift verwaarloosbaar is. Ook moeten partners voor de onderzochte locus willekeurig samenkomen. Dat laatste laat ruimte voor partnerkeuze op kenmerken die losstaan van deze locus.

Een grote populatie helpt om de toevallige schommelingen door het doorgeven van kopieën klein te maken. Willekeurige partnerkeuze gaat over de kansstructuur van de combinaties. Ze staat los van de vraag of elke waargenomen groep precies op de verwachting uitkomt. In het begin van de les zag je bovendien dat genotypen hun verwachte verhouding kunnen bereiken terwijl de allelfrequenties gelijk blijven. Een waarneming op één moment zegt daarom weinig over het geheel aan processen tussen generaties.

## Een waarneming naast het model

Veronderstel dat een fictieve steekproef van 100 volwassen slakken 40 $AA$, 20 $Aa$ en 40 $aa$ bevat. Door $2\cdot40+20$ te tellen vind je 100 kopieën van $A$ op 200. Bij $p=0{,}50$ voorspelt het model 25, 50 en 25 individuen. Je ziet een tekort van 30 heterozygoten ten opzichte van de verwachting. Eerst beschrijf je dat verschil. Om een verklaring te kiezen heb je meer gegevens nodig.

Een mogelijkheid is dat veel paringen plaatsvinden tussen vergelijkbare dieren. Een andere is dat uit twee plekken met verschillende allelfrequenties één tabel is gemaakt. Een derde mogelijkheid is dat heterozygoten minder vaak in de onderzochte volwassen klasse terechtkomen. Een meetfout kan sommige heterozygoten als homozygoot laten verschijnen. De tabel toont het patroon dat deze verklaringen moeten kunnen opleveren. Afzonderlijke tabellen per plek of een vergelijking tussen jonge en volwassen dieren zou de opties helpen onderscheiden.

Kleine afwijkingen verdienen bijzondere aandacht omdat getelde aantallen altijd kunnen schommelen. Eén dier meer of minder zegt mogelijk weinig als je steekproef maar tien dieren omvat. Voor een formele beoordeling heb je ook een statistische vergelijking nodig die past bij de aantallen. De voorbeelden vragen je eerst het verwachte patroon uit te rekenen en vervolgens te bepalen welk bewijs nodig is voor een oorzakelijke uitleg.

{{ exercises: 08-010, 08-011, 08-012 }}
