Een bibliotheek publiceert een document met de spelregels voor reserveringen. Een wijkcentrum ontvangt een kopie en wil controleren of de inhoud afkomstig is van de uitgever bij de bibliotheek. Later haalt een bezoeker via een browser zijn eigen reserveringen op. In beide gevallen speelt de vraag naar herkomst. Het eerste geval gaat om een document dat ook later controleerbaar blijft. Het tweede gaat om de identiteit van een dienst bij het opzetten van een verbinding.

:::question Je kent het bestand en het adres
Een wijkcentrum ontvangt een digitaal ondertekend document. Welk gegeven moet het wijkcentrum kunnen vertrouwen voordat het die handtekening als een aanwijzing voor herkomst gebruikt? Wat zou de browser op vergelijkbare wijze over de bestemming van zijn verbinding moeten weten?
:::

## Een sleutel die anderen mogen kennen

Bij **asymmetrische cryptografie** worden een publieke en een private sleutel als paar gebruikt. De private sleutel blijft beschermd bij degene die hem beheert. De publieke sleutel mag verspreid worden. De precieze taken van de twee sleutels hangen af van het gebruikte systeem. Een systeem voor digitale handtekeningen laat de ondertekenaar met de private sleutel tekenen en de ontvanger met de publieke sleutel controleren. Bij een geschikt systeem voor versleuteling met publieke sleutels kan iemand met de publieke sleutel van de ontvanger een bericht voor die ontvanger versleutelen. De bijbehorende private sleutel is nodig voor deze vorm van ontsleuteling.

Vraag jezelf bij elk gebruik af welke richting de zekerheid uit gaat. Ondertekenen geeft de ontvanger een manier om een uitspraak over de herkomst en integriteit van de ondertekende gegevens te controleren. Versleutelen voor een ontvanger gaat over wie de inhoud kan ontsleutelen. In beide gevallen moet je aan het sleutelbeheer aandacht geven. Voor een voorgelezen document met een geldige handtekening hoor je bijvoorbeeld eerst te controleren of de sleutel bij de bekende uitgever hoort. [NIST, publieke-sleutelcryptografie](https://csrc.nist.gov/glossary/term/public_key_cryptography), [NIST, Digital Signature Standard FIPS 186-5](https://csrc.nist.gov/pubs/fips/186-5/final) en [IETF, RFC 9525 over dienstidentiteit](https://www.rfc-editor.org/rfc/rfc9525.html).

{{ exercises: 15-012, 15-013 }}

## Wat controleert een handtekening?

Een **digitale handtekening** is een uitkomst van een cryptografische bewerking op gegevens door een partij die over de private tekensleutel beschikt. Bij het verifiëren gebruik je de te controleren gegevens, hun handtekening en de publieke sleutel. Een geldig resultaat geeft, bij passend sleutelbeheer, zekerheid over welke sleutel werd gebruikt en over de integriteit van de ondertekende gegevens. Een zichtbaar plaatje met een geschreven handtekening kan dienen voor herkenning door een lezer. Het kan de cryptografische controle niet leveren.

Het resultaat heeft een precies bereik. Als een bibliotheek met haar tekensleutel een uitgave ondertekent, zegt een geldige handtekening iets over die uitgave en de sleutelrelatie tussen de ondertekenaar en de controleur. Of het nieuwe sluitingsuur ook klopt met het rooster van de medewerkers, blijft een inhoudelijke vraag. Evenzo moet het wijkcentrum binnen de samenwerking weten welke uitgever bevoegd is om namens de bibliotheek een regeling te publiceren. Integriteit van een document, authenticiteit van de bron en bevoegdheid van de uitgever horen elk bij een eigen vraag.

:::example Een openbaar document doorgeven
Het wijkcentrum bewaart de gecontroleerde publieke tekensleutel van de bibliotheek en ontvangt haar nieuwste regeling. Een medewerker controleert in het leesprogramma de geldigheid van de handtekening voor de ontvangen gegevens. Daarna raadpleegt die medewerker de publicatiedatum en het versienummer uit het ondertekende document. Met versie 4 als lokaal geldende uitgave controleert het team of de nieuw ontvangen versie degene is waarop de samenwerking nu steunt. Een openbaar document kan dus ondertekend zijn zonder vertrouwelijk te worden, en een geldig ondertekend ouder document kan vanaf een bepaalde datum buiten toepassing zijn.
:::

{{ exercises: 15-014, 15-015 }}

## Een certificaat voor de dienstnaam

Bij een gebruikelijke HTTPS-verbinding met certificaatauthenticatie moet de browser een verband kunnen leggen tussen een **dienstnaam** en een publieke sleutel. Een certificaat legt zo'n verband vast als een digitaal ondertekende verklaring. Voor het web bevat het servercertificaat doorgaans de domeinnaam of domeinnamen waarvoor het bestemd is. De browser controleert onder meer of de naam van de opgevraagde dienst bij het certificaat past, of het certificaat volgens de tijdscontrole geldig is en of de reeks certificaten naar een vertrouwd anker kan worden gevalideerd. Tijdens het opzetten van de verbinding toont de server in de normale certificaatgebaseerde uitwisseling dat hij de bijbehorende private sleutel kan gebruiken.

![Schema met drie stappen in een webbezoek, van dienstnaam naar beschermd kanaal en toepassing](/images/technologie-en-informatica/m15-verbinding-en-toegang.svg "De controles op dienstnaam en account horen bij verschillende onderdelen van een webbezoek.")

## Van kanaal naar taak

TLS 1.3 ondersteunt een beschermd kanaal tussen een client en een server. Na de start van een normale certificaatgebaseerde browserverbinding gebruiken de uiteinden symmetrische sleutels voor het verdere beschermde verkeer. De persoonsgegevens worden op de eindpunten verwerkt om een antwoord op een vraag te geven. Stel dat een lid een retourdatum opvraagt. Dan kiest de applicatie welke gegevens het lid mag ontvangen. De kanaalbescherming blijft ondertussen gelden voor de overdracht tussen de eindpunten. Het ontwerpen van die overdracht, de verwerking in de applicatie en de keuze van wat er wordt bewaard zijn drie keuzes die je in een ontwerpdocument uit elkaar houdt. [IETF, RFC 9846, overzicht van het protocol](https://www.rfc-editor.org/rfc/rfc9846.html#section-2).

:::example Een onderhoudssignaal lezen
Een vereniging beheert 40 balieapparaten. Bij 34 apparaten is de nieuwe softwareversie daadwerkelijk bevestigd. Neem de bevestigde apparaten als teller en alle 40 apparaten waarop de versie hoort te staan als noemer. De dekking is $34/40=0{,}85$, dus 85 %. Zes apparaten zijn nog te verifiëren of bij te werken. De berekening zegt iets over het uitgevoerde onderhoud. Om te beslissen welke zes apparaten actie vragen, heeft het team de afzonderlijke registraties nodig.
:::

{{ exercises: 15-016, 15-017, 15-018 }}
