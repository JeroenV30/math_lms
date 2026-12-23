## De naam blijft bij de dienst

Een stichtingsbestuur publiceert zijn vergaderagenda onder `agenda.example`. De stichting verhuist de webdienst naar een andere computer. Wie zijn bladwijzer opent, verwacht de agenda nog te kunnen vinden. Met een stabiele naam kun je na een verhuizing een nieuw netwerkadres koppelen en dezelfde bladwijzer blijven gebruiken. Het Domain Name System (DNS) levert gegevens bij namen. Een adresrecord van type A geeft een IPv4-adres, terwijl een AAAA-record een IPv6-adres geeft. Een naam kan meer dan één adres hebben. DNS kan ook records leveren die geen netwerkadres bevatten, bijvoorbeeld informatie die bij de afhandeling van e-mail hoort.

:::question Een verhuizing
Een kaartje met het webadres van een wijkvoorziening ligt al bij honderden mensen thuis. De server krijgt een ander IP-adres. Wat moet de beheerder wijzigen als de kaartjes bruikbaar moeten blijven? Wat gebeurt er met mensen bij wie het oude antwoord nog bewaard is?
:::

Adressen en namen vervullen verschillende taken. De naam maakt het mogelijk een dienst onafhankelijk van één momentopname van de infrastructuur aan te duiden. Het adres helpt om pakketten af te leveren via verschillende netwerken. Een webadres kan ook een pad bevatten, maar DNS zoekt bij een hostnaam. De namen `hal.example` in `https://hal.example/rooster` en `https://hal.example/route` leveren dus dezelfde DNS-vraag op zolang het recordtype gelijk is. Welke inhoud bij die paden hoort, beslist de webserver of de applicatie daarachter.

## Kennis verdelen over een hiërarchie

Een register dat alle gegevens wereldwijd zelf bijwerkt, zou voor elke nieuwe naam of verhuizing de wijziging moeten verwerken. DNS verdeelt de verantwoordelijkheid. De naam kun je als een plaats in een boom lezen. Rechts staat het label dat dichter bij de wortel staat. Daaronder kunnen beheerders weer namen aanmaken of de verantwoordelijkheid voor een deel van de boom overdragen. Een server met gezag over een zone heet een *autoritatieve nameserver*. Hij geeft de gegevens volgens die zone, bijvoorbeeld het adresrecord voor een naam of een verwijzing naar de servers waaraan een deel van de boom is toevertrouwd.

Veel apparaten vragen hun ingestelde DNS-resolver om het resultaat. Een recursieve resolver zoekt het antwoord voor de vrager. Heeft die resolver de informatie nog niet, dan kan hij verwijzingen volgen van hoger gelegen servers tot de zone die de gevraagde gegevens kent. De wortelservers hoeven zo geen adresrecord van iedere afzonderlijke website te bewaren. Een verwijzing in een index maakt op dezelfde manier een volgende stap mogelijk. Voor een leermodel kunnen we een denkbeeldige zone onder `example` tekenen. Deze uitgang is gereserveerd voor voorbeelden. De getekende namen krijgen in het model hun antwoord op papier.

:::example Van namenboom naar adres
Een fictieve resolver krijgt een adresvraag voor `hal.example`. Zijn cache is leeg. In een papieren boom vraagt hij eerst welke server de zone `example` kent. Volgens het model wijst de wortel naar die server. De resolver vraagt hem het adresrecord voor `hal.example`, ontvangt `203.0.113.8` en stuurt het antwoord aan het apparaat dat de vraag stelde. De browser kan met dit adres in de volgende fase een webdienst bereiken. Controleer de taakverdeling door de paden `/rooster` en `/route` weg te laten uit de tekening. Alle DNS-stappen blijven dan dezelfde.
:::

{{ exercises: 14-009, 14-010 }}

## Wanneer een antwoord verjaart

Bij een DNS-record hoort een *Time to Live*, vaak afgekort tot TTL. In de rekenvoorbeelden is de TTL het aantal seconden dat een pas ontvangen antwoord nog in de cache gebruikt mag worden. Een resolver die een bestaand antwoord doorgeeft, kan de resterende tijd erbij zetten. Daardoor gaat de leeftijd van dat antwoord tellen vanaf het oorspronkelijke opslaan. Als de naam vaak wordt opgevraagd, scheelt dit tijd voor de bezoeker en werk voor de servers. Eenmaal opgeslagen antwoorden zijn tijdelijk ook bruikbaar wanneer een hogere server traag is; zolang het antwoord geldig blijft, hoeft de resolver die server voor deze vraag niet opnieuw te bereiken.

De beheerder van de webdienst kan bij de gezaghebbende server van adres wisselen. Een resolver die vlak voor de wijziging een adres in zijn cache zette, kan het oude adres nog binnen de resterende TTL blijven gebruiken. Een resolver die op dat moment nog niets bewaarde, kan meteen het nieuwe adres opvragen. Twee bezoekers kunnen dus tegelijkertijd verschillende antwoorden krijgen, hoewel ze naar dezelfde naam vragen. Bij een geplande verhuizing kan het helpen de TTL ruim van tevoren te verlagen. Een wijziging van de TTL werkt voor nieuw uitgegeven antwoorden. Wie eerder een antwoord met een hogere TTL kreeg, kan dat nog tot de oorspronkelijke vervaltijd gebruiken.

:::example Wanneer verandert het antwoord?
Een resolver bewaart om 09:00:40 een adresrecord gedurende 120 s. De beheerder wijzigt het record om 09:01:10. Neem in het model aan dat de resolver precies bij afloop moet verversen en dat een vraag op dat moment onmiddellijk een antwoord krijgt. De vervaltijd van de bestaande cache is 09:02:40. Tussen de wijziging en de vervaltijd ligt 1 min en 30 s, ofwel 90 s. Dat is korter dan de totale 120 s omdat het antwoord op het moment van wijzigen al 30 s oud is. Voor een bezoeker die pas om 09:03:00 vraagt, levert deze resolver in het model dus het nieuwe adres.
:::

{{ exercises: 14-011, 14-012 }}

## Een eenvoudige maat voor hergebruik

In een school kunnen meerdere browsers hun DNS-vragen via dezelfde recursieve resolver laten lopen. Die kan een pas gevonden antwoord hergebruiken voor verschillende apparaten. Dat maakt het verschil tussen wat de apparaten aanvragen en wat de resolver zelf opnieuw moet opzoeken zichtbaar. Stel dat bij 40 vragen binnen één venster 30 vragen uit de cache kunnen worden beantwoord. Dan blijven 10 nieuwe zoekacties over volgens het model waarin iedere misser één actie kost. Als de ene naam vaker terugkomt dan de andere, zegt een gemiddelde over alle namen weinig over iedere afzonderlijke naam.

Een lagere TTL kan de kans op verouderde antwoorden beperken bij een verhuizing. Ze zorgt in drukke situaties ook voor meer verversingen. Of een kortere bewaartijd de moeite waard is, hangt af van hoe vaak de gegevens wijzigen, hoe kostbaar een verkeerde bestemming is en hoeveel extra zoekverkeer de servers kunnen dragen. Door de tijdstippen van vragen op papier uit te zetten kun je voorspellen wanneer hergebruik optreedt en nagaan onder welke omstandigheden je ontwerp gevoelig is voor veroudering.

{{ exercises: 14-013, 14-014, 14-015 }}
