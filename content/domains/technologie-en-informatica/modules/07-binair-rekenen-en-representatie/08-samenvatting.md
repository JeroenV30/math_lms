## Eerst lezen welke afspraak geldt

Met twee symbolen kun je veel verschillende patronen vormen. Acht posities geven 256 verschillende bytes. Als je een byte leest als een geheel getal zonder teken, tel je de gewichten van de posities met een 1 bij elkaar. In een hexadecimale weergave kun je elke groep van vier bits door één cijfer vervangen. Je verandert daarmee de schrijfwijze van het getal. Of je bijvoorbeeld met een telling, een teken of een kleurkanaal te maken hebt, volgt uit de rol van de byte in het systeem.

Bij binaire optelling ontstaan steeds twee mogelijke restcijfers in een kolom, 0 of 1. Zodra de som van die kolom ten minste twee bedraagt, neem je één groep van de volgende plaats mee. Controleer daarna of die extra plaats binnen de afgesproken opslagbreedte ligt. Een berekening op papier kan vanzelf breder worden. Een vaste teller heeft een gedragsregel nodig voor overloop.

:::summary Een systeem beschrijven
Begin bij het verschijnsel of object waar het om gaat. Bepaal welke verschillen teruggevonden moeten worden. Leg dan vast hoe je die verschillen in patronen omzet, welke gegevens de lezer nodig heeft en wat het systeem doet bij te weinig ruimte of bij storingen. Die vragen komen terug bij elk van de getallen, beelden en geluidsopnamen uit deze module.
:::

## Gegevensruimte en resolutie

Voor tekst ga je na welke bytes bij welk codepunt horen. In UTF-8 kunnen codepunten verschillende aantallen bytes vragen. Zelfs één zichtbaar teken kan uit meerdere codepunten bestaan. Voor een raster heb je de afmetingen, volgorde en pixelbetekenis nodig. Voor audio moet de ontvanger weten hoe vaak er is gemeten en hoeveel kanalen en niveaus er zijn. Meer samples per seconde en meer bits per sample veranderen verschillende onderdelen van de beschrijving. Bij gelijkblijvend meetbereik zorgen meer bits per sample voor kleinere kwantisatiestappen. Meer samples per seconde geeft een hogere theoretische grens aan de frequenties die bij passende filtering kunnen worden vastgelegd.

| Van gegevens naar opslag | Rekenen of afleiden | Voorwaarde |
|---|---|---|
| Aantal bitpatronen | $2^n$ voor $n$ bits | Elk bit heeft twee mogelijke standen. |
| Grootste hele waarde | $2^n-1$ | Vaste breedte, zonder teken. |
| Binaire waarde | Tel de gewichten bij de enen op. | Gewichten beginnen rechts bij 1. |
| Hexadecimale vorm | Groepeer bits vanaf rechts per vier. | Vul links aan met nullen als dat nodig is. |
| Ruwe rasterinhoud | Breedte × hoogte × bits per pixel | Geen bestandskop of opvulling. |
| PCM-gegevenssnelheid | Samplefrequentie × diepte × kanalen | Eén gegeven diepte per sample, zonder opvulling. |
| PCM-opslag | Gegevenssnelheid × tijdsduur | Zet de tijd in seconden bij een snelheid in bit/s. |
| Bits naar bytes | Deel door acht. | Voor reservatie in hele bytes rond je zo nodig naar boven af. |

:::example Een snelle ontwerpcontrole
Je probeert 4 s spraak op te nemen in mono bij 8.000 samples per seconde en 16 bit per sample. Zonder kop en opvulling geeft dat $4\cdot8\,000=32\,000$ samples. Elke sample vraagt 2 bytes. Reserveer dus 64.000 bytes voor de PCM-inhoud. Als de bedoeling was binnen 60.000 bytes te blijven, kan uitsluitend minder gegevens reserveren de opname niet passend maken. Onderzoek welke instelling je mag verlagen en welk verschil een luisteraar daardoor kan merken.
:::

## Twee soorten extra afspraken

Compressie legt het patroon in de inhoud op een zuinigere manier vast, bijvoorbeeld met een waarde en het aantal herhalingen. Een verliesloze methode levert de oorspronkelijke gegevens na uitpakken exact terug. Bij compressie met verlies bepaalt het vereiste gebruik hoeveel verschil toelaatbaar is. Schat de uitvoering zowel voor de verwachte invoer als voor een patroon dat de methode slecht verwerkt. Een gemiddelde winst kan samengaan met grotere uitschieters.

Een foutcode beperkt de verzameling van patronen die je over een kanaal verstuurt. Met even pariteit maakt één omkering een geldig woord ongeldig. Om te corrigeren moet je de waarschijnlijke oorspronkelijke keuze kunnen vaststellen. Bij drievoudige herhaling bepaalt stemmen die keuze zolang hooguit één bit per groep omkeert. Test het verschil tussen detecteren en corrigeren met een gecontroleerde verandering. Bereken vervolgens welk deel van je opslag- of verzendbudget opgaat aan de gekozen bescherming.

## Controleer of je de keuzes kunt uitleggen

Je bent klaar voor de toets als je een byte op meer dan één manier kunt lezen en kunt aangeven welke eigenschappen gelijk blijven bij een andere notatie. Je kunt ook bij de berekening van beeld- en geluidsopslag uitleggen welke aannames in je antwoord zitten. Als een ontwerp een verwerkingstijd of gegevensruimte beloofde, controleer je de claim op een grensgeval.

Kijk bij een keuzevraag welke eis doorslaggevend is. In een rasterbestand voor later onderzoek kan elke pixel tellen. Voor een voorvertoning kan herkenbaarheid binnen een klein budget volstaan. Voor een verbinding op afstand maakt het verschil of er tijd en een kanaal zijn om een fout bericht opnieuw op te vragen. Gebruik die voorwaarden om de alternatieven te vergelijken. Bij rekenvragen kun je de eenheden langs je berekening volgen en aan het einde controleren of het gevraagde aantal bits of bytes klopt.

{{ quiz }}
