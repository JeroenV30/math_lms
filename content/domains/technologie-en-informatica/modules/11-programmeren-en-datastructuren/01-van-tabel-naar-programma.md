## Een rekenplan op papier

In *Scientific Memoirs*, deel 3, staat een uitvouwbare tabel die bij aantekening G van Ada Lovelace hoort. De tekst verscheen in 1843 in Londen, als onderdeel van haar Engelse vertaling van een artikel van Luigi Federico Menabrea over de Analytical Engine van Charles Babbage. Een exemplaar met die tabel berust bij Magdalen College Libraries and Archives in Oxford onder signatuur Daubeny 90. Dit is een [digitale scan van het tijdschriftdeel](https://archive.org/details/scientificmemoir03memo).

In de tabel zie je genummerde bewerkingen, symbolen voor plaatsen waar waarden staan en aanduidingen voor groepen bewerkingen die worden herhaald. Lovelace gebruikt dat schema om te beschrijven hoe de ontworpen machine getallen van Bernoulli zou kunnen berekenen. De tabel laat zien wat tijdens de berekening zou veranderen. De volledige Analytical Engine is in die periode ongebouwd gebleven. Het document beschrijft dus een ontworpen uitvoering.

:::question Welke waarde moet je bewaren?
Je houdt voor een buurtmaaltijd het aantal bestelde porties bij. Je krijgt per tafel een getal door. Welke gegevens moet je bijhouden als je alleen het totaal wilt weten? En welke extra gegevens heb je nodig als je naderhand per tafel wilt kunnen uitleggen waar het totaal vandaan komt?
:::

Dezelfde zorg die je in Lovelace' tabel ziet, helpt bij het ontwerpen van die telling. Je moet weten welke informatie er op een bepaald moment beschikbaar is, welke stap er volgt en wat je van eerdere stappen nodig hebt. Bij een telling uit het hoofd kun je veel beslissingen onderweg nemen. Een programma moet die beslissingen vooraf vastleggen. Wanneer twee tafels allebei acht porties bestellen, moet het programma beide bestellingen verwerken. Wanneer een tafel een bestelling wijzigt, moet duidelijk zijn of een nieuwe waarde de oude vervangt of erbij komt.

## Bepalen wat het programma belooft

Een opdracht als ‘tel de bestellingen’ laat belangrijke vragen open. Misschien spreekt de keuken over bestelregels en de zaal over porties. Eén bestelregel kan zes porties bevatten. Een uitslag van acht kan daardoor twee heel verschillende dingen betekenen. Formuleer de uitvoer zo precies dat iemand aan tafel het resultaat met de hand kan controleren. Bijvoorbeeld: geef de som van de aantallen porties in de bestelregels voor deze maaltijd.

Daarna bepaal je de invoer. In de eerste versie krijgt het programma een reeks gehele aantallen, elk nul of hoger. Elke positie staat voor één bestelregel. Een bestelling met nul porties telt nul mee. Bij een lege reeks is het totaal nul. Een negatieve hoeveelheid zou bijvoorbeeld een correctie kunnen aanduiden, maar dan zijn er aanvullende regels nodig. Voor deze versie spreken we af dat correcties al zijn verwerkt wanneer de keuken de reeks ontvangt.

Dit onderscheid tussen invoer en uitvoer levert een controleerbare afspraak op. Twee mensen kunnen verschillende programma's schrijven en per afgesproken invoer hetzelfde resultaat verwachten. Omgekeerd kan een programma alle voorbeeldwaarden goed optellen en toch de verkeerde vraag beantwoorden. Als de keuken per gerecht een aantal nodig heeft, ontbreken de namen van de gerechten. Een rekenfout zoek je in de uitvoering. Een ontbrekend onderscheid zoek je in de manier waarop het probleem is beschreven.

## Een toestand zichtbaar maken

Stel dat de keuken achtereenvolgens 4, 7 en 2 porties doorgegeven krijgt. Na de eerste regel moet het tussentotaal 4 zijn. Na de tweede staat er 11. Na de derde staat er 13. Een naam als `totaal` verwijst tijdens die berekening achtereenvolgens naar verschillende waarden. In een programma heet zo'n naam een variabele. Bij het doorlopen van de regels verandert de waarde waarnaar die naam verwijst.

:::example Van drie bestelregels naar één totaal
De invoer bestaat uit drie gehele aantallen. De uitvoer is één getal in porties. Vóór de eerste regel is de bijdrage van de verwerkte regels 0 porties. Tel daarna 4 porties op, dan 7 en dan 2. Het resultaat is 13 porties. Elke regel komt één keer aan bod. Omdat alle aantallen minimaal nul zijn, kan geen volgende regel het totaal laten dalen.

| Verwerkte regel | Totaal in porties |
| --- | ---: |
| Geen | 0 |
| Eerste | 4 |
| Tweede | 11 |
| Derde | 13 |
:::

Die controletabel bevat een belangrijk ontwerpidee. Op elk moment hoort het tussentotaal de som te zijn van precies de regels die al aan bod zijn gekomen. Deze afspraak blijft waar wanneer je één correcte stap uitvoert. Daardoor kun je voor vijf regels dezelfde redenering gebruiken als voor drie. In de volgende les ga je zulke afspraken gebruiken om fouten in een lus gericht te lokaliseren.

## Kiezen welke informatie je vastlegt

Als de keuken achteraf aantallen per tafel nodig heeft, kun je in een lijst extra velden per regel opnemen. Als je vervolgens moet kunnen zien welke tafels bij dezelfde groep horen, is een indeling in groepen nuttig. En als je wilt weten welke combinaties van tafels één gezamenlijke bestelling kunnen ophalen via meerdere mogelijke routes door de zaal, telt de onderlinge verbinding tussen punten. Elk ontwerp maakt bepaalde informatie rechtstreeks zichtbaar.

Een **datastructuur** legt vast hoe gegevens bij elkaar horen en welke handelingen je erop kunt uitvoeren. Bij een lijst telt de positie. Bij een boom telt de plaats binnen een hiërarchie. Bij een graaf tellen de verbindingen met andere knopen. Met **abstractie** spreek je af welke eigenschappen een deel van het programma mag gebruiken. Een totaalberekening kan bijvoorbeeld een lijst van aantallen verwachten en hoeft dan niets te weten over de kleuren, namen of vorm van de tafels.

Bij het opdelen van een programma komt dezelfde vraag steeds terug. Welke zaken moeten samen veranderen en welke wijzigingen moeten plaatselijk blijven? Wanneer de zaal een nieuwe naam voor een tafel kiest, hoort de rekenregel voor het totaal ongewijzigd te werken. Die scheiding maakt het gedrag gemakkelijker te testen, omdat je de berekening kunt uitproberen met drie getallen in plaats van een volledige zaalindeling.

## Wat je gaat ontwerpen

Je vertaalt eerst een doorlopende telling naar variabelen, voorwaarden en lussen. Vervolgens leg je één taak vast als functie. Recursie maakt het mogelijk om dezelfde taak op kleinere delen toe te passen, bijvoorbeeld op elke afdeling binnen een grotere indeling. Daarna onderzoek je hoe de keuze tussen een lijst, boom en graaf doorwerkt in de vragen die je eenvoudig kunt beantwoorden. In het practicum maak je die keuze voor een buurtbibliotheek en toets je je ontwerp met kleine voorbeelden waarvan je de uitkomst vooraf kunt bepalen.

{{ goals }}

{{ glossary }}
