## Welke verandering zie je?

Beschouw een modelreactie waarbij opgelost A in opgelost B overgaat. Je meet op vaste tijdstippen de concentratie van B met een sensor. De sensor heeft een ijklijn: een bekend signaalverschil correspondeert met een bepaald concentratieverschil. In zo'n meetreeks is het ruwe signaal dus een tussenstap. De tabel waarmee je de snelheid rekent geeft de uit de ijking afgeleide concentraties.

:::question Levert een hogere meetwaarde een hogere snelheid op?
Bij de eerste reeks lees je na $15\ \text{s}$ een concentratie van $8{,}0\ \text{mmol/L}$ af. Bij de tweede is het $6{,}0\ \text{mmol/L}$. Welke gegevens ontbreken om de twee productiesnelheden in de eerste $15\ \text{s}$ te vergelijken?
:::

Een sensor kan terecht een beginwaarde boven nul geven omdat er bij de start al product aanwezig was. Daarnaast kan de gekozen nulinstelling een vaste verschuiving veroorzaken. Bij een stabiele verschuiving verdwijnt die fout uit het verschil tussen twee meetwaarden. Als de nul tijdens de proef wegloopt, blijft er juist een verschil door de meetmethode over. Een controlemeting met een oplossing waarvan de concentratie constant blijft, kan laten zien hoe stabiel de sensor is.

## Van twee meetpunten naar een gemiddelde snelheid

Schrijf $c_B(t)$ voor de concentratie van B op tijdstip $t$. Je kiest twee tijdstippen, leest de twee concentraties af en berekent de verschillen in dezelfde richting. Bij productvorming is de gemiddelde netto vormingssnelheid positief.

$$
\overline{v}_B = \frac{c_B(t_2)-c_B(t_1)}{t_2-t_1}
$$

In het SI druk je concentratie uit in $\text{mol/m}^3$. In het laboratorium is $\text{mol/L}$ gangbaar. Voor kleine concentraties is $\text{mmol/L}$ handig. Omdat een liter $10^{-3}\ \text{m}^3$ is en een millimol $10^{-3}\ \text{mol}$, volgt $1\ \text{mmol/L}=1\ \text{mol/m}^3$. Een numerieke waarde in $\text{mmol/(L·s)}$ blijft dus gelijk bij omzetting naar $\text{mol/(m}^3\text{·s)}$.

:::example Een product dat al bij de start aanwezig is
Op $10{,}0\ \text{s}$ bedraagt $c_B$ ongeveer $1{,}60\ \text{mmol/L}$. Op $30{,}0\ \text{s}$ is het $3{,}80\ \text{mmol/L}$. De concentratietoename is $3{,}80\ \text{mmol/L}-1{,}60\ \text{mmol/L}=2{,}20\ \text{mmol/L}$. Het interval duurt $20{,}0\ \text{s}$. De gemiddelde snelheid is daarom $2{,}20\ \text{mmol/L}/(20{,}0\ \text{s})=0{,}110\ \text{mmol/(L·s)}$. Terugrekenen geeft $20{,}0\ \text{s}\cdot 0{,}110\ \text{mmol/(L·s)}=2{,}20\ \text{mmol/L}$. Die stijging moet je bij de eerste waarde optellen om de laatste waarde te krijgen.
:::

{{ exercises: 15-004, 15-005 }}

## Hoe de vergelijking bepaalt welke snelheid je rapporteert

Neem een modelreactie $2\mathrm{A}\to\mathrm{B}$. Per mol gevormde B verdwijnt twee mol A. Voor hetzelfde vat met vast volume geldt dat ook voor de concentratieveranderingen. De verandering van A is negatief en tweemaal zo groot in absolute waarde. Om de reactie ongeacht de gekozen stof met één snelheid te beschrijven, deel je de concentratieverandering door de stoichiometrische coëfficiënt. Bij het verbruik van een reactant zet je een minteken voor de concentratieverandering om een positieve snelheid voor omzetting in de geschreven richting te krijgen.

$$
\overline{v}=-\frac{1}{2}\frac{\Delta[\mathrm{A}]}{\Delta t}
=\frac{\Delta[\mathrm{B}]}{\Delta t}
$$

De vierkante haken betekenen concentratie. Als je de vergelijking verdubbelt tot $4\mathrm{A}\to2\mathrm{B}$, halveert de genormaliseerde snelheid die bij de nieuw geschreven vergelijking hoort. De gemeten veranderingen in A en B blijven hetzelfde. Een rapport met een waarde van $\overline{v}$ hoort dus ook de reactievergelijking te geven.

:::example Dezelfde omzetting via twee stoffen
In een vat van vast volume daalt $[\mathrm{A}]$ in $12{,}0\ \text{s}$ van $12{,}0$ naar $7{,}2\ \text{mmol/L}$. De netto verdwijning van A per liter en seconde is $4{,}8\ \text{mmol/L}/(12{,}0\ \text{s})=0{,}40\ \text{mmol/(L·s)}$. Deel door twee voor de reactiesnelheid volgens $2\mathrm{A}\to\mathrm{B}$. Je vindt $0{,}20\ \text{mmol/(L·s)}$. De vorming van B hoort $2{,}4\ \text{mmol/L}$ te bedragen. Als een onafhankelijke meting van B ongeveer die waarde geeft, stemmen de twee metingen overeen met de stoichiometrische verhouding.
:::

{{ exercises: 15-006, 15-007 }}

## Van een meetvenster naar een moment

In een grafiek van concentratie tegen tijd beschrijft de helling van de verbindingslijn tussen twee punten de gemiddelde verandering in dat tijdsvenster. Verplaats je beide punten naar een latere fase, dan kan de helling afnemen doordat er minder uitgangsstof beschikbaar is of doordat een terugreactie merkbaar wordt. Voor de **momentane** snelheid neem je de helling van de raaklijn aan het model op dat tijdstip. Een enkele sensorwaarde geeft daarover geen informatie. Je kunt meerdere punten vlak bij het tijdstip gebruiken en een lokale helling schatten.

Hier zijn twee modelreeksen voor de concentratie van een product. Kies de meetpunten op $0$ en $20\ \text{s}$ en vergelijk de hellingen. Herhaal voor $20$ tot $40\ \text{s}$. Schakel het aftrekken van de beginwaarde aan om de producttoename vanaf de start te vergelijken. De helling tussen gekozen tijdstippen verandert door die correctie niet.

{{ widget: rate-comparison times="0;10;20;30;40" a="2;4;5.5;6.5;7" b="0;3;5;6.5;7.5" quantity="Productconcentratie" unit="mmol/L" timeunit=s }}

:::example Een kort venster heeft een prijs
Twee concentraties hebben elk een absolute meetonzekerheid van $0{,}05\ \text{mmol/L}$. Je verwaarloost voorlopig de fout in de tijdmeting. In een conservatieve schatting kan het gemeten verschil maximaal $0{,}10\ \text{mmol/L}$ afwijken doordat de twee fouten tegengesteld zijn. Bij $10{,}0\ \text{s}$ tussen de metingen is dit $0{,}010\ \text{mmol/(L·s)}$ op de gemiddelde snelheid. Bij $2{,}0\ \text{s}$ stijgt de grens naar $0{,}050\ \text{mmol/(L·s)}$. Het kortere interval ligt dichter bij een momentopname, terwijl de twee afleesfouten over minder seconden worden verdeeld. Toets dus of het interval kort genoeg is voor de tijdschaal van de reactie én lang genoeg om een concentratieverandering boven de meetruis te zien.
:::

{{ exercise: 15-008 }}
