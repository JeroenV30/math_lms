## Een gelijke aflezing, een veranderende vector

Een merkteken op een langzaam draaiende schijf passeert elke seconde een vaste lijn. Bij gelijkmatige draaiing is de afstand langs de cirkel in iedere tiende seconde gelijk. Teken op verschillende plaatsen een snelheidspijl. Iedere pijl ligt langs de raaklijn, omdat dat de richting is waarin het teken op dat moment beweegt. Pijlen op twee plaatsen langs de baan zijn even lang en hebben verschillende richtingen. Een vaste grootte van de snelheid sluit versnelling dus niet uit. De verandering speelt zich af in de richting van de vector.

:::question
Denk aan een draaischijf die in bovenaanzicht tegen de wijzers van de klok in draait. Een stip gaat door het punt helemaal rechts. Welke richting heeft haar snelheid daar? Als ze los zou komen en geen horizontale kracht meer ondervindt, waar is ze dan een fractie van een seconde later?
:::

![Op het rechterpunt van een cirkel wijst de snelheid omhoog langs de raaklijn en de versnelling naar links naar het middelpunt.](/images/natuurkunde-en-chemie/m05-cirkelvectoren.svg "Snelheidsvector en middelpuntzoekende versnellingsvector op één moment.")

Je kunt de vectorverandering zien zonder een formule voor de baan te gebruiken. Neem één punt kort vóór en één punt kort ná het meest rechtse punt. Plaats beide snelheidspijlen met de staart op dezelfde plek en wijs van de eerste pijlpunt naar de tweede. De verticale componenten zijn bij deze symmetrische keuze gelijk. De horizontale component verandert van rechts naar links. De verschilvector wijst dus naar links, naar het middelpunt vanuit het rechts gelegen punt op de baan. Voor een ander moment draai je de hele tekening mee. Uit de richtingen van de twee vectoren volgt waarheen de gemiddelde versnelling over dat kleine, symmetrische interval wijst.

## Van rondetijd naar baansnelheid

De omlooptijd $T$ is de tijd voor één volledige ronde. De omtrek van een cirkel met straal $r$ is $2\pi r$. Bij éénparige cirkelbeweging kun je de snelheidsgrootte $v$ berekenen door de omtrek door de omlooptijd te delen.

$$
v=\frac{2\pi r}{T}.
$$

Leg je in één seconde $f$ ronden af, dan is $f=1/T$. De eenheid hertz betekent hier ronden per seconde, waarbij een rondetelling dimensieloos is. De hoek neemt per ronde toe met $2\pi$ radiaal. De hoeksnelheid $\omega$ is dus $2\pi/T$ en $v=\omega r$. Punten op dezelfde stijve schijf hebben dezelfde hoeksnelheid, onafhankelijk van hun positie. Een punt verder van het middelpunt legt in diezelfde rondetijd een grotere booglengte af en heeft een grotere baansnelheid.

:::example Twaalf ronden timen
Een plaat draait in $9{,}60\ \mathrm{s}$ twaalf keer rond en het merkteken ligt $15{,}0\ \mathrm{cm}=0{,}150\ \mathrm{m}$ van de as. De omlooptijd is $T=9{,}60\ \mathrm{s}/12=0{,}800\ \mathrm{s}$. De omtrek is $2\pi\times0{,}150\ \mathrm{m}=0{,}94248\ldots\ \mathrm{m}$. De snelheid is $0{,}94248\ldots\ \mathrm{m}/(0{,}800\ \mathrm{s})=1{,}18\ \mathrm{m/s}$. Eén ronde in iets minder dan één seconde en een omtrek net onder één meter passen bij een snelheid net boven één meter per seconde. Door twaalf ronden te meten heeft eenzelfde absolute start- en stopfout op de totale tijd maar een twaalfde van het effect op $T$.
:::

{{ exercises: 05-010, 05-011, 05-012 }}

## Hoe scherp moet de baan buigen?

Een kleinere cirkel vraagt bij dezelfde snelheid een scherpere bocht. De versnellingsvector zegt hoe snel de richting van de snelheidsvector verandert. Vergelijk twee naburige stralen en de twee bijbehorende snelheidspijlen. De snelheidspijlen staan elk haaks op hun straal. Ze maken daardoor dezelfde onderlinge hoek als de stralen. De gelijkbenige driehoek van de twee snelheidspijlen heeft dezelfde vorm als de gelijkbenige driehoek van de twee stralen. Als $\Delta\vec{r}$ de verplaatsing tussen de meetpunten is en $\Delta\vec{v}$ de snelheidsverandering, geldt voor de lengten

$$
\frac{|\Delta\vec{v}|}{v}=\frac{|\Delta\vec{r}|}{r}.
$$

Deel beide kanten op passende wijze door het tijdsverschil. In de limiet van een heel klein tijdsverschil nadert $|\Delta\vec{r}|/\Delta t$ de snelheidsgrootte $v$ en nadert $|\Delta\vec{v}|/\Delta t$ de grootte van de versnelling. Daarmee volgt de middelpuntzoekende versnelling

$$
a_\mathrm{c}=\frac{v^2}{r}=\omega^2r=\frac{4\pi^2r}{T^2}.
$$

De positie wijst van het centrum naar het voorwerp. De radiale versnelling wijst omgekeerd. Voor een baan waarbij de snelheidsgrootte tegelijk toeneemt of afneemt, komt er een component langs de raaklijn bij. $v^2/r$ blijft de grootte van de radiale component als de baan cirkelvormig blijft. De volledige versnellingsvector kan dan schuin tussen de radiale en tangentiële richting wijzen.

:::example Dezelfde rondetijd vergelijken
Twee stippen op één stijve schijf beschrijven cirkels met stralen $0{,}100\ \mathrm{m}$ en $0{,}250\ \mathrm{m}$. Beide hebben $T=2{,}00\ \mathrm{s}$. Voor het binnenste punt is $a_\mathrm{c}=4\pi^2(0{,}100\ \mathrm{m})/(2{,}00\ \mathrm{s})^2=0{,}987\ \mathrm{m/s^2}$. Voor het buitenste punt volgt $a_\mathrm{c}=4\pi^2(0{,}250\ \mathrm{m})/(2{,}00\ \mathrm{s})^2=2{,}47\ \mathrm{m/s^2}$. Bij dezelfde omlooptijd groeit $a_\mathrm{c}$ mee met de straal, omdat het buitenste punt ook een grotere baansnelheid heeft. De formule $v^2/r$ geeft pas een afname met toenemende straal wanneer $v$ constant wordt gehouden.
:::

{{ exercises: 05-013, 05-014, 05-015 }}

## Kiezen wat je gelijk houdt

Bij veel vragen maakt het verschil of je één systeem op twee plaatsen bekijkt of twee verschillende systemen vergelijkt. Twee voorwerpen die op afzonderlijke banen rijden kunnen door hun aandrijving dezelfde snelheid houden. Op een stijve, gelijkmatig draaiende schijf delen alle punten juist één omlooptijd. Voordat je uit een formule een trend afleidt, spreek je uit welke grootheid gelijk blijft. Kun je twee proeven ontwerpen waarin je de straal verandert en afwisselend de omlooptijd of de baansnelheid gelijk houdt, dan zullen de voorspellingen over $a_\mathrm{c}$ tegengesteld zijn. Dat onderscheid is bruikbaar wanneer je verderop meet hoe een krachtensensor reageert op een snellere rotatie.
