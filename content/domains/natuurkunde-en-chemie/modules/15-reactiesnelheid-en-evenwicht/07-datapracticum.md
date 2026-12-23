## Onderzoeksvraag en modelgegevens

Bereikt een omkeerbaar reagerende oplossing sneller haar eindtoestand met een katalysator? En is dat dezelfde eindtoestand als zonder katalysator? Je onderzoekt die vragen met een modeldataset voor $\mathrm{A}\rightleftharpoons\mathrm{B}$. De twee reeksen zijn gesimuleerde sensoraflezingen, afgerond op $0{,}1\ \text{mmol/L}$. In de simulatie start je met overwegend A. De oplossing is goed gemengd en de temperatuur is in beide reeksen gelijk en constant. Als onafhankelijke voorbereiding geldt voor beide reeksen een totale concentratie van $8{,}0\ \text{mmol/L}$, die je binnen de gekozen resolutie als exact mag behandelen. Reeks A is de serie mét katalysator. Reeks B is de serie zonder katalysator. De concentratiekolommen geven allebei de concentratie van stof B.

| Tijd (s) | Reeks A (mmol/L) | Reeks B (mmol/L) |
| ---: | ---: | ---: |
| 0 | 0,0 | 0,0 |
| 10 | 3,8 | 2,4 |
| 20 | 5,2 | 3,8 |
| 30 | 5,8 | 4,7 |
| 40 | 6,0 | 5,2 |
| 60 | 6,0 | 5,9 |
| 80 | 6,0 | 6,0 |

Behandel de absolute onzekerheid per concentratiemeting als ten hoogste $0{,}1\ \text{mmol/L}$. De onzekerheid in de tijdmeting verwaarloos je. Je past een conservatieve foutgrens toe en hoeft geen kansverdeling te veronderstellen. Bij een verschil tussen twee concentraties is de maximale afwijking $0{,}2\ \text{mmol/L}$ als de meetfouten tegengesteld uitvallen. De tabel biedt het begin- en eindpunt voor elk interval dat je onderzoekt. Teken eventueel beide reeksen op dezelfde assen voordat je een venster kiest. Dan zie je welke fasen genoeg meetpunten hebben voor een vergelijking.

## Een aanvankelijke snelheidsvoorsprong toetsen

Kies het eerste interval van $0$ tot $10\ \text{s}$. Door hetzelfde interval te gebruiken vergelijk je metingen uit dezelfde fase. Voor reeks A neemt de afgelezen concentratie van B toe met $3{,}8\ \text{mmol/L}$, voor reeks B met $2{,}4\ \text{mmol/L}$. De bruto hoeveelheid gevormd product is onbekend, want gelijktijdig kan er product zijn teruggegaan naar reactant. De tabel en de berekende helling geven alleen de netto verandering.

:::example Rekenen met de foutgrens
In reeks A is de gemiddelde netto vormingssnelheid $3{,}8\ \text{mmol/L}/(10\ \text{s})=0{,}38\ \text{mmol/(L·s)}$. In reeks B vind je $2{,}4\ \text{mmol/L}/(10\ \text{s})=0{,}24\ \text{mmol/(L·s)}$. Elk resultaat kan door de fouten in de twee concentratieaflezingen maximaal $0{,}2\ \text{mmol/L}/(10\ \text{s})=0{,}02\ \text{mmol/(L·s)}$ afwijken.

Je kunt de laagste mogelijke snelheid van A vergelijken met de hoogste mogelijke snelheid van B. Dan vergelijk je $0{,}36\ \text{mmol/(L·s)}$ met $0{,}26\ \text{mmol/(L·s)}$. Zelfs in dit uiterste geval heeft reeks A in het gekozen venster de hogere gemiddelde snelheid. Met de meetgrenzen kun je daardoor een sterkere uitspraak doen dan met alleen de twee centrale waarden.
:::

{{ exercises: 15-029, 15-030 }}

## Het eind meet je over een ander venster

In de late fase vergelijk je $60$ tot $80\ \text{s}$. Voor reeks A zie je geen verandering boven de afleesresolutie. Voor reeks B stijgt de concentratie met $0{,}1\ \text{mmol/L}$. Omdat elk verschil onzeker is tot $0{,}2\ \text{mmol/L}$, is ook een verandering van nul in reeks B verenigbaar met het gemeten verschil. Tegelijkertijd kunnen er veranderingen zijn die met deze meetnauwkeurigheid onzichtbaar blijven. De conclusie over het eerste tijdsvenster is steviger dan een conclusie dat de late snelheden exact nul zijn.

:::example Een interval voor een mogelijke eindverhouding
Op $80\ \text{s}$ geven beide reeksen $[\mathrm{B}]=6{,}0\ \text{mmol/L}$ aan. Elk meetresultaat past bij een waarde tussen $5{,}9$ en $6{,}1\ \text{mmol/L}$ binnen de aangenomen foutgrens. Uit de stoffenbalans volgt $[\mathrm{A}]=8{,}0\ \text{mmol/L}-[\mathrm{B}]$. In dit model zijn de fouten in de berekende A en in de gemeten B dus gekoppeld. De laagste mogelijke verhouding volgt uit $5{,}9/2{,}1\approx2{,}81$. De hoogste volgt uit $6{,}1/1{,}9\approx3{,}21$. De waarnemingen passen bij een verhouding van ongeveer drie in beide reeksen. Met deze data kun je de twee eindverhoudingen niet als verschillend aanwijzen.
:::

De reeksen ondersteunen zowel een aanvankelijke snelheidsvoorsprong voor A als de hypothese dat beide mengsels naar dezelfde eindverhouding gaan. Een sterkere toets van die tweede hypothese gebruikt een langer meetvenster en een aanvullende reeks die vanuit een B-rijk mengsel vertrekt. Dan moeten de twee trajecten vanaf verschillende kanten op vergelijkbare waarden uitkomen. Werk je met uitvoer van een simulatie, dan beschrijft de uitkomst het gesimuleerde systeem en de aangenomen meetfouten. Bij echte meetdata dien je ook rekening te houden met bijvoorbeeld onbekende temperatuurdrift en de stabiliteit van de sensor.

{{ exercises: 15-031, 15-032 }}

## Een scherpere proef ontwerpen

:::challenge Scheid twee verklaringen
Ontwerp een aanvullende simulatie met dezelfde omkeerbare omzetting. Je wilt onderscheid maken tussen een katalysator die evenwicht sneller laat bereiken en een onbedoelde temperatuurverandering die het evenwicht zelf verschuift. Kies twee startsamenstellingen met dezelfde totale concentratie. Beschrijf welke waarden je volgt, hoe nauwkeurig je de temperatuur moet kunnen volgen en hoe lang je door zou meten. Geef aan welke waarneming de verklaring via temperatuur waarschijnlijker maakt. Gebruik gesimuleerde concentraties en een opgegeven meetonzekerheid voor je voorspelling.
:::

Kies voor elke reeks ten minste één kort en één lang venster. Een vroege snelheidsvergelijking vraagt meetpunten kort na de start. Een late vergelijking vraagt meerdere aflezingen verspreid over een periode waarin mogelijk nog verandering plaatsvindt. Als je herhalingen toevoegt, kun je de spreiding tussen reeksen vergelijken met de ingestelde meetonnauwkeurigheid. Het ontwerp wordt sterker als je vooraf opschrijft welke uitkomst bij elke verklaring past.

{{ exercises: 15-033, 15-034 }}
