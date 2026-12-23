## Volg één bezoek van begin tot eind

Stel dat een lezer het fictieve webadres `https://buurthuis.example/agenda` opent. De browser leest de hostnaam en het pad. Voor de hostnaam kan een resolver een adres achterhalen, tenzij er al een bruikbaar resultaat beschikbaar is. Daarna kan de browser een verbinding gebruiken waarover hij een HTTP-verzoek stuurt. In iedere richting gaan gegevens als pakketten door het netwerk. Routers kiezen op grond van hun actuele informatie de volgende stap naar het IP-adres. Bij transport met TCP wordt de oorspronkelijke bytevolgorde aan de uiteinden hersteld. Een stil scherm kan uit verschillende stappen voortkomen. De volgorde in de keten helpt om uit te zoeken welke stap aan de volgende vooraf moet gaan.

Wanneer de server op de GET antwoordt, duidt de statuscode aan wat er met de vraag is gebeurd. Een antwoord van 200 kan de inhoud van de agenda leveren. Een 301 kan verwijzen naar een nieuwe plaats die de browser in een volgende stap opvraagt. Een 404 meldt dat de server de bron niet gevonden heeft of haar bestaan niet kenbaar maakt. Alle drie zijn HTTP-antwoorden. Vanuit de browser kun je de verschillende situaties dus ook herkennen aan het stadium waarop er nog informatie beschikbaar komt. Geeft het model een antwoord met een statuscode, dan heeft een gesprek op toepassingsniveau plaatsgevonden.

## Reken met de grootheid die bij de vraag hoort

| Begrip | Gebruik in het model |
| --- | --- |
| Padkosten | Tel de kosten van de verbindingen langs één pad op als die na elkaar gelden. |
| Doorvoer | De hoeveelheid nuttige informatie per tijdseenheid. Bij een lange stroom begrenst de traagste verbinding het tempo. |
| Overdrachtstijd | $t = 8S/R$ bij $S$ in bytes, $R$ in bit/s en een constante nuttige doorvoer. |
| RTT | Tijd heen en terug. Tel beide richtingen op als hun reistijden afzonderlijk gegeven zijn. |
| Tijd tot zichtbare inhoud | Tel vaste wachttijden van opeenvolgende stappen en de benodigde overdrachtstijden op. Kijk welke stappen tegelijk kunnen lopen. |
| TTL bij DNS | Tijd waarin een eerder antwoord volgens het leermodel nog uit de cache mag komen. |

:::example Een korte controle
Een bezoeker heeft 80 kB aan inhoud nodig op een verbinding met 2 Mbit/s nuttige doorvoer. In het model bedraagt de eerste wachttijd 120 ms en komt de volledige tekst als één antwoord. Gebruik 80 × 8 kbit = 640 kbit. Bij 2.000 kbit/s duurt de overdracht 0,32 s, dus 320 ms. Samen met de eerste wachttijd geeft dit 440 ms. Iemand die 320 ms als totaal noteert, rekent alleen de duur van de gegevensstroom uit. Iemand die bij gelijke grootte een uitkomst van 40 ms krijgt voor die stroom, kan de omzetting van bytes naar bits controleren.
:::

## Een bron en een afspraak bewaren

Een URL kan lang bruikbaar blijven als de beheerder van de dienst de regels voor namen, paden en omleidingen zorgvuldig toepast. Dezelfde dienst kan achter de naam een ander netwerkadres krijgen. Bij een verhuizing van het document binnen dezelfde dienst kan het netwerkadres gelijk blijven. Deze veranderingen hebben gevolgen voor verschillende onderdelen van het model. Bij een gewijzigd adres onderzoek je op papier de resterende geldigheid van de DNS-antwoorden. Bij een gewijzigd pad kijk je naar de betekenis van het antwoord van de webserver. Bij een gewijzigde zaal is vooral de geldigheid van eerder opgeslagen inhoud relevant.

Het ontwerpvoorstel van Berners-Lee probeerde het bewaren en vinden van verbanden tussen documenten eenvoudiger te maken. Dat kon doorgroeien door bestaande mogelijkheden voor netwerkcommunicatie te gebruiken. ARPANET liet in 1969 vroege communicatie tussen aangesloten machines zien. De latere overstap naar TCP/IP betrof afspraken tussen netwerken. De Koreaanse verbinding tussen Seoul en Gumi laat zien dat onderzoekers geschikte apparatuur, verbindingen en samenwerking moesten organiseren om die afspraken plaatselijk te benutten. Het webontwerp kon vervolgens als toepassing van netwerktechniek een eigen ontwikkeling doormaken.

## Beoordeel een ontwerp aan de grenzen

Leg bij een keuze vast welke gebruiker iets moet kunnen doen, onder welke omstandigheden en op welk moment. Een grens voor de wachttijd heeft meer betekenis als duidelijk is of alle bestanden compleet moeten zijn of een kleine tekst al volstaat. Een grens voor de ouderdom van informatie vereist een tijdvenster en aannames over hergebruik. Een variant met beperkte inhoud voor het eerste bezoek kan een trage verbinding helpen. Een variant die vaker om nieuwe gegevens vraagt, kan actueler zijn en tegelijk meer belasting voor de dienst opleveren. De berekening maakt zichtbaar onder welke omstandigheden een voordeel omslaat in een nadeel.

Probeer voor een variant minstens een gunstige en een ongunstige maar bedoelde situatie door te rekenen. Geef per uitkomst aan welke aanname je veranderde. Kun je binnen de grens blijven als de doorvoer halveert? Blijft er tijd over als een verhuisde bron een extra ronde vereist? Is een tweede route beschikbaar als de eerste wegvalt? De drie vragen gebruiken verschillende onderdelen van je systeemdiagram. Verwacht daarom ook dat ze tot verschillende ontwerpkeuzes kunnen leiden.

## Wat je nu kunt

Je kunt de taakverdeling tussen IP, transport, naamoplossing en HTTP in gewone woorden uitleggen. Je kunt vanuit een namenboom beredeneren welke partij het gezaghebbende antwoord levert en wanneer een eerder antwoord uit de cache bruikbaar is. In rekenvragen kun je bits en bytes omzetten, een wachttijd opbouwen uit de relevante delen en tussen varianten kiezen aan de hand van eisen. Gebruik bij de toets een korte schets als de gegevens beschrijven dat sommige gebeurtenissen van elkaar afhankelijk zijn.

{{ quiz }}
