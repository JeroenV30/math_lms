## Opdracht voor een tafel met oefenmachines

Een docent organiseert de demonstratie van een Turingmachine op een tafel. Elke leerling geeft een beginband, een stand voor de kop en een deterministische tabel op. Op tafel is plaats voor maximaal drie vakjes. Elk vakje is blank of gemarkeerd. Er mogen hoogstens twee actieve toestanden in de tabel staan. Stop is een aparte eindtoestand. Als de kop naar buiten zou bewegen, eindigt de uitvoering op die stap met een randmelding. Een succesvolle stop en een randmelding zijn voor de bediening twee verschillende uitkomsten. De vraag voor alle geldige tabelletjes en startbanden is of er op deze tafel een einde komt.

Ontwerp een manier van beoordelen die de docent aan leerlingen kan uitleggen. Zorg dat je naast de toestand ook de stand van de kop en alle drie tekens op de band kunt terugvinden. Er mag hoogstens één regel bestaan voor een combinatie van toestand en teken. Beschouw een ontbrekende regel als een ongeldige invoer, behalve bij Stop. Daardoor hoef je tijdens een demonstratie nooit te raden wat een stap betekent. Voor een klas met beperkt beschikbare tijd wil de docent bovendien weten hoeveel modelstappen de langste proef volgens jouw protocol kan duren.

## Drie beoordelingswijzen vergelijken

De eerste mogelijkheid is een korte proef tot een uniform stappenbudget. Zij geeft elke leerling evenveel tijd en laat een vroege stop of randmelding betrouwbaar zien. Bij het verlopen van het budget zonder eindgebeurtenis blijft het antwoord open. Omdat gebruikers het verschil tussen uitlopen en tijdsoverschrijding kunnen verwarren, verdient een melding als *geen einde gezien in 12 stappen* de voorkeur boven een rood kruis zonder toelichting. Bij een lange taak kan een docent met zo’n melding een grotere proef op dezelfde invoer starten.

De tweede mogelijkheid is een logboek van complete configuraties. Je houdt van iedere actieve stap het nummer, de toestand, de koppositie en de drie tekens bij. Bij een eindtoestand of randmelding besluit je dat de uitvoering eindigt. Bij een exacte herhaling van een actieve configuratie kun je concluderen dat de uitvoering doorgaat. Een stijgende stappenteller speelt bij de vergelijking geen rol, want die teller bestuurt geen enkele overgang. Het nadeel in een klassikale proef is de tijd voor het vergelijken. Een duidelijk formaat is handig als een andere leerling moet controleren of de configuratie echt gelijk is.

De derde mogelijkheid is om het hoogste aantal configuraties vooraf uit te rekenen en alleen een stappenteller te gebruiken. Wie na voldoende modelstappen nog altijd een actieve configuratie aantreft, weet dat er eerder een herhaling moet zijn geweest. Deze methode bewaart minder gegevens. Een logboek kan daarentegen meteen een bewijs bijvoegen als de eerste herhaling al in stap twee valt. Beide mogelijkheden veronderstellen dat alle gegevens die de volgende stap kunnen bepalen in een configuratie zijn verwerkt. Een extra geheugenveld dat de docent later toevoegt verandert dus de berekening.

| Aanpak | Volledige uitspraak binnen het tafelmodel | Te bewaren gegevens | Bruikbaar bewijs voor de leerling |
| --- | --- | --- | --- |
| Proef met korte tijdslimiet | Alleen bij waargenomen einde | Teller en eindmelding | Een waargenomen stop of randmelding |
| Configuraties vergelijken | Ja, ook bij vroege herhaling | Alle bezochte configuraties | Twee gelijke configuraties of de eindstap |
| Afleiden uit de bovengrens | Ja, na een voldoende groot budget | Teller en eindmelding | Telling van mogelijke configuraties |

{{ exercises: 12-029 }}

## De telgrens en een eerste test

:::example Hoeveel tijd reserveer je?
Met drie vakjes en twee tekens krijg je $2^3=8$ bandinhouden. Vermenigvuldig met drie kopposities en twee actieve toestanden, zodat je hoogstens 48 actieve configuraties krijgt. Als de start meetelt en na 48 overgangen nog steeds een actieve configuratie zichtbaar is, zijn er 49 genoteerde configuraties. Ten minste twee daarvan zijn dan gelijk. Bij één stap per seconde is 48 s een bovengrens voor de uitvoertijd per proef, exclusief voorbereiding. Vergelijk je de configuraties bij iedere stap, dan kun je soms al veel eerder stoppen met beoordelen.
:::

Test het tweede ontwerp met drie situaties. In een tabel die direct naar Stop gaat, moet één overgang genoeg zijn. In een andere tabel geeft Blanco aan dat de kop naar links gaat, terwijl de kop op het eerste vak staat. Dan verschijnt op stap één de afgesproken randmelding. In een derde tabel beweegt toestand Links de kop naar vak 1 en kiest toestand Terug, terwijl Terug alles ongewijzigd laat, weer naar vak 0 beweegt en toestand Links kiest. Laat de machine in Links starten in vak 0 en zorg dat beide actieve regels voor beide symbolen gedefinieerd zijn. Na stap twee komt de startconfiguratie terug. De drie proeven gebruiken hetzelfde verslagformaat, maar dragen drie aparte verklaringen.

Leg vast wat je telt als er slechts twee vakjes zijn. Je kunt alsnog met drie vakjes testen en één daarvan reserveren, of een afzonderlijke bovengrens van twee vakjes berekenen. Deze modelkeuze heeft gevolgen voor de randmelding. Het derde vak op stilzwijgende wijze bij een lopende demonstratie leggen verplaatst de grens. Daardoor is de vergelijking met vorige proeven minder betrouwbaar en kan de einduitkomst veranderen. Vraag bij de start dus of de leerling twee of drie vakjes gebruikt.

{{ exercises: 12-030, 12-031 }}

## Uitbreiden naar een band die kan doorgaan

:::challenge Een nieuw contract
De docent wil steeds een nieuw blank vakje kunnen toevoegen wanneer de kop verder naar rechts gaat. Houd de twee symbolen en twee actieve toestanden. Geef bij twee denkbeeldige demonstraties aan wat je rapport meldt. De eerste machine schrijft één teken en stopt daarna bij het bereiken van de volgende lege cel. De tweede gaat vanuit een lege startband in iedere stap één plaats naar rechts en schrijft niets. Leg voor elk geval vast welk bewijs je kunt aanwijzen. Bedenk vervolgens een eerlijke meldtekst voor een derde inzending die na het stappenbudget nog loopt, waarbij je geen aparte afleiding over de regels hebt.
:::

Controleer je verslag op de volgende redenering. De eerste machine heeft een waargenomen einde als de proef voldoende stappen krijgt om de stopovergang te zien. Bij de tweede machine kun je uit de regels bewijzen dat de kop steeds een blank vak vindt en verdergaat. De positie herhaalt zich nooit. De complete configuraties leveren in dit geval dus geen eindige getuige voor herhaling. Voor de derde inzending meldt de docent een gemeten aantal stappen en dat daarin geen einde is vastgesteld. Met die formulering kunnen leerlingen de uitkomst naast de exacte starttoestand en tabel leggen en later een individuele afleiding toevoegen.

De begrensde tafel hield het lesdoel praktisch. Een controleur kon zelf elk antwoord nalopen wanneer de machine niet meer dan drie cellen in gebruik had. Bij aanpassen van de opstelling verandert de garantie die de docent kan geven. Een geslaagde demonstratie vermeldt daarom het contract, de proef en waar nodig het afzonderlijke bewijs. Zo kunnen een docent en een leerling even precies bepalen wat de uitkomst zegt, ook als zij in de praktijk andere voorkeuren hebben voor wachttijd en logboek.

{{ exercises: 12-032, 12-033 }}
