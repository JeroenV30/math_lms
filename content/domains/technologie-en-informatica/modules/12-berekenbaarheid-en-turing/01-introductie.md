## Bladzijde 230

Bovenaan bladzijde 230 van *Proceedings of the London Mathematical Society* staat de naam van de Britse wiskundige A. M. Turing. Daarboven staat zijn titel, *On Computable Numbers, with an Application to the Entscheidungsproblem*. Het tijdschrift vermeldt dat het manuscript op 28 mei 1936 binnenkwam en op 12 november 1936 in Londen werd voorgelezen. In de online catalogus van het tijdschrift staat het bij jaargang 42, met 1937 als publicatiejaar. De jaartallen 1936 en 1937 verwijzen dus naar verschillende momenten in de geschiedenis van hetzelfde document. [Artikelrecord bij de London Mathematical Society](https://doi.org/10.1112/plms/s2-42.1.230)

:::question Een beslisser in de klas
Een leerling krijgt een nauwkeurige beschrijving van een computerprogramma en de invoer waarmee het zal starten. Hij mag het programma laten lopen of de instructies lezen. Welke van beide manieren kan volstaan om zeker te weten dat een berekening ooit stopt? Is één manier in alle gevallen voldoende?
:::

Op de eerste bladzijden beschrijft Turing iets dat hij een machine noemt. In zijn beschrijving staan vakjes, symbolen en instructies. Een bepaald vakje wordt op ieder moment bekeken. Wat de machine vervolgens doet, hangt af van het bekeken symbool en van de toestand waarin zij zich bevindt. Je kunt die elementen direct in de tekst aanwijzen. De functie van dit schema vraagt om interpretatie. De machine is een model van rekenen volgens regels. De vakjes en instructies geven je iets precies genoeg om over te bewijzen, ook als je de machine nooit als apparaat bouwt.

## Twee programma’s in een wachtrij

Stel je voor dat een docent een digitaal tekenbord gebruikt waarop leerlingen opdrachten kunnen inleveren. De eerste leerling geeft de opdracht om voor elk van de twaalf maanden een vak te tekenen en dan te stoppen. De tweede leerling programmeert een stip die steeds een cel naar rechts schuift. Zolang een volgende cel beschikbaar is, schuift de stip verder. Op een denkbeeldige strook waaraan je altijd een volgende cel kunt toevoegen, komt dat tweede programma nooit vanzelf tot stilstand. Je kunt voor beide opdrachten al iets afleiden uit de regels.

Nu ziet de docent gedurende tien seconden twee lege uitvoervensters. De ene opdracht bewaart de twaalf tekeningen tot het einde en gebruikt daar elf seconden voor. De andere opdracht blijft aan de stip werken zonder een beeld naar het venster te sturen. Beide vensters kunnen er in de eerste tien seconden hetzelfde uitzien. Het verschil zit in het toekomstige gedrag, terwijl een waarneming altijd tot een bepaald tijdstip reikt. Daarom moet een leerling die de vraag naar stoppen beantwoordt, weten welke invoer en welke omgevingsregels bij de uitvoering horen.

:::example Een harde grens afleiden
Een oefenprogramma begint met twaalf opdrachtkaartjes en verwerkt er precies één per stap. Het kan geen kaartjes toevoegen en geeft na het laatste kaartje in één aparte stap een eindbericht. Na iedere verwerkingsstap ligt er precies één kaartje minder. Daardoor zijn er twaalf verwerkingsstappen en één meldstap nodig, samen dertien stappen. Als je in een logboek alleen de twaalf verwerkingsregels aantreft, controleer je dus ook of het eindbericht is meegeteld. De bovengrens volgt uit de regel over kaartjes en blijft ook gelden als één stap veel langer duurt dan gemiddeld.
:::

## De vraag achter het wachten

Wie een programma even laat draaien, kan een positief bewijs vinden: zodra het programma uit zichzelf stopt, heeft die concrete uitvoering aantoonbaar een einde. Om een negatief antwoord te geven, is langer wachten vaak onvoldoende. Een redenering over het programma kan wel een negatief antwoord rechtvaardigen. Als de stip in het denkbeeldige voorbeeld in iedere stap één plaats opschuift en er altijd een volgende plaats bestaat, blijft de voorwaarde om verder te gaan waar. Dat weten we al voordat de tweede stap wordt uitgevoerd. De twee soorten bewijs gebruiken dus verschillende informatie.

De stap die in Turings tijd nieuw gewicht kreeg, was de vraag wat *alle* mogelijke procedures kunnen. Stel je voor dat je een programma wilt schrijven dat elke geldige programmabeschrijving en elke geldige invoer mag aannemen en altijd eindigt met een correct ja of nee op de vraag of die uitvoering stopt. Een goed antwoord voor de kaartjes en de stip levert bewijs voor die gevallen. De belofte voor alle programma’s vergt een argument over het hele domein. In deze module onderzoek je waarom je die belofte niet kunt waarmaken en welke beperktere beloftes wel zinvol zijn.

Een tweede onderscheid gaat over kosten. Bij de kaartjes heb je een bewezen einde. Hoeveel seconden je daarop moet wachten, hangt vervolgens af van de duur van een stap en de invoer. Op dat niveau tellen een snellere uitvoering en een slimmere inrichting van het programma. Bij de algemene vraag naar stoppen staat het bestaan van een procedure ter discussie. Een investering in snellere hardware verandert de kosten van een simulatie, maar geeft geen algemene garantie over wat na elke eindige waarneming gebeurt.

## Wat je met het model kunt

Je leest een tabel die aan een Turingmachine voorschrijft wat zij met een teken moet doen. Je noteert de hele configuratie om te bepalen of een uitvoering zich herhaalt. Je vergelijkt vervolgens twee contracten voor een programma dat andere programma’s volgt. Een contract kan een betrouwbaar eindbericht of een eerlijke tussenstatus beloven. Door de invoer verder te begrenzen kun je in een lespracticum ook volledige antwoorden afspreken. Dat onderscheid is bruikbaar in elk ontwerp waarin een eindige meting tot een uitspraak over toekomstig gedrag moet leiden.

{{ goals }}

## Begrippen bij het oefenen

Lees een term naast de voorbeelden waarmee je hem gaat gebruiken. Bij *beslisbaar* gaat het zowel om de juistheid van het antwoord als om een gegarandeerd einde van de beslisser. Bij *configuratie* gaat het om alle gegevens die de volgende modelstap kunnen bepalen. Wanneer je die twee termen precies gebruikt, kun je in een logboek aanwijzen welk feit je gemeten hebt en welke garantie je daaruit mag afleiden.

{{ glossary }}
