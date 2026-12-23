## Van twee lengtes naar een kleinere opgave

Een producent van lespakketten wil twee koorden van 252 en 105 cm in even lange stukken knippen zonder rest. De lengte van ieder stuk moet een geheel aantal centimeters zijn. De grootste gemene deler, kortweg ggd, van de twee aantallen geeft de grootste mogelijke lengte. Je kunt beide lijsten met delers maken en de grootste gemeenschappelijke uitkomst aanwijzen. Er is ook een methode die met alleen het paar actuele lengtes werkt.

:::question Een proef op het idee
Je trekt 105 cm twee keer van 252 cm af en houdt 42 cm over. Stel dat een maat wel in 105 maar niet in 42 cm past. Kan die maat ook in 252 cm passen? Gebruik de samenstelling van 252 cm in je uitleg.
:::

Neem twee lengtes $a$ en $b$ met $b>0$. Als je zoveel mogelijk volledige stukken van lengte $b$ uit $a$ haalt, krijg je een geheel quotiënt $q$ en een rest $r$ met $0\le r<b$. De samenstelling is $a=qb+r$. Als een positieve maat $d$ zowel $a$ als $b$ deelt, deelt ze ook $r=a-qb$. En als $d$ zowel $b$ als $r$ deelt, deelt ze ook $a=qb+r$. De twee paar lengtes hebben dus dezelfde gemeenschappelijke delers. Dit behoud is de reden dat je de stap mag gebruiken. Ook een foutieve regel kan immers kleinere getallen produceren.

Deze reststap bundelt de herhaalde aftrekkingen tussen dezelfde twee lengtes. Een invoer met $a<b$ geeft $q=0$ en $r=a$. De eerste stap wisselt in dat geval de lengtes om. Dezelfde regel werkt dus ook wanneer de lengtes in omgekeerde volgorde zijn ingevoerd.

{{ exercises: 10-001, 10-002 }}

## Uitvoeren en stoppen

Je begint met positieve gehele lengtes. In een tussenstap kan de tweede lengte nul worden. Dan heeft elke deler van de eerste lengte ook nul als veelvoud en is de eerste lengte zelf de grootste gemeenschappelijke deler. Op dat moment hoef je geen deling meer te doen. Als je doorgaat terwijl de deler nul is, is de nieuwe rest niet gedefinieerd.

![Stroomdiagram voor het delen met rest](/images/technologie-en-informatica/m10-reststappen.svg "Bij elke terugkeer naar de test blijft de grootste gemene deler gelijk.")

Je kunt bijhouden hoe de invoer, de actuele toestand en de uitvoer elkaar opvolgen. De invoer blijft het oorspronkelijke paar. Het proces past een regel toe die steeds het actuele paar vervangt. Het laatste positieve getal is de uitvoer. In onderwijsnotatie kun je de stap als een gelijktijdige toewijzing schrijven. Daarmee bedoel je dat je beide nieuwe waarden met de oude waarden uitrekent.

~~~text
Ontvang de lengtes a en b
Zolang b groter is dan 0
    Bereken r als de rest bij deling van a door b
    Vervang (a, b) door (b, r)
Geef a terug
~~~

De tweede waarde gaat bij iedere doorgang strikt omlaag en blijft een niet-negatief geheel getal. Er zijn vanaf een gegeven beginwaarde maar eindig veel kleinere, niet-negatieve gehele getallen. Dat bewijst dat de stopvoorwaarde wordt bereikt. Je hebt nu twee afzonderlijke argumenten. De bewaarde eigenschap bewijst dat de uitkomst klopt wanneer je stopt. De grootte van de tweede waarde bewijst dat je ook daadwerkelijk stopt.

:::example Drie restdelingen
De koorden zijn 252 en 105 cm lang. We passen de reststap toe en tellen een deling waarbij de rest nul is mee.

| Actuele lengtes | Schrijf de eerste als veelvouden van de tweede en rest | Rest |
|---|---|---|
| 252 en 105 cm | $252=2\cdot105+42$ | 42 cm |
| 105 en 42 cm | $105=2\cdot42+21$ | 21 cm |
| 42 en 21 cm | $42=2\cdot21+0$ | 0 cm |

Bij het paar 21 en 0 cm stopt de procedure. De ggd is 21 cm. Uit de oorspronkelijke koorden haal je respectievelijk 12 en 5 stukken. De controlesom is per koord de stuklengte maal het aantal stukken. Het passende stuk kan nooit groter zijn dan 105 cm en de uitkomst ligt daar ruimschoots onder.
:::

{{ exercises: 10-003, 10-004 }}

## Controleren wat er onderweg gelijk blijft

Een eigenschap die bij iedere stap waar blijft, heet een invariant. In dit voorbeeld is de verzameling gemeenschappelijke delers van de actuele getallen steeds die van de invoer. De waarden zelf veranderen en mogen ook van plaats verwisselen. Als je in de procedure het verkeerde actuele getal overschrijft, kan precies dat onderscheid verloren gaan.

Stel dat je instructies opschrijft als ‘zet $a$ op $b$’ en daarna ‘zet $b$ op de rest van $a$ gedeeld door $b$’. In de tweede regel zijn de twee waarden dan al gelijk. De rest is altijd nul, ook wanneer de beginlengtes bijvoorbeeld 48 en 18 cm zijn. Je krijgt als uitvoer 18 cm. In een test kun je zien dat die maat niet in 48 cm past. Een afzonderlijke naam $r$ bewaart de oude rest totdat beide waarden klaar zijn om te worden vervangen.

Test verder een paar dat al een hele veelvoudverhouding heeft, zoals 63 en 21 cm. Daar moet het proces na één restdeling stoppen. Bij gelijke waarden moet hetzelfde gebeuren. Bij lengtes als 25 en 14 cm komt er uiteindelijk 1 cm uit. Een maat van 1 cm past in elk positief geheel aantal centimeters. Afzonderlijke testen laten zien welke soorten overgangen je hebt nagegaan, terwijl de invariant alle toegelaten invoer omvat.

{{ exercises: 10-005, 10-006 }}

## Afspreken wat één stap kost

Voor 252 en 105 cm telden we drie restdelingen. In een ontwerp waarin je met de hand losse stukken tegen elkaar legt, kan een aftrekking een passende kosteneenheid zijn. Voor grotere tabellen zou een computer eerder met getallen werken en is een telling per restdeling een bruikbaar begin. De twee tellingen beantwoorden elk een andere vraag. Schrijf erbij welke je gebruikt, vooral als je uitkomsten naast elkaar zet.

Een telling per restdeling behandelt elke restdeling als één handeling. Dan kun je voor een reeks paren volgen hoeveel van die handelingen nodig zijn. Voor een tijdschatting zou je ook moeten weten hoe groot de getallen zijn en hoe duur de gekozen rekenbewerking op je toestel is. Die scheiding tussen de route van een procedure en de kosten van haar uitvoering gebruiken we opnieuw bij zoeken en sorteren.

{{ exercises: 10-007 }}
