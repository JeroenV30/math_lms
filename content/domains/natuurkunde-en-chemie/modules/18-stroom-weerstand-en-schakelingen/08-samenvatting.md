## Van potentiaalverschil naar transport

Een stroom geeft aan hoeveel netto lading per tijdseenheid een doorsnede passeert. Spanning geeft aan hoe groot het verschil in elektrische potentiaal tussen twee punten is. Als je van spanning naar stroom wilt rekenen, heb je een model voor het onderdeel nodig. Voor een ohms onderdeel met constante weerstand doet $U=IR$ dat werk. Voor een onbekend onderdeel kun je diezelfde formule gebruiken om een voorspelling af te leiden en met een reeks metingen te toetsen. Overeenstemming met meetpunten houdt altijd verband met hun onzekerheid en het bereik waarin je hebt gemeten.

Verbind elke grootheid aan de plaats waar je haar bedoelt. Door een weerstand loopt een stroom, over die weerstand staat een spanning en in die weerstand gaat elektrisch vermogen over in thermische energie. Bij een bron die energie levert, past de stroomrichting aan de positieve klem bij een stroom die naar buiten loopt. Zoals Volta's zuil duidelijk maakte, is de beschikbaarheid van een blijvende aandrijving belangrijk om stromen onder verschillende omstandigheden te kunnen vergelijken. Met Ohms model kun je het onderdeel beschrijven. Met Kirchhoffs regels kun je nagaan welke combinatie van stromen en spanningen voor de hele kring mogelijk is.

## Wat de aansluitingen vertellen

De twee gevallen in de tabel gelden voor ideale draden, positieve ohmse weerstanden en een stationaire toestand. De tweede kolom helpt als je met gegevens voor de bron begint. De derde kolom helpt je van binnenuit rekenen, met de waarden per onderdeel.

| Aansluiting | Gelijk voor beide weerstanden | Wat bij elkaar wordt opgeteld | Vervangingsweerstand |
| --- | --- | --- | --- |
| Serie, één onvertakte route | Stroom door het onderdeel | Spanningsvallen | $R_1+R_2$ |
| Parallel, dezelfde twee knooppunten | Spanning over het onderdeel | Takstromen | Omgekeerde van $1/R_1+1/R_2$ |

Het herkennen van aansluitingen komt vóór formulegebruik. Vervang twee onderdelen alleen door één weerstand als het blok vanaf twee aansluitpunten hetzelfde gedrag moet vertonen. Bewaar in je aantekeningen welke onderdelen in elk blok zaten. Als je wilt achterhalen hoeveel vermogen één bepaalde weerstand ontvangt, heb je haar eigen stroom of spanning nodig. Een totale waarde voor het blok volstaat daarvoor pas als je ook weet hoe die grootheid over de onderdelen is verdeeld.

:::example Van een gecombineerd blok terug naar één tak
In een ideale simulatie staat een weerstand van $150\ \Omega$ in serie met een parallelpaar van twee weerstanden van elk $300\ \Omega$. De bron levert $9{,}0\ \text{V}$. Het parallelpaar heeft een vervangingsweerstand van $150\ \Omega$. De twee blokken samen zijn $300\ \Omega$. Dat geeft een bronstroom van $0{,}030\ \text{A}$ en een spanningsval van $4{,}5\ \text{V}$ over het parallelpaar. Elke tak kent datzelfde potentiaalverschil. In één tak volgt $I_\text{tak}=4{,}5\ \text{V}/300\ \Omega=15\ \text{mA}$.

Kan de $15\ \text{mA}$ kloppen? Beide takken zijn gelijk, en ze moeten samen $30\ \text{mA}$ voeren. Je kunt daarnaast het vermogen controleren. De bron levert $270\ \text{mW}$. Het eerste onderdeel ontvangt $135\ \text{mW}$ en de twee parallelle weerstanden ontvangen gezamenlijk de andere $135\ \text{mW}$. Zo vind je via verschillende grootheden dezelfde verdeling.
:::

## Een uitkomst gaat terug naar de vraag

Gebruik voor complexe netwerken vaste stroompijlen en een referentiepotentiaal. Bij elk knooppunt moet de netto toestroom nul zijn. Rond elke lus moeten de potentiaalveranderingen met hun tekens optellen tot nul. Bij een negatieve stroom loop je in gedachten opnieuw langs de gekozen pijl om de werkelijke richting onder woorden te brengen. Voor een gemeten of berekende bronspanning is een luscontrole sterker als je meer dan één route beschikbaar hebt. Voor energieoverdracht is een tweede controle beschikbaar. Bereken het totale afgegeven en ontvangen vermogen in het ideale model en ga na of beide even groot zijn.

De wet van Ohm kan een over- of onderschatting geven als de werkelijke weerstand tijdens de meting verschuift. Dat zie je terug in grafieken, in veranderende waarden van $U/I$, of in verschillen tussen herhalingen. Een kleine afwijking blijft mogelijk door afronding of meetonzekerheid. Een grote, reproduceerbare afwijking maakt nieuwe metingen zinvol. Bij het trekken van een conclusie benoem je de instellingen die je hebt onderzocht en het effect dat je daadwerkelijk hebt onderscheiden. Een goede stroomvoorspelling bij een lage spanning betekent op zichzelf weinig voor extrapolatie naar sterk afwijkende omstandigheden.

## Wat je nu kunt

Begin bij een meet- of rekenvraag door lading per seconde van energie per coulomb te onderscheiden. Zet ampère en milliampère zorgvuldig om. Herken de routes in een schema en bereken uit de weerstanden de stroom, spanning en het vermogen op de plek waar je die nodig hebt. Bij een vraag naar energie bepaal je naast het vermogen ook hoe lang de stroom loopt. Bij een vraag naar het gedrag van een onbekend onderdeel vergelijk je meerdere instellingen en neem je de marges mee voordat je het model beoordeelt.

De toets combineert rekenen met keuzes over model, schema, meetonzekerheid en historische ontwikkeling. Teken bij een schakeling de pijlen en aansluitpunten in je eigen notities. Zo kun je achteraf nagaan of de richting en de eenheid van je antwoord bij je uitgangspunten passen.

{{ quiz }}
