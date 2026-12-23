## Snel, groot en blijvend

Een processor kan zo snel rekenen dat het wachten op instructies en gegevens een groot deel van de tijd kost. Stel dat een fotobewerker voor elk beeldpunt eerst naar zijn bestand op de SSD zou gaan om de waarde op te zoeken. Dan is de snelheid van die opslag mede bepalend voor de snelheid van de berekening. Je kunt het beeld vooraf in het werkgeheugen plaatsen. Als de bewerking telkens naar naburige plekken kijkt, helpt het om daarvan nog kleinere delen dicht bij de processor te bewaren. Je moet dan wel bijhouden welke gegevens waar te vinden zijn en op welk moment een gewijzigde waarde blijvend wordt bewaard.

:::question Waar voorkomt een kopie wachttijd?
Een lijst van duizend getallen wordt tweemaal achter elkaar uitgelezen. Wanneer is het zinvol om kopieën van een deel van de lijst in sneller geheugen te houden? Bedenk wat er gebeurt als het snelle geheugen veel kleiner is dan de lijst.
:::

De **geheugenhiërarchie** combineert technieken met verschillende capaciteiten, toegangstijden en kosten per byte. Binnen de processor vormen **registers** de kleine verzameling direct beschikbare waarden waarmee instructies rekenen. Tussen registers en het werkgeheugen zitten **caches** die automatisch delen van geheugen vasthouden. Vaak zijn er meerdere cacheniveaus: het eerste is klein en snel, volgende niveaus zijn groter met gewoonlijk meer toegangstijd. In **RAM** staan de actieve instructies en gegevens die snel beschikbaar moeten zijn. Langdurig bewaren gebeurt in **persistente opslag**, bijvoorbeeld een SSD. De gebruikelijke caches en het gebruikelijke werkgeheugen verliezen hun inhoud bij volledige uitschakeling. Bewaren als bestand voegt een andere garantie toe dan alleen ruimte reserveren waarin een programma werkt.

Met capaciteit bedoelen we hoeveel gegevens ergens in passen. Een bestand van 4 MiB vraagt 4 maal 2²⁰ bytes, want een MiB staat voor 1 048 576 byte. In een tabel met producten kunnen ook decimale voorvoegsels staan: een MB is 1 000 000 byte. Tijd ziet er anders uit. Een nanoseconde is een miljardste seconde terwijl een milliseconde een duizendste seconde is. Een kleine wachttijd per verzoek kan bij duizenden of miljoenen verzoeken een meetbaar verschil maken. We gebruiken leswaarden die de werking laten zien. In een echte meting hangen de cijfers onder meer af van het type geheugen, de gebruikte processor en concurrerend verkeer.

{{ exercises: 09-010, 09-011 }}

## Caches en plaatselijkheid

Voor een cache is het nuttig als een programma terugkomt bij gegevens die het recent gebruikte. We noemen dat plaatselijkheid in de tijd, of **temporele lokaliteit**. Een lus die een kleine tabel vaak gebruikt, is een voorbeeld. Bij **ruimtelijke lokaliteit** ligt het volgende gevraagde adres vermoedelijk in de buurt van het huidige. Een programma dat een foto van links naar rechts doorloopt en de beeldpunten aaneengesloten in geheugen heeft staan, benut die nabijheid. De cache haalt gewoonlijk een blok van opeenvolgende bytes tegelijk op. Wanneer je eerst één element nodig hebt en kort daarna zijn buur, kan de tweede aanvraag profiteren van wat bij de eerste werd opgehaald.

Een treffer betekent dat het gezochte gegeven in de geraadpleegde cache aanwezig is. Bij een misser wordt het op een volgend niveau gezocht. Als de cache vol is, kan bij het ophalen van een blok een ander blok plaatsmaken. Herhaal je een lange rij in dezelfde richting op een lescache die altijd het langst ongebruikte blok weggooit, dan kunnen de vroegste verzoeken van de tweede ronde precies de blokken verdringen die je aan het einde van die ronde nodig hebt. Het feit dat een patroon herhaald wordt, garandeert dus weinig als de afstand tussen twee verzoeken naar hetzelfde blok te groot is.

:::example Vier buren in één blok
Veronderstel een cacheblok van 32 B en een rij van acht waarden van elk 8 B. De rij begint precies op een blokgrens. Het geheugen wordt van links naar rechts gelezen, elke waarde één keer. De cache begint leeg en heeft voldoende ruimte voor beide gebruikte blokken.

De deling 32 B door 8 B geeft vier waarden per blok. Wanneer waarde 1 wordt opgevraagd, laadt de cache het eerste blok en zijn waarden 2, 3 en 4 meteen beschikbaar. Waarde 5 levert een misser op die ook de waarden 6 tot en met 8 binnenbrengt. Het rekenresultaat is twee missers en zes treffers, dus 75% treffers. Controleer het door de bladzijde om te draaien: als je de rij opnieuw leest terwijl beide blokken nog in cache staan, zijn er acht treffers. Een koude start en herhaald gebruik geven verschillende resultaten bij dezelfde rij.
:::

{{ exercises: 09-012, 09-013, 09-014 }}

## Gemiddelde toegangstijd

In een model met één cache betaal je $t_c$ voor iedere raadpleging, ook voor een misser. Alleen bij een misser betaal je bovenop $t_c$ nog $p$ voor het vervolg. Als de fractie missers $m$ is, wordt de gemiddelde tijd $t = t_c + m p$. De aanduiding **extra** bij de kosten van een misser is belangrijk. Krijg je in een opgave de totale tijd van een misser, dan heb je de cachecontrole daarin al betaald. Je kunt in dat geval het gemiddelde vormen door de tijden van beide uitkomsten met hun fracties te wegen.

:::example Een gemiddelde dat kleiner is dan een misser
Neem 100 onafhankelijke aanvragen. Een cachecontrole duurt 2 ns. In 90 gevallen is het gegeven aanwezig. De andere 10 moeten daarna 60 ns extra op geheugen wachten. Bij opeenvolgende afhandeling betalen alle aanvragen samen 200 ns voor de controle en de 10 missers samen 600 ns extra. De totale tijd is 800 ns. Dat geeft 8 ns per aanvraag. De uitkomst ligt tussen 2 en 62 ns, de twee mogelijke toegangstijden in dit model. Als de hit-rate stijgt, moet de gemiddelde tijd in dit model afnemen. Een systeem dat aanvragen laat overlappen, kan dezelfde verdeling van wachttijden hebben en toch een andere doorvoer halen.
:::

{{ exercises: 09-015, 09-016 }}

## Bestand, werkversie en schrijfbewerkingen

Als je een tekstbestand opent, lees je inhoud uit persistente opslag of uit een eerdere kopie die het besturingssysteem vasthoudt in RAM. De editor werkt aan geheugen voor zijn eigen documenttoestand. Als je een letter toevoegt en een stroomonderbreking optreedt, hangt het van de uitgevoerde schrijfbewerkingen af of de wijziging na de herstart terugkomt. Een editor kan automatisch of op verzoek opslaan. Een succesvolle gewone schrijfopdracht aan het besturingssysteem kan betekenen dat de bytes zijn overgenomen in een buffer voor latere verwerking. Bij een eis over stroomuitval moet je controleren welke opdracht en opslagconfiguratie werkelijk bevestigen dat de relevante gegevens duurzaam zijn vastgelegd.

Een vergelijkbaar onderscheid speelt bij prestaties. Hoeveel bytes per seconde een apparaat bij lange aaneengesloten overdrachten leest, heet zijn **doorvoer**. De **latentie** is de tijd voor een afzonderlijke aanvraag. Een grote reeks bestanden openen kan veel afzonderlijke aanvragen uitlokken, al tellen ze samen weinig megabytes. Wanneer een gebruiker gaat typen in een al geladen editor, is de vertraging van de eerste reactie gewoonlijk interessanter dan het maximumaantal tekens dat in een seconde kan worden verwerkt. In het practicum leg je daarom vast welk interval je meet en voor welke toepassing.

{{ exercises: 09-017 }}
