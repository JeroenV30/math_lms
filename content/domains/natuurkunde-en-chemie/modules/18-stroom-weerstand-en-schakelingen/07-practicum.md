## Voorspel eerst wat de schakeling doet

In deze les werk je met een ideale schakelsimulator en met oefengegevens waarin meetonzekerheid is opgenomen. De onderzoeksvraag voor de simulator is hoe de aansluitwijze de bronstroom en de verdeling van vermogen verandert bij een vaste spanning. Houd de eerste weerstand op $200\ \Omega$, de tweede op $400\ \Omega$ en de bron op $6\ \text{V}$. Voorspel per aansluiting welke grootheid voor beide onderdelen gelijk is en welk onderdeel het hoogste vermogen opneemt. Bereken vervolgens de bronstroom voor beide aansluitingen. Noteer je twee voorspellingen voordat je de schakeling wijzigt.

{{ widget: resistor-network }}

Kies serie en lees vervangingsweerstand, spanning, stroom en vermogen af. Zet daarna alleen de aansluitwijze op parallel en lees dezelfde grootheden opnieuw af. Bij serie moet de bronstroom gelijk zijn aan de stroom door beide onderdelen. Bij parallel moet de stroom van de bron gelijk zijn aan de som van de takstromen. Controleer in beide gevallen of de optelsom van de twee opgenomen vermogens gelijk is aan het geleverde bronvermogen. Houd bij het vergelijken rekening met eventuele afronding in de weergave.

:::example Voorspelling bij de beginwaarden
In serie krijg je $R_\text{v}=600\ \Omega$ en $I=10\ \text{mA}$. De spanningsvallen zijn $2\ \text{V}$ en $4\ \text{V}$. De respectieve vermogens zijn $20\ \text{mW}$ en $40\ \text{mW}$. Dat geeft samen $60\ \text{mW}$. Parallel staat er bij beide weerstanden $6\ \text{V}$ over de aansluitingen. De takstromen zijn dan $30\ \text{mA}$ en $15\ \text{mA}$. De bron levert $45\ \text{mA}$. De vermogens van de twee weerstanden zijn $180\ \text{mW}$ en $90\ \text{mW}$ en tellen op tot $270\ \text{mW}$. Nu ontvangt de kleinere weerstand het grootste vermogen.
:::

Pas na die vergelijking verander je een tweede variabele. Laat de weerstanden op hun beginwaarden staan en verhoog de spanning van $6\ \text{V}$ tot $12\ \text{V}$, eenmaal voor serie en eenmaal voor parallel. In de ideale simulatie verdubbelen de stromen en verviervoudigen de vermogens. De vervangingsweerstand hoort bij de gekozen aansluitwijze en blijft tijdens deze spanningsverandering constant. Het patroon volgt uit de formule die de simulator gebruikt. Het bevestigt dat je de werking van het model goed afleest.

{{ exercises: 18-028, 18-029 }}

## Kan één weerstandswaarde alle meetpunten verklaren?

Bekijk nu onderstaande gefingeerde aflezingen voor twee componenten A en B. Stel je voor dat je van elk onderdeel de spanning over de klemmen en de stroom door het onderdeel meet, na wachten op een stabiele aflezing. Per spanningswaarde is de onzekerheidsmarge $0{,}02\ \text{V}$ aan beide kanten. Elke stroomwaarde heeft een marge van $0{,}2\ \text{mA}$ aan beide kanten. De tabelwaarden zijn de centrale aflezingen. De vraag is of één constante waarde van $R$ de meetreeks van elke component kan verklaren.

| Spanning $U$ (V) | Stroom door A (mA) | Stroom door B (mA) |
| ---: | ---: | ---: |
| 1,00 | 5,0 | 5,0 |
| 2,00 | 10,0 | 9,0 |
| 3,00 | 15,0 | 12,0 |
| 4,00 | 20,0 | 14,0 |

Teken de meetpunten desgewenst op twee assen of bekijk het schema van de gegevens. De stroom door A gedraagt zich in de tabel als een evenredig verband. Bij B geeft iedere volgende volt een kleinere stroomtoename. Tussen het eerste en tweede punt groeit de stroom door B met $4{,}0\ \text{mA}$. Tussen het derde en vierde punt is de groei nog $2{,}0\ \text{mA}$. De afleesverschillen lijken groot vergeleken met de onzekerheid, maar een verhouding met foutmarges geeft een gerichtere toets.

![Grafiek van de stroom tegen de spanning met een rechte reeks voor A en een afvlakkende reeks voor B](/images/natuurkunde-en-chemie/m18-meetpunten.svg "Oefengegevens. De onzekerheidsmarges zijn klein op de gekozen schaal.")

## Neem de onzekerheid mee in het quotiënt

Bij een positieve spanning en stroom geeft de kleinste plausibele spanning gedeeld door de grootste plausibele stroom de ondergrens van $R$. Omgekeerd geeft de grootste spanning gedeeld door de kleinste stroom de bovengrens. Daarmee behandel je de opgegeven marges als grenzen voor de afzonderlijke aflezingen. De berekening geeft een conservatief interval. Een uitspraak over de statistische waarschijnlijkheid van de uiterste waarden vereist extra informatie over de meetfouten.

:::example Het vierde punt voor component B
Voor $U=(4{,}00\pm0{,}02)\ \text{V}$ en $I=(14{,}0\pm0{,}2)\ \text{mA}$ is de centrale verhouding ongeveer $286\ \Omega$. Reken voor de grenzen de stromen om naar ampère. De ondergrens is $3{,}98\ \text{V}/0{,}0142\ \text{A}\approx280{,}3\ \Omega$. De bovengrens is $4{,}02\ \text{V}/0{,}0138\ \text{A}\approx291{,}3\ \Omega$.

Bij het eerste punt is het interval ongeveer $188{,}5$ tot $212{,}5\ \Omega$. Zelfs bij de voor het model gunstigste combinaties overlappen deze twee intervallen nergens. Eén constante ohmse weerstand verklaart component B over het hele gemeten bereik dus niet binnen deze marges. De getallen geven op zichzelf nog geen verklaring voor de oorzaak van het veranderende quotiënt.
:::

Voor A is elke centrale verhouding precies $200\ \Omega$. Omdat de centrale waarden zelf binnen elk meetinterval liggen, voldoet $200\ \Omega$ aan alle vier de punten. Dat laat ruimte voor andere waarden van $R$ of voor een lichte kromming binnen de meetmarges. Meer meetpunten en nauwkeurigere instrumenten kunnen daar onderscheid in maken. De conclusie blijft beperkt tot het onderzochte bereik.

{{ exercises: 18-030, 18-031, 18-032 }}

## Een vervolgmeting ontwerpen

:::challenge Spanningsbereik en meetvolgorde
Ontwerp een vervolgonderzoek met gesimuleerde meetgegevens voor component B. Maak een plan met een reeks instellingen binnen het gegeven lage spanningsbereik en noteer waar je wilt herhalen. Bedenk hoe je zou onderscheiden tussen een krom verband bij een stabiele toestand en een aflezing die afhangt van de voorafgaande instellingen, bijvoorbeeld doordat de temperatuur nog verandert. Beschrijf welk patroon in de resultaten je als bewijs voor dat tweede effect zou aanvaarden.
:::

Een geschikt ontwerp gebruikt dezelfde stroom- en spanningsaflezingen bij een oplopende reeks en bij een aflopende reeks. Je kiest vooraf wanneer een aflezing stabiel genoeg is of legt een vaste wachttijd vast. Maak die keuze gelijk voor beide reeksen. Herhaal minstens één instelling aan begin en eind. Als de waarden bij dezelfde spanning na voldoende herhalingen steeds verschillen met meer dan de gezamenlijke marges, heb je een aanwijzing dat de toestand tijdens de reeks van belang was. Een aanvullend model met een gemeten of gesimuleerde temperatuur kan helpen onderzoeken welke toestandsgrootheid het verschil verklaart.

{{ exercise: 18-033 }}
