Een bibliotheek heeft leden, baliemedewerkers en beheerders. Alle drie kunnen een eigen account hebben. De gewenste rechten verschillen per rol. Een lid kan bijvoorbeeld een boek reserveren, een baliemedewerker verwerkt uitleningen en een beheerder kan rollen toewijzen. Hoe een account aantoont dat het door de juiste persoon wordt gebruikt, is een afzonderlijke ontwerpkeuze. De aanmeldmethode hoort te passen bij de ernst van de handelingen die het account kan uitvoeren.

:::question Een toestel raakt kwijt
Een baliemedewerker meldt zich normaal met een beveiligingssleutel aan en raakt die onderweg kwijt. De bibliotheek wil haar snel weer laten werken. Welke zekerheid wil je hebben voordat je een nieuw aanmeldmiddel koppelt? Hoe zou je van tevoren een tweede manier van aanmelden kunnen regelen?
:::

## Een identiteit aantonen en rechten toepassen

**Authenticatie** is het controleren van een opgegeven identiteit, hier meestal een account. Het portaal beoordeelt bijvoorbeeld bewijs dat je beschikt over het aanmeldmiddel dat dit account eerder koppelde. **Autorisatie** is het toepassen van regels over handelingen en gegevens. Nadat het portaal heeft geverifieerd dat jij je eigen ledenaccount gebruikt, beoordeelt de dienst of het geselecteerde boek bij jouw account hoort. Door die controles te onderscheiden kun je ook uitleggen waarom een baliemedewerker geen beheerrechten nodig heeft om een retour te registreren. [NIST, definitie van autorisatie](https://csrc.nist.gov/glossary/term/authorization).

Geef elke rol de rechten voor het werk dat zij moet uitvoeren. Bij tijdelijke vervanging hoort het team te weten wie de extra rechten goedkeurt en wanneer ze beëindigd worden. Persoonlijke accounts maken het mogelijk om rollen toe te passen en handelingen aan een bevoegd account toe te schrijven. Voor de inrichting op papier kun je voor iedere handeling opschrijven welk resultaat een rol moet krijgen. Met een verzonnen uitleenrecord kan de bibliotheek straks op een oefenomgeving nagaan dat de ontwerpeis is vertaald naar de verwachte programmareactie.

## Twee verschillende factoren

Een aanmeldfactor kan iets zijn dat je **weet**, zoals een wachtwoord, iets dat je **hebt**, zoals een geregistreerde beveiligingssleutel, of iets dat je **bent**, zoals een biometrisch kenmerk. Bij **meerfactorauthenticatie** gebruik je bewijs uit minstens twee factorcategorieën. Twee kennisvragen blijven allebei bewijs uit dezelfde categorie. Meerfactorauthenticatie kan in één aanmeldhandeling gebruikmaken van een apparaat en een lokale pincode of biometrische verificatie, afhankelijk van de gebruikte aanmeldmethode. Een passkey is een voorbeeld van een aanmeldmiddel op basis van een cryptografisch sleutelpaar. Bij een goed ingerichte passkey-aanmelding wordt de bevoegdheid van de sleutel voor de betreffende dienst gecontroleerd en gaat de private sleutel niet naar die dienst.

Aanmeldmethoden verschillen in **phishingbestendigheid**. Methoden die de cryptografische bevestiging aan de juiste webdienst binden, bijvoorbeeld goed ingerichte WebAuthn-aanmelding, kunnen phishingbestendig zijn. Bij de keuze voor beheerders telt die eigenschap zwaar. De bibliotheek kan vervolgens bepalen welke beheerde apparaten of beveiligingssleutels ze kan ondersteunen en welke alternatieven er zijn voor medewerkers die een toestel niet kunnen gebruiken. Voor eventuele wachtwoorden kies je lange, unieke wachtwoorden per dienst en gebruik je waar passend een wachtwoordmanager. De organisatie stemt de aanmeldoplossing af op de toepassing en gebruikt onderhouden software. [NIST SP 800-63B-4, aanmeldmiddelen en phishingbestendigheid](https://pages.nist.gov/800-63-4/sp800-63b/authenticators/).

:::example Meten wie de maatregel heeft ingericht
Een bibliotheek wil dat alle 30 medewerkers de voorgeschreven meerfactorauthenticatie hebben ingericht. Voor 24 medewerkers heeft het team dit bevestigd. Met de medewerkerspopulatie als noemer krijg je $24/30=0{,}8$. De dekking is 80 %. Het verschil is zes accounts. Dat is een bruikbare werklijst voor begeleiding. Neem uit een meting met dezelfde teller geen conclusie over ledenaccounts of de kwaliteit van accountherstel. Voor die onderwerpen heb je andere gegevens nodig.
:::

{{ exercises: 15-019, 15-020, 15-021 }}

## De herstelfase hoort bij het ontwerp

**Accountherstel** brengt een bevoegde gebruiker weer bij diens account wanneer de normale aanmelding niet meer mogelijk is. Een vervangend aanmeldmiddel dat al geregistreerd is, kan voorkomen dat volledig accountherstel nodig wordt. Als een medewerker geen geschikt aanmeldmiddel meer heeft, kan de organisatie een vooraf afgesproken, gecontroleerde herstelprocedure uitvoeren. Daarbij kan ze een passende identiteitscontrole gebruiken, een verloren middel ongeldig laten maken, een nieuw middel aan het account koppelen en de accounthouder informeren via een eerder vastgelegd kanaal. De concrete procedure hangt af van de rechten van het account en het gekozen betrouwbaarheidsniveau.

{{ exercises: 15-022, 15-023 }}

## Phishing herkennen en een andere route nemen

Een lid krijgt onverwacht een bericht waarin staat dat het de toegang tot de bibliotheek dreigt te verliezen. De tekst vraagt om meteen iets te bevestigen. Urgentie, gezag, druk om gegevens te delen of een ongebruikelijke stap horen bij de signalen waarop je kunt letten. Een verzorgde tekst of een vertrouwd logo geeft op zichzelf weinig zekerheid. De bruikbare stap is dat je het bericht laat rusten en zelf het vertrouwde adres of telefoonnummer van de organisatie gebruikt. Je stuurt een melding via het afgesproken meldkanaal. Een medewerker die denkt dat vertrouwelijke informatie al is gedeeld, meldt dat snel via het bekende contactpunt zodat hulp kan worden georganiseerd. [NCSC, phishing](https://www.ncsc.nl/phishing) en [Brits NCSC, verdachte berichten en telefoontjes herkennen](https://www.ncsc.gov.uk/collection/phishing-scams/spot-scams).

:::example Een begrijpelijke instructie
De fictieve bibliotheek wil een korte uitleg maken voor bezoekers. Variant A geeft een lange lijst uiterlijke kenmerken van verdachte berichten. Variant B tekent twee herkenbare stappen uit: onderbreek het contact en open zelf de vertrouwde website of bel het bekende nummer. Variant B werkt ook wanneer een bericht taalkundig verzorgd is. Om te controleren of de uitleg vindbaar is laat de bibliotheek twee medewerkers met een papieren voorbeeld aanwijzen welk contactpunt ze zouden gebruiken. De oefening draait om de veilige route en stuurt geen bericht naar echte gebruikers.
:::

{{ exercises: 15-024 }}
