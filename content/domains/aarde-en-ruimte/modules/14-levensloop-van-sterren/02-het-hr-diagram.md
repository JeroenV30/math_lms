## Hoeveel licht zend je uit?

Een ster kan zwak lijken doordat ze ver weg staat of doordat ze zelf weinig licht uitzendt. Om die verklaringen te onderscheiden heb je de ontvangen flux en de afstand nodig. De flux is het vermogen dat per vierkante meter het meetinstrument bereikt. Behandel je de ster als een bron die in alle richtingen evenveel uitzendt, dan verdeelt dat vermogen zich over een bol rond de bron. Op afstand $d$ heeft die bol oppervlakte $4\pi d^2$. Als stof onderweg verwaarloosbaar is, geldt $L=4\pi d^2F$, met lichtkracht $L$ en flux $F$. Voor de totale lichtkracht moet die flux alle golflengten omvatten of daarvoor zijn gecorrigeerd.

:::question Voor welke ster is de lamp groter?
Twee sterren hebben dezelfde gemeten flux. Ster A staat drie keer zo ver weg als ster B. Welke heeft de grootste lichtkracht? Hoe zou je antwoord veranderen als ster A plaatselijk achter een stofwolk ligt?
:::

:::example Twee afstanden, één ontvangen flux
Een voorbeeldmeting geeft dezelfde totale flux voor twee sterren, met een meetfout van ongeveer 5% per ster. De afstand van A is $30\ \mathrm{pc}$, die van B $10\ \mathrm{pc}$, elk afgerond op de dichtstbijzijnde parsec. We nemen gelijke uitstraling naar alle richtingen en verwaarlozen stof.

De fluxen vallen in de verhouding weg. De verhouding tussen de afstanden is $30/10=3$. Kwadrateer die verhouding: $L_A/L_B=3^2=9$.

A zendt naar schatting negen keer zoveel stralingsenergie per seconde uit. Dat is grofweg één orde van grootte verschil. Klopt dit? Op driemaal de afstand is het boloppervlak negenmaal zo groot. Daarmee is er precies negenmaal zoveel vermogen nodig om dezelfde flux te krijgen. De laatste cijfers van de gemeten afstanden en fluxen zijn te onzeker voor een preciezere uitkomst.
:::

{{ exercises: 14-003, 14-004 }}

## De richting van de assen

In het HR-diagram staat de effectieve temperatuur horizontaal. Uit historische gewoonte staat heet links en koel rechts. De lichtkracht neemt omhoog toe. Vaak is die as logaritmisch. Dan vertegenwoordigt eenzelfde verticale stap eenzelfde vermenigvuldiging, bijvoorbeeld van een honderdste zonnelichtkracht naar een tiende en van een tiende naar één. De temperaturen in een kleur-magnitudediagram lees je indirect af. Daar liggen blauwere objecten gewoonlijk links en rodere rechts, en zijn de helderste bronnen bovenaan te vinden bij kleinere absolute magnitudes.

De conventionele richting van de temperatuur is belangrijk als je een verandering verwoordt. Een modelpunt dat naar rechts opschuift, wordt koeler. Een punt dat omhoog en naar rechts gaat, wint tegelijk aan lichtkracht en verliest aan effectieve temperatuur. Wie die twee zinnen met elkaar in tegenspraak vindt, moet kijken naar een derde eigenschap die op geen van de assen staat, de straal van het oppervlak.

![Schematisch Hertzsprung-Russelldiagram met de hete sterren links en de lichtkracht toenemend omhoog. De hoofdreeks loopt schuin omlaag, reuzen staan rechtsboven en witte dwergen linksonder.](/images/aarde-en-ruimte/m14-hr-diagram.svg "Schematisch HR-diagram met een lineaire temperatuuras en een logaritmische lichtkrachtas. De gebieden geven een indicatie en stellen geen gemeten grenzen voor.")

## Een derde eigenschap afleiden

Een oppervlak met effectieve temperatuur $T$ straalt per vierkante meter een vermogen $\sigma T^4$ uit. De constante $\sigma$ is de constante van Stefan-Boltzmann. Voor een bol met straal $R$ vermenigvuldig je die energie per seconde en per vierkante meter met het oppervlak. Dat geeft $L=4\pi R^2\sigma T^4$. De temperatuur heet effectief omdat je haar zo kiest dat het totale vermogen per vierkante meter met deze wet overeenkomt. Het spectrum hoeft daarvoor niet op elke golflengte overeen te komen met dat van een ideale warmtestraler.

:::example Een koele ster die toch evenveel uitzendt
Een bolvormige modelster heeft een lichtkracht gelijk aan die van de zon en een effectieve temperatuur gelijk aan de helft van de zonnetemperatuur. De waarden zijn bewust afgerond. Vergelijk bij beide sterren het totale vermogen en het vermogen per vierkante meter.

Per vierkante meter straalt de modelster een factor $(1/2)^4=1/16$ van het zonnevermogen per vierkante meter uit. Om op hetzelfde totaal uit te komen, is een zestienmaal zo groot oppervlak nodig. De bijbehorende straal is $\sqrt{16}=4$ keer de zonnestraal.

Klopt dit? Viermaal de straal levert zestienmaal het oppervlak. Dat compenseert precies de zestienmaal kleinere uitstraling per oppervlak. De berekening geeft een schaal, omdat een kleine afwijking van de aangenomen temperatuur ook de geschatte straal verandert.
:::

Controleer de uitkomst door het punt naar rechts te schuiven tot de temperatuur 0,5 keer die van de zon is. De horizontale as loopt van heet naar koel. Op de verticale as betekent één stap tussen twee getekende lijnen een factor honderd in lichtkracht.

{{ widget: stellar-radius }}

Laat de temperatuur op 0,5 staan. Welke lichtkracht zou de ster bij één zonnestraal hebben? Je kunt met de schuif in de buurt komen van de groene lijn. De exacte waarde volgt uit de vierde macht van 0,5. De schuiven combineren twee grootheden onafhankelijk. Of zo'n combinatie ook in een sterrenpopulatie voorkomt, vraagt een afzonderlijke waarneming.

{{ exercises: 14-005, 14-006 }}

## De gebieden van de grafiek herkennen

De hoofdreeks bevat sterren die in hun kern waterstof fuseren. Veel zware hoofdreekssterren staan linksboven, veel lichte rechtsonder. Een rode reus blijft ondanks haar relatief koele buitenkant lichtkrachtig door haar grote oppervlak. Een witte dwerg kan aan het oppervlak heter zijn dan de zon en toch veel minder lichtkrachtig, omdat haar oppervlak zo klein is. Witte dwergen vind je daarom vaak linksonder. Terwijl zo'n rest verder afkoelt, verschuift haar plaats naar lagere lichtkrachten en temperaturen.

Het is zinvol om elke waarneming eerst als een vergelijking op te schrijven. Staat een ster boven een andere ster met dezelfde temperatuur, dan moet haar stralende oppervlak groter zijn volgens het bolmodel. Staat ze links van een even lichtkrachtige ster, dan straalt ze per vierkante meter meer uit en moet haar oppervlak kleiner zijn. Pas na zulke vergelijkingen gebruik je labels als reus of witte dwerg. De plaats maakt een interpretatie aannemelijk. Een meting van de oppervlaktezwaartekracht uit het spectrum kan bijvoorbeeld helpen om die interpretatie te toetsen.

{{ exercises: 14-007, 14-008 }}
