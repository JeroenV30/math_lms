## Ontwerp een invoerterminal

Een publieke leeszaal wil op één computer korte zoekvragen en aantekeningen kunnen typen. Terwijl iemand typt importeert een achtergrondtaak soms een catalogus. Je krijgt de opdracht een configuratie te kiezen en een test te ontwerpen. De eisen zijn dat een letter in het gekozen meetmodel binnen 40 ms op het scherm staat bij de zwaarste opgegeven test en dat eerder met succes als duurzaam bevestigde aantekeningen behouden blijven na een onverwachte uitval. De catalogus moet bij een grote proef binnen 12 minuten geïmporteerd zijn. Lagere kosten en een stillere computer zijn wensen. De drie harde eisen gelden tegelijk. Een snelle letter kan immers een ontoereikende importduur of een verloren bestand niet compenseren.

Begin door de modelgrens te kiezen. De vertraging begint bij de geregistreerde toetsaanslag en stopt bij het eerste beeld met het nieuwe teken. Invoerafhandeling en grafische uitvoer samen kosten ten hoogste 14 ms in deze vereenvoudigde casus. Daar komt wachttijd voor processortijd bij en vervolgens verwerking door de editor. Veronderstel dat deze delen in de langzame proef achtereenvolgens op het kritieke pad liggen en hun opgegeven bovengrenzen tegelijk kunnen bereiken. Voor de catalogus meten we de hele import, inclusief lezen en schrijven. Voor de aantekeningen geldt het moment waarop de toepassing bevestigt dat de opslagprocedure voor de bedoelde versie klaar is.

## Vergelijk drie varianten

De volgende proefgegevens zijn aannames van deze casus. In geen van de drie configuraties is duurzame opslag al automatisch gegarandeerd door de gemeten snelheid. Elke variant gebruikt voor deze eis dezelfde expliciete opslagprocedure met bevestiging en herstarttest.

| Variant | Kosten wijziging | Wachttijd CPU | Werk editor | Importduur |
| --- | ---: | ---: | ---: | ---: |
| A. Snellere kern, zelfde planning | € 100 | 28 ms | 4 ms | 7 min |
| B. Andere planning, zelfde kern | € 0 | 10 ms | 7 ms | 10 min |
| C. Agressieve tijdverdeling | € 0 | 5 ms | 7 ms | 14 min |

:::example Van meetwaarden naar variant
Tel voor A de drie posten van 14 ms, 28 ms en 4 ms op. Dat geeft 46 ms, dus zes milliseconden boven de eis. B komt op 31 ms en op 10 min importduur. C is met 26 ms de snelste voor een toetsaanslag, maar komt twee minuten boven de importeis. B voldoet op basis van het rekenmodel aan beide tijdseisen en vraagt geen aankoop. B heeft 9 ms marge voor invoer en 2 min marge voor import binnen deze veronderstellingen.

Controleer de keuze door een andere bottleneck te proberen. Als de 14 ms voor invoer- en uitvoerafhandeling door een ander scherm oploopt tot 25 ms, belandt B op 42 ms. Dezelfde configuratie voldoet dan niet meer in het model. Leg dus vast welk scherm en welke instellingen bij de meting zijn gebruikt. De toets voor duurzame opslag moet eveneens slagen voordat je B in gebruik neemt.
:::

{{ exercises: 09-030, 09-031 }}

## Toets de aannames in afzonderlijke proeven

Voor de eerste proef kies je een identieke tekst en een herhaalbaar patroon van aanslagen. Meet meerdere keren in rust en tijdens de catalogusimport. Vergelijk ook het langzaamste geval van de serie met de grens. Leg per trage aanslag naast het begintijdstip de overgang van de invoer naar de wachtrij, het eerste moment van uitvoering en het moment van beeldvernieuwing vast. Je kunt daarmee aantonen waar het tijdverlies in die herhaling zit. Bij een verandering van de volgorde of de duur van de import mag een snelle meting niet per ongeluk aan een rustigere werkperiode worden toegeschreven. Een tweede proef gebruikt dezelfde catalogus uit dezelfde bron zonder tussentijds wijzigingen aan de invoerterminal. Noteer afzonderlijk de totale importduur.

Voor het opslaggedrag gebruik je een testdocument, geen echte notities. Laat de toepassing versie A opslaan en het afronden van de duurzame opslagprocedure bevestigen. Controleer na een nagebootste uitval of versie A kan worden teruggelezen. Herhaal de proef met een overgang naar versie B op verschillende momenten rond de bevestiging. Zo leer je welk gedrag de procedure daadwerkelijk biedt en welke bevestiging de gebruiker op het scherm ontvangt. Als de gekozen test alleen de toepassing abrupt stopt terwijl het besturingssysteem blijft draaien, toets je een andere fout dan een volledige stroomonderbreking van het systeem. Je testverslag moet dat onderscheid vermelden.

{{ exercises: 09-032 }}

## Onderzoek een veranderend gebruik

De beheerder wil later ook plaatjes voor de catalogus op de terminal laten voorbereiden. Die taak heeft een ander geheugenverbruik en kan het gedrag van de scheduler en opslag wijzigen. In een ontwerpbesluit moet je daarom de proefbelasting zo formuleren dat een ander dezelfde belasting kan kiezen. Een configuratie levert een gemeten uitkomst onder bepaalde omstandigheden. Een volgende taak vraagt om een nieuw beslismoment zodra ze de relevante belasting of eisen verandert.

:::challenge Breid de acceptatieproef uit
Een extra toepassing kan tijdens de import zowel rekenwerk als schrijfbewerkingen starten. Stel twee voorspellingen op die verschillende oorzaken voor langere wachttijd onderscheiden. Kies voor elke voorspelling één vergelijking waarin je één factor verandert en beschrijf welke meting je gebruikt om te beslissen. Geef aan op welk punt je de oorspronkelijke keuze voor B zou herzien. Neem in je plan een aparte controle voor het terugvinden van een bevestigd document op.
:::

{{ exercises: 09-033 }}
