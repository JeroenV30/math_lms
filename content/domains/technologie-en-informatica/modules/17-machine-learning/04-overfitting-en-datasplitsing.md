## Een perfecte uitslag op bekende foto's

Twee mensen bouwen een model voor de werkplaats. De eerste gebruikt enkele vaste meetwaarden, de tweede een groot netwerk op foto's. Op de foto's die het netwerk tijdens training heeft gezien, staat het geen enkele lat verkeerd toe. Bij een nieuwe levering ziet de medewerker juist bij dat model meer fouten. Het netwerk kon tijdens het trainen een patroon vinden dat goed bij de verzamelde foto's paste. Kennelijk paste een deel van het patroon ook bij de opnamesituatie, de leverancier of zelfs bij afzonderlijke voorbeelden.

:::question Een lat in twee mappen
Je hebt duizend latten gefotografeerd. Van elke lat heb je drie bijna gelijke foto's. Je verdeelt de drieduizend foto's willekeurig over training en test. Hoe kan de testuitslag hoog zijn, zelfs wanneer de band op latten van een nieuwe levering vaak de verkeerde beslissing neemt?
:::

**Overfitting** ontstaat wanneer een model zich te sterk afstemt op toevalligheden of bijzonderheden in de gegevens waarmee je het ontwikkelt. De gewenste eigenschap heet *generalisatie*. Een model generaliseert als het bruikbaar blijft op nieuwe gevallen uit de beoogde situatie. Er bestaat ook *underfitting*. Dan is het model of de training zo beperkt dat het zelfs belangrijke patronen in de trainingsvoorbeelden onvoldoende oppakt. Een voorbeeld is een sorteermodel dat alleen de breedte van een lat ziet, terwijl breedte in die verzameling vrijwel niets zegt over haar conditie.

Er kan ook een echt verschil bestaan tussen de omstandigheden van ontwikkeling en gebruik. Een model dat op eiken latten goed werkt, kan tegenvallen bij hout met een ander oppervlak. Dit verschil heet *distributieverschuiving*. Het kan samen met overfitting voorkomen. Een foutentabel vertelt hoe vaak het fout gaat. Om de oorzaak te vinden vergelijk je versies, opnames en partijen. Een nachtproef kan bijvoorbeeld aanwijzen dat de hoeveelheid licht daalt, of dat de werkplaats juist op dat tijdstip hout van een andere leverancier verwerkt.

{{ exercise: 17-015 }}

## Training, validatie en test

De naam van een dataset zegt welk besluit ermee is genomen. Met de **trainingsset** pas je de parameters aan. Je kunt verschillende modellen trainen, bijvoorbeeld met één en met drie verborgen lagen. Met de **validatieset** vergelijk je kandidaten en maak je keuzes over modelgrootte, aantal trainingsronden of de drempel van de sorteerband. Daarna zet je die keuzes vast. Op een afzonderlijke **testset** meet je ten slotte wat het gekozen systeem doet op gevallen die geen rol hebben gespeeld in de ontwikkeling.

Hoe vaker je de instellingen afstemt op een beperkte validatieset, hoe meer mogelijkheden je krijgt om te profiteren van toeval in precies die set. Het kan daarom zinvol zijn verschillende splitsingen te gebruiken voor modelvergelijking. Een eindtest met ongebruikte gegevens blijft een andere vraag beantwoorden. Als het testresultaat aanleiding geeft om de instellingen te wijzigen, wordt die test onderdeel van het ontwikkelproces. Voor een frisse eindbeoordeling leg je dan een nieuwe testset apart.

:::example Drie datasets, drie besluiten
Je hebt 1.200 afzonderlijke latten verdeeld over meerdere leveringen. Je plant op basis van ruimte en tijd ongeveer 60 % voor training, 20 % voor validatie en 20 % voor de eindtest. Dat geeft streefwaarden van $0{,}60 \times 1200=720$ latten en tweemaal $0{,}20 \times 1200=240$ latten. Samen zijn dat alle 1.200 latten.

Elke complete levering gaat naar één set als prestaties op nieuwe leveringen belangrijk zijn. Dan kan de uitkomst iets van de streefwaarden afwijken. Maak vooraf een overzicht van het aantal leveringen, de belangrijkste houtsoorten en het aantal positieve labels per set. Bij weinig leveringen kan een set geen enkel zeldzaam type bevatten. Een extra levering meten helpt dan meer dan de percentages op de laatste lat precies laten kloppen.
:::

{{ exercises: 17-016, 17-017 }}

## Lekken tussen ontwikkeling en beoordeling

Datalekken kunnen ontstaan wanneer informatie beschikbaar komt op een plaats waar ze tijdens gebruik ontbreekt. Als de schadefoto's in een map met de naam *afgekeurd* staan, kan een foutieve gegevensbewerking de mapnaam als invoer doorgeven. In een echte sorteerbeslissing bestaat dat label nog niet. Een foto die na het stempelen van een inspectiemerk is gemaakt, heeft hetzelfde soort probleem. Het merk verraadt de uitslag, terwijl de camera vóór de inspectie moet beslissen.

Ook bij goed gekozen invoervelden kan de splitsing informatie doorlaten. Twee vrijwel gelijke foto's van één lat lijken sterk op elkaar. Een verdeling per foto geeft een model de kans om op een testfoto een exemplaar terug te zien waarop het al heeft geleerd. Daarom wijs je alle foto's van een lat als één groep toe. Afhankelijk van het gebruik is zelfs een grotere groep wenselijk. Bij beoordeling op toekomstige leveringen bewaar je complete partijen of latere tijdvakken voor de eindbeoordeling.

Sommige kenmerkberekeningen verzamelen gegevens over de hele tabel. Een systeem kan bijvoorbeeld scores standaardiseren met een gemiddelde en een spreiding. Bereken die instellingen uit de trainingsset en gebruik vervolgens dezelfde waarden op de andere sets. Zo kan een geteste versie in productie met de parameters uit de trainingsfase uit de voeten. Die volgorde geldt ook voor andere bewerkingen waarvan de instellingen uit data worden afgeleid, zoals het invullen van ontbrekende waarden met een geschatte doorsnee waarde.

{{ exercises: 17-018, 17-019 }}

## Wat leer je van drie trainingsronden?

| Moment | Correct op training | Correct op validatie |
|---|---:|---:|
| Ronde 1 | 75 % | 72 % |
| Ronde 6 | 92 % | 87 % |
| Ronde 14 | 99 % | 81 % |

Stel dat de aantallen volgens een vaste referentie op dezelfde gescheiden verzamelingen zijn gemeten. Ronde 6 scoort in deze vergelijking het hoogst op validatie. Daarna stijgt de trainingsscore nog met 7 procentpunten, terwijl de validatiescore 6 procentpunten daalt. Dat patroon past bij overfitting. Het kan lonen om eerder te stoppen. De maat waarop je stopt, kies je voor het doel. Voor een werkplaats met zeer zeldzame schade kan bijvoorbeeld een telling van gemiste beschadigingen meer informatie geven dan het aandeel juiste voorspellingen.

Steekproeffluctuaties tellen mee. Eén fout extra geeft bij 20 validatievoorbeelden een verschil van 5 procentpunten en bij 200 voorbeelden een verschil van een halve procentpunt. Bij twee modellen die op een kleine set bijna even goed scoren, kan eenvoud aantrekkelijk zijn. Een model met twee gemeten kenmerken kost relatief weinig om na te rekenen en levert een vergelijkingspunt op voor de prestaties van een groot netwerk. Neem de eindtest af met de kandidaat die je op basis van de vooraf gekozen eisen hebt vastgelegd.

{{ exercise: 17-020 }}
