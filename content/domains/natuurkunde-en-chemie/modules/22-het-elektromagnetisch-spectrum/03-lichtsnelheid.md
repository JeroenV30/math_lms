## Een afstand die in de tijd past

Bij licht schiet een gewone stopwatch zelfs bij een afstand van honderden meters tekort. De meest directe oplossing is een puls uitzenden en het aankomstsignaal later registreren met elektronica die veel kortere tijdsintervallen kan onderscheiden. Voor een ronde reis naar een spiegel kun je aan één kant van de meetbaan blijven. Als je beginpunt en ontvanger vrijwel samenvallen, en het licht langs dezelfde lijn terugkeert, is de afgelegde afstand tweemaal de eenrichtingsafstand $L$.

:::question De juiste afstand
Een teruggekaatste puls doet ergens tussen 30 en 40 ns over zijn hele reis. Iemand deelt de afstand tot de spiegel door de gemeten reistijd. Hoe kun je zonder rekenmachine zien welke kant zijn uitkomst op afwijkt?
:::

In een vrijwel leeg traject met heen- en terugweg van dezelfde lengte geeft de meting $c = 2L/\Delta t$. Je hebt daarbij één klok nodig. Bij een meting met zender en ontvanger aan verschillende uiteinden moet je hun tijdreferenties op elkaar afstemmen. Een vaste vertraging in de elektronica telt in beide ontwerpen mee zolang je die niet apart meet of uit de gegevens elimineert.

:::example Een puls naar een spiegel
Een denkbeeldige meting in vacuüm gebruikt $L = (9{,}00 \pm 0{,}02)\ \text{m}$ en een voor instrumentvertraging gecorrigeerde tijd $\Delta t = (60{,}0 \pm 0{,}4)\ \text{ns}$. Gebruik voor de heen- en terugweg $18{,}00\ \text{m}$. De tijd is $60{,}0 \times 10^{-9}\ \text{s}$.

$$
v = \frac{18{,}00\ \text{m}}{60{,}0 \times 10^{-9}\ \text{s}}
= 3{,}00 \times 10^8\ \text{m/s}
$$

Een ordecontrole geeft ongeveer drie meter per tien nanoseconden, wat past bij achttien meter in zestig nanoseconden. Door alleen de uiterste waarden van de tijd en afstand te nemen, ligt de uitkomst ruwweg tussen $2{,}97 \times 10^8\ \text{m/s}$ en $3{,}03 \times 10^8\ \text{m/s}$. De exacte SI-waarde kan binnen die grenzen liggen. Deze meting is te grof om de eerste drie decimalen van een uitkomst in eenheden van $10^8\ \text{m/s}$ vast te leggen.
:::

{{ exercises: 22-009, 22-010 }}

## Een klok met tanden

Fizeau gebruikte in 1849 een ronddraaiend tandwiel voor een aardse snelheidsmeting. Denk aan een wiel met $N$ even grote tanden en $N$ even grote openingen. Een bundel kan door een opening en keert na reflectie terug bij hetzelfde wiel. Draait het wiel in die tussentijd juist van het midden van een opening naar het midden van de volgende tand, dan wordt de teruggaande bundel geblokkeerd. Dat is het eerste minimum in doorgelaten licht terwijl de draaisnelheid stijgt vanaf nul.

Een omwenteling duurt $1/f_\mathrm{rot}$, waarin $f_\mathrm{rot}$ het aantal omwentelingen per seconde is. De afstand in fase van een opening naar een volgende tand bedraagt $1/(2N)$ van een omwenteling. Je gebruikt het wiel als klok en telt fracties van één periode. Combineren met de ronde reis geeft

$$
\Delta t = \frac{1}{2Nf_\mathrm{rot}},
\qquad v = 4LNf_\mathrm{rot}.
$$

:::example Het eerste minimum rekenen
Neem illustratieve gegevens, gekozen om het principe te oefenen. De afstand is $L = 5{,}00\ \text{km}$, het wiel telt 600 tanden en het eerste minimum ligt bij $f_\mathrm{rot}=25{,}0\ \text{Hz}$. De tand passeert de opening na $1/(2 \cdot 600 \cdot 25{,}0\ \text{s}^{-1})$. Dat is ongeveer $33{,}3\ \mu\text{s}$. De ronde reis is $10{,}0 \times 10^3\ \text{m}$ lang. Delen geeft $3{,}00 \times 10^8\ \text{m/s}$. De factoren 600 en 2 geven aantallen en zijn dimensieloos. De tijd in de deler komt uitsluitend uit de eenheid van de rotatiefrequentie.

Bij hogere draaisnelheden kunnen opnieuw minima verschijnen. Als het wiel in dezelfde reistijd drie halve tandperioden doorschuift, staat bij terugkomst weer een tand in de weg. Wie dat minimum aanziet voor het eerste, berekent een te grote snelheid. De methode vraagt dus ook om een patroon van metingen terwijl het wiel versnelt.
:::

{{ exercises: 22-011, 22-012 }}

## De golflengte als snelheidsmeting

De afstand die een veldmaximum in één periode aflegt is één golflengte. Daarom geldt $v = f\lambda$. Voor een golf in vacuüm kun je met een onafhankelijke frequentiemeting en golflengtemeting de verwachte waarde $c$ toetsen. Als het instrument zijn golflengteschaal al afleidt uit die waarde van $c$, dan demonstreert een nieuw product $f\lambda$ vooral dat je de gebruikte omrekening terugkrijgt.

:::example Een radiofrequentie en een afstand
Stel dat de afstand tussen opeenvolgende elektrische knopen gemiddeld $0{,}375\ \text{m}$ bedraagt. Dan is $\lambda = 0{,}750\ \text{m}$. Een onafhankelijke meter geeft $400\ \text{MHz}$, hier bedoeld als een meetwaarde met drie significante cijfers. $1\ \text{MHz}$ is $10^6\ \text{s}^{-1}$. Het product van $0{,}750\ \text{m}$ en $4{,}00 \times 10^8\ \text{s}^{-1}$ is $3{,}00 \times 10^8\ \text{m/s}$. Bij veelvuldig gereflecteerde golven kan de knoopafstand afhangen van waar en langs welke richting je meet. De voorspellende waarde van het product rust daarom ook op de identificatie van het patroon.
:::

{{ exercises: 22-013, 22-014 }}

## Welke snelheid leggen we vast?

In het huidige SI is $c = 299\,792\,458\ \text{m/s}$ exact. Dat getal gebruikt de definitie van de meter samen met de seconde. Een hedendaagse schoolmeting met pulsvertraging onderzoekt daardoor vooral of de meetbaan en tijdmeting het verwachte verband reproduceren. De exacte waarde neemt geen onzekerheid weg uit $L$ of $\Delta t$. Voor een werkelijke afstand moet je nog nagaan wat de aflezingen waard zijn, en waar het signaal precies langskwam.

In een transparant materiaal hangt de fasesnelheid van een monochromatische golf af van zijn brekingsindex $n$, met $v_\mathrm{fase} = c/n$. Bij een overgang over een stilstaand grensvlak behouden de invallende en doorgelaten golf hun frequentie. De golflengte wordt dus kleiner wanneer de fasesnelheid kleiner wordt. In een dispersief materiaal hangt $n$ af van de frequentie. De snelheid waarmee de omhulling van een puls voortloopt kan daardoor verschillen van $v_\mathrm{fase}$. Voor onze tijdvoorbeelden nemen we vacuüm en voor golflengtevoorbeelden in een materiaal beschouwen we één frequentie.
