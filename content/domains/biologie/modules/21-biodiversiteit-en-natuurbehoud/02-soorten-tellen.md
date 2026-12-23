## Wanneer tellen genoeg zegt

Bij een ochtendtelling langs een denkbeeldige plas noteert een waarnemer 80 kokmeeuwen, 10 wilde eenden, 5 meerkoeten en 5 kuifeenden. Aan een tweede plas zijn van elk van die vier soorten 25 vogels genoteerd. Beide lijsten tellen honderd dieren en vier soorten. Toch beschrijven ze verschillende vogelgroepen. Eén soort vertegenwoordigt aan de eerste plas het grootste deel van de waarnemingen. Aan de tweede plas zie je een veel gelijkmatiger verdeling over de soorten.

:::question Een vogel op de lijst
Je kiest uit beide lijsten één vogel met gelijke kans per genoteerd individu. Op welke lijst kun je de soort van die vogel makkelijker raden? Wat vertelt je antwoord dat je uit het aantal soorten alleen niet kon afleiden?
:::

**Waargenomen soortenrijkdom** is het aantal verschillende soorten dat je aantrof. Je telt elke soort eenmaal. Die maat is geschikt als je bijvoorbeeld wilt weten of drie doelsoorten samen in een terrein aanwezig zijn of de lokale soortenlijst wilt opbouwen. **Gelijkmatigheid** beschrijft hoe dicht de aantallen per soort bij elkaar liggen. Beide grootheden beantwoorden een andere vraag. Twee gebieden kunnen in rijkdom verschillen én een andere verdeling van veel en weinig getelde soorten laten zien. Bij een vergelijking helpt het om eerst beide onderdelen uit de telling te halen.

:::example Van aantallen naar aandelen
Aan de eerste plas bedraagt het aandeel kokmeeuwen 80 gedeeld door 100, dus 0,80 of 80%. De drie andere aandelen zijn 0,10, 0,05 en 0,05. Samen zijn ze 1. Aan de tweede plas is elk aandeel 0,25. Daarmee kun je de verdeling ook vergelijken als het totaal van een tweede telling bijvoorbeeld 200 dieren bedraagt. Bij 50 dieren per soort blijft elk tweede aandeel 0,25. Het gelijke aandeel vertelt je over de verdeling. Het zegt niets over het verschil van honderd getelde dieren.
:::

{{ exercises: 21-001, 21-002 }}

## Twee trekkingen uit dezelfde telling

Je kunt de verdeling samenvatten met een gedachte-experiment. Maak voor ieder genoteerd individu één kaartje met zijn soortnaam. Trek een kaartje, lees het, leg het terug en schud opnieuw. Kies daarna weer willekeurig een kaartje. Voor een soort met aandeel $p$ is de kans op die soort bij de eerste trekking $p$, en bij de tweede opnieuw $p$. De kans op tweemaal die soort is dus $p^2$. De mogelijke paren met dezelfde soort sluiten elkaar uit. Hun kansen kun je optellen.

Met $p_i$ als aandeel van soort $i$ schrijf je de kans op verschillende soorten als de **Gini-Simpsonindex**.

$$
D = 1 - \sum_i p_i^2
$$

De waarde is een kans en heeft geen eenheid. Bij één soort is dezelfde soort in beide trekkingen zeker en is $D$ gelijk aan 0. Bij vier even talrijke soorten is de kans op dezelfde soort 0,25 en is $D$ gelijk aan 0,75. Dit is voor vier soorten de grootste waarde. Als een soort een groter aandeel krijgt ten koste van een al schaarse soort, gaan de kansen op gelijke paren samen omhoog. Bij zeer veel soorten met ongeveer gelijke aandelen kan $D$ dicht bij 1 komen. In publicaties kom je onder de naam Simpsonindex ook de concentratie $\sum_i p_i^2$ tegen. Kijk daarom welke formule de auteur gebruikt.

:::example Vier soorten verdelen over honderd vogels
Een derde fictieve plas heeft 50 wilde eenden, 20 meerkoeten, 20 kuifeenden en 10 kokmeeuwen. Deel elk aantal door 100. Bereken dan afzonderlijk $0{,}50^2=0{,}25$, $0{,}20^2=0{,}04$ en $0{,}10^2=0{,}01$. Het aandeel 0,20 hoort bij twee soorten en telt dus tweemaal. De kans op gelijke soorten is 0,34. Daaruit volgt $D=0{,}66$. In het model komt bij ongeveer 66 op de 100 paren twee verschillende soorten uit de bus.
:::

De index beschrijft de verdeling op de lijst. Een reeks trekkingen uit de kaartjes levert op zichzelf geen nieuwe veldwaarnemingen op.

Vergelijk twee fictieve tellingen van elk 100 vogels. Bij de eerste zijn de vier soorten even talrijk. Bij de tweede komt soort A zeventig keer voor en de overige soorten elk tien keer. Bedenk vooraf bij welke telling twee willekeurige waarnemingen vaker van dezelfde soort zijn.

{{ widget: species-diversity }}

Zet het aandeel van A op 70%. De soortenrijkdom blijft vier. De kans op twee verschillende soorten bij twee onafhankelijke trekkingen met teruglegging daalt van 75% naar 48%. De kans op twee keer dezelfde soort is nu $0{,}70^2+3\cdot0{,}10^2=0{,}52$. Schuif verder tot 100%. Bij elke stap krijgt soort A er drie waarnemingen bij en verliezen de andere soorten er elk één. Waarom valt de soortenrijkdom in dit model pas bij de laatste stap terug naar één?

{{ exercises: 21-006, 21-007 }}

## Wat komt op je lijst terecht?

In een open plas kun je veel vogels in één oogopslag zien. Aan een dicht begroeide rietkraag merk je dieren eerder op door geluid. Tijdstip, zicht, roepactiviteit en ervaring van de waarnemer beïnvloeden de **detectiekans**. Een waarde nul voor een soort kan echte afwezigheid betekenen, of een gemiste soort tijdens het bezoek. Wie de open plas langer bezoekt, heeft bovendien meer tijd om schaarse bezoekers op te merken. Zelfs een zuiver verschil in zoekduur kan dus een verschil in waargenomen rijkdom opleveren.

Baken eerst af wat je meet. Wil je vogels tellen die het water en de oever gebruiken, schrijf dan vooraf op of een overvliegende groep meetelt. Kies vergelijkbare telvakken en zoekduur. Verdeel de bezoeken over dezelfde kalenderperiode en vergelijkbare weersomstandigheden. Herhaal de bezoeken. Gebruik de herhalingen om te kijken welke soorten vaak bij een enkel bezoek ontbreken. Wie meerdere bezoeken samenvoegt voor een rijkdomlijst, telt een terugkerende soort maar één keer. Voor aantallen per bezoek leg je juist vast welke waarnemingen tegelijk zijn gedaan en hoe je dubbele tellingen voorkomt.

:::example Dezelfde lijst op verschillende inspanning
Een botanisch team doorzoekt twee fictieve graslanden met even grote, aselect gekozen proefvlakken. In het eerste grasland vindt het team 13 soorten in de eerste vier vlakken en 19 na acht vlakken. In het tweede grasland vindt het team 15 in vier vlakken. Een vergelijking van 19 met 15 mengt rijkdom met het aantal onderzochte vlakken. Na vier vlakken heeft het tweede terrein in deze bemonstering juist twee soorten meer. Met meer vlakken en herhaalde steekproeven kan het team nagaan of dat verschil aanhoudt. Ook de ligging van de vier eerste vlakken kan toeval hebben gebracht.
:::

{{ exercises: 21-003, 21-004, 21-005 }}

## De identiteit van soorten bewaren

Een diversiteitsindex vat verschillende lijsten samen in hetzelfde getal. Vervang je in een lijst van vier even talrijke vogelsoorten alle namen door vier andere, dan blijft $D$ gelijk. Voor het beheer van een plas waar een bepaalde broedvogel achteruitgaat, blijven de soortnamen en aantallen dus nodig. Dat geldt ook als je wilt weten of verscheidene plassen samen uiteenlopende leefomstandigheden bieden. Een nieuwe lijst die meer op alle omringende plassen lijkt, kan regionaal minder toevoegen terwijl lokaal evenveel soorten worden gezien.

Een inventarisatie kan ook met bedekkingspercentages werken in plaats van aantallen individuen. In een proefvlak met kruipende kruiden is soms moeilijk vast te stellen waar het ene individu ophoudt en het volgende begint. Dan helpt het om volgens een vast protocol het door iedere soort bedekte oppervlak te ramen. Schrijf erbij welke gegevens je als aandelen gebruikt en wat je getal voorstelt. Wanneer plantenlagen overlappen, kunnen de afzonderlijke bedekkingen optellen tot meer dan 100%. Om met zo'n verdeling te rekenen moet je de bedekkingen eerst delen door de som van alle meegetelde bedekkingen. De kansinterpretatie heeft dan betrekking op trekkingen uit die genormaliseerde gewichten.
