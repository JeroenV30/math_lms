## Welke reactie verloopt het snelst?

Je krijgt twee meetreeksen uit een denkbeeldige studie naar de splitsing van lactose. De tabel vermeldt hoeveel glucose er bij elk meetmoment aanwezig is in twee even grote monsters. De hoeveelheden staan in micromol (µmol). Een mol is een vaste hoeveelheid deeltjes, een micromol is een miljoenste daarvan. Voor de vergelijking hoef je de deeltjes zelf niet te tellen.

| Tijd (min) | Glucose in A (µmol) | Glucose in B (µmol) |
|---:|---:|---:|
| 0 | 10 | 0 |
| 1 | 14 | 6 |
| 2 | 18 | 12 |
| 4 | 24 | 20 |
| 8 | 28 | 25 |

:::question Twee uitspraken over de eerste minuten
Een student wijst op de 18 µmol in A na twee minuten. Een ander zegt dat B in die twee minuten sneller glucose heeft gevormd. Hoe kunnen beiden een juiste waarneming hebben gedaan?
:::

Je weet van deze oefendata dat alleen de splitsing van lactose de hoeveelheid glucose verandert. De glucose die al bij de eerste aflezing aanwezig was, telt dus niet mee als nieuw product. Om een **reactiesnelheid** te bepalen, kijk je hoeveel de hoeveelheid product in een bepaalde tijd is toegenomen. Als je een substraat volgt dat verdwijnt, kun je in plaats daarvan de afname per tijdseenheid berekenen.

:::example De eerste twee minuten vergelijken
In A neemt de hoeveelheid glucose toe met $18-10=8$ µmol. In B is de toename $12-0=12$ µmol. De beide tijdvakken duren twee minuten. De gemiddelde snelheden zijn dus

$$
v_A=\frac{8\ \mathrm{\mu mol}}{2\ \mathrm{min}}=4\ \mathrm{\mu mol/min},\qquad
v_B=\frac{12\ \mathrm{\mu mol}}{2\ \mathrm{min}}=6\ \mathrm{\mu mol/min}.
$$

De hogere eindwaarde in A komt voort uit de voorsprong bij de start. B wint in twee minuten 4 µmol op A. Het verschil tussen de monsters loopt inderdaad terug van 10 naar 6 µmol.
:::

{{ exercises: 02-019, 02-020 }}

## Waarom het tijdvak ertoe doet

Van minuut vier tot minuut acht komt er in A nog 4 µmol bij. Over die vier minuten is dat gemiddeld 1 µmol per minuut. Aan het begin was het vier keer zoveel. Teken je de hoeveelheid glucose tegen de tijd, dan zie je eerst een steil stijgend stuk dat geleidelijk vlakker gaat lopen. Het verschil in hoogte gedeeld door de stap in de tijd geeft de helling van de rechte tussen twee meetpunten.

De afvlakking laat verschillende verklaringen toe. Er kan zo weinig lactose over zijn dat een vrijgekomen enzym lang op een volgend substraatmolecuul wacht. Ook kan een deel van het enzym zijn werking verliezen of kan een product de omzetting afremmen. Uit de vorm van deze ene grafiek kun je nog niet kiezen tussen die oorzaken.

Daarom vergelijken onderzoekers vaak de **beginsnelheid**. Vlak na de start is er nog weinig nieuw product gevormd en de hoeveelheid substraat is meestal nog nauwelijks veranderd. Een geschikte eerste schatting krijg je uit een kort stuk waarin de meetpunten ongeveer op een rechte liggen. Maak je dat stuk te kort, dan kan het verschil tussen twee aflezingen zo klein worden dat de meetfout een groot deel van de uitkomst bepaalt.

Kies in de grafiek het tijdvak van 0 tot 2 minuten en trek de beginwaarden af. Welke lijn eindigt nu het hoogst op de rechterrand van de blauwe strook? Kijk of de berekende snelheden veranderen als je het vinkje weer uitzet. Vergelijk daarna de laatste vier minuten met de eerste twee. De lijnen tussen de meetpunten helpen je de reeks te volgen. Hoe de hoeveelheid tussen twee aflezingen precies veranderde, weten we niet.

{{ widget: rate-comparison times="0;1;2;4;8" a="10;14;18;24;28" b="0;6;12;20;25" quantity="Glucose" unit="µmol" timeunit="min" }}

{{ exercise: 02-021 }}

## De bezetting van de actieve plaatsen

Bekijk nu een andere reeks oefendata. Elke regel hoort bij een afzonderlijke meting met dezelfde hoeveelheid van hetzelfde enzym, hetzelfde volume en dezelfde temperatuur. Alleen de concentratie van het substraat bij de start verschilt. De tabel geeft al berekende beginsnelheden.

| Substraat bij de start (mmol/L) | Beginsnelheid (µmol/min) |
|---:|---:|
| 1 | 10 |
| 2 | 15 |
| 4 | 20 |
| 8 | 24 |
| 16 | 27 |

:::example Wat verdubbelt er?
Van 1 naar 2 mmol/L verdubbelt de concentratie. De snelheid neemt toe van 10 naar 15 µmol/min, een stijging van $(15-10)/10\times100\%=50\%$. Van 8 naar 16 mmol/L verdubbelt de concentratie opnieuw. Nu bedraagt de stijging $(27-24)/24\times100\%=12{,}5\%$.

De tweede verdubbeling levert relatief minder op. In beide vergelijkingen is de nieuwe waarde nog wel hoger. De tabel geeft dus geen precieze waarde voor de maximale snelheid.
:::

Een eenvoudig model verklaart dit patroon. Bij weinig substraat is een groot deel van de actieve plaatsen vrij. Een grotere concentratie maakt een ontmoeting waarschijnlijker. Bij veel substraat komt er al snel een volgend molecuul zodra een plaats vrijkomt. De tijd die het enzym nodig heeft voor de omzetting en het loslaten van het product gaat dan steeds zwaarder wegen. Als vrijwel alle plaatsen voortdurend bezig zijn, spreek je van **verzadiging**.

![De geschatte beginsnelheid neemt met de substraatconcentratie steeds minder sterk toe. De vijf meetpunten staan op een lineaire schaal.](/images/biologie/m02-verzadiging.svg "Elk punt stelt een andere beginsituatie voor. De gestippelde lijn verbindt de oefengegevens om het patroon te laten zien.")

Let op het verschil met de grafiek uit het eerste deel van deze les. Daar volgde je in één monster hoe de hoeveelheid product veranderde tijdens de reactie. Hier vergelijk je de snelheid aan het begin van vijf afzonderlijke reacties. Een vlak stuk betekent in de eerste grafiek dat er weinig product bij komt. In de tweede kan een vlak stuk juist betekenen dat de enzymen op volle snelheid werken.

{{ exercises: 02-022, 02-023 }}

## Meer enzym, meer product?

Als elke actieve plaats bij verzadiging in een minuut evenveel omzet, levert een verdubbeling van het aantal werkende plaatsen in dat model een verdubbeling van de maximale snelheid op. Dat is een voorspelling over de snelheid bij ruim voldoende substraat. Wie na lange tijd de totale hoeveelheid product vergelijkt, stelt een andere vraag.

Neem twee monsters die elk met 100 µmol van een substraat beginnen. Per verbruikt molecuul ontstaat één molecuul van het gevolgde product. Beide monsters kunnen dan hoogstens 100 µmol van dat product uit de beginvoorraad vormen. Een grotere hoeveelheid enzym kan die grens eerder bereikbaar maken. De grens zelf volgt uit het aantal beschikbare substraatmoleculen.

Daarom schrijf je bij een uitkomst altijd op welk tijdvak je hebt gebruikt en wat er op de assen staat. Zonder die twee gegevens kun je gemakkelijk een uitspraak over de voorraad aanzien voor een uitspraak over het enzym.

{{ exercise: 02-024 }}
