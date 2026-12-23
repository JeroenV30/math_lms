## Een doorgang is een relatie

Vanuit de foyer van een expositie kun je meerdere kamers rechtstreeks bereiken. Soms kom je via een andere kamer bij hetzelfde punt uit, en soms kun je in een rondje terug naar waar je begon. De indeling van ruimtes en subruimtes uit de vorige les geeft zulke doorgangen niet vanzelf weer. Voor de vraag welke plekken bereikbaar zijn, heb je een **graaf** nodig. De knopen zijn dan de plekken en de kanten zijn de doorgangen tussen die plekken.

:::question Welke vragen beantwoordt de plattegrond?
Er zijn doorgangen tussen A en B, tussen B en C en tussen C en A. Je staat op A. Kun je binnen deze indeling drie verschillende plaatsen bezoeken? Is de lengte van de kortste wandeling in meters al uit de drie verbindingen af te leiden?
:::

Een graaf legt vast dat een verbinding bestaat volgens een afgesproken betekenis. Als de kanten ongericht zijn, kun je in het voorbeeld in beide richtingen door elke doorgang. Bij een route met eenrichtingsdeuren leg je een gerichte kant vast. Een gewicht, bijvoorbeeld de loopafstand in meter, is een aanvullend gegeven. Bereikbaarheid hangt af van de verbindingen en hun richtingen. Om een kortste afstand in meters te bepalen, heb je bovendien afstanden nodig.

Kijk terug naar het diagram. Rechts vormen Foyer, West en Oost een cyclus. Er is meer dan één route van Foyer naar Oost. De Stiltekamer is een knoop met nul buren. Hij bestaat in het model, maar is vanaf de foyer onbereikbaar. Dit onderscheid is nuttig bij een plattegrond die zowel openbare als nog gesloten ruimtes bevat. Het maakt uit of een plek ontbreekt uit je model of als afzonderlijke plek zonder bruikbare verbindingen is opgenomen.

{{ exercises: 11-024, 11-025 }}

## Een afspraak over buren

Een **burenlijst** geeft per knoop aan welke kanten er vertrekken. In Python kun je daarvoor een woordenboek gebruiken. Zo'n woordenboek koppelt sleutels aan waarden. Hier is de sleutel de naam van een knoop en de waarde een lijst met de direct bereikbare buren. Voor een ongerichte kant van Foyer naar West komt West op de lijst van Foyer en Foyer op die van West. Voor de Stiltekamer neem je een lege lijst op.

Een kant telt in dit ongerichte model één keer, hoewel de burenvoorstelling haar twee keer vermeldt. Een telling van alle buurvermeldingen geeft dus tweemaal het aantal kanten. Deze redenering geldt hier voor een eenvoudige ongerichte graaf, zonder een verbinding van een knoop naar zichzelf en zonder dubbele doorgangen tussen twee plekken. Bij twee verschillende deuren van dezelfde kamer naar de volgende kamer moet je eerst beslissen of je afzonderlijke deuren of alleen de relatie ‘je kunt daarheen’ wilt modelleren.

:::example De verbindingen natellen
Foyer, West en Oost hebben ieder twee buren. Stiltekamer heeft er nul. Er zijn dus $2 + 2 + 2 + 0 = 6$ buurvermeldingen. Deel het aantal door twee, want van iedere ongerichte kant staat één vermelding bij elk uiteinde. De graaf heeft 3 kanten. Ook op het diagram kun je ze afstrepen als Foyer–West, West–Oost en Oost–Foyer.
:::

{{ exercises: 11-026, 11-027 }}

## Een graaf systematisch doorlopen

Voor bereikbaarheid verzamel je de gevonden knopen. De eerste knoop is de plek waar je al staat. Iedere keer dat je een gevonden plek onderzoekt, voeg je de nog onbekende buren toe aan een lijst van te onderzoeken knopen. Als een buur bekend is, hoef je haar niet opnieuw in te plannen. Hiermee vermijd je dat een rondgang telkens opnieuw dezelfde drie knopen toevoegt. Een **verzameling** met de namen van gevonden plekken legt vast of een plek al is aangetroffen.

```python
def bereikbare_plekken(buren, start):
    gevonden = {start}
    te_bezoeken = [start]
    while te_bezoeken:
        plek = te_bezoeken.pop()
        for buur in buren[plek]:
            if buur not in gevonden:
                gevonden.add(buur)
                te_bezoeken.append(buur)
    return gevonden

plattegrond = {
    "Foyer": ["West", "Oost"],
    "West": ["Foyer", "Oost"],
    "Oost": ["Foyer", "West"],
    "Stiltekamer": [],
}
print(sorted(bereikbare_plekken(plattegrond, "Foyer")))
```

De afspraak is dat de start in het woordenboek staat en dat elke genoemde buur ook een eigen vermelding heeft. Met `pop()` neem je hier het laatste element van de werkvoorraad. De lijst wordt daarmee gebruikt als een stapel. De verzameling geeft aan welke knopen al gevonden zijn, ook als ze nog wachten op onderzoek. `sorted` is alleen bedoeld om de uitvoer leesbaar te maken. Het programma toont `['Foyer', 'Oost', 'West']`.

Met een lege werkvoorraad kent het programma alle vanuit de start bereikbare knopen. Elke gevonden knoop is bereikbaar: de start is bereikbaar met nul doorgangen, en je voegt een buur alleen toe via een bekende plek. Voor iedere bereikbare plek die nog zou ontbreken, zou er een eerste ontbrekende knoop op een route vanaf de start moeten staan. De voorgaande knoop op die route is bekend en wordt verwerkt, waarna de ontbrekende buur alsnog wordt toegevoegd. Omdat er maar eindig veel knopen zijn en elke knoop één keer wordt ingepland, eindigt de lus.

{{ exercise: 11-028 }}

## De gegevensstructuur laten meewerken

Een programma dat vanaf Foyer naar Oost zoekt, kan met de stapel toevallig eerst het directe pad zien, of eerst via West gaan. Welke volgorde het volgt hangt af van de volgorde in de burenlijsten. Het bereikbare gebied blijft in beide gevallen hetzelfde. Om in een ongewogen graaf een route met het kleinste aantal kanten te vinden, kun je knopen met een wachtrij in volgorde van ontdekking verwerken. Dan verwerk je eerst alle plekken op afstand één, daarna die op afstand twee. Bij verschillende afstanden in meters voldoet deze telredenering niet. Je hebt dan een methode nodig die rekening houdt met de gewichten.

Dezelfde expositie kan drie geldige beschrijvingen hebben. Het draaiboek is een lijst, omdat volgorde meetelt. De indeling van een hal in kamers en zones is een boom, omdat elke zone één plaats heeft in de indeling. Doorgangen naar aangrenzende kamers vormen een graaf, omdat meerdere routes en cycli mogelijk zijn. Wie voor het hele programma één structuur wil kiezen, moet eerst nagaan welke eigenschappen de andere onderdelen daardoor moeilijker kunnen vastleggen.

Bij een aanpassing aan de ruimte hoeft bovendien niet iedere beschrijving mee te veranderen. Een afgesloten deur verandert de graaf. De eigendom of indeling van de aangrenzende ruimtes kan gelijk blijven, en het draaiboek hoeft alleen te wijzigen wanneer het programma daardoor een andere volgorde nodig heeft. Door die verantwoordelijkheden vooraf te scheiden, kun je met drie kleine controles vaststellen of de verschillende delen bij elkaar passen.
