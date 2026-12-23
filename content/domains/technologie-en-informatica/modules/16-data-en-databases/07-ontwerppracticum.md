## De opdracht bij een proefhal

Een fictieve proefhal test hoe verschillende typen vloertegels slijten. Iedere dinsdag draait er per geselecteerde tegel één proef met een gestandaardiseerde borstelmachine. De onderzoeksleider vraagt hoeveel geplande proeven er zijn uitgevoerd, hoeveel een bruikbare diktemeting opleveren en wat het gemiddelde dikteverlies per tegeltype is. Soms is de meetklok onleesbaar. Soms wordt een proef overgeslagen wegens onderhoud. Een tegel kan bovendien vervangen worden door een nieuw exemplaar van hetzelfde type. Ontwerp een registratie waar je deze situaties later in kunt herkennen.

:::question Het niveau van een tegel
Wanneer een tegel vervangen wordt, wil het team op hetzelfde punt verder meten. Zou je het meetpunt, het fysieke exemplaar, het type of de datum als herkenning voor een meting gebruiken? Bedenk welke vraag je met elk van die keuzes kunt beantwoorden.
:::

Maak eerst de minimale eisen concreet. Iedere proef moet naar een echte proefdefinitie verwijzen. Een proefpunt heeft een vaste aanduiding en een fysiek exemplaar kan bij vervanging een nieuwe code krijgen. Plan voor iedere dinsdag één ronde per geselecteerd exemplaar. Bewaar ook het plan van een proef die nooit wordt uitgevoerd. Een bruikbare proef heeft twee bekende diktemetingen, een geldige eenheid en een duidelijk vastgestelde start- en eindwaarde. Bereken het verlies in micrometers door de einddikte van de begindikte af te trekken. Rond pas bij het rapporteren af.

## Vergelijk twee werkbare ontwerpen

In een eerste ontwerp houd je één vlak tabelblad met één rij per geplande proef. De rij bevat type, exemplaarcode, ronde, geplande datum, status, begin- en einddikte. Het blad is snel in te voeren en bevat voor elke geplande proef meteen de context. Een gebruiker kan het rangschikken op datum of tegeltype. Als verschillende medewerkers dezelfde tegelcode onder verschillende typen invullen, kan een rapport zonder extra controle de proeven verkeerd groeperen. Een vast keuzelijstje voor de codes en een gecontroleerde typebenaming kunnen de werkbelasting voor een tijdelijke proef beperken.

In een tweede ontwerp bewaar je een tabel met tegeltypen, een tabel met fysieke exemplaren, en een tabel met geplande proeven. Een geplande proef verwijst naar één exemplaar. Indien er ten hoogste één uitvoering bij elke planning hoort, kun je de uitvoeringsstatus en de twee diktevelden in de rij van die planning houden. Zijn herhalingen toegestaan, geef dan iedere uitvoering een eigen nummer in een aparte tabel die naar de planning verwijst. Definieer vóór het rapport welk aantal je telt, want de uitvoeringen tellen zodra een geplande proef meermaals kan worden geprobeerd niet meer één-op-één op tot het aantal uitgevoerde planningen.

:::example Beoordelen met twee expliciete criteria
De proefhal verwacht maandelijks nieuwe tegeltypen en twee meetploegen leveren bestanden aan. Beoordeel elk ontwerp op een schaal van 1 tot 3 waarbij 3 het gunstigst is. Geef consistentie een gewicht van 2 en eenvoudige invoer een gewicht van 1. Het vlakke blad krijgt voor consistentie 1 en voor invoer 3. De score is 2 × 1 + 1 × 3 = 5 punten. De gesplitste opzet krijgt voor consistentie 3 en voor invoer 2. Die opzet komt uit op 2 × 3 + 1 × 2 = 8 punten. Het verschil is 3 punten. Omdat beide ploegen codes gebruiken die herhaaldelijk moeten worden bijgewerkt, kies je hier de gesplitste opzet. Voor een eenmalige meetmiddag met één ploeg zou een hogere weging voor eenvoudige invoer de uitkomst kunnen veranderen.
:::

## Test met gevallen die van elkaar verschillen

Neem voor één fictieve dinsdag de vijf planningrijen in de tabel. A en B zijn tegeltypen. Ronde 1 heeft per exemplaar maar één planning. 'Afgelast' betekent dat de ronde voor die tegel niet is uitgevoerd. Bij een onleesbare eindmeting is er wel een uitvoering geweest. De derde proef van type A is daardoor de rij voor een echte uitvoering zonder bruikbaar verlies.

| Exemplaar | Type | Status | Begindikte (µm) | Einddikte (µm) |
|---|---|---|---:|---:|
| A1 | A | Uitgevoerd | 900 | 880 |
| A2 | A | Uitgevoerd | 905 | 895 |
| A3 | A | Uitgevoerd | 899 | |
| B1 | B | Afgelast | | |
| B2 | B | Uitgevoerd | 901 | 901 |

Met dit bestand controleer je eerst apart de drie tellingen. Er zijn 5 planningen, 4 uitvoeringen en 3 bekende verlieswaarden. Voor type A zijn de bruikbare verliezen 20 µm en 10 µm. Hun gemiddelde is 15 µm. Voor type B is 0 µm de enige bruikbare verlieswaarde. Het is een echte nul, omdat de begindikte en einddikte in de rij van B2 gelijk zijn. De afgelaste proef heeft geen verlies. De dekkingsmaat over alle planningen is 3 van 5, dus 60%. De maat over de uitgevoerde proeven is 3 van 4, dus 75%. Je kunt beide rapporteren omdat ze verschillende vragen beantwoorden.

Probeer vervolgens een variant waarin type B nog steeds één uitvoering heeft maar de eindmeting ontbreekt. Dan geeft het overzicht voor B geen bruikbaar dikteverlies terug. Een programma dat een lege uitkomst standaard als nul toont, zou in beide varianten hetzelfde verlies rapporteren en daarmee de test missen. Neem daarna een tegeltype dat al geregistreerd is maar waarvoor deze dinsdag geen proef is gepland. Bepaal of de onderzoeksleider dat type in het overzicht wil zien en leg die beslissing vast. Wie alleen iets wil zeggen over geprogrammeerde proeven mag het type weglaten. Voor een inventariscontrole wil je het juist opnemen met nul geplande proeven.

{{ exercises: 16-030, 16-031 }}

## Lever een controleerbare uitkomst

:::challenge Herhalingen in de proefhal
De beurt voor A3 mag later op dezelfde dag één keer worden herhaald. Bij de herhaling is de tegeldikte begonnen op 899 µm en geëindigd op 894 µm. De directie wil weten hoeveel geplande proeven ten minste eenmaal zijn uitgevoerd en voor hoeveel planningen een bruikbare verlieswaarde beschikbaar is. Voor dit rapport geldt de eerste bruikbare uitvoering per planning. Teken een structuur voor beide uitvoeringen van A3, benoem beide sleutels en bereken de nieuwe twee aantallen. Geef een extra testgeval waarmee je aantoont dat een tweede geslaagde uitvoering van één planning het aantal bruikbare planningen niet verhoogt.
:::

Een mogelijk ontwerp houdt één rij voor de planning van A3 en twee uitvoeringsrijen die beide naar de planningscode verwijzen. Elke uitvoering heeft een eigen primaire sleutel en een starttijd waarmee je de eerste bruikbare uitvoering kunt bepalen. Spreek ook een tweede, vaste sorteerregel af bij gelijke starttijden. Van de vijf planningen zijn er na de herhaling nog altijd vier minstens eenmaal uitgevoerd. Het aantal met een bruikbaar verlies gaat van drie naar vier, omdat A3 nu 5 µm verlies oplevert. Maak als extra test een tweede geldige uitvoering voor A1. Dan stijgt het aantal geldige uitvoeringen, terwijl het aantal bruikbare planningen vier blijft. De eerste bruikbare uitvoering van A1 blijft voor dit rapport de bron.

{{ exercises: 16-032, 16-033 }}
