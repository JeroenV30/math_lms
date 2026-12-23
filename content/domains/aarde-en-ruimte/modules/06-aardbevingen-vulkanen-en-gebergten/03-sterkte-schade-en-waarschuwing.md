## Twee stations, één bron

:::question Welke beving is groter?
Op twee schermen zie je even hoge uitslagen. De eerste is gemeten dicht bij een ondiepe beving, de andere op flinke afstand van een tweede beving. Welke informatie zou je opvragen voordat je hun grootte vergelijkt?
:::

Onderweg spreidt een golf zich uit en kan de beweging verzwakken. Dicht bij de bron geeft een aardbeving doorgaans grotere trillingen dan ver weg, maar de afstand is slechts één factor. De richting waarin de breuk scheurt beïnvloedt hoeveel energie een station ontvangt. Zachte afzettingen kunnen sommige trillingsfrequenties versterken. Ook de schaal op het scherm kan van station tot station verschillen. Een uitslag is dus pas een vergelijkbare meting als je weet hoe het instrument rekent en onder welke omstandigheden het signaal aankomt.

Een vroege praktische oplossing was om voor geschikte lokale bevingen een gemeten amplitude te corrigeren voor de afstand en de respons van het instrument. Met deze correcties kon Charles Richter een logaritmische *lokale magnitude* definiëren. Op die schaal komt een stap van één overeen met een factor tien in gecorrigeerde amplitude. Die verhouding betreft de schaal die uit zulke amplitudes is opgebouwd. Bij grote of verre bevingen kan de lokale schaal tekortschieten.

:::example Een factor honderd op een logaritmische schaal
Neem twee gevalideerde amplitudes voor dezelfde lokale magnitudeschaal. Na afstands- en instrumentcorrectie is de eerste uitslag 2 eenheden en de tweede 200 eenheden. In dit voorbeeld is elke waarde afgerond op de dichtstbijzijnde eenheid.

De verhouding tussen de opgegeven waarden is $200/2 = 100$. Op de lokale schaal vertegenwoordigt elke factor tien één stap. Omdat $100=10\times 10$, ligt de tweede lokale magnitude ongeveer twee eenheden hoger. De kleine eerste waarde is relatief grof afgerond. Een preciezere afronding van de tweede waarde zou de onzekerheid van de vergelijking daarom weinig verbeteren.

Klopt dit? Twee machten van tien passen bij twee stappen op de werkelijke lokale schaal. Bij een moderne cataloguswaarde moet je eerst kijken welk type magnitude is vermeld. Voor momentmagnitude loopt de schatting via de bron van de beving.
:::

{{ exercises: 06-008 }}

## Van het breukvlak naar momentmagnitude

Voor grotere bevingen gebruiken seismologen vaak de *momentmagnitude* $M_w$. Daarvoor leiden ze eerst het *seismisch moment* af. In een eenvoudig breukmodel is dat het product van de stijfheid van het gesteente, het verschoven oppervlak en de gemiddelde verplaatsing over dat oppervlak. Een lange breuk met grote gemiddelde verschuiving geeft bij gelijke stijfheid een groot moment. Een kort segment kan plaatselijk méér verschuiven dan een lange breuk en toch een kleiner totaal moment hebben.

:::example Hoe telt de oppervlakte mee?
Een rechthoekig benaderd breukvlak is ongeveer 20 km lang en 10 km diep langs het vlak. Het oppervlak is dus ongeveer 200 km². Stel dat de gemiddelde verplaatsing 2 m bedraagt en dat de stijfheid $30\times10^9\ \mathrm{Pa}$ is. Schrijf het oppervlak eerst als $2\times10^8\ \mathrm{m^2}$.

Het oppervlak maal de verschuiving is $4\times 10^8\ \mathrm{m^3}$. Vermenigvuldig dat met de stijfheid. Je vindt ongeveer $1{,}2\times10^{19}\ \mathrm{N\,m}$. De eenheid volgt doordat pascal gelijk is aan newton per vierkante meter.

Klopt dit? In een model met een verschuiving van meters over honderden vierkante kilometers zit je bij een typische korststijfheid in de orde van $10^{19}\ \mathrm{N\,m}$. De echte verdeling van de verplaatsing is grilliger. Het resultaat is evenredig met het aangenomen oppervlak en verandert als de begrenzing van het verschoven vlak wijzigt.
:::

De omzetting van seismisch moment naar momentmagnitude is logaritmisch. Als vuistregel neemt de tijdens een aardbeving uitgestraalde seismische energie bij een stap van één eenheid in momentmagnitude met een factor van ongeveer 32 toe. Bij twee stappen is de factor ongeveer $32^2$, dus in de orde van duizend. De energieregel is een empirische schatting. Twee aardbevingen met vergelijkbare momentmagnitude kunnen door verschillen in het breukproces uiteenlopende hoeveelheden seismische energie uitstralen. Het moment heeft dezelfde eenheid als energie, maar komt hier uit geometrie, verplaatsing en stijfheid. Met alleen de uitkomst van dat product ken je het volledige energiebudget van een beving nog niet.

{{ exercises: 06-009, 06-010 }}

## Intensiteit van plaats tot plaats

De magnitude karakteriseert de bron als geheel. *Intensiteit* beschrijft de uitwerking op een specifieke plaats. Ze kan bijvoorbeeld worden toegekend op basis van wat mensen voelden en welke schade ze rapporteerden. Zo kan een oude aardbeving waarvoor weinig of geen instrumentele gegevens bestaan toch een kaart van ervaren schokken opleveren. De waarnemingen zeggen ook iets over de mensen en gebouwen op die plaats. Gebouwen op samendrukbare afzettingen kunnen anders reageren dan gebouwen op vast gesteente. Onderzoekers vergelijken daarom intensiteitskaarten met gegevens over bouw, bodem en afstand.

{{ exercises: 06-011 }}

## Een waarschuwing na het begin

Een systeem voor vroege waarschuwing bij aardbevingen gebruikt de eerst ontvangen golven om een eerste schatting van de bron te maken en stuurt een elektronisch bericht naar locaties die mogelijk sterk zullen trillen. Het bericht kan sommige locaties bereiken vóór de sterkere golven. Die tijdswinst is per locatie verschillend. Heel dicht bij de bron zijn de eerste seconden meestal al voorbij tegen de tijd dat een netwerk voldoende gegevens heeft verzameld.

:::example Hoeveel tijd blijft er over?
In een oefenscenario ligt een plaats 70 km van het hypocentrum. Neem aan dat de eerste sterke beweging arriveert met de S-golf en dat die gemiddeld 3,5 km/s aflegt. Het meetnet en de distributie hebben samen ongeveer 8 s nodig vanaf het begin van de breuk.

De S-golf is naar de plaats ongeveer $70/3{,}5 = 20$ s onderweg. Het bericht komt op ongeveer 8 s na het begin. Het verschil is zo'n 12 s. Op een plek op 21 km is de reistijd in dit model 6 s. De sterke beweging zou daar ongeveer 2 s vóór het bericht aankomen.

Klopt dit? Waarschuwingstijd in de orde van seconden tot tientallen seconden past bij regionale netwerken en golven die enkele kilometers per seconde afleggen. In de praktijk veranderen signaalweg, verzendtijd en de aard van de eerste sterke golf. Het voorbeeld illustreert een tijdsbudget zonder een belofte over een specifieke plaats te doen.
:::

Een kansenkaart heeft een ander doel. Daarop staat een schatting van de kans op bijvoorbeeld een bepaalde mate van schudden gedurende een gegeven periode. De kaart combineert gegevens over breuken, eerdere bevingen en gevolgen van trillingen voor de grond. Exacte voorspelling van datum, plaats en sterkte vraagt veel specifiekere kennis van de toestand van de breuk dan zulke gegevens leveren. De uitspraak dat een zone op lange termijn meer kans loopt is verenigbaar met een lange rustige periode in die zone.

{{ exercises: 06-012, 06-013 }}
