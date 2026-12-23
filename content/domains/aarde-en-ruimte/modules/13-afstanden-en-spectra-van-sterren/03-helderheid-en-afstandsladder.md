## Hoeveel licht per vierkante meter?

Een telescoop geeft geen rechtstreekse uitlezing van het vermogen van een ster. Zijn detector ontvangt een deel van het licht dat door een opening valt. Na kalibratie druk je die meting uit als een **flux**: het ontvangen vermogen per oppervlakte, in watt per vierkante meter. Een ster met een uitgestraald vermogen of **lichtkracht** $L$ verliest dat vermogen in het model gelijkmatig in alle richtingen. Denk aan een denkbeeldige bol rond de ster. Elke seconde passeert door de hele bol dezelfde hoeveelheid energie, zolang daar tussenin niets wordt geabsorbeerd. Hoe groter de bol, hoe kleiner het aandeel van een vaste vierkante meter op die bol.

:::question De ontvanger verhuist
Een fotometer meet een stabiele ster vanuit twee posities. Op de tweede positie staat de fotometer drie keer zo ver weg. Over hoeveel keer zoveel oppervlakte is het licht dan verdeeld? Hoeveel flux zou je op de tweede positie verwachten?
:::

Het oppervlak van een bol met straal $d$ is $4\pi d^2$. Delen geeft:

$$
F=\frac{L}{4\pi d^2}
$$

Met $d$ in meter en $L$ in watt vind je $F$ in watt per vierkante meter. Bij een vergelijking in verhoudingen kun je afstanden gewoon in parsec laten staan, zolang je aan weerszijden van de breuk dezelfde eenheid gebruikt. Hetzelfde geldt voor fluxen in dezelfde meetband.

:::example Van fluxverhouding naar afstandsverhouding
Een telescoop meet dat ster A zestien keer zoveel flux levert als ster B, met een meetfout die in dit voorbeeld klein is tegenover het verschil. Stel dat onafhankelijk onderzoek gelijke lichtkrachten in dezelfde meetband aanwijst. Stel ook dat stof beide sterren in die band verwaarloosbaar verzwakt.

De fluxverhouding is gelijk aan het kwadraat van de omgekeerde afstandsverhouding. Daaruit volgt $d_B/d_A=\sqrt{16}=4$. Als A volgens haar parallax op 25 pc ligt, ligt B in dit model op 100 pc. Klopt dit? Op vier keer zo grote afstand is de oppervlakte zestien keer zo groot. De schatting blijft afhankelijk van het aangenomen gelijke vermogen. Als B intrinsiek helderder blijkt, moet zij verder weg zijn om toch zo weinig flux te leveren.
:::

{{ exercises: 13-008, 13-009 }}

## Een nulstand op tien parsec

Op de magnitudeschaal krijgen sterren met een grotere gemeten flux een kleiner getal. Vijf magnitudestappen staan voor een fluxverhouding van precies 100 in dezelfde meetband. Eén stap komt daardoor overeen met een factor van ongeveer 2,512, want die factor tot de vijfde macht is 100. Het nulpunt is een kalibratiekeuze. Heel heldere objecten kunnen negatieve schijnbare magnitudes hebben.

De **schijnbare magnitude** $m$ geeft aan hoe helder een object vanuit onze waarnemingsplaats lijkt. De **absolute magnitude** $M$ is de schijnbare magnitude die de ster zonder uitdoving zou hebben op 10 pc. Denk dus bij $M$ aan een denkbeeldige gestandaardiseerde meting, in dezelfde meetband. Je kunt zichtbaar licht in meerdere banden meten, en een bepaalde ster hoeft daarin niet dezelfde magnitude te hebben. Een zichtbare absolute magnitude geeft de lichtkracht in die band weer op een logaritmische schaal. Voor het totale stralingsvermogen over alle golflengten zijn ook de andere banden van belang.

:::example De schaal omdraaien
Een ster met $M=2$ heeft gemeten $m=7$. Stel dat stof er nauwelijks invloed op heeft en dat de kalibratiefout klein is. Het verschil is vijf magnitudes. Er komt dus honderd keer minder flux aan dan de ster op 10 pc zou leveren.

De afstand is daardoor tien keer zo groot als 10 pc: $d=100$ pc. Klopt dit? In het model neemt de flux op tien keer zo grote afstand met een factor honderd af. Als er wel stof zit, komt een deel van het gemeten verschil door verzwakking onderweg. Dan is de uit deze simpele berekening afgeleide afstand te groot.
:::

{{ exercises: 13-010, 13-011 }}

## Van meetband naar afstandsmodulus

De **afstandsmodulus** vertaalt het magnitudeverschil in afstand. De factor 5 volgt uit de fluxwet en uit de afspraak dat vijf magnitudes overeenkomen met een factor 100 in flux. Op 100 pc is de afstand tien keer groter dan op 10 pc en komen er precies vijf magnitudes bij. Nog een factor tien afstand levert nog eens vijf magnitudes op. De logaritme telt hoeveel factoren tien de afstand groter of kleiner is dan de standaardafstand. Uitdoving door stof voegt een extra bijdrage $A$ toe in dezelfde meetband:

$$
m-M=5\log_{10}(d_{\mathrm{pc}}/10)+A
$$

Als $m-M$ precies nul is, ligt de ster zonder uitdoving op 10 pc. Met positieve uitdoving kan een ster op minder dan 10 pc toch een gemeten $m$ gelijk aan $M$ hebben. Houd die mogelijkheid in gedachten bij rood gekleurde sterren. Rode kleuren kunnen intrinsiek zijn, maar stof neemt kortgolvig licht doorgaans sterker uit de directe bundel dan langgolvig licht. Een afstand uit één meetband is daarom gebaat bij een afzonderlijke schatting van de stofbijdrage.

{{ exercises: 13-012, 13-013 }}

## Ankeren en doormeten

Met parallax bepaal je de afstand van een verzameling relatief nabije sterren. Combineer die afstanden met de fluxen om hun lichtkrachten te ijken. Daarna zoek je naar een herkenbare eigenschap waarmee je op grotere afstand de lichtkracht kunt schatten, zoals de pulsatieperiode van klassieke cepheïden. Lange perioden wijzen bij dit type variabele ster gemiddeld op een grotere lichtkracht. De relatie hangt af van onder meer de meetband en de onderzochte populatie. Een enkele helderheidsopname is onvoldoende om de periode of de gemiddelde flux van een veranderlijke ster betrouwbaar vast te leggen.

De term **afstandsladder** beschrijft deze volgorde van ijken en toepassen. De onderste trede geeft een lengte uit meetkunde. Een volgende trede gebruikt die lengte om een verband met lichtkracht te kalibreren, waarna een verre bron met dezelfde herkenbare eigenschappen een afstandsschatting krijgt. Als de gekozen kalibratiesterren allemaal met eenzelfde systematische afwijking in parallax zijn gemeten, schuiven de geschatte lichtkrachten gezamenlijk mee. Met tientallen verre sterren kun je toevallige verschillen uitmiddelen, maar die gedeelde afwijking blijft. Het helpt om treden te laten overlappen en de uitkomsten van twee afstandsmethoden voor dezelfde sterren te vergelijken.

{{ exercises: 13-014, 13-015 }}
