## Invoer begint als een gebeurtenis

Je onderzoekt een conventioneel bureaubladsysteem met een aangesloten toetsenbord, één zichtbare editor en een scherm. De editor is al geopend, heeft de focus en kan tekst aannemen. Een fysieke toets verandert van toestand. De elektronica van het toetsenbord bepaalt welke positie is ingedrukt of losgelaten en rapporteert die gebeurtenis. Afhankelijk van de aansluiting gebeurt de overdracht op een andere technische manier. Voor de rest van dit model begint de computerkant bij de melding die zijn invoerstapel van het apparaat krijgt.

:::question Twee toetsen, één a
Iemand gebruikt de lettertoets A zonder Shift op een standaardindeling. Een ander gebruikt een invoermethode die letters uit een combinatie van handelingen samenstelt. Hoe zou een editor zo ontworpen kunnen zijn dat hij in beide gevallen correct dezelfde letter in het document zet?
:::

De driver of invoerstapel brengt het apparaatbericht onder in een vorm die software kan gebruiken. Toetsenbordindeling, modifiers en soms een afzonderlijke invoermethode helpen bepalen wat de handeling betekent. Een **toetsgebeurtenis** kan daarom verschillen van een **tekstgebeurtenis**. Met Shift ingedrukt kan de toets een hoofdletter opleveren. Een sneltoets kan een actie veroorzaken zonder iets in het document te schrijven. In een bureaubladomgeving bepaalt het venster met invoerfocus doorgaans waar een normale toetsaanslag terechtkomt, volgens de regels van die omgeving. Het besturingssysteem en de grafische omgeving zorgen samen voor de omstandigheden waarin de editor de melding kan ontvangen en verwerken.

{{ exercises: 09-024, 09-025 }}

## Hoe een letter pixels wordt

Wanneer de editor als tekstinvoer de letter a ontvangt, past hij de tekst op de plaats van de cursor aan. Dat is een wijziging in de documenttoestand van het proces. Een stukje software bepaalt waar de gewijzigde tekst op het scherm hoort te staan. Een lettertype koppelt tekens aan vormen, de **glyphs**. Afhankelijk van schrift en context kan de presentatie meerdere tekens combineren of andere glyphs kiezen. Voor de kleine a in een eenvoudige editor volstaat het voorbeeld van één teken waarvan een passende vorm op de juiste plek wordt getekend. Bibliotheken en grafische hardware helpen die voorstelling om te zetten in beeldgegevens. Een desktopsysteem kan het beeld van de editor met andere vensters samenvoegen, waarna het vernieuwde beeld op het scherm verschijnt.

De letter bestaat in deze keten tegelijk op verschillende manieren. Een gerapporteerde toetspositie, een tekenwaarde in de tekst en een reeks beeldpunten zijn onderscheiden representaties. Je kunt in een editor het lettertype wijzigen zonder de tekst te herschrijven. Omgekeerd kunnen twee verschillende tekens op elkaar lijken. Het schermbeeld vertelt je daarom niet in alle gevallen exact welke tekenwaarde in het document zit. Een opslaande bewerking werkt met de toestand van de documenttekst en laat zich dus afzonderlijk onderzoeken van de weergave.

:::example Waar komt de hoofdletter vandaan?
Neem een editor waar Shift en de lettertoets a samen de hoofdletter A invoeren. De invoerstapel verwerkt de toestand van Shift samen met de gemelde lettertoets. De editor ontvangt tekstinvoer met de hoofdletter en voegt die toe aan de documenttoestand. De weergave van de editor kiest vervolgens de vorm voor die hoofdletter en tekent bij de volgende update de nieuwe regel. Als je meteen daarna het lettertype verandert, hoort de tekstinhoud gelijk te blijven. Dat is een controle op de grens tussen de representatie van tekst en de representatie van het beeld.
:::

{{ exercises: 09-026 }}

## Wat de lagen van elkaar vragen

**Abstractie** betekent hier dat een grens een bruikbare afspraak biedt en details van de uitvoering daarachter houdt. Een transistor kan toe- of afvoer van elektrische stroom beïnvloeden. Met schakelingen op dat niveau bouw je logische onderdelen, en met die onderdelen kun je onder meer een register ontwerpen dat een bitpatroon vasthoudt. De machine-instructies van een processor bieden software afspraken over bewerkingen, waarden en adressen. Daarboven maakt het besturingssysteem onder meer processen en bestanden beschikbaar. Een teksteditor kent ten slotte een cursor, tekstregels en opdrachten zoals invoegen of bewaren. Elk van die lagen kan worden onderzocht door te vragen welke informatie ze nodig heeft en welke uitkomst ze belooft.

Zo kan een toetsenbord vervangen worden zonder dat een editor hoeft te weten welke schakeling het nieuwe toetsenbord intern gebruikt. Het is wel nodig dat de computer het apparaat volgens een geschikte afspraak kan benaderen. Aan de andere kant kan de editor dezelfde tekst aanhouden terwijl een scherm met andere afmetingen het venster opnieuw laat tekenen. De winst van abstractie is dat ontwerpers gericht één onderdeel kunnen vervangen of onderzoeken. Een grens kan ook zichtbare gevolgen hebben. Om beperkingen in de tekenweergave te begrijpen moet je bijvoorbeeld weten welke tekenvormen de weergave kan kiezen. De vraag op welke laag iets gebeurt, geeft je een manier om een verschijnsel te lokaliseren.

{{ exercises: 09-027 }}

## Een kleine rekentijd kan zichtbaar laat worden

Meten begint met de definitie van het interval. Je kunt een markering maken op het moment dat een invoermelding wordt geregistreerd en een tweede wanneer het grafische systeem een nieuw frame aanlevert. Die tijd vertelt iets over de softwareketen. Voor de door een gebruiker ervaren tijd tussen indrukken en zien is bovendien de vertraging vóór de eerste markering en na de tweede relevant. Een model dat onderdelen optelt vraagt om een aanname over hun onderlinge volgorde. Als twee delen overlappen, zegt de som mogelijk te veel. Volgen handelingen elkaar op en heeft elk een klaar signaal voor de volgende, dan kan de route door die stappen de wachttijd verklaren.

:::example Een letter haalt het volgende beeld
Neem een model waarin invoer na 2 ms beschikbaar is, het proces daarna 3 ms op processortijd wacht en de editor 1 ms nodig heeft voor de wijziging. Daarna wordt pas een compleet nieuw beeld gemaakt. Veronderstel dat de schermmomenten op 10, 20 en 30 ms vallen, gemeten vanaf de aanslag, en dat beeldvorming verder geen tijd neemt.

Na 6 ms is de wijziging klaar. Het eerstvolgende schermmoment ligt op 10 ms. Het beeld wacht dus nog 4 ms en de zichtbare reactie duurt in dit model 10 ms. Als de editor in plaats van 1 ms slechts 0,5 ms gebruikt, blijft het eerstvolgende schermmoment op 10 ms liggen. Als de wachttijd op processortijd stijgt van 3 naar 8 ms, is de wijziging pas op 11 ms klaar en verschijnt die op 20 ms. Het voorbeeld maakt duidelijk hoe de grens tussen twee lagen een kleine timingverandering kan versterken of verbergen.
:::

{{ exercises: 09-028 }}
