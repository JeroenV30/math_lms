## Vier keer zo ver

Een kogel rolt vanuit rust langs een hellende goot. Op een film lees je na elke seconde de afstand vanaf het loslaatpunt af. De tabel bevat **oefendata** voor een ideale beweging. De waarden zijn zo gekozen dat je het verband precies kunt zien. De eerste rij legt de oorsprong van beide assen vast.

| Tijd $t$ (s) | Afstand $s$ (m) | Kwadraat van de tijd $t^2$ (s²) |
|---:|---:|---:|
| 0 | 0,00 | 0 |
| 1 | 0,10 | 1 |
| 2 | 0,40 | 4 |
| 3 | 0,90 | 9 |
| 4 | 1,60 | 16 |

:::question Een streep op de goot
Je wilt een streep zetten waar de kogel na een halve seconde zal zijn. Een klasgenoot stelt voor de eerste tien centimeter in twee gelijke stukken te verdelen. Welke veronderstelling over de beweging zit daarin? Verwacht je dat de streep dichter bij of verder van het begin moet komen?
:::

In de eerste seconde legt de kogel tien centimeter af en in de tweede al dertig. Elke seconde komt er meer afstand bij. Een verdeling in gelijke stukken zou passen bij een kogel die de hele tijd even snel rolt. Hier komt hij pas op gang. De eerste helft van de eerste seconde levert vermoedelijk minder dan de helft van de afstand op.

Kijk nu naar een **factor** in de tijd. Van één naar twee seconden verdubbelt de tijd en verviervoudigt de afstand. Van twee naar vier seconden gebeurt dat opnieuw. Zou de afstand evenredig kunnen zijn met het kwadraat van de tijd? Bij drie seconden, het overgebleven meettijdstip, verwacht je dan negen keer de afstand na één seconde. Ook die voorspelling klopt met de tabel.

## Een macht als model

Een **machtsverband** heeft de vorm $y=kx^n$. De exponent $n$ bepaalt wat een verandering met een vaste factor doet. Maak je een positieve invoer $x$ drie keer zo groot, dan wordt de uitkomst $3^n$ keer zo groot. Bij $n=1$ krijg je de bekende rechte evenredigheid. Bij $n=2$ is de factor negen. We onderzoeken hier het bijzondere kwadratische verband $s=kt^2$, met de start op plaats nul en op tijd nul.

:::example Waar komt de streep?
Uit de rij voor twee seconden volgt de waarde van de constante.

$$
k=\frac{s}{t^2}=\frac{0{,}40\ \text{m}}{(2\ \text{s})^2}=0{,}10\ \text{m/s}^2.
$$

Gebruik nu de halve seconde als invoer. De haakjes laten zien dat je ook de eenheid kwadrateert.

$$
s=0{,}10\ \text{m/s}^2\cdot(0{,}50\ \text{s})^2=0{,}025\ \text{m}.
$$

De seconden in het kwadraat vallen weg. Je zet de streep op $2{,}5\ \text{cm}$ van het begin. Dat is een kwart van de afstand na een hele seconde, precies de factor die bij halvering van de tijd hoort. De film moet nog uitwijzen of de voorspelling klopt.
:::

{{ exercises: 02-011, 02-012 }}

## Een andere horizontale as

Bij veel meetreeksen kun je de tijdstippen niet in paren met een handige verhouding verdelen. Dan helpt de laatste kolom van de tabel. Gebruik $u=t^2$ als horizontale coördinaat en zet de afstand weer verticaal. Het model krijgt de vorm $s=ku$. Deze manier om een krom verband als een rechte lijn weer te geven heet **lineariseren**.

![Afstand tegen tijd geeft een stijgende kromme. Afstand tegen tijd in het kwadraat geeft een rechte door de oorsprong. Het punt bij drie seconden ligt rechts bij negen vierkante seconden.](/images/natuurkunde-en-chemie/m02-lineariseren.svg "Dezelfde vijf punten op twee assenstelsels. Volg het bruine punt van links naar rechts. De hoogte blijft gelijk.")

De eerste twee tijdstippen liggen rechts veel dichter bij elkaar dan de laatste twee. Dat hoort zo. De stap van nul naar één seconde levert op de nieuwe as één vierkante seconde op, de stap van drie naar vier seconden zeven. Als je de vijf waarden op gelijke afstanden schrijft, verander je alleen de opschriften en blijft de kromme staan.

:::example De helling na lineariseren
Neem de punten voor één en drie seconden. Op de nieuwe horizontale as liggen ze bij $1\ \text{s}^2$ en $9\ \text{s}^2$. De helling is

$$
\frac{\Delta s}{\Delta u}=\frac{(0{,}90-0{,}10)\ \text{m}}{(9-1)\ \text{s}^2}=0{,}10\ \text{m/s}^2.
$$

Je vindt dezelfde $k$ terug. Een snelheid zou als eenheid meter per seconde hebben. Hier lees je af hoeveel afstand erbij komt per extra vierkante seconde op de nieuwe as.
:::

Controleer ook waar de rechte de verticale as snijdt. Een rechte met een duidelijk positief snijpunt zou passen bij $s=kt^2+b$. Denk aan een liniaal waarvan het nulpunt vóór de start ligt. Zolang die verschuiving meetelt, verviervoudigt de aflezing op de liniaal bij verdubbeling van de tijd in het algemeen niet.

{{ exercises: 02-013, 02-014 }}

## Als het product gelijk blijft

Een tweede proef levert een dalende grafiek op. Je laat telkens precies één liter water in een maatbeker lopen en verandert het debiet $Q$, het volume dat per seconde binnenstroomt. Bij een tweemaal zo groot constant debiet is de beker in de helft van de tijd vol. Het product $Qt$ is steeds het gevraagde volume $V$. De vultijd $t=V/Q$ is **omgekeerd evenredig** met het debiet. Dat is een machtsverband met exponent $-1$, want $Q^{-1}=1/Q$.

:::example Van debiet naar vultijd
Neem als oefenwaarde $Q=50\ \text{mL/s}$. Eén liter is $0{,}001\ \text{m}^3$ en het debiet is $0{,}000050\ \text{m}^3/\text{s}$. Beide volumes zijn nu in dezelfde eenheid uitgedrukt.

$$
t=\frac{0{,}001\ \text{m}^3}{0{,}000050\ \text{m}^3/\text{s}}=20\ \text{s}.
$$

Ter controle levert twintig keer vijftig milliliter inderdaad een liter op. Bij een gesloten kraan is $Q=0$ en kun je de formule niet invullen. De beker raakt dan nooit vol.
:::

Een dalende reeks kan ook een rechte met negatieve helling zijn. Toets daarom bij verschillende debieten of $Qt$ ongeveer gelijk blijft. Je kunt ook $t$ uitzetten tegen $1/Q$. Volgens het model ontstaat dan een rechte door de oorsprong met als helling het volume. Welke grafiek je ook kiest, de vraag blijft hoe groot de afwijkingen van die rechte mogen zijn.

{{ exercises: 02-015, 02-016 }}
