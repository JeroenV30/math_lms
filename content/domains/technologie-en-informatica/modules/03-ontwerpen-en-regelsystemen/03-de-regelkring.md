## Wat komt er terug naar de beslisser?

Een transportband voert werkstukken van de ene werkplek naar de andere. Bij een vaste spanning op de motor kan de bandsnelheid onder meer met de belasting variëren. Een technicus die dit wil tegengaan, kijkt eerst waar de afwijking zichtbaar is. De spanning op de motor kan precies de afgesproken waarde hebben terwijl de band toch trager loopt. Een meting van de spanning vertelt dan weinig over de grootheid die je wilt regelen.

:::question Waar plaats je het meetpunt?
Een motor draait via een riem een transportband aan. De riem kan slippen. Je kunt meten op de motoras of aan het einde van de transportband. Voorspel welke meting verandert als de band vertraagt terwijl de motor zijn oorspronkelijke toerental houdt.
:::

Bij **open sturing** kiest het systeem een opdracht zonder tijdens die regeling de bereikte waarde terug te gebruiken. Een motortimer is een voorbeeld. Je kunt de verplaatsing vooraf kalibreren en de motor voor een vaste tijd activeren. Daarna is de afstand afhankelijk van de omstandigheden. Bij **gesloten regeling** komt een meting van de uitgang terug in de beslissing. Als de riem slipt, zal een geschikte meting aan de band die verandering zichtbaar maken. De regelaar kan dan ook besluiten de band stil te zetten wanneer extra motorvermogen het probleem erger zou maken.

Een lus kan open zijn wat betreft de afstand en gesloten wat betreft het motortoerental. De indeling hoort dus bij een specifieke uitgang en een specifieke beslissing. Vraag steeds welke gemeten grootheid op dit beslismoment wordt gebruikt. Een logging-sensor die alleen een meetbestand maakt, sluit de lus pas wanneer iemand of iets die meetwaarde daadwerkelijk gebruikt om de opdracht te veranderen.

{{ exercises: 03-008, 03-009 }}

## Referentie, fout en uitvoerder

Een regelkring begint bij de **referentie** of gewenste waarde, bijvoorbeeld een bandsnelheid van 0,40 m/s. De sensor zet de toestand om in een bruikbare meetwaarde. De regelaar vergelijkt die waarde met de referentie en bepaalt een opdracht. De **actuator** voert die opdracht uit, bijvoorbeeld een motor die kracht op de band uitoefent. De band is het systeem waarvan je de uitgang volgt. De terugweg in het schema draagt informatie over de bereikte toestand. De energie om te versnellen komt via de aandrijving.

![Blokschema met doel en gemeten waarde naar de regelaar, opdracht naar de actuator, ingreep op het systeem en een meetlus via de sensor.](/images/technologie-en-informatica/m03-regelkring.svg "Eigen blokschema van een gesloten regelkring. De verstoring grijpt rechtstreeks op het systeem aan.")

De grootheid die de regelaar uit het verschil afleidt heet de **regelfout**. We nemen steeds gewenste waarde min gemeten waarde. Als de snelheid in meter per seconde is uitgedrukt, heeft ook de fout die eenheid. Een positief verschil betekent volgens deze afspraak dat de meetwaarde te laag is. Hoe een opdracht eruit moet zien om de snelheid te verhogen, hangt af van de actuator. Een elektromotor kan een aandrijfopdracht krijgen, terwijl bij een stoommachine de klepstand verandert. Een sensor kan bovendien een elektrisch signaal geven dat je eerst moet omzetten in dezelfde eenheid als de referentie.

:::example Bereken de fout van de transportband
De ingestelde bandsnelheid is $0{,}40\ \text{m/s}$. De sensor geeft $0{,}34\ \text{m/s}$. Bij de afspraak doel min meting is de fout $0{,}40\ \text{m/s}-0{,}34\ \text{m/s}=+0{,}06\ \text{m/s}$. De positieve uitkomst wijst op een tekort. Als de regelaar extra aandrijving vraagt, moet een volgende betrouwbare meting laten zien of de bandsnelheid dichter bij het doel ligt. Over de benodigde motorstroom kun je uit deze twee snelheden alleen niets berekenen.
:::

{{ exercises: 03-010, 03-011, 03-012 }}

## Verstoring of meetfout?

Een extra stuk op de band verhoogt tijdelijk de mechanische belasting. Dat is een **verstoring** van het systeem. Een sensor die een te lage waarde doorgeeft terwijl de band op snelheid is, veroorzaakt een meetfout. Naar de regelaar toe kunnen beide gevallen op eenzelfde lage waarde lijken. Met één meetkanaal is het verschil lastig te ontdekken. Een tweede onafhankelijke meting kan helpen, evenals een vergelijking met wat de sensor onder bekende omstandigheden hoort te geven.

Stel dat de sensor structureel 0,03 m/s te laag aanwijst. Wanneer de waarde op het scherm 0,40 m/s is, loopt de band dan in werkelijkheid 0,43 m/s. Een positieve afwijking in de werkelijke snelheid kan zo blijven bestaan terwijl de berekende regelfout nul is. Kalibreren is daarom een eigen ontwerptaak. Je vergelijkt de meetwaarde met een referentiemeting over het werkgebied en onderzoekt ook of de afwijking met de stand, temperatuur of tijd verandert.

Een tijdelijke meetpiek vraagt weer een andere diagnose. Je zou een korte uitschieter kunnen dempen door meerdere metingen te middelen. Daardoor wordt de beslissing bij een echte sprong doorgaans ook later genomen. Plaatsing, kalibratie en signaalbewerking hebben dus elk een effect op timing en nauwkeurigheid. Beschrijf bij de test welke fout je nabootst en welke aanwijzingen in het meetlog die fout herkenbaar zouden maken.

## De richting van de lus controleren

**Negatieve terugkoppeling** betekent dat de ingreep de afwijking probeert tegen te werken. Bij een te trage band kan de regelaar meer aandrijving vragen. Bij een verkeerd aangesloten meetsignaal kan juist een te lage gerapporteerde snelheid volgen wanneer de band harder draait. De regelaar blijft dan mogelijk extra aandrijving vragen. Dat is een voorbeeld waarbij de lus de oorspronkelijke afwijking kan versterken. Het is zinvol om bij een model of veilige test met een kleine ingreep de richting van de meting én van de reactie te controleren.

De juiste richting is een beginvoorwaarde voor veel regeltaken. Ook de grootte en vertraging van de ingreep tellen. Een reactievertraging kan ervoor zorgen dat de actuator nog doorwerkt terwijl de gewenste toestand al bereikt is. Het effect is goed te volgen bij een temperatuurregeling met twee standen en daarna bij een positie die in stappen wordt gecorrigeerd.
