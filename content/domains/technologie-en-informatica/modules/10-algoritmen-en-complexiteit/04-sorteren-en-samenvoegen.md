## Eerst bepalen wat geordend betekent

Een herstelatelier heeft werkbonnen met een ontvangstdatum, een afdeling en een uniek nummer. De baliemedewerker wil bonnen op nummer terugvinden. Voor de werkplaats is het praktischer als de oudste bon bovenaan staat. De vraag ‘sorteer de bonnen’ is pas precies genoeg nadat je vastlegt welke eigenschap je als sleutel gebruikt. Een vergelijking van twee bonnen kijkt voor die opdracht naar de gekozen sleutel. Als beide sleutels gelijk zijn, kun je ook voorschrijven wat de procedure met hun volgorde doet.

:::question Wat bewaar je van het origineel?
Twee bonnen met dezelfde datum zijn in de volgorde A, B ingevoerd. Mag de gesorteerde uitvoer ze als B, A teruggeven? Bedenk een situatie waarin de keuze gevolgen heeft voor de uitvoering van het werk.
:::

Een sortering levert alle invoergegevens precies één keer per oorspronkelijk voorkomen terug, geordend op de sleutel. Als je in een lijst van bonnen alleen de datums overhoudt, kun je de volgorde van de datums wel controleren, maar heb je de bonnen verloren. Een **stabiele sortering** bewaart bovendien de onderlinge invoervolgorde van gelijke sleutels. Dat is bijvoorbeeld handig wanneer de bonnen al op aankomsttijd liggen en je ze vervolgens op afzonderlijke datums groepeert. Eenzelfde bon meerdere keren in de invoer is een ander vraagstuk. Sorteren verwijdert vanzelf geen dubbel geregistreerde bonnen.

{{ exercises: 10-015 }}

## Steeds één bon invoegen

Een procedure voor een kleine stapel begint met de eerste bon als geordend deel. Je neemt vervolgens steeds de eerstvolgende bon en zoekt van rechts naar links waar die in het geordende deel hoort. Waarden groter dan de nieuwe schuif je één plaats op. Zodra je een kleinere of gelijke bon bereikt, zet je de nieuwe bon onmiddellijk erna. Raak je voorbij het begin, dan wordt de nieuwe bon de eerste. Deze werkwijze heet invoegsortering. Het geordende deel groeit elk rondje met één bon, dus het kan nooit meer rondjes maken dan er bonnen zijn. Voor nul of één bon is het werk al klaar.

Na ieder rondje is het geordende deel oplopend én bevat het precies de bonnen die je tot dat moment hebt opgenomen. Die invariant maakt de overgang controleerbaar. Door gelijke waarden bij het schuiven te laten staan, komt de nieuwe bon na de eerdere gelijke. Wil je het aantal sleutelvergelijkingen tellen, neem dan ook de vergelijking mee die vaststelt dat je kunt stoppen. Een controle dat er nog een positie links is, is in dit telmodel geen sleutelvergelijking. Een verschuiving is weer een afzonderlijke handeling.

:::example Vergelijken is iets anders dan schuiven
Sorteer de sleutels 7, 2, 5, 6 in oplopende volgorde. Eerst staat alleen 7 in het geordende deel. Vergelijk 2 met 7 en schuif 7 op. Het deel wordt 2, 7 na 1 vergelijking. Voor 5 bekijk je eerst 7 en daarna 2. Het deel wordt 2, 5, 7 na 2 extra vergelijkingen en 1 extra verschuiving. Voor 6 bekijk je 7 en 5. Dan eindig je met 2, 5, 6, 7. Je telt 5 sleutelvergelijkingen en 3 verschuivingen. Het resultaat behoudt de vier sleutels. De 7 stond eerder voor drie kleinere waarden en is voor elk daarvan een keer opgeschoven.
:::

De invoervolgorde doet ertoe. Bij een al oplopende stapel van $n\ge1$ bonnen volgt per invoeging één vergelijking en geen verschuiving. Staat de stapel van verschillende sleutels strikt dalend, dan heeft de nieuwe bon telkens de kleinste sleutel. Bij het invoegen van de tweede bon schuif je er 1 op, bij het invoegen van de derde 2 en bij de laatste $n-1$. De som is $n(n-1)/2$ sleutelvergelijkingen. Je kunt die som begrijpen als het aantal verschillende paren bonnen: elke nieuwe bon ontmoet alle bonnen die haar voorafgingen.

{{ exercises: 10-016, 10-017, 10-018 }}

## Geordende rijen samenbrengen

Een atelier ontvangt twee lijsten die elk al op datum staan. Je kunt de eerste nog ongebruikte bon van iedere lijst vergelijken en de oudste toevoegen aan de uitvoer. De rest van de eigen lijst komt later of op dezelfde dag. Daardoor weet je dat de gekozen bon ook vóór iedere nog ongebruikte bon aan de andere kant mag staan. Zodra één rij leeg is, voeg je de overblijvende rij in haar huidige volgorde toe. Daarvoor hoef je geen sleutels meer te vergelijken. Bij gelijke waarden kies je de linkerbon eerst als de linkerrij eerder uit de invoer kwam dan de rechterrij en je stabiliteit wilt behouden.

:::example Van twee lijsten naar één
Voeg de geordende rijen 2, 9 en 4, 8, 12 samen. Vergelijk 2 met 4 en neem 2. Vergelijk 9 met 4 en neem 4. Vergelijk 9 met 8 en neem 8. Vergelijk 9 met 12 en neem 9. De linkerrij is nu leeg en 12 kan aansluiten. Dit kost 4 sleutelvergelijkingen voor 5 waarden. Na iedere vergelijking is minstens één waarde verwerkt. Daarom kunnen voor samen $n\ge1$ waarden hoogstens $n-1$ vergelijkingen nodig zijn, want voor het slot is er nog maar één mogelijke waarde over.
:::

{{ exercises: 10-019, 10-020 }}

## Opdelen om te kunnen samenvoegen

Samenvoegsortering maakt zelf de twee geordende rijen die ze nodig heeft. Splits de invoer in twee zo gelijk mogelijke delen en pas dezelfde werkwijze op elk deel toe. Een rij met hoogstens één element is al geordend. Voeg de geordende resultaten daarna samen. Met acht bonnen krijg je op het onderste niveau vier rijtjes van twee, vervolgens twee rijen van vier en ten slotte één rij van acht. Het aantal rijen daalt terwijl de totale omvang per niveau acht blijft.

In de eenvoudige variant schrijf je het resultaat van een samenvoeging naar tijdelijke opslag. Bij invoegsortering kun je vaak bonnen in de bestaande lijst verschuiven en alleen de bon bewaren die je op dat moment invoegt. Dat verschil weegt mee bij de keuze. Een tweede afweging is hoe de invoer ontstaat. Bij losse bonnen die gedurende de dag binnenkomen, kan invoegen in een al bijna geordende kleine stapel voldoende zijn. Bij grote, onregelmatig aangeleverde partijen biedt de begrensde hoeveelheid werk per niveau een voordeel. In de volgende les maken we die begrenzing kwantitatief.

{{ exercises: 10-021 }}
