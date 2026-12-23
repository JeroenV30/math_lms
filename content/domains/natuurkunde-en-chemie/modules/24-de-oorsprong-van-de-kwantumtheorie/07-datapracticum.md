## Onderzoeksvraag en meetreeks

Kun je met remspanningen bij vijf verschillende frequenties nagaan of de foto-elektrische vergelijking past, en welk bereik voor $h$ de metingen toestaan? Je werkt met een synthetische meetreeks voor één gesimuleerd oppervlak, bedoeld om de analyse van een experiment met een fotobuis te oefenen. De spanning is de positieve grootte van het remmende potentiaalverschil. In alle gevallen is de achtergrondstroom afgetrokken en is de gerapporteerde remspanning geschat met dezelfde methode. Gebruik voor elk punt een spanningsmarge van $\pm0{,}02\ \text{V}$. De frequenties veronderstellen we in deze analyse bekend op een schaal waarop hun onzekerheid klein is tegenover de spanningsmarge.

| Frequentie in $10^{14}\ \text{Hz}$ | Remspanning $U_{\mathrm s}$ in V | Ondergrens in V | Bovengrens in V |
| ---: | ---: | ---: | ---: |
| 5,50 | 0,19 | 0,17 | 0,21 |
| 6,00 | 0,38 | 0,36 | 0,40 |
| 6,50 | 0,60 | 0,58 | 0,62 |
| 7,00 | 0,80 | 0,78 | 0,82 |
| 7,50 | 1,01 | 0,99 | 1,03 |

Bepaal voor je iets uitrekent wat je wilt vergelijken. Als $K_{\mathrm{max}}=hf-\phi$ en de remmeting $K_{\mathrm{max}}=eU_{\mathrm s}$ oplevert, volgt een rechte lijn in een grafiek van $U_{\mathrm s}$ tegen $f$. De gemeten punten hebben een kleine spreiding ten opzichte van zo'n lijn. Die spreiding is informatie over wat de meting kan onderscheiden. De laagste en de hoogste spanningsmarge liggen zo ver uiteen dat er geen horizontale lijn door beide kan lopen.

![Grafiek van vijf synthetische remspanningen met verticale foutbalken en een rechte lijn door de uiterste centrale waarden](/images/natuurkunde-en-chemie/m24-remspanning.svg "Eigen grafiek van de practicumgegevens. De foutbalken zijn spanningsmarges van 0,02 V aan weerszijden van het meetpunt.")

## Een rechte lijn toetsen

Gebruik eerst het eerste en het laatste meetpunt. Die liggen het verst uit elkaar in frequentie, waardoor een gegeven verschil in spanningsmarges relatief weinig effect heeft op de geschatte helling. Het verschil in frequentie is $2{,}00\times10^{14}\ \text{Hz}$. Het verschil in spanning is $0{,}82\ \text{V}$. De richtingscoëfficiënt is $4{,}10\times10^{-15}\ \text{V·s}$. In de schaal van de tabel is dat $0{,}410\ \text{V}$ per eenheid langs de horizontale as. Je kunt beide schrijfwijzen gebruiken zolang je bij een omzetting naar $h$ de feitelijke frequentie in hertz meeneemt.

:::example Controleren met een binnenste punt
Neem het punt bij $6{,}00\times10^{14}\ \text{Hz}$. Het ligt $0{,}50$ eenheden langs de tabelas na het eerste punt. Op de lijn verwacht je
$$
U_{\mathrm s}=0{,}190\ \text{V}+0{,}205\ \text{V}
=0{,}395\ \text{V}.
$$

De term $0{,}205\ \text{V}$ volgt uit een halve stap van $0{,}410\ \text{V}$. Het meetpunt geeft $0{,}38\ \text{V}$, zodat de gemeten spanning $0{,}015\ \text{V}$ onder het model ligt. Dit is kleiner dan de marge van $0{,}02\ \text{V}$. Bij de volgende twee binnenpunten geeft de lijn $0{,}600\ \text{V}$ en $0{,}805\ \text{V}$. Ook die waarden vallen binnen de opgegeven marges. We hebben dus een rechte lijn die alle punten binnen hun spanningsmarges beschrijft.
:::

De lijn is gekozen met behulp van de eerste en laatste meting. Overeenstemming met de binnenpunten is daarom een zelfstandige controle, terwijl het feit dat de lijn precies door de twee beginpunten gaat uit de gekozen werkwijze volgt. Bij een veel grotere meetreeks zou je bijvoorbeeld een gewogen lineaire fit kunnen gebruiken als de spreiding per meetpunt verschilt. Hier volstaat een controle op alle vijf punten om te laten zien wat een lijn met de juiste eenheden kan verklaren.

{{ exercise: 24-031 }}

## Een hellingbereik in plaats van alleen een helling

Gebruik de uiterste spanningsmarges voor een begrenzing. Voor een zo klein mogelijke toename tussen de eindpunten combineer je de hoogste spanning bij de lage frequentie met de laagste spanning bij de hoge frequentie. Voor een zo groot mogelijke toename combineer je juist de laagste met de hoogste. Het verschil kan daarmee tussen $0{,}78\ \text{V}$ en $0{,}86\ \text{V}$ liggen. De frequenties liggen vast op $2{,}00\times10^{14}\ \text{Hz}$ uit elkaar, dus het toegestane hellingbereik volgens de twee eindpunten loopt van $3{,}90\times10^{-15}$ tot $4{,}30\times10^{-15}\ \text{V·s}$.

Elke lijn die bij alle metingen past, moet aan deze begrenzing voldoen. Controleer vervolgens de binnenpunten. De maximale helling vanuit alleen de eindpunten geeft bij $6{,}00\times10^{14}\ \text{Hz}$ bijvoorbeeld $0{,}385\ \text{V}$ en bij $7{,}00\times10^{14}\ \text{Hz}$ $0{,}815\ \text{V}$, beide toelaatbaar. Voor de minimale helling ligt de voorspelling bij $6{,}00\times10^{14}\ \text{Hz}$ op $0{,}405\ \text{V}$ en valt ze buiten de marge. Het berekende bereik is dus een eenvoudige conservatieve begrenzing, gebaseerd op de eindpunten, zonder uitspraak over een statistisch betrouwbaarheidsniveau. Wie de begrenzing wil aanscherpen, moet ook de binnenpunten meenemen.

:::example De eenheden van een gemeten Planckconstante
Vermenigvuldig de centrale helling met $e\approx1{,}602\times10^{-19}\ \text{C}$. Het product is ongeveer $6{,}57\times10^{-34}\ \text{J·s}$, omdat een coulomb maal een volt een joule is. De uitersten geven ongeveer $6{,}25\times10^{-34}\ \text{J·s}$ en $6{,}89\times10^{-34}\ \text{J·s}$. De exacte SI-waarde van $h$, afgerond ongeveer $6{,}63\times10^{-34}\ \text{J·s}$, ligt ertussen. De gemodelleerde metingen onderscheiden die referentiewaarde dus niet van de schatting op basis van de eindpunten.
:::

{{ exercise: 24-032 }}

## Een uitkomst met een domeingrens

De centrale lijn gaat bij verlenging door $U_{\mathrm s}=0$ ongeveer bij $5{,}04\times10^{14}\ \text{Hz}$. Dat ligt aan de lage kant buiten het gemeten bereik. Je leidt hier de drempelfrequentie af door extrapolatie. Een betere toets rond de drempel zou extra meetpunten dicht bij die frequentie gebruiken. Onder de drempel verwacht je binnen het enkel-fotonmodel geen foto-emissie. De algebraïsche verlenging tot negatieve voorspelde waarden is daarom geen voorspelling van negatieve kinetische energie. Het intercept bij $f=0$ is in dit ideale model $-\phi/e$ in volt.

Een constante verschuiving in alle remspanningen, bijvoorbeeld door een ongecorrigeerd contactpotentiaalverschil, verandert de helling niet zolang alle overige omstandigheden gelijk blijven. Het intercept verschuift wel, evenals de drempel die je door extrapolatie vindt. Een fout in de frequentieschaal kan daarentegen ook de helling beïnvloeden. Door die twee soorten onzekerheid te onderscheiden kun je aangeven welk resultaat je uit dezelfde meting het meest vertrouwt.

{{ exercise: 24-033 }}

## Een vervolgmeting ontwerpen

:::challenge Scheid lichtsterkte van frequentie
Ontwerp op papier een vervolgmeting met dezelfde gesimuleerde fotobuis. Je wilt testen of bij een fotonenergie ruim boven de uittree-energie de remspanning onafhankelijk blijft van de lichtintensiteit. Kies één vaste frequentie ruim boven de drempel en drie intensiteiten. Leg vast welke grootheden je per intensiteit registreert en hoe je verwijdering van achtergrondstroom controleert. Gebruik zo nodig meerdere punten langs een stroom-spanningskromme voor iedere intensiteit. Beschrijf hoe je uit gelijke of verschillende remspanningen met hun onzekerheden besluit of het model wordt ondersteund. Licht toe hoe je omgaat met een zwak signaal dat bij de laagste intensiteit moeilijk van achtergrond te onderscheiden is.
:::

Een geschikt ontwerp gebruikt dezelfde methode om de nulstroom te bepalen en registreert ook de stroom bij een verzamelspanning. Zo kun je nagaan dat de verandering in intensiteit daadwerkelijk gevolgen heeft voor de fotostroom. Een vergelijkbare remspanning bij een betekenisvol andere fotostroom ondersteunt vervolgens het onderscheid tussen energie per foton en het aantal absorpties. Bij te zwak signaal kun je langere meettijden of meer metingen plannen, en onder die conditie een ruimere onzekerheid voor de remspanning rapporteren.

{{ exercise: 24-034 }}
