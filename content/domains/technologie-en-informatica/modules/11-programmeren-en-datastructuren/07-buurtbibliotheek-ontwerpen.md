## Beschrijf de opdracht voordat je rekent

Een buurtbibliotheek bereidt een middag voor waarop bezoekers gereserveerde boeken ophalen. Een vrijwilliger maakt bij de ingang een lijst van kasten die via de open gangpaden bereikbaar zijn. Een tweede vrijwilliger schat hoeveel afhaaltijd nodig is voor de kasten op die lijst. Per kast is het aantal gereserveerde exemplaren bekend. De bibliotheek rekent met gemiddeld 2 minuten behandeling per exemplaar. Looptijd valt buiten die schatting. Voor de les zijn alle gangpaden tweerichtingsverkeer en zijn kastnamen uniek.

De bibliotheek heeft ook een indeling naar afdeling. Zo kan Kast Noord onder Jeugd vallen terwijl Kast Zuid onder Reizen valt. De indeling geeft antwoord op een vraag over beheer. Voor de middag gaat het om een vraag over doorgangen. Een kast kan tot de afdeling Jeugd behoren en via een doorgang bij Reizen uitkomen. Je kunt een afdelingsboom daarom als afzonderlijk gegeven bewaren, ook als het programma voor deze planning alleen een plattegrond nodig heeft.

Maak eerst twee toetsbare eisen. De uitvoer moet elke kast tonen die via nul of meer open gangpaden vanaf de opgegeven start bereikbaar is en een reserveringsaantal heeft. Elke gevonden kast telt één keer mee, ook wanneer er twee routes naartoe lopen. Het tweede resultaat is de geschatte behandelingstijd in minuten voor die kasten. Als er geen kasten bereikbaar zijn, krijg je een lege lijst en nul minuten. Als een kast bereikbaar is en nul gereserveerde exemplaren heeft, staat die kast wel in de lijst.

## Vergelijk twee ontwerpen

Je kunt de plattegrond opschrijven als een lijst van paren, met één paar per open gangpad. Dat lijkt op een overzicht waarmee een medewerker kan nagaan welke doorgangen zojuist zijn geopend. Een tweede variant gebruikt per locatie een lijst met aangrenzende locaties. Dat past bij het doorlopen: zodra je een plek onderzoekt, geeft de structuur meteen haar buren.

| Vraag bij het ontwerp | Lijst met paren | Burenlijst per plek |
| --- | --- | --- |
| Hoe leg je één open gangpad vast? | Eén paar toevoegen | Onder beide plekken een buur opnemen |
| Hoe vind je de buren van één plek? | Paren nalopen op die plek | De lijst bij die plek opvragen |
| Hoe modelleer je een geïsoleerde plek? | Met een afzonderlijke lijst van locaties | Met een lege burenlijst |
| Wat controleer je bij wijziging? | Of het paar geldig is | Of beide richtingen overeenkomen |

Voor een eenmalige handmatige inventarisatie is één rij per gangpad overzichtelijk. Voor deze middag verwacht de bibliotheek dat ze na een wijziging vanaf meerdere ingangen wil kunnen narekenen. Dan is de burenlijst een passende werkvorm: de functie die onderzoekt welke kasten bereikbaar zijn krijgt direct de buren bij elke plek. De invoercontrole blijft van belang. Als bij een tweerichtingsgangpad maar één van de twee vermeldingen wordt verwijderd, gaat het model zich als een deels eenrichtingsnet gedragen. De uitkomst kan dan afhangen van een richting die in de bibliotheek niet als beperking geldt.

## Laat de functies samenwerken

Bepaal in een eerste functie alle bereikbare plekken. Een tweede functie mag het aantal gereserveerde exemplaren bepalen aan de hand van de gevonden plekken. Een volgordekeuze voor de getoonde lijst is een presentatiedetail. Alfabetische volgorde is nuttig om te vergelijken met een inventarislijst. De behandelingstijd blijft gelijk als je voor de presentatie een andere volgorde kiest. Hier onderzoekt de eerste functie de plekken binnen hun ontdekkingsvolgorde met een wachtrij. Zo worden ruimten die via minder doorgangen bereikbaar zijn het eerst verwerkt.

```text
Gegeven open doorgangen, een start en aantallen per kast
Zet de start bij gevonden plekken en nog te onderzoeken plekken
Onderzoek telkens één plek en plan haar onbekende buren in
Houd van de gevonden plekken de bekende kasten over
Tel hun reserveringen op en vermenigvuldig met 2 minuten
Geef de namen op alfabet en vermeld de behandelingstijd
```

:::example Twee kasten en één afgesloten kast
Vanaf Hal bereik je Kast Noord en via een tussenpunt ook Kast Zuid. Kast Oost staat op de plattegrond als geïsoleerde plek. Er zijn 4 gereserveerde exemplaren bij Noord, 3 bij Zuid en 5 bij Oost. De bereikbare kasten bevatten $4 + 3 = 7$ gereserveerde exemplaren. Met 2 minuten per exemplaar wordt de planning 14 minuten. De schatting blijft onder 24 minuten, de tijd om alle drie de kasten te verwerken. Het verschil van 10 minuten komt overeen met de 5 exemplaren bij de afgesloten kast.

```python
from collections import deque


def kasten_vanaf(buren, start, reserveringen):
    wachtrij = deque([start])
    gepland = {start}
    kasten = []
    while wachtrij:
        plek = wachtrij.popleft()
        if plek in reserveringen:
            kasten.append(plek)
        for buur in buren[plek]:
            if buur not in gepland:
                gepland.add(buur)
                wachtrij.append(buur)
    return kasten


def afhaalplan(buren, start, reserveringen):
    kasten = sorted(kasten_vanaf(buren, start, reserveringen))
    exemplaren = sum(reserveringen[kast] for kast in kasten)
    return kasten, 2 * exemplaren

buren = {
    "Hal": ["Kast Noord", "Kruising"],
    "Kast Noord": ["Hal"],
    "Kruising": ["Hal", "Kast Zuid"],
    "Kast Zuid": ["Kruising"],
    "Kast Oost": [],
}
reserveringen = {"Kast Noord": 4, "Kast Zuid": 3, "Kast Oost": 5}
print(afhaalplan(buren, "Hal", reserveringen))
```

De uitvoer is `(['Kast Noord', 'Kast Zuid'], 14)`. Met `popleft()` haal je de plek vooraan in de wachtrij op. Nieuwe buren komen achteraan. De functie `kasten_vanaf` verzamelt uit die plekken alleen de namen die als sleutel in het woordenboek met reserveringen staan. Daarna telt `afhaalplan` de aantallen bij die kastnamen op. Het model veronderstelt dat de beginplek en elke genoemde buur een vermelding in `buren` hebben.
:::

{{ exercises: 11-029, 11-030 }}

## Test wat kan veranderen

Controleer het ontwerp eerst op een kleine plattegrond waarvan je de uitkomst met de hand kunt bepalen. Start op Hal en sluit het gangpad naar Kruising in beide richtingen. Kast Noord blijft bereikbaar en Kast Zuid valt weg. De uitkomst verandert naar 8 minuten. Voeg je het gangpad weer toe en maak je ook een verbinding tussen Noord en Zuid, dan is er een cyclus. De kastenlijst en de 14 minuten blijven gelijk. Dat test of het programma per bereikbare kast telt.

Je kunt ook vertrekken bij Kast Oost. Met nul doorgangen is de start zelf bereikbaar, dus de uitvoer moet Kast Oost en 10 minuten zijn. Als de beginplek een geïsoleerde hal zonder reserveringen is, krijg je een lege lijst en nul minuten. Dat onderscheid test of ‘de start is gevonden’ en ‘de start is een kast’ als twee afzonderlijke voorwaarden werken.

:::challenge Plan met een tijdlimiet
De bibliotheek heeft vanaf ingang Hal drie bereikbare kasten. Bij kast A staan 3 reserveringen, bij B 2 en bij C 4. Bij een vierde kast D staan 5 reserveringen, maar geen pad verbindt die kast met Hal. Er is tijd voor maximaal 12 minuten behandeling en een gekozen kast moet helemaal worden afgehandeld. De vrijwilliger wil zo veel mogelijk exemplaren klaarzetten. Maak twee mogelijke combinaties van kasten en bepaal welke combinatie de meeste exemplaren oplevert binnen de tijd. Geef ook aan wat je antwoord wordt als er door een nieuw gangpad een tweede route naar kast C ontstaat, terwijl D onbereikbaar blijft.
:::

{{ exercises: 11-031, 11-032, 11-033 }}

Een productieplanning kan bovendien verschillen in looptijd, wachttijd en toegankelijkheid moeten verwerken. Een extra meetwaarde heeft pas betekenis als je weet welke beslissing ermee wordt ondersteund. Wanneer iemand alleen wil weten of de middag met één vrijwilliger haalbaar is, kan één totale tijdschatting volstaan. Wanneer bezoekers een gegarandeerde afhaaltijd krijgen, zijn reistijd en spreiding in behandeltijd belangrijker. Het gekozen model bepaalt welke conclusies je kunt trekken.
