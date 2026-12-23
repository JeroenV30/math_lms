## Een oud vraagstuk over patronen

De Indiase traditie van de Sanskrietprosodie behandelt de vraag hoe je verspatronen systematisch kunt beschrijven. Een tekst die aan Piṅgala wordt toegeschreven, geeft regels voor ritmische patronen uit lange en korte lettergrepen. De precieze datering van Piṅgala is onzeker. Wiskundige Rachel Hall vermeldt verschillende plaatsingen in de laatste eeuwen v.Chr., met een vroeg zekere verwijzing uit de derde eeuw n.Chr. Interpretaties van de korte regels steunen mede op latere commentaren, waaronder die van Halāyudha.

Het vraagstuk voor een vast aantal lettergrepen is zorgvuldig afgebakend. Kies voor elke positie lang of kort en som de mogelijke patronen op. Eén positie geeft twee patronen. Voor twee posities ontstaan er vier. Je kunt vanuit de lijst met kortere patronen beginnen: gebruik elk korter patroon één keer met een extra lange lettergreep en één keer met een extra korte. Met drie posities zijn er daarmee acht patronen. Die procedure voorkomt dubbel tellen. Haal de laatste lettergreep van een gemaakt patroon af. Je vindt dan precies het kortere patroon waaruit het is opgebouwd, en de laatste lettergreep zegt uit welke van beide uitbreidingen het komt.

:::example Een moderne vertaling van de uitbreidingsregel
We willen alle patronen van drie posities en gebruiken `L` voor lang en `K` voor kort. Laat het patroon met nul posities de lege tekst zijn. Dat is één patroon. Iedere uitbreiding maakt per bestaand patroon twee nieuwe. De aantallen bij nul, één, twee en drie posities zijn dus 1, 2, 4 en 8 patronen.

```python
def patronen(lengte):
    if lengte == 0:
        return [""]
    korter = patronen(lengte - 1)
    lang = [patroon + "L" for patroon in korter]
    kort = [patroon + "K" for patroon in korter]
    return lang + kort

print(patronen(3))
```

De uitvoer bevat acht verschillende teksten van drie tekens. De regels tussen vierkante haken bouwen elk een lijst op, één element per patroon in `korter`. De keuze van de letters en de functie zijn modern. Het oudere idee is de systematische opbouw uit een voorafgaande uitbreiding.
:::

Deze bron past bij programmeren omdat je er het ontwerp van een procedure kunt onderzoeken. Je ziet een duidelijk basisgeval, een stap naar een grotere verzameling en een uitleg waarom elk resultaat eenmaal voorkomt. Tegelijk hoort de techniek bij een eigen praktijk van metriek en poëzie. De overeenkomst met een recursieve functie helpt de denkstappen zichtbaar te maken, zonder dat je de tekst een modern doel hoeft toe te schrijven.

## Een tabel voor een ontworpen machine

Het document uit de introductie richt zich op een andere praktijk. Menabrea beschreef Babbage' voorgestelde rekenmachine. Lovelace vertaalde zijn tekst en voegde aantekeningen toe. In aantekening G maakt ze een voorbeeld op schaal van het ontwerp. De kolommen geven onder meer aan met welke waarden een bewerking werkt en waar een resultaat wordt gezet. De tabel biedt daardoor een manier om een lange berekening te overzien als een reeks lokale wijzigingen.

Een programmeur van nu kan hetzelfde doen met een spoortabel waarin bij iedere stap staat welke waarden veranderd zijn. Het doel van zo'n overzicht is controleerbaarheid. Twee mensen hoeven de volledige reeks niet tegelijk te overzien. Ze kunnen op één bewerking nagaan welke waarden beschikbaar moeten zijn, en vervolgens volgen waar het resultaat later wordt gebruikt. Lovelace' uitvoerige voorbeeld diende om mogelijkheden van de machine toe te lichten. Voor een lezer van het tijdschrift maakte de documentatie dus deel uit van wat er aan het ontwerp beoordeeld kon worden.

## Symbolen verwerken met Lisp

In april 1960 publiceerde John McCarthy een artikel over recursieve functies voor symbolische expressies. Het artikel beschrijft de grondslagen van Lisp, een programmeersysteem dat onder meer op de IBM 704 werd gebruikt. Onderzoekers wilden uitdrukkingen met onderlinge structuur manipuleren. Een uitdrukking kon elementen bevatten die zelf weer uitdrukkingen waren. Dan wordt de vraag welke bewerkingen je voor alle onderdelen op dezelfde manier kunt beschrijven.

Denk aan een formule die twee termen optelt. Een term kan onmiddellijk één getal zijn. Hij kan ook opnieuw een optelling bevatten. Voor een programma dat een formule verwerkt, is het nuttig dat de vorm van een samengestelde uitdrukking expliciet bewaard blijft. Daardoor kun je dezelfde functie op de grotere formule en de daarin opgenomen stukken toepassen. In de boomles werkte dat vergelijkbaar: tel de huidige knoop, vraag de telling voor de kinderen en combineer de resultaten. De vorm van de gegevens maakt begrijpelijk waarom recursie op die plek een leesbare oplossing is.

## Programmeertaal als werkafspraak

Guido van Rossum begon eind 1989 bij het Centrum Wiskunde & Informatica in Amsterdam met Python. Hij beschrijft hoe zijn ervaring met de taal ABC meeliep in het ontwerp. Volgens het CWI was er in 1990 een eerste werkende versie en verscheen de eerste openbare versie op 20 februari 1991. Dat een programma in Python op een bepaalde manier is geschreven, volgt voor een deel uit afspraken van de taal. Denk aan inspringing om aan te geven welke regels bij een lus horen, of aan een lijsttype met een eigen operatie om een element achteraan toe te voegen.

Het algemenere ontwerp kan behouden blijven wanneer je de taal verandert. Een telling per bak heeft in elke versie een beginvoorraad en een regel voor het bijwerken van de stand. De precieze spelling van de toekenning, de vorm van de lus of de werking van lijstkopieën kunnen verschillen. Een korte pseudocode en kleine testgevallen maken het mogelijk om de bedoelde berekening opnieuw uit te drukken. Wie alleen een voorbeeld van de syntaxis bewaart, kan zo'n overdracht moeizamer vinden dan wie ook opschrijft welke uitkomst bij een lege invoer hoort.

De bronnen in deze les laten verschillende manieren zien om een procedure begrijpelijk te maken. In de Sanskrietprosodie konden korte regels worden uitgelegd en toegepast binnen een traditie van ritmische analyse. Lovelace gebruikte een gedrukte tabel bij een machineontwerp. McCarthy beschreef functies over symbolische uitdrukkingen en hun uitvoering op een computer. Bij Python maken taalregels en aangeleverde gegevensstructuren veel praktische keuzes vooraf. Voor elk geval kun je precies vragen wat iemand als invoer moet kennen, hoe de tussenstappen te volgen zijn en welke eigenschap na afloop moet gelden.

## Bronnen

- Piṅgala en de uitbreiding van metra in Rachel W. Hall, [*Math for Poets and Drummers*](https://sanskrit.uohyd.ac.in/Algorithms_in_Ancient_India/Material/mathforpoets.pdf), gehost door de University of Hyderabad.
- Ada Lovelace, [*Notes* bij Menabrea's beschrijving van de Analytical Engine](https://galileo.ou.edu/exhibits/notes.html), bibliografische beschrijving door de University of Oklahoma. Zie ook het [gescande deel van *Scientific Memoirs*](https://archive.org/details/scientificmemoir03memo) en het [collectieverwijzende bijschrift bij Daubeny 90](https://www.kunstverein-muenchen.de/media/pages/programm/ausstellungen/rueckblick/2024/key-operators/520157472e-1739293622/km_keyoperators_booklet.pdf#page=9).
- John McCarthy, [*Recursive Functions of Symbolic Expressions and Their Computation by Machine*](https://www-formal.stanford.edu/jmc/recursive.html), persoonlijke archiefkopie bij Stanford.
- Centrum Wiskunde & Informatica, [*25 Years of Python at CWI*](https://www.cwi.nl/en/news/25-years-of-python-at-cwi/), en Guido van Rossum, [*Personal History, part 1: CWI*](https://gvanrossum.github.io/python-history/personal-history-part-1-cwi.html).
- Python Software Foundation, [functies en besturingsstructuren](https://docs.python.org/3/tutorial/controlflow.html) en [datastructuren in Python](https://docs.python.org/3/tutorial/datastructures.html).
