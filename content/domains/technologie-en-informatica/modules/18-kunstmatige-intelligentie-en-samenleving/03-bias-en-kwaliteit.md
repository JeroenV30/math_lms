## Eerst aanwijzen wat als goed telt

De bibliotheek wil voorstellen van bezoekers automatisch doorsturen naar de afdeling die er iets mee kan. Een model leert uit voorbeelden die eerder een afdelingslabel kregen. Dat lijkt handig totdat blijkt dat bijna alle opgeslagen voorstellen via het formulier binnenkwamen. In gesprekken aan de balie gebruikten bezoekers hun eigen omschrijvingen. Ze spraken bijvoorbeeld over het grote toestel op de eerste verdieping, waar het digitale formulier vroeg naar de printer. Een model kan bij de bekende formulering vaker de juiste afdeling vinden.

:::question Een ontbrekend kanaal
Bij een proef met tweehonderd formulierberichten worden 184 voorstellen juist doorgezet. Een collega wil met dat resultaat ook gespreksnotities door het systeem sturen. Welk bewijs zou je willen verzamelen voordat die invoer wordt toegevoegd?
:::

*Bias* kan hier slaan op een systematische scheefheid in gegevens of uitkomsten. De oorzaak kan al vóór de training liggen. Wie kon het formulier gebruiken? Welke berichten werden bewaard? Konden medewerkers meerdere afdelingen aanvinken? Als de bibliotheek eerder twee afdelingen heeft samengevoegd, kunnen verschillende historische labels zelfs eindigen bij dezelfde medewerker. Je kunt dus testgevallen nalopen en verschillende oorzaken vinden die ieder een andere ingreep vragen.

Een maatstaf begint met een betrouwbare referentie. Voor een verzoek dat twee afdelingen raakt, kun je vooraf vastleggen welke route geldig is of wanneer een medewerker de verdeling beslist. Als twee beoordelaars over één geval verschillen, bewaar je die onzekerheid in de testplanning. Een gezamenlijk besluit over de afhandelroute maakt een test reproduceerbaar. Herhaal je het experiment met gewijzigde afspraken, dan noteer je die versie voor je twee scores vergelijkt.

## Aandelen per groep

Een gemiddelde geeft aan hoe de proef als geheel uitviel. Als er veel meer formulierberichten in de proef zitten, bepalen die berichten een groot deel van het gemiddelde. Je kunt verschillende kanalen apart onderzoeken. Deel voor elk kanaal het aantal onjuist doorgestuurde berichten door het aantal geteste berichten uit precies dat kanaal. Met $F$ fouten en $N$ gevallen bereken je $p=100\cdot F/N$, waarbij $p$ het foutpercentage is. Noteer de tellers en noemers naast de percentages. Dat maakt duidelijk op welke gevallen de meting rust.

:::example Eén totaal, twee ervaringen
In een controleproef bevatten 80 formulierberichten 4 fouten. Van de 20 gespreksnotities bevatten er 6 een fout. Een fout betekent dat het voorstel naar een afdeling gaat die het volgens de vooraf vastgelegde afspraken niet kan behandelen.

Voor formulierberichten is het foutaandeel 4 / 80 = 0,05, dus 5 %. Voor gespreksnotities is het 6 / 20 = 0,30, dus 30 %. Het verschil is 25 procentpunt. Tel de fouten voor het totaal eerst op. Je komt op 10 fouten bij 100 berichten, dus 10 %.

Het totale foutaandeel ligt tussen 5 % en 30 % en dichter bij de waarde van de grootste groep. Bij het kanaal met twintig notities verschuift het percentage met 5 procentpunt per extra fout. Voor een besluit over invoering wil je daarom meer van die inzendingen bekijken en vastleggen welke formuleringen het model verkeerd indeelt.
:::

{{ exercises: 18-009, 18-010, 18-011 }}

## De noemer bepaalt de vraag

Soms wil je weten welke bezoekers extra werk krijgen door een waarschuwing die onterecht afgaat. Stel dat een cursuszoeker zoektermen markeert die volgens de dienst echt een vervolgactie nodig hebben. Tel dan onterechte waarschuwingen onder de gevallen die volgens je referentie juist géén vervolgactie nodig hebben. Voor werkelijk gemiste verzoeken verander je de noemer. Je telt gemiste waarschuwingen onder de gevallen waar volgens de referentie wel een actie nodig was. Beide maten gaan over schadelijke vergissingen, maar gebruiken verschillende delen van dezelfde tabel.

Ook de drempel beïnvloedt wat bezoekers merken. Een lagere drempel kan meer gevallen doorzetten voor behandeling. Daardoor neemt het aantal gemiste verzoeken soms af, terwijl medewerkers meer vergissingen moeten beoordelen. Een hogere drempel kan controlewerk besparen en maakt het waarschijnlijker dat sommige echte verzoeken buiten beeld blijven. Zoek met proefgegevens uit wat er bij jouw systeem gebeurt. Bij het kiezen van een grens moet duidelijk zijn welk type fout meer last veroorzaakt, wie die last draagt en of iemand een fout later kan corrigeren.

De keuze van groepen verdient dezelfde aandacht. Een verschil tussen twee invoerkanalen kan helpen de interface te verbeteren zonder gevoelige eigenschappen van bezoekers te registreren. Soms zitten verschillen op het snijvlak van meerdere kenmerken. Versies in korte en lange tekst kunnen bijvoorbeeld elk redelijk scoren, terwijl korte notities over één zeldzame dienst vaak verkeerd worden doorgestuurd. Verklein je de groep steeds verder, dan worden de uitkomsten ook instabieler. Een enkel geval mag aanleiding zijn voor onderzoek. Voor een percentage dat je met andere groepen vergelijkt, wil je weten hoeveel waarnemingen erachter zitten.

## Hoe de proef het ontwerp verandert

Als het systeem een doorstuurkeuze maakt op grond van het woord «printer», kun je nagaan wat er gebeurt met paren als «laserprinter» en «toestel voor afdrukken». Beschrijf per paar wat bewust verandert en controleer dat de bedoeling gelijk blijft. Fouten in zulke paren zeggen iets over gevoeligheid voor formulering. Een willekeurige steekproef van echte vragen zegt meer over hoe vaak zulke verschillen voorkomen. Als ontwerper kun je beide informatiebronnen gebruiken in dezelfde besluitvorming.

Bij een gebrek aan voorbeelden kan een team extra oefenmateriaal verzamelen in het ontbrekende kanaal. Het spreekt af wie de nieuwe labels toekent en houdt een aparte set achter voor de controle. Bij twijfel over oude labels kan het eerst een deel van de referentie herschrijven in plaats van nog meer materiaal met dezelfde oude afspraken op te nemen. Je kunt ook beide kanalen apart afhandelen en pas samenvoegen nadat het nieuwe kanaal een vergelijkbare uitvoering heeft laten zien.

Let na invoering opnieuw op de verdeling van fouten. Een verkeerde doorstuurkeuze verandert welke afdeling meldingen te zien krijgt. Die afdeling kan vervolgens alleen de verzoeken labelen die bij haar aankomen. Zo kan een scheve uitkomst nieuwe gegevens opleveren die de eerste verdeling bestendigen. Laat ook teruggestuurde en door medewerkers gecorrigeerde gevallen meetellen. Wijs iemand aan om een wijziging in kanaalgebruik of dienstindeling op te merken en de proef opnieuw uit te voeren.

{{ exercises: 18-012, 18-013, 18-014, 18-015 }}
