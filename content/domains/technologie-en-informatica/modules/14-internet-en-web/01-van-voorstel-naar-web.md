## Een voorstel dat zelf een web tekent

Op het voorblad van *Information Management: A Proposal* staat een tekening met woorden die door lijnen met elkaar verbonden zijn. Een knooppunt stelt het document zelf voor. Ergens anders staat de naam van de maker, Tim Berners-Lee, met het verband dat hij het document schreef. Het voorstel ontstond in maart 1989 bij CERN, in de omgeving van Genève. De versie met dateringen maart 1989 en mei 1990 is als scan te vinden bij de CERN Document Server. Je kunt op het voorblad zien dát er relaties getekend zijn, zonder te weten hoe een computer ze zou volgen. De ontwerpgedachte achter het voorstel is dat je die lijnen kunt omzetten in verwijzingen waarlangs iemand naar nieuwe informatie gaat. [Facsimile bij CERN](https://cds.cern.ch/record/369245/files/dd-89-001.pdf#page=1)

:::question Een lijn volgen
Twee onderzoeksgroepen houden op verschillende computers hun eigen documenten bij. Een onderzoeker in de ene groep wil vanuit haar verslag naar een tabel van de andere groep verwijzen. Welke informatie moet haar verwijzing bevatten? Welke afspraken zijn nodig zodra een lezer die verwijzing volgt?
:::

De opsteller van het verslag kan een kopie van de tabel toevoegen. Dan blijft de lezer bij één bestand, maar kan die later achterlopen zodra de andere groep haar tabel bijwerkt. Een verwijzing heeft het omgekeerde profiel. De groep kan zelf publiceren en veranderen. De lezer moet op het moment van raadplegen wel bij de oorspronkelijke bron kunnen komen. Een verwijzing legt daarmee een afhankelijkheid vast. Als een document verhuist, moet het oude adres bijvoorbeeld blijven doorverwijzen of moeten auteurs hun links bijwerken.

## Wat een adres belooft

Denk aan het fictieve adres `https://archief.example/rooster`. Een browser kan eruit afleiden volgens welk schema hij het adres behandelt, bij welke naam hij de dienst moet zoeken en welke bron hij daar vraagt. Om bij die dienst te komen is ook een netwerkadres nodig. De naam `archief.example` kan naar een documentatieadres als `192.0.2.24` verwijzen in een leermodel. Het pad `/rooster` onderscheidt de gevraagde bron van andere bronnen bij dezelfde dienst. Eén dienst kan bijvoorbeeld ook de zaalindeling of een langere toelichting leveren.

Scheid in gedachten de afspraak tussen auteur en lezer van de uitvoering in de browser. De auteur kiest een adres dat bij de bron hoort en wil dat anderen er betekenis aan kunnen blijven geven. De browser vertaalt het volgen van de link in een reeks handelingen. Eerst moet de software bepalen welke dienst bedoeld is en over welke route gegevens daarheen kunnen. Daarna vraagt ze een representatie op. Dat kan een HTML-document zijn dat de browser uitleest en op het scherm brengt. Het kan in een andere situatie een afbeelding of een beschrijving voor een andere applicatie zijn.

Een link kan ook mislukken. Stel dat een publicatie is weggehaald, terwijl de webdienst nog draait. Een browser kan de dienst dan gewoon bereiken en een bericht krijgen dat de gevraagde bron ontbreekt. Als de servicenaam niet gevonden kan worden, komt de browser meestal veel eerder tot stilstand. Voor de lezer lijken beide gevallen misschien op hetzelfde probleem. Voor de beheerder zijn ze aanleiding om naar verschillende onderdelen te kijken.

## Een web op een netwerk

Voor het web zijn koppelingen tussen documenten belangrijk. Voor het internet zijn koppelingen tussen netwerken belangrijk. Iemand kan een bericht versturen met een programma zonder webpagina, terwijl het bericht wel via internet gaat. Aan de andere kant kun je een HTML-document op je eigen computer openen en een link naar een tweede eigen bestand volgen zonder een internetverbinding te gebruiken. Het wereldwijde web gebruikt het internet om op afstand bronnen te kunnen vragen. Die verhouding verklaart waarom de infrastructuur verschillende andere toepassingen naast het web kan dragen.

Een telefoon kan onderweg van een lokaal draadloos netwerk naar mobiele toegang overstappen. In beide gevallen kan dezelfde webdienst op dezelfde naam blijven luisteren. De manier waarop de bits het eerste deel van de weg afleggen is veranderd. De betekenis van de vraag om het rooster kan gelijk blijven. Daarvoor is een verdeling in lagen nodig. Een laag gebruikt de dienst die de laag eronder biedt en schermt veel uitvoeringsdetails voor de laag erboven af. Zo hoeven auteurs die een rooster publiceren weinig te weten over de eerste kabel of radioverbinding die de lezer gebruikt.

:::example Van klik naar resultaat
Een reiziger vraagt `https://buurt.example/haltes` op in een model zonder opgeslagen antwoord. Stel dat de naam kan worden omgezet naar `198.51.100.18` en dat er een werkende weg naar de server is. De browser maakt een verbinding, vraagt de bron `/haltes` en krijgt een HTML-representatie die hij kan tonen. De toestand verandert daarna. De beheerder haalt de publicatie weg, terwijl de naam en het netwerkadres geldig blijven. De browser kan nog steeds een vraag afleveren en een antwoord ontvangen. Het antwoord meldt nu dat de bron ontbreekt. Controleer de redenering door per laag te vragen welke stap de reiziger nog kan voltooien. Daaruit volgt waar de beheerder moet kijken.
:::

## Wat betekent wachten?

Voor een lezer is een korte wachttijd vaak onderdeel van de kwaliteit van een webdienst. Denk aan iemand die vlak voor vertrek het rooster opent. Een grote afbeelding kan veel bits kosten en zo langer duren. Een heel kort antwoord kan alsnog lang op zich laten wachten. De browser moet mogelijk eerst een naam opzoeken of een verbinding opzetten. Ook kan de dienst aan de overkant bezig zijn met andere vragen. Een meetwaarde zoals 300 ms krijgt betekenis zodra je weet welke stap ermee gemeten is.

Dezelfde vaktaal kan verschillende kwaliteitsvragen helpen beantwoorden. Een lezer wil weten of hij de eerstvolgende afspraak op tijd ziet. De maker van het rooster wil weten of een wijziging snel zichtbaar wordt. Degene die de dienst beheert wil een opsplitsing van de vertraging zien, zodat die de juiste maatregel kan nemen. Omdat hun doelen uiteenlopen, moet een ontwerp meerdere meetbare effecten naast elkaar kunnen beschrijven. Een dienst die oude informatie snel toont heeft bijvoorbeeld een andere waarde dan een dienst die na iets langer wachten het bijgewerkte rooster toont.

In de volgende lessen lees je het bericht op verschillende niveaus. Eerst volg je de pakketten en de bytevolgorde tussen computers. Daarna kijk je hoe namen een plaats in een gedeelde hiërarchie krijgen. Vervolgens bestudeer je het gesprek van browser en server. Met die kennis kun je tenslotte redeneren over grootte, doorvoer en vertraging zonder een echt netwerk te hoeven onderzoeken. In het practicum ontwerp je op papier een publicatiedienst die onder verschillende omstandigheden te gebruiken blijft.

## Leerdoelen en kernbegrippen

Gebruik de leerdoelen bij het lezen van de volgende lessen. Probeer bij begrippen telkens een handeling te noemen waarvoor het begrip nodig is. Bij routering kun je bijvoorbeeld verwoorden wat er gebeurt met een pakket wanneer een verbinding onderweg tijdelijk wegvalt. Bij HTTP kun je uitleggen hoe een server meldt dat een bron is verhuisd.

{{ goals }}

{{ glossary }}
