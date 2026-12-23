## Een vraag over een programma en zijn invoer

De lengte van een rij stippen vertelt wanneer de verlengmachine stopt. Neem een programma dat bij een jukebox kan beginnen met een lijst van nul, drie of honderden muzieknummers. Bij een instelling die één afspeelronde voorschrijft, kan dat programma na zijn laatste nummer een eindmelding geven. Met een instelling voor herhalen kan het dezelfde lijst eindeloos afwerken. Een toezegging over stoppen moet daarom gelden voor de programmabeschrijving en de gekozen invoer samen. De invoer omvat hier ook de stand die bij de start wordt ingelezen.

:::question Een voorspelling invoeren
Een leerling krijgt een hypothetische keurder die voor elk programma en elke invoer voorspelt of de uitvoering eindigt. Stel dat een programma die voorspelling mag lezen voordat het zijn eigen gedrag kiest. Wat zou het programma kunnen doen om één van de voorspellingen te logenstraffen?
:::

Het **stopprobleem** vraagt om één beslisser die voor ieder geldig paar van een programmabeschrijving en invoer altijd eindigt met een correct antwoord. Het antwoord ja betekent dat de onderzochte uitvoering op enig moment stopt. Nee betekent dat die uitvoering eindeloos doorgaat. We houden het model deterministisch en nemen aan dat alle benodigde gegevens bij de start vastliggen. Een proces dat informatie aan een docent kan vragen, rekenen we pas mee als zijn relevante antwoordgedrag in het model is gespecificeerd. Zo is het voor elke geldige combinatie duidelijk welke vraag moet worden beantwoord.

{{ exercises: 12-017 }}

## Een resultaat binnen een proefvenster

Je kunt de beschrijving van een Turingmachine opschrijven als een eindige tekst. Een simulator kan die tekst lezen, de startband instellen en daarna de overgangen één voor één uitvoeren. Een universele Turingmachine doet in abstracte vorm zo’n simulatie voor andere Turingmachines. Zij heeft een vaste eigen regeltabel, terwijl de te simuleren tabel en invoer als gegevens aan haar worden gegeven. Dat maakt het begrijpelijk waarom een programma de beschrijving van een ander programma als gewone invoer kan lezen.

:::example Een proef waarin stoppen wordt gezien
Een simulator onderzoekt één machine met één beginband. Hij voert 40 modelstappen per seconde uit. Stel dat de onderzochte machine tijdens overgang 500 stopt. Een proef die na 12 seconden afbreekt heeft maximaal 480 overgangen kunnen zien en mist dus het stoppen. Onder dezelfde aannames ziet een proef van 13 seconden de stopovergang, want die heeft plaats voor 520 overgangen. De toezegging in het eerste verslag kan alleen gaan over de eerste 480 stappen. Een betrouwbaar ja in het tweede verslag volgt zodra de simulator de stoptoestand heeft bereikt.
:::

Als je alleen simuleert, kan het eigen programma van de simulator dus net zo lang blijven lopen als de onderzochte machine. Een eindige tijdslimiet laat de simulator op tijd terugkomen. Je betaalt daarvoor met een derde status, bijvoorbeeld *nog geen einde gezien*. Die status vertelt iets over uitgevoerde stappen. Als de specificatie vraagt of een programma binnen het opgegeven aantal stappen stopt, mag de simulator wel met ja of nee antwoorden. Die instantie bevat een maximum aantal stappen dat in het algemene stopprobleem ontbreekt.

{{ exercises: 12-018, 12-019 }}

## Het tegenprogramma in gedachten

Om het algemene probleem te onderzoeken, neem je voor de duur van het bewijs aan dat er een altijd stoppende en correcte beslisser bestaat. Die zou de tekst van elk programma samen met diens invoer aanvaarden. Nu maak je op papier een tegenprogramma. Dit neemt een geldige programmabeschrijving als invoer, geeft die tekst tweemaal aan de beslisser, in de rol van programma en in de rol van invoer, en wacht op zijn antwoord. Krijgt het ja, dan gaat het tegenprogramma zelf voor altijd door. Krijgt het nee, dan stopt het tegenprogramma.

:::example Het programma leest zijn eigen beschrijving
Bied het tegenprogramma nu zijn eigen beschrijving als invoer aan. De beslisser wordt daardoor gevraagd te voorspellen of juist deze uitvoering van het tegenprogramma stopt.

Bij antwoord ja voert het tegenprogramma de regel uit om voor altijd door te gaan. Het juiste antwoord zou dan nee zijn. Bij antwoord nee voert het tegenprogramma de regel uit om te stoppen. Het juiste antwoord zou dan ja zijn. In beide takken maakt de eigen regel van het tegenprogramma de voorspelling onjuist. De veronderstelde beslisser moet een van de twee antwoorden geven en kan zijn belofte daardoor niet waarmaken.
:::

Het tegenprogramma beschikt tijdens de afleiding over de hypothetische beslisser. Omdat die beslisser volgens de aanname zelf een uitvoerbaar programma is, valt ook het samengestelde tegenprogramma binnen de klasse van te onderzoeken programma’s. Dat is een essentiële stap. Een gewoon extern orakel dat je buiten de onderzochte klasse plaatst, voldoet niet aan de oorspronkelijke eis van een uitvoerbare beslisser. Ook een foutmelding voor die ene invoer zou in een implementatie mogelijk zijn en tegelijk de beloofde dekking schenden.

{{ exercises: 12-020, 12-021 }}

## De sterkte van het resultaat

Het bewijs hangt niet van een bepaalde tijdslimiet af. Als je duizend keer meer tijd per geval toestaat, staat het tegenprogramma nog steeds klaar om het antwoord om te keren. Het maakt ook geen verschil of een bepaalde uitvoeringswijze één of meer klokken gebruikt, zolang de procedure onder hetzelfde model als effectieve berekening kan worden nagebootst. Het negatieve resultaat gaat over alle procedures in de betrokken klasse. Dat heet **onbeslisbaarheid** van het algemene stopprobleem.

Bij een gegeven programmapaar kun je soms al voor uitvoering voldoende weten. Een lus die bij een niet-negatief aantal restantkaartjes begint en er per iteratie precies één verwerkt, bereikt nul. Een andere uitvoering kan aantoonbaar een periodieke herhaling bevatten. Zo’n argument hoeft geen antwoord voor willekeurige andere machines te leveren. Dit verschil is de reden dat je programma’s wel degelijk kunt testen en bewijzen, terwijl een universele ja-neekeurder zoals in dit gedachte-experiment onmogelijk blijft.

{{ exercises: 12-022 }}
