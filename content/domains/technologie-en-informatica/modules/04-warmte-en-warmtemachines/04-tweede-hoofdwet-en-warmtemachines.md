## Twee richtingen in dezelfde boekhouding

Zet een metalen plaat van 80 °C tegen een plaat van 20 °C aan en isoleer de opstelling naar buiten. Als de hete plaat 100 J afstaat en de koude plaat 100 J opneemt, is de totale verandering van energie nul. Schrijf je dezelfde getallen met omgekeerde rollen, dan blijft de som ook nul. In de praktijk zie je spontaan de eerste richting. Tijdens het contact koelt de hete plaat af en warmt de koude plaat op tot het temperatuurverschil verdwijnt.

:::question Een warm reservoir en een as
Ontwerp op papier een stilstaande doos met één warm reservoir en een as eraan. De doos neemt per omwenteling 200 J aan warmte op en levert 200 J als arbeid. Waarom kan de eerste hoofdwet deze claim niet afwijzen? Welke eigenschap moet je daarna onderzoeken om te weten of zo'n machine kan blijven draaien?
:::

Dit verschil tussen boekhoudkundig passend en fysisch mogelijk is het werkterrein van de tweede hoofdwet. Ze beperkt welke veranderingen samen kunnen optreden. Warmte kan door een temperatuurverschil vanzelf naar de koude kant gaan. Wil je energie juist uit die koudere kant naar een warmere plek brengen, dan moet er elders ook iets veranderen. Bij een gewone compressiekoelkast levert een elektromotor arbeid aan de compressor. Achter de koelkast wordt dan zowel de opgenomen warmte als de toegevoerde arbeid uiteindelijk als warmte afgevoerd.

{{ exercises: 04-013, 04-014 }}

## Waarom het volledige rondje telt

Stel dat een gas in een cilinder langzaam uitzet bij een vaste temperatuur. Voor een ideaal gas hangt de inwendige energie alleen van de temperatuur af. Ontvangt dit gas 200 J warmte terwijl het uitzet en blijft zijn temperatuur gelijk, dan levert het tijdens die uitzetting 200 J arbeid. Het gas heeft aan het einde wel een ander volume. Als je het voor een herhaling moet terugbrengen naar zijn uitgangstoestand, horen de overdrachten tijdens die terugkeer bij dezelfde balans.

:::definition De tweede hoofdwet voor een cyclische motor
Een apparaat dat cyclisch werkt kan niet als enig effect warmte aan één reservoir onttrekken en een even grote hoeveelheid netto arbeid leveren. Een verandering die het apparaat achterlaat in een andere toestand valt buiten die voorwaarde. Voor de warmtemachine in ons model met twee reservoirs betekent de tweede hoofdwet dat ze tijdens iedere cyclus warmte afgeeft aan de koude kant.
:::

Een **reservoir** is hier een geïdealiseerde warmtebron of warmteafvoer waarvan de temperatuur praktisch gelijk blijft wanneer die warmte opneemt of afgeeft. Een groot meer kan voor een korte proef een behoorlijk model voor de koude kant zijn. Een kleine geïsoleerde bak koelwater warmt merkbaar op en krijgt per cyclus een andere temperatuur. Dan is de berekening met één vaste koele temperatuur alleen bruikbaar voor een korte periode of als eerste benadering. In een ontwerp beschrijf je daarom hoe een koele stroom wordt aangevoerd of hoe de installatie warmte aan de omgeving kwijtraakt.

{{ exercises: 04-015, 04-016 }}

## Warmte afstaan heeft een functie

Denk weer aan de cilinder van Newcomen. Als je alleen het koude sproeiwater weglaat, daalt de druk onder de zuiger minder sterk. De buitenlucht kan dan veel minder netto kracht op de zuiger uitoefenen. De warmteafvoer vormt een schakel in de werking. Dat blijft waar wanneer je haar vorm verandert. Met een afzonderlijke condensor kan de stoom op een andere plek afkoelen en vloeibaar worden, terwijl de werkcilinder beter op temperatuur blijft. Watt maakte precies die ruimtelijke scheiding tot onderdeel van zijn ontwerp.

:::example Van een mechanische verbetering naar een thermische verklaring
Twee motoren draaien tussen dezelfde hete bron en dezelfde koude omgeving. De eerste heeft een stroef lager. De tweede geeft na vervanging van dat lager meer asarbeid bij dezelfde warmtetoevoer. De hogere netto mechanische uitvoer moet volgens de eerste hoofdwet samengaan met minder netto energieafvoer via andere routes, zolang er geen energieopslag is. In een eenvoudige proef kan bijvoorbeeld minder wrijvingswarmte naar de omgeving gaan. De condensor blijft ook in de verbeterde motor warmte moeten afstaan. De lagervervanging verkleint een technisch verlies, terwijl de noodzaak van warmteafvoer volgt uit de tweede hoofdwet.
:::

Je kunt hetzelfde onderscheid zien bij warmte die dwars door de behuizing naar buiten lekt. Die overdracht draagt niet bij aan de aandrijving. Een warmteschild of isolatie kan de omweg verkleinen. Probeer je daarentegen de bedoelde warmteafvoer aan de koude kant weg te isoleren, dan warmt dat deel van de installatie op. Uiteindelijk verklein je het temperatuurverschil dat je juist nodig had. Stel dus altijd vast of je een sluiproute wilt beperken of een gewenste overdracht wilt verbeteren.

{{ exercises: 04-017, 04-018 }}

## Omkeerbaarheid als vergelijkingspunt

Een ideaal omkeerbaar proces is een grensgeval. Je zou de richting ervan kunnen omkeren zonder dat ergens een verandering achterblijft wanneer je toestand, warmteoverdrachten en arbeidsoverdracht samen terugdraait. Wrijving maakt dat onmogelijk. Een as met een stroef lager verwarmt de omgeving. Draai je daarna de as op dezelfde wijze terug, dan veroorzaakt het lager opnieuw wrijving. Ook warmtestroom over een eindig temperatuurverschil is onomkeerbaar. In de omkeerbare benadering liggen de temperaturen aan weerszijden van het contact tijdens warmteoverdracht oneindig dicht bij elkaar, zodat een omgekeerde overdracht denkbaar is met een infinitesimale verandering.

Daarmee krijg je een referentie voor ontwerpen. Op een eindig warmtewisselend oppervlak heb je bij een gegeven materiaal een temperatuurverschil nodig om met bruikbare snelheid warmte over te dragen. Verklein je dat verschil terwijl je de tijd en het oppervlak gelijk houdt, dan gaat er minder warmte doorheen. Je kunt extra oppervlak gebruiken of de cyclus vertragen. Het ideale rendement geeft daarom geen voorschrift voor hoeveel arbeid je per seconde uit een motor krijgt. Een fabrikant moet daar ontwerpkeuzes over oppervlak, doorstroming, materiaal en snelheid aan toevoegen.

Een handig hulpmiddel is **entropie**, een toestandsgrootheid die je kunt gebruiken om de richting van mogelijke veranderingen bij te houden. Voor een reservoir bij vaste absolute temperatuur $T$ verandert de entropie met de hoeveelheid warmte die het ontvangt gedeeld door $T$. Geeft het warmte weg, dan daalt zijn entropie met dezelfde berekening. Entropie van het geheel mag bij een spontaan of technisch proces niet afnemen. Bij een ideaal omkeerbaar proces blijft ze gelijk. Deze regel krijgt in de volgende les een directe technische betekenis. Hij stelt een ondergrens aan de warmtestroom naar de koude kant en dus een bovengrens aan de arbeid uit dezelfde warmtetoevoer.
