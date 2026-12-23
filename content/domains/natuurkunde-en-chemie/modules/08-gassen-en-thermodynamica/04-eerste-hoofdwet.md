## Eerst de systeemgrens

Stel dat de lucht in een spuit wordt samengedrukt en de spuit daarna op tafel wordt gelegd. Kies je alleen de opgesloten lucht als systeem, dan gaat er arbeid via de zuiger over de grens en kan er warmte door de wand worden overgedragen. Kies je lucht én spuit samen, dan ligt een deel van die overdracht binnen je systeem. Wie meet of tekent zonder de grens af te spreken, kan één energiestroom onbedoeld twee keer boeken.

:::question Wat doe je met een warme zuiger?
Je drukt een afgesloten gas snel samen en houdt de zuiger daarna op een vaste plek. Welke soorten energieoverdracht verwacht je tijdens de beweging en welke na de beweging? Hoe zou je met één extra meting tussen die twee fasen onderscheid maken?
:::

Een gesloten systeem kan energie uitwisselen en houdt dezelfde hoeveelheid stof. Voor een gas in een gesloten vat dat als geheel in rust blijft, vergelijken we veranderingen in interne energie $U$. In deze module betekent $Q>0$ warmte naar het gas en $W>0$ arbeid door het gas op de omgeving. De eerste hoofdwet luidt dan:

$$
\Delta U=Q-W.
$$

Andere boeken kiezen soms arbeid op het gas positief. Dan staat er een plusteken voor die andere arbeidsvariabele. De test is of de pijlen in je schets en de tekens in de formule hetzelfde verhaal vertellen. Een warm vat heeft interne energie. De energie die je wegens een temperatuurverschil over de gekozen grens overdraagt, boek je als warmte.

:::example Energie uit arbeid en warmte tegelijk
Een gas geeft tijdens het samendrukken $12\ \text{J}$ warmte af aan de lucht buiten. De zuiger verricht $40\ \text{J}$ arbeid op het gas. Hoe verandert de interne energie?

Bij ons tekengebruik is $Q=-12\ \text{J}$ en $W=-40\ \text{J}$. Alle getallen staan al in SI:

$$
\Delta U=(-12\ \text{J})-(-40\ \text{J})=+28\ \text{J}.
$$

De laatste waarde ligt tussen nul en $40\ \text{J}$. Dat past bij arbeid naar binnen en een kleinere warmtestroom naar buiten. Als het gas ideaal is en de hoeveelheid stof gelijk blijft, duidt de positieve uitkomst op een hogere eindtemperatuur.
:::

{{ exercises: 08-015, 08-016 }}

## Arbeid bij een bewegende grens

Een langzame uitzetting tegen een zuiger maakt het verband tussen mechanica en thermodynamica zichtbaar. Neem een cilindervorm met zuigeroppervlakte $A$. De gasdruk oefent een kracht $pA$ uit. Bij een uitwaartse verschuiving $\mathrm{d}x$ neemt het volume met $\mathrm{d}V=A\,\mathrm{d}x$ toe, zodat de drukarbeid bij deze kleine stap $p\,\mathrm{d}V$ is. Als de beweging voldoende langzaam en de verschillen in het gas klein zijn, kun je het proces beschrijven met een rij evenwichtstoestanden en $p$ langs die rij gebruiken.

Bij constante druk is $W=p(V_2-V_1)$. Voor variërende druk is de arbeid de getekende oppervlakte tussen de proceslijn en de volumeas, met positief teken bij uitzetting en negatief teken bij samendrukking. Bij een snel proces kan een enkel drukgetal in het binnenste onvoldoende zijn om de krachten aan de grens te bepalen. Voor de arbeid aan een bewegende wand tellen de kracht aan die wand en de verplaatsing. Het eenvoudige oppervlak van een evenwichtsdiagram is alleen bruikbaar als de relevante druk er onderweg beschreven kan worden.

:::example Een oppervlakte in eenheden van joule
Een gas zet langzaam uit van $0{,}80\ \text{L}$ naar $1{,}20\ \text{L}$ bij een constante absolute druk van $150\ \text{kPa}$. Neem aan dat drukarbeid de enige arbeidsoverdracht is. Het volume neemt met $0{,}40\ \text{L}=4{,}0\times10^{-4}\ \text{m}^3$ toe en $p=1{,}50\times10^5\ \text{Pa}$.

$$
W=(1{,}50\times10^5\ \text{Pa})(4{,}0\times10^{-4}\ \text{m}^3)
=60\ \text{Pa·m}^3=60\ \text{J}.
$$

De positieve waarde hoort bij werk door het gas. De factor duizend tussen kPa en Pa valt weg tegen de factor tussen liter en kubieke meter: $1\ \text{kPa·L}=1\ \text{J}$. Met die identiteit had je de schatting rechtstreeks uit de meetgetallen kunnen halen.
:::

{{ exercises: 08-017, 08-018 }}

## De procesvoorwaarde bepaalt de vereenvoudiging

Een stijf vat levert bij verwarming geen drukarbeid: zijn grens verplaatst zich niet. Als er geen andere arbeid door de grens gaat, volgt $\Delta U=Q$. Een isotherme verandering van een ideaal gas heeft bij dezelfde hoeveelheid stof $\Delta U=0$, zodat $Q=W$. Bij isotherme uitzetting komt er dus warmte binnen om de geleverde arbeid energetisch te compenseren.

Een adiabatisch proces heeft $Q=0$. Dat kan een goede benadering zijn wanneer een isolerende wand de warmtestroom beperkt. Het kan ook bruikbaar zijn bij een proces dat kort duurt vergeleken met de tijd voor merkbare warmteoverdracht. Voor adiabatische uitzetting tegen een beweegbare zuiger is $W>0$ en daalt $U$. Voor een ideaal gas daalt dan ook $T$. Uitzetting in een lege ruimte is een andere proef. Bij vrije uitzetting in een geïsoleerd vat verricht het gas geen arbeid aan de omgeving, dus $Q=W=0$. Dan blijft bij een ideaal gas $T$ aan het eind gelijk. Het woord uitzetting vertelt je alleen dat het gas meer ruimte inneemt.

{{ exercises: 08-019, 08-020 }}

## Dezelfde eindpunten langs twee routes

Stel dat je een gas van toestand A op $1{,}00\ \text{L}$ en $120\ \text{kPa}$ naar toestand C op $2{,}00\ \text{L}$ en $240\ \text{kPa}$ brengt. Een eerste route verwarmt het gas bij vast volume tot $240\ \text{kPa}$ en laat het daarna uitzetten bij die druk. Een tweede route laat het eerst uitzetten bij $120\ \text{kPa}$ en brengt het daarna bij vast volume naar $240\ \text{kPa}$.

In het druk-volumediagram zijn de twee routes verschillend.

![Twee procesroutes van dezelfde begin- naar dezelfde eindtoestand](/images/natuurkunde-en-chemie/m08-procesroutes.svg "De route met uitzetting bij de hogere druk levert meer arbeid door het gas. Verticale stukken dragen geen drukarbeid bij.")

:::example Het verschil in warmte volgt uit het verschil in arbeid
Beide routes hebben $\Delta V=1{,}00\ \text{L}=1{,}00\times10^{-3}\ \text{m}^3$. Verwarming bij vast volume levert geen drukarbeid. Op de bovenste route bedraagt $W_{\text{boven}}=(2{,}40\times10^5\ \text{Pa})(1{,}00\times10^{-3}\ \text{m}^3)=240\ \text{J}$. Op de onderste route bedraagt $W_{\text{onder}}=(1{,}20\times10^5\ \text{Pa})(1{,}00\times10^{-3}\ \text{m}^3)=120\ \text{J}$.

De toestanden A en C liggen vast, dus $\Delta U$ is voor beide routes gelijk. Herschik de eerste hoofdwet tot $Q=\Delta U+W$. Vervolgens geeft aftrekken $Q_{\text{boven}}-Q_{\text{onder}}=W_{\text{boven}}-W_{\text{onder}}=120\ \text{J}$. Die $120\ \text{J}$ is het oppervlak van de rechthoek tussen de twee routes. Meer uitgaande arbeid bij dezelfde verandering van interne energie vereist in totaal meer ingaande warmte.
:::

In een proef kun je de warmteoverdracht schatten via een elektrisch gekalibreerde toevoer en gemeten verlies door de wand. Vergelijk het verschil in warmteoverdracht met de verwachte $120\ \text{J}$ en betrek de onzekerheid van beide energiemetingen.

{{ exercises: 08-021 }}
