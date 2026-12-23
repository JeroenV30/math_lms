## Een signaal in de tijd meten

Een microfoon zet veranderingen van de luchtdruk om in een elektrisch signaal. Om een digitale opname te maken, meet een omzetter dat signaal op vaste tijdstippen. Elk meetresultaat heet een sample. Denk aan de punten die je tekent als je de stand van een waterpeil op elk heel uur noteert. Een opnameapparaat kan tienduizenden punten per seconde registreren omdat het signaal van geluid veel sneller verandert dan het waterpeil. Per kanaal houdt het systeem één rij waarden bij. Een stereo-opname heeft twee kanalen die bijvoorbeeld verschillende microfoons volgen.

:::question Een stil signaal?
Je meet een periodiek signaal iedere keer precies op het moment dat het door nul gaat. Alle meetwaarden zijn nul. Wat kun je uit die rij zelf afleiden over het gedrag van het signaal tussen twee metingen?
:::

Bij bemonstering kunnen verschillende signalen dezelfde rij opleveren. Als een sinus precies evenveel trillingen per seconde maakt als de omzetter metingen doet, komt elke meting op hetzelfde punt van de trilling uit. Dan wordt de rij constant. De meetrij bevat te weinig informatie om alleen uit die punten te bepalen dat het oorspronkelijke signaal trilde. Bij sommige te hoge frequenties lijkt de rij juist een andere, lagere trilling te beschrijven. Dat verschijnsel heet *aliasing*.

{{ exercises: 07-017, 07-018 }}

## Samplefrequentie en bitdiepte

De samplefrequentie telt het aantal meetmomenten per seconde. Onder ideale voorwaarden kan een signaal met alleen frequenties beneden de helft van de samplefrequentie uit zijn exact gemeten waarden worden teruggewonnen. Een opnameapparaat gebruikt daarom vóór de omzetting doorgaans een filter dat hoge frequenties voldoende onderdrukt. Je houdt in een ontwerp speelruimte tussen de gewenste hoogste frequentie en de theoretische grens. Een echt filter gaat immers geleidelijk over van doorlaten naar onderdrukken. Als je in een digitale opname de samplefrequentie later verlaagt, moet het signaal ook vóór die stap passend worden gefilterd.

De gemeten hoogte heeft weer een andere grens. Stel dat een meetinstrument zijn volledige bereik op een rij van 256 gelijkmatig verdeelde niveaus afbeeldt. Het kiest het dichtstbijzijnde toegestane niveau en slaat de code daarvan op. Die afronding heet *kwantisatie*. Met acht bits zijn er $2^8=256$ niveaus. Met negen bits zijn het er 512. Houd je hetzelfde fysieke meetbereik, dan liggen de niveaus bij negen bits dichter bij elkaar. Als het ingangssignaal buiten het meetbereik valt, kan de omzetter de bijbehorende waarde niet vastleggen. Hij kan in dat geval bijvoorbeeld de uiterste code opslaan, waardoor de top van een golf wordt afgeplat. Meer bits leveren bij hetzelfde ingestelde bereik fijnere stappen, terwijl het bereik zelf gelijk blijft.

:::example Twee wijzigingen gereedzetten
Een installatie neemt één audiokanaal op met 16.000 samples per seconde en 8 bits per sample. De ontwerper wil kleine verschillen in hoogte nauwkeuriger meten en houdt hetzelfde toegestane bereik. Met een diepte van 16 bits heeft dat bereik 65.536 codes in plaats van 256. Het aantal samples per seconde kan gelijk blijven. Een tweede voorstel verdubbelt juist de samplefrequentie en laat het aantal bits per sample gelijk. Beide voorstellen verdubbelen de gegevenssnelheid. Alleen de verhoging van de samplefrequentie verhoogt de theoretische bovengrens van de frequenties in de opname.
:::

{{ exercises: 07-019, 07-020 }}

## Rekenen met de gegevensstroom

Bij lineaire PCM worden regelmatige metingen van het signaal in opeenvolgende binaire codes vastgelegd, met lineaire kwantisatie. Voor ongecomprimeerde PCM hangt de gegevenssnelheid af van het aantal kanalen, de samplefrequentie per kanaal en de bitdiepte. Het ligt voor de hand om eerst de gezamenlijke metingen per seconde te tellen. Vervolgens vermenigvuldig je die uitkomst met de bits per meting. In een formaat dat de codes steeds tot een groter aantal bits aanvult, gebruik je voor de opslag het aantal bits dat na het aanvullen echt wordt geschreven. Hier rekenen we met precies de gegeven bitdiepte en zonder opvulling of bestandskop.

:::example Dertig seconden stereo
Een recorder slaat 30 s op bij 48.000 samples per seconde per kanaal, met twee kanalen en 16 bit per sample. Per kanaal komt er per seconde $48\,000\cdot16$ bit bij. Met twee kanalen schrijft de recorder 1.536.000 bit/s. Delen door acht geeft 192.000 B/s, waarbij B voor byte staat. In 30 s schrijft de recorder zo 5.760.000 bytes of 5,76 MB, met 1 MB gelijk aan 1.000.000 bytes. Als je het tweede kanaal weglaat bij dezelfde instellingen, vraagt de opname precies de helft van die ruimte.
:::

{{ exercises: 07-021, 07-022 }}

## Het nut van een expliciet formaat

De ontvanger kan de rij PCM-codes pas afspelen als hij onder meer de samplefrequentie en het aantal kanalen kent. Speelt hij ze sneller af dan bij opname, dan duurt het signaal korter en verschuiven de toonhoogten omhoog. Verwart hij links en rechts, dan wisselen ruimtelijke aanwijzingen van kant. Een formaat kan ook vastleggen met welke byte je begint als één waarde twee bytes inneemt. Bij verwisseling van die bytes kunnen sommige luide codes juist in veel kleinere veranderen, of omgekeerd. Voor dit soort gevallen is de reeks leesafspraken even belangrijk als het aantal bits.

Kies je instellingen voor een gesprek, dan moet je de spraak kunnen verstaan in het verwachte lawaai. Bij een opname die later opnieuw onderzocht gaat worden, kan een opdrachtgever juist willen bewaren wat buiten de gebruikelijke spraakband valt. Als je de gegevensruimte opgeeft, kunnen anderen zien welke instellingen binnen hun apparatuur passen. Als je de gekozen representatie beschrijft, kunnen ze ook inschatten welke metingen later nog mogelijk zijn. Dat onderscheid is van belang bij omzetting naar een nieuw formaat. Een verliesloze omzetting kan alle vastgelegde meetwaarden behouden. Alleen de informatie die bij de opname in die waarden terechtkwam, is daarvoor beschikbaar.
