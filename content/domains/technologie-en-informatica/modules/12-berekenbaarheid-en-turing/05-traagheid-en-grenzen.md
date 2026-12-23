## Twee grenzen aan een toezegging

Een leerling heeft een programma dat een eindige kleurkaart doorloopt. Voor iedere van de vierhonderd posities doet het precies één kleurproef. Na de laatste proef sluit het af. Een tweede programma beweegt continu een stip langs een denkbeeldige strook zonder eindmarkering. Beide kunnen na dezelfde tijd nog bezig zijn. Toch is de reden verschillend: het eerste heeft een eindpunt dat nog niet bereikt kan zijn, en het tweede heeft volgens zijn regels geen eindpunt. Wie beide onder de aanduiding *te traag* onderbrengt, verliest het onderscheid dat bepaalt welke ingreep kan helpen.

:::question Een grotere machine kopen
Een simulator is zo langzaam dat hij per schooluur maar twaalf proeven kan afronden. De school kan zijn snelheid verdubbelen. Welke toezegging verandert: het aantal proeven per uur, de status van een uitvoering die blijft doorlopen, of allebei?
:::

Voor het eindige programma kunnen we de hoeveelheid werk bij het ontwerp afleiden. Stel dat een kleurproef een halve seconde duurt en dat we overige kosten weglaten. Vierhonderd proeven kosten dan 200 s. Bij een kwart seconde per proef daalt dat naar 100 s. Aan het aantal kleurproeven verandert niets. Verdubbel je de kaartoppervlakte bij even grote vakken, dan verdubbelt juist het aantal proeven. Deze vergelijkingen geven je een manier om een schaalvraag uiteen te leggen in de omvang van het werk en de snelheid waarmee je dat werk doet.

{{ exercises: 12-023, 12-024 }}

## Het precieze bereik van een meting

Als een werkjescanner na 30 s zonder resultaat stopt, zal een gebruiker willen weten of de route is afgebroken of dat het programma zijn eigen eindpunt heeft gemeld. De klok van de scanner meet de toegestane wachttijd. De stappenteller meet hoeveel gedrag je volgens het model hebt waargenomen. Bij gelijke tijd kunnen twee uitvoeringen door registratiekosten, verschillende toestellen of een andere simulatiemethode een verschillend aantal overgangen tonen. Een verslag dat het aantal modelstappen noemt is daarom beter vergelijkbaar, zolang de betrokken regeltabel en stapdefinitie gelijk blijven.

:::example Beoordelen onder een deadline
Een docent kan per inzending hoogstens 15 s toestaan en rekent met een vaste snelheid van 80 modelstappen per seconde. In dat model biedt het venster ruimte voor $15 \times 80 = 1200$ stappen. Bij een voorspeld einde in stap 1000 resteert ruimte voor 200 stappen. Als de snelheid in werkelijk gebruik onder 80 stappen per seconde kan komen, valt de berekende marge mogelijk weg. De docent kan dan de gebruikersgrens in seconden blijven hanteren en afzonderlijk rapporteren hoeveel modelstappen de uitvoering heeft opgeleverd.
:::

De eindgrens van deze meting is een ontwerpkeuze. Je kunt ruimere vensters toestaan voor een schoolopdracht die naar verwachting meer stappen vraagt. Je kunt ook zorg dragen dat elk experiment op hetzelfde aantal stappen wordt afgebroken. In beide gevallen blijft een waargenomen stop positief bewijs. Bij het uitblijven van een waargenomen stop maak je de meetgrens kenbaar, zodat de leerling weet of meer aandacht aan de code of een langere proef zinvol kan zijn.

{{ exercises: 12-025, 12-026 }}

## Een eindige verzameling configuraties

In een schoolpracticum kun je de band vastzetten op een eindig aantal vakjes. Leg ook vast wat er gebeurt als de kop over de grens zou gaan, bijvoorbeeld dat de machine dan stopt met een aparte randmelding. Als er $v$ vakjes, $a$ symbolen en $q$ actieve toestanden zijn, bestaan er per vak $a$ keuzes voor de inhoud. Voor de hele band zijn er dus $a^v$ mogelijke inhouden. De kop kan op $v$ plaatsen staan. Een bovengrens voor het aantal actieve configuraties is $qva^v$. Bereiken we zonder stop meer dan zoveel actieve configuraties, dan is er minstens één herhaling.

:::example Een harde grens met twee vakjes
Neem twee vakjes die elk blank of gemarkeerd kunnen zijn. Er zijn vier mogelijke banden: twee blanke vakjes, alleen links gemarkeerd, alleen rechts gemarkeerd of allebei gemarkeerd. Heb je daarnaast twee kopposities en drie actieve toestanden, dan krijg je $4 \times 2 \times 3 = 24$ actieve configuraties. Bij de 25e actieve configuratie moet een van de eerdere configuraties terugkomen. Omdat uit een complete configuratie deterministisch één vervolgstap volgt, gaat de machine dan eindeloos door. Daarmee geeft dit begrensde ontwerp een beslisbare versie van de stopvraag.
:::

Met meer bandvakjes komt per extra vak bij een alfabet van twee symbolen een verdubbeling van de mogelijke bandinhouden. Ook het aantal kopposities stijgt. Zelfs een beperkte stopvraag met een duidelijke beslismethode kan daardoor een onpraktisch hoge bovengrens krijgen. Het woord *beslisbaar* zegt iets over het bestaan van een methode met een einde. Hoe groot de kosten bij een bepaalde invoer kunnen uitvallen, vraagt een aparte analyse.

{{ exercises: 12-027 }}

## Een geval met een onbegrensde band

Denk opnieuw aan de machine die op een lege band steeds naar rechts gaat en nooit iets schrijft. Bij iedere stap staat de kop op een andere plaats. De toestand en de bandinhoud kunnen ongewijzigd blijven, maar de volledige configuratie herhaalt zich nooit. Voor deze machine volstaat een andere redenering: na elke stap staat de kop weer boven een leeg vak en is dezelfde rechtsregel uitvoerbaar. Er is nergens een regel die naar Stop gaat. De positie neemt steeds toe. Dat bewijs gebruikt de vorm van de transitietabel en de lege beginband.

De regel is illustratief voor ontwerpbeoordeling. Een herhaling van een complete configuratie bewijst eindeloos doorgaan in een deterministisch model. Of je die herhaling vindt, kan afhangen van de gekozen beperking. Een afleiding over wat tijdens iedere stap behouden blijft, bijvoorbeeld leegte rechts van de kop, kan een ander concreet geval afdekken. De algemene uitspraak uit de vorige les geeft je een reden om het bereik van iedere controle te benoemen. Een geldig bewijs voor een begrensd model en een bruikbare proef voor een ruimer model kunnen naast elkaar bestaan.

{{ exercises: 12-028 }}
