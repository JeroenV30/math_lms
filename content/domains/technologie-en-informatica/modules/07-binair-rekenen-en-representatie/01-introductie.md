## Een A op papier

Op 16 oktober 1969 verspreidde Vint Cerf van de University of California, Los Angeles (UCLA) een document van de Network Working Group. Het heet *ASCII format for Network Interchange* en staat als [RFC 20 bij de RFC Editor](https://www.rfc-editor.org/rfc/rfc20). Op de eerste bladzijde stelt Cerf voor hoe twee computers ASCII-tekens via een netwerk kunnen uitwisselen. Op de tweede bladzijde staat een tabel uit een Amerikaanse standaard uit 1968. In kolom 4, rij 1 staat de hoofdletter A. De kolomkop geeft de bits 100, de rij geeft 0001. Achter elkaar vormen die zeven bits de code van A. Op de verbinding komt volgens het voorstel links nog een nul, zodat de computers acht bits uitwisselen.

:::question Een boodschap zonder bijsluiter
Je krijgt de acht bits `01000001`. De verzender beweert dat de boodschap A was. Een ander beweert dat het 65 was. Welke extra afspraak heb je nodig om tussen die antwoorden te kiezen?
:::

In de tabel kun je de cel voor A terugvinden. Welke functie die tekenreeks in een gesprek heeft, staat er niet bij. Als het afgesproken doel is om tekst over te brengen, zoekt de ontvanger bij het patroon A op. Sturen de computers metingen, dan kan datzelfde patroon bijvoorbeeld voor een telling van 65 staan. De tabel specificeert een relatie tussen een patroon en een teken. Welke tabel of rekenregel van toepassing is, volgt uit het doel en de afspraken van het systeem.

## Een keuze vastleggen

Een bit is een positie met twee mogelijke waarden, die je 0 en 1 noemt. Twee posities leveren vier patronen op. Vier lampen die onafhankelijk aan of uit kunnen zijn, kunnen zestien verschillende patronen tonen. Je zou de eerste tien patronen aan cijfers kunnen koppelen en de overige zes bewaren. Je zou ook twaalf patronen kunnen reserveren voor maanden. In beide ontwerpen heb je evenveel lampen en verschilt de betekenis van wat je ziet.

De wirwar begint pas wanneer je verschillende soorten keuzes achter elkaar plaatst. Stel dat een kaartlezer telkens twee bytes stuurt. De eerste is een stationnummer, de tweede een teken voor een opdracht. Krijgt de ontvanger tweemaal `01000001`, dan verwerkt hij station 65 en opdracht A. De posities leggen vast waar hij de ene leesregel gebruikt en waar de andere. Denk ook aan de instructie om altijd precies twee bytes te sturen. Zonder die grens is bij een lange reeks niet vanzelf duidelijk bij welk station een opdracht hoort.

:::example Een klein waarschuwingssysteem
Een bewaker moet kunnen zien welke van drie deuren openstaat, met een afzonderlijk signaal als alle deuren dicht zijn. Neem aan dat er hooguit één deur tegelijk openstaat. Voor die vier mogelijke toestanden volstaan twee bits. Spreek af dat 00 dicht betekent, 01 de eerste deur, 10 de tweede en 11 de derde. De ontvanger vindt dan bij 10 de tweede deur in dezelfde tabel.

Controleer de aanname door twee deuren tegelijk te openen. Als dat toegestaan blijkt, zijn er drie onafhankelijke keuzes, één per deur. Gebruik dan drie bits waarvan elke positie de stand van één deur weergeeft. De ontvanger kan 110 lezen als de eerste twee deuren open en de derde dicht. Er komen nu ook combinaties voor waarvoor het eerste ontwerp geen plaats had.
:::

## Gegevens en afspraken

Een representatie is een afspraak om gegevens met een bepaalde reeks symbolen vast te leggen. Hetzelfde aantal voorwerpen kun je opschrijven als 65 in het tientallig stelsel of `01000001` in een byte. Bij die omzetting blijft de hoeveelheid gelijk. Een tweede soort afspraak vertelt welke gegevens zo’n hoeveelheid voorstelt. Als een sensor het aantal tikken van een meter verstuurt, moet de ontvanger ook weten hoeveel water één tik vertegenwoordigt. Een bestand voor een afbeelding vraagt onder meer afspraken over breedte en hoogte. Eenzelfde rij pixelwaarden kan met een andere breedte tot een andere afbeelding leiden.

In bestandsformaten staan sommige van die afspraken bij de gegevens. De eerste bytes kunnen bijvoorbeeld zeggen welke versie van het formaat wordt gebruikt en hoe lang het bericht is. Andere afspraken staan in een document dat beide computerprogramma’s volgen. Ook de beschrijvende eerste bytes hebben zo’n gemeenschappelijke leesregel nodig. Zodra de afspraken openbaar beschreven zijn, kan een andere groep een lezer ontwerpen en met testbestanden vaststellen of de twee uitwerkingen samenwerken.

RFC 20 laat zien hoe precies zo’n afspraak moet worden. Het document noemt behalve de tabel ook twee verschillende manieren waarop de genoemde computers destijds het einde van een regel konden herkennen. De ene ontvanger maakte daarvoor een andere keuze dan de andere. De lettercodes konden gedeeld zijn terwijl het gebruik van sommige codes per ontvanger verschilde. Standaardisering kan dus op het ene niveau ver gevorderd zijn terwijl op een ander niveau aanvullende instructies nodig blijven.

## De prijs van een keuze

Als je gegevens vastlegt, bepaal je welk onderscheid nodig is. Voor een deur is open of dicht soms genoeg. Voor een microfoon verwacht je veel meer variatie. Je meet het signaal regelmatig en kiest steeds één waarde uit een afgesproken rij niveaus. Het aantal metingen per seconde en de fijnheid van die niveaus bepalen samen hoeveel ruimte het resultaat inneemt. Beide keuzes beïnvloeden ook wat een luisteraar later nog terug kan horen.

Bij overdracht komt daar een andere vraag bij. Een storing kan een 1 in een 0 veranderen. Je kunt extra bits meesturen waarmee de ontvanger een verandering opmerkt of onder voorwaarden herstelt. Zo kan een representatie zowel zuinig omgaan met veel voorkomende patronen als ruimte besteden aan bescherming. Om die ingrepen te beoordelen moet je eerst weten wat exact behouden moet blijven en welke fouten je verwacht. Een naam in een register stelt op dat punt andere eisen dan een snel te versturen voorbeeldfoto.

## Je leerdoelen en kernbegrippen

Je gaat eerst rekenen met posities en grondtallen. Vervolgens ontwerp je leesregels voor bytes die tekst, beeld en audio dragen. Je eindigt met een opslag- en verzendplan waarin je rekent aan de winst van compressie en de kosten van herstel. De kernvraag is hoe dezelfde twee symbolen al die rollen kunnen vervullen en welke afspraak een ontvanger op elk punt nodig heeft.

{{ goals }}

{{ glossary }}
