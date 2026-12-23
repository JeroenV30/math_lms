## Twee spleten en één lichtbron

Een dubbelspleet bestaat uit twee smalle, lange openingen in een verder ondoorzichtig scherm. Beide worden belicht door dezelfde bron, in het basismodel met één golflengte en in fase ter plekke van de spleten. Op enige afstand vormen de openingen samen een patroon van lichte en donkere banden. De banden lopen in de lengterichting van de spleten. We volgen daarom alleen de richting dwars op de spleten. Eerst laat je de breedte van elke spleet buiten beschouwing zodat iedere spleet als één bron van licht in de doorsnede telt.

:::question Waar verwacht je het lichtste punt?
Teken een punt op het waarnemingsscherm dat even ver van beide spleten is. Verplaats het punt daarna zijwaarts tot de route vanuit de ene spleet een halve golflengte langer is dan die vanuit de andere. Voorspel wat een sensor op beide posities meet, voor even sterke bijdragen.
:::

Twee onafhankelijke lampjes met dezelfde nominale kleur kunnen een patroon geven dat snel verschuift en in de opname uitmiddelt. De relatieve fase moet tijdens de meting voldoende stabiel zijn. Je noemt zulke bijdragen **coherent**. Een enkele smalle bron die beide spleten voedt, maakt het mogelijk een vaste faserelatie te krijgen. Ook binnen één bron kan licht met een bereik aan golflengten aanwezig zijn. Elk golflengtegebied draagt dan een eigen patroon bij. Bij voldoende groot padverschil vallen de banden voor verschillende golflengten niet meer op dezelfde plek en kan het zichtbare contrast afnemen.

## Padverschil, fase en intensiteit

Een weg die één golflengte langer is, geeft een extra volledige trilling in het faseverschil. De golven die in fase uit de spleten kwamen zijn op de plaats van aankomst dan opnieuw in fase. Schrijf je het padverschil als $\Delta\ell$ en de hoek tussen de richting naar het schermpunt en de middenas als $\theta$, dan volgt voor een schermafstand groot ten opzichte van de spleetafstand $d$

$$
\Delta\ell \approx d\sin\theta.
$$

Het ene pad is vooral langer doordat de ene spleet langs de kijkrichting iets verder terugligt dan de andere. Die projectie van de spleetafstand geeft de sinus. Een negatief $\theta$ wisselt welke route langer is en schrijft het padverschil met een ander teken. Voor een opstelling die symmetrisch wordt verlicht, is de intensiteit links en rechts gelijk op gelijke afstand van het midden.

Bij een padverschil $m\lambda$ versterken de golven elkaar maximaal. Hierbij neemt $m$ gehele waarden aan, inclusief nul. Bij een padverschil $(m+\tfrac12)\lambda$ zijn de fasen tegengesteld. Voor gelijke veldamplitudes geeft dat een donker minimum. Als de amplitudes verschillen, blijft bij tegenfase een veld over met amplitude gelijk aan hun verschil. Bij dezelfde polarisatie blijft het maximum op een plek van gelijke fase. De hoogte van een maximum en de diepte van een minimum geven samen informatie over het contrast.

:::example Een minimum beoordelen
Twee lichtbijdragen vertrekken in fase. De golflengte in lucht is $520\ \text{nm}$, dus $5{,}20\cdot 10^{-7}\ \text{m}$. Een van de wegen naar de detector is $780\ \text{nm}$ langer, dus $7{,}80\cdot 10^{-7}\ \text{m}$. De verhouding van de lengtes is $780/520=1{,}5$ en heeft geen eenheid.

Eén volledige trilling herstelt de oorspronkelijke fase. De overblijvende halve trilling maakt de bijdragen tegengesteld. Bij gelijke amplitudes voorspelt het model een nul in de intensiteit. Bij een echte opname kun je een zwak signaal overhouden door een verschil in amplitudes, een achtergrondsignaal of doordat een pixel over het minimum en zijn omgeving middelt. Met de afzonderlijke lichtwegen en een afgedekte detector kun je sommige van die oorzaken onderscheiden.
:::

{{ exercises: 21-013, 21-014, 21-015 }}

## Van een hoek naar millimeters op het scherm

![Twee stralen lopen van de spleten naar één punt op het scherm. Een driehoek laat de schermafstand en de zijdelingse verplaatsing zien.](/images/natuurkunde-en-chemie/m21-dubbelspleet.svg "De afstand van de spleten tot het scherm is L. De hoogte van een gemeten maximum ten opzichte van het midden is y.")

Een scherm op afstand $L$ heeft bij hoek $\theta$ de zijdelingse positie $y=L\tan\theta$. Bij kleine hoeken kun je $\sin\theta$ en $\tan\theta$ beide benaderen door $\theta$ in radialen. Daardoor ontstaat voor de heldere franjes dicht bij het midden een praktisch lineair verband.

$$
y_m \approx \frac{m\lambda L}{d}
$$

Twee naburige heldere franjes hebben in deze benadering afstand $\Delta y\approx\lambda L/d$. Met afstanden in meter is $\lambda L/d$ ook een lengte in meter. Een langere golflengte geeft een grover patroon. Een grotere spleetafstand geeft juist een fijner patroon, omdat het padverschil dan sneller verandert als je de kijkrichting draait. Schermafstand verandert de positie op een vlak scherm, maar de hoek van elk maximum blijft bij gelijkblijvende $\lambda$ en $d$ vrijwel gelijk in het verre veld.

:::example Een franjeafstand voorspellen
Neem $\lambda=600\ \text{nm}$, $d=0{,}30\ \text{mm}$ en $L=1{,}2\ \text{m}$. In SI-eenheden zijn $\lambda=6{,}00\cdot10^{-7}\ \text{m}$ en $d=3{,}0\cdot10^{-4}\ \text{m}$. De verhouding is $\lambda/d=2{,}0\cdot10^{-3}$. Dat is ongeveer de hoek in radialen van het eerste zijmaximum. Vermenigvuldigen met $1{,}2\ \text{m}$ geeft

$$
\Delta y\approx 2{,}4\cdot10^{-3}\ \text{m}=2{,}4\ \text{mm}.
$$

Het tweede maximum ligt in dezelfde benadering op $4{,}8\ \text{mm}$ van het midden. Beide hoeken zijn klein en de afronding tot tienden van millimeters past bij de gegeven afstanden. Met een scherm op dubbele afstand volgt een afstand tussen franjes van ongeveer $4{,}8\ \text{mm}$. De berekening levert zo een voorspelling die je kunt vergelijken met twee geschaalde detectorbeelden.
:::

{{ exercises: 21-016, 21-017 }}

## Wanneer de franjes niet meer gelijk op liggen

Voor een groot genoeg $|m|$ dwingt de voorwaarde $\sin\theta=m\lambda/d$ je tot grote hoeken. Gebruik bij een vraag hierover eerst de inverse sinus en vervolgens de tangens voor de positie. De afstanden tussen naburige maxima op een vlak scherm nemen bij grotere absolute hoeken toe. In een echte dubbelspleet kunnen hoge orden al zwak zijn door de breedte van de afzonderlijke spleten. De ligging van de maxima die je uit het ideale interferentiemodel afleidt, kan dus redelijk kloppen terwijl het model hun zichtbaarheid slecht voorspelt.

Zo kun je ook omgekeerd redeneren vanuit meetgegevens. Als $y_m$ nabij het midden lineair toeneemt met $m$ maar de hoge orden steeds te ver uit het midden liggen, is het zinvol de hoekbenadering te vervangen door de trigonometrische uitdrukking. Als juist de posities vrijwel evenredig blijven en alleen de intensiteit sterk varieert, onderzoek je de omhullende van het patroon, de belichting en de detector. Een modeltoets wordt preciezer als je per afwijking aangeeft welk deel van het model haar zou kunnen veroorzaken.

{{ exercise: 21-018 }}
