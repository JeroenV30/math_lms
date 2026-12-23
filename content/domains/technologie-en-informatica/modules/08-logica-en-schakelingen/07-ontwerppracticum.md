## Opdracht voor een demonstratiepaneel

Een demonstratiepaneel in een techniekruimte telt de aantallen actieve testpunten van twee groepen bij elkaar op. Een tweede onderdeel levert per groep al een getal van 0 tot en met 3, als een binair woord van twee bits. Jouw blok krijgt die vier bits binnen. Het moet de som van 0 tot en met 6 tonen als drie binaire bits op drie gelabelde lampen. De beheerder wil de lampen op een afgesproken klokflank bijwerken en daarna de stand kunnen aflezen terwijl de volgende invoer al klaargezet wordt.

Leg eerst de aansluitingen vast. Schrijf $A_1A_0$ voor het eerste getal, met $A_0$ als eenhedenbit. Noem het tweede getal $B_1B_0$. Het paneel toont $S_2S_1S_0$, met van links naar rechts de gewichten vier, twee en één. In dit practicum is de invoer vóór het schrijfgebeuren lang genoeg stabiel om de logische som te laten uitrekenen. De opgeslagen stand vóór de eerste schrijfflank heeft hier geen betekenis. De eerste gemaakte meting vervangt die stand. De eisen zouden anders worden als de beheerder direct bij het inschakelen al een geldige nulwaarde zou verwachten.

:::question De benodigde uitgangen
Neem beide invoerwoorden op hun maximale waarde. Hoeveel resultaatbits heb je nodig? Bedenk daarnaast een geval waarvoor de hoogste resultaatlamp aan is terwijl de laagste lamp uit is. Schrijf op waarom die test helpt om de bedrading van het scherm te beoordelen.
:::

In het maximale geval moet de uitkomst zes te zien zijn, dus $110_2$. Een paneel met alleen twee lampen kan de waarde vier uit de uitkomst niet weergeven. Het bitpatroon $100_2$ is geschikt om na te gaan of het lampje met gewicht vier werkelijk aan de hoogste resultaatdraad zit. Bijvoorbeeld 1 en 3 of 2 en 2 leveren dat patroon. Als de installateur de draad van gewicht één met die van gewicht vier verwisselt, verschijnt bij die test een duidelijk andere waarde.

## Twee ontwerpen vergelijken

In een eerste ontwerp schrijf je voor alle zestien invoercombinaties de uitgangen op. Met één waarheidstabel en drie uitgangskolommen heb je een complete functionele specificatie. Je kunt voor iedere lamp de rijen waarin zij brandt omzetten in poortuitdrukkingen met AND, OR en NOT. In de eerste uitwerking maak je voor elke rij waarin de hoogste lamp brandt een apart product van vier voorwaarden. Sommige termen zijn samen te voegen. Die aanpak kan nuttig zijn als de uitgangsfunctie grillig is of als je later een kleine tabel in programmeerbare logica gaat gebruiken.

In een tweede ontwerp vertaal je de schrijfwijze van kolomsgewijs optellen direct naar twee blokken. In kolom nul verwerk je $A_0$ en $B_0$ met een halve opteller. De uitvoer is $S_0$ met daarnaast overdracht $C_1$. In kolom één geef je $A_1$, $B_1$ en $C_1$ aan een volledige opteller. De uitgaande overdracht uit die kolom wordt $S_2$ en het sombit wordt $S_1$. Verbind alle drie resultaatdraden met een eigen D-flipflop. Elke flipflop gebruikt dezelfde stijgende klokflank en stuurt een lamp.

:::example Een ontwerpbesluit verantwoorden
De eis over geldige uitkomsten omvat zestien invoerparen. Voor beide varianten geldt dezelfde tabel met verwachte uitkomsten. In beide ontwerpen liggen drie flipflops tussen het rekenblok en het scherm. Voor een lespaneel willen de makers dat leerlingen de overdracht tussen de kolommen afzonderlijk kunnen meten. De versie met twee optelblokken maakt die draad direct herkenbaar. Ze biedt ook een manier om een extra kolom toe te voegen. De overdracht krijgt dan de rol van ingang op een extra volledige opteller.

Een rechtstreekse schakeling uit de tabel kan eveneens een compacte uitdrukking leveren. De grootte en vertraging daarvan staan pas vast nadat je de uitdrukkingen hebt vereenvoudigd en in hetzelfde type onderdelen hebt uitgewerkt. Kies voor dit paneel de twee optelblokken op grond van de meetbare tussenstap en de duidelijke koppeling aan de plaatswaarde. Als het belangrijkste criterium snelheid wordt, meet of bereken dan eerst het langste pad voor beide varianten. De voorkeur voor een herkenbaar schema geeft daarvoor op zichzelf geen uitsluitsel.
:::

## Een testplan maken

Bereken voor iedere invoer de verwachte som op een manier die onafhankelijk is van het schema. Zet beide binaire woorden om naar gewone aantallen en tel ze op. Zet daarna pas het resultaat om naar een patroon voor de drie lampen. Voor $A=11_2$ en $B=01_2$ is je rekenantwoord vier, dus verwacht je $100_2$. Volg nu de schakeling zelf. Kolom nul krijgt $1+1$ en levert $S_0=0$ met $C_1=1$. Kolom één krijgt $1+0+1$ en levert $S_1=0$ met $S_2=1$. Zo kun je nagaan dat de eerste overdracht een volgende overdracht veroorzaakt.

Begin een meting met de rijen die verschillende functies afzonderlijk aanspreken. Bij $00_2$ en $00_2$ moet de opgeslagen uitvoer na de flank nul zijn. Bij $10_2$ en $01_2$ is geen overdracht nodig en verwacht je $011_2$. Met $11_2$ en $01_2$ test je de keten door beide kolommen. Eindig de functionele proef met alle invoerparen. Het omkeren van de rollen van A en B verandert de som niet. Toch laat je de gespiegelde paren toe in je testlijst, want een aansluitfout kan slechts één van de twee ingangen raken.

Voeg een test toe die het bewaren afzonderlijk aanspreekt. Leg bij de eerste stijgende flank bijvoorbeeld $010_2$ vast. Kies daarna ingangen met een nieuwe stabiele som van $101_2$. Laat de klok daarbij eerst hoog en daarna laag worden zonder een nieuwe stijgende flank. Het lampenpatroon hoort in die periode $010_2$ te blijven. Pas op de volgende stijgende flank mag het patroon na de vertraging van het register $101_2$ worden. Verandert het eerder, meet dan of je de lampen op het rekenblok hebt aangesloten of op de uitgangen van de flipflops. Met twee verschillende patronen is die fout onmiddellijk zichtbaar.

{{ exercises: 08-028, 08-029, 08-030 }}

## Een blijvende grensmelding toevoegen

:::challenge De hoogste waarde onthouden
De beheerder wil een extra lampje dat onthoudt of sinds de start van een testsessie ooit een som van 4 of hoger is vastgelegd. De sessie start met een extra opgeslagen bit $Q=0$. Op iedere stijgende flank moet de grensmelding worden bijgewerkt met de nieuwe som. Ze blijft daarna aan tot een volgende sessie. Bepaal welk signaal uit de opteller je naast $Q$ voor dit doel nodig hebt. Teken een extra poort en flipflop. Leg uit waar je de poort aansluit als de grensmelding op precies dezelfde flank als het scherm moet worden bijgewerkt.

Toets het ontwerp met achtereenvolgens de sommen 3, 5 en 2. Schrijf vooraf de gewenste stand van de extra lamp na iedere flank. Bedenk een aanvullende proef waarmee je een ontwerp ontdekt dat de drie geregistreerde schermbits gebruikt en daardoor een klokstap achterloopt.
:::

:::example Een modeluitwerking
De hoogst mogelijke som is zes. In de uitkomsten vier, vijf en zes is $S_2=1$. In de uitkomsten nul tot en met drie is dit bit 0. Het combinatorische signaal $S_2$ bevat dus precies het grensantwoord dat voor deze taak nodig is. Sluit een OR aan op $S_2$ vóór het schermregister en de bewaarde waarde $Q$. Voer het resultaat naar de gegevensingang van een extra D-flipflop. Op de gedeelde stijgende flank geldt dan $Q_{\text{nieuw}}=Q\lor S_2$.

De sommen 3, 5 en 2 geven achtereenvolgens grenssignalen 0, 1 en 0. Vanuit de startwaarde 0 volgt dus 0, 1, 1 voor de extra lamp. De grensmelding van een verkeerd aangesloten versie gebruikt vlak vóór de flank nog de oude schermwaarde. Stel daarvoor eerst op een voorafgaande flank een som onder de grens vast. Zet dan een som boven de grens klaar en geef precies één nieuwe stijgende flank. Die flank moet zowel de bovengrenslamp van het scherm als de blijvende melding inschakelen. Als de blijvende melding uit blijft tot een volgende flank, is de verkeerde versie ontdekt.
:::

De grenslamp vat een reeks proeven samen tot één bit. Na de sessie weet de beheerder of de grens ooit bereikt werd. Het lampje laat geen tijdstip, aantal overschrijdingen of maximale waarde zien. Voor een demonstratie kan deze korte samenvatting genoeg zijn. Als een onderhoudsmedewerker later een afwijking moet achterhalen, ontstaat een nieuwe eis met gevolgen voor de te bewaren informatie en de bediening van het paneel.

{{ exercises: 08-031, 08-032, 08-033 }}
