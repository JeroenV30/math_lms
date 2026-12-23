## Een inspectiebeeld versturen

Ontwerp een bericht voor een apparaat dat doorgeeft welke cellen van een klein oppervlak beschadigd zijn. De meetkop heeft de beschadigde cellen al bepaald en levert telkens een raster van 16 bij 8 cellen. Het ontvangende programma moet de toestand van iedere cel exact reconstrueren. In dit practicum heb je per verzendpoging ruimte voor hooguit 160 bits. Er kunnen nul of één bits per poging omslaan. Beide apparaten kunnen via een afzonderlijk retourkanaal een nieuwe poging afspreken. Het stationnummer en een volgnummer hebben elk acht bits nodig. Neem aan dat beide apparaten vooraf weten waar een bericht begint en eindigt.

Schrijf op welke eisen het ontwerp blokkeren als het er niet aan voldoet. In dit geval moet elk mogelijk raster passen, ook een onregelmatig patroon. Exact herstel van het raster is verplicht voordat de ontvanger het resultaat gebruikt. Een nieuwe poging na afwijzing is toegestaan. Een korte gemiddelde lengte is een wens die je ondergeschikt kunt maken aan deze eisen. Leg ook vast welke onderdelen buiten de gegeven grens vallen. Het retourkanaal telt hier bijvoorbeeld niet mee in de 160 bits, maar de 16 bits voor het stationnummer en het volgnummer wel.

{{ exercises: 07-029, 07-030 }}

## Het ontwerp en zijn varianten

Gebruik voor het raster één bit per cel. Zet linksboven de cel met de eerste positie van de inhoud. Sluit elke rij af zodra zestien cellen zijn beschreven en begin telkens links aan de volgende rij. Zet eerst de twee bytes van de kop, met in iedere byte het grootste gewicht links. Voeg achter de rasterbits één bit toe voor even pariteit over de hele kop en het raster. De ontvanger vergelijkt de pariteit voordat hij een veld als betrouwbaar verwerkt. De volgcode helpt hem een tweede exemplaar van het laatst aanvaarde bericht te herkennen als de bevestiging verloren ging. Neem voor deze eenvoudige aanpak aan dat de zender steeds de bevestiging van één bericht afwacht voordat hij een volgend bericht stuurt.

![Blokschema met raster, omzetten naar bits, pariteit toevoegen, overdracht, controle en een eventueel verzoek om herhaling.](/images/technologie-en-informatica/m07-inspectiebericht.svg "Van meetraster naar geteste gegevens, met een afzonderlijk retourkanaal voor bevestigen of opnieuw proberen.")

:::example Drie ontwerpen vergeleken
De ruwe inhoud vraagt $16\cdot8=128$ bits. De kop maakt daarvan 144 bits. Bescherm de eerste variant met één pariteitsbit en je hebt 145 bits nodig. Iedere enkele omkering wordt gedetecteerd. Omdat een terugkanaal beschikbaar is, mag de ontvanger dan het hele bericht opnieuw vragen.

Een tweede variant herhaalt de 144 bits ieder driemaal. Die vraagt 432 bits en kan één omkering per drietal direct herstellen. De extra bescherming past buiten de grens van 160 bits. Kies voor de derde variant RLE met twee bytes per blok. Een raster dat vrijwel overal dezelfde waarde heeft, kan deze variant helpen. In het uiterste geval wisselen de toestanden op iedere volgende positie. Dan ontstaan 128 blokken. De inhoud gebruikt al $128\cdot16=2048$ bits, nog vóór de kop en pariteit. De eerste variant dekt beide harde eisen onder de opgegeven aannames.
:::

{{ exercises: 07-031, 07-032 }}

## Maak de leesregels en testgevallen concreet

Beschrijf eerst de kleinste eenheid die de lezer verwerkt. Als je in pseudocode de eerste zestien posities van een geldig bericht aan de kop toewijst, reserveer je de daaropvolgende 128 posities voor de cellen en de laatste positie voor pariteit. Lees vervolgens de rasterinhoud met rijen van zestien bits en wijs bij iedere positie aan welke fysieke cel erbij hoort. Een eenvoudige coördinaatcontrole gebruikt een testpatroon waarin alleen de eerste cel van de tweede rij aanstaat. Het signaal moet verschijnen in de zeventiende positie van de rasterinhoud. Ook een verkeerd gelezen breedte, zoals acht, is met dit patroon zichtbaar doordat het punt in de verkeerde rij terechtkomt.

Test een leeg raster en een raster waarin alle cellen beschadigd zijn. Controleer daarnaast een afwisselend patroon waarmee je verwisseling van nul en één of van beide uiteinden van een rij makkelijker ziet. Laat het programma voor een gekozen geldig bericht elke positie afzonderlijk omkeren, ook die van de kop en die van de controlebit. De ontvanger hoort bij alle 145 pogingen om herhaling te vragen. Maak ten slotte een test met twee omkeringen om de grens van de gekozen beveiliging zichtbaar te maken. Je kunt in het testrapport duidelijk maken dat de pariteitscontrole die invoer doorlaat en dat deze situatie buiten het opgegeven foutmodel valt.

## Verruim de opdracht

:::challenge Zonder retourkanaal en met een strikte grens
De ontvanger kan geen nieuwe poging vragen. In het volledige bericht kan hooguit één bit omslaan en de ontvanger moet die fout direct herstellen. Raster en kop vragen samen 144 inhoudsbits. Onderzoek of je de grens van 160 bits zou kunnen halen met controlebits die ieder een andere subset van de posities testen. Nummer de posities vanaf 1. Reserveer de machten van twee voor even-pariteitsbits. Laat elk controlebit alle posities testen waarvoor dat gewicht in het binaire positienummer aanstaat.

Bepaal hoeveel pariteitsbits je nodig hebt. Bedenk welke controles mislukken bij een fout op positie 37. Beschrijf hoe de ontvanger de positie uit de mislukte controles terugvindt en herstel kan uitvoeren. Neem ook het geval mee waarin de fout een controlebit zelf raakt.
:::

Met zeven controlebits kun je met hun uitslagen hooguit 128 combinaties onderscheiden, waaronder het geval zonder fout. Dat volstaat niet eens voor de 144 inhoudsposities. Acht controlebits geven 256 combinaties. Neem de posities 1 tot en met 152 en reserveer 1, 2, 4, 8, 16, 32, 64 en 128. Op de overige 144 posities staat de inhoud. De ontvanger telt de gewichten van de mislukte controles op. Bij positie 37 zijn dat 32, 4 en 1. Hij herstelt het bericht door positie 37 opnieuw om te keren. Als bijvoorbeeld alleen controlebit 16 omslaat, mislukt alleen de controle met gewicht 16 en wordt die positie hersteld. Bij uitkomst 0 blijft het bericht onder het aangenomen foutmodel ongewijzigd.

{{ exercise: 07-033 }}
