## Van een zin naar een propositieletter

In een archiefkast liggen twee sportverslagen. Een dossierbeheerder stelt vast dat de uitslag in het eerste verslag staat en weet nog niet of die ook in het tweede verslag staat. Zijn collega beweert dat minstens één verslag de uitslag bevat. Hoeveel moet je over het tweede verslag weten om het oordeel van de collega te beoordelen?

:::question Een dossier met twee stukken
Stel dat je één verslag mag openen. Welke uitspraak kun je definitief bevestigen zodra je de uitslag in dat verslag aantreft? Bedenk ook welke uitspraak je pas kunt bevestigen als je de inhoud van beide verslagen kent.
:::

We spreken van een propositie wanneer een uitspraak waar of onwaar kan zijn. Het bevel ‘Open het tweede verslag’ vraagt om een handeling. De mededeling ‘De uitslag staat in het tweede verslag’ heeft een waarheidswaarde, ook zolang de beheerder die niet kent. In de propositielogica geven we zo’n mededeling een letter. Laat $P$ staan voor de eerste mededeling over de aanwezigheid van de uitslag, en $Q$ voor de overeenkomstige mededeling over het tweede verslag. Door de letter consequent voor dezelfde mededeling te gebruiken, houd je vraagstukken over de betekenis buiten de berekening.

Uit twee mededelingen kun je een derde samenstellen. Elk logisch verbindingswoord bepaalt de waarheidswaarde van de nieuwe uitspraak aan de hand van de waarden van de oude. Een verbinding met die eigenschap heet een *waarheidsfunctie*. In deze module hanteren we twee waarden, waar (W) en onwaar (O). Voor een mededeling die we nog niet hebben gecontroleerd, bekijken we beide mogelijkheden. Onwetendheid is in deze methode een reden om meerdere rijen te onderzoeken.

{{ exercises: 05-003 }}

## Ontkennen, verbinden en kiezen

De formule $\lnot P$ is waar als $P$ onwaar is, en onwaar als $P$ waar is. Let op de reikwijdte van de ontkenning. In ‘Het klopt niet dat de uitslag in beide verslagen staat’ ontken je de bewering dat *beide* verslagen de uitslag bevatten. In ‘In geen van beide verslagen staat de uitslag’ ontken je de afzonderlijke mededelingen allebei. Een situatie waarin alleen het eerste verslag de uitslag bevat maakt de eerste zin waar en de tweede onwaar.

De formule $P\land Q$ betekent dat beide uitspraken waar zijn. De formule $P\lor Q$ betekent dat er minstens één waar is. Ook als beide waar zijn, voldoet de laatste formule. In gesprek kan ‘je kiest soep of salade’ de verwachting oproepen dat je één gerecht mag kiezen. Bij die uitleg moet je de situatie waarin beide gekozen worden expliciet blokkeren. Dat gaat met $P\lor Q$ in combinatie met $\lnot(P\land Q)$.

| $P$ | $Q$ | $P\land Q$ | $P\lor Q$ |
|---|---|---|---|
| W | W | W | W |
| W | O | O | W |
| O | W | O | W |
| O | O | O | O |

:::example Twee betekenissen van ‘niet allebei’
Evalueer $\lnot(P\land Q)$ in de rij waarin $P$ waar en $Q$ onwaar is.

1. De binnenste formule vraagt of beide mededelingen waar zijn. De onwaarheid van $Q$ maakt de conjunctie onwaar.
2. De buitenste bewerking ontkent die uitkomst. Daardoor wordt de hele formule waar.
3. Vergelijk met $\lnot P\land\lnot Q$. Hier is $\lnot P$ onwaar en $\lnot Q$ waar. De conjunctie is dus onwaar.
4. Eén rij met verschillende uitkomsten bewijst dat de twee formules uiteenlopende beweringen doen.
:::

{{ exercises: 05-004, 05-005 }}

## De materiële implicatie

Een beloofde voorwaarde luidt: ‘Als je de uitleenbon toont, krijg je het boek mee.’ Noem de mededeling dat je de bon toont $P$, en noem de mededeling dat je het boek meekrijgt $Q$. Welke combinatie breekt de regel zoals hij hier is geformuleerd? Je toont de bon en toch krijg je het boek niet mee. De afspraak doet op zichzelf geen uitspraak over wat er gebeurt met iemand die zonder bon binnenkomt.

De materiële implicatie $P\to Q$ registreert precies die ene schending. De formule is onwaar als $P$ waar is en $Q$ onwaar. De implicatie krijgt in de andere rijen de waarde waar. Daardoor krijgen ook twee heel verschillende gevallen, geen bon en wel een boek of geen bon en geen boek, dezelfde uitkomst. In beide gevallen ontbreekt het begin van de combinatie die de formule zou weerleggen. Of de bibliotheek de bon in de praktijk overbodig vindt, volgt uit geen van die twee uitkomsten.

| $P$ | $Q$ | $P\to Q$ |
|---|---|---|
| W | W | W |
| W | O | O |
| O | W | W |
| O | O | W |

De linkerterm heet het *antecedent*, de rechterterm het *consequent*. In een ware implicatie is het antecedent een voldoende voorwaarde voor het consequent. Het consequent is een noodzakelijke voorwaarde voor het antecedent, in die zin dat het antecedent zonder het consequent niet waar kan zijn. Tijd, oorzaak en bedoeling staan buiten deze tabel. De afspraak over de bon kan in een echte situatie pragmatisch rijker zijn. Als de spreker tegelijkertijd wil zeggen dat een bon verplicht is, komt er een tweede implicatie bij.

{{ exercises: 05-006, 05-007 }}

## Lezen op het juiste niveau

Haakjes bepalen welke bewerking je eerst moet uitvoeren. In $\lnot(P\lor Q)$ zijn $P$ en $Q$ eerst samen aan de beurt. In $\lnot P\lor Q$ betreft de ontkenning alleen $P$. Als je de haakjes loslaat, krijgt de negatie een ander bereik en kun je een andere bewering bewijzen dan degene die je begon te onderzoeken.

Om een samengestelde formule te berekenen kun je tussenkolommen toevoegen. Voor $(P\lor Q)\land\lnot P$ maak je eerst een kolom voor $P\lor Q$ en een voor $\lnot P$. De laatste kolom wordt waar precies waar beide tussenkolommen waar zijn. Alleen de rij met $P$ onwaar en $Q$ waar voldoet. Je kunt die conclusie ook in woorden controleren. Als minstens één uitspraak waar is en de eerste afvalt, moet de tweede waar zijn.

Twee onafhankelijke letters leveren vier rijen. Bij een derde letter maak je van iedere vorige rij twee nieuwe rijen, één voor elke waarde van de nieuwe letter. Acht rijen zijn dan genoeg om ook die formule uit te rekenen. Voeg je een letter toe, dan verdubbelt het aantal rijen. Daarom loont het om te zien welke letter werkelijk nieuw is. Dezelfde letter die op verschillende plaatsen in een formule verschijnt, heeft binnen een rij steeds dezelfde waarde.

{{ exercises: 05-008 }}
