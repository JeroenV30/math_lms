Van twee buffers zijn meetwaarden beschikbaar uit een gesimuleerde meetreeks. Ze beschrijven even grote porties van een mengsel met azijnzuur en acetaat. Bij aanvang hebben beide buffers vrijwel dezelfde pH. Onderzoek of ze bij toevoeging van zuur reageren alsof ze dezelfde buffervoorraad hebben. Je hoeft hiervoor geen oplossingen te maken. De gegevens zijn een oefenmodel met afgeronde, gesimuleerde uitleeswaarden en onzekerheidsgrenzen.

## Een onderzoeksvraag met één gecontroleerde verandering

Buffer X heeft in een portie van $100{,}0\ \mathrm{mL}$ aanvankelijk $2{,}00\ \mathrm{mmol}$ azijnzuur en $2{,}00\ \mathrm{mmol}$ acetaat. Buffer Y heeft in een even grote portie $0{,}50\ \mathrm{mmol}$ van elk deeltje. Neem $25\ ^\circ\mathrm{C}$ en voor dit model $\mathrm{p}K_\mathrm{a}\approx4{,}76$. Voor elk meetpunt is in de simulatie een nieuwe portie gebruikt. De onafhankelijke grootheid is de extra hoeveelheid geleverd zuur. We kiezen één overgedragen proton per eenheid zuur en nemen aan dat het toegevoegde zuur in het getoonde gebied vrijwel geheel door acetaat wordt opgenomen. De pH na toevoeging is de gemeten uitkomst.

:::question Een voorspelling vóór het lezen van de meetreeks
Welk mengsel verwacht je het sterkst te zien veranderen tussen 0 en $0{,}30\ \mathrm{mmol}$ geleverd zuur? Kies een richting voor de pH-verandering en geef aan welke buffervorm in hoeveelheid daalt.
:::

## Gegevens leesbaar maken

Voor elke weergegeven pH is een begrenzende onzekerheid van $0{,}04$ gegeven. Voor de hoeveelheid toegevoegd zuur in de gesimuleerde reeks is de foutbijdrage verwaarloosbaar aangenomen. De pH-waarden zijn afgeronde weergaven. De pH op een meetpunt hoort bij een eigen portie. De hoeveelheid op de horizontale as beschrijft de volledige toevoeging voor die portie.

| Toegevoegd zuur (mmol) | pH buffer X | pH buffer Y |
| ---: | ---: | ---: |
| 0,00 | 4,75 | 4,76 |
| 0,10 | 4,71 | 4,59 |
| 0,20 | 4,68 | 4,40 |
| 0,30 | 4,62 | 4,17 |
| 0,40 | 4,59 | 3,80 |

![Meetpunten met onzekerheidsbalken voor buffer X en buffer Y](/images/natuurkunde-en-chemie/m14-bufferreeksen.svg "Gesimuleerde pH-metingen voor even grote porties van twee buffers. Verticale balken geven de begrenzende onzekerheid van 0,04 weer.")

In de grafiek kun je bij dezelfde hoeveelheid zuur de verticale afstand tussen de twee reeksen lezen. De balken rond de punten geven aan hoe groot het interval bij de getoonde waarde is. Houd het woord *begrenzend* in gedachten. Deze opgave geeft per punt een bereik waarmee je een eenvoudige intervalanalyse kunt maken. Voor het optellen van statistische onzekerheden zou je moeten weten welke verdeling en samenhang de bijdragen hebben.

:::example Een verschil vergelijken met zijn onzekerheid
Bij $0{,}20\ \mathrm{mmol}$ geleverd zuur vind je voor X 4,68 en voor Y 4,40. Het gemeten verschil $\mathrm{pH}_X-\mathrm{pH}_Y$ is $0{,}28$. In het ongunstigste geval schuift X $0{,}04$ naar beneden en Y $0{,}04$ omhoog, zodat het kleinste verschil $0{,}28-0{,}08=0{,}20$ is. Het grootste verschil is $0{,}28+0{,}08=0{,}36$. Onder de beschreven aannamen ligt X dus hoger. Bij de start is het verschil van slechts $-0{,}01$ in pH kleiner in absolute waarde dan $0{,}08$. Daar kun je de volgorde niet vaststellen op basis van deze grenzen.
:::

{{ exercises: 14-030, 14-031 }}

## De gegevens naast de stofbalans leggen

Je kunt de pH voorspellen door de hoeveelheid acetaat die protonen opneemt af te trekken van de beginvoorraad acetaat. Tel hetzelfde aantal mol op bij de voorraad azijnzuur. Bij $0{,}30\ \mathrm{mmol}$ gaat bij X de verhouding naar $1{,}70/2{,}30$ en bij Y naar $0{,}20/0{,}80$. De concentraties hebben een gemeenschappelijk eindvolume, zodat de volumefactor in elke verhouding wegvalt. De figuur vergelijkt de toestand van twee buffers nadat elk precies dezelfde hoeveelheid toegevoegd zuur heeft gekregen. De verhoudingen zijn door het verschil in beginvoorraad sterk uit elkaar gelopen.

:::example Een modelvoorspelling controleren
Voor Y geeft $0{,}20/0{,}80=0{,}25$ een pH-voorspelling van $4{,}76+\log_{10}(0{,}25)\approx4{,}16$. De gesimuleerde meetwaarde 4,17 ligt daar $0{,}01$ boven. Het toegestane interval bij de meetwaarde is 4,13–4,21. De modelvoorspelling ligt erbinnen. Als de gekozen $\mathrm{p}K_\mathrm{a}$ onnauwkeurig was, zou die bijdrage ook moeten worden meegenomen. De toets van deze voorspelling betekent dat de gekozen modelwaarde hier verenigbaar is met de gegevens.
:::

{{ exercises: 14-032, 14-033 }}

## Van een conclusie naar een betere meting

Aan het begin zijn de pH-waarden binnen de opgegeven onzekerheid met elkaar verenigbaar. Op de meetpunten vanaf $0{,}10\ \mathrm{mmol}$ staat X boven Y, met een verschil groter dan $0{,}08$. Voor dit onderzoeksgebied ondersteunt dat de voorspelling dat X per geteste portie meer toegevoegd zuur kan opnemen bij een vergelijkbare pH-verandering. Bij $0{,}40\ \mathrm{mmol}$ in Y houdt het model nog maar $0{,}10\ \mathrm{mmol}$ acetaat over. Verder doortrekken van de grafiek met een rechte lijn heeft daarom een zwakke basis. De volgende fractie van de voorraad die verdwijnt is relatief groot en de verhouding verandert steeds sneller.

Een onzekerheidsgrens kan onder andere komen van kalibratie en van variatie bij afzonderlijke metingen. Door per punt met meerdere nieuwe porties te werken krijg je een beeld van herhaalbaarheid. Controle van de meter bij bekende referenties richt zich op mogelijke systematische drift. Spreiding tussen twee reeksen kan anders afhangen van de volgorde waarin ze gemeten werden. Een ontwerp dat de volgorde afwisselt maakt dit minder aannemelijk als verklaring voor een consequent verschil.

:::challenge Ontwerp een vervolg met kleinere stappen
Ontwerp een vervolganalyse rond $0{,}30$ tot $0{,}40\ \mathrm{mmol}$ geleverd zuur met gesimuleerde gegevens. Formuleer een toetsbare vraag over de vorm van de curve van Y. Geef aan welke toegevoegde hoeveelheden je wilt vergelijken, hoeveel herhalingen je kiest, wat de vergelijkingsreeks is en hoe je met de onzekerheid beoordeelt of de helling verandert. Leg uit wat een controle van de kalibratie zou toevoegen, ook als de metingen onderling goed herhaalbaar blijken.
:::

{{ exercise: 14-034 }}
