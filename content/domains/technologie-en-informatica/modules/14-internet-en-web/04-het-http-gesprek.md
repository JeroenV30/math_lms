## De vraag van de browser

Een browser vraagt het fictieve buurtarchief om een rooster. Dat gebeurt nadat de browser het adres heeft gevonden en een verbinding kan gebruiken. Browser en server spreken HTTP. In het gesprek heet de kant die een verzoek stuurt de *client*. De kant die erop antwoordt heet de *server*. Dat zijn rollen in het gesprek. Een programma dat een lokale website aan een browser aanbiedt, kan tegelijkertijd zelf als client informatie ophalen bij een andere dienst. De rol hangt af van de richting van het verzoek.

:::question Een verhuist bordje
De publicatie van het rooster is naar een nieuw pad verhuisd. Een bezoeker heeft nog een bladwijzer naar het oude pad. Welke informatie zou een server terug moeten sturen om de browser de kans te geven de nieuwe plaats te vinden?
:::

Bij een eenvoudig verzoek heeft de browser een methode nodig om aan te geven welke handeling gevraagd wordt. Met GET vraagt hij een representatie van de bron op. Een webadres geeft bijvoorbeeld de naam `archief.example` en het pad `/rooster`. In zijn verzoek kan de browser ook aanvullende gegevens sturen. Zulke velden in een HTTP-bericht heten *headers*. Denk aan een voorkeur voor een taalversie als de dienst daarop ingericht is. Bij sommige methoden draagt het bericht ook een inhoud mee, bijvoorbeeld formuliergegevens wanneer iemand het formulier verstuurt. Dan kan POST passend zijn. Het serverprogramma beslist vervolgens welke actie bij het verzoek hoort, afhankelijk van zijn ontwerp.

Een bron en een representatie zijn verwante begrippen. De bron kan het rooster van een buurthuis zijn. Als de bezoekers verschillende talen gebruiken, kan de dienst onder één adres versies met de uitleg in verschillende talen leveren. Op twee opeenvolgende dagen kan de representatie veranderen terwijl het adres gelijk blijft. Zo kan een naam naar iets duurzaams verwijzen terwijl de bytes die de client ontvangt per situatie variëren.

{{ exercises: 14-016, 14-017 }}

## Het antwoord lezen

Een HTTP-antwoord bevat een statuscode waarmee de server de uitkomst van het verzoek aanduidt. De succescode 200 past bij een normaal antwoord op een geslaagde GET. Bij een permanente verhuizing kan de server 301 gebruiken en met het veld `Location` de nieuwe plaats aanwijzen. De browser kan die plaats volgen door een volgend verzoek te sturen. Bij 404 meldt de server dat de gevraagde bron niet gevonden is of dat hij haar bestaan niet kenbaar maakt. Een browser die een 404 ontvangt, heeft dus al voldoende contact gemaakt om een HTTP-antwoord te krijgen. Ook een foutpagina kan HTML bevatten. De inhoud legt dan in begrijpelijke taal uit wat de dienst heeft gemeld.

:::example Een omleiding volgen
Een bezoeker vraagt `https://archief.example/rooster`. De server stuurt 301 met `Location` naar `https://archief.example/agenda`. De browser volgt in het model de verwijzing automatisch. Hij stuurt een tweede GET, nu voor `/agenda`, en ontvangt 200 met het document. Tel één verzoek en één antwoord voor de verhuisaanduiding en een tweede paar voor de agenda. Omdat de naam gelijk blijft en de verbinding hergebruikt kan worden, hoef je voor dit model geen tweede DNS-zoekactie of nieuwe verbinding te tellen. Het extra wachten komt hier voort uit de afhankelijkheid. Het tweede verzoek start nadat de browser het eerste antwoord heeft gelezen.
:::

{{ exercises: 14-018, 14-019 }}

## Van een antwoord naar een pagina

Een HTML-document kan verwijzen naar een stijlblad, afbeeldingen en andere documenten. Na ontvangst begint de browser de HTML te verwerken. Treft hij een verwijzing naar een stijlblad aan dat hij nodig heeft, dan kan hij dat bestand apart opvragen. Dezelfde dienst kan dus verschillende antwoorden leveren om één pagina te tonen. Een bezoeker die pas maanden later dezelfde bladwijzer opent, kan onder de oude URL een nieuwe structuur aantreffen, bijvoorbeeld een pagina die op een klein scherm de agenda zonder decoratieve afbeelding kan laten zien.

Het aantal verzoeken en het aantal verzonden bytes zijn verschillende grootheden. Vier kleine bestanden kunnen met minder dataverkeer samen aankomen dan één grote afbeelding. Toch kunnen de vier bestanden extra wachttijd veroorzaken als ze pas één voor één ontdekt worden. Omgekeerd kan een groep onafhankelijke bestanden tegelijk worden opgevraagd. Ze moeten dan mogelijk wel dezelfde beperkte verbinding delen. Of een ontwerp met meer bestanden langzamer is, hangt daardoor zowel af van de totale grootte als van de afhankelijkheden tussen verzoeken.

:::example Wat draagt bij aan de grootte?
Een startpagina bevat 18 kB HTML, een stijlblad van 12 kB en een illustratie van 70 kB. In het model komen ze alle drie van de server en tellen we alleen de antwoordinhoud. Dan komt er 100 kB aan inhoud binnen. Tussen bezoeken wordt het stijlblad geldig bewaard in de browsercache. De volgende keer zijn HTML en illustratie nog nodig, samen 88 kB. Omdat het stijlblad 12 kB van de eerste 100 kB beslaat, daalt het aantal ontvangen kilobytes in dit model met 12%. Controleer de berekening door de tweede hoeveelheid weer bij het bewaarde deel op te tellen.
:::

{{ exercises: 14-020 }}

## Actuele inhoud en een leesbare eerste versie

Een HTTP-cache bewaart antwoorden die volgens de afspraken opnieuw gebruikt mogen worden. Daarmee gaat het om een andere vraag dan bij de DNS-cache. Een HTTP-cache beoordeelt of een eerder ontvangen antwoord bij een later verzoek past en nog bruikbaar is. De DNS-cache bewaart tijdelijk records om applicaties bijvoorbeeld een adres bij een naam te kunnen geven. Een correct adres kan dus samengaan met een eerder bewaarde pagina. De beheerder die vaak kritieke wijzigingen publiceert, moet overwegen hoeveel vertraging tussen publiceren en lezen aanvaardbaar is. Een nieuwe versie van een illustratie die zelden verandert heeft vermoedelijk een andere eis.

Denk voor het ontwerpen ook na over het moment waarop een gebruiker voldoende weet om te handelen. Een bezoeker kan al geholpen zijn zodra de volgende openingstijd verschijnt. Zodra het beeld of de uitgebreide toelichting volgt, krijgt die bezoeker meer context. Het onderscheid bepaalt welke bestanden de start van het werk blokkeren. Wie in een model een kleine basispagina eerst levert, kan zowel de tijd tot bruikbare informatie als de tijd tot alle inhoud berekenen. Dat geeft een nauwkeuriger vergelijking dan alleen de tijd tot de laatste byte.

{{ exercises: 14-021, 14-022 }}
