## Wat moet er veranderen?

Bij een fiets met een dynamo neemt het licht doorgaans toe zodra er genoeg snelheid is. Binnen de dynamo beweegt een magnetisch veld ten opzichte van draadwikkelingen. De werking berust erop dat de **magnetische flux** door de windingen verandert. Flux geeft weer hoeveel van het magneetveld in de gekozen richting door een oppervlak gaat. In een uniform veld is de flux door een vlak van oppervlakte $A$ gelijk aan $\Phi=BA\cos\theta$. De hoek $\theta$ ligt tussen het veld en de loodlijn op het oppervlak. Richt je die loodlijn langs het veld, dan is de flux in de gekozen positieve richting maximaal. Ligt het veld in het vlak, dan is de flux nul.

:::question Het veld blijft even sterk
Je draait een spoel in een uniform magneetveld. De veldsterkte en de oppervlakte van de spoel blijven gelijk. Welke grootheid in de flux verandert? Wanneer zou de flux ondanks draaien gelijk blijven?
:::

De spoel moet ten opzichte van het veld zo draaien dat de hoek tussen het veld en haar loodlijn verandert. Draai je de spoel rond een as evenwijdig aan het veld, dan blijft die hoek onder de ideale aannames gelijk. Een tweede manier om flux te veranderen is een magneet dichter bij een stilstaande spoel te brengen. Het veld ter plaatse verandert. De ringproef gebruikt een derde methode. De stroom in een naburige wikkeling verandert het veld terwijl alle onderdelen stilstaan. Beweging is dus een mogelijke manier om fluxverandering te realiseren.

{{ exercise: 05-020 }}

## Hoeveel spanning ontstaat er?

De grootte van een gemiddelde inductiespanning over een tijdsinterval hangt af van de fluxverandering per winding en de tijd waarin die optreedt. Als alle $N$ windingen dezelfde fluxverandering ondervinden, kun je de gemiddelde inductiespanning in grootte berekenen met $|\overline{U}_\text{ind}|=N|\Delta\Phi|/\Delta t$. De eenheid van flux is weber. Weber per seconde komt overeen met volt. De verandering per seconde maakt het verschil tussen een langzaam draaiende en een snel draaiende generator met dezelfde geometrie. Voor een periodieke beweging kijk je over een deel van een cyclus als je een spanningspuls wilt karakteriseren. Over een hele cyclus kan de gemiddelde getekende spanning nul zijn, ook als de spanning op elk afzonderlijk deel aanzienlijk is.

Het tijdstip met de grootste flux hoeft dus geen grote spanning te geven. Bij een gelijkmatig draaiende spoel in een uniform veld bereikt de flux een maximum wanneer de loodlijn en het veld dezelfde kant op wijzen. Juist rond dat punt verandert de flux even heel langzaam. Een kwart omwenteling verder passeert de flux de waarde nul met de grootste veranderingssnelheid. De spanning volgt die veranderingssnelheid. In een echte generator kijk je bovendien naar het verschil tussen de open spanning en de spanning bij een gekozen belasting.

:::example Een puls in het rekenmodel
De flux per winding van een stilstaande spoel van 100 windingen neemt bij een nadering van een magneet toe met 0,006 Wb in 0,20 s. We zoeken de grootte van de gemiddelde spanning over dit tijdsinterval. Omdat elke winding volgens het model dezelfde verandering ondergaat, vermenigvuldig je 100 met 0,006 Wb en deel je door 0,20 s. De uitkomst is 3 V. Bij dezelfde verandering in de helft van de tijd krijg je 6 V. De grotere spanning past bij een snellere verandering. Voor het vermogen heb je daarnaast informatie nodig over de aangesloten last en de weerstand van de spoel.
:::

{{ exercises: 05-021, 05-022 }}

## De richting geeft een energiecontrole

De wet van Lenz legt vast welke richting een inductiestroom in een gesloten kring heeft. Het magneetveld van die stroom werkt de fluxverandering tegen. Als een magneet zo nadert dat de flux in de positieve richting toeneemt, draagt de geïnduceerde stroom een flux in negatieve richting bij. Trek je dezelfde magneet weg en neemt de flux in positieve richting af, dan draagt die stroom een flux in positieve richting bij. De respons wisselt dus van richting bij de overgang van naderen naar terugtrekken. In beide gevallen verzet de kracht zich tegen de verandering die de stroom veroorzaakt.

:::example De as moet iets aandrijven
Denk aan een modelgenerator die bij constante snelheid draait. Eerst is de elektrische kring open, daarna sluit je een ohmse last aan. In de open situatie kun je een spanning aantreffen, maar door de ononderbroken opening loopt er geen stroom naar de last. Na het aansluiten draagt de generator elektrisch vermogen over. De stroom levert een magnetische reactie op die de aandrijvende beweging tegenwerkt. Om bij gelijk toerental door te draaien moet de aandrijver extra mechanisch vermogen leveren. Dat is te controleren aan de vermogensbalans. Stel dat bij 10 W invoer 7 W aan de klemmen verschijnt. Dan mag er in dit stationaire model 3 W naar verliezen gaan. De last krijgt haar 7 W via de as en het elektromagnetische omzettingsproces.
:::

{{ exercises: 05-023, 05-024 }}

## De bruikbare uitgang

De uitgang van een generator is een combinatie van spanning, stroom en de vorm van het signaal. Een gelijkmatig draaiende lus in een uniform veld levert bij de ideale opstelling wisselspanning. De polariteit keert elke halve omwenteling om. Wil je daarmee een apparaat voeden dat één vaste polariteit verlangt, dan heb je een omzetting nodig. Een gelijkrichter maakt de stroomrichting aan de uitgang eenduidig. Een regeling of buffer kan vervolgens helpen om de voedingsspanning binnen het gewenste bereik te houden. Elk extra onderdeel kan eigen verliezen of grenzen toevoegen.

Bij een vermogensvraag moet duidelijk zijn waar je de systeembalans trekt. Voor alleen de generator is het nuttige vermogen wat de klemmen aan de externe belasting leveren. Als het doel licht op straat is, is ook een deel van dat elektrische vermogen onderweg naar de gewenste uitvoer. Bereken je één rendement voor meerdere omzettingen achter elkaar, dan vermenigvuldig je de afzonderlijke rendementen als breuken onder dezelfde bedrijfscondities. Een goede test van een ontwerp legt vast bij welke snelheid, belasting en omgevingstemperatuur de vermogens zijn bepaald.

{{ exercise: 05-025 }}
