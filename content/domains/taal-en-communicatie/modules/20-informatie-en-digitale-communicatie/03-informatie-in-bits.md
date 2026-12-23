## Wat valt er te raden?

Op een redactiescherm verschijnen twee labels: *Klaar* en *Controleren*. Stel dat je verwacht dat een tekst nog nagekeken moet worden. Dan kan het je verrassen als het scherm *Klaar* aangeeft. Shannon maakt een specifieke vorm van verrassing meetbaar. Hij begint met een bron die uit een reeks mogelijkheden een uitkomst kiest. Voor elke uitkomst geef je een kans binnen het gekozen model. Je kunt dan vragen hoeveel onzekerheid er vóór inzage in de volgende uitkomst is. Stel voor dit scherm voorlopig dat iedere nieuwe tekst apart wordt beoordeeld en dat beide statussen even waarschijnlijk zijn.

:::question Welke uitkomst leert je meer over de keuze?
Een redactiescherm toont op de ene afdeling elke ochtend met gelijke kans *Klaar* of *Controleren*. Op een andere afdeling verschijnt in drie van de vier gevallen *Klaar*. Vanochtend staat op beide schermen *Controleren*. Wat was je beste voorspelling per afdeling? De letters bij de twee afdelingen zijn gelijk. Hoe kun je toch verdedigen dat de ene waarneming meer informatie oplevert binnen het afgesproken kansmodel?
:::

Eén bit is de informatie bij de uitkomst van een keuze tussen twee gelijk waarschijnlijke mogelijkheden. Bij vier even waarschijnlijke opties kun je de uitkomst altijd vinden met twee geschikte ja-neevragen. Bij acht opties heb je op dezelfde manier drie vragen nodig. Je groepeert telkens de nog mogelijke uitkomsten in twee even grote groepen en vraagt in welke helft de uitkomst zit. Deze redenering geeft de logaritme met grondtal twee. Waar het verdubbelen van het aantal even waarschijnlijke opties eerst van twee naar vier en dan naar acht gaat, neemt de informatie telkens met één bit toe.

{{ exercises: 20-009, 20-010 }}

## Informatie van een waargenomen uitkomst

Bij ongelijke kansen gebruik je dezelfde logaritmische schaal. De informatie van één uitkomst met kans $p$ is $I=-\log_2(p)$. Dat kun je ook lezen als de logaritme met grondtal twee van $1/p$. Als een uitkomst zeker is, is $p=1$ en levert waarneming van die uitkomst 0 bit op. Bij een kans van een half levert ze 1 bit op en bij een kans van een kwart 2 bits. Een uitkomst die volgens het model onmogelijk is, heeft geen gewone eindige waarde voor $I$. Zie je haar wel, dan klopt de aanname van onmogelijkheid niet. Controleer in dat geval welke situaties je bij de bron hebt uitgesloten.

Een bit als informatie-eenheid vraagt bij de interpretatie van een kansuitkomst niet om hele getallen. Bij een kans van driekwart geeft de formule ongeveer 0,415 bit. Dat getal zegt hoe voorspelbaar deze specifieke uitkomst is ten opzichte van alternatieven in het model. Je kunt een label als een letter opslaan of uitschrijven in een zin. De ruimte die het bericht in zo'n weergave inneemt, volgt hier niet uit. Spreek ook de grenzen van je model af. De vraag naar info per eerste bericht van de ochtend verschilt van info per regel in een complete berichtenlijst.

:::example Eén label in twee afdelingen
Neem *Klaar* en *Controleren* als de enige twee mogelijke berichten. In afdeling 1 hebben beide labels kans een half. In afdeling 2 geldt kans driekwart voor *Klaar* en een kwart voor *Controleren*. Houd het tijdstip, de eenheid en de formulering gelijk. De kans hangt in dit voorbeeld van de afdeling af.

Een waarneming van *Controleren* geeft op afdeling 1 één bit en op afdeling 2 twee bits. Pas de regel dat een lagere kans meer informatie levert ook toe op *Klaar*. In afdeling 1 is dat label even informatief als *Controleren*. Op afdeling 2 levert juist *Klaar* minder op dan diezelfde waarneming op afdeling 1. Dat komt doordat het daar de uitkomst met hogere kans is.

De twee labels op afdeling 2 leiden op elke afzonderlijke ochtend tot een van twee informatiehoeveelheden. Met alleen de 2 bits van het zeldzame label kun je nog niets zeggen over het gemiddelde. Je moet weten hoe vaak de waarnemingen met 2 bits voorkomen.
:::

{{ exercises: 20-011, 20-012 }}

## Van losse waarneming naar gemiddelde

De entropie van een verdeling is de gemiddelde informatie per uitkomst volgens de kansen in dat model. Ken aan elk mogelijk label eerst de informatie van dat label toe. Vermenigvuldig iedere hoeveelheid daarna met de bijbehorende kans. Tel de producten op. Uitkomsten met een hoge informatiehoeveelheid krijgen een klein gewicht als ze zelden verschijnen.

Op afdeling 1 levert iedere uitkomst 1 bit op. Het gewogen gemiddelde is dus ook 1 bit. Op afdeling 2 geeft het gewone label ongeveer 0,415 bit en het zeldzame label 2 bits. Het eerste telt voor driekwart mee en het tweede voor een kwart. Samen geeft dat ongeveer $0{,}75 \times 0{,}415 + 0{,}25 \times 2 = 0{,}811$ bit per uitkomst. Dat is lager dan op afdeling 1, hoewel het zeldzame label op afdeling 2 afzonderlijk meer informatie levert dan elk van de labels op afdeling 1.

Voor een verdeling over twee mogelijkheden is de gemiddelde informatie het grootst wanneer beide kansen gelijk zijn. Bij een schevere verdeling kun je vaker goed voorspellen door steeds het gebruikelijke label te kiezen. Schuif de kansen helemaal naar 1 en 0. De wiskundige afspraak is dat een mogelijkheid met kans nul in het gemiddelde voor nul meetelt. Je ziet dan steeds het enige label met kans 1 en de entropie is 0. Wie alleen bij onverwachte meldingen naar het scherm kijkt, observeert een geselecteerde verzameling. De verhouding tussen de labels in die verzameling geeft niet zonder meer de kansen voor alle ochtenden.

Gebruik de grafiek om de twee afdelingen te vergelijken. De letters staan hier voor berichten. Bericht *A* betekent *Klaar*, bericht *B* betekent *Controleren*. Behandel elke ochtend als een nieuwe, onafhankelijke keuze.

{{ widget: binary-entropy }}

Zet de kans op *A* op 75%. Noteer de entropie en verschuif de kans naar 25%. Het scherm toont nu vaker *Controleren*. Waarom blijft de gemiddelde hoeveelheid informatie gelijk? Stel dat je op de redactie alle stukken met dit label zelf moet nakijken. Wat verandert er voor je werkdag als de grafiek dezelfde hoogte behoudt?

{{ exercises: 20-013 }}

## Hoe verandert je voorspelling als je de vorige uitkomst kent?

Een instelling publiceert elke ochtend afwisselend *Open* en *Dicht*. Over een even aantal dagen komen beide even vaak voor. Wie alleen vraagt naar het label op een willekeurig gekozen dag uit dit interval, vindt twee even waarschijnlijke mogelijkheden. Wie gisteren heeft gezien en het wisselpatroon kent, kan het woord van vandaag meteen noemen. De informatie van elke volgende uitkomst gegeven de vorige is in dit ideale patroon nul. Benoem dus of je één los moment analyseert of een volgende stap na een bekende uitkomst.

In teksten werkt eerdere context ook door. Na *met vriendelijke* verwacht je in een Nederlandse brief vaker *groet* of *groeten* dan een willekeurig woord uit een lijst. In een Engelse afsluiting kunnen na *kind* andere verwachtingen gelden. Hoe sterk zulke verwachtingen zijn, kun je alleen voor een geselecteerd soort tekst en voor gekozen eenheden onderzoeken. Het taalkundige patroon maakt sommige vervolgen plausibeler. Voor een getal in bits heb je er ook een kansmodel bij nodig.

{{ exercises: 20-014 }}
