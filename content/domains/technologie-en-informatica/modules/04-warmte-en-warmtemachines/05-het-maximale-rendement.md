## Begin met de twee temperaturen

Een leverancier stelt dat zijn gesloten warmtemachine de helft van de toegevoerde warmte in netto asarbeid omzet. De hete kant blijft op 400 K en de koude op 300 K. Je kunt om een langdurige praktijktest vragen, maar er is een snellere controle. Als een ideaal omkeerbare machine tussen deze temperaturen die helft al niet haalt, kun je het voorstel onder die voorwaarden afwijzen.

:::question Welke bron biedt meer ruimte?
Neem twee motoren met dezelfde warmtetoevoer en dezelfde koude kant van 300 K. De hete kant is voor de een 500 K en voor de ander 750 K. Voorspel welke motor in principe meer arbeid kan leveren. Vergelijk ook de combinaties 600 K met 300 K en 900 K met 600 K. Beide hebben hetzelfde temperatuurverschil. Verwacht je eenzelfde bovengrens?
:::

Het maximum hoort bij een machine die cyclisch werkt en warmte uitsluitend uitwisselt met twee reservoirs die op vaste temperaturen blijven. Een Carnotcyclus is een omkeerbaar voorbeeld. In de ene stap neemt de machine bij de hete temperatuur warmte op. Dan daalt de temperatuur van het werkgas terwijl het zonder warmtestroom verder uitzet. Bij de koude temperatuur wordt warmte afgegeven tijdens compressie. Tot slot brengen arbeid en compressie zonder warmtestroom het gas terug naar de begintemperatuur en het beginvolume. In dat ideale model kan de energie die een gas tijdens zijn uitzetting levert opnieuw worden vergeleken met wat voor de terugkeer nodig is.

## Van warmteafvoer naar een bovengrens

Aan het einde van een volledige cyclus zijn de energie en de entropie van de machine terug op hun beginwaarde. Warmte $Q_h$ heeft het hete reservoir verlaten bij temperatuur $T_h$. De entropie van dat reservoir daalt met $Q_h/T_h$. Warmte $Q_c$ komt aan in het koude reservoir bij temperatuur $T_c$, waarvan de entropie stijgt met $Q_c/T_c$. In dit model verandert de mechanische last alleen doordat ze arbeid ontvangt. In de vergelijking hieronder moet de totale entropieverandering van de twee reservoirs minimaal nul zijn.

$$
\frac{Q_c}{T_c} \geq \frac{Q_h}{T_h}
$$

Bij omkeerbare werking zijn de twee veranderingen even groot. Dan is $Q_c$ zo klein als mogelijk bij die toevoer. Met de warmteafvoer in verhouding tot de warmtetoevoer volgt uit $W_{\text{net}}=Q_h-Q_c$ de bovengrens voor het rendement.

$$
\eta_{\max} = 1 - \frac{T_c}{T_h}
$$

Gebruik voor $T_h$ en $T_c$ altijd kelvin. Trek je van beide temperaturen hetzelfde getal af om ze op de Celsiusschaal te krijgen, dan blijft hun verschil gelijk en verandert hun verhouding. Zo is $300/600=0{,}5$ terwijl $26{,}85/326{,}85$ ongeveer 0,082 is. Als je met die laatste verhouding zou rekenen, zou dezelfde machine ten onrechte twee verschillende bovengrenzen krijgen.

:::example Een offerte bij 400 K en 300 K
De warme kant van de geoffreerde machine staat op 400 K en de koude op 300 K. Neem voor de vergelijking 800 J warmtetoevoer per cyclus. De minimaal af te voeren fractie is $300/400=0{,}75$, zodat de motor hooguit een fractie 0,25 of 25 % als netto arbeid levert. Bij 800 J is dat maximaal 200 J en gaat minstens 600 J naar de koude kant. De leverancier belooft 400 J. Controleer dat met de temperaturen en de gekozen systeemgrens. Er zou een andere temperatuurrandvoorwaarde of een extra energie-invoer nodig zijn om de genoemde arbeid bij die warmtetoevoer mogelijk te maken.
:::

{{ exercises: 04-019, 04-020 }}

## Voorspel en controleer met het model

De bediening gebruikt 1000 kJ toegevoerde warmte per cyclus. Kies eerst 600 K aan de warme kant en 300 K aan de koude kant. Voorspel bij die instellingen de maximale arbeid en minimale afvoer. Bereken vervolgens of een doelarbeid van 400 kJ theoretisch mogelijk is. Laat daarna de koude kant oplopen tot 420 K. Schrijf je voorspelling voor de maximale arbeid op voordat je die waarde instelt. In beide gevallen blijft de warmtetoevoer gelijk.

{{ widget: heat-engine }}

Bij 600 K en 300 K gaat in het omkeerbare grensgeval de helft van de 1000 kJ naar arbeid. Het maximale rendement is 50 %, de maximale arbeid is 500 kJ en de minimale afvoer is 500 kJ. Het doel van 400 kJ past binnen de grens. Bij 420 K moet ten minste $420/600=0{,}70$ van de toevoer als warmte worden afgevoerd. Het maximum is dan 30 %, ofwel 300 kJ. De afvoer is minstens 700 kJ en 400 kJ valt buiten de grens.

De schuifregelaars gaan in stappen van 10. De warme temperatuur loopt van 500 K tot en met 1000 K, de koude van 250 K tot en met 450 K en de doelarbeid van 10 kJ tot en met 1000 kJ. Vergelijk 600 K en 300 K met 700 K en 400 K. Beide paren vallen binnen de regelaars en verschillen 300 K. Het eerste geeft 50 %, het tweede ongeveer 42,9 %. Pas vervolgens alleen de doelarbeid aan. De rendementsgrens, maximale arbeid en minimale afvoer blijven gelijk. Alleen de vergelijking tussen doel en grens verandert.

{{ exercises: 04-021, 04-022 }}

## Van bovengrens naar ontwerpvoorwaarde

Als een eis 360 kJ netto arbeid bij 900 kJ warmtetoevoer noemt, heb je een rendement van 40 % nodig. De verhouding van de koude tot de hete temperatuur mag dan ten hoogste 0,60 zijn. Bij een vaste koude kant van 330 K kom je op een minimaal benodigde hete temperatuur van $330/0{,}60=550$ K. Die grens zou een omkeerbare machine precies halen. Voor een echte machine ontwerp je extra marge of je onderzoekt of de gevraagde arbeid ook op een andere manier kan worden geleverd.

De temperatuursverhouding maakt zichtbaar waarom een gelijke extra opwarming of afkoeling niet altijd even effectief is. Bij vaste hete temperatuur verlaagt een daling van de koude temperatuur de verhouding rechtstreeks. Verhoog je de hete temperatuur, dan verandert de noemer en hangt het effect af van waar je begint. De technisch beste ingreep moet je apart bepalen. Een lagere temperatuur kan meer koelwater of een groter koeloppervlak vragen. Een hogere temperatuur kan de keuze van afdichtingen, materialen en warmtewisselaars beperken. Stroomt een bron tijdens het afkoelen over een groot temperatuurbereik, dan geeft één vaste hete temperatuur slechts een benadering. Een hoge begintemperatuur gebruiken voor alle beschikbare warmte overschat dan doorgaans de mogelijke arbeid.

{{ exercises: 04-023, 04-024 }}

## Een hoge grens garandeert geen hoge opbrengst

Bij een motor tussen 700 K en 280 K is de grens 60 %. Ontvangt hij 600 kJ per cyclus en geeft hij werkelijk 420 kJ aan zijn koeling af, dan volgt uit de gemeten balans 180 kJ netto arbeid en een rendement van 30 %. De grens vertelt dat een betere omzetting in beginsel mogelijk is. Hoeveel je wint door een lager te vervangen, het drukverlies te beperken of de warmtewisselaar te vergroten kan pas uit een ontwerpanalyse en passende metingen blijken.

Wil je machines vergelijken, controleer eerst wat er gemeten is. Asarbeid is iets anders dan de elektrische energie die na de generator overblijft. Ook de hulpenergie van koeling en pompen kan bepalend zijn voor een installatie. Door de grenzen en omstandigheden te vermelden kun je een theoretische bovengrens zinvol naast een meting zetten én beslissen welk getal je bij je ontwerpvragen nodig hebt.
