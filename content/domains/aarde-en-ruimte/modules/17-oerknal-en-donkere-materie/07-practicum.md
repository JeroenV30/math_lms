## Twee meetreeksen, één werkwijze

Je gaat twee fictieve meetreeksen terugbrengen tot getallen die een model kan voorspellen. De eerste is een radio-ontvanger met een overschot op één frequentie. De tweede is een reeks rotatiesnelheden in de buitenste delen van een sterrenstelsel. Je oefent dezelfde werkwijze met uiteenlopende instrumenten. Behandel eerst de kalibratie en houd eenheden consequent. Kies daarna welke vergelijking je maakt en bepaal welke aanname de conclusie het sterkst beïnvloedt.

Maak een blad met voor iedere proef een kolom voor de waarneming, een voor de modelvoorspelling en een voor het verschil. Zet bij die laatste kolom wat die aftrekking betekent. Bij de antenne gaat het om een overschot in effectieve ruistemperatuur. Bij de rotatiekromme neem je de gemeten snelheid verminderd met de snelheid die uit een beperkt massamodel volgt. Als een verschil vooral ontstaat doordat je een variabele vergat, is de eerste taak de oorspronkelijke meting of de modelkeuze te verbeteren. Als het verschil standhoudt kan een tweede waarneming de verklaringen uit elkaar trekken.

## Werken met een restterm

Een ontvanger geeft tijdens drie metingen in verschillende richtingen 6,4 K, 6,7 K en 6,5 K aan. Een achtergrondmodel voor de atmosfeer en de antenne geeft in elk geval 3,1 K als gezamenlijke bijdrage. Voor deze oefening meet je bij dezelfde hoogte boven de horizon. Daardoor is een gelijke bijdrage van de lucht voor alle drie richtingen een redelijke eerste schatting. Schrijf alle waarden op voordat je het gemiddelde berekent. Het minimum en maximum zijn van belang als je wilt zien of één richting sterk afwijkt.

| Richting | Totaal (K) | Geschatte bijdrage (K) |
| --- | ---: | ---: |
| Noord | 6,4 | 3,1 |
| Oost | 6,7 | 3,1 |
| Zuid | 6,5 | 3,1 |

:::example Afzonderlijke fouten tellen anders mee
De minimumwaarde na aftrek is 3,3 K. Het maximum is 3,6 K. Vergelijk je alleen noord met oost, dan valt de gemeenschappelijke aftrek weg en blijft een verschil van 0,3 K. Neem nu aan dat de ruis op elke afzonderlijke meting ongeveer 0,2 K is, onafhankelijk van de andere metingen. Dan is de standaardonzekerheid van het verschil ongeveer 0,28 K. Klopt dit? Het verschil tussen die twee richtingen bedraagt ongeveer één standaardonzekerheid. Een gemeenschappelijke kalibratiefout verschuift beide waarden samen en kan het gemiddelde wijzigen zonder een groter verschil tussen deze richtingen te geven.
:::

Herbereken de resttermen met 3,3 K als gezamenlijke bijdrage. Vergelijk vervolgens twee zaken afzonderlijk: hoeveel het gemiddelde verschoof en hoeveel de spreiding door de gewijzigde aanname veranderde. Die vergelijking voorkomt dat je uit de kleine spreiding ten onrechte grote nauwkeurigheid voor de absolute waarde afleidt. Geef daarna aan wat een andere instrumentopstelling zou kunnen testen. Een tweede frequentie meet een nieuwe plek op het spectrum. Een ander instrument op dezelfde frequentie helpt juist controleren of het overschot met de eerste ontvanger samenhing.

{{ exercises: 17-028, 17-029 }}

## De vorm van een rotatiekromme

Een modelstelsel heeft aan de buitenkant drie gemeten snelheden. De correctie voor kijkhoek is in deze getallen al verwerkt. Voor het eerste model mag je aannemen dat bijna alle massa binnen 4 kpc ligt. Stem de modelcurve op de gemeten waarde bij 4 kpc af. Voorspel vervolgens met $v\propto 1/\sqrt{r}$ de snelheid op 9 en 16 kpc. Voor het tweede model neem je een bolvormige massaverdeling met ingesloten massa evenredig met de straal, wat een constante snelheid geeft in dit meetbereik.

| Straal (kpc) | Omloopsnelheid (km/s) |
| ---: | ---: |
| 4 | 180 |
| 9 | 178 |
| 16 | 184 |

Bij de eerste voorspelling wordt 9 kpc vergeleken met 4 kpc en is de straalfactor $9/4$. De wortel daarvan is $3/2$. Daardoor verwacht je bij 9 kpc een snelheid van 120 km/s. Het vlakke model komt uit op 180 km/s. Vergelijk beide waardes met 178 km/s en schrijf de verschillen in dezelfde richting op. Als de snelheidsonzekerheid 8 km/s per punt is, ligt een verschil van 2 km/s bij 9 kpc binnen de onzekerheid van dat punt. Een verschil van 58 km/s is veel groter. Houd in gedachten dat beide modellen hun afstemming bij 4 kpc delen. Wie formeel toetst moet de onzekerheid van dat eerste punt meerekenen.

{{ exercises: 17-030, 17-031 }}

## Formuleer een beslissende vervolgmeting

:::challenge Van resultaat naar onderzoeksvraag
Maak op basis van de rotatiekromme een onderzoeksnotitie van vier korte alinea's. Beschrijf eerst de meting van 9 kpc en de gekozen ijking op 4 kpc. Bereken in de tweede alinea beide voorspellingen bij 16 kpc en vergelijk ze met 184 km/s. Geef in de derde alinea aan wat er verandert als alle snelheden door een fout in de projectie met dezelfde factor gecorrigeerd moeten worden. Bedenk in de vierde alinea één aanvullende waarneming die een uitgestrekte massaverdeling onderscheidt van een te lage schatting van gewone materie. Benoem wat je zou meten, welk patroon je verwacht en waardoor de proef dubbelzinnig kan worden.
:::

Een controle bij de derde alinea is om de verhoudingen tussen de snelheden te vergelijken. Als je alle waarden met dezelfde factor vermenigvuldigt en de compacte curve opnieuw aan het eerste punt ijkt, blijven die verhoudingen gelijk. Een verkeerd gekozen constante hoek beïnvloedt de absolute massa, die met het snelheidskwadraat mee verandert, maar kan de vlakke vorm van deze meetreeks niet zomaar in een afname volgens $1/\sqrt{r}$ veranderen. Bij een schijf die kromgetrokken is kan de helling wel met straal veranderen. Dan is aan alle meetpunten dezelfde projectiefout toeschrijven een extra aanname die je met beelden en een volledige snelheidskaart moet onderzoeken.

Een mogelijke vervolgmeting zoekt naar lenswerking door veel vergelijkbare stelsels heen. Een signaal op grotere afstanden, waar weinig sterrenlicht is, is binnen algemene relativiteit te vergelijken met een bijdrage van een uitgestrekte halo. De proef vraagt nog steeds een schatting van het gas en van bijdragen langs de gezichtslijn. Kies je een radiokaart van waterstofgas, dan is de vraag meer direct of gewone materie op grote stralen onderschat is. Met beide soorten waarneming kun je nagaan of de schatting van de gewone massa en het totaal langs onafhankelijke weg bij dezelfde ruimtelijke verdeling uitkomen.

{{ exercises: 17-032, 17-033 }}
