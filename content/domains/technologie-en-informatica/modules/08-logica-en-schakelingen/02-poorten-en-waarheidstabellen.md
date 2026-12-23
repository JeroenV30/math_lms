## Een afspraak per ingang

Een sensor meldt of een werkstuk op een vaste plek ligt. Een tweede sensor meldt of er op die plek licht is. We willen een signaal geven als beide voorwaarden gelden. Voor een digitale schakeling geef je de mogelijke uitkomsten van elke meting een label. Bij $A=1$ meldt de eerste sensor dat er een werkstuk ligt. Bij $B=1$ meldt de tweede sensor voldoende licht. Hoe de sensoren tot die besluiten komen, bijvoorbeeld door gemeten waarden met een drempel te vergelijken, valt buiten deze beschrijving. Je kunt met de twee bits verder rekenen zonder het lichtniveau zelf te kennen.

:::question Wat kun je uit een nul afleiden?
Het uitgangssignaal van dit systeem is 0. Weet je nu welke van de sensoren een 0 afgeeft? Schrijf alle invoerparen op die met dit uitgangssignaal verenigbaar zijn.
:::

De uitspraak “beide voorwaarden gelden” wordt doorgaans met AND aangeduid. Met twee invoeren heeft ze één geval dat een 1 oplevert en drie gevallen met uitvoer 0. Dat je niet weet welke sensor een 0 meldde, komt doordat de schakeling verschillende rijen uit de invoer op dezelfde uitgangswaarde afbeeldt. Dat is een bewuste keuze. Wie met het signaal een vervolgstap aanstuurt, hoeft soms alleen te weten of aan de gezamenlijke voorwaarde voldaan is.

## Vier regels in één tabel

Een **waarheidstabel** geeft voor alle combinaties van invoerwaarden de uitvoer. De volgorde $00$, $01$, $10$, $11$ is een handige opsomming van de twee bits. Je kunt de tabel gebruiken voor een redenering over twee uitspraken of als beschrijving van een fysieke poort met twee ingangen. De kolommen geven dan aan welke uitvoer je mag verwachten nadat de signalen tot rust zijn gekomen.

| $A$ | $B$ | $A\land B$ (AND) | $A\lor B$ (OR) | $A\oplus B$ (XOR) | $\lnot A$ (NOT) |
|---|---|---|---|---|---|
| 0 | 0 | 0 | 0 | 0 | 1 |
| 0 | 1 | 0 | 1 | 1 | 1 |
| 1 | 0 | 0 | 1 | 1 | 0 |
| 1 | 1 | 1 | 1 | 0 | 0 |

OR is inclusief: minstens één ingang is 1, dus twee enen zijn ook voldoende. XOR heeft voor twee ingangen de regel “precies één”. Je kunt ook zeggen dat de twee waarden moeten verschillen. NOT heeft één ingang. De kolom voor $\lnot A$ staat tweemaal op dezelfde waarde bij elke stand van $A$ doordat $B$ geen deel van die bewerking is.

:::example Van bedieningswens naar tabel
Een paneel vergelijkt twee afzonderlijke meldingen. Een lampje moet aangaan wanneer de bronnen elkaar tegenspreken. De meldingen $A$ en $B$ zijn bits en een ontstoken lampje wordt als 1 weergegeven. Schrijf eerst de overeenstemmende gevallen $00$ en $11$ op. Ze geven allebei 0. De overige gevallen $01$ en $10$ verschillen en krijgen dus een 1. XOR heeft precies deze uitvoerkolom.

Controleer de keuze door $A$ en $B$ om te wisselen. De gevallen $01$ en $10$ wisselen van plaats, terwijl de lampwaarde gelijk blijft. In dit ontwerp hebben de bronnen geen rangorde. Als het lampje specifiek een ontbrekende melding van $B$ bij een positieve melding van $A$ zou moeten aangeven, zou alleen rij $10$ de uitvoer 1 krijgen. Dan past $A\land\lnot B$.
:::

{{ exercises: 08-001, 08-002, 08-003 }}

## Een tabel opbouwen zonder rijen te missen

Bij drie onafhankelijke invoerbits kun je eerst $A=0$ vastzetten en $B$ en $C$ alle vier paren laten aannemen. Daarna zet je $A=1$ en herhaal je die vier paren. Een extra bit verdubbelt dus telkens het aantal rijen. Voor $n$ invoerbits zijn er $2^n$ rijen. Die telling omvat ook combinaties waarin een apparaat volgens de ontwerper zelden terechtkomt. Als een sensorpaar door een fysieke beperking bepaalde combinaties nooit aanneemt, bespreek je apart wat het ontwerp moet doen wanneer er door een storing tóch zo’n combinatie binnenkomt.

:::example Een groot aantal gevallen
Een lespaneel krijgt vier onafhankelijke binaire bedieningssignalen. Voor een controle wil je één rij per invoercombinatie. Elk van de vier onafhankelijke signalen kan 0 of 1 zijn, dus je vermenigvuldigt vier factoren twee. De berekening $2^4=16$ levert 16 rijen op. Bij een vijfde ingang krijg je 32 rijen: 16 met die ingang op 0 en 16 met die ingang op 1. Daarmee controleer je dat je beide helften van de uitgebreide tabel hebt meegenomen.

Voor vier ingangen kun je die rijen met de hand opschrijven. Voor zestien ingangen groeit de lijst al naar 65.536 rijen. Dan loont het om terugkerende blokken apart te beschrijven en de verwachtingen te laten berekenen. De keuze tussen een tabel en een korte formule hangt dus mede af van de omvang van het probleem en van wat je ermee wilt controleren.
:::

## De uitgang op twee manieren beschrijven

Je kunt een regel rechtstreeks uit woorden afleiden en vervolgens controleren met een tabel. Je kunt ook beginnen bij de gewenste 1-rijen. Dan schrijf je voor iedere rij een voorwaarde die alleen op die ene combinatie waar is. Voor rij $01$ is dat $\lnot A\land B$. Als rij $10$ ook een 1 moet geven, verbind je de twee rijvoorwaarden met OR. Deze aanpak werkt ook wanneer niemand de naam van de resulterende logische bewerking kent.

:::example Een lichtsignaal combineren
Een proefopstelling heeft invoerbits $A$, $B$ en $C$. De uitgang moet 1 zijn bij $A=1$ én minstens één van de twee andere signalen op 1. Splits de berekening in $X=B\lor C$ en $Y=A\land X$. Bij invoer $101$ krijg je $X=1$ en daaropvolgend $Y=1$. Bij $011$ is $X$ ook 1, maar dwingt $A=0$ de uitgang naar 0.

Nu kun je het aantal actieve rijen zonder een volledige tabel bepalen. Bij $A=0$ is er geen actieve rij. Bij $A=1$ geven drie van de vier paren een 1. In een tabel van acht rijen verwacht je daarom drie enen in de uitgangskolom. Loopt je telling anders, bereken dan eerst de tussenkolom opnieuw. Zo achterhaal je welke stap afwijkt.
:::

{{ exercises: 08-004, 08-005, 08-006 }}
