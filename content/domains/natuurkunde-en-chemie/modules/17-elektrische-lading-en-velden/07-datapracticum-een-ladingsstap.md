## Onderzoeksvraag en model

Kun je uit enkele stilstaande toestanden van één oliedruppel afleiden dat haar lading in regelmatige stappen verandert? Je onderzoekt hier gesimuleerde gegevens die zijn geïnspireerd op de oliedruppelmethode. De tabel stelt een vereenvoudigde situatie voor. In plaats van stijg- en daalsnelheden te verwerken, werk je met een druppel die in vier toestanden gemiddeld op dezelfde hoogte blijft. Elke toestand heeft een bekende veldsterkte en de druppel heeft in alle vier dezelfde geschatte effectieve gewichtskracht.

In het model wijst het veld omlaag en is de druppellading negatief. De elektrische kracht werkt dan omhoog. Het effectieve gewicht $W$ is de zwaartekracht verminderd met de opwaartse kracht van de lucht. Bij gemiddelde stilstand nemen we aan dat de luchtweerstand gemiddeld verwaarloosbaar is. Dan geldt in grootte $|q|E=W$. Hiermee kun je $|q|=W/E$ vinden. De gegevens zijn voldoende voor die afleiding als het veld op de meetplaats bekend is en de toestand van de druppel tijdens elke aflezing stabiel blijft.

## De gegevens omrekenen

De gesimuleerde schatting voor het effectieve gewicht is $W=(4{,}8\pm0{,}2)\ \text{fN}$, waarbij $1\ \text{fN}=10^{-15}\ \text{N}$. De onzekerheid geldt voor alle rijen tegelijk. De richting van het veld is in alle rijen dezelfde. We nemen de onzekerheden op als eenvoudige grenzen waarbinnen de betrokken waarden mogen liggen.

| Toestand | Veldsterkte $E$ (kV/m) |
| --- | ---: |
| A | $30{,}0\pm0{,}6$ |
| B | $15{,}0\pm0{,}3$ |
| C | $10{,}0\pm0{,}2$ |
| D | $7{,}50\pm0{,}15$ |

Voor de uitkomsten is de attocoulomb handig. Er geldt $1\ \text{aC}=10^{-18}\ \text{C}$. Met $W$ in femtonewton en $E$ in kilovolt per meter kun je de getallen rechtstreeks delen om de uitkomst in attocoulomb te krijgen. De factor door eenheden is $10^{-15}/10^3=10^{-18}$. Bereken eerst de vier waarden uit de middelpunten van de opgegeven intervallen. Bepaal daarna voor ten minste één rij hoe ver het resultaat kan afwijken.

:::example Berekening voor toestand A
De veldsterkte is $3{,}00\times10^4\ \text{N/C}$ en het effectieve gewicht is $4{,}8\times10^{-15}\ \text{N}$. Uit $|q|=W/E$ volgt $|q|=1{,}6\times10^{-19}\ \text{C}=0{,}16\ \text{aC}$. De krachteenheid valt weg en er blijft coulomb over.

Voor de kleinste plausibele ladingsgrootte deel je $4{,}6\ \text{fN}$ door $30{,}6\ \text{kV/m}$. Voor de grootste deel je $5{,}0\ \text{fN}$ door $29{,}4\ \text{kV/m}$. Met iets extra precisie in de tussentijdse grenzen volgt ongeveer $0{,}150$ tot $0{,}170\ \text{aC}$. De relatieve onzekerheid bedraagt ruwweg zes procent. Een waarde van $0{,}16\ \text{aC}$ ligt binnen dat interval.
:::

{{ exercises: 17-030, 17-031 }}

## De regelmaat toetsen

Voor de vier toestanden vind je nominale ladingsgroottes van $0{,}16$, $0{,}32$, $0{,}48$ en $0{,}64\ \text{aC}$. Hun verhoudingen zijn $1:2:3:4$. Je kunt de regelmaat ook uit de ruwe tabel onderzoeken. Voor twee toestanden van dezelfde druppel is bijvoorbeeld $|q_{\mathrm B}|/|q_{\mathrm A}|=E_{\mathrm A}/E_{\mathrm B}$. De onzekerheid in $W$ valt in die verhouding weg, omdat het hetzelfde effectieve gewicht is. Als de geschatte massa te groot is, verschuiven alle vier de afgeleide ladingsgroottes in dezelfde richting. Een gezamenlijke invoerfout verdwijnt dus niet door de vier waarden te middelen. De verhoudingstoets en de absolute kalibratie beantwoorden verschillende vragen.

:::example De stap voor een tweede rij controleren
Toestand D heeft centraal $|q|=0{,}64\ \text{aC}$. Met de uitersten voor $W$ en $E$ loopt de ladingsgrootte ongeveer van $0{,}601$ tot $0{,}680\ \text{aC}$. Als D vier stappen vertegenwoordigt, komt dat overeen met een stapgrootte van ongeveer $0{,}150$ tot $0{,}170\ \text{aC}$. Dat bereik is verenigbaar met A als één stap. De onzekerheid in het effectieve gewicht is voor beide toestanden gedeeld. Concludeer daarom dat de rijen met elkaar verenigbaar zijn, zonder deze twee bereiktellingen als onafhankelijke bepalingen te behandelen.
:::

De uitkomsten zijn in overeenstemming met een gemeenschappelijke stap van ongeveer $0{,}16\ \text{aC}$. De moderne waarde van $e$ valt binnen het berekende bereik. Omdat de tabel gesimuleerd is, laat de analyse zien hoe je de redenering zou uitvoeren. Zij vormt zelf geen nieuwe natuurkundige meting. Zelfs bij echte gegevens van dit type zou een stap van $0{,}080\ \text{aC}$ ook gehele veelvouden geven, namelijk twee, vier, zes en acht. Om zulke kleinere stappen te onderzoeken heb je meer toestanden en informatie over de kleinste herhaaldelijk waargenomen veranderingen nodig. Een meetdrempel kan bovendien kleine veranderingen onzichtbaar maken.

{{ exercises: 17-032, 17-033 }}

## Een vervolg ontwerpen

Een onderzoeker die een patroon in meerdere druppels zoekt, moet van tevoren beslissen hoe een aflezing meetelt. Laat je bijvoorbeeld alleen toestanden toe waarin de positie voldoende stabiel bleef gedurende de meetperiode, dan moet je dat criterium overal op dezelfde wijze toepassen. Als je een waarde pas weglaat nadat je hebt gezien dat zij slecht op het patroon past, kun je het uiterlijk van een regelmaat vergroten. Moet je kunnen discrimineren tussen aangrenzende stappen, dan is daarnaast belangrijk hoe de meetonzekerheid zich tot die stapgrootte verhoudt.

:::challenge Plan een aanvullende gegevensanalyse
Ontwerp een vervolg met gesimuleerde waarnemingen van minstens twee druppels. Schets welke veldaflezingen en effectieve gewichten je nodig hebt. Bedenk hoe je zou testen of de ladingsverhouding verandert binnen één druppel, en hoe je daarna de stapgroottes in coulomb tussen de twee druppels zou vergelijken. Geef een voorbeeld van een hypothetische nieuwe ladingswaarde, met een onzekerheid, die op halve stappen wijst als de tabel steeds op stappen rond $0{,}16\ \text{aC}$ uitkomt. Motiveer wanneer je die afwijking als aanleiding voor een nieuwe analyse zou gebruiken.
:::

{{ exercises: 17-034 }}
