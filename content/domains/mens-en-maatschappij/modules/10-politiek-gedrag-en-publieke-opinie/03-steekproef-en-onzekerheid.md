De publicatie van een peiling verleidt tot één vraag: hoeveel mensen deden mee? Stel dat je een enquête ziet onder tienduizend vrijwilligers en een tweede onder duizend willekeurig getrokken personen. Vraag bij beide peilingen hoe deelnemers terechtkwamen in de groep waarover wordt gerapporteerd. De manier waarop mensen een kans op deelname kregen, bepaalt mede voor wie de schattingen gelden.

:::question Wie ontbreekt er?
Een lokale krant trekt vooral lezers uit de binnenstad. Op haar site beantwoorden duizenden lezers een vraag over een nieuw fietspad naar de buitenwijken. Welke inwoners worden waarschijnlijk minder goed bereikt? Onder welke omstandigheid zou hun afwezigheid het steunpercentage vertekenen?
:::

## Van doelgroep naar antwoorden

De populatie is de groep waarover je een uitspraak wil doen. Om mensen daaruit te selecteren gebruikt een onderzoeker een steekproefkader, bijvoorbeeld een adressenbestand. Als adressen van een nieuw gebouw ontbreken, kunnen bewoners daarvan niet via die lijst worden getrokken. Dat is een dekkingsprobleem. Onder wel geselecteerde inwoners kan iemand onbereikbaar zijn, weigeren of een vraag overslaan. Dat is non-respons. In een peiling met een open link hebben deelnemers zichzelf aangemeld; selectie kan dan samenhangen met uitgesproken interesse in het onderwerp.

De manieren waarop mensen worden benaderd en de manier waarop ze kunnen antwoorden, zijn aparte ontwerpkeuzes. Pew Research Center documenteert bij zijn Amerikaanse referentie-enquête uit 2024 een selectie op basis van adressen, uitnodiging per post en meerdere manieren om de vragenlijst in te vullen. Een webformulier kan dus deel zijn van een kanssteekproef. Omgekeerd kan een telefonische enquête een onvolledig belbestand gebruiken. Voor de beoordeling moet je weten waar het contact vandaan komt, welke kansen men had op selectie, hoeveel mensen antwoordden en of ontbrekende groepen relevante kenmerken delen.

![Van inwoners naar een geschat percentage](/images/mens-en-maatschappij/m10-peiling.svg "Elke overgang van doelpopulatie naar publicatie kan de schatting beïnvloeden.")

{{ exercises: 10-010, 10-011 }}

## Wegen maakt een aanname zichtbaar

:::example Gelijke wijken wegen
Een fictieve gemeente heeft twee wijken met evenveel volwassen inwoners. Van de 80 respondenten uit wijk West steunen er 48 een plan. In Oost antwoorden 20 mensen, van wie 8 het plan steunen. Zonder weging tel je 56 voorstanders onder 100 respondenten, dus 56%. In West is de gemeten steun $48/80=60\%$ en in Oost $8/20=40\%$.

De wijken zijn even groot. Als het gemeten aandeel per wijk bruikbaar is voor de inwoners van die wijk, kun je de twee percentages elk voor de helft laten meetellen. De gewogen uitkomst komt op $(60+40)/2=50\%$. Daarmee corrigeer je de verdeling tussen wijken. Stel dat in Oost vooral voorstanders antwoordden. Een groter gewicht voor hun antwoorden vergroot dan ook de invloed van die selectieve respons. Om de aanname over de samenstelling binnen de wijk te onderzoeken, kun je bijvoorbeeld met een nieuwe contactwijze een deel van de aanvankelijke uitvallers alsnog benaderen.
:::

Wegen kan er ook voor zorgen dat een kleine groep antwoorden veel invloed krijgt. In het voorbeeld bepaalt Oost evenveel van de gewogen uitkomst als West, hoewel er in Oost vier keer zo weinig mensen antwoordden. Een tweede steekproef zou binnen Oost flink anders kunnen uitvallen. Hoe groot de bijbehorende onzekerheid is, hangt mede af van de weging en de wijze waarop de steekproef is getrokken. Onderzoekers publiceren daarom liever een beschrijving van hun ontwerp dan alleen een totaalaantal respondenten.

{{ exercises: 10-012, 10-013 }}

## Wat een foutmarge samenvat

Ook als iedereen in een eenvoudige aselecte steekproef eerlijk en volledig antwoordt, tref je bij een nieuwe trekking doorgaans andere mensen. De schatting varieert daardoor. In een grote populatie kun je bij een enkel percentage in zo'n steekproef een 95%-marge benaderen. Schrijf het gemeten aandeel als $p$ tussen 0 en 1 en het aantal respondenten als $n$. De marge in procentpunten wordt dan bij benadering:

$$
1{,}96 \sqrt{\frac{p(1-p)}{n}}\cdot 100
$$

Bij een fictieve aselecte steekproef met volledige respons en een gelijk verdeelde uitkomst is $p=0{,}50$. Voor $n=400$ is $p(1-p)=0{,}25$. Je deelt door 400 en trekt de wortel. Dat geeft $0{,}025$. Vermenigvuldiging met 1,96 geeft $0{,}049$, dus 4,9 procentpunt. Bij herhaalde steekproeven onder dezelfde ideale aannames zou ruwweg 95% van de op die manier geconstrueerde intervallen de populatiewaarde omvatten. Dat is een uitspraak over de methode die intervallen produceert. De marge dekt veranderingen in de tijd, een sturende vraag en selectieve uitval niet af.

Als je onder dezelfde aannames vier keer zo veel mensen onderzoekt bij een vergelijkbaar gemeten aandeel, halveert de marge door de wortel. Bij een open internetpeiling kun je uit $n$ alleen geen klassieke toevalsmarge afleiden. Je kent immers het mechanisme dat mensen in het onderzoek bracht onvoldoende. Andere maten van onzekerheid kunnen zinvol zijn als onderzoekers hun model en de aannames erachter bekendmaken.

{{ exercises: 10-014, 10-015 }}

## Van voorsprong naar onzekerheid over een verschil

Bij twee percentages uit één peiling moet je voor de onzekerheid van hun verschil naar beide schattingen kijken. In een vraag waarbij iedereen maar één partij mag kiezen, bepaalt een extra keuze voor A mede hoeveel er voor B overblijft. Voor verschillende peilingen heb je weer informatie nodig over eventuele gedeelde respondenten, de trekking en de gewichten. Een krantenkop die een verandering van één procentpunt uitlegt als een werkelijke politieke verschuiving, maakt een stap waarvoor je meer moet weten dan de twee puntschattingen.

Een correcte voorstelling van onzekerheid benoemt daarnaast of het cijfer een peiling van huidige verwachtingen is of het resultaat van een model dat toekomstige stemmen inschat. In beide gevallen formuleer je vooraf op welke populatie het cijfer betrekking heeft. Dat bepaalt welke gegevens je als controle kunt gebruiken. Een telling op verkiezingsdag kan een voorspelling van de geldige stemmen rechtstreeks toetsen. Voor een peiling over de opvattingen van alle volwassenen op een eerdere datum is die uitslag een andere meting.
