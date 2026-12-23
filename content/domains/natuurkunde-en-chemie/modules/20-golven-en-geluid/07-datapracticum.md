In dit datapracticum onderzoek je of de snelheid van geluid bij twee frequenties in dezelfde lucht binnen de meetonzekerheid gelijk is. De tabellen zijn gesimuleerde meetgegevens. Je kunt de analyse volledig uitvoeren zonder een buis, geluidsbron of andere opstelling te bouwen.

## Een meetbaar patroon kiezen

Denk aan een lange buis die door een signaalgenerator en luidspreker in trilling wordt gebracht. Verderop in de buis bevindt zich een grens die geluid terugkaatst. In een deel van de buis meet een microfoon de amplitude van de druktrilling afhankelijk van de positie. Zoek opeenvolgende plaatselijke drukminima. Bij goed passende terugkaatsing geven die de knopen van de staande drukgolf aan. De afstand van knoop tot knoop is een halve golflengte, ook al zijn de posities van drukknopen en uitwijkingsknopen verschillend.

De lucht in het model heeft dezelfde samenstelling en een temperatuur van rond $20\ ^\circ\text{C}$. De signaalgenerator wordt ingesteld op $500{,}0\ \text{Hz}$ en daarna op $800{,}0\ \text{Hz}$. De onzekerheid van iedere ingestelde frequentie is $0{,}5\ \text{Hz}$. Voor het plaatsbepalen van een lokaal drukminimum gebruik je hier een conservatieve onzekerheidsmarge van $0{,}4\ \text{cm}$ per positie. Het model geeft een snelheid rond $343\ \text{m/s}$. Bij dezelfde snelheid voorspel je voor de hoge frequentie kleinere knoopafstanden.

## Het aantal intervallen tellen

| Minimum | Positie bij $500{,}0\ \text{Hz}$ (cm) | Positie bij $800{,}0\ \text{Hz}$ (cm) |
|---|---:|---:|
| 1 | 12,0 | 10,0 |
| 2 | 46,2 | 31,5 |
| 3 | 80,9 | 52,8 |
| 4 | 114,9 | 74,4 |
| 5 | 149,2 | 95,7 |

Kies per kolom de eerste en laatste positie en bereken de totale afstand. Er passen vier intervallen tussen vijf posities. Vergelijk ook eens de afzonderlijke verschillen. Kleine variaties zijn te verwachten bij een plaatsbepaling met beperkte precisie. Als de afstand tussen de minima in één richting blijft toenemen, kan het ook zinvol zijn om een oorzaak in de opstelling te zoeken. Een veranderende temperatuur over de lengte zou bijvoorbeeld de lokale geluidsnelheid kunnen beïnvloeden. Deze tabel is te klein om zo'n verklaring aan een kleine variatie toe te schrijven.

:::example De eerste snelheidschatting
Bij de lage frequentie is de gemeten totale afstand $137{,}2\ \text{cm}$. Deel door vier, zodat één interval $34{,}3\ \text{cm}$ bedraagt. Dit is een halve golflengte, dus $\lambda=68{,}6\ \text{cm}=0{,}686\ \text{m}$.

$$
v=(500{,}0\ \text{s}^{-1})(0{,}686\ \text{m})
=343{,}0\ \text{m/s}
$$

Dit is een centrale waarde vóór afronding met de onzekerheid. Als controle zou een golf van ongeveer $340\ \text{m/s}$ bij $500\ \text{Hz}$ een kleine $0{,}7\ \text{m}$ per periode afleggen. De gemeten golflengte past daarbij.
:::

## Een bandbreedte bij elke snelheid

Neem voor het kleinste mogelijke verschil de grootste plausibele eerste positie en de kleinste plausibele laatste positie. Het verschil over vier intervallen wordt dan $0{,}8\ \text{cm}$ kleiner. Voor het grootste verschil kies je de omgekeerde grenswaarden. Dit geeft $\pm 0{,}2\ \text{cm}$ per interval, dus $\pm 0{,}4\ \text{cm}$ op de golflengte. Beide frequenties zijn positief. Voor de kleinste snelheid vermenigvuldig je daarom de kleinste mogelijke frequentie met de kleinste mogelijke golflengte. Voor de grootste snelheid gebruik je de twee bovengrenzen. Deze methode geeft conservatieve grenzen op basis van de gekozen marges. Ze vereist geen aanname over de verdeling van willekeurige fouten.

:::example De hoge instelling vergelijken
Bij $800{,}0\ \text{Hz}$ bedraagt het verschil tussen de buitenste aflezingen $85{,}7\ \text{cm}$. Dit is vier halve golflengten, dus $\lambda=42{,}85\ \text{cm}=0{,}4285\ \text{m}$. De centrale snelheid is $342{,}8\ \text{m/s}$. De kleinste toegelaten golflengte is $0{,}4245\ \text{m}$. Met $799{,}5\ \text{Hz}$ geeft dit ongeveer $339{,}4\ \text{m/s}$. De grootste golflengte is $0{,}4325\ \text{m}$. Met $800{,}5\ \text{Hz}$ geeft dit ongeveer $346{,}2\ \text{m/s}$.

Dezelfde berekening bij de lage instelling geeft een bereik van ongeveer $340{,}7$ tot $345{,}3\ \text{m/s}$. Het verschil tussen de twee centrale waarden is $0{,}2\ \text{m/s}$, terwijl de aflezing tot onzekerheden van meerdere meter per seconde leidt. Daarom zijn de gegevens verenigbaar met een gezamenlijke snelheid van ongeveer $343\ \text{m/s}$. Binnen de gekozen marges blijft een klein verschil tussen de twee werkelijke snelheden mogelijk.
:::

{{ exercises: 20-032, 20-033 }}

## Wat een verfijnd experiment oplevert

Door verder uit elkaar gelegen minima te kiezen verklein je de invloed van de afleesfout op de gemiddelde tussenafstand. Een constante fout in het nulpunt van de liniaal valt bij het nemen van het verschil al weg. Een schaalfout werkt anders. Als je liniaal alle afstanden één procent te groot aangeeft, is ook het verschil ongeveer één procent te groot. Nog meer intervallen meten laat zo'n fout bestaan. Een tweede, onafhankelijk gecontroleerde schaal kan helpen die twee situaties te onderscheiden.

Een minder diepe minimumwaarde hoeft geen andere golflengte te betekenen. De teruggekaatste golf kan zwakker zijn dan de heengaande golf. Dan heffen hun drukbijdragen elkaar op de minimumplaats gedeeltelijk op. Juist bij zo'n ondiep minimum is het lastiger de exacte positie af te lezen. Als je die situatie in de gegevens verwacht, kun je voor deze aflezing een ruimere onzekerheidsmarge vastleggen. Maak die afspraak vóór je de uitkomst met de voorspelling vergelijkt.

:::challenge Ontwerp een toets met genoeg onderscheidingsvermogen
Je wilt met uitsluitend een digitale dataset bepalen of twee frequenties geluidssnelheden opleveren die $1{,}0\ \text{m/s}$ verschillen. Ontwerp een meting met posities van drukminima. Leg uit hoeveel en welke intervallen je zou gebruiken, welke positieresolutie je zou nastreven en welke invloed een fout in de temperatuursmeting of afstandsschaal kan hebben. Leg vast volgens welk criterium je een verschil overtuigend vindt. Je voorstel moet met gegevens en een onzekerheidsberekening te beoordelen zijn.
:::

{{ exercises: 20-034, 20-035 }}
