## Wanneer koop- en verkoopplannen samenvallen

Deelnemers aan een fictieve markt kunnen elke woensdag een krat appels kopen of verkopen. Er zijn verschillende partijen en iedereen kent dezelfde actuele prijs. Kopers en verkopers kunnen het bedrag aanvaarden of afzien van een transactie. Voor deze les behandelen we de kratten als identiek. Dat maakt het mogelijk om met één prijs en met een hoeveelheid kratten per woensdag te rekenen.

:::question Wat zie je aan het einde van de markt?
Aan het einde van een marktdag zijn 60 kratten verkocht en dus ook gekocht. Kun je daaruit afleiden dat er tegen de geldende prijs 60 kratten gewenst en 60 kratten aangeboden waren? Welke gegevens zouden de uitspraken over koop- en verkoopplannen ondersteunen?
:::

In elk transactiebestand is het aantal daadwerkelijk verkochte eenheden gelijk aan het aantal aangekochte eenheden. Dat is een eigenschap van de registratie. **Marktevenwicht** betekent in dit model dat ook de voorgenomen hoeveelheden gelijk zijn bij de geldende prijs. Als er kopers zonder krat naar huis gaan omdat alles is uitverkocht, is er nog steeds sprake van evenveel gesloten aankopen als verkopen. De gelijkheid van plannen is dan niet vanzelfsprekend.

Een evenwichtsprijs kun je uit een tabel lezen, in een grafiek vinden of met twee eenvoudige relaties uitrekenen. Je zoekt steeds het bedrag waarbij dezelfde hoeveelheid wordt gevraagd en aangeboden. De prijs is in euro per krat. De evenwichtshoeveelheid is het aantal kratten per woensdag. Een vermelding zonder die twee eenheden kan tot een verkeerd gelezen grafiek leiden.

## Het snijpunt lezen

In de fictieve tabel zie je per mogelijke prijs hoeveel kratten kopers die woensdag willen kopen en verkopers die woensdag willen aanbieden. Alleen de prijs verandert per rij.

| Prijs per krat | Gevraagde kratten | Aangeboden kratten |
| --- | --- | --- |
| € 4 | 100 | 40 |
| € 6 | 80 | 60 |
| € 8 | 60 | 80 |
| € 10 | 40 | 100 |

In deze tabel gaat bij elke stap van € 2 het ene aantal met 20 omlaag en het andere met 20 omhoog. Als je binnen dit bereik een rechte lijn gebruikt, kun je tussen de rijen aflezen. Bij een stap van € 1 boven € 6 daalt de vraaghoeveelheid naar 70 en stijgt de aanbodhoeveelheid naar 70. Het snijpunt ligt bij € 7 en 70 kratten. Die interpolatie veronderstelt dat de rechte lijnen ook binnen de prijsstappen een passende beschrijving zijn.

![Grafiek van de fictieve krattenmarkt. De dalende vraaglijn en de stijgende aanbodlijn snijden elkaar bij 70 kratten en 7 euro.](/images/mens-en-maatschappij/m14-marktevenwicht.svg "Fictieve krattenmarkt. Het snijpunt geeft 70 kratten per woensdag bij € 7 per krat.")

:::example Dezelfde markt als twee vergelijkingen
Noem de prijs $p$, de gevraagde hoeveelheid $Q_v$ en de aangeboden hoeveelheid $Q_a$. Binnen het getoonde prijsbereik passen de relaties $Q_v = 140 - 10p$ en $Q_a = 10p$ bij de tabel.

Zoek de prijs waarbij de twee plannen samenvallen.

$$
140 - 10p = 10p
$$

Tel aan beide kanten $10p$ op. Dan krijg je $140 = 20p$. Delen door 20 geeft $p = 7$.

Vul 7 in bij het aanbod. Je krijgt $Q_a = 10 \times 7 = 70$. Bij de vraag krijg je $140 - 70 = 70$. De controle geeft twee keer hetzelfde aantal kratten.
:::

Bij € 6 willen kopers samen 80 kratten en verkopers bieden er 60 aan. Het vraagoverschot is 20. Met alleen de 60 beschikbare kratten kunnen er hoogstens 60 transacties worden gesloten. Bij € 8 is er juist een aanbodoverschot van 20. Verkopers kunnen in een concurrerende markt dan proberen klanten terug te winnen met een lager bedrag. Dit geeft een reden om naar het snijpunt te kijken. Hoe snel partijen reageren en of aanpassing mogelijk is, hangt af van de regels, toegang tot informatie en beschikbare voorraden.

{{ exercises: 14-009, 14-010, 14-011 }}

## Van het ene evenwicht naar het andere

Voor een fictieve avondmarkt laat de gemeente een extra bus rijden. Het is aannemelijk dat meer bezoekers op de markt kunnen komen. Als uitsluitend de vraag naar appels stijgt, zijn kopers bij dezelfde prijs bereid en in staat meer kratten te kopen. De vraaglijn verschuift naar rechts. Bij de oude evenwichtsprijs ontstaat een vraagoverschot. Als de aanbodcurve stijgt en de prijs vrij kan worden aangepast, ligt het nieuwe snijpunt bij een hogere prijs en een grotere hoeveelheid. Verkopers bieden bij die hogere prijs meer aan langs dezelfde aanbodcurve.

Als de extra bus ook vracht vervoert en daardoor de aanvoerkosten laat dalen, verandert het aanbod tegelijkertijd. Een groter aanbod en een grotere vraag werken in dit model allebei in de richting van een grotere evenwichtshoeveelheid. Voor de prijs werken ze tegengesteld. Een precieze richting voor de prijs vergt dan informatie over de omvang en vorm van de wijzigingen. Met een diagram kun je beide beweringen controleren door eerst één curve te verplaatsen en daarna de tweede.

Deze vergelijking van evenwichten is een momentopname voor en na een verandering van omstandigheden. Tussen die twee punten kan er van alles gebeuren. Verkopen kunnen een week op zich laten wachten. Sommige kramen wachten op toestemming om langer open te blijven. Kopers kunnen vooraf hamsteren en daarna tijdelijk minder kopen. In elk geval moet je aangeven of je na één handelsronde of na langere tijd meet.

Gebruik de fictieve krattenmarkt uit het voorbeeld. De prijs is in euro’s per krat. Elke schuif geeft aan hoeveel extra kratten kopers bij elke prijs vragen of verkopers bij elke prijs aanbieden. Het zwarte punt geeft het nieuwe evenwicht aan.

{{ widget: market-shift intercept=140 slope=10 }}

Voeg eerst bij elke prijs 30 kratten vraag toe. Het snijpunt verschuift van 70 kratten bij € 7 naar 85 kratten bij € 8,50. Waarom worden er maar 15 kratten extra verkocht? Verhoog nu ook het aanbod bij elke prijs met 30 kratten. De prijs komt terug op € 7 terwijl de hoeveelheid stijgt tot 100 kratten. Wie alleen prijzen observeert, kan deze twee gelijktijdige veranderingen dus missen.

{{ exercises: 14-012, 14-013, 14-014 }}

## Hoe weet je wat is verschoven?

Stel dat een onderzoeker aan het eind van vier weken hogere prijzen en meer verkopen aantreft. Een eenvoudige verklaring is toegenomen vraag bij gelijk aanbod. Een alternatief is dat de meest dure kratten in de latere weken beter van kwaliteit zijn. Een ongewogen gemiddelde van uiteenlopende producten kan dan stijgen door een verandering van het verkochte pakket. Onderzoek daarom eerst of de eenheden, prijsdefinitie, locatie en periode vergelijkbaar zijn.

Neem vervolgens waar mogelijk omstandigheden mee die de koop- en verkoopplannen afzonderlijk beïnvloeden. Een wijziging van de openingsuren van een school kan de stroom klanten veranderen. Een wijziging van de kosten om een kraam te huren kan de keuze beïnvloeden om een kraam te openen. Beide mogelijke oorzaken zijn toetsbare vermoedens. Je moet bijvoorbeeld nagaan of de schoolwijziging ook anders geplande marktdagen veroorzaakt en of huurprijzen juist zijn verhoogd omdat organisatoren meer bezoekers verwachtten. Een vergelijking met markten zonder dezelfde wijziging is vooral overtuigend wanneer de markten voor de wijziging vergelijkbare ontwikkelingen hadden.
