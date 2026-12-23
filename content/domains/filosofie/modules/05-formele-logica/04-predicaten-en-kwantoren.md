## Eenzelfde uitzondering in andere woorden

Een curator geeft een bezoeker twee overzichten van een oefencollectie. Op het eerste staat: ‘Alle tekeningen zijn gesigneerd.’ Op het tweede staat: ‘Er is een ongesigneerde tekening.’ Voor het gesprek spreken ze af dat gesigneerd betekent dat het blad een leesbare handtekening van de maker draagt. De woorden gaan over dezelfde bladen. Wat kun je leren van het verschil tussen de twee overzichten?

:::question Eén blad als getuige
Je mag één blad uit de kast halen. Wat moet je eraan waarnemen om het eerste overzicht te weerleggen? Kun je met één blad ook het tweede overzicht weerleggen?
:::

Laat het domein bestaan uit alle objecten in de collectie. Met $T(x)$ kun je uitdrukken dat object $x$ een tekening is, en met $S(x)$ dat het gesigneerd is. Een predicaat geeft een eigenschap of relatie weer. De formule $T(x)$ heeft zonder verdere afspraak over $x$ nog geen vaste waarheid voor deze collectie. Zodra je een bepaald blad $a$ aanwijst en $T(a)$ schrijft, kun je in een model controleren of dat blad onder het predicaat valt.

Een **model** geeft een domein van objecten en interpreteert de namen en predicaten. Het legt bijvoorbeeld vast welk blad de naam $a$ krijgt en op welke bladen $S$ van toepassing is. Een model hoeft geen inventaris van een bestaand museum te zijn. Voor een tegenvoorbeeld mag je voor een kleine verzameling alle eigenschappen zelf vastleggen, zolang je de premissen respecteert.

{{ exercises: 05-015 }}

## Een universele en een existentiële bewering

Met $\forall x$ geef je aan dat de formule voor ieder object in het domein waar moet zijn. Omdat het collectiedomein ook voorwerpen bevat die geen tekeningen zijn, gebruik je de implicatie $T(x)\to S(x)$. Een niet-tekening wordt daarmee vrijgesteld van de eis om gesigneerd te zijn. De complete zin is $\forall x(T(x)\to S(x))$. De variabele $x$ is gebonden door de kwantor. Binnen de haakjes bepaalt die kwantor over welke waarden de formule wordt gecontroleerd.

Met $\exists x$ geef je aan dat er minstens één object moet zijn waarvoor de formule waar is. ‘Er is een ongesigneerde tekening’ wordt $\exists x(T(x)\land\lnot S(x))$. Hetzelfde object moet zowel een tekening zijn als de handtekening missen. Met een implicatie in plaats van de conjunctie zou een object dat helemaal geen tekening is de formule al waar kunnen maken. De keuze van het verbindingswoord bepaalt dus wat als getuige mag meetellen.

:::example Uit een regel en een classificatie
> P1. Alle tekeningen in de collectie zijn gesigneerd.
>
> P2. Blad A is een tekening in de collectie.
>
> C. Blad A is gesigneerd.

Gebruik het collectiedomein en noem blad A $a$. Uit P1 mag je $T(a)\to S(a)$ halen, omdat de regel voor ieder object in het domein geldt. Uit P2 krijg je $T(a)$. Pas *modus ponens* toe om $S(a)$ af te leiden. Beide premissen hebben een eigen functie. Zonder P1 is er geen algemene eis. Zonder P2 staat nog niet vast dat die eis voor dit blad geldt.
:::

{{ exercises: 05-016, 05-017 }}

## Waar als er niets onder de voorwaarde valt

Bevat de collectie uitsluitend beeldhouwwerken, dan is $T$ voor ieder object onwaar. De implicatie uit de universele bewering is voor ieder object waar. ‘Alle tekeningen zijn gesigneerd’ is onder deze formele interpretatie **vacuüm waar**. Dit blijft een voorbeeld met een niet-leeg domein. Er zijn voorwerpen in de collectie, alleen geen tekeningen.

In een echt gesprek kan een uitspraak over alle tekeningen de verwachting wekken dat er tekeningen aanwezig zijn. Als de curator daar een zelfstandige bewering over wil doen, kan hij toevoegen: ‘Er is minstens één tekening in de collectie.’ Dat voegt de formule $\exists x\,T(x)$ toe. Pas met beide uitspraken samen mag je concluderen dat er minstens één gesigneerde tekening is. Het onderscheid speelt ook bij verordeningen en toelatingsregels. Een regel over alle aanvragers garandeert in de gebruikelijke formalisering geen enkele aanvraag.

:::example Zoek een model met ruimte voor beide zinnen
Beoordeel of uit ‘Alle tekeningen zijn gesigneerd’ volgt dat er in de collectie een tekening is. Maak een model met alleen een beeldhouwwerk B. Voor B is $T$ onwaar, dus is $T\to S$ bij B waar. De universele premisse geldt. Voor de existentiële conclusie moet er een object zijn waarvoor $T$ waar is. B voldoet niet en er is geen ander object. De gevolgtrekking is ongeldig, omdat dit model een ware premisse en een onware conclusie bevat.
:::

{{ exercises: 05-018 }}

## De plaats van de ontkenning

‘Niet alle tekeningen zijn gesigneerd’ en ‘Geen enkele tekening is gesigneerd’ spreken elkaar niet tegen, maar ze doen verschillende beweringen. De eerste uitspraak vraagt om een uitzondering (een ongesigneerde tekening). Voor de tweede mag er nergens een gesigneerde tekening zijn. Een collectie met precies één gesigneerde en één ongesigneerde tekening maakt de eerste zin waar en de tweede onwaar.

De ontkenning van $\forall x\,F(x)$ wordt $\exists x\,\lnot F(x)$. Zet $F(x)$ gelijk aan $T(x)\to S(x)$. Een onware implicatie vereist een ware linkerterm en een onware rechterterm. Daarmee krijgt de uitzondering de vorm $T(x)\land\lnot S(x)$. Je kunt de berekening teruglezen als een aanwijzing voor de curator. Om de algemene regel te ontkennen moet hij een tekening vinden en controleren dat de handtekening ontbreekt.

De ontkenning van $\exists x\,F(x)$ werkt anders. Wil je vaststellen dat er nergens een getuige voor $F$ is, dan moet $F$ voor elk object falen. De formule wordt $\forall x\,\lnot F(x)$. Als $F(x)$ betekent dat $x$ een gesigneerde tekening is, zeg je daarmee dat geen enkel object beide eigenschappen heeft. Hoeveel bladen je daarvoor moet controleren hangt van je bronnen af. Een complete catalogus kan alle gevallen tegelijk behandelen. Een enkel bekeken blad doet dat doorgaans niet.

{{ exercises: 05-019, 05-020 }}
