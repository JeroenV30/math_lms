## Meten waar helderheid zit

Stel dat twee lampen allebei wit lijken, terwijl je wilt weten of ze dezelfde golflengten met dezelfde sterktes leveren. Je kunt hun licht door eenzelfde spectrometer laten meten. Een spectrometer scheidt binnenkomende straling naar golflengte of frequentie en maakt afleesbaar hoeveel signaal uit elke band komt. Bij een optisch instrument laat je het licht gewoonlijk door een smalle spleet binnenkomen. De spleet geeft een goed gedefinieerde richting voor de bundel. Een prisma of tralie spreidt de bundel uit, waarna een detector de intensiteit per positie registreert.

:::question Wat maakt een lijn donker?
Je vindt in een spectrum een dip bij 590 nm. Welke vergelijking zou uitwijzen of de dip samenhangt met het monster of al zichtbaar was in de lamp en de spectrometer samen?
:::

Bij een glazen prisma berust de spreiding op dispersie van de brekingsindex. Bij een tralie ontstaat de spreiding door interferentie van licht uit naast elkaar liggende openingen of groeven. Voor loodrecht invallend licht op een ideaal tralie liggen maxima onder hoeken waarvoor $d\sin\theta = m\lambda$. Hier is $d$ de afstand tussen opeenvolgende groeven, $\theta$ de hoek vanaf de centrale richting, en $m$ een geheel ordegetal. Het loopt links en rechts vanaf de centrale orde $m=0$. De centrale orde geeft voor alle golflengten dezelfde richting, zodat je de kleuren daar niet uit elkaar kunt halen.

:::example Een golflengte uit een hoek
Een modeltralie heeft 500 groeven per mm. De afstand tussen groeven volgt uit $1/(500\ \text{mm}^{-1})$. Dat is $0{,}00200\ \text{mm}$, of $2{,}00 \times 10^{-6}\ \text{m}$. In de eerste orde bij loodrechte inval geeft een gemeten hoek $\sin\theta = 0{,}300$. Dan is

$$
\lambda = 2{,}00 \times 10^{-6}\ \text{m} \cdot 0{,}300
= 600\ \text{nm}.
$$

De sinus en het ordegetal dragen geen dimensie. In de eerste orde kan $\lambda$ maximaal gelijk aan $d$ zijn, omdat de sinus hoogstens één is. Dat levert een eenvoudige controle op een rekenfout. Een tweede orde bij dezelfde hoek zou juist de helft van de golflengte geven. Als zulke ordes elkaar in de detector overlappen, moet je vaststellen welke orde het signaal levert.
:::

{{ exercises: 22-021, 22-022 }}

## Een spectrum ijken

Een detector levert meestal eerst een rij posities en aflezingen. Met referentielijnen van bekende golflengte zet je de posities om naar golflengten. Ook als die schaal van een fabrikant komt, is controle met een referentie zinvol. Een geringe scheefstand van het tralie of een verplaatsing van de camera kan de hele relatie verschuiven. Eén referentielijn ontdekt een verschuiving rond die positie. Met referenties op meerdere plaatsen kun je ook toetsen of de schaal over het hele gebruikte bereik goed verloopt.

Elke werkelijke lijn wordt met eindige breedte geregistreerd. De spleetbreedte, optiek en detector hebben daar invloed op. Is een piek bijvoorbeeld ongeveer 2 nm breed uitsluitend door de instrumentrespons, dan kun je twee nabije lijnen met een onderling verschil van 0,4 nm onder vergelijkbare omstandigheden meestal niet als losse pieken aanwijzen. Toch kan het midden van een goed gemeten enkele lijn nauwkeuriger worden bepaald dan haar breedte. Lijnbreedte, onzekerheid van het lijnmidden en het kleinste op te lossen lijnverschil vragen elk een eigen omschrijving.

## Continuüm, emissie en absorptie

Een heet, dicht voorwerp zoals de gloeidraad van een lamp kan een breed continuüm geven. Een ijl geëxciteerd gas kan heldere lijnen produceren bij overgangen tussen toegestane energieniveaus. Bij een overgang met energieverschil $\Delta E$ kan een foton met $hf=\Delta E$ vrijkomen. Schijnt een breed spectrum door een geschikt koeler gas, dan kan het gas fotonen rond bepaalde frequenties uit de bundel wegnemen. Bij een overgang met dezelfde energieniveaus kan de emissielijn dus op dezelfde frequentie liggen als een absorptielijn. Welke lijnen daadwerkelijk verschijnen hangt ook af van de beginbezetting van de niveaus en de omstandigheden van de meting.

In de module over atoombouw gebruikte je de Balmerlijnen als voorbeeld voor de structuur van waterstof. Hier gebruik je hun patroon als meetinformatie. Een overtuigende identificatie zoekt meerdere passende lijnen die de gebruikte spectrometer zou kunnen zien. Bij een mengsel kunnen andere stoffen lijnen toevoegen en lijnen laten samenvallen. Sommige verwachte lijnen kunnen onvoldoende sterk zijn of buiten de detectorband vallen. Een match bestaat daarom zowel uit een overeenkomst binnen onzekerheid als uit een oordeel over welke alternatieven nog mogelijk zijn.

:::example Een relatieve dip
Op één golflengte meet je 820 tellingen zonder monster en 460 tellingen met monster. De aflezing met afgesloten ingang is in beide gevallen gemiddeld 20 tellingen. Bij dezelfde belichtingstijd en detectie-instellingen trek je de achtergrond van beide signalen af. Daarmee blijven 800 tellingen over als referentie en 440 als doorgelaten signaal. De transmissie is $440/800 = 0{,}55$, dus 55 procent. Dat getal ligt tussen nul en één en de eenheid tellingen valt weg.

Je hebt een verzwakking van 45 procent van het gecorrigeerde referentiesignaal in de meetrichting. Verstrooiing of reflectie uit de bundel kan eveneens tot verlies in die richting leiden. Eén intensiteitsmeting bepaalt daarom nog niet het absorptiemechanisme. Als de transmissie bij naburige golflengten hoger is, krijg je steun voor een spectrale band in het verlies. Voor een uitspraak over het materiaal heb je ook een controle van houder en meetgeometrie nodig.
:::

{{ exercises: 22-023, 22-024 }}

## Een spectrum bevat ook het instrument

Een gewoon spectrum in tellingen bevat bijdragen van de bron, de passage door het monster en de gevoeligheid van het instrument. Neemt de detectorrespons af richting het infrarood, dan kan ook een vlak invallend spectrum aflopende tellingen geven. Je kunt een monster tegen een referentie meten met dezelfde respons, zodat die respons in hun verhouding wegvalt zolang het instrument lineair werkt en de omstandigheden behouden blijven. Een detector die bij de referentie verzadigt, schendt die voorwaarde. Zijn aflezing groeit dan onvoldoende mee met de hoeveelheid invallend licht.

Ook een verschil tussen twee waarnemingen is pas verklaard zodra het groter is dan plausibele variatie. Meer detectorpixels in een grafiek maken een brede instrumentlijn niet smaller. Meer tijd besteden aan herhalingen kan de toevallige spreiding beperken, terwijl een verkeerd geijkte golflengteschaal hetzelfde systematische verschil kan houden. Je onderzoeksontwerp moet dus passen bij het soort onzekerheid dat bepaalt welke hypothesen je kunt onderscheiden.

{{ exercises: 22-025, 22-026 }}
