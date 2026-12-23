Een bibliotheek meet haar portaal graag aan de openingsuren van de balie. Aan het eind van een maand wil het bestuur weten of lezers het systeem konden gebruiken op de momenten die in de dienstafspraak stonden. Het team wil tegelijk inzicht in de vraag welke apparaten zijn bijgewerkt en hoe snel de administratie na een storing kan worden hersteld. Die metingen gaan over verschillende onderdelen van het ontwerp.

:::question Met of zonder leengeschiedenis
Een onderzoeker vraagt de bibliotheek om een telling van het aantal uitleningen per week. Welke gegevens heb je voor die telling minimaal nodig? Bespreek waarom de gewenste statistiek en een lijst met boekkeuzes per persoon andere producten zijn, ook als ze uit dezelfde uitleenadministratie voortkomen.
:::

## Onderhoud is een cyclus

Bij een update gaat het team uit van een lijst met apparaten en ondersteunde softwareversies. Het kiest een volgorde en controleert na de geplande installatie of de nieuwe versie actief is. Een melding dat de installatie klaarstaat, heeft in zo'n meting een andere betekenis dan een vastgestelde versie op het apparaat. Bij terugkerend onderhoud beoordeelt het team of nieuwe apparaten in de inventaris verschijnen en welke oude apparaten uit gebruik zijn genomen. Voor apparatuur die in de bibliotheek blijft, wijst het team ook een verantwoordelijke aan voor het boeken van onderhoudstijd.

Een percentage kan helpen zolang de noemer duidelijk is. De dekking is het bevestigde aantal gedeeld door het aantal waarvoor de afspraak geldt, uitgedrukt in procent. Twee filialen kunnen dezelfde 90 % dekking hebben en toch een verschillende hoeveelheid naloopwerk hebben. Op 20 apparaten zijn er dan twee over. Op 200 zijn het er twintig. Voor de werkplanning noteer je dus ook het aantal achterblijvers. Een apparaat dat in de noemer blijft omdat het nog in dienst is, telt pas in de teller zodra de installatie is bevestigd. [NIST SP 800-40 Rev. 4, onderhoud en verificatie](https://csrc.nist.gov/pubs/sp/800/40/r4/final).

{{ exercises: 15-025, 15-026 }}

## Een bruikbare back-up terugzetten

Een hersteldoel zegt bijvoorbeeld dat de bibliotheek vier uur na een storing weer reserveringen moet kunnen verwerken. Een tweede doel geeft aan hoeveel recente registraties hoogstens opnieuw mogen worden ingevoerd. Die twee afspraken gaan respectievelijk over tijd tot herstel en over de toestand waarop je terugvalt. Een recente kopie kan langzaam zijn om terug te zetten, terwijl een iets oudere kopie snel bruikbaar kan zijn. In een oefening leg je dus zowel het tijdstip van de kopie als de verstreken hersteltijd vast.

Een herstelplan benoemt wie mag terugzetten, welk beschermd opslagmedium wordt gebruikt en hoe de herstelkopie toegankelijk is als de normale dienst wegvalt. Een gescheiden kopie kan helpen om herstel ook mogelijk te houden als de normale omgeving onbeschikbaar is. Maak de terugzetprocedure controleerbaar met fictieve records en meet hoelang alles duurt. Neem ook de tijd mee die de bibliotheek nodig heeft om te controleren of de verwachte records leesbaar en juist beschikbaar zijn. In een echte organisatie maken zulke herstelproeven deel uit van de afgesproken beheertaken. [NCSC, een back-upstrategie opstellen](https://www.ncsc.nl/back-up/een-back-up-strategie-opstellen) en [NCSC, herstel van een cyberincident](https://www.ncsc.nl/incidenten-en-herstellen/herstel-van-een-cyberincident).

:::example Twee hersteldoelen toetsen
Een fictief filiaal wil verlies beperken tot maximaal 2 uur aan nieuwe registraties en binnen 4 uur herstellen. De storing begint om 10:00 uur. De laatste bruikbare kopie is van 8:30 uur. Het filiaal kan de dienstverlening om 13:15 uur weer vrijgeven. De toestand van 8:30 uur is 90 min ouder dan het begin van de storing. De dienstverlening komt na 195 min terug. Vergelijk die waarden afzonderlijk met de grenzen van 120 min en 240 min. Beide liggen daaronder. Een volgend filiaal zou met dezelfde back-upfrequentie toch meer hersteltijd kunnen hebben, bijvoorbeeld door andere werkafspraken voor het terugzetten.
:::

{{ exercises: 15-027 }}

## Beperk de gegevens bij de bron

**Dataminimalisatie** betekent dat je gegevens selecteert op basis van een welomschreven doel en verzamelt wat voor dat doel nodig is. Voor een actuele uitlening heeft de bibliotheek bijvoorbeeld een boek- en lidverwijzing nodig, en een retourdatum. Voor een weektotaal kan het team op het moment van tellen een geaggregeerde uitkomst opslaan. Als het voor die statistiek alleen de som per week nodig heeft, is een kopie per lezer onnodig. Een bibliotheek die ook bestelling van nieuwe titels wil plannen, mag in het ontwerp eerst bepalen welke totalen voor dat afzonderlijke doel bruikbaar zijn.

Ook een bewaartermijn hoort bij een duidelijk doel. Een afspraak van 14 dagen in een fictieve casus is een aanname voor dat ontwerp. De verantwoordelijke moet bepalen vanaf welk gebeurtenismoment de teller loopt, zoals de datum waarop een reservering is vervallen. Bepaal ook wie bekijkt of de app gegevens werkelijk opruimt na de gekozen termijn. De organisatie kan de levensduur van back-ups afzonderlijk vastleggen en regelen hoe bewaarregels opnieuw worden toegepast als een oude kopie wordt teruggezet. Een verwijdering in de gewone applicatie heeft een ander tijdpad dan het laten verlopen van een opgeslagen reservekopie. [NIST Privacy Framework 1.0, Core en levenscyclus van gegevens](https://nvlpubs.nist.gov/nistpubs/CSWP/NIST.CSWP.01162020.pdf).

:::example De hoeveelheid tijdelijke records ramen
Een buurtcentrum maakt elke kalenderdag 18 tijdelijke reserveringsrecords en bewaart exact zeven volledige daggroepen. In dit model is elke daggroep even groot en zijn oude groepen op tijd verwijderd. Vermenigvuldig $7\times18=126$. Er staan dan 126 records in de gewone administratie. Bij 14 daggroepen zou de raming 252 records zijn. Verdubbeling van de periode verdubbelt hier de voorraad records. Een piekdag kan in de praktijk de raming veranderen, dus leg vast dat het model een gelijkmatige instroom veronderstelt.
:::

{{ exercises: 15-028, 15-029 }}

## Tijd van beschikbaarheid

Een beschikbaarheidsmeting begint met de afgesproken meetperiode. Een bibliotheek die beschikbaarheid tijdens openingsuren meet, telt bijvoorbeeld de geplande 40 uur van de werkweek mee. Van die 40 uur trekt ze de uitval af die binnen dezelfde periode valt. Voor een storing van 30 min is dat $40-0{,}5=39{,}5$ uur beschikbaarheid binnen die periode. Als verhouding is dat $39{,}5/40=0{,}9875$, dus 98,75 %. Een gepland onderhoudsvenster kan buiten die openingsuren vallen. Wie de cijfers van twee diensten wil vergelijken, moet eerst weten of zij dezelfde meetafspraken gebruiken.

{{ exercises: 15-030 }}
