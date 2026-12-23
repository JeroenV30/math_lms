## Waarom een enkele spleet donkere banden geeft

Een rechte bundel lijkt in een stralentekening gewoon door een opening te gaan, waarna de meegetekende rand de grens tussen licht en donker bepaalt. Bij een smalle spleet zie je op voldoende grote afstand juist een brede lichte strook met zwakkere stroken aan weerszijden. Tussen die stroken liggen minima. Het verschijnsel heet **buiging** of diffractie. De beschrijving met golven past hier omdat een eindige opening golven in verschillende richtingen laat bijdragen.

:::question Smalle opening, breed of smal patroon?
Twee spleten worden afzonderlijk met dezelfde golflengte belicht. Het ene gat is half zo breed als het andere. Bij welke spleet verwacht je dat het eerste minimum het verst van het midden ligt? Leg uit welke voorspelling volgt als je alleen de geometrische breedte van het verlichte gebied doortrekt.
:::

Verdeel in gedachten de breedte van één uniform belichte spleet in heel veel smalle delen. Licht bereikt een punt op grote afstand vanuit al die delen. Op de as zijn de padverschillen in de verreveldbenadering verwaarloosbaar en tellen de bijdragen vrijwel in fase op. Kijk nu schuin naar het scherm. Een deel van de spleet heeft een andere padlengte naar het gekozen schermpunt dan een ander deel.

Bij de eerste uitdoving zoek je een richting waarin twee bijdragen met onderlinge afstand $a/2$ een padverschil van $\lambda/2$ hebben, met $a$ de volle spleetbreedte. Ieder punt in de ene helft krijgt dan een paarpartner in de andere helft. Uit $(a/2)\sin\theta=\lambda/2$ volgt $a\sin\theta=\lambda$. Bij volgende minima kun je de spleet in meer even grote stroken verdelen en de bijdragen twee aan twee laten opheffen. Voor het eerste en de verdere minima bij uniforme verlichting krijg je

$$
a\sin\theta=p\lambda,\qquad p=\pm1,\pm2,\ldots
$$

Bij $p=0$ ligt het hoofdmaximum. Elk ander geheel getal $p$ geldt alleen als de overeenkomstige sinus tussen min één en één ligt. Is $a<\lambda$, dan geeft deze formule geen eerste minimum. De enkele spleet kan dan wel een brede hoekverdeling hebben. De zone tussen de twee eerste minima heet hier de centrale strook.

{{ exercises: 21-019, 21-020 }}

## Een breedte meten op een scherm

Dicht bij de as en op grote afstand geldt voor de enkelvoudige spleet dezelfde omzetting van hoek naar positie als voor de dubbelspleet. De eerste minima verschijnen bij $y\approx\pm\lambda L/a$, zodat de centrale strook breedte $w\approx 2\lambda L/a$ heeft. Dat is een afstand tussen twee minima, geen afstand van het midden tot één minimum. De breedte neemt toe als de spleet smaller wordt. Een spleet beperkt in dat geval de mogelijke posities bij de doorgang sterker en licht wordt in een groter hoekbereik gevonden.

:::example Van een gemeten strook naar een spleetbreedte
Bij een belichting met $540\ \text{nm}$, op afstand $L=0{,}90\ \text{m}$, wordt tussen de eerste twee minima een breedte van $9{,}0\ \text{mm}$ gemeten. In SI-eenheden zijn $\lambda=5{,}40\cdot10^{-7}\ \text{m}$ en $w=9{,}0\cdot10^{-3}\ \text{m}$. De hoek van het eerste minimum is ongeveer $w/(2L)=5{,}0\cdot10^{-3}\ \text{rad}$, klein genoeg om $\sin\theta$ en $\tan\theta$ te benaderen door $\theta$.

$$
a\approx\frac{2\lambda L}{w}
$$

Invullen geeft $a\approx1{,}08\cdot10^{-4}\ \text{m}$. Met de gegeven nauwkeurigheid is dat ongeveer $0{,}11\ \text{mm}$. De lengte-eenheid volgt doordat het product in de teller in vierkante meter staat en de noemer in meter. De spleetbreedte is hier ongeveer tweehonderd golflengten. De eenvoudige berekening zegt vooral iets over de effectieve optische breedte bij de aangenomen uniforme belichting. Als de belichting in het midden veel sterker is dan aan de randen, krijgt die aanname invloed op het afgeleide resultaat.
:::

![Doorsnede van de intensiteitsverdeling van een enkele spleet. De brede centrale piek wordt begrensd door de eerste minima.](/images/natuurkunde-en-chemie/m21-buigingsprofiel.svg "Intensiteitsprofiel voor een uniform belichte spleet in het verre veld. De horizontale as is uitgedrukt in eenheden van λL/a, zodat de eerste minima bij −1 en 1 liggen.")

Een echte detector registreert een aantal beeldpunten, elk met een eindige breedte en een respons op opvallend licht. De kleinste gemeten intensiteit kan daarom groter zijn dan nul, ook wanneer het berekende puntminimum precies nul is. Fit je een model voor de ligging van de eerste minima, dan helpt het om aan weerszijden van elk minimum voldoende punten vast te leggen. Als het minimum precies tussen twee even lage pixels valt, verandert de plaatsingsresolutie met de schaal van het beeld en de manier waarop je interpoleert. Een eindwaarde zonder onzekerheid kan dat onderscheid verbergen.

{{ exercises: 21-021, 21-022 }}

## De spleetbreedte en de spleetafstand uit elkaar houden

Bij twee openingen met eindige breedte bepaalt de afstand $d$ tussen de middelpunten de fijne interferentiestructuur. De breedte $a$ van één opening bepaalt bij twee gelijke spleten de brede omhullende. Je kunt op een scherm dus een reeks lichte franjes vinden waarvan de hoogte naar de zijkanten afneemt. Een meting van franjeafstand peilt vooral $d$. Een meting van de breedte tussen de eerste minima van de omhullende peilt vooral $a$. Alleen het woord spleet gebruiken voor beide afstanden maakt de interpretatie onduidelijk.

:::example Een ontbrekende orde
Twee spleten hebben elk breedte $a=0{,}050\ \text{mm}$ en liggen op hartafstand $d=0{,}150\ \text{mm}$. Gebruik bijvoorbeeld $\lambda=600\ \text{nm}=6{,}00\cdot10^{-7}\ \text{m}$. De eerste nul van de omhullende aan de positieve kant staat bij $\sin\theta=\lambda/a=0{,}012$. Het derde maximum van twee puntvormige spleten heeft $\sin\theta=3\lambda/d=0{,}012$.

De richtingen zijn gelijk, ook zonder de kleine-hoekbenadering voor de schermpositie. Op die richting geeft iedere afzonderlijke spleet in het verre veld zelf een nul. Daarom is er geen helder maximum van orde drie, ondanks de voorwaarde voor gelijke fase van de twee spleten als geheel. De verhouding $d/a=3$ verklaart meteen welke orde hier samenvalt met het eerste minimum.
:::

Een tralie gebruikt veel gelijkmatig verdeelde openingen of groeven. Voor loodrechte inval geeft de regel $d\sin\theta=m\lambda$ de richtingen van de hoofdmaxima. Meer gelijkmatig belichte openingen versmallen die maxima. Buiten een hoofdrichting lopen de fasen over de hele rij zo uiteen dat de som snel afneemt. Een tralie kan daardoor twee naburige kleuren beter in hoek uit elkaar laten komen dan twee openingen van dezelfde hartafstand. Voor de nulde orde blijven alle golflengten dezelfde richting volgen. Bij andere orden moet je bedenken dat verschillende combinaties van $m$ en $\lambda$ dezelfde hoek kunnen hebben.

{{ exercise: 21-023 }}

## Resolutie bij een ronde opening

Een cirkelvormige opening geeft een centraal lichtschijfje met ringen voor een puntbron. Bij een ideale cirkelopening van diameter $D$ ligt het eerste minimum onder de kleine hoek $\theta\approx1{,}22\,\lambda/D$ in radialen. De factor $1{,}22$ hangt samen met de ronde vorm. Voor een spleet gebruik je de spleetbreedte en de afgeleide voorwaarde zonder die factor. Het **criterium van Rayleigh** neemt als gebruikelijke grens voor twee even heldere, onderling incoherente puntbronnen dat het maximum van het ene patroon in het eerste minimum van het andere valt. Het is een praktisch criterium. Hoe goed twee vlekken te onderscheiden zijn hangt ook af van intensiteitsverschil, ruis en de beeldverwerking.

:::example Van hoek naar beeldvlek
Een ideale camera heeft een cirkelopening met diameter $D=5{,}0\ \text{mm}$ en een effectieve brandpuntsafstand van $50\ \text{mm}$. Bij licht van $550\ \text{nm}$ zijn $D=5{,}0\cdot10^{-3}\ \text{m}$ en $\lambda=5{,}50\cdot10^{-7}\ \text{m}$. Het eerste minimum ligt dan bij ongeveer $1{,}34\cdot10^{-4}\ \text{rad}$. Voor een ver voorwerp ligt het beeld ongeveer in het brandvlak. Vermenigvuldigen met $0{,}050\ \text{m}$ geeft daar een straal van ongeveer $6{,}7\ \text{µm}$ tot het eerste minimum.

De vlek is klein op de schaal van de lens en kan op de schaal van de pixels merkbaar zijn. De berekening geeft een grens voor een ideaal systeem. Een echte camera kan daarnaast last hebben van onjuiste scherpstelling, fabricageafwijkingen en beweging. Groter maken van het digitale beeld na de opname verandert deze optische hoekgrens niet.
:::

{{ exercise: 21-024 }}
