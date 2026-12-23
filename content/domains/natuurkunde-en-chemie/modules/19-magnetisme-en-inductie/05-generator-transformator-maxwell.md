## Een generator heeft een wisselende flux

Denk aan een fiets die via een generator een lamp voedt. Bij dit gebruik levert de fietser mechanische energie. De generator brengt een elektrisch signaal voort doordat magneten en wikkelingen ten opzichte van elkaar bewegen. Voor de berekening kiezen we een vlakke spoel in een homogeen veld. Ze draait met constante hoeksnelheid om een as die loodrecht staat op het veld. De normaal op de spoel start parallel aan het veld. Bij een kwart omwenteling ligt het veld in het spoelvlak.

:::question Wanneer is de spanning het grootst?
Vergelijk de stand waarin het oppervlak recht op de veldrichting staat met de stand waarin het veld langs het oppervlak loopt. In welke stand verandert de flux het snelst bij een kleine verdere draaiing? Welke stand geeft volgens Faraday de grootste momentane spanning in grootte?
:::

Als de hoeksnelheid $\omega$ in radialen per seconde wordt uitgedrukt, heeft de flux per winding de vorm $\Phi_B(t)=BA\cos(\omega t)$. De fluxgrafiek heeft een horizontale raaklijn aan de top. Bij de nuldoorgang is ze juist steil. Differentieer de cosinus en gebruik Faradays minteken. Voor $N$ windingen en $\omega=2\pi f$ volgt:

$$
\mathcal E(t)=NBA\omega\sin(\omega t)
$$

In het eenvoudigste model heeft het elektrische signaal één periode per mechanische omwenteling. In werkelijke machines hangt die verhouding af van het aantal poolparen. De wisselspanning kan bovendien een andere vorm krijgen dan deze sinus wanneer het veld afwijkt van een homogene verdeling of wanneer de windingen anders verdeeld zijn. Meet je aan de belaste aansluiting, dan spelen ook interne weerstand en inductie mee.

:::example Schat de piek van een ideale generator
Een spoel met $80$ windingen van elk $10\ \mathrm{cm^2}$ draait in een veld van $0{,}10\ \mathrm T$ met $5{,}0$ omwentelingen per seconde. Het oppervlak is $1{,}0\times10^{-3}\ \mathrm{m^2}$ en de hoeksnelheid ongeveer $31{,}4\ \mathrm{rad/s}$. De maximale fluxkoppeling is $0{,}0080\ \mathrm{Wb}$. Vermenigvuldigen met de hoeksnelheid geeft ongeveer $0{,}25\ \mathrm V$ piekspanning. De radiaal is dimensieloos en $\mathrm{Wb/s}=\mathrm V$. Bij eenzelfde veld en dubbel zoveel omwentelingen per seconde zou de ideale piekspanning verdubbelen en de periode halveren.
:::

{{ exercise: 19-022 }}

## Een transformator deelt een flux

In een eenvoudige transformator voedt een bron de primaire spoel. Een veranderende inductie in de kern koppelt die spoel aan een secundaire spoel. De ideale aanname luidt dat beide wikkelingen op ieder moment dezelfde flux per winding zien. Hun geïnduceerde spanningen zijn dan elk evenredig met het eigen aantal windingen. Voor spanningsgroottes in dezelfde maat, bijvoorbeeld beide effectieve spanningen bij een sinusvormig signaal, geldt:

$$
\frac{U_{\mathrm s}}{U_{\mathrm p}}
=\frac{N_{\mathrm s}}{N_{\mathrm p}}
$$

Dezelfde fluxverandering per winding levert meer spanning aan de zijde met meer windingen. Een ideale transformator onder belasting behoudt het vermogen. Voor een zuiver weerstandseffect aan de belastingzijde staat de stroom in fase met de spanning. Dan geldt in termen van effectieve waarden $U_{\mathrm p}I_{\mathrm p}=U_{\mathrm s}I_{\mathrm s}$. Uit de twee verhoudingen volgt $I_{\mathrm s}/I_{\mathrm p}=N_{\mathrm p}/N_{\mathrm s}$. Bij twee keer zo veel spanning hoort daardoor de helft van de stroom. De transformator verandert tevens de effectieve verhouding tussen spanning en stroom die het primaire circuit van de aangesloten belasting ziet.

:::example Een ideaal model met lage spanningen
De primaire windingen tellen er $240$, de secundaire $80$. De primaire effectieve spanning is $12\ \mathrm V$. De secundaire effectieve spanning wordt $12\ \mathrm V/3=4{,}0\ \mathrm V$. Een secundaire weerstandsbelasting trekt $0{,}30\ \mathrm A$. Zij ontvangt dan $1{,}2\ \mathrm W$ en de ideale primaire kant trekt $1{,}2\ \mathrm W/(12\ \mathrm V)=0{,}10\ \mathrm A$. De spanning is met een factor drie gedaald en de stroom aan de belastingszijde is een factor drie groter. Werkelijke vermogens zijn afhankelijk van verliezen en van de eigenschappen van de belasting.
:::

Gelijkstroom die eenmaal constant is geworden, kan een constant kernveld onderhouden. Na de overgang is de fluxverandering nul en valt de inductiespanning aan de secundaire zijde weg. Voor voortdurende werking is een voortdurende verandering nodig, zoals wisselspanning die in normale bedrijfstoestand een wisselende flux geeft. Een echt apparaat heeft koperverliezen en veranderingen in de magnetisering van de kern kunnen energie kosten. Flux die de ene wikkeling wel koppelt en de andere slechts gedeeltelijk, maakt ook dat de ideale verhouding de meting minder goed benadert.

{{ exercises: 19-023, 19-024, 19-025 }}

## Vier veldwetten in één overzicht

De beschrijvingen van een draadveld en van inductie zijn onderdelen van een bredere theorie. In moderne vorm geven de vergelijkingen van Maxwell vier verbanden. De twee wetten over flux tellen bijdragen door een gesloten oppervlak op. De twee wetten over omloop tellen een tangentiële veldcomponent langs een gesloten pad op. Een oppervlak en een pad stellen zo verschillende vragen over hetzelfde veld.

| Wet | Welke grootheid wordt opgeteld? | Wat bepaalt de uitkomst? |
| --- | --- | --- |
| Gauss voor elektriciteit | Elektrische flux door een gesloten oppervlak | De netto ingesloten elektrische lading |
| Gauss voor magnetisme | Magnetische flux door een gesloten oppervlak | De nettoflux is nul |
| Faraday | Omloop van het elektrische veld langs een vaste rand | De tegengestelde tijdsverandering van de magnetische flux door de rand |
| Ampère-Maxwell | Omloop van het magnetische veld langs een rand in vacuüm | De elektrische stroom en de verandering van elektrische flux door de rand |

Gauss voor magnetisme zegt dat wat een gesloten oppervlak aan magnetische flux binnenkomt, er ook weer uitgaat. Voor de kring van Faraday kies je een vaste rand. Bij een bewegende geleider neem je in de elektromotorische kracht ook de bijdrage door beweging mee. De wet van Ampère voor stationaire stromen is voldoende om het ideale veld rond een lange rechte draad te bepalen. Maxwell bracht daarnaast het effect van veranderende elektrische flux in rekening.

Een laadproces van een ideale condensator helpt om die aanvulling te begrijpen. Trek in gedachten een gesloten pad rond een toevoerleiding. Een denkbeeldig oppervlak met dat pad als rand kan de toevoerleiding doorsnijden. Bij een tweede oppervlak met dezelfde rand kun je de vorm zo kiezen dat het tussen de platen doorloopt. Het eerste oppervlak wordt door een geleidingsstroom doorsneden. Tussen ideale platen is geen geleidingsstroom, maar verandert het elektrische veld zolang de lading op de platen toeneemt. De elektrische fluxterm maakt dat beide oppervlakken dezelfde magnetische omloop opleveren. Zodra de lading constant is en de stroom verdwenen is, draagt die veranderlijke term niets meer bij.

{{ exercise: 19-026 }}

## Wat de koppeling voor licht betekent

Faradays wet beschrijft hoe een verandering in een magnetisch veld samenhangt met een elektrisch veld dat kan omlopen. De aanvulling van Maxwell legt omgekeerd een verband tussen verandering van een elektrisch veld en de omloop van een magnetisch veld. In lege ruimte zonder stromen en ladingen hebben die wetten golfoplossingen. De voortplantingssnelheid volgt uit de elektrische en magnetische constanten van het vacuüm. De overeenkomst met de gemeten snelheid van licht wees op een gemeenschappelijke beschrijving van licht, elektriciteit en magnetisme.

In een ideale vlakke elektromagnetische golf staan de elektrische en magnetische velden loodrecht op elkaar én op de voortplantingsrichting. Die geometrie lijkt op de dwarse relaties die je bij de magnetische kracht zag. De magnetische kracht beschrijft de invloed van velden op bewegende ladingen. De vergelijkingen van Maxwell beschrijven hoe de velden zelf ruimtelijk en in de tijd samenhangen. Samen vormen ze een theorie waarmee je zowel een voorspelling over een spoel als over een golf in een gebied zonder spoel kunt formuleren.
