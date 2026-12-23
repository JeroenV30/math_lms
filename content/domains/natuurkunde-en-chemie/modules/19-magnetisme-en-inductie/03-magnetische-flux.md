## De stand van een winding telt mee

Stel je een rechthoek van dun draad voor in een veld dat overal dezelfde richting heeft. De draad omsluit een vlak. Kijk langs de veldrichting en draai het vlak langzaam. Wanneer je recht op de rechthoek kijkt, zie je zijn volle oppervlakte. Wanneer je precies tegen de rand aankijkt, is de zichtbare oppervlakte nul. Het veld door het vlak hangt af van precies die projectie. Door een scheef vlak binnen hetzelfde veld loopt minder loodrechte veldcomponent dan door een even groot vlak dat volledig op de kijkrichting is gericht.

:::question Welke hoek hoort in de formule?
Een veld wijst omhoog. Houd een vlak verticaal en draai het vervolgens zo dat het horizontaal komt te liggen. Wordt de grootte van de flux groter of kleiner? Bedenk eerst welke richting de normaal op het vlak in beide standen heeft.
:::

Kies aan een plat vlak één van de twee loodrechte richtingen als positieve **normaal**. De hoek $\theta$ ligt tussen deze normaal en $\vec B$. Voor een homogeen veld en een plat oppervlak $A$ geldt de volgende eenvoudige fluxformule.

$$
\Phi_B=BA\cos\theta
$$

De cosinus projecteert het veld op die normaal. Bij een hoek van $0^\circ$ draagt het volledige veld positief bij. Bij $90^\circ$ loopt het veld langs het vlak en is de flux nul. Bij $180^\circ$ draagt het volledige veld negatief bij. Je kunt ook het oppervlak projecteren op een vlak loodrecht op het veld. Beide manieren leveren dezelfde factor $\cos\theta$ op. De eerste beschrijving is vooral handig als het veld per plek van richting verandert.

De SI-eenheid van flux is de weber. Eén weber is één tesla maal één vierkante meter. Een getal in tesla geeft dus een lokale veldsterkte, terwijl een getal in weber een eigenschap van veld én gekozen oppervlak vastlegt. Veldlijnen kunnen de gedachte aan een doorsnede verduidelijken. Hun aantal in een schets is een tekenkeuze. Twee schetsen met verschillende aantallen lijnen kunnen fysisch hetzelfde veld voorstellen.

:::example Teken en grootte van een flux
Een modelwinding omsluit $20{,}0\ \mathrm{cm^2}$. Omdat elke centimeter $10^{-2}\ \mathrm m$ is, wordt $A=2{,}00\times10^{-3}\ \mathrm{m^2}$. Het veld heeft grootte $0{,}080\ \mathrm T$ en staat onder $60^\circ$ met de positieve normaal. De loodrechte component is $0{,}040\ \mathrm T$. Daarmee is $\Phi_B=8{,}0\times10^{-5}\ \mathrm{Wb}$, of $+80\ \mathrm{\mu Wb}$. Draai je alleen de tekenafspraak voor de normaal om, dan wordt de hoek $120^\circ$ en de uitkomst $-80\ \mathrm{\mu Wb}$. Het apparaat en het veld zijn hetzelfde gebleven.
:::

{{ exercises: 19-008, 19-009, 19-010 }}

## Wanneer één waarde van het veld tekortschiet

Een magneetveld naast een draad is sterker bij de draad dan ver ervan. Stel dat een grote vlakke winding in zo'n veld ligt. Als je de waarde op het punt het dichtst bij de draad met de hele oppervlakte vermenigvuldigt, overschat je de flux zolang de normale component overal hetzelfde teken heeft en afneemt met afstand. Een uitwerking met de veldwaarde op het midden kan beter zijn. De nauwkeurigheid daarvan hangt af van hoe krom de grafiek van de normale veldcomponent als functie van de afstand is.

Een bruikbare tussenstap is het vlak in stukken verdelen. Bepaal voor elk stuk de gemiddelde loodrechte veldcomponent en vermenigvuldig die met de oppervlakte van dat stuk. Tel de bijdragen met hun tekens op. Kleinere stukken kunnen een waarneembare veldvariatie beter volgen. Meting en model moeten wel voldoende ruimtelijke resolutie hebben. Als twee gebieden even groot zijn en de componenten exact tegengesteld, is de nettoflux nul. Lokaal kan het veld in beide gebieden aanzienlijk zijn.

:::example Twee stroken met tegengestelde bijdrage
Een winding heeft twee deeloppervlakken. In het eerste, van $15\ \mathrm{cm^2}$, is de gemiddelde normale component $+30\ \mathrm{mT}$. In het tweede, van $10\ \mathrm{cm^2}$, is die component $-20\ \mathrm{mT}$. Omrekenen geeft oppervlakten van $1{,}5\times10^{-3}$ en $1{,}0\times10^{-3}\ \mathrm{m^2}$. De fluxbijdragen zijn $+45\ \mathrm{\mu Wb}$ en $-20\ \mathrm{\mu Wb}$. Je vindt netto $+25\ \mathrm{\mu Wb}$. De positieve bijdrage overheerst. Het product van de totale oppervlakte met de grootste gemeten veldwaarde zou $75\ \mathrm{\mu Wb}$ geven en zou zowel het verschil in veldsterkte als het verschil van richting over het hoofd zien.
:::

{{ exercises: 19-011, 19-012 }}

## Een verandering vergelijken met een toestand

Denk aan twee foto's van een vlakke winding. Bij het eerste beeld staat haar normaal langs een homogeen veld, bij het tweede staat die normaal dwars op het veld. De flux verandert van $BA$ naar nul. De verandering is dus $\Delta\Phi_B=0-BA=-BA$. Het negatieve teken zegt dat de georiënteerde waarde daalt. Als je beide foto's in omgekeerde volgorde neemt, krijgt het verschil het tegengestelde teken. Hoeveel tijd ertussen zit, is een apart gegeven. Dat tijdsverschil verandert de gemiddelde helling van de fluxgrafiek, ook wanneer de twee foto's dezelfde standen tonen.

Een belangrijke valkuil is het verwisselen van de flux nul met de fluxverandering nul. Wanneer een draaiende spoel de stand passeert waarin het veld langs het vlak loopt, gaat de flux door nul. Vlak voor en vlak na die stand liggen doorgaans verschillende waarden. De flux varieert daar dus wel. Omgekeerd kan een winding lange tijd in een vast, sterk veld liggen. Haar flux heeft dan een stabiele waarde. Uit één fluxwaarde volgt geen tijdsverloop. Een helling vraagt een vergelijking van naburige momenten of een model voor de tijdsafhankelijkheid.

:::example Dezelfde veldsterkte, een andere stand
Een winding heeft $A=12\ \mathrm{cm^2}=1{,}2\times10^{-3}\ \mathrm{m^2}$ en ligt in een veld van $0{,}10\ \mathrm T$. De normaal draait van $0^\circ$ naar $180^\circ$. Beginflux en eindflux zijn $+120\ \mathrm{\mu Wb}$ en $-120\ \mathrm{\mu Wb}$. Aftrekken geeft $\Delta\Phi_B=-240\ \mathrm{\mu Wb}$. Een volledige omkering van de normaal verandert de georiënteerde waarde met twee keer de maximale grootte. Bij een rotatie verder terug naar de startstand zou de verandering over de hele omwenteling nul zijn, met daartussen nog steeds perioden van stijgende en dalende flux.
:::

{{ exercise: 19-013 }}

## De windingen van een spoel

Wanneer een spoel honderd vrijwel identieke windingen bevat, kan elke winding bij benadering dezelfde flux hebben. Voor de totale **fluxkoppeling** tel je dan de fluxen van alle windingen op. Bij $N$ gelijke windingen is die som $N\Phi_B$. Als windingen een verschillend oppervlak of een verschillend veld zien, gebruik je de som van hun afzonderlijke fluxen. Ook de gekozen windingrichting speelt mee. Een winding die elektrisch tegengesteld is aangesloten, draagt bij aan de geïnduceerde spanning met het omgekeerde teken.

De verandering in fluxkoppeling en de verstreken tijd vormen samen de brug naar inductie. Boekt een gebruiker in een meetlog telkens alleen de maximale veldsterkte, dan is er te weinig informatie om een inductiesignaal te voorspellen. Je moet weten of het veld verandert over het oppervlak van de spoel, of de spoel draait, of het oppervlak in het veld groter of kleiner wordt. Daarnaast moet duidelijk zijn of een waarde per winding of voor de hele spoel geldt. Eén extra factor $N$ maakt bij honderden windingen een verschil van ordes van grootte.

Het vlak dat een winding overspant mag je in eenvoudiger gevallen als plat kiezen. Ook een gekromd opspannend oppervlak met precies dezelfde rand is denkbaar. Voor magnetische flux geven beide bij overeenkomstige oriëntatie dezelfde nettoflux. Samen vormen de oppervlakken met tegengestelde oriëntatie immers een gesloten begrenzing en door zo'n begrenzing is de netto magnetische flux nul. In de synthese aan het eind van de theorie zie je deze eigenschap terug als een van de vergelijkingen van Maxwell.

{{ exercise: 19-014 }}
