## Het begin van de toename

Op Isle Royale veranderde het aantal wolven sterk in de jaren rond de overplaatsing van dieren naar het eiland. In het veldrapport 2022–2023 beschrijven Hoy, Peterson en Vucetich zowel nieuwkomers uit die ingreep als voortplanting daarna. In een stijgende reeks jaartotalen kunnen die twee factoren tegelijk meespelen. Om te begrijpen hoe voortplanting alleen een versnelling kan veroorzaken, maak je eerst een vereenvoudiging. Je neemt aan dat het aantal nieuw aangekomen dieren verwaarloosbaar is en dat ieder aanwezig dier per tijdstap gemiddeld dezelfde bijdrage aan het saldo levert.

:::question Tien erbij of tien procent erbij
Twee fictieve kolonies starten elk met honderd broedparen. De eerste krijgt jaarlijks tien paren erbij. De tweede groeit jaarlijks met tien procent. In het eerste jaar komt hun eindstand overeen. Verwacht je dat de aanvulling in het derde jaar nog steeds dezelfde is?
:::

Tien paren per jaar is een gelijke toevoeging. Bij tien procent hangt de aanvulling af van de stand waarmee het jaar begint. Met eenmaal honderd paren komen er tien bij, met tweemaal honderd komen er twintig bij. Elk extra paar draagt gemiddeld bij aan de groei van een later jaar. Daardoor neemt het aantal paren per tijdstap steeds sterker toe, zolang de procentuele verandering hetzelfde blijft.

## Een factor voor elk interval

Noem de groeifactor per tijdstap $\lambda$. Als die factor gelijk blijft, geldt $N_{t+1}=\lambda N_t$. Na $t$ even lange stappen heb je de beginschatting $N_0$ in het model $t$ keer met dezelfde factor vermenigvuldigd.

$$
N_t=N_0\lambda^t
$$

:::example Van tachtig naar ongeveer 156 konijnen
Stel dat 80 konijnen (*Oryctolagus cuniculus*) in een afgesloten studiegebied gedurende drie opeenvolgende jaren telkens met factor $1{,}25$ toenemen. Na jaar één geeft het model $80\times 1{,}25=100$ dieren. Een jaar later zijn dat 125 dieren. Na drie jaar is de modelwaarde $125\times 1{,}25=156{,}25$. Dat is een verwachting van ongeveer 156 dieren. Het kwart dier laat zien dat je met een gemiddelde groeiregel rekent.
:::

Een factor kleiner dan één geeft een afnemende reeks. Bij een factor van $0{,}80$ blijft na elke stap vier vijfde van het vorige verwachte aantal over. Het absolute verlies wordt dan kleiner bij een afnemende populatie. Een model dat doorloopt tot ver onder één dier is voor de vraag naar het precieze moment van lokaal uitsterven weinig geschikt. Bij zulke lage aantallen kunnen individuele gebeurtenissen de uitkomst bepalen, zoals een enkel overlevend dier dat vertrekt voordat het zich voortplant.

{{ exercises: 19-015, 19-016 }}

## Een verdubbeling als meetlat

Met een vaste factor duurt het vanuit elk startpunt evenveel stappen om ongeveer te verdubbelen, zolang het model geldt. Bij een jaarlijkse groeifactor van $1{,}25$ is het product na drie stappen ongeveer $1{,}95$ en na vier ongeveer $2{,}44$. De eerstvolgende **jaartelling** die boven het dubbele uitkomt, is daardoor de vierde. Uit tellingen op jaareinden kun je niet rechtstreeks aflezen in welke maand de verdubbeling plaatsvond. Een model in continue tijd zou daarvoor een aanname over de ontwikkeling binnen elk jaar toevoegen.

Deze meetlat werkt ook andersom. Als modelmatige krimp elk jaar een vast deel behoudt, duurt een halvering vanuit verschillende startpunten ongeveer even lang. Met een aantal dat elk jaar met dezelfde vaste hoeveelheid daalt, hangt de tijd tot halvering juist af van de beginstand. Voor je een toename of afname extrapoleert, helpt het dus om de groeifactoren van afzonderlijke intervallen te berekenen. Als je daarin sterke systematische verandering ziet, ligt dezelfde factor herhaald toepassen minder voor de hand.

De tijdreeks kan schoksgewijs veranderen. Een soort die in het voorjaar broedt, kan in korte tijd veel jongen voortbrengen en daarna maanden vrijwel geen geboorten hebben. Een jaarlijkse factor vat dit seizoensverloop samen. Vergelijk je in het eerste jaar april met juni en in het tweede oktober met december, dan hebben de groeifactoren een verschillende biologische betekenis, ook als het allebei om intervallen van twee maanden gaat.

{{ exercises: 19-017, 19-018 }}

## Een bruikbaar model voor een begrensde periode

Voor exponentiële groei moet de netto bijdragende fractie ongeveer gelijk blijven. Dat kan bijvoorbeeld tijdelijk na herstel van leefgebied als er nog veel onbezette broedplekken zijn. Ook dan kan een periode met gunstig weer meespelen, of kunnen er ongemerkt individuen uit een naburig gebied binnenkomen. Hoe korter de reeks, hoe meer processen een overeenkomstige kromme kunnen opleveren. Zo geeft een constante aanvoer van nieuwkomers aanvankelijk ook een toenemende populatie, al verwacht je dan bij gelijke aanvoer een rechte lijn van toegevoegde aantallen.

Als een telling twee opeenvolgende factoren van $1{,}15$ oplevert, mag je $1{,}15$ gebruiken voor een kortetermijnscenario. Geef dan aan dat de volgende uitkomst van dezelfde omstandigheden afhangt. Langetermijngroei kan die omstandigheden zelf veranderen. Meer konijnen eten meer planten en kunnen daarmee een groter aandeel van het voedsel wegnemen voor het volgende jaar. Een andere omgeving, een nieuwe nestgelegenheid of een eenmalige storm kan de factor ook wijzigen zonder dat de populatiegroei die gebeurtenis veroorzaakte.

Een goede toets van het model gebruikt gegevens die je bij het vastleggen van de factor nog niet had, of kijkt of opeenvolgende factoren binnen de meetonzekerheid vergelijkbaar zijn. Twee begin- en eindtellingen passen altijd bij een factor voor dat ene interval, op voorwaarde dat je begint met een positief aantal. Pas met meer intervallen kun je nagaan of de factor een terugkerend patroon beschrijft.

{{ exercises: 19-019 }}
