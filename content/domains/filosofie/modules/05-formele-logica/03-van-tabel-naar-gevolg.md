## Wat de rijen over een redenering zeggen

Een team bespreekt twee mededelingen over dezelfde reservering. $P$ staat voor ‘De kaart is op tijd betaald’ en $Q$ voor ‘De kaart is geldig’. De organisatie gebruikt voor dit voorbeeld de regel $P\to Q$. Iemand redeneert dat de betaalde kaart geldig is. Een ander redeneert dat elke geldige kaart betaald moet zijn. Onze vraag is of de afspraak beide gevolgtrekkingen even sterk ondersteunt.

:::question Het gratis toegangsbewijs
Stel dat de organisator ook gratis kaarten uitdeelt. Op het scherm staat bij een van die kaarten ‘geldig’. Voor welke redenering is die kaart een tegenvoorbeeld? Zoek de combinatie waarin de regel van de organisator intact blijft.
:::

In een waarheidstabel staat iedere rij voor een waardetoekenning aan de propositieletters. Om een argument te beoordelen geef je de premissen en conclusie ieder een eigen kolom. Daarna zoek je naar rijen waarin alle premissen waar zijn. Alleen die rijen zijn relevant voor de gevolgtrekking. Als zo’n rij een onware conclusie heeft, vormt hij een tegenwaardering. Je mag stoppen zodra je er één vindt. Wil je geldigheid aantonen met de tabel, dan controleer je alle rijen waarin aan de premissen is voldaan.

Laat $P$ en $Q$ hun betekenis behouden. De uitspraak $P\to Q$ valt alleen af in de rij W, O. Voor de premisse $P$ blijven de rijen W, W en W, O over. Samen laten de twee premissen dus precies W, W toe. In die rij is $Q$ waar. Je hoeft geen regel aan te nemen over mensen die niet betaald hebben. De rij met een onware conclusie komt al in strijd met de gezamenlijke premissen.

{{ exercises: 05-009 }}

## Een regel gebruiken en haar richting bewaken

De vorm met premissen $P\to Q$ en $P$ en conclusie $Q$ heet *modus ponens*. Die naam verwijst naar de manier waarop de stap werkt. Je hebt een voorwaardelijke regel én een reden om het antecedent te bevestigen. Vervolgens mag je het consequent concluderen. In een afleiding kun je de twee gebruikte premissen aangeven, zodat een lezer de overgang kan controleren.

:::example Het gevolg bevestigen
> P1. Als de kaart op tijd betaald is, is de kaart geldig.
>
> P2. De kaart is geldig.
>
> C. De kaart is op tijd betaald.

Schrijf P1 als $P\to Q$ en P2 als $Q$. Voor een onware conclusie moet $P$ onwaar zijn. Laat $Q$ waar zijn, zodat P2 waar blijft. Bij deze waarden blijft ook P1 waar. Een gratis kaart is een voorstelbare invulling. De fout heet *bevestiging van het gevolg*. Een bijkomende regel ‘Als de kaart geldig is, dan is de kaart op tijd betaald’ zou de gewenste stap wel steunen. Je moet voor die bijkomende regel een eigen reden geven.
:::

Verwar de omkering $Q\to P$ ook niet met de ontkenning van de oorspronkelijke implicatie. De ontkenning van $P\to Q$ zegt dat $P$ waar is terwijl $Q$ onwaar is. Een werkelijke schending van de afspraak is dus iets anders dan de suggestie om een omgekeerde afspraak in te voeren.

{{ exercises: 05-010, 05-011 }}

Laat de eerste premisse op $P\to Q$ staan. Kies $P$ als tweede premisse en $Q$ als conclusie. Verwissel nu de tweede premisse en de conclusie. Welke rij beschrijft de gratis kaart uit de openingsvraag?

{{ widget: inference-table }}

Bij de omkering geeft de rij waarin $P$ onwaar is en $Q$ waar een tegenvoorbeeld. Verander de tweede premisse in $\lnot Q$ en de conclusie in $\lnot P$. Waarom verdwijnt het tegenvoorbeeld? Probeer ook $P\land Q$ samen met $\lnot P$. In de volgende twee paragrafen onderzoek je waarom de tabel in deze gevallen hetzelfde oordeel geeft, hoewel de premissen in het laatste geval nooit samen waar zijn.

## De ontkenning van het gevolg

Soms begin je met slecht nieuws. De kaart blijkt ongeldig. Neem aan dat de organisator nog altijd iedere op tijd betaalde kaart geldig maakt. Dan volgt dat er niet op tijd voor deze kaart is betaald. Was ze wel op tijd betaald, dan zou de organisator haar volgens de premisse geldig hebben gemaakt. De vorm gebruikt $P\to Q$ en $\lnot Q$ en leidt $\lnot P$ af. Zij heet *modus tollens*.

:::example Een ontbrekend gevolg
> P1. Als de sleutel past, gaat het slot open bij een correcte poging.
>
> P2. Bij een correcte poging gaat het slot niet open.
>
> C. De sleutel past niet.

Leg eerst vast dat de uitspraken over hetzelfde slot en dezelfde poging gaan. Geef ‘De sleutel past’ de letter $P$ en ‘Het slot gaat bij deze correcte poging open’ de letter $Q$. P2 houdt $Q$ onwaar. Om P1 waar te houden, moet dan ook $P$ onwaar zijn. De conclusie $\lnot P$ volgt. Onderzoek vervolgens P1 apart. Een mechanisch defect kan de aanname over het opengaan aantasten, zelfs als je geldig redeneert vanuit de opgeschreven aanname.
:::

De vorm met $P\to Q$ en $\lnot P$, dus $\lnot Q$, heet *ontkenning van het antecedent*. Een gratis kaart houdt beide premissen waar en de conclusie onwaar wanneer zij geldig is. Wat bij modus tollens de beslissende stap vormde, was de onwaarheid van het consequent. De onwaarheid van het antecedent laat de waarde van het consequent open.

{{ exercises: 05-012, 05-013 }}

## Wat onverenigbare premissen opleveren

Neem behalve $P\to Q$ ook $P$ en $\lnot Q$ als premissen over dezelfde kaart. De laatste twee mededelingen houden alleen de rij W, O over. Juist daar is de regel onwaar. Er bestaat dus geen rij waarin alles tegelijk klopt. Zulke premissen zijn *onverenigbaar*.

Volgens de klassieke definitie volgt uit die premissen iedere conclusie. Voor iedere conclusie geldt immers dat je nergens een rij vindt met alle premissen waar en de conclusie onwaar. Ook ‘Er staat een fiets bij de deur’ zou in die technische zin volgen. Daaruit krijg je geen bruikbaar bewijs voor de fiets. Zodra je een conflict vindt, moet je voor een betrouwbaar oordeel nagaan welke premisse moet worden opgegeven of verfijnd. Misschien vergeleek je de geldigheid op verschillende tijdstippen, misschien is het systeem defect, of misschien nam je vruchteloos aan dat de betaaldatum vaststond.

Een *afleiding* en een *waarheidstabel* geven je verschillende sporen om dezelfde eenvoudige voorbeelden te onderzoeken. De afleiding noteert per stap wat een bekende regel toestaat. De tabel controleert de gevallen rechtstreeks. Voor een tegenvoorbeeld zoek je een rij die de premissen bewaart en de conclusie ondermijnt. Voor een weerlegging van de premissen als geheel zoek je een reden waarom geen enkele rij overblijft. Dat onderscheid is belangrijk wanneer je wil weten welk onderdeel van een betoog reparatie vraagt.

{{ exercises: 05-014 }}
