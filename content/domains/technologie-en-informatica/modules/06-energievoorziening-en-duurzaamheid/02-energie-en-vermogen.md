Een wijk heeft tegelijk te maken met het vermogen van de transformator, het energiegebruik op de jaarrekening en het piekverbruik op een koude ochtend. Elk getal helpt bij een andere beslissing. Voor een zwaardere aansluiting kijk je vooral naar wat er gelijktijdig aan staat. Voor een vergelijking van twee jaren kijk je naar de opgetelde metingen.

## Vermogen aflezen, energie optellen

:::question Een accu en een toestel
Een volle noodaccu kan aan de uitgang 4 kWh leveren. De uitgang is begrensd op 1 kW. Kan de accu een toestel van 2 kW gedurende één uur voeden? Welke van de twee specificaties bepaalt je antwoord?
:::

Het toestel vraagt 2 kWh voor dat uur. Dat is minder dan de genoemde energievoorraad. De uitgang kan op geen enkel moment meer dan 1 kW leveren. Het toestel vraagt dus dubbel zoveel vermogen als de aansluiting van de accu kan leveren. Bij een toestel van 0,5 kW zou dezelfde bruikbare voorraad in een eenvoudig model acht uur volstaan. Daarbij neem je aan dat de uitgegeven 4 kWh werkelijk bij die belasting beschikbaar is en dat er gedurende de levering geen extra verliezen of andere afnemers zijn.

Een watt is één joule per seconde. Voor een constant vermogen vermenigvuldig je het vermogen met de tijdsduur. Bij een meting met wisselende belasting kun je ook het gemiddelde vermogen over precies het onderzochte tijdvak gebruiken. Noteer de tijd in seconden als je watt en joule combineert. Noteer de tijd in uren als je kilowatt en kilowattuur combineert.

:::formula Energie bij constant of gemiddeld vermogen
$$
E=P\,\Delta t
$$

Bij $P$ in kW en $\Delta t$ in uur staat $E$ in kWh. Eén uur heeft 3.600 seconden, zodat $1\ \text{kWh} = 3{,}6\ \text{MJ}$.
:::

:::example Een compressor op de werkplaats
Een compressor vraagt tijdens bedrijf 1,8 kW en draait 40 minuten op dit vermogen. In de rest van het onderzochte uur gebruikt hij in dit model geen elektriciteit. Wat registreert de energiemeter? Zet eerst de looptijd om naar $2/3$ uur. Vermenigvuldigen geeft $1{,}8\ \text{kW} \cdot (2/3)\ \text{h}=1{,}2\ \text{kWh}$. Het gemiddelde vermogen over het hele uur is $1{,}2\ \text{kW}$, terwijl de aansluiting tijdens het draaien 1,8 kW moet kunnen leveren. De energie moet lager uitkomen dan 1,8 kWh, omdat het toestel minder dan een uur draait.
:::

{{ exercises: 06-001, 06-002 }}

## Verschillende tijdvakken vergelijken

Reken per tijdvak als het vermogen wisselt. In een vermogensgrafiek komt elk tijdvak met constant vermogen overeen met een rechthoek. De hoogte is het vermogen, de breedte de duur en de oppervlakte de energie. Vermogens van takken die tegelijk actief zijn tel je bij elkaar op. In opeenvolgende tijdvakken tel je juist de afzonderlijke hoeveelheden energie op. Als de tijdvakken ongelijk lang zijn, krijgt een lang tijdvak meer gewicht in het gemiddelde.

:::example Een bakkerij in de ochtend
Een bakkerij gebruikt een half uur 12 kW en vervolgens anderhalf uur 4 kW. Veronderstel dat deze vermogens constant zijn en dat er in het model geen afzonderlijke opstartpiek is. Het eerste tijdvak kost $12\ \text{kW}\cdot 0{,}5\ \text{h}=6\ \text{kWh}$. Het tweede vraagt $4\ \text{kW}\cdot 1{,}5\ \text{h}=6\ \text{kWh}$. De twee bijdragen samen zijn 12 kWh. Deel door de volledige 2 uur om een gemiddelde van 6 kW te krijgen. Dat getal ligt dichter bij 4 kW dan bij 12 kW, omdat de bakkerij langer op het lagere vermogen draait.
:::

De maximumwaarde die je uit zo'n profiel leest hangt af van de meetduur. Een meter die telkens kwartiergemiddelden geeft, kan binnen een kwartier een korte piek uitmiddelen. Vraag om metingen op een passende tijdschaal wanneer een aansluiting of machine door zo'n piek begrensd wordt. Voor de energiekosten over de hele maand telt die korte piek wel mee in het totaal, maar naar verhouding van zijn duur. Twee bedrijven met hetzelfde maandgebruik kunnen daardoor andere eisen stellen aan dezelfde soort aansluiting.

{{ exercises: 06-003, 06-004 }}

## Rendement en energiedichtheid

Als een centrale warmte uit brandstof omzet in elektriciteit, verlaat een deel van de energie de installatie bijvoorbeeld als restwarmte. Voor elektrisch rendement deel je de bruikbare elektrische energie door de toegevoerde energie. Kies daarbij een meetgrens en een periode. Meet je elektrische levering bij de generator of aan de aansluiting na aftrek van het eigen gebruik van de centrale? Voor een vergelijking hoort de keuze voor beide centrales gelijk te zijn.

Energiedichtheid helpt zodra je brandstoffen of opslagmiddelen moet vervoeren of bergen. In technische beschrijvingen zie je zowel energie per massa, bijvoorbeeld MJ/kg, als energie per volume, bijvoorbeeld MJ/l. Bij een brandstofvoorraad bereken je de opgeslagen chemische energie uit de massa maal het aantal MJ per kg. Hoeveel elektrische energie de voorraad uiteindelijk kan leveren volgt pas na toepassing van het omzettingsrendement. Heb je weinig ruimte, dan is energie per volume van het hele opslagsysteem van belang. Bij een voertuig kan het gewicht van tanks, behuizing en koeling eveneens meetellen.

:::example Hoeveel brandstof ligt er klaar?
Neem een fictieve brandstof met 40 MJ chemische energie per kg. Er is 9 kg beschikbaar. Een generator zet in het model 35 % van de aangevoerde chemische energie om in elektriciteit aan de uitgang. De voorraad bevat $9\ \text{kg}\cdot 40\ \text{MJ/kg}=360\ \text{MJ}$. Dat is 100 kWh aan brandstofenergie. Het model geeft een elektrische opbrengst van $0{,}35\cdot 100\ \text{kWh}=35\ \text{kWh}$. Bij 7 kW elektrisch vermogen is dat genoeg voor vijf uur, mits de machine dat vermogen continu kan leveren en het rendement gelijk blijft. De verhouding tussen 35 kWh uitvoer en 100 kWh invoer is opnieuw 35 %, wat de uitkomst controleert.
:::

{{ exercises: 06-005, 06-006 }}

## Nominaal vermogen en jaaropbrengst

Op het typeplaatje van een installatie kan een nominaal vermogen staan dat onder opgegeven omstandigheden haalbaar is. Bij windturbines en zonnepanelen varieert het werkelijke vermogen met de bron en de omstandigheden. Ook stilstand voor onderhoud beïnvloedt het jaartotaal. De capaciteitsfactor geeft aan welk deel van de theoretische jaaropbrengst op continu nominaal vermogen werkelijk werd geleverd. Hij is dus een verhouding van twee energiehoeveelheden. Een rekenkundige equivalente vollastduur verkrijg je door de geleverde energie te delen door het nominale vermogen.

:::example Dezelfde jaarsom, andere installatie
Neem een fictieve installatie van 5 MW die in een kalenderjaar van 365 dagen 8.760 MWh levert. De theoretische opbrengst bij onafgebroken 5 MW is $5\ \text{MW}\cdot 8\,760\ \text{h}=43\,800\ \text{MWh}$. De capaciteitsfactor is $8\,760/43\,800=0{,}20$, dus 20 %. De equivalente vollastduur is 1.752 uur. Dat vat de opbrengst samen, ook als de installatie in werkelijkheid veel langer op gedeeltelijk vermogen draaide. Om te beoordelen of het jaartotaal goed aansluit op de vraag, heb je een productieprofiel en een vraagprofiel nodig.
:::

{{ exercises: 06-007, 06-008 }}
