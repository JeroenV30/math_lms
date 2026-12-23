## Van een vraag naar een logische functie

De eerste stap in een schakelingontwerp is de invoer en uitvoer betekenis geven. Een 1 kan staan voor toestemming, een gesloten contact, een detectiesignaal of een cijfer op een bepaalde plaats. De fysieke uitvoering volgt uit de regel die je met die bits afspreekt. Is bij een serieschakeling één contact open, dan is er geen doorgaand pad. In de conventie 1 = doorgang geeft de AND van de twee contactstanden precies dat gedrag. Bij parallelle takken volstaat de doorgang in één tak, wat bij OR past.

Een waarheidstabel helpt je elk van de $2^n$ invoerpatronen met $n$ bits door te denken. Gebruik bij een samengestelde schakeling een tussenkolom voor elke stap waar je een fout verwacht. Om gelijkwaardigheid te bewijzen moet je alle mogelijkheden afdekken, met een tabel of met een redenering in gevallen. Voor het tegendeel volstaat één rij waarin twee uitgangen verschillen. Met die asymmetrie kun je een test doelgericht kiezen. Als iemand zegt dat OR en XOR uitwisselbaar zijn, onderzoek je de rij met twee enen.

| Bouwsteen of model | Afspraak | Controle |
|---|---|---|
| NOT | $\lnot A$ is de omgekeerde waarde van $A$. | Er is één invoerbit. |
| AND | $A\land B$ is 1 als beide hoog zijn. | In het doorgangsmodel is dit een verbinding in serie. |
| OR | $A\lor B$ is 1 als minstens één ingang hoog is. | Ook bij twee enen is de uitvoer 1. |
| XOR | $A\oplus B$ is 1 als de twee ingangen verschillen. | Bij herhaalde XOR telt de onevenheid van het aantal enen. |
| Halve opteller | $S=A\oplus B$, $C=A\land B$. | Bij $1+1$ staat het tweetal op de overdrachtslijn. |
| Volledige opteller | $T=A+B+C_{\text{in}}$ en $T=2C_{\text{uit}}+S$. | De overdracht gaat aan bij twee of drie enen. |
| D-flipflop | Op de actieve klokflank wordt $D$ vastgelegd. | Tussen actieve flanken bewaart $Q$ zijn waarde. |

## De overdracht verbindt kolommen

Een kolom van een binaire optelling krijgt behalve de eigen twee bits soms een derde bit uit de lagere kolom. Zet het totaal van nul tot en met drie om naar een restbit en een overdracht met gewicht twee ten opzichte van de eigen kolom. Die omzetting sluit aan op twee halve optellers. De eerste verwerkt de twee gewone ingangen, de tweede voegt de overdracht aan de tussensom toe. De twee interne overdrachten kunnen nooit tegelijk 1 worden. Daarom kun je ze met OR combineren.

:::example Een eindcontrole op plaatswaarde
Een opteller krijgt $10_2$ en $11_2$. Links is het gewicht twee, rechts één. De rechter kolom levert bij $0+1$ een sombit 1 en een overdracht 0. Links worden daardoor $1+1+0$ opgeteld, met sombit 0 en uitgaande overdracht 1. Lees vanaf de uitgaande overdracht als hoogste bit: $101_2$. Maak los van de schakeling een controleberekening. De ingangen zijn twee en drie, dus de verwachte uitkomst is vijf. De uitvoer geeft $4+0+1=5$. Als het scherm $001_2$ zou tonen, controleer je de hoogste resultaatdraad en het blok dat haar aanstuurt.
:::

## Geheugen en timing stellen aparte eisen

Bij een combinatorisch netwerk volgt het gestabiliseerde resultaat uit de actuele ingangen. Een register legt dat resultaat op een klokflank vast. Een beslisregel die een eerdere toestand meeweegt, maakt gebruik van sequentiële logica. In een toestandsdiagram of tabel neem je daarom de huidige toestand op als onderdeel van de gegevens om de volgende stap te bepalen. Een eis als “onthoud of de grens ooit werd gehaald” vraagt om die extra toestand. Een eis als “meld of de grens nu wordt gehaald” kun je met een combinatorische functie beschrijven.

Controleer een combinatie van een opteller en een register eerst op de beoogde antwoorden en vervolgens op de schrijfmomenten. Een waarheidstabel zegt welke waarden juist zijn als de signalen stabiel zijn. Een tijdsbudget rekent uit of de actieve flank laat genoeg komt om die waarden over te nemen. In een eenvoudige berekening tel je de maximale vertrektijd van de gegevens, de maximale rekentijd en de benodigde aanlooptijd bij elkaar. De synchronisatie met andere onderdelen en de minimale tijd waarin een ingang na de flank stabiel moet blijven, kunnen extra eisen aan een echt ontwerp opleggen.

## Wat je nu kunt

Je kunt een eis in woorden vertalen naar poorten, een schakeling volgen en een waarheidstabel maken. Je kunt verklaren waarom Boole zijn logica algebraïsch behandelde en hoe Nakashima, Hanzawa en Shannon algebra gebruikten om relaisnetwerken systematisch te ontwerpen. Als een bron een andere conventie gebruikt, bepaal je eerst welke eigenschap een 1 uitdrukt. Je kunt ook een opteller samenstellen en de uitkomsten zelfstandig narekenen, een fout met een geschikt invoerpatroon zichtbaar maken en motiveren waar je voor een zichtbare of blijvende uitkomst een flipflop nodig hebt.

{{ quiz }}
