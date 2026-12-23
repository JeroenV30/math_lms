## Van een byte naar een schriftteken

Een computer die tekst uit een bestand haalt, begint met een rij bytes. De lezer moet weten waar een teken begint, welke bytes erbij horen en welk teken hun waarde vertegenwoordigt. ASCII vereenvoudigt die opgave door één 7-bits code per teken te gebruiken. De code voor de hoofdletter A is 65, maar de code voor het gedrukte cijfer 5 is 53. Bij gebruik als tekst kun je dus de getalswaarde van de byte niet gelijkstellen aan de hoeveelheid die het weergegeven cijfer aanduidt.

:::question Een cijfer uit een registratie
Een medewerker leest een veld met het teken 5. Een programma meldt dat het veld de waarde 53 heeft. Wanneer kunnen beide lezingen juist zijn, en op welk moment wordt 5 pas gebruikt als het getal waarmee je rekent?
:::

In gewone tekst stelt het betreffende patroon een cijferteken voor. Een programma dat een formulier leest, moet dit teken omzetten naar een hoeveelheid om ermee te rekenen. Stel dat bij verkoop de tekens 5 en 3 naast elkaar staan. Dan moeten beide cijfers worden opgezocht en moet het programma volgens het tientallig stelsel één hoeveelheid vormen. De eerste decodeerstap levert de tekst 53. De tweede stap maakt daar drie eenheden en vijf tientallen van. Als de tekst in een klantnummer staat, kan hetzelfde programma juist besluiten de twee tekens te bewaren. Een voorloopnul in een nummer kan betekenis hebben, ook als zij in de schrijfwijze van een hoeveelheid weg zou mogen.

{{ exercises: 07-009, 07-010 }}

## Unicode en UTF-8

Veel schrijfsystemen passen niet in de ASCII-tabel. Unicode geeft tekens een afgesproken nummer, een *codepunt*. UTF-8 legt vast hoe zulke codepunten als bytes worden opgeslagen. Codepunten in het ASCII-bereik krijgen in UTF-8 dezelfde byte als onder ASCII. Voor andere codepunten gebruikt UTF-8 twee, drie of vier bytes. De beginbyte geeft aan hoeveel bytes het codepunt inneemt. Vervolgbytes zijn aan een apart beginpatroon te herkennen. De lezer kan zo van links naar rechts codepunten uit dezelfde rij bytes halen.

:::example Vier codepunten en vijf bytes
Een invoerveld bevat letterlijk de drie codepunten van de tekst Aap, gevolgd door één vooraf samengesteld codepunt voor é. Voor A, a en p neemt UTF-8 elk één byte. Voor é, met codepunt U+00E9, neemt UTF-8 twee bytes, C3 A9. De tekst Aapé heeft zo een inhoud van vijf bytes. Bekijk alleen de laatste drie codepunten, apé, en je houdt vier bytes over. Een veld dat ruimte heeft voor vier bytes past dus wel die laatste drie codepunten maar alleen de eerste drie van de oorspronkelijke tekst. Knippen na precies vier bytes van Aapé zou een onvolledige é achterlaten.
:::

Een letter op het scherm kan soms uit meerdere codepunten worden gevormd. Zo kan é ook worden opgebouwd uit e en een apart accentteken. Voor de lezer zien beide er doorgaans gelijk uit, terwijl de reeks codepunten en het aantal bytes kunnen verschillen. Bij een limiet moet je daarom expliciet zeggen wat je telt. Een schijfreserve druk je uit in bytes. Bij een zichtbaar teken dat de gebruiker in één keer kan wissen, wil je vaak een eenheid die aansluit bij wat iemand op het scherm ziet. Bij uitwisseling kan het daarnaast nodig zijn om af te spreken welke schrijfvorm je kiest voor gelijkwaardige reeksen.

{{ exercises: 07-011, 07-012 }}

## Een raster vastleggen

Een rasterafbeelding beschrijft een rechthoek van pixels. De lezer moet weten hoeveel pixels een rij bevat, hoeveel rijen er zijn, hoe de rijen zijn geordend en wat ieder pixelpatroon betekent. Neem twaalf codes en een lezer die linksboven begint en iedere rij van links naar rechts voltooit. Bij een breedte van vier krijg je drie rijen. Bij een breedte van drie krijg je vier rijen. De byte-inhoud kan in beide gevallen gelijk blijven terwijl een diagonaal in het ene raster in een grillige lijn in het andere raster verandert.

Voor een kaart waarop één van twee toestanden per cel verschijnt, is één bit per pixel voldoende. Een eenvoudig grijswaardenbeeld kan acht bits per pixel gebruiken. In een afgesproken lineaire schaal leveren de 256 patronen evenzoveel beschikbare codes voor donker tot licht. Bij een palet kan datzelfde bitpatroon juist verwijzen naar een kleur in een aparte tabel. Bij RGB bewaart men op veel systemen drie waarden per pixel, voor rood, groen en blauw. Met acht bits per kanaal is dat 24 bits, dus 3 bytes per pixel. Hoe die waarden precies als licht worden weergegeven, hangt ook af van de gebruikte kleurruimte en het scherm. Voor de ruimteberekening volstaat hier de indeling in drie waarden van acht bits.

{{ exercises: 07-013, 07-014 }}

## De gegevensruimte ramen

Een fabrikant geeft de afmetingen van een sensor in pixels. Daardoor kun je het ruimtebeslag van de ruwe meetwaarden berekenen. Vermenigvuldig de afmetingen voor het aantal pixels en vermenigvuldig daarna met het aantal bits per pixel. In dit model zijn de bits aaneengesloten opgeslagen. Een echt bestand kan ook een kop met formaatbeschrijvingen en lege opvulbits bevatten, of de pixels gecomprimeerd opslaan. Als je een garantie wilt geven over bestandsgrootte, tellen die keuzes mee.

:::example Een foto in een werkbuffer
Een programma houdt een afbeelding van 320 bij 240 pixels in een werkbuffer. Het schrijft per pixel drie bytes voor RGB, zonder kop of opvulling. Het raster heeft $320\cdot240=76\,800$ pixels. Er zijn dus $76\,800\cdot3=230\,400$ bytes nodig. Verdeel het resultaat door 1.024 om 225 KiB te krijgen. Je kunt je berekening controleren door een grijswaardenbuffer met hetzelfde raster en één byte per pixel te nemen. Dan vraagt één buffer een derde van het berekende aantal bytes.
:::

Die werkbuffer en een bestand op schijf dienen verschillende doelen. De buffer is handig doordat je uit rij en kolom meteen kunt berekenen waar de pixel ligt. Voor een beschrijfbaar archiefbestand kan een andere indeling geschikter zijn. Schrijf je de ruwe bytes weg, dan moet de ontvanger alle leesregels nog op een andere manier kennen. Een formaat als PNG kan onder meer rasterafmetingen opnemen en beeldgegevens verliesloos comprimeren. Als je bestanden vergelijkt, is een kleinere bestandsgrootte daarom op zichzelf geen aanwijzing voor minder pixels.

{{ exercises: 07-015, 07-016 }}
