## Binnengekomen voorwerpen terugvinden

Een buurtcentrum beheert gevonden voorwerpen. Elk voorwerp krijgt een uniek geheel registratienummer en een kaart met de vindplaats. De ontvangstlijst toont de kaarten in aankomstvolgorde, zodat het team aan het einde van een dienst kan zien wat erbij kwam. Een medewerker met een nummer wil meteen horen of de kaart aanwezig is. Bij aanwezigheid moet de zoekprocedure de bijbehorende kaart teruggeven. Een ongeldige invoer, bijvoorbeeld tekst in het vak voor een geheel getal, krijgt een melding en start geen zoekactie. Een geldig nummer zonder kaart leidt tot ‘afwezig’.

Maak op papier een ontwerp voor één dienst. Neem aan dat je kaarten via hun positie direct kunt bekijken. Leg vast wat er gebeurt als het register leeg is. Bewaar de volgorde van de ontvangstlijst, ook wanneer iemand verschillende nummers na elkaar opvraagt. Voor de ontwerpronde mag je de gegevens aan het begin van de zoekperiode sorteren. Kies een maat voor de benodigde inspanning. Geef ook aan wat er tussen twee zoekperioden moet gebeuren als een kaart is toegevoegd of een nummer is hersteld.

:::question Een aanname met gevolgen
Een medewerker meldt dat de gevonden voorwerpen meestal één keer per dienst worden opgezocht. Een andere medewerker telt dertig verzoeken. Welke uitkomst moet je meten of opnemen in je ontwerp om de uitspraak over gebruik in een technische keuze om te zetten?
:::

## Drie ontwerpen afwegen

Ontwerp A scant de ontvangstlijst van begin tot eind. Het is meteen bruikbaar en heeft geen kopie van de zoeknummers nodig. Een scan heeft per aanvraag hoogstens $n$ inspecties. Bij een treffer vooraan is het vroege stoppen voordelig. Wanneer de meeste aanvragen om afwezige kaarten gaan, telt bij dit ongeordende register elke scan het volle aantal kaarten.

Ontwerp B maakt een geordende lijst met nummers en verwijzingen naar de originele kaarten. De ontvangstlijst blijft daardoor beschikbaar in oorspronkelijke volgorde. Binair zoeken gebruikt de gesorteerde verwijzingen en levert bij een treffer de kaart op. Als het register wordt bijgewerkt, moet het team het geordende exemplaar eveneens bijwerken vóór het de antwoorden weer als actueel gebruikt. De kaart die bij een nummer hoort moet tijdens het sorteren bereikbaar blijven via dezelfde verwijzing. Controleer dat met een test waarin de ontvangstvolgorde afwijkt van de nummervolgorde.

Ontwerp C voegt iedere nieuwe nummerverwijzing invoegend toe aan een afzonderlijke geordende lijst. Dat heeft gevolgen voor het moment waarop het werk wordt gedaan. Bij ontwerp B kan het sorteerwerk worden uitgesteld tot de zoekperiode begint, terwijl C een deel van het werk tijdens iedere registratie verwerkt. Een kaart die met het grootste nummer aankomt kan meteen achteraan. Een gecorrigeerd laag nummer kan veel plaatsen doen opschuiven. Het aantal toevoegingen en de aard van correcties tellen dus mee.

| Afweging | A: opvanglijst scannen | B: geordende kopie per periode | C: geordende lijst bijhouden |
|---|---|---|---|
| Voor het eerste verzoek | Direct beschikbaar | Kopie maken en sorteren | Eerdere toevoegingen al verwerkt |
| Per verzoek | Hoogstens $n$ inspecties | Hoogstens $1+\lfloor\log_2 n\rfloor$ bij $n\ge1$ | Dezelfde bovengrens bij $n\ge1$ |
| Bij een toevoeging | Achteraan plaatsen | Kopie bijwerken vóór raadpleging | Plaats zoeken en ruimte maken |
| Opslag | Ontvangstlijst | Ontvangstlijst plus verwijzingen | Ontvangstlijst plus verwijzingen |

Gebruik deze tabel om per ontwerp te zeggen in welke dienst het bij je eisen past. Maak duidelijk of je het totaal aan handelingen klein wilt houden of een harde grens aan de wachttijd per verzoek hebt. Zo’n grens kan betekenen dat je voorbereiding inplant vóór de balie opengaat, ook als het totale werk daardoor wat hoger is. Betrek beide rollen in die afweging. De dienst die registreert kan de onderhoudslast ervaren en de dienst aan de balie merkt vooral hoe snel een verzoek wordt afgehandeld.

## Een grens berekenen

:::example Hoe vaak moet de lijst worden bevraagd?
Er zijn 64 kaarten. Vergelijk alleen ontwerpen A en B voor een periode waarin de invoer gelijk blijft. In een vereenvoudigd model kosten het maken en sorteren van de kopie samen 384 handelingen. Een kaartinspectie telt als één handeling. Gebruik voor alle verzoeken de bovengrens.

A kost bij $q$ verzoeken hoogstens $64q$ handelingen. B kost hoogstens $384+7q$. Het zoekdeel van B bespaart in deze vergelijking 57 handelingen per verzoek. Bij zes verzoeken is de besparing 342 handelingen en is dat nog minder dan de investering van 384. Bij zeven verzoeken bedraagt de besparing 399 handelingen. De bovengrens voor B ligt dan 15 handelingen onder die van A.

Deze uitkomst past bij een situatie waarin aanvragen vaak de hele ontvangstlijst nodig maken. Als alle gezochte kaarten in werkelijkheid vooraan liggen, vermindert het voordeel. En als je tussen verzoeken opnieuw moet sorteren, zijn de sorteerkosten per periode anders. Met een telling van echte vroege en late treffers kun je een selectie maken van gevallen voor een nauwkeuriger test.
:::

{{ exercises: 10-029, 10-030 }}

## Testen voor de volgende dienst

Gebruik als eerste proef de ontvangstvolgorde 42, 18, 61, 7, 26. Zet naast elk nummer een verschillende korte omschrijving. Zoek in twee varianten naar 61, 7 en 19. Noteer voor ieder verzoek wat je verwachte uitvoer is, welke posities je hebt bekeken en welke uitvoer je werkelijk kreeg. Bij het zoeken naar 19 moet de binaire variant kunnen aantonen dat het interval leeg is. Voor 61 moet de teruggegeven omschrijving bij nummer 61 horen. Verander de oorspronkelijke ontvangstlijst bij deze proeven nergens.

Test daarna de grensgevallen. Begin met nul kaarten en voer een geldig nummer in. Er horen nul inspecties en een afwezigheidsmelding te volgen. Probeer met één kaart de waarde zelf en een ontbrekende waarde. Voeg ten slotte een kaart toe na het opbouwen van de kopie en zoek haar nummer. De test slaagt als je ontwerp de kaart kan vinden nadat de afgesproken onderhoudsstap is uitgevoerd. Een ontwerp dat de kopie tijdelijk niet als actuele zoeklijst gebruikt, heeft voor die periode een expliciet alternatief nodig, bijvoorbeeld een scan van de ontvangstlijst.

{{ exercises: 10-031, 10-032 }}

:::challenge Het team werkt door tijdens de zoekperiode
Breid je ontwerp uit naar een dienst met 64 beginrecords, drie nieuw ontvangen voorwerpen en twaalf zoekverzoeken, verdeeld in drie blokken van vier. Veronderstel dat vóór elk blok één nieuw voorwerp binnenkomt. Bij voorkeur blijven de resultaten actueel. Vergelijk een scan, een volledige heropbouw per blok en een geordende lijst die je telkens bijwerkt. Geef in pseudocode weer hoe één blok begint en hoe je bij een zoekvraag de kaart of ‘afwezig’ teruggeeft.

Gebruik voor elke variant de verdeling tussen voorbereiding, inspectie en verplaatsing van verwijzingen. Je mag voor het bijwerken eerst een veilige bovengrens geven en daarna met een gekozen volgorde van de drie nieuwe nummers een concrete test uitvoeren. Benoem bij je eindkeuze de aanname over de kosten waarvan het resultaat het meest afhangt.
:::

{{ exercises: 10-033, 10-034, 10-035 }}
