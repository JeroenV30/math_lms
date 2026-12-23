Een bibliotheek bewaart twee bestanden. Het eerste bevat een prijslijst die iedereen mag downloaden. Het tweede bevat leesgegevens die uitsluitend bepaalde leden en medewerkers mogen inzien. Beide bestanden kunnen tijdens opslag of overdracht beschadigen. De gevolgen van openbaarmaking zijn voor de twee bestanden verschillend. Dat simpele verschil maakt duidelijk waarom beveiliging begint bij de functie van een gegeven.

:::question Waar let je op bij een kopie?
Een medewerker krijgt een kopie van een openbaar jaarverslag en een kopie van een lijst met reserveringen. Welke vraag over de kopieën is voor allebei van belang? Voor welk bestand speelt daarnaast mee wie het onderweg en na ontvangst kan lezen?
:::

## Vertrouwelijkheid, integriteit en beschikbaarheid

**Vertrouwelijkheid** gaat over beperking van inzage tot wie daarvoor bevoegd is. Een bibliotheek kan eisen dat een lid via het portaal alleen de eigen uitleeninformatie ziet. **Integriteit** gaat over het beschermen van gegevens tegen ongewenste wijzigingen en over de mogelijkheid om relevante veranderingen vast te stellen. Daar horen ook gewone fouten bij, zoals een bestand dat tijdens het kopiëren onvolledig wordt. **Beschikbaarheid** gaat erover of bevoegde gebruikers de gegevens of dienst op het afgesproken moment kunnen gebruiken. Een correct en vertrouwelijk bestand kan onbruikbaar zijn wanneer niemand er op tijd bij kan. [NIST, vertrouwelijkheid](https://csrc.nist.gov/glossary/term/confidentiality), [NIST, integriteit](https://csrc.nist.gov/glossary/term/integrity) en [NIST, beschikbaarheid](https://csrc.nist.gov/glossary/term/availability).

De drie doelen sturen elk een eigen ontwerpkeuze. Voor vertrouwelijkheid kies je onder meer wie toegang krijgt en hoe gegevens worden beschermd onderweg en tijdens opslag. Voor integriteit leg je bijvoorbeeld vast wie een retourdatum mag wijzigen en hoe je bij ontvangst een controle uitvoert. Voor beschikbaarheid denk je na over onderhoud, ondersteuning en herstel. Dat alle drie van belang zijn, betekent nog niet dat alle drie overal even zwaar wegen. De openingstijden hoeven publiek te zijn, moeten juist zijn en moeten beschikbaar zijn wanneer lezers hun bezoek plannen. Een tijdelijk overzicht van balietaken hoeft alleen tijdens een dienst beschikbaar te zijn.

:::example Van gevolgen naar een maatregel
De bibliotheek bespreekt een lijst met uitleningen die de baliemedewerker nodig heeft. Er staat vast dat de medewerker op maandag om 9:00 uur de juiste uitleningen moet kunnen raadplegen. Je splitst dit in eisen. De juiste uitleningen vragen om integriteit en een duidelijke bron. Het tijdstip stelt een beschikbaarheidseis. De rol van de baliemedewerker bepaalt de toegangsrechten en draagt bij aan vertrouwelijkheid. De opdrachtgever kan nu drie verschillende uitkomsten bekijken tijdens een proef met verzonnen records. De lijst is afgeschermd voor onbevoegden, de opgenomen uitleningen komen overeen met de proefadministratie en het portaal reageert op het afgesproken tijdstip.
:::

{{ exercises: 15-004, 15-005 }}

## Versleutelen met een sleutel

Versleuteling zet leesbare gegevens met een cryptografische sleutel om in een versleutelde vorm. Ontsleuteling maakt met passende sleutelinformatie de oorspronkelijke gegevens weer beschikbaar. Bij **symmetrische versleuteling** delen de partijen de geheime sleutel die bij het versleutelen en ontsleutelen hoort. In een beschermd netwerkkanaal gebruikt een protocol symmetrische sleutels voor het verdere gegevensverkeer nadat het kanaal is opgezet. Het protocol kan tegelijk de integriteit van dat verkeer beschermen. Die combinatie hangt af van de gekozen beschermingsmethode; de term versleuteling zelf benoemt het beschermen van de leesbaarheid. [NIST, versleutelen](https://csrc.nist.gov/glossary/term/encrypt) en [IETF, RFC 9846 over TLS 1.3](https://www.rfc-editor.org/rfc/rfc9846.html#section-1).

Een versleutelde reservekopie helpt bij bescherming tijdens opslag. Zodra iemand bevoegd is om de kopie te openen, gaat een volgend besluit over de gegevens die die persoon mag zien. Alleen de kopie versleutelen geeft dus geen antwoord op de vraag welke medewerker bij een draaiende dienstverlening welke leengegevens mag opvragen. De applicatie moet dat recht ook toepassen bij een aangevraagde handeling. Even belangrijk is de omgekeerde vraag: wie helpt de dienst herstellen als de normale beheerder afwezig is? De organisatie moet vooraf regelen hoe een bevoegde collega de sleutelvoorziening en de herstelkopie gebruikt.

{{ exercises: 15-006 }}

## Een hash als controlewaarde

Een cryptografische **hashfunctie** levert bij een bestand een controlewaarde met een vaste lengte voor die functie. Dezelfde functie op exact dezelfde bytes geeft dezelfde waarde. Het oorspronkelijke bestand terughalen is een andere taak: een hash is gemaakt als controlewaarde. Bij een vergelijking kan een verschil aantonen dat de vergeleken inhoud afwijkt, mits de juiste functie en brongegevens worden gebruikt. Twee stukken tekst die er op het scherm gelijk uitzien, kunnen bijvoorbeeld anders zijn opgeslagen. Een toegevoegd regeleinde is een verschil op bestandsniveau.

Voor een bestand dat een bibliotheek openbaar maakt wil je soms óók weten of de aangeboden referentiewaarde echt bij deze uitgave hoort. Een kaal getal dat samen met het bestand via een onbekende bron komt, draagt zelf geen verklaring van herkomst. Het woord *hash* zegt alleen hoe een controlewaarde tot stand komt. Voor de herkomst gebruik je bijvoorbeeld een digitaal ondertekende publicatie of een referentiewaarde die je via een vertrouwd kanaal hebt verkregen. In de volgende les bekijk je hoe zo'n vertrouwensbeslissing bij een handtekening of een webverbinding werkt. [NIST, definitie van een hashfunctie](https://csrc.nist.gov/glossary/term/hash_function).

:::example Een bestand vergelijken
Een uitgever biedt een openbaar openingsrooster aan. Het team van de bibliotheek bewaart de referentiehash via het interne publicatieproces en berekent de controlewaarde van de aangeboden kopie. De twee waarden verschillen. Het team controleert eerst of het de waarde van de juiste uitgave en dezelfde hashfunctie gebruikt. Als die gegevens kloppen, wijkt het gedownloade bestand af van de versie waarop de referentie gebaseerd is. Welke datum of regel afwijkt, vraagt daarna een inhoudelijke vergelijking. De uitkomst van de hashvergelijking rechtvaardigt de eerste stap: haal de bedoelde uitgave op bij de betrouwbare bron.
:::

{{ exercises: 15-007, 15-008 }}

## Herstelcapaciteit berekenen

Een back-up is een herstelkopie. Als je een ontwerp bespreekt, is naast toegang tot die kopie ook de beschikbare opslagruimte relevant. Bij even grote volledige kopieën vermenigvuldig je het aantal kopieën met de omvang van één kopie. Voor een aantal $n$ en een omvang per kopie $b$ geldt $S=n\cdot b$. Het telgetal $n$ heeft geen eenheid. Als $b$ in GB is opgegeven, komt $S$ in GB uit. Deze berekening is een ondergrens in een model zonder ruimte voor bestandsbeheer, groei of een extra kopie tijdens overgang naar een nieuwe versie.

:::example Gegevens terug kunnen zetten
Een filiaal wil vier volledige kopieën van een catalogus bewaren. Elke kopie neemt in dit voorbeeld 12 GB in. Omdat de bestanden elkaar in de berekening geheel overlappen maar elk apart worden opgeslagen, vermenigvuldig je vier kopieën met 12 GB per kopie. Dat geeft $4\times 12\ \text{GB}=48\ \text{GB}$. Eén set past op 12 GB en vier sets kosten vier keer zoveel. Een opslagruimte van 50 GB laat in dit model 2 GB vrij. Die krappe marge is een reden om de berekende ondergrens apart van het praktische capaciteitsdoel te noteren.
:::

{{ exercises: 15-009, 15-010, 15-011 }}
