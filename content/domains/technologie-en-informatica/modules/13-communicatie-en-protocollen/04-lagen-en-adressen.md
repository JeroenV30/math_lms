## Het etiket dat onderweg verandert

Een fictieve stadswerkplaats verdeelt opdrachten over verschillende gebouwen. Bij elke bodeoverdracht komt er op de buitenste omslag te staan aan welke halte de bode de opdracht moet afgeven. Binnenin zit een formulier met de bestemming en de afdeling die het moet afhandelen. Een tussenhalte haalt de oude omslag weg en schrijft op de nieuwe omslag de volgende halte. Het formulier met de bestemming blijft meegaan. Zolang de afspraken over de buitenste en binnenste gegevens duidelijk zijn, hoeft een bode alleen te weten waar hij die ene etappe eindigt.

:::question Welke naam moet op welke plek?
Een pakket gaat van werkplaats Noord via een verdeelbalie naar werkplaats Zuid. Daar zijn twee afdelingen, onderhoud en uitgifte. Op de buitenomslag staan alleen gegevens voor de eerstvolgende overdracht. Wat zet je op de buitenomslag bij vertrek uit Noord? Welke twee andere bestemmingsgegevens moeten bij aankomst in Zuid nog bekend zijn?
:::

Elke groep gegevens draagt bij aan een afzonderlijke taak. De bode moet weten aan wie hij het pakket bij de volgende halte overdraagt. De halte moet weten in welk gebouw de reis eindigt. Het gebouw moet na aankomst weten welke afdeling aan de beurt is. In een netwerk kan een adres dat alleen op één verbinding betekenis heeft, een buur aanduiden. Een ander adres kan een bestemming over meerdere verbindingen heen aanduiden. Op de bestemming kan een herkenningsnummer vervolgens bepalen welke dienst de inhoud krijgt. De getallen in die drie velden kunnen toevallig gelijk zijn. Het veld vertelt in welke context een lezer het getal gebruikt.

## Vier taken in een lesmodel

In dit fictieve model spreekt de toepassingslaag af hoe de inhoud eruitziet. Een reserveringsbericht bevat bijvoorbeeld de naam van een werktuig en het tijdvak. De transportlaag krijgt inhoud aangeleverd en voorziet ieder deel ervan van een dienstnummer en een volgnummer. Daarmee kan zij aan de ontvangende kant stukken bij de juiste dienst aanbieden en kan die dienst in dit model een complete reservering lezen. De netwerklaag voegt het bestemmingsadres toe. De verbindingslaag maakt een omslag die geldt voor de eerstvolgende etappe. Het fysiek uitzenden van de bits over het medium kun je afzonderlijk bekijken als je bijvoorbeeld de voortplantingstijd onderzoekt.

Voor de verzender gaan de gegevens door deze lagen van taak naar overdracht. Iedere laag krijgt een eenheid van de laag erboven en kan eigen gegevens toevoegen. Deze werkwijze heet **inkapseling**. Bij de ontvanger leest een laag de informatie die voor haar bedoeld is en geeft ze de ingekapselde gegevens aan de laag erboven. Daardoor kunnen de regels voor een reservering gelijk blijven wanneer de verbinding op een traject verandert van een draad naar een ander geschikt medium. De laag die de reservering verwerkt gebruikt een afgesproken dienstverlening van de onderliggende lagen.

De afspraken tussen twee losse apparaten op een gegeven laag moet je onderscheiden van de afspraken tussen twee aangrenzende lagen binnen één apparaat. De eerste afspraken leggen bijvoorbeeld vast wat in het transportveld als dienstnummer geldt. De tweede leggen vast wat in hetzelfde apparaat de netwerklaag van de transportlaag ontvangt en welke resultaten zij later teruggeeft. Je kunt beide afspraken controleren door een concreet bericht te volgen. Markeer wie elk veld schrijft, waar het wordt gelezen en welke beslissing ervan afhangt.

:::example De route naar de uitgifte
Noord stuurt een opdracht naar dienst 4 in Zuid. De netwerkheader draagt adres Zuid. De omslag bij vertrek draagt bestemming Verdeelbalie. Die balie leest eerst de omslag voor haar verbinding en opent daarna het gedeelte met het netwerkadres. In haar tabel hoort bij Zuid een verbinding naar halte Zuid. Ze maakt voor die verbinding een nieuwe omslag met Zuid als buur. Het netwerkadres blijft gericht op Zuid en de transportinformatie houdt dienstnummer 4.

Bij de bestemming leest de ontvanger de laatste omslag en bepaalt hij op basis van het netwerkadres dat het pakket is aangekomen. De transportlaag geeft de inhoud vervolgens door aan dienst 4. Een controle is om de bestemming van iedere etappe en de uiteindelijke dienst apart op te schrijven. Met alleen dienstnummer 4 zou de verdeelbalie nog geen route hebben. Met alleen het gebouwadres zou Zuid nog geen afdeling kunnen kiezen.
:::

{{ exercises: 13-014, 13-015, 13-016, 13-017 }}

## Hoeveel informatie draag je per laag?

Extra velden kosten ruimte. Stel dat een model 4 byte verbindingsinformatie, 10 byte netwerkinformatie en 6 byte transportinformatie toevoegt aan 60 byte inhoud. Op de verbinding komen 80 byte terecht. Het aandeel van de inhoud is $60/80=0{,}75$, dus 75%. Als je 20 byte toevoegt aan een lading die twee keer zo lang is, dalen de extra kosten als aandeel van de totale zending. Bij splitsing over meerdere pakketten maak je de rekening per werkelijk verzonden pakket. Een tekst van 120 byte als twee pakketten van 60 byte vraagt in dit voorbeeld opnieuw 20 byte extra per pakket en houdt hetzelfde nuttige aandeel.

Op één etappe kan een maximale pakketlengte gelden. Als de 80 byte van een pakket niet binnen deze grens vallen, is het nodig eerder te bekijken hoeveel lading beschikbaar blijft na alle afgesproken velden. Bij een maximum van 70 byte kan de verzender in het voorbeeld hoogstens 50 byte inhoud per pakket kwijt, zolang de headers samen 20 byte blijven. Kijk bij deze vraag steeds op welke laag het maximum geldt. Een maximum voor lading geeft een andere uitkomst dan een maximum voor alle bytes op de verbinding.

{{ exercise: 13-018 }}

## Een afspraak tussen makers

Als twee werkplaatsen van fabrikant wisselen, willen ze hun eerdere apparatuur nog kunnen gebruiken. Een gedeelde specificatie kan vastleggen welke velden verplicht zijn en welke versies beide kanten begrijpen. In hetzelfde fictieve netwerk zou een nieuwe versie van het reserveringsbericht een extra tijdsaanduiding kunnen bevatten. Een toetsbare afspraak luidt bijvoorbeeld dat een apparaat met de oude versie een versieaanduiding kan lezen en bij een onbekende versie een voorspelbare foutmelding geeft. Een beheerder kan dan vaststellen welke apparatuur vervanging of een aanpassing nodig heeft.

Spreek voor zo'n geval af welke deelnemers aan de beslissing meedoen. De uitgiftedienst kan de gevolgen voor boekingen uitleggen. De leverancier kan de extra velden en versies documenteren. De werkplaatsen weten welke apparaten lang in gebruik zijn en wat verandering kost. Standaardisering vergt overleg tussen organisaties die op eenzelfde aansluiting, eenzelfde antwoordtermijn of dezelfde interpretatie van een veld moeten kunnen rekenen. Door de afspraken per taak te beschrijven, beoordeel je waar een wijziging integraal nodig is en waar een laag de verandering kan opvangen.
