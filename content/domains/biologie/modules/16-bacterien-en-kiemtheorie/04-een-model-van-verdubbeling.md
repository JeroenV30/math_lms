In deze les is elke stip een teken op papier. Je begint met drie getekende stippen in een vak. Voor elk vak dat volgt, geeft de tekenregel twee stippen voor iedere stip in het vorige vak. Een reeks met deze regel kan je leren waarom een vaste factor een ander soort ontwikkeling beschrijft dan een vaste toename.

:::question Het volgende vak
De opeenvolgende vakken bevatten 3, 6 en 12 stippen. Kun je de volgende waarde met de optelregel *steeds drie erbij* verklaren? Wat gaat er precies mis als je die regel gebruikt?
:::

## De eerste twee vakken beslissen nog niets

Als je enkel 3 en 6 ziet, passen twee eenvoudige regels. Wie de vaste toename 3 kiest, komt daarna op 9. Wie de vaste factor 2 kiest, komt daarna op 12. Het eerste verschil tussen de twee modellen verschijnt pas bij de derde waarde. Bij een model is het belangrijk om de regel los te verwoorden en vervolgens na te gaan welke uitkomsten daaruit volgen. Een passende voorspelling voor één overgang is verenigbaar met meerdere regels.

Dat verschil kun je in een tabel zichtbaar maken. Met index 0 voor het beginvak geeft de optelregel op index 2 een totaal van 9. De verdubbelingsregel geeft op index 2 een totaal van 12. Op index 3 lopen de uitkomsten verder uiteen, naar 12 en 24. De reden voor die steeds grotere afwijking ligt bij de invoer voor iedere overgang. De optelregel gebruikt telkens dezelfde toevoeging. De verdubbelingsregel gebruikt bij elke overgang een toevoeging gelijk aan het hele huidige aantal.

| Vakindex | Vaste toename 3 | Vaste factor 2 |
| ---: | ---: | ---: |
| 0 | 3 | 3 |
| 1 | 6 | 6 |
| 2 | 9 | 12 |
| 3 | 12 | 24 |

{{ exercises: 16-013 }}

## Wat de exponent telt

Noem het aantal getekende stippen in het beginvak $N_0$ en het aantal in vak $n$ gelijk aan $N_n$. Dan levert de tekenregel de volgende uitdrukking op.

$$
N_n = N_0 \cdot 2^n
$$

De exponent telt het aantal overgangen vanaf het beginvak. De factor $2^n$ zegt dus hoeveel keer het aantal van het beginvak in vak $n$ past. Bij $n = 0$ krijg je $2^0 = 1$. Daarmee komt het beginvak terug zoals het is getekend. Wie dat vak als eerste verdubbeling meetelt, schuift iedere uitkomst per ongeluk één kolom op. Dat is een telfout in de index, ook als het vermenigvuldigen zelf goed ging.

De factor 2 geeft de verhouding tussen twee aangrenzende vakken met een positief aantal stippen. Een volgende verhouding hoeft bij een vaste optelregel niet dezelfde te zijn. In de linkerkolom met aantallen zijn achtereenvolgens $6/3 = 2$ en $9/6 = 1{,}5$ de verhoudingen. Het verschil blijft daar 3. In de rechterkolom met aantallen blijft elke verhouding 2. Het verschil springt van 3 naar 6 en vervolgens naar 12.

:::example Van een beginvak naar vak 4
Het beginvak telt vijf stippen. Na vier overgangen reken je eerst $2^4 = 16$. Vermenigvuldig nu de beginwaarde en de factor. Dat geeft $5 \cdot 16 = 80$ stippen. Als tussenstap kan je tellen dat vak 2 twintig stippen bevat. Twee overgangen vanaf dat vak leveren nog een factor $2^2 = 4$. Zo komt ook $20 \cdot 4 = 80$ uit. Beide routes tellen samen vier overgangen.
:::

{{ exercises: 16-014, 16-015 }}

## Teruglezen uit twee vakken

Een model kan in twee richtingen worden gebruikt. Voorwaarts ga je van een beginwaarde naar een volgende waarde. Achterwaarts ga je van een later vak naar een eerder vak. Als vak 3 in een verdubbelingsreeks 56 stippen heeft, geeft één overgang terug $56/2 = 28$. Een tweede overgang terug geeft $28/2 = 14$. De verdubbelingsregel werkt achterwaarts door te delen door de factor. Voor de volgorde van de labels blijft index 0 het begin van de getekende reeks.

:::example Een ontbrekend vak
In vak 1 staan zeven stippen en in vak 4 staan er 56. Er zijn drie overgangen. De verwachte verhouding is dus $2^3 = 8$, precies wat $56/7$ oplevert. Je kunt tussenliggende waarden invullen als de verdubbelingsregel al is gegeven. Uit uitsluitend de twee eindwaarden volgt echter niet hoe de tussenliggende vakken getekend zijn. Een reeks met 7, 10, 30 en 56 heeft dezelfde eindwaarden en volgt een andere regel.
:::

{{ exercises: 16-016, 16-017 }}

## Het bedoelde bereik van een model

De formule zegt precies hoeveel stippen in elk vak van deze tekening horen onder de opgegeven tekenregel. Ze zegt welke verhouding en welk verschil je bij een gekozen vakindex krijgt. Als je een extra vak tekent en het aantal blijkt af te wijken, zijn er twee mogelijkheden om uit elkaar te houden. Je hebt de regel verkeerd uitgevoerd, of je hebt bewust een andere regel gekozen voor dat vak. De getekende reeks is een model en haar aannames komen uit de gekozen conventie.

Een tabel uit een historisch archief heeft een andere status. De geregistreerde waarden volgen uit gebeurtenissen en uit de werkwijze waarmee mensen ze opschreven. Wie daar een model op loslaat, kan een patroon samenvatten, maar moet controleren welke rijen bij die samenvatting passen en wat de tabel weglaat. Een passende uitkomst bewijst op zichzelf niet dat precies die regel het patroon heeft voortgebracht. Dat geldt ook als twee opeenvolgende historische getallen elkaar toevallig in de buurt van een factor twee liggen.

Bij het lezen van een uitspraak over exponentiële groei kun je daarom vragen waar de exponent voor staat, wat de factor betekent en uit welke gegevens de regel volgt. Deze les oefent die vragen met abstracte getekende stippen. De uitkomsten zijn exacte antwoorden op de gegeven tekentaak.
