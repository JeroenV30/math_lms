Je hebt een beveiligingsontwerp uiteengelegd in de bescherming van gegevens, het vaststellen van herkomst, het beheer van toegang en het herstel van dienstverlening. De volgorde waarin je die onderwerpen onderzoekt hangt af van de vraag. Voor een leeslijst begin je bijvoorbeeld met de kring van bevoegde lezers. Bij een openbaar reglement speelt vooral wie de juiste uitgave heeft gepubliceerd. En bij de urenplanning bepaalt eerst de dienstverlening in welke periode een meting valt.

## De functie van de maatregel

Een beschermd kanaal helpt de inhoud vertrouwelijk en intact te houden terwijl de gegevens tussen twee eindpunten reizen. Aan het begin van een gebruikelijke HTTPS-verbinding controleert de browser bovendien de identiteit van de dienst. De bibliotheekapplicatie past vervolgens haar eigen regels toe op de taken die een gebruiker mag uitvoeren. Ook daarna blijven er vragen over verwerking en opslag. Je kunt bij een gegevensstroom daarom steeds opschrijven welk gegeven aan de andere kant van de verbinding belandt, welke handeling ermee wordt uitgevoerd en wanneer de dienst het kan opruimen.

Een hash levert een controlewaarde van de gegeven bytes. Voor vertrouwelijkheid kies je geschikte versleuteling en sleutelbeheer. Een digitale handtekening geeft een ontvanger met een betrouwbare publieke sleutel informatie over herkomst en integriteit van de ondertekende gegevens. Een certificaat helpt een dienstnaam en een publieke sleutel aan elkaar te verbinden. Elk begrip verwijst naar een afgebakende taak. Leg in een ontwerp uit wat als invoer dient, wat de component beoordeelt en met welke uitkomst de volgende component verdergaat.

| Begrip | Vraag die je ermee beantwoordt |
|---|---|
| Vertrouwelijkheid | Wie mag de gegevens lezen? |
| Integriteit | Zijn de gegevens beschermd tegen ongewenste wijziging en kan hun toestand worden gecontroleerd? |
| Beschikbaarheid | Kan de bevoegde gebruiker de dienst op het afgesproken moment gebruiken? |
| Digitale handtekening | Zijn de gegevens met de bijbehorende private sleutel ondertekend en is de ondertekende inhoud intact? |
| Certificaatcontrole | Past de gecontroleerde sleutel bij de verwachte dienstnaam en is de verklaring geldig? |
| Authenticatie | Welk account meldt zich met een erkend aanmeldmiddel aan? |
| Autorisatie | Welke handelingen en gegevens zijn voor de rol of gebruiker toegestaan? |
| Dataminimalisatie | Welke gegevens zijn voor deze taak nodig en wanneer verliezen ze dat doel? |

## Van gewone handeling naar herstelpad

Bij de inrichting van toegang hoort ook het regelen van uitzonderlijke situaties. Meerfactorauthenticatie combineert verschillende factorcategorieën. Bij de keuze voor beheerders kun je vragen naar bewijs dat aan de juiste webdienst is gebonden, zoals bij goed ingerichte WebAuthn-aanmelding. Wanneer de gebruiker een aanmeldmiddel kwijt is, volgt een vooraf ingericht pad. Leg daarin vast wie de noodzakelijke controles uitvoert, hoe het verloren middel wordt afgehandeld en wie de gebruiker via een vertrouwd kanaal informeert. Een al gekoppeld reservemiddel kan daarbij helpen zolang het veilig bruikbaar en bereikbaar is. Voor bezoekers zonder eigen smartphone is het ook belangrijk dat het pad daadwerkelijk toegankelijk is.

Een onverwacht bericht, ook als het er verzorgd uitziet, beoordeel je aan de hand van de gevraagde handeling en de context. Bij twijfel kies je een kanaal dat je zelf al kent en meld je het via het afgesproken contactpunt. Als ontwerper kun je die handeling vergemakkelijken, bijvoorbeeld door op de bekende website een vindbaar contactpunt in te richten. Vastleggen wie een melding opvolgt en hoe snel die rol bereikbaar is, maakt het menselijk deel van de procedure uitvoerbaar. De instructies van het nationale cybercentrum en de technische richtlijnen voor accountherstel behandelen hier verschillende onderdelen van hetzelfde ontwerp. [NCSC, phishing](https://www.ncsc.nl/phishing) en [NIST, beheer van aanmeldmiddelen](https://pages.nist.gov/800-63-4/sp800-63b/events/).

## Meet wat je wilt verbeteren

Een onderhoudsschema wordt bruikbaar als het team bijhoudt welke apparaten in dienst zijn en welke versies daadwerkelijk geïnstalleerd zijn. Een herstelplan wordt bruikbaar als de opslag, de toegang en de terugzetprocedure samen zijn uitgeoefend en gecontroleerd. De privacyafspraken worden uitvoerbaar als de gegevens per doel zijn gekozen en de bewaartermijn met een duidelijke begin- en eindgebeurtenis is beschreven. Na het terugzetten kan opnieuw een opruimronde nodig zijn binnen de herstelde administratie.

| Meting | Rekenstap | Begrenzing van de berekening |
|---|---|---|
| Dekking | Deel het bevestigde aantal door het afgesproken totaal en druk uit in procent. | Leg de populatie vast. |
| Opslagruimte | Vermenigvuldig het aantal volledige kopieën met de omvang per kopie. | Neem een aparte ruimtepost op als het model dat vereist. |
| Tijdelijke voorraad | Vermenigvuldig het aantal bewaarde daggroepen met de instroom per dag. | Geldig bij gelijke instroom en tijdig opruimen. |
| Hersteltijd | Trek het begin van de storing af van het tijdstip waarop de dienst weer bruikbaar is. | Definieer bruikbaarheid en tel de controle mee. |
| Beschikbaarheid | Deel de beschikbare tijd door de afgesproken meettijd en druk uit in procent. | Tel de uitval binnen diezelfde periode. |

## De toets

In de toets verklaar je welk onderdeel van een systeem de passende zekerheid geeft, lees je beheergegevens en pas je de ontwerpregels toe in nieuwe situaties. Lees bij een rekenvraag eerst af wat de totale populatie of periode is. Bij een volgordevraag zoek je welke informatie of bevoegdheid voor de volgende stap beschikbaar moet zijn. Bij een ontwerpvraag lees je welke eisen gelijktijdig gelden. Dezelfde werkwijze gebruikte je voor de papierproef in de bibliotheek.

{{ quiz }}
