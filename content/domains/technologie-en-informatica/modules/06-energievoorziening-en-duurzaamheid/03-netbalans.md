Een netbeheerder krijgt een productieraming voor de komende avond. Over de hele dag is aan energie genoeg voorzien. In het eerste avondblok valt de zonproductie echter terug terwijl koken, verlichting en vervoer tegelijkertijd elektriciteit vragen. Of de raming bruikbaar is voor de operatie hangt af van wat er in dat avondblok beschikbaar is.

## Balans per tijdvak

:::question De juiste uren
Een lokaal net heeft vier uur achter elkaar een vraag van 10 MW. De enige vooraf ingeplande centrale levert 15 MW in de eerste twee uur en 5 MW in de laatste twee. Hoeveel megawattuur wordt geproduceerd over alle vier uren? Wanneer heeft de beheerder een middel nodig om bij te sturen?
:::

Schets eerst rond welk gebied of welke installatie je rekent. Aanvoer van buiten telt als invoer. Levering aan een ander gebied telt als uitvoer. Een batterij die ontlaadt, levert vermogen aan het net, terwijl laden aan de kant van de vraag staat. Verliezen in de leidingen binnen het gekozen gebied vragen extra productie. In een tijdvak waarin vraag en aanbod als constant of gemiddeld worden beschouwd, moet de som van alle toevoer gelijk zijn aan de som van afname, laden, uitvoer en verliezen. Controleer de balans met alle termen in dezelfde eenheid.

![Schematische vermogensbalans met centrale, invoer en ontladen aan de toevoerzijde en vraag, laden, uitvoer en verliezen aan de afnamezijde.](/images/technologie-en-informatica/m06-vermogensbalans.svg "Vermogensstromen in één tijdvak. De pijlen tonen de boekhoudrichting binnen de gekozen systeemgrens.")

Noem het verschil tussen toevoer en afname het saldo. Een positief saldo geeft een overschot dat je kunt exporteren, opslaan of voorkomen door opwekking terug te regelen. Een negatief saldo geeft een tekort dat extra productie, invoer, ontladen of een kleinere afname vraagt. Wanneer een oefening de term *tekort* gebruikt, geven we de grootte daarvan als positief getal. Zo blijft de interpretatie van een minteken in een tabel duidelijk.

:::example Een afsluitbare verbinding
Voor één uur zijn in een fictieve regio 22 MW lokale opwekking en 5 MW invoer beschikbaar. De afnemers vragen 23 MW, er is 1 MW transportverlies en een buurregio krijgt 4 MW uitvoer. Opslag staat stil. De totale toevoer is 27 MW en de totale afname 28 MW. Het tekort is dus 1 MW. Als de uitvoer volgens contract terug mag naar 3 MW, daalt de totale afname tot 27 MW. Die ingreep herstelt de vermogensbalans. Voor de buurregio betekent ze dat daar een vervangende levering van 1 MW nodig is, tenzij die regio haar vraag kan verminderen.
:::

{{ exercises: 06-009, 06-010 }}

## Van een vermogensgat naar ontbrekende energie

De ernst van een gat in de planning heeft twee kanten. De grootte bepaalt welk vermogen inzetbaar moet zijn. De duur bepaalt hoeveel energie de oplossing moet kunnen leveren. Een vraagstuk met verschillende blokken los je op door elk gat eerst als vermogen te vinden. Daarna vermenigvuldig je elk tekort met de duur van dat blok. Tel bij een vraag naar totale ongeleverde energie alleen de blokken met een tekort op. Een overschot telt pas als hulp voor een ander blok als er een werkende route door opslag of uitwisseling is vastgelegd.

:::example Een tekort met wisselende duur
Een gebied komt zonder invoer en opslag een half uur 8 MW tekort en daarna twee uur 3 MW. Neem aan dat beide tekorten in hun blok constant zijn. De eerste ontbrekende energie is 4 MWh, de tweede 6 MWh. Samen ontbreekt 10 MWh en het hoogste vereiste vermogen is 8 MW. Een reserve van 4 MW met een toereikende brandstofvoorraad helpt in beide blokken, maar laat in het eerste blok nog 4 MW ongedekt. Daar ontbreekt na inzet van de reserve nog $4\ \text{MW}\cdot 0{,}5\ \text{h}=2\ \text{MWh}$.
:::

Transport heeft eveneens een tijds- en plaatsgebonden grens. Bij een verbinding die maximaal 5 MW in de invoerrichting kan doorlaten, kan een regio 10 MWh invoeren in twee uur als de buurregio het vermogen onafgebroken beschikbaar heeft. Vraagt diezelfde hoeveelheid in één uur om levering, dan kan de verbinding in dat uur hoogstens 5 MWh doorlaten. Binnen een regio kan een vergelijkbaar knelpunt ontstaan: een producent heeft nog vermogen beschikbaar, maar de kabel naar een bepaald bedrijventerrein zit aan zijn grens. Het regionale saldo kan dan nul zijn zonder dat het transportplan uitvoerbaar is.

{{ exercises: 06-011, 06-012 }}

## Frequente meting en terugkoppeling

Een planningsschema per uur is handig voor het tellen van energie. Op een echt wisselstroomnet verstoort een onverwachte uitstap van een generator of een snelle lastverandering de vermogensbalans direct. Draaiende machines die synchroon aan het net gekoppeld zijn, kunnen bij een plotseling tekort eerst een deel van hun bewegingsenergie afstaan. Hun toerental daalt daarbij, wat samenhangt met een lagere netfrequentie. Bij een overschot gebeurt het omgekeerde. De netfrequentie is daardoor een snel signaal van onbalans binnen een synchroon gebied.

Regelingen sturen op basis van metingen het gerealiseerde vermogen of gebruik bij. Een batterij met een geschikte regeling kan bijvoorbeeld extra vermogen leveren bij een frequentiedaling. Een kortstondige respons koopt tijd voor middelen die langer kunnen leveren of meer tijd nodig hebben om hun inzet te wijzigen. Het effect hangt af van wat al beschikbaar is, hoeveel ruimte binnen de vermogenslimieten overblijft en hoe lang de energiereserve meegaat. Achter een getal in de planning gaat dus een volgorde schuil: afwijking opmerken, kort reageren, een houdbare inzet overnemen en de reserve weer beschikbaar maken.

{{ exercises: 06-013, 06-014 }}

## Plannen met foutmarges

Wind, instraling en vraag zijn vooraf slechts bij benadering bekend. Een verwarmingspiek kan hoger uitvallen als de ochtend kouder wordt dan voorspeld. Een importcontract verzekert alleen levering binnen de beperkingen van dat contract en het net. Een bedrijf dat vraag kan uitstellen, heeft soms een uiterste termijn. Een bruikbare reservebeschrijving bevat daarom minstens vermogen, reactietijd en leveringsduur.

:::example Reserve voor een koude avond
Een model met tijdvakken van één uur verwacht 48 MW vraag. Lokale opwekking levert 46 MW en een buur levert de resterende 2 MW via een verbinding van maximaal 3 MW. Stel dat de vraag onverwacht 51 MW wordt, dat de lokale productie gelijk blijft en dat de buur nog 1 MW kan bijleveren. Dan kan invoer toenemen tot 3 MW. De resterende 2 MW moet elders vandaan komen. Bij één uur afwijking gaat het om 2 MWh. Een batterij die onmiddellijk 2 MW kan leveren en voldoende bruikbare energie bevat, past bij dit uur. Bij meerdere koude uren moet je opnieuw naar de energievoorraad of naar een langer beschikbare bron kijken.
:::

{{ exercises: 06-015, 06-016 }}
