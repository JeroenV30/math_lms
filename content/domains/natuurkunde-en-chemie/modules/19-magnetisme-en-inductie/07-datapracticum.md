## Onderzoeksvraag en data

Volgt de gemiddelde inductiespanning in een spoel met 120 windingen uit de gemiddelde verandering van de magnetische flux per winding? We gebruiken een synthetische meetreeks voor een vaste spoel in een veranderend veld. Je analyseert de gegevens op papier of in een rekenblad. De positieve normaal en spanningsrichting zijn zo gekozen dat een positieve fluxhelling bij Faraday een negatieve spanning geeft. Het aantal windingen behandelen we als exact.

In elk interval geeft de middelste kolom de gemiddelde verandering per seconde van de flux per winding. De spanning is over hetzelfde interval gemiddeld. De getallen achter $\pm$ stellen geschatte onzekerheidsmarges voor. Voor deze analyse vergelijken we bereiken als eenvoudige bandbreedtes. We kennen aan hun grenzen geen statistische kans toe.

| Interval | Fluxhelling per winding (mWb/s) | Gemiddelde spanning (mV) |
| --- | ---: | ---: |
| A | $-0{,}80\pm0{,}04$ | $+95\pm5$ |
| B | $-1{,}60\pm0{,}06$ | $+194\pm5$ |
| C | $+0{,}80\pm0{,}04$ | $-98\pm5$ |
| D | $0{,}00\pm0{,}04$ | $+2\pm5$ |

![Voorbeeld van een fluxgrafiek en een spanningsgrafiek met een stijgend en een dalend interval](/images/natuurkunde-en-chemie/m19-flux-en-spanning.svg "Een apart schematisch tijdverloop voor 120 windingen. De spanning volgt het tegengestelde van de helling van de fluxgrafiek.")

Kijk eerst naar de tabel alsof je de wet nog niet had ingevuld. Het negatieve interval B is twee keer zo steil als A en de gemeten spanning is ongeveer twee keer zo groot. In C is de fluxhelling tegengesteld aan A, net zoals de tekenwisseling van de spanning. In D is de helling verenigbaar met nul en omvat de spanningsband ook nul. Deze vergelijking beschrijft de trend voordat je de factor 120 onafhankelijk toepast.

## Maak een voorspelling met een bereik

Bereken voor A de gemiddelde spanning uit de centrale fluxhelling. Omdat $\mathrm{mWb/s}=\mathrm{mV}$, blijft bij vermenigvuldiging met het dimensieloze aantal windingen de eenheid millivolt over.

:::example Van fluxhelling naar spanningsmarge
Voor A voorspelt het model $-120\,(-0{,}80\ \mathrm{mWb/s})=+96\ \mathrm{mV}$. De marge in helling is $0{,}04\ \mathrm{mWb/s}$. De spanningsmarge uit de voorspelling is dan $4{,}8\ \mathrm{mV}$. Het voorspelde bereik is ongeveer $91$ tot $101\ \mathrm{mV}$. De meetband loopt van $90$ tot $100\ \mathrm{mV}$. Ze overlappen ruimschoots. Deze berekening gebruikt een exact windingaantal en neemt aan dat de windingen dezelfde flux per winding zien.
:::

Bereken de andere drie voorspellingen eerst zelf. Voor B is de centrale waarde $+192\ \mathrm{mV}$ en de marge $7{,}2\ \mathrm{mV}$. Voor C volgt $-96\pm4{,}8\ \mathrm{mV}$, voor D $0\pm4{,}8\ \mathrm{mV}$. Gebruik de ongeronde grenzen voor een nauwkeurige vergelijking. Alle gemeten bereiken overlappen de bijbehorende modelbereiken. De waarde $+2\ \mathrm{mV}$ in D past zowel bij precies nul als bij een kleine positieve spanning binnen de meetmarge. Een mogelijke nulverschuiving van de meter is met deze ene rij moeilijk vast te stellen.

{{ exercises: 19-029, 19-030, 19-031 }}

## Trek een conclusie voor deze omstandigheden

Een conclusie voor deze dataset luidt dat de tekens en groottes van de gemiddelde spanning bij de gekozen intervallen verenigbaar zijn met $-N$ maal de fluxhelling. Ook de overgang van positieve naar negatieve spanning wordt gevolgd. Daarmee is het gebruik van een fluxhelling aannemelijker dan een model waarin uitsluitend de aanwezige veldsterkte een spanning voorspelt. Je controleert een beschrijving voor de gegeven spoel en meetvensters. Voor andere spoelen of veel snellere veranderingen kan de meetopstelling nieuwe afwijkingen laten zien.

Stel dat een extra interval een fluxhelling geeft van $-3{,}20\pm0{,}10\ \mathrm{mWb/s}$, met een gemeten spanning van $+330\pm8\ \mathrm{mV}$. Dan is de voorspelling $384\pm12\ \mathrm{mV}$. Voorspelling en meting overlappen niet. Er is reden een extra effect te onderzoeken. Als bijvoorbeeld alleen snelle signalen kleiner worden weergegeven, kan tijdmiddeling van de meter een rol spelen. Een constante nulafwijking zou daarentegen ook de uitkomsten rond een stilstaand veld verschuiven. Er zijn meer metingen nodig om tussen die verklaringen te kiezen.

{{ exercise: 19-032 }}

## Ontwerp een onderscheidende test

:::challenge Sluit uit dat je alleen de meter meet
Ontwerp een vervolgonderzoek binnen een simulatie of bestaande dataset. Maak één voorspelling voor een meetinstrument met een constante nulafwijking en één voor een instrument dat korte pulsen afvlakt. Kies een nulcontrole en minstens twee andere intervallen waarvoor de hypotheses verschillende verwachte uitkomsten opleveren. Geef aan welke grootheden je gelijk houdt, hoe je de marges vergelijkt en welke uitkomst aanleiding geeft tot een fijnere tijdbemonstering.
:::

Bij een uitvoerbaar ontwerp horen intervallen met beide tekens. Een constante positieve nulafwijking verschuift alle geregistreerde spanningen naar positievere waarden. Afvlakking maakt positieve pieken juist lager en negatieve pieken minder negatief. Een reeks korte en lange pulsen met gelijke verwachte piekgrootte kan het verband met de pulsduur zichtbaar maken. Vergelijk bij iedere keuze grootheden op dezelfde tijdschaal. Een gemeten gemiddelde en een berekende piek horen bij verschillende vragen.

{{ exercise: 19-033 }}
