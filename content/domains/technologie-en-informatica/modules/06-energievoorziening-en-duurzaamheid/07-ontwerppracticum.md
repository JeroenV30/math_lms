Een afgelegen bedrijventerrein maakt een leveringsplan voor vier opeenvolgende tijdvakken van twee uur. Op het terrein staan windturbines en zonnepanelen. Een magazijn kan een deel van zijn elektriciteitsvraag binnen die avond verschuiven. Het terrein kan ook stroom invoeren via een verbinding met de buurregio. Je beoordeelt drie ontwerpen en test de keuze bij een lagere windproductie.

## Maak de eisen toetsbaar

De harde eis is dat in alle blokken alle afgesproken vraag kan worden geleverd. In elk blok gelden vaste gemiddelde vermogens. Er is geen uitvoer mogelijk, zodat een niet-benut overschot moet worden afgeregeld. We verwaarlozen netverliezen binnen het terrein. De vraagcijfers en technische eigenschappen hieronder zijn fictief. De oefening loopt van 12.00 tot 20.00 uur. De batterij is om 12.00 uur leeg en aan het einde is er geen minimumvoorraad vereist. Buiten deze acht uur maakt het ontwerp geen aanspraak op een bepaalde leveringszekerheid.

| Tijdvak | Vraag | Zon | Wind |
|---|---:|---:|---:|
| 12–14 uur | 4 MW | 1 MW | 3 MW |
| 14–16 uur | 6 MW | 9 MW | 2 MW |
| 16–18 uur | 8 MW | 3 MW | 2 MW |
| 18–20 uur | 6 MW | 0 MW | 4 MW |

De varianten delen dezelfde wind- en zonproductie. Variant A gebruikt lokale opslag zonder invoer en zonder vraagverschuiving. Variant B heeft dezelfde opslag, mag maximaal 2 MW invoeren en kan een magazijnproces van 2 MW gedurende twee uur verplaatsen van 16–18 uur naar 14–16 uur. Neem aan dat beide uren volledig verschuiven zonder verandering in het energiegebruik. Variant C gebruikt geen opslag en verschuift geen vraag. C mag via een grotere verbinding tot 3 MW invoeren. Voor iedere verbinding neem je aan dat de buurregio tot de overeengekomen limiet continu kan leveren.

De batterij bij A en B mag maximaal 4 MW laden, maximaal 3 MW ontladen en maximaal 8 MWh interne energie bevatten. Als vereenvoudiging geldt een laadrendement van 100 % en een ontlaadrendement van 75 %, zonder stilstandsverliezen. De energie die het terrein tijdens ontladen terugkrijgt, bedraagt daardoor driekwart van de onttrokken interne voorraad. De voorkeuren van de opdrachtgever zijn weinig ingevoerde energie en weinig afregeling. Voor een financieel besluit zullen ook de prijs van een netaansluiting, de kosten van opslag en de afspraken met het magazijn nodig zijn.

## Reken het basisgeval door

Teken vier blokken en bereken in elk blok de som van zon en wind. In het eerste blok staan 4 MW toevoer en 4 MW vraag tegenover elkaar. Daarna is de productie 11 MW en de oorspronkelijke vraag 6 MW, zodat 5 MW overschot ontstaat. De laatste twee blokken hebben een oorspronkelijke vraag van 8 MW en 6 MW bij een opwekking van 5 MW en 4 MW. Voor die blokken moet dus een ontwerp respectievelijk 3 MW en 2 MW aanvullen.

:::example Variant A met uitsluitend lokale opslag
Van het middagoverschot van 5 MW kan de batterij maximaal 4 MW opnemen. Laden gedurende twee uur brengt haar op 8 MWh interne voorraad. De afregeling is $1\ \text{MW}\cdot 2\ \text{h}=2\ \text{MWh}$. Het eerste avondtekort van 3 MW duurt twee uur. De batterij kan precies 3 MW leveren en geeft 6 MWh af. Daarvoor put zij $6/0{,}75=8$ MWh uit haar voorraad. Na 18.00 uur blijft daardoor het tekort van 2 MW ongedekt, samen 4 MWh. De variant voldoet alleen aan de eis als er een extra oplossing voor dat laatste tijdvak komt.
:::

Bij C moet je het maximum over de twee tekorten controleren. Er is 3 MW nodig in het derde blok en 2 MW in het vierde; beide passen binnen de aansluitingslimiet van 3 MW. De invoer bedraagt $3\cdot 2+2\cdot 2=10$ MWh. Omdat C op de eigen aansluiting geen overschot uitvoert en er geen opslag of extra vraag is, moet de middagproductie met 5 MW omlaag. Over twee uur is dat 10 MWh afregeling.

## Verschuif het magazijnproces

Werk nu zelf een tijdschema voor B uit. Zet voor elk tijdvak de gewijzigde vraag naast de opwekking, noteer het vermogen waarmee je de batterij laadt of ontlaadt, en eindig met de interne voorraad. Gebruik de batterij vanaf het eerste avondblok waar dat mogelijk is. Rond bij het controleren van de energiebalans pas op het eind af.

:::example Variant B met opslag en flexibele vraag
Het magazijn verhoogt de vraag tussen 14.00 en 16.00 uur van 6 naar 8 MW. De vraag van 16.00 tot 18.00 uur daalt van 8 naar 6 MW. In het laadblok resteert 3 MW overschot, dus 6 MWh interne voorraad en geen afregeling. In het derde blok levert de batterij 1 MW gedurende twee uur. Dat is 2 MWh aan het net, waarna nog $6-2/0{,}75$ MWh intern beschikbaar is.

Aan het begin van het vierde blok kun je eenvoudiger aan de netzijde rekenen. De volle laadactie vertegenwoordigde $6\cdot 0{,}75=4{,}5$ MWh bruikbare uitvoer, waarvan 2 MWh al is gebruikt. De overige 2,5 MWh ondersteunt gedurende het hele laatste blok gemiddeld 1,25 MW. Het vraaggat was 2 MW. De invoer hoeft daarom 0,75 MW te zijn, samen 1,5 MWh. Het laadvermogen van 3 MW, de hoogste ontlading van 1,25 MW en het hoogste invoervermogen van 0,75 MW passen alle binnen hun grenzen.
:::

B en C dekken de gevraagde levering in de basisberekening. B gebruikt 1,5 MWh invoer en regelt geen productie af. C gebruikt 10 MWh invoer en regelt 10 MWh af. Voor de twee gegeven voorkeuren scoort B in dit scenario gunstiger. De financiële rangorde kan anders uitvallen. Bij B moet je bijvoorbeeld weten hoe vaak de verschuiving in het magazijn kan worden gemaakt en hoe vaak die ingreep werkelijk nodig is. Bij C kunnen aansluitingskosten van de zwaardere verbinding hoog zijn, terwijl de inrichting van het magazijn eenvoudiger blijft.

{{ exercises: 06-032 }}

## Beproef je keuze en leg haar vast

Een gunstig basisscenario is één proef. Herhaal de berekening voor een verstoring die een relevante grens raakt. Je kunt bijvoorbeeld uitgaan van een storing aan de verbinding, een onverwacht lege batterij vóór de piek, of een verwachte windproductie die minder betrouwbaar blijkt in één tijdvak. Werk met één wijziging tegelijk voordat je er twee combineert. Zo wordt duidelijk welke ontwerpkeuze op welke aanname steunt.

:::challenge Lagere windproductie
In het laatste tijdvak van 18.00 tot 20.00 uur valt de windproductie terug van 4 MW naar 2 MW. De overige basisaannames blijven van kracht. Schrijf uit hoe groot het laatste tekort is vóór de inzet van opslag en invoer. Toets vervolgens B en C aan hun invoergrenzen. Behoud voor B de eerdere batterijplanning waarin 2 MWh al in het derde blok is geleverd. Bereken welke minimale hogere invoerlimiet B nu nodig heeft, of ontwerp bij de bestaande limiet een aanvullende vraagverschuiving die je in alle betrokken blokken doorrekent.
:::

Voor je de uitwerking vergelijkt, controleer je eigen voorkeur. Registreer voor elk ontwerp de hoogste benodigde invoer, het energietekort dat na alle beschikbare maatregelen overblijft en de maatregel waarmee je dat tekort zou oplossen. Als je een verbruiksblok verplaatst, moet de oorspronkelijke taak volledig worden uitgevoerd in het nieuwe tijdvak. Controleer ook of die verplaatsing gevolgen heeft voor het laden van de batterij. Meer vraag tijdens het laadblok kan direct nuttig zijn en tegelijkertijd minder voorraad voor later overlaten.

:::example Uitwerking van de stresstest
De vraag in het laatste blok blijft 6 MW en de opwekking daalt naar 2 MW. Het gat is nu 4 MW. B kan na het derde blok nog 2,5 MWh afgeven, ofwel gelijkmatig 1,25 MW in het laatste tijdvak. Met de bestaande invoerlimiet van 2 MW resteert 0,75 MW tekort, samen 1,5 MWh. Voor deze batterijplanning moet de invoerlimiet ten minste $4-1{,}25=2{,}75$ MW zijn, mits de buur dit vermogen ook kan leveren. C heeft in dit blok geen opslag en houdt bij 3 MW invoer 1 MW tekort, samen 2 MWh. Beide varianten hebben voor de gewijzigde windaanname een aanvullende maatregel nodig.
:::

Controleer je uitkomst voor 18–20 uur. De eerdere planning blijft gelijk. Bij B kan de batterij nog 2,5 MWh aan het net leveren. Bij A is ze leeg en C heeft geen batterij. Voorspel bij welk windvermogen B de vraag voor het eerst volledig dekt als je vanaf 2 MW in stappen van 0,25 MW omhooggaat. Zoek daarna die grens voor C. Hoe verklaar je het verschil?

{{ widget: supply-gap demand=6 wind=4 hours=2 store=0;2.5;0 limits=0;2;3 }}

{{ exercises: 06-033, 06-034 }}
