## Wat een fout met het model doet

Een nieuwe sorteerband begint zonder beproefde instelling. In een begeleide training maakt het model voor een foto een voorspelling en vergelijkt die met het label. De leerregel gebruikt het verschil om de parameters aan te passen. Je kunt zo een programma schrijven dat op verschillende locaties met dezelfde leerregel draait en toch per locatie andere gewichten oplevert. De voorbeelden op elke locatie sturen de correcties.

:::question Welke kant moet de score op?
Een medewerker markeert een foto als beschadigd. Het perceptron komt uit op een negatieve score. Als je een positief gewicht verhoogt voor een kenmerk met waarde 3, gaat de score van deze foto dan omhoog of omlaag? Wat gebeurt er met een andere foto waarop dat kenmerk nul is?
:::

Schrijf $y$ voor het gewenste label, $\hat y$ voor het voorspelde label en $\eta$ voor de *leersnelheid*, een positief getal dat de grootte van de stap bepaalt. Eén gebruikelijke perceptronregel luidt:

$$
\Delta w_i=\eta(y-\hat y)x_i
$$

$$
\Delta b=\eta(y-\hat y)
$$

Je telt elke wijziging op bij de oude waarde. Als gewenst en voorspeld label gelijk zijn, is de wijziging nul. Bij een gemiste positieve foto is $y-\hat y=1$. De score van die foto gaat omhoog: ieder aangepast gewicht levert voor dit specifieke voorbeeld $\eta x_i^2$ extra scorepunten op en de bias stijgt eveneens. Bij een onterechte positieve voorspelling is het verschil $-1$ en gaat de score op het getoonde voorbeeld omlaag. Voor andere voorbeelden hangt het effect van hun kenmerken af. Een reeks correcties kan daardoor tijdelijk eerder goede antwoorden bederven.

:::example Eén trainingsstap narekenen
Een beschadigde lat heeft meetwaarden $(2,1)$. Voor de handberekening gebruiken we een vaste schaal waarop beide meetwaarden als getallen worden ingevoerd. De oude gewichten zijn 0 en 0, de bias is $-1$ en de leersnelheid is $0{,}5$. Het model geeft een score van $-1$ scorepunt en voorspelt 0. Het gewenste label is 1.

Voor het eerste gewicht komt er $0{,}5 \times 1 \times 2 = 1$ bij en voor het tweede $0{,}5 \times 1 \times 1 = 0{,}5$. De bias stijgt met $0{,}5$ scorepunt naar $-0{,}5$ scorepunt. De nieuwe score voor deze foto is $2+0{,}5-0{,}5=2$ scorepunten. Met de nieuwe parameters behoort de foto tot de voorspelde positieve klasse. Of dit ook voor andere beschadigde latten geldt, moet nog worden gemeten.
:::

{{ exercises: 17-009, 17-010 }}

## Wanneer één tussenstap te weinig is

Eén perceptron trekt één rechte grens in een vlak met twee kenmerken. Een **neuraal netwerk** kan verscheidene rekeneenheden achter elkaar zetten. Een verborgen laag ontvangt waarden uit de invoer of uit een eerdere laag. Haar uitkomsten worden weer invoer voor een volgende laag. Iedere eenheid berekent eerst een gewogen som met een bias en past dan een *activatiefunctie* toe. Zo'n functie bepaalt hoe een som doorwerkt in de volgende laag.

Een veelgebruikte eenvoudige functie is ReLU. Voor een negatieve invoer geeft die functie nul terug. Voor een positieve invoer geeft ze dezelfde waarde terug. Met $a(z)=\max(0,z)$ heb je dus op een rekenmachine alleen een vergelijking met nul nodig. Het knikpunt is van belang. Als alle lagen uitsluitend gewogen sommen met constante termen zouden berekenen, kun je de sommen in elkaar invullen. De complete berekening komt dan opnieuw neer op één gewogen som met een constante. Door activaties zoals ReLU kan voor verschillende invoergebieden een andere deelberekening actief zijn.

![Schema van invoer, een verborgen laag met twee rekeneenheden en een eindscore](/images/technologie-en-informatica/m17-neurale-lagen.svg "Een eenvoudig netwerk. Iedere eenheid in de verborgen laag ontvangt beide invoerwaarden.")

:::example Twee tussenwaarden en een eindscore
Een sensor leest twee afwijkingen $x_1$ en $x_2$ uit op een vaste schaal. We bouwen twee tussenwaarden. De eerste reageert alleen als $x_1$ groter is dan $x_2$. De tweede reageert als $x_2$ groter is dan $x_1$. Met ReLU worden ze $h_1=\max(0,x_1-x_2)$ en $h_2=\max(0,x_2-x_1)$. De uitgang telt ze op en trekt 1 scorepunt af. Bij $(4,1)$ komt uit de eerste eenheid 3 en uit de tweede 0. De score is $3-1=2$ scorepunten, zodat de machine 1 voorspelt.

Controleer de werking door beide waarden om te wisselen. De tweede eenheid geeft nu 3 en de eerste 0. De eindscore blijft gelijk. Bij gelijke waarden vallen beide eenheden stil en daalt de score tot $-1$ scorepunt. Op invoerparen die alleen 0 en 1 bevatten, geeft dit netwerk 1 bij precies één markering. Een hard gecodeerde oplossing voor die taak blijft eenvoudiger. Het voorbeeld laat zien wat de verborgen laag aan de vorm van een beslissing toevoegt.
:::

{{ exercises: 17-011, 17-012 }}

## Een fout verdelen over veel gewichten

In een groter netwerk zie je aan één verkeerd label zelden welk gewicht moet veranderen. Een veelgebruikte aanpak berekent daarom tijdens training eerst een maat voor de fout, de **verliesfunctie**. Die gebruikt doorgaans de ruwe uitvoer of een omgezette kansschatting, zodat je ook verschil ziet tussen twee voorspellingen die bij dezelfde drempel hetzelfde label krijgen. Een model dat een beschadigde lat een hogere score geeft, kan dichter bij het gewenste antwoord komen zonder dat het label al omslaat.

*Terugpropagatie* berekent hoe gevoelig het verlies lokaal is voor veranderingen van de gewichten. De berekening volgt met de kettingregel de bijdragen vanaf de latere lagen terug naar de eerdere lagen. Een optimalisatieprocedure gebruikt de gevoeligheden om de parameters te veranderen. De trainingsstap blijft te ontleden in een voorspelling, een berekend verlies, de gevoeligheid per parameter en een verandering van de parameters. Die volgorde maakt ook duidelijk waarom de referentielabels nodig zijn voor deze vorm van training.

:::example Waarom een score meer vertelt dan een hard label
Een klein oefenmodel levert waarden tussen 0 en 1. Als verlies voor één voorbeeld kiezen we het kwadraat van het verschil tussen de waarde en het label. Voor een voorbeeld met label 1 levert model A de waarde 0,2 en model B de waarde 0,4. Beide zitten onder de beslisdrempel 0,5 en geven dus label 0. De verliezen bedragen respectievelijk $(1-0{,}2)^2=0{,}64$ en $(1-0{,}4)^2=0{,}36$. Het lagere verlies laat zien dat het tweede model op deze ene foto dichter bij het doel ligt. Een berekening over veel voorbeelden moet uitwijzen of dat ook voor andere foto's geldt.
:::

{{ exercise: 17-013 }}

## Training en gebruik vragen andere controles

Zodra je een model hebt gekozen voor de sorteerband, gebruik je voor nieuwe latten dezelfde kenmerkberekening en leg je de gewichten voor die versie vast. Voor een normale voorspelling heeft de band alleen de nieuwe invoer nodig. De labels zijn beschikbaar tijdens training en bij latere controleproeven. Als een medewerker een fout ontdekt, kun je die registreren en bij een volgende training meenemen. Het wijzigen van de gewichten vormt een nieuwe modelversie, die opnieuw moet worden beoordeeld.

Training kost tijd doordat het programma de bewerkingen voor veel voorbeelden uitvoert en gevoeligheden berekent. Voorspellen gebruikt doorgaans alleen de berekening van invoer naar uitvoer. Ook die berekening kan voor de werkplaats te traag zijn als de aftakking al schakelt voordat het antwoord beschikbaar is. Meet daarom hoeveel tijd één lat van opname tot beslissing kost. Voor een volle stroom telt ook hoeveel beslissingen per minuut het systeem kan volhouden. De bruikbaarheid van een architectuur hangt mede af van die eisen.

{{ exercise: 17-014 }}
