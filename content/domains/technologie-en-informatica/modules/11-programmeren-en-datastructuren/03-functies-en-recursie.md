## Eén naam voor één berekening

Je wilt voor een vergaderruimte stoelen plannen. Drie afdelingen gebruiken dezelfde regel: het aantal stoelen is het aantal deelnemers plus een afgesproken reserve. Als iedereen de formule overneemt, kunnen de versies na verloop van tijd uit elkaar lopen. Door de berekening een naam te geven, kun je haar vanuit verschillende delen van een programma gebruiken. De aanroep laat zien wat de taak is en welke gegevens ervoor nodig zijn.

:::question Welke details heeft de beller nodig?
Een collega wil voor 14 deelnemers met 3 reservestoelen een opstelling maken. Welke gegevens moet die collega aan de berekening doorgeven? Welke details kunnen binnen de berekening blijven als de afspraak over de reserve duidelijk is?
:::

Een functie heeft parameters, uitvoerbare regels en doorgaans een resultaat dat met `return` wordt teruggegeven. In `def benodigde_stoelen(deelnemers, reserve):` zijn `deelnemers` en `reserve` de parameters. Bij `benodigde_stoelen(14, 3)` zijn 14 en 3 de argumenten. Voor die aanroep worden de parameters gebonden aan deze waarden. Een andere aanroep krijgt eigen bindingswaarden. Namen die je alleen binnen de functie aanmaakt, zijn in dit voorbeeld buiten die functie niet beschikbaar.

:::example Dezelfde afspraak voor verschillende groepen
Beide argumenten zijn gehele aantallen van nul of hoger. Voor 14 deelnemers en 3 stoelen reserve geeft de functie 17 stoelen. Voor 8 deelnemers en 2 stoelen reserve geeft zij 10 stoelen. De totale bestelling voor twee afzonderlijke opstellingen is daarmee 27 stoelen.

```python
def benodigde_stoelen(deelnemers, reserve):
    return deelnemers + reserve

zaal_a = benodigde_stoelen(14, 3)
zaal_b = benodigde_stoelen(8, 2)
print(zaal_a + zaal_b)
```

Je kunt de resultaten optellen doordat `return` de waarde aan de aanroeper teruggeeft. Het scherm toont alleen de uitkomst van de laatste regel.
:::

{{ exercises: 11-009, 11-010 }}

## Een functie krijgt een contract

De afspraken over invoer en uitvoer vormen samen een **functiecontract**. Daarin staat wat de functie verwacht en welke uitvoer ze voor geldige invoer belooft. Bij een lijst van duurmetingen in minuten kun je afspreken dat een lege lijst geen bekende gemiddelde duur heeft. Python gebruikt `None` om de afwezigheid van een waarde uit te drukken. Een lege lijst laten eindigen in `None` maakt het mogelijk voor de aanroeper om een bijbehorende melding te tonen.

```python
def gemiddelde_minuten(duurmetingen):
    if len(duurmetingen) == 0:
        return None
    return sum(duurmetingen) / len(duurmetingen)

print(gemiddelde_minuten([4, 6, 8]))
print(gemiddelde_minuten([]))
```

De uitkomsten zijn `6.0` en `None`. `len` telt de elementen en `sum` telt de getallen op. Een lijst met één meting van nul minuten geeft `0.0`. Daar is wel een meting gedaan. Voor de rest van het programma is dit verschil belangrijk. Een functie die gemeten nul en afwezigheid samenvoegt, dwingt de aanroeper te gokken of maakt een verkeerde melding mogelijk.

Je kunt de berekening testen met een lege lijst, één meting en meerdere metingen. Kijk ook welke zaken het contract buiten het model houdt. Hier zijn alle gegeven metingen geldige duren in dezelfde eenheid. Als sommige waarden in seconden staan, moet de aanroeper de eenheden gelijkmaken of moet de functie een eenheid per meting verwerken. Een test met drie willekeurige getallen kan een verkeerde aanname over eenheden niet ontdekken.

{{ exercises: 11-011, 11-012 }}

## Een kleinere versie van dezelfde vraag

Voor een reeks trapmarkeringen wil je de som van de positieve gehele nummers tot en met een opgegeven hoogte berekenen. Bij hoogte 4 heb je nummers 1, 2, 3 en 4. Je kunt eerst vragen naar de som tot en met hoogte 3 en daar 4 bij optellen. Die nieuwe vraag heeft dezelfde vorm, maar een kleinere invoer. Wanneer een functie zichzelf op zo'n deelprobleem aanroept, heet dat **recursie**.

Het basisgeval legt vast wanneer de functie meteen antwoord heeft. Bij hoogte nul zijn er geen markeringen en is de som nul. De recursieve stap roept de functie aan voor hoogte min één. Voor gehele hoogtes van nul of hoger bereik je het basisgeval omdat de hoogte iedere keer één afneemt. Een negatieve ingang valt buiten die afspraak. De aftelling zou dan steeds verder van nul komen.

:::example Openstaande optellingen
De vraag bij 4 wordt ‘4 plus de uitkomst bij 3’. Bij 3 ontstaat ‘3 plus de uitkomst bij 2’. Dezelfde regel levert daarna de vragen bij 1 en 0. Zodra 0 zijn antwoord geeft, kunnen de openstaande berekeningen worden afgemaakt. De sommen bij 1, 2, 3 en 4 zijn respectievelijk 1, 3, 6 en 10. De uitkomst is de som van vier nummers.

```python
def som_markeringen(hoogte):
    if hoogte == 0:
        return 0
    return hoogte + som_markeringen(hoogte - 1)

print(som_markeringen(4))
```

Er zijn vijf functieaanroepen, omdat het basisgeval ook een aanroep heeft. De grootste diepte is vijf als je het aantal actieve aanroepen telt.
:::

{{ exercises: 11-013, 11-014 }}

## De vorm van het probleem kiezen

Je kunt de som van de trapmarkeringen ook met een lus berekenen. Een lus gebruikt één lopende teller en één lopend totaal. De recursieve versie houdt tijdens het afdalen openstaande berekeningen vast. Python bewaart daarvoor per actieve functieaanroep informatie. Bij voldoende diepe recursie kan Python de recursiegrens bereiken. Een gewone lus is voor een lange rechte reeks goed leesbaar en gebruikt voor deze telling geen groeiende keten van aanroepen.

```python
def som_markeringen(hoogte):
    totaal = 0
    for nummer in range(1, hoogte + 1):
        totaal += nummer
    return totaal

print(som_markeringen(4))
```

`range(1, hoogte + 1)` levert de gehele getallen vanaf 1 tot vlak vóór `hoogte + 1`. Bij hoogte 4 loopt de teller daardoor tot en met 4. Bij hoogte 0 krijgt de lus nul rondes.

Recursie past goed wanneer de invoer zelf al uit kleinere stukken van dezelfde vorm bestaat. Denk aan een zaal die uit vakken bestaat en een vak dat opnieuw uit kleinere vakken kan bestaan. Je kunt de telling dan per vak op dezelfde manier schrijven. In beide vormen blijft dezelfde vraag gelden: wat is de uitvoer bij het eenvoudigste geval, en hoe kun je het antwoord op een groter geval controleren met antwoorden op kleinere gevallen?

{{ exercises: 11-015, 11-016 }}
