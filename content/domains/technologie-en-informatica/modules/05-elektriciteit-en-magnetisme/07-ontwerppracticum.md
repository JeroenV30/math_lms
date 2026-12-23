## Van gebruik naar twee harde eisen

Een gemeente wil een demonstratiemodel voor een paviljoen waarin een draaiende handgreep een lamp van energie voorziet. Bezoekers kunnen meestal een rustige snelheid aanhouden. Misschien gaan ze ook kort sneller draaien. Het gaat om een papieren ontwerp met fictieve meetgegevens. Je hoeft geen onderdelen te kiezen, te bouwen of op een net aan te sluiten. Je taak is een ontwerp te selecteren waarvan het rekenmodel aan de gebruikseisen voldoet, en een test te formuleren die een zwakke aanname kan blootleggen.

De lamp met haar voeding vraagt een elektrisch ingangsvermogen van 3 W. Bij rustige snelheid moet het systeem dat aan de lamp kunnen leveren. Bij hoogstens 6 W mechanisch vermogen aan de handgreep moet dat voor de bezoeker haalbaar blijven. De harde eisen aan het ontwerppunt worden dus minstens 3 W bij de lamp en maximaal 6 W aan de handgreep. Het genoteerde toerental van 60 omw/min definieert de rustige testsituatie. Een tweede scenario bij 90 omw/min kan uitwijzen of de hogere snelheid een risico voor de lampvoeding oplevert. Aan die scenario's kan in een echte tentoonstelling een wens voor weinig geluid of weinig onderhoud worden toegevoegd. Een stille werking compenseert geen tekort aan voorgeschreven vermogen.

:::question Een meetgetal dat de keuze kan vertekenen
De fabrikant van variant B vermeldt een hogere open spanning dan die van variant A. Welke twee meetplaatsen zou je gebruiken om de harde eisen te toetsen en waarom is de open spanning daarvoor onvoldoende?
:::

## Twee varianten met eenzelfde systeemgrens

In variant A draait de handgreep via een overbrenging een generator aan. Een omzetter maakt het elektrische vermogen geschikt voor de lampvoeding. Variant B heeft een directe aandrijving, zodat hetzelfde toerental aan de handgreep een ander toerental van de generator betekent dan bij variant A. Ook B heeft een omzetter. Het aangepaste generatorontwerp van B geeft in het open circuit een grotere spanning. Om te weten of dat onder belasting een voordeel is, vergelijk je het vermogen aan de handgreep met het beschikbare vermogen aan de lamp.

Voor alle tabelwaarden nemen we een stationair meetpunt bij 60 omw/min aan. De lampvoeding is voorgesteld door een modelbelasting op haar nominale werkpunt. De waarden voor het elektrisch vermogen zijn beschikbare maxima bij de beoogde bedrijfstoestand. Het model neemt aan dat maximaal beschikbaar vermogen verenigbaar is met de gewenste spanning aan de lamppolen. Extra opgenomen vermogen bij de lamp is ongewenst en wordt door de aangenomen regeling begrensd. Voor de eerste vergelijking gebruik je één vaste mechanische invoer. In de volgende test verander je haar.

| Grootheid | Variant A | Variant B |
| --- | ---: | ---: |
| Mechanisch vermogen aan de handgreep | 6 W | 6 W |
| Open spanning aan de generatorklemmen | 9 V | 13 V |
| Elektrisch vermogen uit de generator met modelbelasting | 4 W | 3,2 W |
| Rendement van de omzetter op dit punt | 80% | 75% |

:::example Een keuze met beschikbare vermogens
Voor A komt er na de omzetter 0,80 maal 4 W beschikbaar, dus 3,2 W. Voor B is dat 0,75 maal 3,2 W, dus 2,4 W. Variant A voldoet in dit scenario aan beide harde eisen. Voor B komt er 0,6 W te weinig aan bij de lamp. Dat de open spanning van B boven die van A ligt, verandert die selectie niet. Voor A bedraagt de marge ten opzichte van de vereiste 3 W slechts 0,2 W. Extra wrijving of een ongunstigere belasting van de omzetter kan de uitkomst dus snel veranderen. Een vergelijking van rendementen alleen had de keuze evenmin voltooid. De berekening gebruikt het ingangspunt en de nuttige uitgang die bij de eis horen.
:::

{{ exercises: 05-032, 05-033 }}

## Van een berekende marge naar een toetsbare voorspelling

Maak een voorgestelde meetreeks voor rustige bediening. Op papier leg je drie punten vast, bijvoorbeeld 55, 60 en 65 omw/min. Kies per punt een werktoestand waar de generator en omzetter in het model elektrisch belast zijn. Bepaal voor elk punt het mechanisch vermogen uit gemodelleerd askoppel en hoeksnelheid, of laat de simulatie dit vermogen geven. Lees de stroom en spanning bij de lampvoeding gelijktijdig af. Voor een gelijkspanningsuitgang is het vermogen daar hun product. Noteer minimaal de snelheid, het ingangsvermogen, het uitgangsvermogen en of elk aanvaardingscriterium is gehaald.

Een model met een vast rendement kan dienen als eerste voorspelling. Uit 3,2 W beschikbaar lampvermogen bij 6 W aan de handgreep volgt voor A een ketenrendement van ongeveer 53%. Als dat gelijk zou blijven, krijg je bij 5 W invoer ongeveer 2,7 W voor de lamp. De aanname is gevoelig omdat de spanning, interne weerstand, wrijving en bedrijfsmodus van de omzetter bij ander gebruik kunnen veranderen. Een berekening op 5 W bepaalt dus welk extra testpunt je wilt opnemen. De meetreeks moet vervolgens uitwijzen of je die vereenvoudiging mag blijven gebruiken in de vergelijking.

Maak het verschil zichtbaar tussen een eenmalig succes en een bruikbaar bereik. Als 55 omw/min hooguit 2,7 W oplevert, terwijl 60 en 65 omw/min de 3 W halen, vermeld dan het geteste bereik waarvoor de eis wel is aangetoond. De formulering van de eis kan vervolgens aangepast worden als de opdrachtgever 55 omw/min ook als normaal gebruik beschouwt. Op die manier bepaalt een tegenvallende waarde welke ontwerpvraag nog openstaat.

{{ exercise: 05-034 }}

## Eén wijziging die de keuze kan veranderen

:::challenge Wanneer wisselt het oordeel?
De opdrachtgever wil voortaan ook bediening bij maximaal 5 W aan de handgreep garanderen. Gebruik eerst een model waarin de rendementen bij 60 omw/min gelijk blijven. Bereken voor A en B welke vermogens bij de lamp beschikbaar komen en bepaal het minimale ketenrendement voor de nieuwe eis. Stel daarna voor A één aanpassing voor. Beschrijf waar in de keten het verlies kleiner moet worden, hoe groot de noodzakelijke verbetering is en aan de hand van welke twee extra gevallen je wilt toetsen of die verbetering in het model standhoudt. Eén geval gaat over geringe invoer, één over hogere draaisnelheid.
:::

Het vereiste ketenrendement is bij 5 W invoer 60%. Bij de aangenomen constante rendementen haalt A ongeveer 2,67 W en B 2 W. Een aangepaste variant A met dezelfde omzetter van 80% heeft vóór die omzetter minstens 3,75 W nodig. Van de 5 W mechanische invoer moet dus 75% bij de omzetter aankomen. Het generatorgedeelte van A, inclusief overbrenging, zat op het oorspronkelijke modelpunt op ongeveer 67%. Een aannemelijke test vergelijkt een overbrengingsvariant met minder verlies of een generator die beter past bij de draaisnelheid. Zij toetst ook of de lampvoeding bij 90 omw/min binnen haar beoogde bereik blijft. Je beoordeling blijft gebonden aan de gekozen last en aan de aanname over de omzetter.

{{ exercise: 05-035 }}
