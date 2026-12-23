## Een reservering tussen twee gebouwen

De fictieve werkplaats De Veer gebruikt een seinlijn tussen een uitgiftebalie en een voorraadkamer. De uitgiftebalie stuurt aanvragen om onderdelen klaar te leggen. Beide partijen hebben een apparaat met een scherm en tijdelijke opslag. Met kaarten op tafel speel je de twee apparaten na. Een derde persoon kan de lijn spelen en op een afgesproken moment een kaart tegenhouden. Als je alleen werkt, beheer je in een notitieblad drie afzonderlijke kolommen die de rollen voorstellen. Gebruik losse fictieve kenmerken zoals `X1` en `X2`.

Per aanvraag moet de voorraadkamer precies één onderdeel klaarleggen zodra zij de aanvraag verwerkt. Een enkele verloren kaart of bevestiging mag in ons model hoogstens één extra poging veroorzaken. De balie geeft pas een bevestigde afloop aan als zij een geldige ontvangstbevestiging voor het nummer in kwestie heeft gelezen. Wie na de tweede poging opnieuw niets krijgt, krijgt de status *onbekend*. Bij geen verlies is de eis dat de ontvangstbevestiging binnen 110 ms bij de balie aankomt, gemeten vanaf de eerste bit van het verzoek. Er is één openstaande aanvraag tegelijk. Beide richtingen gebruiken 8.000 bit/s, met een looptijd van 15 ms per richting. De voorraadkamer neemt na volledige ontvangst 10 ms om de aanvraag te behandelen. Lading, headers en bevestiging tellen allemaal mee voor de verzendtijd.

Schrijf de eisen als waarneembare gebeurtenissen op. Op tafel is de stap *onderdeel klaargelegd* bijvoorbeeld een streep in een voorraadlog, en *afloop bevestigd* een wijziging in de kolom *balie*. Als je een ontwerp afwijst, noteer dan welke gebeurtenis in een gekozen test te vaak, te laat of helemaal niet verschijnt. Dan kan iemand anders je proef herhalen zonder te hoeven raden welke gevolgen je onder fouten hebt verstaan.

## Twee eenvoudige voorstellen

Het eerste voorstel is een verzoek van 34 byte inhoud en 6 byte header. De kamer handelt elk geldig verzoek af en stuurt een ontvangstbewijs van 8 byte. De balie herhaalt na 120 ms stilte één keer. Het tweede voorstel gebruikt bij het verzoek een extra kenmerk van 4 byte met een afzender en een uniek nummer. De grotere bevestiging is 12 byte lang en noemt hetzelfde kenmerk. De kamer bewaart voor de duur van de proef welke kenmerken al uitgevoerd zijn en geeft bij ontvangst van een bestaand kenmerk alleen de bevestiging opnieuw. Verwerking duurt in beide gevallen volgens afspraak 10 ms. De tijdgrens van 120 ms begint telkens bij de eerste bit van het verzoek.

:::example Eerst de eisen, dan de voorkeur
Bij het eerste ontwerp is de uitgaande lengte 40 byte en de teruggaande lengte 8 byte. Bij 8.000 bit/s kost elke byte 1 ms om uit te zenden. De totale tijd zonder verlies is $40+8+15+15+10=88\ \text{ms}$. Bij het tweede ontwerp duurt dit $44+12+15+15+10=96\ \text{ms}$. Beide uitkomsten blijven onder 110 ms en onder hun time-out van 120 ms. De prijs van de extra gegevens is hier 8 ms per geslaagde eerste poging.

Bij verlies van alleen de bevestiging heeft de eerste kamer de aanvraag al uitgevoerd. Zij verwerkt bij de nieuwe poging elk geldig verzoek, dus legt ze twee onderdelen klaar. Het tweede ontwerp behandelt een herkend kenmerk als herhaling en maakt wel een nieuwe bevestiging. Daarom kies je het tweede voorstel zolang het model een bewaard voorraadlog veronderstelt. Als een herstart het log wist tussen de eerste en tweede poging, kan je die keuze opnieuw beoordelen. Voor een sterkere toezegging zou de toestand over de herstart heen beschikbaar moeten blijven.
:::

{{ exercises: 13-027, 13-028 }}

## Leg het protocol op tafel

Gebruik voor de eerste uitvoering de bedoelde berichten `VERZOEK X1` en `ONTVANGEN X1`. Leg bij de balie een kopie van het verzoek en schrijf daar het tijdstip waarop de time-out afloopt. Leg bij de voorraadkamer een kaartje voor de voorraadstand en een kaartje voor de kenmerken die al verwerkt zijn. De lijn brengt een bericht over nadat de verzendtijd en de looptijd zijn verstreken. De ontvangende partij leest het bericht dan pas. Het voorraadlog en het vertrek van de bevestiging volgen na de afgesproken verwerkingstijd.

Voer eerst één gewone aanvraag uit. Controleer of zowel het tijdstip van voorraadregistratie als het latere tijdstip van bevestigde afloop klopt. Speel daarna drie proeven die elk met lege logs beginnen. Houd in de eerste proef bij de eerste poging het verzoek tegen. Houd in de tweede proef bij de eerste poging het ontvangstbewijs tegen. Lever in de derde proef beide pogingen niet af. Bij de tweede proef moet dezelfde aanvraag tweemaal zichtbaar zijn bij de voorraadkamer en slechts één boeking ontstaan. In de derde proef mag de balie de bevestigde aflevering niet melden. Vergelijk aan het eind van elk scenario de kolommen van de balie en de voorraadkamer. Noteer ook welke waarneming de nieuwe poging uitlokte.

| Proef | Verwachte boekingen | Verwachte status bij de balie |
|---|---:|---|
| Beide berichten afgeleverd bij eerste poging | 1 | Bevestigd |
| Eerste verzoek ontbreekt, tweede poging slaagt | 1 | Bevestigd |
| Eerste ontvangstbewijs ontbreekt, tweede poging slaagt | 1 | Bevestigd |
| Beide verzoeken ontbreken | 0 | Onbekend |

Een volgende proef kan beide ontvangstbewijzen verliezen, terwijl beide verzoeken arriveren. Het resultaat is één boeking en onbekende status. De status bij de balie op zich vertelt dus niet of de kamer de boeking heeft verricht. Je toont daarmee een verschil dat alleen zichtbaar wordt als je de lokale registraties afzonderlijk bijhoudt.

{{ exercises: 13-029, 13-030 }}

## Pas het model gericht aan

:::challenge Twee verzoeken onderweg
Ontwerp op papier een variant waarin de balie al een tweede verzoek mag versturen voordat de bevestiging voor het eerste terug is. Houd de kenmerken `X1` en `X2` apart. Noteer per kenmerk wanneer de eerste verzending begon, wanneer de time-out afloopt en of een bijbehorende bevestiging is aangekomen. Speel een proef waarin `ONTVANGEN X2` eerder terugkomt dan `ONTVANGEN X1`. Speel ook een proef waarin alleen `ONTVANGEN X1` verloren gaat. Leg voor elk bericht vast welke aanvraag de balie nog openhoudt en welke kenmerken de voorraadkamer bewaart. Onderzoek vervolgens hoeveel open aanvragen je tijdens een demonstratie ordelijk kunt administreren voordat jouw regels extra opslag vragen.
:::

Als je een resultaat onderzoekt, houd dan één wijziging per proef aan. Als je eerst de tijdgrens vergroot en tegelijk gaat toestaan dat er twee verzoeken openstaan, kan het lastig zijn om een verschil in uitkomst aan één beslissing toe te schrijven. Kies een onafhankelijke meetbare grootheid, bijvoorbeeld het aantal uitzendbytes, tijd tot eerste bevestiging of maximaal aantal opgeslagen kenmerken. Een proef met een lege lijn en een proef met tijdelijk wachten bij een tussenstation geven verschillende uitkomsten. Noteer voor welke omstandigheden je uitspraak geldt.

{{ exercises: 13-031, 13-032 }}
