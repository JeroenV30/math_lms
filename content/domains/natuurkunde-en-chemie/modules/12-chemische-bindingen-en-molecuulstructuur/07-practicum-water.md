## Kies een verschil dat meetbaar is

Je onderzoekt de vraag of de ideale tetraëderhoek numeriek past bij de evenwichtsgeometrie van een geïsoleerd watermolecuul. De lewisstructuur levert twee bindingsgebieden en twee gebieden met vrije paren. Een eerste model A behandelt alle richtingen als equivalent en stelt de H–O–H-hoek gelijk aan $\arccos(-1/3)$. Model B zegt dat de hoek kleiner is omdat de gebieden van de vrije paren zich anders gedragen dan die van de bindingen. Model A geeft een scherp getal. Model B geeft een richting voor een afwijking. Daardoor kunnen dezelfde gegevens met verschillende criteria worden vergeleken.

Het practicum gebruikt gepubliceerde spectroscopische gegevens. Je analyseert waarnemingen die al tot structuurparameters zijn verwerkt. Een liniaal op een molecuulplaatje kan deze analyse niet vervangen: de gekozen schaal van een diagram is willekeurig en de hoek kan een tekenconventie zijn. Ook een losse temperatuurmeting van vloeibaar water kan niet aangeven welke H–O–H-hoek bij één vrij molecuul hoort. Bepaal eerst wat met het gekozen meetgegeven direct of indirect wordt waargenomen. Hier komt de hoek uit een fysisch verband tussen de massa's, de beweging en het gemeten spectrum.

## Gegevens en eenheden

De NIST-databank CCCBDB verzamelt de onderstaande waarden voor gasvormig water. De hoek en afstand komen uit het werk van Hoy en Bunker uit 1979. De evenwichtsdipool is afkomstig uit de spectroscopische analyse van Shostak, Ebenstein en Muenter uit 1991. Houd de herkomst van de waarden uit elkaar. Een onzekerheid uit een analyse van het spectrum is gekoppeld aan die grootheid en methode.

| Grootheid | Waarde | Opmerking |
| --- | ---: | --- |
| H–O–H-evenwichtshoek $\theta$ | $104{,}4776^\circ$ | Onzekerheidsterm $0{,}0019^\circ$ zoals opgegeven bij de hoek |
| O–H-afstand $r$ | ongeveer $0{,}958\ \text{Å}$ | Gerapporteerde evenwichtsafstand, hier als afgeronde waarde |
| Elektrisch dipoolmoment $p_\mathrm{net}$ | $1{,}857\ \mathrm D$ | Evenwichtswaarde, hier met de opgegeven decimalen |

Een ångström is $10^{-10}\ \mathrm m$ en een picometer is $10^{-12}\ \mathrm m$. Vermenigvuldig de afgelezen afstand in ångström met 100 voor de waarde in picometer. Hier geeft dat ongeveer $95{,}8\ \mathrm{pm}$. De omrekening voegt geen meetinformatie toe. De evenwichtsgeometrie verwijst naar de structuur die hoort bij het energieminimum binnen het gebruikte molecuulmodel. Een afgeleide hoek kan een andere waarde hebben als je het gemiddelde over een bewegend molecuul definieert. Voor deze onderzoeksvraag is de eerstgenoemde definitie de juiste vergelijking met een vaste modelgeometrie.

## Het verschil uitrekenen

:::example Rekentoets van model A
Uit $\cos\theta_A=-1/3$ volgt $\theta_A=109{,}4712\ldots{}^\circ$. We kiezen graden voor alle hoeken. Trek de afgeleide waarde af van de modelwaarde. Dan volgt

$$
\Delta\theta =109{,}4712\ldots{}^\circ-104{,}4776^\circ
=4{,}9936\ldots{}^\circ.
$$

Een passend resultaat voor de vergelijking is ongeveer $4{,}994^\circ$. Het verschil is ruwweg $4{,}994/0{,}0019\approx 2600$ keer de gerapporteerde onzekerheidsterm. Beide hoeken staan in graden, dus deze verhouding heeft geen eenheid. Zelfs als je de onzekerheidsterm in deze eenvoudige vergelijking enkele keren groter neemt, is het verschil van een andere orde van grootte. De aanname dat alle vier richtingen precies gelijkwaardig zijn, past daardoor slecht bij de gegeven hoek.
:::

De verhouding van verschil tot onzekerheidsterm is hier een schaalvergelijking. Voor een exacte waarschijnlijkheidsuitspraak zou je onder andere moeten weten welke statistische betekenis de databank aan de onzekerheidsterm geeft en welke systematische effecten bij de fit zijn meegenomen. De conclusie over de grootte en het teken van de afwijking steunt niet op zo'n kansuitspraak. Model B is verenigbaar met het teken: de afgeleide hoek is kleiner dan de ideale hoek. De gegevens bewijzen op zichzelf niet dat het voorgestelde mechanisme de enige oorzaak van de afwijking is.

{{ exercises: 12-032, 12-033 }}

## Een afgeleide grootheid onderscheiden van een meting

:::example Een effectieve bindingsdipool afleiden
In het model met alleen twee gelijke O–H-bijdragen ligt het netto dipoolmoment langs de bissectrice. Met $\theta=104{,}4776^\circ$ en $p_\mathrm{net}=1{,}857\ \mathrm D$ krijg je

$$
p_b = \frac{1{,}857\ \mathrm D}{2\cos(52{,}2388^\circ)}\approx1{,}516\ \mathrm D
\approx 5{,}06\times10^{-30}\ \mathrm{C\,m}.
$$

Vermenigvuldig voor de laatste stap met $3{,}336\times10^{-30}\ \mathrm{C\,m/D}$. De cosinus is ongeveer $0{,}612$, zodat de moleculaire waarde ongeveer $1{,}22$ keer de waarde per binding moet zijn. Dit geeft een snelle controle van de deling. Binnen dit model herleid je twee gelijkwaardige bijdragen uit het totale dipoolmoment. Buiten het model zijn die twee bijdragen geen afzonderlijk gemeten grootheden.
:::

:::challenge Ontwerp een vergelijking met een andere massa
Zoek uit hoe je met spectra van twee isotopensamenstellingen van water zou kunnen toetsen of één evenwichtsgeometrie beide beschrijft. Beschrijf welke reeks spectrale grootheden je zou vergelijken, welke massaverschillen je in je model invoert en welke structuurparameters je in beide analyses gelijk houdt. Neem op hoe je temperatuur en druk zou registreren en hoe je aan een herhaalmeting of brononzekerheid komt. Schrijf vooraf op welk verschil tussen uit meting afgeleide hoeken een aanleiding is om de aanname van één structuur te herzien. Benoem ook welk effect van verschillende trillingsbewegingen je eerst moet uitsluiten. Je ontwerp hoeft geen apparatuur te bedienen; het moet aangeven welke gegevens en welk vergelijkingscriterium het onderscheid kunnen dragen.
:::

{{ exercises: 12-034, 12-035 }}
