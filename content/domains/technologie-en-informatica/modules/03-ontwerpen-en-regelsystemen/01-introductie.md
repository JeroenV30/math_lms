## Een machine die haar eigen snelheid voelt

In de collectie van het Science Museum in Londen staat de *Lap Engine*, een door James Watt ontworpen stoommachine van Boulton & Watt uit 1788. De machine dreef polijstwerktuigen aan in de Soho Manufactory bij Birmingham. Op het collectiestuk kun je bij de aandrijving een draaiende as met twee scharnierende armen herkennen. Aan de armen hangen zware bollen. Dat is een waarneming. Dat hun stand informatie over de draaisnelheid geeft, is een verklaring die je kunt toetsen door de verbindingen te volgen. In het stadsarchief van Birmingham is onder nummer MS 3147/5/714/b ook een verbindingstekening van de regelaar en de stoomklep beschreven. [Collectiestuk 1861-46, Science Museum Group](https://collection.sciencemuseumgroup.org.uk/objects/co50948/rotative-steam-engine-by-boulton-and-watt-1788)

:::question De belasting valt weg
Stel dat een werkplaats een aantal polijstwerktuigen loskoppelt terwijl de stoomtoevoer gelijk blijft. Welke verandering verwacht je aan het draaiende deel van de machine? Welke beweging zou de stoomklep moeten maken om daar iets aan te doen?
:::

## Van draaiende as naar beweging van de klep

Een draaiende machine kan meer of minder zwaar worden belast. Als een polijstschijf stevig tegen een werkstuk drukt, biedt de aandrijving meer weerstand dan wanneer die schijf vrij loopt. Bij plotselinge afname van de belasting kan een onveranderde toevoer de machine versnellen. Hoe zou de machine die verandering zelf kunnen signaleren?

De regelaar wordt aangedreven door de machine. Bij sneller draaien bewegen de bollen naar buiten. Hun armen verplaatsen een schuifmof langs de as. Via een stangenstelsel draait die beweging de stoomklep verder dicht. Daardoor krijgt de machine minder aandrijfvermogen en wordt de versnelling tegengewerkt. Bij langzamer draaien bewegen de bollen naar binnen en kan de klep verder opengaan. Het is de stand van de bollen die in dit geval als maat voor snelheid dient. De armen en stangen zetten de meting direct in een handeling om.

![Twee standen van draaiende bollen. Bij hoger toerental wijken de bollen verder uit, gaat de mof omhoog en gaat de stoomklep verder dicht.](/images/technologie-en-informatica/m03-wattregelaar.svg "Eigen principeschets van een centrifugaalregelaar, met overdracht van draaiing naar klepstand.")

:::example Een werktuig koppelt bij
Een extra polijstschijf komt onder belasting. Volg eerst de invloed van buiten op de machine. Bij aanvankelijk gelijke stoomtoevoer zakt het toerental. Volg daarna de informatie door de regelaar. De bollen gaan naar binnen, de mof zakt en de verbinding opent de klep verder. Controleer ten slotte wat deze ingreep met de oorspronkelijke verandering doet. Een grotere stoomtoevoer ondersteunt het toerental. De ingreep werkt de daling dus tegen. Hoe dicht de snelheid bij de oorspronkelijke waarde terugkomt, hangt af van onder meer de hefboominstelling en de beschikbare stoomtoevoer.
:::

## Eén doel, verschillende manieren om te sturen

Stel je een plantenkas voor waarin de zon overdag de lucht opwarmt. Je kunt een raam elke dag op dezelfde uren openen. Dat geeft een bruikbaar resultaat wanneer de dagen op elkaar lijken. Een koud, bewolkt uur en een warm, zonnig uur krijgen toch dezelfde behandeling. Je kunt het raam ook openen zodra de kas een temperatuurgrens overschrijdt. Dan verandert de opdracht met het gemeten resultaat. Beide varianten bedienen een raam, maar gebruiken verschillende informatie om te beslissen.

Zo'n verschil zie je ook bij de stoommachine. Een handmatig gekozen klepstand volstaat misschien zolang de werkplaats dezelfde werktuigen gebruikt. Bij wisselende belasting levert de snelheidsmeting iets op wat een vaste stand mist. Het systeem ontdekt zelf in welke richting de snelheid is veranderd. Daar staat iets tegenover. Een nieuwe verbinding kan vastlopen of slijten en moet worden afgesteld. De vergelijking gaat daarom over een gespecificeerde taak. Hoe sterk wisselt de belasting? Welke snelheid is nog aanvaardbaar? Wie kan de machine stilzetten als er iets misgaat?

{{ exercises: 03-001, 03-002 }}

## Wanneer is de oplossing geslaagd?

De vraag van deze module is hoe je een systeem zo ontwerpt dat het zichzelf bijstuurt. De kunst zit zowel in het kiezen van een maat voor succes als in het werkingsprincipe van de regelaar. Bij een polijstmachine wil je bijvoorbeeld weten hoe groot de snelheidsafwijking mag zijn, hoe lang ze mag duren en bij welke belasting je dat beoordeelt. Een terugkeer naar de gewenste snelheid kan alsnog onbruikbaar zijn wanneer de machine onderweg te hard draait. Een enkele meting aan het einde vertelt je dan te weinig.

Je gaat een eis schrijven die je met een proef kunt toetsen. Daarna volg je een meetwaarde door een regelkring en reken je uit wat opeenvolgende ingrepen doen. Je ontmoet twee manieren om te corrigeren. Een thermostaat kan tussen aan en uit schakelen, terwijl een positieregelaar de grootte en richting van een beweging aanpast. In het ontwerppracticum breng je deze onderdelen samen bij een reservoir. Daar vergelijk je ook hoe varianten uitpakken voor degene die het systeem bouwt, gebruikt en onderhoudt.

{{ goals }}

## Begrippen bij het ontwerp

Bij iedere nieuwe toepassing helpt het om eerst hardop te zeggen welke grootheid het systeem probeert te regelen. Daarna benoem je wie of wat waarneemt, welke beslissing volgt en welk onderdeel die beslissing uitvoert. Bij de Lap Engine zijn die rollen deels in dezelfde bewegende onderdelen ondergebracht. Een moderne elektronische regelaar kan ze over apparaten verdelen. De volgende begrippen geven je een taal voor beide uitvoeringen.

{{ glossary }}
