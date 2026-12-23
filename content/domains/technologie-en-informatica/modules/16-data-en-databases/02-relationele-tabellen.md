## Bepaal wat één rij betekent

Je opent een bestand uit het meetnet en ziet twee rijen met de naam Oost. In de eerste staat een peil van 20 mm, in de tweede staat 10 mm. Gaat het om twee bakken met dezelfde naam, twee metingen aan één bak of een verbeterde invoer? Het verschil bepaalt of je de waarden afzonderlijk gebruikt, middelt of slechts de laatste waarde bewaart. Je kunt deze vraag pas beantwoorden als je weet wat de maker als rij heeft gekozen.

:::question Hetzelfde voorwerp, andere rij
Je wilt na één maand zowel het laatste peil per bak als alle mislukte meetpogingen kunnen opzoeken. Kun je iedere bak één rij geven en bij iedere meetpoging de vorige waarde overschrijven? Schets wat je dan nog kunt achterhalen.
:::

Een **tabel** heeft kolommen met afgesproken betekenissen en rijen die één soort feit vastleggen. Voor een tabel met bakken geef je één rij aan iedere bak. Voor een tabel met meetpogingen geef je iedere poging een rij, inclusief geplande pogingen waarvoor wel een pogingrij maar geen bruikbare peilwaarde bestaat. De afspraak over één rij heet ook het **detailniveau**. Alleen als dat niveau bij de vraag past, kun je rijen op een zinvolle manier tellen. Twaalf bakrijen betekenen twaalf geregistreerde bakken. Twaalf rijen in de tweede tabel betekenen twaalf meetpogingen, eventueel aan één bak.

:::example Van overzicht naar tabellen
Een kweker bewaart vier peilen per bak voor drie bakken. Per bak zijn de code en de naam vast. Een lang overzicht met één rij per peil heeft 3 × 4 = 12 rijen. Daarin staat elke baknaam vier keer. Splits je het overzicht, dan bewaart de tabel met bakken 3 naamvelden. De tabel met pogingen behoudt alle 12 rijen met daarin een bakcode. Bij een gewijzigde schrijfwijze hoef je één naamcel aan te passen in plaats van vier. Controleer het ontwerp door alle peilen opnieuw naast de bijbehorende naam te zetten. Krijg je voor elke poging precies één naam, dan ging er door de splitsing geen naam-peilcombinatie verloren.
:::

{{ exercises: 16-003, 16-004, 16-005 }}

## Sleutels en regels voor verwijzingen

Een **primaire sleutel** is de aangewezen kolom of combinatie van kolommen waarmee je elke rij uniek identificeert. Twee bakken kunnen dezelfde roepnaam hebben. Met de codes B01 en B02 blijven het verschillende bakken. Voor alle metingen aan B01 is een pogingcode nodig, of bijvoorbeeld een combinatie van bakcode en tijdstip als er gegarandeerd hooguit één poging per bak per tijdstip bestaat. Die laatste voorwaarde is een ontwerpbeslissing. Als je een tweede poging op hetzelfde minuutmerk wilt kunnen bewaren, volstaat zo'n combinatie niet.

Een **vreemde sleutel** verwijst hier naar een bestaande rij in een andere tabel. Elke poging draagt de bakcode van de bak waar de poging plaatsvond. De code B01 kan dus in een groot aantal pogingrijen terugkomen. Omgekeerd mag iedere poging volgens deze opzet maar naar één bak verwijzen. Een bak hoeft nog geen poging te hebben. Denk aan een nieuwe bak die pas volgende week in gebruik komt. Samen vormen de twee tabellen een één-op-veelrelatie.

De pijl in het schema loopt van de verwijzing bij de poging naar de rij waar de naam van de bak staat. De term relatie in het relationele model duidt op de formele tabelstructuur. In het dagelijks gebruik spreek je ook van de relatie tussen twee tabellen, bijvoorbeeld omdat een poging een bakcode bevat die in de tabel met bakken bestaat.

![Twee pogingen verwijzen met dezelfde bakcode naar één rij met de baknaam.](/images/technologie-en-informatica/m16-bakken-en-pogingen.svg "Twee pogingen verwijzen naar de primaire sleutel van één bak.")

:::example Een ontbrekende bestemming
Een import bevat poging 51 voor bak B99. In de tabel met bakken staan B01, B02 en B03. Volgens de bestaande registratie is B99 geen bekende code. Met de regel voor de vreemde sleutel ziet de database die verwijzing als ongeldig en kun je de import onderzoeken. Misschien was B99 een verkeerd gelezen opschrift. Misschien was de bak nieuw en is de rij voor B99 nooit aangemaakt. Beide oorzaken geven dezelfde melding, maar vragen om verschillende correcties. Raadpleeg de bron voordat je een code wijzigt of toevoegt.
:::

{{ exercises: 16-006, 16-007, 16-008 }}

## Herhaling van gegevens en verandering door de tijd

De scheiding tussen bak en poging helpt omdat de naam bij de bak hoort. Een vlak bestand met alle namen op iedere pogingrij is aanvankelijk makkelijk te openen. Je leest de naam meteen naast het peil. Bij een gezamenlijke naamswijziging kan hetzelfde bestand echter zowel de oude als de nieuwe spelling bevatten. Lijsten die op de naam groeperen kunnen één bak dan als twee bakken behandelen. De eerste afweging is hoeveel gelijktijdige wijzigingen je verwacht en of gebruikers dezelfde lijst met geldige bakken nodig hebben.

Splitsen heeft ook kosten. Voor een overzicht van namen en peilen voeg je de tabellen bij het opvragen weer samen. De code moet in beide tabellen dezelfde betekenis hebben en de gebruiker moet kunnen herkennen dat bijvoorbeeld de kolommen bakcode en code naar hetzelfde object verwijzen. Voor een kleine, bevroren export waarop iemand eenmalig een verkennende grafiek maakt, kan een vlak overzicht juist handig zijn. Als de ontvanger zelfstandig conclusies moet kunnen trekken, stuur je de definities, de selectieperiode en het niveau van de rijen mee.

Ook in een gesplitst model kun je oude gegevens verkeerd interpreteren. Een bak met code B02 wordt verplaatst van de kas naar het open veld. Als je in de baktabel uitsluitend de huidige locatie bewaart, krijgt een reconstructie van oude meetresultaten het label open veld. Voor een rapport over de actuele inventaris klopt die koppeling. Bij trends per oorspronkelijke locatie moet een poging verwijzen naar de locatie zoals die toen gold. Je kunt locatie per poging vastleggen, een aparte locatiegeschiedenis raadplegen of een vaste plaatscode aan ieder meetpunt geven en bakbewegingen apart bijhouden. Bepaal welke identiteit je volgt: het fysieke object of het meetpunt op een plaats.

## Meerdere koppelingen vragen om een eigen feit

Soms past een vreemde sleutel aan één kant niet. Iedere meetcampagne kan meerdere bakken volgen en iedere bak kan deelnemen aan meerdere campagnes. Stop je een door komma's gescheiden lijst met campagnecodes in de baktabel, dan moet je die lijst ontleden bij elke vraag over een afzonderlijke campagne. Met een tabel voor deelnames heeft iedere combinatie van campagnecode en bakcode haar eigen rij. Elke kolom verwijst naar de bijbehorende basistabel. Samen kunnen de codes de primaire sleutel zijn, mits deelname per campagne en bak hooguit eenmaal geregistreerd wordt.

Die extra tabel bewaart een eigen soort feit: de bak doet mee aan een bepaalde campagne. In dezelfde rij kan staan sinds welke datum die bak meedoet. Een startdatum hoort bij de combinatie als ze per campagne én bak kan verschillen. Als een bak na een onderbreking twee keer in dezelfde campagne kan instromen, vraagt het detailniveau om een apart identificerend veld of een afgesproken periode in de sleutel. Ga vóór het kiezen van een sleutel na welke herhalingen binnen het model geldig zijn.

:::example Van mogelijke naar werkelijke koppelingen
Een proef heeft 5 campagnes en 8 bakken. Als iedere bak aan iedere campagne deelneemt, zijn er 5 × 8 = 40 verschillende paren mogelijk. De lijst met werkelijke deelnames telt maar 14 rijen. De ontbrekende 26 paren zijn geen mislukte metingen. Ze betekenen dat de combinatie in deze registratie geen deelname heeft. De controle begint in de juiste tabel. Gebruik de baktabel voor het aantal bakken, de deelnametabel voor het aantal deelnames en de pogingentabel voor het aantal pogingen.
:::

{{ exercises: 16-009 }}
