## Voorspelling vóór de meting

Een practicumopstelling bestaat uit een horizontaal draaiend platform, een massa op een wagentje met lage rolweerstand en een krachtopnemer die met het platform meedraait. Een lichte draad loopt radiaal van het wagentje naar de opnemer. Het wagentje kan heel beperkt in radiale richting bewegen en blijft opgesloten in een geleiding. Tijdens de stabiele omloop meet de opnemer de trekkracht in de draad. Het model verwaarloost een radiale kracht van de geleiding en neemt aan dat het massamiddelpunt van het wagentje op vaste afstand van de draai-as blijft.

De onderzoeksvraag is of de gemeten trekkracht overeenkomt met de radiale resultante die volgt uit de gemeten omlooptijd. Neem verwachte trekkracht $F=4\pi^2mr/T^2$. Als massa en straal constant zijn, hoort bij een grafiek van $F$ tegen $1/T^2$ een rechte lijn door de oorsprong. De voorspelde helling is $4\pi^2mr$. Die helling moet met de onafhankelijke metingen van massa en straal overeenkomen. Een recht patroon zonder vergelijking van de helling zou een deel van de voorspelling testen.

:::question
Stel dat de krachtmeter een te hoge waarde geeft die voor iedere snelheid evenveel newton bedraagt. Hoe zou dat in een grafiek tegen $1/T^2$ te herkennen zijn? Wat verandert als de opnemer vooral bij de hoogste krachten te laag afleest?
:::

## Metingen en eenheden

Gebruik de gekozen meetreeks hieronder. De tijden en krachten bootsen een practicum na. De massa is $(0{,}250\pm0{,}001)\ \mathrm{kg}$ en de afstand van de as tot het massamiddelpunt is $(0{,}200\pm0{,}001)\ \mathrm{m}$. De tijd $t_{10}$ geldt telkens voor tien volledige omwentelingen, afgeteld met een lichtsensor bij een referentiemerk. Voor zijn meetinterval nemen we $\pm0{,}04\ \mathrm{s}$ rond de totale tijd. De afgelezen kracht $F_\mathrm{meet}$ is het gemiddelde tijdens diezelfde tien ronden. Neem als interval $\pm0{,}03\ \mathrm{N}$ rond iedere waarde. Voor dit practicum behandelen we de intervallen als vaste grenzen. Binnen die grenzen is een verschil op zichzelf onvoldoende om meetwaarde en voorspelling als onverenigbaar te bestempelen.

| Instelling | Tijd voor tien ronden (s) | Gemiddelde trekkracht (N) |
|---|---:|---:|
| A | 16,00 | 0,78 |
| B | 12,00 | 1,36 |
| C | 10,00 | 1,99 |
| D | 8,00 | 3,10 |
| E | 6,40 | 4,58 |

Vanaf A naar E wordt de rotatie sneller. We volgen het merkteken tien ronden om de onzekerheid die aan begin en eind zit te verkleinen. Een verandering van de rotatie tijdens die tien ronden blijft een aandachtspunt. De kracht is immers evenredig met het kwadraat van de rotatiesnelheid. De gemiddelde kracht tijdens een wisselende rotatie is daarom niet altijd gelijk aan de kracht die volgt uit de gemiddelde rotatiesnelheid. Controleer bij een echte meting ook losse rondetijden en laat het platform voldoende lang stabiliseren.

:::example Instelling D verwerken
Voor $t_{10}=(8{,}00\pm0{,}04)\ \mathrm{s}$ is $T=(0{,}800\pm0{,}004)\ \mathrm{s}$. Met de nominale massa en straal is de helling $4\pi^2(0{,}250\ \mathrm{kg})(0{,}200\ \mathrm{m})=1{,}974\ldots\ \mathrm{N\,s^2}$. Bij $1/T^2=1{,}5625\ \mathrm{s^{-2}}$ volgt $F_\mathrm{model}=3{,}084\ldots\ \mathrm{N}$. De eenheid van de helling maal die van de horizontale as is newton. De voorspelling ligt dicht bij de afgelezen $3{,}10\ \mathrm{N}$.
:::

{{ exercises: 05-028, 05-029 }}

## Een toets op de snelste stand

Bij iedere instelling kun je het verschil $F_\mathrm{meet}-F_\mathrm{model}$ uitrekenen. Dat verschil heet ook een residu. Begin met een controle van de langzaamste stand. Voor A is $T=1{,}600\ \mathrm{s}$. Het model geeft $0{,}771\ \mathrm{N}$, terwijl $0{,}78\ \mathrm{N}$ is gemeten. Bij B en C zijn de voorspelde krachten respectievelijk $1{,}371\ \mathrm{N}$ en $1{,}974\ \mathrm{N}$. De voorspelde waarde valt steeds binnen het meetinterval van de kracht. D vertoont een verschil van ongeveer $0{,}016\ \mathrm{N}$, eveneens kleiner dan $0{,}03\ \mathrm{N}$. Nu kijk je of dezelfde overeenkomst ook aan het uiteinde van het gemeten bereik optreedt.

:::example Een conservatieve intervalvergelijking
Voor instelling E is $T=(0{,}640\pm0{,}004)\ \mathrm{s}$. De modelvoorspelling met nominale waarden is $4{,}819\ \mathrm{N}$. De laagste modelvoorspelling ontstaat bij de kleinste plausibele massa en straal en de grootste plausibele rondetijd. De hoogste modelvoorspelling ontstaat bij de omgekeerde grenzen. Invullen geeft

$$
F_\mathrm{min}=\frac{4\pi^2(0{,}249\ \mathrm{kg})(0{,}199\ \mathrm{m})}{(0{,}644\ \mathrm{s})^2}\approx4{,}72\ \mathrm{N},
\qquad
F_\mathrm{max}=\frac{4\pi^2(0{,}251\ \mathrm{kg})(0{,}201\ \mathrm{m})}{(0{,}636\ \mathrm{s})^2}\approx4{,}92\ \mathrm{N}.
$$

Het krachtinterval loopt van $4{,}55\ \mathrm{N}$ tot $4{,}61\ \mathrm{N}$. Zelfs de hoogste gemeten waarde onder de aangenomen grenzen is lager dan de laagste voorspelde waarde. De twee intervallen overlappen dus niet. Zowel het teken van het verschil als de omstandigheden waaronder het verschijnt zijn informatief.
:::

![De eerste vier punten liggen dicht bij de voorspelde rechte van kracht tegen inverse omlooptijd in het kwadraat. Het vijfde punt ligt zichtbaar lager.](/images/natuurkunde-en-chemie/m05-cirkelmeting.svg "Gemeten kracht met verticale onzekerheidsbalken en nominale modelvoorspelling.")

De meetopstelling kan buiten haar lineaire afleesgebied zijn gekomen. Ook kan de draad bij grotere belasting een andere richting krijgen, kan de straal veranderen of kan een onderdeel van de geleiding een deel van de kracht leveren. Uit één afwijkend punt valt niet af te leiden welk mechanisme werkt. De conclusie is dat de voorspelling op A tot en met D verenigbaar is met deze metingen, onder de gekozen onzekerheidsgrenzen. Op E zijn de combinatie van instrument, model en opgegeven grenzen onderling onverenigbaar. Een herhaling met een onafhankelijke opnemer of met een andere massa bij dezelfde omlooptijd kan helpen onderscheid te maken tussen de mogelijkheden.

{{ exercises: 05-030, 05-031 }}

## Ontwerp een vervolgmeting

:::challenge Test de krachtopnemer apart
Ontwerp een vervolgmeting die kan onderscheiden tussen een onderlezing van de krachtopnemer bij ongeveer vijf newton en een extra radiale kracht door de geleiding. Kies één onafhankelijke ingreep en beschrijf waar je een referentiekracht vandaan haalt. Leg uit welke uitkomst je verwacht als alleen de opnemer afwijkt, en bij welke uitkomst je de geleiding eerder zou onderzoeken.
:::

Een mogelijke aanpak is de opnemer buiten het platform bij stilstand te testen tegen een bekende reeks trekkrachten. Laat het gewicht van een kleine bekende massa via een passende opstelling in de meetrichting trekken en bepaal de referentiekracht uit de plaatselijke valversnelling. Werk binnen het bereik waarvoor de apparatuur is ontworpen. Als de opnemer ook bij stilstand net boven $4{,}6\ \mathrm{N}$ een steeds te kleine kracht registreert, is dat een aanwijzing voor onderlezing. Als de aflezing daar goed blijft, komt de invloed van de draaiopstelling meer in beeld. Een effect dat pas ontstaat door rotatie van de opnemer zelf blijft dan ook mogelijk. Een tweede proef kan de kracht opnieuw meten met een andersgeplaatste geleiding en dezelfde omlooptijd.

{{ exercise: 05-032 }}
