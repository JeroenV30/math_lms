## De snelheid van verandering

Een spoel en een magneet kunnen beide stil liggen terwijl de spoel een flinke flux heeft. Denk vervolgens aan dezelfde spoel en een magneet die dichterbij komt. Bij veel standen verandert daardoor de magnetische flux door de windingen. De spoel kan dan een spanning laten zien. In beide situaties is er een magneetveld. Het tweede geval geeft bovendien een verandering in wat het veld in totaal door het gekozen oppervlak bijdraagt.

:::question Een sterk veld en twee korte overgangen
Een vaste spoel staat eerst in een zwak veld. Het veld groeit, blijft even op zijn nieuwe waarde en neemt daarna weer af. In welke intervallen verwacht je spanning? Wat gebeurt er met het teken als het veld dezelfde kant op blijft wijzen maar kleiner wordt?
:::

Faradays inductiewet koppelt de georiënteerde gemiddelde elektromotorische kracht $\mathcal E_{\mathrm{gem}}$ aan de verandering van de fluxkoppeling. Een elektromotorische kracht wordt uitgedrukt in volt en geeft de energieoverdracht per eenheid lading bij een rondgang door de kring. Voor $N$ gelijk georiënteerde windingen met dezelfde flux per winding geldt:

$$
\mathcal E_{\mathrm{gem}}
=-N\frac{\Delta\Phi_B}{\Delta t}
$$

Voor de momentane waarde vervang je $\Delta\Phi_B/\Delta t$ door de afgeleide $\mathrm d\Phi_B/\mathrm dt$. Bij een rechte stijgende lijn op de fluxgrafiek is de momentane waarde gelijk aan de gemiddelde waarde in dat deel. In een gebogen grafiek hangt het antwoord af van het tijdvak. In een spoel met één winding geeft een fluxverandering van één weber in één seconde een gemiddelde elektromotorische kracht van één volt in grootte. Met meerdere windingen tel je de bijdragen in serie op.

:::example Van micro-weber naar millivolt
Een spoel met $N=150$ krijgt per winding in $30\ \mathrm{ms}$ een fluxverandering van $+12\ \mathrm{\mu Wb}$. De tijd is $0{,}030\ \mathrm s$ en de verandering per winding $+12\times10^{-6}\ \mathrm{Wb}$. De fluxkoppeling neemt toe met $1{,}8\times10^{-3}\ \mathrm{Wb}$. Delen door $0{,}030\ \mathrm s$ en het minteken toepassen geeft $-0{,}060\ \mathrm V=-60\ \mathrm{mV}$. $\mathrm{Wb/s}$ is volt. Bij een verandering van hetzelfde teken in tweemaal zoveel tijd zou de grootte $30\ \mathrm{mV}$ zijn. Het negatieve teken geeft de aandrijfrichting ten opzichte van de gekozen positieve omlopen.
:::

{{ exercises: 19-015, 19-016 }}

## De regel van Lenz geeft een richting

Kies de positieve normaal van de winding naar je toe. Met de rechterhandregel loopt de bijbehorende positieve omloop tegen de klok in gezien vanuit jouw positie. Een flux die naar je toe positief toeneemt, geeft een negatieve elektromotorische kracht langs die omloop. In een gesloten, overwegend weerstandskring is de opgewekte stroom dan met de klok mee gezien vanuit dezelfde positie. Zijn eigen veld door de spoel wijst van je af. Andersom drijft een afnemende positieve flux een stroom tegen de klok in aan. Deze stroom maakt een veld naar je toe en werkt daarmee de afname tegen.

Deze tekenredenering is de **regel van Lenz**. De opgewekte reactie werkt de fluxverandering tegen. Een dalend positief veld is daarbij even belangrijk als een stijgend positief veld. Bij de eerste vergelijking bepaal je de richting van de oorspronkelijke flux. Daarna volg je hoe die georiënteerde waarde verandert. Pas daarna kies je de richting van het veld dat de geïnduceerde stroom zou maken. Deze stappen helpen wanneer de oorspronkelijke flux negatief is. Een flux die van $-9$ naar $-3\ \mathrm{\mu Wb}$ gaat, neemt algebraïsch toe. De reactie werkt die toename tegen.

:::example Een naderende of verwijderende noordpool
Je kijkt naar de spoel vanaf de kant waar een noordpool nadert. Buiten de magneet wijst het veld bij de spoel van die noordpool af, voor jou dus van je af. Kies de normaal naar je toe. Tijdens de nadering wordt de flux door de spoel negatiever. Het teken van $\Delta\Phi_B$ is dan negatief en dat van $\mathcal E_{\mathrm{gem}}$ positief. In een gesloten weerstandskring loopt de opgewekte stroom vanuit jouw gezichtspunt tegen de klok in. Hij maakt een veld naar je toe. Bij verwijdering vanuit dezelfde stand keert de verandering om en daarmee ook de stroomrichting.
:::

{{ exercises: 19-017, 19-018 }}

## Wat verandert er aan energie en stroom?

Sluit je een stroomkring door een spoel, dan kan een inductiespanning een stroom op gang brengen. Bij een eenvoudige weerstand $R$ en verwaarloosbare effecten van zelfinductie is de stroom ongeveer $\mathcal E/R$. In een open kring kan bij veranderende flux een spanning over de onderbreking ontstaan terwijl er geen blijvende kringstroom loopt. Een hoogohmige meter kan in een geschikte meetgeometrie de spanning benaderen. Bij een veranderend magneetveld kan ook de lus van de meetsnoeren extra flux omvatten en zo bijdragen aan de gemeten spanning.

Bij een bewegende magneet tegenover een gesloten spoel kun je het teken van de reactie ook controleren met een energievraag. Tijdens nadering geeft een eenvoudige weerstandskring een magnetische reactie die het naderen bemoeilijkt. Bij terugtrekken moet het aandrijfmechanisme opnieuw arbeid leveren tegen de reactie in. Een deel van die mechanische arbeid eindigt als warmte in de weerstand. In circuits met zelfinductie kan energie tijdelijk in het veld worden opgeslagen. Een meting van opgenomen vermogen vereist dan ook informatie over het moment waarop stroom en spanning hun waarden bereiken.

:::example Van opgewekte spanning naar warmte
Een modelspoel levert tijdens een korte, gelijkmatige fluxverandering in grootte $0{,}12\ \mathrm V$. De totale weerstand van de gesloten kring bedraagt $6{,}0\ \Omega$ en de zelfinductie heeft in dit model een verwaarloosbaar effect. De stroomgrootte is $0{,}020\ \mathrm A$, oftewel $20\ \mathrm{mA}$. Het vermogen in de weerstand volgt uit $UI$ en wordt $0{,}0024\ \mathrm W=2{,}4\ \mathrm{mW}$. Ook $I^2R$ geeft deze waarde. Het veld draagt de koppeling, terwijl het energieaanbod afhangt van het mechanisme dat de verandering veroorzaakt.
:::

{{ exercises: 19-019, 19-020 }}

## Flux kan op meerdere manieren veranderen

In een vast opgestelde spoel kun je de flux veranderen door de grootte of richting van het veld te variëren. Een spoel in een statisch veld kan draaien, zoals in een simpel generatormodel. Er is ook een derde mogelijkheid. Wanneer een rechthoekige lus een gebied met veld langzaam verlaat, wordt de doorsnede van het deel in het veld kleiner. De totale flux verandert dan zelfs als het veld zelf op iedere plek constant blijft. Als de lus volledig binnen een homogeen veld blijft en haar stand en oppervlak gelijk blijven, blijft ook haar nettoflux constant tijdens de verplaatsing.

Bij een vaste kring in een veranderend veld is het elektrische veld langs de kring de directe aandrijving van de ladingen. Bij beweging van een geleider in een statisch veld speelt de magnetische kracht op ladingen die met de geleider meebewegen een rol. Bij een bewegend recht draadstuk kunnen zij zich bijvoorbeeld aan tegengestelde uiteinden ophopen, totdat de resulterende elektrische kracht de magnetische verplaatsing daar compenseert. Voor een gesloten, eventueel bewegende lus biedt de fluxwet één verband dat beide bijdragen omvat. Dit verklaart waarom de veldsterkte alleen nog geen inductiespanning voorspelt.

{{ exercise: 19-021 }}
