## Een kleurenverdeling met gaten

Een gloeiend dicht voorwerp geeft vaak een breed spectrum. Als je een geschikt verdund en aangeslagen gas spectraal bekijkt, kun je daarentegen smalle emissielijnen vinden. In module 10 kwam je de zichtbare lijnen van waterstof tegen die Johann Jakob Balmer in 1885 met een rekenregel ordende. Met een patroon in golflengten kun je een nieuwe lijn voorspellen of een lijn terugvinden in een kalibratiemeting. Bohrs model stelde in 1913 bovendien voor waar die specifieke golflengten vandaan kwamen.

:::question Twee lijnen uit één gas
Waterstof kan zowel een rode als een blauwgroene lijn uitzenden. Bij welke lijn is de energie van één foton het grootst? Kan die lijn toch minder totaal vermogen bevatten? Noem voor beide vragen de grootheid die je uit het spectrum zou aflezen.
:::

De plaats van de lijn geeft de fotonenergie, via de vacuümgolflengte. De hoeveelheid uitgestraalde energie per tijd rond die lijn hangt ook af van het aantal emissiegebeurtenissen. In een kwantitatieve vergelijking moet je dus rekening houden met hoeveel atomen aan een overgang beginnen, hoe groot de overgangskans is en hoeveel licht je instrument doorlaat. Een lijn die weinig vermogen draagt, kan bestaan uit fotonen die elk veel energie dragen.

{{ exercises: 24-016, 24-017 }}

## Energieën meten ten opzichte van een grens

Bohr nam voor waterstof een reeks stationaire toestanden aan, met in het eenvoudige model ongeveer

$$
E_n=-\frac{13{,}6\ \text{eV}}{n^2},
\qquad n=1,2,3,\ldots
$$

De waarde nul is hier de grens waarbij het elektron en het proton vrij en zonder relatieve kinetische energie ver van elkaar zijn. Een gebonden toestand krijgt daarom een negatieve energie. De grondtoestand heeft de laagste energie. Bij grotere $n$ ligt de energie dichter bij nul en liggen de niveaus steeds dichter bij elkaar. De positieve energie die nodig is om één waterstofatoom vanuit een gegeven niveau te ioniseren, is het verschil tussen nul en $E_n$. Deze waarden zijn afgerond en beschrijven de hoofdstructuur. Bij voldoende fijne meetresolutie zie je afwijkingen en soms een opsplitsing van lijnen.

:::example Ioniseren vanuit een aangeslagen toestand
Neem waterstof in het niveau $n=2$. Dan is
$$
E_2=-13{,}6\ \text{eV}/4=-3{,}40\ \text{eV}.
$$

De grens is $0\ \text{eV}$, zodat minimaal $3{,}40\ \text{eV}$ nodig is. Dat komt via $1\ \text{eV}\approx1{,}602\times10^{-19}\ \text{J}$ overeen met ongeveer $5{,}45\times10^{-19}\ \text{J}$. Vanuit de grondtoestand is viermaal zoveel energie nodig. Dat is plausibel omdat de aangeslagen toestand dichter bij de ionisatiegrens ligt. Bij absorptie van een foton met energie boven deze drempel kan het verschil als kinetische energie in de vrije producten terechtkomen.
:::

{{ exercise: 24-018 }}

## Een overgang koppelen aan een foton

Bij emissie daalt het atoom van $E_{\mathrm{hoog}}$ naar $E_{\mathrm{laag}}$. In dit model, zonder kleine terugstootcorrectie, draagt het foton de positieve energie $E_{\mathrm{hoog}}-E_{\mathrm{laag}}$ weg. Voor een absorptie tussen dezelfde twee niveaus moet diezelfde energie het atoom juist binnenkomen. De toestand van waaruit je begint bepaalt dus of een bepaalde overgang beschikbaar is. De vergelijking voor de energie geeft de **mogelijke** golflengte van de overgang. Of een overgang in een nauwkeuriger beschrijving voorkomt en hoe sterk die is, vraagt aanvullende informatie, zoals de overgangsregels en de toestand van de bron.

![Energieniveaus van waterstof met de emissieovergangen van niveau drie en vier naar niveau twee](/images/natuurkunde-en-chemie/m24-waterstof.svg "Eigen diagram van de afgeronde Bohr-energieën. De pijlen wijzen naar het eindniveau van de emissie.")

:::example De rode Balmerlijn narekenen
Voor de overgang van $n=3$ naar $n=2$ zijn de niveaus ongeveer $-1{,}511\ \text{eV}$ en $-3{,}400\ \text{eV}$. Bewaar de extra cijfers voor de verschilberekening. Het foton draagt
$$
E_\gamma\approx(-1{,}511+3{,}400)\ \text{eV}
=1{,}889\ \text{eV}.
$$

Daaruit volgt $\lambda\approx(1240\ \text{eV·nm})/(1{,}889\ \text{eV})=656\ \text{nm}$. De eV valt weg en het resultaat ligt in het rode deel van het zichtbare spectrum. Omdat de sprong van $n=4$ naar $n=2$ groter is, ligt de bijbehorende lijn op een kortere golflengte.
:::

{{ exercises: 24-019, 24-020 }}

## Wanneer een goede voorspelling nog geen volledig model is

In Bohrs beeld is voor een baanomloop een bewegingsfrequentie denkbaar. Voor de uitgezonden lijn gebruik je in de berekening echter de frequentie die hoort bij het energieverschil tussen twee niveaus. Die twee grootheden komen uit verschillende delen van het model. De frequentie van de straling meet je spectroscopisch en de energieverschillen toets je via de lijnposities. Zo begrijp je waarom de vergelijking van een theoretisch spectrum met een meetreeks aantoonbaar iets over de energieniveaus zegt. De bevestiging kan je weinig vertellen over de details van een veronderstelde baan, als andere beschrijvingen dezelfde energieverschillen opleveren.

:::example Een gemeten lijn beoordelen
Een gekalibreerd instrument geeft voor een rode lijn $(658\pm3)\ \text{nm}$. Een berekende Balmerlijn rond $656\ \text{nm}$ ligt tussen $655\ \text{nm}$ en $661\ \text{nm}$, de grenzen van de opgegeven meetmarge. Dit resultaat is verenigbaar met die voorspelling. Om waterstof aan te wijzen kun je zoeken naar andere lijnen met overeenkomende posities. Eén passende lijn volstaat zelden voor een identificatie, omdat een ander element, een mengsel of een instrumenteffect in hetzelfde gebied een signaal kan geven.
:::

Bij moderne atoomtheorie horen toestanden die je zonder klassieke, scherp omlijnde banen beschrijft. Het oude model blijft hier waardevol doordat het de energieschaal en de voornaamste waterstoflijnen toegankelijk maakt. Om ook intensiteiten, nauwkeurige opsplitsingen of de spectra van atomen met meer elektronen te voorspellen, moet je meer van de atoomstructuur modelleren.

{{ exercise: 24-021 }}
