## Een gedeelde uitgang

In een fictief buurtarchief sturen twee balies scans naar een indexeerstation. De balies zitten elk aan een eigen ingang van een tussentoestel, dat één gezamenlijke uitgang heeft. De uitgang kan slechts één stroom tegelijk bedienen. Als de ene balie een lijvige scan wil sturen terwijl de andere een klein verzoek heeft, moet het toestel bepalen wie wanneer hulp krijgt. Met een gereserveerd circuit heeft een gebruiker een vooraf toegewezen deel van de capaciteit voor de duur van zijn sessie. Ook tijdens een pauze in het gesprek blijft die capaciteit in beginsel toegewezen. Dat kan goed passen bij een voortdurend gesprek dat steeds op het volgende woord wacht.

:::question De grote en de kleine verzending
Balie A begint honderd pagina's te verzenden. Een seconde later wil balie B één regel sturen. De lijn verzendt één pagina per seconde. Onder welke afspraak zou de kleine verzending door kunnen voordat alle honderd pagina's zijn verstuurd? Welke informatie heeft het indexeerstation dan nodig om de pagina's van A uit elkaar te houden?
:::

Bij **pakketschakeling** wordt de verzending verdeeld in afzonderlijk te behandelen eenheden. Elk pakket draagt een stukje van de inhoud, de **lading**, en extra gegevens die de deelnemers nodig hebben, de **header**. Een tussentoestel waar twee pakketten voor dezelfde uitgang tegelijk aankomen kan er één meteen versturen en het andere in een wachtrij zetten. Andere pakketten kunnen na een korte beurt worden tussengevoegd. Zo kan de beschikbare capaciteit door actieve gebruikers worden gedeeld. Het tussentoestel moet onthouden wat wacht, beslissen wie de volgende beurt krijgt en ruimte vrijhouden voor aankomend werk. Heeft zijn geheugen geen plek meer, dan kan het pakketten weggooien.

## Een rekeneenheid voor het pakket

Stel dat elk pakket maximaal $P$ byte lading heeft. Om een bericht van $M$ byte te verzenden deel je $M$ door $P$ en rond je naar boven af. Een bericht van precies 600 byte past in drie stukken van 200 byte. Bij 601 byte heb je voor de ene overgebleven byte een vierde pakket nodig. In ons model hoeft de lading van het laatste pakket niet te worden opgevuld. Gebruik voor $n$ pakketten met telkens $H$ byte header daarom $B=M+nH$ voor het verzonden aantal bytes. De vaste kosten groeien met het aantal stukken, ook voor een pakket met weinig lading.

:::example Een scan van 920 bytes
Een klein proefbericht is 920 byte lang. De verbinding gebruikt pakketten die maximaal 250 byte lading bevatten en steeds 20 byte header. We willen weten hoeveel bytes in totaal de verbinding passeren. Met drie stukken kunnen we maximaal 750 byte lading meenemen. Het vierde stuk bevat 170 byte. De vier headers voegen ieder 20 byte toe en kosten samen 80 byte. De totale lengte is $920+80=1000\ \text{byte}$.

Van de 1.000 verzonden bytes zijn er 920 nuttig voor de inhoud. Het aandeel nuttige bytes is dus 92%. Het getal valt tussen 0% en 100% en ligt dicht bij 100% omdat een header hier veel kleiner is dan de lading in ieder van de vier pakketten. Een fout die in dit voorbeeld 80 byte zou opleveren, telt alleen de headers. Dat getal zou wel antwoorden op de vraag hoeveel extra bytes het pakketformaat nodig heeft.
:::

{{ exercises: 13-008, 13-009, 13-010 }}

## Van verbinding naar volgende verbinding

Een netwerk kan verschillende tussenstations hebben. Stel dat een pakket van A naar D via B of via C kan gaan. Als B en C beide een werkende verbinding naar D hebben, kunnen ze allebei dienstdoen als tussenstation. Een doorstuurregel bepaalt voor een bepaalde bestemming naar welk buurstation een pakket gaat. De beslissing kan worden genomen zodra het pakket bij een station is aangekomen. In een eenvoudig model staat die regel in een tabel. Zo'n tabel zegt bijvoorbeeld dat pakketten naar zone D aan poort C moeten worden afgegeven.

![Een pakket gaat van A via B of via C naar D.](/images/technologie-en-informatica/m13-pakketroutes.svg "Twee paden tussen A en D. Tussenstations B en C kunnen verschillende wachttijden hebben.")

De paden kunnen gelijk zijn in aantal verbindingen en toch verschillende tijden vragen. Als een eerdere verzending B bezet houdt en C vrij is, kan het tweede pakket via C eerder aankomen dan het eerste via B. Ook opeenvolgende pakketten op één pad kunnen wachten bij een tussenstation wanneer er ander verkeer dezelfde uitgang nodig heeft. Een ontvanger die een geordend document moet opbouwen, kan daarom niet volstaan met het achter elkaar plakken van stukjes in de volgorde waarin ze aankomen. Hij moet aan de hand van gegevens in de pakketten kunnen herkennen waar stukken thuishoren.

{{ exercises: 13-011, 13-012 }}

## Korte beurten hebben kosten

Vergelijk een header van 20 byte en een maximale lading van 100 byte met dezelfde header en een maximale lading van 1.000 byte. Bij steeds volle pakketten vervoer je in het eerste geval 100 van elke 120 bytes als inhoud. In het tweede geval zijn dat 1.000 van elke 1.020 bytes. De grote pakketten zijn in dit opzicht gunstiger. Als de uitgang een lopend pakket afmaakt voor hij een ander accepteert, kan het begin van een kort dringend bericht daarentegen langer moeten wachten. Een ontwerp met een eis aan wachttijd en een wens voor weinig ruimteverlies moet met beide gevolgen rekening houden.

De beste vergelijking gebruikt de berichten die je verwacht. Bij veel kleine, losse berichten is 1.000 byte een bovengrens en heeft die keuze op zichzelf geen effect op de lengte van een klein pakket dat maar 60 byte draagt. Als grotere berichten de meeste tijd innemen, kan de maximale pakketlengte wel bepalen hoe lang één beurt duurt. Voor een harde garantie over tijd moet de beheerder daarnaast weten hoeveel pakketten ervoor kunnen staan. De lengte van één beurt geeft alleen de wachttijd bij het afmaken van het pakket dat al onderweg is.

{{ exercise: 13-013 }}
