## Wat een computer samenbrengt

Een opgeslagen programma maakt een reeks bewerkingen adresseerbaar. De processor haalt telkens een instructie op waarvan het adres door de programmateller wordt aangegeven. De besturing decodeert het patroon, waarna de bijbehorende handelingen worden uitgevoerd. Een sprong verandert de volgorde van ophalen. Registerwaarden en geheugenplaatsen onthouden wat een reeks bewerkingen al heeft opgeleverd. Je kunt de toestand van een kleine machine stap voor stap reconstrueren door per instructie zowel de programmateller als de waarden te volgen. Een stap waarbij een geheugengegeven wordt gelezen, verandert op zichzelf nog niet welke instructie volgt.

Een klok geeft het ritme van de uitvoering aan. Tijd bepalen betekent daarom eerst uitzoeken hoeveel instructies daadwerkelijk worden uitgevoerd en hoeveel cycli voor deze uitvoering nodig zijn. Meer instructies of meer wachttijd per instructie kunnen het effect van een hogere klokfrequentie overtreffen. Een kleine leesbare kopie dicht bij de processor bespaart tijd wanneer een programma vaak naar dezelfde of naburige adressen vraagt. De rest van de actieve gegevens blijft beschikbaar in werkgeheugen. Persistente opslag dient voor een andere termijn, bijvoorbeeld om bij de volgende start de bewaarde versie van een document te lezen.

## Waar de wachttijd kan zitten

| Begrip of relatie | Betekenis in deze module |
| --- | --- |
| Programmateller | Register met het adres van de te lezen instructie in het lesmodel |
| Instructiecyclus | Ophalen, decoderen en uitvoeren, met zo nodig schrijven van het resultaat |
| Uitvoertijd $t = N c / f$ | $N$ instructies, gemiddeld $c$ cycli per instructie en klokfrequentie $f$ in cycli per seconde |
| Cachetijd $t = t_c + m p$ | Tijd $t_c$ voor iedere raadpleging plus de misserfractie $m$ maal de extra tijd $p$ |
| Capaciteit, latentie en doorvoer | Hoeveel erin past, hoe lang één verzoek duurt en hoeveel werk per tijdseenheid klaar kan zijn |
| Proces en scheduler | Een uitvoering met eigen toestand en de voorziening die processortijd toewijst |
| Virtuele adresruimte | Een proces werkt met eigen adressen die via een toewijzing naar fysiek geheugen verwijzen |
| Systeemaanroep en driver | Een applicatie vraagt een dienst aan de kernel en een driver behandelt apparaatspecifiek werk |
| Abstractie | Een afgesproken grens waarachter de lagen uitvoeringsdetails kunnen beheren |

Controleer een uitkomst in de eenheid die betekenis heeft voor de onderzoeksvraag. Een instructietijd van 2 ns kan voor één handeling nauwelijks van belang zijn en voor miljoenen handelingen een deel van de gemeten vertraging verklaren. Bij advies op basis van een percentage trefkansen vermeld je wat de rest van de tijd kost. Sommige cijfers beschrijven werk dat gelijktijdig gedaan kan worden. Alleen als de stappen werkelijk op elkaar wachten, kun je hun tijden optellen voor een schatting van de zichtbare reactie.

## Van toets naar teken en bestand

De toetsaanslag begint als een gebeurtenis die het invoerapparaat meldt. De betekenis hangt onder meer af van de toetsenbordindeling, de overige ingedrukte toetsen en de context van de toepassing. Zodra de editor tekstinvoer krijgt, verandert zijn documenttoestand. De weergave kiest vormen voor de tekens en levert een volgend schermbeeld. Elk deel van deze keten steunt op processor, geheugen en afspraken met andere software en hardware. Een toepassing kan tekst verwerken zonder alle details van het toetsenbord te kennen. Dankzij de scheiding tussen tekst en afbeelding kun je ook het lettertype wijzigen zonder de ingevoerde tekenwaarden te veranderen.

De reactie op het scherm laat zien dat de nieuwe toestand op een bepaald moment voor de beeldvorming beschikbaar was. Voor de latere versie op de SSD telt wanneer een opslaghandeling afgerond is en welke garanties de gebruikte route biedt. Een meting van reactietijd wordt daarom een proef met een eigen begin- en eindpunt. De proef op gegevensbehoud begint bij een nauwkeurig omschreven opslagbevestiging en eindigt na een herstart wanneer je de opgeslagen inhoud opnieuw leest.

## Laat zien wat je kunt

Bij een nieuwe casus kun je benoemen welke invoer, verwerking en uitvoer je volgt en welke laag voor iedere overgang verantwoordelijk is. Je kunt laten zien dat een verkeerde uitkomst of een te late reactie verschillende verklaringen heeft. Als een apparaatmelding er al was en de volgende toepassing lang niet aan de beurt komt, kun je processortijd onderzoeken. Komt de aangepaste teksttoestand op tijd maar laat het beeld op zich wachten, dan zoek je later in de keten. In beide gevallen kies je meetpunten rond de veronderstelde oorzaak.

In de toets bereken je de tijd van bewerkingen en geheugenaanvragen, leid je de volgorde van instructie- en invoerstappen af en beoordeel je ontwerpkeuzes in nieuwe situaties. Zet bij iedere berekening eerst de eenheden en de aannames bij elkaar. Als je een ontwerp beoordeelt, toets je elke harde eis voordat je kosten of snelheid als doorslaggevend argument gebruikt.

{{ quiz }}
