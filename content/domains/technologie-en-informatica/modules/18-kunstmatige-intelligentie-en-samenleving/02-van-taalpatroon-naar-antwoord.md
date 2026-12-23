## Van een vraag naar een reeks tokens

Een leerling vraagt een taalassistent welke materialen ze moet meenemen naar een workshop boekbinden. De maker wil dat de assistent ook vragen met onvolledige zinnen of ongebruikelijke formuleringen aankan. Een opzoeklijst met enkele trefwoorden zal vragen missen. Een model dat taalpatronen uit voorbeelden heeft geleerd, kan ook overweg met woorden die in de dienstbeschrijving ontbreken. De uitvoer kan een compact antwoord zijn, een verwijzing of een verzoek om een nadere omschrijving.

:::question Een passende voortzetting
De tekst «De workshop begint om» krijgt in een hulpmiddel de voortzetting «tien uur». Op welke twee manieren zou het hulpmiddel aan die woorden kunnen komen? Welke informatie maakt het verschil voor de organisator?
:::

Een taalmodel werkt met *tokens*, stukjes tekst uit een vast vocabulaire van een tokenizer. Een token kan samenvallen met een woord, een stukje van een woord of een leesteken. Bij een model dat tekst stap voor stap voortzet, wordt eerst de bestaande tekst omgezet in tokens. Het model berekent vervolgens scores voor mogelijke volgende tokens. Een manier om die scores te gebruiken is ze om te zetten in kansen en daaruit een volgend token te trekken. In een andere instelling kiest het systeem het token met de hoogste score. Het gekozen token wordt bij de tekst gevoegd en de volgende stap gebruikt de aangevulde reeks. Deze lus kan stoppen zodra het model een speciaal stoptoken produceert of een ingestelde grens is bereikt.

Een trainingsvraag voor zo'n model is welk token in een voorbeeld daadwerkelijk volgde. Bij een verkeerde voorspelling kan de training de modelgewichten aanpassen, waardoor de berekende scores bij een volgende passage kunnen veranderen. Die oefening kan op veel teksten worden herhaald. Bij gebruik van het model levert een prompt de eerdere tokens voor een nieuwe generatie. Alleen het stellen van een vraag verandert de gewichten tijdens die generatie op zichzelf niet. Een dienst kan wel aanvullende documentatie meesturen, gesprekken opslaan of later aparte training uitvoeren. Dat zijn verschillende processen met verschillende gevolgen voor de gebruiker.

## Kans en context

Een volgend token kan vaak plausibel zijn doordat men het in veel vergelijkbare zinnen aantreft. Voor een concreet atelierrooster is plausibiliteit een te zwakke maatstaf. Tien uur en half twee kunnen beide goed Nederlands zijn. Alleen het schriftelijk bevestigde programma legt vast welke tijd je moet volgen. Een hoge kans voor een token is een uitkomst van het taalmodel bij een gegeven prefix. Om feitelijke juistheid te meten heb je een referentie nodig die past bij de bewering, zoals de datumgebonden editie van het rooster.

Het huidige tekstvenster heeft een begrensde omvang. Je kunt een relevant stuk uit het programma aan de vraag toevoegen en de assistent instrueren het te citeren. Daarmee maak je de informatie tijdens generatie beschikbaar. Het model kan nog steeds de verkeerde rij kiezen, een datum verwarren of naar een onjuist stukje wijzen. Bij een beperkte taak kun je gegevens zoals de tijd of het lokaal rechtstreeks uit een rij overnemen. Tekstgeneratie kan dan helpen de toelichting te formuleren, terwijl de vastgelegde gegevens via een afzonderlijke stap worden getoond.

:::example Tel met het modelbudget
Een fictieve assistent heeft een contextvenster met ruimte voor 1.200 tokens voor instructie, vraag, bronfragment en uitvoer samen. Instructie en vraag nemen respectievelijk 160 en 40 tokens in. Het gekozen bronfragment kost 750 tokens. De interface reserveert 120 tokens voor het antwoord.

Tel grootheden met dezelfde eenheid op. De totale reservering is 160 + 40 + 750 + 120 = 1.070 tokens. Het venster heeft dus 1.200 − 1.070 = 130 tokens over. Een extra roosterregel van 140 tokens past onder deze aannames niet naast de bestaande onderdelen. Het systeem kan een gericht fragment ophalen op datum en locatie en de modeluitvoer beperken.

Controleer de uitkomst door vrije ruimte en reservering op te tellen. Je moet op 1.200 tokens uitkomen. Controleer bij de echte dienst ook welke tellingsregels en welk venster daar gelden.
:::

{{ exercises: 18-003, 18-004, 18-005 }}

## Bronnen horen bij de werking

Het schema hieronder tekent een mogelijk eindproduct. Een vraag wordt gekoppeld aan een actuele bron. De twee stukken gaan naar de antwoordgenerator. Een aangestelde controleur bekijkt het voorstel of verifieert de inhoud met vaste regels. Het dienstteam ontvangt foutmeldingen en kan de broncollectie verbeteren. De terugkoppeling loopt naar mensen en documenten. Alleen een aparte trainingsstap zou het taalmodel opnieuw afstellen.

![Blokschema van vraag, bron, modelvoorstel en controle](/images/technologie-en-informatica/m18-antwoordketen.svg "Een taaldienst kan een bron naast een concept doorgeven en correcties terugvoeren naar het bronbeheer.")

Wat je aan een bronvermelding hebt, hangt af van de relatie tussen bron en bewering. Een knop met de algemene website overtuigt misschien, maar op die pagina hoef je de beweerde tijd niet te kunnen vinden. Een verwijzing naar de juiste datum en regel helpt de controleur na te gaan of het antwoord daaruit volgt. Bij een opdracht om de tekst korter te maken, hoeft de assistent niets nieuws te vinden. De praktische test is dan of belangrijke beperkingen in de brontekst bewaard blijven, bijvoorbeeld dat een activiteit alleen voor aangemelde bezoekers is.

## Een antwoord mogen uitstellen

Een ontwerp kan een geldige uitkomst voor onzekere gevallen vastleggen. Een sportclub kan een concept aan een medewerker doorgeven als twee trainingsroosters conflicteren. Valt de wijziging buiten de openingstijden, dan kan het systeem tijdig melden wanneer een antwoord volgt. Geef bezoekers een rechtstreeks kanaal naar het bestaande overzicht, zodat het wachten een begrijpelijk alternatief heeft. Als het systeem altijd tekst moet leveren, kan een overtuigende maar onjuiste invulling in de plaats komen van een onbeantwoorde vraag.

Meet daarom minstens twee dingen. Noteer hoeveel vragen direct zijn afgehandeld en controleer hoeveel van die antwoorden kloppen. Een dienst die alleen de eenvoudigste twintig vragen van honderd beantwoordt, kan bij die twintig uitstekend scoren terwijl veel bezoekers zelf verder moeten zoeken. Je kunt de belasting bij die bezoekers meten aan wachttijd en het aantal extra handelingen. Kies een grens én een afhandelroute voor de gevallen die buiten de grens vallen.

{{ exercises: 18-006, 18-007, 18-008 }}
