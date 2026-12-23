## Een regel in een Venetiaanse druk

Neem de *Elementa geometriae* uit 1482, een Latijnse uitgave van de *Elementen* van Euclides. Erhard Ratdolt drukte het boek op 25 mei 1482 in Venetië. De Rare Book Division van de New York Public Library bewaart een exemplaar onder signatuur *KB+ 1482 (Euclid. Elementa geometriae)*. In de digitale collectie zie je letters en diagrammen op het eerste bewaarde tekstblad. Het colofon vermeldt de plaats en datum van de druk. Die gegevens vertellen wanneer dit exemplaar is vervaardigd. De getaltheorie in boek VII gaat terug op een tekst die eeuwen eerder in Alexandrië is samengesteld. [Catalogus en openingsblad van de New York Public Library](https://old-digitalcollections.nypl.org/collections/elementa-geometriae?filters%5Bpublisher%5D%5B%5D=Erhard+Ratdolt&filters%5Brights%5D=pd&filters%5Btopic%5D%5B%5D=Geometry&keywords=).

In boek VII staan getallen vaak als lijnstukken getekend. Bij propositie 2 helpt die weergave om te volgen hoe je twee getallen met een gemeenschappelijke deler kunt terugbrengen tot kortere stukken. Het doel is de grootste maat te vinden die een geheel aantal keren in beide past. De stukken op papier geven vorm aan abstracte aantallen. De lengte die je met een liniaal op een blad zou meten, is op zichzelf geen gegeven van het probleem. [Boek VII, propositie 2, in de editie van David Joyce](https://webspace.ship.edu/mrcohe/inside-out/vu1/d_joyce/elements/bookVII/propVII2.html).

:::question De grootste passende maat
Twee latten van 84 en 30 cm moeten volledig in even lange stukken worden verdeeld. Je kunt alle mogelijke lengtes van 30 cm omlaag proberen. Wat leer je al door de kortste lat twee keer langs de langste te leggen? Welke lengtes hoef je daarna niet meer te proberen?
:::

## Een probleem dat vaker terugkomt

Een maat van 5 cm past precies zes keer in de korte lat. In de lange lat blijven na zestien stukken 4 cm over. De maat valt dus af. Als je bij 30 cm begint en steeds één centimeter lager probeert, vind je uiteindelijk een maat die past. Door van groot naar klein te werken kun je dan ook verantwoorden dat je de grootste hebt gevonden. Deze aanpak heeft daarmee een goede reden om te stoppen. De prijs is dat je mogelijk veel kandidaten moet nagaan.

Met de twee keer 30 cm uit de denkvraag heb je al een aftrekking gedaan. Er blijft 24 cm over. Elke maat die zowel in 84 als 30 cm past, past ook in die 24 cm. Omgekeerd past elke maat van 30 én 24 cm ook in de lengte die je uit twee keer 30 plus 24 cm opbouwt. Het nieuwe vraagstuk heeft precies dezelfde mogelijke gemeenschappelijke maten en gaat over kleinere getallen. Je kunt de redenering herhalen zonder al een kandidaat te hoeven raden.

Je hebt hier twee ontwerpen voor dezelfde taak. In beide gevallen neem je dezelfde gegevens in en geef je dezelfde soort uitkomst. In het eerste ontwerp vervalt telkens één kandidaat. Het tweede vervangt het hele probleem door een kleinere versie met behoud van wat telt. Hoeveel je wint, is afhankelijk van de invoer. Al bij deze twee latten kun je echter aanwijzen waar de winst vandaan kan komen.

## Wat je aan een algoritme kunt vragen

:::definition Algoritme
Een algoritme is een precies beschreven procedure die voor elke toegelaten invoer stopt en de gevraagde uitvoer oplevert. De procedure kan voorwaarden en herhalingen bevatten. De concrete route door die stappen kan dus per invoer verschillen.
:::

Een probleemomschrijving als ‘maak gelijke stukken zo groot mogelijk’ benoemt een doel. Om het uit te kunnen voeren, leg je eerst de toegelaten invoer vast. In ons model zijn beide lengtes positieve gehele aantallen centimeters en kiezen we een stuklengte in gehele centimeters. Daarna leg je de uitvoer vast. We willen één getal dat in beide lengtes past, met de garantie dat elke grotere maat ongeschikt is. Onder die afspraak hoeft de procedure geen zaag te besturen, geen materiaal te herkennen en geen verloren materiaal bij de zaagsnede te berekenen. Als je zaagverlies wilt meenemen, verandert het vraagstuk en moet je de invoer en het criterium aanpassen.

Een werkwijze kan voor één voorbeeld een mooi antwoord geven en voor andere gegevens vastlopen. Test daarom zowel gewone als lastige gevallen. Twee even lange latten zijn bijvoorbeeld een goede test voor een regel die meent dat er altijd iets overblijft. Ook moet uit de stappen volgen waarom het antwoord klopt voor gevallen die je niet hebt getest. Die onderbouwing staat naast de vraag hoeveel stappen je nodig hebt. Een snelle procedure waar je de uitkomst niet van kunt vertrouwen, haalt het doel niet.

:::example Een verdeling controleren
Bij latten van 42 en 18 cm stel je een stuklengte van 6 cm voor. Je controleert beide delingen en vindt 7 respectievelijk 3 stukken. Om de grootste maat te verantwoorden, schrijf je 42 cm als twee keer 18 cm plus 6 cm. Een passende maat moet dus ook 6 cm kunnen meten. De voorgestelde maat bereikt precies die bovengrens.
:::

## De vraag achter de stappen

Een werkplaats die één paar latten opmeet, merkt weinig verschil tussen twee strategieën. Stel dat een rapport duizenden paren maten moet verwerken en dat de tabel met invoer nog groeit. Dan wil je vóór de uitvoering weten of de benodigde hoeveelheid rekenwerk meegroeit met het aantal regels, met de grootte van de getallen of met allebei. Hetzelfde geldt voor het zoeken naar een gegevenskaart en het ordenen van een archief. Bij groei gaat het erom welke eigenschappen van de invoer je systematisch kunt benutten.

In deze module voer je procedures eerst met kleine gegevens met de hand uit. Daarna vergelijk je ze met een gekozen kosteneenheid. Voor zoeken is dat bijvoorbeeld het aantal bekeken elementen. Je houdt de voorwaarden erbij, zoals een actuele, oplopende volgorde. Als je die voorbereiding ook moet doen, neem je de kosten daarvan mee in het ontwerp. Zo kun je precies uitleggen wanneer een schijnbaar snellere techniek tijd bespaart en wanneer een eenvoudige scan beter bij het proces past.

{{ goals }}

{{ glossary }}
