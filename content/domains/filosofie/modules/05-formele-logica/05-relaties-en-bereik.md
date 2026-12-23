## Twee keuzes in een bepaalde volgorde

Een buurtcentrum plant een schrijfcursus. De afspraak is dat iedere deelnemer minstens één tekst van een mededeelnemer leest. De cursusleider vraagt zich af of daaruit volgt dat er één tekst is die door alle deelnemers gelezen wordt. Denk aan een groep met drie mensen die elk een tekst inleveren. De eerste leest de tweede, de tweede leest de derde, de derde leest de eerste. Iedereen leest een tekst en iedere tekst heeft een lezer.

:::question De gezamenlijke tekst
Verander in die opzet zo weinig mogelijk leesrelaties, zodat er wel één tekst door iedereen gelezen wordt. Wat vertelt je ingreep over de extra eis die in de tweede zin staat?
:::

Met $R(x,y)$ kun je ‘deelnemer $x$ leest tekst $y$’ vastleggen, met de eerste plaats bestemd voor de lezer en de tweede voor de tekst. Een tweepredicaat kan verschillen tussen de volgorde van de objecten bewaren. Bij ‘schrijver $x$ leest schrijver $y$’ kun je allebei de namen omwisselen, maar je geeft daardoor een andere relatie weer. Spreek je, zoals hier, twee bereiken af voor personen en teksten, dan moet je bovendien bijhouden over welk soort object iedere kwantor loopt.

Lees in deze les $\forall x$ als ‘voor iedere deelnemer’ en $\exists y$ als ‘er is een tekst’. In een taal met één onverdeeld domein zou je die beperkingen met predicaten weergeven. Doordat we hier de bereiken vooraf vastleggen, kunnen de formules kort blijven en kun je je richten op de volgorde van de keuzes.

{{ exercises: 05-021 }}

## Een wisselende of een vaste getuige

In $\forall x\exists y\,R(x,y)$ kies je eerst een willekeurige deelnemer. Dan moet je een door die deelnemer gelezen tekst kunnen aanwijzen. Herhaal dit voor iedere deelnemer. Je mag per persoon een andere tekst aanwijzen. Als twee deelnemers dezelfde tekst lezen, is dat ook toegestaan. De formule specificeert voor iedereen minstens één getuige, zonder het aantal gelezen teksten vast te leggen.

In $\exists y\forall x\,R(x,y)$ kies je eerst een tekst. Daarna controleer je haar voor alle deelnemers. Elke tekst die één of meer lezers mist, faalt als getuige. Heeft de cursusleider één geschikte tekst gevonden, dan is er voor iedere deelnemer een gelezen tekst. Je mag telkens naar diezelfde tekst wijzen. Zo zie je de geldige richting van het verband, en de kring van lezers uit de opening laat zien waarom de andere richting faalt.

:::example Bereken de uitkomst van een klein model
Neem deelnemers Ada, Birgit en Cem en teksten A, B en C. Ada leest B, Birgit leest C en Cem leest A. Veronderstel dat er geen andere leesrelaties zijn.

1. Voor de eerste zin vink je voor iedere deelnemer minstens één tekst aan. Voor Ada wordt dat B, voor Birgit C en voor Cem A. De eerste zin is waar.
2. Voor de tweede zin controleer je A, B en C ieder als mogelijke gezamenlijke tekst. A wordt alleen door Cem gelezen, B door Ada en C door Birgit. De tweede zin is onwaar.
3. Beide uitkomsten zijn in één model verkregen. Dat model weerlegt de stap van de eerste zin naar de tweede.
:::

![Links kiest iedere lezer een eigen voorbeeldtekst. Rechts wijzen alle lezers naar tekst B.](/images/filosofie/m05-kwantorvolgorde.svg "Dezelfde lezers en teksten kunnen op twee manieren aan de kwantoren voldoen")

{{ exercises: 05-022, 05-023 }}

## Een getuige moet passen bij de eis

Stel dat de cursusleider zegt: ‘Iemand leest elke tekst.’ Buiten het gekozen domein kan ‘iemand’ ook een recensent of een medewerker betekenen. Binnen de afgesproken groep moet de getuige een deelnemer zijn. Formaliseer de zin als $\exists x\forall y\,R(x,y)$. Die formule kan waar zijn terwijl sommige andere deelnemers niets lezen. Ze kan ook waar zijn terwijl meer dan één deelnemer alles leest. Het woord ‘iemand’ doet binnen de gebruikelijke existentiële lezing geen uitspraak over hoeveel anderen aan dezelfde eigenschap voldoen.

Een geldig gebruik van een existentiële bewering vraagt om enige terughoudendheid. Stel dat je weet dat minstens één deelnemer iedere tekst leest. In een afleiding kun je een onbekende getuige een tijdelijke naam geven. Die naam mag je niet vereenzelvigen met een specifieke persoon zoals Ada, tenzij een aanvullende premisse dat verband legt. Als je in een bewijs van de eigenschappen van die onbekende getuige naar een algemene uitspraak overstapt, moet de redenering onafhankelijk blijven van wie die getuige is.

Iets vergelijkbaars speelt als je twee existentiële beweringen combineert. ‘Een deelnemer las tekst A’ en ‘Een deelnemer las tekst B’ kunnen elk een getuige hebben, terwijl er geen deelnemer is die beide las. Schrijf je beide zinnen als eigenschappen van dezelfde vaste persoon, dan heb je informatie toegevoegd. Maak als controle een model met twee personen, waarvan de eerste alleen A leest en de tweede alleen B. De premissen kloppen in dat model, de sterkere conclusie faalt.

{{ exercises: 05-024 }}

## Welke onderdelen blijven buiten beeld?

Een formula kan aan de verkeerde eis voldoen doordat je bij de vertaling een relevant detail uitwisselt. Denk aan ‘Iedere deelnemer krijgt pas toegang tot de cursus nadat iemand diens inschrijving heeft gecontroleerd’. Gebruik je alleen een relatie tussen deelnemer en controleur, dan kun je weergeven dat iemand bij iedere deelnemer hoort. Je moet nog uitdrukken dat de controle vóór de toegang komt. Het toevoegen van tijdstippen en een ordeningsrelatie is één mogelijke aanpak. De oorspronkelijke keuze voor twee objectplaatsen hield die informatie niet bij.

Een tweede grens ligt bij de gebruikscontext. Een opmerking als ‘Je mag een tekst kiezen of zelf een voorbeeld verzinnen’ kan een docent uitspreken om twee toegestane opties aan te geven. Een materiële disjunctie over wat je feitelijk doet, zegt op zichzelf niets over toestemming. Misschien mag je beide opties gebruiken, misschien wil de docent dat je er hooguit één kiest. De opdrachtzin, de feitelijke handeling en de instructie over wat mag, vragen elk om een eigen interpretatie.

Een derde grens is de sterkte van een generalisatie. Uit ‘De meeste deelnemers lezen de inleiding’ kun je niet afleiden dat Ada de inleiding leest, zelfs als Ada deelneemt. Door ‘de meeste’ als $\forall$ te schrijven, krijg je een geldige afleiding voor een sterkere premisse dan de spreker gaf. Je kunt in een eindig model aantallen vergelijken of een andere formaliseringswijze gebruiken. Beslis eerst wat je conclusie moet bewijzen. Daarna kun je bepalen welke gegevens in de voorstelling noodzakelijk zijn.

{{ exercises: 05-025 }}
