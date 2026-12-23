## De positie geeft betekenis

Een expositie heeft een introductie en daarna een reeks korte demonstraties. Voor een draaiboek wil je weten welke demonstratie als eerste komt, hoeveel er zijn en wat direct na een gekozen demonstratie volgt. Een Python-lijst bewaart de volgorde. Als twee opeenvolgende demonstraties dezelfde naam hebben, kunnen ze toch twee posities innemen. Die eigenschap is nuttig wanneer een herhaling een afzonderlijk onderdeel van het programma is.

:::question Volgorde of eigendom?
Je noteert in één lijst de drie demonstraties ‘Licht’, ‘Klank’ en ‘Klank’. Wat kun je aan die lijst zien over de volgorde? Kun je er ook aan zien welke twee demonstraties onder verantwoordelijkheid van dezelfde zaal vallen?
:::

In Python is de index van het eerste element 0. De lijst `["Licht", "Klank", "Klank"]` heeft lengte 3 en geldige niet-negatieve indices 0, 1 en 2. De tweede plaats correspondeert dus met index 1. Met `append` zet je een element achteraan. Dat vergroot de lengte met één en laat de bestaande posities intact. Voor een lege lijst bestaat index 0 nog niet. Een stuk code dat altijd het eerste element opvraagt, heeft daarom een afspraak nodig over een lege agenda.

```python
draaiboek = ["Licht", "Klank", "Klank"]
draaiboek.append("Spiegel")
print(draaiboek[1])
print(len(draaiboek))
```

De uitvoer toont eerst `Klank` en daarna `4`. De verdubbelde tekst neemt twee plaatsen in. Het is mogelijk dat je voor een echte tentoonstelling een unieke code per onderdeel nodig hebt. Daarmee kun je de twee demonstraties met dezelfde titel apart plannen. Een telling op titel beantwoordt een andere vraag dan een telling van posities.

{{ exercises: 11-017, 11-018 }}

## Een wijziging kan twee namen raken

Een lijst is in Python veranderbaar. Wanneer je `reserve = draaiboek` schrijft, verwijzen beide namen naar dezelfde lijst. Een wijziging met `append` via de ene naam is dan ook via de andere naam te zien. Dat is passend voor twee delen van een programma die bewust één agenda delen. Het kan een ontwerpfout zijn als een tweede gebruiker een eigen variant moet kunnen maken zonder de eerste te beïnvloeden.

:::example Een zelfstandig draaiboek
Je wilt een werkkopie maken van een lijst met twee demonstraties. Omdat de elementen tekstwaarden zijn, is een kopie van de buitenste lijst hier voldoende. De wijziging aan de kopie voegt één plek toe. De oude lengte blijft 2 en de nieuwe lengte wordt 3.

```python
draaiboek = ["Licht", "Klank"]
variant = draaiboek.copy()
variant.append("Spiegel")
print(len(draaiboek), len(variant))
```

De uitvoer is `2 3`. Bij `variant = draaiboek` zou de uitvoer `3 3` zijn. De twee lengtes meten dan hetzelfde object.
:::

Een kopie met `copy` kopieert de buitenste lijst. Als een element zelf een lijst is, kan het binnenste object nog gedeeld zijn. In een agenda met één binnenste lijst per zaal zou een toevoeging aan zo'n binnenste lijst beide agenda's kunnen raken. Je kunt een functie ook zo opzetten dat ze de gekregen lijst alleen leest en een nieuw resultaat teruggeeft. De aanroeper kan dan voor een nieuw ontwerp een compleet andere agenda aanbieden zonder te hoeven raden naar eerdere wijzigingen.

{{ exercises: 11-019, 11-020 }}

## Van een rij naar een hiërarchie

Een zaalindeling kan een verdieping met kamers bevatten en een kamer weer kleinere zones. Om te weten welke zone onder welke kamer valt, leg je de ouder-kindrelatie vast. Een **gewortelde boom** heeft één wortel. Elke andere knoop heeft precies één ouder en ligt via die ouders onder de wortel. Een knoop zonder kinderen heet een blad. Een boom met alleen de wortel heeft één blad. De boomstructuur maakt het mogelijk om een hele kamer met haar zones als een deelboom te behandelen.

![Een wortel met twee kamers, waarvan één twee zones bevat](/images/technologie-en-informatica/m11-boom-en-graaf.svg "Links een zaalindeling als gewortelde boom, rechts een graaf van doorgangen")

Links staat Expohal aan de top. De lijnen lopen naar Kamer A en Kamer B. Kamer A heeft twee kinderen, Zone 1 en Zone 2. Kamer B is zelf een blad. Onder A zijn drie knopen als je A meetelt. In de volledige boom zijn vijf knopen, waarvan drie bladeren. Er zijn vier verbindingen tussen ouder en kind. In een eindige gewortelde boom heeft elke knoop behalve de wortel één verbinding met haar ouder. Bij $n$ knopen levert dat $n - 1$ verbindingen op.

Het aantal niveaus hangt af van de telafspraak. Je kunt vanaf de wortel op niveau 0 tellen. Dan staan Zone 1 en Zone 2 op niveau 2 en staat Kamer B op niveau 1. Wanneer iemand spreekt over een boom van drie niveaus, kan die persoon de niveaus 0, 1 en 2 meetellen. Wie de diepte in het aantal verbindingen meet, krijgt voor het diepste punt 2. Zet de afspraak daarom bij het getal.

{{ exercises: 11-021, 11-022 }}

## Tellen in een boom

In het voorbeeld stelt elke knoop een paar voor met een naam en een lijst kinderen. Een paar is hier een korte vaste bundel van twee waarden. De namen zijn bedoeld voor herkenning door een bezoeker. Voor de telling speelt de naam geen rol. De functie `tel_knopen` telt eerst de knoop zelf als één en telt daarna de uitkomst voor ieder kind erbij. Bij een leeg kinderlijstje wordt de lus nul keer uitgevoerd. Dat is het basisgeval van deze recursieve versie.

:::example Een deelboom combineren
Start bij de Expohal. Het kind Kamer A levert drie knopen op, doordat de kamer zelf en haar twee zones meetellen. Kamer B levert één knoop op. De wortel telt ook mee. Dat geeft $1 + 3 + 1 = 5$ knopen. Als iedere kamer en iedere zone onder precies één ouder valt, zijn de deelbomen van de kinderen onderling gescheiden.

```python
def tel_knopen(knoop):
    naam, kinderen = knoop
    totaal = 1
    for kind in kinderen:
        totaal += tel_knopen(kind)
    return totaal

kamer_a = ("Kamer A", [("Zone 1", []), ("Zone 2", [])])
kamer_b = ("Kamer B", [])
hal = ("Expohal", [kamer_a, kamer_b])
print(tel_knopen(hal))
```

De uitvoer is `5`. Voor een enkele bladknoop geeft de functie `1`. Bij een model waarin dezelfde knoop onder twee ouders verschijnt telt dit programma beide voorkomens. Als je unieke knopen wilt tellen, moet je eerst bepalen hoe het programma de identiteit van een knoop herkent.
:::

Het voordeel van deze voorstelling is dat verplaatsen van een complete kamer samen kan gaan met het verplaatsen van al haar zones. Een vraag over de eerstvolgende demonstratie zou in deze boom aanvullende volgordegegevens vragen. Een agenda en een zaalindeling gebruiken daarom verschillende structuren, ook als in beide dezelfde namen voorkomen.

{{ exercise: 11-023 }}
