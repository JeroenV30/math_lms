Kijk naar een lange snaar die door een trilmotor wordt aangedreven. Bij sommige instellingen zie je een herkenbare rij buiken ontstaan. Tussen die buiken liggen plaatsen waar de snaar vrijwel stilstaat. Pas je de frequentie aan, dan kan het oude patroon verdwijnen en verderop bij een nieuwe instelling weer opkomen met een ander aantal buiken.

:::question Een nul en een knoop
Een foto toont op een bepaalde plaats uitwijking nul. Welke extra waarneming laat zien of je daar een knoop hebt gevonden? Kun je een foto maken waarop zelfs een buik uitwijking nul heeft?
:::

## Twee lopende golven en één stilstaand patroon

Kies twee even grote sinusgolven die door hetzelfde gebied lopen. De eerste reist naar rechts en de tweede naar links. Op sommige plekken zijn hun uitwijkingen altijd even groot en tegengesteld. Daar is de som voortdurend nul. Zo'n plek heet een **knoop**. Halverwege twee naburige knopen heeft de gezamenlijke trilling de grootste amplitude. Dat is een **buik**. De snaar beweegt op die plek tijdens een cyclus ook door nul. Een buik herken je dus aan zijn maximale mogelijke uitwijking tijdens de cyclus.

De uitwijkingen voor een geschikte beginstand zijn

$$
y_{\rightarrow}=A\sin\!\left[2\pi\left(\frac{x}{\lambda}-\frac{t}{T}\right)\right]
$$

$$
y_{\leftarrow}=A\sin\!\left[2\pi\left(\frac{x}{\lambda}+\frac{t}{T}\right)\right]
$$

De verhoudingen $x/\lambda$ en $t/T$ tellen respectievelijk golflengten en perioden. Een top van de eerste golf schuift naar rechts omdat een grotere tijd om een grotere plaats vraagt om de fase gelijk te houden. Voor de tweede geldt het omgekeerde. Met de somregel voor sinussen krijg je uit de superpositie

$$
y=2A\sin\!\left(\frac{2\pi x}{\lambda}\right)
\cos\!\left(\frac{2\pi t}{T}\right)
$$

Het eerste deel hangt alleen af van de plaats. Daar zie je waarom de knopen in dit model op vaste plaatsen liggen. Bij $x=0$ is de sinus nul, en telkens een halve golflengte verder is hij opnieuw nul. Het tijdsdeel is voor alle plaatsen hetzelfde. Op $t=T/4$ is de cosinus nul. Op dat tijdstip is de hele uitwijking vlak, ook waar het ruimtelijke patroon buiken heeft.

## Onderzoek in de visualisatie

{{ widget: standing-wave }}

Laat het meetpunt eerst bij $0{,}25\lambda$ staan. Noteer de drie uitwijkingen bij $t=0$, $t=0{,}25T$ en $t=0{,}50T$. Bij de beginstand meten beide deelgolven $+1{,}00\ \text{cm}$ en hun som meet $+2{,}00\ \text{cm}$. Een kwart periode later staat de som op nul en na een halve periode bereikt die $-2{,}00\ \text{cm}$. De nul na een kwart periode maakt deze plek dus geen knoop.

Verplaats het meetpunt naar $0{,}50\lambda$. Zet de tijd op $0{,}25T$. Vergelijk eerst de deelwaarden en daarna de som. In dit geval staat tegenover $+1{,}00\ \text{cm}$ een waarde van $-1{,}00\ \text{cm}$. Verschuif nu de tijd. Hoe veranderen de bijdragen, en wat doet hun som? Herhaal op $0{,}75\lambda$. Zet de deelgolven vervolgens uit en zoek op het gehele getoonde traject de plaatsen die gedurende de tijdregeling op nul blijven. Een afstand tussen naburige knopen hoort telkens $0{,}50\lambda$ te zijn. De twee buiken aan weerszijden van één knoop bereiken op hetzelfde tijdstip hun grootste uitslag met tegengesteld teken.

:::example Van knoop naar buik
Opeenvolgende knopen in het zichtbare deel van een lange snaar liggen $14{,}0\ \text{cm}$ uit elkaar. Een buik ligt halverwege, dus $7{,}00\ \text{cm}$, of $0{,}0700\ \text{m}$ van een van deze knopen. Een volledige golflengte bevat twee van de gemeten intervallen en bedraagt $0{,}280\ \text{m}$.

Bij een aandrijffrequentie van $30{,}0\ \text{Hz}$ volgt

$$
v=(30{,}0\ \text{s}^{-1})(0{,}280\ \text{m})
=8{,}40\ \text{m/s}
$$

De eenheid is een snelheid. Het gaat om de twee lopende golven die het patroon vormen. De gemarkeerde knopen zelf veranderen in het model niet van plaats.
:::

{{ exercises: 20-016, 20-017, 20-018 }}

## De uiteinden kiezen de patronen

Bij een snaar van lengte $L$ met twee vaste uiteinden moet aan beide einden een knoop liggen. Het eenvoudigste patroon heeft één buik. Het bevat één halve golflengte over de volledige lengte. Een ander passend patroon bevat twee halve golflengten en heeft twee buiken. Algemeen moet een geheel aantal halve golflengten passen. De bijbehorende frequenties heten **eigenfrequenties**. Bij de ideale snaar, met dezelfde golfsnelheid voor alle frequenties, krijg je

$$
L=n\frac{\lambda_n}{2}
\qquad
f_n=n\frac{v}{2L},\quad n=1,2,3,\ldots
$$

De laagste frequentie $f_1$ heet de grondfrequentie. Een harmonische heeft een frequentie die een geheel veelvoud daarvan is. In dit model bevat de reeks alle gehele veelvouden, zolang de aannamen over de snaar voor die frequenties voldoende goed zijn.

![De eerste drie trillingspatronen op een snaar met beide uiteinden vast](/images/natuurkunde-en-chemie/m20-snaarmodi.svg "Elk patroon bevat een geheel aantal halve golflengten tussen de twee vaste uiteinden.")

:::example De derde harmonische
Een snaar met twee vaste uiteinden is $60{,}0\ \text{cm}$ lang. De snelheid van kleine golven is $120\ \text{m/s}$. De snaarlengte in SI-eenheden is $0{,}600\ \text{m}$. Een golf met de grondfrequentie heeft golflengte $2L=1{,}20\ \text{m}$. De grondfrequentie is dus ongeveer $100\ \text{Hz}$.

Bij de derde harmonische passen drie halve golflengten. Eén halve golflengte beslaat $0{,}200\ \text{m}$, en $\lambda_3=0{,}400\ \text{m}$.

$$
f_3=\frac{120\ \text{m/s}}{0{,}400\ \text{m}}
=300\ \text{Hz}
$$

Die frequentie is driemaal de grondfrequentie, zoals je ook rechtstreeks uit de harmonische reeks verwacht.
:::

{{ exercises: 20-019, 20-020, 20-021 }}

## Aandrijven en verliezen

Bij **resonantie** krijgt een systeem een grote respons wanneer je het aandrijft dichtbij een eigenfrequentie. Bij een snaar reizen de verstoringen langs de uiteinden heen en weer. Voor een passend trillingspatroon kan de aandrijving telkens energie aan dezelfde gezamenlijke beweging toevoegen. Energie verdwijnt tegelijk door demping, bijvoorbeeld doordat de snaar omgevende lucht in beweging brengt of doordat het materiaal intern verliezen heeft. In een echte opstelling ontstaat een begrensde amplitude als gemiddeld evenveel energie per seconde verdwijnt als er wordt toegevoerd.

Een langzaam ingestelde frequentiescan kan laten zien waar de uitslag maximaal is. Houd de aandrijving ongeveer even sterk bij elke frequentie en wacht tot de uitslag zich heeft ingesteld. Kijk op meer dan één plaats als je een bepaalde eigenfrequentie zoekt. Een sensor die toevallig bij een knoop staat, kan een patroon missen. Voor een trillende luchtkolom kies je op dezelfde manier wat je meet, maar nu maakt het verschil tussen luchtbeweging en drukafwijking uit waar je de knopen en buiken kunt verwachten.
