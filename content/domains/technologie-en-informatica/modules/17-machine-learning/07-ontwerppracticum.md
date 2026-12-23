## Een band voor retouronderdelen

Een kringloopwerkplaats sorteert houten latten die uit oude meubels zijn gehaald. Een lat krijgt label 1 als een medewerker tijdens een inspectie een zichtbare barst of een loszittende splinter vaststelt. De controleurs passen een vaste werkinstructie toe. Kleine krassen blijven onder label 0. Het systeem moet latten met label 1 naar de controlebak sturen, zodat een medewerker kan bepalen of ze nog bruikbaar zijn. We gebruiken drie fictieve modellen en vaste aantallen om het ontwerp na te rekenen.

De productieleider specificeert twee eisen voor een proef bij normale aanvoer. De sorteerband moet op iedere 200 aangeboden latten ten minste 85 % van de latten met label 1 vinden en maximaal 30 latten naar controle sturen. In die proef zitten 20 latten met label 1. De controleur wil bovendien weten hoeveel onbeschadigde latten de machine onnodig naar de controlebak stuurt. Dat is een wens die je pas vergelijkt tussen varianten die aan beide eisen voldoen. Noteer deze afweging vóór je de uitkomsten vergelijkt. Bedenk ook welke tijdmeting je nodig zou hebben als de controleplaats een vaste werkduur per uur kan vrijmaken.

{{ exercise: 17-030 }}

## Een eenvoudige regel naast een model

De eerste variant gebruikt alleen de lengte van donkere lijnen als vaste beslisregel. Daardoor is de berekening eenvoudig te volgen. Deze variant kan langgerekte schaduwen te zwaar meewegen. De tweede variant gebruikt meerdere gemeten beeldkenmerken in één geleerd model, waaronder onderbrekingen aan de rand. De derde variant gebruikt hetzelfde model, op een lagere drempel. Neem bij de vergelijking aan dat ieder voorwerp in de proef van een referentielabel is voorzien. De resultaten horen bij dezelfde validatiepartij en dezelfde invoer voor alle varianten.

| Variant | TP | FP | FN | TN |
|---|---:|---:|---:|---:|
| A, vaste regel | 16 | 9 | 4 | 171 |
| B, geleerde score met hogere drempel | 17 | 10 | 3 | 170 |
| C, geleerde score met lagere drempel | 19 | 17 | 1 | 163 |

:::example Een keuze met twee dwingende eisen
Voor variant A is de recall $16/20=80\,\%$ en het aantal controles $16+9=25$ latten. De controleur heeft ruimte over, terwijl vier beschadigde latten de voorraad bereiken. Bij B geeft $17/20=85\,\%$ precies de gevraagde recall. De controlebak bevat $17+10=27$ latten. Bij C stijgt de recall naar $19/20=95\,\%$ en komen er $19+17=36$ latten in de controlebak. De lagere drempel vangt twee beschadigde latten op die B miste en stuurt zeven extra gezonde latten naar controle.

B is de enige variant die beide eisen haalt. De controle van de aantallen maakt ook de beschikbare ruimte zichtbaar. B heeft drie plaatsen over in de controlebak per 200 latten. Als bij een grotere doorstroom meerdere partijen achter elkaar komen, wil je weten of die marge volstaat voor een piek. De validatiepartij is daarom geschikt voor deze eerste vergelijking, terwijl de acceptatie een afzonderlijke proef nodig heeft.
:::

{{ exercise: 17-031 }}

## Van een berekening naar een proef

Om een nieuw exemplaar van het sorteersysteem te beoordelen, geef je de werkers vooraf dezelfde definitie van schade. Spreek af hoe ze met twijfel omgaan. Laat voor een deel van de latten twee controleurs onafhankelijk labelen en bespreek welke criteria verschillen opleveren. De referentie kan anders per werkplek of per dag drijven. Bewaar bij iedere lat een partijcode en het resultaat van de controle. Dat maakt het mogelijk later na te gaan of afwijkingen samenvallen met een specifieke leverancier of camera.

Zet vooraf een nieuwe partij apart en leg de variant uit de validatie vast. Voer eerst een proef uit waarin je de acties registreert zonder producten uit de natuurlijke werkstroom over te slaan. Inspecteer de latten uit beide voorspelde klassen. Anders kun je de gemiste latten niet tellen. Schrijf van tevoren op of de capaciteitsgrens bij een variabel aanbod per 200 latten of per tijdseenheid wordt gemeten. In het tweede geval wil je ingangssnelheid en verwerkingstijd per controlegeval registreren. Bij een maximale controlelast van 30 latten per 200 is niet gegarandeerd dat in ieder kwartier dezelfde voorraad in de controlebak ontstaat.

De eerste afzonderlijke proef levert 200 latten op, waarvan er 20 daadwerkelijk beschadigd zijn. Variant B stuurt 30 latten naar de controlebak, waaronder 16 beschadigde exemplaren. De capaciteitseis is gehaald en de recall is 80 %. Het tekort is één opgevangen beschadigde lat ten opzichte van de gestelde grens. Documenteer dat resultaat en onderzoek waar de vier gemiste latten vandaan komen. Als je een verbetering ontwerpt en die op deze gevallen afstemt, heb je een andere eindproef nodig voor de gewijzigde versie.

{{ exercise: 17-032 }}

## Controle op verandering tijdens gebruik

Controleer ook de delen van het systeem die buiten de score vallen. De camera kan onder een andere hoek worden vastgezet. Een bewegende lat kan een onbruikbare uitsnede opleveren. De actuator kan na een beslissing te laat reageren. Leg daarom minstens vast of er een geldige opname was, welke score het model gaf, welk pad de machine koos en waar de lat uiteindelijk terechtkwam. Dan kun je onderscheid maken tussen het missen van een barst op de foto en het uitblijven van een fysieke beweging.

Met periodieke steekproeven uit de voorraad meet je of de machine schade doorlaat. Een andere lichtbron kan gezond en beschadigd hout in de foto meer op elkaar laten lijken. Een verandering van de aanvoer kan tegelijk het werk van de controleur zwaarder maken. Bespreek daarom wie de invoer mag stopzetten of op handmatige controle kan overschakelen wanneer de werkstroom te vaak van de beproefde omstandigheden afwijkt. Een vooraf afgesproken manier van terugschakelen maakt het mogelijk de modelkeuze te herzien terwijl de werkplaats doorwerkt.

{{ exercise: 17-033 }}

## Ontwerp voor een drukkere ochtend

:::challenge Een capaciteitsgrens verandert
Stel dat de werkplaats 400 latten in één uur krijgt. Naar verwachting lijkt die stroom qua schade en modeluitkomsten op tweemaal de validatiepartij. De controleur kan tijdens dat uur 50 latten nakijken. Werk een ontwerpvoorstel uit met minstens twee varianten. Je mag korter achter elkaar aanvoeren, menselijke capaciteit toevoegen of een andere opnamemethode voorstellen.

Reken per bestaand model eerst de verwachte controlelast en de verwachte recall uit. Licht toe welke eis op welke manier in het gedrang komt. Kies daarna één ontwerpaanpassing en beschrijf wat je op een validatiepartij zou meten om er een kandidaat mee te kiezen. Schrijf tot slot een acceptatieproef voor een ongebruikte partij uit. Volg daarin zowel de recall als de bezetting van de controleplaats. Vermeld hoe je de kans op capaciteitsproblemen in een tijdelijk drukke periode zichtbaar maakt.
:::

{{ exercise: 17-034 }}
