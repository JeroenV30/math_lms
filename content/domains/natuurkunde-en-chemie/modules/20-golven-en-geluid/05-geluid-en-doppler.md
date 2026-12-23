Een stationaire microfoon registreert een toon uit een rijdende luidspreker. De melder op de luidspreker geeft voor het passeren en daarna dezelfde ingestelde frequentie aan. Toch meet de microfoon twee verschillende waarden. Wat bepaalt welke waarde de microfoon ontvangt?

:::question Dezelfde lucht
Stel dat twee opeenvolgende verdichtingen zich vanaf hun vertrek allebei met dezelfde snelheid door de lucht bewegen. Hoe kan de afstand tussen die twee toch kleiner worden als de bron naar een waarnemer rijdt?
:::

## Druk, toon en snelheid

Een luidsprekermembraan duwt bij het naar voren bewegen op de omringende lucht. Er ontstaat lokaal een drukstijging. Lucht verder van het membraan wordt daardoor ook samengedrukt en komt iets later in beweging. Bij de teruggaande beweging van het membraan ontstaat een drukdaling. De opeenvolging van kleine drukveranderingen die zich zo voortplant, kan de lucht bij een microfoon laten trillen. De microfoon zet haar eigen lokale respons om in een elektrisch signaal. Een periode in de drukmeting valt bij een zuivere toon samen met één periode van dat signaal.

Een hoge frequentie wordt bij een zuivere toon doorgaans als een hogere toon gehoord. De geluidssterkte hangt samen met de vermogenstoevoer en de drukamplitude. De waargenomen luidheid hangt ook af van frequentie en van het gehoor. Daardoor geven een hoorbare verandering in luidheid en een verandering in toonhoogte informatie over verschillende eigenschappen van het signaal. Bij lage amplitudes mag je de drukgolven die op één plaats samenkomen optellen. Voor kleine golven is de snelheid van geluid in rustige lucht rond $20\ ^\circ\text{C}$ ongeveer $343\ \text{m/s}$. Bij $0\ ^\circ\text{C}$ is ze ongeveer $331\ \text{m/s}$. De grotere snelheid in warmere lucht kan een verschil maken bij een nauwkeurige tijdmeting.

:::example Een korte looptijd
Een bron geeft een korte puls. Twee microfoons staan langs de voortplantingsrichting op $1{,}70\ \text{m}$ van elkaar. Hun klokken zijn gesynchroniseerd. Bij een snelheid van $343\ \text{m/s}$ voorspelt het model een tijdsverschil van

$$
\Delta t=\frac{1{,}70\ \text{m}}{343\ \text{m/s}}
\approx 0{,}00496\ \text{s}.
$$

Dat is ongeveer $4{,}96\ \text{ms}$. Eén meter kost rond de $3\ \text{ms}$, dus de orde van grootte klopt. De tijdstippen moeten in dezelfde puls worden gekozen. In een ruimte met terugkaatsing kun je letten op het eerste duidelijke signaal bij elke microfoon.
:::

{{ exercises: 20-022, 20-023 }}

## Een luchtkolom begrenst de golf

Veel muziekinstrumenten maken gebruik van een luchtkolom. Bij een star en dicht buiseinde kan lucht nauwelijks langs de as bewegen. Het is in het ideale model een knoop voor de luchtverplaatsing. De druk kan daar juist sterk veranderen. Bij een open einde kan de druk zich ongeveer aanpassen aan de omgeving. Daar ligt in het eenvoudige model een drukknoop en een buik voor de luchtverplaatsing. De plaats van het effectieve open einde ligt bij een echte buis vaak iets buiten de fysieke rand. Deze eindcorrectie beïnvloedt vooral nauwkeurige metingen en hangt af van de vorm en afmetingen van de opening.

Gebruik aan beide uiteinden hetzelfde soort grootheid om patronen te tekenen. Voor luchtverplaatsing hoort bij een buis met twee open uiteinden in de grondmodus een buik bij elk uiteinde en een knoop ertussen. Twee opeenvolgende buiken liggen een halve golflengte uit elkaar, zodat $L=\lambda_1/2$. Bij één gesloten en één open einde past in de grondmodus een kwart golflengte tussen de knoop en de aangrenzende buik. Dan geldt $L=\lambda_1/4$. Telkens als je in die tweede buis een halve golflengte extra tussen de uiteinden legt, krijg je weer een knoop en een buik aan de juiste kanten. Daarom levert het model voor die buis de oneven veelvouden van de grondfrequentie op.

:::example Dezelfde buis met twee verschillende randen
Neem een buis met effectieve lengte $0{,}500\ \text{m}$ in het ideale model, bij een geluidssnelheid van $343\ \text{m/s}$. Beide uiteinden open geeft $\lambda_1=2L=1{,}00\ \text{m}$ en dus $f_1=343\ \text{Hz}$. Sluit één uiteinde en houd de effectieve lengte voor de vergelijking gelijk. Nu is $\lambda_1=4L=2{,}00\ \text{m}$.

$$
f_1=\frac{343\ \text{m/s}}{2{,}00\ \text{m}}
=171{,}5\ \text{Hz}
$$

Afgerond krijg je $172\ \text{Hz}$. De grondtoon wordt in dit model ongeveer een octaaf lager doordat dezelfde snelheid nu bij een dubbele golflengte hoort. Bij een echte buis verandert de totale eindcorrectie als je een opening afsluit, waardoor de verhouding kan afwijken.
:::

{{ exercises: 20-024, 20-025, 20-026 }}

## Een bewegende bron verschuift de golffronten

Een bron zendt bij regelmatige tussenpozen een volgende verdichting uit. Verplaats de bron met snelheid $u_s$ recht naar de waarnemer, in verder stilstaande lucht. Tijdens één bronperiode $T_s$ legt de eerste verdichting de afstand $vT_s$ af. De bron schuift intussen $u_sT_s$ in dezelfde richting op. De afstand van de bron tot die verdichting op het moment van de volgende uitzending is dus $(v-u_s)T_s$. Dat is de golflengte vóór de bron. Achter de bron is de onderlinge afstand $(v+u_s)T_s$. De beide golven reizen in de lucht nog steeds met de snelheid $v$ door.

![Golffronten rond een bron die naar rechts beweegt, met de fronten dichter bij elkaar vóór de bron](/images/natuurkunde-en-chemie/m20-doppler.svg "Opeenvolgende fronten hebben verschillende middelpunten, omdat de bron na iedere uitzending verder is gereden.")

De stilstaande ontvanger meet $f_{\mathrm{ont}}=v/\lambda$. Bij een naderende bron levert invullen

$$
f_{\mathrm{ont}}= f_s\frac{v}{v-u_s}.
$$

Bij een bron die zich recht van de ontvanger verwijdert komt er $v+u_s$ in de noemer. Dit is het **dopplereffect**. De formule beschrijft constante snelheden langs de verbindingslijn en een bron die langzamer beweegt dan het geluid. Als een bron op enige afstand naast een waarnemer passeert, verandert de richting van bron naar waarnemer tijdens de passage. Dan is de snelheid langs die richting het relevante deel voor de toonverschuiving.

:::example Eerst de golflengte, dan de frequentie
Een rijdende bron zendt $500\ \text{Hz}$ uit en nadert met $18{,}0\ \text{km/h}$. Dat is $5{,}00\ \text{m/s}$. Neem $343\ \text{m/s}$ voor de geluidssnelheid. De bronperiode is $0{,}00200\ \text{s}$. In die tijd groeit de voorsprong van een front op de bron aan met

$$
(343-5{,}00)\ \text{m/s}\cdot 0{,}00200\ \text{s}
=0{,}676\ \text{m}.
$$

De voorste golflengte is dus $0{,}676\ \text{m}$. De gemeten frequentie is $343\ \text{m/s}$ gedeeld door $0{,}676\ \text{m}$, afgerond $507\ \text{Hz}$. De eenheid is omgekeerde seconde. De verschuiving is klein, passend bij een bronsnelheid van ongeveer anderhalf procent van de geluidssnelheid.
:::

{{ exercises: 20-027, 20-028 }}

## Een bewegende ontvanger telt anders

Houd nu de bron stil en beweeg alleen de ontvanger door de lucht naar de bron. De bron laat de verdichtingen achter met een onderlinge afstand $v/f_s$. De ontvanger ontmoet de verdichtingen sneller doordat hij ze tegemoet beweegt. Bij ontvangersnelheid $u_o$ is de passeersnelheid ten opzichte van de ontvanger $v+u_o$. Bij een ontvanger die in de voortplantingsrichting van de golf van de bron wegrijdt, is ze $v-u_o$. Delen door de onveranderde golflengte geeft de waargenomen frequentie. De snelheden in dit model zijn betrokken op de lucht.

Voor kleine snelheden van bron en ontvanger lijken de uitkomsten sterk op elkaar. Het verschil tussen de mechanismen helpt vooral bij het ontwerpen van een meting. Een rij stilstaande microfoons vóór en achter een bewegende bron kan tegelijk verschillende frequenties meten. Een vaste bron met een bewegende microfoon laat daarentegen haar golflengte in stilstaande lucht ongewijzigd. Door expliciet te kiezen welke onderdelen bewegen, kun je ook voorspellen welke frequentie een extra, stilstaande referentiemicrofoon zou zien.

{{ exercises: 20-029 }}
