## Eén computer, verschillende programma's

Een muziekdienst speelt een lied af terwijl een teksteditor wacht op een toetsaanslag. Beide hebben geheugen nodig. Ieder moet met apparaten werken en krijgt af en toe processortijd. Stel dat elke toepassing zelf mocht kiezen welke geheugenplaatsen ze gebruikt en hoe lang ze rekent. Dan zou een fout in de editor het muziekprogramma kunnen hinderen, of zou een berekening die weinig haast heeft invoer onnodig kunnen vertragen. Het **besturingssysteem** biedt diensten om hardware en gegevens te gebruiken en past regels toe wanneer toepassingen met elkaar concurreren. De kern ervan draait met rechten die de processor gewoonlijk aan applicatiecode ontzegt.

:::question Wie mag wachten?
Een vinger drukt op een toets terwijl een fotobewerker een groot beeld verkleint. Beide programma's zouden op dit moment werk kunnen doen. Welk verschil merkt de gebruiker tussen een korte pauze in het verkleinen en een korte vertraging voor elke getypte letter? Welke meetwaarde zou je voor ieder programma kiezen?
:::

Een **proces** is een uitvoering van een programma met een eigen toestand en middelen. Het uitvoerbare bestand kan op de SSD staan terwijl er geen proces actief is. Start je verschillende instanties van hetzelfde programma, dan kunnen ze dezelfde instructiecode delen en toch elk eigen documentgegevens hebben. De toestand van een uitvoering omvat onder meer waar ze gebleven is in het programma, de waarden in registers en tot welke middelen ze toegang heeft. De kernel kan overgangen tussen programma's regelen doordat het onderbreken en hervatten van een uitvoering in software en hardware is voorzien.

{{ exercises: 09-018 }}

## Plannen en hervatten

Een programma dat wacht op invoer kan wachten zonder voortdurend te draaien. Ondertussen zijn andere taken uitvoerbaar. De **scheduler** kiest wat als volgende processortijd krijgt. Op één kern kunnen taken elkaar snel afwisselen. Met meerdere kernen kunnen verschillende taken bovendien op hetzelfde moment instructies uitvoeren. Bij afwisseling op dezelfde kern bewaart het systeem de toestand die nodig is om later terug te keren. Een timer kan de huidige uitvoering onderbreken en de besturing aan de kernel geven. De scheduler heeft dan de gelegenheid om opnieuw te kiezen. De kernel hoeft dus ook een proces dat zelf nergens op wacht alleen gedurende een bepaalde tijd te laten doorgaan.

:::example Van wachtrij naar reactie
Neem één kern met een eenvoudige planning in stukken van 4 ms. Een achtergrondproces heeft nog 12 ms rekentijd nodig en krijgt de kern op tijdstip 0. De interactieve taak komt op tijdstip 1 ms klaar om te rekenen en heeft 2 ms processortijd nodig. Neem aan dat die taak bij het volgende planningsmoment de beurt krijgt en dat wisselen geen tijd kost.

Het eerste tijdvak loopt van 0 tot 4 ms. De interactieve taak wacht daardoor 3 ms en is op 6 ms klaar. Ze was in totaal 5 ms vanaf haar binnenkomst onderweg. Het achtergrondproces heeft na het eerste tijdvak nog 8 ms nodig. Bij deze planning is het pas klaar op 14 ms, twee milliseconden later dan wanneer het alleen zou draaien. Controleer het totaal aan ingezette processortijd. Elke taak heeft haar eigen werk afgemaakt en de kern heeft in dit voorbeeld nergens stilgestaan. Een korter tijdvak kan de eerste wachttijd verminderen. Met een echte wisselkost moet je de extra wissels ook tellen.
:::

{{ exercises: 09-019, 09-020, 09-021 }}

## De grens tussen toepassingen

Een toepassing werkt met adressen alsof ze haar eigen geheugenruimte heeft. De hardware en het besturingssysteem werken samen om zulke **virtuele adressen** toegankelijk te maken voor het juiste proces en te koppelen aan fysieke geheugenplaatsen. Een adres als 4096 kan voor twee processen dus dezelfde schrijfwijze hebben en toch naar verschillende RAM-locaties leiden. Gedeeld geheugen is mogelijk als het expliciet aan beide wordt toegewezen. Toegangsrechten bij die toewijzing bepalen bijvoorbeeld of een proces een stuk kan schrijven, alleen lezen of als instructies kan uitvoeren. Bij een ongeldig verzoek kan het besturingssysteem ingrijpen zonder het geheugen van een ander programma aan dat verzoek prijs te geven.

Een toepassing kan via een **systeemaanroep** een dienst vragen, zoals lezen uit een al geopend bestand of afleveren van gegevens aan een apparaat. De gekozen processorstand en de softwaregrens bepalen welke bewerkingen voor de aanvrager zijn toegestaan. Het besturingssysteem kan controleren of een programma toegang heeft tot het betrokken bestand. Een driver kent de instructies en afspraken die een bepaald apparaat nodig heeft. Het programma kan via een algemene voorziening invoer vragen terwijl de driver zaken afhandelt die voor het apparaat specifiek zijn. In een desktopsysteem zitten verschillende van die voorzieningen over meerdere programma's en bibliotheken verdeeld. Een systeemaanroep en een functieaanroep in een applicatie zijn daardoor ook verschillende momenten: een bibliotheekfunctie kan geheel in de applicatie worden afgewerkt, of uiteindelijk gegevens aan de kernel doorgeven.

:::example Twee keer hetzelfde adres
Een testprogramma P schrijft 9 naar virtueel adres 4096. Testprogramma Q leest virtueel adres 4096. De kernel heeft voor die adresbereiken verschillende fysieke pagina's toegewezen, er is geen gedeelde geheugenruimte en Q had eerder 4 op zijn eigen plek gezet.

Wanneer P schrijft, selecteert de vertaling zijn fysieke geheugenpagina. Wanneer Q leest, kiest de vertaling de pagina voor Q. Q leest dus 4. Controleer het verklarende detail door beide virtuele adressen een andere notatie te geven, bijvoorbeeld 0x1000. De schrijfwijze verandert in beide processen op dezelfde manier, terwijl de vertaling van elk proces van kracht blijft. Om het getal uit te wisselen zouden de programma's bijvoorbeeld een bericht kunnen sturen of een expliciet gedeelde opslagvoorziening kunnen gebruiken.
:::

{{ exercises: 09-022 }}

## Bestanden en apparaten delen

Een bestandssysteem legt onder meer vast hoe een naam verwijst naar opgeslagen gegevens. Het kan afspraken toepassen over wie iets mag lezen of wijzigen. De editor houdt zich bezig met tekstbewerkingen, terwijl de opslagdienst de schrijfhandeling omzet in werk voor apparaat en bestandssysteem. Dat betekent ook dat twee toepassingen die een bestand openen allebei nog steeds een oude versie kunnen tonen als ze hun eigen kopie in geheugen hebben. Als beide willen opslaan, is er een afspraak nodig over versiebeheer of het voorkomen van verlies door overschrijven. De aanwezigheid van een besturingssysteem lost een keuze over de betekenis van twee gelijktijdige bewerkingen niet vanzelf op.

De schaal waarop je observaties doet bepaalt welke verklaring je kunt testen. Kun je in een klein programma een knop indrukken en krijgt elk venster op het juiste moment alleen zijn eigen invoer, dan is er enig bewijs dat de aflevering van gebeurtenissen onder de gekozen omstandigheden werkt. Kun je tegelijkertijd een grote leestaak starten en worden alle vensters traag, dan is een gedeelde hulpbron een hypothese. Het tijdstip waarop de invoer binnenkomt en het tijdstip waarop het betrokken proces daadwerkelijk kan lopen, zijn meetpunten die de twee verklaringen helpen scheiden.

{{ exercises: 09-023 }}
