## Van opdracht naar berekening

Een programma geeft een afgesproken uitvoer bij een afgesproken invoer. Neem een reeks aantallen onderdelen. Je kunt vragen hoeveel onderdelen er zijn, hoeveel bakken bijdragen of hoeveel bakken nodig zijn om een grens te halen. Elke vraag heeft een eigen regel en een eigen betekenis voor de uitvoer. De toestandsvariabelen bewaren wat je voor die regels nodig hebt. Een toekenning geeft een naam een nieuwe binding en kan de oude waarde van die naam gebruiken in de berekening.

Bij een `for`-lus hangt het werk af van de elementen die de invoer levert. Bij een `while`-lus bepaalt een vooraf getoetste voorwaarde of er nog een ronde volgt. Je controleert een lus door te omschrijven wat er na elke ronde moet kloppen. Bij een optelling is de lopende stand bijvoorbeeld de beginstand plus de reeds verwerkte waarden. Controleer ook een lege reeks, een waarde precies op een grens en een toestand die al vóór de eerste ronde aan de stopeis voldoet.

## Van berekening naar functie

Een functie geeft een deel van het ontwerp een naam en legt een grens tussen de aanroeper en de uitvoering. Een functiecontract zegt wat de parameters voorstellen, welke waarden zijn toegestaan en wat het resultaat betekent. Je kunt een functie die een totale duur in minuten teruggeeft aanroepen vanuit verschillende ontwerpen. Als het contract ook het geval zonder metingen onderscheidt, kunnen die ontwerpen het verschil tussen een gemeten duur van nul en een ontbrekende uitkomst behouden.

Recursie past dezelfde functie toe op één of meer kleinere gevallen. Zij vraagt om een basisgeval met een direct antwoord en een redenering dat elk deelprobleem de oplossing dichterbij brengt. Wanneer iedere knoop in een boom precies één ouder heeft, kun je de grootte van de boom berekenen door één te tellen voor de huidige knoop en de groottes van de deelbomen erbij op te tellen. Voor lange rechte reeksen kun je dezelfde herhaling vaak ook uitdrukken als een lus met een oplopende of aflopende teller.

## Welke structuur bewaart de belangrijke relaties?

Een lijst legt een volgorde vast en laat dubbele waarden toe. In Python staat het eerste element op index 0. De lijst kan worden gewijzigd, en twee namen kunnen naar dezelfde lijst verwijzen. Een buitenste kopie geeft je een zelfstandig rijtje posities, terwijl eventueel gedeelde binnenste objecten nog aandacht vragen. Een gewortelde boom legt vast wie de ouder van iedere knoop is. Een graaf legt vast welke knopen buren zijn. Dat laat verschillende routes, rondgangen en geïsoleerde knopen toe. Eén situatie, zoals een bibliotheek, kan meerdere van die beschrijvingen nodig hebben.

| Begrip | Vraag die je ermee beantwoordt |
| --- | --- |
| Variabele | Welke waarde heeft deze naam op dit moment? |
| Lus | Welke stap herhaal je, en wanneer eindigt de herhaling? |
| Functie | Wat geef je mee en welke uitkomst krijg je terug? |
| Recursie | Welke kleinere gevallen hebben dezelfde vorm? |
| Lijst | Op welke positie staat een element? |
| Gewortelde boom | Onder welke ouder valt deze knoop? |
| Graaf | Welke knopen zijn direct met elkaar verbonden? |
| Verzameling | Heb je deze waarde of knoop al gevonden? |

Bij een bereikbaarheidsonderzoek gebruik je een lijst van te onderzoeken knopen en een verzameling voor de gevonden knopen. Een rondgang wordt beheersbaar als je een nieuwe knoop meteen als gevonden vastlegt. Vanaf dat moment kan die knoop maar één keer in de werkvoorraad komen. Het toevoegen van een kant tussen bekende plaatsen kan een nieuwe route opleveren. Pas wanneer de kant leidt naar eerder onbereikbare plaatsen, verandert ook de verzameling met bereikbare knopen.

## Je ontwerp beoordelen

Je kunt nu een korte invoer met de hand doorlopen en een verwachte uitkomst opschrijven voordat je een programma uitvoert. Bij een functie met een grenswaarde controleer je de waarde vlak eronder, erop en erboven. Bij een boom gebruik je een enkel blad en een wortel met meerdere kinderen. Bij een graaf test je een cyclus, een geïsoleerde knoop en een startpunt dat zelf al meetelt. Aan de hand van zulke voorbeelden kun je uitleggen welke aannames nodig zijn en op welke plek je een wijziging in het ontwerp zou aanbrengen.

{{ quiz }}
