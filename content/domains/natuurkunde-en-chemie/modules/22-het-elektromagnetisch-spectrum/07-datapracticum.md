## Het filter vergelijken met een referentie

Je krijgt een willekeurig gekozen zichtbaar filter en drie banden van een virtuele spectrometer. De onderzoeksvraag is of de transmissie bij 550 nm lager is dan bij 500 én 600 nm, gegeven de meetgrenzen. Dat is een smallere vraag dan welk materiaal het filter bevat. Je onderzoekt hier één monster en drie banden. Het doel is om met een expliciete maat voor de onzekerheid te bepalen of een consistent verschil overblijft.

:::practice Drie meetkanalen
Alle gegevens zijn gesimuleerd. De detector telt gedurende eenzelfde belichtingstijd in een band rond de opgegeven golflengte. Referentie en filtermeting hebben dezelfde bron en instellingen. Bij de referentie zit een lege houder in de bundel, bij de filtermeting dezelfde houder met het filter. Meet ook bij een afgesloten ingang om de achtergrond van de tellingen te schatten. Voor deze analyse gebruiken we grenzen van vijf tellingen onder en boven elke aflezing, inclusief de achtergrond. Dat is een afgesproken meetmodel voor deze tabel, zonder uitspraak over een statistisch betrouwbaarheidsniveau.
:::

| Bandcentrum (nm) | Referentie (tellingen) | Met filter (tellingen) | Achtergrond (tellingen) |
|---:|---:|---:|---:|
| 500 | 820 | 660 | 20 |
| 550 | 920 | 380 | 20 |
| 600 | 720 | 545 | 20 |

De lamp en de detector hebben samen een andere respons per band. Zelfs de ongefilterde referentie heeft een maximum bij 550 nm. Je vergelijkt daarom per band de gefilterde met de ongefilterde waarde. Als de bron tussen de metingen verandert, kan dat het resultaat beïnvloeden. Hier zijn de metingen in gekoppelde paren gedacht, met tussen de twee aflezingen per band geen verandering in bronsterkte.

## Achtergrond en verhouding

Noem de ruwe referentietelling $R$, de ruwe filtertelling $F$ en de achtergrond $B$. De geschatte transmissie in de meetrichting is $T=(F-B)/(R-B)$. De aanname daarbij is dat de respons lineair is over het gebruikte bereik, dat de achtergrond bij beide aflezingen gelijk is en dat de referentie boven de achtergrond uitkomt. Voor dunne banden is de uitkomst een gemiddelde waarin de bron, detector en gekozen bandbreedte meetellen. De positiewaarde 550 nm geeft het midden van de band aan.

:::example Het middelste kanaal
Bij 550 nm is de gecorrigeerde filtertelling $380-20=360$ en de gecorrigeerde referentietelling $920-20=900$. In deze twee aftrekkingen zijn de getallen tellingen. Hun verhouding $360/900 = 0{,}400$ is dimensieloos. Het filter geeft in dit kanaal dus 40,0 procent van het gecorrigeerde referentiesignaal door.

Bij 500 nm volgen 640 en 800 tellingen, dus $T=0{,}800$. Bij 600 nm volgen 525 en 700 tellingen, dus $T=0{,}750$. Hoe groot de signaalverschillen in tellingen zijn, hangt mede af van het referentieniveau. Vergelijken op basis van $T$ herleidt elk van de drie bandsignalen tot zijn eigen referentie.
:::

![De transmissiepunten bij 500, 550 en 600 nm met verticale onzekerheidsintervallen](/images/natuurkunde-en-chemie/m22-transmissie.svg "Dezelfde drie bandcentra met transmissie per band. Geef de tussenruimten geen betekenis zonder extra meetpunten.")

{{ exercises: 22-029, 22-030 }}

## Grenzen apart doorrekenen

Reken voor elke band een ruim minimum en maximum door. Na aftrekken kan zowel de gecorrigeerde teller als de gecorrigeerde noemer tien tellingen kleiner of groter zijn. Dat volgt door de ruwe aflezing en de achtergrond in tegengestelde richting met vijf tellingen te verschuiven. Door de kleinste teller met de grootste noemer te combineren en omgekeerd, krijg je een conservatief interval. Omdat dezelfde achtergrond in beide termen voorkomt, kunnen de twee extreme verschuivingen in een hoek van deze rechthoek niet altijd tegelijk optreden. De berekening levert veilige grenzen op onder de aangenomen meetgrenzen. Als de grenzen overlappen, kan een preciezere behandeling van de gedeelde achtergrond zinvol zijn.

:::example De uitersten rond 550 nm
Voor de middelste band varieert de teller in deze aanpak van 350 tot 370 tellingen. De noemer ligt tussen 890 en 910 tellingen. Met positieve waarden gaat de verhouding omhoog bij een grotere teller en omlaag bij een grotere noemer. Neem daarom $350/910$ en $370/890$. Afgerond naar buiten op tienden van procentpunten is dat 38,4 tot 41,6 procent. Er blijven slechts een paar procentpunten tussen de grenzen, terwijl de centrale uitkomsten bij de andere banden tientallen procentpunten hoger liggen.
:::

| Bandcentrum (nm) | Transmissie (%) | Ruim interval (%) |
|---:|---:|---:|
| 500 | 80,0 | 77,7 tot 82,3 |
| 550 | 40,0 | 38,4 tot 41,6 |
| 600 | 75,0 | 72,5 tot 77,6 |

De bovengrens bij 550 nm valt ruim onder de ondergrenzen bij beide buurpunten. Voor dit filter, deze meetrichting, deze banden en deze grenzen is de middelste transmissie dus lager. Je kunt op basis van drie bandmetingen geen precieze breedte van de dip bepalen. Een nieuwe meting bij 525 en 575 nm zou het verloop dichter bij het midden aftasten. Met fijnere stappen kun je bovendien zoeken of het minimum op 550 nm ligt of naast dat gekozen bandcentrum.

{{ exercises: 22-031, 22-032 }}

## Een nieuw experiment op papier

:::challenge Bepaalt de houder de dip?
Ontwerp een vervolgmeting met dezelfde virtuele spectrometer. Je vermoedt nu dat een afdekplaatje op de houder een eigen band rond 550 nm veroorzaakt. Bedenk welke combinaties van filter, plaatje en lege houder je zou meten, en hoe je voorkomt dat verandering van de lamp in de tijd voor een filtereffect doorgaat. Schrijf vooraf wat je zou besluiten als de dip zonder het plaatje verdwijnt, en wat als hij dan overblijft. Geef ook aan hoe je met overlopende of overlappende onzekerheidsintervallen omgaat.
:::

Je kunt een bronverandering opsporen door de lege houder tussen de monsteraflezingen opnieuw te meten. Als die controles hun eigen tijdstrend tonen, moet je die met de monsterwaarden vergelijken of de metingen bij stabielere omstandigheden overdoen. Meet je plaatje en filter afzonderlijk én samen, dan kun je bovendien testen of het product van de losse transmissies de gecombineerde beschrijft. Extra reflecties tussen de onderdelen kunnen die eenvoudige verwachting verstoren. Daardoor is de gezamenlijke meting een aparte toets van het model.
