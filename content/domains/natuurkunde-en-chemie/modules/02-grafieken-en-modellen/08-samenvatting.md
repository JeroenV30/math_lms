## Van een vraag naar twee assen

Een wagentje rijdt over een rechte baan. Een camera legt elke twee seconden vast waar de voorkant is. Op het eerste beeld staat die al bij het streepje van 1,20 meter. Kun je uit de beelden afleiden of het wagentje steeds even snel rijdt?

:::question Waar begint de beweging?
Je zet de klok op nul bij het eerste beeld. Een medestudent stelt voor om ook het eerste meetpunt in de oorsprong van de grafiek te leggen. Welke grootheid kun je dan op de verticale as zetten? Wat moet je met de overige meetpunten doen?
:::

Eerst leg je vast wat je meet en ten opzichte waarvan. De **plaats** $x$ lees je af op de schaal langs de baan. De **verplaatsing** sinds het eerste beeld vind je door de beginplaats van elke plaats af te trekken. Je kunt beide uitzetten tegen de verstreken tijd $t$. De grafieken verschillen een vaste afstand in verticale richting en hebben dus dezelfde helling.

Hier zijn oefendata voor de plaats. De klok is voor dit doel nauwkeurig genoeg. De aflezing van elke plaats heeft een onzekerheid van ongeveer $0{,}02\ \text{m}$.

| Tijd $t$ (s) | Plaats $x$ (m) | Verplaatsing sinds het eerste beeld (m) |
|---:|---:|---:|
| 0 | 1,20 | 0,00 |
| 2 | 2,01 | 0,81 |
| 4 | 2,79 | 1,59 |
| 6 | 3,60 | 2,40 |

Teken de tijd horizontaal en de plaats verticaal. Schrijf bij beide assen de eenheid en kies een schaal waarop je de afwijkingen kunt beoordelen. Is de onzekerheid kleiner dan een getekende stip, vermeld haar dan bij de grafiek. Je kunt de afwijkingen straks in een aparte grafiek uitvergroten.

## Een verband kiezen

In elk tijdvak van twee seconden komt er ongeveer $0{,}80\ \text{m}$ bij. Dat maakt een rechte lijn een goede kandidaat. Welke andere regelmaat zou je bij een ander experiment kunnen tegenkomen?

| Vermoeden | Controle bij positieve invoer $u$ en uitkomst $y$ |
|---|---|
| Recht evenredig, $y=au$ | De verhouding $y/u$ blijft gelijk. |
| Lineair, $y=au+b$ | Gelijke stappen in $u$ geven gelijke veranderingen in $y$. |
| Kwadratisch, $y=au^2$ | Bij verdubbeling van $u$ verviervoudigt $y$. |
| Omgekeerd evenredig, $y=a/u$ | Het product $uy$ blijft gelijk. |

Je zoekt de regelmaat binnen de meetonzekerheid. Bij een vermoedelijk kwadratisch verband kun je $y$ uitzetten tegen $u^2$. Als het model klopt, verwacht je dan een rechte door de oorsprong. Op de nieuwe as hoort ook de gekwadrateerde eenheid. Bij Galilei's kogel gaat het om de afgelegde afstand vanaf het loslaten uit rust. Een willekeurige schaalstand op de helling zou een extra constante kunnen bevatten.

{{ exercise: 02-031 }}

## De getallen in de lijn lezen

:::example Hoe snel verschuift de voorkant?
Neem als eerste schatting de rechte door het eerste en het laatste meetpunt. De helling is de verandering van de plaats gedeeld door de verstreken tijd.

$$
a=\frac{3{,}60\ \text{m}-1{,}20\ \text{m}}{6\ \text{s}-0\ \text{s}}
=0{,}40\ \text{m/s}.
$$

In zes seconden legt het wagentje bij die snelheid $2{,}40\ \text{m}$ af. Dat klopt met het verschil tussen de twee schaalstanden. De voorspelde plaats is dus $x=1{,}20\ \text{m}+(0{,}40\ \text{m/s})\,t$. De eerste term vertelt je waar het wagentje was toen je de klok startte.
:::

{{ exercise: 02-032 }}

## De tussenpunten laten meewegen

De eindpunten liggen door je constructie precies op de lijn. De twee tussenpunten kunnen je nog verrassen. Bij twee seconden voorspelt de lijn $2{,}00\ \text{m}$. Het residu, gemeten waarde min voorspelling, is $+0{,}01\ \text{m}$. Bij vier seconden voorspelt de lijn $2{,}80\ \text{m}$ en vind je $-0{,}01\ \text{m}$. Beide afwijkingen zijn klein vergeleken met de afleesonzekerheid.

Daarmee kun je de openingsvraag nauwkeuriger beantwoorden. De beelden passen bij een constante snelheid van ongeveer $0{,}40\ \text{m/s}$ over de eerste zes seconden. Tussen twee opnamen kan het wagentje best even hebben afgeremd en daarna weer sneller zijn gaan rijden. Om dat te onderzoeken zou je de tijd tussen de beelden verkorten. Let daarbij op de afstand die de voorkant in die kortere tijd aflegt. Als die van dezelfde orde wordt als de afleesonzekerheid, heb je ook een fijnere plaatsmeting nodig.

## Klaar voor de toets

Je kunt nu een werklijn onderbouwen, een voorspelling binnen het meetgebied onderscheiden van een extrapolatie en aangeven welke nieuwe meting je conclusie kan veranderen. Probeer bij de toets steeds te benoemen wat de uitkomst in de opstelling betekent. In de volgende module, *Beweging beschrijven*, onderzoek je hoe je uit een plaatsgrafiek met een veranderende helling informatie over de snelheid haalt.

{{ quiz }}
