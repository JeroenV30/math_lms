## Hoe past een golf in een doos?

Stel je een deeltje voor dat zich tussen $x=0$ en $x=L$ kan bevinden. Het heeft massa $m$. Tussen de wanden is de potentiële energie nul. De wanden zelf zijn in dit model oneindig hoog en de golffunctie is buiten de doos nul. Dit is een ideaalmodel, waarmee je één effect apart kunt onderzoeken: wat verandert er als het deeltje in een kleiner gebied moet passen?

:::question Halve golven
De golffunctie moet aan beide uiteinden nul zijn. Kun je een sinus tekenen die tussen de twee uiteinden precies anderhalve golflengte maakt? En lukt hetzelfde voor precies een en een kwart golflengte?
:::

In het vlakke deel van de doos hebben de stationaire oplossingen de vorm van sinussen en cosinussen. Dat volgt uit de tijdonafhankelijke schrödingervergelijking. In dit voorbeeld is de tweede afgeleide van de golffunctie evenredig met de functie zelf en heeft die evenredigheid een minteken. Een sinus heeft precies die eigenschap. De cosinus valt weg door de voorwaarde bij $x=0$ en de voorwaarde bij $x=L$ beperkt vervolgens de toegestane golflengten. Een wiskundig toegestane vorm in het binnengebied moet dus nog langs twee fysieke eisen.

Voor de golflengte $\lambda_\mathrm{g}$ past er een geheel aantal halve golflengten in de doos. Daaruit krijg je:

$$
L=n\frac{\lambda_\mathrm{g}}{2},
\qquad n=1,2,3,\ldots
$$

Met $n=0$ zou de sinus overal nul zijn. Er bestaat dan geen plaats waar je het deeltje met positieve kans vindt. Dat is geen genormaliseerde toestand van één deeltje. Elke waarde $n$ die wél is toegestaan, geeft een andere golfvorm. Het aantal interne nulpunten is $n-1$. Zulke punten noem je knopen.

## Van amplitude tot kans

Uit de golffunctie $\psi(x)$ volgt de kansdichtheid $\rho(x)=|\psi(x)|^2$. Het kwadraat van de absolute waarde maakt de dichtheid niet-negatief, ook als de golffunctie negatief of complex is. Twee gebieden van dezelfde breedte hoeven geen gelijke kans te hebben. Waar de dichtheid groter is, krijg je bij even brede en voldoende kleine intervallen een hogere kans. Voor een breder interval moet je de hele oppervlakte onder de dichtheid in dat interval nemen. In één dimensie heeft de dichtheid de dimensie inverse lengte. Die dimensie verdwijnt zodra je een oppervlakte, dus een dichtheid maal een intervalbreedte, uitrekent.

:::example Een kans schatten uit een smal interval
Neem een centrale cel met breedte $0{,}050\ \text{nm}$, of $5{,}0\times10^{-11}\ \text{m}$. In de cel verandert de berekende kansdichtheid weinig. Zij is ongeveer $1{,}6\ \text{nm}^{-1}$, of $1{,}6\times10^9\ \text{m}^{-1}$. Vermenigvuldig de dichtheid met de breedte en je krijgt een kans van ongeveer $0{,}080$, dus $8{,}0\%$. De twee lengte-eenheden heffen elkaar op. Omdat de kans tussen nul en één ligt, is zij op het eerste gezicht plausibel. De benadering gebruikt een bijna vlak stuk van de curve. Rond een scherpe top zou je een kleiner interval kiezen of de oppervlakte nauwkeuriger bepalen.
:::

![De eerste twee staande golfvormen en hun kansdichtheden](/images/natuurkunde-en-chemie/m25-doos.svg "Bij de tweede toestand ligt in het midden een knoop. De kansdichtheid blijft in beide toestanden positief of nul.")

In de onderste rij van het diagram zie je dat een negatieve amplitude in de rechterhelft van de tweede toestand juist een positieve kansdichtheid oplevert. Beide lobben dragen bij aan de totale kans. De top op één punt zegt weinig zonder de breedte van het gebied waarin je zoekt. Voor een exacte uitkomst in dit continue model kijk je naar gebieden met een breedte. De kans om een vooraf aangewezen exacte positie te treffen heeft in zo'n verdeling waarde nul.

{{ exercises: 25-003, 25-004, 25-005 }}

## Scherpe energieniveaus

Binnen de doos is de potentiële energie nul. Voor de niet-relativistische kinetische energie geldt $E=p^2/(2m)$. De staande golffunctie heeft de golflengte van twee tegengesteld lopende sinuscomponenten. Beide hebben voor hun impulsgrootte $h/\lambda_\mathrm{g}$. Daarmee vind je de energie uit de oplossing van de vergelijking:

$$
E_n=\frac{n^2h^2}{8mL^2}.
$$

De eenheid van $h$ is $\text{J·s}$, ook te schrijven als $\text{kg·m}^2/\text{s}$. Invullen geeft voor $h^2/(mL^2)$ weer $\text{kg·m}^2/\text{s}^2$, precies een joule. Bij gelijke massa en breedte groeit de energie met het kwadraat van $n$. De afstanden tussen opeenvolgende energieniveaus worden dus groter. Als het deeltje overgaat van $n=3$ naar $n=2$, komt er $5E_1$ aan energie vrij. Van $n=2$ naar $n=1$ is het verschil $3E_1$. Metingen van zulke verschillen kunnen modellen voor niveaus uit elkaar houden.

:::example Van grondtoestand naar hoger niveau
Neem voor een ideaalmodel $E_1=0{,}38\ \text{eV}$. Dat is ongeveer $6{,}1\times10^{-20}\ \text{J}$. Voor $n=3$ wordt de energie negen keer zo groot. Dat geeft $E_3=3{,}42\ \text{eV}$ vóór afronding. Het verschil is acht keer de grondtoestandsenergie, dus $3{,}04\ \text{eV}$ en afgerond ongeveer $3{,}0\ \text{eV}$, oftewel $4{,}9\times10^{-19}\ \text{J}$. Het model laat meteen een plausibiliteitscontrole toe: het verschil is kleiner dan $E_3$ en groter dan het verschil tussen $E_2$ en $E_1$.
:::

{{ exercises: 25-006, 25-007 }}

## Wanneer is de doos bruikbaar?

Als je de doos twee keer zo breed maakt, verdubbelen bij gelijke $n$ de golflengten. De energieën worden dan viermaal zo klein. Een breder gebied biedt ruimte aan langzaam veranderende oplossingen. Omgekeerd kost het opsluiten van een deeltje in een heel smal gebied steeds meer grondtoestandsenergie. Zelfs zonder een spanning over het vlakke gebied is $E_1$ positief. Alleen in de limiet van een oneindig groot gebied benadert de grondtoestandsenergie van dit model nul.

In een werkelijke val veranderen de wanden over een eindige afstand en kan de golffunctie ook een stukje doorlopen in het gebied waar de potentiële energie hoger is dan de totale energie. Bij een atoom hangt de potentiaal af van de afstand tot de kern en heeft de golffunctie drie ruimtelijke dimensies. De doos laat daarom zien hoe kwantisering uit randvoorwaarden kan volgen. Voor de precieze lijnposities van waterstof heb je het bijpassende atoommodel nodig. Het is vaak verhelderend eerst het eenvoudigste model door te rekenen en pas daarna te bepalen welke extra eigenschappen nodig zijn om een meting te verklaren.

{{ exercises: 25-008, 25-009 }}
