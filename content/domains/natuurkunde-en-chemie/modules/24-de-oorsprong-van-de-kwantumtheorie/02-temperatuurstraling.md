## Licht uit een holte

Stel je een oven voor waarvan de wanden overal ongeveer dezelfde temperatuur hebben. In de wand zit een klein gat. Straling die door het gat naar binnen gaat, heeft weinig kans om via diezelfde opening weer te ontsnappen. Een bundel die langs de binnenwanden terugkaatst, kan na meerdere reflecties grotendeels worden geabsorbeerd. Voor waarnemingen van buitenaf benadert de opening daardoor een *zwart lichaam*, het ideaal van een oppervlak dat alle invallende straling absorbeert. Als de holte warm is en de wandtemperatuur stabiel blijft, komt er via hetzelfde gat straling naar buiten. De spectrale verdeling daarvan is in het geïdealiseerde geval alleen door de absolute temperatuur bepaald.

:::question Kleur en vermogen
Je ziet twee spectra per eenheid golflengte van eenzelfde holte bij verschillende temperaturen. Kun je uit de hoogte van één meetpunt afleiden welk spectrum bij de hoogste temperatuur hoort? Wat verandert er aan je redenering als de twee detectorstanden verschillend gekalibreerd zijn?
:::

![Doorsnede van een verwarmde holte met een kleine opening, een uitgaande stralingsbundel en een spectrometer](/images/natuurkunde-en-chemie/m24-holte.svg "Eigen schema van een holtestraler. De afmetingen en de lichtpaden zijn schematisch.")

Een reëel oppervlak kan bij sommige golflengten minder uitstralen dan een zwart lichaam op dezelfde temperatuur. Een glanzend stuk metaal en een mat gecoat stuk metaal kunnen daardoor verschillende signalen geven terwijl een contactthermometer voor beide dezelfde temperatuur aangeeft. Bij een contactloze meting hoort dus een aanname over de mate waarin het oppervlak uitstraalt. Een holte met kleine opening helpt bij het benaderen van een bron met een bekend spectrum.

{{ exercise: 24-003 }}

## Een temperatuur afleiden uit de piek

Als je spectra per eenheid golflengte vergelijkt, verschuift het maximum bij toenemende temperatuur naar kortere golflengten. Voor een zwart lichaam drukt de verschuivingswet van Wien dat uit met het product van de piekgolflengte en de temperatuur.

$$
\lambda_{\mathrm{max}} T=b
$$

Hierin is $T$ in kelvin en $b\approx2{,}898\times10^{-3}\ \text{m·K}$. Je kunt dus een temperatuur afleiden zonder de absolute lichtsterkte van de bron vast te stellen, mits de spectrale vorm betrouwbaar gemeten is en het model voor de bron geschikt is. Een golflengteafhankelijke fout in de gevoeligheid van je instrument kan de positie van het maximum verschuiven.

:::example De piek van een hete holte
Een holtestraler heeft een gemeten piekgolflengte van $1{,}16\ \mu\text{m}$. Bereken de temperatuur onder de zwartlichaamaanname. In SI is de piekgolflengte $1{,}16\times10^{-6}\ \text{m}$. Deel $2{,}898\times10^{-3}\ \text{m·K}$ door die waarde. De meters vallen weg en je houdt $T\approx2{,}50\times10^3\ \text{K}$ over. De orde van grootte volgt uit $10^{-3}/10^{-6}=10^3$. Een piek net voorbij het zichtbare rood past bij een hete bron waarvan een groot deel van het vermogen in het infrarood ligt.
:::

:::example Een golflengtebereik kan te smal zijn
Een detector meet alleen tussen 450 en 700 nm. Van een ideale holte van $1{,}50\times10^3\ \text{K}$ ligt de piek bij ongeveer $1{,}93\times10^{-6}\ \text{m}$, dus bij $1930\ \text{nm}$. De detector ziet alleen de kortegolflengtezijde van het maximum. Je kunt de temperatuur dan niet krijgen door op de hoogste uitlezing de wet van Wien toe te passen. Je zou wel met geschikt gekalibreerde signalen een heel model over het gemeten bereik kunnen passen, of een detector kunnen kiezen die over een ruimer golflengtegebied meet.
:::

{{ exercises: 24-004, 24-005, 24-006 }}

## Waar het klassieke model uit de bocht vliegt

In een holte bestaan mogelijke staande elektromagnetische golfpatronen, de *modi*. Als je bij steeds hogere frequenties kijkt, zijn er per even breed frequentie-interval steeds meer mogelijke patronen. Een klassieke benadering, bekend als de wet van Rayleigh en Jeans, kent aan elke modus gemiddeld dezelfde thermische energie toe bij een gegeven temperatuur. Bij hoge frequenties voorspelt die combinatie zo veel straling dat het totale berekende vermogen, over alle frequenties bij elkaar, onbegrensd wordt. De daling van het gemeten spectrum aan de kortegolflengtezijde weerspreekt dat. Deze divergentie staat bekend als de *ultravioletcatastrofe*.

![Spectrale uittreding per golflengte bij 3000 kelvin volgens Planck en volgens de klassieke wet van Rayleigh en Jeans](/images/natuurkunde-en-chemie/m24-stralingswetten.svg "Eigen modelgrafiek bij 3000 K. De klassieke kromme loopt links buiten de grafiek. De krommen naderen elkaar bij lange golflengten.")

De klassieke voorspelling doet het beter aan de langegolflengtezijde. Een opvolgend model moet daarom ook verklaren waarom de oudere beschrijving in dat gebied werkt. Je kunt dus twee modellen vergelijken door zichtbaar te maken hoeveel ze per golflengte verschillen en je beste metingen te richten op de golflengten waar dat verschil groot is.

{{ exercise: 24-007 }}

## Energietreden en thermische energie

Planck verdeelde de energie van zijn resonatoren in elementen van grootte $hf$. In een moderne, vereenvoudigde beschrijving geef je een modus energieën $0,hf,2hf,\ldots$ boven haar grondtoestand. Het nulpunt is hier een gekozen referentie. Bij kleine $hf$ ten opzichte van de karakteristieke thermische energie $k_{\mathrm B}T$ zijn de opeenvolgende treden fijn genoeg dat het gemiddelde de klassieke benadering nadert. Is $hf$ groot vergeleken met $k_{\mathrm B}T$, dan is het bereiken van de eerste trede statistisch al ongewoon. Hoge frequenties hebben nog steeds veel mogelijke modi, maar de energie per modus neemt daar sterk af. Daardoor daalt de straling aan de kortegolflengtezijde.

:::example Een dimensieloze vergelijking
Bij $T=3000\ \text{K}$ is $k_{\mathrm B}T\approx4{,}14\times10^{-20}\ \text{J}$, met $k_{\mathrm B}\approx1{,}381\times10^{-23}\ \text{J/K}$. Voor straling met $f=6{,}00\times10^{14}\ \text{Hz}$ is $hf\approx3{,}98\times10^{-19}\ \text{J}$. Hun verhouding is ongeveer $9{,}60$. De joules vallen weg. De trede van deze modus is groot ten opzichte van de thermische schaal. De uitspraak betreft de kleine gemiddelde bezetting van de hogere niveaus, terwijl het uitzenden bij deze frequentie mogelijk blijft.
:::

{{ exercise: 24-008 }}
