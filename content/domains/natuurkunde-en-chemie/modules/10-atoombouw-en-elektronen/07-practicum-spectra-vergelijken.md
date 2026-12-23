## Onderzoeksvraag en herkomst van de gegevens

Welke van drie kandidaatgassen is het best verenigbaar met de gemeten golflengten van een onbekende bron? Je vergelijkt in dit datapracticum een gesimuleerde meting met referentiewaarden uit tabellen van het Amerikaanse National Institute of Standards and Technology (NIST). De tabellen geven voor afzonderlijke soorten atomen en ionen onder andere sterke lijnen. Voor deze analyse gebruik je alleen een selectie van lijnen van neutrale atomen in lucht. De referentiewaarden zijn afgerond op tienden van nanometers. De NIST-tabellen geven waarden in ångström, met $1\ \text{Å}=0{,}1\ \text{nm}$. Zo wordt $5460{,}735\ \text{Å}$ voor een kwiklijn afgerond $546{,}1\ \text{nm}$.

| Kandidaat | Geselecteerde luchtgolflengten (nm) |
|---|---|
| Waterstof (H I) | 434,0 · 486,1 · 656,3 |
| Helium (He I) | 447,1 · 587,6 · 667,8 |
| Kwik (Hg I) | 433,9 · 434,7 · 435,8 · 546,1 |

Het achtervoegsel I staat voor het neutrale atoom. II zou naar het enkelvoudig positief geladen ion verwijzen. Onthoud dat een tabel met enkele herkenningslijnen een selectie is. Vooral in een mengsel kunnen andere lijnen voorkomen. Omrekenen naar dezelfde eenheid is een eerste controle. Vergelijk ook luchtgolflengten met luchtgolflengten. Binnen de gekozen onzekerheidsmarge beïnvloedt het afronden van de referentiewaarden de conclusie niet wezenlijk. Bij een meting met honderd keer kleinere onzekerheid zou je meer cijfers gebruiken en de fijne componenten waar nodig afzonderlijk behandelen.

## Een beslisregel vastleggen

De gesimuleerde bron A is met één instrument waargenomen tussen $430$ en $680\ \text{nm}$. Binnen dat bereik heeft de piekzoeker drie lijnposities teruggegeven. In de oefening staat de onzekerheidsmarge voor een vooraf afgesproken halfbreedte: $\pm1{,}2\ \text{nm}$ rond ieder gemeld lijncentrum. Gebruik als werkregel dat een tabelwaarde past als die binnen dit interval ligt. Dit is een praktische vergelijkingsregel op basis van de opgegeven marge, geen statistische toets met een gegeven betrouwbaarheidsniveau.

| Lijn | Gesimuleerd centrum in lucht (nm) | Halfbreedte vergelijkingsinterval (nm) |
|---|---:|---:|
| A1 | 434,4 | 1,2 |
| A2 | 486,6 | 1,2 |
| A3 | 656,8 | 1,2 |

Bereken per lijn $\lambda_\mathrm{laag}=\lambda_\mathrm{gemeten}-1{,}2\ \text{nm}$ en $\lambda_\mathrm{hoog}=\lambda_\mathrm{gemeten}+1{,}2\ \text{nm}$. Voor A1 loopt het interval van $433{,}2$ tot en met $435{,}6\ \text{nm}$. In dat bereik vallen de waterstoflijn bij $434{,}0\ \text{nm}$ én twee geselecteerde kwiklijnen. Met deze ene lijn kun je dus niet kiezen. Het is verleidelijk de kortste afstand als beslisser te gebruiken, maar de opgegeven schaalmarge maakt zo'n onderscheid onbetrouwbaar. Om A1 toch te laten onderscheiden zou een onafhankelijk gemeten lijn elders in het spectrum of een meting met kleinere onzekerheid nodig zijn.

:::example Een kandidaat op meerdere lijnen toetsen
A2 omvat $485{,}4$ tot $487{,}8\ \text{nm}$. De waterstofreferentie $486{,}1\ \text{nm}$ valt daarin en de geselecteerde heliumlijnen en kwiklijnen vallen erbuiten. Voor A3 is het interval $655{,}6$ tot $658{,}0\ \text{nm}$. Daar valt $656{,}3\ \text{nm}$ in, eveneens waterstof. Het residu voor elk van die twee matches is $+0{,}5\ \text{nm}$, waarbij je de referentie aftrekt van het gemeten centrum. Daarmee zijn de matches ook rechtstreeks te controleren. Het teken zegt dat beide centra iets hoger zijn gemeld dan de tabel. De afwijking per lijn blijft kleiner dan de overeengekomen marge.
:::

{{ exercises: 10-028, 10-029, 10-030 }}

## Wat de overeenkomsten dragen

Bij alle drie gemelde lijnen past een waterstofreferentie. Binnen deze selectie heeft waterstof daarmee de sterkste ondersteuning. Het zou echter te ver gaan om te besluiten dat de bron uitsluitend uit waterstof bestaat. Als er ook een kleine hoeveelheid helium aanwezig is, kan het signaal van helium onder de detectiegrens vallen. Een element kan onder andere omstandigheden ook een ander patroon van lijnsterktes geven. Het aantal overeenkomsten zegt hier iets over de overeenkomst in lijnpositie. Voor het afleiden van concentraties zijn de intensiteiten, kalibratie van het signaal en informatie over de toestand van de bron nodig.

De drie waterstofresiduen zijn steeds positief. Je kunt vermoeden dat een kleine gemeenschappelijke verschuiving in de golflengteschaal meespeelt. Het zou te vroeg zijn om die te corrigeren door de metingen precies naar de waterstofwaarden te schuiven. Daarmee zou de identificatie een aanname worden van de kalibratie en daarna weer als gevolg worden gepresenteerd. Toets de verschuiving eerst met een onafhankelijke bron waarvan de posities bekend zijn. Leg vooraf vast met hoeveel onafhankelijke controles je de schaal bepaalt en welk deel van het meetbereik die controles afdekken.

Scheid in je analyse ook **resolutie** van onzekerheid in de positie. De resolutie bepaalt hoe dicht twee lijnen bij elkaar kunnen liggen terwijl het instrument nog twee pieken onderscheidt. Een centrum kan door een betrouwbare fit nauwkeurig bekend zijn wanneer er één duidelijke brede piek ligt. Met twee dicht bij elkaar gelegen lijnen kan dat centrum juist verschuiven als de lijnen niet afzonderlijk worden opgelost. Het interval rond één gemeld centrum doorstaat dus altijd eerst de praktische vraag of je wel naar één herkenbare lijn kijkt.

{{ exercises: 10-031 }}

## Een vervolgmeting ontwerpen

:::challenge Scheid twee kandidaten met een tweede meetvenster
Ontwerp een vervolgmeting voor bron B. De enige beschikbare waarneming is $(434{,}4\pm1{,}2)\ \text{nm}$ in lucht en de twee resterende kandidaten zijn waterstof en kwik. Je krijgt toegang tot eerder opgenomen spectra en kunt één extra venster kiezen tussen $470$ en $560\ \text{nm}$. Geef de grenzen van je venster, de verwachte posities voor beide kandidaten, een controlemethode met een onafhankelijk referentiespectrum en een beslisregel die ook bij geen enkele herkenbare piek een zinvolle uitkomst geeft. Beschrijf welke golflengtemarge je moet aanhouden.
:::

Een geschikt venster is bijvoorbeeld $475$ tot $555\ \text{nm}$. Daar liggen zowel de waterstofreferentie bij $486{,}1\ \text{nm}$ als de kwikreferentie bij $546{,}1\ \text{nm}$. Voor beide is rondom de positie ruimte voor de beoogde onzekerheidsmarge. Vergelijk de golflengteschaal met een bekend spectrum vóór de test en gebruik de onzekerheid die uit de controle volgt. Kijk vervolgens of er alleen een passende piek bij een van beide posities verschijnt, een piek bij beide posities of geen herkenbare piek. In het eerste geval krijgt één kandidaat extra steun. Bij twee matches is een mengsel een mogelijkheid. Zonder bruikbaar signaal blijft de keuze open. Het meetontwerp is daarmee vooraf in staat alle mogelijke uitkomsten te verwerken.

{{ exercises: 10-032, 10-033 }}