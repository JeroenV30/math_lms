## Een thermostaat met twee standen

Een klimaatkast kan met een eenvoudig verwarmertje op temperatuur worden gehouden. Het element staat aan of uit. In de ene stand geeft het warmte af, in de andere koelt de kast door warmteverlies af zolang de omgeving koeler is. Een temperatuursensor levert de uitkomst waarop de thermostaat zijn beslissing baseert. In een regelmodel kies je ook wanneer die beslissing plaatsvindt, bijvoorbeeld iedere seconde. De echte temperatuur verandert tussen die momenten door.

:::question Vlak op de grens
Een verwarming schakelt in beneden 25 °C en uit zodra de sensor 25 °C bereikt. De sensor meldt na elkaar 24,9 °C, 25,0 °C, 24,9 °C en 25,0 °C. Wat gebeurt er met het schakelen? Bedenk wat je kunt wijzigen als het relais te vaak schakelt.
:::

Een relais kan vaak schakelen wanneer kleine meetverschillen telkens zorgen dat de waarde aan de andere kant van de grens ligt. Elk schakelmoment draagt bij aan het aantal schakelingen dat het onderdeel gedurende zijn levensduur uitvoert. Het systeem kan ook door snel schakelen hoorbaar onrustig worden. Hoe zwaar elk nadeel weegt hangt af van het type schakelaar en van de toepassing.

Je kunt twee grenzen gebruiken. Een thermostaat zet de verwarming aan bij of onder de ondergrens, en uit bij of boven de bovengrens. Tussen beide grenzen blijft de vorige stand behouden. Dit heet **hysterese**. Bij 25 °C kan de verwarming dan aan staan na een koude fase, of uit staan na een warme fase. De gemeten temperatuur alleen volstaat in het tussengebied dus onvoldoende om de stand af te leiden. De toestand uit de vorige stap telt mee.

## Grenswaarden en bandbreedte

De afstand tussen de schakelgrenzen heet hier de schakelbandbreedte. Bij grenzen van 24 °C en 26 °C is die $26\ ^\circ\text{C}-24\ ^\circ\text{C}=2\ ^\circ\text{C}$. Het midden is 25 °C. Het midden van de grenzen is een instelling en hoeft niet overeen te komen met de gemiddelde temperatuur van de kast. Afkoelen en opwarmen hoeven immers niet even snel te gaan. Ook kan de temperatuur na een schakelbesluit nog veranderen doordat het element en de meetomgeving tijd nodig hebben om hun nieuwe toestand te bereiken.

:::example Volg een cyclus
De thermostaat schakelt aan bij hoogstens 24 °C en uit bij minstens 26 °C. In het begin staat hij uit. De sensor meldt 25,2 °C, 24,0 °C, 25,1 °C en 26,0 °C. Bij 25,2 °C ligt de waarde binnen de band en blijft de verwarming uit. Bij 24,0 °C is de aan-grens bereikt. Bij 25,1 °C blijft de verwarming aan omdat de waarde nog in het tussengebied ligt. Bij 26,0 °C is de uit-grens bereikt. De twee waarden binnen de band leidden elk tot behoud van de voorafgaande stand.
:::

{{ exercises: 03-013, 03-014, 03-015 }}

## Een eenvoudige voorspelling van de cyclustijd

Voor een eerste vergelijking kun je de kast benaderen met twee vaste tempo's. Veronderstel dat de sensor zonder vertraging meet, dat het warmtetempo constant is in de aan-stand en het koeltempo constant in de uit-stand. In die vereenvoudiging geldt voor elk traject de schakelbandbreedte gedeeld door de grootte van het temperatuurtempo. Je krijgt zo een schatting van de tijd voor één opwarming en één afkoeling.

:::example Van temperatuurbereik naar tijd
Neem grenzen van 22 °C en 24 °C, een opwarmtempo van 0,5 °C per minuut en een afkoeltempo waarvan de grootte 0,25 °C per minuut is. De bandbreedte is 2 °C. Opwarmen kost $2\ ^\circ\text{C}/(0{,}5\ ^\circ\text{C}/\text{min})=4\ \text{min}$. Afkoelen kost $2\ ^\circ\text{C}/(0{,}25\ ^\circ\text{C}/\text{min})=8\ \text{min}$. Eén volledige cyclus duurt in het model 12 min. Afkoelen duurt twee keer zo lang, in overeenstemming met een half zo groot tempo.
:::

Bij gelijkblijvende tempo's maakt een bredere band de cyclus langer en neemt het gemiddeld aantal schakelingen per uur af. De temperatuur mag dan over een groter bereik variëren. Als je in een klimaatkast slechts een kleine afwijking toestaat, moet je die variatie toetsen op de relevante meetplaats. Je kunt dan bijvoorbeeld een actuator overwegen die het vermogen geleidelijk kan veranderen. De kosten en de mogelijke storingen van die variant horen in dezelfde vergelijking.

{{ exercises: 03-016, 03-017 }}

## Twee grenzen ingesteld, drie waarden te controleren

Stel dat de verwarming bij 26 °C uitgaat en de temperatuur daarna toch nog doorloopt tot 26,7 °C. De ingestelde bovengrens bepaalt de beslissing, terwijl het gemeten maximum de prestatie bepaalt. Een warmtebron kan na uitschakelen nog warmte afgeven en de sensor kan reageren op lucht die eerder verwarmd werd. Beschrijf daarom naast de schakelgrenzen ook de toegestane minimum- en maximumtemperatuur van de te regelen toestand.

Kies tijdens een proef een beginstand, laat meerdere cycli verlopen en leg zowel de meetreeks als de schakelopdrachten vast. Een patroon van twee schakelingen vlak na elkaar vraagt een andere verklaring dan een overschrijding die na elke uitschakeling even groot is. Bij te ruime uitslagen kun je de grenzen verplaatsen, het meetpunt heroverwegen of onderzoeken of het element te groot is voor het volume. Welke aanpassing het meest helpt hangt af van wat je in de tijdreeks ziet.

De kast laat zien dat herhaald stijgen en dalen deel van het gewenste gedrag kan zijn. Bij een eenvoudige thermostaat beoordeel je de cyclus op onder meer de uitersten en de schakelfrequentie. In de volgende les gaat het om een ander doel. Daar moet na een verstoring de afwijking stap voor stap kleiner worden, zodat een bewegend onderdeel uiteindelijk dicht bij één positie blijft.
