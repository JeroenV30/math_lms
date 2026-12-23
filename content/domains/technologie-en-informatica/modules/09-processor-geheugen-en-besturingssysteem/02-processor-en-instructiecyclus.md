## Opdrachten in een adresserend geheugen

Voor een opgeslagen programma stelt de processor een vraag die je precies moet kunnen beantwoorden: welke instructie moet als volgende worden gelezen? Een **programmateller** is een register dat in ons model het adres van die volgende instructie bevat. Een register is een kleine opslagplaats in de processor. Neem een vereenvoudigde computer met genummerde geheugenplaatsen die elk precies één woord van vaste lengte bevatten. Een geheugenwoord draagt een patroon bits. Hoe de processor een woord interpreteert, hangt af van de instructie en de bewerking waarvoor het woord wordt gelezen.

:::question Eén patroon, twee betekenissen
Een geheugenwoord bevat bitpatroon 00000110. Stel dat die zes als getal geldig is en dat 00000110 ook een geldige instructiecode is. Wat zou de machine moeten weten om te bepalen welke betekenis op dit moment van toepassing is?
:::

Wanneer de processor een woord op het volgende instructieadres leest, verwacht hij een instructie. Leest hij het als operand van een optelling, dan behandelt hij het volgens de rekenregels van die bewerking. Dezelfde opslagtechniek kan beide soorten woorden bewaren. De **Von Neumann-architectuur** modelleert deze opzet met instructies en gegevens in één adresseerbaar geheugen. De processor wisselt waarden en instructies met dat geheugen uit en heeft verbindingen voor invoer en uitvoer. In hedendaagse systemen kan een gemeenschappelijke adresruimte samengaan met afzonderlijke caches voor instructies en gegevens. Het schema maakt de logische organisatie zichtbaar, terwijl een fysieke implementatie meer paden kan hebben.

![Schema van de processor, het gemeenschappelijke geheugen en de invoer en uitvoer.](/images/technologie-en-informatica/m09-architectuur.svg "Vereenvoudigd model van een opgeslagen programma. Een register wijst de volgende instructie aan, terwijl tussenresultaten en de actieve instructie plaats hebben in de processor.")

{{ exercises: 09-002 }}

## Ophalen, decoderen en uitvoeren

De **instructiecyclus** begint in dit model met het ophalen van het instructiewoord op het adres van de programmateller. De processor kan het woord tijdelijk in een instructieregister vasthouden. Bij het decoderen onderscheidt de besturingseenheid de code voor de bewerking van de velden die bijvoorbeeld een register of een adres aangeven. De uitvoerstap brengt de onderdelen in actie. Een rekenkundige en logische eenheid, de ALU, kan rekenen en vergelijken. Bij een leesinstructie komt gegevensverkeer op gang en bij een schrijfinstructie wordt een waarde op haar bestemming afgeleverd. Afhankelijk van de instructie wordt het resultaat teruggeschreven naar een register of geheugen.

Na het ophalen vormt de programmateller in dit model alvast het adres van het volgende woord. Bij een instructie die naar een ander adres springt, vervangt de processor die volgende positie zodra de sprong is beslist. Zo kan een programma herhalen of een keuze maken op basis van gegevens. De processor leest de bewerking bij elke cyclus uit het geheugen. Voor een herhaling hoeven die instructies slechts op hun plaats te blijven staan. De rondgang stopt pas door bijvoorbeeld een stopinstructie in een lesmachine of doordat de uitvoering op een andere manier onderbroken wordt.

:::example Een korte geheugenspoor
Neem een machine met één rekenregister R. Adres 0 bevat LOAD 20, adres 1 ADD 21, adres 2 STORE 22 en adres 3 STOP. Iedere instructie past in één woord en de programmateller begint op 0. De waarden op adressen 20 en 21 zijn respectievelijk 13 en 5.

Bij adres 0 decodeert de processor LOAD 20 als het verzoek geheugenwoord 20 te lezen en de inhoud in R te plaatsen. Op adres 1 betekent ADD 21 dat de inhoud van adres 21 bij R wordt opgeteld. Dit levert 18 op in R. Op adres 2 verplaatst STORE 22 de inhoud van R naar geheugenwoord 22. Het ophalen van STOP op adres 3 beëindigt de uitvoering. Controleer je onderscheid tussen de twee soorten adressen door de programmateller na te lopen. Die wees nooit naar 20 of 21. Die plaatsen waren brongegevens. Adres 22 kreeg de som pas nadat STORE was uitgevoerd.
:::

{{ exercises: 09-003, 09-004, 09-005 }}

## Hoeveel tijd kost een programma?

De klok geeft een ritme aan de veranderingen in de processor. De **klokfrequentie** $f$ geeft het aantal klokcycli per seconde. Een klokpuls maakt in ons eenvoudige model een stap van het apparaat mogelijk. De tijd voor een hele instructie hangt af van het aantal cycli dat daarvoor nodig is. Met $N$ uitgevoerde instructies en gemiddeld $c$ cycli per instructie bereken je de tijd met $t = N c / f$. Hier betekent GHz miljard cycli per seconde. De uitkomst wordt een tijd omdat je een aantal cycli deelt door cycli per seconde. In een echte processor kunnen handelingen overlappen en kunnen meerdere instructies per cyclus worden afgerond. Het gemiddelde $c$ moet uit de betrokken uitvoering komen.

:::example Een snellere klok kan verliezen
Twee kernen voeren voor een eenvoudige simulatie elk 3 miljoen instructies uit. Kern A heeft 2 GHz en gebruikt gemiddeld 2 cycli per instructie. Kern B heeft 3 GHz en gebruikt gemiddeld 4 cycli per instructie. Neem aan dat de cijfers alle wachttijd binnen dit model omvatten.

A gebruikt 6 miljoen cycli. Per milliseconde kan A er 2 miljoen afhandelen, dus komt de tijd op 3 ms. B gebruikt 12 miljoen cycli en kan er 3 miljoen per milliseconde afhandelen. De tijd is 4 ms. De verhouding van de klokken helpt pas wanneer je ook de benodigde cycli kent. Verdubbel ter controle het aantal cycli per instructie van B in gedachten. Bij onveranderde frequentie zou de berekende tijd van B eveneens verdubbelen.
:::

{{ exercises: 09-006, 09-007, 09-008 }}

## Afwijken van de volgorde

Beschouw een instructie JZ 2 die naar adres 2 springt als R nul is. Staat de instructie op adres 8, dan komt adres 9 bij het ophalen alvast in de programmateller te staan. Bij R gelijk aan nul overschrijft de uitgevoerde sprong dat adres met 2. Bij een andere waarde blijft 9 staan. De machine onderzoekt dus de waarde in een register en kiest op basis daarvan de volgende instructie. Dat volstaat in combinatie met bewerkingen die de waarde veranderen om een herhaling te besturen. Een teller die elke doorgang één kleiner wordt stopt de lus in een eindig aantal stappen wanneer de sprong op het juiste moment naar de uitgang wijst.

De hoeveelheid werk is het aantal instructies dat werkelijk passeert. Een bestand met tien regels machine-instructies kan duizenden instructies laten uitvoeren als een deel herhaald wordt. In het omgekeerde geval kan een sprong een deel van het bestand overslaan. Wie de looptijd wil verklaren, volgt daarom een concrete invoer. Schrijf per stap de oude en de nieuwe programmateller op en noteer veranderingen in registers en geheugen afzonderlijk. Dit onderscheid is ook van belang voor het besturingssysteem, dat de uitvoering kan onderbreken. Om een programma te kunnen hervatten moet het onder meer de positie en relevante registerwaarden van dat programma kunnen herstellen.

{{ exercises: 09-009 }}
