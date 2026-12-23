## Van moederkern naar dochterkern

Een instabiele kern kan spontaan veranderen. De kern vóór de verandering heet de moederkern. Daarna blijft er een dochterkern over en komen er bijvoorbeeld deeltjes of fotonen vrij. Je herkent een vervalwijze aan wat er vrijkomt en aan de rekening voor lading en nucleonen. Een alfaverval zendt een helium-4-kern uit, met twee protonen en twee neutronen. Bij bètaminverval verandert in de kern een neutron in een proton en ontstaan een elektron en een elektron-antineutrino. Bij gammaverval gaat een aangeslagen kern over naar een toestand met lagere energie en komt een foton vrij. Het massagetal en het protonental blijven bij die overgang gelijk.

:::question Een element verandert
In twee simulaties registreer je straling. In de eerste wordt de dochterkern na één gebeurtenis één plaats verder in het periodiek systeem gevonden. In de tweede blijft het protonental gelijk en daalt de interne energie. Welke vervalwijzen passen bij de waarnemingen?
:::

:::example Een bètaminverval boekhouden
Koolstof-14 heeft zes protonen en acht neutronen. Na een bètaminverval zijn er zeven protonen en zeven neutronen. De dochterkern is dus stikstof-14. De som van de protonen en neutronen is vóór en na het verval 14. Tel voor de lading de nieuwe kern en het elektron samen. In eenheden $e$ krijg je $7-1=6$, precies de oorspronkelijke kernlading. Het elektron-antineutrino is elektrisch neutraal, maar het draagt wel energie en impuls. In dit voorbeeld vergelijken we kale kernen en de uitgezonden deeltjes. De elektronen die bij een neutraal atoom horen vragen nog een aparte boekhouding.
:::

{{ exercises: 25-022, 25-023 }}

## Een vaste kans per tijdsinterval

Stel dat iedere overgebleven kern in een tijdvak van vijf uur dezelfde kans heeft om te vervallen. Voor een halveringstijd van vijf uur is dat een kans van een half in ieder tijdvak, onafhankelijk van de voorgeschiedenis van de nog aanwezige kern. Van 800 kernen verwacht je na vijf uur gemiddeld 400 overlevenden, na tien uur 200 en na vijftien uur 100. De absolute afname wordt kleiner omdat iedere volgende stap op een kleinere groep begint. De verhouding tussen opeenvolgende verwachte aantallen is steeds dezelfde.

Voor een constant vervaltempo per kern kun je die regel doortrekken naar tijdvakken die geen gehele veelvouden van vijf uur zijn. Met halveringstijd $T_{1/2}$ en beginaantal $N_0$ geldt voor het verwachte aantal moederkernen:

$$
N(t)=N_0\,2^{-t/T_{1/2}}.
$$

De exponent is dimensieloos. Als $t$ in minuten staat, geef je $T_{1/2}$ ook in minuten. Een evenwaardige schrijfwijze is $N(t)=N_0\exp(-\lambda t)$, met $\lambda=\ln(2)/T_{1/2}$. De vervalconstante heeft dus de dimensie inverse tijd. Een grotere $\lambda$ betekent sneller verval en een kortere halveringstijd. De wet beschrijft het aantal nog aanwezige moederkernen. Een correctie is nodig als je een waarneembare grootheid gebruikt waarin ook vervallende dochters meetellen.

:::example Een niet-geheel aantal halveringen
Neem $N_0=1\,200$ en $T_{1/2}=4{,}0\ \text{h}=14\,400\ \text{s}$. Na $6{,}0\ \text{h}=21\,600\ \text{s}$ is $t/T_{1/2}=1{,}5$. De resterende fractie is $2^{-1{,}5}\approx0{,}354$. Verwacht na zes uur dus ongeveer $4{,}2\times10^2$ moederkernen. Het getal ligt tussen $600$ en $300$, zoals het bij een tijd tussen één en twee halveringstijden moet. Een enkele uitvoering met deze aantallen geeft gehele uitkomsten die rond de modelwaarde schommelen.
:::

{{ exercises: 25-024, 25-025, 25-026 }}

## Activiteit en tellingen

De activiteit $\mathcal A$ is het verwachte aantal vervallen kernen per seconde op een bepaald tijdstip. In een systeem met één vervalconstante is $\mathcal A(t)=\lambda N(t)$. Eén becquerel staat voor één verval per seconde. Een signaal van een detector kan hier een andere waarde hebben, bijvoorbeeld doordat slechts een constante fractie $f$ van het verval tot een registratie leidt. Er kunnen ook registraties zijn die van de onderzochte kernen losstaan. In een eenvoudig gesimuleerd model met achtergrondtempo $b$ geldt:

$$
R(t)=f\,\mathcal A(t)+b.
$$

In deze uitdrukking heeft $R$ de eenheid registraties per seconde. Na aftrek van de achtergrond kan het nettotempo evenredig zijn met de activiteit. Als een tijdvenster kort is ten opzichte van de halveringstijd, benadert het gemiddelde tempo in het venster het tempo op het midden van het venster. Een tempo dat halverwege een lang venster wordt gemeten versus een gemiddelde over dat venster zijn twee verschillende grootheden. Als alle vensters dezelfde lengte hebben en één exponentieel verband geldt, blijft de verhouding tussen de venstergemiddelden wel exponentieel.

:::example Een waarde voor het tempo voorspellen
Neem een fictieve populatie van $4\,000$ moederkernen en $T_{1/2}=20\ \text{s}$. Dan is $\lambda\approx0{,}03466\ \text{s}^{-1}$ en $\mathcal A\approx139\ \text{Bq}$. Als de gesimuleerde detector ongeveer $0{,}20$ registratie per verval geeft, draagt de populatie ongeveer $28$ registraties per seconde bij. Bij een achtergrond van $3$ per seconde voorspelt het model rond $31$ registraties per seconde. De uitkomst ligt onder de activiteit in becquerel, wat bij deze detectiefractie en achtergrond logisch is. Een kleine afwijking van de voorspelling kan ontstaan door de willekeur in de tellingen.
:::

{{ exercises: 25-027 }}

## Een model aan een grafiek toetsen

Een zuivere exponentiële daling blijft doorgaan en heeft geen vaste daling per minuut. Als de tellingen bij lange tijden rond een positief niveau blijven hangen, is een constante achtergrond een mogelijke verklaring. Ook twee nucliden met verschillende halveringstijden kunnen samen een kromme opleveren die van één exponentiële functie afwijkt. Een afwijking is dus een reden om gerichter te meten. Je kunt apart een achtergrondreeks simuleren of een groter bereik aan tijden bekijken en toetsen of de nettotellingen over gelijke intervallen met ongeveer dezelfde factor afnemen.

In een ideale grafiek van $\ln(N/N_0)$ tegen de tijd geeft het exponentiële model een rechte lijn met helling $-\lambda$. Gebruik je ruw detectorgegevens, dan moet je eerst aan de achtergrond en de eenheid denken. Als een toevalsfluctuatie een nettotelling nul of negatief maakt, kun je daar geen logaritme van nemen. Een directe vergelijking tussen gemeten ruwe tellingen en voorspellingen met achtergrond is ook dan mogelijk.
