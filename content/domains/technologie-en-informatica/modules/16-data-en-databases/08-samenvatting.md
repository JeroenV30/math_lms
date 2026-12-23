## Van waarneming naar een antwoord

Een ponskaart krijgt betekenis door de afspraak over de plaatsen van de gaten. In een digitaal bestand vervullen het schema en de bijbehorende metadata een vergelijkbare rol. Een getal als 18 kan in een kolom voor het peil staan. Pas met de eenheid, het nulpunt en de meetmethode kun je het getal verbinden met wat buiten is waargenomen. Voor een tijdvergelijking moet je daarbij weten of eerdere en latere registraties onder dezelfde voorwaarden tot stand zijn gekomen.

Een gegevensbankontwerp begint bij de vraag welk feit één rij vertegenwoordigt. Een bak, een geplande poging en een uitvoering kunnen elk een eigen rijsoort zijn. Een primaire sleutel maakt een rij herkenbaar. Met een vreemde sleutel koppelt een rij aan een andere rij, zoals wanneer een uitvoering bij een planning hoort. De keuze van sleutel moet aansluiten op geldige herhalingen. Een datum kan genoeg zijn om dagelijkse rondes te onderscheiden binnen één meetpunt, maar niet wanneer je meerdere geldige uitvoeringen per dag wilt bewaren.

## Van het model naar de uitvoer

Een zoekopdracht kiest kolommen, neemt rijen op volgens voorwaarden, koppelt tabellen of telt waarnemingen. Sta vóór iedere telling stil bij de betekenis van een resultaatrij. Een koppeling die één planning aan twee uitvoeringen verbindt, geeft die planning twee keer terug. Wie alle uitvoeringen telt, wil dat juist zien. Wie wil weten hoeveel planningen minimaal één uitvoering hebben, brengt de uitkomst terug naar één rij of één unieke code per planning.

Een gemeten nul verschilt van een onbekende waarde. Als de peilschaal 0 mm aangeeft, is er een getal waargenomen. Bij een onleesbare peilschaal kun je alleen de mislukte poging bevestigen. Als er geen poging is geregistreerd, is informatie uit het meetplan nodig om de ontbrekende rij te ontdekken. Afzonderlijke tellingen van planningen, pogingen en bekende waarden brengen deze situaties aan het licht.

| Begrip of bewerking | Vraag die je ermee beantwoordt |
|---|---|
| Detailniveau | Welk feit hoort bij precies één rij? |
| Primaire sleutel | Welke waarde of combinatie wijst precies één rij aan? |
| Vreemde sleutel | Naar welke bestaande rij verwijst dit record? |
| Metadata | Volgens welke eenheden, definities en methode lees ik de waarden? |
| WHERE en ORDER BY | Welke rijen neem ik op en in welke volgorde toon ik ze? |
| JOIN | Hoe combineer ik rijen met overeenkomende sleutelwaarden? |
| COUNT(veld) | Hoeveel rijen bevatten een bekende waarde in dit veld? |
| NULL | Welk veld heeft geen bekende waarde? |

## Van uitkomst naar betekenis

Voor een aandeel leg je teller en noemer vast. De teller 'bekende waarden' kan bijvoorbeeld dezelfde zijn in het aandeel over geregistreerde pogingen en het aandeel over geplande pogingen. De betekenis verschilt doordat de noemers andere gebeurtenissen beschrijven. Een percentage zonder aantallen vertelt bovendien niet hoeveel verschil één geval maakt. Toon de aantallen naast het aandeel wanneer je groepen of perioden wilt vergelijken.

Bij een groepsgemiddelde beslis je of je even zwaar wilt wegen per locatie of per waarneming. In het tweede geval telt een locatie naar verhouding van het aantal gemeten waarden. Als groepen in verschillende omstandigheden zijn gemeten, controleer je eerst de uitsplitsingen en pas daarna het totaalcijfer. Voor een bewering over oorzaak en gevolg heb je een opzet nodig die verklaringen kan onderscheiden, bijvoorbeeld door onder vergelijkbare omstandigheden te testen en de verdeling vooraf vast te leggen.

:::example Kiezen wat je rapporteert
Een fictieve inspectie heeft 50 controles gepland. Er staan 40 pogingen in het bestand, waarvan 30 een bruikbare waarde opleveren. Rapporteer voor de dekking van alle geplande controles 30 van 50, dus 60%. Rapporteer voor het aandeel bruikbare waarden bij bekende pogingen 30 van 40, dus 75%. In de registratie hebben tien pogingen geen bruikbare waarde en tien planningen hebben geen pogingrij. Samen verklaren deze twintig gevallen het verschil tussen 50 verwachte en 30 bruikbare controles. De aanpak van ontbrekende pogingrijen kan verschillen van de aanpak bij pogingen met een mislukte aflezing.
:::

## Voor je de toets maakt

Je kunt uitleggen welke scheiding het relationele model aanbrengt tussen de logische gegevens en de fysieke manier waarop ze zijn opgeslagen. Je kunt vanuit een meetvraag bepalen welke feiten in de tabellen thuishoren, welke velden betrouwbaar verwijzen en hoe een zoekopdracht de uitvoer verandert. Controleer bij het rekenen steeds de eenheid en de rij-eenheid. Voor een conclusie over een bredere groep kijk je ook hoe het meetproces die rijen heeft geselecteerd. Volg bij twijfel een resultaat terug naar de gekozen definities en de waarneming die in de tabel is vastgelegd.

{{ quiz }}
