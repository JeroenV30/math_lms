## Minder ruimte door patronen

Een rij met tachtig gelijke waarden telkens opnieuw opschrijven is omslachtig. Een afspraak om eenmaal de waarde te noemen en daarna de lengte van de rij volstaat om elk exemplaar terug te vinden. Zo werkt een eenvoudige vorm van *run-length encoding*, of RLE. Je deelt de rij in blokken van dezelfde opeenvolgende waarde. Per blok schrijf je een parenrecord met de waarde en het aantal herhalingen. De ontvanger leest elk paar en herhaalt de waarde zo vaak als aangegeven.

:::question Een bestand dat altijd krimpt
Stel dat een verliesloze compressor alle mogelijke reeksen van drie bits moet inkorten. Hoeveel verschillende ingangen heeft hij? Hoeveel verschillende uitgangen van hooguit twee bits kan hij maken, zelfs als de lege reeks als uitgang meetelt?
:::

Er zijn acht ingangen. De uitgangen hebben samen zeven mogelijkheden: één lege reeks, twee reeksen van één bit en vier van twee bits. Ten minste twee ingangen zouden dus dezelfde uitgang moeten krijgen. Bij het uitpakken zou de ontvanger niet weten welke ingang erbij hoorde. Een verliesloze compressor kan wel bepaalde patronen veel korter maken. Het principe van tellen laat zien waarom de prestatie afhangt van het soort gegevens en waarom je bij een harde opslaglimiet ook moet kijken naar bestanden die juist groeien.

:::example Van een kleurstrook naar paren
Een meter bewaart 20 opeenvolgende pixels met één byte per pixel. De eerste 12 zijn zwart, de volgende 8 wit. RLE gebruikt één byte voor de kleurcode en één byte voor het aantal per blok. Twee blokken vragen 4 bytes in plaats van 20 bytes, zonder bestandskop. Dat bespaart 16 bytes, of 80% van de ruwe opslag. Als zwart en wit om en om waren gekozen, had ieder blok lengte één. Dan waren 20 paren of 40 bytes nodig geweest. De besparing hangt dus samen met het aantal blokken, dat je uit de ruimtelijke structuur van de strook kunt afleiden.
:::

{{ exercises: 07-023, 07-024 }}

## Verliesloos en met verlies

Bij verliesloos uitpakken krijg je exact dezelfde gegevens terug die de compressor ontving. Dit is nodig wanneer een programma later op de precieze pixelwaarde of meetcode moet kunnen vertrouwen. Een archief van sensormetingen kan jaren later voor een andere analyse worden gebruikt dan de producent zich had voorgesteld. Zelfs kleine wijzigingen kunnen dan een grensoverschrijding verbergen. Controleer verliesloosheid door de uitgepakte gegevens met het digitale origineel te vergelijken.

Een methode met verlies staat verschillen toe om minder gegevens te hoeven bewaren. Een voorvertoning van een foto kan bijvoorbeeld elk blok van vier pixels door één gemiddelde waarde vervangen. Het beeld kan herkenbaar blijven op klein formaat. De oorspronkelijke vier waarden kun je daarna meestal niet reconstrueren. Leg daarom vooraf vast wat de afnemer moet kunnen beoordelen. Een inspecteur die een kras door een dunne lijn wil herkennen, kan anders over de vereiste detaillering denken dan iemand die door een verzameling foto’s wil bladeren.

Gelijkmatigheid en herhaling kunnen ook in tekst en geluid voorkomen. Voor de eenvoudige RLE uit het voorbeeld telt alleen directe opeenvolging van precies gelijke opgeslagen waarden. Een langzaam oplopend geluid kan voor een luisteraar regelmatig klinken en toch haast nooit twee exact gelijke PCM-codes achter elkaar hebben. Als je een ontwerp beoordeelt, moet je dus letten op het soort overeenkomst dat de gekozen compressor werkelijk benut.

{{ exercises: 07-025, 07-026 }}

## Een fout opmerken

Tijdens transport kan een storing een bit omkeren. Een eenvoudige controle gebruikt een extra bit, het pariteitsbit. Bij even pariteit kies je dat bit zo dat het hele woord een even aantal enen bevat. De ontvanger telt zelf opnieuw. Bij een oneven aantal enen voldoet het woord niet aan de afspraak. Hij kan uit alleen die uitkomst niet afleiden welke positie veranderde. Elke afzonderlijke bitomkering zou immers dezelfde pariteit doen omslaan. Als er twee bits zijn omgekeerd, is het aantal enen opnieuw even en kan het woord ten onrechte door de controle komen.

:::example Vier gegevensbits met even pariteit
Een zender wil 1011 overbrengen. De drie enen in het gegevenswoord maken het aantal oneven. Voeg rechts een 1 toe om een geldig controlewoord 10111 met vier enen te vormen. De ontvanger krijgt 10011 en telt drie enen. Hij merkt een ongeldige pariteit op en kan om herhaling vragen als de verbinding dat toestaat. Als hij 10010 krijgt, telt hij twee enen. De twee gewijzigde plaatsen heffen elkaar voor deze controle op. Het tweede geval hoort daarom ook in een test van het ontwerp.
:::

{{ exercises: 07-027, 07-028 }}

## Een fout herstellen

Stuur je ieder bit in een eigen groepje drie keer, dan kan de ontvanger over de drie standen stemmen. Voor berichtbit 0 wordt 000 verzonden en voor 1 komt er 111. Eén bitomkering binnen zo’n groep laat minstens twee stemmen correct. Bij 010 wint 0, bij 101 wint 1. Twee omkeringen in een groep van drie kunnen de meerderheid ten onrechte omdraaien. Het herstel werkt dus onder de aanname van hooguit één omkering per groep. Het werkt ook bij meerdere omkeringen in een heel bericht als ze in verschillende groepen liggen en elke groep hooguit één fout krijgt.

Je kunt de garantie afleiden uit de afstand tussen 000 en 111. Ze verschillen op alle drie de posities. Elk ontvangen groepje dat op precies één positie van het verzonden groepje afwijkt, heeft twee afwijkingen ten opzichte van het andere geldige woord. De ontvanger kiest dan het dichtstbijzijnde woord. Als geldige woorden op slechts twee posities verschillen, kan een ontvangen woord juist even dicht bij allebei liggen. Het verschil tussen de twee opzetten verklaart waarom pariteit één omkering kan signaleren en drie herhalingen die omkering ook kunnen herstellen.

Op een verbinding zonder terugkanaal is stemmen over extra bits soms bruikbaar. Met een betrouwbaar terugkanaal kan een ontvanger bijvoorbeeld een resultaat afwijzen en de zender vragen het opnieuw te sturen. Dan besteedt de zender alleen extra tijd aan herhaling als dat nodig is. In beide gevallen vergt betrouwbaarheid plaats of tijd. Compressie kan daar ruimte voor vrijmaken, zolang je ook meet wat er met de grootst mogelijke berichten gebeurt. Voor een gecombineerde methode is de volgorde relevant. Pas compressie toe op de inhoud, voeg daarna de bescherming toe en laat de ontvanger die eerst verwerken. Zo probeert hij een beschadigd compressieblok niet al uit te pakken voordat een beschikbare correctie is toegepast.
