In augustus 2018 verscheen **RFC 8446**, een document van Eric Rescorla, destijds verbonden aan Mozilla. Het werd online gepubliceerd in de RFC-reeks van de Internet Engineering Task Force (IETF) en is nog altijd te lezen in het archief van de RFC Editor. In het titelblok staat *The Transport Layer Security (TLS) Protocol Version 1.3*. Dat is een concrete waarneming. De titel beschrijft een protocol, een afspraak voor hoe computerprogramma's gegevens uitwisselen. In de eerste paragraaf legt de auteur uit welke bescherming dat protocol voor de uitwisseling moet bieden. [Archiefexemplaar van RFC 8446](https://www.rfc-editor.org/info/rfc8446/).

:::question Waar begint vertrouwen?
Een bibliotheek houdt op een fictief webportaal bij welke boeken je hebt geleend. Je browser kan verbinding maken met een webserver die zegt dat hij van de bibliotheek is. Welke twee dingen wil je controleren vóór je daar je leeslijst opvraagt? Formuleer één vraag over de reis van de gegevens en één vraag over de bestemming.
:::

## Een verbinding met een bestemming

Een leeslijst lijkt bescheiden informatie. Voor de lezer kan ze veel zeggen over opleiding, gezondheid of persoonlijke belangstelling. Stel dat je een reservering ophaalt via het netwerk van een hotel. Je wilt dat de tekst tussen je browser en de bibliotheek vertrouwelijk blijft. Je wilt ook dat de gegevens aankomen zoals ze zijn verzonden. Zelfs als alle tekens onderweg intact blijven, heb je nog reden om te vragen of de browser met de juiste dienst praat.

Die vragen komen op twee niveaus terug. Bij het maken van de verbinding onderzoekt de browser of de server hoort bij de gevraagde dienstnaam en brengt TLS een beschermd kanaal tot stand. Wanneer je vervolgens inlogt, beoordeelt het portaal of je bevoegd bent om je als een bepaald account aan te melden. Voor het openen van een specifieke leeslijst beslist de bibliotheekapplicatie daarna of die handeling voor dat account is toegestaan. Dat zijn verschillende besluiten. Een goede bibliotheek kan bijvoorbeeld de openbare catalogus via dezelfde beveiligde verbinding tonen zonder om een account te vragen.

De publicatie van 2018 is het openingsobject van deze module. In juli 2026 kreeg de specificatie van TLS 1.3 een vervangend document, RFC 9846. Het verschil tussen de twee documentnummers laat zien dat een historisch exemplaar en de actuele referentie elk een functie hebben. Als ontwerper raadpleeg je de actuele standaarden en gebruik je onderhouden bibliotheken of diensten die deze toepassen. In deze module volg je welke taken ze uitvoeren en welke taken bij de bibliotheek liggen. [RFC 9846, inleiding](https://www.rfc-editor.org/rfc/rfc9846.html#section-1).

## Van ongemak naar een eis

Een lezer zegt dat het systeem veilig moet zijn. Voor een ontwerpteam levert die wens een gesprek op. Wat moet er vertrouwelijk blijven? Wanneer is de informatie voor een medewerker nodig? Van wiens bericht moet de herkomst worden gecontroleerd? Hoe lang mag een storing duren? De antwoorden bepalen welke maatregelen je kiest en welke uitkomsten je later kunt meten.

Je kunt die gevolgen vertalen naar concrete voorwaarden. Voor een leeslijst zou de bibliotheek bijvoorbeeld vastleggen dat een lid alleen de eigen actuele uitleningen kan zien en dat een baliemedewerker alleen binnen de toegewezen taak toegang heeft. Voor de kalender kan de organisatie afspreken wie een wijziging mag publiceren. Een controle vóór en na een wijziging kan dan met een fictieve reservering of kalender worden doorlopen. De betrokken rollen en de verwachte uitkomst horen bij de eis.

## De reis door het systeem

Kijk naar één handeling: een lid wil weten wanneer een boek terug moet. De lezer start bij de bekende website van de bibliotheek en kiest de eigen reservering. Het portaal controleert de aanmelding en het recht op dit specifieke gegeven. Een gegevensdienst levert het resultaat terug. Aan de andere kant van het scherm ziet het lid de titel en de retourdatum. Iets wat bij dat resultaat hoort, zoals het adres van het lid, hoeft voor deze taak niet op het scherm te verschijnen.

Dezelfde handeling roept beheervragen op. Wanneer softwareonderhoud de toegang kort onderbreekt, kan de organisatie die tijd plannen en meten. Wanneer een lid een aanmeldmiddel kwijtraakt, kan een vooraf ingericht herstelpad toegang herstellen na passende controle. Bij gegevensverlies kan een back-up helpen, maar pas een oefening met het terugzetten laat zien hoeveel tijd herstel kost en welke informatie daarbij weer beschikbaar wordt. Cryptografie is een bouwsteen in een systeem van mensen, regels, apparaten en onderhoud. [NCSC, basisprincipes voor digitale veiligheid](https://www.ncsc.nl/basisprincipes/resultaten).

:::example Drie vragen bij één wijziging
Een bibliotheek wil leden tekstberichten sturen wanneer een gereserveerd boek klaarstaat. De eis is dat een lid kan zien dát er iets klaarstaat. Variant A stuurt titel, lidnummer en vervaldatum mee. Variant B stuurt een melding zonder leengegevens en verwijst het lid naar het portaal dat het al kent. Beide varianten maken een melding mogelijk. Variant B laat minder persoonsgegevens buiten het portaal circuleren. Een lid heeft bij variant B wel een extra handeling nodig om te zien wat precies klaarligt. Controleer daarom met een papieren proef of lezers de melding begrijpen en zelfstandig de bekende weg naar het portaal vinden.
:::

{{ exercises: 15-001, 15-002, 15-003 }}

## Wat je leert ontwerpen

In de volgende lessen kies je bij een concreet doel een passende maatregel. Je volgt wat er gebeurt met een bestand dat wordt versleuteld, met een hash die als controlewaarde dient en met een bericht dat een uitgever ondertekent. Daarna kijk je naar aanmelding, accountherstel, onderhoud en de levensduur van gegevens. Met eenvoudige beheergetallen maak je bijvoorbeeld zichtbaar hoeveel apparaten al zijn bijgewerkt of hoeveel gegevens een terugzetactie moet kunnen lezen. In het practicum verbind je die keuzes in één ontwerp voor een fictieve bibliotheek. Dezelfde werkwijze is bruikbaar bij een vereniging, school of leeszaal die met verschillende rollen en inzagerechten werkt.

{{ goals }}

{{ glossary }}
