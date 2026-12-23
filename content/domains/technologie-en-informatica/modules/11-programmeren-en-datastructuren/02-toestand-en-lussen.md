## Een naam krijgt een waarde

Bij een werkplaats komen gedurende een middag bakken met onderdelen binnen. Je wilt weten hoeveel onderdelen klaarstaan voor verwerking. De beginvoorraad is bekend. Elke binnengekomen bak levert een aantal op. De eerste ontwerpkeuze is waar je de stand bewaart. Met een apart getal voor elke mogelijke tussenstand zou je vooraf moeten weten hoeveel bakken er komen. Met één variabele voor de actuele stand kun je na elke levering dezelfde bewerking toepassen.

:::question Volg de naam
Een lade bevat 6 onderdelen. Je voert achtereenvolgens een levering van 3 en een levering van 5 in. Wat moet de naam `voorraad` betekenen direct vóór de laatste levering? Welke waarde zou je verliezen als je bij de laatste stap alleen `voorraad = 5` schrijft?
:::

In Python staat de nieuwe waarde rechts van `=`. Python bepaalt eerst die waarde en bindt vervolgens de naam links eraan. De uitdrukking `voorraad = voorraad + levering` gebruikt dus de oude stand om een nieuwe stand te berekenen. Het is een instructie die de toestand wijzigt. De vergelijking `voorraad == levering` levert daarentegen een waarheidswaarde op. Een vergelijking stelt een vraag over de huidige waarden. Een toekenning past een binding aan. Een tekst zoals `"6"` en het getal `6` zijn ook verschillende soorten waarden. Voor een voorraadberekening werk je met gehele getallen.

:::example Van beginvoorraad naar eindstand
Neem een beginvoorraad van 6 onderdelen en twee leveringen van respectievelijk 3 en 5 onderdelen. Na de eerste toekenning bevat de stand $6 + 3 = 9$ onderdelen. Na de tweede bevat die $9 + 5 = 14$ onderdelen. De uitkomst is minstens de beginvoorraad omdat beide leveringen positief zijn.

```python
voorraad = 6
voorraad = voorraad + 3
voorraad = voorraad + 5
print(voorraad)
```

De uitvoer is `14`. De 9 komt in de berekening wel voor en verschijnt niet op het scherm. `print` laat de waarde zien die op dat moment aan de naam is gebonden.
:::

{{ exercises: 11-001, 11-002 }}

## Herhalen voor alle leveringen

Een `for`-lus doorloopt de elementen van een verzameling in de volgorde die die verzameling levert. Voor een Python-lijst is dat de volgorde van de posities. In `for levering in leveringen:` staat `levering` in elke ronde voor één element. Het ingesprongen deel eronder heet het luslichaam. Zodra er geen nieuw element is, gaat Python verder bij de eerstvolgende instructie buiten dat lichaam.

:::example Optellen tijdens het doorlopen
Je start met 4 onderdelen en krijgt een lijst met 2, 0 en 6 onderdelen per levering. Begin bij 4. Elke ronde telt één leveringswaarde op. De stand wordt eerst 6, blijft dan 6 en eindigt op 12 onderdelen. Het aantal rondes is 3 en de toename is 8 onderdelen.

```python
voorraad = 4
leveringen = [2, 0, 6]
for levering in leveringen:
    voorraad = voorraad + levering
print(voorraad)
```

De uitvoer is `12`. Met `leveringen = []` wordt het luslichaam nul keer uitgevoerd en verschijnt `4`. De lege lijst is een gewone invoer met een duidelijke betekenis.
:::

Bij het controleren beweer je vooraf iets concreets over de toestand. Na elke ronde is de stand de beginvoorraad plus alle leveringen die al verwerkt zijn. Zo'n afspraak heet een **lusinvariant**. Bij de start zijn er nog geen verwerkte leveringen. De beginvoorraad voldoet dan aan de afspraak. Elke ronde neemt de volgende levering erbij en bewaart de afspraak. Wanneer de lus klaar is, zijn alle leveringen verwerkt. Zo koppel je de toestand aan de uitvoer waarop iemand rekent.

{{ exercises: 11-003, 11-004 }}

## Eerst beslissen, dan tellen

Stel nu dat elke bak ook afgekeurde onderdelen kan bevatten, terwijl je per bak al weet hoeveel bruikbare onderdelen erin zitten. Je krijgt de rij `[5, 0, 3, 0]` en wilt naast de voorraad ook weten hoeveel bakken werkelijk iets hebben bijgedragen. Een voorwaarde maakt onderscheid tussen een nul en een positieve waarde. Met `if bruikbaar > 0:` wordt het ingesprongen blok alleen uitgevoerd als de vergelijking waar is.

```python
bruikbaar_per_bak = [5, 0, 3, 0]
bijdragende_bakken = 0
for bruikbaar in bruikbaar_per_bak:
    if bruikbaar > 0:
        bijdragende_bakken += 1
print(bijdragende_bakken)
```

`bijdragende_bakken += 1` verhoogt hier de teller met één. De uitkomst is 2 bakken. Een andere opdracht kan vragen om 8 onderdelen. De teller voor bakken moet dan per positieve waarde met één stijgen, terwijl de teller voor onderdelen met die waarde zelf stijgt. Beide tellers kunnen in dezelfde lus staan. Door de eenheden bij de variabelen te noemen, zie je sneller welke bewerking bij welke uitvoer hoort.

Een voorwaarde kan ook gevoelig zijn voor gelijkheid. Als een bak met exact 4 onderdelen mee mag doen bij de eis ‘minstens vier’, gebruik je `>= 4`. Met `> 4` zou hij worden overgeslagen. Een invoer met alleen 4 is een klein geval waarmee je precies dit verschil aantoont. Met alleen 2 en 6 zou je de fout missen.

{{ exercises: 11-005, 11-006 }}

## Stoppen zodra de toestand voldoet

Wanneer de werkplaats onderdelen in vaste porties aanvult tot een grens is bereikt, is het aantal rondes vooraf vaak geen deel van de invoer. Met `while` laat je dat aantal afhangen van een voorwaarde. Stel dat er 5 onderdelen in de lade liggen en een standaardbak 4 onderdelen toevoegt. Er moeten minimaal 16 onderdelen klaarstaan. De stand is achtereenvolgens 5, 9, 13 en 17. De derde toevoeging haalt de grens. Een kleine overschrijding hoort bij het gebruik van hele bakken.

```python
voorraad = 5
capaciteit_bak = 4
minimum = 16
bakken = 0
while voorraad < minimum:
    voorraad += capaciteit_bak
    bakken += 1
print(bakken, voorraad)
```

De uitvoer is `3 17`. De voorwaarde wordt vóór elke ronde getoetst. Als de beginstand al 16 is, blijft het aantal gebruikte bakken nul. Voor een beginsituatie onder de grens moet de capaciteit positief zijn. Met nul onderdelen per bak verandert de stand niet en blijft de voorwaarde waar. Daarom hoort ook bij een eenvoudige lus een afspraak over de toegestane invoer.

{{ exercises: 11-007, 11-008 }}
