## Leg vast wat de pomp nodig heeft

Een bedrijf voert warmte af uit een procesoven. Het team wil onderweg een deel van die energie gebruiken voor de aandrijving van een pomp. In dit practicum maak je een keuze tussen twee voorgestelde motorinstallaties. Je hoeft geen ketel of opstelling te bouwen. Je beoordeelt een energiemodel en ontwerpt een test waarmee het team de berekende prestaties kan controleren. Een cyclus duurt hier één minuut voor beide varianten. Onder normale én warme omgevingscondities moet per cyclus ten minste 225 kJ netto arbeid beschikbaar zijn voor de pomp. De geplande warmte-invoer aan de motorgrens bedraagt telkens 1000 kJ.

De koeling kan per cyclus hoogstens 800 kJ opnemen uit de motor. Hulpapparatuur voor de koeling gebruikt een deel van de asarbeid. De warmte die deze hulpapparatuur zelf afgeeft, wordt in deze casus buiten de motorkoeling afgevoerd. Beoordeel daarom de twee grenzen afzonderlijk. Direct binnen de motorgrens splits je de beschikbare warmte in asarbeid en motorwarmte naar de koeling. Buiten de motorgrens verdeel je de asarbeid over de gebruiker en de hulpapparatuur. Voor de pomp telt alleen de netto overblijvende arbeid.

De stroom van de procesoven is alleen gedurende productiediensten beschikbaar. De hier gestelde eisen gelden gedurende zo'n dienst, nadat de installatie is opgewarmd. Ligt de oven stil, dan kan geen van beide motoren de pomp op deze bron laten werken. Als het bedrijf ook buiten die diensten wil pompen, wordt beschikbaarheid een nieuwe ontwerpeis en is een andere energiebron of een reserveaandrijving nodig. Hou zaken als aanlegkosten en onderhoud al bij als wensen. Een geldbedrag kan nooit een tekort aan vereiste arbeid compenseren.

## Vergelijk twee werkingsprincipes voor de koeling

In variant A neemt de motor warmte op bij 600 K en voert die af via luchtkoeling. Bij normale omgevingstemperatuur is de effectieve koude kant 300 K. Tijdens warm bedrijf loopt die op tot 360 K. In variant B neemt de motor warmte op bij 500 K en voert die af via een koelwaterkring die de effectieve koude kant stabieler houdt. Daarvoor moet op locatie een koelwateraansluiting klaarstaan. De tabel bevat aangenomen waarden voor het werkelijke rendement van warmte-invoer naar uitgaande as, zoals het team die op het moment van kiezen van de leveranciers ontvangt. Ze moeten in de test nog worden aangetoond.

| Variant | Warme kant | Koude kant normaal / warm | Opgegeven asrendement normaal / warm | Hulpenergie per cyclus |
|---|---:|---:|---:|---:|
| A, luchtkoeling | 600 K | 300 K / 360 K | 28 % / 22 % | 20 kJ |
| B, koelwaterkring | 500 K | 290 K / 320 K | 25 % / 24 % | 10 kJ |

Controleer bij iedere rij eerst of de rendementsschatting onder de Carnotgrens ligt. Bereken vervolgens de asarbeid en de warmteafvoer van de motor. Trek de hulpenergie van de asarbeid af voordat je het resultaat naast de pompeis zet. De hulpenergie heet zo vanuit de pomp gezien. Je hebt haar wel nodig om de conditie aan de koude kant te realiseren. Een variant met een hoger asrendement kan dus eindigen met minder nuttige arbeid als de hulpvraag groter is.

{{ exercises: 04-027, 04-028 }}

## Pas eisen toe en beslis met marge

:::example Beide varianten bij warm bedrijf
Begin bij A. De ideale bovengrens bij 600 K en 360 K is $1-360/600=0{,}40$, ofwel 40 %. De opgegeven 22 % past daaronder. Bij 1000 kJ invoer levert de motor 220 kJ asarbeid en voert hij 780 kJ warmte af. Na 20 kJ voor de ventilator resteert 200 kJ voor de pomp. De koeling voldoet aan de eis van maximaal 800 kJ, terwijl de pomp 25 kJ per cyclus te weinig krijgt.

Bij B is de grens $1-320/500=0{,}36$, ofwel 36 %. Een werkelijk rendement van 24 % is daarmee mogelijk. Uit 1000 kJ komt 240 kJ asarbeid en 760 kJ motorwarmte die de koeling moet afvoeren. Na 10 kJ voor de koelwaterkring blijft 230 kJ over. Dat is 5 kJ boven de pompeis en 40 kJ onder de eis voor motorwarmte. De meetmarge bij de pompeis is dus kleiner dan bij de koeleis.

Bij normaal bedrijf resteert voor A 260 kJ en voor B 240 kJ pomparbeid per cyclus. De respectieve hoeveelheden af te voeren motorwarmte zijn 720 kJ en 750 kJ. Op die conditie zou A meer pomparbeid leveren. Over de beide vereiste condities samen komt B als enige door de selectie, op voorwaarde dat de koelwateraansluiting de in de tabel gegeven omstandigheden daadwerkelijk kan leveren.
:::

Maak van deze vergelijking een beslismatrix met één rij per bedrijfstoestand en variant. Zet de waarden links en je oordeel per harde eis ernaast. Pas als meer varianten aan alle eisen voldoen, kun je een gewogen keuze maken. Misschien kost een koelwateraansluiting geld en ruimte terwijl luchtkoeling eenvoudig kan worden geplaatst. Aan een bedrijf zonder vaste koelwatertoevoer moet je daarom ook laten zien hoe gevoelig de werking van B voor die aanname is. Een groter koeloppervlak of een aangepaste motor kan A opnieuw tot kandidaat maken, maar alleen met nieuwe gegevens.

{{ exercises: 04-029, 04-030 }}

## Bedenk hoe een proef de keuze kan veranderen

Laat de machine eerst een regelmatige cyclus bereiken. Registreer gedurende een vast aantal volledige cycli de warmtetoevoer, de motorwarmte naar de koeling, de asarbeid en de hulpenergie. Bij een goed gemengde koelwaterstroom kun je de afgevoerde warmte bijvoorbeeld schatten uit de gemeten massa die in die tijd passeert en het verschil tussen toevoer- en retourtemperatuur. Noteer afzonderlijk de temperaturen die het model als hete en koude reservoirtemperatuur gebruikt. Verwissel de temperatuurstijging in het koelwater niet met de koude temperatuur uit de rendementsformule. De eerste is een verschil voor een warmteberekening. De tweede is een absolute temperatuur aan de koude zijde van de motor.

Herhaal onder een normale en een warme conditie en geef de onzekerheid van de uitkomst op. Stel dat een proef bij warm bedrijf 229 kJ pomparbeid oplevert met een meetonzekerheid van 6 kJ. Dan loopt het aannemelijke interval van 223 kJ tot 235 kJ. Het nominale getal voldoet, maar de meting bewijst nog onvoldoende dat de ondergrens van 225 kJ gehaald wordt. Je kunt een preciezere meting vragen, de motorreserve verhogen of de bandbreedte van het beschikbare koelwater beter vastleggen. Herhaalmetingen helpen om spreiding te zien, en een afzonderlijke ijking helpt tegen een meetfout die in alle herhalingen dezelfde kant op gaat.

Schrijf vóór de proef op wanneer je de keuze herzien zou vinden. Als de gemeten overdrachten alleen een sluitende balans geven wanneer de motor aan het opwarmen is, is de meting nog geen vergelijking van cyclisch bedrijf. Als het toerental daalt wanneer de pomp wordt aangezet, meet je mogelijk andere bedrijfscondities dan in de offerte. En als de motor aan de as genoeg oplevert terwijl de pomp zelf minder ontvangt, kijk dan tussen die twee meetgrenzen. Daar kunnen overbrenging en hulpapparatuur de verklaring geven.

{{ exercises: 04-031 }}

## Onderzoek een wijziging in de bron

:::challenge Minder warmte in de warme bedrijfsconditie
De procesoven levert aan variant B tijdens warm bedrijf onverwacht slechts 900 kJ warmte per cyclus. Neem aan dat de hete kant 500 K blijft, de koude kant 320 K, het asrendement eerst 24 % blijft en de hulpvraag 10 kJ. Bereken hoeveel arbeid de pomp nu krijgt en hoeveel motorwarmte de koeling opneemt. Bereken daarna welk asrendement bij 900 kJ invoer de eis van 225 kJ pomparbeid precies zou halen. Vergelijk dat met de Carnotgrens. Formuleer een voorwaarde waaronder je zo'n aangepast ontwerp zou goedkeuren.
:::

Werk het antwoord uit als advies voor een collega die het testplan moet schrijven. Noem de gewijzigde invoer, de gekozen grenzen en het verschil met de oorspronkelijke eis. Als je hogere prestaties nodig hebt, controleer eerst of de gevraagde verhoging onder de temperatuurgrens past. Leg vervolgens uit welke meting nodig is om vast te stellen of een voorgestelde ingreep werkelijk genoeg winst geeft. Een theoretische mogelijkheid is een voorwaarde voor een variant om verder te ontwerpen. Een test met voldoende marge is nodig om te beslissen of die variant kan worden ingezet.

{{ exercises: 04-032, 04-033 }}
