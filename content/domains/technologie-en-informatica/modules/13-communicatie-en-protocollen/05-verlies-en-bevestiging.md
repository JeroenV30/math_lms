## Een ontvangstbewijs dat zelf zoekraakt

Je stuurt in een fictief systeem een aanvraag voor één reserveonderdeel. De balie voert de aanvraag uit zodra ze die aanvaardt en stuurt een ontvangstbewijs. In jouw scherm blijft de aanvraag openstaan. Misschien heeft de balie het bericht gemist. Misschien is er al een onderdeel klaargelegd en is alleen het ontvangstbewijs onderweg verloren geraakt. Voor jou zien die twee situaties er op dit moment hetzelfde uit. Een ontwerp dat na enige tijd vanzelf nog een bericht verstuurt, moet rekening houden met beide mogelijkheden.

:::question Welke kennis heeft ieder apparaat?
Een zender heeft een aanvraag verstuurd en na een halve seconde nog geen bevestiging. Noem één gebeurtenis vóór ontvangst en één gebeurtenis ná ontvangst die dit kunnen verklaren. Wat zou de balie moeten onthouden om bij een tweede keer hetzelfde bericht een passend antwoord te geven?
:::

Bij gegevensoverdracht kan een pakket ontbreken, beschadigd aankomen, later aankomen dan verwacht of twee keer aankomen. Deze gevallen zien er bij de ontvanger verschillend uit. Een ontbrekend stuk moet hij afleiden uit bijvoorbeeld een bekende berichtlengte en een ontbrekend volgnummer. Een pakket waarvan gegevens zijn beschadigd kan de ontvanger soms afwijzen op basis van een afgesproken controle. Als een pakket geldig lijkt, blijft de vraag of dat pakket nieuw is of eerder al verwerkt is. De afspraken over fouten reageren telkens op wat lokaal waarneembaar is.

## Van detectie naar herstel

Een eenvoudig controleveld voor een fictieve lijn is een **pariteitsbit**. Met even pariteit kies je dit extra bit zo dat het totaal aantal enen even wordt. Ontvangt de lezer een oneven aantal enen, dan weet hij dat de combinatie afwijkt van de afspraak. Deze regel kan een enkel omgeklapt bit signaleren. Uit het oneven aantal volgt nog niet welk bit is veranderd. Als twee bits omklappen, kan de telling opnieuw even zijn. Een controle kan dus sommige beschadigingen zichtbaar maken, terwijl andere haar kunnen passeren. Bij het kiezen van zo'n controle moet je bepalen welke fouten het model toelaat en wat de ontvanger bij een afwijking doet.

:::example Controleren en terugkoppelen
Een sensor wil de vier bits `1011` overbrengen. Daarin staan drie enen. Hij voegt rechts bit `1` toe zodat er in `10111` vier enen staan. Bij binnenkomst leest het kastje `10011`. De verandering heeft het aantal enen tot drie teruggebracht. Het kastje kan de regel toepassen en zet deze ontvangst op ongeldig.

Om te herstellen kan het kastje het slechte pakket weggooien. De zender wacht op een ontvangstbevestiging voor het geldige pakket. Blijft die uit, dan verloopt zijn wachttijd en probeert hij opnieuw als de afspraken dat toelaten. De controle bij de ontvanger en het opnieuw versturen door de zender zijn twee afzonderlijke stappen. Beide hebben een kostenpost. De eerste voegt één controlebit toe. De tweede gebruikt tijd en capaciteit voor een nieuwe overdracht.
:::

{{ exercises: 13-019, 13-020 }}

## Eén pakket per keer

In het model **stop-en-wacht** stuurt de zender één pakket en houdt hij een kopie. Hij wacht op een bijbehorende bevestiging voordat hij het volgende pakket verstuurt. Bij uitblijven van een bevestiging binnen de afgesproken wachttijd, de **time-out**, verstuurt hij zijn kopie opnieuw. De ontvanger vergelijkt een kenmerk van het ontvangen pakket met wat hij eerder heeft verwerkt. Als herkenbaar dezelfde aanvraag terugkomt, kan hij opnieuw bevestigen zonder opnieuw een onderdeel klaar te leggen. Dat lukt alleen zolang hij genoeg gegevens bewaart om een herhaling te herkennen.

Een startende ontwerper kan aan ieder pakket een nummer geven dat tijdens de hele oefening uniek is. Bij meer dan één afzender volstaat een nummer van één afzender alleen binnen diens reeks. Dan kan de combinatie van afzender en nummer als kenmerk dienen. Verder spreek je af wanneer een aanvraag definitief is vastgelegd. Als een balie de bevestiging al vóór vastlegging geeft en onmiddellijk daarna herstart, kan de verzender denken dat er iets is vastgelegd dat bij de balie alweer weg is. Een regel over bewaren en een regel over terugmelden horen dus bij elkaar.

{{ exercises: 13-021, 13-022 }}

## Wanneer opnieuw proberen?

Je kunt een eerste schatting voor de time-out maken uit de verzendtijd van het pakket, twee looptijden, verwerking bij de ontvanger en de verzendtijd van de bevestiging. Neem een model waarin de teller begint bij het uitzenden van de eerste bit van het pakket. Komt de complete bevestiging na 70 ms terug onder rustige omstandigheden, dan zal een time-out van 60 ms ook zonder verlies verstrijken. Een marge kan normale spreiding of wachttijd opvangen. Als de time-out heel ruim wordt gekozen, kost een werkelijk verdwenen pakket telkens lange vertraging. Zonder grens aan het aantal herhalingen kan het systeem op een onbereikbare ontvanger blijven wachten.

:::example De tijd voor één beurt
Een zender zet een pakket in 18 ms op de verbinding. De looptijd heen en terug is 7 ms per richting. De ontvanger heeft na volledige ontvangst 5 ms verwerkingstijd nodig. De bevestiging duurt 3 ms om te verzenden. Er is geen wachtrij. De zender telt vanaf de eerste bit die hij uitzendt tot de laatste bit van de bevestiging die bij hem aankomt. De tijd in het model is $18+7+5+3+7=40\ \text{ms}$.

Controleer de volgorde: de 5 ms verwerking begint pas als ook het einde van het pakket is aangekomen. De 3 ms hoort bij het in omgekeerde richting uitzenden van de bevestiging. Zonder extra marge is 40 ms de tijd waarop een geldige bevestiging precies kan aankomen. Wie een grens rond dit tijdstip instelt, moet ook afspreken of aankomst op de grens nog op tijd telt. Een grotere marge maakt herhalen in dit ideale scenario overbodig, maar vertraagt een eventuele nieuwe poging.
:::

{{ exercises: 13-023, 13-024 }}

## Welke levering is nodig?

Voor actuele luchtmetingen die iedere seconde door een nieuwe meting worden vervangen, kan een gemist pakket minder belangrijk zijn dan snelle overdracht van het volgende. Een reserveringssysteem heeft andere eisen. Voor hetzelfde aantal verstuurde bits kan het extra opslag, bevestigingen en tijd besteden aan het herkennen van reeds verwerkte opdrachten. Na enkele mislukte pogingen kan het een melding geven met de precieze betekenis dat het einde van de overdracht onbekend is. Dat helpt een gebruiker beslissen of hij de reservering moet opzoeken, moet afwachten of contact met de balie moet opnemen. Voor de systeemontwerper is het onderscheid tussen ontvangen, geregistreerd en uitgevoerd het uitgangspunt om zo'n melding begrijpelijk te maken.
