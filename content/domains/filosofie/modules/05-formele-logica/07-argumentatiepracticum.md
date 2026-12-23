## Een voorstel voor digitale toegang

Vanwege een tijdelijke verhuizing wil een archief aanvragers afschriften kunnen sturen. Een medewerker schrijft voor het overleg het volgende, fictieve, voorstel. De directie heeft nog niets vastgesteld.

> Iedere aanvrager met een volledig dossier krijgt vóór verzending een medewerker toegewezen die toestemming voor verzending heeft. Er zijn volledige dossiers. Het dossier van Sam is volledig. Dus kunnen we bij Sam overgaan tot verzending. Bovendien heeft het archief nu één medewerker die aan alle aanvragers met een volledig dossier is toegewezen. Die medewerker kan als enige aanspreekpunt dienen.

:::question Waar zet je een streep?
Welke zin lijkt je het best gedragen door de afspraken in het voorstel? Onderstreep de woorden die een nieuwe aanname vragen. Let zowel op ‘toestemming’ als op ‘één medewerker’.
:::

Een bruikbare analyse begint met de zinnen zoals de medewerker ze schreef. Splits de slotpassage in de conclusie over verzending voor Sam en de conclusie over één aanspreekpunt. Het voorstel zegt iets over toewijzing en een bevoegdheid van medewerkers. Het zegt daarnaast dat er volledige dossiers zijn en dat Sam er één heeft. De lezer moet achterhalen of er een regel geldt die van de bevoegdheid van een toegewezen medewerker naar meteen mogen verzenden leidt. Ook moet de lezer controleren of een medewerker uit het voorbeeld van één aanvrager bij een andere aanvrager opnieuw dezelfde moet zijn.

## De stap die wel volgt

:::example Het toegewezen personeel afzonderlijk beoordelen
> P1. Iedere aanvrager met een volledig dossier heeft een toegewezen medewerker met verzendbevoegdheid.
>
> P2. Sam is aanvrager en heeft een volledig dossier.
>
> C1. Sam heeft een toegewezen medewerker met verzendbevoegdheid.

Neem het personeels- en het aanvragersdomein apart en geef Sam de naam $s$. Laat $A(x,y)$ zeggen dat medewerker $y$ is toegewezen aan aanvrager $x$. Laat $B(y)$ zeggen dat $y$ bevoegd is. P1 levert voor Sam een voorwaardelijke regel, omdat Sam onder ‘iedere aanvrager’ valt. Volgens P2 voldoet Sam aan de voorwaarde. Dus volgt $\exists y(A(s,y)\land B(y))$. Een getuige moet aan twee eisen voldoen, toewijzing aan Sam en verzendbevoegdheid. Zijn naam kan open blijven.
:::

In dit voorbeeld lezen we de toewijzingszin als een stand van zaken op het moment waarover de memo redeneert. Je kunt de zin ook lezen als voorschrift voor een later tijdstip, namelijk dat de medewerker vóór verzending nog moet worden toegewezen. Dan heeft de auteur voor C1 óók bewijs nodig dat de voorgenomen procedure voor Sam al is uitgevoerd. Vraag je bij de vertaling af welke lezing de bedoeling is. Voor de volgende stappen nemen we aan dat de toewijzingen al zijn gebeurd.

{{ exercises: 05-028 }}

## Het verschil tussen bevoegdheid en beslissing

Noem C1 kortweg $P$. Geef ‘Volgens het archief mag afschrift Sam nu worden verzonden’ de letter $Q$. De memo probeert van $P$ naar $Q$ te komen. Om te zien wat ontbreekt, kun je een situatie bouwen waarin de medewerker bevoegd is maar nog een adrescontrole moet afronden. Daar kan $P$ waar zijn en $Q$ onwaar. De aannemelijke aanvullende regel kan daarom verschillende vormen aannemen. Misschien is toewijzing aan een bevoegde medewerker de enige voorwaarde. Misschien geeft de bevoegdheid pas toestemming om een besluit te nemen nadat alle controles zijn voltooid.

:::example De sterkste leesbare reconstructie
> P1. Sam heeft een toegewezen medewerker met verzendbevoegdheid.
>
> [P2*]. Een aanvraag met zo’n medewerker mag zodra alle verplichte controles rond zijn worden verzonden.
>
> [P3*]. Voor Sam zijn alle verplichte controles rond.
>
> C. Het afschrift voor Sam mag nu worden verzonden.

Uit P1 en P3 krijg je samen de twee voorwaarden die P2 noemt. Pas P2 op Sam toe. De conclusie volgt dan in deze lezing. P2 en P3 zijn nieuw. Je kunt de auteur vragen de procedure op te zoeken en expliciet te maken welke controles bij Sam zijn voltooid. Als adrescontrole één daarvan is, volstaat dossiercompleetheid alleen wanneer ‘volledig dossier’ ook garandeert dat die controle al goed is afgerond.
:::

{{ exercises: 05-029, 05-030 }}

## Maak de zwakke en de sterke conclusie zichtbaar

Werk nu met twee volledige aanvragen, één van Sam en één van Noor, en twee bevoegde medewerkers, Ies en Merel. Ies behandelt alleen Sam en Merel alleen Noor. Daarmee voldoet elke aanvrager aan de eerste regel van het voorstel. Leg je de eis op tafel dat één medewerker aan beiden moet zijn toegewezen, dan vind je geen geschikte getuige. Deze werkwijze bewaart de toewijzingen uit het voorstel en isoleert de ongeldige overstap naar een gemeenschappelijk aanspreekpunt.

Een herstel kan bestaan uit een minder stellige conclusie. ‘Iedere aanvrager met een volledig dossier heeft minstens één bevoegd aanspreekpunt voor verzending’ blijft dicht bij de eerste regel als ‘aanspreekpunt’ hier dezelfde rol aanduidt als ‘toegewezen medewerker’. Als een woord een nieuwe taak invoert, zoals meldingen voor andere aanvragers overnemen, moet ook die stap in de afspraken terugkomen. Het alternatief is de premisse versterken met een bevestigde toewijzing van één medewerker aan alle bestaande volledige dossiers. Dan pas heb je een getuige voor de oorspronkelijke sterke conclusie.

:::challenge Heldere procedure, toetsbaar argument
Schrijf drie korte regels voor de directie. Geef eerst een conclusie over Sam die uit de oorspronkelijke toewijzingsregel volgt. Bedenk vervolgens een concreet tegenmodel voor het ene aanspreekpunt. Geef ten slotte een extra regel die verzending toestaat zodra een bevoegde medewerker én een geslaagde adrescontrole aanwezig zijn. Benoem voor Sam welk feit je onder die regel nog nodig hebt.
:::

{{ exercises: 05-031, 05-032 }}
